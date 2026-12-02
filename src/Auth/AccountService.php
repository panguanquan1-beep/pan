<?php

declare(strict_types=1);

namespace Hxxy\Auth;

use Hxxy\Config\AppConfig;
use Hxxy\Player\IdService;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use PDO;
use RuntimeException;

/**
 * 账号库 o_user_list。密码算法保持 md5(明文 + ALL_PS)，否则旧存档登不进去。
 */
final class AccountService
{
    public const PASSWORD_SALT = 'ALL_PS';

    public static function hash(string $plain): string
    {
        return md5($plain . self::PASSWORD_SALT);
    }

    /**
     * @return array{ok:bool,error:string,username:string,password:string}
     */
    public static function validate(string $username, string $password, bool $register): array
    {
        $username = trim($username);
        if ($username === '') {
            return ['ok' => false, 'error' => '账号不能为空', 'username' => $username, 'password' => $password];
        }
        if ($register && preg_match('/^[\w\-\.]{3,30}$/u', $username) !== 1) {
            return ['ok' => false, 'error' => '账号只能为3-30位字母、数字或下划线', 'username' => $username, 'password' => $password];
        }
        if ($password === '') {
            return ['ok' => false, 'error' => '密码不能为空', 'username' => $username, 'password' => $password];
        }
        if ($register && (strlen($password) < 6 || strlen($password) > 30)) {
            return ['ok' => false, 'error' => '密码长度需为6-30位', 'username' => $username, 'password' => $password];
        }
        return ['ok' => true, 'error' => '', 'username' => $username, 'password' => $password];
    }

    /** @return array{wjid:int,name:string,pass:string} */
    public static function register(string $username, string $password): array
    {
        $check = self::validate($username, $password, true);
        if (!$check['ok']) {
            throw new RuntimeException($check['error']);
        }
        $pdo = self::account();
        $exists = $pdo->prepare('SELECT uid FROM o_user_list WHERE username=? LIMIT 1');
        $exists->execute([$check['username']]);
        if ($exists->fetch()) {
            throw new RuntimeException('该账号已存在');
        }
        $uid = self::nextUid($pdo);
        $pass = self::hash($check['password']);
        $now = getdate();
        $insert = $pdo->prepare(
            'INSERT INTO o_user_list (uid, m_id, name, username, password, n, y, r, s, f, m, ma, aqm)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([
            $uid,
            0,
            $check['username'],
            $check['username'],
            $pass,
            $now['year'],
            $now['mon'],
            $now['mday'],
            $now['hours'],
            $now['minutes'],
            $now['seconds'],
            $pass,
            '',
        ]);
        $wjid = IdService::playerId($uid);
        self::writeCredential($wjid, $pass, $check['username']);
        return ['wjid' => $wjid, 'name' => $check['username'], 'pass' => $pass];
    }

    /** @return array{wjid:int,name:string,pass:string} */
    public static function login(string $username, string $password): array
    {
        $check = self::validate($username, $password, false);
        if (!$check['ok']) {
            throw new RuntimeException('账号或密码错误');
        }
        $pdo = self::account();
        $st = $pdo->prepare('SELECT uid, password, name FROM o_user_list WHERE username=? LIMIT 1');
        $st->execute([$check['username']]);
        $row = $st->fetch();
        $pass = self::hash($check['password']);
        $uid = isset($row['uid']) ? (int) $row['uid'] : 0;
        $stored = isset($row['password']) ? (string) $row['password'] : '';
        if ($uid <= 0 || $stored === '' || !hash_equals($stored, $pass)) {
            throw new RuntimeException('账号或密码错误');
        }
        $name = isset($row['name']) ? (string) $row['name'] : '';
        $wjid = IdService::playerId($uid);
        self::writeCredential($wjid, $pass, $name);
        return ['wjid' => $wjid, 'name' => $name, 'pass' => $pass];
    }

    public static function writeCredential(int $wjid, string $passHash, string $name): void
    {
        $file = AppConfig::legacyRoot() . '/ache/' . $wjid . '/user.ini';
        if (!\DbIniStore::fileExists($file)) {
            \DbIniStore::filePutContents($file, "[小轩家园玩家信息]\r\n");
            $ini = new \iniFile($file);
            $ini->addItem('验证信息', ['初始' => 123]);
            $ini->addCategory('验证信息', [
                '玩家id' => $wjid,
                '玩家验证' => $passHash,
                '玩家昵称' => $name,
            ]);
        } else {
            $ini = new \iniFile($file);
            $ini->updItem('验证信息', [
                '玩家id' => $wjid,
                '玩家验证' => $passHash,
                '玩家昵称' => $name,
            ]);
        }
        \DbIniStore::flushAll();
    }

    /** @return array{ok:bool,name:string} */
    public static function readCredential(int $wjid, string $passHash): array
    {
        $file = AppConfig::legacyRoot() . '/ache/' . $wjid . '/user.ini';
        if (!\DbIniStore::fileExists($file)) {
            return ['ok' => false, 'name' => ''];
        }
        $ini = new \iniFile($file);
        $stored = (string) $ini->getItem('验证信息', '玩家验证');
        if ($stored === '' || $passHash === '' || !hash_equals($stored, $passHash)) {
            return ['ok' => false, 'name' => ''];
        }
        return ['ok' => true, 'name' => (string) $ini->getItem('验证信息', '玩家昵称')];
    }

    public static function accountExists(int $realUid): bool
    {
        $st = self::account()->prepare('SELECT uid FROM o_user_list WHERE uid=? LIMIT 1');
        $st->execute([$realUid]);
        return (bool) $st->fetch();
    }

    private static function account(): PDO
    {
        try {
            return Database::pdo(ConnectionKind::Account);
        } catch (RuntimeException $e) {
            throw new RuntimeException('数据库连接失败，请检查环境变量');
        }
    }

    private static function nextUid(PDO $pdo): int
    {
        $max = $pdo->query('SELECT MAX(uid) AS m FROM o_user_list')->fetch();
        $dangqian = ($max === false || $max['m'] === null || $max['m'] === '') ? 0 : (int) $max['m'];
        $next = IdService::nextUid($dangqian);
        foreach ([
            AppConfig::legacyRoot() . '/ache',
            AppConfig::fqxyRoot() . '/ache',
        ] as $dir) {
            foreach ((array) glob($dir . '/1*', GLOB_ONLYDIR) as $path) {
                $uid = (int) basename((string) $path);
                if (IdService::isValidUid($uid) && IdService::nextUid($uid) > $next) {
                    $next = IdService::nextUid($uid);
                }
            }
        }
        foreach ([
            AppConfig::legacyRoot() . '/ache',
            AppConfig::fqxyRoot() . '/ache',
        ] as $prefix) {
            foreach (\DbIniStore::pathsByPrefix($prefix) as $key) {
                if (preg_match('#/(\d{5,})/#', '/' . $key . '/', $m) !== 1) {
                    continue;
                }
                $uid = (int) $m[1];
                if (IdService::isValidUid($uid) && IdService::nextUid($uid) > $next) {
                    $next = IdService::nextUid($uid);
                }
            }
        }
        return $next;
    }
}
