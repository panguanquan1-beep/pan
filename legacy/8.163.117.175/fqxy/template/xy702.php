<?php

$ye = \Hxxy\Player\BagService::kai()->xiangqing((int) $wjid, (int) $npcc, $_GET);

if (!function_exists('cmd_link')) {
    require_once __DIR__ . '/../core/helpers.php';
}
require_once __DIR__ . '/../wj/battle_return.php';

$lian = static function (string $wen, int $yehao, int|string $npc = 0, string $ewai = ''): string {
    global $wjid, $a1;
    $hao = cmd_link($yehao, $npc);
    $di = htmlspecialchars((string) $wjid, ENT_QUOTES, 'UTF-8');
    $hui = htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8');

    return "<a href='xy.php?uid={$di}&&cmd={$hao}&&sid={$hui}{$ewai}'>{$wen}</a>";
};
$huiYou = br_target();

if (!empty($ivTopMsg)) {
    echo $ivTopMsg;
}
if ($ye->worn) {
    echo $lian('[我的装备]', 709, 0) . '<br/>';
}
echo '[我的物品]<br/>';
if (!$ye->exists) {
    echo '物品不存在！<br/>';
    echo '----------<br/>';
    echo $lian('返回列表', 701, 0, $ye->contextExtra) . '<br/>';
    echo $lian('我的装备', 709, 0) . '<br/>';
    echo $lian('返回游戏', (int) $huiYou['page'], (int) $huiYou['npc']) . '<br/>';
    return;
}

echo $ye->nameHtml . '<br/>';
if ($ye->listing) {
    echo '销售价格:' . htmlspecialchars($ye->listPriceText, ENT_QUOTES, 'UTF-8') . '<br/>';
    echo $lian('撤消销售', 720, $ye->id) . '<br/>';
    echo $lian($ye->locked ? '物品解锁' : '物品上锁', 708, $ye->id, $ye->contextExtra) . '<br/>';
} elseif ($ye->fromWarehouse && $ye->warehouse) {
    if ($ye->locked) {
        echo '物品已上锁，不能取出<br/>';
    } else {
        echo $lian('取出', 729, $ye->id . '_' . $ye->warehouseCategory) . '<br/>';
    }
} elseif (!$ye->worn) {
    if ($ye->fromDeposit && $ye->bag) {
        if ($ye->locked) {
            echo '物品已上锁，不能存入仓库<br/>';
        } else {
            echo $lian('存入全部', 728, $ye->id . '_' . $ye->warehouseCategory . '_all') . '<br/>';
        }
    }
    if ($ye->batchUse) {
        echo $lian('批量使用', 706, $ye->id, $ye->contextExtra) . '<br/>';
    }
    echo $lian('使用', 703, $ye->id, $ye->contextExtra)
        . ' ' . $lian('丢弃', 704, $ye->id, $ye->contextExtra)
        . ' ' . $lian('丢弃全部', 705, $ye->id, $ye->contextExtra)
        . '<br/>';
    echo $lian('挂出销售', 712, $ye->id, $ye->contextExtra) . '<br/>';
    echo $lian($ye->locked ? '物品解锁' : '物品上锁', 708, $ye->id, $ye->contextExtra) . '<br/>';
    if ($ye->canRefine) {
        echo $lian('装备精炼', 713, $ye->id, $ye->contextExtra) . '<br/>';
    }
}
if ($ye->image !== '') {
    $tu = htmlspecialchars($ye->image, ENT_QUOTES, 'UTF-8');
    $ming = htmlspecialchars($ye->imageAlt, ENT_QUOTES, 'UTF-8');
    echo "<img src=\"{$tu}\" alt=\"{$ming}\"/><br/>";
}
echo '道具类别:' . htmlspecialchars($ye->typeText, ENT_QUOTES, 'UTF-8') . '<br/>';
echo $ye->bindPrefix . $ye->description . '<br/>';
if ($ye->extraDesc !== '') {
    echo nl2br($ye->extraDesc) . '<br/>';
}
if ($ye->reqClass !== '') {
    echo '装备职业：' . str_replace(' ', '&nbsp;', htmlspecialchars($ye->reqClass, ENT_QUOTES, 'UTF-8')) . '<br/>';
}
if ($ye->isEquip) {
    if ($ye->xinfaPunch) {
        echo $lian('心法打孔+20', 796, $ye->id, $ye->contextExtra) . '<br/>';
    }
    $da = '';
    if ($ye->showSuperPunch) {
        $da .= $lian('[活动]超级打孔（限免2）', 719, $ye->id, $ye->contextExtra);
    }
    if ($ye->showPunch) {
        $da .= $lian('打孔+1', 715, $ye->id, $ye->contextExtra);
    }
    echo '宝石孔：' . $ye->holes . $da . '<br/>';
}
echo $ye->attrHtml;
if ($ye->extraLines !== '') {
    echo nl2br($ye->extraLines) . '<br/>';
}
if ($ye->levelReq > 1 || $ye->isEquip) {
    echo '需要等级' . $ye->levelReq . '级<br/>';
}
echo '重量:' . $ye->weight . '<br/>';
if ($ye->isEquip) {
    if (!$ye->listing && !$ye->fromWarehouse) {
        echo '已经穿上的装备，卸到背包后查看物品详情，将会自动获得打孔记录！<br/>';
    }
    if ($ye->gems !== []) {
        echo '已镶嵌物品:<br/>';
        foreach ($ye->gems as $shi) {
            echo $lian($shi['n'] . '. ' . $shi['html'], 790, $shi['gemItemId']);
            if (!$ye->fromWarehouse) {
                echo ' | ' . $lian('卸下', 716, $ye->id . '_' . $shi['id']);
            }
            echo '<br/>';
        }
    }
    if ($ye->worn && $ye->freeHoles > 0) {
        echo $lian('镶嵌物品', 717, $ye->id) . '<br/>' . $lian('自动镶嵌', 724, $ye->id) . '<br/>';
    }
}
echo '----------<br/>';
if ($ye->worn) {
    echo $lian('返回上级', 709, 0) . '<br/>';
} elseif ($ye->listing) {
    echo $lian('挂牌物品列表', 714, 0) . '<br/>';
} elseif ($ye->fromWarehouse && $ye->warehouse) {
    echo $lian('返回仓库', 726, $ye->warehouseCategory, $ye->pageExtra) . '<br/>';
} elseif ($ye->fromDeposit && $ye->bag) {
    echo $lian('返回存入列表', 727, $ye->warehouseCategory, $ye->pageExtra) . '<br/>';
    echo $lian('返回仓库', 726, $ye->warehouseCategory) . '<br/>';
} else {
    echo $lian('返回列表', 701, 0, $ye->contextExtra) . '<br/>';
    echo $lian('我的装备', 709, 0) . '<br/>';
}
echo $lian('返回游戏', (int) $huiYou['page'], (int) $huiYou['npc']) . '<br/>';
