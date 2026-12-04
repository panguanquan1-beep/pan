<?php

// 这段要能在 PHP 5.6 上先开口，否则手机还停在旧版本时只会看到一片空白。
if (version_compare(PHP_VERSION, '8.3.0', '<')) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<p>当前 PHP 是 ' . htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') . '。</p>';
    echo '<p>打开 KSWEB，进 PHP 那一页，版本改成 8.5（没有 8.5 就选 8.3 或 8.4）。关掉 PHP 再打开，然后刷新。</p>';
    exit;
}

$dir = __DIR__;
$autoload = '';
for ($i = 0; $i < 8; $i++) {
    if (is_file($dir . '/src/autoload.php')) {
        $autoload = $dir . '/src/autoload.php';
        break;
    }
    $parent = dirname($dir);
    if ($parent === $dir) {
        break;
    }
    $dir = $parent;
}

if ($autoload === '') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<p>找不到 src 目录。请把整个项目放在同一层：src 和 .env 在网站目录的外面，网站根目录指到含有 fqxy 的这一层。</p>';
    echo '<p>如果 src 明明在上一级，仍看到这句，打开 KSWEB → PHP → 配置，把 open_basedir 改成 /mnt/sdcard 后重启 PHP。</p>';
    exit;
}

require $autoload;
$site = dirname($autoload) . '/web';
if (!defined('HXXY_SITE')) {
    define('HXXY_SITE', $site);
}
\Hxxy\Bootstrap::init(HXXY_SITE);
\Hxxy\Http\LoginController::kai();
