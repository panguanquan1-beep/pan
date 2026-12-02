<?php
// 满足条件后的银两扣除：直接更新共享数据库，不再同步 yl.ini。
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$manzu1 = isset($manzu1) ? $manzu1 : '';
if (isset($pdmz) && (int)$pdmz === 2 && isset($ylkc) && (int)$ylkc === 2) {
    $result = \Hxxy\Player\BagService::kai()->legacyAdjust((int)$wjid, '-' . (string)$kcyl01, 'bag');
    if ($result === false) {
        $GLOBALS['__currency_operation_failed'] = true;
        echo "<font color=red>银两扣除失败，请刷新后重试。</font><br>";
    } else {
        $yll = $result;
        $manzu1 .= "<font color=black>失去：" . htmlspecialchars((string)$kcyl01, ENT_QUOTES, 'UTF-8') . "银两</font><br>";
    }
}
?>
