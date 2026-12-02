<?php

$jie = \Hxxy\Module\Forge\ForgeService::kai()->xinFa((int) ($wjid ?? 0), (int) ($npcc ?? 0));
$lian = new \Hxxy\View\Lian();
$html = $jie->html;
include dirname(__DIR__) . '/views/xinfa_result.php';
