<?php
/**
 * 仙魂套装升级线路（对照官方参考号记录复刻）
 * PHP 5.6：不用 ??、不用类型声明、函数调用参数末尾不加逗号
 */
class XianhunUpgrade
{
    const CMD = 809;

    public static function prestigeMap()
    {
        // 与 fqxy/wp/swxx.php 编号一致（14-19 为六国声望）
        return array(
            '夫妻声望' => 1,
            '将军府声望' => 2,
            '龙宫声望' => 3,
            '方寸山声望' => 4,
            '普陀山声望' => 5,
            '月宫声望' => 6,
            '恶魔广场声望' => 7,
            '西游声望' => 8,
            '宝象国声望' => 9,
            '乌鸡国声望' => 10,
            '天宫声望' => 11,
            '地府声望' => 12,
            '傲来国声望' => 13,
            '车迟国声望' => 14,
            '女儿国声望' => 15,
            '祭赛国声望' => 16,
            '朱紫国声望' => 17,
            '比丘国声望' => 18,
            '天法国声望' => 19,
        );
    }

    public static function missingPrestige()
    {
        return array();
    }

    public static function sites()
    {
        return array(
            'em' => array('dtx' => 70, 'dty' => 2, 'label' => '★仙魂套装升级★', 'steps' => array(1), 'legacy' => 0),
            'tg' => array('dtx' => 23, 'dty' => 0, 'label' => '天宫奖励兑换升级', 'steps' => array(2), 'legacy' => 30552),
            'bx' => array('dtx' => 25, 'dty' => 12, 'label' => '巨灵套装升级', 'steps' => array(3, 5), 'legacy' => 0),
            'df' => array('dtx' => 22, 'dty' => 2, 'label' => '巨灵套装升级', 'steps' => array(4), 'legacy' => 0),
            'wj' => array('dtx' => 26, 'dty' => 22, 'label' => '巨灵套装升级', 'steps' => array(6), 'legacy' => 0),
            'cc' => array('dtx' => 27, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(7, 8), 'legacy' => 0),
            'ne' => array('dtx' => 28, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(9), 'legacy' => 0),
            'js' => array('dtx' => 29, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(10), 'legacy' => 0),
            'zz' => array('dtx' => 30, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(11), 'ex' => 'jt', 'legacy' => 0),
            'bq' => array('dtx' => 60, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(12), 'ex' => 'zy', 'legacy' => 0),
            'tf' => array('dtx' => 61, 'dty' => 0, 'label' => '师门套装升级', 'steps' => array(13), 'ex' => 'sy', 'legacy' => 0),
        );
    }

    public static function schools()
    {
        return array(
            'jjf' => array('name' => '将军府', 'mpp' => 1, 'prefix' => '元帅'),
            'lg' => array('name' => '龙宫', 'mpp' => 2, 'prefix' => '龙王'),
            'fcs' => array('name' => '方寸山', 'mpp' => 4, 'prefix' => '天尊'),
        );
    }

    public static function slotChain()
    {
        // 每格：array(name, level_req or 0)
        return array(
            2 => array(
                array('〖仙魂战甲〗', 47),
                array('【刑天铁甲】', 56),
                array('【巨灵☆宝甲】', 85),
                array('【巨灵★宝甲】', 90),
                array('【☆巨灵宝甲☆】', 100),
                array('【巨灵宝甲】', 105),
                array('【巨灵宝甲】', 110),
            ),
            3 => array(
                array('〖仙魂头盔〗', 47),
                array('【旱魃鬼面】', 58),
                array('【巨灵☆头盔】', 85),
                array('【巨灵★头盔】', 90),
                array('【☆巨灵头盔☆】', 100),
                array('【巨灵头盔】', 105),
                array('【巨灵头盔】', 110),
            ),
            4 => array(
                array('〖仙魂战靴〗', 47),
                array('【神皇之靴】', 58),
                array('【巨灵☆战靴】', 85),
                array('【巨灵★战靴】', 90),
                array('【☆巨灵战靴☆】', 100),
                array('【巨灵战靴】', 105),
                array('【巨灵战靴】', 110),
            ),
            5 => array(
                array('〖仙魂守护〗', 47),
                array('【共工护符】', 58),
                array('【巨灵☆护符】', 78),
                array('【巨灵★护符】', 90),
                array('【☆巨灵护符☆】', 100),
                array('【巨灵护符】', 105),
                array('【巨灵护符】', 110),
            ),
            6 => array(
                array('〖仙魂之怒〗', 47),
                array('【祝融戒指】', 58),
                array('【巨灵☆项链】', 78),
                array('【巨灵★项链】', 90),
                array('【☆巨灵项链☆】', 100),
                array('【巨灵项链】', 105),
                array('【巨灵项链】', 110),
            ),
        );
    }

    public static function schoolPiece($school, $slot, $tier)
    {
        // $tier: 1=115 ... 7=155
        $parts = array(
            'jjf' => array(
                2 => '战甲', 3 => '战盔', 4 => '战靴', 5 => '护符', 6 => '项链',
            ),
            'lg' => array(
                2 => '锦袍', 3 => '锦冠', 4 => '锦靴', 5 => '护符', 6 => '项链',
            ),
            'fcs' => array(
                2 => '云袍', 3 => '云髻', 4 => '云靴', 5 => '护符', 6 => '项链',
            ),
        );
        $prefix = array('jjf' => '元帅', 'lg' => '龙王', 'fcs' => '天尊');
        if (!isset($parts[$school][$slot])) return '';
        $rom = array(1 => 'Ⅰ', 2 => 'Ⅱ', 3 => 'Ⅲ', 4 => 'Ⅳ', 5 => 'Ⅴ', 6 => 'Ⅵ', 7 => 'Ⅶ');
        $name = '【' . $prefix[$school] . $parts[$school][$slot];
        // 将军府 115 级本地录入时没有「Ⅰ」后缀
        if ($school === 'jjf' && (int)$tier === 1) {
            return $name . '】';
        }
        return $name . $rom[(int)$tier] . '】';
    }

    public static function schoolLevel($tier)
    {
        $m = array(1 => 115, 2 => 120, 3 => 125, 4 => 135, 5 => 139, 6 => 150, 7 => 155);
        return isset($m[(int)$tier]) ? $m[(int)$tier] : 0;
    }

    public static function stepDef($n)
    {
        $all = self::stepDefs();
        return isset($all[(int)$n]) ? $all[(int)$n] : null;
    }

    public static function stepDefs()
    {
        $yi = 100000000;
        $common90 = array(
            array('item', '【食尸鬼之皮】', 1),
            array('item', '【剥皮鬼之皮】', 1),
            array('item', '【炼尸宝石】', 1),
            array('item', '【白骨靴】', 1),
            array('item', '【白骨项链】', 1),
            array('item', '【祭祀之帽】', 1),
            array('item', '〖苍白内丹〗', 10),
            array('item', '〖黄澄内丹〗', 10),
        );
        $common105 = array(
            array('item', '【魔化石】', 10),
            array('item', '【黑熊宝石】', 1),
            array('item', '【妖将合金】', 1),
            array('item', '【锻造图】', 1),
            array('item', '【鹿角手镯】', 1),
            array('item', '【黄袍之刃】', 1),
            array('item', '【妖怪令牌】', 1),
        );
        // 第 6 步按部位不同材料
        $mat6 = array(
            2 => array(array('item', '【玉片衣】', 8), array('item', '【火红毛皮】', 8), array('item', '【黑晶】', 8)),
            3 => array(array('item', '【天香碧玉竹】', 8), array('item', '【骷髅头】', 8)),
            4 => array(array('item', '【拨地鼠筋】', 8), array('item', '【银犀角】', 8), array('item', '【金犀角】', 8)),
            5 => array(array('item', '【猩红石】', 8), array('item', '【玄铁手镯】', 8)),
            6 => array(array('item', '【淡黄狐尾】', 8), array('item', '【金精】', 8)),
        );
        return array(
            1 => array(
                'title' => '仙魂 → 56',
                'from_idx' => 0, 'to_idx' => 1, 'school_tier' => 0,
                'mat' => array(
                    array('item', '〖仙魂印记〗', 1),
                    array('sw', '恶魔广场声望', 150000),
                ),
                'bean' => 0, 'silver' => 0,
            ),
            2 => array(
                'title' => '→ 巨灵☆ 85',
                'from_idx' => 1, 'to_idx' => 2, 'school_tier' => 0,
                'mat' => array(
                    array('item', '〖仙魂印记〗', 1),
                    array('item', '〖灵石〗', 88),
                ),
                'bean' => 0, 'silver' => 0,
            ),
            3 => array(
                'title' => '→ 巨灵★ 90',
                'from_idx' => 2, 'to_idx' => 3, 'school_tier' => 0,
                'mat' => array_merge(array(array('silver', '银两', 15 * $yi)), $common90),
                'bean' => 0, 'silver' => 15 * $yi,
            ),
            4 => array(
                'title' => '→ ☆巨灵☆ 100',
                'from_idx' => 3, 'to_idx' => 4, 'school_tier' => 0,
                'mat' => array(
                    array('silver', '银两', 15 * $yi),
                    array('item', '【引魄】', 3),
                    array('item', '【勾魂】', 3),
                    array('item', '〖厉鬼符文〗', 3),
                    array('sw', '地府声望', 100000),
                ),
                'bean' => 0, 'silver' => 15 * $yi,
            ),
            5 => array(
                'title' => '→ 巨灵 105',
                'from_idx' => 4, 'to_idx' => 5, 'school_tier' => 0,
                'mat' => array_merge(
                    array(
                        array('silver', '银两', 15 * $yi),
                        array('sw', '宝象国声望', 1000000),
                    ),
                    $common105
                ),
                'bean' => 0, 'silver' => 15 * $yi,
            ),
            6 => array(
                'title' => '→ 巨灵 110',
                'from_idx' => 5, 'to_idx' => 6, 'school_tier' => 0,
                'mat' => array(array('sw', '乌鸡国声望', 300000)),
                'mat_by_slot' => $mat6,
                'bean' => 0, 'silver' => 0,
            ),
            7 => array(
                'title' => '→ 师门套装 115',
                'from_idx' => 6, 'to_idx' => -1, 'school_tier' => 1, 'need_school' => 1,
                'mat' => array(
                    array('item', '【千年寒冰】', 10),
                    array('item', '【紫色结晶】', 15),
                    array('item', '【紫色精华】', 15),
                    array('item', '【魔化石】', 30),
                    array('sw', '车迟国声望', 1000000),
                ),
                'bean' => 5, 'silver' => 0,
            ),
            8 => array(
                'title' => '→ 师门Ⅱ',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 2, 'from_school_tier' => 1,
                'mat' => array(
                    array('item', '【千年寒冰】', 10),
                    array('item', '【紫色结晶】', 15),
                    array('item', '【紫色精华】', 15),
                    array('item', '【魔化石】', 30),
                    array('sw', '车迟国声望', 1000000),
                ),
                'bean' => 10, 'silver' => 0,
            ),
            9 => array(
                'title' => '→ 130',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 3, 'from_school_tier' => 2,
                'mat' => array(
                    array('item', '【水玉】', 5),
                    array('item', '〖破碎的水玉〗', 15),
                    array('item', '【紫色结晶】', 10),
                    array('item', '【紫色精华】', 10),
                    array('item', '【魔化石】', 30),
                    array('sw', '女儿国声望', 500000),
                    array('silver', '银两', 100 * $yi),
                ),
                'bean' => 10, 'silver' => 100 * $yi,
            ),
            10 => array(
                'title' => '→ 135',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 4, 'from_school_tier' => 3,
                'mat' => array(
                    array('item', '【金砂丹】', 7),
                    array('item', '【天晶】', 5),
                    array('item', '【紫色结晶】', 10),
                    array('item', '【紫色精华】', 10),
                    array('item', '【魔化石】', 30),
                    array('sw', '祭赛国声望', 500000),
                    array('silver', '银两', 500 * $yi),
                ),
                'bean' => 20, 'silver' => 500 * $yi,
            ),
            11 => array(
                'title' => '→ 139',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 5, 'from_school_tier' => 4,
                'mat' => array(array('item', '【九天陨铁】', 1)),
                'bean' => 0, 'silver' => 0,
            ),
            12 => array(
                'title' => '→ 150',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 6, 'from_school_tier' => 5,
                'mat' => array(array('item', '【炙焰灵珠】', 1)),
                'bean' => 0, 'silver' => 0,
            ),
            13 => array(
                'title' => '→ 155',
                'from_idx' => -1, 'to_idx' => -1, 'school_tier' => 7, 'from_school_tier' => 6,
                'mat' => array(array('item', '【神陨石】', 1)),
                'bean' => 0, 'silver' => 0,
            ),
        );
    }

    public static function exchanges()
    {
        $yi = 100000000;
        return array(
            'jt' => array(
                'item' => '【九天陨铁】',
                'label' => '兑换【九天陨铁】',
                'sw' => '朱紫国声望',
                'sw_qty' => 5000000,
                'silver' => 5000 * $yi,
            ),
            'zy' => array(
                'item' => '【炙焰灵珠】',
                'label' => '兑换【炙焰灵珠】',
                'sw' => '比丘国声望',
                'sw_qty' => 5000000,
                'silver' => 5000 * $yi,
            ),
            'sy' => array(
                'item' => '【神陨石】',
                'label' => '兑换【神陨石】',
                'sw' => '天法国声望',
                'sw_qty' => 5000000,
                'silver' => 10000 * $yi,
            ),
        );
    }

    /* ---------------- 物品查找（按名字，不写死 id） ---------------- */

    public static function findItemId($name, $levelReq = 0)
    {
        $name = (string)$name;
        $levelReq = (int)$levelReq;
        // 0448：『灵石』【灵石】〖灵石〗是三种物品，按全名查找，禁止跨括号回退。
        $hasBracket = (preg_match('/^[『【〖]/u', $name) && preg_match('/[』】〗]$/u', $name));
        if ($hasBracket) {
            $uniq = array($name);
        } else {
            $bare = $name;
            $cands = array($name, $bare, '【' . $bare . '】', '〖' . $bare . '〗');
            $uniq = array();
            foreach ($cands as $c) {
                if ($c !== '' && !in_array($c, $uniq, true)) $uniq[] = $c;
            }
        }
        if (!class_exists('ItemDb', false)) {
            $p = dirname(__DIR__) . '/lib/ItemDb.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('ItemDb', false)) return 0;
        $ph = implode(',', array_fill(0, count($uniq), '?'));
        $types = str_repeat('s', count($uniq));
        $params = $uniq;
        $sql = 'SELECT id,name,level_req FROM item_def WHERE enabled=1 AND name IN (' . $ph . ')';
        if ($levelReq > 0) {
            $sql .= ' AND level_req=?';
            $types .= 'i';
            $params[] = $levelReq;
        }
        // 同名优先：完全匹配的名字，其次较晚录入的 id
        $sql .= ' ORDER BY id DESC';
        $rows = self::q($sql, $types, $params);
        if (!$rows) return 0;
        foreach ($rows as $r) {
            if ($r['name'] === $name) return (int)$r['id'];
        }
        return (int)$rows[0]['id'];
    }

    public static function itemName($id)
    {
        if (!class_exists('ItemDb', false)) {
            $p = dirname(__DIR__) . '/lib/ItemDb.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('ItemDb', false)) return '';
        $d = ItemDb::def((int)$id);
        return $d && !empty($d['name']) ? $d['name'] : '';
    }

    private static function q($sql, $types, $params)
    {
        if (!class_exists('ItemDb', false)) return array();
        $db = ItemDb::conn();
        $st = $db->prepare($sql);
        if (!$st) return array();
        if ($types !== '' && $params) {
            $bind = array($types);
            foreach ($params as $k => $v) $bind[] = &$params[$k];
            call_user_func_array(array($st, 'bind_param'), $bind);
        }
        $st->execute();
        $res = $st->get_result();
        $out = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) $out[] = $row;
        }
        $st->close();
        return $out;
    }

    /* ---------------- 链接协议（与现有 cmd 登记方式一致） ---------------- */

    public static function link($label, $npcv, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $color)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = self::CMD;
        $npc[] = $npcv;
        $c = $color !== '' ? $color : 'blue';
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color={$c}>{$label}</font></a>";
    }

    public static function plainLink($text, $page, $npcv, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $accesskey)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $npcv;
        $ak = ($accesskey !== '') ? (" accesskey='" . $accesskey . "'") : '';
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'{$ak}>{$text}</a>";
    }

    public static function echoBack($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo self::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '0') . "<br/>";
        echo self::plainLink('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    }

    /* ---------------- 场景 / NPC 入口 ---------------- */

    public static function renderSceneLinks($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!class_exists('FactionCamp', false)) {
            $__fc = dirname(__FILE__) . '/FactionCamp.php';
            if (is_file($__fc)) require_once $__fc;
        }
        if (class_exists('FactionCamp', false) && FactionCamp::skipXianhunTgLink($dtx, $dty)) {
            return;
        }
        foreach (self::sites() as $key => $site) {
            if ((int)$site['dtx'] === $dtx && (int)$site['dty'] === $dty) {
                echo self::link($site['label'], 's_' . $key, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                if (!empty($site['ex'])) {
                    $ex = self::exchanges();
                    $ek = $site['ex'];
                    if (isset($ex[$ek])) {
                        echo self::link($ex[$ek]['label'], 'x_' . $ek, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                    }
                }
            }
        }
    }

    public static function renderNpcMenu($legacy, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $legacy = (int)$legacy;
        foreach (self::sites() as $key => $site) {
            if ((int)$site['legacy'] === $legacy && $legacy > 0) {
                echo self::link($site['label'], 's_' . $key, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
    }

    /* ---------------- 页面 ---------------- */

    public static function renderPage($wjid, $npcc, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = (int)$wjid;
        $npcc = (string)$npcc;
        if (!class_exists('ItemDb', false)) {
            $p = dirname(__DIR__) . '/lib/ItemDb.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('CurrencyDb', false)) {
            $p = dirname(__DIR__) . '/lib/CurrencyDb.php';
            if (is_file($p)) require_once $p;
        }

        if (!class_exists('TiangongReward', false)) {
            $__tr = dirname(__FILE__) . '/TiangongReward.php';
            if (is_file($__tr)) require_once $__tr;
        }
        if (class_exists('TiangongReward', false) && TiangongReward::handle809($wjid, $npcc, $a1, $cmid, $cdid, $clj, $npc)) {
            return;
        }
        if (strpos($npcc, 's_') === 0) {
            self::renderSite((string)substr($npcc, 2), $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'x_') === 0) {
            self::renderExchange((string)substr($npcc, 2), $wjid, $a1, $cmid, $cdid, $clj, $npc, false);
            return;
        }
        if (strpos($npcc, 'dx_') === 0) {
            self::renderExchange((string)substr($npcc, 3), $wjid, $a1, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        if (strpos($npcc, 'u_') === 0) {
            self::doFromArg((string)substr($npcc, 2), $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'emup_') === 0) {
            self::handleEmUpgrade((int)substr($npcc, 5), $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if ($npcc === 'emex_bean5' || $npcc === 'emex_swyj') {
            self::handleEmMarkExchange($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        echo '<font color=black>没有这个升级入口！</font><br/>';
        self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /** 官方对照页文案用『』，物品名仍是 〖仙魂印记〗 / 〖金豆〗 */
    const EM_MARK_ID = 10122;
    const GOLD_BEAN_ID = 9322;

    public static function officialEmPieces()
    {
        return array(
            2 => '升级仙魂战甲（恶魔广场声望15万，『仙魂印记』x1）',
            3 => '升级仙魂头盔（恶魔广场声望15万，『仙魂印记』x1）',
            4 => '升级仙魂战靴（恶魔广场声望15万，『仙魂印记』x1）',
            5 => '升级仙魂守护（恶魔广场声望15万，『仙魂印记』x1）',
            6 => '升级仙魂之怒（恶魔广场声望15万，『仙魂印记』x1）',
        );
    }

    public static function renderEmOfficial($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>这里可以将原本的仙魂装备进行一次升级！</font><br/>';
        echo '<font color=black>(升级后56级可装备)</font><br/>';
        foreach (self::officialEmPieces() as $slot => $lab) {
            echo '<font color=black>' . $lab . '</font>' . self::link('兑换', 'emup_' . $slot, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        echo '---------------------------------<br/>';
        echo '<font color=black>『仙魂印记』x5（『金豆』x1）</font>' . self::link('兑换', 'emex_bean5', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>十万恶魔广场声望兑换『仙魂印记』</font>' . self::link('兑换', 'emex_swyj', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>（PS:可以在【状态】-【声望】查看到你现在拥有的声望，也可以在该页面使用『金豆』获取声望！）</font><br/>';
        echo '---------------------------------<br/>';
        echo self::plainLink('返回上一级', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        echo self::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '0') . "<br/>";
    }

    public static function handleEmUpgrade($slot, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $r = self::tryEmUpgrade((int)$wjid, (int)$slot);
        if (!empty($r['ok'])) {
            echo '<font color=black>恭喜你！升级' . htmlspecialchars($r['to'], ENT_QUOTES, 'UTF-8') . '成功</font><br/>';
            if (!empty($r['lost'])) {
                foreach ($r['lost'] as $line) {
                    echo '<font color=black>失去：' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                }
            }
        } else {
            echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        self::renderEmOfficial($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /**
     * 五件装备无论是否展示都可点兑换；真正升级仍检查对应底装和材料（声望 150000 + 印记 x1）。
     * 只用材料法，不用金豆升级装备。
     */
    public static function tryEmUpgrade($pid, $slot)
    {
        $pid = (int)$pid;
        $slot = (int)$slot;
        $names = array(
            2 => '〖仙魂战甲〗',
            3 => '〖仙魂头盔〗',
            4 => '〖仙魂战靴〗',
            5 => '〖仙魂守护〗',
            6 => '〖仙魂之怒〗',
        );
        if (!isset($names[$slot])) {
            return array('ok' => 0, 'msg' => '没有这个兑换。', 'to' => '', 'lost' => array());
        }
        $hit = null;
        foreach (self::eligibleRows($pid, 1) as $p) {
            if ((int)$p['slot'] === $slot) {
                $hit = $p;
                break;
            }
        }
        if (!$hit) {
            return array('ok' => 0, 'msg' => '你身上没有可升级的' . $names[$slot] . '。', 'to' => '', 'lost' => array());
        }
        return self::doUpgrade($pid, 1, (int)$hit['row']['id'], 'mat', '');
    }

    public static function handleEmMarkExchange($key, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $r = self::tryEmMarkExchange((int)$wjid, (string)$key);
        if (!empty($r['ok'])) {
            echo '<font color=black>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        } else {
            echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        self::renderEmOfficial($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /**
     * emex_bean5：1 金豆（9322）换 5 个〖仙魂印记〗（10122）
     * emex_swyj：100000 恶魔广场声望（swid=7）换 1 个〖仙魂印记〗
     */
    public static function tryEmMarkExchange($pid, $key)
    {
        $pid = (int)$pid;
        $key = (string)$key;
        $markId = self::findItemId('〖仙魂印记〗', 0);
        if ($markId <= 0) {
            $markId = self::EM_MARK_ID;
        }
        if ($markId <= 0) {
            return array('ok' => 0, 'msg' => '本服还没有物品「〖仙魂印记〗」。');
        }
        if ($key === 'emex_bean5') {
            $beanId = self::findItemId('〖金豆〗', 0);
            if ($beanId <= 0) {
                $beanId = self::GOLD_BEAN_ID;
            }
            $have = 0;
            if (class_exists('ItemDb', false)) {
                $have = (int)ItemDb::qty($pid, $beanId, 'bag');
            }
            if ($have < 1) {
                return array('ok' => 0, 'msg' => '金豆不足，需要『金豆』x1。');
            }
            if (!self::consumeBag($pid, $beanId, 1, 'xianhun-yj-bean')) {
                return array('ok' => 0, 'msg' => '扣除金豆失败！');
            }
            $ok = ItemDb::give($pid, $markId, 5, 'xianhun-yj-bean', 'xianhun-yj-bean', 'bag');
            if ($ok === false) {
                ItemDb::give($pid, $beanId, 1, 'xianhun-yj-bean-refund', 'xianhun-yj-bean-refund', 'bag');
                return array('ok' => 0, 'msg' => '兑换失败，已退还金豆。');
            }
            return array('ok' => 1, 'msg' => '兑换成功！失去『金豆』x1，得到『仙魂印记』x5。');
        }
        if ($key === 'emex_swyj') {
            $swid = 7;
            $need = 100000;
            $have = self::prestigeGet($pid, $swid);
            if ($have < $need) {
                return array('ok' => 0, 'msg' => '恶魔广场声望不足，需要100000点，当前：' . $have . '。');
            }
            if (!self::prestigeAdd($pid, $swid, -$need, '恶魔广场声望')) {
                return array('ok' => 0, 'msg' => '扣除恶魔广场声望失败！');
            }
            $ok = ItemDb::give($pid, $markId, 1, 'xianhun-yj-sw', 'xianhun-yj-sw', 'bag');
            if ($ok === false) {
                self::prestigeAdd($pid, $swid, $need, '恶魔广场声望');
                return array('ok' => 0, 'msg' => '兑换失败，已退还恶魔广场声望。');
            }
            return array('ok' => 1, 'msg' => '兑换成功！失去恶魔广场声望x100000，得到『仙魂印记』x1。');
        }
        return array('ok' => 0, 'msg' => '没有这个兑换。');
    }

    public static function renderSite($key, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $sites = self::sites();
        if (!isset($sites[$key])) {
            echo '<font color=black>没有这个升级入口！</font><br/>';
            self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $site = $sites[$key];
        // 水陆大会仙魂套装升级：按官方截图原文输出，不加「获取声望」入口
        if ($key === 'em') {
            self::renderEmOfficial($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        echo '<font color=black>' . htmlspecialchars($site['label'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        echo '<font color=black>无论身上有没有对应装备，都可以查看升级目录和所需材料。真正升级时仍会检查装备和材料是否足够。</font><br/>';
        $found = 0;
        foreach ($site['steps'] as $sn) {
            $st = self::stepDef($sn);
            echo '<font color=black>—— ' . htmlspecialchars($st['title'], ENT_QUOTES, 'UTF-8') . ' ——</font><br/>';
            self::echoStepCatalog((int)$sn);
            $pairs = self::eligibleRows($wjid, (int)$sn);
            foreach ($pairs as $p) {
                $found++;
                self::echoPieceOptions($p, $sn, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
        }
        if ($found === 0) {
            echo '<font color=black>以上为升级目录与所需材料。你身上目前没有可以立即升级的装备。</font><br/>';
        }
        self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /** 展示本阶各部位升级路径和材料（不依赖背包是否已有对应装备） */
    private static function echoStepCatalog($sn)
    {
        $st = self::stepDef($sn);
        if (!$st) return;
        $chain = self::slotChain();
        foreach ($chain as $slot => $names) {
            $slot = (int)$slot;
            $fromName = '';
            if (isset($st['from_idx']) && (int)$st['from_idx'] >= 0 && isset($names[(int)$st['from_idx']])) {
                $fromName = $names[(int)$st['from_idx']][0];
            }
            $bits = array();
            if (!empty($st['need_school'])) {
                if ($fromName === '') $fromName = isset($names[6]) ? $names[count($names) - 1][0] : '当前装备';
                foreach (self::schools() as $sk => $sch) {
                    $toName = self::schoolPiece($sk, $slot, (int)$st['school_tier']);
                    if ($toName !== '') $bits[] = $sch['name'] . $toName;
                }
            } elseif (isset($st['from_school_tier']) && (int)$st['from_school_tier'] > 0) {
                foreach (self::schools() as $sk => $sch) {
                    $fn = self::schoolPiece($sk, $slot, (int)$st['from_school_tier']);
                    $tn = self::schoolPiece($sk, $slot, (int)$st['school_tier']);
                    if ($fn !== '' && $tn !== '') $bits[] = $fn . '→' . $tn;
                }
                $fromName = '';
            } elseif (isset($st['to_idx']) && (int)$st['to_idx'] >= 0 && isset($names[(int)$st['to_idx']])) {
                $bits[] = $names[(int)$st['to_idx']][0];
            }
            $toTxt = $bits ? implode(' / ', $bits) : '';
            if ($fromName !== '' && $toTxt !== '') {
                echo '<font color=black>' . htmlspecialchars($fromName . ' → ' . $toTxt, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            } elseif ($toTxt !== '') {
                echo '<font color=black>' . htmlspecialchars($toTxt, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            $costsMat = self::stepCosts($st, $slot, 'mat');
            echo '<font color=black>材料法：' . self::costText($costsMat) . '</font><br/>';
            if ((int)$st['bean'] > 0) {
                $costsBean = self::stepCosts($st, $slot, 'bean');
                echo '<font color=black>金豆法：' . self::costText($costsBean) . '</font><br/>';
            }
            // 第 6 步材料按部位不同，列出后即可看下一部；材料相同则不必再重复写材料行
            if (empty($st['mat_by_slot'])) {
                // 材料与部位无关时只在第一件写一次费用，其余只写路径
                break;
            }
        }
        if (empty($st['mat_by_slot'])) {
            // 上面 break 后只输出了第一部位路径。补出其余部位名称，费用已写过。
            $first = true;
            foreach ($chain as $slot => $names) {
                if ($first) { $first = false; continue; }
                $slot = (int)$slot;
                $fromName = '';
                if (isset($st['from_idx']) && (int)$st['from_idx'] >= 0 && isset($names[(int)$st['from_idx']])) {
                    $fromName = $names[(int)$st['from_idx']][0];
                }
                $bits = array();
                if (!empty($st['need_school'])) {
                    if ($fromName === '') $fromName = isset($names[count($names) - 1]) ? $names[count($names) - 1][0] : '当前装备';
                    foreach (self::schools() as $sk => $sch) {
                        $toName = self::schoolPiece($sk, $slot, (int)$st['school_tier']);
                        if ($toName !== '') $bits[] = $sch['name'] . $toName;
                    }
                } elseif (isset($st['from_school_tier']) && (int)$st['from_school_tier'] > 0) {
                    foreach (self::schools() as $sk => $sch) {
                        $fn = self::schoolPiece($sk, $slot, (int)$st['from_school_tier']);
                        $tn = self::schoolPiece($sk, $slot, (int)$st['school_tier']);
                        if ($fn !== '' && $tn !== '') $bits[] = $fn . '→' . $tn;
                    }
                    $fromName = '';
                } elseif (isset($st['to_idx']) && (int)$st['to_idx'] >= 0 && isset($names[(int)$st['to_idx']])) {
                    $bits[] = $names[(int)$st['to_idx']][0];
                }
                $toTxt = $bits ? implode(' / ', $bits) : '';
                if ($fromName !== '' && $toTxt !== '') {
                    echo '<font color=black>' . htmlspecialchars($fromName . ' → ' . $toTxt, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                } elseif ($toTxt !== '') {
                    echo '<font color=black>' . htmlspecialchars($toTxt, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                }
            }
        }
    }

    private static function echoPieceOptions($pair, $sn, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $row = $pair['row'];
        $fromName = $pair['from_name'];
        $slot = (int)$pair['slot'];
        $st = self::stepDef($sn);
        $enhance = isset($row['enhance_lv']) ? (int)$row['enhance_lv'] : 0;
        $locTxt = (isset($row['location']) && $row['location'] === 'equip') ? '（已穿戴）' : '';
        $qh = $enhance > 0 ? (' +' . $enhance) : '';
        echo '<font color=black>' . htmlspecialchars($fromName . $qh . $locTxt, ENT_QUOTES, 'UTF-8') . '</font><br/>';

        if (!empty($st['need_school'])) {
            foreach (self::schools() as $sk => $sch) {
                $toName = self::schoolPiece($sk, $slot, (int)$st['school_tier']);
                echo '<font color=black>选择' . $sch['name'] . '：' . htmlspecialchars($toName, ENT_QUOTES, 'UTF-8') . '（不可逆）</font><br/>';
                self::echoPayButtons($sn, (int)$row['id'], $sk, $st, $slot, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
        } else {
            $toName = $pair['to_name'];
            echo '<font color=black>升级为：' . htmlspecialchars($toName, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            self::echoPayButtons($sn, (int)$row['id'], $pair['school'], $st, $slot, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
    }

    private static function echoPayButtons($sn, $rowId, $school, $st, $slot, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $costsMat = self::stepCosts($st, $slot, 'mat');
        echo '<font color=black>材料法：' . self::costText($costsMat) . '</font><br/>';
        $blocked = self::costBlocked($costsMat);
        if ($blocked) {
            echo '<font color=red>' . htmlspecialchars($blocked, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        } else {
            $arg = 'u_' . $sn . '_' . $rowId . '_m_' . ($school ? $school : 'x');
            echo self::link('用材料升级', $arg, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ((int)$st['bean'] > 0) {
            $costsBean = self::stepCosts($st, $slot, 'bean');
            echo '<font color=black>金豆法：' . self::costText($costsBean) . '</font><br/>';
            $arg = 'u_' . $sn . '_' . $rowId . '_b_' . ($school ? $school : 'x');
            echo self::link('用金豆升级（〖金豆〗x' . (int)$st['bean'] . '）', $arg, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
    }

    public static function doFromArg($arg, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        // sn_rowId_m|b_school
        $parts = explode('_', $arg);
        if (count($parts) < 4) {
            echo '<font color=black>参数不对！</font><br/>';
            self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $sn = (int)$parts[0];
        $rowId = (int)$parts[1];
        $pay = $parts[2] === 'b' ? 'bean' : 'mat';
        $school = $parts[3] === 'x' ? '' : $parts[3];
        $r = self::doUpgrade($wjid, $sn, $rowId, $pay, $school);
        if ($r['ok']) {
            echo '<font color=black>恭喜你！升级' . htmlspecialchars($r['to'], ENT_QUOTES, 'UTF-8') . '成功</font><br/>';
            foreach ($r['lost'] as $line) {
                echo '<font color=black>失去：' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
        } else {
            echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function renderExchange($key, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $doIt)
    {
        $exs = self::exchanges();
        if (!isset($exs[$key])) {
            echo '<font color=black>没有这个兑换！</font><br/>';
            self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $ex = $exs[$key];
        $costs = array(
            array('sw', $ex['sw'], $ex['sw_qty']),
            array('silver', '银两', $ex['silver']),
        );
        echo '<font color=black>' . htmlspecialchars($ex['label'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        echo '<font color=black>需要：' . self::costText($costs) . '</font><br/>';
        $blocked = self::costBlocked($costs);
        if ($blocked) {
            echo '<font color=red>' . htmlspecialchars($blocked, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (!$doIt) {
            echo self::link('确定兑换', 'dx_' . $key, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $r = self::doExchange($wjid, $key);
        if ($r['ok']) {
            echo '<font color=black>兑换成功，获得' . htmlspecialchars($ex['item'], ENT_QUOTES, 'UTF-8') . 'x1</font><br/>';
            foreach ($r['lost'] as $line) {
                echo '<font color=black>失去：' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
        } else {
            echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        self::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /* ---------------- 资格与消耗 ---------------- */

    public static function stepCosts($st, $slot, $pay)
    {
        if ($pay === 'bean') {
            return array(array('item', '〖金豆〗', (int)$st['bean']));
        }
        $costs = $st['mat'];
        if (!empty($st['mat_by_slot']) && isset($st['mat_by_slot'][(int)$slot])) {
            $costs = array_merge($st['mat_by_slot'][(int)$slot], $costs);
        }
        return $costs;
    }

    public static function costBlocked($costs)
    {
        $map = self::prestigeMap();
        foreach ($costs as $c) {
            if ($c[0] === 'sw' && !isset($map[$c[1]])) {
                return '本服尚未配置「' . $c[1] . '」编号，这一项暂不可用。';
            }
            if ($c[0] === 'item') {
                $id = self::findItemId($c[1], 0);
                if ($id <= 0) return '本服还没有物品「' . $c[1] . '」。';
            }
        }
        return '';
    }

    public static function costText($costs)
    {
        $bits = array();
        foreach ($costs as $c) {
            if ($c[0] === 'silver') $bits[] = self::ylText($c[2]) . '银两';
            elseif ($c[0] === 'sw') $bits[] = $c[1] . self::ylText($c[2]);
            else $bits[] = $c[1] . 'x' . (int)$c[2];
        }
        return implode('，', $bits);
    }

    public static function ylText($n)
    {
        $n = (int)$n;
        if ($n <= 0) return '0';
        if ($n % 1000000000000 === 0) return ($n / 1000000000000) . '万亿';
        if ($n % 100000000 === 0) return ($n / 100000000) . '亿';
        if ($n % 10000 === 0) return ($n / 10000) . '万';
        return (string)$n;
    }

    public static function eligibleRows($pid, $sn)
    {
        $st = self::stepDef($sn);
        if (!$st) return array();
        $out = array();
        $rows = self::playerGear($pid);
        foreach ($rows as $row) {
            $info = self::matchRow($row, $st);
            if ($info) $out[] = $info;
        }
        return $out;
    }

    public static function playerGear($pid)
    {
        $sql = "SELECT pi.id,pi.item_id,pi.location,pi.qty,pi.enhance_lv,pi.holes,pi.max_holes,pi.refine_lv,pi.locked,pi.bound,pi.item_level,d.name,d.slot_id,d.level_req
                FROM player_item pi
                JOIN item_def d ON d.id=pi.item_id
                WHERE pi.player_id=? AND pi.location IN ('bag','equip') AND d.category_id=1 AND d.slot_id BETWEEN 2 AND 6
                ORDER BY d.slot_id, pi.id";
        return self::q($sql, 'i', array((int)$pid));
    }

    public static function matchRow($row, $st)
    {
        $slot = (int)$row['slot_id'];
        $itemId = (int)$row['item_id'];
        $school = self::detectSchool($row['name']);
        if (!empty($st['need_school'])) {
            $from = self::slotChain();
            if (!isset($from[$slot][$st['from_idx']])) return null;
            $want = $from[$slot][$st['from_idx']];
            $wid = self::findItemId($want[0], (int)$want[1]);
            if ($wid <= 0 || $wid !== $itemId) return null;
            return array(
                'row' => $row,
                'slot' => $slot,
                'school' => '',
                'from_name' => $row['name'],
                'to_name' => '',
            );
        }
        if (!empty($st['from_school_tier'])) {
            if ($school === '') return null;
            $fromName = self::schoolPiece($school, $slot, (int)$st['from_school_tier']);
            $fromLv = self::schoolLevel((int)$st['from_school_tier']);
            $wid = self::findItemId($fromName, $fromLv);
            if ($wid <= 0 || $wid !== $itemId) return null;
            $toName = self::schoolPiece($school, $slot, (int)$st['school_tier']);
            return array(
                'row' => $row,
                'slot' => $slot,
                'school' => $school,
                'from_name' => $row['name'],
                'to_name' => $toName,
            );
        }
        $chain = self::slotChain();
        if (!isset($chain[$slot][$st['from_idx']]) || !isset($chain[$slot][$st['to_idx']])) return null;
        $want = $chain[$slot][$st['from_idx']];
        $to = $chain[$slot][$st['to_idx']];
        $wid = self::findItemId($want[0], (int)$want[1]);
        if ($wid <= 0 || $wid !== $itemId) return null;
        return array(
            'row' => $row,
            'slot' => $slot,
            'school' => '',
            'from_name' => $row['name'],
            'to_name' => $to[0],
        );
    }

    public static function detectSchool($name)
    {
        if (strpos($name, '元帅') !== false) return 'jjf';
        if (strpos($name, '龙王') !== false) return 'lg';
        if (strpos($name, '天尊') !== false) return 'fcs';
        return '';
    }

    /* ---------------- 执行升级 / 兑换 ---------------- */

    public static function checkCosts($pid, $costs)
    {
        $blocked = self::costBlocked($costs);
        if ($blocked !== '') return $blocked;
        if (!class_exists('CurrencyDb', false)) {
            $p = dirname(__DIR__) . '/lib/CurrencyDb.php';
            if (is_file($p)) require_once $p;
        }
        $map = self::prestigeMap();
        foreach ($costs as $c) {
            if ($c[0] === 'silver') {
                $have = CurrencyDb::balance($pid, 'bag');
                if (self::cmpNum($have, $c[2]) < 0) {
                    return '对不起！升级需要：' . self::costText($costs) . '（银两不足）';
                }
            } elseif ($c[0] === 'sw') {
                $have = self::prestigeGet($pid, $map[$c[1]]);
                if ($have < (int)$c[2]) {
                    return '对不起！升级需要：' . self::costText($costs) . '（' . $c[1] . '不足）';
                }
            } else {
                $id = self::findItemId($c[1], 0);
                $have = ItemDb::qty($pid, $id, 'bag');
                if ((int)$have < (int)$c[2]) {
                    return '对不起！升级需要：' . self::costText($costs) . '（' . $c[1] . '不足）';
                }
            }
        }
        return '';
    }

    public static function doUpgrade($pid, $sn, $rowId, $pay, $school)
    {
        $pid = (int)$pid;
        $sn = (int)$sn;
        $rowId = (int)$rowId;
        $st = self::stepDef($sn);
        if (!$st) return array('ok' => 0, 'msg' => '没有这一级升级。', 'to' => '', 'lost' => array());
        $row = self::q('SELECT pi.*, d.name, d.slot_id, d.level_req FROM player_item pi JOIN item_def d ON d.id=pi.item_id WHERE pi.id=? AND pi.player_id=? LIMIT 1', 'ii', array($rowId, $pid));
        if (!$row) return array('ok' => 0, 'msg' => '没有这件装备。', 'to' => '', 'lost' => array());
        $row = $row[0];
        if ($row['location'] !== 'bag' && $row['location'] !== 'equip') {
            return array('ok' => 0, 'msg' => '这件装备不在身上，不能升级。', 'to' => '', 'lost' => array());
        }
        $info = self::matchRow($row, $st);
        if (!$info) return array('ok' => 0, 'msg' => '这件装备不能在这里升级。', 'to' => '', 'lost' => array());
        $slot = (int)$info['slot'];
        if (!empty($st['need_school'])) {
            if (!isset(self::schools()[$school])) return array('ok' => 0, 'msg' => '请选择师门分支（将军府、方寸山或龙宫）。', 'to' => '', 'lost' => array());
            $toName = self::schoolPiece($school, $slot, (int)$st['school_tier']);
            $toLv = self::schoolLevel((int)$st['school_tier']);
        } else {
            $toName = $info['to_name'];
            if (!empty($st['school_tier'])) $toLv = self::schoolLevel((int)$st['school_tier']);
            else {
                $chain = self::slotChain();
                $toLv = (int)$chain[$slot][$st['to_idx']][1];
            }
        }
        $toId = self::findItemId($toName, $toLv);
        if ($toId <= 0) return array('ok' => 0, 'msg' => '本服还没有装备「' . $toName . '」。', 'to' => '', 'lost' => array());
        $costs = self::stepCosts($st, $slot, $pay);
        $err = self::checkCosts($pid, $costs);
        if ($err !== '') return array('ok' => 0, 'msg' => $err, 'to' => '', 'lost' => array());
        $payErr = self::payCosts($pid, $costs, 'xianhun-up');
        if ($payErr !== '') return array('ok' => 0, 'msg' => $payErr, 'to' => '', 'lost' => array());
        $ok = self::qexec('UPDATE player_item SET item_id=?, item_level=? WHERE id=? AND player_id=?', 'iiii', array($toId, $toLv, $rowId, $pid));
        if (!$ok) return array('ok' => 0, 'msg' => '升级失败，请稍后再试。', 'to' => '', 'lost' => array());
        $real = self::itemName($toId);
        if ($real === '') $real = $toName;
        return array('ok' => 1, 'msg' => '', 'to' => $real, 'lost' => self::costLines($costs));
    }

    public static function doExchange($pid, $key)
    {
        $pid = (int)$pid;
        $exs = self::exchanges();
        if (!isset($exs[$key])) return array('ok' => 0, 'msg' => '没有这个兑换。', 'lost' => array());
        $ex = $exs[$key];
        $costs = array(
            array('sw', $ex['sw'], $ex['sw_qty']),
            array('silver', '银两', $ex['silver']),
        );
        $err = self::checkCosts($pid, $costs);
        if ($err !== '') return array('ok' => 0, 'msg' => $err, 'lost' => array());
        $itemId = self::findItemId($ex['item'], 0);
        if ($itemId <= 0) return array('ok' => 0, 'msg' => '本服还没有物品「' . $ex['item'] . '」。', 'lost' => array());
        $payErr = self::payCosts($pid, $costs, 'xianhun-ex');
        if ($payErr !== '') return array('ok' => 0, 'msg' => $payErr, 'lost' => array());
        $ok = ItemDb::give($pid, $itemId, 1, 'xianhun-ex', 'xianhun-ex', 'bag');
        if ($ok === false) return array('ok' => 0, 'msg' => '兑换失败，请稍后再试。', 'lost' => array());
        return array('ok' => 1, 'msg' => '', 'lost' => self::costLines($costs));
    }

    public static function costLines($costs)
    {
        $lines = array();
        foreach ($costs as $c) {
            if ($c[0] === 'silver') $lines[] = self::ylText($c[2]) . '银两';
            elseif ($c[0] === 'sw') $lines[] = self::ylText($c[2]) . $c[1];
            else $lines[] = $c[1] . 'x' . (int)$c[2];
        }
        return $lines;
    }

    public static function payCosts($pid, $costs, $reason)
    {
        // 先再检查一遍，再逐项扣除。银两走 CurrencyDb::adjust（自带事务）。
        $err = self::checkCosts($pid, $costs);
        if ($err !== '') return $err;
        $map = self::prestigeMap();
        foreach ($costs as $c) {
            if ($c[0] === 'silver') {
                $r = CurrencyDb::adjust($pid, '-' . (string)((int)$c[2]), 'bag');
                if ($r === false) return '银两不足！';
            } elseif ($c[0] === 'sw') {
                if (!self::prestigeAdd($pid, $map[$c[1]], -1 * (int)$c[2], $c[1])) {
                    return $c[1] . '不足！';
                }
            } else {
                $id = self::findItemId($c[1], 0);
                if (!self::consumeBag($pid, $id, (int)$c[2], $reason)) {
                    return $c[1] . '不足！';
                }
            }
        }
        return '';
    }

    public static function consumeBag($pid, $itemId, $n, $reason)
    {
        $pid = (int)$pid;
        $itemId = (int)$itemId;
        $need = (int)$n;
        if ($pid <= 0 || $itemId <= 0 || $need <= 0) return false;
        $rows = self::q("SELECT id,qty FROM player_item WHERE player_id=? AND location='bag' AND item_id=? AND locked=0 AND qty>0 ORDER BY id", 'ii', array($pid, $itemId));
        $sum = 0;
        foreach ($rows as $r) $sum += (int)$r['qty'];
        if ($sum < $need) return false;
        foreach ($rows as $r) {
            if ($need <= 0) break;
            $take = min($need, (int)$r['qty']);
            $ok = ItemDb::consumeRow($pid, (int)$r['id'], $take, $reason, $reason);
            if ($ok === false) return false;
            $need -= $take;
        }
        return $need <= 0;
    }

    public static function prestigeGet($pid, $swid)
    {
        $rows = self::q('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?', 'ii', array((int)$swid, (int)$pid));
        if (!$rows) return 0;
        return (int)$rows[0]['swzz'];
    }

    public static function prestigeAdd($pid, $swid, $delta, $name)
    {
        $pid = (int)$pid;
        $swid = (int)$swid;
        $delta = (int)$delta;
        if ($swid <= 0) return false;
        if ($delta === 0) return true;
        $db = ItemDb::conn();
        $st = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?');
        if (!$st) return false;
        $st->bind_param('ii', $swid, $pid);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$r) {
            $st = $db->prepare('INSERT INTO xy_player_sw (swid,swzz,wjid) VALUES (?,?,?)');
            if (!$st) return false;
            $zero = 0;
            $st->bind_param('iii', $swid, $zero, $pid);
            $ok = $st->execute();
            $st->close();
            if (!$ok) return false;
        }
        if ($delta < 0) {
            $need = -$delta;
            $st = $db->prepare('UPDATE xy_player_sw SET swzz=swzz-? WHERE swid=? AND wjid=? AND swzz>=?');
            if (!$st) return false;
            $st->bind_param('iiii', $need, $swid, $pid, $need);
            $ok = $st->execute();
            $aff = $st->affected_rows;
            $st->close();
            return $ok && $aff === 1;
        }
        $st = $db->prepare('UPDATE xy_player_sw SET swzz=swzz+? WHERE swid=? AND wjid=?');
        if (!$st) return false;
        $st->bind_param('iii', $delta, $swid, $pid);
        $ok = $st->execute();
        $st->close();
        return $ok ? true : false;
    }

    private static function qexec($sql, $types, $params)
    {
        $db = ItemDb::conn();
        $st = $db->prepare($sql);
        if (!$st) return false;
        if ($types !== '' && $params) {
            $bind = array($types);
            foreach ($params as $k => $v) $bind[] = &$params[$k];
            call_user_func_array(array($st, 'bind_param'), $bind);
        }
        $ok = $st->execute();
        $st->close();
        return $ok ? true : false;
    }

    private static function cmpNum($a, $b)
    {
        $a = preg_replace('/[^0-9]/', '', (string)$a);
        $b = preg_replace('/[^0-9]/', '', (string)$b);
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        $a = ltrim($a, '0');
        $b = ltrim($b, '0');
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        if (strlen($a) !== strlen($b)) return strlen($a) < strlen($b) ? -1 : 1;
        if ($a === $b) return 0;
        return $a < $b ? -1 : 1;
    }
}
