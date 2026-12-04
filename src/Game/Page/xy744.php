<?php
// 他人装备详情（参考 259）：类别只写部位大类，属性不带(+N)
include_once("./Item/player_view.php");
$pp = explode('_', (string)$npcc);
$oid = (int)$pp[0];
$p = pv_info($oid);
$r = $p && isset($pp[1]) ? ItemDb::row($oid, (int)$pp[1]) : null;
if (!$r || $r['location'] !== 'equip') { echo "物品不存在！<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>"; return; }
$d = ItemDb::def($r['item_id']);
echo iv_h($p['玩家名字']) . "的装备：<br/>";
echo iv_name(array("name" => $r["name"], "color" => $r["color"]), false) . "<br/>";
$slots = ItemDb::slots();
echo "道具类别:" . ((int)$d['slot_id'] === 1 ? '兵器' : '防具') . "<br/>";
echo iv_bind_prefix($d) . iv_h($d['description']) . "<br/>";
echo iv_set_desc($d['set_id']);
if ($d['extra_lines'] !== '') echo nl2br(iv_h($d['extra_lines'])) . "<br/>";
echo iv_attr_lines($d['id'], $r, true);
echo iv_link('返回上一级', 743, $oid) . "<br/>============<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
