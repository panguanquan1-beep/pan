<?php
// 个人摊位：某玩家挂牌中的物品（摆摊=综合超市寄售），点进去即可购买
include_once("./Item/player_view.php");
$oid = (int)$npcc;
$p = pv_info($oid);
if (!$p) { echo "该玩家不存在！<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>"; return; }
echo "[" . iv_h($p['玩家名字']) . "的个人摊位]<br/>";
$list = ItemDb::listings($oid);
if (!$list) echo "Ta的摊位上没有任何物品<br/>";
foreach ($list as $i => $r)
    echo iv_link(($i + 1) . '.' . iv_name($r, false) . '(' . fmt_silver($r['list_price']) . 'x' . iv_qty($r['qty']) . ')', 734, $r['id']) . "<br/>";
echo "----------<br/>" . iv_link('返回上级', 742, $oid) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
