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
$inina="bpp".$bpid.".ini";
$path='acher/bp';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


}else{

$inina="bpp".$bpid.".ini";
$path='acher/bp';
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[国家]");

# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
//数据库数据导入ini文件
$iniFile->addItem('序列',['初始' => 123]); 
$iniFile->addItem('名字',['初始' => 123]);
$iniFile->addItem('名字id',['初始' => 123]); 
$iniFile->addItem('贡献',['初始' => 123]);
$iniFile->addItem('历史贡献',['初始' => 123]); 
$iniFile->addItem('国战死亡次数',['初始' => 123]);
$iniFile->addItem('国战积分',['初始' => 123]); 


include("./sql/mysql.php");//调用数据库连接 



$q2="bp".$bpid;

PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
$mm=0;

 while(!!$row=mysql_fetch_array($result)){
$mm=$mm+1;
$iniFile->addCategory('序列', [$row[userid]=>$mm]);
$iniFile->addCategory('名字', [$mm=> $row[usermz]]);
$iniFile->addCategory('名字id', [$mm=> $row[userid]]);
$iniFile->addCategory('贡献', [$mm=> $row[gx]]);
$iniFile->addCategory('历史贡献', [$mm=> $row[lsgx]]);
$iniFile->addCategory('国战死亡次数', [$mm=> $row[bpswcs]]);
$iniFile->addCategory('国战积分', [$mm=> $row[bpjf]]);
}







}


$iniFile = new iniFile($file);





?>