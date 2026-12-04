<?php
// 赠送全部：把该格子里的数量一次送给对方。PHP 5.6。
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
require_once __DIR__ . '/../../lib/ItemDb.php';
include_once __DIR__ . '/../wp/item_view.php';

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    list($ckid, $ckname) = PlayerGift::target($wjid);
    if ($ckid <= 10000000) {
        echo "<font color=red>对方ID有误~~请重新赠送</font><br/>";
        echo iv_link('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $rowId = (int)$npcc;
    $r = ItemDb::row($wjid, $rowId);
    if (!$r || $r['location'] !== 'bag' || !PlayerGift::canGiveRow($r)) {
        echo "要赠送的物品不存在<br/>";
        echo iv_link('返回上级', 812, 0) . "<br/>";
        echo iv_link('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $gr = PlayerGift::giveQty($wjid, $rowId, $ckid, iv_qty($r['qty']));
    if (is_array($gr) && !empty($gr['ok'])) {
        $okLine = "你赠送了" . $gr['name'] . "x" . (int)$gr['qty'] . "给" . PlayerGift::receiverLabel($ckid, $ckname);
        include __DIR__ . '/xy812.php';
        return;
    }
    echo "<font color=red>" . iv_h(is_string($gr) ? $gr : '赠送失败') . "</font><br/>";
    echo iv_link('返回上级', 812, 0) . "<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
    include "./ini/jsini.php";
}
