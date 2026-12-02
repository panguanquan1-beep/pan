<?php
// NPC 商店：商品列表（npc=旧商店ID，或 n+npc_def.id）
include_once("./wp/item_view.php");
require_once __DIR__ . '/../../lib/NpcFunc.php';
$shop = NpcFunc::shopKeyFromNpc($npcc);
if (!empty($ivTopMsg)) echo $ivTopMsg;
list($bagCap) = iv_bag_cap($wjid);
echo "你身上有银两:" . iv_money(iv_silver($wjid)) . "<br/>";
echo "负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
echo "请选择你要购买的物品：<br/>";
$list = NpcFunc::shopGoods($shop);
foreach ($list as $i => $s) echo iv_link(($i + 1) . '.' . iv_name($s, false) . '(' . fmt_silver($s['price']) . ')', 737, $shop . '_' . $s['item_id']) . "<br/>";
if (!$list) echo "这里暂时没有东西卖<br/>";
echo "----------<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
