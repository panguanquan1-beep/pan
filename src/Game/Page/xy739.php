<?php

$ye = \Hxxy\Player\BagService::kai()->huiYe((int) $wjid, (string) $npcc);
if (!function_exists('cmd_link')) {
    require_once __DIR__ . '/../Front/helpers.php';
}
if (!function_exists('fmt_silver')) {
    require_once __DIR__ . '/../Front/helpers.php';
}

$lian = static function (string $wen, int $yehao, string $npc): string {
    global $wjid, $a1;
    $hao = cmd_link($yehao, $npc);
    $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
    $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');

    return "<a href='xy.php?uid={$di}&&cmd={$hao}&&sid={$hui}'>{$wen}</a>";
};

if ($ye->notice !== '') {
    echo $ye->notice;
}
echo '你身上有银两:' . fmt_silver($ye->silver) . '<br/>';
echo '负重:' . htmlspecialchars($ye->used, ENT_QUOTES, 'UTF-8') . '/' . htmlspecialchars($ye->cap, ENT_QUOTES, 'UTF-8') . '<br/>';
echo '十分钟内卖掉的东西可以原价买回：<br/>';
$hao = 0;
foreach ($ye->rows as $hang) {
    $hao++;
    $wen = $hao . '.' . $hang['nameHtml'] . 'x' . htmlspecialchars($hang['qty'], ENT_QUOTES, 'UTF-8')
        . '(' . fmt_silver($hang['price']) . ' ' . htmlspecialchars($hang['note'], ENT_QUOTES, 'UTF-8') . ')';
    echo $wen . ' ' . $lian('买回', 739, $hang['npc']) . '<br/>';
}
if ($ye->empty !== '') {
    echo $ye->empty;
}
echo '----------<br/>';
if ($ye->shopKey !== '') {
    echo $lian('返回商店', 736, $ye->shopKey) . '<br/>';
}
echo $lian('返回游戏', 2, '0') . '<br/>';
