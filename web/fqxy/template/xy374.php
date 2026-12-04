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
if (!class_exists('PetEquipSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PetEquipSystem');
}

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

$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){
$arr2 = explode("_",$npcc);
$xw01=isset($arr2[0]) ? (int)$arr2[0] : 0;
$xw02=isset($arr2[1]) ? (int)$arr2[1] : 0;
$xw03=isset($arr2[2]) ? $arr2[2] : '';
$xw04=isset($arr2[3]) ? $arr2[3] : '';
$cwidx=$xw03."_".$xw04;

if($xw01>0 && $xw02>0 && $cwidx!="_"){
    $zbmz='装备';
    foreach(PetEquipSystem::equipped($wjid,$cwidx) as $e){
        if((int)$e['id']===$xw02){ $zbmz=$e['name'] ? $e['name'] : ('装备'.$e['zbid']); break; }
    }
    $ret=PetEquipSystem::unequip($wjid,$cwidx,$xw02);
    if($ret===true){
        include("./ini/cw_ini.php");
        $cwmz1=($iniFile->getItem('宠物原始名字',$cwidx));
        $cwmz2=($iniFile->getItem('宠物名字',$cwidx));
        if($cwmz2!=""){
            echo "<font color=red>".$cwmz1."（".$cwmz2."）卸下了".$zbmz."！！</font>"."<br>";
        } else {
            echo "<font color=red>".$cwmz1."卸下了".$zbmz."！！</font>"."<br>";
        }
        $npcc=$cwidx;
        include("template/xy366.php");
        include("./pz/pz01.php");
    } else {
        echo "<font color=red>".$ret."</font><br>";
        echo "<br>";
        $cmid=$cmid+1;$cdid[]=$cmid;$clj[]=2;$npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
    }
} else {
    echo "<font color=red>穿戴宠物装备有误！！请联系GM解决此问题</font>"."<br>";
    echo "<br>";
    $cmid=$cmid+1;$cdid[]=$cmid;$clj[]=2;$npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
}
}
include("./ini/jsini.php");
?>
