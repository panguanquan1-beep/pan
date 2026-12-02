<?php
// 镶嵌：选择背包里的镶物（兵器只能镶兵器镶物，防具只能镶防具镶物）
include_once("./wp/item_view.php");
$r = ItemDb::row($wjid, $npcc);
if (!$r || (int)$r['category_id'] !== 1) { echo "物品不存在！<br/>"; iv_footer_detail(); return; }
$side = ItemDb::gemSide($r);
echo "请选择要镶嵌到" . $side . "的物品:<br/>";
$gems = ItemDb::gemsForEquip($wjid, $r);
list($from, $to, $nav) = iv_pager(count($gems), 717, $r['id']);
for ($i = $from; $i < $to; $i++) {
    $g = $gems[$i];
echo iv_link(($i + 1) . ' ' . iv_name($g, false) . ' x' . (int)$g['qty'], 718, $r['id'] . '_' . $g['id'] . '_1') . "<br/>";
if ((int)$g['qty'] > 1) echo iv_link('镶嵌全部', 718, $r['id'] . '_' . $g['id'] . '_99');
echo "<br/>";
}
if (!$gems) echo "你身上没有可以镶嵌到" . $side . "的物品<br/>";
echo $nav;
echo "----------<br/>" . iv_link('返回上级', 702, $r['id']) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
