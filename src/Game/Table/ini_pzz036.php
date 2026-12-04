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
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}



include("./State/hd_ini.php");
$hdcs=($iniFile->getItem('活动次数',$gzcardid));
if($hdcs ==""){
include("./Sql/mysql.php");//调用数据库连接 

$nowtime=date("Y-m-d",strtotime("-1 day"));
$q2="hd".$wjid;
PlayerSqlCompat::query("set names utf8");
$sql = "insert into $q2 (hdid,hdtime,hdcs)  values('$gzcardid','$nowtime','30')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
//路径
$inina="hd.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
} else{

$hdcs=$hdcs+30;
include("./Sql/mysql.php");//调用数据库连接 
$q2="hd".$wjid;
$strsql = "update $q2 set hdcs='$hdcs' where hdid=$gzcardid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
include("./State/hd_ini.php");
$iniFile->updItem('活动次数', [$gzcardid => $hdcs]);	
} 


?>
