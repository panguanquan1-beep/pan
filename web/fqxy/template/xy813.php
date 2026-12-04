<?php
// 赠送物品详情：查看属性后输入数量再赠送。PHP 5.6。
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
    $posted = isset($_POST['sl']) || isset($_POST['submit']);
    if ($posted) {
        $raw = isset($_POST['sl']) ? trim($_POST['sl']) : '';
        if ($raw === '' || !ctype_digit($raw) || (int)$raw <= 0) {
            echo "<font color=red>请输入正确的数量</font><br/>";
        } else {
            $gr = PlayerGift::giveQty($wjid, $rowId, $ckid, (int)$raw);
            if (is_array($gr) && !empty($gr['ok'])) {
                $okLine = "你赠送了" . $gr['name'] . "x" . (int)$gr['qty'] . "给" . PlayerGift::receiverLabel($ckid, $ckname);
                include __DIR__ . '/xy812.php';
                return;
            }
            echo "<font color=red>" . iv_h(is_string($gr) ? $gr : '赠送失败') . "</font><br/>";
        }
    }
    $r = ItemDb::row($wjid, $rowId);
    if (!$r || $r['location'] !== 'bag' || !PlayerGift::canGiveRow($r)) {
        echo "要赠送的物品不存在<br/>";
        echo iv_link('返回上级', 812, 0) . "<br/>";
        echo iv_link('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $d = ItemDb::def($r['item_id']);
    echo iv_name($r, false) . "<br/>";
    if ($d) {
        echo "道具类别:" . iv_h(ItemDb::typeText($d)) . "<br/>";
        echo iv_bind_prefix($d) . $d['description'] . "<br/>";
        if (!empty($d['extra_desc'])) {
            echo nl2br($d['extra_desc']) . "<br/>";
        }
        echo iv_attr_lines($d['id'], $r);
        if (!empty($d['extra_lines'])) {
            echo nl2br($d['extra_lines']) . "<br/>";
        }
        echo "重量:" . (int)$d['weight'] . "<br/>";
    }
    echo "数量:" . iv_qty($r['qty']) . "<br/>";
    $fid = cmd_link(813, $r['id']);
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "请输入赠送数量：<br/>";
    echo "<input name='sl' type='text'/>";
    echo "<input name='submit' type='submit' value='赠送'/>";
    echo "</form>";
    echo iv_link('<font color=blue>赠送全部</font>', 814, $r['id']) . "<br/>";
    echo iv_link('返回上级', 812, 0) . "<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
    include "./ini/jsini.php";
}
