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
$inina="zxrw.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){

} else{
	

   //连接数据库提取数据写入ini 
   
$inina="zxrw.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家任务]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('任务id',['初始' => 123]); 
$iniFile->addItem('任务变量',['初始' => 123]); 
$iniFile->addItem('已杀怪',['初始' => 123]);
$iniFile->addItem('要杀怪',['初始' => 123]); 
 $iniFile->addItem('任务分类',['初始' => 123]); 
 $iniFile->addItem('任务名字',['初始' => 123]); 
include("./sql/mysql.php");//调用数据库连接 
   
   
   


$q2="yxrw".$wjid;


PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
$m=0;
 while(!!$row=mysql_fetch_array($result)){
if($row[rwfl]==1||$row[rwfl]==2||$row[rwfl]==4||$row[rwfl]==5){
$rwstr=$row[rwid]."_".$row[rwfl];
$iniFile->addCategory('任务id', [$rwstr=>$row[rwid]]);
$iniFile->addCategory('任务变量', [$rwstr=> $row[rwbl]]);
$iniFile->addCategory('已杀怪', [$rwstr=> $row[yisg]]);
$iniFile->addCategory('要杀怪', [$rwstr=> $row[ysg]]);
$iniFile->addCategory('任务分类', [$rwstr=>$row[rwfl]]);
$iniFile->addCategory('任务名字', [$rwstr=> $row[rwmz]]);   



}
}








}






$iniFile = new iniFile($file);











?>