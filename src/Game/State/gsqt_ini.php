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


//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="gsqt.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


} else{
   //连接数据库提取数据写入ini 
   
$inina="gsqt.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家背包]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('序列',['初始' => 123]); 
$iniFile->addItem('其他id',['初始' => 1]); 
$iniFile->addItem('其他数量',['初始' => 123]);
$iniFile->addItem('其他名字',['初始' => 123]); 
$iniFile->addItem('其他价格',['初始' => 123]); 


include("./Sql/mysql.php");//调用数据库连接 
   
   
 

$q2="gsqt".$wjid;


PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
$m=0;




 while(!!$row=mysql_fetch_array($result)){

if($row[wpsl]>0){  
$m=$m+1;
$bsid=$row[wpid];
$npcc1=$row[id];
$zbidd=$bsid."_".$npcc1;
$iniFile->addCategory('序列', [$zbidd=>$m ]);
$iniFile->addCategory('其他id', [$zbidd=> $zbidd]);
$iniFile->addCategory('其他数量', [$zbidd=> $row[wpsl]]);
$iniFile->addCategory('其他价格', [$zbidd=> $row[gsjg]]);
//调用物品信息
include("./Item/zbbs.php");
$wpmz=$bsmz;
$iniFile->addCategory('其他名字', [$zbidd=> $wpmz]);  
   
   }
   
   
   
   

   







}



}
$iniFile = new iniFile($file);




?>