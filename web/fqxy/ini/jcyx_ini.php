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
$inina="jcyx.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){

} else{
	

   //连接数据库提取数据写入ini 
   
$inina="jcyx.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[系统]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('竞猜答案',['初始' => 123]); 
$iniFile->addItem('竞猜答案1',['初始' => 123]); 
$iniFile->addItem('竞猜答案2',['初始' => 123]); 
$iniFile->addItem('竞猜次数',['初始' => 30]); 
$iniFile->addItem('竞猜关卡',['初始' => 1]); 
$iniFile->addItem('竞猜购买',['初始' => 1]); 
}






$iniFile = new iniFile($file);











?>