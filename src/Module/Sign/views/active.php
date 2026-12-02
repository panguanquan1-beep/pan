<?php

/** @var array<string, mixed> $shu */
/** @var \Hxxy\View\Lian $lian */
$e = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lai = [
    ['【每日】完成一次活跃度+5', '快速传送:新手训练员', 'fuli_go_trainer'],
    ['【赏金】完成一次活跃度+5', '快速传送:西域商人', 'fuli_go_merchant'],
    ['【副本】完成一次活跃度+15', '快速传送:如意传送门', 'fuli_go_ruyimen'],
    ['【夫妻】完成一次活跃度+10', '快速传送:月下老人', 'fuli_go_yuexia'],
    ['【洞天】完成一次活跃度+10', '快速传送:多宝道人', 'fuli_go_duobao'],
    ['【阵营】完成一次活跃度+10', '阵营入口:接引仙子', ''],
    ['【抓鬼】完成一次活跃度+15', '快速传送:李白', 'fuli_go_libai'],
    ['【超级神兽】击杀一次活跃度+10', '快速传送:上古深渊', 'fuli_go_shenyuan'],
];
?><font color=red><?= $e((string) $shu['ming']) ?>这里可以进行各种活跃度兑换！</font><br>你今天的活跃度为<font color=black>【<?= (int) $shu['huo'] ?>】</font><br><br><?php
foreach ($lai as $hang) {
    echo '<font color=black>' . $e($hang[0]) . '</font>';
    if ($hang[2] !== '') {
        echo $lian->jiu('<font color=blue>' . $e($hang[1]) . '</font>', 763, $hang[2]) . '<br>';
    } else {
        echo $e($hang[1]) . '<br>';
    }
}
echo '<font color=black>活跃度每日奖励领取！</font><br>';
foreach ($shu['dang'] as $dang) {
    echo '<font color=red>' . (int) $dang['dian'] . '点活跃度奖励</font>';
    if ((int) $dang['dian'] === 20) {
        echo '&nbsp;';
    }
    if (!empty($dang['yi'])) {
        echo '<font color=black>已领取</font><br>';
    } else {
        echo $lian->jiu('<font color=red>领取</font>', 763, 'fuli_claim_' . (int) $dang['dian']) . '<br>';
    }
}
echo $lian->jiu('<font color=blue>【活跃达人(碎片)】兑换【活跃达人】</font>', 763, 'fuli_ex_shard') . '<br>';
echo $lian->jiu('<font color=blue>【活跃达人】x10兑换【超级活跃达人】</font>', 763, 'fuli_ex_super') . '<br>';
