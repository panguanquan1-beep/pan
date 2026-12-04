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




$q2="qt".$wjid;
$sql1=PlayerSqlCompat::query("select * from $q2 where wpid=$bsid",$conn);
$info1=@mysql_fetch_array($sql1);
$ckwpid=$info1[wpid];
$ckwpsl=$info1[wpsl];

if($ckwpid==""){


$q2="qt".$wjid;
$sql = "insert into $q2 (wpid,wpsl)  values('$bsid','$bssl')";

 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }

//更新缓存数据
$inina="qt.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件 
//更新缓存数据



} else{
$q2="qt".$wjid;	
$ckwpsl=$ckwpsl+$bssl;
$strsql = "update $q2 set wpsl=$ckwpsl where wpid=$bsid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);


include("./ini/qt_ini.php");
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('其他数量', [$bsid => $ckwpsl]);

} 













?>
