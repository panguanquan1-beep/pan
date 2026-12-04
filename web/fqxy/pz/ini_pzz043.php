<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}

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


//调用zt.ini是否存在
include("./ini/zt_ini.php");
$lvll=($iniFile->getItem('玩家信息','等级'));


if($lvll<$lvl){
$q2="all_zt";	
//升级加背包容量
$bbrlb=($iniFile->getItem('玩家信息','背包容量'));

$lvl2=$lvl-$lvll;

$bbrlb=$lvl2*50+$bbrlb;

include("./sql/mysql.php");//调用数据库连接 
$strsql = "update $q2 set dj=$lvl,bbrl=$bbrlb where wjid=$wjid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
$iniFile->updItem('玩家信息', ['等级' => $lvl]);
$iniFile->updItem('玩家信息', ['经验' => $jy3]);
$iniFile->updItem('玩家信息', ['背包容量' => $bbrlb]);
$npcc1=$npcc;
//升级更新属性
//路径
$inina="ztt.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  
include("wj/ztt.php");
include("./ini/zt_ini.php");
$iniFile->updItem('玩家信息', ['红' => $wjxx1[血],'蓝' => $wjxx1[蓝]]);
echo "<font color=red>恭喜你！升级了（目前等级：".$lvl."级）</font><br>";
$npcc=$npcc1;
} else{
echo "<font color=black>对不起！！您使用的【升级卡】目前等级已超过限制（已做回收处理）</font>"."<br>";

	
} 


?>
