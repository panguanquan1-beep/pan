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
$inina="gz01.ini";
$path='acher/guoz';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file))
{


}
else
{
   //连接数据库提取数据写入ini 

$inina="gz01.ini";
$path='acher/guoz';
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[国战信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('id',['初始' => 0]); 
$iniFile->addItem('国家名字',['初始' => 0]); 
$iniFile->addItem('国家id',['初始' => 0]); 
$iniFile->addItem('君主名字',['初始' => 0]); 
$iniFile->addItem('君主id',['初始' => 0]); 
$iniFile->addItem('夺仗人',['初始' => 0]); 
$iniFile->addItem('夺仗人id',['初始' => 0]); 

include("./sql/mysql.php");//调用数据库连接 
$q2="gz01";
PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
 while(!!$row=mysql_fetch_array($result)){
$iniFile->addCategory('id', [$row[zcid]=>$row[zlgj]]);	 
$iniFile->addCategory('国家名字', [$row[zcid]=>$row[zlgj]]);
$iniFile->addCategory('国家id', [$row[zcid]=>$row[zlgjid]]);
$iniFile->addCategory('君主名字', [$row[zcid]=>$row[gjjz]]);
$iniFile->addCategory('君主id', [$row[zcid]=>$row[gjjzid]]);
$iniFile->addCategory('夺仗人', [$row[zcid]=>$row[czz]]);
$iniFile->addCategory('夺仗人id', [$row[zcid]=>$row[czzid]]);

}





}

$iniFile = new iniFile($file);


?>