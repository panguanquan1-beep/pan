<?php

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $zbid = (string)$npcc;
    $__jie = \Hxxy\Module\Pet\PetService::kai()->xiuXi((int)$wjid, $zbid);
    $__cw_msg = trim(strip_tags($__jie->hua));
    if ($__jie->ok) {
        include "./ini/cw_ini.php";
        $iniFile->updItem('宠物出战状态', [$zbid => '1']);
    }
    $npcc = $zbid;
    include "template/xy362.php";
    include "./pz/pz01.php";
}
include "./ini/jsini.php";
