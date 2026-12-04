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


//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="xtsz.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


}else{
 
$inina="xtsz.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");
$iniFile = new iniFile($file);
$iniFile->addItem('显示设置',['图片显示' => 1]); 
$iniFile->addItem('显示设置',['公共信息' => 1]); 
$iniFile->addItem('显示设置',['国家信息' => 1]); 
$iniFile->addItem('显示设置',['私聊信息' => 1]); 
$iniFile->addItem('显示设置',['场景公告' => 1]); 
$iniFile->addItem('显示设置',['战斗公告' => 1]); 
$iniFile->addItem('显示设置',['页面聊天' => 1]); 
$iniFile->addItem('显示设置',['保留发送' => 1]); 
$iniFile->addItem('显示设置',['信息条数' => 3]); 
}
$iniFile = new iniFile($file);



?>