<?php
/**
 * 79 转职师傅按参考服放到玩家走进去的那间房。
 * 方寸讲经堂、普陀潮音洞的地图文件里没有人；龙宫白玉玉阶右侧应进龙宫正厅。
 * gx 不导 SQL，所以走路时写入。PHP 5.6。
 */
class_exists('ItemDb');

class SectMasterFix
{
    public static function ensure()
    {
        static $placed = false;
        $db = ItemDb::conn();
        if (!$db) return;
        if (!$placed) {
            $placed = true;
            self::doorDragon($db);
            self::place($db, 10, 3, '%云阳%', array('%转生%'), '小天师云阳真人（声望+39转职+79转职）', 30380, '方寸山总管，壮年时降魔除妖无数。', 4, '云阳真人');
            self::place($db, 13, 3, '%观音菩萨%', array('%转生%', '%化身%'), '观音菩萨（声望+39转职+79转职）', 30381, '持之以恒，你的佛法才能达到大乘。', 5, '观音菩萨');
            self::place($db, 301, 16, '%嫦娥%', array('%转生%', '%姐姐%', '%活动%'), '月宫主人嫦娥', 30382, '多情的嫦娥就住在这长思馆。', 3, '嫦娥');
            self::place($db, 324, 0, '%鲸无敌%', array('%转生%'), '鲸无敌(师门书符+兑换声望+师门技能+79转职)', 30383, '龙宫的将军鲸无敌。', 2, '鲸无敌');
            self::place($db, 1, 140, '%秦琼%', array('%转生%'), '秦琼(声望兑换+师门技能+79转职)', 30384, '唐王驾下大将秦琼。', 1, '秦琼');
            self::placeExisting($db, 10, 0, '%晨月%');
            if (class_exists('MapStore', false) && method_exists('MapStore', 'forgetZone')) {
                foreach (array(1, 2, 10, 13, 301, 324) as $z) MapStore::forgetZone($z);
            }
        }
        self::bind($db);
    }

    private static function locExists($db, $dtx, $dty)
    {
        $st = @$db->prepare('SELECT 1 FROM map_loc WHERE dtx=? AND dty=? LIMIT 1');
        if (!$st) return false;
        $st->bind_param('ii', $dtx, $dty);
        $st->execute();
        $res = $st->get_result();
        $ok = $res && $res->fetch_row();
        $st->close();
        return (bool)$ok;
    }

    private static function findOnTile($db, $dtx, $dty, $like, $excludes)
    {
        $sql = 'SELECT n.id, n.legacy_id, n.name FROM npc_def n JOIN map_npc m ON m.npc_id=n.id AND m.dtx=? AND m.dty=? WHERE n.name LIKE ?';
        $types = 'iis';
        $params = array((int)$dtx, (int)$dty, $like);
        foreach ($excludes as $ex) {
            $sql .= ' AND n.name NOT LIKE ?';
            $types .= 's';
            $params[] = $ex;
        }
        $sql .= ' ORDER BY n.id ASC LIMIT 1';
        return self::one($db, $sql, $types, $params);
    }

    private static function findAny($db, $like, $excludes)
    {
        $sql = 'SELECT id, legacy_id, name FROM npc_def WHERE name LIKE ?';
        $types = 's';
        $params = array($like);
        foreach ($excludes as $ex) {
            $sql .= ' AND name NOT LIKE ?';
            $types .= 's';
            $params[] = $ex;
        }
        $sql .= ' ORDER BY (page=7) DESC, id ASC LIMIT 1';
        return self::one($db, $sql, $types, $params);
    }

    private static function one($db, $sql, $types, $params)
    {
        $st = @$db->prepare($sql);
        if (!$st) return null;
        $bind = array($types);
        foreach ($params as $i => $v) $bind[] = &$params[$i];
        call_user_func_array(array($st, 'bind_param'), $bind);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    private static function place($db, $dtx, $dty, $like, $excludes, $display, $legacyPrefer, $descr, $mp, $masterName)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!self::locExists($db, $dtx, $dty)) return;
        $row = self::findOnTile($db, $dtx, $dty, $like, $excludes);
        $created = false;
        if (!$row) {
            $row = self::findAny($db, $like, $excludes);
        }
        if (!$row) {
            $legacy = self::freeLegacy($db, (int)$legacyPrefer);
            $st = @$db->prepare('INSERT INTO npc_def (legacy_id, name, page, color) VALUES (?,?,7,\'blue\')');
            if (!$st) return;
            $st->bind_param('is', $legacy, $display);
            if (!$st->execute()) { $st->close(); return; }
            $id = (int)$st->insert_id;
            $st->close();
            $row = array('id' => $id, 'legacy_id' => $legacy, 'name' => $display);
            $created = true;
        }
        $npcId = (int)$row['id'];
        $legacy = (int)$row['legacy_id'];
        if ($created && $legacy > 0) {
            $st = @$db->prepare('INSERT INTO npc_info (id, name, descr, can_attack) SELECT ?,?,?,? FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM npc_info WHERE id=?)');
            if ($st) {
                $nm = $row['name'];
                $atk = 0;
                $st->bind_param('issii', $legacy, $nm, $descr, $atk, $legacy);
                $st->execute();
                $st->close();
            }
        }
        $seq = -3;
        $pos = 'below_img';
        $st = @$db->prepare('INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) SELECT ?,?,?,?,? FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=? AND dty=? AND npc_id=?)');
        if ($st) {
            $st->bind_param('iiiisiii', $dtx, $dty, $seq, $npcId, $pos, $dtx, $dty, $npcId);
            $st->execute();
            $st->close();
        }
        $GLOBALS['__sectMaster'][$mp . ':' . $masterName] = array($npcId, $dtx, $dty);
    }

    private static function placeExisting($db, $dtx, $dty, $like)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!self::locExists($db, $dtx, $dty)) return;
        if (self::findOnTile($db, $dtx, $dty, $like, array())) return;
        $row = self::findAny($db, $like, array());
        if (!$row) return;
        $npcId = (int)$row['id'];
        $seq = -4;
        $pos = 'below_img';
        $st = @$db->prepare('INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) SELECT ?,?,?,?,? FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=? AND dty=? AND npc_id=?)');
        if (!$st) return;
        $st->bind_param('iiiisiii', $dtx, $dty, $seq, $npcId, $pos, $dtx, $dty, $npcId);
        $st->execute();
        $st->close();
    }

    private static function freeLegacy($db, $prefer)
    {
        $n = (int)$prefer;
        if ($n < 1) $n = 30380;
        for ($i = 0; $i < 20; $i++) {
            $try = $n + $i;
            $st = @$db->prepare('SELECT id FROM npc_def WHERE legacy_id=? LIMIT 1');
            if (!$st) return $try;
            $st->bind_param('i', $try);
            $st->execute();
            $res = $st->get_result();
            $hit = $res && $res->fetch_row();
            $st->close();
            if (!$hit) return $try;
        }
        return $n + 20;
    }

    private static function bind($db)
    {
        if (empty($GLOBALS['__sectMaster']) || !is_array($GLOBALS['__sectMaster'])) return;
        $st = @$db->prepare('UPDATE zhuanzhi_def SET master_npc=?, master_dtx=?, master_dty=? WHERE mp=? AND master_name=?');
        if (!$st) return;
        foreach ($GLOBALS['__sectMaster'] as $key => $at) {
            $parts = explode(':', $key, 2);
            $mp = (int)$parts[0];
            $name = $parts[1];
            $id = (int)$at[0];
            $dtx = (int)$at[1];
            $dty = (int)$at[2];
            $st->bind_param('iiiis', $id, $dtx, $dty, $mp, $name);
            $st->execute();
        }
        $st->close();
    }

    /** 白玉玉阶右侧进龙宫正厅（鲸无敌），不要再进没有人的龙宫前厅。 */
    private static function doorDragon($db)
    {
        if (!self::locExists($db, 324, 0)) return;
        $st = @$db->prepare("SELECT e.dty FROM map_exit e JOIN map_loc l ON l.dtx=e.dtx AND l.dty=e.dty WHERE e.dtx=2 AND e.dir='right' AND l.name LIKE '白玉玉阶%' LIMIT 1");
        if (!$st) return;
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$row) return;
        $fromDty = (int)$row['dty'];
        $toDtx = 324;
        $toDty = 0;
        $name = '龙宫正厅';
        $fromDtx = 2;
        $dir = 'right';
        $upd = @$db->prepare('UPDATE map_exit SET name=?, to_dtx=?, to_dty=? WHERE dtx=? AND dty=? AND dir=?');
        if ($upd) {
            $upd->bind_param('siiiis', $name, $toDtx, $toDty, $fromDtx, $fromDty, $dir);
            $upd->execute();
            $upd->close();
        }
        $backName = '白玉玉阶';
        $backDir = 'left';
        $backDty = 0;
        $upd = @$db->prepare('UPDATE map_exit SET name=?, to_dtx=?, to_dty=? WHERE dtx=? AND dty=? AND dir=?');
        if ($upd) {
            $upd->bind_param('siiiis', $backName, $fromDtx, $fromDty, $toDtx, $backDty, $backDir);
            $upd->execute();
            $upd->close();
        }
    }
}
