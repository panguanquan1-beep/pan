<?php

$jieguo = \Hxxy\Player\BagService::kai()->dropItem((int) $wjid, (int) $npcc, (int) $cmdd === 705, $_GET);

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

if ($jieguo->confirm) {
    echo '<font color="red">请确认是否丢弃：</font><br/>';
    echo $jieguo->nameHtml . ' × ' . htmlspecialchars($jieguo->qtyText, ENT_QUOTES, 'UTF-8') . '<br/>';
    $yeHao = $jieguo->all ? 705 : 704;
    if ($jieguo->all) {
        echo '丢弃全部后，该格物品将全部消失，无法找回。<br/>';
        echo $lian('确认丢弃全部', $yeHao, $jieguo->rowId, '&&confirm=1&&token=' . $jieguo->token . $ewai) . '<br/>';
    } else {
        echo '本次只丢弃1个，剩余数量会保留。<br/>';
        echo $lian('确认丢弃', $yeHao, $jieguo->rowId, '&&confirm=1&&token=' . $jieguo->token . $ewai) . '<br/>';
    }
    echo $lian('取消，返回物品详情', 702, $jieguo->rowId, $ewai) . '<br/>';
} else {
    echo $jieguo->html;
}
echo '----------<br/>';
echo $lian('返回列表', 701, 0, $ewai) . '<br/>';
$huiYou = br_target();
echo $lian('返回游戏', (int) $huiYou['page'], (int) $huiYou['npc']) . '<br/>';
