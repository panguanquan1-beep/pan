<?php

$ininalock = $wjid . "_lock" . ".txt";
include "./State/zsini.php";
if ($zsspd == 1) {
    $zbid = (string)$npcc;
    $__jie = \Hxxy\Module\Pet\PetService::kai()->xiuXi((int)$wjid, $zbid);
    $__cw_msg = trim(strip_tags($__jie->hua));
    if ($__jie->ok) {
        include "./State/cw_ini.php";
        $iniFile->updItem('宠物出战状态', [$zbid => '1']);
    }
    $npcc = $zbid;
    include "Page/xy362.php";
    include "./Table/pz01.php";
}
include "./State/jsini.php";
