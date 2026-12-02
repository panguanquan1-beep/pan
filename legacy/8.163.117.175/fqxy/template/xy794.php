<?php
/**
 * 玄武门丫币商店（秘籍/宝石/元丹/金丹/冠军/财气宝石V）
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    require_once __DIR__ . '/../../lib/Xuanwumen.php';
    Xuanwumen::renderShop('miji');
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
