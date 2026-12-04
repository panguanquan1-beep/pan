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



echo "<font color=black>得到了".$wwpmz."x".$wwpsl."</font><br>";
$wjwp=($iniFile->getItem($wpzzz,$wwpid));

if($wjwp >=1){
$xwpsl=$wjwp+$wwpsl;
include("./sql/mysql.php");//调用数据库连接 
$strsql = "update $q2 set wpsl=$xwpsl where wpid=$wwpid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
//数据库修改
//缓存修改
$iniFile->updItem($wpzzz, [$wwpid => $xwpsl]);
//缓存修改
} else{
	include("./sql/mysql.php");//调用数据库连接 
	//新增数据
	//获取最大值	
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxid=0;
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}

$sql = "insert into $q2 (id,wpid,wpsl,wpfl)  values($maxidd,$wwpid,$wwpsl,$wwpfl)";
 if (!PlayerSqlCompat::query($sql,$conn))
 {
   die('Error: ' . mysql_error());
 }
	//新增数据
//更新缓存数据
DbIniStore::unlinkPath($ininame); //删除文件  
//更新缓存数据

}


?>
