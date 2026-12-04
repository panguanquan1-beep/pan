<?php
// 某一档 VIP 等级礼包预览。等级够且未领过可确认领取（一次性，与每月回馈完全分开）。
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
    $lv = (int)$cmdd - 2100;
    $pack = RuyiDb::vipPack($lv);
    $need = RuyiDb::needPoints($lv);
    $ryLv = RuyiDb::getPointsLevel($wjid);
    $claimed = RuyiDb::hasTierClaimed($wjid, $lv);
    $doClaim = (isset($npcc) && (string)$npcc === 'lq');

    if ($lv < 1 || $lv > 22) {
        echo "参数错误：没有这个档位！<br/>";
    } elseif ($doClaim) {
        $msg = RuyiDb::claimTier($wjid, $lv);
        echo str_replace("\n", "<br/>", $msg) . "<br/>";
        if (RuyiDb::hasTierClaimed($wjid, $lv)) {
            echo "【已领取】<br/>";
        }
    } elseif ($pack) {
        if ($ryLv < $lv) {
            echo RuyiDb::vipPreviewNeed($pack) . "<br/>";
            echo "你还没到如意" . $lv . "级，目前只能查看礼包内容，不能领取。<br/>";
        } else {
            echo RuyiDb::vipPreviewHave($pack) . "<br/>";
            if ($claimed) {
                echo "【已领取】<br/>";
            } elseif ($lv > 1 && !RuyiDb::hasTierClaimed($wjid, $lv - 1)) {
                echo "请先领取如意" . ($lv - 1) . "级回馈，必须由低到高依次领取。<br/>";
            } else {
                $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2100 + $lv; $npc[] = 'lq';
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>【确认领取】</a><br/>";
            }
        }
    } else {
        echo "回馈积分达到" . $need . "点才能领取，成为回馈VIP" . $lv . "！<br/>";
    }

    echo "<br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 689; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回如意回馈中心</a><br/>";
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a><br/>";
}

include("./State/jsini.php");
?>
