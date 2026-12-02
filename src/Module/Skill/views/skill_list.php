<?php

/** @var array{kong:bool,dang:?array<string,mixed>,lie:list<array{id:int,wen:string}>} $jiNeng */
/** @var \Hxxy\View\Lian $lian */
$e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
?>[我的技能]<br/><?php if (!empty($jiNeng['kong'])) { ?>你还没有学会任何技能<br/><?php } else {
    $dang = is_array($jiNeng['dang'] ?? null) ? $jiNeng['dang'] : null;
    if ($dang !== null) { ?><?= $e((string) $dang['ming']) ?><br/><?php if ((string) $dang['shuo'] !== '') { echo $e((string) $dang['shuo']) . '<br/>'; } ?><?php if (!empty($dang['men'])) { ?>攻击类型:<?= !empty($dang['qun']) ? '群攻（同场全部目标，最多3只）' : '单体' ?><br/>兵器类型:<?= $e((string) $dang['bing']) ?><br/><?php } ?><?php if ((int) $dang['lan'] > 0) { ?>消耗魔力:<?= (int) $dang['lan'] ?><br/><?php } else { ?>消耗魔力:不消耗<br/><?php } ?>伤害倍率:<?= $dang['bei'] ?><br/><?php if (!empty($dang['xianDeng'])) { ?>技能等级:<?= (int) $dang['deng'] ?><br/>技能熟练度:<?= (int) $dang['shu'] ?><br/><?php } ?><?= $lian->jiu('查看被动心法', 746, '12_0') ?><br/>=====================<br/><?= !empty($dang['moRen']) ? '默认技能' : $lian->jiu('设为默认', 12, 'def_' . $dang['id']) ?> <?= $lian->jiu('废除', 746, '12_' . $dang['id']) ?><br/><?= $lian->jiu('自创新技能', 746, '12_0') ?><br/>----------<br/><?php }
    $i = 0;
    foreach ($jiNeng['lie'] as $hang) {
        $i++;
        echo $i . '.' . $lian->jiu($e((string) $hang['wen']), 12, $hang['id']) . '<br/>';
    }
} ?>----------<br/><?= $lian->jiu('我的状态', 11, 0) ?><br/><?= isset($huiYou) && is_array($huiYou)
    ? $lian->jiu('返回游戏', (int) $huiYou['page'], $huiYou['npc'], '', '0')
    : $lian->fanHuiJi() ?><br/><?php
