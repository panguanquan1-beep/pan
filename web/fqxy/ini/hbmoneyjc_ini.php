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
$inina="hbmoneyjc.ini";
$path='acher/hdjc';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


} else{



	
   //连接数据库提取数据写入ini 
$inina="hbmoneyjc.ini";
$path='acher/hdjc';
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[奖池信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('财神币总和',['初始' => 0]); 
$iniFile->addItem('财神币总和',['初始1' => 0]); 
include("./sql/mysql.php");//调用数据库连接 
$q2="all_hbmoneyjc";
$sql1=PlayerSqlCompat::query("select * from $q2 where id=1",$conn);
$info1=@mysql_fetch_array($sql1);
$mwjmoney=$info1[money];

 if($mwjmoney!==""){	
$q2="all_hbmoneyjc";	
$sql = "insert into $q2 (id,money)  values('1','0')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
$iniFile->addCategory('财神币总和', ['初始'=>'0']);
} else{
$iniFile->addCategory('财神币总和', ['初始'=>$mwjmoney]);
}
$q2="all_hbmoneyjc";
$sql1=PlayerSqlCompat::query("select * from $q2 where id=2",$conn);
$info1=@mysql_fetch_array($sql1);
$mwjmoney=$info1[money];

 if($mwjmoney!==""){	
$q2="all_hbmoneyjc";	
$sql = "insert into $q2 (id,money)  values('2','0')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
$iniFile->addCategory('财神币总和', ['初始1'=>'0']);
} else{
$iniFile->addCategory('财神币总和', ['初始1'=>$mwjmoney]);
}
  
 
}
$iniFile = new iniFile($file);











?>