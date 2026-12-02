<?php

/** @var \Hxxy\Player\ItemXiang $ye */
/** @var \Hxxy\View\Lian $lian */
/** @var string $tiShi */
/** @var array{page:int,npc:mixed} $huiYou */
$e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$fanHui = static function () use ($lian, $huiYou): string {
    return $lian->a('返回游戏', (int) ($huiYou['page'] ?? 2), (int) ($huiYou['npc'] ?? 0));
};
?><?= $tiShi !== '' ? $tiShi : '' ?><?php if ($ye->worn) {
    echo $lian->a('[我的装备]', 709, 0) . '<br/>';
} ?>[我的物品]<br/><?php if (!$ye->exists) { ?>物品不存在！<br/>----------<br/><?= $lian->a('返回列表', 701, 0, $ye->contextExtra) ?><br/><?= $lian->a('我的装备', 709, 0) ?><br/><?= $fanHui() ?><br/><?php return; } ?><?= $ye->nameHtml ?><br/><?php if ($ye->listing) { ?>销售价格:<?= $e($ye->listPriceText) ?><br/><?= $lian->a('撤消销售', 720, $ye->id) ?><br/><?= $lian->a($ye->locked ? '物品解锁' : '物品上锁', 708, $ye->id, $ye->contextExtra) ?><br/><?php } elseif ($ye->fromWarehouse && $ye->warehouse) {
    if ($ye->locked) {
        echo '物品已上锁，不能取出<br/>';
    } else {
        echo $lian->a('取出', 729, $ye->id . '_' . $ye->warehouseCategory) . '<br/>';
    }
} elseif (!$ye->worn) {
    if ($ye->fromDeposit && $ye->bag) {
        if ($ye->locked) {
            echo '物品已上锁，不能存入仓库<br/>';
        } else {
            echo $lian->a('存入全部', 728, $ye->id . '_' . $ye->warehouseCategory . '_all') . '<br/>';
        }
    }
    if ($ye->batchUse) {
        echo $lian->a('批量使用', 706, $ye->id, $ye->contextExtra) . '<br/>';
    }
    echo $lian->a('使用', 703, $ye->id, $ye->contextExtra)
        . ' ' . $lian->a('丢弃', 704, $ye->id, $ye->contextExtra)
        . ' ' . $lian->a('丢弃全部', 705, $ye->id, $ye->contextExtra)
        . '<br/>';
    echo $lian->a('挂出销售', 712, $ye->id, $ye->contextExtra) . '<br/>';
    echo $lian->a($ye->locked ? '物品解锁' : '物品上锁', 708, $ye->id, $ye->contextExtra) . '<br/>';
    if ($ye->canRefine) {
        echo $lian->a('装备精炼', 713, $ye->id, $ye->contextExtra) . '<br/>';
    }
}
if ($ye->image !== '') {
    echo '<img src="' . $e($ye->image) . '" alt="' . $e($ye->imageAlt) . '"/><br/>';
} ?>道具类别:<?= $e($ye->typeText) ?><br/><?= $ye->bindPrefix . $ye->description ?><br/><?php if ($ye->extraDesc !== '') {
    echo nl2br($ye->extraDesc) . '<br/>';
}
if ($ye->reqClass !== '') {
    echo '装备职业：' . str_replace(' ', '&nbsp;', $e($ye->reqClass)) . '<br/>';
}
if ($ye->isEquip) {
    if ($ye->xinfaPunch) {
        echo $lian->a('心法打孔+20', 796, $ye->id, $ye->contextExtra) . '<br/>';
    }
    $da = '';
    if ($ye->showSuperPunch) {
        $da .= $lian->a('[活动]超级打孔（限免2）', 719, $ye->id, $ye->contextExtra);
    }
    if ($ye->showPunch) {
        $da .= $lian->a('打孔+1', 715, $ye->id, $ye->contextExtra);
    }
    echo '宝石孔：' . $ye->holes . $da . '<br/>';
}
echo $ye->attrHtml;
if ($ye->extraLines !== '') {
    echo nl2br($ye->extraLines) . '<br/>';
}
if ($ye->levelReq > 1 || $ye->isEquip) {
    echo '需要等级' . $ye->levelReq . '级<br/>';
} ?>重量:<?= $ye->weight ?><br/><?php if ($ye->isEquip) {
    if (!$ye->listing && !$ye->fromWarehouse) {
        echo '已经穿上的装备，卸到背包后查看物品详情，将会自动获得打孔记录！<br/>';
    }
    if ($ye->gems !== []) {
        echo '已镶嵌物品:<br/>';
        foreach ($ye->gems as $shi) {
            echo $lian->a($shi['n'] . '. ' . $shi['html'], 790, $shi['gemItemId']);
            if (!$ye->fromWarehouse) {
                echo ' | ' . $lian->a('卸下', 716, $ye->id . '_' . $shi['id']);
            }
            echo '<br/>';
        }
    }
    if ($ye->worn && $ye->freeHoles > 0) {
        echo $lian->a('镶嵌物品', 717, $ye->id) . '<br/>' . $lian->a('自动镶嵌', 724, $ye->id) . '<br/>';
    }
} ?>----------<br/><?php if ($ye->worn) {
    echo $lian->a('返回上级', 709, 0) . '<br/>';
} elseif ($ye->listing) {
    echo $lian->a('挂牌物品列表', 714, 0) . '<br/>';
} elseif ($ye->fromWarehouse && $ye->warehouse) {
    echo $lian->a('返回仓库', 726, $ye->warehouseCategory, $ye->pageExtra) . '<br/>';
} elseif ($ye->fromDeposit && $ye->bag) {
    echo $lian->a('返回存入列表', 727, $ye->warehouseCategory, $ye->pageExtra) . '<br/>';
    echo $lian->a('返回仓库', 726, $ye->warehouseCategory) . '<br/>';
} else {
    echo $lian->a('返回列表', 701, 0, $ye->contextExtra) . '<br/>';
    echo $lian->a('我的装备', 709, 0) . '<br/>';
}
echo $fanHui() . '<br/>';
