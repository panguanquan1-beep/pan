<?php
/** 管家：升级家具。PHP 5.6 兼容。金豆扣 9322。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    $origId = isset($npcc) ? (int)$npcc : 0;
    $house = HouseButler::requireOwnerHouse($wjid);
    $flash = HouseButler::upgrade($wjid, $house, $origId);
    $color = isset($flash['color']) ? $flash['color'] : 'black';
    echo '<font color=' . $color . '>' . HouseButler::e($flash['msg']) . '</font><br>';
    HouseButler::pageFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, true);
}
include './ini/jsini.php';
