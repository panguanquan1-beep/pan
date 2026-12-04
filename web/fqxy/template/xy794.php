<?php
/**
 * 玄武门丫币商店（秘籍/宝石/元丹/金丹/冠军/财气宝石V）
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    if (!class_exists('Xuanwumen', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('Xuanwumen');
}
    Xuanwumen::renderShop('miji');
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
