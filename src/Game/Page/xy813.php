<?php
// 赠送物品：按输入数量转给资料页上选中的玩家。PHP 5.6。
if (!class_exists('PlayerGift', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerGift');
}
include_once __DIR__ . '/../Item/item_view.php';

$ininalock = $wjid . "_lock" . ".txt";
include "./State/zsini.php";
if ($zsspd != 1) {
    return;
}
list($ckid, $ckname) = PlayerGift::target($wjid);
$ckid = (int)$ckid;
if (!\Hxxy\Player\IdService::isValidPlayerId($ckid) || $ckid === (int)$wjid) {
    echo "<font color=red>对方ID有误~~请重新赠送</font><br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
    include "./State/jsini.php";
    return;
}
$r = ItemDb::row($wjid, (int)$npcc);
$back = iv_link('返回赠送', 812, 0) . "<br/>" . iv_link('返回上级', 742, $ckid) . "<br/>" . iv_link('返回游戏', 2, 0) . "<br/>";
if (!$r || $r['location'] !== 'bag' || !PlayerGift::canGiveRow($r)) {
    echo "该物品无法赠送<br/>" . $back;
    include "./State/jsini.php";
    return;
}
if (isset($_POST['submit'])) {
    $qtyIn = isset($_POST['qty']) ? trim((string)$_POST['qty']) : '';
    if (!preg_match('/^[1-9]\d{0,9}$/', $qtyIn)) {
        echo "请输入正确的数量<br/>";
    } else {
        $ret = PlayerGift::giveQty($wjid, $r['id'], $ckid, (int)$qtyIn);
        if (is_array($ret)) {
            $who = PlayerGift::receiverLabel($ckid, $ckname);
            echo "你把" . iv_h($ret['name']) . "x" . (int)$ret['qty'] . "赠送给了" . iv_h($who) . "<br/>";
            echo $back;
            include "./State/jsini.php";
            return;
        }
        echo "<font color=red>" . iv_h((string)$ret) . "</font><br/>";
    }
}
$fid = cmd_link(813, $r['id']);
$whoName = $ckname !== '' ? $ckname : ('玩家' . $ckid);
echo "赠送给：" . iv_h($whoName) . "(" . $ckid . ")<br/>";
echo iv_name($r, false) . "x" . iv_qty($r['qty']) . "<br/>";
echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>数量：<input name='qty' type='text' value='1'/><br/>"
   . "<input name='submit' type='submit' value='赠送'/></form>";
echo $back;
include "./State/jsini.php";
