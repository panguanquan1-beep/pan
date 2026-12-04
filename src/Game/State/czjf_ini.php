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
$inina="czjf.ini";
$path='acher/all_boss';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){


}else{
 
$inina="czjf.ini";
$path='acher/all_boss';
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");
$iniFile = new iniFile($file);
$iniFile->addItem('充值积分',['初始' => '0']); 
$iniFile->addItem('召唤',['初始' => '0']); 
$iniFile->addItem('召唤1',['初始' => '0']); 
//初始
}
$iniFile = new iniFile($file);



?>