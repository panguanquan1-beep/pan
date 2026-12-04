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
$inina="mypm.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


} else{
   //连接数据库提取数据写入ini 
   
$inina="mypm.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家背包]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('排序',['初始' => 123]); 
$iniFile->addItem('拍卖时间',['初始' => 123]); 
$iniFile->addItem('拍卖物品id',['初始' => 1]); 
$iniFile->addItem('拍卖数量',['初始' => 123]);
$iniFile->addItem('拍卖名字',['初始' => 123]); 
$iniFile->addItem('拍卖价格',['初始' => 123]); 
$iniFile->addItem('拍卖时间搓',['初始' => 123]); 














include("./sql/mysql.php");//调用数据库连接 
   
   
   


$q2="all_pm";


PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');





 while(!!$row=mysql_fetch_array($result)){


if($row[pmwpsl]>0&&$row[wjid]==$wjid){  



$iniFile->addCategory('排序', [$row[id]=> $row[id]]); 
$iniFile->addCategory('拍卖时间', [$row[id]=> $row[pmtime]]);  
$iniFile->addCategory('拍卖物品id', [$row[id]=> $row[pmwpid]]);  
$iniFile->addCategory('拍卖数量', [$row[id]=> $row[pmwpsl]]);  
$iniFile->addCategory('拍卖名字', [$row[id]=> $row[pmwpmz]]);  
$iniFile->addCategory('拍卖价格', [$row[id]=> $row[pmwpjg]]);  
$iniFile->addCategory('拍卖时间搓', [$row[id]=> $row[pmsjc]]);  
}

   







}



}


$iniFile = new iniFile($file);





?>