<?php
// 精炼执行
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$ivTopMsg = '';
if (page_lock()) {
    $res = ItemDb::refine($wjid, (int)$npcc);
    $ivTopMsg = ($res === true ? "精炼成功！" : iv_h($res) . "！") . "<br/>";
    iv_refresh_stats($wjid);
    page_unlock();
}
include("./template/xy702.php");
