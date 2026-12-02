<?php

$jie = \Hxxy\Module\Forge\ForgeService::kai()->chaoKong((int) ($wjid ?? 0), (int) ($npcc ?? 0));
$lian = new \Hxxy\View\Lian();
$html = $jie->html;
$hang = $jie->hangId > 0 ? $jie->hangId : (int) ($npcc ?? 0);
include dirname(__DIR__) . '/views/forge_result.php';
