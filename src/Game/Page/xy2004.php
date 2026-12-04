<?php
include_once("./Front/helpers.php");
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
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

if ($zsspd == 1) {
    $lv = RuyiDb::getVipLevel($wjid);
    if ($lv < 5) {
        echo "此功能为如意5以上专享。<br/>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    } elseif (isset($_POST['n'])) {
        // 参考服点提交后的成功页文案未记录（未在参考号上提交），这里只提示结果并给出返回。
        $r = RuyiDb::setPageSize($wjid, $_POST['n']);
        if ($r === true) {
            echo "设置成功！当前每页显示数量：" . RuyiDb::getPageSize($wjid) . "<br/>";
        } else {
            echo $r . "<br/>";
        }
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    } else {
        // 与参考服原文案、表单字段一致：请输入你每页想显示的数量（1-100） / 设置数量 / name=n
        echo "请输入你每页想显示的数量（1-100）<br/>";
        echo "<br/>";
        $fid = cmd_link(2004, 0);
        echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
        echo "设置数量:<input name=\"n\" type=\"text\" format=\"*N\" style=\"-wap-input-format:*N\" maxlength=\"3\"/><br/>";
        echo "<input name=\"submit\" type=\"submit\" title=\"提交\" value=\"提交\"/><input name=\"submit\" type=\"hidden\" title=\"提交\" value=\"提交\"/></form><br/>";
        // 参考页没有返回链接（靠客户端返回）。为避免卡死，补上返回。
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
    }
}

include("./State/jsini.php");
?>
