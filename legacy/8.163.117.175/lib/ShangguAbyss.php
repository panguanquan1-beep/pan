<?php
/**
 * 玄武大街【上古深渊】（神兽boss）
 * 参考服《西游踏凌霄》菜单与召唤规则：
 *   〖永恒之心碎片〗x10 兑换【永恒之心】x1
 *   碎片召唤：【宝物碎片】x5，每种神兽每日一次
 *   金豆召唤：〖金豆〗x1，不限次数
 * 召唤成功后由 xy763 释放玩家锁，再载入 xy010 直接开战。
 * PHP 5.6。
 */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/StreetFeat.php';

class ShangguAbyss
{
    const NPC = 30009;
    const I_SHARD = 10107;
    const I_HEART = 10123;
    const I_HEART_PIECE = 11286;
    const I_BEAN = 9322;
    const M_BAIHU = 90040;
    const M_QINGLONG = 90041;
    const SHARD_COST = 5;
    const HEART_COST = 10;

    public static function render($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "玄武大街<br/>";
        echo "一个深不见底的深渊！<br/>";
        echo self::lk('〖永恒之心碎片〗兑换永恒之心', 'sg_ex_heart', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::lk('召唤【白虎】', 'sg_sum_baihu', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::lk('召唤【青龙】', 'sg_sum_qinglong', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::lk('召唤【白虎】（金豆）', 'sg_bean_baihu', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::lk('召唤【青龙】（金豆）', 'sg_bean_qinglong', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo "<br/>这里可以送【上古深渊】中召唤各种神兽进行挑战！获得西游道具!<br/>";
        echo "====================<br/>";
        echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function dispatch($arg, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if ($arg === 'sg_ex_heart') {
            self::exchangeHeart($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if ($arg === 'sg_sum_baihu') {
            return self::summon($wjid, 'baihu', false, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($arg === 'sg_sum_qinglong') {
            return self::summon($wjid, 'qinglong', false, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($arg === 'sg_bean_baihu') {
            return self::summon($wjid, 'baihu', true, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($arg === 'sg_bean_qinglong') {
            return self::summon($wjid, 'qinglong', true, $a1, $cmid, $cdid, $clj, $npc);
        }
    }

    private static function exchangeHeart($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $need = self::HEART_COST;
        if (ItemDb::qty($wjid, self::I_HEART_PIECE) < $need) {
            echo "集齐十个〖永恒之心碎片〗才可以兑换【永恒之心】！<br/>";
            self::backLinks($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (ItemDb::consume($wjid, self::I_HEART_PIECE, $need, 'shop', 'sg_abyss') === false) {
            echo "集齐十个〖永恒之心碎片〗才可以兑换【永恒之心】！<br/>";
            self::backLinks($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        ItemDb::give($wjid, self::I_HEART, 1, 'shop', 'sg_abyss');
        echo "失去〖永恒之心碎片〗x10<br/>";
        echo "得到【永恒之心】x1<br/>";
        self::backLinks($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /**
     * 成功时返回 array('fight'=>怪物编号,'lost'=>'失去…')，由 xy763 解锁后载入战斗页。
     */
    private static function summon($wjid, $beast, $useBean, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $mid = ($beast === 'baihu') ? self::M_BAIHU : self::M_QINGLONG;

        if ($useBean) {
            if (ItemDb::qty($wjid, self::I_BEAN) < 1
                || ItemDb::consume($wjid, self::I_BEAN, 1, 'shop', 'sg_abyss') === false) {
                echo "你的〖金豆〗不足！<br/>";
                self::backLinks($wjid, $a1, $cmid, $cdid, $clj, $npc);
                return;
            }
            return array('fight' => $mid, 'lost' => "失去〖金豆〗x1<br/>");
        }

        $today = date('Ymd');
        $kvKey = 'sg_sum_' . $beast;
        if (PlayerDb::get($wjid, $kvKey, '') === $today
            || ItemDb::qty($wjid, self::I_SHARD) < self::SHARD_COST
            || ItemDb::consume($wjid, self::I_SHARD, self::SHARD_COST, 'shop', 'sg_abyss') === false) {
            echo "召唤需要【宝物碎片】x5且每日只可召唤一次！<br/>";
            self::backLinks($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        PlayerDb::set($wjid, $kvKey, $today);
        return array('fight' => $mid, 'lost' => "失去【宝物碎片】x5<br/>");
    }

    private static function lk($text, $arg, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        return StreetFeat::a($text, 763, $arg, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    private static function backLinks($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo StreetFeat::a('返回上一级', 7, self::NPC, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }
}
