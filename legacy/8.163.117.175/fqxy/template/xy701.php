<?php

$ye = \Hxxy\Player\BagService::kai()->du((int) $wjid, $_GET, $_POST);
if (!empty($ivTopMsg)) {
    echo $ivTopMsg;
}

if (!function_exists('cmd_link')) {
    require_once __DIR__ . '/../core/helpers.php';
}

$lian = static function (string $wen, int $yehao, int $npc = 0, string $ewai = ''): string {
    global $wjid, $a1;
    $hao = cmd_link($yehao, $npc);
    $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
    $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');

    return "<a href='xy.php?uid={$di}&&cmd={$hao}&&sid={$hui}{$ewai}'>{$wen}</a>";
};

echo '银两:' . htmlspecialchars($ye->silverText, ENT_QUOTES, 'UTF-8') . '<br/>';
echo '负重:' . $ye->bagWeight . '/' . $ye->bagCap . '<br/>';
echo '仓库:' . $ye->warehouseWeight . '/' . $ye->warehouseCap . '<br/>';

$biaoqian = [];
if ($ye->category !== 0) {
    $biaoqian[] = $lian('全部', 701, 0, '&&bagcat=0');
}
foreach (\Hxxy\Player\BagService::fenleiShunxu() as $hao) {
    if ($hao === $ye->category || !isset($ye->categories[$hao])) {
        continue;
    }
    $biaoqian[] = $lian(htmlspecialchars($ye->categories[$hao], ENT_QUOTES, 'UTF-8'), 701, $hao);
}
foreach (array_chunk($biaoqian, 3) as $hang) {
    echo implode(' | ', $hang) . '<br/>';
}

$sou = cmd_link(701, $ye->category);
$kw = htmlspecialchars($ye->keyword, ENT_QUOTES, 'UTF-8');
$di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
$huihua = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');
echo "<form action='xy.php?uid={$di}&&cmd={$sou}&&sid={$huihua}' method='post'><input name='kw' type='text' value=\"{$kw}\"/><input name='submit' type='submit' title='物品搜索' value='物品搜索'/></form>";

if ($ye->total === 0) {
    echo '你身上没有任何' . htmlspecialchars($ye->emptyName, ENT_QUOTES, 'UTF-8') . '<br/>';
} else {
    echo '你身上有' . htmlspecialchars($ye->heading, ENT_QUOTES, 'UTF-8') . ':<br/>';
    $qi = ($ye->page - 1) * \Hxxy\Player\BagService::PAGE_SIZE;
    foreach ($ye->items as $i => $wu) {
        $xu = $qi + $i + 1;
        $qian = $wu->onSale() ? '[售]' : '';
        $ewai = $ye->category > 0 ? '&&bagcat=' . $ye->category : '';
        echo $qian
            . $lian($xu . '.' . $wu->label() . ' x' . $wu->qtyText(), 702, $wu->id, $ewai)
            . ' '
            . $lian('使用', 703, $wu->id, $ewai)
            . '<br/>';
    }
    if ($ye->pages > 1) {
        $dao = [$lian('首页', 701, $ye->category, '&&pg=1')];
        if ($ye->page > 1) {
            $dao[] = $lian('上.页', 701, $ye->category, '&&pg=' . ($ye->page - 1));
        }
        if ($ye->page < $ye->pages) {
            $dao[] = $lian('下.页', 701, $ye->category, '&&pg=' . ($ye->page + 1));
        }
        $dao[] = $lian('末页', 701, $ye->category, '&&pg=' . $ye->pages);
        echo implode(' ', $dao) . '<br/>';
    }
}

echo $lian('挂牌物品列表', 714, 0) . '<br/>';
echo '----------<br/>';
echo $lian('我的装备', 709, 0) . '<br/>';
echo $lian('我的状态', 11, 0) . '<br/>';
echo 'Y币赞助<br/>';
require_once __DIR__ . '/../wj/battle_return.php';
$hui = br_target();
echo $lian('返回游戏', (int) $hui['page'], (int) $hui['npc'], '') . '<br/>';
