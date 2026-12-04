<?php
// 挂牌物品列表（我挂出销售的物品）
include_once("./Item/item_view.php");
if (!empty($ivTopMsg)) echo $ivTopMsg;
$list = ItemDb::listings($wjid);
if (!$list) echo "你没有挂出任何销售物品<br/>";
else {
    echo "你挂出销售的物品有:<br/>";
    foreach ($list as $i => $r) echo iv_link(($i + 1) . '.' . iv_name($r, false) . '(' . fmt_silver($r['list_price']) . 'x' . iv_qty($r['qty']) . ')', 702, $r['id']) . ' ' . iv_link('撤消', 720, $r['id']) . "<br/>";
    echo iv_link('撤消全部', 721, 0) . "<br/>";
}
echo "----------<br/>" . iv_link('综合超市', 730, 0) . "<br/>" . iv_link('我的物品', 701, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
