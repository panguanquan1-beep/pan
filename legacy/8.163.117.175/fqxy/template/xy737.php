<?php
// NPC 商店：物品详情 + [购买+5][购买+10][购买+20] + 数量输入（npc=商店_物品）
include_once("./wp/item_view.php");
require_once __DIR__ . '/../../lib/NpcFunc.php';
$p = explode('_', (string)$npcc);
$shop = NpcFunc::shopKeyFromNpc($npcc);
$iid = isset($p[1]) ? (int)$p[1] : 0;
$s = NpcFunc::shopGood($shop, $iid);
if (!$s) { echo "没有这个商品！<br/>" . iv_link('返回游戏', 2, 0) . "<br/>"; return; }
$d = ItemDb::def($iid);
echo iv_name($d, false) . "<br/>";
echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>" . iv_bind_prefix($d) . iv_h($d['description']) . "<br/>";
if ($d['extra_desc'] !== '') echo nl2br(iv_h($d['extra_desc'])) . "<br/>";
echo iv_attr_lines($iid);
if ((int)$d['level_req'] > 1 || (int)$d['category_id'] === 1) echo "需要等级" . (int)$d['level_req'] . "级<br/>";
echo "重量:" . (int)$d['weight'] . "<br/>价格:" . fmt_silver($s['price']) . "<br/>";
echo iv_link('购买+5', 738, $shop . '_' . $iid . '_5') . ' ' . iv_link('购买+10', 738, $shop . '_' . $iid . '_10') . ' ' . iv_link('购买+20', 738, $shop . '_' . $iid . '_20') . "<br/>";
$fid = cmd_link(738, $shop . '_' . $iid . '_0');
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'><input name='count' type='text' value='1'/><br/><input name='submit' type='submit' value='购买'/></form>";
echo "----------<br/>" . iv_link('返回商店', 736, $shop) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
