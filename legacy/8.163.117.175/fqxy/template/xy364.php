<?php
require_once __DIR__ . '/../../lib/PlayerSqlCompat.php';
require_once __DIR__ . '/../../lib/PetSystem.php';

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $zbid = $npcc;
    $arr = explode("_", $npcc);
    $npccid = isset($arr[1]) ? $arr[1] : '';
    $__cw_msg = '';
    if ($npccid != "") {
        include "./sql/mysql.php";
        $q2 = "cw" . $wjid;
        $strsql = "update $q2 set cwcz=1 where id=$npccid";
        PlayerSqlCompat::query($strsql);
        include "./ini/cw_ini.php";
        $iniFile->updItem('宠物出战状态', array($zbid => '1'));
        $__cw_msg = "你收回了" . PetSystem::displayName($iniFile, $zbid);
    } else {
        $__cw_msg = "召回宠物有误！！请联系GM解决此问题";
    }
    $npcc = $zbid;
    include "template/xy362.php";
    include "./pz/pz01.php";
}
include "./ini/jsini.php";
