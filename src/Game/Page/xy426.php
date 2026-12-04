<?php


//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
$dypx=25;
include("./State/dyxx_ini.php");



$dyxxid=227;
include("./Table/pz07.php");
$dyxxid=228;
include("./Table/pz07.php");
$dyxxid=229;
include("./Table/pz07.php");
$dyxxid=230;
include("./Table/pz07.php");
$dyxxid=231;
include("./Table/pz07.php");
$dyxxid=232;
include("./Table/pz07.php");
$dyxxid=233;
include("./Table/pz07.php");


$dyxxid=532;
include("./Table/pz07.php");
$dyxxid=533;
include("./Table/pz07.php");
$dyxxid=534;
include("./Table/pz07.php");
$dyxxid=535;
include("./Table/pz07.php");
$dyxxid=536;
include("./Table/pz07.php");
$dyxxid=537;
include("./Table/pz07.php");
$dyxxid=538;
include("./Table/pz07.php");
$dyxxid=539;
include("./Table/pz07.php");
$dyxxid=540;
include("./Table/pz07.php");
$dyxxid=541;
include("./Table/pz07.php");
$dyxxid=542;
include("./Table/pz07.php");
$dyxxid=543;
include("./Table/pz07.php");
$dyxxid=544;
include("./Table/pz07.php");
$dyxxid=545;
include("./Table/pz07.php");
$dyxxid=546;
include("./Table/pz07.php");
$dyxxid=547;
include("./Table/pz07.php");
$dyxxid=548;
include("./Table/pz07.php");
$dyxxid=549;
include("./Table/pz07.php");




//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=424;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>上一页</font></a>";
echo "<font color=black>|</font>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=614;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>下一页</font></a>"."<br>";





echo "<br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=11;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回上级</font></a>"."<br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";







//cmd及超链接值
include("fhgame.php");





} else{	
}
//解锁当前使用的ini
include("./State/jsini.php");
//解锁当前使用的ini


?>