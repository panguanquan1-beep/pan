<?php

/**
 * 阵营商店。只画清单和结果。
 *
 * @var string $tiShi
 * @var bool $chengGong
 * @var string $ying
 * @var string $gong
 * @var string $ling
 * @var list<array{id:string,wen:string,zui:bool}> $dan
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, string $bian) use ($lian, $zhuan): string {
    return '<a href="' . $lian->diZhi(772, $bian) . '"><font color=blue>' . $zhuan($wen) . '</font></a>';
};
if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'green' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}
echo '这里可以兑换所需的要品<br/>';
echo '你当前属于：' . $zhuan($ying !== '' ? $ying : '尚未入营') . '<br/>';
echo '【阵营贡献值】 ' . $zhuan($gong) . '点<br/>';
echo '灵气 ' . $zhuan($ling) . '<br/>';
echo '材料、贡献、灵气、银两和发货在同一笔里。没发成时，这些都还在。<br/>';
echo '----------<br/>';
foreach ($dan as $hang) {
    echo $lan($hang['wen'], $hang['id']);
    if ($hang['zui']) {
        echo '　' . $lan('最大兑换', $hang['id'] . '_batch_max');
    }
    echo '<br/>';
}
echo '装备宝石兑换这一档消耗未见，这里不能扣东西。<br/>';
echo '----------<br/>';
echo '<a href="' . $lian->diZhi(2, 0) . '"><font color=blue>返回游戏</font></a><br/>';
