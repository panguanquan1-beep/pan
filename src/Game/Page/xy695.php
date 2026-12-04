<?php
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

    include_once("./Item/BagHelper.php"); 
    
    // 接收搜索关键字
    $kw = isset($_GET['kw']) ? addslashes(trim($_GET['kw'])) : '';

    echo "[拍卖行] - 选择你要拍卖的物品：<br>";
    
    // ======== 搜索表单 ========
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=695; $npc[]=0;
    echo "<form action='xy.php' method='GET' style='margin-bottom:10px;'>";
    echo "<input type='hidden' name='uid' value='$wjid'>";
    echo "<input type='hidden' name='cmd' value='$cmid'>";
    echo "<input type='hidden' name='sid' value='$a1'>";
 // 搜索框
    echo "<input type='text' name='kw' value='$kw' placeholder='输入物品名搜索' style='width:150px; padding:2px;'><br>";
    
    // 按钮放在下一行，加一点上边距更好看
    echo "<input type='submit' value='搜索物品' style='margin-top: 5px; padding: 2px 10px;'>";
    if($kw != ''){
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=695; $npc[]=0;
        echo " <a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>清空</font></a>";
    }
    echo "</form>";
    echo "====================<br>";

    // 获取全部背包物品
    $all_items = BagHelper::loadAllItems($wjid);
    
    // 【核心修复】：过滤掉不能上架的物品（带【】的）
    $can_sell_items = array();
    foreach($all_items as $it){
        $item_name = $it['name'];
        // 过滤实心括号
        if (strpos($item_name, '【') !== false || strpos($item_name, '】') !== false) {
            continue; 
        }
        // 如果有搜索关键字，进一步过滤
        if ($kw != '' && strpos($item_name, $kw) === false) {
            continue;
        }
        $can_sell_items[] = $it;
    }
    
    $total = count($can_sell_items);
    if($total == 0) {
        if($kw != '') {
            echo "<font color=red>没有找到名字包含“".$kw."”的可上架物品。</font><br>";
        } else {
            echo "<font color=red>你的背包里没有可以上架的物品（特殊物品已自动隐藏）。</font><br>";
        }
    } else {
        // 分页设置
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $perPage = 15;
        $pages = max(1, ceil($total / $perPage));
        if ($page > $pages) $page = $pages;
        $start = ($page - 1) * $perPage;
        
        // 显示列表
        for ($i = $start; $i < min($start + $perPage, $total); $i++) {
            $it = $can_sell_items[$i];
            $item_id = $it['id'];
            $item_name = $it['name'];
            $item_num = $it['num'];
            
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=696; $npc[]=0; 
            // 保留之前修好的参数传递方式
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&itemid=$item_id&&sid=$a1'><font color=blue>".$item_name." x".$item_num."</font></a><br>";
        }
        
        // 翻页控制
        echo "<br>";
        if($page > 1){
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=695; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&page=".($page-1)."&&kw=".urlencode($kw)."&&sid=$a1'><font color=blue>上一页</font></a> ";
        }
        if($page < $pages){
            $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=695; $npc[]=0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&page=".($page+1)."&&kw=".urlencode($kw)."&&sid=$a1'><font color=blue>下一页</font></a>";
        }
        echo "<font color=black> 第".$page."/".$pages."页</font>";
    }
    
    echo "<br><br>";
    
    // 底部返回
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=692; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&cate=0&&sid=$a1'><font color=blue>返回拍卖行</font></a><br>";
    
} else {	
}
include("./State/jsini.php");
?>