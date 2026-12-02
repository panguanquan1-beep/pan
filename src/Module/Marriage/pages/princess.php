<?php

$pid = (int) ($wjid ?? 0);
$que = isset($_GET['confirm']) && (string) $_GET['confirm'] === '1';
$tiShi = '';
$chengGong = true;
if ($que) {
    $jie = \Hxxy\Module\Marriage\MarriageStore::kai()->fuMa($pid);
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
}
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/marriage_princess.php';
