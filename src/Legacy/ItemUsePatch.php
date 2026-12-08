<?php
/**
 * 银两包按名字发银两并打开批量使用；〖如意毫毛〗使用获得 28 天如意特权。
 * gx 不导 SQL，所以在第一次连上物品库时改 item_def。PHP 5.6。
 */
class ItemUsePatch
{
    /** @var array|null */
    private static $cols = null;

    public static function ensure($db)
    {
        if (!$db) return;
        self::silver($db);
        self::ruyi($db);
    }

    /** 名字里的银两数额。认不出来返回空字符串。 */
    public static function amountFromName($name)
    {
        $s = preg_replace('/[〖〗【】\s]/u', '', (string)$name);
        $s = preg_replace('/[（(].*$/u', '', $s);
        if (!preg_match('/^(.+)银两包$/u', $s, $m)) return '';
        $n = self::cnAmount($m[1]);
        if ($n === '' || $n === '0') return '';
        return $n;
    }

    public static function isRuyiHair($name)
    {
        $s = preg_replace('/[〖〗【】\s]/u', '', (string)$name);
        $s = preg_replace('/[（(].*$/u', '', $s);
        return $s === '如意毫毛';
    }

    /** @return string 十进制数字，失败为空 */
    public static function cnAmount($s)
    {
        $s = trim((string)$s);
        if ($s === '') return '';
        if (preg_match('/^\d+$/', $s)) return $s;
        $yi = '0';
        $body = $s;
        if (strpos($s, '亿') !== false) {
            $p = explode('亿', $s);
            if (count($p) !== 2) return '';
            $yi = self::cnUnderYi($p[0] === '' ? '一' : $p[0]);
            if ($yi === '') return '';
            $body = $p[1];
        }
        $low = self::cnUnderYi($body === '' ? '0' : $body);
        if ($low === '') return '';
        return self::mulAdd($yi, '100000000', $low);
    }

    private static function silver($db)
    {
        $cols = self::cols($db);
        foreach (array('use_effect', 'effect_type', 'batch_use', 'usable', 'consume_on_use') as $c) {
            if (empty($cols[$c])) return;
        }
        $res = @$db->query("SELECT id, name, description FROM item_def WHERE name LIKE '%银两包%'");
        if (!$res) return;
        $plan = array();
        while ($row = $res->fetch_assoc()) {
            $amt = self::amountFromName($row['name']);
            if ($amt === '') continue;
            $plan[] = array((int)$row['id'], (string)$row['name'], $amt, (string)$row['description']);
        }
        if (!$plan) return;
        usort($plan, function ($a, $b) { return $a[0] - $b[0]; });
        $sig = array();
        foreach ($plan as $one) $sig[$one[0]] = $one[2];
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('ylpack1_', $sig);
        if (PatchFlag::has($db, $flag)) return;
        $hasDesc = !empty($cols['description']);
        $sql = 'UPDATE item_def SET usable=1, consume_on_use=1, batch_use=1, effect_type=?, use_effect=?'
            . ($hasDesc ? ', description=IF(description IS NULL OR description=\'\' OR description LIKE \'%待补充%\', ?, description)' : '')
            . ' WHERE id=?';
        $st = @$db->prepare($sql);
        if (!$st) return;
        $type = 'gift';
        foreach ($plan as $one) {
            $json = json_encode(array('silver' => $one[2]), JSON_UNESCAPED_UNICODE);
            $desc = '使用获得' . self::amountWords($one[1]) . '银两，可批量使用。';
            $id = (int)$one[0];
            if ($hasDesc) $st->bind_param('sssi', $type, $json, $desc, $id);
            else $st->bind_param('ssi', $type, $json, $id);
            if (!$st->execute()) { $st->close(); return; }
        }
        $st->close();
        PatchFlag::set($db, $flag);
    }

    private static function ruyi($db)
    {
        $cols = self::cols($db);
        foreach (array('effect_type', 'usable', 'consume_on_use', 'batch_use') as $c) {
            if (empty($cols[$c])) return;
        }
        $res = @$db->query("SELECT id, name FROM item_def WHERE name LIKE '%如意毫毛%'");
        if (!$res) return;
        $ids = array();
        while ($row = $res->fetch_assoc()) {
            if (self::isRuyiHair($row['name'])) $ids[] = (int)$row['id'];
        }
        if (!$ids) return;
        sort($ids);
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('ruyihair1_', $ids);
        if (PatchFlag::has($db, $flag)) return;
        $set = "usable=1, consume_on_use=1, batch_use=1, effect_type='ruyi_privilege'";
        if (!empty($cols['effect_x'])) $set .= ', effect_x=28';
        if (!empty($cols['category_id'])) $set .= ', category_id=IF(category_id=1, 5, category_id)';
        if (!empty($cols['description'])) {
            $set .= ", description=IF(description IS NULL OR description='' OR description LIKE '%待补充%', '使用获得28天如意特权祝福，可批量使用。', description)";
        }
        $in = implode(',', $ids);
        if (!@$db->query('UPDATE item_def SET ' . $set . ' WHERE id IN (' . $in . ')')) return;
        PatchFlag::set($db, $flag);
    }

    private static function amountWords($name)
    {
        $s = preg_replace('/[〖〗【】\s]/u', '', (string)$name);
        $s = preg_replace('/[（(].*$/u', '', $s);
        $s = preg_replace('/银两包$/u', '', $s);
        return $s === '' ? '对应' : $s;
    }

    private static function cnUnderYi($s)
    {
        if ($s === '0') return '0';
        if (preg_match('/^\d+$/', $s)) return $s;
        $wan = '0';
        $rest = $s;
        if (strpos($s, '万') !== false) {
            $p = explode('万', $s);
            if (count($p) !== 2) return '';
            $wan = self::cnSection($p[0] === '' ? '一' : $p[0]);
            if ($wan === '') return '';
            $rest = $p[1];
        }
        $low = $rest === '' ? '0' : self::cnSection($rest);
        if ($low === '') return '';
        return self::mulAdd($wan, '10000', $low);
    }

    private static function cnSection($s)
    {
        if ($s === '0') return '0';
        if (preg_match('/^\d+$/', $s)) return $s;
        $d = array('零' => 0, '〇' => 0, '一' => 1, '二' => 2, '两' => 2, '三' => 3, '四' => 4, '五' => 5, '六' => 6, '七' => 7, '八' => 8, '九' => 9);
        $u = array('千' => 1000, '百' => 100, '十' => 10);
        $n = 0;
        $cur = -1;
        $chars = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);
        if (!$chars) return '';
        foreach ($chars as $ch) {
            if (isset($d[$ch])) { $cur = $d[$ch]; continue; }
            if (isset($u[$ch])) {
                if ($cur < 0) $cur = 1;
                $n += $cur * $u[$ch];
                $cur = -1;
                continue;
            }
            return '';
        }
        if ($cur >= 0) $n += $cur;
        return (string)$n;
    }

    private static function mulAdd($a, $mul, $b)
    {
        if (function_exists('bcmul')) return bcadd(bcmul((string)$a, (string)$mul, 0), (string)$b, 0);
        return (string)((int)$a * (int)$mul + (int)$b);
    }

    private static function cols($db)
    {
        if (self::$cols !== null) return self::$cols;
        $c = array();
        $res = @$db->query('SHOW COLUMNS FROM item_def');
        if (!$res) return $c;
        while ($row = $res->fetch_assoc()) $c[$row['Field']] = true;
        if ($c) self::$cols = $c;
        return $c;
    }
}
