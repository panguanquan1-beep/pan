<?php

declare(strict_types=1);

namespace Hxxy\Infrastructure\Db;

use Hxxy\Config\AppConfig;
use PDO;
use PDOException;
use mysqli;
use RuntimeException;

/**
 * 每个请求每种库最多一条连接。PHP 请求结束即归还，没有跨请求连接池。
 * 新代码用 PDO。旧物品库和状态库共用同一条 mysqli，这样一次点击仍是一个事务。
 */
final class Database
{
    /** @var array<string, PDO> */
    private static array $pdo = [];

    private static ?mysqli $gameMysqli = null;

    public static function pdo(ConnectionKind $kind): PDO
    {
        $key = $kind->value;
        if (isset(self::$pdo[$key])) {
            return self::$pdo[$key];
        }
        $cfg = AppConfig::db();
        $name = match ($kind) {
            ConnectionKind::Game => $cfg['game_db'],
            ConnectionKind::Account => $cfg['account_db'],
        };
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $cfg['host'],
            $cfg['port'],
            $name
        );
        try {
            $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log('PDO 连接失败: ' . $e->getMessage());
            throw new RuntimeException('数据库连接失败，请检查环境变量');
        }
        self::$pdo[$key] = $pdo;
        return $pdo;
    }

    public static function gameMysqli(): mysqli
    {
        if (self::$gameMysqli instanceof mysqli) {
            return self::$gameMysqli;
        }
        $cfg = AppConfig::db();
        mysqli_report(MYSQLI_REPORT_OFF);
        $db = @new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['game_db'], $cfg['port']);
        if ($db->connect_errno) {
            error_log('mysqli 连接失败: ' . $db->connect_error);
            throw new RuntimeException('数据库连接失败，请检查环境变量');
        }
        $db->set_charset('utf8mb4');
        self::$gameMysqli = $db;
        return $db;
    }
}
