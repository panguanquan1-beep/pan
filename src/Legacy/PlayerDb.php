<?php
require_once __DIR__ . '/wan.php';

/**
 * 角色数据（DB）：小开关 player_kv、命石 player_mingshi
 */
class PlayerDb
{
    // 命石：每级1点；每点 hp+625 攻击+400 防御+500 魔攻+375（参考 406）
    public static $MINGSHI = array(
        'hp' => array('血之命石', 'hp', 625), 'atk' => array('攻之命石', '攻击', 400),
        'def' => array('防之命石', '防御', 500), 'mag' => array('魔之命石', '魔攻', 375),
    );

    /** 结算溢出经验时，补血会再次打开状态页，避免来回调用。 */
    private static $settling = false;

    private static function ku()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }

    private static function q($sql, $types = '', $params = array())
    {
        $st = self::ku()->prepare($sql);
        if (!$st) { error_log('PlayerDb prepare: ' . self::ku()->error); return false; }
        if ($types !== '') { $refs = array($types); foreach ($params as $k => $v) $refs[] = &$params[$k]; call_user_func_array(array($st, 'bind_param'), $refs); }
        if (!$st->execute()) { error_log('PlayerDb execute: ' . $st->error); $st->close(); return false; }
        return $st;
    }

    /**
     * 运行时把 player_kv.v 从 varchar(255) 扩成 TEXT（表很小），解决 fb_emsy_cleared 等键写不下。
     * 用户不用手工跑 SQL。只改列类型，不改键名和含义。
     */
    public static function ensureKvValueColumn()
    {
        static $done = false;
        if ($done) return true;
        class_exists('PatchFlag');
        $flag = 'player_kv_v_text';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return true;
        }
        $db = self::ku();
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $flag)) {
            $done = true;
            return true;
        }
        $r = @$db->query("SHOW COLUMNS FROM `player_kv` LIKE 'v'");
        if (!$r) return false;
        $col = $r->fetch_assoc();
        $r->free();
        if (!$col || !isset($col['Type'])) return false;
        $type = strtolower((string)$col['Type']);
        if (strpos($type, 'text') !== false || strpos($type, 'blob') !== false) {
            if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
            $done = true;
            return true;
        }
        $ok = @$db->query("ALTER TABLE `player_kv` MODIFY COLUMN `v` TEXT NOT NULL");
        if (!$ok) return false;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        $done = true;
        return true;
    }

    public static function get($pid, $k, $def = '')
    {
        self::ensureKvValueColumn();
        $st = self::q("SELECT v FROM player_kv WHERE player_id=? AND k=?", 'is', array($pid, $k));
        if (!$st) return $def;
        $r = $st->get_result()->fetch_assoc(); $st->close();
        return $r ? $r['v'] : $def;
    }

    public static function set($pid, $k, $v)
    {
        self::ensureKvValueColumn();
        $st = self::q("INSERT INTO player_kv (player_id,k,v) VALUES (?,?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)", 'iss', array($pid, $k, (string)$v));
        if ($st) $st->close();
    }

    /** 删除一条 player_kv */
    public static function del($pid, $k)
    {
        $st = self::q("DELETE FROM player_kv WHERE player_id=? AND k=?", 'is', array($pid, $k));
        if ($st) $st->close();
    }

    /** 按前缀删除（用于通天塔每日清空 fb_ttt_k_* 等）。$prefix 由调用方写死，不用用户输入。 */
    public static function deleteLike($pid, $prefix)
    {
        $pid = (int)$pid;
        $prefix = (string)$prefix;
        if ($pid <= 0 || $prefix === '') return;
        $st = self::q("DELETE FROM player_kv WHERE player_id=? AND k LIKE ?", 'is', array($pid, $prefix . '%'));
        if ($st) $st->close();
    }

    public static function mingshi($pid)
    {
        $st = self::q("SELECT hp,atk,def,mag FROM player_mingshi WHERE player_id=?", 'i', array($pid));
        $r = $st ? $st->get_result()->fetch_assoc() : null;
        if ($st) $st->close();
        return $r ? array_map('intval', $r) : array('hp' => 0, 'atk' => 0, 'def' => 0, 'mag' => 0);
    }

    /** 命石 +1；剩余点数不足返回 false */
    public static function mingshiAdd($pid, $key, $level)
    {
        if (!isset(self::$MINGSHI[$key])) return false;
        $m = self::mingshi($pid);
        if (array_sum($m) >= (int)$level) return false;
        $st = self::q("INSERT INTO player_mingshi (player_id,$key) VALUES (?,1) ON DUPLICATE KEY UPDATE $key=$key+1", 'i', array($pid));
        if ($st) $st->close();
        return true;
    }

    public static function mingshiReset($pid)
    {
        $st = self::q("DELETE FROM player_mingshi WHERE player_id=?", 'i', array($pid));
        if ($st) $st->close();
    }

    /** 命石效果：array(hp, 攻击, 防御, 魔攻) */
    public static function mingshiEffect($pid)
    {
        $m = self::mingshi($pid); $o = array();
        foreach (self::$MINGSHI as $k => $d) $o[$d[1]] = $m[$k] * $d[2];
        return $o;
    }

    /* ---------------- Phase C：角色数据 player_char ---------------- */

    // 仅保留尚需从数据库状态 JSON 初始化的扩展字段。
    public static $CHAR_MAP = array(
        'menpai' => array('zt', '门派'), 'guanzhi' => array('zt', '官职'),
        'exp' => array('zt', '经验'),
        'country_id' => array('zt', '帮派id'), 'country' => array('zt', '帮派名字'),
        'hp' => array('zt', '红'), 'mp' => array('zt', '蓝'),
        'hp_max' => array('ztt', '血'), 'mp_max' => array('ztt', '蓝'),
        'atk_min' => array('ztt', '攻击'), 'atk_max' => array('ztt', 'max攻击'), 'def_min' => array('ztt', '防御'), 'def_max' => array('ztt', 'max防御'),
        'mag_min' => array('ztt', '魔攻'), 'mag_max' => array('ztt', 'max魔攻'),
        'atk_ice' => array('ztt', '冰攻'), 'atk_fire' => array('ztt', '火攻'), 'atk_thunder' => array('ztt', '雷攻'),
        'def_ice' => array('ztt', '冰防'), 'def_fire' => array('ztt', '火防'), 'def_thunder' => array('ztt', '雷防'),
    );
    private static $STR_COLS = array('guanzhi', 'country', 'exp');

    /**
     * 同步角色基础镜像：只从 all_zt / all_yl 读取，不再从 PlayerStore 或 raw_text 解析旧状态。
     * 扩展战斗属性由 syncCharFromState() 在状态保存当次直接写入 player_char。
     */
    public static function syncChar($pid, $base = null)
    {
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return false;
        $st = self::q(
            "INSERT INTO player_char (player_id) SELECT wjid FROM all_zt WHERE wjid=? ON DUPLICATE KEY UPDATE player_id=VALUES(player_id)",
            'i', array($pid)
        );
        if (!$st) return false;
        $st->close();
        $st = self::q(
            "UPDATE player_char pc
             INNER JOIN all_zt z ON z.wjid=pc.player_id
             LEFT JOIN all_yl y ON y.wjid=pc.player_id
             SET pc.name=z.username,pc.sex=z.sex,pc.level=GREATEST(z.dj,1),pc.title=z.tx,
                 pc.vip=z.vip,pc.spouse_id=z.peiouid,pc.spouse_name=z.peiou,
                 pc.silver_bag=IF(y.wjid IS NULL,pc.silver_bag,CAST(COALESCE(NULLIF(y.bbyl,''),'0') AS DECIMAL(30,0))),
                 pc.silver_wh=IF(y.wjid IS NULL,pc.silver_wh,CAST(COALESCE(NULLIF(y.ckyl,''),'0') AS DECIMAL(30,0)))
             WHERE pc.player_id=?",
            'i', array($pid)
        );
        if (!$st) return false;
        $st->close();
        $check = self::q("SELECT player_id FROM player_char WHERE player_id=? LIMIT 1", 'i', array($pid));
        if (!$check) return false;
        $exists = (bool)$check->get_result()->fetch_assoc();
        $check->close();
        return $exists;
    }

    /**
     * 将本次保存的 zt/ztt 数组直接映射到结构化角色表。
     * 不回读 game_state_store、不解析 raw_text；缺少的键绝不覆盖已有数据库值。
     */
    public static function syncCharFromState($pid, $file, $data)
    {
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid) || !in_array($file, array('zt', 'ztt'), true) || !is_array($data)) return false;
        if (!self::syncChar($pid)) return false;
        $section = isset($data['玩家信息']) && is_array($data['玩家信息']) ? $data['玩家信息'] : array();
        if (!$section) return true;
        $cols = array(); $vals = array(); $types = '';
        foreach (self::$CHAR_MAP as $col => $map) {
            if ($map[0] !== $file) continue;
            if (!array_key_exists($map[1], $section)) continue;
            $value = trim((string)$section[$map[1]], " \t\r\n\"'");
            if ($col === 'exp') {
                // 经验使用十进制整数字符串，保留大数；空值或异常文本不覆盖已有经验。
                if (!preg_match('/^\d+$/', $value)) continue;
                $value = ltrim($value, '0');
                if ($value === '') $value = '0';
                $vals[] = $value; $types .= 's';
            } elseif (in_array($col, self::$STR_COLS, true)) {
                $vals[] = $value; $types .= 's';
            } else {
                if (!preg_match('/^-?\d+$/', $value)) continue;
                $vals[] = (int)$value; $types .= 'i';
            }
            $cols[] = $col;
        }
        if (!$cols) return true;
        $sets = array();
        foreach ($cols as $col) $sets[] = $col . '=?';
        $vals[] = $pid; $types .= 'i';
        $st = self::q('UPDATE player_char SET ' . implode(',', $sets) . ' WHERE player_id=?', $types, $vals);
        if (!$st) return false;
        $ok = ($st->affected_rows >= 0);
        $st->close();
        return $ok;
    }

    public static function char($pid)
    {
        $st = self::q("SELECT * FROM player_char WHERE player_id=?", 'i', array((int)$pid));
        $r = $st ? $st->get_result()->fetch_assoc() : null;
        if ($st) $st->close();
        return $r ? $r : null;
    }

    public static function allIds()
    {
        $st = self::q("SELECT player_id FROM player_char ORDER BY player_id");
        $o = array(); if (!$st) return $o;
        $res = $st->get_result(); while ($r = $res->fetch_assoc()) $o[] = (int)$r['player_id'];
        $st->close(); return $o;
    }

    /** 一次取出全部角色行，供排行榜批量计算。 */
    public static function allChars()
    {
        $st = self::q("SELECT * FROM player_char ORDER BY player_id");
        $o = array();
        if (!$st) {
            return $o;
        }
        $res = $st->get_result();
        while ($r = $res->fetch_assoc()) {
            $o[] = $r;
        }
        $st->close();
        return $o;
    }

    /** 无 BCMath 时也能安全执行非负整数字符串加法（PHP 5.6/KSWEB 兼容）。 */
    private static function addDecimalStrings($a, $b)
    {
        $a = preg_replace('/\D/', '', (string)$a);
        $b = preg_replace('/\D/', '', (string)$b);
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        $i = strlen($a) - 1; $j = strlen($b) - 1; $carry = 0; $out = '';
        while ($i >= 0 || $j >= 0 || $carry > 0) {
            $x = $i >= 0 ? (int)$a[$i--] : 0;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            $sum = $x + $y + $carry;
            $out = (string)($sum % 10) . $out;
            $carry = (int)floor($sum / 10);
        }
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }

    /** 比较非负整数字符串；返回 -1/0/1。 */
    private static function compareDecimalStrings($a, $b)
    {
        $a = ltrim(preg_replace('/\D/', '', (string)$a), '0');
        $b = ltrim(preg_replace('/\D/', '', (string)$b), '0');
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        if (strlen($a) < strlen($b)) return -1;
        if (strlen($a) > strlen($b)) return 1;
        return strcmp($a, $b) < 0 ? -1 : (strcmp($a, $b) > 0 ? 1 : 0);
    }

    /** 非负整数 a-b，要求 a>=b。 */
    private static function subtractDecimalStrings($a, $b)
    {
        $a = preg_replace('/\D/', '', (string)$a);
        $b = preg_replace('/\D/', '', (string)$b);
        $i = strlen($a) - 1; $j = strlen($b) - 1; $borrow = 0; $out = '';
        while ($i >= 0) {
            $x = (int)$a[$i--] - $borrow;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            if ($x < $y) { $x += 10; $borrow = 1; } else $borrow = 0;
            $out = (string)($x - $y) . $out;
        }
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }

    /**
     * 只在 player_char 尚无记录时从共享角色表初始化一次。
     * 已存在的 player_char 永远不被旧状态回写覆盖。
     */
    private static function ensureCharRow($pid)
    {

        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return false;
        $st = self::q("SELECT player_id FROM player_char WHERE player_id=? LIMIT 1", 'i', array($pid));
        if (!$st) return false;
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        if ($r) return true;
        // 首次初始化时，从现有数据库状态迁入一次经验和扩展属性；已有记录不会再被旧状态覆盖。
        return self::syncChar($pid);
    }

    /** 状态页用的 zt 缓存路径（与 ini/zt_ini.php 一致）。 */
    private static function ztIniPath($pid)
    {
        $rel = 'ache/' . (int)$pid . '/zt.ini';
        $abs = hxxy_wan() . '/fqxy/ache/' . (int)$pid . '/zt.ini';
        class_exists('DbIniStore');
        if (DbIniStore::fileExists($rel) || DbIniStore::isFile($rel)) return $rel;
        if (DbIniStore::fileExists($abs) || DbIniStore::isFile($abs)) return $abs;
        return $rel;
    }

    private static function openZtIni($pid)
    {
        class_exists('DbIniStore');
        $iniClass = hxxy_play() . '/Runtime/iniclass.php';
        if (!class_exists('iniFile', false) && is_file($iniClass)) {
            require_once $iniClass;
        }
        if (!class_exists('iniFile', false)) return null;
        $path = self::ztIniPath($pid);
        if (!DbIniStore::fileExists($path) && !DbIniStore::isFile($path)) return null;
        return new iniFile($path);
    }

    /**
     * 永久增加背包负重上限。
     * all_zt.bbrl 是容量主数据，zt.ini 的「玩家信息/背包容量」仅作为页面读取镜像。
     * 返回 true 表示数据库更新成功；失败返回 false。
     */
    public static function addBagCapacity($pid, $amount)
    {
        $pid = (int)$pid;
        $amount = (int)$amount;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid) || $amount <= 0) return false;

        $st = self::q(
            "UPDATE all_zt SET bbrl=COALESCE(bbrl,0)+? WHERE wjid=?",
            'ii', array($amount, $pid)
        );
        if (!$st) return false;
        $changed = (int)$st->affected_rows;
        $st->close();
        if ($changed < 1) return false;

        // 同步页面状态缓存，避免玩家下一次查看背包时仍读到旧容量。
        $st = self::q("SELECT bbrl FROM all_zt WHERE wjid=? LIMIT 1", 'i', array($pid));
        if ($st) {
            $row = $st->get_result()->fetch_assoc();
            $st->close();
            if ($row && isset($row['bbrl'])) {
                $ini = self::openZtIni($pid);
                if ($ini) $ini->updItem('玩家信息', array('背包容量' => (int)$row['bbrl']));
            }
        }
        return true;
    }

    /** 把等级/经验/背包写回角色表、all_zt 和状态页缓存，并清掉属性缓存。 */
    public static function writeLevelStores($pid, $level, $exp, $bag)
    {
        $pid = (int)$pid;
        $level = max(1, (int)$level);
        $exp = (string)$exp;
        $bag = (int)$bag;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return false;
        $st = self::q("UPDATE player_char SET level=?,exp=? WHERE player_id=?", 'isi', array($level, $exp, $pid));
        if ($st) $st->close();
        $st = self::q("UPDATE all_zt SET dj=?,bbrl=? WHERE wjid=?", 'iii', array($level, $bag, $pid));
        if ($st) $st->close();
        $ini = self::openZtIni($pid);
        if ($ini) {
            $ini->updItem('玩家信息', array('等级' => $level, '经验' => $exp, '背包容量' => $bag));
        }
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath('ache/' . $pid . '/ztt.ini');
            DbIniStore::unlinkPath(hxxy_wan() . '/fqxy/ache/' . $pid . '/ztt.ini');
        }
        return true;
    }

    /**
     * 已完成的渔村主线/支线，按参考服应达到的最低等级（防止经验写到库里、状态页还停在 2 级）。
     */
    public static function questLevelFloor($pid)
    {
        $st = self::q("SELECT quest_id FROM player_quest WHERE player_id=? AND state='done'", 'i', array((int)$pid));
        if (!$st) return 1;
        $res = $st->get_result();
        $ids = array();
        if ($res) {
            while ($r = $res->fetch_assoc()) $ids[] = (int)$r['quest_id'];
        }
        $st->close();
        $map = array(
            1102 => 4,
            1002 => 5,
            1003 => 6,
            1005 => 7,
            1006 => 8,
            1007 => 9,
            1103 => 9, // 丢失的货物：仍在渔村，交船票之前不补到 10 级。
            1008 => 10, // 坐船去长安：交票后到 10 级。
            1009 => 12,
        );
        $floor = 1;
        foreach ($ids as $id) {
            if (isset($map[$id]) && $map[$id] > $floor) $floor = $map[$id];
        }
        return $floor;
    }

    /**
     * 对齐角色表、all_zt 和状态页缓存中的等级；取三者与任务进度下限的最高值。
     * 打开状态页或任意会加载 zt 缓存的页面时调用，把已经卡住的号校正回来。
     */
    public static function reconcileLevel($pid)
    {
        if (self::$settling) return 0;
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return 0;
        if (!self::ensureCharRow($pid)) return 0;
        $st = self::q(
            "SELECT z.dj AS dj,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return 0;
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return 0;

        $dbLevel = max(1, (int)$row['dj'], (int)$row['level']);
        $bag = (int)$row['bbrl'];
        $exp = isset($row['exp']) ? (string)$row['exp'] : '0';
        $iniLevel = 0;
        $ini = self::openZtIni($pid);
        if ($ini) {
            $info = $ini->getCategory('玩家信息');
            if (is_array($info)) {
                $iniLevel = isset($info['等级']) ? (int)$info['等级'] : 0;
                $iniBag = isset($info['背包容量']) ? (int)$info['背包容量'] : 0;
                if ($iniBag > $bag) $bag = $iniBag;
                if ($iniLevel > $dbLevel) {
                    $exp = isset($info['经验']) ? (string)$info['经验'] : $exp;
                }
            }
        }
        $floor = self::questLevelFloor($pid);
        $level = max($dbLevel, $iniLevel, $floor);
        if ($iniLevel > $dbLevel && isset($info) && is_array($info) && isset($info['经验'])) {
            $exp = (string)$info['经验'];
        } elseif ($iniLevel === $dbLevel && isset($info) && is_array($info) && isset($info['经验'])
            && self::compareDecimalStrings((string)$info['经验'], $exp) > 0) {
            // 状态页上的经验已经超过角色表时，以玩家看到的那一份为准。
            $exp = (string)$info['经验'];
        }
        if ($floor > $dbLevel && $floor > $iniLevel) $exp = '0';
        $minBag = 1000000 + 50 * ($level - 1);
        if ($bag < $minBag) $bag = $minBag;
        if ($level !== $dbLevel || $level !== (int)$row['dj'] || $level !== (int)$row['level'] || $level !== $iniLevel || $bag !== (int)$row['bbrl']) {
            self::writeLevelStores($pid, $level, $exp, $bag);
        }
        return $level;
    }

    /**
     * 解开上限后，经验够下一级就只升一级，剩下的经验留着。
     * 返回升级后的等级；经验不够返回 0。
     */
    public static function settleOverflowExp($pid)
    {
        if (self::$settling) return 0;
        self::$settling = true;
        $up = self::settleOverflowExpNow($pid);
        self::$settling = false;
        if ($up > 0) self::fillHpMp($pid);
        return $up;
    }

    private static function settleOverflowExpNow($pid)
    {
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return 0;
        if (!self::ensureCharRow($pid)) return 0;
        $st = self::q(
            "SELECT z.dj AS dj,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return 0;
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return 0;
        $dbLevel = max(1, (int)$row['dj'], (int)$row['level']);
        $bag = (int)$row['bbrl'];
        $exp = isset($row['exp']) ? (string)$row['exp'] : '0';
        $iniLevel = 0;
        $ini = self::openZtIni($pid);
        if ($ini) {
            $info = $ini->getCategory('玩家信息');
            if (is_array($info)) {
                $iniLevel = isset($info['等级']) ? (int)$info['等级'] : 0;
                $iniBag = isset($info['背包容量']) ? (int)$info['背包容量'] : 0;
                if ($iniBag > $bag) $bag = $iniBag;
                $iniExp = isset($info['经验']) ? (string)$info['经验'] : '';
                if ($iniLevel > $dbLevel && $iniExp !== '') {
                    $exp = $iniExp;
                } elseif ($iniLevel === $dbLevel && $iniExp !== '' && self::compareDecimalStrings($iniExp, $exp) > 0) {
                    $exp = $iniExp;
                }
            }
        }
        $level = max($dbLevel, $iniLevel);
        $cap = self::levelCap($pid);
        $up = 0;
        // 109 转生之后不再自动升级，改在状态页点【升级】。
        $manual = (int)self::get($pid, 'zhuanzhi', '0') >= 3;
        if ($level < $cap && !$manual) {
            $need = (string)(($level + 1) * ($level + 1) * ($level + 1) * ($level + 2) + 200);
            if (self::compareDecimalStrings($exp, $need) >= 0) {
                $exp = self::subtractDecimalStrings($exp, $need);
                $level++;
                $bag += 50;
                $up = $level;
            }
        }
        if ($up <= 0) return 0;
        $minBag = 1000000 + 50 * ($level - 1);
        if ($bag < $minBag) $bag = $minBag;
        if (!self::writeLevelStores($pid, $level, $exp, $bag)) return 0;
        return $up;
    }

    /**
     * 转生后的手动升级。一次只升 1 级，经验按原来的升级公式扣。
     * 返回给页面显示的一句话。
     */
    public static function manualRankUp($pid)
    {
        $pid = (int)$pid;
        if ((int)self::get($pid, 'zhuanzhi', '0') < 3) return '还没有转生，不能这样升级。<br/>';
        if (!self::ensureCharRow($pid)) return '角色数据还没准备好。<br/>';
        $st = self::q(
            "SELECT z.dj AS dj,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return '暂时读不到等级。<br/>';
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return '暂时读不到等级。<br/>';
        $level = max(1, (int)$row['dj'], (int)$row['level']);
        $bag = (int)$row['bbrl'];
        $exp = isset($row['exp']) ? (string)$row['exp'] : '0';
        $cap = self::levelCap($pid);
        if ($level >= $cap) {
            if ($cap < 139 && (int)self::get($pid, 'zhuanzhi', '0') >= 3) {
                return '已经到119级封顶。吃【渡厄丹(119)】可以把上限解封到139级。<br/>';
            }
            return '已经到' . $cap . '级封顶了。<br/>';
        }
        $need = (string)(($level + 1) * ($level + 1) * ($level + 1) * ($level + 2) + 200);
        if (self::compareDecimalStrings($exp, $need) < 0) return '经验还不够。升级需要' . $need . '点经验。<br/>';
        $exp = self::subtractDecimalStrings($exp, $need);
        $level++;
        $bag += 50;
        $minBag = 1000000 + 50 * ($level - 1);
        if ($bag < $minBag) $bag = $minBag;
        if (!self::writeLevelStores($pid, $level, $exp, $bag)) return '升级没有写成。<br/>';
        self::fillHpMp($pid);
        return '等级+1，当前' . $level . '级。<br/>';
    }

    /**
     * 转职决定的等级上限：zhuanzhi<2 为 79，zhuanzhi>=2 为 99，转生（zhuanzhi>=3）为 119。
     * 天道飞升丹解到 109。转生封顶 119 后，渡厄丹再解到 139。
     */
    public static function levelCap($pid)
    {
        $pid = (int)$pid;
        $zz = (int)self::get($pid, 'zhuanzhi', '0');
        $base = $zz >= 3 ? 119 : ($zz >= 2 ? 99 : 79);
        $opened = (int)self::get($pid, 'level_cap', '0');
        return $opened > $base ? $opened : $base;
    }

    /**
     * 飞升丹能不能用。空字符串表示可以。拒绝时不消耗丹药。
     * 109：上限或人物等级已经到 99。119：上限已经到 109。139：已经转生，上限到了 119。
     */
    public static function levelCapPillDeny($pid, $to)
    {
        $pid = (int)$pid;
        $to = (int)$to;
        if ($to !== 109 && $to !== 119 && $to !== 139) return '这颗丹药暂时不能使用！';
        $cap = self::levelCap($pid);
        if ($cap >= $to) return '你的等级上限已经解开到' . $cap . '级，不必再用这颗丹药！';
        if ($to === 109 && $cap < 99 && self::shownLevel($pid) < 99) return '等级上限还没到99级，现在用不了天道飞升丹！';
        if ($to === 119 && $cap < 109) return '需要先把等级上限解开到109级，才能使用渡厄丹！';
        if ($to === 139 && (int)self::get($pid, 'zhuanzhi', '0') < 3) return '需要先完成转生。转生后等级上限是119，再到119级才能吃渡厄丹解封到139级！';
        if ($to === 139 && $cap < 119) return '等级上限还没到119级，现在用不了渡厄丹！';
        return '';
    }

    /** 解开等级上限。条件不满时返回 false，不写 player_kv。 */
    public static function raiseLevelCap($pid, $to)
    {
        if (self::levelCapPillDeny($pid, $to) !== '') return false;
        $to = (int)$to;
        $pid = (int)$pid;
        self::set($pid, 'level_cap', (string)$to);
        if (self::levelCap($pid) < $to) return false;
        self::writeOpenedCap($pid, $to);
        $sheng = self::settleOverflowExp($pid);
        return $sheng > 0 ? $sheng : true;
    }

    /** 人物当前等级。角色表、旧等级和状态页取最高的一份。 */
    private static function shownLevel($pid)
    {
        $pid = (int)$pid;
        $lv = 0;
        $ch = self::char($pid);
        if ($ch && isset($ch['level'])) $lv = (int)$ch['level'];
        $st = self::q('SELECT dj FROM all_zt WHERE wjid=? LIMIT 1', 'i', array($pid));
        if ($st) {
            $r = $st->get_result()->fetch_assoc();
            $st->close();
            if ($r && (int)$r['dj'] > $lv) $lv = (int)$r['dj'];
        }
        $ini = self::openZtIni($pid);
        if ($ini) {
            $n = (int)$ini->getItem('玩家信息', '等级');
            if ($n > $lv) $lv = $n;
        }
        return $lv;
    }

    /** 战斗页读的解封档。丹药解开后写成 109、119 或 139，不再留着默认的 159。 */
    private static function writeOpenedCap($pid, $to)
    {
        if (!class_exists('iniFile', false)) class_exists('iniFile');
        if (!class_exists('iniFile', false)) return;
        if (!class_exists('DbIniStore', false)) class_exists('DbIniStore');
        $file = 'ache/' . (int)$pid . '/jfdj.ini';
        if (class_exists('DbIniStore', false) && !DbIniStore::fileExists($file)) {
            DbIniStore::filePutContents($file, "[玩家等级上限]\n上限=" . (int)$to . "\n");
            return;
        }
        $ini = new iniFile($file);
        $ini->updItem('玩家等级上限', array('上限' => (int)$to));
    }

    /**
     * 直接升 N 级（不靠经验），同步背包容量等写等级的逻辑。
     * 返回升级后的等级；失败返回 false。
     */
    public static function addLevels($pid, $n = 1)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid) || $n <= 0) return false;
        if (!self::ensureCharRow($pid)) return false;
        $st = self::q(
            "SELECT z.dj AS legacy_level,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return false;
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return false;
        $iniLevel = 0;
        $iniExp = null;
        $iniBag = 0;
        $ini = self::openZtIni($pid);
        if ($ini) {
            $info = $ini->getCategory('玩家信息');
            if (is_array($info)) {
                $iniLevel = isset($info['等级']) ? (int)$info['等级'] : 0;
                if (isset($info['经验'])) $iniExp = (string)$info['经验'];
                $iniBag = isset($info['背包容量']) ? (int)$info['背包容量'] : 0;
            }
        }
        $level = max(1, (int)$row['legacy_level'], (int)$row['level'], $iniLevel);
        $bag = (int)$row['bbrl'];
        if ($iniBag > $bag) $bag = $iniBag;
        if ($iniLevel > (int)$row['level'] && $iniLevel >= (int)$row['legacy_level'] && $iniExp !== null) {
            $exp = $iniExp;
        } else {
            $exp = isset($row['exp']) ? (string)$row['exp'] : '0';
        }
        $level += $n;
        $bag += 50 * $n;
        $minBag = 1000000 + 50 * ($level - 1);
        if ($bag < $minBag) $bag = $minBag;
        if (!self::writeLevelStores($pid, $level, $exp, $bag)) return false;
        self::fillHpMp($pid);
        return $level;
    }

    /**
     * 直接写共享数据库：经验保存在 player_char，等级/背包容量同步到 all_zt 和状态页缓存。
     * $maxLevelUps=1 用于保留新手任务“一次奖励最多升一级”的旧规则；0 表示不限。
     * 返回升级后的等级；没有升级返回 0；失败返回 false。
     */
    public static function addExp($pid, $n, $maxLevelUps = 0, $discardRemainderOnLevelUp = false)
    {
        $pid = (int)$pid;
        $n = preg_replace('/\D/', '', (string)$n);
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid) || $n === '' || $n === '0') return 0;
        if (!self::ensureCharRow($pid)) return false;
        if (class_exists(\Hxxy\Player\BagService::class, true)) {
            $jing = \Hxxy\Player\BagService::kai()->faJingYanXian($pid, $n, (int)$maxLevelUps, (bool)$discardRemainderOnLevelUp);
            if (!$jing['ok']) return false;
            $ini = self::openZtIni($pid);
            if ($ini) {
                $ini->updItem('玩家信息', array('等级' => (int)$jing['level'], '经验' => (string)$jing['exp'], '背包容量' => (int)$jing['bag']));
            }
            if (class_exists('DbIniStore', false)) {
                DbIniStore::unlinkPath('ache/' . $pid . '/ztt.ini');
                DbIniStore::unlinkPath(hxxy_wan() . '/fqxy/ache/' . $pid . '/ztt.ini');
            }
            if ((int)$jing['up']) self::fillHpMp($pid);
            return (int)$jing['up'];
        }

        $st = self::q(
            "SELECT z.dj AS legacy_level,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return false;
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return false;

        $iniLevel = 0;
        $iniExp = null;
        $ini = self::openZtIni($pid);
        if ($ini) {
            $info = $ini->getCategory('玩家信息');
            if (is_array($info)) {
                $iniLevel = isset($info['等级']) ? (int)$info['等级'] : 0;
                if (isset($info['经验'])) $iniExp = (string)$info['经验'];
                $iniBag = isset($info['背包容量']) ? (int)$info['背包容量'] : 0;
            } else {
                $iniBag = 0;
            }
        } else {
            $iniBag = 0;
        }
        $level = max(1, (int)$row['legacy_level'], (int)$row['level'], $iniLevel);
        $bag = (int)$row['bbrl'];
        if ($iniBag > $bag) $bag = $iniBag;
        // 以当前最高等级那一份经验为准，避免状态页和角色表各记各的。
        if ($iniLevel > (int)$row['level'] && $iniLevel >= (int)$row['legacy_level'] && $iniExp !== null) {
            $curExp = $iniExp;
        } else {
            $curExp = isset($row['exp']) ? (string)$row['exp'] : '0';
        }
        $exp = self::addDecimalStrings($curExp, $n);
        $up = 0; $levels = 0;
        $cap = self::levelCap($pid);
        $manual = (int)self::get($pid, 'zhuanzhi', '0') >= 3;
        while (!$manual && $level < $cap && ($maxLevelUps <= 0 || $levels < (int)$maxLevelUps)) {
            $need = (string)(($level + 1) * ($level + 1) * ($level + 1) * ($level + 2) + 200);
            if (self::compareDecimalStrings($exp, $need) < 0) break;
            $exp = self::subtractDecimalStrings($exp, $need);
            $level++; $bag += 50; $levels++; $up = $level;
            if ($discardRemainderOnLevelUp) { $exp = '0'; break; }
        }

        if (!self::writeLevelStores($pid, $level, $exp, $bag)) return false;
        if ($up) self::fillHpMp($pid);
        return $up;
    }

    /**
     * 批量使用经验类物品：等价于“连续使用 $uses 次、每次 $perUse 经验、每次最多升 1 级”，
     * 但只在最后写一次库。供 ItemBatchUse 用，避免批量使用时循环调用 addExp 产生 N 次 SQL。
     * 返回最终等级（有升级）；没有升级返回 0；失败返回 false。
     */
    public static function addExpRepeated($pid, $perUse, $uses)
    {
        $pid = (int)$pid;
        $perUse = preg_replace('/\D/', '', (string)$perUse);
        $uses = (int)$uses;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid) || $perUse === '' || $perUse === '0' || $uses <= 0) return 0;
        if (!self::ensureCharRow($pid)) return false;

        $st = self::q(
            "SELECT z.dj AS legacy_level,z.bbrl,pc.level,pc.exp
             FROM all_zt z INNER JOIN player_char pc ON pc.player_id=z.wjid
             WHERE z.wjid=? LIMIT 1",
            'i', array($pid)
        );
        if (!$st) return false;
        $row = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$row) return false;

        $iniLevel = 0;
        $iniExp = null;
        $iniBag = 0;
        $ini = self::openZtIni($pid);
        if ($ini) {
            $info = $ini->getCategory('玩家信息');
            if (is_array($info)) {
                $iniLevel = isset($info['等级']) ? (int)$info['等级'] : 0;
                if (isset($info['经验'])) $iniExp = (string)$info['经验'];
                $iniBag = isset($info['背包容量']) ? (int)$info['背包容量'] : 0;
            }
        }
        $level = max(1, (int)$row['legacy_level'], (int)$row['level'], $iniLevel);
        $bag = (int)$row['bbrl'];
        if ($iniBag > $bag) $bag = $iniBag;
        if ($iniLevel > (int)$row['level'] && $iniLevel >= (int)$row['legacy_level'] && $iniExp !== null) {
            $exp = $iniExp;
        } else {
            $exp = isset($row['exp']) ? (string)$row['exp'] : '0';
        }

        $cap = self::levelCap($pid);
        $up = 0;
        $manual = (int)self::get($pid, 'zhuanzhi', '0') >= 3;
        for ($i = 0; $i < $uses; $i++) {
            $exp = self::addDecimalStrings($exp, $perUse);
            if ($manual || $level >= $cap) continue; // 转生后经验照加，等级只在状态页手动升
            $need = (string)(($level + 1) * ($level + 1) * ($level + 1) * ($level + 2) + 200);
            if (self::compareDecimalStrings($exp, $need) >= 0) {
                $level++;
                $bag += 50;
                $exp = '0'; // 一次最多升 1 级，余数丢弃（与 QuestDb::giveExp 一致）
                $up = $level;
            }
        }

        if (!self::writeLevelStores($pid, $level, $exp, $bag)) return false;
        if ($up) self::fillHpMp($pid);
        return $up;
    }

    /**
     * 按当前等级重新计算属性，并把生命、内力补满。
     * 上限在 ztt「血」「蓝」，当前值写回 zt「红」「蓝」。
     */
    public static function fillHpMp($pid)
    {
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId((int) $pid)) return false;
        $play = hxxy_play();
        if (!is_dir($play)) return false;
        if (!class_exists('DbIniStore', false)) {
            class_exists('DbIniStore');
        }
        $cwd = getcwd();
        $saved = array();
        foreach (array('wjid', 'wjxx', 'wjxx1', 'iniFile', 'npcc', 'inina', 'path', 'file', 'ininame') as $g) {
            $saved[$g] = array_key_exists($g, $GLOBALS) ? $GLOBALS[$g] : null;
        }
        $GLOBALS['wjid'] = $pid;
        global $wjid, $wjxx1, $iniFile;
        $wjid = $pid;
        chdir($play);
        include $play . '/Battle/ztt.php';
        $hp = (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['血'])) ? (int)$wjxx1['血'] : 0;
        $mp = (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['蓝'])) ? (int)$wjxx1['蓝'] : 0;
        include $play . '/State/zt_ini.php';
        if ($hp < 1 || $mp < 1) {
            $info = (isset($iniFile) && is_object($iniFile)) ? $iniFile->getCategory('玩家信息') : array();
            $lv = (is_array($info) && isset($info['等级'])) ? max(1, (int)$info['等级']) : 1;
            if ($hp < 1) $hp = ($lv + 15) * ($lv + 15) * 2;
            if ($mp < 1) $mp = (int)ceil(($lv + 30) * ($lv + 20) / 4);
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $iniFile->updItem('玩家信息', array('红' => $hp, '蓝' => $mp));
        }
        $st = self::q("UPDATE player_char SET hp=?,mp=?,hp_max=?,mp_max=? WHERE player_id=?", 'iiiii', array($hp, $mp, $hp, $mp, $pid));
        if ($st) $st->close();
        if ($cwd) chdir($cwd);
        foreach ($saved as $g => $v) {
            if ($v === null) {
                if (array_key_exists($g, $GLOBALS) && $g !== 'wjid') unset($GLOBALS[$g]);
            } else {
                $GLOBALS[$g] = $v;
            }
        }
        if (isset($saved['wjid']) && $saved['wjid'] !== null) {
            $GLOBALS['wjid'] = $saved['wjid'];
        }
        return $hp > 0;
    }

    /** 银两唯一写入共享 all_yl；player_char.silver_bag 只作查询镜像。 */
    public static function addSilver($pid, $n)
    {
        require_once __DIR__ . '/CurrencyDb.php';
        return \Hxxy\Player\BagService::kai()->legacyAdjust((int)$pid, (string)$n, 'bag') !== false;
    }
}
