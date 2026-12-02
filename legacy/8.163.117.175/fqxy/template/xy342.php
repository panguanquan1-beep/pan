<?php
/* 旧住宅/家具入口已停用，后续由数据库住宅系统接管。 */
echo "<font color=black>旧版住宅与家具系统已经停用，新住宅系统正在接入。</font><br>";
echo "<font color=black>旧住宅、官宅和家具数据已清空；请通过主页面住宅入口进入新系统。</font><br>";
$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
include("fhgame.php");
?>
