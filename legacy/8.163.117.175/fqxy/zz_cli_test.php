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

// 仅 CLI 测试用（不经过会话，不影响在线登录）
if (php_sapi_name() !== 'cli') exit;
chdir(__DIR__);
include_once("./class/iniclass.php");
include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");
$wjid = isset($argv[3]) ? $argv[3] : '10000001';
$cmdd = (int)$argv[1];
$npcc = isset($argv[2]) ? $argv[2] : 0;
if (isset($argv[4])) parse_str($argv[4], $_POST);
if (DbIniStore::isFile("ache/$wjid/user.ini")) $iniFile = new iniFile("ache/$wjid/user.ini");
$cmid = 0; $cdid = array(); $clj = array(); $npc = array();
include("./core/router.php");
echo "\n--LINKS--\n"; foreach ($clj as $i => $c) echo "#".($i)."=".$c.":".(isset($npc[$i])?$npc[$i]:'')." ";
