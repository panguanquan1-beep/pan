<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Auth\AccountService;
use Hxxy\View\LoginPage;

Hxxy\Bootstrap::init();

$reasons = [
    '登录超时，请重新登录' => '登录超时，请重新登录',
    '登录失效，请重新登录' => '登录失效，请重新登录',
    '账号异常，请重新登录' => '账号异常，请重新登录',
    '请重新登录' => '请重新登录',
];
$error = '';
if (isset($_GET['r']) && $_GET['r'] !== '') {
    $error = $reasons[$_GET['r']] ?? '请重新登录';
}
$tab = $_POST['tab'] ?? ($_GET['tab'] ?? 'login');
if ($tab !== 'reg') {
    $tab = 'login';
}
$username = '';

if (isset($_POST['submit'])) {
    $act = $_POST['act'] ?? 'login';
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    try {
        if ($act === 'register') {
            $tab = 'reg';
            $account = AccountService::register($username, $password);
        } else {
            $tab = 'login';
            $account = AccountService::login($username, $password);
        }
        header('Location: zone.php?wjid=' . $account['wjid'] . '&pass=' . rawurlencode($account['pass']));
        exit;
    } catch (RuntimeException $e) {
        $error = $e->getMessage();
    }
}

LoginPage::render($tab, $error, $username);
