<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Auth\EnterService;

Hxxy\Bootstrap::init();

try {
    EnterService::enter(
        (int) ($_GET['wjid'] ?? 0),
        (string) ($_GET['pass'] ?? ''),
        (string) ($_GET['qy'] ?? '')
    );
} catch (RuntimeException $e) {
    header('Content-type: text/html; charset=utf-8');
    echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="login.php">返回登录</a></p>';
}
