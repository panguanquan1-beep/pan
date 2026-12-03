<?php
/**
 * 玄武门【财气宝石升级】
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    require_once __DIR__ . '/../../lib/Xuanwumen.php';
    $act = isset($npcc) ? (int)$npcc : 0;
    Xuanwumen::renderUpgrade($act);
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
