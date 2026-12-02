<?php
/** 管家：查看家具及摆放情况。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    HouseButler::renderInventory($wjid, $a1, $cmid, $cdid, $clj, $npc, null);
}
include './ini/jsini.php';
