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
        include "./ini/cw_ini.php";
        PetSystem::ensureSchema();
        $czcw1 = 0;
        $cwcz2 = $iniFile->getCategory('宠物出战状态');
        if (is_array($cwcz2)) {
            foreach ($cwcz2 as $k => $v) {
                if ((string)$k === '初始') continue;
                if ((string)$v === '2') { $czcw1 = 1; break; }
            }
        }
        if ($czcw1 == 0) {
            include "./sql/mysql.php";
            $q2 = "cw" . $wjid;
            $strsql = "update $q2 set cwcz=2 where id=$npccid";
            PlayerSqlCompat::query($strsql);
            $iniFile->updItem('宠物出战状态', array($zbid => '2'));
        } else {
            $__cw_msg = "你放出的宠物不能超过1个";
        }
    } else {
        $__cw_msg = "出战宠物有误！！请联系GM解决此问题";
    }
    $npcc = $zbid;
    include "template/xy362.php";
    include "./pz/pz01.php";
}
include "./ini/jsini.php";
