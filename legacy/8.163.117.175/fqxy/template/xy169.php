<?php
/** 管家：踢出玩家入口。本包不重写踢人系统，保留原文入口。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    $house = HouseButler::requireOwnerHouse($wjid);
    if (!$house) {
        echo "<font color=black>未获取到住宅信息请联系gm进行解决</font>" . "<br>";
    } else {
        echo "<font color=black>你的住所鬼都没有一个</font>" . "<br>";
    }
    HouseButler::pageFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
}
include './ini/jsini.php';
