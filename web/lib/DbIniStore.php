<?php
// 新骨架若已提供 DbIniStore，则不再声明旧类，避免 Cannot redeclare。
if (class_exists('DbIniStore', false)) {
    return;
}
/**
 * 全站数据库状态访问层。
 * 普通配置状态存入 game_state_kv；zt/ztt/yl 玩家核心状态存入 player_state_kv；
 * 少量不具备 INI 结构的文本存入 game_state_text。路径只作为记录标识，不访问磁盘 INI。
 * game_state_store 只保留路径元数据；旧 data_json/raw_text 列在迁移后清空，不参与运行时读取。
 * PHP 5.6 兼容。
 */
class DbIniStore
{
    private static $db = null;
    private static $root = null;
    private static $reqCache = array();

    public static function conn()
    {
        if (self::$db === null) {
            if (class_exists('ItemDb', false) && method_exists('ItemDb', 'hasConn') && ItemDb::hasConn()) {
                self::$db = ItemDb::conn();
                return self::$db;
            }
            $cfg = include __DIR__ . '/../config/app.php';
            $d = $cfg['db'];
            mysqli_report(MYSQLI_REPORT_OFF);
            $m = new mysqli($d['host'], $d['user'], $d['pass'], $d['game_db'], isset($d['port']) ? (int)$d['port'] : 3306);
            if ($m->connect_errno) {
                error_log('DbIniStore connection failed: ' . $m->connect_error);
                die('数据库连接失败，请检查 config/app.php');
            }
            $m->set_charset(isset($d['charset']) ? $d['charset'] : 'utf8mb4');
            self::$db = $m;
        }
        return self::$db;
    }

    public static function hasConn()
    {
        return self::$db !== null;
    }

    /** 把超链接两类从单行序列化还原为分类数组（兼容旧的逐键 KV）。 */
    public static function expandCmdLinks($data)
    {
        if (!is_array($data)) return $data;
        if (!isset($data['__cmd_links']) || !is_array($data['__cmd_links'])) return $data;
        $raw = isset($data['__cmd_links']['s']) ? $data['__cmd_links']['s'] : '';
        unset($data['__cmd_links']);
        if ($raw === '') return $data;
        $p = @unserialize($raw);
        if (!is_array($p) || count($p) < 2) return $data;
        $data['超链接值'] = is_array($p[0]) ? $p[0] : array();
        $data['超链接npc值'] = is_array($p[1]) ? $p[1] : array();
        return $data;
    }

    /** 落库前把超链接两类收成一行，避免每次点击 INSERT 上百行。内存中的 ini 仍是展开形态。 */
    public static function compactCmdLinks($data)
    {
        if (!is_array($data)) return $data;
        if (!isset($data['超链接值']) && !isset($data['超链接npc值'])) return $data;
        $links = (isset($data['超链接值']) && is_array($data['超链接值'])) ? $data['超链接值'] : array();
        $npcs = (isset($data['超链接npc值']) && is_array($data['超链接npc值'])) ? $data['超链接npc值'] : array();
        unset($data['超链接值'], $data['超链接npc值'], $data['__cmd_links']);
        $data['__cmd_links'] = array('s' => serialize(array($links, $npcs)));
        return $data;
    }

    public static function root()
    {
        if (self::$root === null) {
            $r = realpath(__DIR__ . '/..');
            if ($r === false) $r = dirname(__DIR__);
            $r = str_replace('\\', '/', $r);
            if ($r === '' || $r[0] !== '/') $r = '/' . $r;
            self::$root = rtrim($r, '/');
        }
        return self::$root;
    }

    private static function normalizeSegments($path)
    {
        $path = str_replace('\\', '/', $path);
        $parts = explode('/', $path);
        $out = array();
        foreach ($parts as $p) {
            if ($p === '' || $p === '.') continue;
            if ($p === '..') { if (count($out)) array_pop($out); continue; }
            $out[] = $p;
        }
        return '/' . implode('/', $out);
    }

    public static function pathKey($path)
    {
        $path = trim((string)$path);
        if ($path === '') return '';
        $normIn = str_replace('\\', '/', $path);
        // 相对路径的缓存键带上 cwd，避免 chdir 后命中错误结果
        $cacheKey = preg_match('#^(?:/|[A-Za-z]:/)#', $normIn) ? $normIn : (getcwd() . '|' . $normIn);
        if (isset(self::$reqCache['pk:' . $cacheKey])) return self::$reqCache['pk:' . $cacheKey];
        $path = $normIn;
        // 绝对路径判定要同时支持 /x 与 Windows 盘符 F:/x，否则盘符路径会被误当相对路径拼接
        if (!preg_match('#^(?:/|[A-Za-z]:/)#', $path)) $path = getcwd() . '/' . $path;
        $parent = realpath(dirname($path));
        if ($parent !== false) $path = $parent . '/' . basename($path);
        $path = self::normalizeSegments($path);
        $root = self::root();
        if ($root && ($path === $root || strpos($path, $root . '/') === 0)) {
            $out = ltrim(substr($path, strlen($root)), '/');
        } else {
            $out = 'external:' . $path;
        }
        self::$reqCache['pk:' . $cacheKey] = $out;
        return $out;
    }

    private static function cGet($k) { return array_key_exists($k, self::$reqCache) ? self::$reqCache[$k] : null; }
    private static function cSet($k, $v) { self::$reqCache[$k] = $v; return $v; }

    /** @var array 请求内缓存：pathKey => array(path,data,dirty,exists,rawText) */
    private static $mem = array();
    private static $flushRegistered = false;
    private static $joinTxn = false;

    public static function setJoinTransaction($on)
    {
        self::$joinTxn = $on ? true : false;
    }

    public static function joiningTransaction()
    {
        return self::$joinTxn;
    }

    /** 比较两份 ini 数组落库后是否相同（含超链接压缩）。 */
    public static function dataEqual($a, $b)
    {
        if (!is_array($a)) $a = array();
        if (!is_array($b)) $b = array();
        return self::kvRowsFromData(self::compactCmdLinks($a)) === self::kvRowsFromData(self::compactCmdLinks($b));
    }

    public static function registerFlush()
    {
        if (self::$flushRegistered) return;
        self::$flushRegistered = true;
        register_shutdown_function(array('DbIniStore', 'flushAll'));
    }

    public static function flushAll()
    {
        return self::flushAllInner(true);
    }

    private static function flushAllInner($tryShared)
    {
        $db = null;
        if (self::$db) $db = self::$db;
        elseif (class_exists('ItemDb', false) && method_exists('ItemDb', 'hasConn') && ItemDb::hasConn()) {
            $db = ItemDb::conn();
        }

        $shared = false;
        if ($tryShared && $db && method_exists($db, 'begin_transaction')) {
            $shared = @$db->begin_transaction() ? true : false;
            if ($shared) self::setJoinTransaction(true);
        }

        $ok = true;
        if (class_exists('PlayerStateDb', false)) {
            if (!PlayerStateDb::flushAll()) $ok = false;
        }
        if ($ok && class_exists('PlayerStore', false) && method_exists('PlayerStore', 'flushSync')) {
            if (!PlayerStore::flushSync()) $ok = false;
        }

        $persisted = array();
        if ($ok) {
            foreach (self::$mem as $key => $row) {
                if (empty($row['dirty'])) continue;
                $path = isset($row['path']) ? $row['path'] : $key;
                $data = isset($row['data']) && is_array($row['data']) ? $row['data'] : array();
                $raw = array_key_exists('rawText', $row) ? $row['rawText'] : null;
                if (!self::persistNow($path, $data, $raw)) {
                    error_log('DbIniStore flush failed: ' . $key);
                    $ok = false;
                    if ($shared) break;
                    continue;
                }
                $persisted[] = $key;
                if (!$shared) self::$mem[$key]['dirty'] = false;
            }
        }

        if ($shared) {
            self::setJoinTransaction(false);
            if ($ok) {
                if (!@$db->commit()) {
                    $ok = false;
                    @$db->rollback();
                }
            } else {
                @$db->rollback();
            }
            if (!$ok) {
                return self::flushAllInner(false);
            }
            foreach ($persisted as $key) {
                if (isset(self::$mem[$key])) self::$mem[$key]['dirty'] = false;
            }
            if (class_exists('PlayerStateDb', false) && method_exists('PlayerStateDb', 'markFlushed')) {
                PlayerStateDb::markFlushed();
            }
            if (class_exists('PlayerStore', false) && method_exists('PlayerStore', 'markFlushed')) {
                PlayerStore::markFlushed();
            }
            return true;
        }
        return $ok;
    }

    private static function memGet($path)
    {
        $key = self::pathKey($path);
        if ($key === '' || !isset(self::$mem[$key])) return null;
        return self::$mem[$key];
    }

    private static function memPut($path, $data, $dirty, $exists, $rawText = null)
    {
        $key = self::pathKey($path);
        if ($key === '') return false;
        $oldFp = (isset(self::$mem[$key]['persistFp']) ? self::$mem[$key]['persistFp'] : null);
        $data = is_array($data) ? $data : array();
        self::$mem[$key] = array(
            'path' => $path,
            'data' => $data,
            'dirty' => $dirty ? true : false,
            'exists' => $exists ? true : false,
            'rawText' => $rawText,
            'persistFp' => $dirty ? $oldFp : self::persistFingerprint($data, $rawText),
        );
        unset(self::$reqCache['ex:' . $key]);
        unset(self::$reqCache['gc:' . $key]);
        if ($dirty) self::registerFlush();
        return true;
    }

    private static function memForget($path)
    {
        $key = self::pathKey($path);
        if ($key === '') return;
        unset(self::$mem[$key]);
        unset(self::$reqCache['ex:' . $key]);
        unset(self::$reqCache['gc:' . $key]);
    }


    private static function playerStateMatch($path)
    {
        require_once __DIR__ . '/PlayerStore.php';
        return PlayerStore::match($path);
    }

    public static function isIniPath($path)
    {
        return is_string($path) && preg_match('/\.ini$/i', trim($path)) === 1;
    }

    private static function queryOne($sql, $types, $params)
    {
        $db = self::conn();
        $st = $db->prepare($sql);
        if (!$st) { error_log('DbIniStore prepare: ' . $db->error); return null; }
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { error_log('DbIniStore execute: ' . $st->error); $st->close(); return null; }
        $r = $st->get_result();
        $row = $r ? $r->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    private static function valueString($v)
    {
        if (is_bool($v)) return $v ? '1' : '0';
        if ($v === null) return '';
        if (is_scalar($v)) return (string)$v;
        return '';
    }

    public static function render($data)
    {
        if (!is_array($data)) $data = array();
        $out = '';
        foreach ($data as $section => $items) {
            $out .= '[' . $section . "]\r\n";
            if (is_array($items)) {
                foreach ($items as $key => $value) $out .= $key . ' = ' . self::valueString($value) . "\r\n";
            }
        }
        return $out;
    }

    private static function loadKv($hash)
    {
        $db = self::conn();
        $st = $db->prepare('SELECT section_name,field_name,field_value FROM game_state_kv WHERE path_hash=? ORDER BY seq,section_name,field_name');
        if (!$st) { error_log('DbIniStore KV load prepare: ' . $db->error); return null; }
        $st->bind_param('s', $hash);
        if (!$st->execute()) { error_log('DbIniStore KV load execute: ' . $st->error); $st->close(); return null; }
        $res = $st->get_result(); $data = array(); $found = false;
        if ($res) while ($row = $res->fetch_assoc()) {
            $found = true;
            $sec = (string)$row['section_name'];
            if (!isset($data[$sec])) $data[$sec] = array();
            if ((string)$row['field_name'] !== '') $data[$sec][(string)$row['field_name']] = (string)$row['field_value'];
        }
        $st->close();
        return $found ? $data : null;
    }

    /** 把 ini 数组展成 game_state_kv 行（含空字段的 section 标记），供一次或分片写入。 */
    public static function kvRowsFromData($data)
    {
        $rows = array();
        $seq = 0;
        if (!is_array($data)) return $rows;
        foreach ($data as $section => $items) {
            $section = (string)$section;
            if (strlen($section) > 240) return null;
            $rows[] = array($section, '', '', $seq);
            $seq++;
            if (!is_array($items)) continue;
            foreach ($items as $field => $value) {
                $field = (string)$field;
                if ($field === '' || strlen($field) > 240) return null;
                $rows[] = array($section, $field, self::valueString($value), $seq);
                $seq++;
            }
        }
        return $rows;
    }

    private static function persistFingerprint($data, $rawText = null)
    {
        if (!is_array($data)) $data = array();
        $rows = self::kvRowsFromData(self::compactCmdLinks($data));
        $textValue = null;
        if ($rawText !== null && trim((string)$rawText) !== '') {
            $checkParsed = @parse_ini_string((string)$rawText, true, INI_SCANNER_RAW);
            if (!is_array($checkParsed)) $textValue = (string)$rawText;
        }
        $md5 = md5($rawText === null ? self::render($data) : (string)$rawText);
        return serialize(array($rows, $textValue, $md5));
    }

    private static function insertKvChunk($db, $hash, $chunk)
    {
        $n = count($chunk);
        if ($n <= 0) return true;
        $sql = 'INSERT INTO game_state_kv (path_hash,section_name,field_name,field_value,seq) VALUES ' . implode(',', array_fill(0, $n, '(?,?,?,?,?)'));
        $st = $db->prepare($sql);
        if (!$st) return false;
        $types = str_repeat('ssssi', $n);
        $vals = array();
        $bind = array($types);
        $idx = 0;
        foreach ($chunk as $row) {
            $vals[$idx] = $hash; $bind[] = &$vals[$idx]; $idx++;
            $vals[$idx] = $row[0]; $bind[] = &$vals[$idx]; $idx++;
            $vals[$idx] = $row[1]; $bind[] = &$vals[$idx]; $idx++;
            $vals[$idx] = $row[2]; $bind[] = &$vals[$idx]; $idx++;
            $vals[$idx] = (int)$row[3]; $bind[] = &$vals[$idx]; $idx++;
        }
        if (!call_user_func_array(array($st, 'bind_param'), $bind)) { $st->close(); return false; }
        $ok = $st->execute();
        if (!$ok) error_log('DbIniStore KV chunk insert: ' . $st->error);
        $st->close();
        return $ok;
    }

    private static function storeKv($db, $hash, $data)
    {
        $del = $db->prepare('DELETE FROM game_state_kv WHERE path_hash=?');
        if (!$del) return false;
        $del->bind_param('s', $hash); $ok = $del->execute(); $del->close();
        if (!$ok) return false;
        $rows = self::kvRowsFromData($data);
        if ($rows === null) return false;
        if (!$rows) return true;
        $chunkSize = 50;
        $off = 0;
        $total = count($rows);
        while ($off < $total) {
            $chunk = array_slice($rows, $off, $chunkSize);
            if (!self::insertKvChunk($db, $hash, $chunk)) {
                // 分片失败时回退为逐行写入（兼容极旧 MySQL / 过短的 max_allowed_packet）
                $ins = $db->prepare('INSERT INTO game_state_kv (path_hash,section_name,field_name,field_value,seq) VALUES (?,?,?,?,?)');
                if (!$ins) return false;
                for ($i = $off; $i < $total; $i++) {
                    $section = $rows[$i][0];
                    $field = $rows[$i][1];
                    $value = $rows[$i][2];
                    $seq = (int)$rows[$i][3];
                    $ins->bind_param('ssssi', $hash, $section, $field, $value, $seq);
                    if (!$ins->execute()) { error_log('DbIniStore KV value insert: ' . $ins->error); $ins->close(); return false; }
                }
                $ins->close();
                return true;
            }
            $off += $chunkSize;
        }
        return true;
    }

    public static function fetch($path)
    {
        $player = self::playerStateMatch($path);
        if ($player) {
            $data = PlayerStore::load($player[0], $player[1], $path);
            if (!$data && !PlayerStore::exists($player[0], $player[1])) return null;
            $json = json_encode($data, JSON_UNESCAPED_UNICODE);
            return array('data_json' => $json === false ? '{}' : $json, 'raw_text' => self::render($data), 'is_text' => 0);
        }
        $hit = self::memGet($path);
        if ($hit !== null) {
            if (empty($hit['exists'])) return null;
            $data = $hit['data'];
            $json = json_encode($data, JSON_UNESCAPED_UNICODE);
            $raw = ($hit['rawText'] !== null && $hit['rawText'] !== '') ? (string)$hit['rawText'] : self::render($data);
            return array('data_json' => $json === false ? '{}' : $json, 'raw_text' => $raw, 'is_text' => ($hit['rawText'] !== null && $hit['rawText'] !== '') ? 1 : 0);
        }
        $key = self::pathKey($path);
        if ($key === '') return null;
        $hash = hash('sha256', $key);
        $meta = self::queryOne('SELECT path_key FROM game_state_store WHERE path_hash=? LIMIT 1', 's', array($hash));
        if (!$meta) return null;
        $data = self::loadKv($hash);
        if ($data === null) $data = array();
        $data = self::expandCmdLinks($data);
        $txt = self::queryOne('SELECT text_value FROM game_state_text WHERE path_hash=? LIMIT 1', 's', array($hash));
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        return array('data_json' => $json === false ? '{}' : $json, 'raw_text' => $txt ? (string)$txt['text_value'] : self::render($data), 'is_text' => $txt ? 1 : 0);
    }

    public static function load($path)
    {
        $player = self::playerStateMatch($path);
        if ($player) return PlayerStore::load($player[0], $player[1], $path);
        $hit = self::memGet($path);
        if ($hit !== null) return $hit['data'];
        $key = self::pathKey($path);
        if ($key === '') return array();
        $hash = hash('sha256', $key);
        $data = self::loadKv($hash);
        if ($data === null) $data = array();
        $data = self::expandCmdLinks($data);
        // 关系 KV 中没有字段时按空状态处理；是否存在由 exists() 单独判断。
        self::memPut($path, $data, false, self::exists($path));
        return $data;
    }

    public static function save($path, $data, $rawText = null)
    {
        $player = self::playerStateMatch($path);
        if ($player) return PlayerStore::save($player[0], $player[1], $path, $data, $rawText === null ? '' : $rawText);
        $key = self::pathKey($path);
        if ($key === '') return false;
        if (!is_array($data)) $data = array();
        foreach ($data as $section => $items) {
            if (!is_array($items)) { $data[$section] = array(); continue; }
            foreach ($items as $k => $v) $data[$section][$k] = self::valueString($v);
        }
        $hit = self::memGet($path);
        if ($hit !== null && !empty($hit['exists'])) {
            $oldRaw = array_key_exists('rawText', $hit) ? $hit['rawText'] : null;
            $rawSame = ($rawText === $oldRaw) || ((string)$rawText === (string)$oldRaw);
            if ($rawSame && self::dataEqual($hit['data'], $data)) return true;
        }
        return self::memPut($path, $data, true, true, $rawText);
    }

    private static function persistNow($path, $data, $rawText = null)
    {
        $player = self::playerStateMatch($path);
        if ($player) return PlayerStateDb::persistOne($player[0], $player[1], $data);
        $key = self::pathKey($path);
        if ($key === '') return false;
        if (!is_array($data)) $data = array();
        foreach ($data as $section => $items) {
            if (!is_array($items)) { $data[$section] = array(); continue; }
            foreach ($items as $k => $v) $data[$section][$k] = self::valueString($v);
        }
        // 不再把状态数组保存为 JSON 文档；game_state_store 只保留路径元数据。
        $hash = hash('sha256', $key);
        $textValue = null;
        if ($rawText !== null && trim((string)$rawText) !== '') {
            $checkParsed = @parse_ini_string((string)$rawText, true, INI_SCANNER_RAW);
            if (!is_array($checkParsed)) $textValue = (string)$rawText;
        }
        $md5 = md5($rawText === null ? self::render($data) : (string)$rawText);
        $fp = self::persistFingerprint($data, $rawText);
        $hit = self::memGet($path);
        if ($hit && isset($hit['persistFp']) && $hit['persistFp'] === $fp) {
            return true;
        }
        $db = self::conn();
        $join = self::$joinTxn;
        if (!$join) {
            if (!$db->begin_transaction()) return false;
        }
        $st = $db->prepare("INSERT INTO game_state_store (path_hash,path_key,data_json,raw_text,source_md5) VALUES (?,?,'{}','',?) ON DUPLICATE KEY UPDATE path_key=VALUES(path_key),data_json='{}',raw_text='',source_md5=VALUES(source_md5),updated_at=CURRENT_TIMESTAMP");
        if (!$st) { if (!$join) $db->rollback(); error_log('DbIniStore save prepare: ' . $db->error); return false; }
        $st->bind_param('sss', $hash, $key, $md5);
        $ok = $st->execute(); $st->close();
        if (!$ok) { if (!$join) $db->rollback(); error_log('DbIniStore save metadata: ' . $db->error); return false; }
        $kvData = self::compactCmdLinks($data);
        if (!self::storeKv($db, $hash, $kvData)) { if (!$join) $db->rollback(); return false; }
        $st = $db->prepare('DELETE FROM game_state_text WHERE path_hash=?');
        if (!$st) { if (!$join) $db->rollback(); return false; }
        $st->bind_param('s', $hash); $ok = $st->execute(); $st->close();
        if (!$ok) { if (!$join) $db->rollback(); return false; }
        if ($textValue !== null) {
            $st = $db->prepare('INSERT INTO game_state_text (path_hash,text_value) VALUES (?,?) ON DUPLICATE KEY UPDATE text_value=VALUES(text_value)');
            if (!$st) { if (!$join) $db->rollback(); return false; }
            $st->bind_param('ss', $hash, $textValue); $ok = $st->execute(); $st->close();
            if (!$ok) { if (!$join) $db->rollback(); return false; }
        }
        if (!$join) {
            if (!$db->commit()) { $db->rollback(); return false; }
        }
        $memKey = self::pathKey($path);
        if ($memKey !== '' && isset(self::$mem[$memKey])) self::$mem[$memKey]['persistFp'] = $fp;
        return true;
    }

    public static function importText($path, $text)
    {
        $text = (string)$text;
        $data = @parse_ini_string($text, true, INI_SCANNER_RAW);
        if (!is_array($data)) $data = array();
        return self::save($path, $data, $text);
    }

    private static function forgetCache($path)
    {
        self::memForget($path);
    }

    public static function delete($path)
    {
        self::forgetCache($path);
        $player = self::playerStateMatch($path);
        if ($player) return PlayerStateDb::delete($player[0], $player[1]);
        $key = self::pathKey($path);
        if ($key === '') return false;
        $hash = hash('sha256', $key); $db = self::conn();
        if (!$db->begin_transaction()) return false;
        foreach (array('game_state_kv', 'game_state_text', 'game_state_store') as $table) {
            $st = $db->prepare('DELETE FROM ' . $table . ' WHERE path_hash=?');
            if (!$st) { $db->rollback(); return false; }
            $st->bind_param('s', $hash); $ok = $st->execute(); $st->close();
            if (!$ok) { $db->rollback(); return false; }
        }
        if (!$db->commit()) { $db->rollback(); return false; }
        return true;
    }

    public static function exists($path)
    {
        $player = self::playerStateMatch($path);
        if ($player) return PlayerStateDb::exists($player[0], $player[1]);
        $hit = self::memGet($path);
        if ($hit !== null) return !empty($hit['exists']);
        $key = self::pathKey($path);
        if ($key === '') return false;
        $r = self::queryOne('SELECT 1 AS yes FROM game_state_store WHERE path_hash=? LIMIT 1', 's', array(hash('sha256', $key)));
        return $r ? true : false;
    }

    public static function pathsByPrefix($prefix)
    {
        $key = rtrim(self::pathKey(rtrim((string)$prefix, '/\\')), '/');
        if ($key === '') return array();
        $like = $key . '/%'; $db = self::conn();
        $st = $db->prepare('SELECT path_key FROM game_state_store WHERE path_key LIKE ? ORDER BY path_key');
        if (!$st) return array();
        $st->bind_param('s', $like);
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result(); $out = array();
        while ($row = $res->fetch_assoc()) $out[$row['path_key']] = true;
        $st->close();
        if ($key === 'fqxy/ache' || preg_match('#^fqxy/ache/\d{8,}$#', $key)) {
            if (preg_match('#^fqxy/ache/(\d{8,})$#', $key, $m)) {
                $q = $db->prepare('SELECT DISTINCT domain FROM player_state_kv WHERE player_id=?');
                if ($q) {
                    $pid = (int)$m[1]; $q->bind_param('i', $pid);
                    if ($q->execute()) { $rr = $q->get_result(); while ($r = $rr->fetch_assoc()) $out[$key . '/' . $r['domain'] . '.ini'] = true; }
                    $q->close();
                }
            } else {
                $q = $db->prepare('SELECT DISTINCT player_id,domain FROM player_state_kv ORDER BY player_id,domain');
                if ($q && $q->execute()) {
                    $rr = $q->get_result(); while ($r = $rr->fetch_assoc()) $out['fqxy/ache/' . (int)$r['player_id'] . '/' . $r['domain'] . '.ini'] = true;
                    $q->close();
                } elseif ($q) $q->close();
            }
        }
        $paths = array_keys($out); sort($paths, SORT_STRING); return $paths;
    }

    public static function deleteByPrefix($prefix)
    {
        $key = rtrim(self::pathKey(rtrim((string)$prefix, '/\\')), '/');
        if ($key === '') return false;
        $like = $key . '/%';
        $db = self::conn();
        if (!$db->begin_transaction()) return false;

        // 先取出路径 hash，再逐表删除，避开 MySQL 对同表子查询删除的 1093 限制。
        $hashes = array();
        $st = $db->prepare('SELECT path_hash FROM game_state_store WHERE path_key LIKE ?');
        if (!$st) { $db->rollback(); return false; }
        $st->bind_param('s', $like);
        if (!$st->execute()) { $st->close(); $db->rollback(); return false; }
        $res = $st->get_result();
        if ($res) while ($row = $res->fetch_assoc()) $hashes[] = (string)$row['path_hash'];
        $st->close();

        foreach ($hashes as $hash) {
            foreach (array('game_state_kv', 'game_state_text', 'game_state_store') as $table) {
                $del = $db->prepare('DELETE FROM ' . $table . ' WHERE path_hash=?');
                if (!$del) { $db->rollback(); return false; }
                $del->bind_param('s', $hash);
                $ok = $del->execute();
                $del->close();
                if (!$ok) { $db->rollback(); return false; }
            }
        }

        // 玩家目录中的 zt/ztt/yl 已迁入 player_state_kv，不存在对应 game_state_store 路径。
        if (preg_match('#^fqxy/ache/(\d{8,})$#', $key, $m)) {
            $pid = (int)$m[1];
            $del = $db->prepare('DELETE FROM player_state_kv WHERE player_id=?');
            if (!$del) { $db->rollback(); return false; }
            $del->bind_param('i', $pid);
            $ok = $del->execute();
            $del->close();
            if (!$ok) { $db->rollback(); return false; }
        } elseif ($key === 'fqxy/ache') {
            $del = $db->prepare("DELETE FROM player_state_kv WHERE domain IN ('zt','ztt','yl')");
            if (!$del) { $db->rollback(); return false; }
            $ok = $del->execute();
            $del->close();
            if (!$ok) { $db->rollback(); return false; }
        }

        if (!$db->commit()) { $db->rollback(); return false; }
        $prefix = $key . '/';
        foreach (array_keys(self::$mem) as $mk) {
            if ($mk === $key || strpos($mk, $prefix) === 0) unset(self::$mem[$mk]);
        }
        return true;
    }

    public static function fileExists($path)
    {
        if (self::isIniPath($path)) {
            $hit = self::memGet($path);
            if ($hit !== null) return !empty($hit['exists']);
            $k = 'ex:' . self::pathKey($path);
            $cached = self::cGet($k);
            if ($cached !== null) return $cached;
            return self::cSet($k, self::exists($path));
        }
        return file_exists($path);
    }

    public static function isFile($path)
    {
        if (self::isIniPath($path)) return self::exists($path);
        return is_file($path);
    }

    public static function unlinkPath($path)
    {
        if (self::isIniPath($path)) return self::delete($path);
        return @unlink($path);
    }

    public static function fileGetContents($path, $useIncludePath = false, $context = null, $offset = 0, $maxLen = null)
    {
        if (self::isIniPath($path) && $offset == 0 && $maxLen === null) {
            $k = 'gc:' . self::pathKey($path);
            $hit = self::cGet($k);
            if ($hit !== null) return $hit;
        }
        if (!self::isIniPath($path)) {
            if ($context !== null) return $maxLen === null ? file_get_contents($path, $useIncludePath, $context) : file_get_contents($path, $useIncludePath, $context, $offset, $maxLen);
            if ($offset !== 0 || $maxLen !== null) return file_get_contents($path, $useIncludePath, null, $offset, $maxLen === null ? -1 : $maxLen);
            return file_get_contents($path, $useIncludePath);
        }
        $player = self::playerStateMatch($path);
        if ($player) {
            if (!PlayerStore::exists($player[0], $player[1])) return false;
            $text = PlayerStore::render($player[0], $player[1]);
        } else {
            $hit = self::memGet($path);
            if ($hit !== null) {
                if (empty($hit['exists'])) return false;
                if ($hit['rawText'] !== null && $hit['rawText'] !== '') $text = (string)$hit['rawText'];
                else $text = self::render($hit['data']);
            } else {
                $r = self::fetch($path);
                if (!$r) return false;
                $text = (string)$r['raw_text'];
            }
        }
        if ($offset > 0) $text = substr($text, (int)$offset);
        if ($maxLen !== null) $text = substr($text, 0, (int)$maxLen);
        if (self::isIniPath($path) && $offset == 0 && $maxLen === null) {
            self::cSet('gc:' . self::pathKey($path), $text);
        }
        return $text;
    }

    public static function filePutContents($path, $data, $flags = 0, $context = null)
    {
        if (!self::isIniPath($path)) return $context === null ? file_put_contents($path, $data, $flags) : file_put_contents($path, $data, $flags, $context);
        $text = is_array($data) ? implode('', $data) : (string)$data;
        $player = self::playerStateMatch($path);
        if ($player) {
            if ($flags & FILE_APPEND) $text = PlayerStore::render($player[0], $player[1]) . $text;
            $parsed = @parse_ini_string($text, true, INI_SCANNER_RAW);
            if (!is_array($parsed)) return false;
            return PlayerStore::save($player[0], $player[1], $path, $parsed) ? strlen($text) : false;
        }
        if ($flags & FILE_APPEND) {
            $old = self::fileGetContents($path);
            if ($old !== false) $text = $old . $text;
        }
        if (!self::importText($path, $text)) return false;
        return strlen($text);
    }

    public static function parseIniFile($path, $processSections = true, $scannerMode = INI_SCANNER_NORMAL)
    {
        if (!self::isIniPath($path)) return parse_ini_file($path, $processSections, $scannerMode);
        $r = self::fetch($path);
        if (!$r) return false;
        if (!empty($r['is_text'])) return false;
        $parsed = @parse_ini_string((string)$r['raw_text'], $processSections, $scannerMode);
        return is_array($parsed) ? $parsed : false;
    }
}
