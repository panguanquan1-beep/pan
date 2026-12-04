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
$q2="all_zt";
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select wjid,username from $q2 where lh=$lh",$conn);
$info1=@mysql_fetch_array($sql1);	
$lhid=$info1[wjid];
$lhname=$info1[username];
if($lhid>=10000000){
echo "<font color=red>对不起！此靓号ID[".$lh."]已被".$lhname."占用，无法使用</font>"."<br>";		
$wpsy=1;//使用失败
} else{
$q2="all_zt";	
$strsql = "update $q2 set lh=$lh where wjid=$wjid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
include("./ini/zt_ini.php");
$iniFile->updItem('玩家信息', ['靓号' => $lh]);
echo "<font color=red>恭喜你！获得的全区唯一靓号ID[".$lh."]</font>"."<br>";		


$wpsy=2;//使用成功		
} 

?>
