<?php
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
return;





	
$file01="./mb/bhxt0x99999.php";
if(DbIniStore::fileExists($file01)){


}else{
	
$nowtime=date('Y-m-d');
$zlmb='$mb';
DbIniStore::filePutContents($file01,"<?
$zlmb='".$nowtime."';
?>");			
}











?>


