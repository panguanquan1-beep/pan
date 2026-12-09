<?php
/**
 * 兵器/法术进阶、入门，以及仙体术。都是书籍，按层使用。
 * 进阶：第1到5层把攻击上限提高到 2%、4%、6%、8%、10%。
 * 入门：每层提高 2% 造成暴击伤害的几率。
 * 仙体术：每层增加总防御的 2%。
 * 兵器进阶、法术进阶不限门派，谁都能用。武器进阶与兵器进阶是同一本。
 * 入门仍分门派：将军府、龙宫用兵器，月宫、方寸山、普陀山用法术。
 * 用下一层之前必须已经用过上一层。
 * PHP 5.6：不用 ??、不用类型声明、函数调用参数末尾不加逗号。
 */
class SchoolBook
{
    public static function books()
    {
        $cn = array(1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五');
        $kinds = array(
            array('kind' => 'wq_jj', 'label' => '兵器进阶', 'side' => 'any'),
            array('kind' => 'fs_jj', 'label' => '法术进阶', 'side' => 'any'),
            array('kind' => 'wq_rm', 'label' => '兵器入门', 'side' => 'phys'),
            array('kind' => 'fs_rm', 'label' => '法术入门', 'side' => 'magic'),
            array('kind' => 'xt', 'label' => '仙体术', 'side' => 'any'),
        );
        $out = array();
        $id = 11680;
        foreach ($kinds as $k) {
            for ($n = 1; $n <= 5; $n++) {
                $name = '〖' . $k['label'] . $cn[$n] . '〗';
                $out[] = array(
                    'id' => $id,
                    'name' => $name,
                    'kind' => $k['kind'],
                    'label' => $k['label'],
                    'side' => $k['side'],
                    'layer' => $n,
                    'desc' => self::desc($k['label'], $k['side'], $n),
                );
                $id++;
            }
        }
        return $out;
    }

    public static function desc($label, $side, $layer)
    {
        $who = '';
        if ($side === 'phys') $who = '将军府、龙宫可使用。';
        elseif ($side === 'magic') $who = '月宫、方寸山、普陀山可使用。';
        $need = ($layer > 1) ? '必须先学会上一层。' : '';
        if ($label === '兵器进阶') return '书籍。' . $who . '第' . $layer . '层，提高' . ($layer * 2) . '%物理攻击上限。' . $need;
        if ($label === '法术进阶') return '书籍。' . $who . '第' . $layer . '层，提高' . ($layer * 2) . '%法术攻击上限。' . $need;
        if ($label === '兵器入门' || $label === '法术入门') return '书籍。' . $who . '第' . $layer . '层，提高2%造成暴击伤害的几率。' . $need;
        return '书籍。第' . $layer . '层，增加总防御的2%。' . $need;
    }

    /** 按物品名认出是哪一本。认〖〗【】，层数可写在括号里。没有层数时 layer 为 0，表示学下一层。 */
    public static function specByName($name)
    {
        $bare = preg_replace('/[〖〗【】\[\]\s]/u', '', (string)$name);
        if (!is_string($bare) || $bare === '') return null;
        $bare = str_replace(array('（', '）', '(', ')', '第', '层'), '', $bare);
        $labels = array('兵器进阶', '武器进阶', '法术进阶', '兵器入门', '法术入门', '仙体术');
        $cn = array('一' => 1, '二' => 2, '三' => 3, '四' => 4, '五' => 5);
        foreach ($labels as $label) {
            $at = strpos($bare, $label);
            if ($at === false) continue;
            $rest = substr($bare, $at + strlen($label));
            $layer = 0;
            if ($rest === '') {
                $layer = 0;
            } elseif (isset($cn[$rest])) {
                $layer = $cn[$rest];
            } elseif (preg_match('/^[1-5]$/', $rest)) {
                $layer = (int)$rest;
            } else {
                continue;
            }
            $side = 'any';
            $kind = 'xt';
            if ($label === '兵器进阶' || $label === '武器进阶') { $kind = 'wq_jj'; $side = 'any'; }
            elseif ($label === '法术进阶') { $kind = 'fs_jj'; $side = 'any'; }
            elseif ($label === '兵器入门') { $kind = 'wq_rm'; $side = 'phys'; }
            elseif ($label === '法术入门') { $kind = 'fs_rm'; $side = 'magic'; }
            return array('kind' => $kind, 'label' => $label, 'side' => $side, 'layer' => $layer);
        }
        return null;
    }

    public static function specOf($d)
    {
        if (!is_array($d)) return null;
        $byName = self::specByName(isset($d['name']) ? $d['name'] : '');
        if ($byName) return $byName;
        return null;
    }

    /**
     * 能不能学。err 为空时 spec 里的 layer 已是要记下的层。
     * 名字没写层数时，学当前的下一层。
     * @return array{err:string,spec:array|null}
     */
    public static function prepareUse($pid, $d)
    {
        $spec = self::specOf($d);
        if (!$spec) return array('err' => '这本技能书无法使用。', 'spec' => null);
        $pid = (int)$pid;
        $side = $spec['side'];
        if ($spec['kind'] === 'wq_jj' || $spec['kind'] === 'fs_jj') {
            $side = 'any';
        }
        if ($side !== 'any') {
            $men = self::menpai($pid);
            $phys = ($men === 1 || $men === 2);
            $magic = ($men === 3 || $men === 4 || $men === 5);
            if ($side === 'phys' && !$phys) {
                if ($magic) return array('err' => '月宫、方寸山、普陀山只能用法术，不能用兵器。', 'spec' => null);
                if ($men <= 0) return array('err' => '你还没有门派，不能使用这本技能书。', 'spec' => null);
                return array('err' => '你的门派不能使用兵器技能书。', 'spec' => null);
            }
            if ($side === 'magic' && !$magic) {
                if ($phys) return array('err' => '龙宫和将军府只能用兵器，不能用法术。', 'spec' => null);
                if ($men <= 0) return array('err' => '你还没有门派，不能使用这本技能书。', 'spec' => null);
                return array('err' => '你的门派不能使用法术技能书。', 'spec' => null);
            }
        }
        $have = self::layer($pid, $spec['kind']);
        $n = (int)$spec['layer'];
        if ($n < 1) {
            if ($have >= 5) return array('err' => '【' . $spec['label'] . '】已经学到第5层。', 'spec' => null);
            $spec['layer'] = $have + 1;
            return array('err' => '', 'spec' => $spec);
        }
        if ($have >= $n) return array('err' => '你已经学过【' . $spec['label'] . '】第' . $n . '层。', 'spec' => null);
        if ($have < $n - 1) {
            $cn = array(1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五');
            $prev = isset($cn[$n - 1]) ? $cn[$n - 1] : (string)($n - 1);
            return array('err' => '需要先使用〖' . $spec['label'] . $prev . '〗。', 'spec' => null);
        }
        return array('err' => '', 'spec' => $spec);
    }

    /** 不能用时返回原因，能用返回空字符串。不扣物品。 */
    public static function usePrecheck($pid, $d)
    {
        $pan = self::prepareUse($pid, $d);
        return $pan['err'];
    }

    /** 记下这一层。成功返回两行提示，失败返回空字符串。 */
    public static function apply($pid, $d)
    {
        $pan = self::prepareUse($pid, $d);
        if ($pan['err'] !== '' || !$pan['spec']) return '';
        $spec = $pan['spec'];
        if (!self::setLayer((int)$pid, $spec['kind'], (int)$spec['layer'])) return '';
        return self::lines($spec);
    }

    /** 背包已经把层数写入 player_stat_bonus 后，补上本次请求里的缓存。 */
    public static function cacheLayer($pid, $kind, $layer)
    {
        $pid = (int)$pid;
        if (!isset(self::$cache[$pid])) self::progress($pid);
        if (isset(self::$cache[$pid][$kind])) self::$cache[$pid][$kind] = (int)$layer;
    }

    public static function lines($spec)
    {
        $n = (int)$spec['layer'];
        $head = '【' . $spec['label'] . '】第' . $n . '层！';
        $kind = $spec['kind'];
        if ($kind === 'wq_jj') return $head . "\n" . '提高' . ($n * 2) . '%物理攻击上限！';
        if ($kind === 'fs_jj') return $head . "\n" . '提高' . ($n * 2) . '%法术攻击上限！';
        if ($kind === 'wq_rm' || $kind === 'fs_rm') return $head . "\n" . '提高2%造成暴击伤害的几率！';
        return $head . "\n" . '增加总防御的2%！';
    }

    /** 把已学层数乘进属性。攻击只加上限，防御两边一起加，暴击几率累加。 */
    public static function applyToStats(&$stats, $pid)
    {
        if (!is_array($stats)) return;
        $pid = (int)$pid;
        if ($pid <= 0) return;
        $p = self::progress($pid);
        self::scale($stats, 'max攻击', (int)$p['wq_jj'] * 2);
        self::scale($stats, 'max魔攻', (int)$p['fs_jj'] * 2);
        self::scale($stats, '防御', (int)$p['xt'] * 2);
        self::scale($stats, 'max防御', (int)$p['xt'] * 2);
        $crit = ((int)$p['wq_rm'] + (int)$p['fs_rm']) * 2;
        if ($crit > 0) {
            if (!isset($stats['暴击'])) $stats['暴击'] = 0;
            $stats['暴击'] = (float)$stats['暴击'] + $crit;
        }
    }

    public static function ensureItems($db = null)
    {
        static $done = false;
        if ($done) return true;
        class_exists('PatchFlag');
        $key = 'schoolbook1_' . md5(serialize(self::books()));
        if (class_exists('PatchFlag', false) && PatchFlag::known($key)) {
            $done = true;
            return true;
        }
        if (!$db) {
            if (!class_exists('ItemDb', false)) class_exists('ItemDb');
            if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return false;
            $db = ItemDb::conn();
            if ($done) return true;
        }
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $key)) {
            $done = true;
            return true;
        }
        $cols = self::cols($db);
        if (empty($cols['name']) || empty($cols['id'])) return false;
        foreach (self::books() as $book) {
            if (!self::upsert($db, $cols, $book)) return false;
            if (method_exists('ItemDb', 'clearDef')) ItemDb::clearDef((int)$book['id']);
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $key);
        $done = true;
        return true;
    }

    /** 名字对得上的进阶、入门、仙体术改成可使用的书籍，避免被当成装备去穿。 */
    public static function ensurePlayable($db)
    {
        static $done = false;
        if ($done || !$db) return true;
        $res = @$db->query("SELECT id, name FROM item_def WHERE name LIKE '%进阶%' OR name LIKE '%入门%' OR name LIKE '%仙体术%'");
        if (!$res) {
            $done = true;
            return false;
        }
        $ids = array();
        while ($row = $res->fetch_assoc()) {
            if (!self::specByName($row['name'])) continue;
            $ids[] = (int)$row['id'];
        }
        if (!$ids) {
            $done = true;
            return true;
        }
        sort($ids);
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        $flag = class_exists('PatchFlag', false) ? PatchFlag::key('schoolplay1_', $ids) : '';
        if ($flag !== '' && PatchFlag::has($db, $flag)) {
            $done = true;
            return true;
        }
        $in = implode(',', $ids);
        $ok = @$db->query("UPDATE item_def SET category_id=6, usable=1, consume_on_use=1, effect_type='school_book' WHERE id IN (" . $in . ")");
        if (!$ok) return false;
        if (method_exists('ItemDb', 'clearDef')) ItemDb::clearDef();
        if ($flag !== '') PatchFlag::set($db, $flag);
        $done = true;
        return true;
    }

    private static function scale(&$stats, $key, $pct)
    {
        $pct = (int)$pct;
        if ($pct <= 0 || !isset($stats[$key])) return;
        $stats[$key] = (int)round((float)$stats[$key] * (100 + $pct) / 100);
    }

    private static function menpai($pid)
    {
        $f = new iniFile('ache/' . (int)$pid . '/zt.ini');
        return (int)$f->getItem('玩家信息', '门派');
    }

    private static function layer($pid, $kind)
    {
        $p = self::progress($pid);
        return isset($p[$kind]) ? (int)$p[$kind] : 0;
    }

    private static function progress($pid)
    {
        $pid = (int)$pid;
        if (isset(self::$cache[$pid])) return self::$cache[$pid];
        $blank = array('wq_jj' => 0, 'fs_jj' => 0, 'wq_rm' => 0, 'fs_rm' => 0, 'xt' => 0);
        if ($pid <= 0) return $blank;
        if (!class_exists('ItemDb', false)) class_exists('ItemDb');
        if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return $blank;
        $db = ItemDb::conn();
        if (!$db) return $blank;
        $keys = array();
        foreach ($blank as $kind => $v) $keys[] = 'sb_' . $kind;
        $st = $db->prepare('SELECT attr_key, value FROM player_stat_bonus WHERE player_id=? AND attr_key IN (?,?,?,?,?)');
        if (!$st) return $blank;
        $st->bind_param('isssss', $pid, $keys[0], $keys[1], $keys[2], $keys[3], $keys[4]);
        if (!$st->execute()) {
            $st->close();
            return $blank;
        }
        $attr = '';
        $val = 0;
        $st->bind_result($attr, $val);
        while ($st->fetch()) {
            $kind = substr((string)$attr, 3);
            if (isset($blank[$kind])) $blank[$kind] = (int)$val;
        }
        $st->close();
        self::$cache[$pid] = $blank;
        return $blank;
    }

    private static function setLayer($pid, $kind, $layer)
    {
        $pid = (int)$pid;
        $layer = (int)$layer;
        $key = 'sb_' . $kind;
        if (!class_exists('ItemDb', false)) class_exists('ItemDb');
        if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) return false;
        $db = ItemDb::conn();
        if (!$db) return false;
        $st = $db->prepare('INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value=VALUES(value)');
        if (!$st) return false;
        $st->bind_param('isi', $pid, $key, $layer);
        $ok = $st->execute();
        $st->close();
        if ($ok && isset(self::$cache[$pid])) self::$cache[$pid][$kind] = $layer;
        return $ok ? true : false;
    }

    private static $cache = array();

    private static function cols($db)
    {
        $out = array();
        $res = @$db->query('SHOW COLUMNS FROM item_def');
        if (!$res) return $out;
        while ($row = $res->fetch_assoc()) $out[$row['Field']] = 1;
        return $out;
    }

    private static function upsert($db, $cols, $book)
    {
        $name = $book['name'];
        $id = (int)$book['id'];
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id LIMIT 1');
        if (!$st) return false;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        $fields = self::fieldValues($book);
        if ($row) {
            return self::write($db, $cols, $fields, 'id=?', array((int)$row['id']), 'i');
        }
        $free = true;
        $st = $db->prepare('SELECT id FROM item_def WHERE id=? LIMIT 1');
        if ($st) {
            $st->bind_param('i', $id);
            $st->execute();
            $res = $st->get_result();
            if ($res && $res->fetch_assoc()) $free = false;
            $st->close();
        }
        if ($free) $fields['id'] = $id;
        return self::insert($db, $cols, $fields);
    }

    private static function fieldValues($book)
    {
        return array(
            'name' => $book['name'],
            'category_id' => 6,
            'type_text' => '书籍',
            'description' => $book['desc'],
            'bind' => 0,
            'bind_type' => 0,
            'trade_type' => 1,
            'weight' => 1,
            'level_req' => 1,
            'stackable' => 1,
            'max_stack' => 99999999,
            'usable' => 1,
            'consume_on_use' => 1,
            'effect_type' => 'school_book',
            'effect_x' => (int)$book['layer'],
            'can_sell' => 1,
            'can_drop' => 1,
            'enabled' => 1,
            'batch_use' => 0,
        );
    }

    private static function write($db, $cols, $fields, $where, $whereParams, $whereTypes)
    {
        $set = array();
        $types = '';
        $params = array();
        foreach ($fields as $col => $val) {
            if ($col === 'id' || empty($cols[$col])) continue;
            $set[] = '`' . $col . '`=?';
            $types .= is_int($val) ? 'i' : 's';
            $params[] = $val;
        }
        if (!$set) return true;
        $sql = 'UPDATE item_def SET ' . implode(',', $set) . ' WHERE ' . $where;
        $types .= $whereTypes;
        foreach ($whereParams as $v) $params[] = $v;
        $st = $db->prepare($sql);
        if (!$st) return false;
        $bind = array($types);
        foreach ($params as $k => $v) $bind[] = &$params[$k];
        call_user_func_array(array($st, 'bind_param'), $bind);
        $ok = $st->execute();
        $st->close();
        return $ok ? true : false;
    }

    private static function insert($db, $cols, $fields)
    {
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
        if (!$names) return false;
        $sql = 'INSERT INTO item_def (' . implode(',', $names) . ') VALUES (' . implode(',', $marks) . ')';
        $st = $db->prepare($sql);
        if (!$st) return false;
        $bind = array($types);
        foreach ($params as $k => $v) $bind[] = &$params[$k];
        call_user_func_array(array($st, 'bind_param'), $bind);
        $ok = $st->execute();
        $st->close();
        return $ok ? true : false;
    }
}
