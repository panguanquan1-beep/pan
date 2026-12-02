<?php
require_once __DIR__ . '/TianlaoLock.php';
/**
 * 腾云符目的地（2026-11-12 实录排版）。
 * 点底栏【腾云】先扣 1 张腾云符（物品 2），再进入本菜单。
 * PHP 5.6。
 */
class TengyunDest
{
    /** 腾云符物品 ID（001_items 重编号后为 2） */
    const ITEM_ID = 2;

    /**
     * 返回分组：array( 'title'=>, 'items'=> array( array('name','dtx','dty') ) )
     */
    public static function groups()
    {
        return array(
            array('title' => '【东海渔村】', 'items' => array(
                array('渔村广场', 0, 0),
            )),
            array('title' => '【长安城】', 'items' => array(
                array('十字街头', 1, 0),
                array('将军府门', 1, 72),
                array('灵台方寸', 10, 0),
                array('东海龙宫', 2, 0),
                array('高家大门', 21, 0),
                array('昆仑月宫', 16, 0),
                array('南海普陀', 13, 0),
                array('开封广场', 70, 0),
            )),
            array('title' => '【其他区域】', 'items' => array(
                array('傲来国', 24, 0),
                array('天 宫', 23, 0),
                array('地 府', 22, 0),
                array('宝象国', 25, 0),
                array('乌鸡国', 26, 0),
                array('车迟国', 27, 0),
                array('女儿国', 28, 0),
                array('祭赛国', 29, 0),
                array('朱紫国', 30, 0),
                array('比丘国', 41, 0),
                array('天法国', 42, 0),
                array('凤仙郡', 63, 0),
                array('玉华郡', 41, 0),
                array('金平府', 64, 0),
                array('天竺国', 68, 0),
            )),
        );
    }

    public static function byIndex($idx)
    {
        $n = 0;
        foreach (self::groups() as $g) {
            foreach ($g['items'] as $it) {
                $n++;
                if ($n === (int)$idx) return $it;
            }
        }
        return null;
    }

    public static function renderMenu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo "<font color=black>你祭出一道腾云符，纵身踏在云彩之上</font><br/>";
        echo "<font color=black>失去腾云符x1</font><br/>";
        echo "<font color=black>要移动到哪里呢</font><br/>";
        $n = 0;
        foreach (self::groups() as $g) {
            echo "<font color=black>" . $g['title'] . "</font>";
            $first = true;
            foreach ($g['items'] as $it) {
                $n++;
                $cmid++;
                $cdid[] = $cmid;
                $clj[] = 764;
                $npc[] = 'go_' . $n;
                $link = "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>[" . $it[0] . "]</font></a>";
                if ($first) {
                    echo $link;
                    $first = false;
                } else {
                    echo "<font color=black>|</font>" . $link;
                }
            }
            echo "<br/>";
        }
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>返回游戏</font></a><br/>";
    }

    public static function go($pid, $idx)
    {
        if (TianlaoLock::inJail($pid)) return false;
        $it = self::byIndex($idx);
        if (!$it) return false;
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => (int)$it[1], 'y' => (int)$it[2]));
        return $it;
    }
}
