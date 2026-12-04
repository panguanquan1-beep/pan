<?php
// 综合超市：查看账目（最近30条买卖记录）
include_once("./Item/item_view.php");
echo "[查看账目]<br/>";
$log = ItemDb::marketLog($wjid);
if (!$log) echo "暂无交易记录<br/>";
foreach ($log as $l) {
    $total = bcmul((string)$l['unit_price'], (string)$l['qty'], 0);
    if ((int)$l['seller_id'] === (int)$wjid) echo date('Y-m-d H:i', strtotime($l['created_at'] . ' UTC')) . " 卖出" . iv_h($l['name']) . "x" . (int)$l['qty'] . "给" . iv_h(iv_player_name($l['buyer_id'])) . "，得到" . fmt_silver($total) . "<br/>";
    else echo date('Y-m-d H:i', strtotime($l['created_at'] . ' UTC')) . " 从" . iv_h(iv_player_name($l['seller_id'])) . "购买" . iv_h($l['name']) . "x" . (int)$l['qty'] . "，花费" . fmt_silver($total) . "<br/>";
}
echo "----------<br/>" . iv_link('综合超市', 731, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
