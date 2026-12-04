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



	
	

include("./sql/mysql.php");//调用数据库连接 
//清空报名表
$q2="gz02";
$strsql = "truncate table $q2";
$result = PlayerSqlCompat::query($strsql);
//更新缓存数据
$inina="gz02.ini";
$path='acher/guoz';
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
//更新缓存数据
if($xtbl1==""){
//新增数据
$q2="xtbl";
$sql = "insert into $q2 (id,bl1,bl2)  values('1','$m','$d')";
if (!PlayerSqlCompat::query($sql,$conn)){
die('Error: ' . mysql_error());
}

//更新缓存数据
$inina="xtbl.ini";
$path='acher/guoz';
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
//更新缓存数据
} else{
//修改数据
$q2="xtbl";
$strsql = "update $q2 set bl1=$m,bl2=$d where id=1";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
include("./ini/xtbl_ini.php");
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('国战判断时间', ['月' => $m]);
$iniFile->updItem('国战判断时间', ['日' => $d]);
}	

	

	
	
	
	
	
	
	
	










?>


