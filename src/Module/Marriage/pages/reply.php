<?php

/** @var string $dong 接受或拒绝。 */

$pid = (int) ($wjid ?? 0);
$cang = \Hxxy\Module\Marriage\MarriageStore::kai();
$jie = $dong === 'ju' ? $cang->juJue($pid, (int) ($npcc ?? 0)) : $cang->jieShou($pid, (int) ($npcc ?? 0));
$tiShi = $jie->wen;
$chengGong = $jie->ok;
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/marriage_note.php';
