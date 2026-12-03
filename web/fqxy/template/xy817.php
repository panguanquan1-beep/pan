<?php
// 回收确认（对照现有放生页 xy370，不发明回收货币）
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $petId = (string)$npcc;
    $ini = PetSystem::loadIni($wjid);
    if (!PetSystem::validPet($ini, $petId)) {
        echo "<font color=red>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $name = PetSystem::displayName($ini, $petId);
    echo "<font color=red>温馨提示：回收宠物后宠物星级品质以及本只宠物身上所穿戴的装备一切回归大自然</font><br/>";
    echo "<font color=red>你确定要将" . $name . "回收吗？</font><br/>";
    echo cmd_a('我心意已决', 818, $petId) . "<br/>";
    echo "<br/>";
    echo cmd_a('哦！我点错了', 362, $petId) . "<br/>";
    echo "<br/>";
    echo cmd_a('返回上级', 362, $petId) . "<br/>";
    echo cmd_a('返回宠物', 362, $petId) . "<br/>";
    echo "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
    include "fhgame.php";
}
include "./ini/jsini.php";
