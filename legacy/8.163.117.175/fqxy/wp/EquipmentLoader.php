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
 * 装备属性加载器（替代 zbxx01~08）
 * 全局变量与旧版一致：$wp1~$wp2, $wp14~$wp30
 */
if (!isset($npcc)) return;
$npcc = (int)$npcc;

static $eqCache = null;
if ($eqCache === null) {
    $f = __DIR__ . '/data/equipment.php';
    $eqCache = DbIniStore::isFile($f) ? include $f : array();
    if (!is_array($eqCache)) $eqCache = array();
}

if (isset($eqCache[$npcc])) {
    $d = $eqCache[$npcc];
    $wp1  = isset($d['name']) ? $d['name'] : ('装备'.$npcc);
    $wp2  = isset($d['desc']) ? $d['desc'] : '';
    $wp14 = isset($d['hp']) ? (int)$d['hp'] : 0;
    $wp15 = isset($d['atk']) ? (int)$d['atk'] : 0;
    $wp16 = isset($d['matk']) ? (int)$d['matk'] : 0;
    $wp17 = isset($d['def']) ? (int)$d['def'] : 0;
    $wp18 = isset($d['ice_atk']) ? (int)$d['ice_atk'] : 0;
    $wp19 = isset($d['fire_atk']) ? (int)$d['fire_atk'] : 0;
    $wp20 = isset($d['thunder_atk']) ? (int)$d['thunder_atk'] : 0;
    $wp21 = isset($d['ice_def']) ? (int)$d['ice_def'] : 0;
    $wp22 = isset($d['fire_def']) ? (int)$d['fire_def'] : 0;
    $wp23 = isset($d['thunder_def']) ? (int)$d['thunder_def'] : 0;
    $wp24 = isset($d['level']) ? (int)$d['level'] : 1;
    $wp25 = isset($d['weight']) ? (int)$d['weight'] : 1;
    $wp26 = isset($d['bind']) ? (int)$d['bind'] : 1;
    $wp27 = isset($d['price']) ? (int)$d['price'] : 0;
    $wp28 = isset($d['wear']) ? (int)$d['wear'] : 0;
    $wp29 = isset($d['sect']) ? (int)$d['sect'] : 0;
    $wp30 = isset($d['slot']) ? (int)$d['slot'] : 0;
    return;
}

// 回退前先查新版 item_def/item_attr：
// 武财神套装等新装备只存在于数据库，旧 equipment.php 缓存里没有。
$__itemDef = null;
if (!class_exists('ItemDb', false)) {
    $__itemRoot = __DIR__;
    while ($__itemRoot && !is_file($__itemRoot . '/lib/ItemDb.php')) {
        $__itemParent = dirname($__itemRoot);
        if ($__itemParent === $__itemRoot) { $__itemRoot = false; break; }
        $__itemRoot = $__itemParent;
    }
    if ($__itemRoot) require_once $__itemRoot . '/lib/ItemDb.php';
    unset($__itemRoot, $__itemParent);
}
if (class_exists('ItemDb', false)) {
    $__itemDef = ItemDb::def($npcc);
    if ($__itemDef && (int)$__itemDef['category_id'] === 1) {
        $__ia = ItemDb::attrs($npcc);
        $__max = function($k) use ($__ia) { return isset($__ia[$k]) ? (int)$__ia[$k][1] : 0; };
        $wp1  = $__itemDef['name'];
        $wp2  = $__itemDef['description'];
        $wp14 = $__max('hp');
        $wp15 = $__max('atk');
        $wp16 = $__max('matk');
        $wp17 = $__max('def');
        $wp18 = $__max('atk_ice');
        $wp19 = $__max('atk_fire');
        $wp20 = $__max('atk_thunder');
        $wp21 = $__max('def_ice');
        $wp22 = $__max('def_fire');
        $wp23 = $__max('def_thunder');
        $wp24 = (int)$__itemDef['level_req'];
        $wp25 = (int)$__itemDef['weight'];
        $wp26 = (int)$__itemDef['bind'];
        $wp27 = (int)$__itemDef['price'];
        $wp28 = 0;
        $wp29 = (int)$__itemDef['category_id'];
        $wp30 = (int)$__itemDef['slot_id'];
        unset($__ia, $__max, $__itemDef);
        return;
    }
    unset($__itemDef);
}

// 回退
if ($npcc >= 1 && $npcc <= 100) include __DIR__.'/zbxx01.php';
elseif ($npcc >= 101 && $npcc <= 200) include __DIR__.'/zbxx02.php';
elseif ($npcc >= 201 && $npcc <= 300) include __DIR__.'/zbxx03.php';
elseif ($npcc >= 301 && $npcc <= 400) include __DIR__.'/zbxx04.php';
elseif ($npcc >= 401 && $npcc <= 500) include __DIR__.'/zbxx05.php';
elseif ($npcc >= 501 && $npcc <= 600) include __DIR__.'/zbxx06.php';
elseif ($npcc >= 601 && $npcc <= 700) include __DIR__.'/zbxx07.php';
elseif ($npcc >= 701 && $npcc <= 800) include __DIR__.'/zbxx08.php';
else echo "<font color=black>没有这个装备id编号".$npcc."请尝试联系gm解决此问题！！</font><br>";
?>
