<?php
/**
 * 一次性状态迁移：将旧 game_state_store.raw_text / data_json 和物理 .ini 迁入共享关系键值表。
 * zt/ztt/yl -> player_state_kv；其它 INI 状态 -> game_state_kv；纯文本 -> game_state_text。
 * 旧测试账号 10000001 不参与玩家核心状态迁移。
 * PHP 5.6 兼容；不会删除任何源文件或玩家数据表。
 */
$root = realpath(__DIR__ . '/..');
$cfg = include $root . '/config/app.php';
if (PHP_SAPI !== 'cli') {
    $given = isset($_GET['key']) ? (string)$_GET['key'] : '';
    $expected = isset($cfg['gm_secret']) ? (string)$cfg['gm_secret'] : '';
    if ($expected === '' || !hash_equals($expected, $given)) {
        http_response_code(403);
        exit('Forbidden');
    }
}
set_time_limit(0);
ignore_user_abort(true);
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}
class_exists('PlayerStore');
class_exists('PlayerStateDb');

$db = DbIniStore::conn();
$ddl = array();
$ddl[] = "CREATE TABLE IF NOT EXISTS game_state_store (
  path_hash CHAR(64) NOT NULL,
  path_key VARCHAR(1024) NOT NULL,
  data_json LONGTEXT NOT NULL,
  raw_text LONGTEXT NOT NULL,
  source_md5 CHAR(32) NOT NULL DEFAULT '',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (path_hash), KEY idx_game_state_path (path_key(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
$ddl[] = "CREATE TABLE IF NOT EXISTS player_state_kv (
  player_id INT NOT NULL,
  domain VARCHAR(8) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  section_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  field_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT '',
  field_value LONGTEXT NOT NULL,
  seq INT NOT NULL DEFAULT 0,
  PRIMARY KEY (player_id,domain,section_name,field_name),
  KEY idx_player_state_order (player_id,domain,seq),
  KEY idx_player_state_domain (domain,section_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
$ddl[] = "CREATE TABLE IF NOT EXISTS game_state_kv (
  path_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  section_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  field_name VARCHAR(80) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT '',
  field_value LONGTEXT NOT NULL,
  seq INT NOT NULL DEFAULT 0,
  PRIMARY KEY (path_hash,section_name,field_name),
  KEY idx_game_state_order (path_hash,seq)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
$ddl[] = "CREATE TABLE IF NOT EXISTS game_state_text (
  path_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  text_value LONGTEXT NOT NULL,
  PRIMARY KEY (path_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
foreach ($ddl as $sql) {
    if (!$db->query($sql)) exit('创建状态数据库表失败：' . htmlspecialchars($db->error, ENT_QUOTES, 'UTF-8'));
}

function dbini_migrate_table_exists($db, $table)
{
    $st = $db->prepare('SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=? LIMIT 1');
    if (!$st) return false;
    $st->bind_param('s', $table);
    $ok = $st->execute();
    $r = $ok ? $st->get_result() : false;
    $exists = ($r && $r->num_rows > 0);
    $st->close();
    return $exists;
}

function dbini_parse_raw($raw)
{
    if ((string)$raw === '') return array(true, array());
    $parsed = @parse_ini_string((string)$raw, true, INI_SCANNER_RAW);
    return is_array($parsed) ? array(true, $parsed) : array(false, array());
}

function dbini_store_game_kv($db, $hash, $data)
{
    $st = $db->prepare('SELECT 1 FROM game_state_kv WHERE path_hash=? LIMIT 1');
    if (!$st) return false;
    $st->bind_param('s', $hash);
    $ok = $st->execute();
    $r = $ok ? $st->get_result() : false;
    $exists = ($r && $r->num_rows > 0);
    $st->close();
    if ($exists) return true;

    if (!$db->begin_transaction()) return false;
    $ins = $db->prepare('INSERT INTO game_state_kv (path_hash,section_name,field_name,field_value,seq) VALUES (?,?,?,?,?)');
    if (!$ins) { $db->rollback(); return false; }
    $seq = 0; $emptyField = ''; $emptyValue = '';
    foreach ($data as $section => $items) {
        $section = (string)$section;
        if (strlen($section) > 240) { $ins->close(); $db->rollback(); return false; }
        $ins->bind_param('ssssi', $hash, $section, $emptyField, $emptyValue, $seq);
        if (!$ins->execute()) { $ins->close(); $db->rollback(); return false; }
        $seq++;
        if (!is_array($items)) continue;
        foreach ($items as $field => $value) {
            $field = (string)$field;
            if ($field === '' || strlen($field) > 240) { $ins->close(); $db->rollback(); return false; }
            if (is_bool($value)) $value = $value ? '1' : '0';
            elseif ($value === null) $value = '';
            elseif (!is_scalar($value)) $value = '';
            else $value = (string)$value;
            $ins->bind_param('ssssi', $hash, $section, $field, $value, $seq);
            if (!$ins->execute()) { $ins->close(); $db->rollback(); return false; }
            $seq++;
        }
    }
    $ins->close();
    if (!$db->commit()) { $db->rollback(); return false; }
    return true;
}

function dbini_store_game_text($db, $hash, $text)
{
    $st = $db->prepare('INSERT INTO game_state_text (path_hash,text_value) VALUES (?,?) ON DUPLICATE KEY UPDATE text_value=VALUES(text_value)');
    if (!$st) return false;
    $st->bind_param('ss', $hash, $text);
    $ok = $st->execute();
    $st->close();
    return $ok;
}

function dbini_clear_legacy_text($db, $hash)
{
    $st = $db->prepare("UPDATE game_state_store SET raw_text='',data_json='{}' WHERE path_hash=?");
    if (!$st) return false;
    $st->bind_param('s', $hash);
    $ok = $st->execute();
    $st->close();
    return $ok;
}

function dbini_core_path($pathKey)
{
    if (preg_match('#^fqxy/ache/(\\d{8,})/(zt|ztt|yl)\\.ini$#', (string)$pathKey, $m)) {
        return array((int)$m[1], $m[2]);
    }
    return null;
}

$stats = array(
    'legacy_player_kv_imported' => 0,
    'existing_game_state_imported' => 0,
    'disk_ini_imported' => 0,
    'disk_ini_kept_existing_db' => 0,
    'opaque_text_preserved' => 0,
    'player_sample_skipped' => 0,
    'database_write_failed' => 0,
    'verification_failed' => 0,
    'player_char_synced' => 0,
    'player_char_orphan_state_skipped' => 0,
    'player_char_failed' => 0
);
$errors = array();

// 1. 已有 game_state_store 是当前 DB 状态来源：优先解析其中的 raw_text（旧运行时首选），JSON 作回退。
//    对 zt/ztt/yl 迁入 player_state_kv；对其它状态迁入 game_state_kv / game_state_text。
$rows = $db->query('SELECT path_hash,path_key,data_json,raw_text FROM game_state_store ORDER BY updated_at ASC');
if ($rows) {
    while ($row = $rows->fetch_assoc()) {
        $hash = (string)$row['path_hash'];
        $pathKey = (string)$row['path_key'];
        $core = dbini_core_path($pathKey);
        if (preg_match('#^(?:fqxy/)?ache/10000001(?:/|$)#', $pathKey)) { $stats['player_sample_skipped']++; continue; }
        list($rawOk, $rawData) = dbini_parse_raw((string)$row['raw_text']);
        $jsonData = json_decode((string)$row['data_json'], true);
        if (!is_array($jsonData)) $jsonData = array();
        $data = ($rawOk && (count($rawData) > 0 || count($jsonData) === 0)) ? $rawData : $jsonData;

        if ($core) {
            $pid = (int)$core[0]; $domain = $core[1];
            if ($pid === 10000001) { $stats['player_sample_skipped']++; continue; }
            if ($pid <= 10000000) continue;
            if (!PlayerStateDb::exists($pid, $domain)) {
                if (!PlayerStore::importData($pid, $domain, $data)) {
                    $stats['database_write_failed']++;
                    if (count($errors) < 50) $errors[] = '玩家核心状态导入失败：' . $pid . '/' . $domain;
                    continue;
                }
            }
            if (!dbini_clear_legacy_text($db, $hash)) {
                $stats['database_write_failed']++;
                if (count($errors) < 50) $errors[] = '清理旧核心状态原文失败：' . $pathKey;
            } else $stats['existing_game_state_imported']++;
            continue;
        }

        // 若目标 KV 已有数据，保留它；否则用数据库现存原文/JSON 完成迁移。
        $kvCheck = $db->prepare('SELECT 1 FROM game_state_kv WHERE path_hash=? LIMIT 1');
        if (!$kvCheck) { $stats['database_write_failed']++; continue; }
        $kvCheck->bind_param('s', $hash); $kvCheck->execute(); $kvRes = $kvCheck->get_result();
        $hasKv = ($kvRes && $kvRes->num_rows > 0); $kvCheck->close();
        $textCheck = $db->prepare('SELECT 1 FROM game_state_text WHERE path_hash=? LIMIT 1');
        if (!$textCheck) { $stats['database_write_failed']++; continue; }
        $textCheck->bind_param('s', $hash); $textCheck->execute(); $textRes = $textCheck->get_result();
        $hasText = ($textRes && $textRes->num_rows > 0); $textCheck->close();

        $ok = true;
        if (!$hasKv && count($data) > 0) $ok = dbini_store_game_kv($db, $hash, $data);
        if (!$hasText && !$rawOk && trim((string)$row['raw_text']) !== '') {
            $ok = dbini_store_game_text($db, $hash, (string)$row['raw_text']) && $ok;
            if ($ok) $stats['opaque_text_preserved']++;
        }
        // 空 INI 没有键值行但仍有元数据；data_json 保留空结构即可。
        if ($ok && dbini_clear_legacy_text($db, $hash)) $stats['existing_game_state_imported']++;
        else {
            $stats['database_write_failed']++;
            if (count($errors) < 50) $errors[] = '普通状态迁移失败：' . $pathKey;
        }
    }
    $rows->free();
} else {
    $errors[] = '读取 game_state_store 失败：' . $db->error;
}

// 2. 老版 player_ini_kv 只用于补齐 game_state_store 中不存在的 zt/ztt/yl，不覆盖现有 DB 状态。
if (dbini_migrate_table_exists($db, 'player_ini_kv')) {
    $groups = $db->query("SELECT DISTINCT player_id,file FROM player_ini_kv WHERE file IN ('zt','ztt','yl') ORDER BY player_id,file");
    if ($groups) {
        while ($g = $groups->fetch_assoc()) {
            $pid = (int)$g['player_id']; $domain = (string)$g['file'];
            if ($pid === 10000001) { $stats['player_sample_skipped']++; continue; }
            if ($pid <= 10000000 || PlayerStateDb::exists($pid, $domain)) continue;
            $q = $db->prepare('SELECT sec,k,v FROM player_ini_kv WHERE player_id=? AND file=? ORDER BY seq');
            if (!$q) { $stats['database_write_failed']++; continue; }
            $q->bind_param('is', $pid, $domain);
            if (!$q->execute()) { $q->close(); $stats['database_write_failed']++; continue; }
            $res = $q->get_result(); $data = array();
            if ($res) while ($r = $res->fetch_assoc()) {
                if (!isset($data[$r['sec']])) $data[$r['sec']] = array();
                if ($r['k'] !== "\0") $data[$r['sec']][$r['k']] = $r['v'];
            }
            $q->close();
            if (PlayerStore::importData($pid, $domain, $data)) $stats['legacy_player_kv_imported']++;
            else {
                $stats['database_write_failed']++;
                if (count($errors) < 50) $errors[] = '旧玩家键值迁移失败：' . $pid . '/' . $domain;
            }
        }
        $groups->free();
    }
}

// 3. 仅把数据库里没有记录的磁盘 INI 作为缺失项来源，绝不覆盖已经存在的 DB 状态。
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if (!$f->isFile() || strtolower($f->getExtension()) !== 'ini') continue;
    $full = $f->getPathname();
    $rel = ltrim(str_replace('\\', '/', substr($full, strlen($root))), '/');
    if (preg_match('#^(?:fqxy/)?ache/10000001(?:/|$)#', $rel)) { $stats['player_sample_skipped']++; continue; }
    $core = dbini_core_path($rel);
    if ($core) {
        $pid = (int)$core[0]; $domain = $core[1];
        if ($pid === 10000001) { $stats['player_sample_skipped']++; continue; }
        if (PlayerStateDb::exists($pid, $domain)) { $stats['disk_ini_kept_existing_db']++; continue; }
    } else {
        if (DbIniStore::exists($full)) { $stats['disk_ini_kept_existing_db']++; continue; }
    }

    $text = @file_get_contents($full);
    if ($text === false) {
        $stats['database_write_failed']++;
        if (count($errors) < 50) $errors[] = '读取缺失状态文件失败：' . $rel;
        continue;
    }
    list($parsedOk, $parsed) = dbini_parse_raw($text);
    if ($core) $saved = PlayerStore::importData($core[0], $core[1], $parsed);
    else $saved = DbIniStore::save($full, $parsedOk ? $parsed : array(), $parsedOk ? null : $text);
    if ($saved) {
        $stats['disk_ini_imported']++;
        if (!$parsedOk && !$core) $stats['opaque_text_preserved']++;
    } else {
        $stats['database_write_failed']++;
        if (count($errors) < 50) $errors[] = '缺失状态文件迁移失败：' . $rel;
    }
}

// 4. 核验所有源路径在新表中均有对应记录。
$it2 = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it2 as $f) {
    if (!$f->isFile() || strtolower($f->getExtension()) !== 'ini') continue;
    $full = $f->getPathname();
    $rel = ltrim(str_replace('\\', '/', substr($full, strlen($root))), '/');
    if (preg_match('#^(?:fqxy/)?ache/10000001(?:/|$)#', $rel)) continue;
    $core = PlayerStore::match($full);
    $hasRecord = $core ? PlayerStateDb::exists($core[0], $core[1]) : DbIniStore::exists($full);
    if (!$hasRecord) {
        $stats['verification_failed']++;
        if (count($errors) < 50) $errors[] = '新数据库状态记录缺失：' . $full;
    }
}

// 5. 建立角色资料查询表；只从本次迁移后的 zt/ztt 键值更新，不触碰旧样本。
$createChar = "CREATE TABLE IF NOT EXISTS player_char (
  player_id INT NOT NULL PRIMARY KEY,
  name VARCHAR(64) NOT NULL DEFAULT '', sex TINYINT NOT NULL DEFAULT 0, menpai TINYINT NOT NULL DEFAULT 0,
  level INT NOT NULL DEFAULT 1, exp DECIMAL(30,0) NOT NULL DEFAULT 0,
  title VARCHAR(64) NOT NULL DEFAULT '', guanzhi VARCHAR(64) NOT NULL DEFAULT '', vip INT NOT NULL DEFAULT 0,
  spouse_id INT NOT NULL DEFAULT 0, spouse_name VARCHAR(64) NOT NULL DEFAULT '',
  house VARCHAR(64) NOT NULL DEFAULT '', country_id INT NOT NULL DEFAULT 0, country VARCHAR(64) NOT NULL DEFAULT '',
  silver_bag DECIMAL(30,0) NOT NULL DEFAULT 0, silver_wh DECIMAL(30,0) NOT NULL DEFAULT 0,
  hp BIGINT NOT NULL DEFAULT 0, mp BIGINT NOT NULL DEFAULT 0, hp_max BIGINT NOT NULL DEFAULT 0, mp_max BIGINT NOT NULL DEFAULT 0,
  atk_min BIGINT NOT NULL DEFAULT 0, atk_max BIGINT NOT NULL DEFAULT 0, def_min BIGINT NOT NULL DEFAULT 0, def_max BIGINT NOT NULL DEFAULT 0,
  mag_min BIGINT NOT NULL DEFAULT 0, mag_max BIGINT NOT NULL DEFAULT 0,
  atk_ice INT NOT NULL DEFAULT 0, atk_fire INT NOT NULL DEFAULT 0, atk_thunder INT NOT NULL DEFAULT 0,
  def_ice INT NOT NULL DEFAULT 0, def_fire INT NOT NULL DEFAULT 0, def_thunder INT NOT NULL DEFAULT 0,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
if (!$db->query($createChar)) {
    $stats['player_char_failed']++;
    $errors[] = '创建 player_char 失败：' . $db->error;
} else {
    $__d = __DIR__;
    $__p = $__d;
    for ($__i = 0; $__i < 8 && !is_file($__d . '/src/autoload.php'); $__i++) {
        $__p = dirname($__d);
        if ($__p === $__d) {
            break;
        }
        $__d = $__p;
    }
    if (is_file($__d . '/src/autoload.php')) {
        require_once $__d . '/src/autoload.php';
    }
    class_exists('PlayerDb');
    $ids = array();
    $orphanResult = $db->query("SELECT COUNT(DISTINCT ps.player_id) AS n FROM player_state_kv ps LEFT JOIN all_zt z ON z.wjid=ps.player_id WHERE ps.domain='zt' AND ps.player_id<>10000001 AND z.wjid IS NULL");
    if ($orphanResult) { $orphanRow = $orphanResult->fetch_assoc(); $stats['player_char_orphan_state_skipped'] = (int)$orphanRow['n']; $orphanResult->free(); }
    $idResult = $db->query("SELECT DISTINCT ps.player_id FROM player_state_kv ps INNER JOIN all_zt z ON z.wjid=ps.player_id WHERE ps.domain='zt' AND ps.player_id<>10000001");
    if ($idResult) { while ($row = $idResult->fetch_assoc()) $ids[] = (int)$row['player_id']; $idResult->free(); }
    foreach ($ids as $pid) {
        $ok = PlayerDb::syncChar($pid);
        foreach (array('zt','ztt') as $domain) {
            if (PlayerStateDb::exists($pid, $domain)) {
                $data = PlayerStateDb::load($pid, $domain);
                if (!PlayerDb::syncCharFromState($pid, $domain, $data)) $ok = false;
            }
        }
        if ($ok) $stats['player_char_synced']++;
        else {
            $stats['player_char_failed']++;
            if (count($errors) < 50) $errors[] = 'player_char 同步失败：' . $pid;
        }
    }
}

$gsCount = $db->query('SELECT COUNT(*) AS n FROM game_state_store');
$gsRow = $gsCount ? $gsCount->fetch_assoc() : array('n' => 0);
$kvCount = $db->query('SELECT COUNT(*) AS n FROM game_state_kv');
$kvRow = $kvCount ? $kvCount->fetch_assoc() : array('n' => 0);
$psCount = $db->query('SELECT COUNT(*) AS n FROM player_state_kv');
$psRow = $psCount ? $psCount->fetch_assoc() : array('n' => 0);
$success = ($stats['database_write_failed'] === 0 && $stats['verification_failed'] === 0 && $stats['player_char_failed'] === 0 && empty($errors));
header('Content-Type: text/plain; charset=utf-8');
echo "DB 状态迁移核验结果\\n";
foreach ($stats as $key => $value) echo $key . ': ' . $value . "\\n";
echo 'game_state_store_rows: ' . (int)$gsRow['n'] . "\\n";
echo 'game_state_kv_rows: ' . (int)$kvRow['n'] . "\\n";
echo 'player_state_kv_rows: ' . (int)$psRow['n'] . "\\n";
echo 'success: ' . ($success ? 'YES' : 'NO') . "\\n";
if ($errors) {
    echo "\\n错误明细（最多50条）：\\n";
    foreach (array_slice($errors, 0, 50) as $error) echo '- ' . $error . "\\n";
}
echo "\\n说明：原始 .ini 文件不会被删除；此脚本只迁移 DB 记录和缺失数据。旧测试样本 10000001 不导入 player_state_kv/player_char。\\n";
