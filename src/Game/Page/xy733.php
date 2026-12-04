<?php
// 综合超市：某物品的商家列表
include_once("./Item/item_view.php");
$d = ItemDb::def((int)$npcc);
echo "[综合超市]" . ($d ? iv_name($d, false) : '') . "<br/>";
$list = ItemDb::marketSellers((int)$npcc);
list($from, $to, $nav) = iv_pager(count($list), 733, (int)$npcc);
for ($i = $from; $i < $to; $i++) {
    $r = $list[$i];
    echo iv_link(($i + 1) . '.' . iv_h(iv_player_name($r['player_id'])) . '(' . fmt_silver($r['list_price']) . 'x' . iv_qty($r['qty']) . ')', 734, $r['id']) . "<br/>";
}
if (!$list) echo "该物品已经卖完了<br/>";
echo $nav . "----------<br/>" . iv_link('返回上级', 732, $d ? (int)$d['trade_type'] : 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
