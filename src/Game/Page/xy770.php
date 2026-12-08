<?php
/**
 * 副本门口的【如意传送门】（页号 770）。
 * 以前没有这个页，一点就提示找不到页面。名单和落点与长安城传送门相同，没有如意特权不能用。
 */
class_exists('StreetFeat');
class_exists('FuliActive');

$wjid = (int)$wjid;
if (!FuliActive::hasRuyi($wjid)) {
    echo "只有尊贵的VIP玩家才能使用！<br/>";
    echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    return;
}

echo "<font color=red>【如意传送门】</font><br/>";
StreetFeat::renderRuyiList($wjid, $a1, $cmid, $cdid, $clj, $npc);
echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
