<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

echo "<font color=black>200【金豆】爬一次，每次获得8点幸运值<br>";
echo "35%概率 【强化精魄】x20<br>";
echo "20%概率 〖金龙宝箱〗x10<br>";
echo "10%概率 〖幸运宝石〗x10<br>";
echo "10%概率 〖三味真火〗<br>";
echo "15%概率 〖上古诛仙遗迹〗x2<br>";
echo "3%概率 【强化精魄】x70<br>";
echo "3%概率 〖财气防具宝石召唤箱〗x8<br>";
echo "2%概率 〖一亿银两包〗x6789<br>";
echo "1.25%概率 〖圣灵石〗<br>";
echo "0.7%概率 〖八级魔化五爪金龙召唤箱〗<br>";
echo "0.5%概率 〖五级财气防具宝石召唤箱〗<br>";
echo "0.3%概率 〖九级魔化五爪金龙召唤箱〗<br>";
echo "1.25%概率 〖圣灵石〗<br>";
echo "0.2%概率 〖十级魔化五爪金龙龙召唤箱〗<br>";
echo "0.1%概率 〖帝王权杖〗<br>";
echo "0.1%概率 〖灵气固元心法〗</font><br><br>";

// 返回按钮
$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=454; $npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回场景</font></a><br>";

} else{	
}
//解锁当前使用的ini
include("./ini/jsini.php");
?>