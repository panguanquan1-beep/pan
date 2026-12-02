<?php

/** @var array<string, mixed> $shu */
/** @var \Hxxy\View\Lian $lian */
?><font color=green>（您目前已签到<?= (int) $shu['ci'] ?>天）</font><br><br><?php
if ((int) $shu['huo'] >= 35) {
    echo '<font color=black>今日签到情况：</font>';
    if ((string) $shu['ri'] === (string) $shu['jin']) {
        echo '<font color=red>已签到</font><br><br>';
    } else {
        echo $lian->jiu('<font color=red>【点击此处进行每日签到】</font>', 302, 30) . '<br><br>';
    }
    echo '<font color=black>累计签到奖励领取：</font><br>';
    foreach ($shu['lei'] as $dang) {
        echo '<font color=black>•</font><font color=#00FFFF>' . htmlspecialchars((string) $dang['wen'], ENT_QUOTES, 'UTF-8') . '签到奖励--</font>';
        if (!empty($dang['yi'])) {
            echo '<font color=black>已领取</font><br>';
        } else {
            echo $lian->jiu('<font color=red>【领取】</font>', 411, (int) $dang['id']) . '<br>';
        }
    }
    echo '<br>';
}
?>
<font color=red>每天签到条件如下：</font><br><font color=black>1.当前角色活跃值达到35点及以上玩家方可看见签到栏</font><br><font color=black>2.每天签到共有二十四天不同的奖励</font><br><font color=black>3.连续签到二十八天更可得到神秘奖励</font><br><font color=black>4.签到次数每月清零，不带入下个月的计算内</font><br><font color=black>====================</font><br><br>
