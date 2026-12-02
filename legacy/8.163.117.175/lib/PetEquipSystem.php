<?php
/**
 * 宠物穿戴玩家装备系统
 * 复用共享宠物装备表 xy_player_cwzbb（旧代码 cwzbb{玩家ID} 会被 PlayerSqlCompat 映射到该表）。
 * 其中 player_item_id 指向 player_item.id，用于把玩家实例装备临时移入宠物装备栏。
 */
class PetEquipSystem
{
    const PET_SLOT_MIN = 3;
    const PET_SLOT_MAX = 12;

    /** 玩家装备部位 -> 宠物装备栏分类 */
    public static function mapSlot($playerSlot)
    {
        $map = array(
            1 => 3, 2 => 4, 3 => 5, 4 => 6, 5 => 7, 6 => 8,
            11 => 9, 12 => 10, 13 => 11, 14 => 12,
        );
        $s = (int)$playerSlot;
        return isset($map[$s]) ? $map[$s] : 0;
    }

    public static function petSlots()
    {
        return array(
            3 => '兵器',
            4 => '身穿',
            5 => '头戴',
            6 => '脚穿',
            7 => '佩戴',
            8 => '手饰',
            9 => '徽章',
            10 => '国家荣耀石',
            11 => '阵营灵气石',
            12 => '混元灵魂石',
        );
    }

    public static function petSlotName($slot)
    {
        $names = self::petSlots();
        return isset($names[(int)$slot]) ? $names[(int)$slot] : '';
    }

    public static function db()
    {
        if (!class_exists('ItemDb')) {
            $root = __DIR__;
            while ($root && !is_file($root . '/lib/ItemDb.php')) {
                $parent = dirname($root);
                if ($parent === $root) { $root = ''; break; }
                $root = $parent;
            }
            if ($root) require_once $root . '/lib/ItemDb.php';
        }
        return ItemDb::conn();
    }

    public static function ensureSchema()
    {
        static $done = false;
        if ($done) return;
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'peteq_itemid';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $db = self::db();
        if (class_exists('PatchFlag', false) && $db && PatchFlag::has($db, $flag)) {
            $done = true;
            return;
        }
        $col = @$db->query("SHOW COLUMNS FROM `xy_player_cwzbb` LIKE 'player_item_id'");
        if (!$col || $col->num_rows === 0) {
            @$db->query("ALTER TABLE `xy_player_cwzbb` ADD COLUMN `player_item_id` BIGINT NOT NULL DEFAULT 0 COMMENT '玩家物品实例ID'");
        }
        $idx = @$db->query("SHOW INDEX FROM `xy_player_cwzbb` WHERE Key_name='idx_player_item_id'");
        if (!$idx || $idx->num_rows === 0) {
            @$db->query("ALTER TABLE `xy_player_cwzbb` ADD KEY `idx_player_item_id` (`player_item_id`)");
        }
        if (class_exists('PatchFlag', false) && $db) PatchFlag::set($db, $flag);
        $done = true;
    }

    private static function clearCache($pid, $petId)
    {
        if (!class_exists('DbIniStore')) {
            $root = __DIR__;
            while ($root && !is_file($root . '/lib/DbIniStore.php')) {
                $parent = dirname($root);
                if ($parent === $root) { $root = ''; break; }
                $root = $parent;
            }
            if ($root) require_once $root . '/lib/DbIniStore.php';
        }
        if (class_exists('DbIniStore')) {
            $base = dirname(__DIR__) . '/fqxy/ache/' . (int)$pid;
            DbIniStore::unlinkPath($base . '/cwzbb_' . $petId . '.ini');
            DbIniStore::unlinkPath($base . '/cwztt_' . $petId . '.ini');
            DbIniStore::unlinkPath($base . '/cw_' . $petId . '.ini');
        }
    }

    public static function schoolWearBlock($pid, $petId, $reqClass)
    {
        if (!class_exists('PetSystem', false)) {
            require_once __DIR__ . '/PetSystem.php';
        }
        $ini = PetSystem::loadIni($pid);
        return PetSystem::schoolWearBlock($ini, $petId, $reqClass);
    }

    public static function itemReqClass($row)
    {
        if (!class_exists('ItemDb')) self::db();
        $id = 0;
        if (is_array($row) && isset($row['item_id'])) $id = (int)$row['item_id'];
        if ($id <= 0) return '';
        $d = ItemDb::def($id);
        if (!$d || !isset($d['req_class']) || $d['req_class'] === null) return '';
        return (string)$d['req_class'];
    }

    /** 宠物可穿的玩家背包装备（师门装备需已选对应职业） */
    public static function listWearable($pid, $petSlot, $petId = '')
    {
        if (!class_exists('ItemDb')) self::db();
        $ini = null;
        if ($petId !== '' && $petId !== '0') {
            if (!class_exists('PetSystem', false)) require_once __DIR__ . '/PetSystem.php';
            $ini = PetSystem::loadIni($pid);
        }
        $out = array();
        foreach (ItemDb::bagList((int)$pid, 1) as $r) {
            if ((int)$r['category_id'] !== 1) continue;
            $sid = (int)$r['slot_id'];
            if (!(($sid >= 1 && $sid <= 6) || ($sid >= 11 && $sid <= 14))) continue;
            if (self::mapSlot((int)$r['slot_id']) !== (int)$petSlot) continue;
            if ($ini) {
                $block = PetSystem::schoolWearBlock($ini, $petId, self::itemReqClass($r));
                if ($block !== '') continue;
            }
            $out[] = $r;
        }
        return $out;
    }

    /** 当前宠物已穿装备（含旧宠物专属装备） */
    public static function equipped($pid, $petId)
    {
        self::ensureSchema();
        $db = self::db();
        $pid = (int)$pid;
        $petId = $db->real_escape_string((string)$petId);
        $sql = "SELECT c.*, p.item_id AS player_item_def, p.enhance_lv, p.holes, p.max_holes, d.name, d.slot_id, d.set_id, d.color
                FROM `xy_player_cwzbb` c
                LEFT JOIN `player_item` p ON p.id=c.player_item_id AND p.player_id=c.wjid
                LEFT JOIN `item_def` d ON d.id=p.item_id
                WHERE c.wjid={$pid} AND c.cwid='{$petId}'
                ORDER BY c.zbfl, c.id";
        $rs = $db->query($sql);
        $out = array();
        if ($rs) while ($r = $rs->fetch_assoc()) $out[] = $r;
        return $out;
    }

    /** 按宠物装备栏行 ID 取一件（含玩家实例） */
    public static function piece($pid, $petId, $rowId)
    {
        $rowId = (int)$rowId;
        if ($rowId <= 0) return null;
        foreach (self::equipped($pid, $petId) as $e) {
            if ((int)$e['id'] === $rowId) return $e;
        }
        return null;
    }

    /** 玩家实例装备穿到宠物身上；同一宠物同一槽位只允许一件 */
    public static function wear($pid, $petId, $rowId, $petSlot)
    {
        self::ensureSchema();
        if (!class_exists('ItemDb')) self::db();
        $pid = (int)$pid; $rowId = (int)$rowId; $petSlot = (int)$petSlot;
        if ($pid <= 0 || $rowId <= 0 || $petSlot < 3 || $petSlot > 12) return '参数错误';

        $row = ItemDb::row($pid, $rowId);
        if (!$row) return '装备不存在';
        if ($row['location'] !== 'bag') return '这件装备不在背包里';
        if ((int)$row['category_id'] !== 1) return '这不是装备';
        $map = self::mapSlot((int)$row['slot_id']);
        if (!$map || $map !== $petSlot) return '这件装备不能放进宠物的' . self::petSlotName($petSlot) . '栏';
        $schoolMsg = self::schoolWearBlock($pid, $petId, self::itemReqClass($row));
        if ($schoolMsg !== '') return $schoolMsg;

        $db = self::db();
        $petEsc = $db->real_escape_string((string)$petId);
        $chk = $db->query("SELECT id,player_item_id FROM `xy_player_cwzbb` WHERE wjid={$pid} AND cwid='{$petEsc}' AND zbfl={$petSlot} LIMIT 1");
        if ($chk && $chk->num_rows > 0) {
            $old = $chk->fetch_assoc();
            if ((int)$old['player_item_id'] > 0) return '该部位已有装备，请先卸下';
            return '该部位已有宠物专属装备，请先卸下';
        }
        $chk2 = $db->query("SELECT id FROM `xy_player_cwzbb` WHERE wjid={$pid} AND player_item_id={$rowId} LIMIT 1");
        if ($chk2 && $chk2->num_rows > 0) return '这件装备已经被宠物穿戴';

        $gems = ItemDb::gems($rowId);
        $q1 = $q2 = $q3 = $q4 = $q5 = 0;
        $i = 0;
        foreach ($gems as $g) {
            $i++;
            if ($i > 5) break;
            $v = (int)$g['gem_item_id'];
            if ($i === 1) $q1 = $v; elseif ($i === 2) $q2 = $v; elseif ($i === 3) $q3 = $v;
            elseif ($i === 4) $q4 = $v; else $q5 = $v;
        }

        $maxRs = $db->query("SELECT COALESCE(MAX(id),0)+1 AS nid FROM `xy_player_cwzbb` WHERE wjid={$pid}");
        $nid = 1;
        if ($maxRs && $mr = $maxRs->fetch_assoc()) $nid = (int)$mr['nid'];
        $itemId = (int)$row['item_id'];
        $cwidSql = "'" . $petEsc . "'";

        $db->begin_transaction();
        // 与玩家穿戴一致：穿上后超级打孔的临时孔失效（holes 回到最高打孔记录），已镶宝石保留
        $up = $db->query("UPDATE `player_item` SET location='equip', holes=max_holes WHERE id={$rowId} AND player_id={$pid} AND location='bag'");
        if (!$up || $db->affected_rows !== 1) { $db->rollback(); return '装备移入宠物栏失败'; }
        $ins = $db->query("INSERT INTO `xy_player_cwzbb`
            (id,zbid,zbxj,zbk1,zbxq1,zbk2,zbxq2,zbk3,zbxq3,zbk4,zbxq4,zbk5,zbxq5,zbfl,cwid,wjid,player_item_id)
            VALUES ({$nid},{$itemId},0,0,{$q1},0,{$q2},0,{$q3},0,{$q4},0,{$q5},{$petSlot},{$cwidSql},{$pid},{$rowId})");
        if (!$ins) { $db->rollback(); return '写入宠物装备栏失败：' . $db->error; }
        $db->commit();
        self::clearCache($pid, $petId);
        return true;
    }

    public static function unequip($pid, $petId, $rowId)
    {
        self::ensureSchema();
        $db = self::db();
        $pid = (int)$pid; $rowId = (int)$rowId;
        $petEsc = $db->real_escape_string((string)$petId);
        $rs = $db->query("SELECT id,zbid,player_item_id FROM `xy_player_cwzbb` WHERE wjid={$pid} AND cwid='{$petEsc}' AND id={$rowId} LIMIT 1");
        if (!$rs || $rs->num_rows === 0) return '没有找到这件宠物装备';
        $r = $rs->fetch_assoc();
        $pi = (int)$r['player_item_id'];
        $db->begin_transaction();
        if ($pi > 0) {
            $up = $db->query("UPDATE `player_item` SET location='bag' WHERE id={$pi} AND player_id={$pid}");
            if (!$up) { $db->rollback(); return '装备放回背包失败'; }
        }
        $del = $db->query("DELETE FROM `xy_player_cwzbb` WHERE wjid={$pid} AND cwid='{$petEsc}' AND id={$rowId}");
        if (!$del) { $db->rollback(); return '卸下宠物装备失败'; }
        $db->commit();
        // 直接卸下：镶嵌的宝石全部拆下放回背包（同玩家 ItemDb::unequip）；unsocket 自带事务，须在提交之后
        if ($pi > 0) self::returnGems($pid, $pi);
        self::clearCache($pid, $petId);
        return true;
    }

    /** 把一件装备上镶的宝石逐颗拆回背包（ItemDb::unsocket，孔数不变），返回拆下的宝石名列表 */
    private static function returnGems($pid, $itemRowId)
    {
        if (!class_exists('ItemDb')) self::db();
        $names = array();
        foreach (ItemDb::gems((int)$itemRowId) as $g) {
            if (ItemDb::unsocket((int)$pid, (int)$g['id'])) $names[] = $g['name'];
        }
        return $names;
    }

    /** 清掉宠物属性缓存（装备/宝石变化后重新计算） */
    public static function refreshCache($pid, $petId)
    {
        self::clearCache($pid, $petId);
    }

    /**
     * 宝石变化后同步：把 player_item_gem 镜像回 xy_player_cwzbb.zbxq1..5，并清宠物属性缓存。
     * 由 ItemDb::socket / unsocket 调用；装备没被宠物穿着时什么也不做。
     */
    public static function syncGems($rowId)
    {
        $rowId = (int)$rowId;
        if ($rowId <= 0) return false;
        $db = self::db();
        $rs = @$db->query("SELECT id,wjid,cwid FROM `xy_player_cwzbb` WHERE player_item_id={$rowId} LIMIT 1");
        if (!$rs || $rs->num_rows === 0) return false;
        $r = $rs->fetch_assoc();
        $q = array(0, 0, 0, 0, 0);
        $i = 0;
        foreach (ItemDb::gems($rowId) as $g) {
            if ($i >= 5) break;
            $q[$i] = (int)$g['gem_item_id'];
            $i++;
        }
        @$db->query("UPDATE `xy_player_cwzbb` SET zbxq1={$q[0]},zbxq2={$q[1]},zbxq3={$q[2]},zbxq4={$q[3]},zbxq5={$q[4]} WHERE id=" . (int)$r['id'] . " AND wjid=" . (int)$r['wjid']);
        self::clearCache((int)$r['wjid'], (string)$r['cwid']);
        return true;
    }

    /**
     * 宠物身上装备的属性合计（与玩家 ItemDb::equipTotals 同口径）：
     * 装备基础属性、强化(+N)、镶嵌宝石、套装加成（只数这只宠物穿的件数）。
     * 返回 array('totals' => key=>值（key 同 ItemDb::$ATTRS）, 'rowIds' => 宠物装备栏行ID=>1)
     * 旧版宠物专属装备（player_item_id=0）不在此处，仍走旧算法。
     */
    public static function totals($pid, $petId)
    {
        if (!class_exists('ItemDb')) self::db();
        $t = array_fill_keys(array_keys(ItemDb::$ATTRS), 0);
        $rows = array();
        $ids = array();
        foreach (self::equipped($pid, $petId) as $e) {
            $pi = isset($e['player_item_id']) ? (int)$e['player_item_id'] : 0;
            if ($pi <= 0) continue;
            $r = ItemDb::row((int)$pid, $pi);
            if (!$r) continue;
            $ids[(int)$e['id']] = 1;
            foreach (ItemDb::rowAttrs($r) as $k => $v) {
                if (!isset($t[$k])) $t[$k] = 0;
                $t[$k] += $v[1] + $v[2];
            }
            $rows[] = $r;
        }
        if ($rows) {
            foreach (ItemDb::setStatus($rows) as $st) {
                foreach ($st['active'] as $b) {
                    if (isset($t[$b['stat']])) $t[$b['stat']] += (int)$b['value'];
                }
            }
        }
        return array('totals' => $t, 'rowIds' => $ids);
    }

    /** 校验宠物装备栏行属于该玩家/宠物，并返回 array(宠物装备行, 玩家物品行)；失败返回错误文字 */
    private static function pieceRow($pid, $petId, $cwRowId)
    {
        $e = self::piece($pid, $petId, $cwRowId);
        if (!$e) return '没有找到这件宠物装备';
        $pi = (int)$e['player_item_id'];
        if ($pi <= 0) return '这件是旧版宠物专属装备，不能镶嵌宝石';
        $r = ItemDb::row((int)$pid, $pi);
        if (!$r || (int)$r['category_id'] !== 1) return '装备不存在';
        return array($e, $r);
    }

    /** 宠物装备镶嵌：返回实际镶入颗数(int)或错误文字 */
    public static function socketGem($pid, $petId, $cwRowId, $gemRowId, $n)
    {
        $pr = self::pieceRow($pid, $petId, $cwRowId);
        if (!is_array($pr)) return $pr;
        $res = ItemDb::socketMany((int)$pid, (int)$pr[1]['id'], (int)$gemRowId, max(1, (int)$n));
        self::syncGems((int)$pr[1]['id']);
        return $res;
    }

    /** 宠物装备自动镶嵌：返回镶入的宝石名列表 */
    public static function autoSocketGems($pid, $petId, $cwRowId)
    {
        $pr = self::pieceRow($pid, $petId, $cwRowId);
        if (!is_array($pr)) return array();
        $names = ItemDb::autoSocket((int)$pid, (int)$pr[1]['id']);
        self::syncGems((int)$pr[1]['id']);
        return $names;
    }

    /** 宠物装备卸宝石（宝石回背包）：返回 true 或错误文字 */
    public static function unsocketGem($pid, $petId, $cwRowId, $gemRecId)
    {
        $pr = self::pieceRow($pid, $petId, $cwRowId);
        if (!is_array($pr)) return $pr;
        $found = false;
        foreach (ItemDb::gems((int)$pr[1]['id']) as $g) {
            if ((int)$g['id'] === (int)$gemRecId) { $found = true; break; }
        }
        if (!$found) return '这颗宝石不在这件装备上';
        if (!ItemDb::unsocket((int)$pid, (int)$gemRecId)) return '卸下失败，请稍后再试';
        self::syncGems((int)$pr[1]['id']);
        return true;
    }

    /** 放生宠物时，把玩家实例装备全部退回背包 */
    public static function restoreAll($pid, $petId)
    {
        self::ensureSchema();
        $db = self::db();
        $pid = (int)$pid;
        $petEsc = $db->real_escape_string((string)$petId);
        $rs = $db->query("SELECT player_item_id FROM `xy_player_cwzbb` WHERE wjid={$pid} AND cwid='{$petEsc}' AND player_item_id>0");
        $backIds = array();
        if ($rs) while ($r = $rs->fetch_assoc()) {
            $db->query("UPDATE `player_item` SET location='bag' WHERE id=" . (int)$r['player_item_id'] . " AND player_id={$pid}");
            $backIds[] = (int)$r['player_item_id'];
        }
        // 放生退回背包的装备，宝石同样拆下放回背包
        foreach ($backIds as $bid) self::returnGems($pid, $bid);
        self::clearCache($pid, $petId);
    }
}
?>
