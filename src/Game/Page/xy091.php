<?php


//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

if($npcc >=1&&$npcc<=10){
include("./Item/zbdz01.php");
} elseif($npcc >=11&&$npcc<=20){
include("./Item/zbdz02.php");
} elseif($npcc >=21&&$npcc<=30){
include("./Item/zbdz03.php");
} elseif($npcc >=31&&$npcc<=40){
include("./Item/zbdz04.php");
} elseif($npcc >=41&&$npcc<=50){
include("./Item/zbdz05.php");
} elseif($npcc >=51&&$npcc<=60){
include("./Item/zbdz06.php");
} elseif($npcc >=61&&$npcc<=70){
include("./Item/zbdz07.php");
} elseif($npcc >=71&&$npcc<=80){
include("./Item/zbdz08.php");








} else{

echo "<font color=black>没有这个装备id编号".$npcc."请尝试联系gm解决此问题！！</font><br>";

}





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