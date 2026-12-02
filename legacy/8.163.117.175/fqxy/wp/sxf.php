<?php
/**
 * 银两数量彩色显示（支持兆）
 * 依赖外部变量：$yl（数量）、$clor（颜色，默认 black）
 *
 * 修复：大额（13位及以上）不再被错误显示为 999亿
 */

// 统一转成纯数字字符串，避免 float 精度和类型问题
$ylStr = preg_replace('/\D/', '', (string)$yl);
if ($ylStr === '' || $ylStr === '0') {
    $ylStr = '0';
}
// 去掉前导零，但保留单独的 0
$ylStr = ltrim($ylStr, '0');
if ($ylStr === '') {
    $ylStr = '0';
}

$b  = strlen($ylStr);
$z  = 0; // 兆 (10^12)
$y  = 0; // 亿 (10^8)
$w  = 0; // 万 (10^4)
$yy = 0; // 两

if ($b <= 4) {
    $yy = intval($ylStr);
} elseif ($b <= 8) {
    $w  = intval(substr($ylStr, 0, $b - 4));
    $yy = intval(substr($ylStr, $b - 4));
} elseif ($b <= 12) {
    $y  = intval(substr($ylStr, 0, $b - 8));
    $w  = intval(substr($ylStr, $b - 8, 4));
    $yy = intval(substr($ylStr, $b - 4));
} else {
    // 13 位及以上：兆 + 亿 + 万 + 两
    $z  = intval(substr($ylStr, 0, $b - 12));
    $y  = intval(substr($ylStr, $b - 12, 4));
    $w  = intval(substr($ylStr, $b - 8, 4));
    $yy = intval(substr($ylStr, $b - 4));
}

if (!isset($clor) || $clor === '') {
    $clor = 'black';
}

if ($z > 0) {
    echo "<font color={$clor}>{$z}</font><font color={$clor}>兆</font>";
}
if ($y > 0) {
    echo "<font color={$clor}>{$y}</font><font color={$clor}>亿</font>";
}
if ($w > 0) {
    echo "<font color={$clor}>{$w}</font><font color={$clor}>万</font>";
}
if ($yy > 0) {
    echo "<font color={$clor}>{$yy}</font>";
}
if ($ylStr === '0') {
    echo "<font color={$clor}>0</font>";
}

echo "<font color={$clor}>两</font>";
?>
