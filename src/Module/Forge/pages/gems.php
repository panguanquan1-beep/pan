<?php

$ewai = '';
if (isset($_GET['pg']) && (int) $_GET['pg'] > 1) {
    $ewai .= '&&pg=' . (int) $_GET['pg'];
}
if (isset($_GET['bagcat']) && (int) $_GET['bagcat'] > 0) {
    $ewai .= '&&bagcat=' . (int) $_GET['bagcat'];
}
$ye = \Hxxy\Module\Forge\ForgeService::kai()->baoShi((int) ($wjid ?? 0), (int) ($npcc ?? 0), (int) ($_GET['pg'] ?? 1));
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/gem_list.php';
