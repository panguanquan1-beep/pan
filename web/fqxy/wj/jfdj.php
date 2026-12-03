<?php
//解封等级







//判断玩家是否存在自动解封等级
//调用jfdj.ini是否存在
include("./ini/jfdj_ini.php");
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

// 79 转职等级上限：zhuanzhi<2 封顶 79，zhuanzhi>=2 封顶 99（战斗经验走本文件）
if (isset($wjid)) {
    require_once __DIR__ . '/../../lib/PlayerDb.php';
    $__zzCap = PlayerDb::levelCap($wjid);
    if (!isset($jfdj) || (int)$jfdj > $__zzCap) $jfdj = $__zzCap;
}

?>
