<?php
// 宠物战斗快捷物品选择（快捷键 8、9）

$__pkPickLocked = (isset($zsspd) && (int)$zsspd == 1);
if (!$__pkPickLocked) {
    $ininalock = $wjid . "_lock" . ".txt";
    include("./State/zsini.php");
}
if ($zsspd == 1) {

    include_once("./Battle/pk_official.php");

    include("./State/zd_ini.php");
    if (isset($npcc) && ((int)$npcc == 8 || (int)$npcc == 9)) {
        $iniFile->updItem('快捷设置', array('初始' => (int)$npcc));
    }
    $szid = (int)$iniFile->getItem('快捷设置', '初始');
    if ($szid != 8 && $szid != 9) {
        $szid = ((int)$npcc == 9) ? 9 : 8;
        $iniFile->updItem('快捷设置', array('初始' => $szid));
    }

    echo "<font color=black>请选择给出战宠物在战斗中使用的快捷物品</font><br/>";

    $list = pk_official_pet_item_list();
    if (!empty($list)) {
        $i = 0;
        foreach ($list as $id => $nm) {
            $i = $i + 1;
            echo "<font color=black>" . $i . ".</font>";
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 805;
            $npc[] = $id;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>" . $nm . "</font></a></br>";
        }
    } else {
        echo "<font color=black>你还没有可给宠物在战斗中使用的药品</font><br/>";
    }

    echo "<br/>";
    pk_official_echo_back_link();

    if (!$__pkPickLocked) {
        include("./State/jsini.php");
    }
} else {
}
