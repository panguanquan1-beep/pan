<?php

echo "<font color=black>请选择出口</font><br>";

if ($map03!="") {
    $cmid++; $cdid[]=$cmid; $clj[]=3; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>上:".$map03."</font></a><br>";
}

if ($map04!="") {
    $cmid++; $cdid[]=$cmid; $clj[]=4; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>下:".$map04."</font></a><br>";
}

if ($map05!="") {
    $cmid++; $cdid[]=$cmid; $clj[]=5; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>左:".$map05."</font></a><br>";
}

if ($map06!="") {
    $cmid++; $cdid[]=$cmid; $clj[]=6; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>右:".$map06."</font></a><br>";
}

//查看地图
$cmid++; $cdid[]=$cmid; $clj[]=8; $npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>查看地图</font></a><br>";

//地点描述
echo "<font color=black>".$map01."往哪里走呢？</font><br>"; 
?>