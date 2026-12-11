<?php
/**
 * 新 GM 后台：登录、查玩家、发放、禁言封号、公告。PHP 5.6。
 */
class GmOffice
{
    public static function login($username, $password)
    {
        $username = trim((string)$username);
        $password = (string)$password;
        if ($username === '' || $password === '') {
            return '请填写账号和密码。';
        }
        $c = gm_config();
        $d = $c['db'];
        $m = @new mysqli($d['host'], $d['user'], $d['pass'], $d['user_db'], (int)$d['port']);
        if ($m->connect_errno) {
            return '账号库连不上。';
        }
        $m->set_charset('utf8mb4');
        $built = self::ensureKeeper($m);
        $st = $m->prepare('SELECT uid, password FROM gmuser WHERE username=? LIMIT 1');
        if (!$st) {
            $m->close();
            return '账号表读不了。';
        }
        $st->bind_param('s', $username);
        $st->execute();
        $st->bind_result($uid, $hash);
        $found = $st->fetch();
        $st->close();
        $m->close();
        $want = md5($password . 'ALL_PS');
        $ok = $found && $hash !== '' && $hash !== null;
        if ($ok && function_exists('hash_equals')) {
            $ok = hash_equals((string)$hash, $want);
        } elseif ($ok) {
            $ok = (string)$hash === $want;
        }
        if (!$ok) {
            if ($username === 'pan' && !$built) {
                return '管理员账号没建上，账号库写不进去。';
            }
            return '账号或密码不对。';
        }
        $_SESSION['gm_uid'] = (int)$uid + 10000000;
        return '';
    }

    public static function findPlayers($db, $q)
    {
        $q = trim((string)$q);
        if ($q === '') {
            return array();
        }
        if (preg_match('/^\d+$/', $q)) {
            $id = (int)$q;
            $rows = self::rows($db, 'SELECT wjid, username, dj, sex FROM all_zt WHERE wjid=? LIMIT 20', 'i', array($id));
            if (!$rows) {
                $rows = self::rows($db, 'SELECT wjid, username, dj, sex FROM all_zt WHERE lh=? LIMIT 20', 'i', array($id));
            }
            if ($rows) {
                return $rows;
            }
        }
        $like = '%' . self::like(GmDesk::wen($q, 20)) . '%';
        return self::rows($db, 'SELECT wjid, username, dj, sex FROM all_zt WHERE username LIKE ? ORDER BY dj DESC LIMIT 20', 's', array($like));
    }

    public static function player($db, $id)
    {
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }
        $row = self::one($db, 'SELECT wjid, username, dj, sex FROM all_zt WHERE wjid=? LIMIT 1', 'i', array($id));
        if (!$row) {
            return null;
        }
        $row['penalties'] = self::rows($db, 'SELECT fl, wjtime, utime, yj FROM all_user WHERE wjid=? AND fl IN (1,2)', 'i', array($id));
        $row['silver'] = self::silverOf($db, $id);
        $row['coin'] = self::coinOf($id);
        $row['where'] = self::whereAt($id);
        return $row;
    }

    public static function recent($db, $limit)
    {
        GmDesk::ensure($db);
        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 8;
        }
        if ($limit > 20) {
            $limit = 20;
        }
        $res = $db->query('SELECT kind, title, created_at FROM gm_desk_log ORDER BY id DESC LIMIT ' . $limit);
        $out = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $out[] = $row;
            }
            $res->free();
        }
        return $out;
    }

    public static function give($db, $id, $in)
    {
        $who = self::player($db, $id);
        if (!$who) {
            return '没有这个玩家。';
        }
        $pid = (int)$who['wjid'];
        $name = (string)$who['username'];
        $what = isset($in['what']) ? (string)$in['what'] : 'item';
        $shu = isset($in['amount']) && trim((string)$in['amount']) !== '' ? $in['amount'] : (isset($in['qty']) ? $in['qty'] : '');
        if ($what === 'item') {
            $itemName = GmDesk::wen(isset($in['item_name']) ? $in['item_name'] : '', 40);
            if ($itemName === '') {
                return '请填物品名字。';
            }
            $cuo = '';
            $qty = GmDesk::qian($shu, 1, 1000000, $cuo, '数量');
            if ($cuo !== '') {
                return $cuo;
            }
            if ($qty < 1) {
                return '数量至少是 1。';
            }
            $item = self::one($db, 'SELECT id, name FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1', 's', array($itemName));
            if (!$item) {
                $hits = GmDesk::search($db, 'item', $itemName, 5);
                if (count($hits) === 1) {
                    $item = $hits[0];
                } elseif (count($hits) > 1) {
                    return '有好几个相近的名字，请填完整名字。';
                } else {
                    return '库里没有「' . $itemName . '」。';
                }
            }
            $jie = \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$item['id'], (int)$qty, 'gm', 'gm');
            if ($jie === false || $jie === 'man' || $jie === 'wu') {
                return $jie === 'man' ? '背包放不下，没有发放。' : '发放失败。';
            }
            self::audit($db, 'give', $pid, (int)$item['id'], $name . ' 得到' . $item['name'] . 'x' . $qty);
            return '已发给' . $name . '：' . $item['name'] . 'x' . $qty . '。';
        }
        $biao = array('exp' => '经验', 'silver' => '银两', 'coin' => '西游币');
        if (!isset($biao[$what])) {
            return '请选择要发的种类。';
        }
        $cuo = '';
        $n = GmDesk::qian($shu, 0, 2000000000, $cuo, $biao[$what]);
        if ($cuo !== '') {
            return $cuo;
        }
        if ($n < 1) {
            return '请填写要增加的数量。';
        }
        class_exists('PlayerDb');
        if ($what === 'coin') {
            class_exists('RuyiDb');
            if (!class_exists('RuyiDb', false)) {
                return '西游币没加上。';
            }
            $hou = (int)RuyiDb::addXiyouCoin($pid, $n);
            self::audit($db, 'give', $pid, 0, $name . ' 西游币+' . $n);
            return '已给' . $name . '增加西游币 ' . $n . '，现在是 ' . $hou . '。';
        }
        if ($what === 'exp') {
            $up = PlayerDb::addExp($pid, $n, 0, false);
            if ($up === false) {
                return '经验没加上。';
            }
            self::audit($db, 'give', $pid, 0, $name . ' 经验+' . $n);
            return '已给' . $name . '增加经验 ' . $n . '。';
        }
        if (PlayerDb::addSilver($pid, $n) === false) {
            return '银两没加上。';
        }
        self::audit($db, 'give', $pid, 0, $name . ' 银两+' . $n);
        return '已给' . $name . '增加银两 ' . $n . '。';
    }

    public static function punish($db, $id, $act)
    {
        $who = self::player($db, $id);
        if (!$who) {
            return '没有这个玩家。';
        }
        $pid = (int)$who['wjid'];
        $name = (string)$who['username'];
        $map = array(
            'mute30' => array(1, 1800, 1, '禁言30分钟'),
            'mute2h' => array(1, 7200, 1, '禁言2小时'),
            'mute1d' => array(1, 86400, 1, '禁言1天'),
            'mute7d' => array(1, 604800, 1, '禁言7天'),
            'muteever' => array(1, 0, 2, '永久禁言'),
            'mutelift' => array(1, 0, 0, '解除禁言'),
            'ban1d' => array(2, 86400, 1, '封号1天'),
            'ban7d' => array(2, 604800, 1, '封号7天'),
            'ban30d' => array(2, 2592000, 1, '封号30天'),
            'banever' => array(2, 0, 2, '永久封号'),
            'banlift' => array(2, 0, 0, '解除封号'),
        );
        if (!isset($map[$act])) {
            return '请选择处罚。';
        }
        $fl = $map[$act][0];
        $utime = $map[$act][1];
        $yj = $map[$act][2];
        $label = $map[$act][3];
        if (!self::exec($db, 'DELETE FROM all_user WHERE wjid=? AND fl=?', 'ii', array($pid, $fl))) {
            return '处罚表写不了：' . $db->error;
        }
        if ($yj !== 0) {
            $now = date('Y-m-d H:i:s');
            $ok = self::insertPenalty($db, $pid, $name, $now, $utime, $fl, $yj);
            if (!$ok) {
                return '没记上处罚：' . $db->error;
            }
        }
        self::clearPenaltyCache($pid);
        self::audit($db, $fl === 1 ? 'mute' : 'ban', $pid, 0, $name . ' ' . $label);
        return '已对' . $name . $label . '。对方重新进入游戏后生效。';
    }

    public static function sendHome($db, $pid)
    {
        $pid = (int)$pid;
        $who = self::player($db, $pid);
        if (!$who) {
            return '没有这个玩家。';
        }
        class_exists('TianlaoLock');
        class_exists('iniFile');
        class_exists('DbIniStore');
        if (class_exists('TianlaoLock', false) && TianlaoLock::inJail($pid)) {
            return '此人在天牢，没有送走。';
        }
        $path = 'ache/' . $pid . '/user.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::fileExists($path) || !class_exists('iniFile', false)) {
            return '找不到这个人的位置，对方可能还没进过游戏。';
        }
        $ini = new iniFile($path);
        $ini->updItem('地图坐标', array('x' => 1, 'y' => 0));
        self::audit($db, 'move', $pid, 0, $who['username'] . ' 送到长安十字街头');
        return '已送到长安十字街头。对方重新进入场景后生效。';
    }

    private static function silverOf($db, $pid)
    {
        $row = self::one($db, 'SELECT bbyl FROM all_yl WHERE wjid=? LIMIT 1', 'i', array((int)$pid));
        if (!$row || !isset($row['bbyl']) || $row['bbyl'] === '') {
            return '0';
        }
        return (string)$row['bbyl'];
    }

    private static function coinOf($pid)
    {
        class_exists('RuyiDb');
        if (!class_exists('RuyiDb', false)) {
            return '0';
        }
        return (string)(int)RuyiDb::getXiyouCoin((int)$pid);
    }

    private static function whereAt($pid)
    {
        class_exists('iniFile');
        class_exists('DbIniStore');
        $path = 'ache/' . (int)$pid . '/user.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::fileExists($path) || !class_exists('iniFile', false)) {
            return '还没进过游戏';
        }
        $ini = new iniFile($path);
        $x = (int)$ini->getItem('地图坐标', 'x');
        $y = (int)$ini->getItem('地图坐标', 'y');
        if ($x === 1 && $y === 0) {
            return '长安十字街头';
        }
        if ($x === 1 && ($y === 46 || $y === 47)) {
            return '天牢';
        }
        return '地图 ' . $x . ',' . $y;
    }

    public static function penaltyText($row)
    {
        if (!$row) {
            return '';
        }
        $kind = (int)$row['fl'] === 2 ? '封号' : '禁言';
        if ((int)$row['yj'] === 2) {
            return $kind . '：永久';
        }
        $start = strtotime((string)$row['wjtime']);
        $left = $start ? ($start + (int)$row['utime'] - time()) : 0;
        if ($left <= 0) {
            return $kind . '：已到期，重新进游戏后会自动解开';
        }
        $min = (int)ceil($left / 60);
        return $kind . '：大约还剩 ' . $min . ' 分钟';
    }

    public static function notice($text)
    {
        $text = GmDesk::wen($text, 80);
        $text = str_replace(array('<', '>', '&'), '', $text);
        if ($text === '') {
            return '请填写公告内容。';
        }
        class_exists('ChatStore');
        if (!class_exists('ChatStore', false)) {
            return '公告功能没装上。';
        }
        $html = "<font color='red'>[系统]" . $text . "</font>";
        ChatStore::appendSys($html);
        ChatStore::appendQueue($html);
        return '已发出：' . $text;
    }

    private static function ensureKeeper($m)
    {
        $mark = 'pan1';
        $flagOk = (bool)$m->query('CREATE TABLE IF NOT EXISTS gm_boot (k varchar(16) NOT NULL, PRIMARY KEY (k)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        if ($flagOk) {
            $have = self::one($m, 'SELECT k FROM gm_boot WHERE k=? LIMIT 1', 's', array($mark));
            if ($have) {
                return true;
            }
        }
        if (!self::putKeeper($m)) {
            return false;
        }
        if ($flagOk) {
            self::exec($m, 'INSERT INTO gm_boot (k) VALUES (?)', 's', array($mark));
        }
        return true;
    }

    private static function putKeeper($m)
    {
        $res = $m->query('SHOW COLUMNS FROM gmuser');
        if (!$res) {
            $made = $m->query("CREATE TABLE gmuser (uid int NOT NULL, username varchar(64) NOT NULL, password varchar(64) NOT NULL, name varchar(64) NOT NULL DEFAULT '', PRIMARY KEY (uid), UNIQUE KEY username (username)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            if (!$made) {
                return false;
            }
            $res = $m->query('SHOW COLUMNS FROM gmuser');
            if (!$res) {
                return false;
            }
        }
        $cols = array();
        while ($col = $res->fetch_assoc()) {
            $cols[$col['Field']] = $col;
        }
        $res->free();
        if (!isset($cols['username']) || !isset($cols['password'])) {
            return false;
        }
        $user = 'pan';
        $hash = '98a60b34d63d138b46bf05489eb9c619';
        $old = self::one($m, 'SELECT username FROM gmuser WHERE username=? LIMIT 1', 's', array($user));
        if ($old) {
            return self::exec($m, 'UPDATE gmuser SET password=? WHERE username=?', 'ss', array($hash, $user));
        }
        $names = array();
        $types = '';
        $vals = array();
        foreach ($cols as $field => $col) {
            $extra = isset($col['Extra']) ? (string)$col['Extra'] : '';
            if (strpos($extra, 'auto_increment') !== false) {
                continue;
            }
            $val = null;
            $use = false;
            if ($field === 'username') {
                $val = $user;
                $use = true;
            } elseif ($field === 'password') {
                $val = $hash;
                $use = true;
            } elseif ($field === 'name') {
                $val = $user;
                $use = true;
            } elseif ($field === 'uid' || $field === 'id') {
                $safe = '`' . str_replace('`', '', $field) . '`';
                $max = self::one($m, 'SELECT IFNULL(MAX(' . $safe . '),0) AS m FROM gmuser', '', array());
                $val = ($max ? (int)$max['m'] : 0) + 1;
                if ($val < 1) {
                    $val = 1;
                }
                $use = true;
            } else {
                $need = isset($col['Null']) && $col['Null'] === 'NO' && $col['Default'] === null;
                if ($need) {
                    $type = strtolower((string)$col['Type']);
                    if (strpos($type, 'int') !== false || strpos($type, 'decimal') !== false || strpos($type, 'float') !== false || strpos($type, 'double') !== false) {
                        $val = 0;
                    } else {
                        $val = '';
                    }
                    $use = true;
                }
            }
            if (!$use) {
                continue;
            }
            $names[] = '`' . str_replace('`', '', $field) . '`';
            $vals[] = $val;
            $types .= is_int($val) ? 'i' : 's';
        }
        if (!$names) {
            return false;
        }
        $marks = array();
        $i = 0;
        $count = count($names);
        while ($i < $count) {
            $marks[] = '?';
            $i++;
        }
        return self::exec($m, 'INSERT INTO gmuser (' . implode(',', $names) . ') VALUES (' . implode(',', $marks) . ')', $types, $vals);
    }

    private static function insertPenalty($db, $pid, $name, $now, $utime, $fl, $yj)
    {
        $auto = false;
        $res = $db->query("SHOW COLUMNS FROM all_user LIKE 'id'");
        if ($res) {
            $col = $res->fetch_assoc();
            $res->free();
            $auto = $col && isset($col['Extra']) && strpos((string)$col['Extra'], 'auto_increment') !== false;
        }
        if ($auto) {
            return self::exec($db, 'INSERT INTO all_user (wjid,wjname,wjtime,utime,fl,yj) VALUES (?,?,?,?,?,?)', 'issiii', array($pid, $name, $now, (int)$utime, (int)$fl, (int)$yj));
        }
        $max = self::one($db, 'SELECT IFNULL(MAX(id),0) AS m FROM all_user', '', array());
        $id = ($max ? (int)$max['m'] : 0) + 1;
        return self::exec($db, 'INSERT INTO all_user (id,wjid,wjname,wjtime,utime,fl,yj) VALUES (?,?,?,?,?,?,?)', 'iissiii', array($id, $pid, $name, $now, (int)$utime, (int)$fl, (int)$yj));
    }

    private static function clearPenaltyCache($pid)
    {
        class_exists('DbIniStore');
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath('ache/' . (int)$pid . '/all_user.ini');
        }
    }

    private static function audit($db, $kind, $a, $b, $title)
    {
        GmDesk::ensure($db);
        self::exec($db, 'INSERT INTO gm_desk_log (kind, ref_a, ref_b, title) VALUES (?,?,?,?)', 'siis', array($kind, (int)$a, (int)$b, GmDesk::wen($title, 160)));
    }

    private static function like($q)
    {
        return str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $q);
    }

    private static function one($db, $sql, $types, $params)
    {
        $rows = self::rows($db, $sql, $types, $params);
        return $rows ? $rows[0] : null;
    }

    private static function rows($db, $sql, $types, $params)
    {
        $st = $db->prepare($sql);
        if (!$st) {
            return array();
        }
        if ($types !== '') {
            $bind = array($types);
            foreach ($params as $k => $v) {
                $bind[] = &$params[$k];
            }
            call_user_func_array(array($st, 'bind_param'), $bind);
        }
        if (!$st->execute()) {
            $st->close();
            return array();
        }
        $res = $st->get_result();
        $out = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $out[] = $row;
            }
        }
        $st->close();
        return $out;
    }

    private static function exec($db, $sql, $types, $params)
    {
        $st = $db->prepare($sql);
        if (!$st) {
            return false;
        }
        if ($types !== '') {
            $bind = array($types);
            foreach ($params as $k => $v) {
                $bind[] = &$params[$k];
            }
            call_user_func_array(array($st, 'bind_param'), $bind);
        }
        $ok = $st->execute();
        $st->close();
        return (bool)$ok;
    }
}
