<?php

$jie = \Hxxy\Player\BagService::kai()->jieSuan((int) $wjid, (string) $npcc, (string) ($_POST['count'] ?? ''));
$ivTopMsg = $jie->html;
$npcc = $jie->nextNpc;
include __DIR__ . '/xy736.php';
