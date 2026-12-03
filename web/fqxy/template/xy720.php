<?php
// 撤消挂牌（720=单个 npc=实例ID；721=全部）
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
$ivTopMsg = '';
if (page_lock()) {
    $rows = ((int)$cmdd === 721) ? ItemDb::listings($wjid) : array_filter(array(ItemDb::row($wjid, $npcc)));
    foreach ($rows as $r) if ($r['location'] === 'listing' && ItemDb::unlistRow($wjid, $r['id'])) $ivTopMsg .= "已撤消" . iv_name($r, false) . "的挂牌销售<br/>";
    if ($ivTopMsg === '') $ivTopMsg = "没有可撤消的挂牌物品<br/>";
    page_unlock();
}
include("./template/xy714.php");
