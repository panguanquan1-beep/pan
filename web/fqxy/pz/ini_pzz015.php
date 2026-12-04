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

include("./pz/ini_pzz013.php");
include("./ini/sw_ini.php");
$yl=($iniFile->getItem('声望值',$swmz));
$yll=$yl-$kcyl01;
$q2="sw".$wjid; //数据库位置 
$strsql = "update $q2 set swzz=$yll where swid=$wpid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);

//缓存修改
$iniFile->updItem('声望值', [$swmz => $yll]);
?>
