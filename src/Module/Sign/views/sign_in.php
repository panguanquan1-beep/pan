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
    echo '<font color=black>每日签到奖励：经验' . (int) \Hxxy\Module\Sign\SignInService::MEI_JING . '，银两' . (int) \Hxxy\Module\Sign\SignInService::MEI_YIN . '</font><br>';
    echo '<font color=black>累计签到奖励领取：</font><br>';
    foreach ($shu['lei'] as $dang) {
        echo '<font color=black>•</font><font color=#00FFFF>' . htmlspecialchars((string) $dang['wen'], ENT_QUOTES, 'UTF-8') . '签到奖励--经验' . (int) $dang['jing'] . '，银两' . (int) $dang['yin'] . '--</font>';
        if (!empty($dang['yi'])) {
            echo '<font color=black>已领取</font><br>';
        } else {
            echo $lian->jiu('<font color=red>【领取】</font>', 411, (int) $dang['id']) . '<br>';
        }
    }
    echo '<br>';
}
?>
<font color=red>每天签到条件如下：</font><br><font color=black>1.当前角色活跃值达到35点及以上玩家方可看见签到栏</font><br><font color=black>2.每日签到发放经验和银两，不再发放已经取消的魂、打孔器、蟠桃和练级卷</font><br><font color=black>3.累计达到2、5、10、15、25次可再领一档经验和银两</font><br><font color=black>4.签到次数每月清零，不带入下个月的计算内</font><br><font color=black>====================</font><br><br>
