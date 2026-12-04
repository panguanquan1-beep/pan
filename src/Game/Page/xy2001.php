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
    // 参考服点击后直接发放，并把结果写在如意回馈中心上方
    $msg = RuyiDb::claimMonthly($wjid);
    echo str_replace("\n", "<br/>", $msg) . "<br/>";
    $ruyi_center_nested = 1;
    include(__DIR__ . "/xy689.php");
}

include("./State/jsini.php");
?>
