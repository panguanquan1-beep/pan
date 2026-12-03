<?php
/**
 * 玄武门【财神专属兑换】
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    require_once __DIR__ . '/../../lib/Xuanwumen.php';
    $act = isset($npcc) ? (int)$npcc : 0;
    // 从 NPC 点进来时 npcc 是 legacy_id 30017，不当成兑换操作
    if ($act === 30017) $act = 0;
    Xuanwumen::renderCaishen($act);
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
