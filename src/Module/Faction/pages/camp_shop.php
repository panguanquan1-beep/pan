<?php

/**
 * 阵营奖励兑换。只把编号交给 CampStore。
 */

$pid = (int) ($wjid ?? 0);
$bian = isset($npcc) ? (string) $npcc : '';
$dtx = isset($GLOBALS['dtx']) ? (int) $GLOBALS['dtx'] : 0;
$dty = isset($GLOBALS['dty']) ? (int) $GLOBALS['dty'] : 0;
$cang = \Hxxy\Module\Faction\CampStore::kai();
$ying = $cang->duYing($pid);
$dian = $bian === 'camp_shop_chan' ? '阐教' : ($bian === 'camp_shop_jie' ? '截教' : '');
$tiShi = '';
$chengGong = true;
$chuan = false;
if (!$cang->keDui($ying, $dian === '' ? $ying : $dian, $dtx, $dty)) {
    $tiShi = '您的条件不符合！';
    $chengGong = false;
} elseif (str_starts_with($bian, 'camp_ex_')) {
    $jie = $cang->duiHuan($pid, $bian, $dtx, $dty);
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
    $chuan = $jie->ok && $jie->ma === 'chuan';
}
if ($chuan && function_exists('fb_go_scene')) {
    fb_go_scene($pid, 1, 0);

    return;
}
$dan = $cang->shangDan($ying === '阐教' ? '阐教' : '截教');
$gong = $cang->duGong($pid);
$ling = $cang->duLing($pid);
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/camp_shop.php';
