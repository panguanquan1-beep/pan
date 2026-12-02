<?php

/**
 * 旧模板还在调用 mysql_*。PHP 8 已删除这个扩展。
 * 这里把调用转到 PDO。分表改写仍由旧的 PlayerSqlCompat 在调用 mysql_query 之前完成。
 * 新代码不要使用这些函数。
 */

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;

if (!defined('MYSQL_ASSOC')) {
    define('MYSQL_ASSOC', 1);
}
if (!defined('MYSQL_NUM')) {
    define('MYSQL_NUM', 2);
}
if (!defined('MYSQL_BOTH')) {
    define('MYSQL_BOTH', 3);
}

final class HxxyMysqlLink
{
    public function __construct(public ConnectionKind $kind)
    {
    }
}

final class HxxyMysqlResult
{
    public int $num_rows;
    private int $cursor = 0;

    /** @param list<array<string, mixed>> $rows */
    public function __construct(private array $rows)
    {
        $this->num_rows = count($rows);
    }

    /** @return array<int|string, mixed>|false */
    public function fetch(int $mode): array|false
    {
        if (!isset($this->rows[$this->cursor])) {
            return false;
        }
        $row = $this->rows[$this->cursor];
        $this->cursor++;
        if ($mode === MYSQL_NUM) {
            return array_values($row);
        }
        if ($mode === MYSQL_BOTH) {
            return $row + array_values($row);
        }
        return $row;
    }
}

final class HxxyMysqlBridge
{
    private static ?HxxyMysqlLink $last = null;
    private static string $error = '';
    private static int $errno = 0;

    public static function connect(): HxxyMysqlLink|false
    {
        try {
            Database::pdo(ConnectionKind::Game);
            self::$last = new HxxyMysqlLink(ConnectionKind::Game);
            self::$error = '';
            self::$errno = 0;
            return self::$last;
        } catch (Throwable $e) {
            self::$error = $e->getMessage();
            self::$errno = 2002;
            return false;
        }
    }

    public static function selectDb(string $name, ?HxxyMysqlLink $link): bool
    {
        $link ??= self::$last;
        if (!$link instanceof HxxyMysqlLink) {
            return false;
        }
        $cfg = Hxxy\Config\AppConfig::db();
        $accountNames = [$cfg['account_db'], 'xxjyuser'];
        $link->kind = in_array($name, $accountNames, true)
            ? ConnectionKind::Account
            : ConnectionKind::Game;
        self::$last = $link;
        return true;
    }

    public static function query(string $sql, ?HxxyMysqlLink $link): HxxyMysqlResult|bool
    {
        $link ??= self::$last ?? new HxxyMysqlLink(ConnectionKind::Game);
        self::$last = $link;
        $kind = self::kindForSql($sql, $link->kind);
        try {
            $pdo = Database::pdo($kind);
            $statement = $pdo->query($sql);
            self::$error = '';
            self::$errno = 0;
            if ($statement->columnCount() > 0) {
                $rows = $statement->fetchAll();
                return new HxxyMysqlResult(is_array($rows) ? $rows : []);
            }
            return true;
        } catch (Throwable $e) {
            self::$error = $e->getMessage();
            self::$errno = 1064;
            error_log('mysql_query 失败: ' . $e->getMessage() . ' SQL: ' . $sql);
            return false;
        }
    }

    public static function error(): string
    {
        return self::$error;
    }

    public static function errno(): int
    {
        return self::$errno;
    }

    public static function escape(string $value, ?HxxyMysqlLink $link): string
    {
        $link ??= self::$last ?? new HxxyMysqlLink(ConnectionKind::Game);
        $quoted = Database::pdo($link->kind)->quote($value);
        if ($quoted === false) {
            return str_replace(["\\", "'"], ["\\\\", "\\'"], $value);
        }
        return substr($quoted, 1, -1);
    }

    private static function kindForSql(string $sql, ConnectionKind $current): ConnectionKind
    {
        if (preg_match('/\bo_user_list\b/i', $sql) === 1
            && preg_match('/\b(all_zt|all_yl|xy_player_|player_item|game_state_)\b/i', $sql) !== 1) {
            return ConnectionKind::Account;
        }
        return $current;
    }
}

if (!function_exists('mysql_connect')) {
    function mysql_connect($host = null, $user = null, $pass = null, $newLink = false, $flags = 0)
    {
        return HxxyMysqlBridge::connect();
    }

    function mysql_select_db($database, $link = null)
    {
        return HxxyMysqlBridge::selectDb((string) $database, $link instanceof HxxyMysqlLink ? $link : null);
    }

    function mysql_query($query, $link = null)
    {
        return HxxyMysqlBridge::query((string) $query, $link instanceof HxxyMysqlLink ? $link : null);
    }

    function mysql_fetch_array($result, $resultType = MYSQL_BOTH)
    {
        return $result instanceof HxxyMysqlResult ? $result->fetch((int) $resultType) : false;
    }

    function mysql_fetch_assoc($result)
    {
        return mysql_fetch_array($result, MYSQL_ASSOC);
    }

    function mysql_fetch_row($result)
    {
        return mysql_fetch_array($result, MYSQL_NUM);
    }

    function mysql_num_rows($result)
    {
        return $result instanceof HxxyMysqlResult ? $result->num_rows : 0;
    }

    function mysql_free_result($result)
    {
        return true;
    }

    function mysql_real_escape_string($string, $link = null)
    {
        return HxxyMysqlBridge::escape((string) $string, $link instanceof HxxyMysqlLink ? $link : null);
    }

    function mysql_error($link = null)
    {
        return HxxyMysqlBridge::error();
    }

    function mysql_errno($link = null)
    {
        return HxxyMysqlBridge::errno();
    }

    function mysql_close($link = null)
    {
        return true;
    }

    function mysql_set_charset($charset, $link = null)
    {
        return true;
    }
}
