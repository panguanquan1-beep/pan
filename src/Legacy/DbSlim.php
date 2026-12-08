<?php
/**
 * 游戏库瘦身，只跑一次。
 * 丢掉备份表和没人读的空表，把旧的「一人一表」并进 xy_player_*。
 * 账号仍在 xxjyuser。带 username 或已有数据的 o_user_list 不删。
 */
class DbSlim
{
    const FLAG = 'db_slim_084';

    private static $prefixes = array(
        'txlevel', 'cwzbb', 'zgvip', 'zzck', 'ckwp', 'ckqt', 'ckzb', 'gswp', 'gsqt', 'gszb',
        'yxrw', 'dyxx', 'jfdj', 'wpp', 'zbb', 'jnn', 'xl', 'zb', 'wp', 'hd',
        'hy', 'qd', 'qt', 'sw', 'zz', 'cw', 'fb', 'tx', 'zf'
    );

    private static $backups = array(
        'bak_monster_drop_punch_20261124',
        'item_def_bak_113_20261116',
        'map_exit_bak_bjt_20261123',
        'map_loc_bak_bjt_20261123',
        'monster_def_bak_100_20261116',
        'monster_def_bak_103_20261116',
        'monster_def_bak_111_20261116',
        'xy_player_jnn_backup_before_skill_id_split_20261117',
    );

    public static function ensure()
    {
        static $done = false;
        if ($done) return;
        try {
            class_exists('PatchFlag');
            $c = ItemDb::conn();
            if (!$c) return;
            if (class_exists('PatchFlag', false) && (PatchFlag::known(self::FLAG) || PatchFlag::has($c, self::FLAG))) {
                $done = true;
                return;
            }
            self::run($c);
            if (class_exists('PatchFlag', false)) PatchFlag::set($c, self::FLAG);
            $done = true;
        } catch (Exception $e) {
            return;
        }
    }

    public static function run($c)
    {
        if (!$c) return;
        foreach (self::$backups as $name) {
            self::dropIf($c, $name);
        }
        self::dropEmpty($c, 'player_ini_kv');
        self::dropEmpty($c, 'player_ini_meta');
        self::dropEmptyAccountStub($c);
        self::foldLegacy($c);
        self::dropJunkState($c);
    }

    private static function foldLegacy($c)
    {
        $map = array();
        foreach (self::$prefixes as $p) $map[$p] = 'xy_player_' . $p;
        if (self::hasTable($c, 'xy_player_table_map')) {
            $r = @$c->query('SELECT legacy_prefix, shared_table FROM xy_player_table_map WHERE enabled=1');
            if ($r) {
                while ($row = $r->fetch_assoc()) {
                    $p = strtolower((string)$row['legacy_prefix']);
                    $t = (string)$row['shared_table'];
                    if (self::ident($p) && self::ident($t)) $map[$p] = $t;
                }
                $r->free();
            }
        }
        uksort($map, function ($a, $b) { return strlen($b) - strlen($a); });
        $names = self::tables($c);
        $have = array();
        foreach ($names as $n) $have[$n] = true;
        foreach ($names as $name) {
            if (!preg_match('/^([a-z]+)([0-9]{5,})$/', $name, $m)) continue;
            $pid = (int)$m[2];
            if ($pid < 10000) continue;
            $prefix = '';
            $shared = '';
            foreach ($map as $p => $t) {
                if (strpos($name, $p) !== 0) continue;
                $rest = substr($name, strlen($p));
                if ($rest !== '' && ctype_digit($rest)) {
                    $prefix = $p;
                    $shared = $t;
                    break;
                }
            }
            if ($prefix === '' || $shared === '' || !isset($have[$shared]) || !self::ident($shared)) continue;
            $legacyCols = self::columns($c, $name);
            $sharedCols = self::columns($c, $shared);
            if (!in_array('id', $legacyCols, true) || !in_array('id', $sharedCols, true) || !in_array('wjid', $sharedCols, true)) continue;
            $cols = array();
            foreach ($legacyCols as $col) {
                if ($col === 'wjid' || !self::ident($col)) continue;
                if (in_array($col, $sharedCols, true)) $cols[] = $col;
            }
            if (!$cols) continue;
            $list = '`' . implode('`,`', $cols) . '`';
            $sql = "INSERT INTO `$shared` ($list, `wjid`) SELECT $list, $pid FROM `$name` s"
                . " WHERE NOT EXISTS (SELECT 1 FROM `$shared` d WHERE d.wjid=$pid AND d.id=s.id)";
            if (!$c->query($sql)) continue;
            if ($c->query("DROP TABLE `$name`")) unset($have[$name]);
        }
    }

    private static function dropJunkState($c)
    {
        if (!self::hasTable($c, 'game_state_store')) return;
        $where = "s.path_key LIKE '%phpmyadmin%'";
        if (self::hasTable($c, 'game_state_kv')) {
            @$c->query("DELETE kv FROM game_state_kv kv INNER JOIN game_state_store s ON s.path_hash=kv.path_hash WHERE $where");
        }
        if (self::hasTable($c, 'game_state_text')) {
            @$c->query("DELETE tx FROM game_state_text tx INNER JOIN game_state_store s ON s.path_hash=tx.path_hash WHERE $where");
        }
        @$c->query("DELETE s FROM game_state_store s WHERE $where");
    }

    private static function dropEmptyAccountStub($c)
    {
        if (!self::hasTable($c, 'o_user_list')) return;
        $cols = self::columns($c, 'o_user_list');
        if (in_array('username', $cols, true)) return;
        $r = @$c->query('SELECT COUNT(*) AS n FROM o_user_list');
        $n = 0;
        if ($r && ($row = $r->fetch_assoc())) $n = (int)$row['n'];
        if ($r) $r->free();
        if ($n === 0) @$c->query('DROP TABLE o_user_list');
    }

    private static function dropEmpty($c, $name)
    {
        if (!self::ident($name) || !self::hasTable($c, $name)) return;
        $r = @$c->query("SELECT COUNT(*) AS n FROM `$name`");
        $n = 1;
        if ($r && ($row = $r->fetch_assoc())) $n = (int)$row['n'];
        if ($r) $r->free();
        if ($n === 0) @$c->query("DROP TABLE `$name`");
    }

    private static function dropIf($c, $name)
    {
        if (!self::ident($name)) return;
        @$c->query("DROP TABLE IF EXISTS `$name`");
    }

    private static function hasTable($c, $name)
    {
        foreach (self::tables($c) as $n) if ($n === $name) return true;
        return false;
    }

    private static function tables($c)
    {
        $out = array();
        $r = @$c->query('SHOW TABLES');
        if (!$r) return $out;
        while ($row = $r->fetch_row()) $out[] = (string)$row[0];
        $r->free();
        return $out;
    }

    private static function columns($c, $name)
    {
        $out = array();
        if (!self::ident($name)) return $out;
        $r = @$c->query("SHOW COLUMNS FROM `$name`");
        if (!$r) return $out;
        while ($row = $r->fetch_assoc()) $out[] = (string)$row['Field'];
        $r->free();
        return $out;
    }

    private static function ident($name)
    {
        return is_string($name) && preg_match('/^[a-z][a-z0-9_]{0,63}$/', $name) === 1;
    }
}
