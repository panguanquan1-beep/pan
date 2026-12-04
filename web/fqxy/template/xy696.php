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
    include_once("./wp/BagHelper.php");
    
    // ======== 引入物品总档案 ========
    $items_db = array();
    $possible_paths = array(
        "./wp/data/items.php",
        "../wp/data/items.php",
        dirname(__FILE__)."/wp/data/items.php"
    );
    
    foreach ($possible_paths as $path) {
        if (DbIniStore::fileExists($path)) {
            $temp_db = include($path);
            if (is_array($temp_db) && count($temp_db) > 10) {
                $items_db = $temp_db;
                break;
            }
        }
    }
    
    // 获取物品ID
    if (isset($_POST['item_id'])) { $item_id = intval($_POST['item_id']); } 
    elseif (isset($_GET['itemid'])) { $item_id = intval($_GET['itemid']); } 
    else { $item_id = 0; }
    
    if (isset($_POST['submit_price'])) {
        $sell_price = intval($_POST['price']);
        $sell_count = intval($_POST['count']);
        
        if ($sell_price <= 0 || $sell_count <= 0) {
            echo "<font color=red>价格或数量不能为0！</font><br>";
            $show_form = true;
        } else {
            // 查背包
            $items = BagHelper::loadAllItems($wjid);
            $current_item = null;
            foreach($items as $it){
                if($it['id'] == $item_id){
                    $current_item = $it;
                    break;
                }
            }

            if (!$current_item) {
                echo "<font color=red>背包中找不到该物品！</font><br>";
                $show_form = true;
            } else {
                $db_name = isset($items_db[$item_id]['name']) ? $items_db[$item_id]['name'] : '';
                $bag_name = $current_item['name'];
                $real_name = $db_name ? $db_name : $bag_name; 
                
                $real_weight = isset($items_db[$item_id]['weight']) ? $items_db[$item_id]['weight'] : 1;
                
                if (isset($items_db[$item_id]['category'])) {
                    $real_cate = $items_db[$item_id]['category'];
                } else {
                    $real_cate = 1;
                    if ($item_id == 127 || strpos($real_name, '金豆') !== false) { $real_cate = 4; }
                }

                // ======== 【上架限制校验】只有一条：检查实心括号！ ========
                if (strpos($db_name, '【') !== false || strpos($db_name, '】') !== false || strpos($bag_name, '【') !== false || strpos($bag_name, '】') !== false) {
                    echo "<font color=red>上架失败：特殊物品无法上架！</font><br>";
                    $show_form = true;
                } elseif ($current_item['num'] < $sell_count) {
                    echo "<font color=red>你的物品数量不足！</font><br>";
                    $show_form = true;
                } else {
                    // ======== 校验通过，执行扣除 ========
                    
                    $npcc11 = 1; 
                    $pd = 0;
                    $wpts = "";
                    $wpdz1=array(); $wpdz2=array(); $wpdz3=array(); $wpdz4=array(); $wpdz5=array();
                    
                    $wpdz1[] = $real_name; 
                    $wpdz2[] = $real_cate; 
                    $wpdz3[] = $item_id; 
                    $wpdz4[] = $sell_count; 
                    $wpdz5[] = $real_weight; 
                    
                    include("./pz/ini_pzz026.php"); 
                    
                    if ($pd == 2) {
                        include("./ini/zt_ini.php");
                        $wjmz = $iniFile->getItem('玩家信息','玩家名字');
                        $now_time = date('Y-m-d H:i:s');
                        
                        $insert_sql = "INSERT INTO auction (seller_uid, seller_name, item_name, item_id, item_cate, item_weight, count, price, add_time) 
                                       VALUES ($wjid, '$wjmz', '$real_name', $item_id, $real_cate, $real_weight, $sell_count, $sell_price, '$now_time')";
                        
                        if (PlayerSqlCompat::query($insert_sql, $conn)) {
                            echo "<font color=green>上架成功！物品已进入拍卖行。</font><br><br>";
                            $show_form = false; 
                        } else {
                            echo "<font color=red>数据库写入失败！</font><br>";
                            $show_form = true;
                        }
                    } else {
                        echo "<font color=red>扣除物品失败！可能是分类不对或老系统拦截。</font><br>";
                        $show_form = true;
                    }
                }
            }
        }
    } else {
        $show_form = true;
    }

    // ======== 显示表单 ========
    if ($show_form) {
        $items = BagHelper::loadAllItems($wjid);
        $current_item = null;
        foreach($items as $it){
            if($it['id'] == $item_id){
                $current_item = $it;
                break;
            }
        }
        
        if (!$current_item) {
            echo "<font color=red>找不到该物品。</font><br>";
        } else {
            $db_name = isset($items_db[$item_id]['name']) ? $items_db[$item_id]['name'] : '';
            $bag_name = $current_item['name'];
            $display_name = $db_name ? $db_name : $bag_name; 
            
            echo "<font color=blue>上架物品：".$display_name."</font><br>";
            echo "你当前拥有数量：".$current_item['num']."<br>";
            
            // 这里也去掉了任何绑定的提示
            if (strpos($db_name, '【') !== false || strpos($bag_name, '【') !== false) {
                echo "<font color=red>状态：特殊物品，无法上架</font><br><br>";
            } else {
                echo "<br>";
                $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=696; $npc[]=0;
                echo "<form action='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' method='POST'>";
                echo "<input type='hidden' name='item_id' value='$item_id'>";
                echo "设置单价(银两): <input type='text' name='price' value='1000' style='width:100px;'><br>";
                echo "上架数量: <input type='text' name='count' value='1' style='width:100px;'><br><br>";
                echo "<input type='submit' name='submit_price' value='确认上架' style='padding:5px 15px;'>";
                echo "</form>";
            }
        }
    }
    
    echo "<br>====================<br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=695; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回物品列表</font></a><br>";
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=692; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&cate=0&&sid=$a1'><font color=blue>返回拍卖行</font></a><br>";

} else {	
}
include("./ini/jsini.php");
?>