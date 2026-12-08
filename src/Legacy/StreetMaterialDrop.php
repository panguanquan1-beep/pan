<?php
/**
 * 花母鸡掉软皮鸡蛋、黑狗掉黑狗血。概率 30/100，每次固定 1 个。
 * gx 不导 SQL，所以在结算前把 monster_drop 补上。
 */
class StreetMaterialDrop
{
    public static function ensure()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $flag = 'street_hen_dog_drop';
        if (!class_exists('PatchFlag', false)) {
            class_exists('PatchFlag');
        }
        class_exists('ItemDb');
        $db = ItemDb::conn();
        if (!$db) {
            return;
        }
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) {
            $done = true;
            return;
        }
        $col = @$db->query("SHOW TABLES LIKE 'monster_drop'");
        $has = $col && $col->num_rows > 0;
        if ($col) {
            $col->free();
        }
        if (!$has) {
            return;
        }
        $maxCol = @$db->query("SHOW COLUMNS FROM monster_drop LIKE 'qty_max'");
        $hasMax = $maxCol && $maxCol->num_rows > 0;
        if ($maxCol) {
            $maxCol->free();
        }
        $pairs = array(
            array('花母鸡', 107, '软皮鸡蛋'),
            array('黑狗', 105, '黑狗血'),
        );
        foreach ($pairs as $pair) {
            $item = self::itemId($db, $pair[2]);
            if ($item <= 0) {
                return;
            }
            foreach (self::monsterIds($db, $pair[0], $pair[1]) as $npcId) {
                if (!self::upsert($db, $npcId, $item, $hasMax)) {
                    return;
                }
            }
        }
        if (class_exists('PatchFlag', false)) {
            PatchFlag::set($db, $flag);
        }
        $done = true;
    }

    private static function itemId($db, $name)
    {
        if (!class_exists('FuliActive', false)) {
            class_exists('FuliActive');
        }
        if (class_exists('FuliActive', false)) {
            $id = (int)FuliActive::itemIdByName($name);
            if ($id > 0) {
                return $id;
            }
        }
        if (!class_exists('TiangongItems', false)) {
            class_exists('TiangongItems');
        }
        if (!class_exists('TiangongItems', false)) {
            return 0;
        }
        return (int)TiangongItems::ensureName($db, $name);
    }

    /** @return list<int> */
    private static function monsterIds($db, $name, $fallback)
    {
        $ids = array((int)$fallback => true);
        foreach (array(
            "SELECT legacy_id FROM npc_def WHERE name=? AND legacy_id>0",
            "SELECT id FROM monster_def WHERE name=? AND id>0",
        ) as $sql) {
            $st = @$db->prepare($sql);
            if (!$st) {
                continue;
            }
            $st->bind_param('s', $name);
            if ($st->execute()) {
                $res = $st->get_result();
                while ($res && ($row = $res->fetch_row())) {
                    $id = (int)$row[0];
                    if ($id > 0) {
                        $ids[$id] = true;
                    }
                }
            }
            $st->close();
        }
        return array_keys($ids);
    }

    private static function upsert($db, $npcId, $itemId, $hasMax)
    {
        $npcId = (int)$npcId;
        $itemId = (int)$itemId;
        $st = $db->prepare('SELECT 1 FROM monster_drop WHERE npc_id=? AND item_id=? LIMIT 1');
        if (!$st) {
            return false;
        }
        $st->bind_param('ii', $npcId, $itemId);
        $st->execute();
        $res = $st->get_result();
        $have = $res && $res->fetch_row();
        $st->close();
        if ($have) {
            $sql = $hasMax
                ? 'UPDATE monster_drop SET qty=1, qty_max=NULL, chance_num=30, chance_den=100 WHERE npc_id=? AND item_id=?'
                : 'UPDATE monster_drop SET qty=1, chance_num=30, chance_den=100 WHERE npc_id=? AND item_id=?';
        } else {
            $sql = 'INSERT INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den) VALUES (?, ?, 1, 30, 100)';
        }
        $wr = $db->prepare($sql);
        if (!$wr) {
            return false;
        }
        $wr->bind_param('ii', $npcId, $itemId);
        $ok = $wr->execute();
        $wr->close();
        return (bool)$ok;
    }
}
