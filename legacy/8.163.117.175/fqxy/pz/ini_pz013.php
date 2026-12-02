<?php
// 银两扣除通用入口：仅以 all_yl 中的实时余额为准。
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$__silver_cost = isset($wwpsl) ? preg_replace('/\\D/', '', (string)$wwpsl) : '0';
if ($__silver_cost === '') $__silver_cost = '0';
$result = \Hxxy\Player\BagService::kai()->legacyAdjust((int)$wjid, '-' . $__silver_cost, 'bag');
if ($result === false) {
    $ylmm = 3;
    $GLOBALS['__currency_operation_failed'] = true;
    echo "<font color=red>银两不足或数据库写入失败。</font><br>";
} else {
    $ylmm = 1;
    $yl = $__silver_cost;
    echo "<font color=black>失去了</font>";
    include("./wp/ylxx.php");
    echo "<br>";
}
unset($__silver_cost);
?>
