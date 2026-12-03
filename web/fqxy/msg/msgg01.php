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

// msgg01.php
require_once dirname(__DIR__) . '/../lib/ChatStore.php';
if (!isset($m) || (int)$m < 1) { $m = 5; } else { $m = (int)$m; }
$display_messages = ChatStore::takeQueue($m);

if (!empty($display_messages)) {
    foreach ($display_messages as $line) {
        echo $line . "<br>";
    }
}
?>