<?php

$pid = (int) ($wjid ?? 0);
$jie = \Hxxy\Module\Marriage\MarriageStore::kai()->liHun($pid);
$tiShi = $jie->wen;
$chengGong = $jie->ok;
$fu = '离婚后双方恢复单身。婚饰和孔里的宝石放不进背包时，婚约不会解除。';
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/marriage_note.php';
