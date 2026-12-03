<?php
include_once("./core/helpers.php");
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
require_once(__DIR__ . "/../../lib/RuyiDb.php");

if ($zsspd == 1) {
    // 参考页链接本身就是领取（每日一次，自身如意等级x5）
    $msg = RuyiDb::claimSweep($wjid);
    echo $msg . "<br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
}

include("./ini/jsini.php");
?>
