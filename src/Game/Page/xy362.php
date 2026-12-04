<?php
include_once "./Front/helpers.php";

$__cw_need_unlock = 0;
if (!isset($zsspd) || (int) $zsspd !== 1) {
    $ininalock = $wjid . "_lock" . ".txt";
    include "./State/zsini.php";
    $__cw_need_unlock = 1;
}

if (isset($zsspd) && (int) $zsspd === 1) {
    $__msg = isset($__cw_msg) ? (string) $__cw_msg : '';
    $__view = isset($npcc) ? (string) $npcc : '';
    $chongYe = \Hxxy\Module\Pet\PetService::kai()->getPetListViewData((int) $wjid, $__view, $__msg);
    include dirname(__DIR__, 3) . "/src/Module/Pet/views/pet_list.php";
}

if ($__cw_need_unlock) {
    include "./State/jsini.php";
}
