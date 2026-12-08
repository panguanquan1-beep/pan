<?php
/**
 * 返回副本入口（页号 774）。
 * 场景里的「返回副本入口 / 离开副本」都点到这里。页文件以前缺失，路由器只能提示找不到页面。
 */
class_exists('FubenAlign');
class_exists('PlayerDb');
class_exists('TttOfficial');
class_exists('FubenAutoAtk');

$__id = isset($npcc) ? (string)$npcc : '';
$wjid = (int)$wjid;
$__go = false;
if (strlen($__id) > 3 && substr($__id, -3) === ':go') {
    $__go = true;
    $__id = substr($__id, 0, -3);
}

if (!function_exists('fb_warp')) {
function fb_warp($wjid, $dtx, $dty)
{
    global $iniFile;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
    $GLOBALS['iniFile'] = $iniFile;
    $GLOBALS['dtx'] = (int)$dtx;
    $GLOBALS['dty'] = (int)$dty;
}
}

if (!function_exists('fb_warp_scene')) {
function fb_warp_scene($wjid, $dtx, $dty)
{
    fb_warp($wjid, $dtx, $dty);
}
}

if (!function_exists('fb_go_scene')) {
function fb_go_scene($wjid, $dtx, $dty)
{
    fb_warp_scene($wjid, $dtx, $dty);
    if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
        $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile = $GLOBALS['iniFile'];
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $GLOBALS['wjid'] = (int)$wjid;
    $GLOBALS['dtx'] = (int)$dtx;
    $GLOBALS['dty'] = (int)$dty;
    $GLOBALS['cmdd'] = 2;
    $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    foreach (array('a1', 'cmid', 'cdid', 'clj', 'npc', 'iniFile', 'zsspd', 'fp', 'ininalock', 'ydtx', 'ydty') as $__k) {
        if (array_key_exists($__k, $GLOBALS)) {
            $$__k =& $GLOBALS[$__k];
        }
    }
    $cmdd = 2;
    $npcc = 0;
    $dtx = (int)$dtx;
    $dty = (int)$dty;
    include __DIR__ . '/xy002.php';
}
}

if (class_exists('TttOfficial', false) && TttOfficial::handle774($__id, $wjid, $wjid, $a1, $cmid, $cdid, $clj, $npc)) {
    return;
}

$__dest = class_exists('FubenAlign', false) ? FubenAlign::returnEntrance($wjid, $__id) : null;
if (!$__dest) {
    echo '<font color=black>这里不能返回副本入口。</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

$__dtx = (int)$__dest[0];
$__dty = (int)$__dest[1];
$__confirm = !empty($__dest[2]);
if ($__confirm && !$__go) {
    $__row = FubenAlign::inst($__id);
    $__text = ($__row && !empty($__row['return_confirm_text'])) ? (string)$__row['return_confirm_text'] : '你即将返回副本入口';
    echo '<font color=black>' . htmlspecialchars($__text, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    echo FubenAlign::plainLink('继续', 774, $__id . ':go', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . '<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if (class_exists('FubenAutoAtk', false) && FubenAlign::returnMarkSeen($__id)) {
    FubenAutoAtk::markSeen($wjid, $__dtx, $__dty);
}
fb_go_scene($wjid, $__dtx, $__dty);
