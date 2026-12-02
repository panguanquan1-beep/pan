<?php

/** @var array<string, mixed> $shu */
/** @var array<string, mixed> $ruYi */
/** @var \Hxxy\View\Lian $lian */
/** @var string $ye */
/** @var bool $congDaShi */
if (empty($shu['men'])) {
    echo '25级以上才能开启本功能！<br/>';
    echo $lian->jiu('<font color=blue>返回游戏</font>', 2, 0) . '<br>';

    return;
}
$qian = ['active' => '活跃计划', 'sign' => '每日签到', 'privilege' => '如意特权', 'promo' => '宣传有礼'];
echo '<font color=#FF00FF>西游福利中心</font><br>';
$i = 0;
foreach ($qian as $ma => $ming) {
    if ($i > 0) {
        echo '<font color=black>|</font>';
    }
    if ($ye === $ma) {
        echo '<font color=#00FF00>' . $ming . '</font>';
    } else {
        echo $lian->jiu('<font color=blue>' . $ming . '</font>', 307, 0, '&&act=' . $ma);
    }
    $i++;
}
echo '<br><br>';
if ($ye === 'active') {
    include __DIR__ . '/active.php';
} elseif ($ye === 'sign') {
    include __DIR__ . '/sign_in.php';
} elseif ($ye === 'privilege') {
    include __DIR__ . '/privilege.php';
} else {
    include __DIR__ . '/promo.php';
}
echo '=======================<br><br>';
echo '<font color=green>更多福利特权正在努力筹备中，敬请期待！一切精彩尽在幻想西游</font><br>';
echo 'http://3gyx.cn<br>';
echo '=======================<br>';
if (!empty($congDaShi)) {
    echo $lian->jiu('<font color=blue>返回上一级</font>', 7, 1331) . '<br>';
    echo $lian->jiu('<font color=blue>返回游戏</font>', 2, 0) . '<br>';
} else {
    echo $lian->jiu('<font color=blue>返回游戏</font>', 2, 0) . '<br>';
    echo $lian->jiu('<font color=blue>返回场景</font>', 2, 0) . '<br>';
}
