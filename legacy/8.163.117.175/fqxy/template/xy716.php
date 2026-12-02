<?php
// 卸下宝石（npc=装备实例ID_镶嵌记录ID）
// xy702.php 生成的链接顺序是：装备实例ID_镶嵌记录ID
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");

$p = explode('_', (string)$npcc);
$equipRowId = isset($p[0]) ? (int)$p[0] : 0;
$gemId = isset($p[1]) ? (int)$p[1] : 0;

$ivTopMsg = '';
if (page_lock()) {
    if ($equipRowId > 0 && $gemId > 0) {
        $ok = ItemDb::unsocket($wjid, $gemId, $equipRowId);
        $ivTopMsg = $ok ? "宝石已卸下，放回背包！<br/>" : "卸下失败！请确认宝石仍镶嵌在这件装备上。<br/>";
        if ($ok) iv_refresh_stats($wjid);
    } else {
        $ivTopMsg = "卸下失败！参数错误。<br/>";
    }
    page_unlock();
}

// 返回原装备详情页，不能把宝石记录ID当成玩家物品ID
$npcc = $equipRowId;
include("./template/xy702.php");
?>
