<?php
/** 管家：打造列表中的家具预览。PHP 5.6 兼容。 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$origId = isset($npcc) ? (int)$npcc : 0;
HouseButler::renderShopPreview($wjid, $a1, $cmid, $cdid, $clj, $npc, $origId);
