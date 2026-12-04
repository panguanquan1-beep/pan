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
include("./ini/zsini.php");
if($zsspd==1){

    // 获取玩家名字
    include("./ini/zt_ini.php");
    $wjmz = $iniFile->getItem('玩家信息','玩家名字');

    // 【核心测试】：假设我们要上架一个《金豆》，数量1，价格100万
    // 这里直接模拟你原来扣除物品的传参
    $npcc11 = 0; // 随便给个值
    $pd = 0;
    $wpts = "";
    $wpdz1 = array("〖金豆〗"); // 名字
    $wpdz2 = array(4);        // 分类
    $wpdz3 = array(127);      // 物品ID
    $wpdz4 = array(1);        // 数量
    $wpdz5 = array(1);        // 重量

    // 调用你提供的扣除文件
    include("./pz/ini_pzz026.php");

    if ($pd == 2) {
        // 扣除成功，写入拍卖行数据库
        include("./sql/mysql.php");
        
        $sell_price = 1000000; // 价格
        $now_time = date('Y-m-d H:i:s');
        
        $insert_sql = "INSERT INTO auction (seller_uid, seller_name, item_name, item_id, item_cate, item_weight, count, price, add_time) 
                       VALUES ($wjid, '$wjmz', '〖金豆〗', 127, 4, 1, 1, $sell_price, '$now_time')";
        
        if (PlayerSqlCompat::query($insert_sql, $conn)) {
            echo "<font color=red>上架成功！您的物品已进入拍卖行。</font><br>";
        } else {
            echo "<font color=red>上架失败，请检查数据库。</font><br>";
        }
    } else {
        echo "<font color=red>上架失败，您的物品不足！</font><br>";
    }

    echo "<br><a href='xy_paimai.php'><font color=blue>返回拍卖行</font></a><br>";
    echo "<a href='xy.php?uid=$wjid&&cmd=2&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

} else {	
}
include("./ini/jsini.php");
?>