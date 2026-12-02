<?php
/** 管家：打造家具列表。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    HouseButler::renderShop($wjid, $a1, $cmid, $cdid, $clj, $npc);
}
include './ini/jsini.php';
