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
$inina="dyxx.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


}else{
   //连接数据库提取数据写入ini 
$inina="dyxx.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家限制]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('序列',['初始' => 123]); 
$iniFile->addItem('物品id',['初始' => 1]); 
$iniFile->addItem('物品使用次数',['初始' => 123]); 
   
include("./Sql/mysql.php");//调用数据库连接 
   
$q2="dyxx".$wjid;
PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str);
//把有值的数据存入一个数组
$m=0;
if ($result) {




 while(!!$row=mysql_fetch_array($result)){

$m=$m+1;
//$npcc=$row[wpid];
$iniFile->addCategory('序列', [$row[wpid]=>$m ]);
$iniFile->addCategory('物品id', [$m=> $row[wpid]]);
$iniFile->addCategory('物品使用次数', [$row[wpid]=> $row[sycs]]);  






   







}


}

}
$iniFile = new iniFile($file);





?>