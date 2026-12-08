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

// 跟人物同一套解封：默认 159 换成丹药解开的上限，已解开的 199/220/300 不动。
if (isset($wjid)) {
    class_exists('PlayerDb');
    $__zzCap = (int)PlayerDb::levelCap($wjid);
    $__legacy = isset($jfdj) ? (int)$jfdj : 0;
    if ($__legacy <= 159 || $__zzCap > $__legacy) $jfdj = $__zzCap;
}

?>


