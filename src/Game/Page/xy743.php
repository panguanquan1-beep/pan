<?php
// 查看他人装备（参考 258）：10 个部位，兵器称"手持"，+N[名称]，下面套装行
include_once("./Item/player_view.php");
$oid = (int)$npcc;
$p = pv_info($oid);
if (!$p) { echo "该玩家不存在！<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>"; return; }
echo "[" . iv_link(iv_h($p['玩家名字']), 742, $oid) . "]的装备如下：<br/>";
$eq = ItemDb::equipped($oid);
foreach (ItemDb::slots() as $sid => $sname) {
    if ($sid > 10 || !isset($eq[$sid])) continue;
    $e = $eq[$sid];
    $label = iv_name(array('name' => $e['name'], 'color' => $e['color']), false) . (($sid == 7 && (int)$e['item_level'] > 0) ? '(' . (int)$e['item_level'] . '级)' : '');
    echo ($sid == 1 ? '手持' : iv_h($sname)) . "：" . ((int)$e['enhance_lv'] > 0 ? '+' . (int)$e['enhance_lv'] : '') . "[" . iv_link($label, 744, $oid . '_' . $e['id']) . "]<br/>";
}
foreach (ItemDb::setStatus($eq) as $st) echo str_replace(': ', ':&nbsp;', iv_h(ItemDb::setLine($st))) . "<br/>";
echo "============<br/>";
echo iv_link('返回上一级', 742, $oid) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
