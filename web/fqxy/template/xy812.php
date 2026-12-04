<?php
// 赠送物品（v3开放）：可搜索的背包列表，点进详情后再输入数量赠送。PHP 5.6。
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
    $kw = isset($_POST['kw']) ? trim($_POST['kw']) : '';
    if (!isset($okLine)) {
        $okLine = '';
    }
    if ($okLine !== '') {
        echo "<font color=black>" . iv_h($okLine) . "</font><br/>";
    }
    list($bagCap) = iv_bag_cap($wjid);
    echo "负重:" . ItemDb::weight($wjid, 'bag') . "/" . $bagCap . "<br/>";
    $fid = cmd_link(812, 0);
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'><input name='kw' type='text' value=\"" . iv_h($kw) . "\"/><input name='submit' type='submit' title='物品搜索' value='物品搜索'/></form>";
    echo "请选择你要赠送的物品：<br/>";
    $list = PlayerGift::listGiftable($wjid, $kw);
    if (!$list) {
        echo "没有可以赠送的物品<br/>";
        $from = 0;
        $sto = 0;
        $nav = '';
    } else {
        list($from, $sto, $nav) = iv_pager(count($list), 812, 0);
    }
    for ($i = $from; $i < $sto; $i++) {
        $r = $list[$i];
        echo iv_link(($i + 1) . '.' . iv_name($r, false) . 'x' . iv_qty($r['qty']), 813, $r['id']) . "<br/>";
    }
    echo $nav;
    echo iv_link('返回上级', 742, $ckid) . "<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
    include "./ini/jsini.php";
}
