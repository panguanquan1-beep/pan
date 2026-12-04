<?php
// 宠物装备镶嵌执行（npc=宠物装备栏行ID_宝石物品行ID_数量_宠物ID），回到宠物装备详情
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
$gemRowId = isset($p[1]) ? (int)$p[1] : 0;
$qty = isset($p[2]) ? max(1, (int)$p[2]) : 1;
$petId = (count($p) >= 4) ? implode('_', array_slice($p, 3)) : '';
$ivTopMsg = '';
if (page_lock()) {
    if ($cwRowId > 0 && $gemRowId > 0 && $petId !== '') {
        $res = PetEquipSystem::socketGem((int)$wjid, $petId, $cwRowId, $gemRowId, $qty);
        $ivTopMsg = is_int($res) ? "镶嵌成功！共镶入" . $res . "个<br/>" : iv_h($res) . "！<br/>";
    } else {
        $ivTopMsg = "镶嵌失败！参数错误。<br/>";
    }
    page_unlock();
}

// 回到宠物装备详情 xy367（npc = 装备ID_宠物装备栏行ID_宠物ID）
$__pe = ($cwRowId > 0 && $petId !== '') ? PetEquipSystem::piece((int)$wjid, $petId, $cwRowId) : null;
$npcc = ($__pe ? (int)$__pe['zbid'] : 0) . '_' . $cwRowId . '_' . $petId;
include("./template/xy367.php");
