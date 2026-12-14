<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

use PDO;

/**
 * GM 登录、会话、口令、一次性提交令牌、操作记录。
 */
final class Men
{
    private const YAN = 'ALL_PS';

    public static function kai(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'path' => '/',
        ]);
        session_start();
    }

    public static function yiDeng(): bool
    {
        return isset($_SESSION['gmht_zh']) && is_string($_SESSION['gmht_zh']) && $_SESSION['gmht_zh'] !== '';
    }

    public static function zh(): string
    {
        return self::yiDeng() ? (string) $_SESSION['gmht_zh'] : '';
    }

    public static function tui(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function lp(): string
    {
        $xian = $_SESSION['gmht_lp'] ?? '';
        if (!is_string($xian) || $xian === '') {
            $xian = bin2hex(random_bytes(16));
            $_SESSION['gmht_lp'] = $xian;
        }

        return $xian;
    }

    /**
     * 提交必须带本页令牌。对上之后立刻换掉，刷新不会再执行一次。
     */
    public static function yan(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return false;
        }
        if (!self::tongZhan()) {
            return false;
        }
        $lai = isset($_POST['lp']) ? (string) $_POST['lp'] : '';
        $xian = isset($_SESSION['gmht_lp']) ? (string) $_SESSION['gmht_lp'] : '';
        if ($lai === '' || $xian === '' || !hash_equals($xian, $lai)) {
            return false;
        }
        $_SESSION['gmht_lp'] = bin2hex(random_bytes(16));

        return true;
    }

    public static function tongZhan(): bool
    {
        $zhan = (string) ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '');
        if ($zhan === '') {
            return true;
        }

        return $zhan === 'same-origin' || $zhan === 'same-site' || $zhan === 'none';
    }

    public static function dui(string $mingWen, string $cun): bool
    {
        $cun = (string) $cun;
        if ($mingWen === '' || $cun === '') {
            return false;
        }
        if (str_starts_with($cun, '$2y$') || str_starts_with($cun, '$2a$') || str_starts_with($cun, '$argon2')) {
            return password_verify($mingWen, $cun);
        }
        $jiu = md5($mingWen . self::YAN);

        return hash_equals($jiu, $cun);
    }

    public static function mi(string $mingWen): string
    {
        return password_hash($mingWen, PASSWORD_BCRYPT);
    }

    /**
     * 登录成功返回空字符串。
     */
    public static function deng(string $zh, string $mm): string
    {
        $zh = trim($zh);
        $mm = (string) $mm;
        if ($zh === '' || $mm === '') {
            return '请填写账号和密码。';
        }
        $ci = (int) ($_SESSION['gmht_cuo'] ?? 0);
        if ($ci >= 8) {
            return '试错次数太多，请关掉页面重新打开后再试。';
        }
        try {
            $ku = Ku::zhang();
            Ku::zhangQueBao($ku);
        } catch (\Throwable $e) {
            error_log('gmht deng: ' . $e->getMessage());

            return '账号库连不上。请检查 .env 里的数据库。';
        }
        $hang = Ku::yi($ku, 'SELECT uid, username, password FROM gmuser WHERE username = ? LIMIT 1', [$zh]);
        $cun = is_array($hang) ? (string) ($hang['password'] ?? '') : '';
        if (!self::dui($mm, $cun)) {
            $_SESSION['gmht_cuo'] = $ci + 1;
            usleep(300000);

            return '账号或密码不对。';
        }
        session_regenerate_id(true);
        $_SESSION['gmht_zh'] = (string) $hang['username'];
        $_SESSION['gmht_uid'] = (int) ($hang['uid'] ?? 0);
        $_SESSION['gmht_cuo'] = 0;
        $_SESSION['gmht_lp'] = bin2hex(random_bytes(16));

        return '';
    }

    public static function kongZhang(): bool
    {
        $ku = Ku::zhang();
        Ku::zhangQueBao($ku);

        return Ku::shu($ku, 'SELECT COUNT(*) FROM gmuser') === 0;
    }

    public static function shouGe(string $zh, string $mm, string $mm2): string
    {
        if (!self::kongZhang()) {
            return '已经有管理员了，请直接登录。';
        }
        $cuo = self::jianMi($zh, $mm, $mm2);
        if ($cuo !== '') {
            return $cuo;
        }
        $ku = Ku::zhang();
        Ku::zhi(
            $ku,
            'INSERT INTO gmuser (uid, username, password, name) VALUES (1, ?, ?, ?)',
            [trim($zh), self::mi($mm), trim($zh)]
        );
        $_SESSION['gmht_zh'] = trim($zh);
        $_SESSION['gmht_uid'] = 1;
        $_SESSION['gmht_lp'] = bin2hex(random_bytes(16));
        session_regenerate_id(true);

        return '';
    }

    public static function gaiMi(string $jiu, string $mm, string $mm2): string
    {
        if (!self::yiDeng()) {
            return '请先登录。';
        }
        $ku = Ku::zhang();
        $hang = Ku::yi($ku, 'SELECT password FROM gmuser WHERE username = ? LIMIT 1', [self::zh()]);
        if ($hang === null || !self::dui($jiu, (string) ($hang['password'] ?? ''))) {
            return '原密码不对。';
        }
        $cuo = self::jianMi(self::zh(), $mm, $mm2);
        if ($cuo !== '') {
            return $cuo;
        }
        Ku::zhi($ku, 'UPDATE gmuser SET password = ? WHERE username = ?', [self::mi($mm), self::zh()]);

        return '';
    }

    public static function jiaZhang(string $zh, string $mm, string $mm2): string
    {
        $cuo = self::jianMi($zh, $mm, $mm2);
        if ($cuo !== '') {
            return $cuo;
        }
        $zh = trim($zh);
        $ku = Ku::zhang();
        $you = Ku::yi($ku, 'SELECT uid FROM gmuser WHERE username = ? LIMIT 1', [$zh]);
        if ($you !== null) {
            return '这个账号已经有了。';
        }
        $uid = Ku::shu($ku, 'SELECT IFNULL(MAX(uid), 0) + 1 FROM gmuser');
        if ($uid < 1) {
            $uid = 1;
        }
        Ku::zhi(
            $ku,
            'INSERT INTO gmuser (uid, username, password, name) VALUES (?, ?, ?, ?)',
            [$uid, $zh, self::mi($mm), $zh]
        );

        return '';
    }

    public static function ji(string $czlx, string $mb, string $nr): void
    {
        $nr = function_exists('mb_substr') ? mb_substr($nr, 0, 500, 'UTF-8') : substr($nr, 0, 500);
        $mb = function_exists('mb_substr') ? mb_substr($mb, 0, 80, 'UTF-8') : substr($mb, 0, 80);
        try {
            $ku = Ku::youxi();
            Ku::queBao($ku);
            Ku::zhi(
                $ku,
                'INSERT INTO gm_czrz (gmzh, czlx, mb, nr, ip) VALUES (?, ?, ?, ?, ?)',
                [self::zh(), $czlx, $mb, $nr, self::ip()]
            );
        } catch (\Throwable $e) {
            error_log('gmht ji: ' . $e->getMessage());
        }
    }

    public static function ip(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        if (strlen($ip) > 64) {
            $ip = substr($ip, 0, 64);
        }

        return $ip;
    }

    private static function jianMi(string $zh, string $mm, string $mm2): string
    {
        $zh = trim($zh);
        if ($zh === '' || strlen($zh) > 64 || preg_match('/^[A-Za-z0-9_\x{4e00}-\x{9fff}]+$/u', $zh) !== 1) {
            return '账号用字母、数字或中文，最长 64 个字。';
        }
        if (strlen($mm) < 6) {
            return '密码至少 6 位。';
        }
        if ($mm !== $mm2) {
            return '两次密码不一致。';
        }

        return '';
    }
}
