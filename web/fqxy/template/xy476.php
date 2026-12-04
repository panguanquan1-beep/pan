<?php
/**
 * 底栏【腾云】：有腾云符才扣 1 张并进入实录目的地菜单。
 * PHP 5.6。腾云符物品 ID=2。
 */
require_once __DIR__ . '/../../lib/ItemDb.php';
if (!class_exists('TengyunDest', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('TengyunDest');
}

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {

    $ini = new iniFile('ache/' . $wjid . '/user.ini');
    $dtx = $ini->getItem('地图坐标', 'x');
    if ($dtx == 78 || $dtx == 79) {
        echo "<font color=black>对不起！！你正在挑战内请先离开</font><br>";
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    } elseif (ItemDb::qty($wjid, TengyunDest::ITEM_ID) < 1) {
        echo "<font color=black>你的腾云符不足！</font><br>";
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    } else {
        ItemDb::consume($wjid, TengyunDest::ITEM_ID, 1, 'tengyun', 'menu');
        TengyunDest::renderMenu($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }
    include("fhgame.php");
    include("./ini/jsini.php");
}
?>
