<?php
// 每日公告：确认进入游戏（不依赖地址参数，只靠超链接编号）
$today = date('Y-m-d');
$uIni = new iniFile('ache/' . $wjid . '/user.ini');
$uIni->updItem('每日公告', array('日期' => $today));
if ($uIni->getItem('开局', '完成') == '1') {
    $uIni->updItem('开局', array('公告确认' => $today));
}
$npcc = 0;
include __DIR__ . '/xy002.php';
?>
