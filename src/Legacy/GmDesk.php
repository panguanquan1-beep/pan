<?php
/**
 * GM 后台：新增任务物品和怪物掉落。只写库里已有的表，不改原有掉落。PHP 5.6。
 */
class GmDesk
{
    public static function qian($raw, $default, $max, &$cuo, $label)
    {
        $raw = trim(str_replace(array(',', '，', ' '), '', (string)$raw));
        if ($raw === '') {
            return (int)$default;
        }
        $n = 0;
        if (preg_match('/^(\d{1,6})万$/u', $raw, $m)) {
            $n = (int)$m[1] * 10000;
        } elseif (preg_match('/^\d{1,10}$/', $raw)) {
            $n = (int)$raw;
        } else {
            $cuo = $label . '请填数字，例如 5000 或 5万。';
            return 0;
        }
        if ($n < 0) {
            $n = 0;
        }
        if ($n > $max) {
            $n = (int)$max;
        }
        return $n;
    }

    public static function wen($raw, $max)
    {
        $raw = trim((string)$raw);
        if (function_exists('mb_substr')) {
            return mb_substr($raw, 0, (int)$max, 'UTF-8');
        }
        return substr($raw, 0, (int)$max);
    }

    public static function ensure($db)
    {
        $sql = "CREATE TABLE IF NOT EXISTS gm_desk_log (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            kind VARCHAR(16) NOT NULL,
            ref_a INT NOT NULL DEFAULT 0,
            ref_b INT NOT NULL DEFAULT 0,
            title VARCHAR(160) NOT NULL DEFAULT '',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY kind_ref (kind, ref_a, ref_b)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        return (bool)$db->query($sql);
    }

    public static function search($db, $kind, $q, $limit)
    {
        $q = self::wen($q, 40);
        if ($q === '') {
            return array();
        }
        $like = '%' . self::like($q) . '%';
        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 12;
        }
        if ($kind === 'monster') {
            $lv = self::has($db, 'monster_def', 'lv') ? ', lv' : ', 0 AS lv';
            $sql = 'SELECT id, name' . $lv . ' FROM monster_def WHERE name LIKE ? ORDER BY id LIMIT ' . $limit;
        } elseif ($kind === 'npc') {
            $sql = 'SELECT id, name, (SELECT CONCAT(dtx, \',\', dty) FROM map_npc WHERE npc_id=npc_def.id ORDER BY dtx, dty LIMIT 1) AS dian FROM npc_def WHERE name LIKE ? ORDER BY id LIMIT ' . $limit;
        } else {
            $sql = 'SELECT id, name FROM item_def WHERE name LIKE ? ORDER BY id LIMIT ' . $limit;
        }
        return self::rows($db, $sql, 's', array($like));
    }

    public static function plan($db, $in)
    {
        self::ensure($db);
        $cuo = '';
        $itemName = self::wen(isset($in['item_name']) ? $in['item_name'] : '', 32);
        if ($itemName === '') {
            return array('ok' => false, 'cuo' => '请先填物品名字。');
        }
        $monster = self::resolve($db, 'monster', isset($in['monster_id']) ? (int)$in['monster_id'] : 0, isset($in['monster_q']) ? $in['monster_q'] : '');
        if ($monster['cuo'] !== '') {
            return array('ok' => false, 'cuo' => $monster['cuo']);
        }
        $npc = self::resolve($db, 'npc', isset($in['npc_id']) ? (int)$in['npc_id'] : 0, isset($in['npc_q']) ? $in['npc_q'] : '');
        if ($npc['cuo'] !== '') {
            return array('ok' => false, 'cuo' => $npc['cuo']);
        }
        $turn = self::resolve($db, 'npc', isset($in['turnin_id']) ? (int)$in['turnin_id'] : 0, isset($in['turnin_q']) ? $in['turnin_q'] : '');
        if ($turn['cuo'] !== '') {
            return array('ok' => false, 'cuo' => '交任务的人：' . $turn['cuo']);
        }
        $need = (int)self::clamp(isset($in['need']) ? $in['need'] : 10, 10, 1, 999);
        $pct = (int)self::clamp(isset($in['pct']) ? $in['pct'] : 30, 30, 1, 100);
        $dropQty = (int)self::clamp(isset($in['drop_qty']) ? $in['drop_qty'] : 1, 1, 1, 20);
        $level = (int)self::clamp(isset($in['level']) ? $in['level'] : 1, 1, 1, 200);
        $exp = self::qian(isset($in['exp']) ? $in['exp'] : '', 5000, 2000000000, $cuo, '奖励经验');
        if ($cuo !== '') {
            return array('ok' => false, 'cuo' => $cuo);
        }
        $silver = self::qian(isset($in['silver']) ? $in['silver'] : '', 2000, 2000000000, $cuo, '奖励银两');
        if ($cuo !== '') {
            return array('ok' => false, 'cuo' => $cuo);
        }
        $kinds = array('支线' => 1, '每日' => 1, '赏金' => 1);
        $kind = isset($in['kind']) ? (string)$in['kind'] : '支线';
        if (!isset($kinds[$kind])) {
            $kind = '支线';
        }
        $bonus = self::resolve($db, 'item', isset($in['bonus_id']) ? (int)$in['bonus_id'] : 0, isset($in['bonus_q']) ? $in['bonus_q'] : '');
        if ($bonus['cuo'] !== '') {
            return array('ok' => false, 'cuo' => '额外奖励：' . $bonus['cuo']);
        }
        $bonusQty = (int)self::clamp(isset($in['bonus_qty']) ? $in['bonus_qty'] : 1, 1, 1, 99);
        $have = self::itemByName($db, $itemName);
        $questName = self::wen(isset($in['quest_name']) ? $in['quest_name'] : '', 40);
        if ($questName === '') {
            $questName = '收集' . $itemName;
        }
        $desc = self::wen(isset($in['item_desc']) ? $in['item_desc'] : '', 200);
        if ($desc === '') {
            $desc = '任务物品请勿丢弃!';
        }
        $monsterName = $monster['id'] > 0 ? $monster['name'] : '';
        $who = $npc['id'] > 0 ? $npc['name'] : '';
        $back = $turn['id'] > 0 ? $turn['id'] : $npc['id'];
        $backName = $turn['id'] > 0 ? $turn['name'] : $who;
        $shuoming = $who !== '' ? ($who . '：请帮我收集' . $itemName . 'x' . $need . '。') : ('收集' . $itemName . 'x' . $need . '。');
        if ($monsterName !== '') {
            $shuoming .= '打' . $monsterName . '有机会得到。';
        }
        $dropState = 'none';
        if ($monster['id'] > 0 && $have) {
            $dropState = self::dropState($db, $monster['id'], (int)$have['id']);
        } elseif ($monster['id'] > 0) {
            $dropState = 'new';
        }
        return array(
            'ok' => true,
            'cuo' => '',
            'item_name' => $itemName,
            'item_desc' => $desc,
            'item_id' => $have ? (int)$have['id'] : 0,
            'item_new' => $have ? 0 : 1,
            'monster_id' => $monster['id'],
            'monster_name' => $monsterName,
            'npc_id' => $npc['id'],
            'npc_name' => $who,
            'turnin_id' => $back,
            'turnin_name' => $backName,
            'need' => $need,
            'pct' => $pct,
            'drop_qty' => $dropQty,
            'drop_state' => $dropState,
            'level' => $level,
            'exp' => $exp,
            'silver' => $silver,
            'kind' => $kind,
            'quest_name' => $questName,
            'descr' => self::wen($shuoming, 400),
            'bonus_id' => $bonus['id'],
            'bonus_name' => $bonus['id'] > 0 ? $bonus['name'] : '',
            'bonus_qty' => $bonusQty,
        );
    }

    public static function commit($db, $plan)
    {
        self::ensure($db);
        $lines = array();
        $itemId = (int)$plan['item_id'];
        if ($itemId <= 0) {
            $itemId = self::nextId($db, 'item_def', 180001);
            if ($itemId <= 0) {
                return array('ok' => false, 'lines' => array('物品编号没有空位，没有写入。'));
            }
            $data = array(
                'id' => $itemId,
                'name' => $plan['item_name'],
                'category_id' => 4,
                'type_text' => '任务',
                'description' => $plan['item_desc'],
                'level_req' => 1,
                'stackable' => 1,
                'max_stack' => 9999,
                'usable' => 0,
                'consume_on_use' => 0,
                'can_sell' => 0,
                'can_drop' => 1,
                'enabled' => 1,
                'weight' => 1,
                'bind' => 0,
                'bind_type' => 0,
            );
            if (!self::insert($db, 'item_def', $data)) {
                return array('ok' => false, 'lines' => array('物品没写进库：' . $db->error));
            }
            if (class_exists('ItemDb', false) && method_exists('ItemDb', 'clearDef')) {
                ItemDb::clearDef();
            }
            self::log($db, 'item', $itemId, 0, $plan['item_name']);
            $lines[] = '已新增物品' . $plan['item_name'] . '（编号 ' . $itemId . '）。背包里不能直接使用，交给任务 NPC 即可。';
        } else {
            $lines[] = '物品' . $plan['item_name'] . '库里已经有了（编号 ' . $itemId . '），这次直接用它，没有改原来的属性。';
        }
        if ((int)$plan['monster_id'] > 0) {
            $state = $plan['drop_state'];
            if ($state === 'new' && self::dropState($db, (int)$plan['monster_id'], $itemId) !== 'none') {
                $state = self::dropState($db, (int)$plan['monster_id'], $itemId);
            }
            if ($state === 'official') {
                $lines[] = $plan['monster_name'] . '本来就会掉' . $plan['item_name'] . '，原来的几率没改。';
            } elseif ($state === 'ours') {
                self::writeDrop($db, (int)$plan['monster_id'], $itemId, (int)$plan['drop_qty'], (int)$plan['pct'], true);
                $lines[] = '已把' . $plan['monster_name'] . '掉' . $plan['item_name'] . '改成 ' . (int)$plan['pct'] . '%，每次 ' . (int)$plan['drop_qty'] . ' 个。';
            } else {
                if (!self::writeDrop($db, (int)$plan['monster_id'], $itemId, (int)$plan['drop_qty'], (int)$plan['pct'], false)) {
                    $lines[] = '掉落没写上：' . $db->error;
                } else {
                    self::log($db, 'drop', (int)$plan['monster_id'], $itemId, $plan['monster_name'] . '掉' . $plan['item_name']);
                    $lines[] = $plan['monster_name'] . '有 ' . (int)$plan['pct'] . '% 几率掉落' . $plan['item_name'] . 'x' . (int)$plan['drop_qty'] . '。';
                }
            }
        } else {
            $lines[] = '没有填怪物，所以没有挂掉落。';
        }
        if ((int)$plan['npc_id'] > 0) {
            $qid = self::nextId($db, 'quest_def', 800001);
            if ($qid <= 0) {
                $lines[] = '任务编号没有空位，任务没建。物品和掉落保留。';
            } else {
                $reward = '';
                if ((int)$plan['bonus_id'] > 0) {
                    $reward = (int)$plan['bonus_id'] . ':' . (int)$plan['bonus_qty'];
                }
                $data = array(
                    'id' => $qid,
                    'kind' => $plan['kind'],
                    'tag' => '',
                    'area' => '',
                    'name' => $plan['quest_name'],
                    'min_level' => (int)$plan['level'],
                    'giver_npc' => (int)$plan['npc_id'],
                    'turnin_npc' => (int)$plan['turnin_id'],
                    'descr' => $plan['descr'],
                    'goal_type' => 'item',
                    'goal_ref' => (string)$itemId,
                    'goal_qty' => (int)$plan['need'],
                    'accept_exp' => 0,
                    'accept_silver' => 0,
                    'accept_items' => '',
                    'done_text' => '谢谢，这些我收下了。',
                    'done_level' => 0,
                    'reward_exp' => (int)$plan['exp'],
                    'reward_silver' => (int)$plan['silver'],
                    'reward_items' => $reward,
                    'talk_text' => '',
                    'talk_items' => '',
                    'in_menu' => 1,
                    'menu_loc' => '',
                    'menu_goto' => '',
                );
                if (!self::insert($db, 'quest_def', $data)) {
                    $lines[] = '任务没写成：' . $db->error;
                } else {
                    self::log($db, 'quest', $qid, $itemId, $plan['quest_name']);
                    $jiao = $plan['turnin_name'] !== '' ? $plan['turnin_name'] : $plan['npc_name'];
                    $lines[] = '任务「' . $plan['quest_name'] . '」已挂到「' . $plan['npc_name'] . '」。收集' . $plan['item_name'] . 'x' . (int)$plan['need'] . '，回到「' . $jiao . '」交。';
                    $lines[] = '种类是' . $plan['kind'] . '，' . (int)$plan['level'] . '级可接，奖励经验 ' . (int)$plan['exp'] . '、银两 ' . (int)$plan['silver']
                        . ($plan['bonus_name'] !== '' ? '、' . $plan['bonus_name'] . 'x' . (int)$plan['bonus_qty'] : '') . '。';
                    if ($plan['kind'] === '每日') {
                        $lines[] = '每日任务交完后，要到第二天才能再接。';
                    } else {
                        $lines[] = '这个任务每人只能做一次。';
                    }
                }
            }
        } else {
            $lines[] = '没有填接任务的人，所以没建任务。玩家还接不到。';
        }
        return array('ok' => true, 'lines' => $lines);
    }

    public static function dropsOfMonster($db, $q)
    {
        $q = self::wen($q, 40);
        if ($q === '') {
            return array();
        }
        $like = '%' . self::like($q) . '%';
        $sql = 'SELECT a.id AS monster_id, a.name AS monster_name, b.id AS item_id, b.name AS item_name, m.qty, m.chance_num, m.chance_den
            FROM monster_drop m
            JOIN monster_def a ON a.id=m.npc_id
            JOIN item_def b ON b.id=m.item_id
            WHERE a.name LIKE ? OR b.name LIKE ?
            ORDER BY a.id, b.id LIMIT 40';
        return self::rows($db, $sql, 'ss', array($like, $like));
    }

    public static function questsLike($db, $q)
    {
        $q = self::wen($q, 40);
        if ($q === '') {
            return array();
        }
        $like = '%' . self::like($q) . '%';
        return self::rows($db, 'SELECT id, kind, name, min_level, goal_qty FROM quest_def WHERE name LIKE ? ORDER BY id DESC LIMIT 10', 's', array($like));
    }

    public static function recent($db)
    {
        if (!self::has($db, 'gm_desk_log', 'id')) {
            return array();
        }
        $sql = "SELECT l.id, l.kind, l.ref_a, l.ref_b, l.title, l.created_at,
            q.min_level, q.goal_qty, q.reward_exp, q.reward_silver, q.kind AS quest_kind,
            d.qty, d.chance_num, d.chance_den
            FROM gm_desk_log l
            LEFT JOIN quest_def q ON l.kind='quest' AND q.id=l.ref_a
            LEFT JOIN monster_drop d ON l.kind='drop' AND d.npc_id=l.ref_a AND d.item_id=l.ref_b
            WHERE l.kind IN ('item','drop','quest')
            ORDER BY l.id DESC LIMIT 20";
        $res = $db->query($sql);
        $out = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $out[] = $row;
            }
            $res->free();
        }
        return $out;
    }

    public static function updateOwnDrop($db, $monsterId, $itemId, $pct, $qty)
    {
        $monsterId = (int)$monsterId;
        $itemId = (int)$itemId;
        if (!self::owned($db, 'drop', $monsterId, $itemId)) {
            return '这是原来就有的掉落，这里不改。';
        }
        $pct = (int)self::clamp($pct, 30, 1, 100);
        $qty = (int)self::clamp($qty, 1, 1, 20);
        if (!self::writeDrop($db, $monsterId, $itemId, $qty, $pct, true)) {
            return '没改成：' . $db->error;
        }
        return '掉落已改成 ' . $pct . '%，每次 ' . $qty . ' 个。';
    }

    public static function removeOwnDrop($db, $monsterId, $itemId)
    {
        $monsterId = (int)$monsterId;
        $itemId = (int)$itemId;
        if (!self::owned($db, 'drop', $monsterId, $itemId)) {
            return '这是原来就有的掉落，这里不删。';
        }
        $ok = self::exec($db, 'DELETE FROM monster_drop WHERE npc_id=? AND item_id=?', 'ii', array($monsterId, $itemId));
        if (!$ok) {
            return '没删掉：' . $db->error;
        }
        self::exec($db, "DELETE FROM gm_desk_log WHERE kind='drop' AND ref_a=? AND ref_b=?", 'ii', array($monsterId, $itemId));
        return '这条掉落已删除。';
    }

    public static function tuneQuest($db, $qid, $in)
    {
        $qid = (int)$qid;
        if (!self::owned($db, 'quest', $qid, 0)) {
            return '只能改这个页面新建的任务。';
        }
        $cuo = '';
        $exp = self::qian(isset($in['exp']) ? $in['exp'] : '', 0, 2000000000, $cuo, '奖励经验');
        if ($cuo !== '') {
            return $cuo;
        }
        $silver = self::qian(isset($in['silver']) ? $in['silver'] : '', 0, 2000000000, $cuo, '奖励银两');
        if ($cuo !== '') {
            return $cuo;
        }
        $need = (int)self::clamp(isset($in['need']) ? $in['need'] : 1, 1, 1, 999);
        $level = (int)self::clamp(isset($in['level']) ? $in['level'] : 1, 1, 1, 200);
        $ok = self::exec($db, 'UPDATE quest_def SET reward_exp=?, reward_silver=?, goal_qty=?, min_level=? WHERE id=?', 'iiiii', array($exp, $silver, $need, $level, $qid));
        if (!$ok) {
            return '没改成：' . $db->error;
        }
        return '任务已改：' . $level . '级可接，收集 ' . $need . ' 个，经验 ' . $exp . '，银两 ' . $silver . '。';
    }

    public static function shelfQuest($db, $qid, $shelf)
    {
        $qid = (int)$qid;
        if (!self::owned($db, 'quest', $qid, 0)) {
            return '只能下架这个页面新建的任务。';
        }
        if ($shelf) {
            $ok = self::exec($db, 'UPDATE quest_def SET min_level=9999 WHERE id=?', 'i', array($qid));
            return $ok ? '已下架。新玩家接不到，已经接了的还能交。' : ('没下架：' . $db->error);
        }
        $ok = self::exec($db, 'UPDATE quest_def SET min_level=1 WHERE id=?', 'i', array($qid));
        return $ok ? '已重新上架，1级可接。' : ('没上架：' . $db->error);
    }

    private static function resolve($db, $kind, $id, $q)
    {
        $id = (int)$id;
        $q = self::wen($q, 40);
        $table = $kind === 'monster' ? 'monster_def' : ($kind === 'npc' ? 'npc_def' : 'item_def');
        $biao = $kind === 'monster' ? '怪物' : ($kind === 'npc' ? 'NPC' : '物品');
        if ($id > 0) {
            $row = self::one($db, 'SELECT id, name FROM `' . $table . '` WHERE id=? LIMIT 1', 'i', array($id));
            if ($row) {
                return array('id' => (int)$row['id'], 'name' => $row['name'], 'cuo' => '');
            }
        }
        if ($q === '') {
            return array('id' => 0, 'name' => '', 'cuo' => '');
        }
        $rows = self::search($db, $kind, $q, 12);
        if (!$rows) {
            return array('id' => 0, 'name' => '', 'cuo' => '没有找到' . $biao . '「' . $q . '」。请换个名字，或先点查找再选择。');
        }
        if (count($rows) === 1) {
            return array('id' => (int)$rows[0]['id'], 'name' => $rows[0]['name'], 'cuo' => '');
        }
        foreach ($rows as $row) {
            if ($row['name'] === $q) {
                return array('id' => (int)$row['id'], 'name' => $row['name'], 'cuo' => '');
            }
        }
        return array('id' => 0, 'name' => '', 'cuo' => $biao . '「' . $q . '」有好几个，请先点查找，再点选一个。');
    }

    private static function itemByName($db, $name)
    {
        return self::one($db, 'SELECT id, name FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1', 's', array($name));
    }

    private static function dropState($db, $monsterId, $itemId)
    {
        $row = self::one($db, 'SELECT npc_id FROM monster_drop WHERE npc_id=? AND item_id=? LIMIT 1', 'ii', array((int)$monsterId, (int)$itemId));
        if (!$row) {
            return 'none';
        }
        if (self::owned($db, 'drop', (int)$monsterId, (int)$itemId)) {
            return 'ours';
        }
        return 'official';
    }

    private static function owned($db, $kind, $a, $b)
    {
        if (!self::has($db, 'gm_desk_log', 'id')) {
            return false;
        }
        if ($kind === 'quest') {
            $row = self::one($db, "SELECT id FROM gm_desk_log WHERE kind='quest' AND ref_a=? LIMIT 1", 'i', array((int)$a));
        } else {
            $row = self::one($db, "SELECT id FROM gm_desk_log WHERE kind='drop' AND ref_a=? AND ref_b=? LIMIT 1", 'ii', array((int)$a, (int)$b));
        }
        return (bool)$row;
    }

    private static function writeDrop($db, $monsterId, $itemId, $qty, $pct, $update)
    {
        if ($update) {
            return self::exec($db, 'UPDATE monster_drop SET qty=?, chance_num=?, chance_den=100 WHERE npc_id=? AND item_id=?', 'iiii', array($qty, $pct, $monsterId, $itemId));
        }
        return self::exec($db, 'INSERT INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den) VALUES (?,?,?,?,100)', 'iiii', array($monsterId, $itemId, $qty, $pct));
    }

    private static function log($db, $kind, $a, $b, $title)
    {
        if (!self::has($db, 'gm_desk_log', 'id')) {
            return;
        }
        self::exec($db, 'INSERT INTO gm_desk_log (kind, ref_a, ref_b, title) VALUES (?,?,?,?)', 'siis', array($kind, (int)$a, (int)$b, self::wen($title, 160)));
    }

    private static function nextId($db, $table, $floor)
    {
        if ($table !== 'item_def' && $table !== 'quest_def') {
            return 0;
        }
        $res = $db->query('SELECT IFNULL(MAX(id),0) AS m FROM `' . $table . '`');
        $m = 0;
        if ($res) {
            $row = $res->fetch_assoc();
            $m = $row ? (int)$row['m'] : 0;
            $res->free();
        }
        $n = $m >= (int)$floor ? $m + 1 : (int)$floor;
        for ($i = 0; $i < 30; $i++) {
            $row = self::one($db, 'SELECT id FROM `' . $table . '` WHERE id=? LIMIT 1', 'i', array($n));
            if (!$row) {
                return $n;
            }
            $n++;
        }
        return 0;
    }

    private static function insert($db, $table, $data)
    {
        if ($table !== 'item_def' && $table !== 'quest_def') {
            return false;
        }
        $cols = self::fields($db, $table);
        $names = array();
        $marks = array();
        $types = '';
        $params = array();
        foreach ($data as $k => $v) {
            if (!isset($cols[$k])) {
                continue;
            }
            $names[] = '`' . $k . '`';
            $marks[] = '?';
            if (is_int($v)) {
                $types .= 'i';
                $params[] = $v;
            } else {
                $types .= 's';
                $params[] = (string)$v;
            }
        }
        if (!$names) {
            return false;
        }
        $sql = 'INSERT INTO `' . $table . '` (' . implode(',', $names) . ') VALUES (' . implode(',', $marks) . ')';
        return self::exec($db, $sql, $types, $params);
    }

    private static function fields($db, $table)
    {
        static $cache = array();
        if (isset($cache[$table])) {
            return $cache[$table];
        }
        $cache[$table] = array();
        $res = $db->query('SHOW COLUMNS FROM `' . $table . '`');
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $cache[$table][$row['Field']] = true;
            }
            $res->free();
        }
        return $cache[$table];
    }

    private static function has($db, $table, $col)
    {
        $cols = self::fields($db, $table);
        return isset($cols[$col]);
    }

    private static function clamp($raw, $default, $min, $max)
    {
        $raw = trim((string)$raw);
        if ($raw === '' || !preg_match('/^\d+$/', $raw)) {
            return (int)$default;
        }
        $n = (int)$raw;
        if ($n < $min) {
            $n = (int)$min;
        }
        if ($n > $max) {
            $n = (int)$max;
        }
        return $n;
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
