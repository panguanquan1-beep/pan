<?php
// 物品详情（背包/身上/挂牌 统一模板）
include_once("./wp/item_view.php");
include_once("./wj/battle_return.php");
require_once(__DIR__ . "/../../lib/PlayerDb.php");
if (!empty($ivTopMsg)) echo $ivTopMsg;
$r = ItemDb::row($wjid, $npcc);
$worn = $r && $r['location'] === 'equip';
$listing = $r && $r['location'] === 'listing';
if ($worn) echo iv_link('[我的装备]', 709, 0) . "<br/>";
$ivContextExtra = iv_context_extra();
$fromWarehouse = isset($_GET['whfrom']) && (int)$_GET['whfrom'] === 726;
$fromWarehouseDeposit = isset($_GET['whfrom']) && (int)$_GET['whfrom'] === 727;
$warehouseCategory = isset($_GET['whcat']) ? max(0, (int)$_GET['whcat']) : 0;
$warehousePageExtra = isset($_GET['pg']) ? '&&pg=' . max(1, (int)$_GET['pg']) : '';
echo "[我的物品]<br/>";
if (!$r || ($r['location'] === 'warehouse' && !$fromWarehouse)) {
    echo "物品不存在！<br/>";
    iv_footer_detail();
    return;
}
if (ItemDB::restoreHoles($r)) $r = ItemDb::row($wjid, $npcc); 
$d = ItemDb::def($r['item_id']);
$isEq = (int)$d['category_id'] === 1;
echo iv_name($r, false) . "<br/>";
if ($listing) {
    echo "销售价格:" . fmt_silver($r['list_price']) . "<br/>";
    echo iv_link('撤消销售', 720, $r['id']) . "<br/>";
    echo iv_link($r['locked'] ? '物品解锁' : '物品上锁', 708, $r['id'], $ivContextExtra) . "<br/>";
} elseif ($fromWarehouse && $r['location'] === 'warehouse') {
    // 仓库详情只提供取出操作，不显示背包物品的使用、丢弃、出售等操作。
    if (empty($r['locked'])) {
        echo iv_link('取出', 729, $r['id'] . '_' . $warehouseCategory) . "<br/>";
    } else {
        echo "物品已上锁，不能取出<br/>";
    }
} elseif (!$worn) {
    if ($fromWarehouseDeposit && $r['location'] === 'bag') {
        if (empty($r['locked'])) {
            echo iv_link('存入全部', 728, $r['id'] . '_' . $warehouseCategory . '_all') . "<br/>";
        } else {
            echo "物品已上锁，不能存入仓库<br/>";
        }
    }
    if ($d['batch_use']) echo iv_link('批量使用', 706, $r['id'], $ivContextExtra) . "<br/>";
    echo iv_link('使用', 703, $r['id'], $ivContextExtra) . ' ' . iv_link('丢弃', 704, $r['id'], $ivContextExtra) . ' ' . iv_link('丢弃全部', 705, $r['id'], $ivContextExtra) . "<br/>";
    echo iv_link('挂出销售', 712, $r['id'], $ivContextExtra) . "<br/>";
    echo iv_link($r['locked'] ? '物品解锁' : '物品上锁', 708, $r['id'], $ivContextExtra) . "<br/>";
    if ($d['can_refine']) echo iv_link('装备精炼', 713, $r['id'], $ivContextExtra) . "<br/>";
}
if (!empty($d['image'])) echo "<img src=\"" . iv_h($d['image']) . "\" alt=\"" . iv_h($d['name']) . "\"/><br/>";
echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>";
echo iv_bind_prefix($d) . $d['description'] . "<br/>"; // 支持红字
//echo iv_set_desc($d['set_id']);
if ($d['extra_desc'] !== '') echo nl2br($d['extra_desc']) . "<br/>"; // 支持红字
if ($d['req_class']) echo "装备职业：" . str_replace(' ', '&nbsp;', iv_h($d['req_class'])) . "<br/>";
if ($isEq) {
    // ================= 灵气石专属心法打孔 =================
if ((int)$r['slot_id'] === 13 && $r['location'] === 'bag') {
    $xinfa_lv = (int)PlayerDb::get($wjid, 'lingqi_xinfa_lv', '0');
    if ($xinfa_lv > 1) {
        $punched_count = (int)PlayerDb::get($wjid, 'lingqi_punched_count', '0'); 
        $can_punch_times = $xinfa_lv - 1 - $punched_count;
        
        if ($can_punch_times > 0) {
            // 只有一句纯纯的蓝色超链接
            echo iv_link('心法打孔+20', 796, $r['id'], $ivContextExtra) . "<br/>";
        }
    }
}
// =======================================================

    // 原版的打孔提示
    $punch = '';
    if (!$worn && !$listing && !$fromWarehouse) {
        if (!ItemDb::superPunchUsed($r['id'])) $punch .= iv_link('[活动]超级打孔（限免2）', 719, $r['id'], $ivContextExtra);
        if (ItemDb::nextPunchTool($r['id'])) $punch .= iv_link('打孔+1', 715, $r['id'], $ivContextExtra);
    }
    echo "宝石孔：" . (int)$r['holes'] . $punch . "<br/>";
}
echo iv_attr_lines($d['id'], $r);
if ($d['extra_lines'] !== '') echo nl2br($d['extra_lines']) . "<br/>"; // 支持红字
if ((int)$d['level_req'] > 1 || $isEq) echo "需要等级" . (int)$d['level_req'] . "级<br/>";
echo "重量:" . (int)$d['weight'] . "<br/>";
if ($isEq) {
    if (!$listing && !$fromWarehouse) echo "已经穿上的装备，卸到背包后查看物品详情，将会自动获得打孔记录！<br/>";
    $gems = ItemDb::gems($r['id']);
    if ($gems) {
        echo "已镶嵌物品:<br/>";
        foreach ($gems as $i => $g) {
            echo iv_link(($i+1) . '. ' . iv_name($g, false), 790, $g['gem_item_id']);
            if (!$fromWarehouse) echo " | " . iv_link('卸下', 716, $r['id'].'_'.$g['id']);
            echo "<br/>";
        }
    }
    if ($worn && ItemDB::freeHoles($r) > 0) {
        echo iv_link('镶嵌物品', 717, $r['id']) . '<br/>' . iv_link('自动镶嵌', 724, $r['id']) . "<br/>";
    }
}
if ($worn) {
    echo "----------<br/>" . iv_link('返回上级', 709, 0) . "<br/>" . br_iv_link('') . "<br/>";
} elseif ($listing) {
    echo "----------<br/>" . iv_link('挂牌物品列表', 714, 0) . "<br/>" . br_iv_link('') . "<br/>";
} elseif ($fromWarehouse && $r['location'] === 'warehouse') {
    // 从726仓库列表进入详情时，返回原分类和原分页。
    echo "----------<br/>";
    echo iv_link('返回仓库', 726, $warehouseCategory, $warehousePageExtra) . "<br/>";
    echo br_iv_link('0') . "<br/>";
} elseif ($fromWarehouseDeposit && $r['location'] === 'bag') {
    // 从727存入列表进入详情时，返回原分类和原分页，不跳回普通背包701。
    echo "----------<br/>";
    echo iv_link('返回存入列表', 727, $warehouseCategory, $warehousePageExtra) . "<br/>";
    echo iv_link('返回仓库', 726, $warehouseCategory) . "<br/>";
    echo br_iv_link('0') . "<br/>";
} else {
    // 使用引擎自带的底部返回
    iv_footer_detail();
}
?>