<?php

/** @var \Hxxy\Player\BagYe $ye */
/** @var list<array{wen:string,ye:int,npc:int,ewai:string}> $biaoQian */
/** @var \Hxxy\View\Lian $lian */
/** @var string $tiShi */
/** @var int $meiYe */
$e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
?><?= $tiShi !== '' ? $tiShi : '' ?>银两:<?= $e($ye->silverText) ?><br/>负重:<?= $ye->bagWeight ?>/<?= $ye->bagCap ?><br/>仓库:<?= $ye->warehouseWeight ?>/<?= $ye->warehouseCap ?><br/><?php foreach (array_chunk($biaoQian, 3) as $hang) {
    $pian = [];
    foreach ($hang as $t) {
        $pian[] = $lian->a($e((string) $t['wen']), $t['ye'], $t['npc'], (string) $t['ewai']);
    }
    echo implode(' | ', $pian) . '<br/>';
} ?><form action='<?= $lian->diZhi(701, $ye->category) ?>' method='post'><input name='kw' type='text' value="<?= $e($ye->keyword) ?>"/><input name='submit' type='submit' title='物品搜索' value='物品搜索'/></form><?php if ($ye->total === 0) { ?>你身上没有任何<?= $e($ye->emptyName) ?><br/><?php } else { ?>你身上有<?= $e($ye->heading) ?>:<br/><?php
    $qi = ($ye->page - 1) * $meiYe;
    foreach ($ye->items as $i => $wu) {
        $xu = $qi + $i + 1;
        $qian = $wu->onSale() ? '[售]' : '';
        $ewai = $ye->category > 0 ? '&&bagcat=' . $ye->category : '';
        echo $qian
            . $lian->a($xu . '.' . $wu->label() . ' x' . $wu->qtyText(), 702, $wu->id, $ewai)
            . ' '
            . $lian->a('使用', 703, $wu->id, $ewai)
            . '<br/>';
    }
    if ($ye->pages > 1) {
        $dao = [$lian->a('首页', 701, $ye->category, '&&pg=1')];
        if ($ye->page > 1) {
            $dao[] = $lian->a('上.页', 701, $ye->category, '&&pg=' . ($ye->page - 1));
        }
        if ($ye->page < $ye->pages) {
            $dao[] = $lian->a('下.页', 701, $ye->category, '&&pg=' . ($ye->page + 1));
        }
        $dao[] = $lian->a('末页', 701, $ye->category, '&&pg=' . $ye->pages);
        echo implode(' ', $dao) . '<br/>';
    }
} ?><?php
echo $lian->a('挂牌物品列表', 714, 0) . '<br/>';
echo '----------<br/>';
echo $lian->a('我的装备', 709, 0) . '<br/>';
echo $lian->a('我的状态', 11, 0) . '<br/>';
echo 'Y币赞助<br/>';
echo (isset($huiYou) && is_array($huiYou)
    ? $lian->a('返回游戏', (int) $huiYou['page'], (int) $huiYou['npc'])
    : $lian->fanHui()) . '<br/>';
