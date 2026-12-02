<?php
// 水晶珠(测试) / 强制升级 / 属性更新 / 神龙祭台点击（无消耗、不加元素）
require_once __DIR__ . '/../../lib/PetSystem.php';

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $parsed = PetSystem::parseToolNpc($npcc);
    $act = $parsed[0];
    $petId = $parsed[1];
    $ini = PetSystem::loadIni($wjid);
    $__cw_msg = '';
    if (PetSystem::validPet($ini, $petId)) {
        if ($act === 'up') {
            $ret = PetSystem::forceLevelUp($wjid, $petId, $ini);
            if ($ret === 'cap') {
                $__cw_msg = PetSystem::capHitMessage($wjid);
            }
        } elseif ($act === 'stat') {
            PetSystem::refreshStats($wjid, $petId, $ini);
        } elseif ($act === 'bead') {
            $npcc = $petId;
            include "template/xy824.php";
            include "./pz/pz01.php";
            include "./ini/jsini.php";
            return;
        } elseif ($act === 'longdef' || $act === 'longatk') {
            // 无截图消耗：不发明召唤效果
        }
    }
    $npcc = $petId;
    include "template/xy362.php";
    include "./pz/pz01.php";
}
include "./ini/jsini.php";
