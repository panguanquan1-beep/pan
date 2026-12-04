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




include("./sql/mysql.php");//调用数据库连接 
$q2="yxrw".$wjid;
PlayerSqlCompat::query("set names utf8");
$strsql = "update $q2 set rwbl=$rwjc1,yisg=$rwjc2,ysg=$rwjc3,rwmz='$rwjc4' where rwid=$rw1 and rwfl=$rw5";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);




include("./ini/zxrw_ini.php");
$rwcurl=$rw1."_".$rw5;

$iniFile->updItem('任务变量', [$rwcurl => $rwjc1]);
$iniFile->updItem('已杀怪', [$rwcurl => $rwjc2]);
$iniFile->updItem('要杀怪', [$rwcurl => $rwjc3]);
$iniFile->updItem('任务名字', [$rwcurl => $rwjc4]);


?>
