<?php
/**
 * 玄武门商人：丫币商店、宝石升级、财神兑换（文案按参考服原页）。
 * 丫币与本服「西游币」共用余额（RuyiDb::getXiyouCoin）。
 */
class_exists('RuyiDb');

class Xuanwumen
{
    /** 参考服展示名 => 已有或新增物品 id */
    public static function idByName($name)
    {
        static $map = null;
        if ($map === null) {
            $map = array(
                '〖金豆〗' => 9322,
                '〖幸运宝石〗' => 9303,
                '〖一亿银两包〗' => 9307,
                '〖金龙宝箱〗' => 9302,
                '〖帝王权杖〗' => 9313,
                '【元素之王】(传说)' => 9571,
                '【财气兵器宝石（攻）】' => 9552,
                '【财气兵器宝石（攻）Ⅱ】' => 9553,
                '【财气兵器宝石（攻）Ⅲ】' => 9554,
                '【财气兵器宝石（攻）Ⅳ】' => 9555,
                '【财气兵器宝石（攻）Ⅴ】' => 9556,
                '【财气兵器宝石（防）】' => 9557,
                '【财气兵器宝石（防）Ⅱ】' => 9558,
                '【财气兵器宝石（防）Ⅲ】' => 9559,
                '【财气兵器宝石（防）Ⅳ】' => 9560,
                '【财气兵器宝石（防）Ⅴ】' => 9561,
                '【财气兵器宝石（魔）】' => 9562,
                '【财气兵器宝石（魔）Ⅱ】' => 9563,
                '【财气兵器宝石（魔）Ⅲ】' => 9564,
                '【财气兵器宝石（魔）Ⅳ】' => 9565,
                '【财气兵器宝石（魔）Ⅴ】' => 9566,
                '【财气防具宝石（攻）】' => 9523,
                '【财气防具宝石（攻）Ⅱ】' => 9524,
                '【财气防具宝石（攻）Ⅲ】' => 9525,
                '【财气防具宝石（攻）Ⅳ】' => 9526,
                '【财气防具宝石（攻）Ⅴ】' => 9527,
                '【财气防具宝石（防）】' => 9528,
                '【财气防具宝石（防）Ⅱ】' => 9529,
                '【财气防具宝石（防）Ⅲ】' => 9530,
                '【财气防具宝石（防）Ⅳ】' => 9531,
                '【财气防具宝石（防）Ⅴ】' => 9532,
                '【财气防具宝石（魔）】' => 9533,
                '【财气防具宝石（魔）Ⅱ】' => 9534,
                '【财气防具宝石（魔）Ⅲ】' => 9535,
                '【财气防具宝石（魔）Ⅳ】' => 9536,
                '【财气防具宝石（魔）Ⅴ】' => 9537,
                '【冠军兵器宝石（攻）】' => 9575,
                '【冠军兵器宝石（防）】' => 9576,
                '【冠军兵器宝石（魔）】' => 9577,
                '【冠军防具宝石（攻）】' => 9578,
                '【冠军防具宝石（防）】' => 9579,
                '【冠军防具宝石（魔）】' => 9580,
                '〖10000元超丰厚魔王宝箱〗（2026）' => 10001,
                '〖10000元超丰厚魔王宝箱〗（2022）' => 10002,
                '〖10000元超丰厚魔王宝箱〗（2023）' => 10003,
                '〖100元超丰厚魔王宝箱〗（2018）' => 10004,
                '〖5000元超丰厚魔王宝箱〗（2020）' => 10005,
                '〖5000元超丰厚魔王宝箱〗（2018）' => 10006,
                '〖2000元超丰厚魔王宝箱〗（2020）' => 10007,
                '〖2000元超丰厚魔王宝箱〗（2018）' => 10008,
                '〖500元超丰厚魔王宝箱〗（2018）' => 10009,
                '〖跨服装甲〗' => 10010,
                '〖击晕书5〗' => 10011,
                '〖1000万负重券〗' => 52,
                '〖自立门户令牌〗' => 10012,
                '〖财气兵器宝石箱(攻)〗' => 10013,
                '〖财气兵器宝石箱(魔)〗' => 10014,
                '〖财气兵器宝石箱(防)〗' => 10015,
                '〖财气防具宝石箱(攻)〗' => 10016,
                '〖财气防具宝石箱(魔)〗' => 10017,
                '〖财气防具宝石箱(防)〗' => 10018,
                '〖冰元丹（防）〗' => 10019,
                '〖火元丹（防）〗' => 10020,
                '〖雷元丹（防）〗' => 10021,
                '〖雷元丹(防)宝箱(10)〗' => 10022,
                '〖冰元丹(防)宝箱(10)〗' => 10023,
                '〖火元丹(防)宝箱(10)〗' => 10024,
                '〖雷元丹(防)宝箱(25)〗' => 10025,
                '〖冰元丹(防)宝箱(25)〗' => 10026,
                '〖火元丹(防)宝箱(25)〗' => 10027,
                '〖雷元丹(防)宝箱(60)〗' => 10028,
                '〖冰元丹(防)宝箱(60)〗' => 10029,
                '〖火元丹(防)宝箱(60)〗' => 10030,
                '〖雷元丹(防)宝箱(150)〗' => 10031,
                '〖冰元丹(防)宝箱(150)〗' => 10032,
                '〖火元丹(防)宝箱(150)〗' => 10033,
                '【天元金丹】' => 10034,
                '〖天元金丹宝箱(20)〗' => 10035,
                '〖天元金丹宝箱(50)〗' => 10036,
                '〖天元金丹宝箱(150)〗' => 10037,
                '〖天元金丹宝箱(500)〗' => 10038,
                '〖异兽丸〗' => 10039,
                '〖猛兽丸〗' => 10040,
                '〖灵兽丸〗' => 10041,
                '【冠军兵器宝石（血）】' => 10042,
                '【冠军防具宝石（血）】' => 10043,
                '【冠军武器宝石召唤箱】' => 10044,
                '【冠军防具宝石召唤箱】' => 10045,
                '【冠军宝石召唤箱】' => 10046,
                '【财气兵器宝石Ⅴ召唤箱】' => 10047,
                '【财气防具宝石Ⅴ召唤箱】' => 10048,
                '【财气宝石Ⅴ召唤箱】' => 10049,
                '【财气兵器宝石召唤箱】' => 10050,
                '【财气防具宝石召唤箱】' => 10051,
                '〖幸运福袋〗' => 10052,
                '〖财神专属兑换券(徽章)〗' => 10054,
                '〖加持的防具宝石箱〗' => 10055,
                '〖一万年蟠桃〗' => 10056,
                '〖十亿银两包〗' => 10057,
                '〖开户凭证〗' => 10058,
                '【百步穿杨】(传说)' => 10059,
                '【自然之力】(传说)' => 10060,
                '【刺客克星】(传说)' => 10061,
                '【麒骸骨戒】(传说)' => 10062,
                '【微步之影】(传说)' => 10063,
                '〖全能之王〗' => 10064,
                '〖破绽聚焦〗' => 10065,
                '【元素之皇】(史诗)' => 10066,
                '【百发百中】(史诗)' => 10067,
                '【幻影无痕】(史诗)' => 10068,
                '【万物之灵】(史诗)' => 10069,
            );
        }
        return isset($map[$name]) ? (int)$map[$name] : 0;
    }

    public static function shops()
    {
        return array(
            'smsr' => array(
                'legacy' => 30019,
                'page' => 789,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买金豆！',
                    '1=10丫丫币！',
                    '点击下方买东西就可以购买金豆了！',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'after_buy' => array('本次优惠周期为两个星期'),
                'items' => array(
                    '〖10000元超丰厚魔王宝箱〗（2026）' => 100000,
                    '〖10000元超丰厚魔王宝箱〗（2022）' => 100000,
                    '〖10000元超丰厚魔王宝箱〗（2023）' => 100000,
                    '〖100元超丰厚魔王宝箱〗（2018）' => 1000,
                    '〖5000元超丰厚魔王宝箱〗（2020）' => 50000,
                    '〖5000元超丰厚魔王宝箱〗（2018）' => 50000,
                    '〖2000元超丰厚魔王宝箱〗（2020）' => 20000,
                    '〖2000元超丰厚魔王宝箱〗（2018）' => 20000,
                    '〖500元超丰厚魔王宝箱〗（2018）' => 5000,
                ),
            ),
            'miji' => array(
                'legacy' => 30020,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '【购买宝箱能享受更大优惠】',
                    '【只有购买并使用宝箱才能获得回馈积分以及每日消费统计】',
                ),
                'items' => array(
                    '〖跨服装甲〗' => 1000,
                    '〖击晕书5〗' => 1000,
                    '〖1000万负重券〗' => 1000,
                    '〖自立门户令牌〗' => 100,
                ),
            ),
            'baoshi' => array(
                'legacy' => 30021,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买财气宝石了！',
                    '1元=10丫丫币！',
                    '点击下方买东西就可以购买了！',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'tip' => '神秘商人:购买宝箱可以获得消费积分和更大优惠哟！',
                'items' => array(
                    '〖财气兵器宝石箱(攻)〗' => 1500,
                    '〖财气兵器宝石箱(魔)〗' => 1500,
                    '〖财气兵器宝石箱(防)〗' => 1500,
                    '〖财气防具宝石箱(攻)〗' => 1500,
                    '〖财气防具宝石箱(魔)〗' => 1500,
                    '〖财气防具宝石箱(防)〗' => 1500,
                    '【财气兵器宝石（攻）】' => 500,
                    '【财气兵器宝石（魔）】' => 500,
                    '【财气兵器宝石（防）】' => 500,
                    '【财气防具宝石（攻）】' => 500,
                    '【财气防具宝石（魔）】' => 500,
                    '【财气防具宝石（防）】' => 500,
                ),
            ),
            'yuandan' => array(
                'legacy' => 30022,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买天元金丹了！',
                    '1元=10丫丫币！',
                    '点击下方买东西就可以购买了！',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'tip' => '神秘商人:购买宝箱可以获得消费积分和更大优惠哟！',
                'items' => array(
                    '〖冰元丹（防）〗' => 150,
                    '〖火元丹（防）〗' => 150,
                    '〖雷元丹（防）〗' => 150,
                    '〖雷元丹(防)宝箱(10)〗' => 1000,
                    '〖冰元丹(防)宝箱(10)〗' => 1000,
                    '〖火元丹(防)宝箱(10)〗' => 1000,
                    '〖雷元丹(防)宝箱(25)〗' => 2000,
                    '〖冰元丹(防)宝箱(25)〗' => 2000,
                    '〖火元丹(防)宝箱(25)〗' => 2000,
                    '〖雷元丹(防)宝箱(60)〗' => 4000,
                    '〖冰元丹(防)宝箱(60)〗' => 4000,
                    '〖火元丹(防)宝箱(60)〗' => 4000,
                    '〖雷元丹(防)宝箱(150)〗' => 8000,
                    '〖冰元丹(防)宝箱(150)〗' => 8000,
                    '〖火元丹(防)宝箱(150)〗' => 8000,
                ),
            ),
            'jindan' => array(
                'legacy' => 30023,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买天元金丹了！',
                    '1元=10丫丫币！',
                    '点击下方买东西就可以购买了！',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'tip' => '神秘商人:购买宝箱可以获得消费积分和更大优惠哟！',
                'items' => array(
                    '【天元金丹】' => 100,
                    '〖天元金丹宝箱(20)〗' => 1000,
                    '〖天元金丹宝箱(50)〗' => 2000,
                    '〖天元金丹宝箱(150)〗' => 5000,
                    '〖天元金丹宝箱(500)〗' => 10000,
                    '〖异兽丸〗' => 1000,
                    '〖猛兽丸〗' => 1000,
                    '〖灵兽丸〗' => 1000,
                ),
            ),
            'champion' => array(
                'legacy' => 30024,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买！',
                    '1元=10丫丫币！',
                    '点击下方买东西就可以购买了！',
                    '【冠军宝石】加〖幸运宝石〗x2兑换为【冠军宝石召唤箱】(重新使用可以召唤其他其他属性的宝石)',
                    '【冠军宝石召唤箱】加〖幸运宝石〗x20可以进行武器/防具类别互换！',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'tip' => '神秘商人:这里可以查看到〖冠军宝石〗的属性和购买！',
                'items' => array(
                    '〖帝王权杖〗' => 80000,
                    '【冠军兵器宝石（攻）】' => 25000,
                    '【冠军兵器宝石（魔）】' => 25000,
                    '【冠军兵器宝石（防）】' => 25000,
                    '【冠军防具宝石（攻）】' => 25000,
                    '【冠军防具宝石（魔）】' => 25000,
                    '【冠军防具宝石（防）】' => 25000,
                ),
                'exchanges' => array(
                    array(array('【冠军兵器宝石（攻）】' => 1, '〖幸运宝石〗' => 2), '【冠军武器宝石召唤箱】'),
                    array(array('【冠军兵器宝石（魔）】' => 1, '〖幸运宝石〗' => 2), '【冠军武器宝石召唤箱】'),
                    array(array('【冠军兵器宝石（防）】' => 1, '〖幸运宝石〗' => 2), '【冠军武器宝石召唤箱】'),
                    array(array('【冠军兵器宝石（血）】' => 1, '〖幸运宝石〗' => 2), '【冠军武器宝石召唤箱】'),
                    array(array('【冠军防具宝石（攻）】' => 1, '〖幸运宝石〗' => 2), '【冠军防具宝石召唤箱】'),
                    array(array('【冠军防具宝石（魔）】' => 1, '〖幸运宝石〗' => 2), '【冠军防具宝石召唤箱】'),
                    array(array('【冠军防具宝石（防）】' => 1, '〖幸运宝石〗' => 2), '【冠军防具宝石召唤箱】'),
                    array(array('【冠军防具宝石（血）】' => 1, '〖幸运宝石〗' => 2), '【冠军防具宝石召唤箱】'),
                    array(array('【冠军武器宝石召唤箱】' => 1, '〖幸运宝石〗' => 20), '【冠军防具宝石召唤箱】'),
                    array(array('【冠军防具宝石召唤箱】' => 1, '〖幸运宝石〗' => 20), '【冠军武器宝石召唤箱】'),
                ),
            ),
            'cqv' => array(
                'legacy' => 30025,
                'page' => 794,
                'home' => array(
                    '玄武门',
                    '你想要什么呢？',
                    '可以使用丫丫币，在这里购买！',
                    '1元=10丫丫币！',
                    '点击下方买东西就可以购买了！',
                    '',
                    '这里可以将拥有的【财气宝石Ⅴ】加〖幸运宝石〗x2兑换为【财气宝石Ⅴ召唤箱】(重新使用可以召唤其他其他属性的宝石，也可以在宝石升级处兑换为其他类别的宝箱)',
                    '【购买宝箱能享受更大优惠】',
                    '【购买并使用宝箱才能获得消费积分以及每日消费统计】',
                ),
                'tip' => '神秘商人:这里可以查看到V级财气宝石的属性和购买！购买宝箱可以获得消费积分和更大优惠哟！',
                'items' => array(
                    '【财气兵器宝石（攻）Ⅴ】' => 15000,
                    '【财气兵器宝石（魔）Ⅴ】' => 15000,
                    '【财气兵器宝石（防）Ⅴ】' => 15000,
                    '【财气防具宝石（攻）Ⅴ】' => 15000,
                    '【财气防具宝石（魔）Ⅴ】' => 15000,
                    '【财气防具宝石（防）Ⅴ】' => 15000,
                ),
                'exchanges' => array(
                    array(array('【财气兵器宝石（攻）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气兵器宝石Ⅴ召唤箱】'),
                    array(array('【财气兵器宝石（魔）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气兵器宝石Ⅴ召唤箱】'),
                    array(array('【财气兵器宝石（防）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气兵器宝石Ⅴ召唤箱】'),
                    array(array('【财气防具宝石（攻）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气防具宝石Ⅴ召唤箱】'),
                    array(array('【财气防具宝石（魔）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气防具宝石Ⅴ召唤箱】'),
                    array(array('【财气防具宝石（防）Ⅴ】' => 1, '〖幸运宝石〗' => 2), '【财气防具宝石Ⅴ召唤箱】'),
                ),
            ),
        );
    }

    public static function shopByLegacy($legacy)
    {
        foreach (self::shops() as $k => $s) {
            if ((int)$s['legacy'] === (int)$legacy) return $k;
        }
        return '';
    }

    /** npcc 编码：shopNo*100000 + act*1000 + slot；30019-30025 视为对应商店首页 */
    public static function decode($npcc, $defaultKey)
    {
        $npcc = (int)$npcc;
        $keys = array('smsr' => 1, 'miji' => 2, 'baoshi' => 3, 'yuandan' => 4, 'jindan' => 5, 'champion' => 6, 'cqv' => 7);
        $byNo = array_flip($keys);
        if ($npcc >= 30019 && $npcc <= 30025) {
            $k = self::shopByLegacy($npcc);
            return array($k !== '' ? $k : $defaultKey, 0, 0);
        }
        if ($npcc <= 0) return array($defaultKey, 0, 0);
        $no = (int)floor($npcc / 100000);
        $act = (int)floor(($npcc % 100000) / 1000);
        $slot = $npcc % 1000;
        if (isset($byNo[$no])) return array($byNo[$no], $act, $slot);
        return array($defaultKey, 0, 0);
    }

    public static function code($shopKey, $act, $slot)
    {
        $keys = array('smsr' => 1, 'miji' => 2, 'baoshi' => 3, 'yuandan' => 4, 'jindan' => 5, 'champion' => 6, 'cqv' => 7);
        $no = isset($keys[$shopKey]) ? $keys[$shopKey] : 1;
        return $no * 100000 + ((int)$act) * 1000 + (int)$slot;
    }

    public static function link($text, $page, $arg)
    {
        global $wjid, $a1, $cmid, $cdid, $clj, $npc;
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $arg;
        return "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>{$text}</a>";
    }

    public static function linkQty($text, $page, $arg, $qty)
    {
        global $wjid, $a1, $cmid, $cdid, $clj, $npc;
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $arg;
        $qty = (int)$qty;
        return "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1&&buy_qty={$qty}'>{$text}</a>";
    }

    public static function bagLine($wjid)
    {
        $cap = 0;
        if (function_exists('iv_bag_cap')) {
            $c = iv_bag_cap($wjid);
            $cap = isset($c[0]) ? (int)$c[0] : 0;
        }
        $silver = \Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag');
        $wt = ItemDb::weight($wjid, 'bag');
        echo "你身上有银两:" . $silver . "两<br/>";
        echo "负重:" . $wt . "/" . $cap . "<br/>";
    }

    public static function yabiLine($wjid)
    {
        $cap = 0;
        if (function_exists('iv_bag_cap')) {
            $c = iv_bag_cap($wjid);
            $cap = isset($c[0]) ? (int)$c[0] : 0;
        }
        echo "你帐户有丫币:" . (int)RuyiDb::getXiyouCoin($wjid) . "<br/>";
        echo "负重:" . ItemDb::weight($wjid, 'bag') . "/" . $cap . "<br/>";
    }

    public static function itemList($shop)
    {
        $list = array();
        $n = 1;
        foreach ($shop['items'] as $name => $price) {
            $list[$n] = array('name' => $name, 'price' => (int)$price, 'id' => self::idByName($name));
            $n++;
        }
        return $list;
    }

    public static function renderShop($defaultKey)
    {
        global $npcc, $wjid, $a1;
        include_once dirname(__DIR__, 2) . '/src/Game/Item/item_view.php';
        $decoded = self::decode(isset($npcc) ? $npcc : 0, $defaultKey);
        $key = $decoded[0];
        $act = $decoded[1];
        $slot = $decoded[2];
        $shops = self::shops();
        if (!isset($shops[$key])) $key = $defaultKey;
        $shop = $shops[$key];
        $page = (int)$shop['page'];
        $list = self::itemList($shop);
        $msg = '';

        if ($act === 3 && isset($list[$slot])) {
            if (self::waiZhan()) {
                echo "请从游戏页面里购买。<br/>";
                echo self::link('返回列表', $page, self::code($key, 1, 0)) . "<br/>";
                echo self::link('返回游戏', 2, 0) . "<br/>";
                return;
            }
            $qty = 1;
            if (isset($_REQUEST['buy_qty'])) $qty = (int)$_REQUEST['buy_qty'];
            elseif (isset($_REQUEST['count'])) $qty = (int)$_REQUEST['count'];
            if ($qty < 1) $qty = 1;
            $it = $list[$slot];
            $cost = $it['price'] * $qty;
            $have = (int)RuyiDb::getXiyouCoin($wjid);
            if ($it['id'] <= 0) {
                $msg = "<font color='red'>找不到该物品！</font><br/><br/>";
            } elseif ($have < $cost) {
                $msg = "<font color='red'>购买失败：丫币不足！需要 {$cost}，你只有 {$have}。</font><br/><br/>";
            } else {
                RuyiDb::addXiyouCoin($wjid, -$cost);
                \Hxxy\Player\BagService::kai()->legacyGive($wjid, $it['id'], $qty, 'buy_xuanwumen');
                $msg = "<font color='green'>购买成功！花费 {$cost} 丫币，获得 " . htmlspecialchars($it['name'], ENT_QUOTES, 'UTF-8') . " x{$qty}。</font><br/><br/>";
            }
            echo $msg;
            echo self::link('返回商品详情', $page, self::code($key, 2, $slot)) . "<br/>";
            echo self::link('返回列表', $page, self::code($key, 1, 0)) . "<br/>";
            echo "<br/>" . self::link('返回游戏', 2, 0) . "<br/>";
            return;
        }

        if ($act === 4 && !empty($shop['exchanges']) && isset($shop['exchanges'][$slot - 1])) {
            if (self::waiZhan()) {
                echo "请从游戏页面里兑换。<br/>";
                echo self::link('返回游戏', 2, 0) . "<br/>";
                return;
            }
            echo self::doExchange($shop['exchanges'][$slot - 1]);
            echo self::link('返回游戏', 2, 0) . "<br/>";
            echo self::link('返回场景', 2, 0) . "<br/>";
            return;
        }

        if ($act === 2 && isset($list[$slot])) {
            self::renderDetail($key, $page, $list[$slot], $slot);
            return;
        }

        if ($act === 1) {
            self::bagLine($wjid);
            echo "请选择你要购买的物品：<br/>";
            foreach ($list as $num => $it) {
                $label = $num . '.' . $it['name'] . '(' . $it['price'] . '丫币)';
                echo self::link($label, $page, self::code($key, 2, $num)) . "<br/>";
            }
            echo self::link('返回游戏', 2, 0) . "<br/>";
            return;
        }

        // 首页
        foreach ($shop['home'] as $line) {
            echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . "<br/>";
        }
        echo self::link('买东西', $page, self::code($key, 1, 0)) . "<br/>";
        if (!empty($shop['exchanges'])) {
            $i = 1;
            foreach ($shop['exchanges'] as $ex) {
                $from = $ex[0];
                $to = $ex[1];
                // 参考服首页链接只写「材料宝石兑换目标」，不写幸运宝石数量
                $fromNames = array_keys($from);
                $left = $fromNames[0];
                $label = $left . '兑换' . $to;
                echo self::link($label, $page, self::code($key, 4, $i)) . "<br/>";
                $i++;
            }
        }
        if (!empty($shop['after_buy'])) {
            echo "<br/>";
            foreach ($shop['after_buy'] as $line) echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . "<br/>";
        } elseif (!empty($shop['tip'])) {
            echo "<br/>" . htmlspecialchars($shop['tip'], ENT_QUOTES, 'UTF-8') . "<br/>";
        }
        echo "=====================<br/><br/>";
        echo self::link('返回游戏', 2, 0) . "<br/>";
    }

    public static function renderDetail($key, $page, $it, $slot)
    {
        global $wjid;
        $def = $it['id'] > 0 ? ItemDb::def($it['id']) : null;
        echo "[我的物品]<br/>";
        echo htmlspecialchars($it['name'], ENT_QUOTES, 'UTF-8') . "<br/>";
        $type = $def && !empty($def['type_text']) ? $def['type_text'] : '消耗品';
        echo "道具类别:" . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . "<br/>";
        if ($def) {
            $desc = iv_bind_prefix($def) . $def['description'];
            $desc = str_replace("\n", "<br/>", htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'));
            // 上面把中文括号弄成实体了，参考页是原文；htmlspecialchars 是安全的
            echo $desc . "<br/>";
            if (!empty($def['extra_desc'])) {
                $ex = str_replace("\n", "<br/>", htmlspecialchars($def['extra_desc'], ENT_QUOTES, 'UTF-8'));
                echo $ex . "<br/>";
            }
            if ((int)$def['level_req'] > 1 && strpos($def['extra_desc'] . $def['description'], '需要等级') === false && strpos($def['extra_desc'], '级以上') === false) {
                echo "需要等级" . (int)$def['level_req'] . "级<br/>";
            }
            echo iv_attr_lines($it['id']);
            echo "重量:" . (int)$def['weight'] . "<br/>";
        } else {
            echo "重量:0<br/>";
        }
        self::yabiLine($wjid);
        echo "<br/>";
        echo self::linkQty('购买+5', $page, self::code($key, 3, $slot), 5) . "<br/>";
        echo self::linkQty('购买+10', $page, self::code($key, 3, $slot), 10) . "<br/>";
        echo self::linkQty('购买+20', $page, self::code($key, 3, $slot), 20) . "<br/><br/>";
        global $cmid, $cdid, $clj, $npc, $a1;
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = self::code($key, 3, $slot);
        echo "请输入你要购买的数量：<br/>";
        echo "<form action='xy.php' method='get'>";
        echo "<input type='hidden' name='uid' value='" . (int)$wjid . "'>";
        echo "<input type='hidden' name='sid' value='" . htmlspecialchars($a1, ENT_QUOTES, 'UTF-8') . "'>";
        echo "<input type='hidden' name='cmd' value='{$cmid}'>";
        echo "<input type='text' name='count' value='1' maxlength='5'> ";
        echo "<input type='submit' title='购买' value='购买'><br/></form><br/>";
        echo self::link('返回列表', $page, self::code($key, 1, 0)) . "<br/>";
        echo self::link('返回游戏', 2, 0) . "<br/>";
    }

    /** $ex = array(array(name=>qty...), toName) */
    public static function doExchange($ex)
    {
        global $wjid;
        $need = $ex[0];
        $to = $ex[1];
        foreach ($need as $name => $qty) {
            $id = self::idByName($name);
            $have = $id > 0 ? (int)ItemDb::qty($wjid, $id) : 0;
            if ($have < $qty) {
                return "你的" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            }
        }
        foreach ($need as $name => $qty) {
            ItemDb::consume($wjid, self::idByName($name), $qty, 'xw_ex');
        }
        $tid = self::idByName($to);
        if ($tid > 0) \Hxxy\Player\BagService::kai()->legacyGive($wjid, $tid, 1, 'xw_ex');
        return "兑换成功！获得" . htmlspecialchars($to, ENT_QUOTES, 'UTF-8') . "x1<br/>";
    }

    /** 财气宝石升级配方 */
    public static function upgrades()
    {
        $groups = array();
        $kinds = array(
            '【财气兵器宝石（攻）】',
            '【财气兵器宝石（魔）】',
            '【财气兵器宝石（防）】',
            '【财气防具宝石（攻）】',
            '【财气防具宝石（魔）】',
            '【财气防具宝石（防）】',
        );
        $suffix = array(1 => '', 2 => 'Ⅱ', 3 => 'Ⅲ', 4 => 'Ⅳ', 5 => 'Ⅴ');
        foreach ($kinds as $base) {
            $g = array();
            for ($lv = 1; $lv <= 4; $lv++) {
                $from = ($lv === 1) ? $base : preg_replace('/】$/u', $suffix[$lv] . '】', $base);
                $to = preg_replace('/】$/u', $suffix[$lv + 1] . '】', $base);
                $luck = $lv; // Ⅰ→Ⅱ 要 1 颗（文案无 x），之后 x2/x3/x4
                $g[] = array('from' => $from, 'from_qty' => 2, 'luck' => $luck, 'to' => $to);
            }
            $groups[] = $g;
        }
        $groups[] = array(
            array('from' => '【财气防具宝石Ⅴ召唤箱】', 'from_qty' => 1, 'luck' => 5, 'to' => '【财气兵器宝石Ⅴ召唤箱】', 'is_box' => 1),
            array('from' => '【财气兵器宝石Ⅴ召唤箱】', 'from_qty' => 1, 'luck' => 5, 'to' => '【财气防具宝石Ⅴ召唤箱】', 'is_box' => 1),
        );
        return $groups;
    }

    public static function renderUpgrade($doIndex)
    {
        global $wjid;
        $recipes = array();
        foreach (self::upgrades() as $g) {
            foreach ($g as $r) $recipes[] = $r;
        }
        if ($doIndex > 0 && $doIndex <= count($recipes) && isset($recipes[$doIndex - 1])) {
            if (self::waiZhan()) {
                echo "请从游戏页面里升级。<br/>";
            } else {
                $r = $recipes[$doIndex - 1];
                echo self::tryUpgrade($r);
            }
        }
        echo "在这里可以将〖财气宝石〗系列进行升级<br/>";
        $idx = 1;
        $groups = self::upgrades();
        $ng = count($groups);
        foreach ($groups as $gi => $g) {
            foreach ($g as $r) {
                $luckTxt = ((int)$r['luck'] === 1) ? '〖幸运宝石〗' : ('〖幸运宝石〗x' . (int)$r['luck']);
                $fromTxt = $r['from'] . (((int)$r['from_qty'] > 1) ? ('x' . (int)$r['from_qty']) : '');
                $line = $fromTxt . '+' . $luckTxt . '兑换' . $r['to'];
                if (!empty($r['is_box'])) {
                    echo $fromTxt . '+' . $luckTxt . '兑换' . self::link($r['to'], 799, $idx) . "<br/>";
                } else {
                    echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . self::link('升级', 799, $idx) . "<br/>";
                }
                $idx++;
            }
            echo "==============<br/>";
        }
        echo self::link('返回游戏', 2, 0) . "<br/>";
        echo self::link('返回场景', 2, 0) . "<br/>";
    }

    public static function tryUpgrade($r)
    {
        global $wjid;
        $need = array($r['from'] => (int)$r['from_qty'], '〖幸运宝石〗' => (int)$r['luck']);
        foreach ($need as $name => $qty) {
            $id = self::idByName($name);
            $have = $id > 0 ? (int)ItemDb::qty($wjid, $id) : 0;
            if ($have < $qty) {
                return "你的" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            }
        }
        foreach ($need as $name => $qty) {
            if (ItemDb::consume($wjid, self::idByName($name), $qty, 'xw_up') === false) {
                return "你的" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            }
        }
        $tid = self::idByName($r['to']);
        if ($tid > 0) \Hxxy\Player\BagService::kai()->legacyGive($wjid, $tid, 1, 'xw_up');
        return "升级成功！获得" . htmlspecialchars($r['to'], ENT_QUOTES, 'UTF-8') . "x1<br/>";
    }

    public static function caishenList()
    {
        return array(
            'ex' => array('【百步穿杨】(传说)', '【自然之力】(传说)', '【刺客克星】(传说)', '【麒骸骨戒】(传说)', '【微步之影】(传说)', '〖全能之王〗', '〖破绽聚焦〗'),
            'draw' => array(
                array('【元素之皇】(史诗)', '【元素之王】(传说)'),
                array('【百发百中】(史诗)', '【百步穿杨】(传说)'),
                array('【幻影无痕】(史诗)', '【微步之影】(传说)'),
                array('【万物之灵】(史诗)', '【自然之力】(传说)'),
            ),
        );
    }

    public static function renderCaishen($act)
    {
        global $wjid;
        $cfg = self::caishenList();
        $ticket = '〖财神专属兑换券(徽章)〗';
        $flashOnly = false;
        $continueAct = 0;
        if ($act >= 1 && $act <= 11 && self::waiZhan()) {
            echo "请从游戏页面里兑换。<br/>";
            $act = 0;
        }
        if ($act >= 1 && $act <= 7) {
            $name = $cfg['ex'][$act - 1];
            $tid = self::idByName($ticket);
            $have = $tid > 0 ? (int)ItemDb::qty($wjid, $tid) : 0;
            if ($have < 1) {
                echo "你的" . htmlspecialchars($ticket, ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            } else {
                ItemDb::consume($wjid, $tid, 1, 'xw_cs');
                \Hxxy\Player\BagService::kai()->legacyGive($wjid, self::idByName($name), 1, 'xw_cs');
                echo "兑换成功！获得" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "x1<br/>";
            }
        } elseif ($act >= 8 && $act <= 11) {
            $d = $cfg['draw'][$act - 8];
            $needId = self::idByName($d[1]);
            $tid = self::idByName($ticket);
            $haveN = $needId > 0 ? (int)ItemDb::qty($wjid, $needId) : 0;
            $haveT = $tid > 0 ? (int)ItemDb::qty($wjid, $tid) : 0;
            $worn = ($needId > 0) ? (int)ItemDb::qty($wjid, $needId, 'equip') : 0;
            if ($haveN < 1 && $worn > 0) {
                echo "请先把" . htmlspecialchars($d[1], ENT_QUOTES, 'UTF-8') . "卸下，再进行抽取。<br/>";
            } elseif ($haveN < 1) {
                echo "你的" . htmlspecialchars($d[1], ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            } elseif ($haveT < 1) {
                echo "你的" . htmlspecialchars($ticket, ENT_QUOTES, 'UTF-8') . "不足！<br/>";
            } else {
                $epicId = self::idByName($d[0]);
                $okT = ItemDb::consume($wjid, $tid, 1, 'xw_cs');
                if ($okT === false) {
                    echo "兑换券扣除失败！<br/>";
                } else {
                    $win = (mt_rand(1, 100) <= 20);
                    if ($win) {
                        $okN = ItemDb::consume($wjid, $needId, 1, 'xw_cs');
                        if ($okN === false) {
                            \Hxxy\Player\BagService::kai()->legacyGive($wjid, $tid, 1, 'xw_cs_refund');
                            echo "材料扣除失败，已退回兑换券。<br/>";
                        } elseif ($epicId > 0 && \Hxxy\Player\BagService::kai()->legacyGive($wjid, $epicId, 1, 'xw_cs')) {
                            $flashOnly = true;
                            $continueAct = 20 + ($act - 8);
                        } else {
                            \Hxxy\Player\BagService::kai()->legacyGive($wjid, $needId, 1, 'xw_cs_refund');
                            \Hxxy\Player\BagService::kai()->legacyGive($wjid, $tid, 1, 'xw_cs_refund');
                            echo "抽取成功，但发放失败，已退还材料，请联系管理员。<br/>";
                        }
                    } else {
                        $flashOnly = true;
                        $continueAct = 13;
                    }
                }
            }
        } elseif ($act >= 20 && $act <= 23) {
            $d = $cfg['draw'][$act - 20];
            echo "抽取成功！<br/>获得" . htmlspecialchars($d[0], ENT_QUOTES, 'UTF-8') . "x1<br/>";
        } elseif ($act == 12) {
            echo "抽取成功！<br/>";
        } elseif ($act == 13) {
            echo "抽取失败！<br/>";
        }
        if (!empty($flashOnly)) {
            echo "一道白光闪过~~~<br/>失去" . htmlspecialchars($ticket, ENT_QUOTES, 'UTF-8') . "x1<br/><br/>";
            echo self::link('继续', 800, (int)$continueAct) . "<br/>";
            return;
        }
        echo "在这里可以使用〖财神专属兑换券(徽章)〗兑换道具<br/>";
        foreach ($cfg['ex'] as $i => $name) {
            echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . self::link('兑换', 800, $i + 1) . "<br/>";
        }
        echo "=========<br/>";
        foreach ($cfg['draw'] as $i => $d) {
            echo htmlspecialchars($d[0], ENT_QUOTES, 'UTF-8') . self::link('抽取', 800, $i + 8) . "（成功率20%）<br/>";
            echo "需要" . htmlspecialchars($d[1], ENT_QUOTES, 'UTF-8') . "+" . htmlspecialchars($ticket, ENT_QUOTES, 'UTF-8') . "<br/>";
            echo "=========<br/>";
        }
        echo self::link('返回游戏', 2, 0) . "<br/>";
        echo self::link('返回场景', 2, 0) . "<br/>";
    }

    /** 地图点【每日开宝箱额外礼】进来。npcc 是档位时才领取，30018 只打开列表。 */
    public static function renderDailyBox($act)
    {
        global $wjid;
        $tiers = array(50, 100, 200, 500, 1000, 2000, 5000, 10000);
        $act = (int)$act;
        if (in_array($act, $tiers, true)) {
            if (self::waiZhan()) {
                echo "请从游戏页面里领取。<br/>";
            } else {
                echo RuyiDb::claimBoxReward($wjid, $act) . "<br/>";
            }
        }
        $quota = (int)RuyiDb::getDailyQuota($wjid);
        echo "【每日开宝箱额外礼】<br/>";
        echo "今日开宝箱额度：" . $quota . "<br/>";
        echo "购买并使用宝箱后，按今天累计的额度领取。北京时间每天重置。<br/>";
        foreach ($tiers as $need) {
            if (RuyiDb::hasClaimedBoxReward($wjid, $need)) {
                echo "满" . $need . "【已领取】<br/>";
            } else {
                echo "满" . $need . self::link('领取', 788, $need) . "<br/>";
            }
        }
        echo self::link('返回游戏', 2, 0) . "<br/>";
        echo self::link('返回场景', 2, 0) . "<br/>";
    }

    /** 别的网站发来的改数据请求不执行。没有这个头的本机请求照常做。 */
    private static function waiZhan()
    {
        $site = isset($_SERVER['HTTP_SEC_FETCH_SITE']) ? (string)$_SERVER['HTTP_SEC_FETCH_SITE'] : '';
        return $site !== '' && $site !== 'same-origin' && $site !== 'none';
    }
}
