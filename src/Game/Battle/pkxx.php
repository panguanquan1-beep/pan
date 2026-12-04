<?php

$jnfor = $jnfor + 1;

if ($jnid > 0) {

    $jnnamepd = mb_substr($jnnamex, 0, 1, "UTF8");
    if ($jnnamepd == "【" || $jnnamepd == "〖") {
        $jnname = mb_substr($jnnamex, 2, 4, "UTF8");
    } else {
        $jnname = mb_substr($jnnamex, 0, 2, "UTF8");
    }
    $__pkShow = str_replace(array('【', '】', '〖', '〗'), '', $jnnamex);
    if ($__pkShow === '') {
        $__pkShow = $jnname;
    }

    if ($jnfl == 1) {//战斗技能：仍走 522 中场出手（jnid_对手id）
        $jnid = $jnid . "_" . $ckid;
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 522;
        $npc[] = $jnid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkShow . "</font></a>";

    } elseif ($jnfl == 2) {//药品
        include("./State/dy_ini.php");
        $dysl = ($iniFile->getItem('丹药数量', $jnid));
        if ($dysl >= 1) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 248;
            $npc[] = $jnid;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkShow . "</font></a>";
        } else {
            $szmz = "快捷" . $jn;
            include("./State/zd_ini.php");
            $iniFile->updItem('快捷技能id', array($szmz => '0'));
            $iniFile->updItem('快捷分类', array($szmz => '0'));
            $iniFile->updItem('快捷名字', array($szmz => '0'));
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = ($jn >= 8 ? 804 : 15);
            $npc[] = $jn;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . ($jn >= 8 ? '快捷(宠物)' : '快捷') . "</font></a>";
        }

    } elseif ($jnfl == 3) {//捕捉
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 807;
        $npc[] = $ckid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkShow . "</font></a>";

    } elseif ($jnfl == 4) {//查看
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 808;
        $npc[] = $ckid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkShow . "</font></a>";

    }

} else {
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = ($jn >= 8 ? 804 : 15);
    $npc[] = $jn;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . ($jn >= 8 ? '快捷(宠物)' : '快捷') . "</font></a>";
}

// 分隔：1|2|3 换行，4|5|6 换行，7 后接「|查看|逃跑」，8|9 换行
if ($jn == 3 || $jn == 6 || $jn == 9) {
    echo "<br/>";
} elseif ($jn == 7) {
    if (empty($__pkRow7Tail)) {
        echo "<br/>";
    }
} elseif ($jn == 8) {
    echo "|";
} else {
    echo "&nbsp;|&nbsp;";
}
