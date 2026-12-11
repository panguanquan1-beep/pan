<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

// 他人信息 / 排行榜 共用（只读，不加锁）
include_once("./Item/item_view.php");
class_exists('PlayerDb');

if (!function_exists('pv_info')) {
    /** 读取角色（Phase C：来自 DB player_char；首次缺失时从 ini 同步一次）。
     *  返回旧键名数组以兼容：玩家名字/性别/门派/等级/头衔/配偶名字/配偶id/帮派id/帮派名字/vip等级/官职，_stat = 计算后属性 */
    function pv_from_char($c)
    {
        if (!$c || empty($c['player_id'])) return null;
        $id = (int)$c['player_id'];
        $z = array('玩家名字' => $c['name'], '性别' => $c['sex'], '门派' => $c['menpai'], '等级' => $c['level'], '经验' => $c['exp'],
            '头衔' => $c['title'], '官职' => $c['guanzhi'], '配偶名字' => $c['spouse_name'], '配偶id' => $c['spouse_id'],
            '帮派id' => $c['country_id'], '帮派名字' => $c['country'], 'vip等级' => $c['vip'], '红' => $c['hp'], '蓝' => $c['mp']);
        $z['_stat'] = array('血' => $c['hp_max'], '蓝' => $c['mp_max'], '攻击' => $c['atk_min'], 'max攻击' => $c['atk_max'],
            '防御' => $c['def_min'], 'max防御' => $c['def_max'], '魔攻' => $c['mag_min'], 'max魔攻' => $c['mag_max'],
            '冰攻' => $c['atk_ice'], '火攻' => $c['atk_fire'], '雷攻' => $c['atk_thunder'], '冰防' => $c['def_ice'], '火防' => $c['def_fire'], '雷防' => $c['def_thunder']);
        $z['_id'] = $id;
        $z['_char'] = $c;
        return $z;
    }

    function pv_info($id)
    {
        $id = (int)$id;
        if ($id <= 0) return null;
        $c = PlayerDb::char($id);
        if (!$c && PlayerDb::syncChar($id)) $c = PlayerDb::char($id);
        return $c ? pv_from_char($c) : null;
    }

    function pv_menpai($n)
    {
        $m = array(1 => '将军府', 2 => '龙宫', 3 => '月宫', 4 => '方寸山', 5 => '普陀山');
        return isset($m[(int)$n]) ? $m[(int)$n] : '无门派';
    }

    /** 他人资料头衔：门派、等级、转职与本人状态页同一套，不使用入门称谓写死。 */
    function pv_touxian($p)
    {
        if (!is_array($p)) {
            return '';
        }
        $id = isset($p['_id']) ? (int)$p['_id'] : 0;
        $mp = isset($p['门派']) ? (int)$p['门派'] : 0;
        $lv = isset($p['等级']) ? (int)$p['等级'] : 1;
        $zz = isset($p['转职']) ? (int)$p['转职'] : 0;
        if ($id > 0 && class_exists('DbIniStore', false) && DbIniStore::fileExists('ache/' . $id . '/zt.ini')) {
            $ini = new iniFile('ache/' . $id . '/zt.ini');
            $imp = (int)$ini->getItem('玩家信息', '门派');
            $ilv = (int)$ini->getItem('玩家信息', '等级');
            $izz = (int)$ini->getItem('玩家信息', '转职');
            if ($imp > 0) {
                $mp = $imp;
            }
            if ($ilv > $lv) {
                $lv = $ilv;
            }
            if ($izz > $zz) {
                $zz = $izz;
            }
        }
        if ($id > 0 && class_exists('PlayerDb', false)) {
            $kv = (int)PlayerDb::get($id, 'zhuanzhi', '0');
            if ($kv < 3 && (int)PlayerDb::get($id, 'zz109', '0') >= 99) {
                $kv = 3;
            }
            if ($kv > $zz) {
                $zz = $kv;
            }
        }
        if ($lv < 1) {
            $lv = 1;
        }
        if (class_exists('\\Hxxy\\Module\\Menpai\\Gate', true)) {
            return \Hxxy\Module\Menpai\Gate::touxian($mp, $lv, $zz);
        }
        return pv_menpai($mp);
    }

    function pv_all_ids()
    {
        $ids = PlayerDb::allIds();
        // 角色列表只使用 player_char 数据表，不再扫描 ache 玩家目录。
        sort($ids);
        return $ids;
    }

    /** 排行榜（参考 255_r 顺序）：key => array(名称, 指标, 显示条数)。国战资格=战力，25条；其它前3 */
    function pv_boards()
    {
        return array(
            1 => array('国战资格排行榜', 'zhanli', 25),
            2 => array('玩家攻击榜', 'max攻击', 3), 3 => array('玩家魔攻榜', 'max魔攻', 3), 4 => array('玩家生命榜', '血', 3),
            5 => array('玩家防御榜', 'max防御', 3), 6 => array('独立攻击榜', 'ind_atk', 3), 7 => array('迷人魅力榜', 'none', 3),
            8 => array('宠物生命榜', 'none', 3), 9 => array('宠物攻击榜', 'none', 3), 10 => array('宠物魔攻榜', 'none', 3),
            11 => array('宠物防御榜', 'none', 3), 12 => array('宠物独立榜', 'none', 3), 13 => array('独立防御榜', 'ind_def', 3),
        );
    }

    /** 战力 = 体力 + 攻击max + 防御max + 魔攻max + 15×(独立攻击+独立防御)（参考 zhanli_formula.md，残差0） */
    function zhanli($p, $totals = null)
    {
        $s = $p['_stat'];
        $g = function ($k) use ($s) { return isset($s[$k]) ? (string)(int)$s[$k] : '0'; };
        $t = is_array($totals) ? $totals : ItemDb::equipTotals($p['_id']);
        $indAtk = isset($t['ind_atk']) ? (int)$t['ind_atk'] : 0;
        $indDef = isset($t['ind_def']) ? (int)$t['ind_def'] : 0;
        $sum = bcadd(bcadd($g('血'), $g('max攻击')), bcadd($g('max防御'), $g('max魔攻')));
        return bcadd($sum, bcmul('15', (string)($indAtk + $indDef)));
    }

    function pv_metric($p, $key, $totals = null)
    {
        if ($key === 'zhanli') return zhanli($p, $totals);
        if ($key === 'none') return null;
        if ($key === 'ind_atk' || $key === 'ind_def') {
            $t = is_array($totals) ? $totals : ItemDb::equipTotals($p['_id']);
            return isset($t[$key]) ? (int)$t[$key] : 0;
        }
        if ($key === '等级') return (int)$p['等级'];
        return isset($p['_stat'][$key]) ? (int)$p['_stat'][$key] : 0;
    }

    /** 单个排行榜的前 N 行：array(玩家id, 名字, 指标字符串) */
    function pv_board_rows($k)
    {
        $boards = pv_boards();
        if (!isset($boards[$k])) {
            $k = 1;
        }
        $metric = $boards[$k][1];
        $limit = (int)$boards[$k][2];
        $rows = array();
        if ($metric === 'none') {
            return $rows;
        }
        $needEquip = ($metric === 'zhanli' || $metric === 'ind_atk' || $metric === 'ind_def');
        $totalsMap = $needEquip ? ItemDb::allEquipTotals() : array();
        $emptyT = $needEquip ? array_fill_keys(array_keys(ItemDb::$ATTRS), 0) : null;
        foreach (PlayerDb::allChars() as $c) {
            $p = pv_from_char($c);
            if (!$p) {
                continue;
            }
            $id = (int)$p['_id'];
            $t = $needEquip ? (isset($totalsMap[$id]) ? $totalsMap[$id] : $emptyT) : null;
            $rows[] = array($id, $p['玩家名字'], (string)pv_metric($p, $metric, $t));
        }
        usort($rows, function ($a, $b) { $c = bccomp($b[2], $a[2]); return $c ? $c : $a[0] - $b[0]; });
        return array_slice($rows, 0, $limit);
    }

    /** 玩家位置 "x,y"（ache/<id>/user.ini [地图坐标]） */
    function pv_pos($id)
    {
        $f = 'ache/' . (int)$id . '/user.ini';
        if (!DbIniStore::isFile($f)) return '';
        $a = @DbIniStore::parseIniFile($f, true);
        return isset($a['地图坐标']) ? (int)@$a['地图坐标']['x'] . ',' . (int)@$a['地图坐标']['y'] : '';
    }
}
