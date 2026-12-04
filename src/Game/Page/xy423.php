<?php
// 万能果商城 · 批量兑换。npc = n行号（来自 xy422）
// 参考服的批量兑换输入页未实录（不在参考号上提交兑换），输入页/结果页文案为本服自拟，数量字段沿用 name=n。
include_once("./Front/helpers.php");
include_once("./Item/item_view.php");
include_once("./Item/shop_catalog.php");

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    $wngList = shop_wng_items();
    $row = -1;
    if (preg_match('/^n(\d+)$/', (string)$npcc, $mm)) $row = (int)$mm[1];
    $wngId = shop_item_id(SHOP_WNG_NAME);
    if (!isset($wngList[$row])) {
        echo "没有这个物品<br/>";
    } else {
        $it = $wngList[$row];
        $iid = shop_item_id($it[2]);
        $have = $wngId > 0 ? (int)ItemDb::qty($wjid, $wngId) : 0;
        if (isset($_POST['n'])) {
            $n = (int)$_POST['n'];
            $cost = $it[4] * $n;
            if ($n < 1 || $n > 9999) {
                echo "请输入正确的数量（1-9999）！<br/>";
            } elseif ($iid <= 0 || $wngId <= 0) {
                echo "该物品暂未开放兑换！<br/>";
            } elseif ($have < $cost || !shop_take($wjid, $wngId, $cost, 'shop_wng')) {
                echo "您的" . SHOP_WNG_NAME . "不足！<br/>";
            } elseif (\Hxxy\Player\BagService::kai()->legacyGive($wjid, $iid, $it[3] * $n, 'shop_wng') === false) {
                \Hxxy\Player\BagService::kai()->legacyGive($wjid, $wngId, $cost, 'shop_wng_refund');
                echo "兑换失败，请稍后再试！<br/>";
            } else {
                echo "兑换成功！<br/>失去" . SHOP_WNG_NAME . "x" . $cost . "<br/>得到" . iv_h(shop_item_name($iid, $it[2])) . "x" . ($it[3] * $n) . "<br/>";
            }
        } else {
            echo $it[2] . "（" . SHOP_WNG_NAME . "x" . $it[4] . "/个）<br/>";
            echo "您当前拥有" . SHOP_WNG_NAME . "x" . $have . "<br/>";
            echo "请输入你要兑换的数量：<br/>";
            $fid = cmd_link(423, 'n' . $row);
            echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
            echo "数量:<input name=\"n\" type=\"text\" format=\"*N\" style=\"-wap-input-format:*N\" maxlength=\"4\" value=\"1\"/><br/>";
            echo "<input name=\"submit\" type=\"submit\" title=\"兑换\" value=\"兑换\"/></form>";
        }
    }
    echo "============<br/>";
    echo iv_link('返回万能果商城', 422, 0) . "<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
include("./State/jsini.php");
