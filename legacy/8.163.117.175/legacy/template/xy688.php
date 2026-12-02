<?php
include_once("./core/helpers.php");
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

    echo "--成就首页--<br>";
    echo "在这里可以查看到各种可达成成就<br>";
    echo "==========<br>";

    // 第一排
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>角色</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>属性</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>活动</a><br>";

    // 第二排
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>装备</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>国家</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>强化</a><br>";

    // 第三排
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>修炼</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>宠物</a><font color=black>|</font>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=688; $npc[]=0;
    echo cmd_a("畅玩",689);

    echo "==========<br>";

    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回游戏</a><br>";

    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回场景</a><br>";

} else {	
}
//解锁当前使用的ini
include("./ini/jsini.php");
?>