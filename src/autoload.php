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

// 旧页面直接写 ItemDb:: 这类类名。已经收进 src/Legacy 的，先加载代理，不再打开 lib 里的同名文件。
spl_autoload_register(static function (string $class): void {
    if ($class === '' || str_contains($class, '\\')
        || $class === 'Dongtian' || $class === 'FeatQuest'
        || $class === 'InnSleep' || $class === 'NpcFunc' || $class === 'NpcBuy'
        || $class === 'PlayerInit' || $class === 'MenpaiGate'
        || $class === 'HouseButler' || $class === 'HouseFurnitureCatalog') {
        return;
    }
    $dai = __DIR__ . '/Legacy/' . $class . '.php';
    if (is_file($dai)) {
        require_once $dai;

        return;
    }
    $root = \Hxxy\Config\AppConfig::legacyRoot();
    $file = $root . '/lib/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/Infrastructure/Legacy/mysql_polyfill.php';
require_once __DIR__ . '/Infrastructure/State/db_ini_store.php';
require_once __DIR__ . '/Infrastructure/Legacy/ini_file.php';
