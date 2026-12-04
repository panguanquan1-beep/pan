<?php




//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=477;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>称号</font></a>";
echo "<font color=black>|</font>";


//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=656;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>半周年称号</font></a>";
echo "<font color=black>|</font>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=666;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>重阳活动称号</font></a>";
echo "<font color=black>|</font>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=673;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>万圣节活动称号</font></a>"."<br>";



$dypx=0;
include("./State/tx_ini.php");
$txid=147;
include("./Table/pz08.php");
$txid=148;
include("./Table/pz08.php");
$txid=151;
include("./Table/pz08.php");
$txid=152;
include("./Table/pz08.php");
$txid=428;
include("./Table/pz08.php");
$txid=429;
include("./Table/pz08.php");
$txid=430;
include("./Table/pz08.php");
$txid=431;
include("./Table/pz08.php");
$txid=432;
include("./Table/pz08.php");
$txid=507;
include("./Table/pz08.php");
$txid=508;
include("./Table/pz08.php");
$txid=509;
include("./Table/pz08.php");
$txid=551;
include("./Table/pz08.php");
$txid=552;
include("./Table/pz08.php");
$txid=553;
include("./Table/pz08.php");
$txid=554;
include("./Table/pz08.php");
$txid=555;
include("./Table/pz08.php");
$txid=556;
include("./Table/pz08.php");
$txid=557;
include("./Table/pz08.php");
$txid=580;
include("./Table/pz08.php");


//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=479;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>下一页</font></a>"."<br>";


echo "<br>";












//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=11;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>我的状态</font></a>"."<br>";











} else{	
}
//解锁当前使用的ini
include("./State/jsini.php");
//解锁当前使用的ini




?>





