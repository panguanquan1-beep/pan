<?php
// 水晶珠(测试)：查看该宠物已使用的丹药及次数（不收费）
class_exists('PetSystem');
include_once "./Front/helpers.php";

$__cw_need_unlock = 0;
if (!isset($zsspd) || (int)$zsspd !== 1) {
    $ininalock = $wjid . "_lock" . ".txt";
    include "./State/zsini.php";
    $__cw_need_unlock = 1;
}
if (isset($zsspd) && (int)$zsspd === 1) {
    $petId = (string)$npcc;
    PetSystem::echoBeadPage($wjid, $petId);
}
if ($__cw_need_unlock) {
    include "./State/jsini.php";
}
