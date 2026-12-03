<?php
// 给宠物使用物品（需先放出；经验卷、属性丹药、师门技能书）
require_once __DIR__ . '/../../lib/PetSystem.php';
require_once __DIR__ . '/../../lib/ItemDb.php';
include_once "./core/helpers.php";
include_once "./wp/item_view.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $parsed = PetSystem::parseToolNpc($npcc);
    $rowId = (int)$parsed[0];
    $petId = $parsed[1];
    $ini = PetSystem::loadIni($wjid);
    $__cw_msg = '';
    if (!PetSystem::validPet($ini, $petId) || $rowId <= 0) {
        echo "<font color=black>宠物或物品有误</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    if (!PetSystem::isOut($ini, $petId)) {
        $__cw_msg = "请放出宠物后再给宠物使用物品！";
        $npcc = $petId;
        include "template/xy362.php";
        include "./pz/pz01.php";
        include "./ini/jsini.php";
        return;
    }
    $ret = PetSystem::useBagItem($wjid, $petId, $ini, $rowId);
    $__cw_msg = isset($ret['msg']) ? $ret['msg'] : '此物品不能给宠物使用';
    $npcc = $petId;
    include "template/xy362.php";
    include "./pz/pz01.php";
}
include "./ini/jsini.php";
