<?php

$ye = \Hxxy\Player\BagService::kai()->pin((int) $wjid, (string) $npcc);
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

if (!$ye->found) {
    echo ($ye->sell ? '没有这件东西！' : '没有这个商品！') . '<br/>';
    if ($ye->shopKey !== '') {
        echo $lian('返回商店', 736, $ye->sell ? 'mai_' . $ye->shopKey : $ye->shopKey) . '<br/>';
    }
    echo $lian('返回游戏', 2, '0') . '<br/>';
    return;
}

echo $ye->nameHtml . '<br/>';
echo '道具类别:' . htmlspecialchars($ye->typeText, ENT_QUOTES, 'UTF-8') . '<br/>';
echo $ye->bindPrefix . htmlspecialchars($ye->description, ENT_QUOTES, 'UTF-8') . '<br/>';
if ($ye->extraDesc !== '') {
    echo nl2br(htmlspecialchars($ye->extraDesc, ENT_QUOTES, 'UTF-8')) . '<br/>';
}
if ($ye->attrHtml !== '') {
    echo $ye->attrHtml;
}
if ($ye->levelReq > 1 || $ye->categoryId === 1) {
    echo '需要等级' . $ye->levelReq . '级<br/>';
}
echo '重量:' . $ye->weight . '<br/>';
if ($ye->reason !== '') {
    echo $ye->reason;
} else {
    echo ($ye->sell ? '卖店价:' : '价格:') . fmt_silver($ye->price) . '<br/>';
    if ($ye->sell) {
        if ($ye->allNpc !== '') {
            echo $lian('全部卖出', 738, $ye->allNpc) . '<br/>';
        }
        $anniu = '卖出';
    } else {
        echo $lian('购买+5', 738, $ye->quickBase . '_5') . ' '
            . $lian('购买+10', 738, $ye->quickBase . '_10') . ' '
            . $lian('购买+20', 738, $ye->quickBase . '_20') . '<br/>';
        $anniu = '购买';
    }
    $fid = cmd_link(738, $ye->formNpc);
    $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
    $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');
    echo "<form action='xy.php?uid={$di}&&cmd={$fid}&&sid={$hui}' method='post'><input name='count' type='text' value='1'/><br/><input name='submit' type='submit' value='{$anniu}'/></form>";
}
echo '----------<br/>';
echo $lian('返回商店', 736, $ye->sell ? 'mai_' . $ye->shopKey : $ye->shopKey) . '<br/>';
echo $lian('返回游戏', 2, '0') . '<br/>';
