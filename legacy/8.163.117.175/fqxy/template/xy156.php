<?php
/**
 * 住宅管家家具入口（保留现有 cmd 156，不覆盖成原包进住宅页）。
 * 购买/升级/摆放走原包文案与完整目录，金豆扣除 9322。PHP 5.6 兼容。
 */
require_once dirname(dirname(__DIR__)) . '/lib/HouseButler.php';
$ininalock = $wjid . '_lock.txt';
include './ini/zsini.php';
if (isset($zsspd) && (int)$zsspd === 1) {
    $house = HouseButler::currentHouse($wjid);
    if (!$house) {
        echo "<font color=red>住宅访问状态已失效，请返回住宅入口重新进入。</font><br>";
        echo HouseButler::link('返回游戏', 2, 0, $cmid, $cdid, $clj, $npc, $wjid, $a1, 'blue') . "<br>";
        include 'fhgame.php';
    } else {
        HouseButler::renderTalk($wjid, $a1, $cmid, $cdid, $clj, $npc, $house);
        HouseButler::pageFooter($wjid, $a1, $cmid, $cdid, $clj, $npc, false);
    }
}
include './ini/jsini.php';
