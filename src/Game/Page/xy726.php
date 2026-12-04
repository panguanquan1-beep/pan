<?php
// 仓库（长安城·相记银庄 [存取物品]）
include_once("./Item/item_view.php");
$cat = (int)$npcc; $cats = ItemDb::categories(); if (!isset($cats[$cat])) $cat = 0;
if (!empty($ivTopMsg)) echo $ivTopMsg;
list($bagCap, $whCap) = iv_bag_cap($wjid);
echo "[仓库]<br/>";
echo "你的仓库容量:" . ItemDb::weight($wjid, 'warehouse') . "/" . $whCap . "<br/>";
echo "你的负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo iv_tabs(726, $cat);
echo "你仓库有" . ($cat ? iv_h($cats[$cat]) : '物品') . ":<br/>";
$list = ItemDb::bagList($wjid, $cat, 'warehouse');
list($from, $to, $nav) = iv_pager(count($list), 726, $cat);
for ($i = $from; $i < $to; $i++) {
    $r = $list[$i];
    echo iv_link(($i + 1) . '.' . iv_name($r, false) . 'x' . iv_qty($r['qty']), 729, $r['id'] . '_' . $cat . '_page') . " " . iv_link('取出', 729, $r['id'] . '_' . $cat . '_page') . "<br/>";
}
if (!$list) echo "你仓库没有任何物品<br/>";
echo $nav;
echo "----------<br/>" . iv_link('存入物品', 727, $cat) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
