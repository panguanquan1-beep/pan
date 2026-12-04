<?php
// 宠物装备 10 栏（对照截图 5）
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
    $petId = (string)$npcc;
    $ini = PetSystem::loadIni($wjid);
    if ($petId == "" || !PetSystem::validPet($ini, $petId)) {
        echo "<font color=red>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        if ($__cw_need_unlock) include "./State/jsini.php";
        return;
    }
    $name = PetSystem::displayName($ini, $petId);
    echo "<font color=black>[" . $name . "的装备]</font><br/>";

    $slots = PetEquipSystem::petSlots();
    $equipped = PetEquipSystem::equipped($wjid, $petId);
    $bySlot = array();
    $eqRows = array();
    foreach ($equipped as $e) {
        $fl = (int)$e['zbfl'];
        $bySlot[$fl] = $e;
        if (!empty($e['set_id'])) $eqRows[] = $e;
    }
    foreach ($slots as $sid => $sname) {
        echo "<font color=black>" . PetSystem::h($sname) . ":</font>";
        if (isset($bySlot[$sid])) {
            $e = $bySlot[$sid];
            $en = isset($e['name']) && $e['name'] !== '' ? $e['name'] : ('装备' . $e['zbid']);
            $npcEq = $e['zbid'] . '_' . $e['id'] . '_' . $petId;
            echo cmd_a(PetSystem::h($en), 367, $npcEq);
            echo " | ";
            echo cmd_a('卸下', 374, $npcEq);
            echo "<br/>";
        } else {
            echo cmd_a('使用', 372, $sid . '_' . $petId);
            echo "<br/>";
        }
    }
    echo "<font color=black>--------</font><br/>";
    if ($eqRows && class_exists('ItemDb', false)) {
        foreach (ItemDb::setStatus($eqRows) as $st) {
            echo "<font color=black>" . PetSystem::h(ItemDb::setLine($st)) . "</font><br/>";
        }
    }
    echo cmd_a('返回宠物', 362, $petId) . "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
}
if ($__cw_need_unlock) {
    include "./State/jsini.php";
}
