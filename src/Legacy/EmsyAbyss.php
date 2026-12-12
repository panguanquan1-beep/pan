<?php
require_once __DIR__ . '/wan.php';

/**
 * 噩梦深渊（官方 2026-11-24 实测）。PHP 5.6
 * 虚拟地图 dtx=142；双龙桥沿用已有 105,0。
 */
require_once __DIR__ . '/EmsyAbyssData.php';
if (!class_exists('PlayerDb', false)) {
    class_exists('PlayerDb');
}

if (!class_exists('BigQty', false)) {
    class_exists('BigQty');
}

class EmsyAbyss
{
    const DTX = 142;
    const SLQ_DTX = 105;
    const DTY_PATH0 = 0;
    const DTY_PATH1 = 1;
    const DTY_PATH2 = 2;
    const DTY_VALLEY = 3;
    const DTY_FLOOR1 = 4; // floor N => 3+N
    const ENTER_SILVER = 50000000;
    const ENTER_LINGSHI = 30;
    const JX_BRIDGE_SILVER = 20000;
    const BACK_SILVER = 50000;
    const EX_DAN_SILVER = 1000000000000; // 一兆
    const EX_DAN_HEART = 1000;
    const EX_PUNCH_SILVER = 10000000000; // 100亿
    const EX_PUNCH_HEART = 50;

    /** 自然日（Asia/Shanghai 0 点切换），与用户时区一致。 */
    public static function today()
    {
        $tz = function_exists('date_default_timezone_get') ? @date_default_timezone_get() : '';
        if ($tz !== 'Asia/Shanghai' && class_exists('DateTimeZone')) {
            $dt = new DateTime('now', new DateTimeZone('Asia/Shanghai'));
            return $dt->format('Y-m-d');
        }
        return date('Y-m-d');
    }

    /**
     * 跨日懒重置：清空已通关层进度，每天必须从第一层打起。
     * 不改灵气/修炼/祝福等非层数字段，不发明奖励。
     * 若角色还停在挑战层二层及以上，送回第一层。
     */
    public static function sync($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        if (!class_exists('PlayerDb', false)) return false;
        $today = self::today();
        $d = (string)PlayerDb::get($pid, 'fb_emsy_day', '');
        if ($d === $today) return false;
        PlayerDb::set($pid, 'fb_emsy_day', $today);
        PlayerDb::set($pid, 'fb_emsy_cleared', '');
        self::sendToFloor1($pid);
        return true;
    }

    public static function sendToFloor1($pid)
    {
        $pid = (int)$pid;
        $xy = self::readMapXY($pid);
        if ($xy === null) return;
        if ((int)$xy[0] !== self::DTX) return;
        $fl = self::floorOf($xy[1]);
        if ($fl <= 1) return;
        self::warp($pid, self::DTX, self::dtyOfFloor(1));
    }

    private static function readMapXY($pid)
    {
        global $iniFile;
        if (isset($iniFile) && is_object($iniFile) && method_exists($iniFile, 'getItem')) {
            $ix = $iniFile->getItem('地图坐标', 'x');
            $iy = $iniFile->getItem('地图坐标', 'y');
            if ($ix !== '' && $ix !== null) {
                return array((int)$ix, (int)$iy);
            }
        }
        if (isset($GLOBALS['dtx']) && $GLOBALS['dtx'] !== '' && $GLOBALS['dtx'] !== null) {
            return array((int)$GLOBALS['dtx'], isset($GLOBALS['dty']) ? (int)$GLOBALS['dty'] : 0);
        }
        if (class_exists('iniFile')) {
            $path = 'ache/' . (int)$pid . '/user.ini';
            if (class_exists('DbIniStore', false) || is_file($path)) {
                $ini = new iniFile($path);
                $ix = $ini->getItem('地图坐标', 'x');
                $iy = $ini->getItem('地图坐标', 'y');
                if ($ix !== '' && $ix !== null) {
                    return array((int)$ix, (int)$iy);
                }
            }
        }
        return null;
    }

    public static function isZone($dtx)
    {
        return (int)$dtx === self::DTX;
    }

    public static function floorOf($dty)
    {
        $dty = (int)$dty;
        if ($dty >= self::DTY_FLOOR1 && $dty <= self::DTY_FLOOR1 + 143) {
            return $dty - self::DTY_FLOOR1 + 1;
        }
        return 0;
    }

    public static function dtyOfFloor($n)
    {
        return self::DTY_FLOOR1 + (int)$n - 1;
    }

    public static function inChallenge($dtx, $dty)
    {
        return self::isZone($dtx) && self::floorOf($dty) > 0;
    }

    public static function row($n)
    {
        $all = EmsyAbyssData::floors();
        return isset($all[(int)$n]) ? $all[(int)$n] : null;
    }

    public static function midFloor($mid)
    {
        $mid = (int)$mid;
        foreach (EmsyAbyssData::floors() as $n => $r) {
            if (isset($r['mid']) && (int)$r['mid'] === $mid) return (int)$n;
        }
        return 0;
    }

    public static function isCleared($pid, $n)
    {
        self::sync((int)$pid);
        $raw = (string)PlayerDb::get((int)$pid, 'fb_emsy_cleared', '');
        if ($raw === '') return false;
        $want = (string)(int)$n;
        foreach (explode(',', $raw) as $p) {
            if ($p === $want) return true;
        }
        return false;
    }

    public static function markCleared($pid, $n)
    {
        $n = (int)$n;
        self::sync((int)$pid);
        if ($n < 1 || self::isCleared($pid, $n)) return;
        $raw = (string)PlayerDb::get((int)$pid, 'fb_emsy_cleared', '');
        $parts = $raw === '' ? array() : explode(',', $raw);
        $parts[] = (string)$n;
        PlayerDb::set((int)$pid, 'fb_emsy_cleared', implode(',', $parts));
    }

    public static function lingqi($pid)
    {
        return BigQty::compat(PlayerDb::get((int)$pid, 'fb_emsy_lingqi', '0'));
    }

    public static function lingqiStr($pid)
    {
        return BigQty::norm(PlayerDb::get((int)$pid, 'fb_emsy_lingqi', '0'));
    }

    /**
     * 灵气累计曲线（宽松锚点，取整好看，不卡死某一精确值）：
     *   S(n) = 150n + 3(n^5 − n)/2000
     * 即第 1 层 150 点，后面用五次项抬升，越往后增幅越大。
     * 取整后：S(1)=150，S(100) 约 1500 万，S(144) 约 9290 万。
     * 高于 144 层用同一公式顺延。
     */
    const LINGQI_START_R = 150;
    const LINGQI_ANCHOR_N = 144;
    const LINGQI_POLY = 5;
    const LINGQI_NUM = 3;
    const LINGQI_DEN = 2000;

    private static $lingqiR = null;
    private static $lingqiS = null;
    private static $lingqiBuilt = 0;

    /** 测试用：清掉层数灵气序列缓存。 */
    public static function resetLingqiSeqForTest()
    {
        self::$lingqiR = null;
        self::$lingqiS = null;
        self::$lingqiBuilt = 0;
    }

    public static function lingqiCumReal($n)
    {
        $n = (int)$n;
        if ($n <= 0) return 0.0;
        $nf = (float)$n;
        return self::LINGQI_START_R * $nf + self::LINGQI_NUM * (pow($nf, self::LINGQI_POLY) - $nf) / self::LINGQI_DEN;
    }

    public static function maxFloor()
    {
        if (class_exists('EmsyAbyssData', false) && method_exists('EmsyAbyssData', 'floors')) {
            $all = EmsyAbyssData::floors();
            if (is_array($all) && $all) {
                return (int)max(array_keys($all));
            }
        }
        return self::LINGQI_ANCHOR_N;
    }

    private static function lingqiRoundPos($x)
    {
        if ($x < 0) $x = 0.0;
        return (int)floor($x + 0.5);
    }

    /**
     * 由连续凸曲线取整：单层整数、至少 1 点、严格递增、二阶差分非降。
     * 不做贴死某一累计值的复杂校正。144 层以后用同一公式顺延。
     */
    public static function ensureLingqiSeq($upto = 0)
    {
        $need = (int)$upto;
        if ($need < self::LINGQI_ANCHOR_N) $need = self::LINGQI_ANCHOR_N;
        if (self::$lingqiR !== null && self::$lingqiBuilt >= $need) return;
        $r = array(0);
        $prev = 0;
        for ($n = 1; $n <= $need; $n++) {
            $ideal = self::lingqiRoundPos(self::lingqiCumReal($n) - self::lingqiCumReal($n - 1));
            if ($ideal < 1) $ideal = 1;
            if ($n > 1 && $ideal <= $prev) $ideal = $prev + 1;
            if ($n >= 3) {
                $dprev = $r[$n - 1] - $r[$n - 2];
                if (($ideal - $r[$n - 1]) < $dprev) $ideal = $r[$n - 1] + $dprev;
            }
            $r[$n] = $ideal;
            $prev = $ideal;
        }
        $S = array(0);
        for ($n = 1; $n <= $need; $n++) {
            $S[$n] = $S[$n - 1] + $r[$n];
        }
        self::$lingqiR = $r;
        self::$lingqiS = $S;
        self::$lingqiBuilt = $need;
    }

    public static function lingqiOfFloor($n)
    {
        $n = (int)$n;
        if ($n < 1) return 0;
        self::ensureLingqiSeq($n);
        return isset(self::$lingqiR[$n]) ? (int)self::$lingqiR[$n] : 0;
    }

    public static function lingqiCum($n)
    {
        $n = (int)$n;
        if ($n <= 0) return 0;
        self::ensureLingqiSeq($n);
        return isset(self::$lingqiS[$n]) ? (int)self::$lingqiS[$n] : 0;
    }

    public static function addLingqi($pid, $amt)
    {
        $pid = (int)$pid;
        $amt = BigQty::norm($amt);
        if ($pid <= 0 || BigQty::cmp($amt, '1') < 0) return 0;
        $cur = self::lingqiStr($pid);
        PlayerDb::set($pid, 'fb_emsy_lingqi', BigQty::add($cur, $amt));
        return BigQty::compat($amt);
    }

    public static function clearLingqi($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return;
        PlayerDb::set($pid, 'fb_emsy_lingqi', '0');
    }

    /**
     * 深渊区域内死亡才清灵气（dtx=142）。不改层数进度，不在下线/退出/VIP重置/跨日时调用。
     * 返回是否在深渊内并已清零。
     */
    public static function onPlayerDeath($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        $xy = self::readMapXY($pid);
        if ($xy === null) return false;
        if (!self::isZone($xy[0])) return false;
        self::clearLingqi($pid);
        return true;
    }

    /**
     * 当日/当次进度里每层只发一次（与 fb_emsy_cleared 同步）。
     * 跨日或 VIP 重置清空层数后，再通关可再发。返回本次发放点数，未发则 0。
     */
    public static function tryAwardFloor($pid, $n)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if ($pid <= 0 || $n < 1) return 0;
        if (self::isCleared($pid, $n)) return 0;
        $amt = self::lingqiOfFloor($n);
        self::markCleared($pid, $n);
        if ($amt < 1) return 0;
        return self::addLingqi($pid, $amt);
    }

    /** 没有守关怪的层（如 144 层）在抵达时发放一次。 */
    public static function maybeAwardBosslessFloor($pid, $fl, $row)
    {
        $pid = (int)$pid;
        $fl = (int)$fl;
        if ($pid <= 0 || $fl < 1 || !is_array($row)) return 0;
        if (!empty($row['mid']) || !empty($row['boss'])) return 0;
        return self::tryAwardFloor($pid, $fl);
    }

    /**
     * 噩梦深渊权益只按回馈中心已领取的最高档判断（含旧字段 ruyi_vip_lv）。
     * 积分够了但没领、以及无关的 vip / vip_level 字段，都不算。
     */
    public static function vip($pid)
    {
        $pid = (int)$pid;
        if (class_exists('RuyiDb', false) && method_exists('RuyiDb', 'getVipLevel')) {
            return (int)RuyiDb::getVipLevel($pid);
        }
        $fromKv = 0;
        if (class_exists('PlayerDb', false)) {
            $fromKv = (int)PlayerDb::get($pid, 'ruyi_vip_lv', '0');
            $s = (string)PlayerDb::get($pid, 'ruyi_tier_claimed', '');
            $fromClaim = 0;
            if ($s !== '') {
                foreach (explode(',', $s) as $p) {
                    $n = (int)$p;
                    if ($n > $fromClaim) $fromClaim = $n;
                }
            }
            return ($fromClaim > $fromKv) ? $fromClaim : $fromKv;
        }
        return 0;
    }

    /** 〖小灵石包〗单次/批量打开：官方详情「使用可以获得8-15个灵石！」 */
    public static function smallPackLingshiRange()
    {
        return array(8, 15);
    }

    /** 〖灵石包〗官方详情：「使用可以获得15-25个灵石！」 */
    public static function packLingshiRange()
    {
        return array(15, 25);
    }

    public static function rollLingshi($min, $max)
    {
        $min = (int)$min;
        $max = (int)$max;
        if ($min > $max) {
            $t = $min;
            $min = $max;
            $max = $t;
        }
        return mt_rand($min, $max);
    }

    /** gift 的 use_effect 字符串，发的是〖灵石〗（与深渊入场、阵营商店同一件）。 */
    public static function packUseEffect($packName, $lingshiId)
    {
        $lingshiId = (int)$lingshiId;
        if ($lingshiId <= 0) return '';
        if ($packName === '〖灵石包〗') {
            $r = self::packLingshiRange();
            return '{"items":"' . $lingshiId . ':' . $r[0] . '-' . $r[1] . '"}';
        }
        if ($packName === '〖小灵石包〗') {
            $r = self::smallPackLingshiRange();
            return '{"items":"' . $lingshiId . ':' . $r[0] . '-' . $r[1] . '"}';
        }
        return '';
    }

    /**
     * 补上〖灵石包〗/〖小灵石包〗的使用效果（详情原文已写出发〖灵石〗数量区间，
     * 入库时因「灵石」重名未写入）。只改效果为空的行，不改名、不改已有有效果的配置。
     * 无库或〖灵石〗不唯一时跳过，不编其它奖励。
     */
    public static function ensureLingshiPacks()
    {
        static $done = false;
        if ($done) return true;
        if (!function_exists('mysqli_report')) return false;
        // 不自动 require ItemDb，避免 CLI 测试误连库。背包使用页已加载 ItemDb。
        if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return false;
        $db = ItemDb::conn();
        if (!$db) return false;
        $ids = array();
        $st = $db->prepare('SELECT id FROM item_def WHERE name=?');
        if (!$st) return false;
        $nm = '〖灵石〗';
        $st->bind_param('s', $nm);
        $st->execute();
        $res = $st->get_result();
        while ($res && ($row = $res->fetch_assoc())) $ids[] = (int)$row['id'];
        $st->close();
        if (count($ids) !== 1) return false;
        $lingshiId = $ids[0];
        $packs = array('〖灵石包〗', '〖小灵石包〗');
        $okAll = true;
        foreach ($packs as $pname) {
            $eff = self::packUseEffect($pname, $lingshiId);
            if ($eff === '') {
                $okAll = false;
                continue;
            }
            $sql = "UPDATE item_def SET usable=1, effect_type='gift', use_effect=?, consume_on_use=1 WHERE name=? AND (effect_type IS NULL OR effect_type='' OR effect_type='0')";
            $ust = $db->prepare($sql);
            if (!$ust) {
                $okAll = false;
                continue;
            }
            $ust->bind_param('ss', $eff, $pname);
            if (!$ust->execute()) $okAll = false;
            $ust->close();
        }
        if (class_exists('ItemDb', false) && method_exists('ItemDb', 'clearDef')) {
            ItemDb::clearDef(0);
        }
        if ($okAll) $done = true;
        return $okAll;
    }

    public static function bindItemIds()
    {
        // 活站 FuliActive 没有静态 $ids（只有 itemIdByName）。直接写 FuliActive::$ids
        // 会 Fatal：「Access to undeclared static property」，扣费文案来不及输出，整页空白。
        if (!class_exists('FuliActive', false) || !property_exists('FuliActive', 'ids')) {
            return;
        }
        if (!is_array(FuliActive::$ids)) {
            FuliActive::$ids = array();
        }
        foreach (EmsyAbyssData::itemIds() as $n => $id) {
            if (!isset(FuliActive::$ids[$n])) FuliActive::$ids[$n] = $id;
        }
    }

    public static function fixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if ($pid > 0) {
            $didReset = self::sync($pid);
            if ($didReset && self::isZone($dtx) && self::floorOf($dty) > 1) {
                $dty = self::dtyOfFloor(1);
            }
        }
        if ($dtx === self::SLQ_DTX && $dty === 0) {
            self::fixSlq($loc, $pid);
            return;
        }
        if (!self::isZone($dtx)) return;
        if (!is_array($loc)) $loc = array();
        $prefix = '你当前拥有【' . BigQty::show(self::lingqi($pid)) . '】点灵气！';
        $loc['prefix'] = $prefix . "<br/>";
        $fl = self::floorOf($dty);
        if ($dty === self::DTY_PATH0 || $dty === self::DTY_PATH1 || $dty === self::DTY_PATH2) {
            $loc['name'] = '【步道】(危)';
            $loc['descr'] = '沿着裂龙河峡谷的一条步道，一直延伸，不见谷底~';
            $loc['desc'] = $loc['descr'];
            $loc['npcs'] = array();
            if ($dty === self::DTY_PATH0) {
                $loc['exits'] = array(
                    'up' => array('name' => '【双龙桥】', 'label' => '上:【双龙桥】', 'dtx' => self::SLQ_DTX, 'dty' => 0),
                    'down' => array('name' => '【步道】', 'label' => '下:【步道】', 'dtx' => self::DTX, 'dty' => self::DTY_PATH1),
                );
            } elseif ($dty === self::DTY_PATH1) {
                $loc['exits'] = array(
                    'up' => array('name' => '【步道】', 'label' => '上:【步道】', 'dtx' => self::DTX, 'dty' => self::DTY_PATH0),
                    'down' => array('name' => '【步道】', 'label' => '下:【步道】', 'dtx' => self::DTX, 'dty' => self::DTY_PATH2),
                );
            } else {
                $loc['exits'] = array(
                    'up' => array('name' => '【步道】', 'label' => '上:【步道】', 'dtx' => self::DTX, 'dty' => self::DTY_PATH1),
                    'down' => array('name' => '【噩梦深渊】', 'label' => '下:【噩梦深渊】', 'dtx' => self::DTX, 'dty' => self::DTY_VALLEY),
                );
            }
            return;
        }
        if ($dty === self::DTY_VALLEY) {
            $loc['name'] = '【噩梦深渊】(危)';
            $loc['descr'] = '这里便是裂龙河的谷底【噩梦深渊】，旁边流淌得熔岩更加证明这里是强者的地方！';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'up' => array('name' => '【步道】', 'label' => '上:【步道】', 'dtx' => self::DTX, 'dty' => self::DTY_PATH2),
            );
            $loc['npcs'] = array(
                array('id' => 'emsy_space', 'name' => '【扭曲的空间】（传送/兑换）', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
                array('id' => 'emsy_xiu', 'name' => '【深渊修炼台】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
                array('id' => 'emsy_zui', 'name' => '醉道士', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            );
            return;
        }
        $row = self::row($fl);
        if (!$row) return;
        $name = $row['title'];
        if (!empty($row['wei'])) $name .= '(危)';
        $loc['name'] = $name;
        $loc['descr'] = $row['desc'];
        $loc['desc'] = $row['desc'];
        $loc['exits'] = array();
        $loc['npcs'] = self::floorNpcs($pid, $row);
        $got = self::maybeAwardBosslessFloor($pid, $fl, $row);
        $loc['prefix'] = ($got > 0 ? ('得到' . $got . '点灵气<br/>') : '') . '你当前拥有【' . BigQty::show(self::lingqi($pid)) . '】点灵气！' . "<br/>";
    }

    public static function fixSlq(&$loc, $pid = 0)
    {
        if (!is_array($loc)) $loc = array();
        $loc['name'] = '【双龙桥】(危)';
        $loc['descr'] = '这里便是截教阐教势力交汇的地方，两条五爪金龙盘旋在桥的上空，据说真正的大侠会有幸在这里召唤一只五爪金龙~';
        $loc['desc'] = $loc['descr'];
        $loc['prefix'] = '你当前拥有【' . BigQty::show(self::lingqi($pid)) . '】点灵气！' . "<br/>";
        // 官方出口文案照抄；阐鸣山/截笛山地本轮未进，不造目的地（只显示文案，不给可走 to）
        $loc['exits'] = array();
        $loc['_emsy_exit_labels'] = array('左:阐鸣山(1,2)', '右:截笛山(1,2)');
        // 去掉共享 slq.php 占位「返回」天宫
        $loc['npcs'] = array(
            array('id' => 'emsy_guide', 'name' => '【阵营指南】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'emsy_mine', 'name' => '充满灵气的灵石矿', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'emsy_fate', 'name' => '★命运之试炼★（抽取）', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'emsy_bai', 'name' => '一见生财.白无常(区域传送)', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'emsy_hei', 'name' => '天下太平.黑无常(深渊传送)', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
        );
    }

    public static function floorNpcs($pid, $row)
    {
        $n = (int)$row['n'];
        $npcs = array();
        $cleared = ($n <= 143) ? self::isCleared($pid, $n) : true;
        if ($n === 144) {
            $npcs[] = array('id' => 'emsy_furnace_' . $n, 'name' => $row['furnace'], 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
            return $npcs;
        }
        if ($cleared) {
            if (!empty($row['entry'])) {
                $npcs[] = array('id' => 'emsy_next_' . $n, 'name' => $row['entry'], 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
            }
            $npcs[] = array('id' => 'emsy_furnace_' . $n, 'name' => $row['furnace'], 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        } else {
            // 141 层站桩名为【混沌贪鬼王】，开战/查看为【混沌贪鬼魔】
            $shown = !empty($row['scene_boss']) ? $row['scene_boss'] : $row['boss'];
            $npcs[] = array('id' => (int)$row['mid'], 'name' => $shown, 'cmd' => 772, 'color' => 'red', 'pos' => 'below_img');
            $npcs[] = array('id' => 'emsy_furnace_' . $n, 'name' => $row['furnace'], 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        }
        return $npcs;
    }

    public static function attachNpcs($npcs, $dtx, $dty, $pid)
    {
        if (!is_array($npcs)) $npcs = array();
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === self::SLQ_DTX && $dty === 0) {
            // fixLoc already set npcs; if MapStore also attached, replace with official list
            $dummy = array();
            self::fixSlq($dummy, $pid);
            return $dummy['npcs'];
        }
        if (!self::isZone($dtx)) return $npcs;
        $dummy = array();
        self::fixLoc($dummy, $dtx, $dty, $pid);
        if (!empty($dummy['npcs'])) return $dummy['npcs'];
        return $npcs;
    }

    /** 黄宝石三不在实测编号里。没有这一行时，击杀掉落会按名字找不到。 */
    private static function ensureYellowGem3()
    {
        if (!class_exists('TiangongItems', false)) class_exists('TiangongItems');
        if (!class_exists('TiangongItems', false) || !method_exists('TiangongItems', 'ensureName')) return;
        if (!class_exists('ItemDb', false)) class_exists('ItemDb');
        if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return;
        $db = ItemDb::conn();
        if ($db) TiangongItems::ensureName($db, '黄宝石三');
    }

    public static function onKill($pid, $monsterId, $dtx, $dty)
    {
        unset($dtx, $dty);
        $out = array('task' => array(), 'drops' => array());
        $n = self::midFloor($monsterId);
        if ($n < 1) return $out;
        $row = self::row($n);
        if (!$row) return $out;
        self::bindItemIds();
        self::ensureYellowGem3();
        $jie = \Hxxy\Module\Dungeon\EdgePay::kai()->zhiXing((int)$pid, function ($p) use ($pid, $n, $row) {
            $raw = $p->zhi((int)$pid, 'fb_emsy_cleared');
            $have = $raw === '' ? array() : explode(',', $raw);
            $already = in_array((string)(int)$n, $have, true);
            $hang = array();
            if (!$already) {
                $have[] = (string)(int)$n;
                $p->xie((int)$pid, 'fb_emsy_cleared', implode(',', $have));
                $got = self::lingqiOfFloor($n);
                if ($got > 0) {
                    $cur = $p->zhi((int)$pid, 'fb_emsy_lingqi');
                    if ($cur === '') $cur = '0';
                    $p->xie((int)$pid, 'fb_emsy_lingqi', function_exists('bcadd') ? bcadd($cur, (string)$got, 0) : (string)((int)$cur + $got));
                    $hang[] = '得到' . $got . '点灵气';
                }
            }
            foreach ($row['exp'] as $e) {
                $jing = $p->faJingYan((int)$pid, (int)$e);
                if (!$jing->ok) return $jing;
                foreach ($jing->hang as $line) $hang[] = $line;
            }
            foreach ($row['silver'] as $s) {
                $yin = $p->faYin((int)$pid, (int)$s);
                if (!$yin->ok) return $yin;
                $hang[] = '得到银两' . (int)$s . '两';
            }
            $vipLv = (int)$p->zhi((int)$pid, 'ruyi_vip_lv');
            if ($vipLv < 1) $vipLv = 1;
            if ($vipLv >= 18) { $multMin = 1; $multMax = 5; }
            elseif ($vipLv >= 13) { $multMin = 1; $multMax = 4; }
            elseif ($vipLv >= 8) { $multMin = 1; $multMax = 3; }
            elseif ($vipLv >= 3) { $multMin = 1; $multMax = 2; }
            else { $multMin = 1; $multMax = 1; }
            $dropMap = array();
            foreach ($row['drops'] as $d) {
                $nm = isset($d['name']) ? $d['name'] : '';
                if ($nm === '') continue;
                $dropMap[$nm] = max(1, (int)(isset($d['qty']) ? $d['qty'] : 1));
            }
            $ids = class_exists('EmsyAbyssData', false) ? EmsyAbyssData::itemIds() : array();
            $needLevels = array();
            foreach ($dropMap as $nm => $qty) {
                unset($qty);
                if (preg_match('/^(红|黄|蓝)(水晶|宝石)([一二三四])$/u', $nm, $m)) $needLevels[$m[3]] = true;
                if (preg_match('/^(金刚石|佛印石|玄武石)([一二三四])$/u', $nm, $m)) $needLevels[$m[2]] = true;
            }
            foreach ($needLevels as $lv => $_) {
                foreach (array('红', '黄', '蓝') as $c) {
                    foreach (array('水晶', '宝石') as $t) {
                        $name = $c . $t . $lv;
                        // 实测表没有黄宝石三，编号表里也没有。同级宝石补全时单独补上。
                        if (!isset($dropMap[$name]) && (isset($ids[$name]) || $name === '黄宝石三')) $dropMap[$name] = 1;
                    }
                }
                foreach (array('金刚石', '佛印石', '玄武石') as $st) {
                    $name = $st . $lv;
                    if (!isset($dropMap[$name]) && isset($ids[$name])) $dropMap[$name] = 1;
                }
            }
            foreach ($dropMap as $nm => $baseQty) {
                if (mt_rand(1, 100) > 70) continue;
                $minQ = max(1, (int)floor($baseQty * 0.7));
                $maxQ = max($minQ, (int)ceil($baseQty * 1.3));
                $qty = mt_rand($minQ, $maxQ) * mt_rand($multMin, $multMax);
                if ($qty < 1) $qty = 1;
                $gei = $p->faMing((int)$pid, $nm, $qty, true);
                if (!$gei->ok) return $gei;
                foreach ($gei->hang as $line) $hang[] = $line;
            }
            return $p->cheng('ok', $hang);
        });
        $out['drops'] = $jie->hang;
        return $out;
    }

    public static function inspectHtml($mid)
    {
        $n = self::midFloor($mid);
        $row = $n ? self::row($n) : null;
        if (!$row || empty($row['inspect'])) return '';
        $i = $row['inspect'];
        $name = $row['boss'];
        $h = '';
        $h .= $name . "<br/>";
        $h .= '等级:' . $i['level'] . "级<br/>";
        $h .= '体力:' . $i['hp'][0] . '/' . $i['hp'][1] . "<br/>";
        $h .= '攻击:' . $i['atk'][0] . '-' . $i['atk'][1] . "<br/>";
        $h .= '防御:' . $i['def'][0] . '-' . $i['def'][1] . "<br/>";
        $h .= '魔攻:' . $i['matk'][0] . '-' . $i['matk'][1] . "<br/>";
        $h .= '独立攻击:' . $i['iatk'] . "<br/>";
        $h .= '独立防御:' . $i['idef'] . "<br/>";
        $h .= '自愈量：' . $i['regen'] . "<br/>";
        $h .= '攻击元素:' . $i['atk_elem'] . "<br/>";
        $h .= '防御元素:' . $i['def_elem'] . "<br/>";
        return $h;
    }

    public static function openFightHtml($mid)
    {
        $n = self::midFloor($mid);
        $row = $n ? self::row($n) : null;
        if (!$row) return '';
        $name = $row['boss'];
        $q = $row['quote'] ? ($name . ':' . $row['quote']) : '';
        $tags = '';
        if (!empty($row['tags'])) {
            foreach ($row['tags'] as $t) $tags .= '[' . $t . ']';
        }
        $hp = isset($row['open_hp']) ? $row['open_hp'] : (isset($row['inspect']['hp'][0]) ? $row['inspect']['hp'][0] : 0);
        $h = '';
        if ($q !== '') $h .= $q . "<br/>";
        $h .= $name . $tags . "<br/>";
        $h .= 'HP:' . $hp . "<br/>";
        return $h;
    }

    public static function takeSilver($pid, $n)
    {
        $n = (int)$n;
        if ($n <= 0) return false;
        if (class_exists('PlayerDb', false) && isset(PlayerDb::$silver)) {
            if (PlayerDb::$silver < $n) return false;
            PlayerDb::$silver -= $n;
            return true;
        }
        // 银两在 all_yl。旧 CurrencyDb 已去掉，这里直接扣背包，余额不够时 legacyAdjust 返回 false。
        if (!class_exists('BagService', false)) class_exists('BagService');
        return \Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $n, 'bag') !== false;
    }

    public static function consumeLingshi($pid, $n)
    {
        self::bindItemIds();
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'consumeNamed')) {
            return FubenAlign::consumeNamed($pid, '〖灵石〗', BigQty::norm($n), 'emsy', 'enter');
        }
        $ids = EmsyAbyssData::itemIds();
        if (class_exists('ItemDb', false) && isset($ids['〖灵石〗'])) {
            return ItemDb::consume($pid, $ids['〖灵石〗'], BigQty::norm($n), 'emsy', 'enter');
        }
        return false;
    }

    public static function qtyNamed($pid, $name)
    {
        self::bindItemIds();
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'qtyNamed')) {
            return FubenAlign::qtyNamed($pid, $name);
        }
        $ids = EmsyAbyssData::itemIds();
        if (class_exists('ItemDb', false) && isset($ids[$name])) {
            return ItemDb::qty($pid, $ids[$name]);
        }
        return 0;
    }

    public static function giveNamed($pid, $name, $qty)
    {
        self::bindItemIds();
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'giveNamed')) {
            return FubenAlign::giveNamed($pid, $name, BigQty::norm($qty), 'emsy', 'exchange');
        }
        $ids = EmsyAbyssData::itemIds();
        if (class_exists('ItemDb', false) && isset($ids[$name])) {
            return \Hxxy\Player\BagService::kai()->legacyGive($pid, $ids[$name], BigQty::norm($qty), 'emsy', 'exchange');
        }
        return false;
    }

    public static function warp($pid, $dtx, $dty)
    {
        if (function_exists('fb_warp')) {
            fb_warp($pid, $dtx, $dty);
            return;
        }
        global $iniFile;
        if (isset($iniFile) && is_object($iniFile)) {
            $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
        }
        $GLOBALS['dtx'] = (int)$dtx;
        $GLOBALS['dty'] = (int)$dty;
    }

    /** @return string html or null if not handled */
    public static function handle772($id, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $id = (string)$id;
        $pid = (int)$pid;
        self::ensureLingshiPacks();
        $didReset = ($pid > 0) ? self::sync($pid) : false;
        if ($didReset) {
            $needFloor1 = false;
            if (strpos($id, 'emsy_atk_') === 0 || strpos($id, 'emsy_view_') === 0 || strpos($id, 'emsy_next_') === 0 || strpos($id, 'emsy_go_') === 0) {
                $needFloor1 = true;
            } elseif (ctype_digit($id) && self::midFloor($id) && self::midFloor($id) > 1) {
                $needFloor1 = true;
            }
            if ($needFloor1) {
                self::warp($pid, self::DTX, self::dtyOfFloor(1));
                $h = "新的一天，噩梦深渊已从第一层重新开始。<br/>";
                return $h . self::landScene($pid, $wjid, self::DTX, self::dtyOfFloor(1));
            }
        }
        if (ctype_digit($id) && self::midFloor($id)) {
            return self::handleBossClick((int)$id, $pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_jx_bridge' || $id === 'emsy_xianzi_bridge') {
            return self::handleJxBridge($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_hei') return self::renderHei($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_enter_free') return self::handleEnterPath($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_space') return self::renderSpace($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_challenge') return self::handleChallenge($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_ex_dan') return self::handleExDan($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_ex_punch') return self::handleExPunch($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_xiu') return self::renderXiu($wjid, $a1, $cmid, $cdid, $clj, $npc, $pid);
        if ($id === 'emsy_zui') return self::renderZui($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_guide' || $id === 'emsy_mine' || $id === 'emsy_fate' || $id === 'emsy_bai') {
            return self::renderUnseenInner($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_smallpack') return self::handleSmallPack($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if (strpos($id, 'emsy_furnace_') === 0) {
            return self::renderFurnace($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_bless_qing') return self::handleBlessQing($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_bless_xi' || $id === 'emsy_bless_di') {
            // 成功文案未见，只回熔炉页，不编领取句
            return self::renderFurnace($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_reset_attr') {
            return '暂不可用<br/>' . self::renderFurnace($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'emsy_lq_store') return self::renderLingqiStoreForm($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_lq_store_do') return self::handleLingqiStoreDo($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_lq_take') {
            // 提取页未见
            return self::renderFurnace($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (strpos($id, 'emsy_vipreset_') === 0) return self::handleVipReset($pid, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'emsy_back') return self::handleBack($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if (strpos($id, 'emsy_next_') === 0) {
            $n = (int)substr($id, strlen('emsy_next_'));
            return self::handleNext($pid, $n, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (strpos($id, 'emsy_go_') === 0) {
            $n = (int)substr($id, strlen('emsy_go_'));
            return self::landScene($pid, $wjid, self::DTX, self::dtyOfFloor($n));
        }
        if (strpos($id, 'emsy_atk_') === 0 || strpos($id, 'emsy_view_') === 0) {
            $mid = (int)substr($id, strrpos($id, '_') + 1);
            if (strpos($id, 'emsy_view_') === 0) {
                $h = self::inspectHtml($mid);
                if (class_exists('FubenAlign', false)) {
                    $h .= FubenAlign::plainLink('返回战斗', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
                }
                return $h;
            }
            return self::handleBossClick($mid, $pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return null;
    }

    private static function afterWarp($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        // 层间传送后直接落入目标场景，不再出只有「继续」的空白中间页。
        $dtx = isset($GLOBALS['dtx']) ? (int)$GLOBALS['dtx'] : self::DTX;
        $dty = isset($GLOBALS['dty']) ? (int)$GLOBALS['dty'] : 0;
        return self::landScene((int)$wjid, $wjid, $dtx, $dty);
    }

    /** 不足提示页：官方同类页有「返回游戏」，不另加未见的「返回场景」。 */
    private static function backGame($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'plainLink')) {
            return FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '0') . "<br/>";
        }
        return '';
    }

    /**
     * 扣费后直接落到目标场景（官方进入挑战：银两/灵石提示后即是一层，无「继续」中间页）。
     * 必须走 fb_go_scene，把 $a1/$cmid 等引进场景页，否则页面空白。
     */
    private static function landScene($pid, $wjid, $dtx, $dty)
    {
        self::warp($pid, $dtx, $dty);
        if (function_exists('fb_go_scene')) {
            ob_start();
            fb_go_scene($wjid, (int)$dtx, (int)$dty);
            return ob_get_clean();
        }
        return '';
    }

    public static function handleJxBridge($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (!self::takeSilver($pid, self::JX_BRIDGE_SILVER)) {
            return '<font color=black>银两不足！</font><br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h = '<font color=black>银两-20000</font><br/>';
        return $h . self::landScene($pid, $wjid, self::SLQ_DTX, 0);
    }

    public static function renderHei($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = "【双龙桥】<br/>";
        $h .= "人生确随无常，黑白对之。故黑白无常！黑者恶之，白者善之，善恶之分乃无常之有常也！以此理方可对之！<br/>";
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('〖小灵石包〗兑换〖灵石〗（批量）', 772, 'emsy_smallpack', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= '攻击黑无常(深渊传送)<br/>';
            $h .= "黑无常:谁在世间作恶，我就带走他！<br/>";
            $h .= "要移动到那个区域？<br/>";
            $h .= FubenAlign::plainLink('【噩梦深渊】(免费)', 772, 'emsy_enter_free', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= "=====================<br/>";
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function handleEnterPath($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        return self::landScene($pid, $wjid, self::DTX, self::DTY_PATH0);
    }

    public static function renderSpace($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $nm = self::playerNick($wjid);
        $h = $nm . "你准备好了吗？【噩梦深渊】得挑战即将开启！<br/>";
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('【进入噩梦深渊挑战】', 772, 'emsy_challenge', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= "==============<br/>";
            $h .= FubenAlign::plainLink('【金尊仙丹】（噩梦）兑换（一兆银两，【噩梦之心】x1000）', 772, 'emsy_ex_dan', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('〖强化打孔器〗兑换（100亿银两，【噩梦之心】x50）', 772, 'emsy_ex_punch', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= "=======<br/>";
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    private static function playerNick($wjid)
    {
        $wjid = (int)$wjid;
        $n = '';
        if (class_exists('PlayerDb', false)) {
            $n = (string)PlayerDb::get($wjid, 'nick', '');
            if ($n === '') $n = (string)PlayerDb::get($wjid, 'name', '');
            if ($n === '' && method_exists('PlayerDb', 'char')) {
                $row = PlayerDb::char($wjid);
                if (is_array($row)) {
                    if (!empty($row['name'])) $n = (string)$row['name'];
                    elseif (!empty($row['username'])) $n = (string)$row['username'];
                }
            }
        }
        if ($n === '' && class_exists('iniFile', false)) {
            $zt = 'ache/' . $wjid . '/zt.ini';
            if (is_file($zt)) {
                $z = new iniFile($zt);
                $try = $z->getItem('玩家信息', '玩家名字');
                if ($try !== '' && $try !== null && $try !== false) $n = (string)$try;
            }
            if ($n === '' && isset($GLOBALS['iniFile']) && is_object($GLOBALS['iniFile'])) {
                $try = $GLOBALS['iniFile']->getItem('玩家信息', '玩家名字');
                if ($try !== '' && $try !== null && $try !== false) $n = (string)$try;
            }
        }
        return $n;
    }

    public static function handleChallenge($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        self::sync($pid);
        if (self::qtyNamed($pid, '〖灵石〗') < self::ENTER_LINGSHI) {
            return '〖灵石〗不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!self::takeSilver($pid, self::ENTER_SILVER)) {
            return '<font color=black>银两不足！</font><br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!self::consumeLingshi($pid, self::ENTER_LINGSHI)) {
            // 银两已扣，尽量不走到这里；若到了仍提示
            return '〖灵石〗不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h = '<font color=black>银两-50000000</font><br/>';
        $h .= '失去〖灵石〗x30<br/>';
        return $h . self::landScene($pid, $wjid, self::DTX, self::dtyOfFloor(1));
    }

    public static function handleExDan($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (self::qtyNamed($pid, '【噩梦之心】') < self::EX_DAN_HEART) {
            return '【噩梦之心】不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!self::takeSilver($pid, self::EX_DAN_SILVER)) {
            return '<font color=black>银两不足！</font><br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'consumeNamed')) {
            FubenAlign::consumeNamed($pid, '【噩梦之心】', self::EX_DAN_HEART, 'emsy', 'ex_dan');
        }
        self::giveNamed($pid, '【仙尊金丹】（噩梦）', 1);
        $h = "兑换成功！<br/>";
        $h .= '<font color=black>银两-1000000000000</font><br/>';
        $h .= '失去【噩梦之心】x1000<br/>';
        $h .= '得到【仙尊金丹】（噩梦）x1<br/>';
        $h .= self::renderSpace($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function handleExPunch($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (self::qtyNamed($pid, '【噩梦之心】') < self::EX_PUNCH_HEART) {
            return '【噩梦之心】不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!self::takeSilver($pid, self::EX_PUNCH_SILVER)) {
            return '<font color=black>银两不足！</font><br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'consumeNamed')) {
            FubenAlign::consumeNamed($pid, '【噩梦之心】', self::EX_PUNCH_HEART, 'emsy', 'ex_punch');
        }
        self::giveNamed($pid, '〖强化打孔器〗', 1);
        $h = "兑换成功！<br/>";
        $h .= '<font color=black>银两-10000000000</font><br/>';
        $h .= '失去【噩梦之心】x50<br/>';
        $h .= '得到〖强化打孔器〗x1<br/>';
        $h .= self::renderSpace($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function renderXiu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $pid = 0)
    {
        // 本轮只见过分配页原文，加减效果未测，按页展示、不执行加点
        $hp = (int)PlayerDb::get((int)$pid, 'fb_emsy_xiu_hp', '0');
        $df = (int)PlayerDb::get((int)$pid, 'fb_emsy_xiu_def', '0');
        $ak = (int)PlayerDb::get((int)$pid, 'fb_emsy_xiu_atk', '0');
        $mk = (int)PlayerDb::get((int)$pid, 'fb_emsy_xiu_matk', '0');
        $left = (int)PlayerDb::get((int)$pid, 'fb_emsy_xiu_left', '0');
        $total = $hp + $df + $ak + $mk;
        $h = "可以在这里分配你的深渊修炼点数<br/>";
        $h .= '你共有深渊修炼点数:' . $total . '点+1<br/>';
        $h .= '当前剩余' . $left . "点重置<br/>";
        $h .= '血之强化:' . $hp . "点+1|+50(下一级效果hp+625)<br/>";
        $h .= '防之强化:' . $df . "点+1|+50(下一级效果防御+500)<br/>";
        $h .= '攻之强化:' . $ak . "点+1|+50(下一级效果攻击+400)<br/>";
        $h .= '魔之强化:' . $mk . "点+1|+50(下一级效果魔攻+375)<br/>";
        $h .= "强化效果:<br/>";
        $h .= 'hp+' . ($hp * 0) . "<br/>"; // 未测加点，效果值只用当前已分配页见过的算法：防御+1550000 当 3100 点时 => 每点防御+500
        $h .= '防御+' . ($df * 500) . "<br/>";
        $h .= '攻击+' . ($ak * 400) . "<br/>";
        $h .= '魔攻+' . ($mk * 375) . "<br/>";
        // 血之：下一级 hp+625，页上「hp+0」对应 0 点，按 625/点展示已有点数效果（未点击验证，仅与页上下一级文案一致）
        // 上面 hp 行先按 0 点官方页；若有点数则按 625
        $h = str_replace('hp+0', 'hp+' . ($hp * 625), $h);
        $h .= "===============<br/>";
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function renderZui($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = "【噩梦深渊】<br/>";
        $h .= "仗剑红尘已是癫，有酒平步上青天。<br/>";
        $h .= "游星戏斗弄日月，醉卧云端笑人间。<br/>";
        $h .= "9级法宝锻造升级〖金豆〗<br/>";
        $h .= "【高级法宝升级锻造】<br/>";
        $h .= "攻击醉道士<br/>";
        $h .= "醉道士:酒~我要酒~<br/>";
        $h .= "=====================<br/>";
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function renderUnseenInner($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = '';
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function renderFurnace($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = '';
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('重置属性状态！', 772, 'emsy_reset_attr', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= "这里可以使用道具兑换强力祝福！<br/>";
            $h .= FubenAlign::plainLink('领取深渊祝福轻语（HP上限+250000）！', 772, 'emsy_bless_qing', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('灵气储存', 772, 'emsy_lq_store', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . '|';
            $h .= FubenAlign::plainLink('灵气提取', 772, 'emsy_lq_take', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('领取深渊祝福细语（HP上限+700000）！', 772, 'emsy_bless_xi', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('领取深渊祝福低语（HP上限+2000000）！', 772, 'emsy_bless_di', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('【返回双龙桥】(5万两)', 772, 'emsy_back', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            foreach (array(10, 13, 15, 17, 19, 21) as $v) {
                $h .= FubenAlign::plainLink('【噩梦深渊】重置', 772, 'emsy_vipreset_' . $v, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . '（VIP' . $v . "以上，每日一次）<br/>";
            }
            $h .= "======<br/>";
            $h .= FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function handleBlessQing($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        PlayerDb::set($pid, 'fb_emsy_bless_qingyu', '1');
        $h = "你已经领取了轻语祝福，HP上线提升250000点，该状态将一直持续到死亡/离开阵营区域、帐号完全离线！<br/>";
        $h .= self::renderFurnace($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function renderLingqiStoreForm($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cur = self::lingqi($pid);
        $stored = BigQty::show(PlayerDb::get($pid, 'fb_emsy_lingqi_stored', '0'));
        $vip = self::vip($pid);
        $h = '你当前有' . $cur . "点灵气，请输入需要储存的灵气！<br/>";
        $h .= "灵气储存会有20%的损耗，一万点灵气起存！<br/>";
        $h .= '最多储存3亿灵气+你的VIP等级x1亿，你当前已储存' . $stored . "灵气！<br/>";
        $h .= "储存数量:<br/>";
        return $h;
    }

    public static function handleLingqiStoreDo($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        // 本轮只测到空/错输入 -> 输入错误！
        return "输入错误！<br/>" . (class_exists('FubenAlign', false) ? FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>" : '');
    }

    public static function vipResetTiers()
    {
        return array(10, 13, 15, 17, 19, 21);
    }

    public static function vipResetDayKey($need)
    {
        return 'fb_emsy_vipreset_' . (int)$need . '_day';
    }

    public static function handleVipReset($pid, $id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $need = (int)substr($id, strlen('emsy_vipreset_'));
        $allow = array();
        foreach (self::vipResetTiers() as $t) $allow[$t] = 1;
        $vip = self::vip($pid);
        if (!isset($allow[$need]) || $vip < $need) {
            // 参考号已领回馈不足时：VIP10以上玩家才能使用此权益！
            $show = isset($allow[$need]) ? $need : 10;
            return 'VIP' . $show . "以上玩家才能使用此权益！<br/>" . (class_exists('FubenAlign', false) ? FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>" : '');
        }
        $today = self::today();
        $key = self::vipResetDayKey($need);
        $used = (string)PlayerDb::get((int)$pid, $key, '');
        if ($used === $today) {
            return '今日已经使用过此权益！<br/>' . (class_exists('FubenAlign', false) ? FubenAlign::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>" : '');
        }
        // 与跨日懒重置相同：只清层数进度并送回第一层，不改灵气/修炼/祝福，不发明奖励。
        // 六档各自每日一次，互不占用；回馈到 VIP21 以上（如 V22）一天共可重置 6 次。
        PlayerDb::set((int)$pid, $key, $today);
        PlayerDb::set((int)$pid, 'fb_emsy_cleared', '');
        self::sendToFloor1($pid);
        $h = "【噩梦深渊】已重置，请从第一层重新开始。<br/>";
        return $h . self::landScene($pid, $wjid, self::DTX, self::dtyOfFloor(1));
    }

    /**
     * 双龙桥黑无常「〖小灵石包〗兑换〖灵石〗（批量）」：按详情每个打开 8-15 个〖灵石〗，一次打开背包里全部。
     */
    public static function handleSmallPack($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $pid = (int)$pid;
        $qty = self::qtyNamed($pid, '〖小灵石包〗');
        if ($qty < 1) {
            return '〖小灵石包〗不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $range = self::smallPackLingshiRange();
        $got = '0';
        $times = BigQty::compat($qty);
        if (!is_int($times) || $times < 1) $times = 0;
        for ($i = 0; $i < $times; $i++) {
            $got = BigQty::add($got, self::rollLingshi($range[0], $range[1]));
        }
        $ok = false;
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'consumeNamed')) {
            $ok = FubenAlign::consumeNamed($pid, '〖小灵石包〗', $qty, 'emsy', 'smallpack');
        } elseif (class_exists('ItemDb', false) && class_exists('EmsyAbyssData', false)) {
            $ids = EmsyAbyssData::itemIds();
            // 小灵石包可能不在层掉落表里，按精确名交给 ItemDb 之前先 bind
            self::bindItemIds();
            if (isset($ids['〖小灵石包〗'])) {
                $ok = ItemDb::consume($pid, $ids['〖小灵石包〗'], $qty, 'emsy', 'smallpack');
            }
        }
        if (!$ok) {
            return '〖小灵石包〗不足<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        self::giveNamed($pid, '〖灵石〗', $got);
        $h = '失去〖小灵石包〗x' . $qty . "<br/>";
        $h .= '得到〖灵石〗x' . BigQty::show($got) . "<br/>";
        $h .= self::renderHei($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function handleBack($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (!self::takeSilver($pid, self::BACK_SILVER)) {
            return '<font color=black>银两不足！</font><br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h = '<font color=black>银两-50000</font><br/>';
        return $h . self::landScene($pid, $wjid, self::SLQ_DTX, 0);
    }

    public static function handleNext($pid, $n, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $row = self::row($n);
        if (!$row || $n >= 144) return self::renderUnseenInner($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if (!empty($row['choice'])) {
            $n2 = $n + 1;
            $h = '';
            if (class_exists('FubenAlign', false)) {
                $h .= FubenAlign::plainLink('去【噩梦深渊' . self::cnFloor($n2) . '层】', 772, 'emsy_go_' . $n2, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
                $h .= FubenAlign::plainLink('去【噩梦深渊' . self::cnFloor($n) . '层】', 772, 'emsy_go_' . $n, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            }
            return $h;
        }
        return self::landScene($pid, $wjid, self::DTX, self::dtyOfFloor($n + 1));
    }

    public static function cnFloor($n)
    {
        $n = (int)$n;
        $cn = array('零','一','二','三','四','五','六','七','八','九');
        if ($n < 10) return $cn[$n];
        if ($n === 10) return '十';
        if ($n < 20) return '十' . $cn[$n - 10];
        if ($n < 100) {
            $t = (int)($n / 10); $o = $n % 10;
            return $cn[$t] . '十' . ($o ? $cn[$o] : '');
        }
        $h = (int)($n / 100); $r = $n % 100;
        $s = $cn[$h] . '百';
        if ($r === 0) return $s;
        if ($r < 10) return $s . '零' . $cn[$r];
        $t = (int)($r / 10); $o = $r % 10;
        if ($t === 1) $s .= '一十';
        else $s .= $cn[$t] . '十';
        if ($o) $s .= $cn[$o];
        return $s;
    }

    public static function handleBossClick($mid, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $n = self::midFloor($mid);
        // 点怪必须真正开战（官方一层 raw 00021 是战斗页：技能、自己、查看、逃跑）。
        // 以前只在 FubenAutoAtk 已被加载时才 startFight；xy772 派发前没 class_exists('FubenAutoAtk');
        if ($n && is_file($aa)) {
            require_once $aa;
        }
        if ($n && class_exists('FubenAutoAtk', false) && method_exists('FubenAutoAtk', 'startFight')) {
            FubenAutoAtk::startFight((int)$mid, $wjid);
            if (method_exists('FubenAutoAtk', 'fightStarted') && FubenAutoAtk::fightStarted()) {
                $h = method_exists('FubenAutoAtk', 'fightHtml') ? (string)FubenAutoAtk::fightHtml() : '';
                // 官方开战第一句是「【混沌螭吻】:来到这里，想死吗？」；活站 xy010 把台词注释掉了，这里按实录补回。
                $row = self::row($n);
                if ($row && !empty($row['quote']) && !empty($row['boss'])) {
                    $qline = $row['boss'] . ':' . $row['quote'];
                    if (strpos($h, $qline) === false) {
                        $h = $qline . "<br/>" . $h;
                    }
                }
                // 直接返回完整开战 HTML。若返回 __fight__，调用方再 echo fightHtml 会丢掉补上的台词。
                return $h !== '' ? $h : '__fight__';
            }
        }
        // 开战失败才退回说明，不再用只有「查看」的测试桩冒充开战页。
        $h = self::openFightHtml($mid);
        if (class_exists('FubenAlign', false)) {
            $h .= FubenAlign::plainLink('查看', 19, (int)$mid, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            $h .= FubenAlign::plainLink('逃跑', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        return $h;
    }

    public static function huichengBlock($dtx, $dty)
    {
        return self::inChallenge($dtx, $dty);
    }

    public static function huichengMessage()
    {
        return '散仙以上才能使用！或者当前地区不支持使用';
    }

    /** 通天塔：不再按原版摆怪、不再因打完三只出「进入下一层」 */
    public static function tttMobsCleared()
    {
        return true;
    }
}
