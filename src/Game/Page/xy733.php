<?php
// 综合超市：某物品的在售挂牌，点进去到 734 购买
include_once("./Item/item_view.php");
$itemId = (int)$npcc;
$list = ItemDb::marketSellers($itemId);
echo "[综合超市]" . ($list ? iv_name($list[0], false) : '物品') . "<br/>";
if (!$list) {
    echo "暂时没有人出售该物品<br/>";
    $nav = '';
} else {
    list($from, $to, $nav) = iv_pager(count($list), 733, $itemId);
    for ($i = $from; $i < $to; $i++) {
        $r = $list[$i];
        $seller = iv_player_name($r['player_id']);
        echo iv_link(($i + 1) . '.' . iv_h($seller) . '(' . fmt_silver($r['list_price']) . 'x' . iv_qty($r['qty']) . ')', 734, $r['id']) . "<br/>";
    }
}
echo $nav . "----------<br/>" . iv_link('返回超市', 731, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
