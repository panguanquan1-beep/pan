<?php
include_once("./Front/helpers.php");
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}

// 被每月领取页嵌套引入时，外层已经加锁
if (empty($ruyi_center_nested)) {
    $ininalock = $wjid . "_lock" . ".txt";
    include("./State/zsini.php");
}

if ($zsspd == 1) {

    $ry_points = RuyiDb::getPoints($wjid);
    $ry_level = RuyiDb::getVipLevel($wjid);

    // 标题：只有「如意回馈中心」为红色；[成就中心] 是默认链接（含方括号）
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 688; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>[成就中心]</a>&gt;&gt;&gt;<font color=\"red\">如意回馈中心</font><br/>";
    echo "当前拥有<font color=\"red\">" . $ry_points . "</font>点如意积分~<br/>";
    echo "<font color=\"#ff00ff\">您当前是如意" . $ry_level . "用户</font><br/>";
    echo "请根据自身回馈积分依次领取回馈奖励<br/>";

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2001; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=\"#ff00ff\">【如意每月回馈领取(每月一次)】</font></a><br/>";

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2002; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=\"#ff00ff\">【如意每日夫妻声望回馈领取(每日一次)】</font></a><br/>";

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2003; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=\"#ff00ff\">【如意每日夫妻心法升级券回馈领取(每日一次)】</font></a><br/>";

    // 只有「特权设置」三字是链接
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2004; $npc[] = 0;
    echo "每页物品属性数量<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>特权设置</a>（如意5以上专享，最大可以设置100）<br/>";

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2005; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>领取【副本扫荡令】</a><font color=\"#ff00ff\">(每日一次，自身如意等级x5)</font><br/>";

    echo "目前不是如意回馈状态请由上往下依次领取<br/>";

    // 1-22 档一次性回馈：点【领取】先进入预览；已领过显示【已领取】（仍可点开查看）。
    for ($i = 1; $i <= 22; $i++) {
        $need = RuyiDb::needPoints($i);
        $img = RuyiDb::vipImg($i);
        echo "<img src='" . $img . "' alt=\"vip" . $i . "\" style=\"width:18px;height:18px;vertical-align:middle;\"/>如意" . $i . "级回馈";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2100 + $i; $npc[] = 0;
        if (RuyiDb::hasTierClaimed($wjid, $i)) {
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=\"gray\">【已领取】</font></a>";
        } else {
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>【领取】</a>";
        }
        echo "(" . $need . "点回馈积分)<br/>";
    }

    echo "使用丫丫币购买宝箱并使用后可以在状态-积分里面进行回馈积分兑换回馈如意，如意礼包包含大量特权。<br/>";
    echo "<br/>";
    echo "[提示:越早获得如意赐福,奖励越丰厚]<br/>";

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 1; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回场景</a><br/>";

} else {
}

if (empty($ruyi_center_nested)) {
    include("./State/jsini.php");
}
?>
