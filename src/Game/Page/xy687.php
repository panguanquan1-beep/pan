<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

    // 【后续开发准备】：这里需要读取玩家今天累计开宝箱的数量。
    // 假设你存宝箱数量的变量是 $open_count，这里先临时写 0 测试。
    $open_count = 0; 

    // ======== 顶部警告 ========
    echo "<font color=red>请务必在开宝箱当天领取<br>";
    echo "请务必在开宝箱当天领取<br>";
    echo "请务必在开宝箱当天领取</font><br>";
    echo "<font color=black>重要的事情说三遍！</font><br>";

    // ======== 当前状态 ========
    echo "你今天已经累计开了<font color=red>".$open_count."</font>的宝箱<br>";

    // ======== 奖励列表区 ========
    
    // 50个宝箱
    echo "单日累计开50的宝箱再赠送<br>";
    echo "1.〖金豆〗*100、【天元金丹】*2、【一亿银两包】*88 ";
    // 【后续开发准备】：$clj[]=1001 是领取50档奖励的跳转ID
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1001; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "(限时加赠〖幸运福袋〗x1)<br>";

    // 100个宝箱
    echo "单日开100宝箱赠送<br>";
    echo "〖金豆〗*200，【加持的防具宝石箱】*2，【天元金丹】*5 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1002; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖幸运福袋〗x3）<br>";

    // 200个宝箱
    echo "单日开200宝箱再赠送<br>";
    echo "〖金豆〗*450，【天元金丹】*12 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1003; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖幸运福袋〗x10）<br>";

    // 500个宝箱
    echo "单日开500宝箱再赠送<br>";
    echo "〖金豆〗*1300，【天元金丹】*35 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1004; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖幸运福袋〗x45）<br>";

    // 1000个宝箱
    echo "单日开1000的宝箱再赠送<br>";
    echo "〖金豆〗*2500，【天元金丹】*80 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1005; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖幸运福袋〗x150）<br>";

    // 2000个宝箱
    echo "单日累计开2000宝箱再赠送<br>";
    echo "〖金豆〗*5000，【天元金丹】*180 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1006; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖财神专属兑换券(徽章)〗〖幸运福袋〗x500）<br>";

    // 5000个宝箱
    echo "单日累计开5000宝箱再赠送<br>";
    echo "〖金豆〗*18000，【冠军武器宝石召唤箱】*2，【天元金丹】*500 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1007; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖财神专属兑换券(徽章)〗x3〖幸运福袋〗x1800）<br>";

    // 10000个宝箱
    echo "单日累计开10000宝箱再赠送<br>";
    echo "〖金豆〗*50000，【冠军武器宝石召唤箱】*5，【冠军防具宝石召唤箱】*10 ";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1008; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:#9900FF; text-decoration:underline;'>【领取】</a> ";
    echo "（限时加赠〖财神专属兑换券(徽章)〗x9〖幸运福袋〗x6000）<br>";

    // ======== 底部警告 ========
    echo "<font color=red>请务必在开宝箱当天领取<br>";
    echo "请务必在开宝箱当天领取<br>";
    echo "请务必在开宝箱当天领取</font><br>";
    echo "<font color=black>重要的事情说三遍！</font><br>";
    
    echo "====================<br>";

    // ======== 导航按钮 ========
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回游戏</a><br>";

    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=1; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' style='color:blue; text-decoration:underline;'>返回场景</a><br>";

} else {	
}
//解锁当前使用的ini
include("./State/jsini.php");
?>