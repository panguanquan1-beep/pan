<?php

declare(strict_types=1);

namespace Hxxy\Http;

use Hxxy\Auth\AuthService;
use Hxxy\Player\IdService;
use RuntimeException;

/**
 * 登录和注册。成功后只把角色号放进 Session，不写进网址。
 */
final class LoginController
{
    /** 旧模板要的玩家号从这里取，键名固定。 */
    public const JIAN = 'juesehahao';

    public static function kai(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
    }

    public static function juesehao(): int
    {
        self::kai();

        return (int) ($_SESSION[self::JIAN] ?? 0);
    }

    public function cl(): void
    {
        self::kai();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!$this->duilingpai()) {
                $this->xr($this->yemian(), '页面已过期，请重新提交', $this->zhanghao());
                return;
            }
            if ($this->yemian() === 'zc') {
                $this->clzc();
                return;
            }
            $this->cldl();
            return;
        }
        $this->xr($this->yemian(), (string) ($_GET['r'] ?? ''), '');
    }

    private function cldl(): void
    {
        try {
            $jieguo = AuthService::kai()->dl($this->zhanghao(), $this->mima());
        } catch (RuntimeException $e) {
            $this->xr('dl', $e->getMessage(), $this->zhanghao());
            return;
        }
        if (!$jieguo->tongguo || !IdService::isValidPlayerId($jieguo->juesehao)) {
            $this->xr('dl', $jieguo->cuowu !== '' ? $jieguo->cuowu : '账号或密码错误', $this->zhanghao());
            return;
        }
        $this->jizhu($jieguo->juesehao, $jieguo->nicheng);
        header('Location: zone.php');
        exit;
    }

    private function clzc(): void
    {
        try {
            $jieguo = AuthService::kai()->zc($this->zhanghao(), $this->mima());
        } catch (RuntimeException $e) {
            $this->xr('zc', $e->getMessage(), $this->zhanghao());
            return;
        }
        if (!$jieguo->tongguo || !IdService::isValidPlayerId($jieguo->juesehao)) {
            $this->xr('zc', $jieguo->cuowu !== '' ? $jieguo->cuowu : '注册失败', $this->zhanghao());
            return;
        }
        $this->jizhu($jieguo->juesehao, $jieguo->nicheng);
        header('Location: zone.php');
        exit;
    }

    private function jizhu(int $juesehao, string $nicheng): void
    {
        session_regenerate_id(true);
        $_SESSION[self::JIAN] = $juesehao;
        $_SESSION['nicheng'] = $nicheng;
    }

    private function xr(string $yemian, string $cuowu, string $zhanghao): void
    {
        if (!defined('HX_DENGLU_SHITU')) {
            define('HX_DENGLU_SHITU', true);
        }
        \Hxxy\View\LoginPage::render($yemian === 'zc' ? 'reg' : 'login', $cuowu, $zhanghao, $this->lingpai());
    }

    private function yemian(): string
    {
        if (($_GET['yemian'] ?? '') === 'zc' || ($_GET['tab'] ?? '') === 'reg') {
            return 'zc';
        }
        if (($_POST['dongzuo'] ?? '') === 'zc' || ($_POST['act'] ?? '') === 'register' || ($_POST['tab'] ?? '') === 'reg') {
            return 'zc';
        }
        return 'dl';
    }

    private function zhanghao(): string
    {
        return trim((string) ($_POST['zhanghao'] ?? $_POST['username'] ?? ''));
    }

    private function mima(): string
    {
        return (string) ($_POST['mima'] ?? $_POST['password'] ?? '');
    }

    private function lingpai(): string
    {
        self::kai();
        if (!isset($_SESSION['lingpai']) || !is_string($_SESSION['lingpai']) || $_SESSION['lingpai'] === '') {
            $_SESSION['lingpai'] = bin2hex(random_bytes(16));
        }

        return $_SESSION['lingpai'];
    }

    private function duilingpai(): bool
    {
        $lai = (string) ($_POST['lingpai'] ?? '');
        $cun = (string) ($_SESSION['lingpai'] ?? '');

        return $lai !== '' && $cun !== '' && hash_equals($cun, $lai);
    }
}
