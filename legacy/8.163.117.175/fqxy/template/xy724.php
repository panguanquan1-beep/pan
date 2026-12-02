<?php
// 自动镶嵌：按孔位填满
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$ivTopMsg = '';
if (page_lock()) {
    $names = ItemDb::autoSocket($wjid, (int)$npcc);
    foreach ($names as $n) $ivTopMsg .= "自动镶嵌了" . iv_h($n) . "<br/>";
    if (!$names) $ivTopMsg = "没有可以自动镶嵌的物品！<br/>";
    iv_refresh_stats($wjid);
    page_unlock();
}
include("./template/xy702.php");
