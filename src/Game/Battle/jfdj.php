<?php
//解封等级







//判断玩家是否存在自动解封等级
//调用jfdj.ini是否存在
include("./State/jfdj_ini.php");
$wjjfdj=($iniFile->getItem('玩家等级上限','上限'));
$wjjfdj1=$wjjfdj;
if($wjjfdj1==179){
$jfdj=199;
} else{
$wjjfdj=159;		
}

if($wjjfdj1==199){
$jfdj=220;
} else{
$wjjfdj=159;		
}
if($wjjfdj1==220){
$jfdj=300;
} else{
$wjjfdj=159;		
}

if($wjjfdj >$jfdj){
$jfdj=$wjjfdj;
} else{
}

// 转职封顶 79/99，转生封顶 119。天道飞升丹写入 109，渡厄丹写入 139，从这里生效。
// 179/199/220 那档更高的旧解封仍保留，不会被丹药压回去。
if (isset($wjid)) {
    class_exists('PlayerDb');
    $__zzCap = (int)PlayerDb::levelCap($wjid);
    $__legacy = isset($jfdj) ? (int)$jfdj : 0;
    if ($__legacy <= 159 || $__zzCap > $__legacy) $jfdj = $__zzCap;
}

?>
