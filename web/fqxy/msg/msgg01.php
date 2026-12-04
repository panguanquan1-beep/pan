<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

// msgg01.php
class_exists('ChatStore');
if (!isset($m) || (int)$m < 1) { $m = 5; } else { $m = (int)$m; }
$display_messages = ChatStore::takeQueue($m);

if (!empty($display_messages)) {
    foreach ($display_messages as $line) {
        echo $line . "<br>";
    }
}
?>