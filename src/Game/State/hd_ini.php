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
$inina="hd.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){

} else{


   //连接数据库提取数据写入ini 
   
include("./Sql/mysql.php");//调用数据库连接 

//创建文件
DbIniStore::filePutContents($file,"[活动数据]");


# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('活动id',['初始' => 123]);
$iniFile->addItem('活动时间',['初始' => 123]);
$iniFile->addItem('活动次数',['初始' => 123]);
include("./Sql/mysql.php");//调用数据库连接 
$q2="hd".$wjid;
PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
 while(!!$row=mysql_fetch_array($result)){

$iniFile->addCategory('活动id', [$row[hdid]=>$row[hdid]]);
$iniFile->addCategory('活动时间', [$row[hdid]=>$row[hdtime]]);
$iniFile->addCategory('活动次数', [$row[hdid]=>$row[hdcs]]);

}


}






$iniFile = new iniFile($file);






?>