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

/* 旧官宅 INI 兼容层：官宅数据以新数据库为准，不再从 all_gzhoures 生成。 */
$path='acher/gz'; if (!is_dir($path)) @mkdir($path,0777,true);
$file=$path.'/gz.ini'; if (!DbIniStore::fileExists($file)) DbIniStore::filePutContents($file,"[官宅信息]\r\n",LOCK_EX);
$iniFile=new iniFile($file);
foreach(array('官宅id','官宅持有人id','官宅持有人名字','官宅名字','官宅分类','官宅改名') as $key) $iniFile->addItem($key,array('初始'=>123));
?>
