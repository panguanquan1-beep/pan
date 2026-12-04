<?php
// 宠物装备镶嵌：选择背包里的镶物（npc=宠物装备栏行ID_宠物ID）
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");
class_exists('PetSystem');
if (!class_exists('PetEquipSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PetEquipSystem');
}

$p = explode('_', (string)$npcc);
$cwRowId = isset($p[0]) ? (int)$p[0] : 0;
$petId = (count($p) >= 2) ? implode('_', array_slice($p, 1)) : '';
$e = ($cwRowId > 0 && $petId !== '') ? PetEquipSystem::piece((int)$wjid, $petId, $cwRowId) : null;
$r = ($e && (int)$e['player_item_id'] > 0) ? ItemDb::row($wjid, (int)$e['player_item_id']) : null;
if (!$r || (int)$r['category_id'] !== 1) {
    echo "宠物装备不存在！<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    return;
}
$npcBack = (int)$e['zbid'] . '_' . $cwRowId . '_' . $petId;
$side = ItemDb::gemSide($r);
echo "请选择要镶嵌到宠物装备(" . $side . ")的物品:<br/>";
$gems = ItemDb::gemsForEquip($wjid, $r);
list($from, $to, $nav) = iv_pager(count($gems), 832, $cwRowId . '_' . $petId);
for ($i = $from; $i < $to; $i++) {
    $g = $gems[$i];
    echo iv_link(($i + 1) . ' ' . iv_name($g, false) . ' x' . (int)$g['qty'], 833, $cwRowId . '_' . $g['id'] . '_1_' . $petId) . "<br/>";
    if ((int)$g['qty'] > 1) echo iv_link('镶嵌全部', 833, $cwRowId . '_' . $g['id'] . '_99_' . $petId);
    echo "<br/>";
}
if (!$gems) echo "你身上没有可以镶嵌到" . $side . "的物品<br/>";
echo $nav;
echo "----------<br/>" . iv_link('返回上级', 367, $npcBack) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
