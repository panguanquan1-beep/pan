<?php
/** 管家：家具详情/属性。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    $origId = isset($npcc) ? (int)$npcc : 0;
    HouseButler::renderDetail($wjid, $a1, $cmid, $cdid, $clj, $npc, $origId);
}
include './ini/jsini.php';
