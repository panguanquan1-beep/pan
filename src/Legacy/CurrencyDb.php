<?php
/**
 * 货币数据访问层：all_yl 是背包银两与仓库银两的唯一权威数据源。
 * player_char 中的银两字段只用于兼容列表查询，不参与余额判断或扣款。
 * PHP 5.6 兼容；金额以非负整数字符串运算，避免大额银两溢出。
 */
require_once __DIR__ . '/ItemDb.php';

class CurrencyDb
{
    private static function digits($v)
    {
        $v = preg_replace('/\D/', '', (string)$v);
        $v = ltrim($v, '0');
        return $v === '' ? '0' : $v;
    }

    private static function cmp($a, $b)
    {
        $a = self::digits($a); $b = self::digits($b);
        if (strlen($a) < strlen($b)) return -1;
        if (strlen($a) > strlen($b)) return 1;
        return strcmp($a, $b) < 0 ? -1 : (strcmp($a, $b) > 0 ? 1 : 0);
    }

    private static function add($a, $b)
    {
        $a = self::digits($a); $b = self::digits($b);
        $i = strlen($a) - 1; $j = strlen($b) - 1; $carry = 0; $out = '';
        while ($i >= 0 || $j >= 0 || $carry) {
            $x = $i >= 0 ? (int)$a[$i--] : 0;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            $n = $x + $y + $carry;
            $out = (string)($n % 10) . $out;
            $carry = (int)floor($n / 10);
        }
        return self::digits($out);
    }

    private static function sub($a, $b)
    {
        $a = self::digits($a); $b = self::digits($b);
        if (self::cmp($a, $b) < 0) return false;
        $i = strlen($a) - 1; $j = strlen($b) - 1; $borrow = 0; $out = '';
        while ($i >= 0) {
            $x = (int)$a[$i--] - $borrow;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            if ($x < $y) { $x += 10; $borrow = 1; } else $borrow = 0;
            $out = (string)($x - $y) . $out;
        }
        return self::digits($out);
    }

    private static function one($db, $sql, $types, $params)
    {
        $st = $db->prepare($sql);
        if (!$st) { error_log('CurrencyDb prepare: ' . $db->error); return null; }
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { error_log('CurrencyDb execute: ' . $st->error); $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    public static function balances($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) return array('bag' => '0', 'warehouse' => '0');
        $r = self::one(ItemDb::conn(), 'SELECT bbyl,ckyl FROM all_yl WHERE wjid=? LIMIT 1', 'i', array($pid));
        return $r ? array('bag' => self::digits($r['bbyl']), 'warehouse' => self::digits($r['ckyl'])) : array('bag' => '0', 'warehouse' => '0');
    }

    public static function balance($pid, $wallet)
    {
        $b = self::balances($pid);
        return $wallet === 'warehouse' || $wallet === 'ckyl' ? $b['warehouse'] : $b['bag'];
    }

    /** 以数据库中的当前值为准，安全设置钱包余额（仅供旧业务入口过渡，禁止从 INI 取值）。 */
    public static function setBalance($pid, $value, $wallet)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) return false;
        $field = ($wallet === 'warehouse' || $wallet === 'ckyl') ? 'ckyl' : 'bbyl';
        $value = trim((string)$value);
        if ($value === '' || !preg_match('/^\d+$/', $value)) return false;
        $new = self::digits($value);
        $db = ItemDb::conn();
        $db->begin_transaction();
        $count = self::one($db, 'SELECT COUNT(*) AS n FROM all_yl WHERE wjid=?', 'i', array($pid));
        if (!$count || (int)$count['n'] !== 1) { $db->rollback(); return false; }
        $row = self::one($db, 'SELECT wjid FROM all_yl WHERE wjid=? LIMIT 1 FOR UPDATE', 'i', array($pid));
        if (!$row) { $db->rollback(); return false; }
        $st = $db->prepare('UPDATE all_yl SET ' . $field . '=? WHERE wjid=?');
        if (!$st) { $db->rollback(); return false; }
        $st->bind_param('si', $new, $pid);
        $ok = $st->execute(); $st->close();
        if (!$ok) { $db->rollback(); return false; }
        $mirror = $field === 'bbyl' ? 'silver_bag' : 'silver_wh';
        $st = $db->prepare('UPDATE player_char SET ' . $mirror . '=? WHERE player_id=?');
        if ($st) { $st->bind_param('si', $new, $pid); $st->execute(); $st->close(); }
        if (!$db->commit()) { $db->rollback(); return false; }
        return $new;
    }

    /** 直接增减指定钱包；余额不足、玩家记录重复或数据库操作失败均返回 false。 */
    public static function adjust($pid, $delta, $wallet)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) return false;
        $field = ($wallet === 'warehouse' || $wallet === 'ckyl') ? 'ckyl' : 'bbyl';
        $delta = trim((string)$delta);
        $negative = (isset($delta[0]) && $delta[0] === '-');
        $amount = self::digits($negative ? substr($delta, 1) : $delta);
        if ($amount === '0') return self::balance($pid, $field === 'ckyl' ? 'warehouse' : 'bag');
        if ($field === 'bbyl' && class_exists(\Hxxy\Player\BagService::class, true)) {
            $bian = $negative ? ('-' . $amount) : $amount;
            if (!\Hxxy\Player\BagService::kai()->faYinLiang($pid, $bian)) return false;
            return self::balance($pid, 'bag');
        }

        $db = ItemDb::conn();
        $db->begin_transaction();
        $count = self::one($db, 'SELECT COUNT(*) AS n FROM all_yl WHERE wjid=?', 'i', array($pid));
        if (!$count || (int)$count['n'] !== 1) { $db->rollback(); error_log('CurrencyDb: all_yl row missing or duplicated for ' . $pid); return false; }
        $row = self::one($db, 'SELECT bbyl,ckyl FROM all_yl WHERE wjid=? LIMIT 1 FOR UPDATE', 'i', array($pid));
        if (!$row) { $db->rollback(); return false; }
        $old = self::digits($row[$field]);
        if ($negative) {
            $new = self::sub($old, $amount);
            if ($new === false) { $db->rollback(); return false; }
        } else $new = self::add($old, $amount);

        $st = $db->prepare('UPDATE all_yl SET ' . $field . '=? WHERE wjid=?');
        if (!$st) { $db->rollback(); error_log('CurrencyDb update prepare: ' . $db->error); return false; }
        $st->bind_param('si', $new, $pid);
        $ok = $st->execute();
        if (!$ok) error_log('CurrencyDb update: ' . $st->error);
        $st->close();
        if (!$ok) { $db->rollback(); return false; }
        if ($field === 'bbyl') {
            $st = $db->prepare('UPDATE player_char SET silver_bag=? WHERE player_id=?');
            if ($st) { $st->bind_param('si', $new, $pid); $st->execute(); $st->close(); }
        } else {
            $st = $db->prepare('UPDATE player_char SET silver_wh=? WHERE player_id=?');
            if ($st) { $st->bind_param('si', $new, $pid); $st->execute(); $st->close(); }
        }
        if (!$db->commit()) { $db->rollback(); return false; }
        return $new;
    }

    /** 在调用方已开启事务时扣除背包银两；不会自行提交/回滚外层事务。 */
    public static function debitWithin($db, $pid, $amount)
    {
        $pid = (int)$pid; $amount = self::digits($amount);
        if ($pid <= 10000000 || $amount === '0') return false;
        $count = self::one($db, 'SELECT COUNT(*) AS n FROM all_yl WHERE wjid=?', 'i', array($pid));
        if (!$count || (int)$count['n'] !== 1) return false;
        $row = self::one($db, 'SELECT bbyl FROM all_yl WHERE wjid=? LIMIT 1 FOR UPDATE', 'i', array($pid));
        if (!$row) return false;
        $new = self::sub($row['bbyl'], $amount);
        if ($new === false) return false;
        $st = $db->prepare('UPDATE all_yl SET bbyl=? WHERE wjid=?');
        if (!$st) return false;
        $st->bind_param('si', $new, $pid);
        $ok = $st->execute();
        $st->close();
        if (!$ok) return false;
        $st = $db->prepare('UPDATE player_char SET silver_bag=? WHERE player_id=?');
        if ($st) { $st->bind_param('si', $new, $pid); $st->execute(); $st->close(); }
        return true;
    }

    /** 钱庄转账：源钱包扣款、目标钱包入账在同一事务内完成。 */
    public static function transfer($pid, $from, $to, $amount, $targetLimit = null)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) return false;
        $fromField = ($from === 'warehouse' || $from === 'ckyl') ? 'ckyl' : 'bbyl';
        $toField = ($to === 'warehouse' || $to === 'ckyl') ? 'ckyl' : 'bbyl';
        if ($fromField === $toField) return false;
        $amount = self::digits($amount);
        if ($amount === '0') return false;
        $db = ItemDb::conn();
        $db->begin_transaction();
        $count = self::one($db, 'SELECT COUNT(*) AS n FROM all_yl WHERE wjid=?', 'i', array($pid));
        if (!$count || (int)$count['n'] !== 1) { $db->rollback(); return false; }
        $row = self::one($db, 'SELECT bbyl,ckyl FROM all_yl WHERE wjid=? LIMIT 1 FOR UPDATE', 'i', array($pid));
        if (!$row) { $db->rollback(); return false; }
        $fromBalance = self::digits($row[$fromField]);
        $toBalance = self::digits($row[$toField]);
        $newFrom = self::sub($fromBalance, $amount);
        if ($newFrom === false) { $db->rollback(); return false; }
        $newTo = self::add($toBalance, $amount);
        if ($targetLimit !== null && self::cmp($newTo, $targetLimit) > 0) { $db->rollback(); return false; }

        $sql = 'UPDATE all_yl SET ' . $fromField . '=?, ' . $toField . '=? WHERE wjid=?';
        $st = $db->prepare($sql);
        if (!$st) { $db->rollback(); return false; }
        $st->bind_param('ssi', $newFrom, $newTo, $pid);
        $ok = $st->execute();
        $st->close();
        if (!$ok) { $db->rollback(); return false; }
        $st = $db->prepare('UPDATE player_char SET silver_bag=?,silver_wh=? WHERE player_id=?');
        if ($st) { $bag = $fromField === 'bbyl' ? $newFrom : $newTo; $wh = $fromField === 'ckyl' ? $newFrom : $newTo; $st->bind_param('ssi', $bag, $wh, $pid); $st->execute(); $st->close(); }
        if (!$db->commit()) { $db->rollback(); return false; }
        return array('bag' => ($fromField === 'bbyl' ? $newFrom : $newTo), 'warehouse' => ($fromField === 'ckyl' ? $newFrom : $newTo));
    }
}
