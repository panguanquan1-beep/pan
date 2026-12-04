<?php

$ye = \Hxxy\Player\BagService::kai()->dian((int) $wjid, (string) $npcc);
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

if (!empty($ivTopMsg)) {
    echo $ivTopMsg;
}
echo '你身上有银两:' . fmt_silver($ye->silver) . '<br/>';
echo '负重:' . htmlspecialchars($ye->used, ENT_QUOTES, 'UTF-8') . '/' . htmlspecialchars($ye->cap, ENT_QUOTES, 'UTF-8') . '<br/>';
if ($ye->mode === 'sell') {
    echo '请选择你要卖出的物品：<br/>';
} else {
    echo '请选择你要购买的物品：<br/>';
}
$hao = 0;
foreach ($ye->rows as $hang) {
    $hao++;
    $wen = $hao . '.' . $hang['nameHtml'];
    if ($hang['qty'] !== '') {
        $wen .= 'x' . htmlspecialchars($hang['qty'], ENT_QUOTES, 'UTF-8');
    }
    $wen .= '(' . fmt_silver($hang['price']) . ')';
    echo $lian($wen, 737, $hang['npc']) . '<br/>';
}
if ($ye->empty !== '') {
    echo $ye->empty;
}
echo '----------<br/>';
if ($ye->shopKey !== '') {
    if ($ye->mode === 'sell') {
        echo $lian('返回购买', 736, $ye->shopKey) . '<br/>';
    } else {
        echo $lian('卖出物品', 736, 'mai_' . $ye->shopKey) . '<br/>';
        echo $lian('回购', 739, $ye->shopKey) . '<br/>';
    }
}
echo $lian('返回游戏', 2, '0') . '<br/>';
