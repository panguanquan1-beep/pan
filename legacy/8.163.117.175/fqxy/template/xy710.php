<?php
// 卸下装备（npc=部位）：镶嵌的宝石一并拆下放回背包
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$ivTopMsg = '';
if (page_lock()) {
    $eq = ItemDb::equipped($wjid); $sid = (int)$npcc;
    if (isset($eq[$sid]) && ItemDb::unequip($wjid, $sid)) { iv_refresh_stats($wjid); $ivTopMsg = "你卸下了" . iv_name($eq[$sid], false) . "<br/>"; }
    else $ivTopMsg = "该部位没有装备！<br/>";
    page_unlock();
}
include("./template/xy709.php");
