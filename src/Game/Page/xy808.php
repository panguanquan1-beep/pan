<?php
// PK 中查看对手（返回战斗）

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    include_once("./Battle/pk_official.php");
    $ckid = $npcc;
    $wjid1 = $wjid;
    if ($ckid !== '' && $ckid !== null) {
        $wjid = $ckid;
        include("./State/zt_ini.php");
        $wjxx = $iniFile->getCategory('玩家信息');
        include("./Battle/ztt.php");
        include("./Battle/zfzt.php");
        $wjid = $wjid1;
        $nm = isset($wjxx['玩家名字']) ? $wjxx['玩家名字'] : '对手';
        $lv = isset($wjxx['等级']) ? $wjxx['等级'] : '';
        $hp = isset($wjxx['红']) ? $wjxx['红'] : 0;
        $mp = isset($wjxx['蓝']) ? $wjxx['蓝'] : 0;
        $maxhp = isset($wjxx1['血']) ? $wjxx1['血'] : $hp;
        $maxmp = isset($wjxx1['蓝']) ? $wjxx1['蓝'] : $mp;
        $atk = isset($wjxx1['max攻击']) ? $wjxx1['max攻击'] : (isset($wjxx1['攻击']) ? $wjxx1['攻击'] : 0);
        $matk = isset($wjxx1['max魔攻']) ? $wjxx1['max魔攻'] : (isset($wjxx1['魔攻']) ? $wjxx1['魔攻'] : 0);
        $def = isset($wjxx1['max防御']) ? $wjxx1['max防御'] : (isset($wjxx1['防御']) ? $wjxx1['防御'] : 0);
        echo $nm . "<br/>";
        if ($lv !== '') {
            echo "等级:" . $lv . "级<br/>";
        }
        echo "体力:" . $hp . "/" . $maxhp . "<br/>";
        echo "攻击:" . $atk . "<br/>";
        echo "防御:" . $def . "<br/>";
        echo "魔攻:" . $matk . "<br/>";
    } else {
        echo "<font color=black>对手信息丢失</font><br/>";
    }

    echo "<br/>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 389;
    $npc[] = $ckid;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回战斗</a><br/>";
    echo "==========<br/>";
} else {
}
include("./State/jsini.php");
