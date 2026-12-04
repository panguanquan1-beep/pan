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
$inina="sjyz.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file))
{
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);





}
else
{
 

$inina="sjyz.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[刷新时间]");


# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
# 添加一个分类并直接添加子项
$iniFile->addItem('时间验证',['初始' => 123]);
$__sjyzTime = (isset($time) && is_numeric($time)) ? $time : 0;
$iniFile->addItem('毫秒时间',['时间' => $__sjyzTime]);




}


$iniFile = new iniFile($file);



?>