<?php
// 防止直接访问报错
if (!isset($cmid)) { die('非法访问'); } // 只要 $cmid 在，说明系统正常加载了

echo "<font color=black>要移动到哪个区域？</font>"."<br>";

// 龙宫（门派）
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=6;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>龙宫（门派）</font></a>"."<br>";

// 月宫（门派）
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=7;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>月宫（门派）</font></a>"."<br>";

// 将军府（门派）
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=8;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>将军府（门派）</font></a>"."<br>";

// 方寸山（门派）
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=9;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>方寸山（门派）</font></a>"."<br>";

// 普陀山（门派）
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=10;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>普陀山（门派）</font></a>"."<br>";

// 东海渔村(新手村)
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=11;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>东海渔村(新手村)</font></a>"."<br>";

// 城南荒野
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=12;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>城南荒野（1000两）</font></a>"."<br>";

// 大小雁塔
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=13;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>大小雁塔（1000两）</font></a>"."<br>";

// 高家庄
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=14;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>高家庄（1000两）</font></a>"."<br>";

// 兵马俑阵
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=15;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>兵马俑阵（1000两）</font></a>"."<br>";

// 雪山迷宫
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=16;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>雪山迷宫（10000两）</font></a>"."<br>";

// 天宫
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=17;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>天宫(10000两)</font></a>"."<br>";

// 地府
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=18;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>地府(20000两)</font></a>"."<br>";

// 傲来国
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=19;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>傲来国（10000两）</font></a>"."<br>";

// 宝象国
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=20;
$npc[]=20;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>宝象国（10000两）</font></a>"."<br>";
?>