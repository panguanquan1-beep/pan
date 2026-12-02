<?php

/**
 * 婚姻登记。只把表单交给 MarriageStore，画面在 views/marriage_desk.php。
 */

$pid = (int) ($wjid ?? 0);
$cang = \Hxxy\Module\Marriage\MarriageStore::kai();
$tiShi = '';
$chengGong = true;
if (isset($_POST['submit'])) {
    $dui = isset($_POST['sl']) ? (int) preg_replace('/\D/', '', (string) $_POST['sl']) : 0;
    $hua = isset($_POST['jdqg']) ? (string) $_POST['jdqg'] : '';
    $jie = $cang->qiu($pid, $dui, $hua);
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
}
$mian = $cang->kan($pid);
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/marriage_desk.php';
