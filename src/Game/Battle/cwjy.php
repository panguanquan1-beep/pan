<?php
class_exists('PetSystem');

$zbid=$cwidd;
//调用cw.ini是否存在
include("./State/cw_ini.php");
$lvl=($iniFile->getItem('宠物等级',$zbid));
$jy=($iniFile->getItem('宠物经验',$zbid));

// 当前等级升级所需经验：(L+1)^3 * 10
$lvl1=PetSystem::expNeed($lvl);

echo "<font color=black>".$jy."/".$lvl1."</font>"."<br/>";

