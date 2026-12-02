<?php
// 镶嵌执行（npc=装备实例ID_宝石实例ID_数量），回到装备详情
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$p = explode('_', (string)$npcc);
$ivTopMsg = '';
if (page_lock()) {
    $res = ItemDb::socketMany($wjid, (int)$p[0], isset($p[1]) ? (int)$p[1] : 0, isset($p[2]) ? max(1, (int)$p[2]) : 1);
    $ivTopMsg = is_int($res) ? "镶嵌成功！共镶入" . $res . "个<br/>" : iv_h($res) . "！<br/>";
    iv_refresh_stats($wjid);
    page_unlock();
}
$npcc = (int)$p[0];
include("./template/xy702.php");
