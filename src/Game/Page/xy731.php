<?php
// 综合超市：8个道具类别（括号内为在售数）
include_once("./Item/item_view.php");
echo "[综合超市]<br/>请选择要购买的物品类别：<br/>";
$c = ItemDb::marketCounts(); $all = array_sum($c);
$links = array(iv_link('全部(' . $all . ')', 732, 0));
foreach (ItemDb::tradeTypes() as $id => $n) $links[] = iv_link(iv_h($n) . '(' . (isset($c[$id]) ? $c[$id] : 0) . ')', 732, $id);
echo implode("<br/>", $links) . "<br/><br/>";
echo iv_link('查看账目', 735, 0) . "<br/>" . iv_link('我拍卖的物品', 714, 0) . "<br/>" . iv_link('返回拍卖行', 730, 0) . "<br/><br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
