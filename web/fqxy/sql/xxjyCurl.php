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

ini_set("error_reporting","E_ALL & ~E_NOTICE");
date_default_timezone_set("PRC");

include("mysql.php");

$real_uid = $wjid;
if ($wjid >= 10000000) {
    $real_uid = $wjid - 10000000;
}

$sql = PlayerSqlCompat::query("select uid, password from o_user_list where uid='$real_uid'", $conn);
$user = mysql_fetch_array($sql);

if(!$user) {
    header('Location: ../login.php?r=' . rawurlencode('请重新登录'));
    exit;
}
$password = $user['password'];

// 直接执行进入逻辑，不再 curl 本机。
// KSWEB 等环境 PHP 进程很少，自己请求自己会卡住或空返回，第一次点进入游戏就会失败。
if (!defined('YXCURL_INCLUDED')) {
    define('YXCURL_INCLUDED', true);
}
require __DIR__ . '/yxCurl.php';
?>
