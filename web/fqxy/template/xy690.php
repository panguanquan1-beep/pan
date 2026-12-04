<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}

// 阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

    // 调用你原来的数据库连接
    include("./sql/mysql.php");

    echo "<font color=red>【西游拍卖行】</font><br>";
    echo "<font color=black>在这里你可以购买其他玩家上架的物品</font><br>";
    echo "<a href='xy_paimai_sell.php'>我要上架物品</a><br>";
    echo "====================<br>";

    // 查询拍卖行数据（按时间倒序，最多显示20条）
    $sql = "SELECT * FROM auction ORDER BY id DESC LIMIT 20";
    $result = PlayerSqlCompat::query($sql, $conn);

    if (mysql_num_rows($result) > 0) {
        while ($row = mysql_fetch_array($result)) {
            echo "物品：<font color=blue>".$row['item_name']."</font> x".$row['count']."<br>";
            echo "卖家：".$row['seller_name']."<br>";
            echo "价格：".$row['price']." 银两<br>";
            
            // 购买按钮
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=999; $npc[]=$row['id']; // 把拍卖行记录的ID传给购买处理页
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=red>【点击购买】</font></a><br>";
            echo "--------------------<br>";
        }
    } else {
        echo "目前拍卖行空空如也，快去上架吧！<br>";
    }

    echo "<br><a href='xy.php?uid=$wjid&&cmd=".($cmid+1)."&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    $cdid[]=$cmid+1; $clj[]=2; $npc[]=0;

} else {	
}
include("./ini/jsini.php");
?>