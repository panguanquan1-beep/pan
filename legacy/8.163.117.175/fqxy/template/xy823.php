<?php
// 挂牌宠物列表：仅占位返回，不发明挂牌交易页
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    echo "<font color=black>挂牌宠物列表</font><br/>";
    echo cmd_a('返回宠物', 362, 0) . "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
}
include "./ini/jsini.php";
