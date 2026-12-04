<?php
// 物品上锁/解锁（上锁后不能使用、丢弃、出售）
include_once("./Item/item_view.php");
$r = ItemDb::row($wjid, $npcc);
if ($r) {
    ItemDb::setLocked($wjid, $r['id'], !$r['locked']);
    echo ($r['locked'] ? "物品已解锁！" : "物品已上锁！") . "<br/>";
    echo iv_link('返回物品', 702, $r['id'], iv_context_extra()) . "<br/>";
} else echo "物品不存在！<br/>";
echo iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
