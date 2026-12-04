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


$file="";
//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="all_user.ini";
$path='ache/'.$wjid;

$file = $path."/".$inina;	

if(DbIniStore::fileExists($file))
{


}
else
{
   //连接数据库提取数据写入ini 
   
include("./sql/mysql.php");//调用数据库连接 
   
$q2="all_user";
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select * from $q2 where wjid=$wjid and fl=1",$conn);
$info1=@mysql_fetch_array($sql1);
if (!is_array($info1)) {
$info1=array('wjname'=>'','wjid'=>'','wjtime'=>'','utime'=>'','yj'=>'');
}
$uname=$info1[wjname];
$wjuserid=$info1[wjid];
$wjtime=$info1[wjtime];
$time=$info1[utime];
$yj=$info1[yj];
 
 
$inina="all_user.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[信息]");


# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
//数据库数据导入ini文件
# 添加一个分类并直接添加子项
$iniFile->addItem('禁言信息',['初始' => 123]);
if($wjuserid!=""){
$iniFile->addCategory('禁言信息', ['玩家名字' => $uname, '禁言时间' => $wjtime,'解除变量' => $time,'永久' => $yj]);
//数据库数据导入ini文件
} else{

}



$q2="all_user";
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select * from $q2 where wjid=$wjid and fl=2",$conn);
$info1=@mysql_fetch_array($sql1);
if (!is_array($info1)) {
$info1=array('wjname'=>'','wjid'=>'','wjtime'=>'','utime'=>'','yj'=>'');
}
$uname=$info1[wjname];
$wjuserid=$info1[wjid];
$wjtime=$info1[wjtime];
$time=$info1[utime];
$yj=$info1[yj];


$iniFile->addItem('封号信息',['初始' => 123]);
if($wjuserid!=""){
$iniFile->addCategory('封号信息', ['玩家名字' => $uname, '封号时间' => $wjtime,'解除变量' => $time,'永久' => $yj]);
//数据库数据导入ini文件
} else{

}











}


$iniFile = new iniFile($file);




?>