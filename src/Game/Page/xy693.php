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
    
    // 获取传过来的参数
    $auction_id = isset($_POST['auction_id']) ? intval($_POST['auction_id']) : intval($npc); 
    $buy_count = isset($_POST['buy_count']) ? intval($_POST['buy_count']) : 1;

    if($auction_id <= 0 || $buy_count <= 0){
        echo "<font color=red>参数错误！</font><br>";
        include("./State/jsini.php");
        exit;
    }

    // 开启事务
    PlayerSqlCompat::query("START TRANSACTION", $conn);

    // 查询并加锁
    $check_sql = "SELECT * FROM auction WHERE id = $auction_id FOR UPDATE";
    $check_result = PlayerSqlCompat::query($check_sql, $conn);
    $auction_data = mysql_fetch_array($check_result);

    if (!$auction_data) {
        PlayerSqlCompat::query("ROLLBACK", $conn); 
        echo "<font color=red>手慢了！该物品已经被买走啦。</font><br>";
    } else {
        $seller_uid = $auction_data['seller_uid'];
        $item_name = $auction_data['item_name'];
        $item_id = $auction_data['item_id'];
        $item_cate = $auction_data['item_cate'];
        $item_weight = $auction_data['item_weight'];
        $max_count = $auction_data['count'];
        $price = $auction_data['price'];

        if($seller_uid == $wjid){
            PlayerSqlCompat::query("ROLLBACK", $conn);
            echo "<font color=red>你不能购买自己上架的物品！</font><br>";
        } elseif ($buy_count > $max_count) {
            PlayerSqlCompat::query("ROLLBACK", $conn);
            echo "<font color=red>购买数量超过了剩余库存！</font><br>";
        } else {
            $total_price = $price * $buy_count;
            
            // 扣除买家的钱
            $npcc11 = 1; 
            $pd = 0;
            $wpts = "";
            $wpdz1 = array("银两"); 
            $wpdz2 = array(0); 
            $wpdz3 = array(0); 
            $wpdz4 = array($total_price); 
            $wpdz5 = array(0); 

            include("./Table/ini_pzz026.php"); 

            if ($pd == 2) {
                // 计算手续费 (5%)
                $tax_money = ceil($total_price * 0.05);
                $seller_get = $total_price - $tax_money;

                // 给买家发物品
                $manzu1 = "";
                $wpdz1 = array($item_name);
                $wpdz2 = array($item_cate);
                $wpdz3 = array($item_id);
                $wpdz4 = array($buy_count);
                $wpdz5 = array($item_weight);
                include("./Quest/rwget.php"); 

                // 给卖家打钱
                $add_money_sql = "UPDATE all_yl SET bbyl = bbyl + $seller_get WHERE wjid = $seller_uid";
                PlayerSqlCompat::query($add_money_sql, $conn);
                // player_char 银两字段只是查询镜像；真正余额始终以 all_yl 为准。
                PlayerSqlCompat::query("UPDATE player_char SET silver_bag=(SELECT CAST(bbyl AS DECIMAL(30,0)) FROM all_yl WHERE wjid=$seller_uid) WHERE player_id=$seller_uid", $conn);

                // 处理拍卖记录
                if ($buy_count == $max_count) {
                    // 买光了，删除记录
                    PlayerSqlCompat::query("DELETE FROM auction WHERE id = $auction_id", $conn);
                } else {
                    // 没买光，扣减库存
                    $new_count = $max_count - $buy_count;
                    PlayerSqlCompat::query("UPDATE auction SET count = $new_count WHERE id = $auction_id", $conn);
                }

                PlayerSqlCompat::query("COMMIT", $conn);

                echo "<font color=green>购买成功！你获得了 ".$item_name." x".$buy_count."</font><br>";
                echo "<font color=blue>已扣除你 ".$total_price." 银两（交易税:".$tax_money."）</font><br>";

            } else {
                PlayerSqlCompat::query("ROLLBACK", $conn);
                echo "<font color=red>你的银两不足，购买失败！</font><br>";
            }
        }
    }

    echo "<br>====================<br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=692; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&cate=0&&sid=$a1'><font color=blue>返回拍卖行</font></a><br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

} else {	
}
include("./State/jsini.php");
?>