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




//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="gsrl.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


}else{
   //连接数据库提取数据写入ini 

include("./sql/mysql.php");//调用数据库连接 
 //书卷材料商城丹药任务农场宝箱重量  
$q2="gswp".$wjid;
$str="select wpid,wpsl from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');

$hm=0;
while(!!$row=mysql_fetch_array($result)){

if ($row[wpsl]>0){
$wpidd[]=$row[wpid];
$wpsll[]=$row[wpsl];
$hm=$hm+1;
}

}


if ($hm>0){
$i=-1;	

$bwp=0;
for($b=0;$b<$hm;$b++){
$i=$i+1;

$npcc=$wpidd[$i];
//调用物品信息
include("./wp/wpxx.php");

$bwp=$wpsll[$i]*$wpzl+$bwp;


}

} else{

$bwp=0;
}
  //书卷材料商城丹药任务农场宝箱重量  
 
 
 
 /*
  //宝石重量 
 
 $q2="gsqt".$wjid;
$str="select wpid,wpsl from $q2";
$result=mysql_query($str) or die('SQL语句有误');

$hm=0;
while(!!$row=mysql_fetch_array($result)){

if ($row[wpsl]>0){
$wpidd1[]=$row[wpid];
$wpsll1[]=$row[wpsl];
$hm=$hm+1;
}

}


if ($hm>0){
$i=-1;	

$bwp1=0;
for($b=0;$b<$hm;$b++){
$i=$i+1;

$bsid=$wpidd[$i];
//调用物品信息
include("./wp/zbbs.php");

$bwp1=$wpsll1[$i]*$bszl+$bwp1;


}

} else{

$bwp1=0;
}
 
 
   //宝石重量 
 
 
  //装备重量 
$q2="gszb".$wjid;
$str="select zbid from $q2";
$result=mysql_query($str) or die('SQL语句有误');

$hm=0;
while(!!$row=mysql_fetch_array($result)){


$wpidd[]=$row[zbid];
$hm=$hm+1;


}


if ($hm>0){
$i=-1;	

$bwp2=0;
for($b=0;$b<$hm;$b++){
$i=$i+1;

$npcc=$wpidd[$i];
//调用物品信息
include("./wp/zbxx.php");

$bwp2=$wp25+$bwp2;


}

} else{

$bwp2=0;
}
  */
 // $bwp3=$bwp+$bwp1+$bwp2;
  
  $bwp3=$bwp;
  //装备重量 
$inina="gsrl.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");


# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
//数据库数据导入ini文件
# 添加一个分类并直接添加子项
$iniFile->addItem('挂售容量',['初始' => 123]);
$iniFile->addItem('挂售已用容量',['容量' => $bwp3]);
//数据库数据导入ini文件



}


$iniFile = new iniFile($file);

















?>