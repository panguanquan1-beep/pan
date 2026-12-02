<?php
// 宠物综合页：当前宠物详情 + 工具/修炼/神龙祭台 + 列表（对照截图）
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";
include_once "./wp/item_view.php";
include_once "./wj/battle_return.php";

$__cw_need_unlock = 0;
if (!isset($zsspd) || (int)$zsspd !== 1) {
    $ininalock = $wjid . "_lock" . ".txt";
    include "./ini/zsini.php";
    $__cw_need_unlock = 1;
}

if (isset($zsspd) && (int)$zsspd === 1) {
    $__msg = isset($__cw_msg) ? $__cw_msg : '';
    $__view = isset($npcc) ? (string)$npcc : '';
    PetSystem::echoMainPage($wjid, $__view, $__msg);
}

if ($__cw_need_unlock) {
    include "./ini/jsini.php";
}
