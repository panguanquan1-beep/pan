<?php

	//调用bl.ini是否存在
 $blzd1=1;  
include("./State/bl_ini.php");


# 获取一个分类下所有数据
$zd1=($iniFile->getCategory('玩家排序'));
$m=0;
$m=count($zd1,0)-1; 	

if($m>=1){
$keyzd1[]="";
	foreach(array_keys($zd1) as $key){
$keyzd1[]=$zd1[$key];
}



	
$tmp2="排序";
$arr2=$keyzd1;
foreach( $arr2 as $k=>$v) {
    if($tmp2 == $v) unset($arr2[$k]);
}

$ltmax1=max($arr2);
if($ltmax1=="排序"){
$ltmax1=0;
	} else{
	} 

# 获取一个分类下某个子项的值
$wjfymz=($iniFile->getItem('玩家名字',$ltmax1));
# 获取一个分类下某个子项的值
$wjfyid=($iniFile->getItem('玩家id',$ltmax1));
$wjfyvip=($iniFile->getItem('玩家vip',$ltmax1));
// 不把 $blzd1 设为 2，邀请条显示在主页面上方，下面仍渲染场景。
echo "<font color=black>".$wjfymz."邀请你进行组队，是否加入对方队伍？</font><br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=109;
$npc[]=$wjfyid;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>同意</font></a>";
echo "<font color=black>|</font>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=110;
$npc[]=$wjfyid;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>拒绝</font></a><br>";

	} else{

	} 
	

?>
