<?php
/**
 * PK 战斗快捷栏（按官方截图）
 * 保留【】〖〗；空位 1-7 显示「快捷」，8-9 显示「快捷(宠物)」；全部是可点链接。
 */

$jnfor = $jnfor + 1;
if ($jnfor == 1) {
    include("./State/npc_ini.php");
    $yymid = ($iniFile->getItem('怪物2号属性', '初始'));
}

if (!isset($ckid) || $ckid === '' || $ckid === null) {
    if (isset($pkwjid) && $pkwjid !== '' && $pkwjid !== null) {
        $ckid = $pkwjid;
    }
}

$__pkSlotName = (($jn >= 8) ? '快捷(宠物)' : '快捷');

if ($jnid > 0) {

    if ($jnfl == 1) {
        // 战斗技能：沿用现有 PK 出手页 389（jnid_对手id）
        $__pkNpc = $jnid . "_" . $ckid;
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 389;
        $npc[] = $__pkNpc;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $jnnamex . "</font></a>";
    } elseif ($jnfl == 2) {
        // 药品：走 xy248，用完回 389
        include("./State/dy_ini.php");
        $dysl = ($iniFile->getItem('丹药数量', $jnid));
        if ($dysl >= 1) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 248;
            $npc[] = $jnid;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $jnnamex . "</font></a>";
        } else {
            $szid = $jn;
            $szmz = "快捷" . $szid;
            include("./State/zd_ini.php");
            $iniFile->updItem('快捷技能id', array($szmz => '0'));
            $iniFile->updItem('快捷分类', array($szmz => '0'));
            $iniFile->updItem('快捷名字', array($szmz => '0'));
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = ($jn >= 8 ? 804 : 15);
            $npc[] = $jn;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkSlotName . "</font></a>";
        }
    } elseif ($jnfl == 3) {
        // 捕捉：对玩家无效，走 807 显示「捕捉失败！」
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 807;
        $npc[] = $ckid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $jnnamex . "</font></a>";
    } elseif ($jnfl == 4) {
        // 查看：PK 对手资料
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 808;
        $npc[] = $ckid;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $jnnamex . "</font></a>";
    } elseif ($jnfl == 5) {
        // 宠物快捷物品
        include("./State/dy_ini.php");
        $dysl = ($iniFile->getItem('丹药数量', $jnid));
        if ($dysl >= 1) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 806;
            $npc[] = $jnid;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $jnnamex . "</font></a>";
        } else {
            $szmz = "快捷" . $jn;
            include("./State/zd_ini.php");
            $iniFile->updItem('快捷技能id', array($szmz => '0'));
            $iniFile->updItem('快捷分类', array($szmz => '0'));
            $iniFile->updItem('快捷名字', array($szmz => '0'));
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 804;
            $npc[] = $jn;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>快捷(宠物)</font></a>";
        }
    }

} else {
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = ($jn >= 8 ? 804 : 15);
    $npc[] = $jn;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>" . $__pkSlotName . "</font></a>";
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
