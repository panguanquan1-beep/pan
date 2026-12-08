<?php

$ininalock = $wjid . "_lock" . ".txt";
include "./State/zsini.php";
if ($zsspd == 1) {
    $zbid = (string)$npcc;
    $__jie = \Hxxy\Module\Pet\PetService::kai()->chuZhan((int)$wjid, $zbid);
    $__cw_msg = trim(strip_tags($__jie->hua));
    if ($__jie->ok) {
        include "./State/cw_ini.php";
        $__zhuang = $iniFile->getCategory('宠物出战状态');
        if (is_array($__zhuang)) {
            foreach ($__zhuang as $__k => $__v) {
                if ((string)$__k === '初始') {
                    continue;
                }
                if ((string)$__k === $zbid) {
                    $iniFile->updItem('宠物出战状态', [$zbid => '2']);
                    $__hp = $iniFile->getItem('宠物hp', $zbid);
                    $__max = $iniFile->getItem('宠物maxhp', $zbid);
                    if (($__hp === null || $__hp === '' || (float)$__hp <= 0) && (float)$__max > 0) {
                        $iniFile->updItem('宠物hp', [$zbid => $__max]);
                    }
                } elseif ((string)$__v === '2') {
                    $iniFile->updItem('宠物出战状态', [(string)$__k => '1']);
                }
            }
        }
    }
    $npcc = $zbid;
    include "Page/xy362.php";
    include "./Table/pz01.php";
}
include "./State/jsini.php";
