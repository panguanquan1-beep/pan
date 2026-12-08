<?php


$qdy= date('m')*1;
if($qdy ==1){
$qdy="一月";
} elseif($qdy ==2){
$qdy="二月";
} elseif($qdy ==3){
$qdy="三月";
} elseif($qdy==4){   
$qdy="四月";
} elseif($qdy ==5){
$qdy="五月";
} elseif($qdy ==6){
$qdy="六月";
} elseif($qdy==7){   
$qdy="七月";
} elseif($qdy==8){   
$qdy="八月";
} elseif($qdy==9){   
$qdy="九月";
} elseif($qdy==10){   
$qdy="十月";
} elseif($qdy==11){   
$qdy="十一月";
} elseif($qdy==12){   
$qdy="十二月";
} else{	
$qdy="错误月";
}

echo "<font color=red>【".$qdy."签到活动奖励】</font>"."<br>";




echo "<font color=black>每日签到：经验" . (int) \Hxxy\Module\Sign\SignInService::MEI_JING . "，银两" . (int) \Hxxy\Module\Sign\SignInService::MEI_YIN . "</font>"."<br>";
echo "<font color=black>铁魂、打孔器、蟠桃、智慧果、练级卷已经取消，不再发放。</font>"."<br>";

foreach (\Hxxy\Module\Sign\SignInService::LEI as $__dang) {
echo "<br>";
echo "<font color=red>=====" . $__dang['wen'] . "签到奖励=====</font>"."<br>";
echo "<font color=black>经验" . (int) $__dang['jing'] . "，银两" . (int) $__dang['yin'] . "</font>"."<br>";
echo "<font color=red>=====" . $__dang['wen'] . "签到奖励=====</font>"."<br>";
}



echo "<br>";


//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=409;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回上级</font></a>"."<br>";


echo "<br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";

//cmd及超链接值
include("fhgame.php");

?>