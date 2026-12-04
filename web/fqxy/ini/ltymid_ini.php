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
$inina="ltymid.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file))
{


}
else
{
 
$inina="ltymid.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");
$iniFile = new iniFile($file);
$iniFile->addItem('页面id',['公共页面' => 1]); 
$iniFile->addItem('页面id',['组队页面' => 123]); 
$iniFile->addItem('页面id',['国家页面' => 123]); 
$iniFile->addItem('页面id',['私聊页面' => 123]); 
$iniFile->addItem('页面id',['国家成员页面' => 123]); 
$iniFile->addItem('页面id',['任命国家成员页面' => 123]); 
$iniFile->addItem('页面id',['附近玩家页面' => 123]); 



/*
$inina="ltymid.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");
$iniFile = new iniFile($file);
$iniFile->addItem('公共页面',['初始' => 1]); 
$iniFile->addItem('组队页面',['初始' => 1]); 
$iniFile->addItem('国家页面',['初始' => 1]); 
$iniFile->addItem('私聊页面',['初始' => 1]); 


*/





}
$iniFile = new iniFile($file);





?>