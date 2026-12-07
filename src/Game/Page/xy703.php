<?php

$fen = isset($_GET['bagcat']) ? max(0, (int) $_GET['bagcat']) : 0;
$bao = \Hxxy\Player\BagService::kai();
$zhuang = (new \Hxxy\Module\Equip\EquipmentService($bao))->ruKou((int) $wjid, (int) $npcc);
if ($zhuang !== null) {
    $jieguo = $zhuang->chengYong($fen, ($_GET['from'] ?? '') === 'equipment');
} else {
    $jieguo = $bao->useItem((int) $wjid, (int) $npcc, (int) ($_GET['ipick'] ?? 0), $fen);
}

if ($jieguo->zhengYe) {
    echo $jieguo->html;
    return;
}

if (!function_exists('cmd_link')) {
    require_once __DIR__ . '/../Front/helpers.php';
}
require_once __DIR__ . '/../Battle/battle_return.php';

$lian = static function (string $wen, int $yehao, int $npc = 0, string $ewai = ''): string {
    global $wjid, $a1;
    $hao = cmd_link($yehao, $npc);
    $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
    $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');

    return "<a href='xy.php?uid={$di}&&cmd={$hao}&&sid={$hui}{$ewai}'>{$wen}</a>";
};
$ewai = '';
if (isset($_GET['pg']) && (int) $_GET['pg'] > 1) {
    $ewai .= '&&pg=' . (int) $_GET['pg'];
}
if (isset($_GET['bagcat']) && (int) $_GET['bagcat'] > 0) {
    $ewai .= '&&bagcat=' . (int) $_GET['bagcat'];
}
$wen = $jieguo->html;
foreach ($jieguo->picks as $xuan) {
    $wen .= $lian(htmlspecialchars($xuan['name'], ENT_QUOTES, 'UTF-8'), 703, (int) $npcc, $ewai . '&&ipick=' . (int) $xuan['id']) . '<br/>';
}
if ($jieguo->picks !== [] && !str_contains($wen, '请选择要召唤的物品')) {
    $wen = '请选择要召唤的物品：<br/>' . $wen;
}

if ($jieguo->next === 0) {
    echo $wen;
    echo '----------<br/>';
    echo $lian('返回列表', 701, 0, $ewai) . '<br/>';
    $huiYou = br_target();
    echo $lian('返回游戏', (int) $huiYou['page'], (int) $huiYou['npc']) . '<br/>';
    return;
}
if ($jieguo->next === 2) {
    echo $wen;
    include __DIR__ . '/xy002.php';
    return;
}

$ivTopMsg = $wen;
$npcc = $jieguo->category;
if ($jieguo->next === 701) {
    $_GET['bagcat'] = (string) ($jieguo->category > 0 ? $jieguo->category : $fen);
}
$xia = $jieguo->next === 709
    ? dirname(__DIR__, 3) . '/src/Module/Equip/pages/equip_bar.php'
    : dirname(__DIR__, 3) . '/src/Player/pages/bag_list.php';
include $xia;
