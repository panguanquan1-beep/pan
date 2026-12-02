<?php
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

error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 0);
header("Content-type: text/html; charset=utf-8");
date_default_timezone_set("PRC");

include("aqbf.php");

$wjid = isset($_GET['wjid']) ? $_GET['wjid'] : "";
$password = isset($_GET['pass']) ? $_GET['pass'] : "";
$qy = isset($_GET['qy']) ? $_GET['qy'] : "1";

if ($wjid != "" && $password != "" && $qy != "") {
    $__uf = '../ache/' . (int)$wjid . '/user.ini';
    $__u = DbIniStore::isFile($__uf) ? DbIniStore::parseIniFile($__uf, true, INI_SCANNER_RAW) : array();
    if (!isset($__u['验证信息']['玩家验证']) || (string)$__u['验证信息']['玩家验证'] === ''
        || !hash_equals((string)$__u['验证信息']['玩家验证'], (string)$password)) {
        header("Location: login.php?r=" . rawurlencode('请重新登录'));
        exit;
    }
    include("./sql/xxjyCurl.php");
} else {
    header("Location: login.php");
    exit;
}
?>
