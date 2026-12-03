<?php
// 银两增加通用入口：所有奖励直接写入共享 all_yl 表，不再经由 yl.ini 缓存。
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$__silver_gain = isset($wwpsl) ? preg_replace('/\\D/', '', (string)$wwpsl) : '0';
if ($__silver_gain === '') $__silver_gain = '0';
$result = \Hxxy\Player\BagService::kai()->legacyAdjust((int)$wjid, $__silver_gain, 'bag');
if ($result === false) {
    $ylmm = 3;
    $GLOBALS['__currency_operation_failed'] = true;
    echo "<font color=red>银两入账失败，请刷新后重试。</font><br>";
} else {
    $ylmm = 1;
    $yl = $__silver_gain;
    echo "<font color=black>得到了</font>";
    include("./wp/ylxx.php");
    echo "<br>";
}
unset($__silver_gain);
?>
