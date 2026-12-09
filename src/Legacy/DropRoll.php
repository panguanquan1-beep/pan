<?php
/**
 * 怪物掉落结算（替代 ItemDb::rollDrops 的调用，ItemDb.php 本身不改）
 * - 每件物品独立按 chance_num/chance_den 判定是否掉落（与原逻辑相同）
 * - 数量：monster_drop 有 qty_max 且 > qty 时，在 qty~qty_max 之间随机；
 *   qty_max 为空/没有该列时仍按 qty 固定（不替任何怪编造范围）
 * - npc_id=0 的行对所有怪生效（原表约定）
 */
class DropRoll
{
    private static $hasMax = null;

    private static function hasQtyMax($db)
    {
        if (self::$hasMax === null) {
            $r = $db->query("SHOW COLUMNS FROM monster_drop LIKE 'qty_max'");
            self::$hasMax = ($r && $r->num_rows > 0);
            if ($r) $r->free();
        }
        return self::$hasMax;
    }

    public static function roll($pid, $npcId)
    {
        $pid = (int)$pid;
        $npcId = (int)$npcId;
        $got = array();
        $db = ItemDb::conn();
        if (!$db) return $got;
        if (class_exists('StreetMaterialDrop', false) || class_exists('StreetMaterialDrop')) {
            StreetMaterialDrop::ensure();
        }
        self::ensureMarshalToken($db);
        $maxCol = self::hasQtyMax($db) ? ', m.qty_max' : ', NULL AS qty_max';
        $sql = 'SELECT m.item_id, m.qty, m.chance_num, m.chance_den' . $maxCol . ', d.name'
             . ' FROM monster_drop m JOIN item_def d ON d.id=m.item_id'
             . ' WHERE m.npc_id IN (0, ' . $npcId . ') AND d.enabled=1';
        $res = $db->query($sql);
        if (!$res) { error_log('DropRoll: ' . $db->error); return $got; }
        $rows = array();
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $res->free();
        foreach ($rows as $d) {
            $den = max(1, (int)$d['chance_den']);
            if (mt_rand(1, $den) > (int)$d['chance_num']) continue;
            $qty = max(1, (int)$d['qty']);
            if ($d['qty_max'] !== null && (int)$d['qty_max'] > $qty) {
                $qty = mt_rand($qty, (int)$d['qty_max']);
            }
            if (\Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$d['item_id'], $qty, 'drop', 'npc:' . $npcId) !== false) {
                $got[] = array($d['name'], $qty);
            }
        }
        return $got;
    }

    /** 【兵马大元帅】击杀有 10% 概率掉落〖玄铁令〗。没有这条掉落时补上。 */
    private static function ensureMarshalToken($db)
    {
        static $done = false;
        if ($done) return;
        $done = true;
        $itemId = 11104;
        $npcId = 31131;
        $tbl = @$db->query("SHOW TABLES LIKE 'monster_drop'");
        if (!$tbl || $tbl->num_rows < 1) return;
        if ($tbl) $tbl->free();

        $hasItem = false;
        $see = @$db->prepare('SELECT id FROM item_def WHERE id=? LIMIT 1');
        if ($see) {
            $see->bind_param('i', $itemId);
            if ($see->execute()) {
                $res = $see->get_result();
                $hasItem = $res && $res->fetch_row();
            }
            $see->close();
        }
        if (!$hasItem) {
            $cols = array();
            $cr = @$db->query('SHOW COLUMNS FROM item_def');
            if ($cr) {
                while ($c = $cr->fetch_assoc()) $cols[$c['Field']] = true;
                $cr->free();
            }
            $fields = array(
                'id' => $itemId,
                'name' => '〖玄铁令〗',
                'description' => '建立国家所需的令牌。兵马俑坑(4,4)【兵马大元帅】有几率掉落。',
                'stackable' => 1,
                'max_stack' => 99999999,
                'enabled' => 1,
                'weight' => 1,
                'can_drop' => 1,
                'can_sell' => 0,
                'usable' => 0,
                'bind' => 0,
                'category_id' => 1,
                'type_text' => '道具',
            );
            $names = array();
            $marks = array();
            $types = '';
            $params = array();
            foreach ($fields as $col => $val) {
                if (empty($cols[$col])) continue;
                $names[] = '`' . $col . '`';
                $marks[] = '?';
                $types .= is_int($val) ? 'i' : 's';
                $params[] = $val;
            }
            if ($names && !empty($cols['id']) && !empty($cols['name'])) {
                $sql = 'INSERT INTO item_def (' . implode(',', $names) . ') VALUES (' . implode(',', $marks) . ')';
                $ins = @$db->prepare($sql);
                if ($ins) {
                    $bind = array($types);
                    foreach ($params as $k => $v) $bind[] = &$params[$k];
                    call_user_func_array(array($ins, 'bind_param'), $bind);
                    $ins->execute();
                    $ins->close();
                }
            }
        }

        $have = false;
        $st = @$db->prepare('SELECT 1 FROM monster_drop WHERE npc_id=? AND item_id=? LIMIT 1');
        if (!$st) return;
        $st->bind_param('ii', $npcId, $itemId);
        if ($st->execute()) {
            $res = $st->get_result();
            $have = $res && $res->fetch_row();
        }
        $st->close();
        if ($have) return;
        $wr = @$db->prepare('INSERT INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den) VALUES (?, ?, 1, 10, 100)');
        if (!$wr) return;
        $wr->bind_param('ii', $npcId, $itemId);
        $wr->execute();
        $wr->close();
    }
}
