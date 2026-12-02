<?php

/** @var \Hxxy\Module\Forge\BaoShiYe $ye */
/** @var \Hxxy\View\Lian $lian */
/** @var string $ewai */
if (!$ye->you) {
    echo '物品不存在！<br/>';
    echo '----------<br/>';
    echo $lian->jiu('返回列表', 701, 0, $ewai) . '<br/>';
    echo $lian->jiu('我的装备', 709, 0) . '<br/>';
    echo $lian->jiu('返回游戏', 2, 0, '', '0') . '<br/>';
    return;
}
echo '请选择要镶嵌到' . $ye->fang . '的物品:<br/>';
foreach ($ye->lie as $g) {
    echo $lian->jiu($g['xu'] . ' ' . $g['html'] . ' x' . $g['qtyWen'], 718, $ye->zhuangId . '_' . $g['hang'] . '_1') . '<br/>';
    if ($g['duo']) {
        echo $lian->jiu('镶嵌全部', 718, $ye->zhuangId . '_' . $g['hang'] . '_99');
    }
    echo '<br/>';
}
if ($ye->kong) {
    echo '你身上没有可以镶嵌到' . $ye->fang . '的物品<br/>';
}
if ($ye->yeShu > 1) {
    $dao = [$lian->jiu('首页', 717, $ye->zhuangId, '&&pg=1')];
    if ($ye->ye > 1) {
        $dao[] = $lian->jiu('上.页', 717, $ye->zhuangId, '&&pg=' . ($ye->ye - 1));
    }
    if ($ye->ye < $ye->yeShu) {
        $dao[] = $lian->jiu('下.页', 717, $ye->zhuangId, '&&pg=' . ($ye->ye + 1));
    }
    $dao[] = $lian->jiu('末页', 717, $ye->zhuangId, '&&pg=' . $ye->yeShu);
    echo implode(' ', $dao) . '<br/>';
}
echo '----------<br/>';
echo $lian->jiu('返回上级', 702, $ye->zhuangId, $ewai) . '<br/>';
echo $lian->jiu('返回游戏', 2, 0, '', '0') . '<br/>';
