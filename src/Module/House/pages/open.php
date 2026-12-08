<?php

/**
 * 房屋页。156 到 166、169、174、765 都从这里进，画面在 views。
 */

$ininalock = $wjid . '_lock.txt';
include './State/zsini.php';
if (isset($zsspd) && (int) $zsspd === 1) {
    $mian = \Hxxy\Module\House\HouseStore::kai()->daKai((int) $wjid, (int) $cmdd, $npcc ?? 0);
    $lian = new \Hxxy\View\Lian();
    if (($mian['yang'] ?? '') === 'guanLi') {
        include dirname(__DIR__) . '/views/admin.php';
    } else {
        include dirname(__DIR__) . '/views/home.php';
    }
    include \Hxxy\Config\AppConfig::playRoot() . '/Page/fhgame.php';
}
include './State/jsini.php';
