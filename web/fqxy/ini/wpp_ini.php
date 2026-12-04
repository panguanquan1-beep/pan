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
$inina="wpp.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


} else{
   //连接数据库提取数据写入ini 
$inina="wpp.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家限制]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('序列',['初始' => 123]); 
$iniFile->addItem('物品id',['初始' => 1]); 
$iniFile->addItem('物品使用次数',['初始' => 123]); 
$iniFile->addItem('物品时间年',['初始' => 123]);
$iniFile->addItem('物品时间月',['初始' => 123]);
$iniFile->addItem('物品时间日',['初始' => 123]);
$iniFile->addItem('物品时间时',['初始' => 123]);
$iniFile->addItem('物品时间分',['初始' => 123]);
$iniFile->addItem('物品时间秒',['初始' => 123]);

include("./sql/mysql.php");//调用数据库连接 
   
   
   


$q2="wpp".$wjid;


PlayerSqlCompat::query("set names utf8");
$str="select wpid,n,y,r,s,f,m,wpcs from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
$m=0;




 while(!!$row=mysql_fetch_array($result)){

$m=$m+1;
$npcc=$row[wpid];
$iniFile->addCategory('序列', [$row[wpid]=>$m ]);
$iniFile->addCategory('物品id', [$m=> $row[wpid]]);
$iniFile->addCategory('物品使用次数', [$row[wpid]=> $row[wpcs]]);  
$iniFile->addCategory('物品时间年', [$row[wpid]=> $row[n]]);  
$iniFile->addCategory('物品时间月', [$row[wpid]=> $row[y]]);  
$iniFile->addCategory('物品时间日', [$row[wpid]=> $row[r]]);  
$iniFile->addCategory('物品时间时', [$row[wpid]=> $row[s]]);  
$iniFile->addCategory('物品时间分', [$row[wpid]=> $row[f]]);  
$iniFile->addCategory('物品时间秒', [$row[wpid]=> $row[m]]);  





   







}



}


$iniFile = new iniFile($file);




?>