<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}

// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

ini_set("error_reporting","E_ALL & ~E_NOTICE");
date_default_timezone_set("PRC");

include("mysql.php");

$__yxcurl_included = defined('YXCURL_INCLUDED') && YXCURL_INCLUDED;

if (!$__yxcurl_included) {
    $wjid = '';
    $password = 'REDACTED';
    $qy = '';

    if (!empty($_POST)) {
        $raw = DbIniStore::fileGetContents('php://input');
        if (empty($raw)) {
            $raw = key($_POST);
        }
        $arr = explode('|', $raw);
        if (count($arr) >= 4) {
            $wjid     = trim($arr[1]);
            $password = trim($arr[2]);
            $qy       = trim($arr[3]);
        }
    }

    $__ra = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    if (!in_array($__ra, array('127.0.0.1', '::1'), true)) { header('HTTP/1.1 403 Forbidden'); exit('forbidden'); }
}

if (empty($wjid) || $wjid <= 10000000) {
    echo "<font color=red>yxCurl 接收到的 wjid 无效</font><br/>";
    exit;
}

$real_uid = $wjid;
if ($wjid >= 10000000) {
    $real_uid = $wjid - 10000000;
}

$sql = PlayerSqlCompat::query("select uid from o_user_list where uid='$real_uid'", $conn);
$user = mysql_fetch_array($sql);

if(!$user) {
    header('Location: ../login.php?r=' . rawurlencode('请重新登录'));
    exit;
}

if (!class_exists(\Hxxy\Auth\PlayerBootstrap::class)) {
    $__boot = __DIR__;
    while ($__boot && !is_file($__boot . '/src/autoload.php')) {
        $__parent = dirname($__boot);
        if ($__parent === $__boot) { $__boot = ''; break; }
        $__boot = $__parent;
    }
    if ($__boot !== '' && is_file($__boot . '/src/autoload.php')) {
        require_once $__boot . '/src/autoload.php';
    }
    unset($__boot, $__parent);
}
\Hxxy\Auth\PlayerBootstrap::kai()->ensure((int)$wjid);
$dir = __DIR__ . "/../ache/" . $wjid;
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$y = date('Y'); $m = date('m'); $d = date('d');
$h = date('H'); $i = date('i'); $s = date('s');
$userIni = $dir . "/user.ini";

// 登录超时窗口与 xy.php 一致（1200 秒）：未超时则复用原 sid，避免重复点进入生成新码导致特征码不匹配
$sid = "";
$reuse = false;
if (DbIniStore::fileExists($userIni)) {
    include_once(__DIR__ . "/../class/iniclass.php");
    $iniFile = new iniFile($userIni);
    $old = $iniFile->getCategory('验证信息');
    $oldSid = isset($old['玩家游戏码']) ? $old['玩家游戏码'] : '';
    $b1 = isset($old['年']) ? (int)$old['年'] : 0;
    $b2 = isset($old['月']) ? (int)$old['月'] : 0;
    $b3 = isset($old['日']) ? (int)$old['日'] : 0;
    $b4 = isset($old['时']) ? (int)$old['时'] : 0;
    $b5 = isset($old['分']) ? (int)$old['分'] : 0;
    $b6 = isset($old['秒']) ? (int)$old['秒'] : 0;
    $now = ((int)$y)*60*60*24*365+((int)$m)*60*60*24*30+((int)$d)*60*60*24+((int)$h)*60*60+((int)$i)*60+((int)$s);
    $then = $b1*60*60*24*365+$b2*60*60*24*30+$b3*60*60*24+$b4*60*60+$b5*60+$b6;
    if ($oldSid !== '' && ($now - $then) <= 1200) {
        $sid = $oldSid;
        $reuse = true;
    }
}

if ($sid === '') {
    $sid = "AUTO_SID_" . rand(10000, 99999);
}

if (DbIniStore::fileExists($userIni)) {
    include_once(__DIR__ . "/../class/iniclass.php");
    if (!isset($iniFile)) $iniFile = new iniFile($userIni);
    $iniFile->updItem('验证信息', array(
        'uid'        => $wjid,
        '玩家id'     => $wjid,
        '玩家验证'   => $wjid,
        '玩家游戏码' => $sid,
        '年' => $y, '月' => $m, '日' => $d,
        '时' => $h, '分' => $i, '秒' => $s,
    ));
} else {
    $initData = "[验证信息]\r\n";
    $initData .= "uid = " . $wjid . "\r\n";
    $initData .= "玩家id = " . $wjid . "\r\n";
    $initData .= "玩家验证 = " . $wjid . "\r\n";
    $initData .= "玩家游戏码 = " . $sid . "\r\n";
    $initData .= "年 = " . $y . "\r\n月 = " . $m . "\r\n日 = " . $d . "\r\n";
    $initData .= "时 = " . $h . "\r\n分 = " . $i . "\r\n秒 = " . $s . "\r\n";
    $initData .= "cmid值 = 1\r\nxcmid值 = 1\r\ndcmid值 = 1\r\n";
    $initData .= "[最后页面id]\r\n页面id = 1\r\n";
    $initData .= "[地图坐标]\r\nx = 0\r\ny = 0\r\n";
    DbIniStore::filePutContents($userIni, $initData);
}

$__gtAuto = GuardToken::clearOnLogin($wjid, $sid);
$__gtVipMsg = GuardToken::deliverVipGift($wjid);

// 会话已建好，直接进入游戏，不再停留在【开启西游之旅】页
$enter = "xy.php?uid=" . rawurlencode($wjid) . "&cmd=1&sid=" . rawurlencode($sid);
if (!headers_sent()) {
    header("Location: " . $enter);
    exit;
}
echo '<!DOCTYPE html><html><head><meta charset="utf-8"/>';
echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($enter, ENT_QUOTES, "UTF-8") . '"/>';
echo '</head><body></body></html>';
exit;
?>
