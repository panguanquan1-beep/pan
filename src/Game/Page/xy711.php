<?php
// 空部位[使用]：选择背包里该部位的装备，点击直接穿上
include_once("./Item/item_view.php");
include_once("./Battle/battle_return.php");
$sid = (int)$npcc;
$list = ItemDb::wearableForSlot($wjid, $sid);
if (!$list) { $ivTopMsg = "你身上没有该类" . ($sid == 1 ? '兵器' : '防具') . "<br/>"; require dirname(__DIR__, 3) . '/src/Module/Equip/pages/equip_bar.php'; return; }
echo "请选择要使用的" . ($sid == 1 ? '兵器' : '防具') . ":<br/>";
foreach ($list as $i => $r) echo iv_link(($i + 1) . '.' . iv_name($r, false), 703, $r['id'], '&&from=equipment') . "<br/>";
echo "----------<br/>" . iv_link('我的装备', 709, 0) . "<br/>" . br_iv_link('0') . "<br/>";
