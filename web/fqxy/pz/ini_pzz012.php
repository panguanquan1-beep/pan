<?php
// 通用银两扣除入口：all_yl 是唯一余额来源，不再读取或回写 yl.ini。
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$__silver_cost = isset($kcyl01) ? preg_replace('/\\D/', '', (string)$kcyl01) : '0';
if ($__silver_cost === '') $__silver_cost = '0';
$result = \Hxxy\Player\BagService::kai()->legacyAdjust((int)$wjid, '-' . $__silver_cost, 'bag');
if ($result === false) {
    $GLOBALS['__currency_operation_failed'] = true;
    error_log('CurrencyDb: legacy silver debit failed for player ' . (int)$wjid);
} else {
    $yll = $result;
}
unset($__silver_cost);
?>
