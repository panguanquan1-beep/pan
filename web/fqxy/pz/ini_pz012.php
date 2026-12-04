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
class_exists('PetSystem');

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

$zbid=$cwidd;
$ztcwid=$cwidd;
$arr = explode("_",$ztcwid);
$ztcwiid=$arr[1];

include("./wj/cwztt.php");
$jy=$jy*3;

include("./ini/cw_ini.php");
$ret = PetSystem::addExp($wjid, $ztcwid, $iniFile, $jy, false);

//数字转汉字
$yl=$jy;
include("./pz/ylts.php");
echo "<font color=black>宠物获得：".$ylxx."经验</font><br>";
if (!empty($ret['cap'])) {
    echo "<font color=red>".PetSystem::capHitMessage($wjid)."</font><br>";
}
if (!empty($ret['levels'])) {
    echo "<font color=red>升级了（目前宠物等级：".$ret['level']."级）</font><br>";
}

?>
