<?php
/**
 * 《西游踏凌霄》玩家分表合并访问兼容层（PHP 5.6）
 * 将旧表名 wp10000001 / ckwp10000001 等映射到固定共享表 xy_player_wp / xy_player_ckwp。
 * 所有读写均按 wjid 隔离；新玩家不再建立独立表。
 */
class PlayerSqlCompat
{
    private static $map = null;
    private static $prefixes = array(
        'txlevel', 'cwzbb', 'zgvip', 'zzck', 'ckwp', 'ckqt', 'ckzb', 'gswp', 'gsqt', 'gszb',
        'yxrw', 'dyxx', 'jfdj', 'wpp', 'zbb', 'jnn', 'xl', 'zb', 'wp', 'hd',
        'hy', 'qd', 'qt', 'sw', 'zz', 'cw', 'fb', 'tx', 'zf'
    );

    private static function nativeQuery($sql, $link)
    {
        if ($link !== null) return mysql_query($sql, $link);
        return mysql_query($sql);
    }

    private static function loadMap($link)
    {
        if (self::$map !== null) return self::$map;
        self::$map = array();
        foreach (self::$prefixes as $p) self::$map[$p] = 'xy_player_' . $p;
        $r = @self::nativeQuery('SELECT legacy_prefix,shared_table FROM xy_player_table_map WHERE enabled=1', $link);
        if ($r) {
            while ($row = mysql_fetch_assoc($r)) {
                $p = strtolower((string)$row['legacy_prefix']);
                $t = (string)$row['shared_table'];
                if (preg_match('/^[a-z][a-z0-9_]{0,30}$/', $p) && preg_match('/^[a-z][a-z0-9_]{0,55}$/', $t)) {
                    self::$map[$p] = $t;
                }
            }
            mysql_free_result($r);
        }
        uksort(self::$map, function ($a, $b) { return strlen($b) - strlen($a); });
        return self::$map;
    }

    private static function activeTableContext($sql, $pos)
    {
        $depth = 0; $targetDepth = self::sqlDepthAt($sql, $pos); $quote = ''; $active = ''; $len = min(strlen($sql), (int)$pos);
        for ($i = 0; $i < $len;) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i += 2; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i += 2; continue; }
                    $quote = '';
                }
                $i++; continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; $i++; continue; }
            if ($ch === '(') { $depth++; $i++; continue; }
            if ($ch === ')') { if ($depth > 0) $depth--; $i++; continue; }
            if ($depth === $targetDepth && preg_match('/[A-Za-z_]/', $ch)) {
                $j = $i + 1;
                while ($j < $len && preg_match('/[A-Za-z0-9_]/', $sql[$j])) $j++;
                $word = strtoupper(substr($sql, $i, $j - $i));
                if ($word === 'FROM' || $word === 'JOIN') $active = 'FROM';
                else if ($word === 'UPDATE') $active = 'UPDATE';
                else if ($word === 'INTO') $active = 'INTO';
                else if (in_array($word, array('WHERE','GROUP','ORDER','LIMIT','HAVING','UNION','SET'), true)) $active = '';
                $i = $j; continue;
            }
            $i++;
        }
        return $active;
    }

    private static function contextBefore($sql, $pos, $len)
    {
        $before = substr($sql, 0, $pos);
        if (preg_match('/\\b(FROM|JOIN|UPDATE|INTO)\\s+[`\\\'\"]?$/i', $before, $m)) return strtoupper($m[1]);
        if (preg_match('/\\b(TABLE)(?:\\s+IF(?:\\s+NOT)?\\s+EXISTS)?\\s+[`\\\'\"]?$/i', $before, $m)) return 'TABLE';
        if (preg_match('/\\bLIKE\\s+[\\\'\"`]?$/i', $before)) {
            if (preg_match('/^\\s*SHOW\\s+TABLES\\b/i', $sql)) return 'LIKE';
        }
        if (preg_match('/\\b(DESCRIBE|DESC)\\s+[`\\\'\"]?$/i', $before)) return 'DESCRIBE';
        // FROM a,b / UPDATE a,b 形式中的逗号后第二张表。
        if (preg_match('/,\\s*[`\\\'\"]?$/', $before)) {
            $active = self::activeTableContext($sql, $pos);
            if ($active !== '') return $active;
        }
        // 旧SQL可能用“旧表名.字段名”限定字段；该部分也必须同步改为共享表名，但不另加条件。
        $after = ltrim(substr($sql, $pos + $len));
        if (isset($after[0]) && $after[0] === '.') return 'QUALIFIER';
        return '';
    }

    private static function getAliasAfter($sql, $pos, $len, $target)
    {
        $tail = substr($sql, $pos + $len);
        $tail = ltrim($tail, " \t\r\n`'\"");
        if ($tail !== '' && ($tail[0] === ',' || $tail[0] === ';')) return $target;
        if (preg_match('/^(?:AS\s+)?([a-zA-Z_][a-zA-Z0-9_]*)/i', $tail, $m)) {
            $word = strtoupper($m[1]);
            $reserved = array('WHERE','SET','ON','USING','LEFT','RIGHT','INNER','OUTER','JOIN','ORDER','GROUP','LIMIT','HAVING','FOR','LOCK','USE','FORCE','PARTITION','STRAIGHT_JOIN','UNION','VALUES','SELECT');
            if (!in_array($word, $reserved, true)) return $m[1];
        }
        return $target;
    }

    private static function findEntries($sql, $map)
    {
        if (!$map) return array();
        $parts = array();
        foreach ($map as $p => $t) $parts[] = preg_quote($p, '/');
        $pattern = '/(?<![a-zA-Z0-9_])(' . implode('|', $parts) . ')([0-9]{8,})(?![a-zA-Z0-9_])/i';
        if (!preg_match_all($pattern, $sql, $matches, PREG_OFFSET_CAPTURE)) return array();
        $out = array();
        foreach ($matches[0] as $i => $whole) {
            $p = strtolower($matches[1][$i][0]);
            $pidText = $matches[2][$i][0];
            $pid = (int)$pidText;
            if ($pid <= 10000000 || !isset($map[$p])) continue;
            $pos = $whole[1];
            $len = strlen($whole[0]);
            $ctx = self::contextBefore($sql, $pos, $len);
            if ($ctx === '') continue;
            $target = $map[$p];
            $alias = self::getAliasAfter($sql, $pos, $len, $target);
            $out[] = array(
                'old' => $whole[0], 'pos' => $pos, 'len' => $len,
                'prefix' => $p, 'pid' => $pid, 'target' => $target,
                'context' => $ctx, 'alias' => $alias, 'newpos' => $pos
            );
        }
        return $out;
    }

    private static function replaceTableNames($sql, &$entries)
    {
        if (!$entries) return $sql;
        $delta = 0;
        foreach ($entries as $i => $e) {
            $entries[$i]['newpos'] = $e['pos'] + $delta;
            $delta += strlen($e['target']) - $e['len'];
        }
        for ($i = count($entries) - 1; $i >= 0; $i--) {
            $e = $entries[$i];
            $sql = substr_replace($sql, $e['target'], $e['pos'], $e['len']);
        }
        return $sql;
    }

    private static function tableExists($table, $link)
    {
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $r = @self::nativeQuery("SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='" . $table . "' LIMIT 1", $link);
        if (!$r) return false;
        $yes = mysql_num_rows($r) > 0;
        mysql_free_result($r);
        return $yes;
    }

    private static function hasColumn($table, $column, $link)
    {
        $r = @self::nativeQuery("SHOW COLUMNS FROM `" . $table . "` LIKE '" . $column . "'", $link);
        if (!$r) return false;
        $yes = mysql_num_rows($r) > 0;
        mysql_free_result($r);
        return $yes;
    }

    /** 把共享表的主键/唯一键改成按玩家隔离的复合键。 */
    public static function ensureSharedSchema($table, $link = null)
    {
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        if ($table === '') return false;
        if (!self::tableExists($table, $link)) return false;
        if (!self::hasColumn($table, 'wjid', $link)) {
            if (!self::nativeQuery("ALTER TABLE `" . $table . "` ADD COLUMN `wjid` BIGINT NOT NULL DEFAULT 0", $link)) return false;
        }

        // 先读取自增列，并在修改主键前确保它仍有一个以自身开头的索引。
        // MySQL 要求 AUTO_INCREMENT 列必须是某个索引的首列。
        $autoColumns = array();
        $c = @self::nativeQuery("SHOW COLUMNS FROM `" . $table . "`", $link);
        if ($c) {
            while ($col = mysql_fetch_assoc($c)) {
                if (stripos($col['Extra'], 'auto_increment') !== false) $autoColumns[] = $col['Field'];
            }
            mysql_free_result($c);
        }
        foreach ($autoColumns as $autoName) {
            $ix = @self::nativeQuery("SHOW INDEX FROM `" . $table . "` WHERE Column_name='" . addslashes($autoName) . "' AND Seq_in_index=1", $link);
            $has = $ix && mysql_num_rows($ix) > 0;
            if ($ix) mysql_free_result($ix);
            if (!$has) {
                $indexName = 'idx_auto_' . substr(md5($table . '_' . $autoName), 0, 8);
                if (!self::nativeQuery("ALTER TABLE `" . $table . "` ADD KEY `" . $indexName . "` (`" . str_replace('`', '', $autoName) . "`)", $link)) return false;
            }
        }

        $r = @self::nativeQuery("SHOW INDEX FROM `" . $table . "`", $link);
        $groups = array();
        if ($r) {
            while ($row = mysql_fetch_assoc($r)) {
                $key = $row['Key_name'];
                if (!isset($groups[$key])) $groups[$key] = array('unique' => ((int)$row['Non_unique'] === 0), 'cols' => array());
                $groups[$key]['cols'][(int)$row['Seq_in_index']] = array('name' => $row['Column_name'], 'sub' => $row['Sub_part']);
            }
            mysql_free_result($r);
        }
        foreach ($groups as $key => $g) {
            if (!$g['unique']) continue;
            $cols = $g['cols']; ksort($cols);
            $hasWjid = false; $colSql = array();
            foreach ($cols as $c) {
                if (strtolower($c['name']) === 'wjid') $hasWjid = true;
                $part = '`' . str_replace('`', '', $c['name']) . '`';
                if ($c['sub'] !== null && $c['sub'] !== '') $part .= '(' . (int)$c['sub'] . ')';
                $colSql[] = $part;
            }
            if ($hasWjid || !$colSql) continue;
            $firstIsAuto = isset($cols[1]) && in_array($cols[1]['name'], $autoColumns, true);
            // 自增列所在索引必须继续以该列开头；其余唯一键以 wjid 开头即可。
            $newCols = $firstIsAuto ? array_merge($colSql, array('`wjid`')) : array_merge(array('`wjid`'), $colSql);
            if ($key === 'PRIMARY') {
                $sql = "ALTER TABLE `" . $table . "` DROP PRIMARY KEY, ADD PRIMARY KEY (" . implode(',', $newCols) . ")";
            } else {
                $safeKey = 'uq_' . substr(md5($table . '_' . $key), 0, 16);
                $sql = "ALTER TABLE `" . $table . "` DROP INDEX `" . str_replace('`', '', $key) . "`, ADD UNIQUE KEY `" . $safeKey . "` (" . implode(',', $newCols) . ")";
            }
            if (!self::nativeQuery($sql, $link)) return false;
        }

        $r = @self::nativeQuery("SHOW INDEX FROM `" . $table . "` WHERE Column_name='wjid' AND Seq_in_index=1", $link);
        $hasWjidIndex = $r && mysql_num_rows($r) > 0;
        if ($r) mysql_free_result($r);
        if (!$hasWjidIndex) {
            if (!self::nativeQuery("ALTER TABLE `" . $table . "` ADD KEY `idx_wjid` (`wjid`)", $link)) return false;
        }
        return true;
    }

    private static function sqlDepthAt($sql, $until)
    {
        $depth = 0; $quote = '';
        $len = min(strlen($sql), (int)$until);
        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i++; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i++; continue; }
                    $quote = '';
                }
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; continue; }
            if ($ch === '(') $depth++;
            else if ($ch === ')' && $depth > 0) $depth--;
        }
        return $depth;
    }

    private static function queryTokens($sql)
    {
        $out = array(); $depth = 0; $quote = ''; $len = strlen($sql);
        for ($i = 0; $i < $len;) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i += 2; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i += 2; continue; }
                    $quote = '';
                }
                $i++; continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; $i++; continue; }
            if ($ch === '(') { $depth++; $i++; continue; }
            if ($ch === ')') { if ($depth > 0) $depth--; $i++; continue; }
            if (preg_match('/[A-Za-z_]/', $ch)) {
                $j = $i + 1;
                while ($j < $len && preg_match('/[A-Za-z0-9_]/', $sql[$j])) $j++;
                $word = strtoupper(substr($sql, $i, $j - $i));
                if ($word === 'SELECT' || $word === 'UPDATE' || $word === 'DELETE') $out[] = array('word' => $word, 'pos' => $i, 'depth' => $depth);
                $i = $j; continue;
            }
            $i++;
        }
        return $out;
    }

    private static function queryBlockStart($sql, $pos, $depth, $tokens)
    {
        $best = null;
        foreach ($tokens as $t) {
            if ($t['pos'] >= $pos) break;
            if ($t['depth'] === $depth) $best = $t['pos'];
        }
        return $best;
    }

    private static function queryBlockEnd($sql, $start, $depth)
    {
        $quote = ''; $cur = $depth; $len = strlen($sql);
        for ($i = $start; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i++; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i++; continue; }
                    $quote = '';
                }
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; continue; }
            if ($ch === '(') { $cur++; continue; }
            if ($ch === ')') {
                if ($cur === $depth) return $i;
                if ($cur > 0) $cur--;
                continue;
            }
            // UNION 后的下一个同层 SELECT 是另一条查询块，条件不能跨到下一段。
            if ($i > $start && $cur === $depth && preg_match('/[A-Za-z_]/', $ch)) {
                $j = $i + 1;
                while ($j < $len && preg_match('/[A-Za-z0-9_]/', $sql[$j])) $j++;
                $word = strtoupper(substr($sql, $i, $j - $i));
                if ($word === 'SELECT' || $word === 'UPDATE' || $word === 'DELETE') return $i;
                $i = $j - 1;
            }
        }
        return $len;
    }

    private static function findTopKeyword($sql, $word, $from = 0)
    {
        $depth = 0; $quote = ''; $len = strlen($sql);
        for ($i = $from; $i < $len;) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i += 2; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i += 2; continue; }
                    $quote = '';
                }
                $i++; continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; $i++; continue; }
            if ($ch === '(') { $depth++; $i++; continue; }
            if ($ch === ')') { if ($depth > 0) $depth--; $i++; continue; }
            if ($depth === 0 && preg_match('/[A-Za-z_]/', $ch)) {
                $j = $i + 1;
                while ($j < $len && preg_match('/[A-Za-z0-9_]/', $sql[$j])) $j++;
                if (strtoupper(substr($sql, $i, $j - $i)) === strtoupper($word)) return $i;
                $i = $j; continue;
            }
            $i++;
        }
        return false;
    }

    private static function firstTailClause($sql)
    {
        $words = array('UNION', 'GROUP', 'ORDER', 'LIMIT', 'HAVING', 'FOR', 'LOCK');
        $best = strlen($sql);
        foreach ($words as $w) {
            $p = self::findTopKeyword($sql, $w);
            if ($p !== false && $p < $best) $best = $p;
        }
        $semi = strrpos($sql, ';');
        if ($semi !== false && $semi < $best) $best = $semi;
        return $best;
    }

    private static function addWhere($block, $conditions)
    {
        $conditions = array_values(array_unique($conditions));
        if (!$conditions) return $block;
        $where = self::findTopKeyword($block, 'WHERE');
        $tail = self::firstTailClause($block);
        $conditionSql = implode(' AND ', $conditions);
        if ($where !== false && $where < $tail) {
            $left = substr($block, 0, $where + 5);
            $old = trim(substr($block, $where + 5, $tail - ($where + 5)));
            $right = substr($block, $tail);
            return $left . ' (' . $old . ') AND (' . $conditionSql . ') ' . $right;
        }
        return substr($block, 0, $tail) . ' WHERE ' . $conditionSql . ' ' . substr($block, $tail);
    }

    private static function appendToValueTuples($sql, $valuesPos, $pid)
    {
        $len = strlen($sql); $i = $valuesPos + 6;
        while ($i < $len && ctype_space($sql[$i])) $i++;
        $changed = false;
        while ($i < $len && $sql[$i] === '(') {
            $close = self::matchingParen($sql, $i);
            if ($close === false) return false;
            $sql = substr_replace($sql, ', ' . (int)$pid, $close, 0);
            $added = strlen(', ' . (int)$pid);
            $len += $added;
            $i = $close + $added + 1;
            while ($i < $len && ctype_space($sql[$i])) $i++;
            if ($i < $len && $sql[$i] === ',') {
                $i++;
                while ($i < $len && ctype_space($sql[$i])) $i++;
                if ($i < $len && $sql[$i] === '(') continue;
            }
            $changed = true;
            break;
        }
        return $changed ? $sql : false;
    }

    private static function matchingParen($sql, $open)
    {
        $depth = 0; $quote = ''; $len = strlen($sql);
        for ($i = $open; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($quote !== '') {
                if ($ch === '\\') { $i++; continue; }
                if ($ch === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) { $i++; continue; }
                    $quote = '';
                }
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; continue; }
            if ($ch === '(') $depth++;
            else if ($ch === ')') {
                $depth--;
                if ($depth === 0) return $i;
            }
        }
        return false;
    }

    private static function rewriteInsert($sql, $entry)
    {
        $target = $entry['target']; $pid = (int)$entry['pid'];
        $pattern = '/\b(?:INSERT|REPLACE)\s+(?:IGNORE\s+)?INTO\s+`?' . preg_quote($target, '/') . '`?/i';
        if (!preg_match($pattern, $sql, $m, PREG_OFFSET_CAPTURE)) return false;
        $afterPos = $m[0][1] + strlen($m[0][0]);
        $i = $afterPos; $len = strlen($sql);
        while ($i < $len && ctype_space($sql[$i])) $i++;
        $hasCols = ($i < $len && $sql[$i] === '(');
        if ($hasCols) {
            $close = self::matchingParen($sql, $i);
            if ($close === false) return false;
            $cols = substr($sql, $i + 1, $close - $i - 1);
            $hasWjidColumn = (bool)preg_match('/(^|,)\s*`?wjid`?\s*(,|$)/i', $cols);
            if (!$hasWjidColumn) {
                $sql = substr_replace($sql, ', `wjid`', $close, 0);
                $close += 8;
            }
            $values = self::findTopKeyword($sql, 'VALUES', $close + 1);
            if ($values !== false) return $hasWjidColumn ? $sql : self::appendToValueTuples($sql, $values, $pid);
            $set = self::findTopKeyword($sql, 'SET', $close + 1);
            if ($set !== false) {
                if (preg_match('/\b`?wjid`?\s*=/i', substr($sql, $set + 3))) return $sql;
                $tail = self::firstTailClause(substr($sql, $set + 3));
                $end = ($tail === strlen(substr($sql, $set + 3))) ? strlen($sql) : $set + 3 + $tail;
                return substr_replace($sql, ', `wjid`=' . $pid . ' ', $end, 0);
            }
            // INSERT ... SELECT：在 SELECT 投影末尾追加本玩家ID。
            $sel = self::findTopKeyword($sql, 'SELECT', $close + 1);
            if ($sel !== false) {
                $from = self::findTopKeyword($sql, 'FROM', $sel + 6);
                if ($from !== false) return substr_replace($sql, ', ' . $pid . ' ', $from, 0);
            }
            return false;
        }
        $values = self::findTopKeyword($sql, 'VALUES', $i);
        if ($values !== false) return self::appendToValueTuples($sql, $values, $pid);
        $set = self::findTopKeyword($sql, 'SET', $i);
        if ($set !== false) {
            $tail = self::firstTailClause(substr($sql, $set + 3));
            $end = ($tail === strlen(substr($sql, $set + 3))) ? strlen($sql) : $set + 3 + $tail;
            return substr_replace($sql, ', `wjid`=' . $pid . ' ', $end, 0);
        }
        // 无列名的 INSERT ... SELECT，原列顺序保持不变，末尾追加 wjid。
        $sel = self::findTopKeyword($sql, 'SELECT', $i);
        if ($sel !== false) {
            $from = self::findTopKeyword($sql, 'FROM', $sel + 6);
            if ($from !== false) return substr_replace($sql, ', ' . $pid . ' ', $from, 0);
        }
        return false;
    }

    private static function isFilterContext($ctx)
    {
        return $ctx === 'FROM' || $ctx === 'JOIN' || $ctx === 'UPDATE';
    }

    private static function applyFilters($sql, $entries)
    {
        $tokens = self::queryTokens($sql);
        $groups = array();
        foreach ($entries as $e) {
            if (!self::isFilterContext($e['context'])) continue;
            $pos = (int)$e['newpos'];
            $depth = self::sqlDepthAt($sql, $pos);
            $start = self::queryBlockStart($sql, $pos, $depth, $tokens);
            if ($start === null) continue;
            $key = $start . ':' . $depth;
            if (!isset($groups[$key])) $groups[$key] = array('start' => $start, 'depth' => $depth, 'conds' => array());
            $alias = $e['alias'];
            $cond = '`' . str_replace('`', '', $alias) . '`.`wjid`=' . (int)$e['pid'];
            $groups[$key]['conds'][] = $cond;
        }
        if (!$groups) return $sql;
        usort($groups, function ($a, $b) { return $b['start'] - $a['start']; });
        foreach ($groups as $g) {
            $end = self::queryBlockEnd($sql, $g['start'], $g['depth']);
            $block = substr($sql, $g['start'], $end - $g['start']);
            $conditions = array_values(array_unique($g['conds']));
            // 同一查询块不能在没有别名的情况下同时访问同一类型的两个玩家分表。
            $seen = array();
            foreach ($conditions as $c) {
                if (isset($seen[$c])) continue;
                if (preg_match('/^`([^`]+)`\.`wjid`=([0-9]+)$/', $c, $mm)) {
                    $alias = $mm[1]; $pid = $mm[2];
                    if (isset($seen[$alias]) && $seen[$alias] !== $pid) {
                        error_log('PlayerSqlCompat: same shared-table alias used for different players: ' . $alias);
                        return false;
                    }
                    $seen[$alias] = $pid;
                }
            }
            $newBlock = self::addWhere($block, $conditions);
            $sql = substr_replace($sql, $newBlock, $g['start'], $end - $g['start']);
        }
        return $sql;
    }

    public static function query($sql, $link = null)
    {
        $sql = (string)$sql;
        $map = self::loadMap($link);
        $entries = self::findEntries($sql, $map);
        if (!$entries) return self::nativeQuery($sql, $link);

        $upper = strtoupper(ltrim($sql));
        $sql = self::replaceTableNames($sql, $entries);

        // SHOW TABLES LIKE：把旧表名改为共享表名，不增加玩家条件。
        if (strpos($upper, 'SHOW TABLES') === 0) return self::nativeQuery($sql, $link);

        // CREATE TABLE：共享表已存在就直接视为成功；首次创建时自动加入 wjid 并调整唯一键。
        if (strpos($upper, 'CREATE TABLE') === 0 || strpos($upper, 'CREATE TEMPORARY TABLE') === 0) {
            $entry = null;
            foreach ($entries as $e) if ($e['context'] === 'TABLE') { $entry = $e; break; }
            if (!$entry) return self::nativeQuery($sql, $link);
            if (self::tableExists($entry['target'], $link)) return true;
            $ok = self::nativeQuery($sql, $link);
            if ($ok) self::ensureSharedSchema($entry['target'], $link);
            return $ok;
        }

        // 删除/清空旧玩家表，只删除该玩家在共享表中的记录。
        if (strpos($upper, 'DROP TABLE') === 0 || strpos($upper, 'TRUNCATE TABLE') === 0) {
            $ok = true;
            foreach ($entries as $e) {
                if ($e['context'] !== 'TABLE') continue;
                $q = 'DELETE FROM `' . $e['target'] . '` WHERE `wjid`=' . (int)$e['pid'];
                $x = self::nativeQuery($q, $link); if (!$x) $ok = false;
            }
            return $ok;
        }

        // INSERT / REPLACE：显式给新行补上所属玩家 wjid。
        if (strpos($upper, 'INSERT') === 0 || strpos($upper, 'REPLACE') === 0) {
            $entry = null;
            foreach ($entries as $e) if ($e['context'] === 'INTO') { $entry = $e; break; }
            // INSERT ... SELECT 的来源表需要先加 wjid 条件，再给目标行补所属玩家ID，
            // 否则目标列插入会改变来源表在 SQL 中的偏移量。
            $filtered = self::applyFilters($sql, $entries);
            if ($filtered === false) return false;
            if ($entry) {
                $newSql = self::rewriteInsert($filtered, $entry);
                if ($newSql === false) {
                    error_log('PlayerSqlCompat: unsupported INSERT syntax: ' . $filtered);
                    return false;
                }
                $filtered = $newSql;
            }
            return self::nativeQuery($filtered, $link);
        }

        // SELECT / UPDATE / DELETE：按对应查询块注入 wjid 条件。
        if (strpos($upper, 'SELECT') === 0 || strpos($upper, 'UPDATE') === 0 || strpos($upper, 'DELETE') === 0) {
            $filtered = self::applyFilters($sql, $entries);
            if ($filtered === false) return false;
            return self::nativeQuery($filtered, $link);
        }

        // ALTER 等结构操作作用于类型共享表一次，不再针对单个玩家建表。
        return self::nativeQuery($sql, $link);
    }
}
