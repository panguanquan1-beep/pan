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
    echo "【如意每日夫妻心法升级券回馈】<br/>";
    echo "每日一次。<br/>";
    $st = RuyiDb::dailyXinfaStatus($wjid);
    if ($st['claimed']) {
        echo "今日已经领取过该回馈。<br/>";
    }
    // 物品名按页面「夫妻心法升级券」入库；括号和每日数量未在参考领取结果中见到。
    echo "该回馈的具体数量尚未从参考服记录到（未在参考号上点领取），暂不发放，以免写错。<br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
}

include("./State/jsini.php");
?>
