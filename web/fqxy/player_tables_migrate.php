<?php
/**
 * 玩家分表 -> 按数据类型合并到共享表。
 * PHP 5.6 / MySQL mysql_* 兼容。
 * 必须先停止游戏访问，再通过 ?key=config/app.php 中的 gm_secret 执行。
 * 所有共享表和行数核验成功后才会删除旧的玩家分表。
 */
$root = realpath(__DIR__ . '/..');
$cfg = @include $root . '/config/app.php';
$expected = is_array($cfg) && isset($cfg['gm_secret']) ? (string)$cfg['gm_secret'] : '';
$given = isset($_GET['key']) ? (string)$_GET['key'] : '';
if (PHP_SAPI !== 'cli') {
    $valid = ($expected !== '' && function_exists('hash_equals')) ? hash_equals($expected, $given) : ($expected !== '' && $expected === $given);
    if (!$valid) { http_response_code(403); exit('Forbidden'); }
}

set_time_limit(0);
ignore_user_abort(true);
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}
require_once __DIR__ . '/sql/mysql.php';
@mysql_query('SET NAMES utf8', $conn);

function pmt_out($s) { echo htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8') . "\n"; }
function pmt_fail($s) { $GLOBALS['pmt_errors'][] = $s; }
function pmt_q($s) { return "'" . mysql_real_escape_string((string)$s, $GLOBALS['conn']) . "'"; }
function pmt_table_exists($table) {
    $sql = "SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=" . pmt_q($table) . " LIMIT 1";
    $r = @mysql_query($sql, $GLOBALS['conn']);
    if (!$r) return false;
    $yes = mysql_num_rows($r) > 0; mysql_free_result($r); return $yes;
}
function pmt_count($table, $where = '') {
    $sql = "SELECT COUNT(*) FROM `" . preg_replace('/[^a-zA-Z0-9_]/', '', $table) . "`" . $where;
    $r = @mysql_query($sql, $GLOBALS['conn']);
    if (!$r) return false;
    $row = mysql_fetch_row($r); mysql_free_result($r);
    return isset($row[0]) ? (int)$row[0] : false;
}
function pmt_columns($table) {
    $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $r = @mysql_query("SHOW COLUMNS FROM `" . $table . "`", $GLOBALS['conn']);
    if (!$r) return false;
    $out = array();
    while ($row = mysql_fetch_assoc($r)) $out[strtolower($row['Field'])] = array('name' => $row['Field'], 'type' => strtolower($row['Type']));
    mysql_free_result($r);
    return $out;
}
function pmt_schema_compatible($sourceCols, $targetCols) {
    if (!is_array($sourceCols) || !is_array($targetCols)) return false;
    unset($sourceCols['wjid'], $targetCols['wjid']);
    if (count($sourceCols) !== count($targetCols)) return false;
    foreach ($sourceCols as $k => $v) {
        if (!isset($targetCols[$k]) || $targetCols[$k]['type'] !== $v['type']) return false;
    }
    return true;
}
function pmt_ledger_row($legacy) {
    $r = @mysql_query("SELECT status,source_rows,target_rows FROM xy_player_table_migration WHERE legacy_table=" . pmt_q($legacy) . " LIMIT 1", $GLOBALS['conn']);
    if (!$r) return false;
    $row = mysql_fetch_assoc($r); mysql_free_result($r); return $row ? $row : null;
}

$GLOBALS['pmt_errors'] = array();
$prefixes = array(
    'txlevel','cwzbb','zgvip','zzck','ckwp','ckqt','ckzb','gswp','gsqt','gszb',
    'yxrw','dyxx','jfdj','wpp','zbb','jnn','xl','zb','wp','hd','hy','qd','qt',
    'sw','zz','cw','fb','tx','zf'
);

$createMap = "CREATE TABLE IF NOT EXISTS xy_player_table_map (
  legacy_prefix VARCHAR(32) NOT NULL,
  shared_table VARCHAR(64) NOT NULL,
  enabled TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (legacy_prefix),
  UNIQUE KEY uq_shared_table (shared_table)
) ENGINE=InnoDB DEFAULT CHARSET=utf8";
$createLedger = "CREATE TABLE IF NOT EXISTS xy_player_table_migration (
  legacy_table VARCHAR(64) NOT NULL,
  legacy_prefix VARCHAR(32) NOT NULL,
  player_id BIGINT NOT NULL,
  shared_table VARCHAR(64) NOT NULL,
  source_rows BIGINT NOT NULL DEFAULT 0,
  target_rows BIGINT NOT NULL DEFAULT 0,
  status VARCHAR(16) NOT NULL DEFAULT 'copying',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (legacy_table),
  KEY idx_player (player_id),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8";
if (!mysql_query($createMap, $conn)) pmt_fail('创建 xy_player_table_map 失败：' . mysql_error($conn));
if (!mysql_query($createLedger, $conn)) pmt_fail('创建 xy_player_table_migration 失败：' . mysql_error($conn));
if ($GLOBALS['pmt_errors']) {
    echo "<pre>安装共享表迁移登记表失败。\n"; foreach ($GLOBALS['pmt_errors'] as $e) pmt_out($e); echo "</pre>"; exit;
}

// 将固定前缀写入映射表；运行期只会把这些旧表名映射到对应共享表。
foreach ($prefixes as $prefix) {
    $shared = 'xy_player_' . $prefix;
    $sql = "INSERT INTO xy_player_table_map (legacy_prefix,shared_table,enabled) VALUES (" . pmt_q($prefix) . "," . pmt_q($shared) . ",1) ON DUPLICATE KEY UPDATE shared_table=VALUES(shared_table),enabled=1";
    if (!mysql_query($sql, $conn)) pmt_fail('登记表类型失败：' . $prefix . '：' . mysql_error($conn));
}

// 列出当前数据库表，并仅挑选已确认属于玩家的前缀 + 玩家ID表名。
$allTables = array();
$r = mysql_query("SELECT table_name FROM information_schema.tables WHERE table_schema=DATABASE()", $conn);
if (!$r) pmt_fail('读取数据库表列表失败：' . mysql_error($conn));
else {
    while ($row = mysql_fetch_assoc($r)) $allTables[] = $row['table_name'];
    mysql_free_result($r);
}
$sourceByPrefix = array();
foreach ($prefixes as $prefix) {
    $rx = '/^' . preg_quote($prefix, '/') . '([0-9]{8,})$/i';
    foreach ($allTables as $table) {
        if (!preg_match($rx, $table, $m)) continue;
        $pid = (int)$m[1];
        if ($pid <= 10000000) continue;
        $sourceByPrefix[$prefix][] = array('table' => $table, 'pid' => $pid);
    }
}

$stats = array('source_tables' => 0, 'rows_copied' => 0, 'already_migrated' => 0, 'shared_tables' => 0, 'old_tables_dropped' => 0);
$allSources = array();
foreach ($sourceByPrefix as $prefix => $list) foreach ($list as $item) $allSources[] = $item;
$stats['source_tables'] = count($allSources);

// 每个类型只建一张共享表；字段/类型必须能容纳全部旧玩家表。
foreach ($sourceByPrefix as $prefix => $list) {
    if (!$list) continue;
    $shared = 'xy_player_' . $prefix;
    if (!pmt_table_exists($shared)) {
        $template = $list[0]['table'];
        if (!mysql_query("CREATE TABLE `" . $shared . "` LIKE `" . $template . "`", $conn)) {
            pmt_fail('创建共享表失败：' . $shared . '：' . mysql_error($conn));
            continue;
        }
    }
    if (!PlayerSqlCompat::ensureSharedSchema($shared, $conn)) {
        pmt_fail('共享表结构升级失败：' . $shared . '：' . mysql_error($conn));
        continue;
    }
    $stats['shared_tables']++;
    $targetCols = pmt_columns($shared);
    if (!$targetCols || !isset($targetCols['wjid'])) {
        pmt_fail('共享表缺少 wjid 字段：' . $shared);
        continue;
    }
    foreach ($list as $item) {
        $legacy = $item['table']; $pid = (int)$item['pid'];
        $sourceCols = pmt_columns($legacy);
        if (!$sourceCols || !pmt_schema_compatible($sourceCols, $targetCols)) {
            pmt_fail('表结构与共享表不一致，已保留原表：' . $legacy . ' -> ' . $shared);
            continue;
        }
        $sourceCount = pmt_count($legacy);
        $targetCount = pmt_count($shared, ' WHERE `wjid`=' . $pid);
        if ($sourceCount === false || $targetCount === false) {
            pmt_fail('读取行数失败：' . $legacy . '：' . mysql_error($conn));
            continue;
        }
        $ledger = pmt_ledger_row($legacy);
        if ($ledger && $ledger['status'] === 'done') {
            if ((int)$ledger['source_rows'] !== $sourceCount || $targetCount !== $sourceCount) {
                pmt_fail('已迁移表的行数发生变化，停止删除原表：' . $legacy . '（原表=' . $sourceCount . '，共享表=' . $targetCount . '）');
            } else {
                $stats['already_migrated']++;
            }
            continue;
        }
        if (!$ledger && $targetCount > 0) {
            pmt_fail('共享表已经存在该玩家的数据但没有迁移记录，为避免覆盖而停止：' . $legacy . '（玩家ID=' . $pid . '）');
            continue;
        }

        // copying 状态可安全重试：旧表仍在，故先清除上次未完成的该玩家拷贝，再完整重拷。
        if ($ledger && $ledger['status'] === 'copying') {
            if (!mysql_query("DELETE FROM `" . $shared . "` WHERE `wjid`=" . $pid, $conn)) {
                pmt_fail('清理未完成迁移的共享记录失败：' . $legacy . '：' . mysql_error($conn));
                continue;
            }
        }
        $upsert = "INSERT INTO xy_player_table_migration (legacy_table,legacy_prefix,player_id,shared_table,source_rows,target_rows,status) VALUES (" .
            pmt_q($legacy) . "," . pmt_q($prefix) . "," . $pid . "," . pmt_q($shared) . "," . $sourceCount . ",0,'copying') " .
            "ON DUPLICATE KEY UPDATE source_rows=VALUES(source_rows),status='copying',updated_at=CURRENT_TIMESTAMP";
        if (!mysql_query($upsert, $conn)) { pmt_fail('写入迁移进度失败：' . $legacy . '：' . mysql_error($conn)); continue; }

        $fieldSql = array();
        foreach ($sourceCols as $key => $col) if ($key !== 'wjid') $fieldSql[] = '`' . str_replace('`', '', $col['name']) . '`';
        if (!$fieldSql) { pmt_fail('没有可迁移的字段：' . $legacy); continue; }
        $insert = "INSERT INTO `" . $shared . "` (" . implode(',', $fieldSql) . ",`wjid`) SELECT " . implode(',', $fieldSql) . "," . $pid . " FROM `" . $legacy . "`";
        if (!mysql_query($insert, $conn)) {
            pmt_fail('复制数据失败：' . $legacy . '：' . mysql_error($conn));
            continue;
        }
        $after = pmt_count($shared, ' WHERE `wjid`=' . $pid);
        if ($after !== $sourceCount) {
            pmt_fail('数据核对失败，原表保留：' . $legacy . '（原表=' . $sourceCount . '，共享表=' . $after . '）');
            continue;
        }
        $done = "UPDATE xy_player_table_migration SET target_rows=" . $after . ",status='done',updated_at=CURRENT_TIMESTAMP WHERE legacy_table=" . pmt_q($legacy);
        if (!mysql_query($done, $conn)) { pmt_fail('写入迁移完成状态失败：' . $legacy . '：' . mysql_error($conn)); continue; }
        $stats['rows_copied'] += $sourceCount;
    }
}

// 只有全库所有分表都迁移并逐表核对成功，才删除旧分表。
if (!$GLOBALS['pmt_errors']) {
    foreach ($allSources as $item) {
        $legacy = $item['table'];
        $ledger = pmt_ledger_row($legacy);
        if (!$ledger || $ledger['status'] !== 'done') {
            pmt_fail('有旧表未完成迁移，不能删除：' . $legacy);
        }
    }
}
if (!$GLOBALS['pmt_errors']) {
    foreach ($allSources as $item) {
        $legacy = $item['table'];
        if (pmt_table_exists($legacy)) {
            if (mysql_query("DROP TABLE `" . $legacy . "`", $conn)) $stats['old_tables_dropped']++;
            else pmt_fail('删除旧表失败（共享表数据已核对，旧表仍保留）：' . $legacy . '：' . mysql_error($conn));
        }
    }
}

header('Content-Type: text/html; charset=utf-8');
echo '<!doctype html><meta charset="utf-8"><title>玩家数据共享表迁移</title><pre>';
pmt_out('玩家分表合并结果');
pmt_out('发现旧玩家分表：' . $stats['source_tables']);
pmt_out('创建/检查共享表类型：' . $stats['shared_tables']);
pmt_out('本次迁移记录数：' . $stats['rows_copied']);
pmt_out('已核对过的迁移记录：' . $stats['already_migrated']);
pmt_out('已删除旧玩家分表：' . $stats['old_tables_dropped']);
pmt_out('失败项目：' . count($GLOBALS['pmt_errors']));
if ($GLOBALS['pmt_errors']) {
    pmt_out('SUCCESS: NO');
    pmt_out('旧分表不会因失败而被批量删除；已成功复制的共享数据保留。');
    foreach ($GLOBALS['pmt_errors'] as $e) pmt_out('ERROR: ' . $e);
} else {
    pmt_out('SUCCESS: YES');
    pmt_out('所有已识别玩家分表均已迁移并完成逐表行数核对。');
    pmt_out('旧玩家分表已删除；运行期统一使用 xy_player_* 共享表，以 wjid 区分玩家。');
}
echo '</pre>';
