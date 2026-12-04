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

// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

    include("./sql/mysql.php");
    
    // 【核心修复】兼容各种传参方式
  // 【终极修复】优先接收 POST，其次接收 GET 的 aid
if (isset($_POST['auction_id'])) {
    $auction_id = intval($_POST['auction_id']);
} elseif (isset($_GET['aid'])) {
    $auction_id = intval($_GET['aid']); // 通过 url 直接传过来
} else {
    $auction_id = 0;
}

    // 调试代码：如果还是报错，把这行取消注释看看传过来的ID是多少
    // echo "接收到的拍卖ID：".$auction_id."<br>";

    if ($auction_id <= 0) {
        echo "<font color=red>参数错误！(未获取到正确的ID)</font><br>";
        echo "<a href='xy.php?uid=$wjid&&cmd=".($cmid+1)."&&sid=$a1'><font color=blue>返回拍卖行</font></a><br>";
        include("./ini/jsini.php");
        exit;
    }

    // 读取拍卖数据
    $sql = "SELECT * FROM auction WHERE id = $auction_id";
    $result = PlayerSqlCompat::query($sql, $conn);
    $row = mysql_fetch_array($result);

    if (!$row) {
        echo "<font color=red>该商品已经被别人买走了！</font><br>";
    } else {
        // 读取物品基础数据
        $items_db = array();
        $possible_paths = array("./wp/data/items.php", "../wp/data/items.php", dirname(__FILE__)."/wp/data/items.php");
        foreach ($possible_paths as $path) {
            if (DbIniStore::fileExists($path)) {
                $items_db = include($path);
                break;
            }
        }
        
        $item_id = $row['item_id'];
        $item_name = $row['item_name'];
        $item_desc = isset($items_db[$item_id]['desc']) ? $items_db[$item_id]['desc'] : '暂无描述';
        $item_level = isset($items_db[$item_id]['level']) ? $items_db[$item_id]['level'] : 1;
        $item_weight = isset($items_db[$item_id]['weight']) ? $items_db[$item_id]['weight'] : 1;
        
        $cate_names = array(1=>"消耗品", 2=>"兵器", 3=>"防具", 4=>"书籍/特殊", 5=>"药品", 6=>"任务", 8=>"宝箱");
        $cate_str = isset($cate_names[$row['item_cate']]) ? $cate_names[$row['item_cate']] : '其他';

        // 获取玩家当前银两和负重
        include("./ini/zt_ini.php");
        $my_yl = $iniFile->getItem('玩家信息','银两'); 
        $my_fz = $iniFile->getItem('玩家信息','负重'); 

        // 输出界面
        echo "[综合超市]<br>";
        echo "[我的物品]<br>";
        echo "<font color=blue>".$item_name."</font><br>";
        echo "道具类别:".$cate_str."<br>";
        echo $item_desc."<br>";
        echo "需要等级".$item_level."级<br>";
        echo "重量:".$item_weight."<br>";
        echo "销售价格:".$row['price']."银两<br>";
        echo "拍卖人:".$row['seller_name']."(".$row['seller_uid'].")<br><br>";

        echo "你身上有银两:".$my_yl."两<br>";
        echo "负重:".$my_fz."<br><br>";

        // 购买表单
        echo "请输入你要购买的数量(最多".$row['count'].")：<br>";
        
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=693; $npc[]=$auction_id;
        echo "<form action='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' method='POST'>";
        echo "<input type='hidden' name='auction_id' value='$auction_id'>";
        echo "<input type='text' name='buy_count' value='1' style='width:100px;'><br>";
        echo "<input type='submit' name='submit_buy' value='购买' style='padding:3px 10px; margin-top:5px;'>";
        echo "</form>";
    }

    echo "<br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=692; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回物品列表</font></a><br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

} else {	
}
include("./ini/jsini.php");
?>