<?php
/**
 * 0452：持久补丁标志（map_patch_flag）+ 进程内缓存。
 * 图鉴同步、一次性建表检查等只需跑一次的工作走这里：
 * 标志已在则整段跳过；哈希变了才会再写。
 * 不删表、不改表结构含义。PHP 5.6。
 */
class PatchFlag
{
    /** @var array 本进程已查过的键 => 是否存在 */
    private static $checked = array();
    /** @var bool map_patch_flag 表已可用 */
    private static $tableOk = false;

    /**
     * 只看进程缓存，不访问数据库。测试可 prime()。
     */
    public static function known($key)
    {
        $key = (string)$key;
        return $key !== '' && isset(self::$checked[$key]) && self::$checked[$key];
    }

    /** 测试或本进程预置：标记某键已就绪，不写库。 */
    public static function prime($key)
    {
        $key = (string)$key;
        if ($key === '' || strlen($key) > 64) return false;
        self::$checked[$key] = true;
        return true;
    }

    public static function resetForTest()
    {
        self::$checked = array();
        self::$tableOk = false;
    }

    /** 稳定短键：前缀 + md5，总长不超过 64。 */
    public static function key($prefix, $payload)
    {
        $prefix = (string)$prefix;
        $hash = self::hash($payload);
        $k = $prefix . $hash;
        if (strlen($k) > 64) $k = substr($prefix, 0, 32) . $hash;
        return $k;
    }

    public static function hash($payload)
    {
        if (is_array($payload) || is_object($payload)) $payload = serialize($payload);
        return md5((string)$payload);
    }

    /**
     * 表是否已有该标志。先查进程缓存，再 SELECT。
     * $db 为空则只看进程缓存。
     */
    public static function has($db, $key)
    {
        $key = (string)$key;
        if ($key === '' || strlen($key) > 64) return false;
        if (isset(self::$checked[$key])) return self::$checked[$key];
        if (!$db) return false;
        if (!self::ensureTable($db)) return self::$checked[$key] = false;
        $st = @$db->prepare('SELECT k FROM map_patch_flag WHERE k=?');
        if (!$st) return self::$checked[$key] = false;
        $st->bind_param('s', $key);
        $st->execute();
        $res = $st->get_result();
        $have = $res ? $res->fetch_row() : null;
        $st->close();
        return self::$checked[$key] = ($have ? true : false);
    }

    public static function set($db, $key)
    {
        $key = (string)$key;
        if ($key === '' || strlen($key) > 64) return false;
        if (!$db) {
            self::$checked[$key] = true;
            return true;
        }
        if (!self::ensureTable($db)) return false;
        $st = @$db->prepare('INSERT IGNORE INTO map_patch_flag (k, applied_at) VALUES (?, NOW())');
        if (!$st) return false;
        $st->bind_param('s', $key);
        $ok = $st->execute();
        $st->close();
        if (!$ok) return false;
        self::$checked[$key] = true;
        return true;
    }

    private static function ensureTable($db)
    {
        if (self::$tableOk) return true;
        if (!$db) return false;
        $st = @$db->prepare('SELECT k FROM map_patch_flag WHERE k=?');
        if ($st) {
            $st->close();
            self::$tableOk = true;
            return true;
        }
        @$db->query("CREATE TABLE IF NOT EXISTS `map_patch_flag` (
          `k` varchar(64) NOT NULL,
          `applied_at` datetime NOT NULL,
          PRIMARY KEY (`k`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $st = @$db->prepare('SELECT k FROM map_patch_flag WHERE k=?');
        if ($st) {
            $st->close();
            self::$tableOk = true;
            return true;
        }
        return false;
    }
}
