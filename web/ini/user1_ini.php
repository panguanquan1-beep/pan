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








$inina="user.ini";
$path='../ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){
}else{
	
		//ini文件名字
$inina="user.ini";
//判断文件夹是否存在
//路径
$path='../ache/'.$wjid;
$dir = iconv("UTF-8", "GBK", "$path");
        if (!DbIniStore::fileExists($dir)){
            mkdir ($dir,0777,true);
        } else {
        }


	
$wjini=$uid+10000000;
DbIniStore::filePutContents($file,"[小轩家园玩家信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);

$iniFile->addItem('验证信息',['初始' => 123]); 


$iniFile->addCategory('验证信息', ['玩家id' => $wjini, '玩家验证' => $pass,'玩家昵称' => $name]);

}
$iniFile = new iniFile($file);



?>