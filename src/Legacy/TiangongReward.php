<?php
/**
 * 0449 天宫奖励兑换升级 / 婚饰 / 小巨灵 / 拆稀装（按官方图 14-17）。
 * 有单价与产出的兑换按原文发货；缺数据的只留入口不发货。
 * 小巨灵消耗〖仙魂印记〗+〖灵石〗（页文与扣减同一件，与礼包/金豆兑换的 10122 一致）；金豆消耗〖金豆〗。PHP 5.6
 */
class_exists('TiangongItems');
class_exists('XianhunUpgrade');

class TiangongReward
{
    const SW_TG = 11;
    const SW_COUPLE = 1;
    const YI = 100000000;

    public static function ylOfficial($n)
    {
        $n = (int)$n;
        if ($n <= 0) return '';
        $yi = self::YI;
        $wan = 10000;
        $y = (int)($n / $yi);
        $r = $n % $yi;
        if ($y > 0 && $r === 0) return $y . '亿';
        if ($y > 0 && $r % $wan === 0) return $y . '亿' . ($r / $wan) . '万';
        if ($n % $wan === 0) return ($n / $wan) . '万';
        return (string)$n;
    }

    public static function julingFromTo()
    {
        return array(
            array('from' => '【旱魃鬼面】', 'to' => '【巨灵☆头盔】'),
            array('from' => '【刑天铁甲】', 'to' => '【巨灵☆宝甲】'),
            array('from' => '【神皇之靴】', 'to' => '【巨灵☆战靴】'),
            array('from' => '【祝融戒指】', 'to' => '【巨灵☆项链】'),
            array('from' => '【共工护符】', 'to' => '【巨灵☆护符】'),
        );
    }

    public static function julingRelink()
    {
        return array('升级巨灵宝甲', '升级巨灵头盔', '升级巨灵战靴', '升级巨灵护符', '升级巨灵项链');
    }

    public static function hunshiLines()
    {
        $yi = self::YI;
        return array(
            array('left' => '升级【银婚婚戒】', 'right' => '升级【银婚项链】', 'sw' => 200000, 'silver' => (int)(2.5 * $yi), 'heart' => 0),
            array('left' => '升级【珊瑚婚戒】', 'right' => '升级【珊瑚婚链】', 'sw' => 300000, 'silver' => 4 * $yi, 'heart' => 1),
            array('left' => '升级【金婚戒指】', 'right' => '升级【金婚项链】', 'sw' => 450000, 'silver' => 6 * $yi, 'heart' => 2),
            array('left' => '升级【钻石婚戒】', 'right' => '升级【钻石婚链】', 'sw' => 600000, 'silver' => 9 * $yi, 'heart' => 3),
            array('left' => '升级【心心】', 'right' => '升级【相印】', 'sw' => 750000, 'silver' => 15 * $yi, 'heart' => 4),
            array('left' => '升级【心心戒指】', 'right' => '升级【相印项链】', 'sw' => 1000000, 'silver' => 0, 'heart' => 8),
        );
    }

    public static function handle809($wjid, $npcc, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $npcc = (string)$npcc;
        if ($npcc === 's_tg' || $npcc === 'tg_catalog' || $npcc === '') {
            if ($npcc === 's_tg' || $npcc === 'tg_catalog') {
                self::renderCatalog($wjid, $a1, $cmid, $cdid, $clj, $npc);
                return true;
            }
        }
        $map = array(
            'tg_hunshi' => 'renderHunshi',
            'tg_huntong' => 'renderHunshi',
            'tg_xiaojuling' => 'renderJulingStar',
            'tg_juling' => 'renderJulingSilver',
            'tg_juling2' => 'renderJulingSilver',
            'tg_chaixi' => 'renderChaixi',
            'tg_xiandan_atk' => 'renderEntryOnly',
            'tg_xiandan_hp' => 'renderEntryOnly',
            'tg_kuangshou' => 'renderEntryOnly',
        );
        if (isset($map[$npcc])) {
            $fn = $map[$npcc];
            if ($fn === 'renderEntryOnly') self::renderEntryOnly($wjid, $a1, $cmid, $cdid, $clj, $npc);
            else self::$fn($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        if (strpos($npcc, 'tgex_') === 0) {
            self::doExchange($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        if (strpos($npcc, 'tgjl_') === 0) {
            self::doJulingStar((int)substr($npcc, 5), $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        if (strpos($npcc, 'tgjl2_') === 0) {
            self::renderJulingSilver($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        if (strpos($npcc, 'tgcx_') === 0) {
            self::doChaixi($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        if (strpos($npcc, 'tghs_') === 0) {
            self::doHunshi($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
        return false;
    }

    public static function link($text, $id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $page = 809)
    {
        return XianhunUpgrade::link($text, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue');
    }

    public static function echoFooter($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $withScene = true)
    {
        echo '==================<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if (!$withScene) {
            // echoBack already has both; callers that need only 返回游戏 should use echoBackGame
        }
    }

    public static function echoBackGame($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo XianhunUpgrade::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '0') . "<br/>";
    }

    public static function renderCatalog($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        TiangongItems::ensure();
        $L = function ($t, $id) use ($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc) {
            return self::link($t, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        };
        echo '<font color=black>这里可以进行相关进行奖励升级兑换！</font><br/>';
        echo $L('【婚饰升级】', 'tg_hunshi') . '<br/>';
        echo $L('【小巨灵套装升级】', 'tg_xiaojuling') . '<br/>';
        echo '==================<br/>';
        echo $L('【巨灵套装】升级', 'tg_juling') . '<br/>';
        echo '==================<br/>';
        echo $L('【拆稀装】', 'tg_chaixi') . '<br/>';
        echo '==================<br/>';
        echo $L("兑换【副本通行证】(『寻妖令』x5).", 'tgex_pass') . '<br/>';
        echo '==================<br/>';
        echo '【站岗灵符】（碎片）x3' . $L('批量兑换', 'tgex_zgfu') . '【站岗灵符】<br/>';
        echo '天宫声望兑换【天宫仙丹（攻）】' . $L('批量兑换', 'tg_xiandan_atk') . '<br/>';
        echo '天宫声望兑换【天宫仙丹（血）】' . $L('批量兑换', 'tg_xiandan_hp') . '<br/>';
        echo '【逆鳞】兑换1250天宫声望' . $L('批量兑换', 'tgex_sw_nilin') . '<br/>';
        echo '【烈焰火羽】兑换2500天宫声望' . $L('批量兑换', 'tgex_sw_huoyu') . '<br/>';
        echo '【灵晶】兑换2500天宫声望' . $L('批量兑换', 'tgex_sw_lingjing') . '<br/>';
        echo '红宝石三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_hbs3') . '<br/>';
        echo '蓝宝石三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_lbs3') . '<br/>';
        echo '黄宝石三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_hbs3y') . '<br/>';
        echo '黄水晶三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_hsj3') . '<br/>';
        echo '蓝水晶三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_lsj3') . '<br/>';
        echo '红水晶三兑换500天宫声望' . $L('批量兑换', 'tgex_sw_rsj3') . '<br/>';
        echo '【狂兽甲】（宠物）升级为【战兽甲】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '【狂兽盔】（宠物）升级为【战兽盔】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '【狂兽靴】（宠物）升级为【战兽靴】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '【狂兽镯】（宠物）升级为【战兽镯】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '【狂兽链】（宠物）升级为【战兽链】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '【狂兽爪】（宠物）升级为【战兽爪】（宠物）' . $L('兑换', 'tg_kuangshou') . '<br/>';
        echo '-----------徽章兑换<br/>';
        echo '【逆鳞】x35+50000天宫声望+1亿5000万银两兑换【勇闯兜率宫】 ' . $L('兑换', 'tgex_badge_yc') . '<br/>';
        echo '【烈焰火羽】x35+100000天宫声望+3亿银两兑换【大胜兜率宫】（勇者） ' . $L('兑换', 'tgex_badge_ds') . '<br/>';
        echo '【灵晶】x35+500000天宫声望+10亿银两兑换【怒斩冰火神兽】 ' . $L('兑换', 'tgex_badge_nz') . '<br/>';
        echo '兑换【逆鳞】（〖金豆〗x1）' . $L('兑换', 'tgex_bean_nilin') . '<br/>';
        echo '兑换【灵晶】（〖金豆〗x1）' . $L('兑换', 'tgex_bean_lingjing') . '<br/>';
        echo '兑换【烈焰火羽】（〖金豆〗x1）' . $L('兑换', 'tgex_bean_huoyu') . '<br/>';
        echo "抽取『天宫秘宝-负重』（100万天宫声望，50亿银两！概率1/5）" . $L('抽取', 'tgex_draw_mibao') . '<br/>';
        echo "『天宫令牌』兑换（〖金豆〗x88）" . $L('兑换', 'tgex_token') . '<br/>';
        echo '【青色记忆卷轴】' . $L('批量兑换', 'tgex_qingse') . '（10亿银两，10万天宫声望）<br/>';
        echo '==================<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function hunshiSteps()
    {
        $lines = self::hunshiLines();
        $pair = array(
            array('【银婚婚戒】', '【银婚项链】', '【珊瑚婚戒】', '【珊瑚婚链】'),
            array('【珊瑚婚戒】', '【珊瑚婚链】', '【金婚戒指】', '【金婚项链】'),
            array('【金婚戒指】', '【金婚项链】', '【钻石婚戒】', '【钻石婚链】'),
            array('【钻石婚戒】', '【钻石婚链】', '【心心】', '【相印】'),
            array('【心心】', '【相印】', '【心心戒指】', '【相印项链】'),
            array('【心心戒指】', '【相印项链】', '', ''),
        );
        $out = array();
        foreach ($lines as $i => $row) {
            $row['fromL'] = $pair[$i][0];
            $row['fromR'] = $pair[$i][1];
            $row['toL'] = $pair[$i][2];
            $row['toR'] = $pair[$i][3];
            $out[] = $row;
        }
        return $out;
    }

    public static function renderHunshi($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        class_exists('HunshiShop');
        if (class_exists('HunshiShop', false)) HunshiShop::ensure();
        echo '<font color=black>这里可以进行婚饰升级！</font><br/>';
        foreach (self::hunshiSteps() as $i => $row) {
            $cost = self::hunshiCostText($row);
            echo self::link('升级' . $row['fromL'], 'tghs_' . $i . '_0', $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo '|';
            echo self::link('升级' . $row['fromR'], 'tghs_' . $i . '_1', $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo '（' . $cost . '）<br/>';
        }
        echo '==================<br/>';
        echo '<font color=black>穿在身上的请先卸下来。心心戒指、相印项链已是最高。</font><br/>';
        echo '==================<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function doHunshi($code, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        class_exists('HunshiShop');
        class_exists('TiangongItems');
        class_exists('CouplePrestige');
        if (class_exists('HunshiShop', false)) HunshiShop::ensure();
        if (class_exists('TiangongItems', false)) TiangongItems::ensure();
        $code = (string)$code;
        $confirm = (strpos($code, 'tghs_ok_') === 0);
        $body = $confirm ? substr($code, 8) : substr($code, 5);
        $bits = explode('_', $body);
        $i = isset($bits[0]) ? (int)$bits[0] : -1;
        $side = isset($bits[1]) ? (int)$bits[1] : 0;
        $steps = self::hunshiSteps();
        if (!isset($steps[$i])) {
            self::renderHunshi($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $row = $steps[$i];
        $from = $side === 1 ? $row['fromR'] : $row['fromL'];
        $to = $side === 1 ? $row['toR'] : $row['toL'];
        $back = self::link('返回升级', 'tg_hunshi', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($to === '') {
            echo '<font color=black>' . $from . '已经是最高的婚饰。</font><br/>';
            echo $back . '<br/>';
            return;
        }
        $ids = class_exists('HunshiShop', false) ? HunshiShop::ids() : array();
        $fromId = isset($ids[$from]) ? (int)$ids[$from] : 0;
        $toId = isset($ids[$to]) ? (int)$ids[$to] : 0;
        $heartNeed = (int)$row['heart'];
        $heartId = $heartNeed > 0 ? self::itemIdByName('【永恒之心】') : 0;
        $cost = self::hunshiCostText($row);
        if (!$confirm) {
            echo '<font color=black>升级需要' . $from . '，' . $cost . '。穿在身上的请先卸下来。</font><br/>';
            echo self::link('确定升级', 'tghs_ok_' . $i . '_' . $side, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo '<br/>' . $back . '<br/>';
            return;
        }
        $pid = (int)$wjid;
        if ($fromId <= 0 || $toId <= 0) {
            echo '<font color=black>升级目标还没准备好。</font><br/>' . $back . '<br/>';
            return;
        }
        if ($heartNeed > 0 && $heartId <= 0) {
            echo '<font color=black>还没有【永恒之心】这件东西。</font><br/>' . $back . '<br/>';
            return;
        }
        if (ItemDb::qty($pid, $fromId) < 1) {
            echo '<font color=black>背包里没有' . $from . '。穿在身上的请先卸下来。</font><br/>' . $back . '<br/>';
            return;
        }
        if (class_exists('CouplePrestige', false) && CouplePrestige::get($pid) < (int)$row['sw']) {
            echo '<font color=black>夫妻声望不足。</font><br/>' . $back . '<br/>';
            return;
        }
        if ($heartNeed > 0 && ItemDb::qty($pid, $heartId) < $heartNeed) {
            echo '<font color=black>【永恒之心】不足。</font><br/>' . $back . '<br/>';
            return;
        }
        $bag = \Hxxy\Player\BagService::kai();
        if (!$bag->kouWuPin($pid, $fromId, '1', 'hunshi_tg')) {
            echo '<font color=black>背包里没有' . $from . '。穿在身上的请先卸下来。</font><br/>' . $back . '<br/>';
            return;
        }
        if ((int)$row['silver'] > 0 && !PlayerDb::addSilver($pid, -1 * (int)$row['silver'])) {
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_tg_back');
            echo '<font color=black>银两不足，婚饰已经退回背包。</font><br/>' . $back . '<br/>';
            return;
        }
        if (!CouplePrestige::add($pid, -1 * (int)$row['sw'])) {
            if ((int)$row['silver'] > 0) PlayerDb::addSilver($pid, (int)$row['silver']);
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_tg_back');
            echo '<font color=black>夫妻声望不足，材料已经退回。</font><br/>' . $back . '<br/>';
            return;
        }
        if ($heartNeed > 0 && !$bag->kouWuPin($pid, $heartId, (string)$heartNeed, 'hunshi_tg')) {
            CouplePrestige::add($pid, (int)$row['sw']);
            if ((int)$row['silver'] > 0) PlayerDb::addSilver($pid, (int)$row['silver']);
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_tg_back');
            echo '<font color=black>【永恒之心】不足，材料已经退回。</font><br/>' . $back . '<br/>';
            return;
        }
        if ($bag->faDaoJu($pid, $toId, '1', 'hunshi_tg') !== 'ok') {
            if ($heartNeed > 0) $bag->faDaoJu($pid, $heartId, (string)$heartNeed, 'hunshi_tg_back');
            CouplePrestige::add($pid, (int)$row['sw']);
            if ((int)$row['silver'] > 0) PlayerDb::addSilver($pid, (int)$row['silver']);
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_tg_back');
            echo '<font color=black>升级没有完成，材料已经退回。</font><br/>' . $back . '<br/>';
            return;
        }
        echo '<font color=black>失去' . $from . 'x1</font><br/>';
        echo '<font color=black>' . $cost . '</font><br/>';
        echo '<font color=black>得到' . $to . 'x1</font><br/>';
        echo $back . '<br/>';
    }

    private static function itemIdByName($name)
    {
        $db = ItemDb::conn();
        if (!$db) return 0;
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $hit = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $hit ? (int)$hit['id'] : 0;
    }

    public static function hunshiCostText($row)
    {
        $sw = (int)$row['sw'];
        $swTxt = ($sw >= 10000 && $sw % 10000 === 0) ? ((int)($sw / 10000) . '万') : (string)$sw;
        $bits = array($swTxt . '【夫妻】声望');
        if ((int)$row['silver'] > 0) $bits[] = self::ylOfficial((int)$row['silver']) . '银两';
        if ((int)$row['heart'] > 0) $bits[] = '【永恒之心】x' . (int)$row['heart'];
        return '升级需要' . implode('、', $bits);
    }

    public static function renderJulingStar($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        TiangongItems::ensure();
        echo '<font color=black>这里可以将仙魂套装升级为小巨灵套装！</font><br/>';
        echo '<font color=black>(升级后85级可装备)</font><br/>';
        foreach (self::julingFromTo() as $i => $row) {
            $lab = $row['from'] . '升级为' . $row['to'] . self::julingCostText();
            echo '<font color=black>' . $lab . '</font>';
            echo self::link('兑换', 'tgjl_' . $i, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        }
        echo '=======================<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function renderJulingSilver($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>系统:升级后巨灵套装85级可装备，升级后下一阶段在宝象国-北城门升级</font><br/>';
        foreach (self::julingRelink() as $i => $lab) {
            echo '<font color=black>' . $lab . '（银两10亿两）</font>';
            echo self::link('兑换', 'tgjl2_' . $i, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        }
        echo '==================<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }


    public static function chaixiLines()
    {
        $yi = self::YI;
        return array(
            array('id' => 'tgcx_xh_jia', 'kind' => 'full', 'text' => "拆解『仙魂战甲』(500w银两).", 'mode' => 'display'),
            array('id' => 'tgcx_xh_xue', 'kind' => 'full', 'text' => "拆解『仙魂战靴』(500w银两).", 'mode' => 'display'),
            array('id' => 'tgcx_xh_kui', 'kind' => 'full', 'text' => "拆解『仙魂头盔』(500w银两).", 'mode' => 'display'),
            array('id' => 'tgcx_xh_shou', 'kind' => 'full', 'text' => "拆解『仙魂守护』(500w).", 'mode' => 'display'),
            array('id' => 'tgcx_xh_nu', 'kind' => 'full', 'text' => "拆解『仙魂之怒』500w).", 'mode' => 'display'),
            array('id' => 'tgcx_ys_1', 'kind' => 'full', 'text' => "拆解【元素之王】(传说)(50亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_ys_2', 'kind' => 'full', 'text' => "拆解【元素之王】(传说)(宠)(50亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_vbox', 'kind' => 'full', 'text' => "拆解『V级师门套装材料箱』(20亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_vbox6', 'kind' => 'full', 'text' => "拆解『VI级师门套装材料箱』(20亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_zd_bj', 'kind' => 'full', 'text' => "拆解『至尊灵丹(暴击)』 （10亿银两）", 'mode' => 'display'),
            array('id' => 'tgcx_zd_sb', 'kind' => 'full', 'text' => "拆解『至尊灵丹(闪避)』 （10亿银两）", 'mode' => 'display'),
            array('id' => 'tgcx_zd_mz', 'kind' => 'full', 'text' => "拆解『至尊灵丹(命中)』 （10亿银两）", 'mode' => 'display'),
            array('id' => 'tgcx_zd_kb', 'kind' => 'full', 'text' => "拆解『至尊灵丹(抗暴)』 （10亿银两）", 'mode' => 'display'),
            array('id' => 'tgcx_luck', 'kind' => 'mid', 'left' => "『幸运宝石碎片』x10→『幸运宝石』 ", 'link' => '合成', 'mode' => 'synth', 'from' => '『幸运宝石碎片』', 'from_qty' => 10, 'give' => '『幸运宝石』', 'give_qty' => 1),
            array('id' => 'tgcx_luoshu', 'kind' => 'mid', 'left' => '『洛书』 ', 'link' => '拆解（10亿银两）', 'mode' => 'display'),
            array('id' => 'tgcx_zx', 'kind' => 'mid', 'left' => '【诛仙之石】 ', 'link' => '拆解（10亿银两）', 'mode' => 'display'),
            array('id' => 'tgcx_lg_qh', 'kind' => 'full', 'text' => "拆解『灵气固元心法』获得【强化精魄】(50亿银两).", 'mode' => 'obtain', 'from' => '『灵气固元心法』', 'give' => '【强化精魄】', 'give_qty' => 1, 'silver' => 50 * $yi),
            array('id' => 'tgcx_lg_sl', 'kind' => 'full', 'text' => "拆解『灵气固元心法』获得『圣灵石』(80亿银两).", 'mode' => 'obtain', 'from' => '『灵气固元心法』', 'give' => '『圣灵石』', 'give_qty' => 1, 'silver' => 80 * $yi),
            array('id' => 'tgcx_dw_qh', 'kind' => 'full', 'text' => "拆解『帝王权杖』获得【强化精魄】(50亿银两).", 'mode' => 'obtain', 'from' => '『帝王权杖』', 'give' => '【强化精魄】', 'give_qty' => 1, 'silver' => 50 * $yi),
            array('id' => 'tgcx_dw_sl', 'kind' => 'full', 'text' => "拆解『帝王权杖』获得『圣灵石』(80亿银两).", 'mode' => 'obtain', 'from' => '『帝王权杖』', 'give' => '『圣灵石』', 'give_qty' => 1, 'silver' => 80 * $yi),
            array('id' => 'tgcx_dragon10', 'kind' => 'full', 'text' => "拆解『十级魔化五爪金龙龙召唤箱』(50亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_dragon9', 'kind' => 'full', 'text' => "拆解『九级魔化五爪金龙龙召唤箱』(50亿银两).", 'mode' => 'display'),
            array('id' => 'tgcx_shuiyu', 'kind' => 'full', 'text' => "拆解【水玉】 （10亿银两）", 'mode' => 'display'),
            array('id' => 'tgcx_sanwei', 'kind' => 'full', 'text' => "拆解『三味真火』 （50亿银两）", 'mode' => 'display'),
        );
    }

    public static function renderChaixi($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>这里可以将高级稀有装备拆解</font><br/>';
        foreach (self::chaixiLines() as $row) {
            if ($row['kind'] === 'mid') {
                echo '<font color=black>' . $row['left'] . '</font>';
                echo self::link($row['link'], $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            } else {
                echo self::link($row['text'], $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            }
        }
        echo '===========<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function doChaixi($id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $row = null;
        foreach (self::chaixiLines() as $r) {
            if ($r['id'] === $id) {
                $row = $r;
                break;
            }
        }
        if ($row === null) {
            self::renderChaixi($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if ($row['mode'] === 'display') {
            self::renderChaixi($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $pid = (int)$wjid;
        $fail = function ($msg) use ($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc) {
            echo '<font color=black>' . $msg . '</font><br/>';
            echo self::link('返回上一级', 'tg_chaixi', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
        };
        $fromName = $row['from'];
        $fromQty = isset($row['from_qty']) ? (int)$row['from_qty'] : 1;
        $giveName = $row['give'];
        $giveQty = isset($row['give_qty']) ? (int)$row['give_qty'] : 1;
        $fromId = TiangongItems::findExact($fromName);
        $giveId = TiangongItems::findExact($giveName);
        if ($fromId <= 0 || $giveId <= 0 || !class_exists('ItemDb', false) || ItemDb::qty($pid, $fromId) < $fromQty) {
            $fail('您的条件不符合！');
            return;
        }
        if (!empty($row['silver'])) {
            class_exists('EmsyAbyss');
            if (!class_exists('EmsyAbyss', false) || !EmsyAbyss::takeSilver($pid, (int)$row['silver'])) {
                $fail('请带上足够银两');
                return;
            }
        }
        if (!ItemDb::consume($pid, $fromId, $fromQty, 'tg', 'chaixi')) {
            $fail('您的条件不符合！');
            return;
        }
        \Hxxy\Player\BagService::kai()->legacyGive($pid, $giveId, $giveQty, 'tg', 'chaixi');
        echo '<font color=black>得到' . $giveName . 'x' . $giveQty . '</font><br/>';
        echo self::link('返回上一级', 'tg_chaixi', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function renderEntryOnly($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>兑换消耗未见</font><br/>';
        echo self::link('返回上一级', 's_tg', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function recipes()
    {
        $yi = self::YI;
        return array(
            'tgex_pass' => array('give' => array('【副本通行证】', 1), 'items' => array('【寻妖令】' => 5)),
            'tgex_zgfu' => array('give' => array('【站岗灵符】', 1), 'items' => array('【站岗灵符】（碎片）' => 3)),
            'tgex_sw_nilin' => array('sw_add' => 1250, 'items' => array('【逆鳞】' => 1)),
            'tgex_sw_huoyu' => array('sw_add' => 2500, 'items' => array('【烈焰火羽】' => 1)),
            'tgex_sw_lingjing' => array('sw_add' => 2500, 'items' => array('【灵晶】' => 1)),
            'tgex_sw_hbs3' => array('sw_add' => 500, 'items' => array('红宝石三' => 1)),
            'tgex_sw_lbs3' => array('sw_add' => 500, 'items' => array('蓝宝石三' => 1)),
            'tgex_sw_hbs3y' => array('sw_add' => 500, 'items' => array('黄宝石三' => 1)),
            'tgex_sw_hsj3' => array('sw_add' => 500, 'items' => array('黄水晶三' => 1)),
            'tgex_sw_lsj3' => array('sw_add' => 500, 'items' => array('蓝水晶三' => 1)),
            'tgex_sw_rsj3' => array('sw_add' => 500, 'items' => array('红水晶三' => 1)),
            'tgex_badge_yc' => array('give' => array('【勇闯兜率宫】', 1), 'items' => array('【逆鳞】' => 35), 'sw_pay' => 50000, 'silver' => (int)(1.5 * $yi)),
            'tgex_badge_ds' => array('give' => array('【大胜兜率宫】（勇者）', 1), 'items' => array('【烈焰火羽】' => 35), 'sw_pay' => 100000, 'silver' => 3 * $yi),
            'tgex_badge_nz' => array('give' => array('【怒斩冰火神兽】', 1), 'items' => array('【灵晶】' => 35), 'sw_pay' => 500000, 'silver' => 10 * $yi),
            'tgex_bean_nilin' => array('give' => array('【逆鳞】', 1), 'items' => array("〖金豆〗" => 1)),
            'tgex_bean_lingjing' => array('give' => array('【灵晶】', 1), 'items' => array("〖金豆〗" => 1)),
            'tgex_bean_huoyu' => array('give' => array('【烈焰火羽】', 1), 'items' => array("〖金豆〗" => 1)),
            'tgex_draw_mibao' => array('give' => array("『天宫秘宝-负重』", 1), 'sw_pay' => 1000000, 'silver' => 50 * $yi, 'chance' => 5),
            'tgex_token' => array('give' => array("『天宫令牌』", 1), 'items' => array("〖金豆〗" => 88)),
            'tgex_qingse' => array('give' => array('【青色记忆卷轴】', 1), 'silver' => 10 * $yi, 'sw_pay' => 100000),
        );
    }

    public static function doExchange($id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        TiangongItems::ensure();
        $all = self::recipes();
        if (!isset($all[$id])) {
            self::renderEntryOnly($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        $r = $all[$id];
        $pid = (int)$wjid;
        $fail = function ($msg) use ($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc) {
            echo '<font color=black>' . $msg . '</font><br/>';
            echo self::link('返回上一级', 's_tg', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
        };
        if (!empty($r['items'])) {
            foreach ($r['items'] as $name => $qty) {
                $iid = TiangongItems::findExact($name);
                if ($iid <= 0 || !class_exists('ItemDb', false) || ItemDb::qty($pid, $iid) < (int)$qty) {
                    $fail('您的条件不符合！');
                    return;
                }
            }
        }
        if (!empty($r['sw_pay'])) {
            if (XianhunUpgrade::prestigeGet($pid, self::SW_TG) < (int)$r['sw_pay']) {
                $fail('您的条件不符合！');
                return;
            }
        }
        if (!empty($r['silver'])) {
            class_exists('EmsyAbyss');
            // peek later via take
        }
        if (!empty($r['silver'])) {
            if (!EmsyAbyss::takeSilver($pid, (int)$r['silver'])) {
                $fail('请带上足够银两');
                return;
            }
        }
        if (!empty($r['sw_pay'])) {
            if (!XianhunUpgrade::prestigeAdd($pid, self::SW_TG, -((int)$r['sw_pay']), '天宫声望')) {
                $fail('您的条件不符合！');
                return;
            }
        }
        if (!empty($r['items'])) {
            foreach ($r['items'] as $name => $qty) {
                $iid = TiangongItems::findExact($name);
                ItemDb::consume($pid, $iid, (int)$qty, 'tg', 'ex');
            }
        }
        $msg = '';
        if (!empty($r['sw_add'])) {
            XianhunUpgrade::prestigeAdd($pid, self::SW_TG, (int)$r['sw_add'], '天宫声望');
            $msg = '得到天宫声望+' . (int)$r['sw_add'];
        }
        if (!empty($r['give'])) {
            $gn = $r['give'][0];
            $gq = (int)$r['give'][1];
            $okGive = true;
            if (!empty($r['chance'])) {
                $okGive = (mt_rand(1, (int)$r['chance']) === 1);
            }
            if ($okGive) {
                $gid = TiangongItems::findExact($gn);
                if ($gid <= 0 && class_exists('ItemDb', false)) {
                    TiangongItems::ensure();
                    $gid = TiangongItems::findExact($gn);
                }
                if ($gid > 0) \Hxxy\Player\BagService::kai()->legacyGive($pid, $gid, $gq, 'tg', 'ex');
                $msg = '得到' . $gn . 'x' . $gq;
            } else {
                $msg = '抽取失败';
            }
        }
        if ($msg === '') $msg = '兑换成功';
        echo '<font color=black>' . $msg . '</font><br/>';
        echo self::link('返回上一级', 's_tg', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /** 真正扣减的印记全名：与礼包、金豆兑换同一件〖仙魂印记〗，不是 ensure 出来的『仙魂印记』。 */
    public static function julingMarkName()
    {
        return '〖仙魂印记〗';
    }

    public static function julingStoneName()
    {
        return '〖灵石〗';
    }

    public static function julingCostText()
    {
        return '(' . self::julingMarkName() . 'x1，' . self::julingStoneName() . 'x88)';
    }

    /** 测试钩子：name=>id。生产环境保持 null，不查测试表。 */
    public static $testIds = null;
    /** 测试钩子：itemId=>qty。生产环境保持 null，走 ItemDb。 */
    public static $testInv = null;

    public static function resetTestHooks()
    {
        self::$testIds = null;
        self::$testInv = null;
    }

    public static function resolveItemId($name)
    {
        $name = (string)$name;
        if (is_array(self::$testIds)) {
            return isset(self::$testIds[$name]) ? (int)self::$testIds[$name] : 0;
        }
        $id = 0;
        if (class_exists('TiangongItems', false) && method_exists('TiangongItems', 'findExact')) {
            $id = (int)TiangongItems::findExact($name);
        }
        if ($id <= 0 && class_exists('XianhunUpgrade', false) && method_exists('XianhunUpgrade', 'findItemId')) {
            // 不按 85 级过滤，避免〖巨灵☆护符〗/项链（78 级）被漏掉
            $id = (int)XianhunUpgrade::findItemId($name, 0);
        }
        return $id;
    }

    public static function bagQty($pid, $itemId)
    {
        $itemId = (int)$itemId;
        if (is_array(self::$testInv)) {
            return isset(self::$testInv[$itemId]) ? self::$testInv[$itemId] : 0;
        }
        if (!class_exists('ItemDb', false)) return 0;
        return ItemDb::qty((int)$pid, $itemId);
    }

    public static function bagConsume($pid, $itemId, $n, $reason, $op)
    {
        $itemId = (int)$itemId;
        if (is_array(self::$testInv)) {
            $have = isset(self::$testInv[$itemId]) ? self::$testInv[$itemId] : 0;
            if (self::qtyCmp($have, $n) < 0) return false;
            if (class_exists('BigQty', false) && method_exists('BigQty', 'sub')) {
                self::$testInv[$itemId] = BigQty::sub($have, $n);
            } else {
                self::$testInv[$itemId] = (int)$have - (int)$n;
            }
            return true;
        }
        if (!class_exists('ItemDb', false)) return false;
        return ItemDb::consume((int)$pid, $itemId, $n, $reason, $op);
    }

    public static function bagGive($pid, $itemId, $n, $reason, $op)
    {
        $itemId = (int)$itemId;
        if (is_array(self::$testInv)) {
            $have = isset(self::$testInv[$itemId]) ? self::$testInv[$itemId] : 0;
            if (class_exists('BigQty', false) && method_exists('BigQty', 'add')) {
                self::$testInv[$itemId] = BigQty::add($have, $n);
            } else {
                self::$testInv[$itemId] = (int)$have + (int)$n;
            }
            return true;
        }
        if (!class_exists('ItemDb', false)) return false;
        return \Hxxy\Player\BagService::kai()->legacyGive((int)$pid, $itemId, $n, $reason, $op);
    }

    public static function qtyCmp($a, $b)
    {
        if (class_exists('BigQty', false) && method_exists('BigQty', 'cmp')) {
            return BigQty::cmp($a, $b);
        }
        $ia = (int)$a;
        $ib = (int)$b;
        if ($ia < $ib) return -1;
        if ($ia > $ib) return 1;
        return 0;
    }

    /**
     * 选定要扣的印记：优先 〖仙魂印记〗（玩家实际持有），没有时才用『仙魂印记』。
     * 两种括号仍是不同物品，不会合并定义，也不会改数量价目。
     */
    public static function pickJulingMark($pid)
    {
        $flowerName = self::julingMarkName();
        $whiteName = "『仙魂印记』";
        $flowerId = self::resolveItemId($flowerName);
        $whiteId = self::resolveItemId($whiteName);
        if ($flowerId > 0 && self::qtyCmp(self::bagQty($pid, $flowerId), 1) >= 0) {
            return array($flowerId, $flowerName);
        }
        if ($whiteId > 0 && self::qtyCmp(self::bagQty($pid, $whiteId), 1) >= 0) {
            return array($whiteId, $whiteName);
        }
        if ($flowerId > 0) return array($flowerId, $flowerName);
        return array($whiteId, $flowerName);
    }

    /**
     * 仙魂套升巨灵☆套。返回数组，供页面输出和单元测试使用。
     * @return array
     */
    public static function tryJulingStar($pid, $idx)
    {
        $pid = (int)$pid;
        $idx = (int)$idx;
        $list = self::julingFromTo();
        $fail = array('ok' => 0, 'msg' => '您的条件不符合！', 'from' => '', 'to' => '', 'consumed' => array());
        if (!isset($list[$idx])) return $fail;
        $row = $list[$idx];
        $fail['from'] = $row['from'];
        $fail['to'] = $row['to'];
        $fromId = self::resolveItemId($row['from']);
        $toId = self::resolveItemId($row['to']);
        $markPick = self::pickJulingMark($pid);
        $markId = (int)$markPick[0];
        $markName = $markPick[1];
        $stoneName = self::julingStoneName();
        $stoneId = self::resolveItemId($stoneName);
        $lack = self::julingLack($pid, $row['from'], $fromId, $markId, $markName, $stoneId, $stoneName);
        if ($lack !== '') {
            $fail['msg'] = $lack;
            return $fail;
        }
        if ($toId <= 0) {
            $fail['msg'] = '本服还没有装备「' . $row['to'] . '」。';
            return $fail;
        }
        // 测试钩子没有装备行，仍按数量扣加。正式环境改原来那一件，失败不删装备。
        if (is_array(self::$testInv)) {
            if (!self::bagConsume($pid, $fromId, 1, 'tg', 'juling')
                || !self::bagConsume($pid, $markId, 1, 'tg', 'juling')
                || !self::bagConsume($pid, $stoneId, 88, 'tg', 'juling')
                || !self::bagGive($pid, $toId, 1, 'tg', 'juling')) {
                $fail['msg'] = self::julingLack($pid, $row['from'], $fromId, $markId, $markName, $stoneId, $stoneName);
                if ($fail['msg'] === '') $fail['msg'] = '您的条件不符合！';
                return $fail;
            }
        } else {
            $piece = self::julingPiece($pid, $row['from']);
            if (!$piece) {
                $fail['msg'] = '缺少' . $row['from'];
                return $fail;
            }
            $equipId = self::julingEquipId($row['to']);
            if ($equipId > 0) $toId = $equipId;
            $toLv = self::julingEquipLevel($toId);
            if ($toLv <= 0) {
                $fail['msg'] = '本服还没有装备「' . $row['to'] . '」。';
                return $fail;
            }
            $oldId = (int)$piece['item_id'];
            $oldLv = (int)$piece['item_level'];
            $rowId = (int)$piece['id'];
            if (!self::julingSwitch($rowId, $pid, $oldId, $toId, $toLv)) {
                $fail['msg'] = '升级失败，装备还在。';
                return $fail;
            }
            if (!self::bagConsume($pid, $markId, 1, 'tg', 'juling')) {
                self::julingSwitch($rowId, $pid, $toId, $oldId, $oldLv);
                $fail['msg'] = '缺少' . $markName . 'x1';
                return $fail;
            }
            if (!self::bagConsume($pid, $stoneId, 88, 'tg', 'juling')) {
                self::bagGive($pid, $markId, 1, 'tg', 'juling-rollback');
                self::julingSwitch($rowId, $pid, $toId, $oldId, $oldLv);
                $fail['msg'] = '缺少' . $stoneName . 'x88';
                return $fail;
            }
        }
        return array(
            'ok' => 1,
            'msg' => '恭喜你！升级' . $row['to'] . '成功',
            'from' => $row['from'],
            'to' => $row['to'],
            'consumed' => array(
                $row['from'] => 1,
                $markName => 1,
                $stoneName => 88,
            ),
        );
    }

    /**
     * 缺什么就写什么。装备、印记、灵石一起列出来。
     * 本服没有这件物品时单独说明，不和数量不够混在一句「条件不符合」里。
     */
    private static function julingLack($pid, $fromName, $fromId, $markId, $markName, $stoneId, $stoneName)
    {
        $short = array();
        $missingDef = array();
        if (is_array(self::$testInv)) {
            if ((int)$fromId <= 0) $missingDef[] = $fromName;
            elseif (self::qtyCmp(self::bagQty($pid, $fromId), 1) < 0) $short[] = $fromName;
        } elseif (!class_exists('ItemDb', false) || !self::julingPiece($pid, $fromName)) {
            $short[] = $fromName;
        }
        if ((int)$markId <= 0) $missingDef[] = $markName;
        elseif (self::qtyCmp(self::bagQty($pid, $markId), 1) < 0) $short[] = $markName . 'x1';
        if ((int)$stoneId <= 0) $missingDef[] = $stoneName;
        elseif (self::qtyCmp(self::bagQty($pid, $stoneId), 88) < 0) {
            $have = self::bagQty($pid, $stoneId);
            $gap = '88';
            if (class_exists('BigQty', false) && method_exists('BigQty', 'sub')) {
                $gap = BigQty::sub('88', $have);
            } else {
                $gap = (string)(88 - (int)$have);
            }
            $short[] = $stoneName . 'x' . $gap;
        }
        $msg = '';
        if ($short) $msg = '缺少' . implode('、', $short);
        if ($missingDef) {
            $tail = '本服还没有' . implode('、', $missingDef);
            $msg = $msg === '' ? $tail : ($msg . '。' . $tail);
        }
        return $msg;
    }

    /** 背包里的那件优先，没有再找身上穿的。 */
    private static function julingPiece($pid, $name)
    {
        $sql = 'SELECT pi.id, pi.item_id, pi.item_level FROM player_item pi JOIN item_def d ON d.id=pi.item_id WHERE pi.player_id=? AND pi.location=? AND d.name=? AND pi.qty>0 ORDER BY pi.id LIMIT 1';
        foreach (array('bag', 'equip') as $loc) {
            $row = ItemDb::one($sql, 'iss', array((int)$pid, $loc, (string)$name));
            if ($row) return $row;
        }
        return null;
    }

    /** 同名时取能穿的那一件，不拿材料行。 */
    private static function julingEquipId($name)
    {
        $row = ItemDb::one('SELECT id FROM item_def WHERE name=? AND enabled=1 AND slot_id>0 ORDER BY id ASC LIMIT 1', 's', array((string)$name));
        return $row ? (int)$row['id'] : 0;
    }

    /** 目标必须是能穿的装备，不能是同名材料。 */
    private static function julingEquipLevel($itemId)
    {
        $row = ItemDb::one('SELECT level_req, slot_id FROM item_def WHERE id=? AND enabled=1 LIMIT 1', 'i', array((int)$itemId));
        if (!$row || (int)$row['slot_id'] <= 0) return 0;
        return (int)$row['level_req'] > 0 ? (int)$row['level_req'] : 85;
    }

    private static function julingSwitch($rowId, $pid, $fromId, $toId, $toLv)
    {
        if (!class_exists('ItemDb', false)) return false;
        $db = ItemDb::conn();
        if (!$db) return false;
        $st = $db->prepare('UPDATE player_item SET item_id=?, item_level=? WHERE id=? AND player_id=? AND item_id=?');
        if (!$st) return false;
        $rowId = (int)$rowId;
        $pid = (int)$pid;
        $fromId = (int)$fromId;
        $toId = (int)$toId;
        $toLv = (int)$toLv;
        $st->bind_param('iiiii', $toId, $toLv, $rowId, $pid, $fromId);
        $ok = $st->execute();
        $n = $st->affected_rows;
        $st->close();
        return $ok && $n === 1;
    }

    public static function doJulingStar($idx, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (!is_array(self::$testIds) && class_exists('TiangongItems', false)) {
            TiangongItems::ensure();
        }
        $res = self::tryJulingStar($wjid, $idx);
        echo '<font color=black>' . $res['msg'] . '</font><br/>';
        if (!empty($res['ok']) && !empty($res['consumed'])) {
            foreach ($res['consumed'] as $name => $qty) {
                if ($name === $res['from']) continue;
                echo '<font color=black>失去：' . $name . 'x' . (int)$qty . '</font><br/>';
            }
        }
        echo self::link('返回上一级', 'tg_xiaojuling', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        XianhunUpgrade::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function campGuideText()
    {
        return "玩家可以在天宫接引殿加入仙界和魔界的阵营。\n"
            . "玩家第一次加入阵营时将在装备栏中开启法宝和坐骑栏（退出阵营法宝和坐骑栏仍然有效）。\n"
            . "在天宫凌霄宝殿每周有一次机会放弃阵营。\n"
            . "当一方阵营人数超出另一方阵营人数较多时，该方阵营不可再加入。\n"
            . "\n"
            . "在阵营区域将会强制开启阵营玩家PK开关。\n"
            . "敌对阵营双方PK不计算红黄名规则。\n"
            . "阵营玩家开关后可以和非阵营玩家、同阵营玩家PK，计算红黄名规则。\n"
            . "\n"
            . "加入阵营后，即可通过各种途径获得阵营声望。\n"
            . "最基本的3种获得途径为：使用道具增加阵营声望，完成任务获得阵营声望，杀死对方阵营玩家获得阵营声望。\n"
            . "玩家杀死对方阵营玩家每天最多只能获取1000点阵营声望，阵营玩家每天从同一个人获取的声望最多100点。\n"
            . "已加入阵营的玩家可通过杀死对立阵营玩家获取阵营声望，获取的声望值由被杀死玩家的等级决定。\n"
            . "杀死的玩家等级越高，杀死该玩家后获取的声望越多。\n"
            . "\n"
            . "玩家加入任意一方散仙即可在对应的阵营指挥部（【双龙桥】区域）购买获得一件法宝装备。\n"
            . "法宝装备可通过杀死对立阵营的玩家获取经验，获取的经验值由被杀死玩家的等级和被杀死玩家的法宝等级决定。\n"
            . "法宝装备每天最多只能获取1000000点经验，法宝装备每天从同一个人获取的经验不能超过50000点。\n"
            . "杀死的玩家等级越高，法宝装备获取的经验越多。\n"
            . "\n"
            . "法宝为特殊装备物品，使用效果同普通装备，可装备，可解除或存放在物品栏及仓库。\n"
            . "法宝可以在阵营（【双龙桥】区域阵营指挥部）不断升级到一定程度后可以在新的阵营（【轩辕坟】区域通过【双龙桥】白无常传送）升级，升级后属性会提升。\n"
            . "\n"
            . "玩家加入任意一方散仙阵营后，即可在对应的阵营指挥部（【双龙桥】区域）购买获得该阵营的散仙坐骑。\n"
            . "部分装备坐骑后会为坐骑主人增加一定的属性，部分坐骑会增加大量的生命值和一定的躲闪，暴击效果。\n"
            . "躲闪效果可以让法宝坐骑主人有一定几率躲开对方的攻击，PK和打怪时均有效。\n"
            . "暴击效果可以让法宝坐骑主人有一定几率使自己的伤害双倍（由于元素防御等加成，实际伤害幅在1.85左右），PK和打怪时均有效。";
    }

    public static function renderGuide($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $t = self::campGuideText();
        $t = str_replace("\n", "<br/>", $t);
        $h = $t . '<br/>=======================<br/>';
        if (class_exists('FactionCamp', false)) {
            $h .= FactionCamp::link('返回游戏', 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 2) . '<br/>';
            $h .= FactionCamp::link('返回场景', 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 2) . '<br/>';
        }
        return $h;
    }

    public static function renderHunter($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = "接引殿<br/>";
        $h .= "不知从哪儿来的一位怪物猎人<br/>";
        if (class_exists('FactionCamp', false)) {
            $h .= FactionCamp::link("攻击『活动』怪物猎人", 'camp_hunter_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            $h .= "怪物猎人:猎捕怪物，获得更快升级！<br/>";
            $h .= "=======================<br/>";
            $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return $h;
    }

    public static function renderHunterAtk($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = "兑换消耗未见<br/>";
        if (class_exists('FactionCamp', false)) {
            $h .= FactionCamp::link('返回上一级', 'camp_hunter', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return $h;
    }

    public static function renderEntranceStub($title, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = $title . '<br/>';
        if (class_exists('FactionCamp', false)) {
            $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return $h;
    }
}
