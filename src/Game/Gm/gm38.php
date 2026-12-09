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



echo "<font color=red>【补给背包数据】</font>"."<br>";


include("./Sql/mysql.php");//调用数据库连接
$q2="all_zt";
$sqlPlayers=PlayerSqlCompat::query("select wjid,dj,bbrl from $q2 where wjid>=10000 order by wjid", $conn);
while ($info1=@mysql_fetch_array($sqlPlayers)) {
$wjid=(int)$info1['wjid'];
if ($wjid < 10000) {
continue;
}
$bbrlb="";
$dj=$info1[dj];
$bbrl=$info1[bbrl];

$bbrlb=$dj*50+$bbrl;
$strsql = "update $q2 set bbrl=$bbrlb where wjid=$wjid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
//调用zt.ini是否存在
include("./State/zt_ini.php");

$iniFile->updItem('玩家信息', ['背包容量' => $bbrlb]);

}

echo "<font color=red>恭喜所有玩家背包补给完毕</font>"."<br>";











?>





