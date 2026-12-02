<?php
/**
 * 婚姻系统数据库公共层
 *
 * 规则：
 *  - player_char.spouse_id / spouse_name 为权威配偶字段；
 *  - all_zt.peiou / peiouid 同步写入，兼容旧页面；
 *  - 求婚申请写入 marriage_proposal，双方均无配偶且异性才可申请；
 *  - 结婚/离婚后清理 zt 状态缓存，保证旧页面读取到最新状态；
 *  - 离婚时通过 ItemDb::unequip(9/10) 收回婚饰，并把镶嵌宝石逐颗拆回背包。
 */
require_once __DIR__ . '/ItemDb.php';

class Marriage
{
    const PRINCESS_ID = 1333;
    const PRINCESS_NAME = '女儿国公主';

    private static $ready = false;

    private static function one($sql, $types = '', $params = array())
    {
        $st = self::stmt($sql, $types, $params);
        if (!$st) return null;
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    private static function rows($sql, $types = '', $params = array())
    {
        $st = self::stmt($sql, $types, $params);
        if (!$st) return array();
        $res = $st->get_result();
        $out = array();
        while ($res && ($r = $res->fetch_assoc())) $out[] = $r;
        $st->close();
        return $out;
    }

    private static function exec($sql, $types = '', $params = array())
    {
        $st = self::stmt($sql, $types, $params);
        if (!$st) return false;
        $n = $st->affected_rows;
        $st->close();
        return $n;
    }

    private static function stmt($sql, $types, $params)
    {
        $db = ItemDb::conn();
        $st = $db->prepare($sql);
        if (!$st) { error_log('Marriage prepare: ' . $db->error . ' SQL=' . $sql); return false; }
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { error_log('Marriage execute: ' . $st->error . ' SQL=' . $sql); $st->close(); return false; }
        return $st;
    }

    private static function ok($msg, $extra = array())
    {
        return array_merge(array('ok' => true, 'msg' => $msg), $extra);
    }

    private static function err($msg)
    {
        return array('ok' => false, 'msg' => $msg);
    }

    public static function ensure()
    {
        if (self::$ready) return;
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'schema_marriage';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            self::$ready = true;
            return;
        }
        $db = ItemDb::conn();
        if (class_exists('PatchFlag', false) && $db && PatchFlag::has($db, $flag)) {
            self::$ready = true;
            return;
        }
        $sql = "CREATE TABLE IF NOT EXISTS marriage_proposal (
            id INT(11) NOT NULL AUTO_INCREMENT,
            from_id INT(11) NOT NULL,
            to_id INT(11) NOT NULL,
            message VARCHAR(255) NOT NULL DEFAULT '',
            status TINYINT(4) NOT NULL DEFAULT 0 COMMENT '0待处理 1已接受 2已拒绝 3已取消',
            created_at DATETIME NOT NULL,
            handled_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_to_status (to_id,status),
            KEY idx_from_status (from_id,status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if ($db) $db->query($sql);
        if (class_exists('PatchFlag', false) && $db) PatchFlag::set($db, $flag);
        self::$ready = true;
    }

    public static function player($pid)
    {
        return self::one('SELECT player_id,name,sex,spouse_id,spouse_name FROM player_char WHERE player_id=? LIMIT 1', 'i', array((int)$pid));
    }

    private static function playerLocked($pid)
    {
        return self::one('SELECT player_id,name,sex,spouse_id,spouse_name FROM player_char WHERE player_id=? LIMIT 1 FOR UPDATE', 'i', array((int)$pid));
    }

    public static function name($pid)
    {
        $p = self::player($pid);
        return $p ? $p['name'] : '';
    }

    public static function isSingle($pid)
    {
        $p = self::player($pid);
        return $p && (int)$p['spouse_id'] === 0;
    }

    /** 我方收到的待处理求婚 */
    public static function pendingFor($pid)
    {
        self::ensure();
        return self::rows("SELECT p.id,p.from_id,p.to_id,p.message,p.created_at,c.name AS from_name
            FROM marriage_proposal p LEFT JOIN player_char c ON c.player_id=p.from_id
            WHERE p.to_id=? AND p.status=0 ORDER BY p.id DESC", 'i', array((int)$pid));
    }

    /** 我方发出的待处理求婚 */
    public static function pendingOut($pid)
    {
        self::ensure();
        return self::rows("SELECT p.id,p.from_id,p.to_id,p.message,p.created_at,c.name AS to_name
            FROM marriage_proposal p LEFT JOIN player_char c ON c.player_id=p.to_id
            WHERE p.from_id=? AND p.status=0 ORDER BY p.id DESC", 'i', array((int)$pid));
    }

    /** 发起求婚。返回 ok/msg，id 为申请编号。 */
    public static function propose($from, $to, $message)
    {
        self::ensure();
        $from = (int)$from; $to = (int)$to;
        if ($from <= 10000000 || $to <= 10000000) return self::err('玩家ID不正确。');
        if ($from === $to) return self::err('不能向自己求婚。');
        $a = self::player($from);
        $b = self::player($to);
        if (!$a) return self::err('你的角色不存在。');
        if (!$b) return self::err('没有找到这个玩家，请核对对方ID。');
        if ((int)$a['spouse_id'] > 0) return self::err('你已经有配偶了，不能再次求婚。');
        if ((int)$b['spouse_id'] > 0) return self::err('对方已经有配偶了。');
        $sa = (int)$a['sex']; $sb = (int)$b['sex'];
        if ($sa === 0 || $sb === 0) return self::err('角色性别数据异常，暂时不能求婚。');
        if ($sa === $sb) return self::err('只能向异性玩家求婚。');

        $pending = self::one("SELECT id FROM marriage_proposal
            WHERE status=0 AND ((from_id=? AND to_id=?) OR (from_id=? AND to_id=?)) LIMIT 1",
            'iiii', array($from, $to, $to, $from));
        if ($pending) return self::err('你们之间已有待处理的求婚申请，请先处理。');

        $now = date('Y-m-d H:i:s');
        $id = self::exec("INSERT INTO marriage_proposal (from_id,to_id,message,status,created_at)
            VALUES (?,?,?,0,?)", 'iiss', array($from, $to, (string)$message, $now));
        if ($id === false) return self::err('求婚申请保存失败，请稍后再试。');
        // mysqli affected_rows 在 INSERT 时为 1，不是自增 id；下面取回刚插入的申请号。
        $row = self::one("SELECT id FROM marriage_proposal WHERE from_id=? AND to_id=? AND status=0 ORDER BY id DESC LIMIT 1", 'ii', array($from, $to));
        $newId = $row ? (int)$row['id'] : 0;
        return self::ok('求婚申请已发送，等待对方同意。', array('id' => $newId));
    }

    private static function resolveProposal($pid, $idOrSender)
    {
        $v = (int)$idOrSender;
        if ($v <= 0) return 0;
        if ($v > 10000000) {
            $r = self::one('SELECT id FROM marriage_proposal WHERE to_id=? AND from_id=? AND status=0 ORDER BY id DESC LIMIT 1', 'ii', array((int)$pid, $v));
            return $r ? (int)$r['id'] : 0;
        }
        $r = self::one('SELECT id FROM marriage_proposal WHERE id=? AND to_id=? LIMIT 1', 'ii', array($v, (int)$pid));
        return $r ? (int)$r['id'] : 0;
    }

    /** 接受求婚。$idOrSender 可以是申请号，也可以是旧邀请里的对方玩家ID。 */
    public static function accept($pid, $idOrSender)
    {
        self::ensure();
        $pid = (int)$pid;
        $id = self::resolveProposal($pid, $idOrSender);
        if (!$id) return self::err('求婚邀请不存在或已失效。');

        $db = ItemDb::conn();
        if (!$db->begin_transaction()) return self::err('系统繁忙，请稍后再试。');
        $p = self::one('SELECT * FROM marriage_proposal WHERE id=? FOR UPDATE', 'i', array($id));
        if (!$p || (int)$p['status'] !== 0 || (int)$p['to_id'] !== $pid) {
            $db->rollback();
            return self::err('求婚邀请已失效。');
        }
        $a = self::playerLocked((int)$p['from_id']);
        $b = self::playerLocked($pid);
        if (!$a || !$b) { $db->rollback(); return self::err('角色不存在。'); }
        if ((int)$a['spouse_id'] > 0 || (int)$b['spouse_id'] > 0) { $db->rollback(); return self::err('你们中已有人结婚，无法接受求婚。'); }
        if ((int)$a['sex'] === 0 || (int)$b['sex'] === 0 || (int)$a['sex'] === (int)$b['sex']) {
            $db->rollback();
            return self::err('只能与异性玩家结为伴侣。');
        }

        $now = date('Y-m-d H:i:s');
        $fromId = (int)$a['player_id'];
        $u1 = self::exec('UPDATE player_char SET spouse_id=?,spouse_name=? WHERE player_id=?', 'isi', array($fromId, (string)$a['name'], $pid));
        $u2 = self::exec('UPDATE all_zt SET peiou=?,peiouid=? WHERE wjid=?', 'sii', array((string)$a['name'], $fromId, $pid));
        $u3 = self::exec('UPDATE player_char SET spouse_id=?,spouse_name=? WHERE player_id=?', 'isi', array($pid, (string)$b['name'], $fromId));
        $u4 = self::exec('UPDATE all_zt SET peiou=?,peiouid=? WHERE wjid=?', 'sii', array((string)$b['name'], $pid, $fromId));
        $u5 = self::exec('UPDATE marriage_proposal SET status=1,handled_at=? WHERE id=?', 'si', array($now, $id));
        if ($u1 === false || $u2 === false || $u3 === false || $u4 === false || $u5 === false) {
            $db->rollback();
            return self::err('结婚保存失败，请稍后再试。');
        }
        // 双方所有其它待处理申请一并取消，避免婚后旧邀请继续出现。
        self::exec("UPDATE marriage_proposal SET status=3,handled_at=? WHERE status=0 AND id<>? AND (from_id=? OR to_id=? OR from_id=? OR to_id=?)", 'siiiii', array($now, $id, $fromId, $fromId, $pid, $pid));
        if (!$db->commit()) { $db->rollback(); return self::err('结婚保存失败，请稍后再试。'); }

        self::clearState($pid);
        self::clearState((int)$a['player_id']);
        return self::ok('你接受了' . $a['name'] . '的求婚，你们已成为伴侣。');
    }

    public static function reject($pid, $idOrSender)
    {
        self::ensure();
        $pid = (int)$pid;
        $id = self::resolveProposal($pid, $idOrSender);
        if (!$id) return self::err('求婚邀请不存在或已失效。');
        $p = self::one('SELECT * FROM marriage_proposal WHERE id=? AND to_id=? LIMIT 1', 'ii', array($id, $pid));
        if (!$p || (int)$p['status'] !== 0) return self::err('求婚邀请已失效。');
        $now = date('Y-m-d H:i:s');
        self::exec('UPDATE marriage_proposal SET status=2,handled_at=? WHERE id=?', 'si', array($now, $id));
        return self::ok('你已拒绝这次求婚。');
    }

    private static function setSingle($pid)
    {
        $u1 = self::exec('UPDATE player_char SET spouse_id=0,spouse_name=\'\' WHERE player_id=?', 'i', array((int)$pid));
        $u2 = self::exec('UPDATE all_zt SET peiou=\'\',peiouid=0 WHERE wjid=?', 'i', array((int)$pid));
        return ($u1 !== false && $u2 !== false);
    }

    private static function clearState($pid)
    {
        self::exec("DELETE FROM player_state_kv WHERE player_id=? AND domain='zt'", 'i', array((int)$pid));
    }

    /** 收回婚戒/婚链，并把镶嵌宝石逐颗拆回背包。 */
    private static function returnWeddingGear($pid)
    {
        $n = 0;
        foreach (array(9, 10) as $slot) {
            if (ItemDb::unequip((int)$pid, $slot)) $n++;
        }
        return $n;
    }

    /** 单方面解除婚约；双方恢复单身，双方婚饰、宝石回背包。 */
    public static function divorce($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) return self::err('玩家ID不正确。');

        $db = ItemDb::conn();
        if (!$db->begin_transaction()) return self::err('系统繁忙，请稍后再试。');

        // 事务内锁双方，避免同时离婚/结婚造成一半单身、一半已婚。
        $a = self::playerLocked($pid);
        if (!$a) { $db->rollback(); return self::err('角色不存在。'); }
        if ((int)$a['spouse_id'] <= 0) { $db->rollback(); return self::err('你还是单身，不需要离婚。'); }

        $spouseId = (int)$a['spouse_id'];
        $spouseName = (string)$a['spouse_name'];
        $b = ($spouseId > 10000000) ? self::playerLocked($spouseId) : null;
        $reciprocal = $b && (int)$b['spouse_id'] === $pid;

        if (!self::setSingle($pid)) { $db->rollback(); return self::err('离婚保存失败，请稍后再试。'); }
        if ($reciprocal && !self::setSingle($spouseId)) { $db->rollback(); return self::err('离婚保存失败，请稍后再试。'); }
        $now = date('Y-m-d H:i:s');
        self::exec("UPDATE marriage_proposal SET status=3,handled_at=? WHERE status=0 AND (from_id=? OR to_id=?)", 'sii', array($now, $pid, $pid));
        if ($reciprocal) self::exec("UPDATE marriage_proposal SET status=3,handled_at=? WHERE status=0 AND (from_id=? OR to_id=?)", 'sii', array($now, $spouseId, $spouseId));
        if (!$db->commit()) { $db->rollback(); return self::err('离婚保存失败，请稍后再试。'); }

        self::clearState($pid);
        if ($reciprocal) self::clearState($spouseId);

        // 婚饰及镶嵌石回背包（ItemDb::unequip 已负责逐颗拆下宝石）。
        $gearA = self::returnWeddingGear($pid);
        $gearB = $reciprocal ? self::returnWeddingGear($spouseId) : 0;
        $msg = '你已与' . ($spouseName !== '' ? $spouseName : '伴侣') . '解除婚约，双方恢复单身。婚饰已放回背包。';
        if ($gearB > 0) $msg .= '对方的婚饰也已放回其背包。';
        return self::ok($msg, array('gear_a' => $gearA, 'gear_b' => $gearB));
    }

    /** 花费9金豆申请成为女儿国驸马，激活已婚状态。 */
    public static function marryPrincess($pid)
    {
        $pid = (int)$pid;
        $a = self::player($pid);
        if (!$a) return self::err('角色不存在。');
        if ((int)$a['spouse_id'] > 0) return self::err('你已经有配偶了，不能再次申请成为驸马。');
        $goldId = 9322; // 金豆统一按物品 9322 扣除
        $qty = ItemDb::qty($pid, $goldId, 'bag');
        if ($qty < 9) return self::err('金豆不足，申请成为女儿国驸马需要9金豆。当前金豆：' . $qty . '。');
        if (ItemDb::consume($pid, $goldId, 9, 'princess_marriage') === false) {
            return self::err('金豆扣除失败，请确认金豆未被上锁。');
        }

        $db = ItemDb::conn();
        if (!$db->begin_transaction()) {
            ItemDb::give($pid, $goldId, 9, 'princess_marriage_refund');
            return self::err('系统繁忙，金豆已退回，请稍后再试。');
        }
        $lock = self::playerLocked($pid);
        if (!$lock || (int)$lock['spouse_id'] > 0) {
            $db->rollback();
            // 回补金豆，避免并发下白扣。
            ItemDb::give($pid, $goldId, 9, 'princess_marriage_refund');
            return self::err('你已经有配偶了，不能再次申请。');
        }
        $u1 = self::exec('UPDATE player_char SET spouse_id=?,spouse_name=? WHERE player_id=?', 'isi', array(self::PRINCESS_ID, self::PRINCESS_NAME, $pid));
        $u2 = self::exec('UPDATE all_zt SET peiou=?,peiouid=? WHERE wjid=?', 'sii', array(self::PRINCESS_NAME, self::PRINCESS_ID, $pid));
        if ($u1 === false || $u2 === false || !$db->commit()) {
            $db->rollback();
            ItemDb::give($pid, $goldId, 9, 'princess_marriage_refund');
            return self::err('驸马身份保存失败，金豆已退回。');
        }
        // 已有待处理求婚时一并取消，避免婚后还能从旧邀请接受。
        self::exec("UPDATE marriage_proposal SET status=3,handled_at=? WHERE status=0 AND (from_id=? OR to_id=?)", 'sii', array(date('Y-m-d H:i:s'), $pid, $pid));
        self::clearState($pid);
        return self::ok('你花费9金豆，成功申请成为女儿国驸马，已激活已婚状态。');
    }
}
