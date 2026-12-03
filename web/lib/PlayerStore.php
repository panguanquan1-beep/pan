<?php
/**
 * 玩家核心状态数据库路由。
 * 旧页面使用的历史路径只用于识别玩家和状态类别；数据本身只存 player_state_kv。
 * 不读写磁盘 INI，不访问 game_state_store.raw_text。
 */
require_once __DIR__ . '/DbIniStore.php';
require_once __DIR__ . '/PlayerStateDb.php';

class PlayerStore
{
    public static $FILES = array('zt', 'ztt', 'yl');
    public static $disabled = false;
    private static $pendingSync = array();

    public static function match($path)
    {
        if (self::$disabled) return null;
        $key = DbIniStore::pathKey($path);
        if (!preg_match('#(?:^|/)fqxy/ache/(\d{8,})/(zt|ztt|yl)\.ini$#', $key, $m)) return null;
        return array((int)$m[1], $m[2]);
    }

    public static function load($pid, $file, $path = '')
    {
        return PlayerStateDb::load((int)$pid, (string)$file);
    }

    public static function fromDb($pid, $file)
    {
        return PlayerStateDb::load((int)$pid, (string)$file);
    }

    public static function save($pid, $file, $path, $data, $string = '')
    {
        $ok = PlayerStateDb::save((int)$pid, (string)$file, $data);
        if ($ok && in_array($file, array('zt', 'ztt'), true)) {
            self::$pendingSync[(int)$pid . '/' . $file] = $data;
        }
        return $ok;
    }

    public static function flushSync()
    {
        if (!self::$pendingSync) return true;
        require_once __DIR__ . '/PlayerDb.php';
        $ok = true;
        foreach (self::$pendingSync as $ck => $data) {
            $parts = explode('/', $ck, 2);
            if (count($parts) !== 2) continue;
            $pid = (int)$parts[0];
            $file = $parts[1];
            if (!PlayerDb::syncCharFromState($pid, $file, $data)) {
                error_log('PlayerStore: player_char mirror sync failed for ' . $ck);
                $ok = false;
            }
        }
        $join = class_exists('DbIniStore', false) && method_exists('DbIniStore', 'joiningTransaction') && DbIniStore::joiningTransaction();
        if (!$join) self::$pendingSync = array();
        return $ok;
    }

    public static function markFlushed()
    {
        self::$pendingSync = array();
    }

    public static function get($pid, $file, $base = null)
    {
        return PlayerStateDb::load((int)$pid, (string)$file);
    }

    public static function exists($pid, $file)
    {
        return PlayerStateDb::exists((int)$pid, (string)$file);
    }

    public static function importData($pid, $file, $data)
    {
        // 迁移期间不逐条触发 player_char 镜像；迁移脚本在核心状态导入完成后统一同步一次。
        return PlayerStateDb::save((int)$pid, (string)$file, $data);
    }

    public static function render($pid, $file)
    {
        return DbIniStore::render(PlayerStateDb::load((int)$pid, (string)$file));
    }
}
