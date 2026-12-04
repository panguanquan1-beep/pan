<?php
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


