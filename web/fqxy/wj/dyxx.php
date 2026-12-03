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
 * 药品恢复属性（数据驱动）
 * 设置：$wwpmz $xl $wpzz1 $wpzz2 $wpzz3 $hp $maxhp
 */
$f = __DIR__ . '/../wp/data/heal.php';
$healData = is_file($f) ? include $f : array();
if (!is_array($healData)) $healData = array();
unset($f);

$npcc = isset($npcc) ? (int)$npcc : 0;
$__healHp = 0;
$__healMp = 0;
if (isset($healData[$npcc])) {
    $d = $healData[$npcc];
    $wwpmz = isset($d['name']) ? $d['name'] : '';
    $xl    = isset($d['amount']) ? (int)$d['amount'] : 0;
    $wpzz1 = '玩家信息';
    $wpzz2 = isset($d['stat']) ? $d['stat'] : '红';
    $wpzz3 = isset($d['label']) ? $d['label'] : 'HP';
    if ($wpzz2 === '蓝') {
        $hp = isset($wjxx['蓝']) ? $wjxx['蓝'] : (isset($wjxx[蓝]) ? $wjxx[蓝] : 0);
        $maxhp = isset($wjxx1['蓝']) ? $wjxx1['蓝'] : (isset($wjxx1[蓝]) ? $wjxx1[蓝] : 0);
    } else {
        $hp = isset($wjxx['红']) ? $wjxx['红'] : (isset($wjxx[红]) ? $wjxx[红] : 0);
        $maxhp = isset($wjxx1['血']) ? $wjxx1['血'] : (isset($wjxx1[血]) ? $wjxx1[血] : 0);
    }
} else {
    // 新治疗药：按 item_def.effect_x（血）、effect_y（蓝）
    $__healDef = null;
    if (!class_exists('ItemDb', false)) {
        require_once __DIR__ . '/../../lib/ItemDb.php';
    }
    if (class_exists('ItemDb', false)) {
        $__healDef = ItemDb::def($npcc);
        if (!$__healDef || !isset($__healDef['effect_type']) || $__healDef['effect_type'] !== 'heal') {
            $__healDef = null;
        }
    }
    if ($__healDef) {
        $wwpmz = $__healDef['name'];
        $__hx = isset($__healDef['effect_x']) ? (int)$__healDef['effect_x'] : 0;
        $__hy = isset($__healDef['effect_y']) ? (int)$__healDef['effect_y'] : 0;
        $wpzz1 = '玩家信息';
        if ($__hx > 0 && $__hy > 0) {
            $xl = $__hx;
            $wpzz2 = '红';
            $wpzz3 = 'HP';
            $__healHp = $__hx;
            $__healMp = $__hy;
        } elseif ($__hy > 0) {
            $xl = $__hy;
            $wpzz2 = '蓝';
            $wpzz3 = 'MP';
        } else {
            $xl = $__hx;
            $wpzz2 = '红';
            $wpzz3 = 'HP';
        }
        if ($wpzz2 === '蓝') {
            $hp = isset($wjxx['蓝']) ? $wjxx['蓝'] : (isset($wjxx[蓝]) ? $wjxx[蓝] : 0);
            $maxhp = isset($wjxx1['蓝']) ? $wjxx1['蓝'] : (isset($wjxx1[蓝]) ? $wjxx1[蓝] : 0);
        } else {
            $hp = isset($wjxx['红']) ? $wjxx['红'] : (isset($wjxx[红]) ? $wjxx[红] : 0);
            $maxhp = isset($wjxx1['血']) ? $wjxx1['血'] : (isset($wjxx1[血]) ? $wjxx1[血] : 0);
        }
        unset($__hx, $__hy);
    } else {
        // 未知药品：给安全默认，避免未定义变量
        $wwpmz = '';
        $xl = 0;
        $wpzz1 = '玩家信息';
        $wpzz2 = '红';
        $wpzz3 = 'HP';
        $hp = 0;
        $maxhp = 0;
    }
    unset($__healDef);
}
?>
