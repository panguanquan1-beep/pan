<?php

/** @var array{tiShi:string,hang:list<array{bu:int,ming:string,kong:bool,wuId:int,wen:string}>,tao:list<string>,jing:string} $lan */
/** @var \Hxxy\View\Lian $lian */
$e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
?><?= $lan['tiShi'] ?>[我的装备]<br/><?php
foreach ($lan['hang'] as $hang) {
    echo $e((string) $hang['ming']) . ':';
    if (!empty($hang['kong'])) {
        echo $lian->jiu('使用', 711, (int) $hang['bu']);
    } else {
        echo $lian->jiu((string) $hang['wen'], 702, (int) $hang['wuId'])
            . ' | ' . $lian->jiu('卸下', 710, (int) $hang['bu']);
    }
    echo '<br/>';
}
echo '----------<br/>';
foreach ($lan['tao'] as $tiao) {
    echo str_replace(': ', ':&nbsp;', $e((string) $tiao)) . '<br/>';
}
echo '精炼等级：' . $lan['jing'] . '<br/>----------<br/>';
echo $lian->jiu('我的状态', 11, 0) . '<br/>' . $lian->jiu('我的物品', 701, 0) . '<br/>';
echo (isset($huiYou) && is_array($huiYou)
    ? $lian->jiu('返回游戏', (int) $huiYou['page'], $huiYou['npc'], '', '0')
    : $lian->fanHuiJi()) . '<br/>';
