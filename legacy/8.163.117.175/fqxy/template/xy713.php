<?php
// 装备精炼：显示下一级所需材料
include_once("./wp/item_view.php");
$r = ItemDb::row($wjid, $npcc);
if (!$r || !$r['can_refine']) { echo "该物品不能精炼！<br/>"; iv_footer_detail(); return; }
echo iv_name($r, false) . "<br/>当前精炼等级:" . (int)$r['refine_lv'] . "<br/>";
$cost = ItemDb::refineCost($r);
if (!$cost) echo "已达到最高精炼等级！<br/>";
else {
    $parts = array(); foreach ($cost as $c) $parts[] = iv_h($c['name']) . 'x' . (int)$c['qty'] . '（你有' . ItemDb::qty($wjid, $c['item_id']) . '）';
    echo "精炼需要" . implode('<br/>', $parts) . "。<br/>";
    echo iv_link('确定精炼', 723, $r['id'], iv_context_extra()) . "<br/>";
}
echo iv_link('返回物品', 702, $r['id'], iv_context_extra()) . "<br/>";
iv_footer_detail();
