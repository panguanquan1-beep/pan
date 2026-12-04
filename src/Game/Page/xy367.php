<?php
// 宠物装备详情（对齐玩家物品详情 xy702）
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
include_once "./Front/helpers.php";
include_once "./Item/item_view.php";

$__cw_need_unlock = 0;
if (!isset($zsspd) || (int)$zsspd !== 1) {
    $ininalock = $wjid . "_lock" . ".txt";
    include "./State/zsini.php";
    $__cw_need_unlock = 1;
}
if (isset($zsspd) && (int)$zsspd === 1) {
    $arr = explode('_', (string)$npcc);
    $zbId = isset($arr[0]) ? (int)$arr[0] : 0;
    $cwRowId = isset($arr[1]) ? (int)$arr[1] : 0;
    $petId = (count($arr) >= 3) ? implode('_', array_slice($arr, 2)) : '';
    $npcEq = $zbId . '_' . $cwRowId . '_' . $petId;

    $e = ($cwRowId > 0 && $petId !== '') ? PetEquipSystem::piece((int)$wjid, $petId, $cwRowId) : null;
    if (!$e) {
        echo "<font color=red>宠物有误或者宠物装备有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
    } else {
        if (!empty($ivTopMsg)) echo $ivTopMsg;
        $pi = isset($e['player_item_id']) ? (int)$e['player_item_id'] : 0;
        $r = ($pi > 0) ? ItemDb::row($wjid, $pi) : null;
        if ($r && ItemDb::restoreHoles($r)) {
            $r = ItemDb::row($wjid, $pi);
        }
        $d = null;
        if ($r) {
            $d = ItemDb::def($r['item_id']);
        }
        if (!$d) {
            $itemId = $r ? (int)$r['item_id'] : (int)$e['zbid'];
            $d = $itemId > 0 ? ItemDb::def($itemId) : null;
        }

        if ($r && $d) {
            $isEq = (int)$d['category_id'] === 1;
            echo iv_name($r, false) . "<br/>";
            if (!empty($d['image'])) echo "<img src=\"" . iv_h($d['image']) . "\" alt=\"" . iv_h($d['name']) . "\"/><br/>";
            echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>";
            echo iv_bind_prefix($d) . $d['description'] . "<br/>";
            if ($d['extra_desc'] !== '') echo nl2br($d['extra_desc']) . "<br/>";
            if (!empty($d['req_class'])) echo "装备职业：" . str_replace(' ', '&nbsp;', iv_h($d['req_class'])) . "<br/>";
            if ($isEq) echo "宝石孔：" . (int)$r['holes'] . "<br/>";
            echo iv_attr_lines($d['id'], $r);
            if ($d['extra_lines'] !== '') echo nl2br($d['extra_lines']) . "<br/>";
            if ((int)$d['level_req'] > 1 || $isEq) echo "需要等级" . (int)$d['level_req'] . "级<br/>";
            echo "重量:" . (int)$d['weight'] . "<br/>";
            if ($isEq) {
                echo "已经穿上的装备，卸到背包后查看物品详情，将会自动获得打孔记录！<br/>";
                $gems = ItemDb::gems($r['id']);
                if ($gems) {
                    echo "已镶嵌物品:<br/>";
                    foreach ($gems as $i => $g) {
                        // 卸下后回到本页（页面 834 = 宠物装备卸宝石）
                        echo ($i + 1) . '. ' . iv_name($g, false) . " | " . iv_link('卸下', 834, $cwRowId . '_' . $g['id'] . '_' . $petId) . "<br/>";
                    }
                }
                if (ItemDb::freeHoles($r) > 0) {
                    // 832 = 选择镶物，835 = 自动镶嵌；操作后都回到本页
                    echo iv_link('镶嵌物品', 832, $cwRowId . '_' . $petId) . "<br/>";
                    echo iv_link('自动镶嵌', 835, $cwRowId . '_' . $petId) . "<br/>";
                }
            }
        } elseif ($d) {
            $nm = (!empty($e['name'])) ? $e['name'] : $d['name'];
            echo iv_h($nm) . "<br/>";
            if (!empty($d['image'])) echo "<img src=\"" . iv_h($d['image']) . "\" alt=\"" . iv_h($d['name']) . "\"/><br/>";
            echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>";
            echo iv_bind_prefix($d) . $d['description'] . "<br/>";
            if ($d['extra_desc'] !== '') echo nl2br($d['extra_desc']) . "<br/>";
            if (!empty($d['req_class'])) echo "装备职业：" . str_replace(' ', '&nbsp;', iv_h($d['req_class'])) . "<br/>";
            echo iv_attr_lines($d['id'], null, true);
            if ($d['extra_lines'] !== '') echo nl2br($d['extra_lines']) . "<br/>";
            if ((int)$d['level_req'] > 1) echo "需要等级" . (int)$d['level_req'] . "级<br/>";
            echo "重量:" . (int)$d['weight'] . "<br/>";
        } else {
            $nm = (!empty($e['name'])) ? $e['name'] : ('装备' . $e['zbid']);
            echo "<font color=black>" . PetSystem::h($nm) . "</font><br/>";
        }

        echo cmd_a('卸下', 374, $npcEq) . "<br/>";
        echo "----------<br/>";
        echo cmd_a('返回上级', 366, $petId) . "<br/>";
        echo cmd_a('返回宠物', 362, $petId) . "<br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
    }
}
if ($__cw_need_unlock) {
    include "./State/jsini.php";
}
