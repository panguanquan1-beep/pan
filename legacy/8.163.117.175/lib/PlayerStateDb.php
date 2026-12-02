<?php
/**
 * 玩家核心状态结构化存储。
 * zt / ztt / yl 不再以 INI 原文或 JSON 文档保存，统一使用共享键值表。
 * 每个玩家通过 player_id 区分，不创建任何玩家独立表。
 * PHP 5.6 兼容。
 *
 * 同一请求内的多次 save() 只更新内存并标记脏数据，在请求结束时一次性写入，
 * 避免旧 iniFile::updItem 每改一个键就 DELETE+全量 INSERT 一遍。
 */
class PlayerStateDb
{
    private static $cache = array();
    private static $flushRegistered = false;

    private static function cacheKey($pid, $domain)
    {
        return (int)$pid . '/' . (string)$domain;
    }

    private static function ku()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }

    private static function registerFlush()
    {
        if (self::$flushRegistered) return;
        self::$flushRegistered = true;
        require_once __DIR__ . '/DbIniStore.php';
        DbIniStore::registerFlush();
    }

    private static function cleanValue($value)
    {
        if (is_bool($value)) return $value ? '1' : '0';
        if ($value === null) return '';
        if (is_scalar($value)) return (string)$value;
        return '';
    }

    public static function exists($pid, $domain)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !in_array($domain, array('zt', 'ztt', 'yl'), true)) return false;
        $ck = self::cacheKey($pid, $domain);
        if (isset(self::$cache[$ck])) return !empty(self::$cache[$ck]['exists']);
        $st = self::ku()->prepare('SELECT 1 FROM player_state_kv WHERE player_id=? AND domain=? LIMIT 1');
        if (!$st) return false;
        $st->bind_param('is', $pid, $domain);
        $ok = $st->execute();
        $res = $ok ? $st->get_result() : false;
        $exists = ($res && $res->num_rows > 0);
        $st->close();
        return $exists;
    }

    public static function load($pid, $domain)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !in_array($domain, array('zt', 'ztt', 'yl'), true)) return array();
        $ck = self::cacheKey($pid, $domain);
        if (isset(self::$cache[$ck])) return self::$cache[$ck]['data'];
        $st = self::ku()->prepare('SELECT section_name,field_name,field_value FROM player_state_kv WHERE player_id=? AND domain=? ORDER BY seq,section_name,field_name');
        if (!$st) { error_log('PlayerStateDb load prepare: ' . self::ku()->error); return array(); }
        $st->bind_param('is', $pid, $domain);
        if (!$st->execute()) { error_log('PlayerStateDb load execute: ' . $st->error); $st->close(); return array(); }
        $res = $st->get_result();
        $data = array();
        $found = false;
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $found = true;
                $section = (string)$row['section_name'];
                $field = (string)$row['field_name'];
                // 空 section + 空 field 是空状态文件的存在标记，不暴露给游戏逻辑。
                if ($section === '' && $field === '') continue;
                if (!isset($data[$section])) $data[$section] = array();
                if ($field !== '') $data[$section][$field] = (string)$row['field_value'];
            }
        }
        $st->close();
        self::$cache[$ck] = array('data' => $data, 'dirty' => false, 'exists' => $found, 'persisted' => $data);
        return $data;
    }

    public static function save($pid, $domain, $data)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !in_array($domain, array('zt', 'ztt', 'yl'), true) || !is_array($data)) return false;
        // 银两已由 all_yl 独立管理；禁止把历史缓存区重新写回玩家状态表。
        if ($domain === 'yl' && isset($data['背包仓库银两'])) unset($data['背包仓库银两']);
        $ck = self::cacheKey($pid, $domain);
        $prev = isset(self::$cache[$ck]) ? self::$cache[$ck] : null;
        if ($prev && self::dataEqual(isset($prev['data']) ? $prev['data'] : array(), $data)) {
            if (!empty($prev['exists']) && empty($prev['dirty'])) return true;
            if (!empty($prev['persisted']) && self::dataEqual($prev['persisted'], $data)) {
                self::$cache[$ck]['data'] = $data;
                self::$cache[$ck]['dirty'] = false;
                return true;
            }
        }
        self::$cache[$ck] = array(
            'data' => $data,
            'dirty' => true,
            'exists' => true,
            'persisted' => ($prev && isset($prev['persisted'])) ? $prev['persisted'] : (isset($prev['data']) && empty($prev['dirty']) ? $prev['data'] : null),
        );
        self::registerFlush();
        return true;
    }

    /** 规范化后比较，供跳过未改动的 player_state_kv 写入。 */
    public static function dataEqual($a, $b)
    {
        return self::normalizeData($a) === self::normalizeData($b);
    }

    private static function normalizeData($data)
    {
        $out = array();
        if (!is_array($data)) return $out;
        foreach ($data as $section => $items) {
            $section = (string)$section;
            $out[$section] = array();
            if (!is_array($items)) continue;
            foreach ($items as $field => $value) {
                $out[$section][(string)$field] = self::cleanValue($value);
            }
        }
        return $out;
    }

    public static function markFlushed()
    {
        foreach (self::$cache as $ck => $row) {
            if (!empty($row['pendingClear'])) {
                self::$cache[$ck]['dirty'] = false;
                unset(self::$cache[$ck]['pendingClear']);
            }
        }
    }

    public static function persistOne($pid, $domain, $data)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !in_array($domain, array('zt', 'ztt', 'yl'), true) || !is_array($data)) return false;
        if ($domain === 'yl' && isset($data['背包仓库银两'])) unset($data['背包仓库银两']);
        $ck = self::cacheKey($pid, $domain);
        if (isset(self::$cache[$ck]['persisted']) && self::dataEqual(self::$cache[$ck]['persisted'], $data)) {
            return true;
        }
        $db = self::ku();
        $join = class_exists('DbIniStore', false) && method_exists('DbIniStore', 'joiningTransaction') && DbIniStore::joiningTransaction();
        if (!$join) {
            if (!$db->begin_transaction()) { error_log('PlayerStateDb transaction start failed: ' . $db->error); return false; }
        }
        $del = $db->prepare('DELETE FROM player_state_kv WHERE player_id=? AND domain=?');
        if (!$del) { if (!$join) $db->rollback(); error_log('PlayerStateDb delete prepare: ' . $db->error); return false; }
        $del->bind_param('is', $pid, $domain);
        $ok = $del->execute();
        $del->close();
        if (!$ok) { if (!$join) $db->rollback(); return false; }

        $ins = $db->prepare('INSERT INTO player_state_kv (player_id,domain,section_name,field_name,field_value,seq) VALUES (?,?,?,?,?,?)');
        if (!$ins) { if (!$join) $db->rollback(); error_log('PlayerStateDb insert prepare: ' . $db->error); return false; }
        $seq = 0;
        if (!$data) {
            // 空文件也必须有数据库存在标记，防止每次启动都回头读取旧磁盘副本。
            $section = ''; $emptyField = ''; $emptyValue = '';
            $ins->bind_param('issssi', $pid, $domain, $section, $emptyField, $emptyValue, $seq);
            if (!$ins->execute()) { $ins->close(); if (!$join) $db->rollback(); return false; }
            $seq++;
        }
        foreach ($data as $section => $items) {
            $section = (string)$section;
            if (strlen($section) > 240) { $ins->close(); if (!$join) $db->rollback(); return false; }
            $emptyField = '';
            $emptyValue = '';
            $ins->bind_param('issssi', $pid, $domain, $section, $emptyField, $emptyValue, $seq);
            if (!$ins->execute()) { error_log('PlayerStateDb section insert: ' . $ins->error); $ins->close(); if (!$join) $db->rollback(); return false; }
            $seq++;
            if (!is_array($items)) continue;
            foreach ($items as $field => $value) {
                $field = (string)$field;
                if ($field === '' || strlen($field) > 240) { $ins->close(); if (!$join) $db->rollback(); return false; }
                $value = self::cleanValue($value);
                $ins->bind_param('issssi', $pid, $domain, $section, $field, $value, $seq);
                if (!$ins->execute()) { error_log('PlayerStateDb value insert: ' . $ins->error); $ins->close(); if (!$join) $db->rollback(); return false; }
                $seq++;
            }
        }
        $ins->close();
        if (!$join) {
            if (!$db->commit()) { $db->rollback(); return false; }
        }
        if (isset(self::$cache[$ck])) self::$cache[$ck]['persisted'] = $data;
        return true;
    }

    public static function flushAll()
    {
        $ok = true;
        foreach (self::$cache as $ck => $row) {
            if (empty($row['dirty'])) continue;
            $parts = explode('/', $ck, 2);
            if (count($parts) !== 2) continue;
            $pid = (int)$parts[0];
            $domain = $parts[1];
            if (!self::persistOne($pid, $domain, isset($row['data']) ? $row['data'] : array())) {
                error_log('PlayerStateDb flush failed: ' . $ck);
                $ok = false;
                continue;
            }
            $join = class_exists('DbIniStore', false) && method_exists('DbIniStore', 'joiningTransaction') && DbIniStore::joiningTransaction();
            if ($join) self::$cache[$ck]['pendingClear'] = true;
            else self::$cache[$ck]['dirty'] = false;
        }
        return $ok;
    }

    public static function delete($pid, $domain)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !in_array($domain, array('zt', 'ztt', 'yl'), true)) return false;
        $ck = self::cacheKey($pid, $domain);
        unset(self::$cache[$ck]);
        $st = self::ku()->prepare('DELETE FROM player_state_kv WHERE player_id=? AND domain=?');
        if (!$st) return false;
        $st->bind_param('is', $pid, $domain);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }

    public static function deletePlayer($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        foreach (array('zt', 'ztt', 'yl') as $domain) unset(self::$cache[self::cacheKey($pid, $domain)]);
        $st = self::ku()->prepare('DELETE FROM player_state_kv WHERE player_id=?');
        if (!$st) return false;
        $st->bind_param('i', $pid);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }
}
