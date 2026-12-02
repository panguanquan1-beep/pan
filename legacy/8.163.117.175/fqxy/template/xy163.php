<?php
/** 管家：取消摆放家具。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    $origId = isset($npcc) ? (int)$npcc : 0;
    $house = HouseButler::requireOwnerHouse($wjid);
    $flash = HouseButler::place($wjid, $house, $origId, false);
    HouseButler::renderInventory($wjid, $a1, $cmid, $cdid, $clj, $npc, $flash);
}
include './ini/jsini.php';
