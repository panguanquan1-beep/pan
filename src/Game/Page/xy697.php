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

$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

    include("./Sql/mysql.php");
    
    // 如果是点击了“撤回”操作
    if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
        $auction_id = intval($_GET['id']);
        
        PlayerSqlCompat::query("START TRANSACTION", $conn);
        
        // 查记录并加锁
        $check_sql = "SELECT * FROM auction WHERE id = $auction_id AND seller_uid = $wjid FOR UPDATE";
        $check_result = PlayerSqlCompat::query($check_sql, $conn);
        $data = mysql_fetch_array($check_result);
        
        if ($data) {
            // 发回给玩家背包
            $manzu1 = "";
            $wpdz1 = array($data['item_name']);
            $wpdz2 = array($data['item_cate']);
            $wpdz3 = array($data['item_id']);
            $wpdz4 = array($data['count']);
            $wpdz5 = array($data['item_weight']);
            include("./Quest/rwget.php"); 
            
            // 删除数据库记录
            PlayerSqlCompat::query("DELETE FROM auction WHERE id = $auction_id", $conn);
            PlayerSqlCompat::query("COMMIT", $conn);
            
            echo "<font color=green>撤回成功！物品已退回背包。</font><br><br>";
        } else {
            PlayerSqlCompat::query("ROLLBACK", $conn);
            echo "<font color=red>撤回失败！记录不存在或不是你的物品。</font><br><br>";
        }
    }

    // 展示我拍卖的物品
    echo "[拍卖行] - 你目前拍卖的物品有：<br>";
    
    $sql = "SELECT * FROM auction WHERE seller_uid = $wjid ORDER BY id DESC";
    $result = PlayerSqlCompat::query($sql, $conn);
    
    if (mysql_num_rows($result) > 0) {
        $i = 1;
        while ($row = mysql_fetch_array($result)) {
            echo $i . ". " . $row['item_name'] . "(" . $row['price'] . "两 x" . $row['count'] . ") ";
            
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=697; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&action=cancel&id=".$row['id']."&&sid=$a1'><font color=blue>撤回</font></a><br>";
            $i++;
        }
    } else {
        echo "你目前没有上架任何物品。<br>";
    }

    echo "<br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=692; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&cate=0&&sid=$a1'><font color=blue>返回拍卖行</font></a><br>";

} else {	
}
include("./State/jsini.php");
?>