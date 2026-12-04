<?php
/**
 * 玄武门【财神专属兑换】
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
    $act = isset($npcc) ? (int)$npcc : 0;
    // 从 NPC 点进来时 npcc 是 legacy_id 30017，不当成兑换操作
    if ($act === 30017) $act = 0;
    Xuanwumen::renderCaishen($act);
    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
