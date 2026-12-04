<?php
// 将药品设为宠物快捷（jnfl=5）

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {

    include("./State/zd_ini.php");
    $szid = (int)$iniFile->getItem('快捷设置', '初始');
    if ($szid != 8 && $szid != 9) {
        $szid = 8;
    }
    $szmz = "快捷" . $szid;

    $iniFile->updItem('快捷技能id', array($szmz => $npcc));
    $iniFile->updItem('快捷分类', array($szmz => '5'));
    include("./Item/wpxx.php");
    $__setName = isset($wpmz) ? $wpmz : '';
    if ($__setName === '') {
        include_once("./Battle/pk_official.php");
        $__list = pk_official_pet_item_list();
        if (isset($__list[(int)$npcc])) {
            $__setName = $__list[(int)$npcc];
        } else {
            $__setName = '宠物药品';
        }
    }
    include("./State/zd_ini.php");
    $iniFile->updItem('快捷名字', array($szmz => $__setName));

    echo "<font color=black>成功将" . $szmz . "（宠物物品）设置为了" . $__setName . "</font><br/>";

    include("Page/xy014.php");
    include("./Table/pz01.php");
} else {
}
include("./State/jsini.php");
