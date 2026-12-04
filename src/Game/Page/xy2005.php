<?php
include_once("./Front/helpers.php");
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}

if ($zsspd == 1) {
    // 参考页链接本身就是领取（每日一次，自身如意等级x5）
    $msg = RuyiDb::claimSweep($wjid);
    echo $msg . "<br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
}

include("./State/jsini.php");
?>
