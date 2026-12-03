<?php
/**
 * 0443 【阵营奖励兑换】商店。文案与清单以 05/12 长图为准。
 * 阐教与截教日常兑换相同，法宝链与坐骑链不同。
 * 装备宝石之源等行截图未标消耗，只展示不发明价格、不发货。
 * PHP 5.6
 */
require_once __DIR__ . '/FactionCamp.php';
require_once __DIR__ . '/EmsyAbyss.php';
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/FactionCampItems.php';

if (!class_exists('BigQty', false)) {
    require_once __DIR__ . '/BigQty.php';
}

class FactionCampShop
{
    public static function render($pid, $camp, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        FactionCampItems::ensure();
        if (!class_exists('TiangongItems', false)) {
            $__ti = dirname(__FILE__) . '/TiangongItems.php';
            if (is_file($__ti)) require_once $__ti;
        }
        if (class_exists('TiangongItems', false)) TiangongItems::ensure();
        self::ensureXuanyuanStone();
        if (!FactionCamp::canExchangeNow($pid, $camp)) {
            return FactionCamp::conditionFail() . '<br/>' . FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $pid = (int)$pid;
        $gx = (int)PlayerDb::get($pid, 'camp_gx', '0');
        $h = "这里可以兑换所需的要品<br/>";
        $h .= "你当前拥有：【阵营贡献值】 " . $gx . "点<br/>";
        $h .= "快捷区域传送：<br/>";
        $h .= FactionCamp::link('长安城 （20万两）', 'camp_ex_tp_cac', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        $h .= "日常兑换---------------------<br/>";
        $h .= FactionCamp::link('免费领取【副本通行证】(99级以上，每日一次)', 'camp_ex_pass', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        $h .= "---------<br/>";
        $h .= FactionCamp::link("兑换〖灵石包〗(〖金豆〗x1)", 'camp_ex_lingshibao', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        $h .= "---------<br/>";
        $h .= self::lingqiShopLine("兑换〖小灵石包〗(150点灵气)", 'camp_ex_xiaobao', $pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        $h .= "---------<br/>";
        $h .= self::lingqiShopLine("兑换【魔化石】(400点灵气)", 'camp_ex_mohua', $pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        $h .= "---------<br/>";
        $h .= FactionCamp::link("购买【黄色记忆卷轴】", 'camp_ex_yellow', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " （20000阵营贡献值，1000万银两）<br/>";
        $daily = self::dailyLines();
        foreach ($daily as $row) {
            $h .= self::lingqiShopLine($row['label'], $row['id'], $pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h .= "法宝兑换处---------------------<br/>";
        foreach (self::fabaoLines($camp) as $row) {
            $h .= self::fabaoHtml($row, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h .= "坐骑兑换处---------------------<br/>";
        foreach (self::mountLines($camp) as $row) {
            $h .= self::fabaoHtml($row, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $h .= "这里可以进行一些的师门技能学习----<br/>";
        $h .= "防御强化玉解绑<br/>";
        $h .= "【三级防御强化玉】兑换三级防御强化玉<br/>";
        $h .= "【四级防御强化玉】兑换四级防御强化玉<br/>";
        $h .= "【五级防御强化玉】兑换五级防御强化玉<br/>";
        $h .= "等级解封道具兑换处---------------<br/>";
        $h .= FactionCamp::link("兑换【天道飞升丹】", 'camp_ex_tiandao', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "(〖灵石〗x488,99级解封道具)<br/>";
        $h .= FactionCamp::link("兑换【渡厄丹(119)】", 'camp_ex_due', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "(兑换需要〖灵石〗x5388，119级解封道具)<br/>";
        $h .= "<br/>装备宝石兑换---------<br/>";
        foreach (self::gemLines() as $row) {
            $h .= $row['left'] . ' ' . FactionCamp::link($row['link'], $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        $h .= "〖雷灵丹（攻）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_lei_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x5)<br/>";
        $h .= "〖火灵丹（攻）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_huo_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x5)<br/>";
        $h .= "〖冰灵丹（攻）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_bing_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x5)<br/>";
        $h .= "〖雷灵丹（防）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_lei_def', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x10)<br/>";
        $h .= "〖火灵丹（防）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_huo_def', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x10)<br/>";
        $h .= "〖冰灵丹（防）〗 " . FactionCamp::link('兑换', 'camp_ex_dan_bing_def', $wjid, $a1, $cmid, $cdid, $clj, $npc) . " (〖灵丹碎片〗x10)<br/>";
        $h .= "================<br/>";
        $h .= "PS：〖灵石〗可以通过挖矿，击杀寻宝人或者通过深渊累计的灵气兑换。<br/>";
        $h .= "================<br/>";
        $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        $h .= FactionCamp::link('返回场景', 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 2) . "<br/>";
        return $h;
    }

    private static function fabaoHtml($row, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if ($row['style'] === 'buy') {
            return $row['left'] . ' ' . FactionCamp::link('兑换', $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        if ($row['style'] === 'up') {
            return $row['left'] . ' ' . FactionCamp::link($row['link'], $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . $row['right'] . "<br/>";
        }
        return FactionCamp::link($row['label'], $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function dailyLines()
    {
        return array(
            array('id' => 'camp_ex_defp', 'label' => '兑换〖防御强化精魄〗(10万点灵气)'),
            array('id' => 'camp_ex_hpp', 'label' => '兑换〖生命强化精魄〗(10万点灵气)'),
            array('id' => 'camp_ex_atkp', 'label' => '兑换〖物攻强化精魄〗(12万点灵气)'),
            array('id' => 'camp_ex_matkp', 'label' => '兑换〖魔攻强化精魄〗(12万点灵气)'),
            array('id' => 'camp_ex_ruyi', 'label' => '兑换〖如意石〗 （35万灵气）'),
            array('id' => 'camp_ex_exp50', 'label' => '兑换〖五万法宝经验卷轴〗(35万点灵气)'),
            array('id' => 'camp_ex_xunyao', 'label' => '兑换〖寻妖令〗(8万点灵气)'),
            array('id' => 'camp_ex_jieqi', 'label' => '兑换〖截气珠〗(8万点灵气)'),
            array('id' => 'camp_ex_chanqi', 'label' => '兑换〖阐气珠〗(8万点灵气)'),
            array('id' => 'camp_ex_xuanyuan', 'label' => '兑换〖轩辕石〗(8万点灵气)'),
            array('id' => 'camp_ex_yongheng', 'label' => '兑换【永恒之心】 （500万灵气）'),
            array('id' => 'camp_ex_fuqi', 'label' => '兑换【十五万夫妻声望卷轴】 （500万灵气，每日0/10）'),
            array('id' => 'camp_ex_lqbox', 'label' => '兑换〖充满灵气的灵气石召唤箱〗 （1.5亿灵气）'),
        );
    }

    public static function fabaoLines($camp)
    {
        if ($camp === '阐教') {
            return array(
                array('id' => 'camp_ex_fb_jian', 'style' => 'buy', 'left' => '【仙灵剑】 （5E银两）'),
                array('id' => 'camp_ex_fb_dao', 'style' => 'buy', 'left' => '【灵道剑】 （【仙灵剑】x1+〖灵石〗x5）'),
                array('id' => 'camp_ex_fb_up1', 'style' => 'up', 'left' => '【灵道剑】', 'link' => '升级为【碧玉火云阵】', 'right' => '(〖灵石〗x88，五彩羽毛x77)'),
                array('id' => 'camp_ex_fb_up2', 'style' => 'up', 'left' => '【碧玉火云阵】', 'link' => '升级为【无极破神丁】', 'right' => '(〖灵石〗x288)'),
                array('id' => 'camp_ex_fb_up3', 'style' => 'up', 'left' => '【无极破神丁】', 'link' => '升级为【三宝玉如意】', 'right' => '(〖灵石〗x666)'),
                array('id' => 'camp_ex_fb_up4', 'style' => 'up', 'left' => '【三宝玉如意】', 'link' => '升级为【落宝金钱(1级)】', 'right' => '<br/>(升级需要5亿银两，〖灵石〗x666)'),
            );
        }
        return array(
            array('id' => 'camp_ex_fb_jian', 'style' => 'buy', 'left' => '【魔爆剑】 （5E银两）'),
            array('id' => 'camp_ex_fb_dao', 'style' => 'buy', 'left' => '【魔魂盾】 （【魔爆剑】x1+〖灵石〗x5）'),
            array('id' => 'camp_ex_fb_up1', 'style' => 'up', 'left' => '【魔魂盾】', 'link' => '升级为【七彩灵鸿幡】', 'right' => '(〖灵石〗x88，五彩羽毛x77)'),
            array('id' => 'camp_ex_fb_up2', 'style' => 'up', 'left' => '【七彩灵鸿幡】', 'link' => '升级为【紫罗星天】', 'right' => '(〖灵石〗x288)'),
            array('id' => 'camp_ex_fb_up3', 'style' => 'up', 'left' => '【紫罗星天】', 'link' => '升级为【血色月晶轮】', 'right' => '(〖灵石〗x666)'),
            array('id' => 'camp_ex_fb_up4', 'style' => 'up', 'left' => '【血色月晶轮】', 'link' => '升级为【打神金砖(1级)】', 'right' => '<br/>(升级需要5亿银两，〖灵石〗x666)'),
        );
    }

    public static function mountLines($camp)
    {
        if ($camp === '阐教') {
            return array(
                array('id' => 'camp_ex_mt_0', 'style' => 'full', 'label' => '兑换【白鹤】 （初级坐骑，〖妖气石〗x2，〖灵石〗x15）'),
                array('id' => 'camp_ex_mt_1', 'style' => 'up', 'left' => '【白鹤】', 'link' => '升级为【仙鹤】', 'right' => '(〖灵石〗x75)'),
                array('id' => 'camp_ex_mt_2', 'style' => 'up', 'left' => '【仙鹤】', 'link' => '升级为【金毛吼】', 'right' => '(〖灵石〗x288)'),
                array('id' => 'camp_ex_mt_3', 'style' => 'up', 'left' => '【金毛吼】', 'link' => '升级为【碧水金睛兽】', 'right' => '(〖灵石〗x1000)'),
                array('id' => 'camp_ex_mt_4', 'style' => 'up', 'left' => '【碧水金睛兽】', 'link' => '升级为【五爪金龙】', 'right' => '(〖灵石〗x3000)'),
            );
        }
        return array(
            array('id' => 'camp_ex_mt_0', 'style' => 'full', 'label' => '兑换【花斑豹】 （初级坐骑，〖妖气石〗x2，〖灵石〗x15）'),
            array('id' => 'camp_ex_mt_1', 'style' => 'up', 'left' => '【花斑豹】', 'link' => '升级为【金钱豹】', 'right' => '(〖灵石〗x75)'),
            array('id' => 'camp_ex_mt_2', 'style' => 'up', 'left' => '【金钱豹】', 'link' => '升级为【独角兽】', 'right' => '(〖灵石〗x288)'),
            array('id' => 'camp_ex_mt_3', 'style' => 'up', 'left' => '【独角兽】', 'link' => '升级为【墨角玉麒麟】', 'right' => '(〖灵石〗x1000)'),
            array('id' => 'camp_ex_mt_4', 'style' => 'up', 'left' => '【墨角玉麒麟】', 'link' => '升级为【五爪金龙】', 'right' => '(〖灵石〗x3000)'),
        );
    }

    public static function gemLines()
    {
        $out = array();
        $rows = array(
            '一级兵器之源(攻)', '一级兵器之源(魔)', '一级兵器之源(防)',
            '二级兵器之源(攻)', '二级兵器之源(魔)', '二级兵器之源(防)',
            '三级兵器之源(攻)', '三级兵器之源(魔)', '三级兵器之源(防)',
            '四级兵器之源(防)',
            '一级防具之源(攻)',
            '二级防具之源(攻)', '二级防具之源(魔)', '二级防具之源(防)',
            '三级防具之源(攻)', '三级防具之源(魔)', '三级防具之源(防)',
            '四级防具之源(攻)', '四级防具之源(魔)', '四级防具之源(防)',
        );
        $i = 0;
        foreach ($rows as $name) {
            $out[] = array(
                'id' => 'camp_ex_gem_' . $i,
                'left' => '【' . $name . '】',
                'link' => '兑换〖' . $name . '宝箱〗',
            );
            $i++;
        }
        return $out;
    }

    public static function recipes($camp)
    {
        $yi = '500000000'; // 5E
        $list = array(
            'camp_ex_lingshibao' => array('give' => array('〖灵石包〗', 1), 'items' => array('〖金豆〗' => 1)),
            'camp_ex_xiaobao' => array('give' => array('〖小灵石包〗', 1), 'lingqi' => 150),
            'camp_ex_mohua' => array('give' => array('【魔化石】', 1), 'lingqi' => 400),
            'camp_ex_yellow' => array('give' => array('【黄色记忆卷轴】', 1), 'gx' => 20000, 'silver' => 10000000),
            'camp_ex_defp' => array('give' => array('〖防御强化精魄〗', 1), 'lingqi' => 100000),
            'camp_ex_hpp' => array('give' => array('〖生命强化精魄〗', 1), 'lingqi' => 100000),
            'camp_ex_atkp' => array('give' => array('〖物攻强化精魄〗', 1), 'lingqi' => 120000),
            'camp_ex_matkp' => array('give' => array('〖魔攻强化精魄〗', 1), 'lingqi' => 120000),
            'camp_ex_ruyi' => array('give' => array('〖如意石〗', 1), 'lingqi' => 350000),
            'camp_ex_exp50' => array('give' => array('〖五万法宝经验卷轴〗', 1), 'lingqi' => 350000),
            'camp_ex_xunyao' => array('give' => array('〖寻妖令〗', 1), 'lingqi' => 80000),
            'camp_ex_jieqi' => array('give' => array('〖截气珠〗', 1), 'lingqi' => 80000),
            'camp_ex_chanqi' => array('give' => array('〖阐气珠〗', 1), 'lingqi' => 80000),
            'camp_ex_xuanyuan' => array('give' => array('〖轩辕石〗', 1), 'lingqi' => 80000),
            'camp_ex_yongheng' => array('give' => array('【永恒之心】', 1), 'lingqi' => 5000000),
            'camp_ex_fuqi' => array('give' => array('【十五万夫妻声望卷轴】', 1), 'lingqi' => 5000000, 'daily' => 'camp_fuqi', 'daily_max' => 10),
            'camp_ex_lqbox' => array('give' => array('〖充满灵气的灵气石召唤箱〗', 1), 'lingqi' => 150000000),
            'camp_ex_tiandao' => array('give' => array('【天道飞升丹】', 1), 'items' => array('〖灵石〗' => 488)),
            'camp_ex_due' => array('give' => array('【渡厄丹(119)】', 1), 'items' => array('〖灵石〗' => 5388)),
            'camp_ex_dan_lei_atk' => array('give' => array('〖雷灵丹（攻）〗', 1), 'items' => array('〖灵丹碎片〗' => 5)),
            'camp_ex_dan_huo_atk' => array('give' => array('〖火灵丹（攻）〗', 1), 'items' => array('〖灵丹碎片〗' => 5)),
            'camp_ex_dan_bing_atk' => array('give' => array('〖冰灵丹（攻）〗', 1), 'items' => array('〖灵丹碎片〗' => 5)),
            'camp_ex_dan_lei_def' => array('give' => array('〖雷灵丹（防）〗', 1), 'items' => array('〖灵丹碎片〗' => 10)),
            'camp_ex_dan_huo_def' => array('give' => array('〖火灵丹（防）〗', 1), 'items' => array('〖灵丹碎片〗' => 10)),
            'camp_ex_dan_bing_def' => array('give' => array('〖冰灵丹（防）〗', 1), 'items' => array('〖灵丹碎片〗' => 10)),
        );
        if ($camp === '阐教') {
            $list['camp_ex_fb_jian'] = array('give' => array('【仙灵剑】', 1), 'silver' => $yi);
            $list['camp_ex_fb_dao'] = array('give' => array('【灵道剑】', 1), 'items' => array('【仙灵剑】' => 1, '〖灵石〗' => 5));
            $list['camp_ex_fb_up1'] = array('give' => array('【碧玉火云阵】', 1), 'items' => array('【灵道剑】' => 1, '〖灵石〗' => 88, '五彩羽毛' => 77));
            $list['camp_ex_fb_up2'] = array('give' => array('【无极破神丁】', 1), 'items' => array('【碧玉火云阵】' => 1, '〖灵石〗' => 288));
            $list['camp_ex_fb_up3'] = array('give' => array('【三宝玉如意】', 1), 'items' => array('【无极破神丁】' => 1, '〖灵石〗' => 666));
            $list['camp_ex_fb_up4'] = array('give' => array('【落宝金钱(1级)】', 1), 'items' => array('【三宝玉如意】' => 1, '〖灵石〗' => 666), 'silver' => $yi);
            $list['camp_ex_mt_0'] = array('give' => array('【白鹤】', 1), 'items' => array('〖妖气石〗' => 2, '〖灵石〗' => 15));
            $list['camp_ex_mt_1'] = array('give' => array('【仙鹤】', 1), 'items' => array('【白鹤】' => 1, '〖灵石〗' => 75));
            $list['camp_ex_mt_2'] = array('give' => array('【金毛吼】', 1), 'items' => array('【仙鹤】' => 1, '〖灵石〗' => 288));
            $list['camp_ex_mt_3'] = array('give' => array('【碧水金睛兽】', 1), 'items' => array('【金毛吼】' => 1, '〖灵石〗' => 1000));
            $list['camp_ex_mt_4'] = array('give' => array('【五爪金龙】', 1), 'items' => array('【碧水金睛兽】' => 1, '〖灵石〗' => 3000));
        } else {
            $list['camp_ex_fb_jian'] = array('give' => array('【魔爆剑】', 1), 'silver' => $yi);
            $list['camp_ex_fb_dao'] = array('give' => array('【魔魂盾】', 1), 'items' => array('【魔爆剑】' => 1, '〖灵石〗' => 5));
            $list['camp_ex_fb_up1'] = array('give' => array('【七彩灵鸿幡】', 1), 'items' => array('【魔魂盾】' => 1, '〖灵石〗' => 88, '五彩羽毛' => 77));
            $list['camp_ex_fb_up2'] = array('give' => array('【紫罗星天】', 1), 'items' => array('【七彩灵鸿幡】' => 1, '〖灵石〗' => 288));
            $list['camp_ex_fb_up3'] = array('give' => array('【血色月晶轮】', 1), 'items' => array('【紫罗星天】' => 1, '〖灵石〗' => 666));
            $list['camp_ex_fb_up4'] = array('give' => array('【打神金砖(1级)】', 1), 'items' => array('【血色月晶轮】' => 1, '〖灵石〗' => 666), 'silver' => $yi);
            $list['camp_ex_mt_0'] = array('give' => array('【花斑豹】', 1), 'items' => array('〖妖气石〗' => 2, '〖灵石〗' => 15));
            $list['camp_ex_mt_1'] = array('give' => array('【金钱豹】', 1), 'items' => array('【花斑豹】' => 1, '〖灵石〗' => 75));
            $list['camp_ex_mt_2'] = array('give' => array('【独角兽】', 1), 'items' => array('【金钱豹】' => 1, '〖灵石〗' => 288));
            $list['camp_ex_mt_3'] = array('give' => array('【墨角玉麒麟】', 1), 'items' => array('【独角兽】' => 1, '〖灵石〗' => 1000));
            $list['camp_ex_mt_4'] = array('give' => array('【五爪金龙】', 1), 'items' => array('【墨角玉麒麟】' => 1, '〖灵石〗' => 3000));
        }
        return $list;
    }

    public static function playerLevel($pid)
    {
        if (class_exists('PlayerDb', false) && method_exists('PlayerDb', 'char')) {
            $row = PlayerDb::char((int)$pid);
            if (is_array($row) && isset($row['等级'])) return (int)$row['等级'];
        }
        return 0;
    }

    public static function spendLingqi($pid, $n)
    {
        $n = BigQty::norm($n);
        $cur = BigQty::norm(EmsyAbyss::lingqi($pid));
        if (BigQty::cmp($cur, $n) < 0) return false;
        PlayerDb::set($pid, 'fb_emsy_lingqi', BigQty::sub($cur, $n));
        return true;
    }

    public static function refundLingqi($pid, $n)
    {
        $n = BigQty::norm($n);
        if (BigQty::cmp($n, '1') < 0) return;
        if (class_exists('EmsyAbyss', false) && method_exists('EmsyAbyss', 'addLingqi')) {
            EmsyAbyss::addLingqi($pid, $n);
        }
    }

    /** 官方全名，与活站 item_def.id=11524 以及商店文案一致。 */
    public static function xuanyuanName()
    {
        return '〖轩辕石〗';
    }

    /** 用户在活站后台新增时占用的编号；已有同名行时不改号。 */
    public static function xuanyuanPreferredId()
    {
        return 11524;
    }

    /**
     * 已有同名〖轩辕石〗则原样保留（不改名称、描述、价目）。
     * 缺失时：11524 空闲则占用 11524，否则自增。
     * $existingId 为已有同名 id（0 表示没有）；$preferIdFree 表示 11524 未被占用。
     */
    public static function xuanyuanEnsurePlan($existingId, $preferIdFree)
    {
        $existingId = (int)$existingId;
        if ($existingId > 0) return array('action' => 'keep', 'id' => $existingId);
        if ($preferIdFree) return array('action' => 'insert', 'id' => self::xuanyuanPreferredId());
        return array('action' => 'insert', 'id' => 0);
    }

    /**
     * 保证 item_def 里有〖轩辕石〗，供灵气兑换发货。
     * 活站已有 11524 时只按全名确认，不 UPDATE。
     * CLI 或无库时返回 0，不报错。
     */
    public static function ensureXuanyuanStone($db = null)
    {
        static $cached = 0;
        if ($cached > 0 && $db === null) return $cached;
        $name = self::xuanyuanName();
        $prefer = self::xuanyuanPreferredId();
        if ($db === null) {
            if (!function_exists('mysqli_report')) return 0;
            if (!class_exists('ItemDb', false)) {
                $f = dirname(__FILE__) . '/ItemDb.php';
                if (is_file($f)) require_once $f;
            }
            if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return 0;
            $db = @ItemDb::conn();
        }
        if (!$db) return 0;
        $existing = 0;
        $st = @$db->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1');
        if ($st) {
            $st->bind_param('s', $name);
            $st->execute();
            $res = $st->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($row) $existing = (int)$row['id'];
        }
        $free = true;
        $st = @$db->prepare('SELECT id FROM item_def WHERE id=? LIMIT 1');
        if ($st) {
            $st->bind_param('i', $prefer);
            $st->execute();
            $res = $st->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($row) $free = false;
        }
        $plan = self::xuanyuanEnsurePlan($existing, $free);
        if ($plan['action'] === 'keep') {
            if ($db === null || $cached === 0) $cached = $plan['id'];
            return $plan['id'];
        }
        $desc = '轩辕庙特有的石头包含上古灵气！';
        $type = '其它';
        $cat = 5;
        $extra = '';
        $bind = 0;
        $bindType = 0;
        $trade = 8;
        $weight = 1;
        $level = 1;
        $stack = 1;
        $maxStack = 99999999;
        $usable = 0;
        $canDrop = 0;
        $canSell = 1;
        $enabled = 1;
        $useId = (int)$plan['id'];
        if ($useId > 0) {
            $sql = 'INSERT INTO item_def (id,name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,?,NULL,?,?,?,?,?,?,?,?,?,?,?,0,?,?,?,0)';
            $st = @$db->prepare($sql);
            if (!$st) return 0;
            $st->bind_param('isisssiiiiiiiiiii', $useId, $name, $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $canSell, $canDrop, $enabled);
            $ok = $st->execute();
            $st->close();
            if (!$ok) return 0;
            $newId = $useId;
        } else {
            $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,NULL,?,?,?,?,?,?,?,?,?,?,?,0,?,?,?,0)';
            $st = @$db->prepare($sql);
            if (!$st) return 0;
            $st->bind_param('sisssiiiiiiiiiii', $name, $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $canSell, $canDrop, $enabled);
            $ok = $st->execute();
            $newId = $ok ? (int)$st->insert_id : 0;
            $st->close();
            if ($newId <= 0) return 0;
        }
        if (class_exists('ItemDb', false) && method_exists('ItemDb', 'clearDef')) ItemDb::clearDef($newId);
        $cached = $newId;
        return $newId;
    }

    public static function giveCampItem($pid, $name, $qty)
    {
        self::ensureXuanyuanStone();
        if (!class_exists('FubenAlign', false)) {
            $f = dirname(__FILE__) . '/FubenAlign.php';
            if (is_file($f)) require_once $f;
        }
        if (!class_exists('FubenAlign', false)) return false;
        return FubenAlign::giveNamed($pid, $name, $qty, 'camp', 'ex') ? true : false;
    }

    public static function handle($pid, $id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        FactionCampItems::ensure();
        self::ensureXuanyuanStone();
        if (!FactionCamp::canExchangeNow($pid, '')) {
            return FactionCamp::conditionFail() . '<br/>' . FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $pid = (int)$pid;
        $camp = FactionCamp::campOf($pid);
        $shopCamp = $camp === '阐教' ? '阐教' : '截教';
        $backShop = ($shopCamp === '阐教') ? 'camp_shop_chan' : 'camp_shop_jie';
        $failBack = function ($msg) use ($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $backShop) {
            $h = $msg . '<br/>';
            $h .= FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return $h;
        };
        $batchBase = self::lingqiBatchBaseId($id);
        if ($batchBase !== '') {
            return self::dispatchLingqiBatch($pid, $id, $batchBase, $wjid, $a1, $cmid, $cdid, $clj, $npc, $backShop, $failBack);
        }
        if ($id === 'camp_ex_tp_cac') {
            if (!EmsyAbyss::takeSilver($pid, FactionCamp::SILVER_SHOP_CHANGAN)) {
                return $failBack(FactionCamp::notEnoughSilver());
            }
            if (function_exists('fb_go_scene')) {
                ob_start();
                fb_go_scene($wjid, 1, 0);
                return ob_get_clean();
            }
            return FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_ex_pass') {
            if (self::playerLevel($pid) < 99) return $failBack(FactionCamp::conditionFail());
            $today = EmsyAbyss::today();
            if ((string)PlayerDb::get($pid, 'camp_pass_day', '') === $today) return $failBack(FactionCamp::conditionFail());
            if (!FubenAlign::giveNamed($pid, '【副本通行证】', 1, 'camp', 'pass')) {
                return $failBack(FactionCamp::conditionFail());
            }
            PlayerDb::set($pid, 'camp_pass_day', $today);
            $h = '得到【副本通行证】x1<br/>';
            $h .= FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return $h;
        }
        if (strpos($id, 'camp_ex_gem_') === 0) {
            return $failBack('兑换消耗未见');
        }
        $recipes = self::recipes($shopCamp);
        if (!isset($recipes[$id])) return $failBack(FactionCamp::conditionFail());
        $r = $recipes[$id];
        if (!empty($r['daily'])) {
            $today = EmsyAbyss::today();
            $key = $r['daily'] . '_day';
            $cntKey = $r['daily'] . '_n';
            $d = (string)PlayerDb::get($pid, $key, '');
            $n = ($d === $today) ? (int)PlayerDb::get($pid, $cntKey, '0') : 0;
            if ($n >= (int)$r['daily_max']) return $failBack(FactionCamp::conditionFail());
        }
        if (!empty($r['gx']) && (int)PlayerDb::get($pid, 'camp_gx', '0') < (int)$r['gx']) {
            return $failBack(FactionCamp::conditionFail());
        }
        if (!empty($r['lingqi']) && BigQty::lt(EmsyAbyss::lingqi($pid), $r['lingqi'])) {
            return $failBack(FactionCamp::conditionFail());
        }
        if (!empty($r['silver'])) {
            // 先检查余额：CurrencyDb 没有纯 peek 时用 take 失败文案
        }
        if (!empty($r['items']) && class_exists('FubenAlign', false)) {
            foreach ($r['items'] as $name => $qty) {
                if (FubenAlign::qtyNamed($pid, $name) < (int)$qty) {
                    return $failBack(FactionCamp::conditionFail());
                }
            }
        }
        if (!empty($r['silver']) && !EmsyAbyss::takeSilver($pid, (int)$r['silver'])) {
            return $failBack(FactionCamp::notEnoughSilver());
        }
        if (!empty($r['gx'])) {
            $gx = (int)PlayerDb::get($pid, 'camp_gx', '0');
            PlayerDb::set($pid, 'camp_gx', (string)($gx - (int)$r['gx']));
        }
        if (!empty($r['lingqi']) && !self::spendLingqi($pid, $r['lingqi'])) {
            return $failBack(FactionCamp::conditionFail());
        }
        if (!empty($r['items']) && class_exists('FubenAlign', false)) {
            foreach ($r['items'] as $name => $qty) {
                FubenAlign::consumeNamed($pid, $name, (int)$qty, 'camp', 'ex');
            }
        }
        if (!empty($r['daily'])) {
            $today = EmsyAbyss::today();
            $key = $r['daily'] . '_day';
            $cntKey = $r['daily'] . '_n';
            $d = (string)PlayerDb::get($pid, $key, '');
            $n = ($d === $today) ? (int)PlayerDb::get($pid, $cntKey, '0') : 0;
            PlayerDb::set($pid, $key, $today);
            PlayerDb::set($pid, $cntKey, (string)($n + 1));
        }
        $gn = $r['give'][0];
        $gq = (int)$r['give'][1];
        if (!self::giveCampItem($pid, $gn, $gq)) {
            if (!empty($r['lingqi'])) self::refundLingqi($pid, $r['lingqi']);
            if (!empty($r['daily'])) {
                $cntKey = $r['daily'] . '_n';
                $nNow = (int)PlayerDb::get($pid, $cntKey, '0');
                if ($nNow > 0) PlayerDb::set($pid, $cntKey, (string)($nNow - 1));
            }
            return $failBack('兑换失败，未能获得' . $gn . '！');
        }
        $h = '得到' . $gn . 'x' . $gq . '<br/>';
        $h .= FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function lingqiShopLine($label, $id, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $max = self::lingqiMaxQty($pid, $id);
        return FactionCamp::link($label, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc)
            . '|' . FactionCamp::link('批量', $id . '_batch', $wjid, $a1, $cmid, $cdid, $clj, $npc)
            . '|' . FactionCamp::link('最大兑换（' . $max . '个）', $id . '_batch_max', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    /** floor(当前灵气/单价)，受每日剩余次数限制（如夫妻卷轴每日 10 次）。 */
    public static function lingqiMaxQty($pid, $id, $shopCamp = '')
    {
        if ($shopCamp !== '阐教') $shopCamp = '截教';
        $recipes = self::recipes($shopCamp);
        if (!isset($recipes[$id]) || empty($recipes[$id]['lingqi'])) return 0;
        $r = $recipes[$id];
        $cur = BigQty::norm(EmsyAbyss::lingqi((int)$pid));
        $left = self::dailyLeft($pid, $r);
        $plan = self::lingqiBatchPlan($cur, $r['lingqi'], 0, $left);
        return BigQty::show($plan['max']);
    }

    public static function lingqiShopIds()
    {
        return array(
            'camp_ex_xiaobao',
            'camp_ex_mohua',
            'camp_ex_defp',
            'camp_ex_hpp',
            'camp_ex_atkp',
            'camp_ex_matkp',
            'camp_ex_ruyi',
            'camp_ex_exp50',
            'camp_ex_xunyao',
            'camp_ex_jieqi',
            'camp_ex_chanqi',
            'camp_ex_xuanyuan',
            'camp_ex_yongheng',
            'camp_ex_fuqi',
            'camp_ex_lqbox',
        );
    }

    public static function lingqiBatchBaseId($id)
    {
        $id = (string)$id;
        foreach (array('_batch_do', '_batch_all', '_batch_max', '_batch') as $suf) {
            $len = strlen($suf);
            if (strlen($id) > $len && substr($id, -$len) === $suf) {
                $base = substr($id, 0, -$len);
                $ok = self::lingqiShopIds();
                if (in_array($base, $ok, true)) return $base;
            }
        }
        return '';
    }

    /**
     * 计算批量兑换数量。$want=0 表示按当前灵气（及每日剩余次数）能换多少换多少。
     * 返回 ok/qty/cost/max/why，why 为 need / daily / bad。
     */
    public static function lingqiBatchPlan($cur, $cost, $want, $dailyLeft = -1)
    {
        $cur = BigQty::norm($cur);
        $cost = BigQty::norm($cost);
        $want = BigQty::norm($want);
        $dailyLeft = (int)$dailyLeft;
        $out = array('ok' => false, 'qty' => '0', 'cost' => '0', 'max' => '0', 'why' => 'bad');
        if (BigQty::cmp($cost, '1') < 0) return $out;
        $max = BigQty::divFloor($cur, $cost);
        if ($dailyLeft >= 0 && BigQty::gt($max, $dailyLeft)) $max = BigQty::norm($dailyLeft);
        $out['max'] = $max;
        if (BigQty::lt($want, '0')) return $out;
        if (BigQty::eq($want, '0')) {
            if (BigQty::cmp($max, '1') < 0) {
                $out['why'] = 'need';
                $out['qty'] = '1';
                $out['cost'] = $cost;
                return $out;
            }
            $out['ok'] = true;
            $out['why'] = '';
            $out['qty'] = $max;
            $out['cost'] = BigQty::mul($max, $cost);
            return $out;
        }
        if ($dailyLeft >= 0 && BigQty::gt($want, $dailyLeft)) {
            $out['why'] = 'daily';
            $out['qty'] = $want;
            return $out;
        }
        $need = BigQty::mul($want, $cost);
        $out['qty'] = $want;
        $out['cost'] = $need;
        if (BigQty::lt($cur, $need)) {
            $out['why'] = 'need';
            return $out;
        }
        $out['ok'] = true;
        $out['why'] = '';
        return $out;
    }

    public static function dailyLeft($pid, $r)
    {
        if (empty($r['daily'])) return -1;
        $today = EmsyAbyss::today();
        $key = $r['daily'] . '_day';
        $cntKey = $r['daily'] . '_n';
        $d = (string)PlayerDb::get((int)$pid, $key, '');
        $n = ($d === $today) ? (int)PlayerDb::get((int)$pid, $cntKey, '0') : 0;
        $left = (int)$r['daily_max'] - $n;
        return $left < 0 ? 0 : $left;
    }

    public static function dispatchLingqiBatch($pid, $id, $base, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $backShop, $failBack)
    {
        if (substr($id, -10) === '_batch_all' || substr($id, -10) === '_batch_max') {
            return self::applyLingqiBatch($pid, $base, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, $backShop, $failBack);
        }
        if (substr($id, -9) === '_batch_do') {
            $raw = isset($_POST['n']) ? trim((string)$_POST['n']) : (isset($_GET['n']) ? trim((string)$_GET['n']) : '');
            if ($raw === '' || !preg_match('/^[1-9][0-9]{0,19}$/', $raw)) {
                $h = '输入错误！<br/>';
                $h .= self::renderLingqiBatchForm($pid, $base, $wjid, $a1, $cmid, $cdid, $clj, $npc, $backShop);
                return $h;
            }
            return self::applyLingqiBatch($pid, $base, BigQty::norm($raw), $wjid, $a1, $cmid, $cdid, $clj, $npc, $backShop, $failBack);
        }
        return self::renderLingqiBatchForm($pid, $base, $wjid, $a1, $cmid, $cdid, $clj, $npc, $backShop);
    }

    public static function renderLingqiBatchForm($pid, $base, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $backShop)
    {
        $camp = FactionCamp::campOf($pid);
        $shopCamp = $camp === '阐教' ? '阐教' : '截教';
        $recipes = self::recipes($shopCamp);
        if (!isset($recipes[$base]) || empty($recipes[$base]['lingqi'])) {
            return '您的条件不符合！<br/>' . FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>' . FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $r = $recipes[$base];
        $cost = BigQty::norm($r['lingqi']);
        $gn = $r['give'][0];
        $gq = (int)$r['give'][1];
        $cur = BigQty::norm(EmsyAbyss::lingqi($pid));
        $left = self::dailyLeft($pid, $r);
        $plan = self::lingqiBatchPlan($cur, $cost, 0, $left);
        $max = BigQty::show($plan['max']);
        $h = '你当前拥有【' . $cur . '】点灵气！<br/>';
        $h .= '兑换' . $gn . '，每个' . $cost . '点灵气';
        if ($gq !== 1) $h .= '（每次得到' . $gn . 'x' . $gq . '）';
        $h .= '。<br/>';
        if ($left >= 0) {
            $h .= '今日还可兑换' . $left . '次（每日最多' . (int)$r['daily_max'] . '次）。<br/>';
        }
        $h .= '当前最多可兑换' . $max . '个。<br/>';
        $h .= '请输入兑换数量:<br/>';
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 772;
        $npc[] = $base . '_batch_do';
        $fid = $cmid;
        $h .= "<form action='xy.php?uid={$wjid}&&cmd={$fid}&&sid={$a1}' method='post'>";
        $h .= "数量:<input name=\"n\" type=\"text\"/><br/>";
        $h .= "<input name=\"submit\" type=\"submit\" title=\"提交\" value=\"提交\"/></form><br/>";
        $h .= FactionCamp::link('最大兑换（' . $max . '个）', $base . '_batch_max', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function applyLingqiBatch($pid, $base, $want, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $backShop, $failBack)
    {
        $camp = FactionCamp::campOf($pid);
        $shopCamp = $camp === '阐教' ? '阐教' : '截教';
        $recipes = self::recipes($shopCamp);
        if (!isset($recipes[$base]) || empty($recipes[$base]['lingqi'])) {
            return $failBack('您的条件不符合！');
        }
        $r = $recipes[$base];
        $cost = BigQty::norm($r['lingqi']);
        $gn = $r['give'][0];
        $gq = (int)$r['give'][1];
        $cur = BigQty::norm(EmsyAbyss::lingqi($pid));
        $left = self::dailyLeft($pid, $r);
        $plan = self::lingqiBatchPlan($cur, $cost, $want, $left);
        if (!$plan['ok']) {
            if ($plan['why'] === 'daily') {
                return $failBack('今日最多还可兑换' . $left . '个' . $gn . '！');
            }
            $need = BigQty::show($plan['cost']);
            $qty = $plan['qty'];
            if (BigQty::lte($qty, '1')) {
                return $failBack('灵气不足，兑换' . $gn . '需要' . $cost . '点灵气，当前只有' . $cur . '点！');
            }
            return $failBack('灵气不足，兑换' . $qty . '个' . $gn . '需要' . $need . '点灵气，当前只有' . $cur . '点！');
        }
        $qty = $plan['qty'];
        $pay = BigQty::norm($plan['cost']);
        $give = BigQty::mul($gq, $qty);
        if (!self::spendLingqi($pid, $pay)) {
            return $failBack('灵气不足，兑换' . $gn . '需要' . $cost . '点灵气，当前只有' . $cur . '点！');
        }
        if ($left >= 0) {
            $today = EmsyAbyss::today();
            $key = $r['daily'] . '_day';
            $cntKey = $r['daily'] . '_n';
            $d = (string)PlayerDb::get($pid, $key, '');
            $n = ($d === $today) ? (int)PlayerDb::get($pid, $cntKey, '0') : 0;
            PlayerDb::set($pid, $key, $today);
            PlayerDb::set($pid, $cntKey, BigQty::add($n, $qty));
        }
        if (!self::giveCampItem($pid, $gn, $give)) {
            self::refundLingqi($pid, $pay);
            if ($left >= 0) {
                $cntKey = $r['daily'] . '_n';
                $nNow = PlayerDb::get($pid, $cntKey, '0');
                $back = BigQty::sub($nNow, $qty);
                if (BigQty::lt($back, '0')) $back = '0';
                PlayerDb::set($pid, $cntKey, $back);
            }
            return $failBack('兑换失败，未能获得' . $gn . '！');
        }
        $h = '灵气-' . BigQty::show($pay) . '<br/>';
        $h .= '得到' . $gn . 'x' . BigQty::show($give) . '<br/>';
        $h .= FactionCamp::link('返回上一级', $backShop, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= FactionCamp::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }
}

