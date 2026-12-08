<?php
/**
 * 冰晶塔：塔阶「激活【冰晶塔】副本（每日）」。
 * 未激活则激活；四个 Boss 都打完再点同一链接领取。
 * PHP 5.6
 */
class_exists('IceTower');
class_exists('FubenAlign');

$pid = (int)$wjid;
$r = IceTower::activate($pid);
if ($r === 'ok') {
    echo '<font color=black>你激活了【冰晶塔】副本，请前往击杀塔内首领，完成后返回塔阶领取奖励！</font><br/>';
} elseif ($r === 'already') {
    echo '<font color=black>【冰晶塔】副本今日已经激活，请前往击杀首领，完成后请返回入口领取奖励！</font><br/>';
} elseif ($r === 'claimed') {
    $lines = IceTower::claim($pid);
    if (!$lines) {
        echo '<font color=black>还不能领取【冰晶塔】奖励。</font><br/>';
    } else {
        foreach ($lines as $line) {
            echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
} else {
    echo '<font color=black>今天已经领过【冰晶塔】副本奖励了。</font><br/>';
}
FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
