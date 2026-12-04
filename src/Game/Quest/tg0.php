<?php
//初始化
$rw1="";
$rw2="";
$rw3="";
$rw4="";
$rw5="";
$rw6="";
$npcc=249;//npcid
//初始化
include("./State/zxrw_ini.php");





//首次接取任务	
////////////////////任务属性//////////////
$rwidd=1;//任务的id
$rwfl=2;//任务的分类1主线2支线5日常4活动
include("./Quest/rwpd.php");

//第一个必须加变量转换
$xrwidd=$rwidd;
$xrwfl=$rwfl;
//第一个必须加变量转换

////////////////////任务属性//////////////
//首次接取任务	

	


/*
//首次接取任务	
////////////////////任务属性//////////////
$rwidd=1;//任务的id
$rwfl=4;//任务的分类1主线2支线5日常4活动
$rwmz="活动任务";
include("./Quest/rwpd.php");
////////////////////任务属性//////////////
//首次接取任务	



//首次接取任务	
////////////////////任务属性//////////////
$rwidd=1;//任务的id
$rwfl=5;//任务的分类1主线2支线5日常4活动
$rwmz="日常任务";
include("./Quest/rwpd.php");
////////////////////任务属性//////////////
//首次接取任务	

//首次接取任务	
////////////////////任务属性//////////////
$rwidd=1;//任务的id
$rwfl=2;//任务的分类1主线2支线5日常4活动
$rwmz="支线任务";
include("./Quest/rwpd.php");
////////////////////任务属性//////////////
//首次接取任务	
*/


$rw1=($iniFile->getCategory('任务id'));
$rw2=($iniFile->getCategory('任务变量'));
$rw3=($iniFile->getCategory('已杀怪'));
$rw4=($iniFile->getCategory('要杀怪'));
$rw5=($iniFile->getCategory('任务分类'));
$rw6=($iniFile->getCategory('任务名字'));


include("./Quest/rwpdd.php");//调用任务判断




include("./Quest/tg0_ts.php");//任务提示	

if ($m==1) {
	
$strr1=$xrwidd."_".$xrwfl."_".$npcc;

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=43;
$npc[]=$strr1;
// KAITIANMEN: official 接引殿 list has no 接引仙子（任务）
//echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>接引仙子（任务）</font></a>"."<br>";
} else {
// 接引仙子（传送）已改由数据库 NPC（npc_def 1257，page 7）在正文上方统一输出，
// 这里旧页面的第二条同名入口会重复，已去掉。保留原逻辑作注释，需要恢复时把下面三行解开即可。
//$cmid=$cmid+1;
//$cdid[]=$cmid;
//$clj[]=7;
//$npc[]=$npcc;
//echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>接引仙子（传送）</font></a>"."<br>";
}










//查询npc是否有任务

?>







