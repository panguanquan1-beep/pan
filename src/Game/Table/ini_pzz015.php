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

include("./Table/ini_pzz013.php");
include("./State/sw_ini.php");
$yl=($iniFile->getItem('声望值',$swmz));
$yll=$yl-$kcyl01;
$q2="sw".$wjid; //数据库位置 
$strsql = "update $q2 set swzz=$yll where swid=$wpid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);

//缓存修改
$iniFile->updItem('声望值', [$swmz => $yll]);

// 声望页以 xy_player_sw 为准。只改缓存的话，下次打开会把扣掉的声望加回来。
if (!class_exists('ItemDb', false)) {
    class_exists('ItemDb');
}
if (class_exists('ItemDb', false) && isset($wjid) && isset($wpid)) {
    $__swDb = ItemDb::conn();
    if ($__swDb) {
        $__swPid = (int)$wjid;
        $__swId = (int)$wpid;
        $__swLeft = (int)$yll;
        $__swSt = $__swDb->prepare('UPDATE xy_player_sw SET swzz=? WHERE swid=? AND wjid=?');
        if ($__swSt) {
            $__swSt->bind_param('iii', $__swLeft, $__swId, $__swPid);
            $__swSt->execute();
            $__swSt->close();
        }
    }
}
?>
