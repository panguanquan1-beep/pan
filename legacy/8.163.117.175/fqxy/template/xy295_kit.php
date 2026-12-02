<?php
// 拜师成功：参考服入派礼包（MenpaiGate::$KIT）
require_once __DIR__ . '/../../lib/MenpaiGate.php';
include_once(__DIR__ . "/../wp/item_view.php");
foreach (MenpaiGate::join($wjid, $__mpNew) as $__l) echo iv_h($__l) . "<br/>";
