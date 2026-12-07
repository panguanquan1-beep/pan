<?php

/**
 * 坐骑。只画身上和背包里的坐骑，穿上卸下交给原来的装备页。
 *
 * @var array{chuan:?array{id:int,ming:string},bei:list<array{id:int,ming:string}>} $zuo
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, int $ye, int $npc, string $ewai = '') use ($lian, $zhuan): string {
    return '<a href="' . $lian->diZhi($ye, $npc, $ewai) . '"><font color=blue>' . $zhuan($wen) . '</font></a>';
};
echo '<b>坐骑</b><br/>';
if ($zuo['chuan'] === null) {
    echo '当前没有骑乘。<br/>';
} else {
    echo '当前：' . $zhuan($zuo['chuan']['ming']) . '　' . $lan('卸下', 710, \Hxxy\Module\Equip\MountStore::CAO) . '<br/>';
}
if ($zuo['bei'] === []) {
    echo '背包里没有坐骑。<br/>';
} else {
    foreach ($zuo['bei'] as $hang) {
        echo $zhuan($hang['ming']) . '　' . $lan('穿上', 703, (int) $hang['id'], '&&from=equipment') . '<br/>';
    }
}
echo '----------<br/>';
