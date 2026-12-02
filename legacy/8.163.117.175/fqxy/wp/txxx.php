<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/**
 * 称号属性加载（数据驱动）
 * 设置：$wpmz $wpms $max1 $max2 $max3 $max4
 * 与 ini_pz10.php 配合：使用称号道具时 既给称号 又加永久属性
 */
if (!isset($npcc)) return;
$npcc = (int)$npcc;

static $titleCache = null;
if ($titleCache === null) {
    $f = __DIR__ . '/data/titles.php';
    $titleCache = DbIniStore::isFile($f) ? include $f : array();
    if (!is_array($titleCache)) $titleCache = array();
}

if (isset($titleCache[$npcc])) {
    $d = $titleCache[$npcc];
    $wpmz = isset($d['name']) ? $d['name'] : '';
    $wpms = isset($d['desc']) ? $d['desc'] : '';
    $max1 = isset($d['hp']) ? (int)$d['hp'] : 0;
    $max2 = isset($d['atk']) ? (int)$d['atk'] : 0;
    $max3 = isset($d['def']) ? (int)$d['def'] : 0;
    $max4 = isset($d['matk']) ? (int)$d['matk'] : 0;
} else {
    $wpmz = '';
    $wpms = '';
    $max1 = 0;
    $max2 = 0;
    $max3 = 0;
    $max4 = 0;
}
?>
