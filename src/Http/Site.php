<?php

declare(strict_types=1);

namespace Hxxy\Http;

use Hxxy\Auth\AccountService;
use Hxxy\Auth\EnterService;
use Hxxy\Bootstrap;
use Hxxy\Config\AppConfig;
use Hxxy\View\LoginPage;
use Hxxy\View\PortalPage;
use Hxxy\View\ZonePage;
use RuntimeException;

/**
 * 首页、登录、选区、进游戏。电脑上的 public 和手机上的 fqxy 都走这里。
 */
final class Site
{
    public static function gameFrontFile(): string
    {
        return __DIR__ . '/game_front.php';
    }

    public static function portal(?string $legacyRoot = null): void
    {
        Bootstrap::init($legacyRoot);
        PortalPage::render();
    }

    public static function login(?string $legacyRoot = null): void
    {
        Bootstrap::init($legacyRoot);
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
    }

    public static function zone(?string $legacyRoot = null): void
    {
        Bootstrap::init($legacyRoot);
        $wjid = (int) ($_GET['wjid'] ?? 0);
        $pass = (string) ($_GET['pass'] ?? '');
        $credential = AccountService::readCredential($wjid, $pass);
        if (!$credential['ok']) {
            header('Location: login.php');
            exit;
        }
        ZonePage::render($wjid, $pass, $credential['name'], AppConfig::zone2Url());
    }

    public static function enter(?string $legacyRoot = null): void
    {
        Bootstrap::init($legacyRoot);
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
    }
}
