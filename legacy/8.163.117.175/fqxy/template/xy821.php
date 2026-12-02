<?php
// 给宠物使用物品：背包列表（仅已有宠物使用效果的物品可点）
require_once __DIR__ . '/../../lib/PetSystem.php';
require_once __DIR__ . '/../../lib/ItemDb.php';
include_once "./core/helpers.php";
include_once "./wp/item_view.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $petId = (string)$npcc;
    $ini = PetSystem::loadIni($wjid);
    if (!PetSystem::validPet($ini, $petId)) {
        echo "<font color=black>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    echo "<font color=black>请选择你要给宠物使用的物品：</font><br/>";
    $list = ItemDb::bagList($wjid, 0, 'bag', false);
    $total = count($list);
    $per = 10;
    $pages = max(1, (int)ceil(($total > 0 ? $total : 1) / $per));
    $pg = isset($_GET['pg']) ? max(1, min($pages, (int)$_GET['pg'])) : 1;
    $from = ($pg - 1) * $per;
    $sto = min($from + $per, $total);
    for ($i = $from; $i < $sto; $i++) {
        $r = $list[$i];
        $label = ($i + 1) . '.' . $r['name'] . 'x' . iv_qty($r['qty']);
        if (PetSystem::isPetUseItem($r)) {
            echo cmd_a($label, 822, ((int)$r['id']) . '|' . $petId) . "<br/>";
        } else {
            echo "<font color=black>" . PetSystem::h($label) . "</font><br/>";
        }
    }
    if ($pages > 1) {
        $nav = array();
        if ($pg < $pages) {
            $nav[] = iv_link('下页', 821, $petId, '&&pg=' . ($pg + 1));
            $nav[] = iv_link('末页', 821, $petId, '&&pg=' . $pages);
        }
        if ($pg > 1) {
            // 首页不显示上页；非首页必要时也可只显示截图中的下页/末页
        }
        if ($nav) echo implode(' ', $nav) . "<br/>";
    }
    echo cmd_a('返回上级', 362, $petId) . "<br/>";
}
include "./ini/jsini.php";
