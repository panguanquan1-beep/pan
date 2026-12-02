<?php
// 宠物装备卸宝石（npc=宠物装备栏行ID_镶嵌记录ID_宠物ID），回到宠物装备详情
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
require_once __DIR__ . '/../../lib/PetSystem.php';
require_once __DIR__ . '/../../lib/PetEquipSystem.php';

$p = explode('_', (string)$npcc);
$cwRowId = isset($p[0]) ? (int)$p[0] : 0;
$gemRecId = isset($p[1]) ? (int)$p[1] : 0;
$petId = (count($p) >= 3) ? implode('_', array_slice($p, 2)) : '';
$ivTopMsg = '';
if (page_lock()) {
    if ($cwRowId > 0 && $gemRecId > 0 && $petId !== '') {
        $res = PetEquipSystem::unsocketGem((int)$wjid, $petId, $cwRowId, $gemRecId);
        $ivTopMsg = ($res === true) ? "宝石已卸下，放回背包！<br/>" : iv_h($res) . "！<br/>";
    } else {
        $ivTopMsg = "卸下失败！参数错误。<br/>";
    }
    page_unlock();
}

// 回到宠物装备详情 xy367（npc = 装备ID_宠物装备栏行ID_宠物ID）
$__pe = ($cwRowId > 0 && $petId !== '') ? PetEquipSystem::piece((int)$wjid, $petId, $cwRowId) : null;
$npcc = ($__pe ? (int)$__pe['zbid'] : 0) . '_' . $cwRowId . '_' . $petId;
include("./template/xy367.php");
