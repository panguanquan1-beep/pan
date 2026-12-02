<?php

/** @var \Hxxy\Module\Forge\JingLianYe $ye */
/** @var \Hxxy\View\Lian $lian */
/** @var string $ewai */
if (!$ye->neng) {
    echo '该物品不能精炼！<br/>';
    echo '----------<br/>';
    echo $lian->jiu('返回列表', 701, 0, $ewai) . '<br/>';
    echo $lian->jiu('我的装备', 709, 0) . '<br/>';
    echo $lian->jiu('返回游戏', 2, 0, '', '0') . '<br/>';
    return;
}
echo $ye->mingHtml . '<br/>当前精炼等级:' . $ye->deng . '<br/>';
if ($ye->man) {
    echo '已达到最高精炼等级！<br/>';
} else {
    $duan = [];
    foreach ($ye->cai as $c) {
        $duan[] = $c['html'] . 'x' . $c['qty'] . '（你有' . $c['you'] . '）';
    }
    echo '精炼需要' . implode('<br/>', $duan) . '。<br/>';
    echo $lian->jiu('确定精炼', 723, $ye->hangId, $ewai) . '<br/>';
}
echo $lian->jiu('返回物品', 702, $ye->hangId, $ewai) . '<br/>';
echo '----------<br/>';
echo $lian->jiu('返回列表', 701, 0, $ewai) . '<br/>';
echo $lian->jiu('我的装备', 709, 0) . '<br/>';
echo $lian->jiu('返回游戏', 2, 0, '', '0') . '<br/>';
