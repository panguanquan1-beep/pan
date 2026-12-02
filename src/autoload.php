<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Hxxy\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/Infrastructure/Legacy/mysql_polyfill.php';
require_once __DIR__ . '/Infrastructure/State/db_ini_store.php';
require_once __DIR__ . '/Infrastructure/Legacy/ini_file.php';
