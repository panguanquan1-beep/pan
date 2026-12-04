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


$inina="wjdt.ini";
$path='../acher';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){
}else{
DbIniStore::filePutContents($file,"[玩家动态]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('玩家排序',['初始' => '排序']); 
$iniFile->addItem('玩家idd',['初始' => 123]); 
$iniFile->addItem('玩家发言',['初始' => 123]); 
$iniFile->addItem('年',['初始' => 123]); 
$iniFile->addItem('月',['初始' => 123]); 
$iniFile->addItem('日',['初始' => 123]); 
$iniFile->addItem('时',['初始' => 123]); 
$iniFile->addItem('分',['初始' => 123]); 
$iniFile->addItem('秒',['初始' => 123]); 


}
$iniFile = new iniFile($file);





?>