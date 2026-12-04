<?php
// 宠物装备自动镶嵌（npc=宠物装备栏行ID_宠物ID），回到宠物装备详情
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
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
$ivTopMsg = '';
if (page_lock()) {
    if ($cwRowId > 0 && $petId !== '') {
        $names = PetEquipSystem::autoSocketGems((int)$wjid, $petId, $cwRowId);
        foreach ($names as $n) $ivTopMsg .= "自动镶嵌了" . iv_h($n) . "<br/>";
        if (!$names) $ivTopMsg = "没有可以自动镶嵌的物品！<br/>";
    } else {
        $ivTopMsg = "自动镶嵌失败！参数错误。<br/>";
    }
    page_unlock();
}

// 回到宠物装备详情 xy367（npc = 装备ID_宠物装备栏行ID_宠物ID）
$__pe = ($cwRowId > 0 && $petId !== '') ? PetEquipSystem::piece((int)$wjid, $petId, $cwRowId) : null;
$npcc = ($__pe ? (int)$__pe['zbid'] : 0) . '_' . $cwRowId . '_' . $petId;
include("./template/xy367.php");
