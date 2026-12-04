<?php
// 综合超市：某类别下的物品（括号内为在售商家数）
include_once("./Item/item_view.php");
$tt = (int)$npcc; $types = ItemDb::tradeTypes();
echo "[综合超市]" . ($tt && isset($types[$tt]) ? iv_h($types[$tt]) : '全部') . "<br/>";
$list = ItemDb::marketItems($tt);
list($from, $to, $nav) = iv_pager(count($list), 732, $tt);
for ($i = $from; $i < $to; $i++) echo iv_link(($i + 1) . '.' . iv_name($list[$i], false) . '(' . (int)$list[$i]['sellers'] . ')', 733, $list[$i]['item_id']) . "<br/>";
if (!$list) echo "暂时没有人出售该类物品<br/>";
echo $nav . "----------<br/>" . iv_link('返回超市', 731, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
