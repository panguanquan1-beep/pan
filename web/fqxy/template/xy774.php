<?php
/**
 * 返回副本入口。
 * 冰晶塔官方先出确认页「你将返回到副本入口 / 继续 / 返回游戏」；
 * 点继续后必须把坐标写到塔阶(49,0)并直接打开塔阶场景（raw/bjt/00113.html）。
 * 注意：必须改当前请求里已有的 $iniFile 句柄再保存，另开一份 iniFile 改坐标后再用旧句柄 save，会把坐标写回原地。
 * PHP 5.6
 */
class_exists('FubenAlign');

// fb_go_scene 原本只在 xy772 定义。官方通天塔走页面 774，这里补同一套落地函数，
// 否则 ttt_death / ttt_next 只能打出「继续→cmd 2」的空白中间页。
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

$__raw = isset($npcc) ? (string)$npcc : '';
if (strpos($__raw, 'ttt_') === 0) {
    if (!class_exists('TttOfficial', false)) {
        (static function () {
            $d = __DIR__;
            for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                $p = dirname($d);
                if ($p === $d) break;
                $d = $p;
            }
            if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
        })();
        class_exists('TttOfficial');
    }
    if (class_exists('TttOfficial', false) && TttOfficial::handle774($__raw, (int)$wjid, (int)$wjid, $a1, $cmid, $cdid, $clj, $npc)) {
        return;
    }
}
$__id = $__raw;
$__step = '';
if ($__raw === 'bjt_go' || $__raw === 'bjtgo' || $__raw === 'bjt:go') {
    $__id = 'bjt';
    $__step = 'go';
} elseif (strpos($__id, ':') !== false) {
    $__p = explode(':', $__id, 2);
    $__id = $__p[0];
    $__step = $__p[1];
}

$dest = FubenAlign::returnEntrance((int)$wjid, $__id);
if (!$dest) {
    echo '<font color=black>无法返回入口！</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

$__needConfirm = !empty($dest[2]) || ($__id === 'bjt');
$__confirmText = '你将返回到副本入口';
if ($__id !== 'bjt') {
    $__crow = FubenAlign::inst($__id);
    if ($__crow && !empty($__crow['return_confirm_text'])) {
        $__confirmText = $__crow['return_confirm_text'];
    }
}
if ($__needConfirm && $__step !== 'go') {
    echo '<font color=black>' . htmlspecialchars($__confirmText, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 774;
    $npc[] = ($__id === 'bjt') ? 'bjt_go' : ($__id . ':go');
    echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>继续</font></a><br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

$__x = (int)$dest[0];
$__y = (int)$dest[1];

// 用当前请求已打开的 user.ini 句柄写坐标，避免旧句柄随后 save 把坐标盖回原地
if (!isset($iniFile) || !is_object($iniFile)) {
    $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
}
$iniFile->updItem('地图坐标', array('x' => $__x, 'y' => $__y));
$iniFile->updItem('验证信息', array('cmid值' => 2));
$iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));

$dtx = $__x;
$dty = $__y;
$ydtx = $__x;
$ydty = $__y;
$cmdd = 2;
$npcc = 0;
$GLOBALS['dtx'] = $__x;
$GLOBALS['dty'] = $__y;
$GLOBALS['ydtx'] = $__x;
$GLOBALS['ydty'] = $__y;
$GLOBALS['cmdd'] = 2;
$GLOBALS['npcc'] = 0;
$GLOBALS['iniFile'] = $iniFile;

// 仅当官方实测「返回入口不立刻开战」时 markSeen（冰晶塔 00113）。
// 变异竹林从虎穴返回入口会立刻打彩蝶护卫，不能 markSeen。
if (FubenAlign::returnMarkSeen($__id) && class_exists('FubenAutoAtk')) {
    if (!class_exists('FubenAutoAtk', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('FubenAutoAtk');
}
    if (class_exists('FubenAutoAtk', false)) {
        FubenAutoAtk::markSeen((int)$wjid, $__x, $__y);
    }
}

include 'template/xy002.php';
return;
