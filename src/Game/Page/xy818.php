<?php
include_once "./Front/helpers.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./State/zsini.php";
if ($zsspd == 1) {
    $__jie = \Hxxy\Module\Pet\PetService::kai()->huiShou((int)$wjid, (string)$npcc);
    echo $__jie->hua;
    echo cmd_a('返回宠物', 362, 0) . "<br/>";
    echo "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
    include "fhgame.php";
}
include "./State/jsini.php";
