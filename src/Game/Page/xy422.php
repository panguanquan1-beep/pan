<?php
// 万能果商城（按参考服 2026-11-12 实录逐字复刻：reference/pages/shop20261112/193_shop_万能果.html）
include_once("./Front/helpers.php");
include_once("./Item/item_view.php");
include_once("./Item/shop_catalog.php");

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    echo "尊贵的用户，您想要点什么呢？<br/>";
    echo "购买〖金豆〗请点击→→→" . iv_link('神秘商人', 53, 'smsr') . "<br/>";
    echo iv_link('<font color="#ff00ff">&gt;&gt;&gt;〖金豆〗商城&lt;&lt;&lt;</font>', 53, 0) . "|" . iv_link('<font color="#ff00ff">&gt;&gt;&gt;巅峰商城&lt;&lt;&lt;</font>', 53, 'dp') . "<br/>";
    foreach (shop_wng_items() as $i => $it) {
        echo $it[0] . iv_link('批量兑换', 423, 'n' . $i) . $it[1] . "<br/>";
    }
    echo "============<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
    echo iv_link('返回场景', 2, 0) . "<br/>";
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
include("./State/jsini.php");
