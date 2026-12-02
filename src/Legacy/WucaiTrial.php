<?php
/**
 * 武财神试炼场（dtx=95）：500 层爬塔
 * - 1~300 层：武财神赵公明；301~500 层：武财神关羽
 * - 每天 00:00 重置进度（按日懒重置），只能从第 1 层起，击杀当前层才开下一层，不可回上一层
 * - 击杀奖励：银两 = 5 亿 × (层 + 1)；≥201 层随机 50~100〖金豆〗；
 *   ≥301 层固定 1 个【关羽的印信】；250~300 层 5% 掉【玄坛镇海套】；450~500 层 5% 掉【伽蓝纳祥套】
 * - 历史最高层可「快捷进入」：跳过之前层数，银两与掉落都按规则补算
 * - 本地 32 位 PHP 上限 21 亿，关羽血量 666 亿 / 自愈 376 亿无法用真实数值打穿；
 *   可用 player_kv「wcs_test_clear」=1 开启试炼场测试斩杀（仅用于验证掉落，可随时关闭）
 * PHP 5.6
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';

class WucaiTrial
{
    const DTX        = 95;
    const MAX_FLOOR  = 500;
    const NPC_ID     = 31200;   // 每层战斗共用编号（npc_def 500 行的 legacy_id 都指向它）
    const NPC_OLD    = 31120;   // 旧原型编号，保留兼容
    const SET_XT     = 101;     // 玄坛镇海套
    const SET_JL     = 102;     // 伽蓝纳祥套
    const ITEM_JINDOU = 9322;   // 〖金豆〗
    const ITEM_CI    = 11084;   // 【关羽的印信】（>=301 层固定掉落，兑换凭证）

    const JI        = 500000000; // 5 亿
    const GUAN_MIN  = 301;       // 关羽起始层

    /* ---------------- 每日刷新 ---------------- */
    public static function today()
    {
        return date('Y-m-d');
    }

    /** 跨日懒重置：当日进度清零，历史最高纪录与当日快捷标记保留 */
    public static function sync($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return;
        $d = PlayerDb::get($pid, 'wcs_day', '');
        if ($d !== self::today()) {
            PlayerDb::set($pid, 'wcs_day', self::today());
            PlayerDb::set($pid, 'wcs_tmax', '0');   // 当日已通关最高层
            PlayerDb::set($pid, 'wcs_cur', '1');    // 当日可战层
            // 跨日仍在塔内的，送回十字街头，避免停在旧层继续打（必须从第1层起）
            if (class_exists('iniFile')) {
                $ini = new iniFile('ache/' . $pid . '/user.ini');
                if ((int)$ini->getItem('地图坐标', 'x') === self::DTX) {
                    $ini->updItem('地图坐标', array('x' => 1, 'y' => 0));
                }
            }
        }
    }

    /** 历史最高层（跨天保留） */
    public static function record($pid)
    {
        self::sync($pid);
        $r = (int)PlayerDb::get($pid, 'wcs_record', '0');
        if ($r < 0) $r = 0;
        if ($r > self::MAX_FLOOR) $r = self::MAX_FLOOR;
        return $r;
    }

    /** 当日已通关最高层 */
    public static function todayMax($pid)
    {
        self::sync($pid);
        $r = (int)PlayerDb::get($pid, 'wcs_tmax', '0');
        if ($r < 0) $r = 0;
        if ($r > self::MAX_FLOOR) $r = self::MAX_FLOOR;
        return $r;
    }

    /** 当日可战层（击杀后自动 +1） */
    public static function cur($pid)
    {
        self::sync($pid);
        $c = (int)PlayerDb::get($pid, 'wcs_cur', '1');
        if ($c < 1) $c = 1;
        if ($c > self::MAX_FLOOR) $c = self::MAX_FLOOR;
        return $c;
    }

    public static function isTowerNpc($id)
    {
        $id = (int)$id;
        return $id === self::NPC_ID || $id === self::NPC_OLD;
    }

    /** 玩家当前是否站在武财神试炼场地图内（dtx=95）。 */
    public static function onTowerMap($pid = 0)
    {
        if (!$pid) $pid = isset($GLOBALS['wjid']) ? (int)$GLOBALS['wjid'] : 0;
        if ($pid <= 0) return false;
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        return (int)$ini->getItem('地图坐标', 'x') === self::DTX;
    }

    /** 当前所在层：优先按地图坐标（95,y），否则取 wcs_cur */
    public static function currentFloor($pid = 0)
    {
        if (!$pid) $pid = isset($GLOBALS['wjid']) ? (int)$GLOBALS['wjid'] : 0;
        if ($pid <= 0) return 1;
        $f = 0;
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $x = (int)$ini->getItem('地图坐标', 'x');
        $y = (int)$ini->getItem('地图坐标', 'y');
        if ($x === self::DTX && $y >= 0 && $y < self::MAX_FLOOR) $f = $y + 1;
        if ($f < 1) $f = self::cur($pid);
        if ($f < 1) $f = 1;
        if ($f > self::MAX_FLOOR) $f = self::MAX_FLOOR;
        return $f;
    }

    /** 32 位 PHP 无法容纳 >2.1e9 的整数，这里统一用定点字符串保存大数 */
    public static function num($v)
    {
        if (is_string($v) && preg_match('/^\d+$/', $v)) return $v;
        return sprintf('%.0f', (float)$v);
    }

    /* ---------------- 怪物数值 ---------------- */
    /** 各层属性（atk/def/matk 用单值战斗，区间下限供「查看」页展示） */
    public static function stats($floor)
    {
        $f = (int)$floor;
        if ($f < 1) $f = 1;
        if ($f > self::MAX_FLOOR) $f = self::MAX_FLOOR;
        if ($f <= 300) {
            return array(
                'name'     => '武财神赵公明',
                'lv'       => 300,
                'hp'       => self::num(15888888888),
                'atk_min'  => 88888888, 'atk_max'  => 99999999,
                'def_min'  => 11111111, 'def_max'  => 11111111,
                'matk_min' => 0,        'matk_max' => 5,
                'heal'     => self::num(18888888 + ($f - 1) * 50000000),
                'boss'     => 'zhaogongming',
            );
        }
        return array(
            'name'     => '武财神关羽',
            'lv'       => 500,
            'hp'       => self::num(66666666666),
            'atk_min'  => 99999991, 'atk_max'  => 99999999,
            'def_min'  => 15555551, 'def_max'  => 15555555,
            'matk_min' => 0,        'matk_max' => 1,
            'heal'     => self::num(17777777 + ($f - self::GUAN_MIN) * 188888888),
            'boss'     => 'guanyu',
        );
    }

    /** 重伤削减后的自愈量（重伤为百分比，0~100） */
    public static function healValue($pid, $floor)
    {
        $st = self::stats($floor);
        $zs = (int)PlayerDb::get((int)$pid, 'zs_pct', '0');
        if ($zs < 0) $zs = 0;
        if ($zs > 100) $zs = 100;
        $v = (float)$st['heal'] * (100 - $zs) / 100;
        $v = $v > 0 ? round($v) : 0;
        return self::num($v);
    }

    /** 试炼场测试斩杀开关（player_kv wcs_test_clear=1）；只用于本地验证掉落，可随时设 0 关闭 */
    public static function testClear($pid)
    {
        return (int)PlayerDb::get((int)$pid, 'wcs_test_clear', '0') === 1;
    }

    /* ---------------- 进入 / 快捷 ---------------- */
    /**
     * 进入指定层：允许 1 层、当日当前层、当日下一层、历史最高层（重打）
     * @return string ok|too_high|none
     */
    public static function enter($pid, $floor)
    {
        $pid = (int)$pid;
        $floor = (int)$floor;
        if ($floor < 1) $floor = 1;
        if ($floor > self::MAX_FLOOR) $floor = self::MAX_FLOOR;
        self::sync($pid);
        $cur = self::cur($pid);
        $tm  = self::todayMax($pid);
        $rec = self::record($pid);
        $ok = (($floor === 1 && $tm < 1) || $floor === $cur || $floor === $tm + 1 || ($rec >= 1 && $floor === $rec && $tm < $rec));
        if (!$ok) return 'too_high';
        $ini = new iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => self::DTX, 'y' => $floor - 1));
        PlayerDb::set($pid, 'wcs_cur', (string)$floor);
        return 'ok';
    }

    /**
     * 快捷进入历史最高层：补算前面层数的银两与掉落（按各层规则逐层掷骰）；每天一次
     * @return array|string
     */
    public static function quickEnter($pid)
    {
        $pid = (int)$pid;
        self::sync($pid);
        $rec = self::record($pid);
        if ($rec < 1) return 'none';
        if (self::todayMax($pid) >= 1) return 'used'; // 今天已经开打，不再支持快捷跳层（避免重复结算前面层）
        if (PlayerDb::get($pid, 'wcs_skip', '0') === self::today() . '|' . $rec) {
            return 'used';
        }
        $lines = array();
        $silver = 0;
        $drops = array('jindou' => 0, 'ci' => 0, 'items' => array());
        for ($i = 1; $i <= $rec - 1; $i++) {
            $silver += self::JI * ($i + 1);
            $drops = self::mergeDrops($drops, self::rollDrops($i)); // 跳层也要按规则补掉落
        }
        $silverTxt = '0';
        if ($silver > 0) {
            $silverTxt = self::num($silver);
            PlayerDb::addSilver($pid, $silverTxt);
        }
        foreach (self::grantDrops($pid, $drops) as $l) $lines[] = $l;
        PlayerDb::set($pid, 'wcs_skip', self::today() . '|' . $rec);
        PlayerDb::set($pid, 'wcs_cur', (string)$rec);
        $ini = new iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => self::DTX, 'y' => $rec - 1));
        return array(
            'floor'  => $rec,
            'from'   => 1,
            'to'     => $rec - 1,
            'silver' => $silverTxt,
            'lines'  => $lines,
            'drops'  => $drops,
        );
    }

    /** 击杀下一层：把位置移到 cur 层 */
    public static function gotoNext($pid)
    {
        return self::enter($pid, self::cur($pid));
    }

    /* ---------------- 击杀结算 ---------------- */
    /** @return array 结算文本行 */
    public static function onKill($pid, $floor)
    {
        $pid = (int)$pid;
        $floor = (int)$floor;
        if ($floor < 1) $floor = 1;
        if ($floor > self::MAX_FLOOR) $floor = self::MAX_FLOOR;
        static $__doneFloors = array();
        if (isset($__doneFloors[$floor])) return array();
        $__doneFloors[$floor] = true;
        self::sync($pid);
        $lines = array();
        if ($floor > self::record($pid)) PlayerDb::set($pid, 'wcs_record', (string)$floor);
        if ($floor > self::todayMax($pid)) PlayerDb::set($pid, 'wcs_tmax', (string)$floor);
        if ($floor < self::MAX_FLOOR) PlayerDb::set($pid, 'wcs_cur', (string)($floor + 1));
        // 击杀后直接把玩家挪到下一层：塔内没有上下出口，避免点了「返回游戏」被留在已清空的层
        if ($floor < self::MAX_FLOOR && class_exists('iniFile')) {
            $ini = new iniFile('ache/' . $pid . '/user.ini');
            $ini->updItem('地图坐标', array('x' => self::DTX, 'y' => $floor));
        }

        $silver = self::num(self::JI * ($floor + 1));
        PlayerDb::addSilver($pid, $silver);
        $lines[] = '银两+' . $silver;
        foreach (self::grantDrops($pid, self::rollDrops($floor)) as $l) $lines[] = $l;
        return $lines;
    }

    /**
     * 单层掉落（只掷骰，不落库）：金豆 / 关羽的印信 / 两套 5% 任一件
     * @return array('jindou'=>n,'ci'=>n,'items'=>array(itemId=>qty))
     */
    public static function rollDrops($floor)
    {
        $floor = (int)$floor;
        $d = array('jindou' => 0, 'ci' => 0, 'items' => array());
        if ($floor >= 201) $d['jindou'] = mt_rand(50, 100);
        if ($floor >= self::GUAN_MIN) $d['ci'] = 1;
        if ($floor >= 250 && $floor <= 300 && mt_rand(1, 1000) <= 5) {
            $id = 11500 + mt_rand(0, 5);
            $d['items'][$id] = (isset($d['items'][$id]) ? $d['items'][$id] : 0) + 1;
        }
        if ($floor >= 450 && $floor <= 500 && mt_rand(1, 1000) <= 5) {
            $id = 11506 + mt_rand(0, 5);
            $d['items'][$id] = (isset($d['items'][$id]) ? $d['items'][$id] : 0) + 1;
        }
        return $d;
    }

    /** 把 rollDrops 的结果发到背包，返回展示行 */
    public static function grantDrops($pid, $drops)
    {
        $pid = (int)$pid;
        $lines = array();
        if (!empty($drops['jindou'])) {
            if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::ITEM_JINDOU, (int)$drops['jindou'], 'wcs_trial', 'npc:' . self::NPC_ID) !== false)
                $lines[] = '得到〖金豆〗x' . (int)$drops['jindou'];
        }
        if (!empty($drops['ci'])) {
            if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::ITEM_CI, (int)$drops['ci'], 'wcs_trial', 'npc:' . self::NPC_ID) !== false)
                $lines[] = '得到【关羽的印信】x' . (int)$drops['ci'];
        }
        if (!empty($drops['items'])) {
            foreach ($drops['items'] as $id => $n) {
                if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $id, $n, 'wcs_trial', 'npc:' . self::NPC_ID) !== false)
                    $lines[] = '得到' . self::itemName($id) . 'x' . $n;
            }
        }
        return $lines;
    }

    /** 合并两次 rollDrops 结果 */
    public static function mergeDrops($a, $b)
    {
        $a['jindou'] = (isset($a['jindou']) ? $a['jindou'] : 0) + (isset($b['jindou']) ? $b['jindou'] : 0);
        $a['ci']     = (isset($a['ci']) ? $a['ci'] : 0)     + (isset($b['ci']) ? $b['ci'] : 0);
        if (empty($a['items'])) $a['items'] = array();
        if (!empty($b['items'])) foreach ($b['items'] as $id => $n) $a['items'][$id] = (isset($a['items'][$id]) ? $a['items'][$id] : 0) + $n;
        return $a;
    }

    public static function itemName($id)
    {
        $d = ItemDb::def($id);
        return $d ? $d['name'] : ('物品' . $id);
    }

    /* ---------------- 套装：伽蓝广纳 ---------------- */
    /** 是否穿齐 6 件伽蓝纳祥套 */
    public static function hasJialanSix($pid)
    {
        static $cache = array();
        $pid = (int)$pid;
        if (isset($cache[$pid])) return $cache[$pid];
        $n = 0;
        foreach (ItemDb::equipped($pid) as $r) if ((int)$r['set_id'] === self::SET_JL) $n++;
        $cache[$pid] = ($n >= 6);
        return $cache[$pid];
    }

    /** 伽蓝广纳：伤害 5% 转银两；打武财神再 +10% */
    public static function jialanSilver($pid, $isTower)
    {
        if (!self::hasJialanSix($pid)) return array(0, '');
        $dmg = (float)PlayerDb::get($pid, 'glnx_dmg', '0');
        if ($dmg <= 0) return array(0, '');
        $rate = $isTower ? 0.055 : 0.05;
        $silver = (int)floor($dmg * $rate);
        PlayerDb::set($pid, 'glnx_dmg', '0');
        if ($silver <= 0) return array(0, '');
        $silver = self::num($silver);
        PlayerDb::addSilver($pid, $silver);
        return array($silver, '伽蓝广纳：伤害 ' . self::num($dmg) . ' 转化为银两+' . $silver . ($isTower ? '（打武财神 +10%）' : ''));
    }

    /** 累计战斗伤害（sh04 调用） */
    public static function addBattleDamage($pid, $dmg)
    {
        $pid = (int)$pid;
        $dmg = (float)$dmg;
        if ($pid <= 0 || $dmg <= 0) return;
        if (!self::hasJialanSix($pid)) return;
        $now = (float)PlayerDb::get($pid, 'glnx_dmg', '0');
        PlayerDb::set($pid, 'glnx_dmg', (string)($now + $dmg));
    }

    public static function resetBattleDamage($pid)
    {
        PlayerDb::set((int)$pid, 'glnx_dmg', '0');
    }

    /** 页面内用「返回游戏」链接（cmd 2） */
    public static function sceneLink($pid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        return "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid={$a1}'>返回游戏</a><br/>";
    }
}
