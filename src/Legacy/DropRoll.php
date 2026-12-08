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
}
