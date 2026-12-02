<?php

echo "<font color=red>Sorry！！为提高游戏性能，禁止页面非法刷新或者后退操作</font>"."<br>";






echo "<br>";
echo "<br>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br/>";

echo "<br>";




echo "----------------------"."<br>";

// cmd=1 会绕过超链接编号校验；这页如果链接还没落库，点「返回游戏」会继续卡死。
echo "<a href='xy.php?uid=$wjid&&cmd=1&&sid=$a1'><font color=blue>返回游戏首页</font></a>"."<br/>";





?>