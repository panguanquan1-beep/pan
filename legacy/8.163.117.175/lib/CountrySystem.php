<?php
/**
 * 国家系统（新版，独立于旧帮派国战）
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/CurrencyDb.php';
if (!class_exists('iniFile', false)) {
    $__ini = dirname(__DIR__) . '/fqxy/class/iniclass.php';
    if (is_file($__ini)) require_once $__ini;
}

class CountrySystem
{
    const TOKEN_ID      = 11104; // 玄铁令
    const PACK_ID       = 535419; // 城镇资源礼包
    const GEM_ID        = 535420; // 宝石
    const DRAGON_ID     = 535421; // 黑龙珠
    const GOLD_BEAN_ID  = 9322;   // 金豆
    const JINLONG_ID    = 9540;   // 金龙之息
    const CRYSTAL_ID    = 11130;
    const WOOD_ID       = 11194;
    const STONE_ID      = 11193;
    const GLAZE_ID      = 11375;
    const MONSTER_ID    = 32050;  // 国家神兽
    const WAR_DTX       = 74;     // 攻城战场入口通道
    const WAR_DTY       = 26;
    const NPC_BASE      = 32001;

    private static $done = false;
    private static $mats = array(
        'gem'     => array('id' => 535420, 'name' => '〖宝石〗',   'rep' => 35),
        'crystal' => array('id' => 11130,  'name' => '〖水晶〗',   'rep' => 35),
        'glaze'   => array('id' => 11375,  'name' => '【琉璃】',   'rep' => 35),
        'wood'    => array('id' => 11194,  'name' => '〖木头〗',   'rep' => 15),
        'stone'   => array('id' => 11193,  'name' => '〖石头〗',   'rep' => 15),
    );

    /** 设施成本：银两为“亿”的整数，由 silverYi 转真实数值 */
    private static $costs = array(
        'flag' => array(
            1 => array('yi' => 100,  'gem' => 0,   'crystal' => 0, 'glaze' => 0, 'wood' => 30,  'stone' => 30),
            2 => array('yi' => 300,  'gem' => 0,   'crystal' => 0, 'glaze' => 0, 'wood' => 80,  'stone' => 80),
            3 => array('yi' => 800,  'gem' => 0,   'crystal' => 0, 'glaze' => 0, 'wood' => 200, 'stone' => 200),
            4 => array('yi' => 1600, 'gem' => 0,   'crystal' => 0, 'glaze' => 0, 'wood' => 400, 'stone' => 400),
            5 => array('yi' => 3200, 'gem' => 0,   'crystal' => 0, 'glaze' => 0, 'wood' => 600, 'stone' => 600),
        ),
        'statue' => array(
            1 => array('yi' => 500,  'gem' => 80,   'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 100),
            2 => array('yi' => 1500, 'gem' => 300,  'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 300),
            3 => array('yi' => 3000, 'gem' => 800,  'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 800),
            4 => array('yi' => 5000, 'gem' => 1600, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 1600),
            5 => array('yi' => 6400, 'gem' => 2600, 'crystal' => 0, 'glaze' => 0, 'wood' => 0, 'stone' => 2600),
        ),
        'shield' => array(
            1 => array('yi' => 300,  'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 80,  'stone' => 80),
            2 => array('yi' => 800,  'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 200, 'stone' => 200),
            3 => array('yi' => 1600, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 350, 'stone' => 350),
            4 => array('yi' => 2400, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 450, 'stone' => 450),
            5 => array('yi' => 3200, 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => 600, 'stone' => 600),
        ),
    );

    private static $forts = array(
        'fort_red'    => array('name' => '红色广场', 'hp' => 500000,    'yi' => 500,  'wood' => 100, 'stone' => 100),
        'fort_orange' => array('name' => '橙色广场', 'hp' => 1000000,   'yi' => 1000, 'wood' => 200, 'stone' => 200),
        'fort_yellow' => array('name' => '黄色广场', 'hp' => 1800000,   'yi' => 2000, 'wood' => 350, 'stone' => 350),
        'fort_green'  => array('name' => '绿色广场', 'hp' => 3000000,   'yi' => 3500, 'wood' => 500, 'stone' => 500),
        'fort_blue'   => array('name' => '蓝色广场', 'hp' => 5000000,   'yi' => 5000, 'wood' => 800, 'stone' => 800),
    );

    public static function db()
    {
        return ItemDb::conn();
    }

    public static function exec($sql, $types = '', $params = array())
    {
        $st = self::db()->prepare($sql);
        if (!$st) { error_log('CountrySystem prepare: ' . self::db()->error . ' / ' . $sql); return false; }
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) { $refs[] = &$params[$i]; }
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        $ok = $st->execute();
        if (!$ok) error_log('CountrySystem execute: ' . $st->error . ' / ' . $sql);
        $st->close();
        return $ok;
    }

    public static function one($sql, $types = '', $params = array())
    {
        $st = self::db()->prepare($sql);
        if (!$st) return null;
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) { $refs[] = &$params[$i]; }
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        return $r;
    }

    private static function rows($sql, $types = '', $params = array())
    {
        $st = self::db()->prepare($sql);
        if (!$st) return array();
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) { $refs[] = &$params[$i]; }
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        $st->execute();
        $res = $st->get_result();
        $out = array();
        while ($r = $res->fetch_assoc()) $out[] = $r;
        $st->close();
        return $out;
    }

    public static function ensure()
    {
        if (self::$done) return true;
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'schema_country';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            self::$done = true;
            return true;
        }
        $db = self::db();
        if (class_exists('PatchFlag', false) && $db && PatchFlag::has($db, $flag)) {
            self::$done = true;
            return true;
        }
        $r = $db->query("SHOW TABLES LIKE 'country_nation'");
        if ($r && $r->num_rows > 0) {
            if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
            self::$done = true;
            return true;
        }
        $sqls = array(
            "CREATE TABLE IF NOT EXISTS country_nation (
                id INT NOT NULL AUTO_INCREMENT,
                name VARCHAR(32) NOT NULL,
                monarch_id INT NOT NULL DEFAULT 0,
                vice_id INT NOT NULL DEFAULT 0,
                legion_id INT NOT NULL DEFAULT 0,
                level INT NOT NULL DEFAULT 1,
                silver DECIMAL(30,0) NOT NULL DEFAULT 0,
                gem BIGINT NOT NULL DEFAULT 0,
                crystal BIGINT NOT NULL DEFAULT 0,
                wood BIGINT NOT NULL DEFAULT 0,
                stone BIGINT NOT NULL DEFAULT 0,
                glaze BIGINT NOT NULL DEFAULT 0,
                reputation BIGINT NOT NULL DEFAULT 0,
                flag_lv TINYINT NOT NULL DEFAULT 0,
                statue_lv TINYINT NOT NULL DEFAULT 0,
                shield_lv TINYINT NOT NULL DEFAULT 0,
                fort_red TINYINT NOT NULL DEFAULT 0,
                fort_orange TINYINT NOT NULL DEFAULT 0,
                fort_yellow TINYINT NOT NULL DEFAULT 0,
                fort_green TINYINT NOT NULL DEFAULT 0,
                fort_blue TINYINT NOT NULL DEFAULT 0,
                fountain TINYINT NOT NULL DEFAULT 1,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uniq_name (name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_member (
                player_id INT NOT NULL,
                country_id INT NOT NULL,
                role VARCHAR(12) NOT NULL DEFAULT 'member',
                joined_at DATETIME NOT NULL,
                PRIMARY KEY (player_id),
                KEY idx_country (country_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_buff (
                player_id INT NOT NULL,
                kind VARCHAR(24) NOT NULL,
                expires_at INT NOT NULL DEFAULT 0,
                value INT NOT NULL DEFAULT 0,
                PRIMARY KEY (player_id, kind)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_train (
                player_id INT NOT NULL,
                hp_pts INT NOT NULL DEFAULT 0,
                def_pts INT NOT NULL DEFAULT 0,
                atk_pts INT NOT NULL DEFAULT 0,
                matk_pts INT NOT NULL DEFAULT 0,
                PRIMARY KEY (player_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_claim (
                player_id INT NOT NULL,
                kind VARCHAR(32) NOT NULL,
                day CHAR(8) NOT NULL,
                PRIMARY KEY (player_id, kind, day)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_task (
                player_id INT NOT NULL,
                day CHAR(8) NOT NULL,
                progress INT NOT NULL DEFAULT 0,
                target INT NOT NULL DEFAULT 5,
                claimed TINYINT NOT NULL DEFAULT 0,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (player_id, day)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_war_city (
                id INT NOT NULL,
                name VARCHAR(16) NOT NULL,
                weekday TINYINT NOT NULL,
                owner_country_id INT NOT NULL DEFAULT 0,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_war_apply (
                id INT NOT NULL AUTO_INCREMENT,
                city_id INT NOT NULL,
                country_id INT NOT NULL,
                side VARCHAR(8) NOT NULL,
                week_key VARCHAR(10) NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uniq_apply (city_id, country_id, side, week_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS country_war_reward (
                country_id INT NOT NULL,
                week_key VARCHAR(10) NOT NULL,
                claimed TINYINT NOT NULL DEFAULT 0,
                PRIMARY KEY (country_id, week_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        foreach ($sqls as $sql) {
            if (!$db->query($sql)) error_log('CountrySystem DDL: ' . $db->error . ' / ' . $sql);
        }
        $cities = array(
            1 => array('宝象国', 2),
            2 => array('乌鸡国', 3),
            3 => array('车迟国', 4),
            4 => array('女儿国', 5),
            5 => array('祭赛国', 6),
        );
        foreach ($cities as $id => $c) {
            self::exec("INSERT IGNORE INTO country_war_city (id,name,weekday,owner_country_id) VALUES (?,?,?,0)", 'isi', array($id, $c[0], $c[1]));
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        self::$done = true;
        return true;
    }

    public static function playerName($pid)
    {
        $r = self::one("SELECT name FROM player_char WHERE player_id=?", 'i', array((int)$pid));
        return $r ? $r['name'] : ('玩家' . (int)$pid);
    }

    public static function myCountry($pid)
    {
        self::ensure();
        $r = self::one("SELECT n.*, m.role FROM country_member m JOIN country_nation n ON n.id=m.country_id WHERE m.player_id=? LIMIT 1", 'i', array((int)$pid));
        return $r ? $r : null;
    }

    public static function hasPortal($pid)
    {
        $c = self::myCountry($pid);
        return $c ? true : false;
    }

    public static function countryById($cid)
    {
        self::ensure();
        return self::one("SELECT * FROM country_nation WHERE id=? LIMIT 1", 'i', array((int)$cid));
    }

    public static function countryName($cid)
    {
        if ((int)$cid <= 0) return '';
        $c = self::countryById($cid);
        return $c ? $c['name'] : '';
    }

    public static function roleName($role)
    {
        if ($role === 'monarch') return '君主';
        if ($role === 'vice') return '副君主';
        if ($role === 'legion') return '军团长';
        return '国民';
    }

    public static function memberCount($cid)
    {
        $r = self::one("SELECT COUNT(*) AS n FROM country_member WHERE country_id=?", 'i', array((int)$cid));
        return $r ? (int)$r['n'] : 0;
    }

    public static function members($cid)
    {
        return self::rows("SELECT m.player_id, m.role, p.name, p.level FROM country_member m LEFT JOIN player_char p ON p.player_id=m.player_id WHERE m.country_id=? ORDER BY FIELD(m.role,'monarch','vice','legion','member'), m.joined_at", 'i', array((int)$cid));
    }

    public static function maxMembers($cid)
    {
        $c = self::countryById($cid);
        $lv = $c ? (int)$c['level'] : 1;
        return 60 + $lv * 20;
    }

    public static function createCountry($pid, $name = '')
    {
        self::ensure();
        if (self::myCountry($pid)) return array(false, '你已经有国家了。');
        $name = trim($name);
        if ($name === '') $name = self::playerName($pid) . '国';
        $name = preg_replace('/[^\x{4e00}-\x{9fa5}A-Za-z0-9]/u', '', $name);
        if ($name === '') $name = '无名国';
        if (function_exists('mb_substr')) $name = mb_substr($name, 0, 12, 'UTF-8');
        if (strlen($name) > 32) $name = substr($name, 0, 32);

        $have = ItemDb::qty($pid, self::TOKEN_ID, 'bag');
        if ($have < 50) {
            return array(false, '建立国家需要递交50个玄铁令，你当前只有' . $have . '个。玄铁令可在兵马俑坑(4,4)【兵马大元帅】处击杀获得。');
        }
        if (ItemDb::consume($pid, self::TOKEN_ID, 50, 'country_found', (string)$pid) === false) {
            return array(false, '玄铁令扣除失败，请稍后再试。');
        }
        $base = $name;
        $n = 1;
        while (self::one("SELECT id FROM country_nation WHERE name=?", 's', array($name))) {
            $n++;
            $name = $base . $n;
        }
        $now = date('Y-m-d H:i:s');
        $ok = self::exec("INSERT INTO country_nation (name,monarch_id,created_at) VALUES (?,?,?)", 'sis', array($name, (int)$pid, $now));
        if (!$ok) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, self::TOKEN_ID, 50, 'country_found_refund', (string)$pid);
            return array(false, '国家建立失败，玄铁令已退回。');
        }
        $cid = (int)self::db()->insert_id;
        if (!self::exec("INSERT INTO country_member (player_id,country_id,role,joined_at) VALUES (?,?,?,?)", 'iiss', array((int)$pid, $cid, 'monarch', $now))) {
            self::exec("DELETE FROM country_nation WHERE id=?", 'i', array($cid));
            \Hxxy\Player\BagService::kai()->legacyGive($pid, self::TOKEN_ID, 50, 'country_found_refund', (string)$pid);
            return array(false, '国家成员登记失败，玄铁令已退回。');
        }
        return array(true, '建国成功！国名：' . $name . '。玄武大街已开启【国家领地入口】。');
    }

    public static function joinCountry($pid, $cid)
    {
        self::ensure();
        if (self::myCountry($pid)) return array(false, '你已经有国家了。');
        $c = self::countryById($cid);
        if (!$c) return array(false, '该国不存在。');
        if (self::memberCount($cid) >= self::maxMembers($cid)) return array(false, '该国国民已满。');
        $ok = self::exec("INSERT INTO country_member (player_id,country_id,role,joined_at) VALUES (?,?,?,?)", 'iiss', array((int)$pid, (int)$cid, 'member', date('Y-m-d H:i:s')));
        if (!$ok) return array(false, '加入失败，请稍后再试。');
        return array(true, '你已加入【' . $c['name'] . '】。');
    }

    public static function countries()
    {
        self::ensure();
        return self::rows("SELECT id,name,level,monarch_id,created_at FROM country_nation ORDER BY id");
    }

    public static function appoint($pid, $role, $targetPid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if ($c['role'] !== 'monarch') return array(false, '只有君主可以任命官员。');
        $targetPid = (int)$targetPid;
        if ($targetPid <= 0 || $targetPid === (int)$pid) return array(false, '请选择其他国民。');
        if ($role !== 'vice' && $role !== 'legion') return array(false, '职位不正确。');
        $t = self::one("SELECT player_id,role FROM country_member WHERE player_id=? AND country_id=?", 'ii', array($targetPid, (int)$c['id']));
        if (!$t) return array(false, '该玩家不是本国国民。');
        $field = $role === 'vice' ? 'vice_id' : 'legion_id';
        $old = (int)$c[$field];
        if ($old > 0) {
            self::exec("UPDATE country_member SET role='member' WHERE player_id=? AND country_id=?", 'ii', array($old, (int)$c['id']));
        }
        self::exec("UPDATE country_member SET role=? WHERE player_id=? AND country_id=?", 'sii', array($role, $targetPid, (int)$c['id']));
        self::exec("UPDATE country_nation SET $field=? WHERE id=?", 'ii', array($targetPid, (int)$c['id']));
        return array(true, '已任命【' . self::playerName($targetPid) . '】为' . self::roleName($role) . '。');
    }

    public static function materialInfo($key)
    {
        return isset(self::$mats[$key]) ? self::$mats[$key] : null;
    }

    public static function materials()
    {
        return self::$mats;
    }

    public static function donateItem($pid, $key, $n)
    {
        $n = max(1, (int)$n);
        if ($n > 10000000) return array(false, '单次批量捐献数量过大，请分次捐献。');
        $m = self::materialInfo($key);
        if (!$m) return array(false, '捐献材料不存在。');
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $qty = ItemDb::qty($pid, $m['id'], 'bag');
        if ($qty < $n) return array(false, '背包中的' . $m['name'] . '不足。');
        if (ItemDb::consume($pid, $m['id'], $n, 'country_donate', (string)$pid) === false) return array(false, '扣除材料失败。');
        $ok = self::exec("UPDATE country_nation SET $key=$key+?, reputation=reputation+? WHERE id=?", 'iii', array($n, $n * (int)$m['rep'], (int)$c['id']));
        if (!$ok) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $m['id'], $n, 'country_donate_refund', (string)$pid);
            return array(false, '捐献失败，材料已退回。');
        }
        return array(true, '已捐献' . $m['name'] . ' x' . $n . '，获得国家声望 ' . ($n * (int)$m['rep']) . ' 点。');
    }

    public static function donateSilver($pid, $times)
    {
        $times = max(1, (int)$times);
        if ($times > 10000000) return array(false, '单次批量捐献次数过大，请分次捐献。');
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $amount = self::mulDigits('15000000000', $times);
        $bal = \Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag');
        if (self::cmpDigits($bal, $amount) < 0) return array(false, '背包银两不足，需要 ' . self::fmtSilver($amount) . '。');
        if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $amount, 'bag') === false) return array(false, '银两扣除失败。');
        $ok = self::exec("UPDATE country_nation SET silver=silver+?, reputation=reputation+? WHERE id=?", 'sii', array($amount, $times, (int)$c['id']));
        if (!$ok) {
            \Hxxy\Player\BagService::kai()->legacyAdjust($pid, $amount, 'bag');
            return array(false, '捐献失败，银两已退回。');
        }
        return array(true, '已捐献 ' . self::fmtSilver($amount) . '，获得国家声望 ' . $times . ' 点。');
    }

    private static function mulDigits($a, $m)
    {
        $a = preg_replace('/\D/', '', (string)$a);
        $m = max(0, (int)$m);
        if ($m === 0 || $a === '') return '0';
        $carry = 0; $out = '';
        for ($i = strlen($a) - 1; $i >= 0; $i--) {
            $p = (int)$a[$i] * $m + $carry;
            $out = ($p % 10) . $out;
            $carry = (int)($p / 10);
        }
        while ($carry > 0) {
            $out = ($carry % 10) . $out;
            $carry = (int)($carry / 10);
        }
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }

    private static function addDigits($a, $b)
    {
        $a = preg_replace('/\D/', '', (string)$a); $b = preg_replace('/\D/', '', (string)$b);
        $i = strlen($a) - 1; $j = strlen($b) - 1; $carry = 0; $out = '';
        while ($i >= 0 || $j >= 0 || $carry) {
            $x = $i >= 0 ? (int)$a[$i--] : 0; $y = $j >= 0 ? (int)$b[$j--] : 0;
            $s = $x + $y + $carry; $out = ($s % 10) . $out; $carry = (int)($s / 10);
        }
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }
    private static function consumeAny($pid, $item, $n, $reason)
    {
        $pid = (int)$pid; $item = (int)$item; $left = (int)$n;
        if ($pid <= 0 || $item <= 0 || $left <= 0) return false;
        while ($left > 0) {
            $r = self::one("SELECT id,qty FROM player_item WHERE player_id=? AND location='bag' AND item_id=? AND qty>0 AND locked=0 ORDER BY id LIMIT 1", 'ii', array($pid, $item));
            if (!$r) return false;
            $take = min((int)$r['qty'], $left);
            if (ItemDb::consumeRow($pid, (int)$r['id'], $take, $reason, (string)$pid) === false) return false;
            $left -= $take;
        }
        return true;
    }

    public static function cmpDigits($a, $b)
    {
        $a = preg_replace('/\D/', '', (string)$a); $b = preg_replace('/\D/', '', (string)$b);
        $a = ltrim($a, '0'); $b = ltrim($b, '0');
        if ($a === '') $a = '0'; if ($b === '') $b = '0';
        if (strlen($a) !== strlen($b)) return strlen($a) < strlen($b) ? -1 : 1;
        return strcmp($a, $b) < 0 ? -1 : (strcmp($a, $b) > 0 ? 1 : 0);
    }
    public static function fmtSilver($v)
    {
        $v = preg_replace('/\D/', '', (string)$v);
        if ($v === '') $v = '0';
        $len = strlen($v);
        if ($len <= 8) return $v . '两';
        $yi = substr($v, 0, $len - 8);
        $tail = substr($v, -8);
        $tail = rtrim($tail, '0');
        if ($tail === '') return $yi . '亿两';
        return $yi . '亿' . $tail . '两';
    }

    public static function fortTier($country)
    {
        $keys = array_keys(self::$forts);
        $tier = 0;
        foreach ($keys as $k) {
            if ((int)$country[$k] > 0) $tier++;
            else break;
        }
        return $tier;
    }

    public static function fortNextKey($country)
    {
        $keys = array_keys(self::$forts);
        $tier = self::fortTier($country);
        return $tier < count($keys) ? $keys[$tier] : '';
    }

    public static function facilityLevel($country, $key)
    {
        if ($key === 'flag') return (int)$country['flag_lv'];
        if ($key === 'statue') return (int)$country['statue_lv'];
        if ($key === 'shield') return (int)$country['shield_lv'];
        if (isset(self::$forts[$key])) return (int)$country[$key];
        return 0;
    }

    public static function facilityEffect($key, $lv)
    {
        $lv = (int)$lv;
        if ($key === 'flag') {
            $vals = array(0, 200, 500, 800, 1200, 1700);
            return $lv > 0 ? ('领取祝福后1小时内冰/火/雷攻 +' . $vals[min(5, $lv)]) : '尚未安放';
        }
        if ($key === 'statue') {
            $vals = array(0 => array(0, 0), 1 => array(80000, 68000), 2 => array(240000, 204000), 3 => array(560000, 476000), 4 => array(960000, 816000), 5 => array(1600000, 1360000));
            if ($lv <= 0) return '尚未安放';
            return '国民永久物攻 +' . $vals[$lv][0] . '，魔攻 +' . $vals[$lv][1];
        }
        if ($key === 'shield') {
            $vals = array(0, 100000, 300000, 700000, 1200000, 2000000);
            return $lv > 0 ? ('国民永久防御 +' . $vals[min(5, $lv)]) : '尚未安放';
        }
        if (isset(self::$forts[$key])) {
            return $lv > 0 ? ('国民永久HP +' . self::$forts[$key]['hp']) : '尚未建设';
        }
        return '';
    }

    public static function facilityCost($key, $nextLv)
    {
        if ($key === 'flag' || $key === 'statue' || $key === 'shield') {
            return isset(self::$costs[$key][$nextLv]) ? self::$costs[$key][$nextLv] : null;
        }
        if (isset(self::$forts[$key])) {
            $f = self::$forts[$key];
            return array('yi' => $f['yi'], 'gem' => 0, 'crystal' => 0, 'glaze' => 0, 'wood' => $f['wood'], 'stone' => $f['stone']);
        }
        return null;
    }

    public static function costText($cost)
    {
        if (!$cost) return '已满级';
        $parts = array();
        if ((int)$cost['yi'] > 0) $parts[] = self::fmtSilver($cost['yi'] . '00000000');
        $names = array('gem' => '宝石', 'crystal' => '水晶', 'glaze' => '琉璃', 'wood' => '木头', 'stone' => '石头');
        foreach ($names as $k => $n) {
            if (!empty($cost[$k])) $parts[] = $n . ' x' . (int)$cost[$k];
        }
        return implode('、', $parts);
    }

    public static function upgradeFacility($pid, $key)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if ($c['role'] !== 'monarch') return array(false, '只有君主可以升级国家设施。');
        $lv = self::facilityLevel($c, $key);
        if ($key === 'flag' || $key === 'statue' || $key === 'shield') {
            if ($lv >= 5) return array(false, '该设施已满级。');
        } elseif (isset(self::$forts[$key])) {
            $nextKey = self::fortNextKey($c);
            if ($nextKey === '') return array(false, '操场已经全部建成。');
            if ($key !== $nextKey) return array(false, '操场必须逐级建设，当前应先建设' . self::$forts[$nextKey]['name'] . '。');
            $lv = 0;
        } else return array(false, '设施不存在。');
        $next = $lv + 1;
        $cost = self::facilityCost($key, $next);
        if (!$cost) return array(false, '升级数据异常。');
        $needSilver = $cost['yi'] . '00000000';
        foreach (array('gem', 'crystal', 'glaze', 'wood', 'stone') as $matKey) {
            if (!empty($cost[$matKey]) && (int)$c[$matKey] < (int)$cost[$matKey]) {
                return array(false, '国家资源不足：' . self::materialInfo($matKey)['name'] . ' 需要 ' . (int)$cost[$matKey] . '，现有 ' . (int)$c[$matKey] . '。');
            }
        }
        if (self::cmpDigits($c['silver'], $needSilver) < 0) {
            return array(false, '国家银两不足：需要 ' . self::fmtSilver($needSilver) . '，现有 ' . self::fmtSilver($c['silver']) . '。');
        }
        $sets = array('silver=silver-?');
        $params = array($needSilver);
        $types = 's';
        foreach (array('gem', 'crystal', 'glaze', 'wood', 'stone') as $matKey) {
            if (!empty($cost[$matKey])) {
                $sets[] = "$matKey=$matKey-?"; $params[] = (int)$cost[$matKey]; $types .= 'i';
            }
        }
        if ($key === 'flag') { $sets[] = 'flag_lv=?'; $params[] = $next; $types .= 'i'; }
        elseif ($key === 'statue') { $sets[] = 'statue_lv=?'; $params[] = $next; $types .= 'i'; }
        elseif ($key === 'shield') { $sets[] = 'shield_lv=?'; $params[] = $next; $types .= 'i'; }
        else $sets[] = "$key=1";
        $params[] = (int)$c['id']; $types .= 'i';
        $sql = "UPDATE country_nation SET " . implode(',', $sets) . " WHERE id=?";
        if (!self::exec($sql, $types, $params)) return array(false, '升级失败，请稍后再试。');
        return array(true, '设施升级成功！' . self::facilityEffect($key, $next));
    }

    public static function claimDaily($pid, $kind)
    {
        $day = date('Ymd');
        $r = self::one("SELECT player_id FROM country_claim WHERE player_id=? AND kind=? AND day=?", 'iss', array((int)$pid, $kind, $day));
        if ($r) return false;
        return self::exec("INSERT IGNORE INTO country_claim (player_id,kind,day) VALUES (?,?,?)", 'iss', array((int)$pid, $kind, $day));
    }

    public static function setBuff($pid, $kind, $seconds, $value)
    {
        self::exec("INSERT INTO country_buff (player_id,kind,expires_at,value) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE expires_at=VALUES(expires_at), value=VALUES(value)", 'isii', array((int)$pid, $kind, time() + (int)$seconds, (int)$value));
    }

    public static function activeBuff($pid, $kind)
    {
        $r = self::one("SELECT expires_at,value FROM country_buff WHERE player_id=? AND kind=? AND expires_at>?", 'isi', array((int)$pid, $kind, time()));
        return $r ? $r : null;
    }

    public static function claimFlag($pid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $lv = (int)$c['flag_lv'];
        if ($lv <= 0) return array(false, '国家尚未安放大地战旗。');
        if (!self::claimDaily($pid, 'flag')) return array(false, '今天已经领取过战旗祝福了。');
        $vals = array(0, 200, 500, 800, 1200, 1700);
        self::setBuff($pid, 'flag', 3600, $vals[min(5, $lv)]);
        return array(true, '你领取了大地战旗祝福：1小时内冰/火/雷攻 +' . $vals[min(5, $lv)] . '。');
    }

    public static function worship($pid, $role)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $field = $role === 'monarch' ? 'monarch_id' : ($role === 'vice' ? 'vice_id' : 'legion_id');
        if ((int)$c[$field] <= 0) return array(false, '该位置暂时虚位以待。');
        if (!self::claimDaily($pid, 'worship_' . $role)) return array(false, '今天已经膜拜过了。');
        if ($role === 'monarch') {
            self::setBuff($pid, 'worship_monarch', 3600, 5);
            return array(true, '膜拜君主成功：1小时内攻击、防御 +5%。');
        }
        if ($role === 'vice') {
            self::setBuff($pid, 'worship_vice', 3600, 10);
            return array(true, '膜拜副君主成功：1小时内血量 +10%。');
        }
        self::setBuff($pid, 'worship_legion', 3600, 5);
        return array(true, '膜拜军团长成功：1小时内暴击、抗暴、命中、闪避 +5%，吸血 +2%。');
    }

    public static function trainInfo($pid)
    {
        $r = self::one("SELECT * FROM country_train WHERE player_id=?", 'i', array((int)$pid));
        if (!$r) $r = array('hp_pts' => 0, 'def_pts' => 0, 'atk_pts' => 0, 'matk_pts' => 0);
        return $r;
    }

    private static function kvGet($pid, $key)
    {
        $r = self::one("SELECT v FROM player_kv WHERE player_id=? AND k=?", 'is', array((int)$pid, $key));
        return $r ? (string)$r['v'] : '';
    }

    private static function kvSet($pid, $key, $value)
    {
        if (!class_exists('PlayerDb', false)) {
            $f = __DIR__ . '/PlayerDb.php';
            if (is_file($f)) require_once $f;
        }
        if (class_exists('PlayerDb', false) && method_exists('PlayerDb', 'ensureKvValueColumn')) {
            PlayerDb::ensureKvValueColumn();
        }
        return self::exec("INSERT INTO player_kv (player_id,k,v) VALUES (?,?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)", 'iss', array((int)$pid, $key, (string)$value));
    }

    public static function trainTotal($pid)
    {
        $t = self::trainInfo($pid);
        return (int)$t['hp_pts'] + (int)$t['def_pts'] + (int)$t['atk_pts'] + (int)$t['matk_pts'];
    }

    public static function trainSpent($total)
    {
        $n = max(0, (int)$total);
        return $n * 9 + (int)($n * ($n + 1) / 2);
    }

    public static function trainNextCost($pid)
    {
        return 10 + self::trainTotal($pid);
    }

    public static function trainHeartInfo($pid)
    {
        $total = self::trainTotal($pid);
        $type = self::kvGet($pid, 'country_train_heart_type');
        $stage = (int)self::kvGet($pid, 'country_train_heart_stage');
        $allowed = $total >= 500 ? 3 : ($total >= 300 ? 2 : ($total >= 100 ? 1 : 0));
        if ($stage > $allowed) $stage = $allowed;
        $vals = array(
            'atk' => array(0, 200000, 2000000, 10000000),
            'matk' => array(0, 170000, 1700000, 8500000),
            'hp' => array(0, 1000000, 10000000, 50000000),
            'def' => array(0, 250000, 2500000, 12500000),
        );
        $names = array('atk' => '攻', 'matk' => '魔', 'hp' => '血', 'def' => '防');
        $stageNames = array(0 => '', 1 => '之心', 2 => '之福', 3 => '之魂');
        $bonus = ($type !== '' && isset($vals[$type][$stage])) ? (int)$vals[$type][$stage] : 0;
        return array(
            'type' => $type, 'stage' => $stage, 'allowed' => $allowed, 'bonus' => $bonus,
            'name' => ($type !== '' && isset($names[$type])) ? ($names[$type] . $stageNames[$stage]) : '',
        );
    }

    public static function chooseHeart($pid, $type)
    {
        if (!in_array($type, array('atk', 'matk', 'hp', 'def'), true)) return array(false, '之心类型不存在。');
        if (self::trainTotal($pid) < 100) return array(false, '点满100点修炼后，才能选择之心。');
        if (self::kvGet($pid, 'country_train_heart_type') !== '') return array(false, '你已经选择过之心，不能重复选择。');
        self::kvSet($pid, 'country_train_heart_type', $type);
        self::kvSet($pid, 'country_train_heart_stage', 1);
        $names = array('atk' => '攻之心', 'matk' => '魔之心', 'hp' => '血之心', 'def' => '防之心');
        return array(true, '已选择' . $names[$type] . '。');
    }

    public static function upgradeHeart($pid)
    {
        $h = self::trainHeartInfo($pid);
        if ($h['type'] === '') return array(false, '请先点满100点并选择之心。');
        $total = self::trainTotal($pid);
        if ($h['stage'] >= 3) return array(false, '已经升级到之魂，无法继续升级。');
        if ($total >= 500) $next = 3;
        elseif ($total >= 300) $next = 2;
        else return array(false, '点满300点后，才能将之心升级为之福。');
        if ($h['stage'] >= $next) return array(false, '当前修炼点数还不够继续升级。');
        self::kvSet($pid, 'country_train_heart_stage', $next);
        $stageNames = array(2 => '之福', 3 => '之魂');
        $names = array('atk' => '攻', 'matk' => '魔', 'hp' => '血', 'def' => '防');
        return array(true, '已升级为' . $names[$h['type']] . $stageNames[$next] . '。');
    }

    public static function train($pid, $type, $points)
    {
        $points = max(1, (int)$points);
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if (!in_array($type, array('hp', 'def', 'atk', 'matk'), true)) return array(false, '修炼类型不存在。');
        $total = self::trainTotal($pid);
        if ($total >= 500) return array(false, '修炼点数已达到上限500点。');
        $points = min($points, 500 - $total);
        $cost = 0;
        for ($i = 1; $i <= $points; $i++) $cost += 9 + $total + $i;
        if ((int)$c['reputation'] < $cost) return array(false, '国家声望不足，需要 ' . $cost . ' 点。');
        if (!self::exec("UPDATE country_nation SET reputation=reputation-? WHERE id=?", 'ii', array($cost, (int)$c['id']))) {
            return array(false, '国家声望扣除失败。');
        }
        $col = $type . '_pts';
        self::exec("INSERT INTO country_train (player_id,$col) VALUES (?,?) ON DUPLICATE KEY UPDATE $col=$col+VALUES($col)", 'ii', array((int)$pid, $points));
        $names = array('hp' => '血之赐福', 'def' => '防之赐福', 'atk' => '攻之赐福', 'matk' => '魔之赐福');
        return array(true, '修炼成功：' . $names[$type] . ' +' . $points . ' 点，消耗国家声望 ' . $cost . ' 点。');
    }

    public static function resetTrain($pid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $t = self::trainInfo($pid);
        $total = (int)$t['hp_pts'] + (int)$t['def_pts'] + (int)$t['atk_pts'] + (int)$t['matk_pts'];
        if ($total <= 0) return array(false, '你还没有分配修炼赐福点。');
        if (ItemDb::qty($pid, self::JINLONG_ID, 'bag') < 1) return array(false, '重置需要【金龙之息】x1。');
        if (ItemDb::consume($pid, self::JINLONG_ID, 1, 'country_train_reset', (string)$pid) === false) return array(false, '金龙之息扣除失败。');
        $refund = self::trainSpent($total);
        self::exec("UPDATE country_nation SET reputation=reputation+? WHERE id=?", 'ii', array($refund, (int)$c['id']));
        self::exec("DELETE FROM country_train WHERE player_id=?", 'i', array((int)$pid));
        return array(true, '已重置修炼赐福点，返还国家声望 ' . $refund . ' 点。');
    }


    private static $warTablesDone = false;
    private static $warStateCache = array();

    public static function ensureWarTables()
    {
        if (self::$warTablesDone) return true;
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = 'schema_country_war';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            self::$warTablesDone = true;
            return true;
        }
        $db = self::db();
        if (class_exists('PatchFlag', false) && $db && PatchFlag::has($db, $flag)) {
            self::$warTablesDone = true;
            return true;
        }
        $db->query("CREATE TABLE IF NOT EXISTS country_war_state (
            city_id INT NOT NULL,
            week_key VARCHAR(10) NOT NULL,
            gate_mid TINYINT NOT NULL DEFAULT 0,
            gate_main TINYINT NOT NULL DEFAULT 0,
            boss_dead TINYINT NOT NULL DEFAULT 0,
            staff_pid INT NOT NULL DEFAULT 0,
            staff_country_id INT NOT NULL DEFAULT 0,
            staff_since DATETIME NULL,
            last_tick DATETIME NULL,
            finalized TINYINT NOT NULL DEFAULT 0,
            PRIMARY KEY (city_id,week_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $db->query("CREATE TABLE IF NOT EXISTS country_war_score (
            city_id INT NOT NULL,
            week_key VARCHAR(10) NOT NULL,
            country_id INT NOT NULL,
            score INT NOT NULL DEFAULT 0,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (city_id,week_key,country_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        self::$warTablesDone = true;
        return true;
    }

    private static function warResetGateFiles()
    {
        require_once __DIR__ . '/DbIniStore.php';
        $root = dirname(__DIR__);
        foreach (array(1, 2) as $bid) {
            $path = $root . '/fqxy/acher/all_boss/boss_' . $bid . '.ini';
            if (DbIniStore::fileExists($path)) DbIniStore::delete($path);
        }
    }

    public static function warTodayCity()
    {
        return self::one("SELECT * FROM country_war_city WHERE weekday=? ORDER BY id LIMIT 1", 'i', array((int)date('N')));
    }

    public static function warStateData($city, $create = false)
    {
        if (!$city) return null;
        self::ensureWarTables();
        $wk = self::weekKey();
        $key = (int)$city['id'] . '|' . $wk;
        if (isset(self::$warStateCache[$key])) return self::$warStateCache[$key];
        $st = self::one("SELECT * FROM country_war_state WHERE city_id=? AND week_key=?", 'is', array((int)$city['id'], $wk));
        if ($st) { self::$warStateCache[$key] = $st; return $st; }
        if (!$create) return null;
        if ((int)$city['weekday'] === (int)date('N')) self::warResetGateFiles();
        self::exec("INSERT INTO country_war_state (city_id,week_key,gate_mid,gate_main,boss_dead,staff_pid,staff_country_id,staff_since,last_tick,finalized) VALUES (?,?,0,0,0,0,0,NULL,NULL,0)", 'is', array((int)$city['id'], $wk));
        $st = array('city_id' => (int)$city['id'], 'week_key' => $wk, 'gate_mid' => 0, 'gate_main' => 0, 'boss_dead' => 0, 'staff_pid' => 0, 'staff_country_id' => 0, 'staff_since' => null, 'last_tick' => null, 'finalized' => 0);
        self::$warStateCache[$key] = $st;
        return $st;
    }

    private static function warAddScore($city, $countryId, $points)
    {
        $points = (int)$points;
        if ($points <= 0 || !$city || (int)$countryId <= 0) return;
        self::exec("INSERT INTO country_war_score (city_id,week_key,country_id,score,updated_at) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE score=score+VALUES(score),updated_at=VALUES(updated_at)", 'isiis', array((int)$city['id'], self::weekKey(), (int)$countryId, $points, date('Y-m-d H:i:s')));
    }

    private static function warAccrue($city)
    {
        $st = self::warStateData($city, false);
        if (!$st || (int)$st['staff_pid'] <= 0 || $st['staff_since'] === null || $st['staff_since'] === '') return;
        $end = strtotime(date('Y-m-d 21:00:00'));
        $to = min(time(), $end);
        $last = strtotime($st['last_tick'] !== null && $st['last_tick'] !== '' ? $st['last_tick'] : $st['staff_since']);
        if ($last === false) $last = $to;
        if ($to <= $last) return;
        $sec = $to - $last;
        self::warAddScore($city, (int)$st['staff_country_id'], $sec * 10);
        $now = date('Y-m-d H:i:s', $to);
        self::exec("UPDATE country_war_state SET last_tick=? WHERE city_id=? AND week_key=?", 'sis', array($now, (int)$city['id'], self::weekKey()));
        $key = (int)$city['id'] . '|' . self::weekKey();
        if (isset(self::$warStateCache[$key])) self::$warStateCache[$key]['last_tick'] = $now;
    }

    private static function warFinalize($city)
    {
        $st = self::warStateData($city, false);
        if (!$st || (int)$st['finalized']) return;
        $end = strtotime(date('Y-m-d 21:00:00'));
        if (time() < $end) return;
        self::warAccrue($city);
        $winner = self::one("SELECT country_id,score FROM country_war_score WHERE city_id=? AND week_key=? ORDER BY score DESC,country_id ASC LIMIT 1", 'is', array((int)$city['id'], self::weekKey()));
        if ($winner && (int)$winner['score'] > 0) {
            self::exec("UPDATE country_war_city SET owner_country_id=?,last_week=? WHERE id=?", 'isi', array((int)$winner['country_id'], self::weekKey(), (int)$city['id']));
            self::exec("INSERT INTO country_war_reward (country_id,week_key,claimed) VALUES (?,?,0) ON DUPLICATE KEY UPDATE claimed=claimed", 'is', array((int)$winner['country_id'], self::weekKey()));
        }
        self::exec("UPDATE country_war_state SET finalized=1 WHERE city_id=? AND week_key=?", 'is', array((int)$city['id'], self::weekKey()));
        $key = (int)$city['id'] . '|' . self::weekKey();
        if (isset(self::$warStateCache[$key])) self::$warStateCache[$key]['finalized'] = 1;
    }

    private static function warMaintain($city)
    {
        self::warStateData($city, true);
        self::warAccrue($city);
        self::warFinalize($city);
    }

    public static function warGateBreak($gate, $pid = 0)
    {
        $city = self::warTodayCity();
        if (!$city) return false;
        if (self::warStatus($city) !== 'battle') return false;
        $st = self::warStateData($city, true);
        if (!$st) return false;
        if ($gate === 'main' && empty($st['gate_mid'])) return false;
        $field = $gate === 'main' ? 'gate_main' : 'gate_mid';
        self::exec("UPDATE country_war_state SET `" . $field . "`=1 WHERE city_id=? AND week_key=?", 'is', array((int)$city['id'], self::weekKey()));
        $key = (int)$city['id'] . '|' . self::weekKey();
        if (isset(self::$warStateCache[$key])) self::$warStateCache[$key][$field] = 1;
        return true;
    }

    public static function warGateOpen($gate, $city = null)
    {
        if (!$city) $city = self::warTodayCity();
        $st = self::warStateData($city, false);
        if (!$st) return false;
        return $gate === 'main' ? !empty($st['gate_main']) : !empty($st['gate_mid']);
    }

    private static function removeWarNpcs(&$loc, $ids)
    {
        if (empty($loc['npcs']) || !is_array($loc['npcs'])) return;
        $ids = array_map('intval', (array)$ids);
        foreach ($loc['npcs'] as $i => $n) {
            if (isset($n['id']) && in_array((int)$n['id'], $ids, true)) unset($loc['npcs'][$i]);
        }
        $loc['npcs'] = array_values($loc['npcs']);
        if (!$loc['npcs']) unset($loc['npcs']);
    }

    /** 攻城地图 74 的门禁、NPC 显隐和权杖/神兽状态。 */
    public static function filterWarMap(&$loc, $dtx, $dty, $pid = 0, $forceStatus = null)
    {
        if ((int)$dtx !== self::WAR_DTX) return;
        $city = self::warTodayCity();
        if (!$city) return;
        $status = $forceStatus !== null ? $forceStatus : self::warStatus($city);
        $st = self::warStateData($city, true);
        if (!$st) return;
        $mid = !empty($st['gate_mid']);
        $main = !empty($st['gate_main']);
        if ($status !== 'battle') {
            self::removeWarNpcs($loc, array(1, 2, self::MONSTER_ID, 32530));
            if ((int)$dty === 4 || (int)$dty === 8 || (int)$dty === 1) unset($loc['exits']['up']);
            return;
        }
        if ((int)$dty === 4 && !$mid) unset($loc['exits']['up']);
        if ((int)$dty === 8 && !$main) unset($loc['exits']['up']);
        if ((int)$dty === 1 && (!$mid || !$main)) unset($loc['exits']['up']);
        if ((int)$dty === 4 && $mid) self::removeWarNpcs($loc, array(2));
        if ((int)$dty === 8 && (!$mid || $main)) self::removeWarNpcs($loc, array(1));
        if ((int)$dty === 0 && ((!$mid || !$main) || !empty($st['boss_dead']))) self::removeWarNpcs($loc, array(self::MONSTER_ID, 32530));
    }

    private static function warPlayerPos($pid)
    {
        if (!class_exists('iniFile', false)) require_once dirname(__DIR__) . '/fqxy/class/iniclass.php';
        $path = dirname(__DIR__) . '/fqxy/ache/' . (int)$pid . '/user.ini';
        $ini = new iniFile($path);
        $x = (int)$ini->getItem('地图坐标', 'x');
        $y = (int)$ini->getItem('地图坐标', 'y');
        return array($x, $y);
    }

    public static function warOnPlayerKill($winnerPid, $loserPid)
    {
        $wp = self::warPlayerPos($winnerPid);
        $lp = self::warPlayerPos($loserPid);
        if (!$wp || !$lp) return '';
        if ((int)$wp[0] !== self::WAR_DTX || (int)$lp[0] !== self::WAR_DTX) return '';
        $city = self::warTodayCity();
        if (!$city || self::warStatus($city) !== 'battle') return '';
        $wc = self::myCountry($winnerPid);
        $lc = self::myCountry($loserPid);
        if (!$wc || !$lc || (int)$wc['id'] === (int)$lc['id']) return '';
        self::warAddScore($city, (int)$wc['id'], 10);
        return '击杀敌对玩家，国家积分+10。';
    }

    public static function warScores($city)
    {
        self::ensureWarTables();
        if (!$city) return array();
        return self::rows("SELECT s.country_id,s.score,n.name FROM country_war_score s LEFT JOIN country_nation n ON n.id=s.country_id WHERE s.city_id=? AND s.week_key=? ORDER BY s.score DESC,s.country_id ASC", 'is', array((int)$city['id'], self::weekKey()));
    }

    public static function warSummary($city)
    {
        $st = self::warStateData($city, false);
        $lines = array();
        if (!$st) {
            $lines[] = '中门：未破　大门：未破　神兽：存活　权杖：未掉落';
            return $lines;
        }
        $lines[] = '中门：' . (!empty($st['gate_mid']) ? '已破' : '未破') . '　大门：' . (!empty($st['gate_main']) ? '已破' : '未破') . '　神兽：' . (!empty($st['boss_dead']) ? '已击杀' : '存活');
        if ((int)$st['staff_pid'] > 0) {
            $cn = self::one("SELECT name FROM country_nation WHERE id=?", 'i', array((int)$st['staff_country_id']));
            $pn = self::playerName($st['staff_pid']);
            $lines[] = '权杖：' . ($cn ? $cn['name'] : ('国家' . (int)$st['staff_country_id'])) . '　持有玩家：' . ($pn ? $pn : ('玩家' . (int)$st['staff_pid'])) . '　开始：' . $st['staff_since'];
        } else {
            $lines[] = '权杖：未掉落';
        }
        $scores = self::warScores($city);
        if ($scores) {
            $parts = array();
            foreach ($scores as $r) $parts[] = ($r['name'] ? $r['name'] : ('国家' . (int)$r['country_id'])) . ' ' . (int)$r['score'] . '分';
            $lines[] = '积分：' . implode('　', $parts);
        } else {
            $lines[] = '积分：暂无';
        }
        return $lines;
    }

    public static function warCities()
    {
        self::ensure();
        return self::rows("SELECT c.*, n.name AS owner_name FROM country_war_city c LEFT JOIN country_nation n ON n.id=c.owner_country_id ORDER BY c.id");
    }

    public static function weekKey()
    {
        return date('Y') . '-' . date('W');
    }

    public static function weekdayName($n)
    {
        $m = array(1 => '周一', 2 => '周二', 3 => '周三', 4 => '周四', 5 => '周五', 6 => '周六', 7 => '周日');
        return isset($m[(int)$n]) ? $m[(int)$n] : '';
    }

    public static function warRewardAvailable($pid)
    {
        $c = self::myCountry($pid);
        if (!$c || $c['role'] !== 'monarch') return false;
        $r = self::one("SELECT claimed FROM country_war_reward WHERE country_id=? AND week_key=?", 'is', array((int)$c['id'], self::weekKey()));
        return $r && !(int)$r['claimed'];
    }

    public static function claimWarReward($pid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if ($c['role'] !== 'monarch') return array(false, '只有君主可以领取城战胜利奖励。');
        $wk = self::weekKey();
        $r = self::one("SELECT claimed FROM country_war_reward WHERE country_id=? AND week_key=?", 'is', array((int)$c['id'], $wk));
        if (!$r) return array(false, '本周没有可领取的城战胜利奖励。');
        if ((int)$r['claimed']) return array(false, '本周城战奖励已经领取过了。');
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::PACK_ID, 20, 'country_war_reward', (string)$pid) === false
            || \Hxxy\Player\BagService::kai()->legacyGive($pid, 10051, 20, 'country_war_reward', (string)$pid) === false
            || \Hxxy\Player\BagService::kai()->legacyGive($pid, self::GOLD_BEAN_ID, 2000, 'country_war_reward', (string)$pid) === false) {
            return array(false, '奖励发放失败，请稍后再试。');
        }
        self::exec("UPDATE country_war_reward SET claimed=1 WHERE country_id=? AND week_key=?", 'is', array((int)$c['id'], $wk));
        return array(true, '城战胜利奖励已领取：城镇资源礼包x20、财气防具宝石召唤箱x20、金豆x2000。');
    }

    public static function warStatus($city)
    {
        $today = (int)date('N');
        if ($today !== (int)$city['weekday']) return 'idle';
        self::warMaintain($city);
        $hm = (int)date('H') * 100 + (int)date('i');
        if ($hm < 2025) return 'apply';
        if ($hm <= 2100) return 'battle';
        return 'closed';
    }

    public static function warStatusText($city)
    {
        $st = self::warStatus($city);
        if ($st === 'apply') return '今日可申请（20:25截止）';
        if ($st === 'battle') return '攻城进行中（20:25-21:00）';
        if ($st === 'closed') return '今日攻城已结束';
        return '今日不是攻城日（' . self::weekdayName($city['weekday']) . '）';
    }

    public static function warWindow($city)
    {
        $st = self::warStatus($city);
        if ($st === 'idle') return '今日不是【' . $city['name'] . '】攻城日（' . self::weekdayName($city['weekday']) . '）';
        if ($st === 'battle') return '今日【' . $city['name'] . '】攻城已开始，20:25已截止申请';
        if ($st === 'closed') return '今日【' . $city['name'] . '】攻城活动已结束';
        return '';
    }

    public static function warCanEnter($pid, $city)
    {
        $c = self::myCountry($pid);
        if (!$c) return false;
        if (self::warStatus($city) !== 'battle') return false;
        if ((int)$city['owner_country_id'] === (int)$c['id']) return true;
        $wk = self::weekKey();
        $a = self::one("SELECT id FROM country_war_apply WHERE city_id=? AND country_id=? AND week_key=?", 'iis', array((int)$city['id'], (int)$c['id'], $wk));
        return $a ? true : false;
    }

    public static function warEnter($pid, $cityId)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $city = self::one("SELECT * FROM country_war_city WHERE id=?", 'i', array((int)$cityId));
        if (!$city) return array(false, '城战目标不存在。');
        if (self::warStatus($city) !== 'battle') return array(false, self::warStatusText($city) . '，当前不能进入战场。');
        if (!self::warCanEnter($pid, $city)) return array(false, '本国既不是守城方，也没有通过本周攻城/协助守城申请。');
        self::teleport($pid, self::WAR_DTX, self::WAR_DTY);
        return array(true, '已进入【' . $city['name'] . '】攻城战场入口通道。');
    }

    public static function warApply($pid, $cityId, $side)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if ($c['role'] !== 'monarch' && $c['role'] !== 'vice') return array(false, '只有君主或副君主可以提交攻城/守城申请。');
        $cityId = (int)$cityId;
        $city = self::one("SELECT * FROM country_war_city WHERE id=?", 'i', array($cityId));
        if (!$city) return array(false, '城战目标不存在。');
        $win = self::warWindow($city);
        if ($win !== '') return array(false, $win);
        $side = $side === 'defend' ? 'defend' : 'attack';
        if ((int)$city['owner_country_id'] > 0 && (int)$city['owner_country_id'] === (int)$c['id']) {
            return array(false, '本国是该城守城方，无需提交申请。');
        }
        if ($side === 'defend' && (int)$city['owner_country_id'] === 0) {
            return array(false, '该城尚未被占领，无需协助守城；请直接申请攻城。');
        }
        $wk = self::weekKey();
        $ex = self::one("SELECT id FROM country_war_apply WHERE city_id=? AND country_id=? AND week_key=?", 'iis', array($cityId, (int)$c['id'], $wk));
        if ($ex) return array(false, '本周已经提交过该城的申请了。');
        if (ItemDb::qty($pid, self::TOKEN_ID, 'bag') < 5) return array(false, '每次申请需要递交5个玄铁令。');
        if (ItemDb::consume($pid, self::TOKEN_ID, 5, 'country_war_apply', (string)$pid) === false) return array(false, '玄铁令扣除失败。');
        $ok = self::exec("INSERT INTO country_war_apply (city_id,country_id,side,week_key,created_at) VALUES (?,?,?,?,?)", 'iisss', array($cityId, (int)$c['id'], $side, $wk, date('Y-m-d H:i:s')));
        if (!$ok) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, self::TOKEN_ID, 5, 'country_war_apply_refund', (string)$pid);
            return array(false, '申请失败，玄铁令已退回。');
        }
        return array(true, '已提交【' . $city['name'] . '】' . ($side === 'attack' ? '攻城' : '协助守城') . '申请，消耗玄铁令5个。');
    }

    public static function warApplies()
    {
        $wk = self::weekKey();
        return self::rows("SELECT a.*, c.name AS city_name, n.name AS country_name FROM country_war_apply a JOIN country_war_city c ON c.id=a.city_id JOIN country_nation n ON n.id=a.country_id WHERE a.week_key=? ORDER BY a.city_id, a.side DESC, a.id", 's', array($wk));
    }

    public static function taskInfo($pid)
    {
        $day = date('Ymd');
        $r = self::one("SELECT * FROM country_task WHERE player_id=? AND day=?", 'is', array((int)$pid, $day));
        return $r ? $r : null;
    }

    public static function claimWarTask($pid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $t = self::taskInfo($pid);
        if ($t) return array(false, '你今天已经领取过攻城/守城任务了。');
        self::exec("INSERT INTO country_task (player_id,day,progress,target,claimed,updated_at) VALUES (?,?,0,5,0,?)", 'iss', array((int)$pid, date('Ymd'), date('Y-m-d H:i:s')));
        return array(true, '已领取攻城/守城任务：击杀5次国家神兽，完成后可领取300金豆。');
    }

    public static function claimWarTaskReward($pid)
    {
        $t = self::taskInfo($pid);
        if (!$t) return array(false, '你还没有领取任务。');
        if ((int)$t['claimed'] === 1) return array(false, '任务奖励已经领取过了。');
        if ((int)$t['progress'] < (int)$t['target']) return array(false, '任务尚未完成：' . (int)$t['progress'] . '/' . (int)$t['target'] . '。');
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::GOLD_BEAN_ID, 300, 'country_task_reward', (string)$pid) === false) {
            return array(false, '奖励发放失败，请稍后再试。');
        }
        self::exec("UPDATE country_task SET claimed=1, updated_at=? WHERE player_id=? AND day=?", 'sis', array(date('Y-m-d H:i:s'), (int)$pid, $t['day']));
        return array(true, '任务完成，获得金豆 x300。');
    }

    /** 国家神兽被击杀时结算城池占领；仅攻城时段内、已申请进攻的国家可占领。 */
    public static function warOnBossKill($pid)
    {
        $city = self::warTodayCity();
        if (!$city) return array();
        if (self::warStatus($city) !== 'battle') return array('【国家神兽】已被击杀。当前不在攻城时段，权杖不生效。');
        $st = self::warStateData($city, true);
        if (!$st) return array();
        if (empty($st['gate_mid']) || empty($st['gate_main'])) {
            return array('【国家神兽】已被击杀，但中门/大门尚未全部攻破，权杖封印未解除。');
        }
        if (!empty($st['boss_dead'])) return array('【国家神兽】本周已被击杀，权杖已经掉落。');
        $c = self::myCountry($pid);
        if (!$c) return array('【国家神兽】已被击杀，但你没有国家，无法拾取权杖。');
        if (!self::warCanEnter($pid, $city)) {
            return array('【国家神兽】已被击杀，但本国没有本周该城的攻城/守城资格，无法拾取权杖。');
        }
        $now = date('Y-m-d H:i:s');
        if (!self::exec("UPDATE country_war_state SET boss_dead=1,staff_pid=?,staff_country_id=?,staff_since=?,last_tick=? WHERE city_id=? AND week_key=?", 'iissis', array((int)$pid, (int)$c['id'], $now, $now, (int)$city['id'], self::weekKey()))) {
            return array('【国家神兽】已被击杀，但权杖状态写入失败，请联系GM。');
        }
        // 权杖拾取后攻守转换：拾取方暂时成为该城守方，最终归属仍由 21:00 积分结算。
        self::exec("UPDATE country_war_city SET owner_country_id=? WHERE id=?", 'ii', array((int)$c['id'], (int)$city['id']));
        $key = (int)$city['id'] . '|' . self::weekKey();
        if (isset(self::$warStateCache[$key])) {
            self::$warStateCache[$key]['boss_dead'] = 1;
            self::$warStateCache[$key]['staff_pid'] = (int)$pid;
            self::$warStateCache[$key]['staff_country_id'] = (int)$c['id'];
            self::$warStateCache[$key]['staff_since'] = $now;
            self::$warStateCache[$key]['last_tick'] = $now;
        }
        return array('【国家神兽】已被击杀，掉落【国家权杖】；你拾取了权杖，【' . $c['name'] . '】暂时转为守方。权杖每秒+10积分，攻城结束时按积分定归属。');
    }

    public static function onKill($pid, $npcId)
    {
        // 兼容两种编号：地图/NPC 表里的 32530 与战斗怪表里的 32050 都指向同一只国家神兽。
        $npcId = (int)$npcId;
        if ($npcId !== self::MONSTER_ID && $npcId !== 32530) return array();
        $out = array();
        $t = self::taskInfo($pid);
        if ($t && (int)$t['claimed'] !== 1) {
            $progress = min((int)$t['target'], (int)$t['progress'] + 1);
            self::exec("UPDATE country_task SET progress=?, updated_at=? WHERE player_id=? AND day=?", 'isis', array($progress, date('Y-m-d H:i:s'), (int)$pid, $t['day']));
            $out[] = '国家任务：击杀国家神兽 ' . $progress . '/' . (int)$t['target'] . '。';
        }
        foreach (self::warOnBossKill($pid) as $line) $out[] = $line;
        return $out;
    }

    public static function buyDragon($pid)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        if ((int)$c['reputation'] < 300) return array(false, '国家声望不足300点。');
        if (ItemDb::qty($pid, self::DRAGON_ID, 'bag') > 0) {
            // 允许多个，不限制
        }
        if (!self::exec("UPDATE country_nation SET reputation=reputation-300 WHERE id=?", 'i', array((int)$c['id']))) {
            return array(false, '国家声望扣除失败。');
        }
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::DRAGON_ID, 1, 'country_dragon', (string)$pid) === false) {
            self::exec("UPDATE country_nation SET reputation=reputation+300 WHERE id=?", 'i', array((int)$c['id']));
            return array(false, '黑龙珠发放失败，声望已退回。');
        }
        return array(true, '已用300国家声望兑换【黑龙珠】x1。');
    }

    public static function countryResourceLine($c)
    {
        $m = self::$mats;
        return '银两 ' . self::fmtSilver($c['silver']) . '，宝石 ' . (int)$c['gem'] . '，水晶 ' . (int)$c['crystal'] . '，木头 ' . (int)$c['wood'] . '，石头 ' . (int)$c['stone'] . '，琉璃 ' . (int)$c['glaze'] . '，国家声望 ' . (int)$c['reputation'];
    }

    public static function trainCost($t)
    {
        return array(
            'hp' => (int)$t['hp_pts'] * 60,
            'def' => (int)$t['def_pts'] * 1530,
            'atk' => (int)$t['atk_pts'] * 18,
            'matk' => (int)$t['matk_pts'] * 12,
        );
    }

    /** 战斗属性注入：返回国家给该玩家的永久/临时加成 */
    public static function combatStats($pid)
    {
        $out = array(
            'hp' => 0, 'atk' => 0, 'matk' => 0, 'def' => 0,
            'ice' => 0, 'fire' => 0, 'thunder' => 0,
            'atk_pct' => 0, 'def_pct' => 0, 'hp_pct' => 0,
            'crit' => 0, 'hit' => 0, 'dodge' => 0, 'anticrit' => 0, 'lifesteal' => 0,
        );
        $c = self::myCountry($pid);
        if (!$c) return $out;
        // 永久设施
        $statue = (int)$c['statue_lv'];
        $statueVals = array(0 => array(0, 0), 1 => array(80000, 68000), 2 => array(240000, 204000), 3 => array(560000, 476000), 4 => array(960000, 816000), 5 => array(1600000, 1360000));
        if ($statue > 0) {
            $out['atk'] += $statueVals[min(5, $statue)][0];
            $out['matk'] += $statueVals[min(5, $statue)][1];
        }
        $shield = (int)$c['shield_lv'];
        $shieldVals = array(0, 100000, 300000, 700000, 1200000, 2000000);
        if ($shield > 0) $out['def'] += $shieldVals[min(5, $shield)];
        $out['hp'] += (int)$c['fountain'] * 10000000;
        $fortTier = self::fortTier($c);
        if ($fortTier > 0) {
            $fortKeys = array_keys(self::$forts);
            $fortKey = $fortKeys[$fortTier - 1];
            $out['hp'] += (int)self::$forts[$fortKey]['hp'];
        }
        // 赐福修炼
        $t = self::trainInfo($pid);
        $out['hp'] += (int)$t['hp_pts'] * 60;
        $out['def'] += (int)$t['def_pts'] * 1530;
        $out['atk'] += (int)$t['atk_pts'] * 18;
        $out['matk'] += (int)$t['matk_pts'] * 12;
        $heart = self::trainHeartInfo($pid);
        if ($heart['stage'] > 0 && $heart['bonus'] > 0) {
            if ($heart['type'] === 'hp') $out['hp'] += $heart['bonus'];
            elseif ($heart['type'] === 'def') $out['def'] += $heart['bonus'];
            elseif ($heart['type'] === 'atk') $out['atk'] += $heart['bonus'];
            elseif ($heart['type'] === 'matk') $out['matk'] += $heart['bonus'];
        }
        // 临时祝福
        $flag = self::activeBuff($pid, 'flag');
        if ($flag) {
            $out['ice'] += (int)$flag['value'];
            $out['fire'] += (int)$flag['value'];
            $out['thunder'] += (int)$flag['value'];
        }
        $wm = self::activeBuff($pid, 'worship_monarch');
        if ($wm) { $out['atk_pct'] += 5; $out['def_pct'] += 5; }
        $wv = self::activeBuff($pid, 'worship_vice');
        if ($wv) $out['hp_pct'] += 10;
        $wl = self::activeBuff($pid, 'worship_legion');
        if ($wl) {
            $out['crit'] += 5; $out['hit'] += 5; $out['dodge'] += 5; $out['anticrit'] += 5; $out['lifesteal'] += 2;
        }
        return $out;
    }

    public static function applyToStats(&$wjxx1, $pid)
    {
        if (!is_array($wjxx1)) return;
        $b = self::combatStats($pid);
        if ($b['hp'] > 0) {
            if (isset($wjxx1['血'])) $wjxx1['血'] = (float)$wjxx1['血'] + $b['hp'];
        }
        foreach (array('atk' => array('攻击', 'max攻击'), 'matk' => array('魔攻', 'max魔攻'), 'def' => array('防御', 'max防御')) as $k => $keys) {
            if ($b[$k] <= 0) continue;
            foreach ($keys as $key) {
                if (isset($wjxx1[$key])) $wjxx1[$key] = (float)$wjxx1[$key] + $b[$k];
            }
        }
        foreach (array('ice' => '冰攻', 'fire' => '火攻', 'thunder' => '雷攻') as $k => $key) {
            if ($b[$k] > 0 && isset($wjxx1[$key])) $wjxx1[$key] = (float)$wjxx1[$key] + $b[$k];
        }
        if ($b['hp_pct'] > 0 && isset($wjxx1['血'])) $wjxx1['血'] = (float)$wjxx1['血'] * (1 + $b['hp_pct'] / 100);
        foreach (array('atk_pct' => array('攻击', 'max攻击'), 'def_pct' => array('防御', 'max防御')) as $k => $keys) {
            if ($b[$k] <= 0) continue;
            foreach ($keys as $key) {
                if (isset($wjxx1[$key])) $wjxx1[$key] = (float)$wjxx1[$key] * (1 + $b[$k] / 100);
            }
        }
        foreach (array('crit' => '暴击', 'hit' => '命中', 'dodge' => '闪避', 'anticrit' => '抗暴', 'lifesteal' => '吸血') as $k => $key) {
            if ($b[$k] > 0) {
                if (!isset($wjxx1[$key])) $wjxx1[$key] = 0;
                $wjxx1[$key] = (float)$wjxx1[$key] + $b[$k];
            }
        }
    }

    /** 城镇资源礼包：五种材料各随机 0-5 个 */
    public static function openResourcePack($pid)
    {
        $lines = array();
        foreach (self::$mats as $key => $m) {
            $n = mt_rand(0, 5);
            if ($n <= 0) continue;
            if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $m['id'], $n, 'country_resource_pack', (string)$pid) !== false) {
                $lines[] = $m['name'] . ' x' . $n;
            }
        }
        return $lines;
    }

    public static function usedPills($pid)
    {
        $rows = self::rows("SELECT attr_key,value FROM player_stat_bonus WHERE player_id=? AND attr_key LIKE 'use_%' ORDER BY attr_key", 'i', array((int)$pid));
        $out = array();
        foreach ($rows as $r) {
            $id = (int)substr($r['attr_key'], 4);
            if ($id <= 0) continue;
            $def = ItemDb::def($id);
            $name = $def ? $def['name'] : ('物品#' . $id);
            $out[] = array('name' => $name, 'count' => (int)$r['value']);
        }
        return $out;
    }

    public static function npcInfo($npc)
    {
        $npc = (int)$npc;
        $map = array(
            32001 => array('大地战旗', '可消耗国家资源升级，共五级；领取祝福后1小时内增加元素攻。'),
            32002 => array('霸下雕像', '可消耗国家资源升级，永久增加全体国民物攻、魔攻。'),
            32003 => array('星钻盾雕像', '可消耗国家资源升级，永久增加全体国民防御。'),
            32004 => array('国家精炼台', '国家精炼台功能正在筹备，暂未开放精炼配方。'),
            32005 => array('黑龙精炼台', '黑龙精炼台功能正在筹备，暂未开放精炼配方。'),
            32006 => array('国家占领情况', '查看五国城池占领情况与本周攻城/守城申请。'),
            32007 => array('国家专员土娃', '领取攻城/守城任务、兑换黑龙珠、查看限时悬赏。'),
            32008 => array('国家人事', '君主可任命副君主与军团长。'),
            32009 => array('国家资源查看', '查看国民已捐献且尚未消耗的国家资源。'),
            32010 => array('水晶珠', '查看已经使用过的有效丹药及数量，每次消耗2亿两。'),
            32011 => array('国家要塞操场', '五色广场必须按红→橙→黄→绿→蓝逐级建设，永久增加国民HP。'),
            32012 => array('红色广场', '建成后全体国民永久HP +50万。'),
            32013 => array('橙色广场', '建成后全体国民永久HP +100万。'),
            32014 => array('黄色广场', '建成后全体国民永久HP +180万。'),
            32015 => array('绿色广场', '建成后全体国民永久HP +300万。'),
            32016 => array('蓝色广场', '建成后全体国民永久HP +500万。'),
            32017 => array('君主雕像', '膜拜后1小时内攻击、防御 +5%。'),
            32018 => array('副君主雕像', '膜拜后1小时内血量 +10%。'),
            32019 => array('军团长雕像', '膜拜后1小时内暴击/抗暴/命中/闪避 +5%，吸血 +2%。'),
            32020 => array('国家荣耀石兑换升级', '铁耀石至皇族耀石的兑换、升级与回收。'),
            32021 => array('国家喷泉', '固定设施，全体国民永久HP +1000万。'),
            32022 => array('国家赐福修炼台', '最多500修炼点，消耗国家声望分配血/防/攻/魔，并可升级心/福/魂。'),
            32023 => array('万寿山引路人', '花费100万两进入万寿山。'),
            32024 => array('国家领地守卫', '看守国家领地入口，维护国家广场秩序。'),
        );
        return isset($map[$npc]) ? $map[$npc] : array('国家领地', '');
    }

    public static function isCountryNpc($npc)
    {
        $npc = (int)$npc;
        return $npc >= 32001 && $npc <= 32024;
    }

    public static function npcPageMap()
    {
        $out = array();
        for ($i = 32001; $i <= 32024; $i++) $out[] = $i;
        return $out;
    }

    public static function teleport($pid, $dtx, $dty)
    {
        $dir = dirname(__DIR__) . '/fqxy/ache/' . (int)$pid;
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        $ini = new iniFile($dir . '/user.ini');
        $ini->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
        return true;
    }

    public static function handleAction($pid, $act)
    {
        if ($act === '') return null;
        $parts = explode(':', $act);
        $cmd = $parts[0];
        if ($cmd === 'found') return self::createCountry($pid, isset($_GET['cname']) ? $_GET['cname'] : '');
        if ($cmd === 'join' && isset($parts[1])) return self::joinCountry($pid, (int)$parts[1]);
        if ($cmd === 'enter') {
            if (!self::myCountry($pid)) return array(false, '你还没有国家。');
            self::teleport($pid, 97, 0);
            return array(true, '已进入国家广场。');
        }
        if ($cmd === 'wanshou') {
            $need = '1000000';
            if (self::cmpDigits(\Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag'), $need) < 0) {
                return array(false, '进入万寿山需要100万两银两。');
            }
            if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $need, 'bag') === false) {
                return array(false, '银两扣除失败。');
            }
            self::teleport($pid, 25, 35);
            return array(true, '已花费100万两进入万寿山。');
        }
        if ($cmd === 'upgrade' && isset($parts[1])) return self::upgradeFacility($pid, $parts[1]);
        if ($cmd === 'claimflag') return self::claimFlag($pid);
        if ($cmd === 'worship' && isset($parts[1])) return self::worship($pid, $parts[1]);
        if ($cmd === 'donate' && isset($parts[1], $parts[2])) return self::donateItem($pid, $parts[1], (int)$parts[2]);
        if ($cmd === 'donatesilver' && isset($parts[1])) return self::donateSilver($pid, (int)$parts[1]);
        if ($cmd === 'train' && isset($parts[1], $parts[2])) return self::train($pid, $parts[1], (int)$parts[2]);
        if ($cmd === 'heart' && isset($parts[1])) return self::chooseHeart($pid, $parts[1]);
        if ($cmd === 'heartup') return self::upgradeHeart($pid);
        if ($cmd === 'resettrain') return self::resetTrain($pid);
        if ($cmd === 'claimtask') return self::claimWarTask($pid);
        if ($cmd === 'claimreward') return self::claimWarTaskReward($pid);
        if ($cmd === 'warreward') return self::claimWarReward($pid);
        if ($cmd === 'buydragon') return self::buyDragon($pid);
        if ($cmd === 'appoint' && isset($parts[1], $parts[2])) return self::appoint($pid, $parts[1], (int)$parts[2]);
        if ($cmd === 'war' && isset($parts[1], $parts[2])) return self::warApply($pid, (int)$parts[2], $parts[1]);
        if ($cmd === 'warenter' && isset($parts[1])) return self::warEnter($pid, (int)$parts[1]);
        if ($cmd === 'yaoshi') return self::yaoshiAction($pid, $act);
        return array(false, '操作不存在。');
    }

    public static function yaoshiDailyInfo($pid)
    {
        $vip = 0;
        $r = self::one("SELECT vip FROM all_zt WHERE wjid=?", 'i', array((int)$pid));
        if ($r) $vip = max(0, (int)$r['vip']);
        $limit = $vip * $vip + 1;
        $day = date('Ymd');
        $c = self::one("SELECT COALESCE(SUM(qty),0) AS c FROM country_claim WHERE player_id=? AND day=? AND kind LIKE 'yaoshi_silver%'", 'is', array((int)$pid, $day));
        $used = $c ? (int)$c['c'] : 0;
        return array('vip' => $vip, 'limit' => $limit, 'used' => $used, 'remain' => max(0, $limit - $used), 'day' => $day);
    }

    /** 国家荣耀石兑换/升级/回收 */
    public static function yaoshiAction($pid, $act)
    {
        $c = self::myCountry($pid);
        if (!$c) return array(false, '你还没有国家。');
        $parts = explode(':', $act);
        if (count($parts) < 2) return array(false, '操作不存在。');
        $iron = 10212; $copper = 10209; $silver = 10211; $gold = 535422; $diamond = 10210;
        $courage = 535423; $warrior = 535424; $brave = 535425; $master = 10208; $royal = 535426; $emperor = 9572;
        if ($parts[1] === 'buy') {
            $method = isset($parts[2]) ? $parts[2] : 'silver';
            $n = isset($parts[3]) ? max(1, (int)$parts[3]) : 1;
            if ($method === 'silver') {
                $daily = self::yaoshiDailyInfo($pid);
                if ($n > $daily['remain']) {
                    return array(false, '今日银两兑换上限为VIP等级平方+1，共 ' . $daily['limit'] . ' 个；已兑换 ' . $daily['used'] . ' 个，还可兑换 ' . $daily['remain'] . ' 个。');
                }
                $need = self::mulDigits('15000000000', $n);
                if (self::cmpDigits(\Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag'), $need) < 0) return array(false, '银两不足' . self::fmtSilver($need) . '。');
                if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $need, 'bag') === false) return array(false, '银两扣除失败。');
                if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $iron, $n, 'country_yaoshi', (string)$pid) === false) {
                    \Hxxy\Player\BagService::kai()->legacyAdjust($pid, $need, 'bag');
                    return array(false, '发放失败，银两已退回。');
                }
                self::exec("INSERT INTO country_claim (player_id,kind,day,qty) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE qty=qty+VALUES(qty)", 'issi', array((int)$pid, 'yaoshi_silver', $daily['day'], $n));
                return array(true, '兑换成功：铁耀石 x' . $n . '。');
            }
            if ($method === 'bean') {
                if (ItemDb::qty($pid, self::GOLD_BEAN_ID, 'bag') < $n) return array(false, '金豆不足，需要 ' . $n . ' 个。');
                if (ItemDb::consume($pid, self::GOLD_BEAN_ID, $n, 'country_yaoshi', (string)$pid) === false) return array(false, '金豆扣除失败。');
                if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $iron, $n, 'country_yaoshi', (string)$pid) === false) {
                    \Hxxy\Player\BagService::kai()->legacyGive($pid, self::GOLD_BEAN_ID, $n, 'country_yaoshi_refund', (string)$pid);
                    return array(false, '发放失败，金豆已退回。');
                }
                return array(true, '兑换成功：铁耀石 x' . $n . '。');
            }
            return array(false, '兑换方式不存在。');
        }
        if ($parts[1] === 'up' && isset($parts[2])) {
            $map = array(
                'copper' => array($iron, 3, '500000000', $copper, '铜耀石'),
                'silver' => array($copper, 3, '1000000000', $silver, '银耀石'),
                'gold' => array($silver, 3, '2000000000', $gold, '金耀石'),
                'diamond' => array($gold, 3, '4000000000', $diamond, '钻耀石'),
                'courage' => array($diamond, 3, '8000000000', $courage, '勇气耀石'),
                'warrior' => array($courage, 3, '16000000000', $warrior, '勇士耀石'),
                'brave' => array($warrior, 3, '32000000000', $brave, '勇者耀石'),
                'master' => array($brave, 3, '64000000000', $master, '宗师耀石'),
                'royal' => array($master, 3, '128000000000', $royal, '王族耀石'),
                'emperor' => array($royal, 3, '256000000000', $emperor, '皇族耀石'),
            );
            if (!isset($map[$parts[2]])) return array(false, '升级目标不存在。');
            $cfg = $map[$parts[2]];
            $times = isset($parts[3]) ? min(1000000, max(1, (int)$parts[3])) : 1;
            $needQty = $cfg[1] * $times;
            $needSilver = self::mulDigits($cfg[2], $times);
            if (ItemDb::qty($pid, $cfg[0], 'bag') < $needQty) return array(false, '需要 ' . $needQty . ' 个前置耀石。');
            if (self::cmpDigits(\Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag'), $needSilver) < 0) return array(false, '银两不足 ' . self::fmtSilver($needSilver) . '。');
            if (!self::consumeAny($pid, $cfg[0], $needQty, 'country_yaoshi_up')) return array(false, '前置耀石扣除失败。');
            if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $needSilver, 'bag') === false) {
                \Hxxy\Player\BagService::kai()->legacyGive($pid, $cfg[0], $needQty, 'country_yaoshi_up_refund', (string)$pid);
                return array(false, '银两扣除失败。');
            }
            if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $cfg[3], $times, 'country_yaoshi_up', (string)$pid) === false) {
                \Hxxy\Player\BagService::kai()->legacyGive($pid, $cfg[0], $needQty, 'country_yaoshi_up_refund', (string)$pid);
                \Hxxy\Player\BagService::kai()->legacyAdjust($pid, $needSilver, 'bag');
                return array(false, '升级失败，材料已退回。');
            }
            return array(true, '升级成功：获得' . $cfg[4] . ' x' . $times . '。');
        }
        if ($parts[1] === 'recycle' && isset($parts[2])) {
            $map = array(
                'gold' => array($gold, '27000000000', '金耀石'),
                'diamond' => array($diamond, '81000000000', '钻耀石'),
                'courage' => array($courage, '243000000000', '勇气耀石'),
                'warrior' => array($warrior, '729000000000', '勇士耀石'),
                'brave' => array($brave, '2187000000000', '勇者耀石'),
                'master' => array($master, '6561000000000', '宗师耀石'),
                'royal' => array($royal, '19683000000000', '王族耀石'),
                'emperor' => array($emperor, '59049000000000', '皇族耀石'),
            );
            if (!isset($map[$parts[2]])) return array(false, '回收对象不存在。');
            $cfg = $map[$parts[2]];
            if (ItemDb::qty($pid, $cfg[0], 'bag') < 1) return array(false, '你没有' . $cfg[2] . '。');
            if (ItemDb::consume($pid, $cfg[0], 1, 'country_yaoshi_recycle', (string)$pid) === false) return array(false, '回收失败。');
            if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '+' . $cfg[1], 'bag') === false) {
                \Hxxy\Player\BagService::kai()->legacyGive($pid, $cfg[0], 1, 'country_yaoshi_recycle_refund', (string)$pid);
                return array(false, '银两发放失败，耀石已退回。');
            }
            return array(true, '已回收' . $cfg[2] . '，获得 ' . self::fmtSilver($cfg[1]) . '。');
        }
        return array(false, '操作不存在。');
    }
}
