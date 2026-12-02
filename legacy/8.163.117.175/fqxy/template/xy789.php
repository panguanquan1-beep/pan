<?php
/**
 * 玄武门【限时】神秘商人（超丰厚魔王宝箱）
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    require_once __DIR__ . '/../../lib/Xuanwumen.php';
    Xuanwumen::renderShop('smsr');
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
