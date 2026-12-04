<?php

/**
 * 游戏状态仍按旧的 ini 路径读写，实际落在 game_state_* 与 player_state_kv。
 * 路径键算法与 PHP 5.6 的 DbIniStore 相同，已有存档不用迁移。
 */
class DbIniStore
{
    private static ?mysqli $db = null;
    private static ?string $root = null;
    /** @var array<string, mixed> */
    private static array $reqCache = [];
    /** @var array<string, array{path:string,data:array,dirty:bool,exists:bool,rawText:?string,persistFp:?string}> */
    private static array $mem = [];
    private static bool $flushRegistered = false;
    private static bool $joinTxn = false;

    public static function setRoot(string $root): void
    {
        $root = str_replace('\\', '/', $root);
        self::$root = rtrim($root, '/');
    }

    public static function root(): string
    {
        if (self::$root === null) {
            self::$root = \Hxxy\Config\AppConfig::legacyRoot();
        }
        return self::$root;
    }

    public static function conn(): mysqli
    {
        if (!self::$db instanceof mysqli) {
            try {
                self::$db = \Hxxy\Infrastructure\Db\Database::gameMysqli();
            } catch (Throwable $e) {
                error_log($e->getMessage());
                die($e->getMessage());
            }
        }
        return self::$db;
    }

    public static function hasConn(): bool
    {
        return self::$db instanceof mysqli;
    }

    public static function setJoinTransaction(bool $on): void
    {
        self::$joinTxn = $on;
    }

    public static function joiningTransaction(): bool
    {
        return self::$joinTxn;
    }

    public static function registerFlush(): void
    {
        if (self::$flushRegistered) {
            return;
        }
        self::$flushRegistered = true;
        register_shutdown_function([self::class, 'flushAll']);
    }

    public static function flushAll(): bool
    {
        return self::flushAllInner(true);
    }

    public static function pathKey($path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        $normIn = str_replace('\\', '/', $path);
        $cacheKey = preg_match('#^(?:/|[A-Za-z]:/)#', $normIn) ? $normIn : (getcwd() . '|' . $normIn);
        if (isset(self::$reqCache['pk:' . $cacheKey])) {
            return (string) self::$reqCache['pk:' . $cacheKey];
        }
        $path = $normIn;
        if (!preg_match('#^(?:/|[A-Za-z]:/)#', $path)) {
            $cwd = getcwd();
            $path = ($cwd === false ? '' : str_replace('\\', '/', $cwd)) . '/' . $path;
        }
        $path = self::mapPlayToLegacy($path);
        $parent = realpath(dirname($path));
        if ($parent !== false) {
            $path = $parent . '/' . basename($path);
        }
        $path = self::normalizeSegments($path);
        $root = self::root();
        if ($root !== '' && ($path === $root || str_starts_with($path, $root . '/'))) {
            $out = ltrim(substr($path, strlen($root)), '/');
        } else {
            $out = 'external:' . $path;
        }
        self::$reqCache['pk:' . $cacheKey] = $out;
        return $out;
    }

    /** 页面改到 src/Game 之后，相对的 ache/ 仍要落成原来的 fqxy/ache 键。 */
    private static function mapPlayToLegacy($path)
    {
        $path = str_replace('\\', '/', (string) $path);
        $play = \Hxxy\Config\AppConfig::projectRoot() . '/src/Game';
        $root = rtrim(str_replace('\\', '/', (string) self::root()), '/');
        if ($root === '') {
            return $path;
        }
        $legacy = $root . '/fqxy';
        $bases = [$play];
        $real = realpath($play);
        if ($real !== false) {
            $bases[] = str_replace('\\', '/', $real);
        }
        foreach ($bases as $base) {
            if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
                return $legacy . substr($path, strlen($base));
            }
        }
        return $path;
    }

    public static function isIniPath($path): bool
    {
        return is_string($path) && preg_match('/\.ini$/i', trim($path)) === 1;
    }

    public static function fileExists($path): bool
    {
        if (!self::isIniPath($path)) {
            return file_exists((string) $path);
        }
        $hit = self::memGet($path);
        if ($hit !== null) {
            return !empty($hit['exists']);
        }
        $key = 'ex:' . self::pathKey($path);
        if (array_key_exists($key, self::$reqCache)) {
            return (bool) self::$reqCache[$key];
        }
        $yes = self::exists($path);
        self::$reqCache[$key] = $yes;
        return $yes;
    }

    public static function isFile($path): bool
    {
        if (self::isIniPath($path)) {
            return self::exists($path);
        }
        return is_file((string) $path);
    }

    public static function exists($path): bool
    {
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            return PlayerStateDb::exists($player[0], $player[1]);
        }
        $hit = self::memGet($path);
        if ($hit !== null) {
            return !empty($hit['exists']);
        }
        $key = self::pathKey($path);
        if ($key === '') {
            return false;
        }
        $row = self::queryOne('SELECT 1 AS yes FROM game_state_store WHERE path_hash=? LIMIT 1', hash('sha256', $key));
        return $row !== null;
    }

    public static function load($path): array
    {
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            $data = PlayerStore::load($player[0], $player[1], $path);
            return is_array($data) ? $data : [];
        }
        $hit = self::memGet($path);
        if ($hit !== null) {
            return $hit['data'];
        }
        $key = self::pathKey($path);
        if ($key === '') {
            return [];
        }
        $data = self::loadKv(hash('sha256', $key));
        $data = self::expandCmdLinks($data);
        self::memPut($path, $data, false, self::exists($path));
        return $data;
    }

    public static function save($path, $data, $rawText = null): bool
    {
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            return (bool) PlayerStore::save($player[0], $player[1], $path, is_array($data) ? $data : [], $rawText === null ? '' : (string) $rawText);
        }
        if (self::pathKey($path) === '') {
            return false;
        }
        if (!is_array($data)) {
            $data = [];
        }
        foreach ($data as $section => $items) {
            if (!is_array($items)) {
                $data[$section] = [];
                continue;
            }
            foreach ($items as $k => $v) {
                $data[$section][$k] = self::valueString($v);
            }
        }
        return self::memPut($path, $data, true, true, $rawText === null ? null : (string) $rawText);
    }

    public static function delete($path): bool
    {
        self::memForget($path);
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            return (bool) PlayerStateDb::delete($player[0], $player[1]);
        }
        $key = self::pathKey($path);
        if ($key === '') {
            return false;
        }
        $hash = hash('sha256', $key);
        $db = self::conn();
        if (!$db->begin_transaction()) {
            return false;
        }
        foreach (['game_state_kv', 'game_state_text', 'game_state_store'] as $table) {
            $st = $db->prepare('DELETE FROM ' . $table . ' WHERE path_hash=?');
            if (!$st) {
                $db->rollback();
                return false;
            }
            $st->bind_param('s', $hash);
            $ok = $st->execute();
            $st->close();
            if (!$ok) {
                $db->rollback();
                return false;
            }
        }
        if (!$db->commit()) {
            $db->rollback();
            return false;
        }
        return true;
    }

    public static function unlinkPath($path): bool
    {
        if (self::isIniPath($path)) {
            return self::delete($path);
        }
        return @unlink((string) $path);
    }

    public static function fileGetContents($path, $useIncludePath = false, $context = null, $offset = 0, $maxLen = null)
    {
        if (!self::isIniPath($path)) {
            if ($context !== null) {
                return $maxLen === null
                    ? file_get_contents((string) $path, (bool) $useIncludePath, $context)
                    : file_get_contents((string) $path, (bool) $useIncludePath, $context, (int) $offset, (int) $maxLen);
            }
            return file_get_contents((string) $path, (bool) $useIncludePath);
        }
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            if (!PlayerStore::exists($player[0], $player[1])) {
                return false;
            }
            $text = PlayerStore::render($player[0], $player[1]);
        } else {
            $hit = self::memGet($path);
            if ($hit !== null) {
                if (empty($hit['exists'])) {
                    return false;
                }
                $text = ($hit['rawText'] !== null && $hit['rawText'] !== '') ? $hit['rawText'] : self::render($hit['data']);
            } else {
                $row = self::fetch($path);
                if ($row === null) {
                    return false;
                }
                $text = (string) $row['raw_text'];
            }
        }
        if ((int) $offset > 0) {
            $text = substr($text, (int) $offset);
        }
        if ($maxLen !== null) {
            $text = substr($text, 0, (int) $maxLen);
        }
        return $text;
    }

    public static function filePutContents($path, $data, $flags = 0, $context = null)
    {
        if (!self::isIniPath($path)) {
            return $context === null
                ? file_put_contents((string) $path, $data, (int) $flags)
                : file_put_contents((string) $path, $data, (int) $flags, $context);
        }
        $text = is_array($data) ? implode('', $data) : (string) $data;
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            if ($flags & FILE_APPEND) {
                $text = PlayerStore::render($player[0], $player[1]) . $text;
            }
            $parsed = @parse_ini_string($text, true, INI_SCANNER_RAW);
            if (!is_array($parsed)) {
                return false;
            }
            return PlayerStore::save($player[0], $player[1], $path, $parsed) ? strlen($text) : false;
        }
        if ($flags & FILE_APPEND) {
            $old = self::fileGetContents($path);
            if ($old !== false) {
                $text = $old . $text;
            }
        }
        return self::importText($path, $text) ? strlen($text) : false;
    }

    public static function parseIniFile($path, $processSections = true, $scannerMode = INI_SCANNER_NORMAL)
    {
        if (!self::isIniPath($path)) {
            return parse_ini_file((string) $path, (bool) $processSections, (int) $scannerMode);
        }
        $row = self::fetch($path);
        if ($row === null || !empty($row['is_text'])) {
            return false;
        }
        $parsed = @parse_ini_string((string) $row['raw_text'], (bool) $processSections, (int) $scannerMode);
        return is_array($parsed) ? $parsed : false;
    }

    public static function importText($path, $text): bool
    {
        $text = (string) $text;
        $data = @parse_ini_string($text, true, INI_SCANNER_RAW);
        if (!is_array($data)) {
            $data = [];
        }
        return self::save($path, $data, $text);
    }

    public static function render($data): string
    {
        if (!is_array($data)) {
            $data = [];
        }
        $out = '';
        foreach ($data as $section => $items) {
            $out .= '[' . $section . "]\r\n";
            if (!is_array($items)) {
                continue;
            }
            foreach ($items as $key => $value) {
                $out .= $key . ' = ' . self::valueString($value) . "\r\n";
            }
        }
        return $out;
    }

    /** @return list<string> */
    public static function pathsByPrefix($prefix): array
    {
        $key = rtrim(self::pathKey(rtrim((string) $prefix, '/\\')), '/');
        if ($key === '') {
            return [];
        }
        $like = $key . '/%';
        $db = self::conn();
        $st = $db->prepare('SELECT path_key FROM game_state_store WHERE path_key LIKE ? ORDER BY path_key');
        if (!$st) {
            return [];
        }
        $st->bind_param('s', $like);
        if (!$st->execute()) {
            $st->close();
            return [];
        }
        $res = $st->get_result();
        $out = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $out[$row['path_key']] = true;
            }
        }
        $st->close();
        $paths = array_keys($out);
        sort($paths, SORT_STRING);
        return $paths;
    }

    public static function deleteByPrefix($prefix): bool
    {
        $key = rtrim(self::pathKey(rtrim((string) $prefix, '/\\')), '/');
        if ($key === '') {
            return false;
        }
        $like = $key . '/%';
        $db = self::conn();
        if (!$db->begin_transaction()) {
            return false;
        }
        $st = $db->prepare('SELECT path_hash FROM game_state_store WHERE path_key LIKE ?');
        if (!$st) {
            $db->rollback();
            return false;
        }
        $st->bind_param('s', $like);
        if (!$st->execute()) {
            $st->close();
            $db->rollback();
            return false;
        }
        $hashes = [];
        $res = $st->get_result();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $hashes[] = (string) $row['path_hash'];
            }
        }
        $st->close();
        foreach ($hashes as $hash) {
            foreach (['game_state_kv', 'game_state_text', 'game_state_store'] as $table) {
                $del = $db->prepare('DELETE FROM ' . $table . ' WHERE path_hash=?');
                if (!$del) {
                    $db->rollback();
                    return false;
                }
                $del->bind_param('s', $hash);
                $ok = $del->execute();
                $del->close();
                if (!$ok) {
                    $db->rollback();
                    return false;
                }
            }
        }
        if (preg_match('#^fqxy/ache/(\d{8,})$#', $key, $m)) {
            $pid = (int) $m[1];
            $del = $db->prepare('DELETE FROM player_state_kv WHERE player_id=?');
            if (!$del) {
                $db->rollback();
                return false;
            }
            $del->bind_param('i', $pid);
            $ok = $del->execute();
            $del->close();
            if (!$ok) {
                $db->rollback();
                return false;
            }
        }
        if (!$db->commit()) {
            $db->rollback();
            return false;
        }
        $prefixKey = $key . '/';
        foreach (array_keys(self::$mem) as $mk) {
            if ($mk === $key || str_starts_with($mk, $prefixKey)) {
                unset(self::$mem[$mk]);
            }
        }
        return true;
    }

    /** @return array{data_json:string,raw_text:string,is_text:int}|null */
    public static function fetch($path): ?array
    {
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            $data = PlayerStore::load($player[0], $player[1], $path);
            if (!$data && !PlayerStore::exists($player[0], $player[1])) {
                return null;
            }
            $data = is_array($data) ? $data : [];
            return [
                'data_json' => json_encode($data, JSON_UNESCAPED_UNICODE) ?: '{}',
                'raw_text' => self::render($data),
                'is_text' => 0,
            ];
        }
        $hit = self::memGet($path);
        if ($hit !== null) {
            if (empty($hit['exists'])) {
                return null;
            }
            $raw = ($hit['rawText'] !== null && $hit['rawText'] !== '') ? $hit['rawText'] : self::render($hit['data']);
            return [
                'data_json' => json_encode($hit['data'], JSON_UNESCAPED_UNICODE) ?: '{}',
                'raw_text' => $raw,
                'is_text' => ($hit['rawText'] !== null && $hit['rawText'] !== '') ? 1 : 0,
            ];
        }
        $key = self::pathKey($path);
        if ($key === '') {
            return null;
        }
        $hash = hash('sha256', $key);
        $meta = self::queryOne('SELECT path_key FROM game_state_store WHERE path_hash=? LIMIT 1', $hash);
        if ($meta === null) {
            return null;
        }
        $data = self::expandCmdLinks(self::loadKv($hash));
        $txt = self::queryOne('SELECT text_value FROM game_state_text WHERE path_hash=? LIMIT 1', $hash);
        return [
            'data_json' => json_encode($data, JSON_UNESCAPED_UNICODE) ?: '{}',
            'raw_text' => $txt ? (string) $txt['text_value'] : self::render($data),
            'is_text' => $txt ? 1 : 0,
        ];
    }

    /** @param array<string, mixed> $data */
    public static function expandCmdLinks(array $data): array
    {
        if (!isset($data['__cmd_links']) || !is_array($data['__cmd_links'])) {
            return $data;
        }
        $raw = isset($data['__cmd_links']['s']) ? (string) $data['__cmd_links']['s'] : '';
        unset($data['__cmd_links']);
        if ($raw === '') {
            return $data;
        }
        $parsed = @unserialize($raw);
        if (!is_array($parsed) || count($parsed) < 2) {
            return $data;
        }
        $data['超链接值'] = is_array($parsed[0]) ? $parsed[0] : [];
        $data['超链接npc值'] = is_array($parsed[1]) ? $parsed[1] : [];
        return $data;
    }

    /** @param array<string, mixed> $data */
    public static function compactCmdLinks(array $data): array
    {
        if (!isset($data['超链接值']) && !isset($data['超链接npc值'])) {
            return $data;
        }
        $links = (isset($data['超链接值']) && is_array($data['超链接值'])) ? $data['超链接值'] : [];
        $npcs = (isset($data['超链接npc值']) && is_array($data['超链接npc值'])) ? $data['超链接npc值'] : [];
        unset($data['超链接值'], $data['超链接npc值'], $data['__cmd_links']);
        $data['__cmd_links'] = ['s' => serialize([$links, $npcs])];
        return $data;
    }

    private static function flushAllInner(bool $tryShared): bool
    {
        $db = self::$db;
        if (!$db instanceof mysqli && class_exists('ItemDb', false) && method_exists('ItemDb', 'hasConn') && ItemDb::hasConn()) {
            $db = ItemDb::conn();
            self::$db = $db;
        }
        $shared = false;
        if ($tryShared && $db instanceof mysqli) {
            $shared = (bool) @$db->begin_transaction();
            if ($shared) {
                self::setJoinTransaction(true);
            }
        }
        $ok = true;
        if (class_exists('PlayerStateDb', false) && !PlayerStateDb::flushAll()) {
            $ok = false;
        }
        if ($ok && class_exists('PlayerStore', false) && method_exists('PlayerStore', 'flushSync') && !PlayerStore::flushSync()) {
            $ok = false;
        }
        $persisted = [];
        if ($ok) {
            foreach (self::$mem as $key => $row) {
                if (empty($row['dirty'])) {
                    continue;
                }
                if (!self::persistNow($row['path'], $row['data'], $row['rawText'])) {
                    error_log('DbIniStore flush failed: ' . $key);
                    $ok = false;
                    if ($shared) {
                        break;
                    }
                    continue;
                }
                $persisted[] = $key;
                if (!$shared) {
                    self::$mem[$key]['dirty'] = false;
                }
            }
        }
        if ($shared && $db instanceof mysqli) {
            self::setJoinTransaction(false);
            if ($ok) {
                if (!$db->commit()) {
                    $ok = false;
                    $db->rollback();
                }
            } else {
                $db->rollback();
            }
            if (!$ok) {
                return self::flushAllInner(false);
            }
            foreach ($persisted as $key) {
                if (isset(self::$mem[$key])) {
                    self::$mem[$key]['dirty'] = false;
                }
            }
            if (class_exists('PlayerStateDb', false)) {
                PlayerStateDb::markFlushed();
            }
            if (class_exists('PlayerStore', false)) {
                PlayerStore::markFlushed();
            }
            return true;
        }
        return $ok;
    }

    private static function persistNow(string $path, array $data, ?string $rawText): bool
    {
        $player = self::playerMatch($path);
        if ($player) {
            self::ensurePlayerStore();
            return (bool) PlayerStateDb::persistOne($player[0], $player[1], $data);
        }
        $key = self::pathKey($path);
        if ($key === '') {
            return false;
        }
        $hash = hash('sha256', $key);
        $textValue = null;
        if ($rawText !== null && trim($rawText) !== '') {
            $parsed = @parse_ini_string($rawText, true, INI_SCANNER_RAW);
            if (!is_array($parsed)) {
                $textValue = $rawText;
            }
        }
        $md5 = md5($rawText === null ? self::render($data) : $rawText);
        $db = self::conn();
        $join = self::$joinTxn;
        if (!$join && !$db->begin_transaction()) {
            return false;
        }
        $st = $db->prepare("INSERT INTO game_state_store (path_hash,path_key,data_json,raw_text,source_md5) VALUES (?,?,'{}','',?) ON DUPLICATE KEY UPDATE path_key=VALUES(path_key),data_json='{}',raw_text='',source_md5=VALUES(source_md5),updated_at=CURRENT_TIMESTAMP");
        if (!$st) {
            if (!$join) {
                $db->rollback();
            }
            return false;
        }
        $st->bind_param('sss', $hash, $key, $md5);
        $ok = $st->execute();
        $st->close();
        if (!$ok) {
            if (!$join) {
                $db->rollback();
            }
            return false;
        }
        if (!self::storeKv($db, $hash, self::compactCmdLinks($data))) {
            if (!$join) {
                $db->rollback();
            }
            return false;
        }
        $st = $db->prepare('DELETE FROM game_state_text WHERE path_hash=?');
        if (!$st) {
            if (!$join) {
                $db->rollback();
            }
            return false;
        }
        $st->bind_param('s', $hash);
        $ok = $st->execute();
        $st->close();
        if (!$ok) {
            if (!$join) {
                $db->rollback();
            }
            return false;
        }
        if ($textValue !== null) {
            $st = $db->prepare('INSERT INTO game_state_text (path_hash,text_value) VALUES (?,?) ON DUPLICATE KEY UPDATE text_value=VALUES(text_value)');
            if (!$st) {
                if (!$join) {
                    $db->rollback();
                }
                return false;
            }
            $st->bind_param('ss', $hash, $textValue);
            $ok = $st->execute();
            $st->close();
            if (!$ok) {
                if (!$join) {
                    $db->rollback();
                }
                return false;
            }
        }
        if (!$join && !$db->commit()) {
            $db->rollback();
            return false;
        }
        return true;
    }

    /** @param array<string, mixed> $data */
    private static function storeKv(mysqli $db, string $hash, array $data): bool
    {
        $del = $db->prepare('DELETE FROM game_state_kv WHERE path_hash=?');
        if (!$del) {
            return false;
        }
        $del->bind_param('s', $hash);
        $ok = $del->execute();
        $del->close();
        if (!$ok) {
            return false;
        }
        $seq = 0;
        $ins = $db->prepare('INSERT INTO game_state_kv (path_hash,section_name,field_name,field_value,seq) VALUES (?,?,?,?,?)');
        if (!$ins) {
            return false;
        }
        foreach ($data as $section => $items) {
            $section = (string) $section;
            if (strlen($section) > 240) {
                $ins->close();
                return false;
            }
            $empty = '';
            $ins->bind_param('ssssi', $hash, $section, $empty, $empty, $seq);
            if (!$ins->execute()) {
                $ins->close();
                return false;
            }
            $seq++;
            if (!is_array($items)) {
                continue;
            }
            foreach ($items as $field => $value) {
                $field = (string) $field;
                if ($field === '' || strlen($field) > 240) {
                    $ins->close();
                    return false;
                }
                $stored = self::valueString($value);
                $ins->bind_param('ssssi', $hash, $section, $field, $stored, $seq);
                if (!$ins->execute()) {
                    $ins->close();
                    return false;
                }
                $seq++;
            }
        }
        $ins->close();
        return true;
    }

    /** @return array<string, array<string, string>> */
    private static function loadKv(string $hash): array
    {
        $db = self::conn();
        $st = $db->prepare('SELECT section_name,field_name,field_value FROM game_state_kv WHERE path_hash=? ORDER BY seq,section_name,field_name');
        if (!$st) {
            return [];
        }
        $st->bind_param('s', $hash);
        if (!$st->execute()) {
            $st->close();
            return [];
        }
        $res = $st->get_result();
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $sec = (string) $row['section_name'];
                if (!isset($data[$sec])) {
                    $data[$sec] = [];
                }
                if ((string) $row['field_name'] !== '') {
                    $data[$sec][(string) $row['field_name']] = (string) $row['field_value'];
                }
            }
        }
        $st->close();
        return $data;
    }

    /** @return array<string, mixed>|null */
    private static function queryOne(string $sql, string $hash): ?array
    {
        $db = self::conn();
        $st = $db->prepare($sql);
        if (!$st) {
            return null;
        }
        $st->bind_param('s', $hash);
        if (!$st->execute()) {
            $st->close();
            return null;
        }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ?: null;
    }

    /** @return array{0:int,1:string}|null */
    private static function playerMatch($path): ?array
    {
        self::ensurePlayerStore();
        $matched = PlayerStore::match($path);
        return is_array($matched) ? $matched : null;
    }

    private static function ensurePlayerStore(): void
    {
        if (!class_exists('PlayerStore', false)) {
            class_exists('PlayerStore');
        }
    }

    private static function valueString($value): string
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if ($value === null) {
            return '';
        }
        if (is_scalar($value)) {
            return (string) $value;
        }
        return '';
    }

    private static function normalizeSegments(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $out = [];
        foreach (explode('/', $path) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                array_pop($out);
                continue;
            }
            $out[] = $part;
        }
        return '/' . implode('/', $out);
    }

    /** @return array{path:string,data:array,dirty:bool,exists:bool,rawText:?string,persistFp:?string}|null */
    private static function memGet($path): ?array
    {
        $key = self::pathKey($path);
        return ($key !== '' && isset(self::$mem[$key])) ? self::$mem[$key] : null;
    }

    /** @param array<string, mixed> $data */
    private static function memPut($path, array $data, bool $dirty, bool $exists, ?string $rawText = null): bool
    {
        $key = self::pathKey($path);
        if ($key === '') {
            return false;
        }
        self::$mem[$key] = [
            'path' => (string) $path,
            'data' => $data,
            'dirty' => $dirty,
            'exists' => $exists,
            'rawText' => $rawText,
            'persistFp' => null,
        ];
        unset(self::$reqCache['ex:' . $key]);
        if ($dirty) {
            self::registerFlush();
        }
        return true;
    }

    private static function memForget($path): void
    {
        $key = self::pathKey($path);
        if ($key === '') {
            return;
        }
        unset(self::$mem[$key], self::$reqCache['ex:' . $key]);
    }
}
