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



$zbid=$cwid3;
include("./ini/cwzbb_ini.php");
$zbid=$zbid1;


$xj=($iniFile->getItem('装备星级',$zbid));
$xj=$xj+1;
$q2="cwzbb".$wjid; //数据库位置 
$strsql = "update $q2 set zbxj=$xj where cwid='$cwid3' and id=$npccid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);



//$npcc=$zbsjid;
//include("./wp/zbxx.php");//装备信息

//echo "<font color=red>得到了".$wp1."</font>"."<br>"; 
//更新缓存数据
$inina="cwzbb_".$cwid3.".ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
//更新缓存数据
//更新缓存数据
$inina="cwztt_".$cwid3.".ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
//更新缓存数据


?>
