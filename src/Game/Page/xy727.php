<?php
// 存入物品：列出身上物品，点[存入]进入数量页（可输入数量或存入全部）
include_once("./Item/item_view.php");
$cat = (int)$npcc; $cats = ItemDb::categories(); if (!isset($cats[$cat])) $cat = 0;
if (!empty($ivTopMsg)) echo $ivTopMsg;
list($bagCap, $whCap) = iv_bag_cap($wjid);
echo "[仓库]<br/>";
echo "你的仓库容量:" . ItemDb::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";
echo "你的负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo iv_tabs(727, $cat);
echo "你身上有物品:<br/>";
$list = ItemDb::bagList($wjid, $cat, 'bag');
list($from, $to, $nav) = iv_pager(count($list), 727, $cat);
for ($i = $from; $i < $to; $i++) {
    $r = $list[$i];
    echo iv_link(($i + 1) . '.' . iv_name($r, false) . 'x' . iv_qty($r['qty']), 728, $r['id'] . '_' . $cat . '_page') . " " . iv_link('存入', 728, $r['id'] . '_' . $cat . '_page') . "<br/>";
}
if (!$list) echo "你身上没有物品<br/>";
echo $nav;
echo "----------<br/>" . iv_link('返回仓库', 726, $cat) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
