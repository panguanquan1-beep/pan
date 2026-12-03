<?php
// 方丈的灵魂（兑换）——官方原文；兑换汇率本轮未点，不编造比率
echo '<font color=black>这不是久留之地！</font><br/>';
echo '<font color=blue>卖东西</font><br/>';
echo '<font color=blue>【冰晶】兑换【神秘蟠桃】</font><br/>';
echo '<font color=blue>【冰晶】兑换【徽章】</font><br/>';
echo '<font color=blue>【龙鳞兽爪】升级为【玄冰兽爪】</font><br/>';
$cmid = $cmid + 1;
$cdid[] = $cmid;
$clj[] = 10;
$npc[] = 0;
echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>攻击方丈的灵魂（兑换)</font></a><br/>";
require_once __DIR__ . '/../../lib/FubenAlign.php';
FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
?>
