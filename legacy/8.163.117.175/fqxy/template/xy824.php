<?php
// 水晶珠(测试)：查看该宠物已使用的丹药及次数（不收费）
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";

$__cw_need_unlock = 0;
if (!isset($zsspd) || (int)$zsspd !== 1) {
    $ininalock = $wjid . "_lock" . ".txt";
    include "./ini/zsini.php";
    $__cw_need_unlock = 1;
}
if (isset($zsspd) && (int)$zsspd === 1) {
    $petId = (string)$npcc;
    PetSystem::echoBeadPage($wjid, $petId);
}
if ($__cw_need_unlock) {
    include "./ini/jsini.php";
}
