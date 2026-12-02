<?php
// 冰晶塔：每日激活 / 结算（点同一链接）
require_once __DIR__ . '/../../lib/IceTower.php';
require_once __DIR__ . '/../../lib/FubenAlign.php';

$__r = IceTower::activate((int)$wjid);
if ($__r === 'claimed') {
    foreach (IceTower::claim((int)$wjid) as $__line) {
        echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    }
} elseif ($__r === 'already') {
    echo '<font color=black>【冰晶塔】副本今日已经激活，请直接前往击杀4大BOSS，完成后请返回副本入口领取奖励！</font><br/>';
} elseif ($__r === 'done') {
    echo '<font color=black>你已经完成了【冰晶塔】副本！</font><br/>';
} else {
    echo '<font color=black>【冰晶塔】副本激活成功，请前往击杀4大BOSS，BOSS分别在：【宝帐怙主】（西阁），【措达怙主】（东阁），【轮回使者】（轮回阁），【堕落神将】（舍利殿），完成后请返回副本入口领取奖励！</font><br/>';
}
FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
?>
