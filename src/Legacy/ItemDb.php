<?php
require_once __DIR__ . '/wan.php';

/**
 * 物品/装备数据访问层（mysqli 预处理，兼容 PHP 5.6 ~ 8.3）
 * 表：item_category item_def item_attr equip_slot player_item player_item_gem player_equip item_log player_stat_bonus
 * 约定：可堆叠物品每(玩家,位置,物品)一行；不可堆叠(装备)每件一行(qty=1)。穿戴中的装备 location='equip'。
 */
if (!class_exists('BigQty', false)) {
    require_once hxxy_wan() . '/lib/BigQty.php';
}

class ItemDb
{
    private static $db = null;
    private static $defCache = array();
    private static $attrCache = array();
    private static $attrsAllLoaded = false;
    private static $gemsCache = array();
    private static $gemsEquippedLoaded = false;
    private static $setDefCache = array();
    private static $setDefsLoaded = false;
    private static $allEquipTotalsCache = null;

    public static function clearDef($id = 0)
    {
        if ((int)$id > 0) {
            unset(self::$defCache[(int)$id]);
            unset(self::$attrCache[(int)$id]);
            self::$attrsAllLoaded = false;
        } else {
            self::$defCache = array();
            self::$attrCache = array();
            self::$attrsAllLoaded = false;
            self::$gemsCache = array();
            self::$gemsEquippedLoaded = false;
            self::$setDefCache = array();
            self::$setDefsLoaded = false;
            self::$allEquipTotalsCache = null;
        }
    }
    // 单次请求内缓存批量使用次数，避免每张物品重复查询数据库。
    private static $bonusValueCache = array();
    private static $dailyCounterCache = array();

    /** 属性显示顺序（参考：HP→攻击→防御→魔攻→百分比→攻击元素→防御元素） */
    public static $ATTRS = array(
        'hp' => 'HP', 'mp' => 'MP', 'atk' => '攻击', 'def' => '防御', 'matk' => '魔攻',
        'ind_atk' => '独立攻击', 'ind_def' => '独立防御',
        'crit_dmg' => '爆伤增幅', 'crit_rate' => '暴击几率', 'dodge_rate' => '闪避几率', 'hit_rate' => '命中几率', 'crit_resist' => '抗暴击率', 'lifesteal' => '吸血',
        'stun_rate' => '击晕几率', 'stun_resist' => '抗晕几率', 'freeze_rate' => '冰冻几率',
        'paralyze_rate' => '麻痹几率', 'paralyze_resist' => '抗麻痹几率',
        'atk_ice' => '冰', 'atk_fire' => '火', 'atk_thunder' => '雷', 'def_ice' => '冰', 'def_fire' => '火', 'def_thunder' => '雷',
    );

    public static function conn()
    {
        if (self::$db === null) {
            // 骨架里的 DbIniStore 与这里共用同一条游戏库连接，flush 才能落在一个事务里。
            if (class_exists('DbIniStore', false) && method_exists('DbIniStore', 'conn')) {
                self::$db = DbIniStore::conn();
                self::ensureBookCategory();
                self::ensureBigQtyColumns();
                return self::$db;
            }
            $c = include hxxy_wan() . '/config/app.php';
            $d = $c['db'];
            mysqli_report(MYSQLI_REPORT_OFF);
            $m = new mysqli($d['host'], $d['user'], $d['pass'], $d['game_db'], $d['port']);
            if ($m->connect_errno) { error_log('ItemDb connect failed: ' . $m->connect_error); die('数据库连接失败'); }
            $m->set_charset('utf8mb4');
            self::$db = $m;
            self::ensureBookCategory();
            self::ensureBigQtyColumns();
        }
        return self::$db;
    }

    public static function hasConn()
    {
        return self::$db !== null;
    }


    /**
     * 把库存数量列升到 BIGINT，避免〖灵石〗十几位数量溢出。
     * 共用列升级，不改其它道具玩法；〖灵石〗单独把 max_stack 撑到 unsigned BIGINT 上限。
     * 运行时 AUTO-ALTER，用户不用手工跑 SQL，只加宽列类型，不截断已有数据。
     */
    public static function ensureBigQtyColumns()
    {
        static $done = false;
        if ($done) return true;
        if (!class_exists('PatchFlag', false)) {
            $pf = hxxy_wan() . '/lib/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'item_qty_bigint_0455';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            self::ensureLingshiMaxStack();
            return true;
        }
        $db = self::$db ? self::$db : self::conn();
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $flag)) {
            $done = true;
            self::ensureLingshiMaxStack();
            return true;
        }
        $cols = array(
            array('player_item', 'qty', 'BIGINT UNSIGNED NOT NULL DEFAULT 1'),
            array('item_def', 'max_stack', 'BIGINT UNSIGNED NOT NULL DEFAULT 999999'),
            array('item_log', 'qty_after', 'BIGINT UNSIGNED NOT NULL'),
            array('item_log', 'delta', 'BIGINT NOT NULL'),
            array('market_log', 'qty', 'BIGINT UNSIGNED NOT NULL'),
        );
        foreach ($cols as $c) {
            if (!self::widenQtyColumn($db, $c[0], $c[1], $c[2])) return false;
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        $done = true;
        self::ensureLingshiMaxStack();
        return true;
    }

    private static function widenQtyColumn($db, $table, $col, $ddl)
    {
        $t = $db->query("SHOW TABLES LIKE '" . $db->real_escape_string($table) . "'");
        if (!$t) return false;
        $has = $t->num_rows > 0;
        $t->free();
        if (!$has) return true;
        $r = @$db->query("SHOW COLUMNS FROM `" . $table . "` LIKE '" . $db->real_escape_string($col) . "'");
        if (!$r) return false;
        $info = $r->fetch_assoc();
        $r->free();
        if (!$info || !isset($info['Type'])) return false;
        $type = strtolower((string)$info['Type']);
        if (strpos($type, 'bigint') !== false || strpos($type, 'decimal') !== false || strpos($type, 'numeric') !== false) {
            return true;
        }
        $sql = "ALTER TABLE `" . $table . "` MODIFY COLUMN `" . $col . "` " . $ddl;
        $ok = @$db->query($sql);
        if (!$ok) {
            error_log('ItemDb ensureBigQtyColumns: ' . $db->error . ' SQL=' . $sql);
            return false;
        }
        return true;
    }

    public static function ensureLingshiMaxStack()
    {
        static $done = false;
        if ($done) return true;
        $db = self::$db ? self::$db : (self::hasConn() ? self::conn() : null);
        if (!$db) return false;
        $name = '〖灵石〗';
        $cap = BigQty::UINT64_MAX;
        $st = $db->prepare('SELECT id, max_stack FROM item_def WHERE name=?');
        if (!$st) return false;
        $st->bind_param('s', $name);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $rows = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) $rows[] = $row;
        }
        $st->close();
        $allOk = true;
        foreach ($rows as $row) {
            if (BigQty::gte($row['max_stack'], $cap)) continue;
            $id = (int)$row['id'];
            $up = $db->prepare('UPDATE item_def SET max_stack=? WHERE id=? AND name=?');
            if (!$up) { $allOk = false; continue; }
            $up->bind_param('sis', $cap, $id, $name);
            if (!$up->execute()) $allOk = false;
            $up->close();
            self::clearDef($id);
        }
        if ($allOk) $done = true;
        return $allOk;
    }

    public static function fmtQty($v)
    {
        return BigQty::show($v);
    }

    public static function stackCap($def)
    {
        $m = is_array($def) ? (isset($def['max_stack']) ? $def['max_stack'] : 0) : $def;
        $m = BigQty::norm($m);
        if (BigQty::cmp($m, '1') < 0) return BigQty::UINT64_MAX;
        return $m;
    }

    public static function isLingshiName($name)
    {
        return (string)$name === '〖灵石〗';
    }

    /**
     * 旧 wpfl=1 是书卷，入库时被写成装备分类 1。
     * 只改正没有部位的书卷/书籍；有部位的真装备（含斗篷、坐骑）一律不改。
     * 先 SELECT ... LIMIT 1，没有待修行就不跑全表 UPDATE。
     */
    private static function ensureBookCategory()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        if (!self::$db) {
            return;
        }
        $need = self::$db->query(
            "SELECT 1 FROM item_def " .
            "WHERE category_id=1 AND IFNULL(slot_id,0)=0 " .
            "AND type_text IN ('书卷','书籍') LIMIT 1"
        );
        if (!$need || !$need->fetch_row()) {
            return;
        }
        self::$db->query(
            "UPDATE item_def SET category_id=6 " .
            "WHERE category_id=1 AND IFNULL(slot_id,0)=0 " .
            "AND type_text IN ('书卷','书籍')"
        );
    }

    private static function run($sql, $types = '', $params = array())
    {
        $st = self::conn()->prepare($sql);
        if (!$st) { error_log('ItemDb prepare: ' . self::conn()->error . ' SQL=' . $sql); return false; }
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $k => $v) { $refs[] = &$params[$k]; }
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { error_log('ItemDb execute: ' . $st->error . ' SQL=' . $sql); $st->close(); return false; }
        return $st;
    }

    private static function exec($sql, $types = '', $params = array())
    {
        $st = self::run($sql, $types, $params);
        if (!$st) return false;
        $n = $st->affected_rows; $st->close();
        return $n;
    }

    private static function rows($sql, $types = '', $params = array())
    {
        $st = self::run($sql, $types, $params);
        if (!$st) return array();
        $res = $st->get_result();
        $out = array();
        while ($res && ($r = $res->fetch_assoc())) $out[] = $r;
        $st->close();
        return $out;
    }

    private static function one($sql, $types = '', $params = array())
    {
        $r = self::rows($sql, $types, $params);
        return $r ? $r[0] : null;
    }

    /* ---------------- 定义 ---------------- */
    public static function categories()
    {
        $out = array();
        foreach (self::rows('SELECT id,name FROM item_category ORDER BY sort,id') as $r) $out[(int)$r['id']] = $r['name'];
        return $out;
    }

    public static function slots()
    {
        $out = array();
        foreach (self::rows('SELECT id,name FROM equip_slot ORDER BY sort,id') as $r) $out[(int)$r['id']] = $r['name'];
        return $out;
    }

    const DEF_SQL = 'SELECT d.*, c.name AS category_name, s.name AS slot_name FROM item_def d LEFT JOIN item_category c ON c.id=d.category_id LEFT JOIN equip_slot s ON s.id=d.slot_id';

    public static function defs($includeDisabled = true)
    {
        return self::rows(self::DEF_SQL . ($includeDisabled ? '' : ' WHERE d.enabled=1') . ' ORDER BY d.category_id, d.slot_id, d.id');
    }

    public static function def($id)
    {
        $id = (int)$id;
        if (!array_key_exists($id, self::$defCache)) self::$defCache[$id] = self::one(self::DEF_SQL . ' WHERE d.id=?', 'i', array($id));
        return self::$defCache[$id];
    }

    /** 物品属性，按显示顺序：key=>array(min,max) */
    public static function attrs($itemId)
    {
        $itemId = (int)$itemId;
        if (!isset(self::$attrCache[$itemId])) {
            if (self::$attrsAllLoaded) {
                self::$attrCache[$itemId] = array();
            } else {
                $raw = array();
                foreach (self::rows('SELECT attr_key,min_val,max_val FROM item_attr WHERE item_id=?', 'i', array($itemId)) as $r)
                    $raw[$r['attr_key']] = array((int)$r['min_val'], (int)$r['max_val']);
                $out = array();
                foreach (self::$ATTRS as $k => $label) if (isset($raw[$k])) $out[$k] = $raw[$k];
                self::$attrCache[$itemId] = $out;
            }
        }
        return self::$attrCache[$itemId];
    }

    /** 一次载入全部物品属性，避免排行榜逐件查询。 */
    public static function preloadAttrs()
    {
        if (self::$attrsAllLoaded) {
            return;
        }
        $raw = array();
        foreach (self::rows('SELECT item_id, attr_key, min_val, max_val FROM item_attr') as $r) {
            $id = (int)$r['item_id'];
            if (!isset($raw[$id])) {
                $raw[$id] = array();
            }
            $raw[$id][$r['attr_key']] = array((int)$r['min_val'], (int)$r['max_val']);
        }
        $cache = array();
        foreach ($raw as $id => $kv) {
            $out = array();
            foreach (self::$ATTRS as $k => $label) {
                if (isset($kv[$k])) {
                    $out[$k] = $kv[$k];
                }
            }
            $cache[$id] = $out;
        }
        self::$attrCache = $cache + self::$attrCache;
        self::$attrsAllLoaded = true;
    }

    /** 道具类别文本：兵器-剑 / 防具-头戴 / 兵器镶物 / 消耗品 / 任务物品 / 书籍 / 其它 */
    public static function typeText($d)
    {
        if (!empty($d['type_text'])) return $d['type_text'];
        switch ((int)$d['category_id']) {
            case 1:
                if ((int)$d['slot_id'] === 1) return '兵器' . ($d['sub_type'] ? '-' . $d['sub_type'] : '');
                return '防具' . ($d['slot_name'] ? '-' . $d['slot_name'] : '');
            case 2: return ($d['gem_target'] ? $d['gem_target'] : '兵器') . '镶物';
            case 3: return '消耗品';
            case 4: return '任务物品';
            case 6: return '书籍';
            default: return '其它';
        }
    }

    public static function validateDef($d)
    {
        $e = array();
        if ((int)$d['category_id'] === 1 && empty($d['slot_id'])) $e[] = '装备缺少部位slot_id';
        if ((int)$d['category_id'] !== 1 && !empty($d['slot_id'])) $e[] = '非装备不应设置slot_id';
        if ((int)$d['category_id'] === 1 && (int)$d['stackable'] === 1) $e[] = '装备应为不可堆叠';
        return $e;
    }

    /* ---------------- 玩家物品 ---------------- */
    const ROW_SQL = 'SELECT p.*, d.name, d.color, d.category_id, d.slot_id, d.weight, d.usable, d.stackable, d.level_req, d.effect_type, d.batch_use, d.can_refine, d.can_drop, d.can_sell, d.price, d.trade_type, d.gem_target, d.bind_type, d.max_use, d.grade_text, d.extra_lines, d.set_id, d.punch_holes, d.level_req AS req_level,
                     (SELECT COUNT(*) FROM player_item_gem g WHERE g.player_item_id=p.id) AS gem_count
                     FROM player_item p JOIN item_def d ON d.id=p.item_id';

    public static function row($pid, $rowId)
    {
        return self::one(self::ROW_SQL . ' WHERE p.id=? AND p.player_id=?', 'ii', array((int)$rowId, (int)$pid));
    }

    /** 背包列表（按获得顺序），$cat=0 全部 */
    public static function bagList($pid, $cat = 0, $loc = 'bag', $withListed = false)
    {
        // 参考（账号2）：挂牌中的物品仍显示在背包里，前缀 [售]
        $locSql = ($loc === 'bag' && $withListed) ? "p.location IN (?,'listing')" : 'p.location=?';
        $sql = self::ROW_SQL . ' WHERE p.player_id=? AND ' . $locSql . ' AND p.qty>0';
        $t = 'is'; $p = array((int)$pid, $loc);
        if ($cat > 0) { $sql .= ' AND d.category_id=?'; $t .= 'i'; $p[] = (int)$cat; }
        return self::rows($sql . ' ORDER BY p.created_at, p.id', $t, $p);
    }

    public static function qty($pid, $item, $loc = 'bag')
    {
        $r = self::one('SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) q FROM player_item WHERE player_id=? AND location=? AND item_id=?', 'isi', array((int)$pid, $loc, (int)$item));
        return BigQty::compat($r ? $r['q'] : 0);
    }

    /** 负重：位置内 重量×数量 之和（bag 统计包含穿戴中的装备? 参考未明，按不含计） */
    public static function weight($pid, $loc = 'bag')
    {
        $r = self::one('SELECT COALESCE(SUM(p.qty*d.weight),0) w FROM player_item p JOIN item_def d ON d.id=p.item_id WHERE p.player_id=? AND ' . ($loc === 'bag' ? "p.location IN (?,'listing')" : 'p.location=?'), 'is', array((int)$pid, $loc));
        return (int)$r['w'];
    }

    public static function give($pid, $item, $n, $reason, $op = '', $loc = 'bag')
    {
        if ((string)$loc === 'bag' && class_exists(\Hxxy\Player\BagService::class, true)) {
            $n = BigQty::norm($n);
            if ((int)$pid <= 0 || BigQty::cmp($n, '1') < 0) return false;
            $jie = \Hxxy\Player\BagService::kai()->faDaoJu((int)$pid, (int)$item, (string)$n, (string)$reason);
            if ($jie !== 'ok') return false;
            return self::qty($pid, $item, 'bag');
        }
        $pid = (int)$pid; $item = (int)$item;
        $n = BigQty::norm($n);
        if ($pid <= 0 || BigQty::cmp($n, '1') < 0) return false;
        $def = self::def($item);
        if (!$def || !$def['enabled']) return false;
        $bound = ((int)$def['bind_type'] & 1) ? 1 : 0;
        $cap = self::stackCap($def);
        $m = self::conn(); $m->begin_transaction();
        if ((int)$def['stackable']) {
            $r = self::one('SELECT id,qty FROM player_item WHERE player_id=? AND location=? AND item_id=? ORDER BY id LIMIT 1 FOR UPDATE', 'isi', array($pid, $loc, $item));
            if ($r) {
                $new = BigQty::min(BigQty::add($r['qty'], $n), $cap);
                $ok = self::exec('UPDATE player_item SET qty=? WHERE id=?', 'si', array($new, (int)$r['id']));
                $rowId = (int)$r['id'];
            } else {
                $new = BigQty::min($n, $cap);
                $ok = self::exec('INSERT INTO player_item (player_id,item_id,location,qty,holes,max_holes,bound) VALUES (?,?,?,?,?,?,?)', 'iissiii', array($pid, $item, $loc, $new, (int)$def['base_holes'], (int)$def['base_holes'], $bound));
                $rowId = $m->insert_id;
            }
            if ($ok === false) { $m->rollback(); return false; }
            self::log($pid, $item, $rowId, $loc, $n, $new, $reason, $op);
        } else {
            // 不可堆叠仍按件数逐行插入；这类道具数量不会走到十几位。
            $times = BigQty::fitsPhpInt($n) ? (int)$n : 1;
            if (!BigQty::fitsPhpInt($n)) { $m->rollback(); return false; }
            for ($i = 0; $i < $times; $i++) {
                if (self::exec('INSERT INTO player_item (player_id,item_id,location,qty,holes,max_holes,bound) VALUES (?,?,?,1,?,?,?)', 'iisiii', array($pid, $item, $loc, (int)$def['base_holes'], (int)$def['base_holes'], $bound)) === false) { $m->rollback(); return false; }
                self::log($pid, $item, $m->insert_id, $loc, 1, 1, $reason, $op);
            }
        }
        $m->commit();
        return self::qty($pid, $item, $loc);
    }

    /** 按物品ID原子扣减（可堆叠物品） */
    public static function consume($pid, $item, $n, $reason, $op = '', $loc = 'bag')
    {
        if ((string)$loc === 'bag' && class_exists(\Hxxy\Player\BagService::class, true)) {
            $n = BigQty::norm($n);
            if (BigQty::cmp($n, '1') < 0) return false;
            if (!\Hxxy\Player\BagService::kai()->kouWuPin((int)$pid, (int)$item, (string)$n, (string)$reason)) return false;
            return self::qty($pid, $item, 'bag');
        }
        $n = BigQty::norm($n);
        if (BigQty::cmp($n, '1') < 0) return false;
        $r = self::one('SELECT id FROM player_item WHERE player_id=? AND location=? AND item_id=? AND qty>=? AND locked=0 ORDER BY id LIMIT 1', 'isis', array((int)$pid, $loc, (int)$item, $n));
        return $r ? self::consumeRow($pid, $r['id'], $n, $reason, $op) : false;
    }

    /**
     * 把同一玩家、同一位置、同一物品的多行堆叠合并到最早的一行（id 最小，即最先存入的那格）。
     * 只处理 item_def.stackable=1 且无孔位实例数据的普通堆叠物；返回被删除的空行数。
     * 调用方应已在事务内；本方法自身使用 FOR UPDATE 锁行。
     */
    public static function mergeStacked($pid, $loc, $itemId, $max = 0)
    {
        $pid = (int)$pid; $loc = (string)$loc; $itemId = (int)$itemId;
        if ($pid <= 0 || $itemId <= 0 || !in_array($loc, array('bag', 'warehouse'), true)) return 0;
        $def = self::def($itemId);
        if (!$def || !(int)$def['stackable']) return 0;
        $max = BigQty::norm($max);
        if (BigQty::cmp($max, '1') < 0) $max = self::stackCap($def);

        $rows = self::rows(
            'SELECT id,qty,holes,max_holes,bound,locked FROM player_item
             WHERE player_id=? AND location=? AND item_id=? ORDER BY created_at, id FOR UPDATE',
            'isi', array($pid, $loc, $itemId)
        );
        if (count($rows) < 2) return 0;

        $removed = 0;
        $keep = null; $keepQty = '0';
        foreach ($rows as $r) {
            if ((int)$r['locked'] !== 0 || (int)$r['holes'] !== 0) continue;
            $q = BigQty::norm($r['qty']);
            if (BigQty::cmp($q, '1') < 0) continue;
            if ($keep === null) { $keep = $r; $keepQty = $q; continue; }
            if (BigQty::gte($keepQty, $max)) { $keep = $r; $keepQty = $q; continue; }

            $room = BigQty::sub($max, $keepQty);
            $add = BigQty::min($q, $room);
            if (BigQty::cmp($add, '1') >= 0) {
                $newKeep = BigQty::add($keepQty, $add);
                if (self::exec('UPDATE player_item SET qty=? WHERE id=?', 'si', array($newKeep, (int)$keep['id'])) !== 1) return $removed;
                self::exec('UPDATE player_item SET qty=qty-? WHERE id=?', 'si', array($add, (int)$r['id']));
                self::log($pid, $itemId, (int)$keep['id'], $loc, $add, $newKeep, 'stack_merge', '');
                $keepQty = $newKeep;
                $q = BigQty::sub($q, $add);
            }
            if (BigQty::cmp($q, '1') < 0) {
                self::exec('DELETE FROM player_item WHERE id=? AND player_id=?', 'ii', array((int)$r['id'], $pid));
                $removed++;
            } else {
                self::exec('UPDATE player_item SET qty=? WHERE id=?', 'si', array($q, (int)$r['id']));
                $keep = $r; $keepQty = $q;
            }
        }
        return $removed;
    }

    /** 合并某玩家某位置下所有可堆叠物品的重复行；返回处理物品数与删除行数。 */
    public static function mergeAllStacked($pid, $loc)
    {
        $pid = (int)$pid; $loc = (string)$loc;
        if ($pid <= 0 || !in_array($loc, array('bag', 'warehouse'), true)) return array('items' => 0, 'rows' => 0);
        $list = self::rows(
            'SELECT p.item_id, COUNT(*) c FROM player_item p
             JOIN item_def d ON d.id=p.item_id
             WHERE p.player_id=? AND p.location=? AND d.stackable=1 AND p.holes=0 AND p.qty>0
             GROUP BY p.item_id HAVING c>1 ORDER BY p.item_id',
            'is', array($pid, $loc)
        );
        $items = 0; $rows = 0;
        foreach ($list as $x) {
            $items++;
            $rows += self::mergeStacked($pid, $loc, (int)$x['item_id']);
        }
        return array('items' => $items, 'rows' => $rows);
    }

    /** 在目标位置复制一行（用于整堆移动到目标后需要按“进入时间”重新排队） */
    private static function insertRowCopy($rowId, $toLoc, $qty)
    {
        $m = self::conn();
        $st = self::run(
            'INSERT INTO player_item
             (player_id,item_id,location,qty,enhance_lv,holes,max_holes,refine_lv,bound,use_count,special_json,item_level)
             SELECT player_id,item_id,?,?,enhance_lv,holes,max_holes,refine_lv,bound,use_count,special_json,item_level
             FROM player_item WHERE id=?',
            'ssi', array($toLoc, BigQty::norm($qty), (int)$rowId)
        );
        if (!$st) return 0;
        $id = (int)$m->insert_id;
        $st->close();
        return $id;
    }

    /**
     * 整行移动背包/仓库（保留孔数、强化、镶嵌等实例数据）
     * 普通堆叠物（stackable=1、无孔位）会优先并入目标位置最早的同类堆，避免每次整堆存入多出一格。
     */
    public static function moveRow($pid, $rowId, $toLoc, $reason, $op = '')
    {
        $pid = (int)$pid; $rowId = (int)$rowId;
        if ($pid <= 0 || !in_array($toLoc, array('bag', 'warehouse'), true)) return false;
        $m = self::conn(); $m->begin_transaction();
        $r = self::one('SELECT item_id,location,qty,holes,max_holes,bound,locked FROM player_item WHERE id=? AND player_id=? FOR UPDATE', 'ii', array($rowId, $pid));
        if (!$r || !in_array($r['location'], array('bag', 'warehouse'), true) || (int)$r['locked'] !== 0) { $m->rollback(); return false; }

        $itemId = (int)$r['item_id'];
        $def = self::def($itemId);
        $stackable = $def && (int)$def['stackable'] && (int)$r['holes'] === 0;
        if ($stackable) {
            $max = self::stackCap($def);
            self::mergeStacked($pid, $toLoc, $itemId, $max);
            $t = self::one(
                'SELECT id,qty FROM player_item
                 WHERE player_id=? AND location=? AND item_id=? AND id<>? AND locked=0 AND holes=0 AND qty<?
                 ORDER BY created_at, id LIMIT 1 FOR UPDATE',
                'isiis', array($pid, $toLoc, $itemId, $rowId, $max)
            );
            $move = '0';
            if ($t) {
                $move = BigQty::min($r['qty'], BigQty::sub($max, $t['qty']));
                if (BigQty::cmp($move, '1') >= 0) {
                    $newQty = BigQty::add($t['qty'], $move);
                    if (self::exec('UPDATE player_item SET qty=? WHERE id=?', 'si', array($newQty, (int)$t['id'])) !== 1) { $m->rollback(); return false; }
                    self::log($pid, $itemId, (int)$t['id'], $toLoc, $move, $newQty, $reason, $op);
                } else {
                    $move = '0';
                }
            }
            $remain = BigQty::sub($r['qty'], $move);
            if (BigQty::cmp($remain, '1') >= 0) {
                // 目标没有该物品（或同类堆已满）：新建一行，按“进入目标位置的时间”排在末尾，
                // 不能沿用旧背包/仓库行的时间，否则会记住它以前的位置。
                $newId = self::insertRowCopy($rowId, $toLoc, $remain);
                if (!$newId) { $m->rollback(); return false; }
                self::log($pid, $itemId, $newId, $toLoc, $remain, $remain, $reason, $op);
            }
            self::exec('DELETE FROM player_item WHERE id=? AND player_id=?', 'ii', array($rowId, $pid));
            $m->commit();
            return true;
        }

        $aff = self::exec('UPDATE player_item SET location=?, created_at=NOW() WHERE id=? AND player_id=? AND locked=0', 'sii', array($toLoc, $rowId, $pid));
        if ($aff !== 1) { $m->rollback(); return false; }
        self::log($pid, $itemId, $rowId, $toLoc, 0, BigQty::norm($r['qty']), $reason, $op);
        $m->commit();
        return true;
    }

    /**
     * 按数量拆分移动：把某行的一部分移到 bag/warehouse，保留孔数/上限/绑定。
     * 用于数量页“输入 N 件”的存取；n 必须小于源行数量，整堆请用 moveRow。
     */
    public static function moveQty($pid, $rowId, $n, $toLoc, $reason, $op = '')
    {
        $pid = (int)$pid; $rowId = (int)$rowId; $n = BigQty::norm($n);
        if ($pid <= 0 || BigQty::cmp($n, '1') < 0 || !in_array($toLoc, array('bag', 'warehouse'), true)) return false;
        $m = self::conn(); $m->begin_transaction();
        $r = self::one('SELECT item_id,location,qty,holes,max_holes,bound FROM player_item WHERE id=? AND player_id=? FOR UPDATE', 'ii', array($rowId, $pid));
        if (!$r || !in_array($r['location'], array('bag', 'warehouse'), true) || BigQty::gte($n, $r['qty'])) {
            $m->rollback(); return false;
        }
        $newId = 0;
        $def = self::def((int)$r['item_id']);
        $max = $def ? self::stackCap($def) : BigQty::UINT64_MAX;
        // 目标位置已有同类多堆时先合并到最早一格，再按数量并入，避免历史重复格继续存在
        if ($def && (int)$def['stackable'] && (int)$r['holes'] === 0) {
            self::mergeStacked($pid, $toLoc, (int)$r['item_id'], $max);
        }
        $left = $n;
        while (BigQty::cmp($left, '1') >= 0) {
            // 优先并入目标位置已有且未满的同类堆
            $d = self::one('SELECT id,qty FROM player_item WHERE player_id=? AND location=? AND item_id=? AND qty<? ORDER BY created_at, id LIMIT 1 FOR UPDATE', 'isis', array($pid, $toLoc, (int)$r['item_id'], $max));
            if ($d) {
                $room = BigQty::sub($max, $d['qty']);
                $add = BigQty::min($left, $room);
                if (BigQty::cmp($add, '1') >= 0) {
                    if (self::exec('UPDATE player_item SET qty=qty+? WHERE id=?', 'si', array($add, (int)$d['id'])) !== 1) { $m->rollback(); return false; }
                    self::log($pid, (int)$r['item_id'], (int)$d['id'], $toLoc, $add, BigQty::add($d['qty'], $add), $reason, $op);
                    $newId = (int)$d['id'];
                    $left = BigQty::sub($left, $add);
                    continue;
                }
            }
            $add = BigQty::min($left, $max);
            $sql = 'INSERT INTO player_item (player_id,item_id,location,qty,holes,max_holes,bound) VALUES (?,?,?,?,?,?,?)';
            $ok = self::exec($sql, 'iissiii', array($pid, (int)$r['item_id'], $toLoc, $add, (int)$r['holes'], (int)$r['max_holes'], (int)$r['bound']));
            if ($ok === false) { $m->rollback(); return false; }
            $newId = $m->insert_id;
            self::log($pid, (int)$r['item_id'], $newId, $toLoc, $add, $add, $reason, $op);
            $left = BigQty::sub($left, $add);
        }
        $aff = self::exec('UPDATE player_item SET qty=qty-? WHERE id=? AND player_id=? AND qty>=? AND locked=0', 'sisi', array($n, $rowId, $pid, $n));
        if (!$newId || $aff !== 1) { $m->rollback(); return false; }
        $m->commit();
        return true;
    }

    /** 按实例行原子扣减；上锁/穿戴中的不能扣。返回剩余数量或 false */
    public static function consumeRow($pid, $rowId, $n, $reason, $op = '')
    {
        $pid = (int)$pid; $rowId = (int)$rowId; $n = BigQty::norm($n);
        if ($pid <= 0 || BigQty::cmp($n, '1') < 0) return false;
        $m = self::conn(); $m->begin_transaction();
        $aff = self::exec("UPDATE player_item SET qty=qty-? WHERE id=? AND player_id=? AND qty>=? AND locked=0 AND location IN ('bag','warehouse')", 'sisi', array($n, $rowId, $pid, $n));
        if ($aff !== 1) { $m->rollback(); return false; }
        $r = self::one('SELECT item_id,location,qty FROM player_item WHERE id=? FOR UPDATE', 'i', array($rowId));
        $left = BigQty::norm($r ? $r['qty'] : 0);
        if (BigQty::isZero($left)) self::exec('DELETE FROM player_item WHERE id=? AND qty=0', 'i', array($rowId));
        self::log($pid, $r['item_id'], $rowId, $r['location'], BigQty::sub('0', $n), $left, $reason, $op);
        $m->commit();
        return BigQty::compat($left);
    }

    /** 强制收回一行（含上锁、仓库、挂牌），不扣穿戴中的装备。返回收回数量。 */
    public static function forceTakeRow($pid, $rowId, $reason, $op = '')
    {
        $pid = (int)$pid;
        $rowId = (int)$rowId;
        if ($pid <= 0 || $rowId <= 0) {
            return 0;
        }
        $m = self::conn();
        $m->begin_transaction();
        $r = self::one('SELECT item_id,location,qty,locked FROM player_item WHERE id=? AND player_id=? FOR UPDATE', 'ii', array($rowId, $pid));
        if (!$r || BigQty::cmp($r['qty'], '1') < 0) {
            $m->rollback();
            return 0;
        }
        if ($r['location'] === 'equip') {
            $m->rollback();
            return 0;
        }
        $n = BigQty::compat($r['qty']);
        if ((int)$r['locked'] !== 0) {
            self::exec('UPDATE player_item SET locked=0 WHERE id=? AND player_id=?', 'ii', array($rowId, $pid));
        }
        $aff = self::exec('UPDATE player_item SET qty=0, list_price=NULL, listed_at=NULL WHERE id=? AND player_id=?', 'ii', array($rowId, $pid));
        if ($aff !== 1) {
            $m->rollback();
            return 0;
        }
        self::exec('DELETE FROM player_item WHERE id=? AND qty=0', 'i', array($rowId));
        self::log($pid, $r['item_id'], $rowId, $r['location'], -$n, 0, $reason, $op);
        $m->commit();
        return $n;
    }

    public static function setLocked($pid, $rowId, $locked)
    {
        return self::exec('UPDATE player_item SET locked=? WHERE id=? AND player_id=?', 'iii', array($locked ? 1 : 0, (int)$rowId, (int)$pid)) !== false;
    }

    public static function incUseCount($rowId)
    {
        self::exec('UPDATE player_item SET use_count=use_count+1 WHERE id=?', 'i', array((int)$rowId));
    }

    /* ---------------- 穿戴 ---------------- */
    /** slot_id => row（含名称、颜色、强化、镶嵌数） */
    public static function equipped($pid)
    {
        $out = array();
        foreach (self::rows(self::ROW_SQL . ' JOIN player_equip e ON e.player_item_id=p.id WHERE e.player_id=?', 'i', array((int)$pid)) as $r)
            $out[(int)$r['slot_id']] = $r;
        return $out;
    }

    /** 从堆叠中分出 1 件独立行并返回其 id；已是 1 件则返回原 id。不自行开关事务。 */
    public static function splitOne($pid, $rowId)
    {
        $pid = (int)$pid;
        $rowId = (int)$rowId;
        $r = self::one('SELECT * FROM player_item WHERE id=? AND player_id=? AND qty>0 FOR UPDATE', 'ii', array($rowId, $pid));
        if (!$r) return 0;
        if ((int)$r['qty'] <= 1) return (int)$r['id'];
        if (self::exec('UPDATE player_item SET qty=qty-1 WHERE id=? AND qty>1', 'i', array((int)$r['id'])) !== 1) return 0;
        $ok = self::exec(
            'INSERT INTO player_item (player_id,item_id,location,qty,enhance_lv,holes,max_holes,refine_lv,locked,bound,use_count,special_json,item_level) VALUES (?,?,?,1,?,?,?,?,?,?,?,?,?)',
            'iisiiiiiiisi',
            array(
                (int)$r['player_id'],
                (int)$r['item_id'],
                $r['location'],
                (int)$r['enhance_lv'],
                (int)$r['holes'],
                (int)$r['max_holes'],
                (int)$r['refine_lv'],
                (int)$r['locked'],
                (int)$r['bound'],
                (int)$r['use_count'],
                $r['special_json'],
                (int)$r['item_level']
            )
        );
        if ($ok === false) return 0;
        $newId = (int)self::conn()->insert_id;
        if ($newId <= 0) return 0;
        self::exec(
            'INSERT INTO player_item_punch (player_item_id,tool_item_id,used) SELECT ?, tool_item_id, used FROM player_item_punch WHERE player_item_id=?',
            'ii',
            array($newId, (int)$r['id'])
        );
        return $newId;
    }

    /** 穿上（同部位已有则换下）。返回 true 或错误文本 */
    public static function equip($pid, $rowId, $playerLevel)
    {
        $pid = (int)$pid; $rowId = (int)$rowId;
        $r = self::row($pid, $rowId);
        if (!$r || $r['location'] !== 'bag') return '物品不存在';
        if ((int)$r['category_id'] !== 1 || !$r['slot_id']) return '这不是装备';
        if ((int)$playerLevel < (int)$r['level_req']) return '等级不足，需要等级' . $r['level_req'] . '级';
        $slot = (int)$r['slot_id'];
        $m = self::conn(); $m->begin_transaction();
        $old = self::one('SELECT player_item_id FROM player_equip WHERE player_id=? AND slot_id=? FOR UPDATE', 'ii', array($pid, $slot));
        $replacedId = 0;
        if ($old) {
            $replacedId = (int)$old['player_item_id'];
            self::exec("UPDATE player_item SET location='bag' WHERE id=?", 'i', array((int)$old['player_item_id']));
            self::exec('DELETE FROM player_equip WHERE player_id=? AND slot_id=?', 'ii', array($pid, $slot));
        }
        $def = self::def($r['item_id']);
        $bound = ((int)$def['bind_type'] & 2) ? 1 : (int)$r['bound'];
        // 穿上时超级打孔的临时孔失效（holes 回到最高打孔记录），已镶宝石保留 → 宝石数可超过孔数
        self::exec("UPDATE player_item SET location='equip', bound=?, holes=max_holes WHERE id=?", 'ii', array($bound, $rowId));
        if (self::exec('INSERT INTO player_equip (player_id,slot_id,player_item_id) VALUES (?,?,?)', 'iii', array($pid, $slot, $rowId)) !== 1) { $m->rollback(); return '穿戴失败'; }
        self::log($pid, $r['item_id'], $rowId, 'equip', 0, 1, 'equip', '');
        $m->commit();
        // 换装：被换下的旧装备，镶嵌的宝石也全部拆下放回背包（同 unequip）；unsocket 自带事务，必须在提交之后
        if ($replacedId > 0) {
            foreach (self::gems($replacedId) as $g) self::unsocket($pid, $g['id']);
        }
        return true;
    }

    public static function unequip($pid, $slot)
    {
        $pid = (int)$pid; $slot = (int)$slot;
        $m = self::conn(); $m->begin_transaction();
        $old = self::one('SELECT e.player_item_id, p.item_id FROM player_equip e JOIN player_item p ON p.id=e.player_item_id WHERE e.player_id=? AND e.slot_id=? FOR UPDATE', 'ii', array($pid, $slot));
        if (!$old) { $m->rollback(); return false; }
        self::exec('DELETE FROM player_equip WHERE player_id=? AND slot_id=?', 'ii', array($pid, $slot));
        self::exec("UPDATE player_item SET location='bag' WHERE id=?", 'i', array((int)$old['player_item_id']));
        self::log($pid, $old['item_id'], $old['player_item_id'], 'bag', 0, 1, 'unequip', '');
        $m->commit();
        // 参考版：卸下装备时镶嵌的宝石全部拆下（自定：拆下的宝石放回背包，不销毁）
        foreach (self::gems($old['player_item_id']) as $g) self::unsocket($pid, $g['id']);
        return true;
    }

    /** 某部位可穿的背包装备 */
    public static function wearableForSlot($pid, $slot)
    {
        return self::rows(self::ROW_SQL . " WHERE p.player_id=? AND p.location='bag' AND d.category_id=1 AND d.slot_id=? ORDER BY p.id", 'ii', array((int)$pid, (int)$slot));
    }

    /* ---------------- 镶嵌 ---------------- */
    public static function gems($rowId)
    {
        $rowId = (int)$rowId;
        if (self::$gemsEquippedLoaded && isset(self::$gemsCache[$rowId])) {
            return self::$gemsCache[$rowId];
        }
        return self::rows('SELECT g.id, g.hole_idx, g.gem_item_id, d.name, d.color FROM player_item_gem g JOIN item_def d ON d.id=g.gem_item_id WHERE g.player_item_id=? ORDER BY g.hole_idx', 'i', array($rowId));
    }

    /** 一次载入所有已穿装备的宝石，避免排行榜逐件查询。 */
    public static function preloadEquippedGems()
    {
        if (self::$gemsEquippedLoaded) {
            return;
        }
        self::$gemsEquippedLoaded = true;
        foreach (self::rows('SELECT player_item_id FROM player_equip') as $r) {
            $rid = (int)$r['player_item_id'];
            if (!isset(self::$gemsCache[$rid])) {
                self::$gemsCache[$rid] = array();
            }
        }
        foreach (self::rows('SELECT g.id, g.hole_idx, g.gem_item_id, g.player_item_id, d.name, d.color FROM player_item_gem g JOIN item_def d ON d.id=g.gem_item_id JOIN player_equip e ON e.player_item_id=g.player_item_id ORDER BY g.player_item_id, g.hole_idx') as $r) {
            $rid = (int)$r['player_item_id'];
            unset($r['player_item_id']);
            if (!isset(self::$gemsCache[$rid])) {
                self::$gemsCache[$rid] = array();
            }
            self::$gemsCache[$rid][] = $r;
        }
    }

    /** 镶嵌：从背包扣1颗宝石，放进第一个空孔 */
    public static function socket($pid, $rowId, $gemRowId)
    {
        $eq = self::row($pid, $rowId); $gem = self::row($pid, $gemRowId);
        if (!$eq || (int)$eq['category_id'] !== 1 || !$gem || (int)$gem['category_id'] !== 2) return '物品不存在';
        $used = array(); foreach (self::gems($rowId) as $g) $used[(int)$g['hole_idx']] = 1;
        $hole = 0; for ($i = 1; $i <= (int)$eq['holes']; $i++) if (!isset($used[$i])) { $hole = $i; break; }
        if (!$hole) return '没有空余的宝石孔';
        if (self::consumeRow($pid, $gemRowId, 1, 'socket') === false) return '宝石不足';
        self::exec('INSERT INTO player_item_gem (player_item_id,hole_idx,gem_item_id) VALUES (?,?,?)', 'iii', array((int)$rowId, $hole, (int)$gem['item_id']));
        self::petGemSync($rowId);
        return true;
    }

    /** 宝石变化后：若这件装备正被宠物穿着，同步镜像列并清宠物属性缓存（否则什么也不做） */
    private static function petGemSync($rowId)
    {
        if (!class_exists('PetEquipSystem', false)) {
            $f = hxxy_wan() . '/lib/PetEquipSystem.php';
            if (is_file($f)) require_once $f;
        }
        if (class_exists('PetEquipSystem', false)) PetEquipSystem::syncGems($rowId);
    }

    /** 卸下宝石，回到背包（先发放再删除记录，避免背包异常时宝石凭空丢失） */
    public static function unsocket($pid, $gemId)
    {
        $g = self::one('SELECT g.*, p.player_id FROM player_item_gem g JOIN player_item p ON p.id=g.player_item_id WHERE g.id=?', 'i', array((int)$gemId));
        if (!$g || (int)$g['player_id'] !== (int)$pid) return false;
        // 先发回背包；发放失败则保留镶嵌记录，宁可暂时重复也不吞宝石。
        if (self::give($pid, $g['gem_item_id'], 1, 'unsocket') === false) return false;
        self::exec('DELETE FROM player_item_gem WHERE id=?', 'i', array((int)$gemId));
        self::petGemSync((int)$g['player_item_id']);
        return true;
    }

    /* ---------------- 属性汇总 ---------------- */
    /** 强化加成比例：每级+3%（自定）。装备精炼(refine_lv)效果参考未知，不再计入 (+N)；
     *  我的装备页的"精炼等级"四格是阵营功能，见 AchieveDb::campRefine */
    const ENHANCE_PCT = 3;
    private static $BONUS_KEYS = array('hp' => 1, 'atk' => 1, 'def' => 1, 'matk' => 1);

    /** 一件装备实例的显示属性：key=>array(min,max,bonus)；宝石属性直接加进 min/max，bonus 即 (+N) */
    public static function rowAttrs($row)
    {
        $out = array();
        foreach (self::attrs($row['item_id']) as $k => $v) $out[$k] = array($v[0], $v[1], 0);
        $pct = (int)$row['enhance_lv'] * self::ENHANCE_PCT;
        if ($pct > 0) foreach ($out as $k => $v) if (isset(self::$BONUS_KEYS[$k])) $out[$k][2] = (int)floor($v[1] * $pct / 100);
        if (!empty($row['id'])) {
            foreach (self::gems($row['id']) as $g) foreach (self::attrs($g['gem_item_id']) as $k => $v) {
                if (!isset($out[$k])) $out[$k] = array(0, 0, 0);
                $out[$k][0] += $v[0]; $out[$k][1] += $v[1];
            }
        }
        $sorted = array();
        foreach (self::$ATTRS as $k => $l) if (isset($out[$k])) $sorted[$k] = $out[$k];
        return $sorted;
    }

    /** 穿戴装备(含镶嵌、强化、精炼)属性总和（取 max+加成）+ 永久加成，key 同 $ATTRS */
    public static function equipTotals($pid)
    {
        $all = self::$allEquipTotalsCache;
        if (is_array($all) && isset($all[(int)$pid])) {
            return $all[(int)$pid];
        }
        $t = array_fill_keys(array_keys(self::$ATTRS), 0);
        $eq = self::equipped($pid);
        foreach ($eq as $row) foreach (self::rowAttrs($row) as $k => $v) $t[$k] += $v[1] + $v[2];
        foreach (self::setStatus($eq) as $st) foreach ($st['active'] as $b) if (isset($t[$b['stat']])) $t[$b['stat']] += (int)$b['value'];
        foreach (self::rows('SELECT attr_key, value FROM player_stat_bonus WHERE player_id=?', 'i', array((int)$pid)) as $r)
            if (isset($t[$r['attr_key']])) $t[$r['attr_key']] += (int)$r['value'];
        return $t;
    }

    /**
     * 一次算出全服穿戴装备属性总和（含镶嵌、强化、套装、永久加成），供排行榜使用。
     * 结果与逐人调用 equipTotals() 一致。
     */
    public static function allEquipTotals()
    {
        if (self::$allEquipTotalsCache !== null) {
            return self::$allEquipTotalsCache;
        }
        self::preloadAttrs();
        self::preloadEquippedGems();
        $byPid = array();
        foreach (self::rows(self::ROW_SQL . ' JOIN player_equip e ON e.player_item_id=p.id') as $r) {
            $pid = (int)$r['player_id'];
            if (!isset($byPid[$pid])) {
                $byPid[$pid] = array();
            }
            $byPid[$pid][(int)$r['slot_id']] = $r;
        }
        $bonusByPid = array();
        foreach (self::rows('SELECT player_id, attr_key, value FROM player_stat_bonus') as $r) {
            $bonusByPid[(int)$r['player_id']][] = $r;
        }
        $empty = array_fill_keys(array_keys(self::$ATTRS), 0);
        $out = array();
        $pids = array();
        foreach ($byPid as $pid => $eq) {
            $pids[$pid] = 1;
        }
        foreach ($bonusByPid as $pid => $rows) {
            $pids[$pid] = 1;
        }
        foreach ($pids as $pid => $n) {
            $t = $empty;
            $eq = isset($byPid[$pid]) ? $byPid[$pid] : array();
            foreach ($eq as $row) {
                foreach (self::rowAttrs($row) as $k => $v) {
                    $t[$k] += $v[1] + $v[2];
                }
            }
            if ($eq) {
                foreach (self::setStatus($eq) as $st) {
                    foreach ($st['active'] as $b) {
                        if (isset($t[$b['stat']])) {
                            $t[$b['stat']] += (int)$b['value'];
                        }
                    }
                }
            }
            if (isset($bonusByPid[$pid])) {
                foreach ($bonusByPid[$pid] as $r) {
                    if (isset($t[$r['attr_key']])) {
                        $t[$r['attr_key']] += (int)$r['value'];
                    }
                }
            }
            $out[$pid] = $t;
        }
        self::$allEquipTotalsCache = $out;
        return $out;
    }

    /** 穿戴装备强化/精炼加成 (+N) 之和：hp/atk/def/matk（状态页括号内显示） */
    public static function enhanceTotals($pid)
    {
        $t = array('hp' => 0, 'atk' => 0, 'def' => 0, 'matk' => 0);
        foreach (self::equipped($pid) as $row) foreach (self::rowAttrs($row) as $k => $v) if (isset($t[$k])) $t[$k] += $v[2];
        return $t;
    }

    /** 限用物品已使用次数（记录在 player_stat_bonus 的 use_<物品ID>） */
    public static function useCount($pid, $itemId)
    {
        return self::bonusValue((int)$pid, 'use_' . (int)$itemId);
    }

    /** 每日限用：返回今天已使用次数（自动跨天重置）。value 列是 BIGINT，日期按 20261112 这样的整数存。 */
    public static function dailyUseCount($pid, $itemId)
    {
        return self::dailyCounter($pid, 'daily_use_' . (int)$itemId, 'daily_use_date_' . (int)$itemId);
    }

    /** 每日限用：增加今天使用次数（批量使用时一次加 $n） */
    public static function addDailyUse($pid, $itemId, $n = 1)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if ($n <= 0) return true;
        $key = 'daily_use_' . (int)$itemId;
        $dateKey = 'daily_use_date_' . (int)$itemId;
        $current = self::dailyCounter($pid, $key, $dateKey);
        $ok = self::exec('INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=value+VALUES(value)', 'isi', array($pid, $key, $n));
        if ($ok !== false) {
            $cacheKey = self::dailyCacheKey($pid, $key, $dateKey);
            self::$dailyCounterCache[$cacheKey] = $current + $n;
            $bonusKey = $pid . '|' . $key;
            if (array_key_exists($bonusKey, self::$bonusValueCache)) self::$bonusValueCache[$bonusKey] += $n;
        }
        return $ok !== false;
    }

    /** 今日计数的请求内缓存键。 */
    private static function dailyCacheKey($pid, $key, $dateKey)
    {
        return (int)$pid . '|' . (string)$key . '|' . (string)$dateKey . '|' . date('Ymd');
    }

    /** 通用「今日计数」：日期键记录 Ymd 整数，跨天把计数清零；同一请求只查询一次。 */
    private static function dailyCounter($pid, $key, $dateKey)
    {
        $pid = (int)$pid;
        $cacheKey = self::dailyCacheKey($pid, $key, $dateKey);
        if (array_key_exists($cacheKey, self::$dailyCounterCache)) return (int)self::$dailyCounterCache[$cacheKey];

        $today = (int)date('Ymd');
        $r = self::one('SELECT value FROM player_stat_bonus WHERE player_id=? AND attr_key=?', 'is', array($pid, $dateKey));
        $lastDate = $r ? (int)$r['value'] : 0;
        if ($lastDate !== $today) {
            self::exec('INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,0) ON DUPLICATE KEY UPDATE value=0', 'is', array($pid, $key));
            self::exec('INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)', 'isi', array($pid, $dateKey, $today));
            self::$dailyCounterCache[$cacheKey] = 0;
            return 0;
        }
        $c = self::one('SELECT value FROM player_stat_bonus WHERE player_id=? AND attr_key=?', 'is', array($pid, $key));
        $value = $c ? (int)$c['value'] : 0;
        self::$dailyCounterCache[$cacheKey] = $value;
        return $value;
    }

    /* ---------- 系列道具共用次数（use_effect: grp / grp_max / grp_daily） ---------- */
    /** 系列名 → 计数键后缀（attr_key 最长 24） */
    public static function groupKey($grp)
    {
        return sprintf('%08x', crc32((string)$grp));
    }

    public static function groupUseCount($pid, $grp)
    {
        return self::bonusValue($pid, 'ug_' . self::groupKey($grp));
    }

    public static function groupDailyCount($pid, $grp)
    {
        $k = self::groupKey($grp);
        return self::dailyCounter($pid, 'ugd_' . $k, 'ugdt_' . $k);
    }

    public static function addGroupUse($pid, $grp, $n = 1)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if ($n <= 0) return true;
        $k = self::groupKey($grp);
        $dailyKey = 'ugd_' . $k;
        $dateKey = 'ugdt_' . $k;
        $currentDaily = self::dailyCounter($pid, $dailyKey, $dateKey);
        $okDaily = self::addBonus($pid, $dailyKey, $n);
        if ($okDaily) {
            $cacheKey = self::dailyCacheKey($pid, $dailyKey, $dateKey);
            self::$dailyCounterCache[$cacheKey] = $currentDaily + $n;
        }
        return self::addBonus($pid, 'ug_' . $k, $n);
    }

    /**
     * 使用前限次检查：总次数 max_use、每日 daily_max、系列共用 grp_max / grp_daily。
     * 返回 '' 表示可以用，否则返回提示文字（不消耗物品）。
     */
    public static function useBlockReason($pid, $d, $eff)
    {
        if (!empty($d['max_use']) && self::useCount($pid, $d['id']) >= (int)$d['max_use'])
            return '该物品已达使用上限' . (int)$d['max_use'] . '次！';
        if (!empty($d['daily_max']) && (int)$d['daily_max'] > 0 && self::dailyUseCount($pid, $d['id']) >= (int)$d['daily_max'])
            return '该物品今日已达使用上限' . (int)$d['daily_max'] . '次！';
        if (is_array($eff) && !empty($eff['grp'])) {
            $gn = (string)$eff['grp'];
            $label = isset($eff['grp_label']) ? (string)$eff['grp_label'] : $gn;
            if (!empty($eff['grp_max']) && self::groupUseCount($pid, $gn) >= (int)$eff['grp_max'])
                return '〖' . $label . '〗系列道具已达累计使用上限' . (int)$eff['grp_max'] . '次！';
            if (!empty($eff['grp_daily']) && self::groupDailyCount($pid, $gn) >= (int)$eff['grp_daily'])
                return '〖' . $label . '〗系列道具今日已达使用上限' . (int)$eff['grp_daily'] . '次！';
        }
        return '';
    }

    /* ---------- 战斗每回合回血（battle_regen，保命丹类） ---------- */
    /** 增加某物品的剩余回合次数 */
    public static function regenAdd($pid, $itemId, $n)
    {
        return self::addBonus($pid, 'regen_n_' . (int)$itemId, (int)$n);
    }

    public static function regenLeft($pid, $itemId)
    {
        return self::bonusValue($pid, 'regen_n_' . (int)$itemId);
    }

    /** 当前仍有剩余次数的回血效果：物品ID => 剩余次数 */
    public static function regenList($pid)
    {
        $out = array();
        foreach (self::rows("SELECT attr_key, value FROM player_stat_bonus WHERE player_id=? AND attr_key LIKE 'regen\\_n\\_%' AND value>0", 'i', array((int)$pid)) as $r) {
            $id = (int)substr($r['attr_key'], 8);
            if ($id > 0) $out[$id] = (int)$r['value'];
        }
        ksort($out);
        return $out;
    }

    /** 扣 1 次（原子：只有剩余>0 才扣），成功返回 true */
    public static function regenTake($pid, $itemId)
    {
        $n = self::exec('UPDATE player_stat_bonus SET value=value-1 WHERE player_id=? AND attr_key=? AND value>0', 'is', array((int)$pid, 'regen_n_' . (int)$itemId));
        return $n !== false && $n > 0;
    }

    public static function bonusValue($pid, $key)
    {
        $pid = (int)$pid;
        $key = (string)$key;
        $cacheKey = $pid . '|' . $key;
        if (!array_key_exists($cacheKey, self::$bonusValueCache)) {
            $r = self::one('SELECT value FROM player_stat_bonus WHERE player_id=? AND attr_key=?', 'is', array($pid, $key));
            self::$bonusValueCache[$cacheKey] = $r ? (int)$r['value'] : 0;
        }
        return (int)self::$bonusValueCache[$cacheKey];
    }

    public static function addBonus($pid, $key, $v)
    {
        $pid = (int)$pid;
        $key = (string)$key;
        $v = (int)$v;
        $ok = self::exec('INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=value+VALUES(value)', 'isi', array($pid, $key, $v));
        if ($ok !== false) {
            $cacheKey = $pid . '|' . $key;
            if (array_key_exists($cacheKey, self::$bonusValueCache)) self::$bonusValueCache[$cacheKey] += $v;
        }
        return $ok !== false;
    }

    /* ---------------- 镶嵌扩展 ---------------- */
    /** 装备可镶的镶物方向：兵器部位=兵器，其它=防具 */
    public static function gemSide($eqRow) { return ((int)$eqRow['slot_id'] === 1) ? '兵器' : '防具'; }

    /** 背包里能镶到这件装备上的镶物 */
    public static function gemsForEquip($pid, $eqRow)
    {
        return self::rows(self::ROW_SQL . " WHERE p.player_id=? AND p.location='bag' AND d.category_id=2 AND d.gem_target=? AND p.locked=0 ORDER BY p.id", 'is', array((int)$pid, self::gemSide($eqRow)));
    }

    public static function freeHoles($eqRow) { return max(0, (int)$eqRow['holes'] - count(self::gems($eqRow['id']))); }

    /** 镶入最多 $n 颗，返回实际颗数或错误文本 */
    public static function socketMany($pid, $rowId, $gemRowId, $n)
    {
        $eq = self::row($pid, $rowId); $gem = self::row($pid, $gemRowId);
        if (!$eq || !$gem) return '物品不存在';
        if ($gem['gem_target'] !== self::gemSide($eq)) return '该物品不能镶嵌到' . self::gemSide($eq);
        $done = 0;
        for ($i = 0; $i < $n; $i++) { if (self::socket($pid, $rowId, $gemRowId) !== true) break; $done++; }
        return $done ? $done : '没有空余的宝石孔';
    }

    /** 自动镶嵌：按背包顺序填满空孔，返回镶入的宝石名列表 */
    public static function autoSocket($pid, $rowId)
    {
        $names = array();
        $eq = self::row($pid, $rowId);
        if (!$eq) return $names;
        $free = self::freeHoles($eq);
        foreach (self::gemsForEquip($pid, $eq) as $g) {
            for ($q = 0; $q < (int)$g['qty'] && $free > 0; $q++) {
                if (self::socket($pid, $rowId, $g['id']) !== true) break;
                $names[] = $g['name']; $free--;
            }
            if ($free <= 0) break;
        }
        return $names;
    }

    /* ---------------- 打孔 / 精炼 ---------------- */
    const PUNCH_ITEM = 8;      // 〖打孔器〗（四档见 punchItems）
    const PUNCH_PER_TIER = 2;  // 每件装备每档打孔器最多用2次（用户确认）
    const SUPER_PUNCH_FREE = 2;
    const SUPER_PUNCH_HOLES = 3;
    const MAX_REFINE = 20;     // 自定：4格×5档（白→绿→蓝→紫→橙→粉）

    /** 打孔：$record=true 时同时刷新最高打孔记录；超级打孔为临时孔(不记录) */
    public static function addHoles($pid, $rowId, $n, $record = true)
    {
        $sql = 'UPDATE player_item SET holes=holes+?' . ($record ? ', max_holes=GREATEST(max_holes, holes)' : '') . ' WHERE id=? AND player_id=?';
        return self::exec($sql, 'iii', array((int)$n, (int)$rowId, (int)$pid)) !== false;
    }

    /** 背包查看详情：当前孔数恢复到最高打孔记录 */
    public static function restoreHoles($row)
    {
        if ($row && $row['location'] === 'bag' && (int)$row['holes'] < (int)$row['max_holes']) {
            self::exec('UPDATE player_item SET holes=max_holes WHERE id=?', 'i', array((int)$row['id']));
            return true;
        }
        return false;
    }

    /** 某件装备各档打孔器已用次数 tool_id=>used */
    public static function punchUsed($rowId)
    {
        $out = array();
        foreach (self::rows('SELECT tool_item_id, used FROM player_item_punch WHERE player_item_id=?', 'i', array((int)$rowId)) as $r) $out[(int)$r['tool_item_id']] = (int)$r['used'];
        return $out;
    }

    public static function addPunchUsed($rowId, $toolId)
    {
        return self::exec('INSERT INTO player_item_punch (player_item_id,tool_item_id,used) VALUES (?,?,1) ON DUPLICATE KEY UPDATE used=used+1', 'ii', array((int)$rowId, (int)$toolId)) !== false;
    }

    const SUPER_PUNCH_TOOL = 0; // player_item_punch 中记录超级打孔（每件装备限一次）
    public static $PUNCH_ORDER = array(8, 10, 11, 12); // 打孔器→强化→高级→特级

    /** [打孔+1] 自动选用的打孔器：按本件装备各档已用次数，取第一个未用满2次的档；全部用满返回 0 */
    public static function nextPunchTool($rowId)
    {
        $u = self::punchUsed($rowId);
        foreach (self::$PUNCH_ORDER as $t) if ((isset($u[$t]) ? $u[$t] : 0) < self::PUNCH_PER_TIER) return $t;
        return 0;
    }

    public static function superPunchUsed($rowId)
    {
        $u = self::punchUsed($rowId);
        return !empty($u[self::SUPER_PUNCH_TOOL]);
    }

    /** 打孔器四档：id=>array(name, holes) */
    public static function punchItems()
    {
        $out = array();
        foreach (self::rows('SELECT id, name, punch_holes FROM item_def WHERE punch_holes>0 ORDER BY punch_holes') as $r) $out[(int)$r['id']] = $r;
        return $out;
    }

    /** 精炼费用（参考账号2：魔珠=需要等级+30，四石各=需要等级+50）。传实例行 */
    public static function refineCost($row)
    {
        if ((int)$row['refine_lv'] >= self::MAX_REFINE) return array();
        $lv = (int)$row['req_level'];
        $out = array();
        foreach (self::rows('SELECT id, name FROM item_def WHERE id BETWEEN 3 AND 7 ORDER BY id') as $d)
            $out[] = array('item_id' => (int)$d['id'], 'name' => $d['name'], 'qty' => $lv + ((int)$d['id'] === 3 ? 30 : 50));
        return $out;
    }

    /** 精炼档位颜色：第 k 格(1..4) 在最低精炼等级 $min 下的颜色 array(字,色)；未达到为 白 */
    public static function refineTier($min, $k)
    {
        $tiers = array(array('白', ''), array('绿', 'green'), array('蓝', 'blue'), array('紫', 'purple'), array('橙', '#ff9933'), array('粉', '#FF69B4'));
        $t = $min >= $k ? min(5, (int)floor(($min - $k) / 4) + 1) : 0;
        return $tiers[$t];
    }

    /** 精炼+1：扣全部材料（不足则不扣），返回 true 或错误文本 */
    public static function refine($pid, $rowId)
    {
        $r = self::row($pid, $rowId);
        if (!$r || (int)$r['category_id'] !== 1 || !$r['can_refine']) return '该物品不能精炼';
        $cost = self::refineCost($r);
        if (!$cost) return '已达到最高精炼等级';
        foreach ($cost as $c) if (self::qty($pid, $c['item_id']) < (int)$c['qty']) return '精炼需要' . $c['name'] . 'x' . $c['qty'];
        foreach ($cost as $c) self::consume($pid, $c['item_id'], $c['qty'], 'refine');
        self::exec('UPDATE player_item SET refine_lv=refine_lv+1 WHERE id=?', 'i', array((int)$rowId));
        return true;
    }

    /* ---------------- 套装 ---------------- */
    /** 套装件数加成定义：set_id => array(def, bonuses[need][]) */
    public static function setDef($setId)
    {
        $setId = (int)$setId;
        if (!self::$setDefsLoaded) {
            self::$setDefCache = array();
            foreach (self::rows('SELECT * FROM set_def') as $d) {
                $d['bonus'] = array();
                self::$setDefCache[(int)$d['id']] = $d;
            }
            foreach (self::rows('SELECT * FROM set_bonus ORDER BY need, stat') as $b) {
                $sid = (int)$b['set_id'];
                if (isset(self::$setDefCache[$sid])) {
                    self::$setDefCache[$sid]['bonus'][(int)$b['need']][] = $b;
                }
            }
            self::$setDefsLoaded = true;
        }
        return isset(self::$setDefCache[$setId]) ? self::$setDefCache[$setId] : null;
    }

    /** 一组装备行的套装状态：list of array(def, count, active bonuses[]) */
    public static function setStatus($rows)
    {
        $cnt = array();
        foreach ($rows as $r) if (!empty($r['set_id'])) $cnt[(int)$r['set_id']] = (isset($cnt[(int)$r['set_id']]) ? $cnt[(int)$r['set_id']] : 0) + 1;
        $out = array();
        foreach ($cnt as $sid => $n) {
            $d = self::setDef($sid); if (!$d) continue;
           $act = array(); foreach ($d['bonus'] as $need => $bs) if ($n >= $need) $act = $bs;
            $out[] = array('def' => $d, 'count' => $n, 'active' => $act);
        }
        return $out;
    }

    /** 套装行文字：【荒古套装】6/6：HP+135000000 独立防御+5000000 */
    public static function setLine($st)
    {
        $d = $st['def'];
        $labels = array();
        foreach ($st['active'] as $b) $labels[] = $b['label'];
        if (!$labels) { $first = reset($d['bonus']); $labels[] = $first ? preg_replace('/[0-9]+/', '0', $first[0]['label'], 1) : 'HP+0'; }
        return $d['name'] . $d['suffix'] . '(' . (int)$st['count'] . '/' . (int)$d['pieces'] . '): ' . implode(' ', $labels);
    }

    /* ---------------- 仓库 ---------------- */
    /** 整堆移动 bag<->warehouse；可堆叠物品与目标位置同物品合并 */
    public static function moveStack($pid, $rowId, $to)
    {
        $pid = (int)$pid; $r = self::row($pid, $rowId);
        if (!$r || !in_array($r['location'], array('bag', 'warehouse')) || $r['location'] === $to) return false;
        $m = self::conn(); $m->begin_transaction();
        $t = null;
        if ((int)$r['stackable'] && !(int)$r['enhance_lv'] && !(int)$r['gem_count'])
            $t = self::one('SELECT id FROM player_item WHERE player_id=? AND location=? AND item_id=? AND id<>? ORDER BY id LIMIT 1 FOR UPDATE', 'isii', array($pid, $to, (int)$r['item_id'], (int)$r['id']));
        if ($t) {
            self::exec('UPDATE player_item SET qty=qty+? WHERE id=?', 'si', array(BigQty::norm($r['qty']), (int)$t['id']));
            self::exec('DELETE FROM player_item WHERE id=?', 'i', array((int)$r['id']));
        } else {
            self::exec('UPDATE player_item SET location=? WHERE id=?', 'si', array($to, (int)$r['id']));
        }
        self::log($pid, $r['item_id'], $r['id'], $to, 0, BigQty::norm($r['qty']), 'move_' . $to, '');
        $m->commit();
        return true;
    }

    /* ---------------- 挂牌 / 综合超市 ---------------- */
    public static function listRow($pid, $rowId, $price)
    {
        return self::exec("UPDATE player_item SET location='listing', list_price=?, listed_at=NOW() WHERE id=? AND player_id=? AND location='bag' AND locked=0", 'sii', array((string)$price, (int)$rowId, (int)$pid)) === 1;
    }

    /** 撤消挂牌：回到背包（可堆叠的与背包同物品合并） */
    public static function unlistRow($pid, $rowId)
    {
        $pid = (int)$pid; $r = self::row($pid, $rowId);
        if (!$r || $r['location'] !== 'listing') return false;
        self::exec("UPDATE player_item SET location='warehouse', list_price=NULL, listed_at=NULL WHERE id=?", 'i', array((int)$rowId));
        // 借用 moveStack 的合并逻辑：先临时标为 warehouse 再移回 bag
        return self::moveStack($pid, $rowId, 'bag');
    }

    public static function listings($pid)
    {
        return self::rows(self::ROW_SQL . " WHERE p.player_id=? AND p.location='listing' ORDER BY p.listed_at, p.id", 'i', array((int)$pid));
    }

    /** 各道具类别在售挂牌数 */
    public static function marketCounts()
    {
        $c = array();
        foreach (self::rows("SELECT d.trade_type t, COUNT(*) n FROM player_item p JOIN item_def d ON d.id=p.item_id WHERE p.location='listing' GROUP BY d.trade_type") as $r) $c[(int)$r['t']] = (int)$r['n'];
        return $c;
    }

    public static function tradeTypes()
    {
        $o = array(); foreach (self::rows('SELECT id,name FROM trade_type ORDER BY id') as $r) $o[(int)$r['id']] = $r['name']; return $o;
    }

    /** 某类别下在售物品：item_id, name, color, 商家数 */
    public static function marketItems($tt)
    {
        $w = $tt ? ' AND d.trade_type=' . (int)$tt : '';
        return self::rows("SELECT d.id item_id, d.name, d.color, COUNT(DISTINCT p.player_id) sellers FROM player_item p JOIN item_def d ON d.id=p.item_id WHERE p.location='listing'$w GROUP BY d.id ORDER BY d.id");
    }

    public static function marketSellers($itemId)
    {
        return self::rows(self::ROW_SQL . " WHERE p.location='listing' AND p.item_id=? ORDER BY p.list_price+0, p.id", 'i', array((int)$itemId));
    }

    public static function listingRow($rowId)
    {
        return self::one(self::ROW_SQL . " WHERE p.id=? AND p.location='listing'", 'i', array((int)$rowId));
    }

    /** 购买挂牌物品的物品转移部分（银两由调用方先校验、后结算）。返回 true 或错误文本 */
    public static function buyListing($buyer, $rowId, $n)
    {
        $buyer = (int)$buyer; $n = BigQty::norm($n);
        $m = self::conn(); $m->begin_transaction();
        $r = self::one("SELECT p.*, d.stackable FROM player_item p JOIN item_def d ON d.id=p.item_id WHERE p.id=? AND p.location='listing' FOR UPDATE", 'i', array((int)$rowId));
        if (!$r) { $m->rollback(); return '该物品已被买走或撤消'; }
        if ((int)$r['player_id'] === $buyer) { $m->rollback(); return '不能购买自己挂出的物品'; }
        if (BigQty::cmp($n, '1') < 0 || BigQty::gt($n, $r['qty'])) { $m->rollback(); return '数量不足'; }
        if (BigQty::eq($n, $r['qty'])) {
            self::exec("UPDATE player_item SET player_id=?, location='bag', list_price=NULL, listed_at=NULL, locked=0 WHERE id=?", 'ii', array($buyer, (int)$r['id']));
        } else {
            self::exec('UPDATE player_item SET qty=qty-? WHERE id=?', 'si', array($n, (int)$r['id']));
        }
        self::exec('INSERT INTO market_log (seller_id,buyer_id,item_id,qty,unit_price) VALUES (?,?,?,?,?)', 'iiiss', array((int)$r['player_id'], $buyer, (int)$r['item_id'], $n, (string)$r['list_price']));
        self::log((int)$r['player_id'], $r['item_id'], $r['id'], 'listing', BigQty::sub('0', $n), BigQty::sub($r['qty'], $n), 'market_sell', 'buyer:' . $buyer);
        $m->commit();
        if (BigQty::lt($n, $r['qty'])) self::give($buyer, $r['item_id'], $n, 'market_buy', 'seller:' . $r['player_id']);
        elseif ((int)$r['stackable']) { // 整堆买下：与买家背包同物品合并
            $o = self::one("SELECT id FROM player_item WHERE player_id=? AND location='bag' AND item_id=? AND id<>? ORDER BY id LIMIT 1", 'iii', array($buyer, (int)$r['item_id'], (int)$r['id']));
            if ($o) { self::exec('UPDATE player_item SET qty=qty+? WHERE id=?', 'si', array($n, (int)$o['id'])); self::exec('DELETE FROM player_item WHERE id=?', 'i', array((int)$r['id'])); }
        }
        return true;
    }

    public static function marketLog($pid)
    {
        return self::rows('SELECT l.*, d.name FROM market_log l JOIN item_def d ON d.id=l.item_id WHERE l.seller_id=? OR l.buyer_id=? ORDER BY l.id DESC LIMIT 30', 'ii', array((int)$pid, (int)$pid));
    }

    /* ---------------- NPC 商店 / 掉落 ---------------- */
    public static function shopItems($shopId)
    {
        return self::rows('SELECT s.item_id, s.price, d.name, d.color FROM npc_shop s JOIN item_def d ON d.id=s.item_id WHERE s.shop_id=? AND d.enabled=1 ORDER BY s.sort, s.item_id', 'i', array((int)$shopId));
    }

    public static function shopItem($shopId, $itemId)
    {
        return self::one('SELECT s.item_id, s.price, d.name, d.color, d.weight FROM npc_shop s JOIN item_def d ON d.id=s.item_id WHERE s.shop_id=? AND s.item_id=?', 'ii', array((int)$shopId, (int)$itemId));
    }

    /** 掷骰掉落：返回 array(array(def, qty), ...) ，并已放入背包 */
    public static function rollDrops($pid, $npcId)
    {
        $got = array();
        foreach (self::rows('SELECT m.*, d.name FROM monster_drop m JOIN item_def d ON d.id=m.item_id WHERE m.npc_id IN (0, ?) AND d.enabled=1', 'i', array((int)$npcId)) as $d) {
            if (mt_rand(1, max(1, (int)$d['chance_den'])) <= (int)$d['chance_num']) {
                if (self::give($pid, $d['item_id'], (int)$d['qty'], 'drop', 'npc:' . (int)$npcId) !== false) $got[] = array($d['name'], (int)$d['qty']);
            }
        }
        return $got;
    }

    private static function log($pid, $item, $rowId, $loc, $delta, $after, $reason, $op)
    {
        self::exec('INSERT INTO item_log (player_id,item_id,player_item_id,location,delta,qty_after,reason,operator) VALUES (?,?,?,?,?,?,?,?)',
            'iiisssss', array((int)$pid, (int)$item, (int)$rowId, (string)$loc, BigQty::norm($delta), BigQty::norm($after), (string)$reason, (string)$op));
    }
}
