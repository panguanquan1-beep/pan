<?php
include_once("./core/helpers.php");
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
require_once(__DIR__ . "/../../lib/RuyiDb.php");

if ($zsspd == 1) {
    // 参考服点击后直接发放，并把结果写在如意回馈中心上方
    $msg = RuyiDb::claimMonthly($wjid);
    echo str_replace("\n", "<br/>", $msg) . "<br/>";
    $ruyi_center_nested = 1;
    include(__DIR__ . "/xy689.php");
}

include("./ini/jsini.php");
?>
