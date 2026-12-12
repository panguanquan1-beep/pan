<?php
require_once __DIR__ . '/wan.php';
require_once __DIR__ . '/../Game/Front/player_online.php';

/** Phase D：任务（quest_def / player_quest） */
require_once __DIR__ . '/ItemDb.php';

class QuestDb
{
    public static $KINDS = array('主线', '支线', '关键', '副本', '每日', '赏金', '阵营', '转职');

    private static $liveFixes = false;

    /** gx 不导 SQL。西域商人奖励、以及今天被胜利页提前交掉的新手训练员每日，都在这里补。 */
    private static function ensureLiveFixes()
    {
        if (self::$liveFixes) return;
        self::$liveFixes = true;
        $db = ItemDb::conn();
        if (!$db) return;
        self::ensureXiyuBonus($db);
        self::ensureTrainerReopen($db);
        self::ensureTrapMainline($db);
        self::ensureHunter1265($db);
        self::ensurePineRoute($db);
        self::ensureUtf8Text($db);
    }

    /**
     * 已接任务名若还是 GBK，详情页按 UTF-8 转义后整行变空，列表只剩序号。
     * 转成 UTF-8 再写回。已经是 UTF-8 的不改。
     */
    private static function ensureUtf8Text($db)
    {
        $flag = 'quest_text_utf8_1';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $want = array('name', 'tag', 'area', 'descr', 'done_text', 'talk_text', 'menu_loc');
        $cols = array();
        $show = @$db->query('SHOW COLUMNS FROM quest_def');
        if (!$show) return;
        while ($c = $show->fetch_assoc()) {
            if (in_array($c['Field'], $want, true)) $cols[] = $c['Field'];
        }
        $show->free();
        if (!$cols) return;
        $res = @$db->query('SELECT id, `' . implode('`, `', $cols) . '` FROM quest_def');
        if (!$res) return;
        $ok = true;
        while ($row = $res->fetch_assoc()) {
            $sets = array();
            $vals = array();
            foreach ($cols as $c) {
                $raw = isset($row[$c]) ? (string)$row[$c] : '';
                if ($raw === '' || self::utf8Ok($raw)) continue;
                $fixed = self::repairText($raw);
                if ($fixed === '' || $fixed === $raw) continue;
                $sets[] = '`' . $c . '`=?';
                $vals[] = $fixed;
            }
            if (!$sets) continue;
            $vals[] = (int)$row['id'];
            $st = @$db->prepare('UPDATE quest_def SET ' . implode(',', $sets) . ' WHERE id=?');
            if (!$st) { $ok = false; continue; }
            $types = str_repeat('s', count($vals) - 1) . 'i';
            $refs = array($types);
            foreach ($vals as $k => $v) $refs[] = &$vals[$k];
            $bound = call_user_func_array(array($st, 'bind_param'), $refs);
            if (!$bound || !$st->execute()) $ok = false;
            $st->close();
        }
        $res->free();
        if ($ok && class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    /** 与 iv_utf8_seq 同一套。不用 preg 的 u 模式，避免把合法 UTF-8 再按 GBK 拆开。 */
    private static function utf8Seq($s, $i)
    {
        $len = strlen($s);
        if ($i >= $len) return 0;
        $b = ord($s[$i]);
        if ($b < 0x80) return 1;
        if ($b < 0xC2 || $b > 0xF4) return 0;
        $need = $b < 0xE0 ? 2 : ($b < 0xF0 ? 3 : 4);
        if ($i + $need > $len) return 0;
        $cp = $b & ((1 << (7 - $need)) - 1);
        for ($j = 1; $j < $need; $j++) {
            $c = ord($s[$i + $j]);
            if (($c & 0xC0) !== 0x80) return 0;
            $cp = ($cp << 6) | ($c & 0x3F);
        }
        if ($need === 3 && $cp < 0x800) return 0;
        if ($need === 4 && $cp < 0x10000) return 0;
        if ($cp > 0x10FFFF || ($cp >= 0xD800 && $cp <= 0xDFFF)) return 0;
        return $need;
    }

    private static function utf8Ok($s)
    {
        $len = strlen($s);
        for ($i = 0; $i < $len; ) {
            $n = self::utf8Seq($s, $i);
            if ($n < 1) return false;
            $i += $n;
        }
        return true;
    }

    private static function repairText($s)
    {
        $s = (string)$s;
        if ($s === '' || !function_exists('iconv') || self::utf8Ok($s)) return $s;
        $out = '';
        $len = strlen($s);
        $i = 0;
        while ($i < $len) {
            $b = ord($s[$i]);
            if ($b < 0x80) { $out .= $s[$i]; $i++; continue; }
            $n = self::utf8Seq($s, $i);
            if ($n >= 3) {
                $out .= substr($s, $i, $n);
                $i += $n;
                continue;
            }
            if ($i + 1 < $len && $b >= 0x81 && $b <= 0xFE) {
                $t = ord($s[$i + 1]);
                if ($t >= 0x40 && $t !== 0x7F && $t <= 0xFE) {
                    $c = @iconv('GBK', 'UTF-8//IGNORE', substr($s, $i, 2));
                    if (is_string($c) && $c !== '' && self::utf8Ok($c)) {
                        $out .= $c;
                        $i += 2;
                        continue;
                    }
                }
            }
            if ($n >= 1) {
                $out .= substr($s, $i, $n);
                $i += $n;
                continue;
            }
            $i++;
        }
        return $out === '' ? $s : $out;
    }

    /**
     * 恢复药方追鹿：人是从方寸山下走进松树林(2，3)的。
     * 捕兽夹、蹄印和鹿都顺着左边这一路出现。旧库还写着林子另一头，点入口对不上。
     */
    private static function ensurePineRoute($db)
    {
        $flag = 'quest_pine_23_route';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $col = @$db->query("SHOW COLUMNS FROM quest_def LIKE 'descr'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        @$db->query("UPDATE npc_def SET name='被夹住的雄鹿' WHERE id=1562");
        @$db->query("INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (1586,30441,'？捡起银杏果',7,'blue')
            ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id), name=VALUES(name), page=VALUES(page)");
        $moves = array(1560 => 11, 1561 => 4, 1562 => 4, 1563 => 5, 1564 => 10, 1565 => 5);
        foreach ($moves as $nid => $dty) {
            @$db->query('UPDATE map_npc SET dty=' . (int)$dty . ' WHERE dtx=11 AND npc_id=' . (int)$nid);
        }
        @$db->query('DELETE FROM map_npc WHERE dtx=11 AND npc_id IN (30421,30422,30423,30424,30425,30426)');
        $quick = array(1266 => 5, 1267 => 5, 1268 => 4, 1269 => 11, 1270 => 10, 1271 => 5, 1272 => 4);
        foreach ($quick as $qid => $dty) {
            if (!$db->query('UPDATE quest_def SET quick_dtx=11, quick_dty=' . (int)$dty . ', quick_fee=100 WHERE id=' . (int)$qid)) return;
        }
        $repls = array(
            1266 => array('捕兽夹位置松林(4,1)', '捕兽夹就在你进来的松树林(2，3)'),
            1267 => array('(去2.2)', '(往左到松树林(1，3))'),
            1268 => array('(去3.2)', '(往下到松树林(1，2))'),
            1269 => array('往下边', '往右边'),
            1270 => array('往左边', '往上边'),
            1271 => array('往上边', '往左边'),
        );
        foreach ($repls as $qid => $pair) {
            $from = $db->real_escape_string($pair[0]);
            $to = $db->real_escape_string($pair[1]);
            if (!$db->query("UPDATE quest_def SET descr=REPLACE(descr,'" . $from . "','" . $to . "') WHERE id=" . (int)$qid)) return;
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    /**
     * 1265 就是方寸山下和猎户说话。旧补丁只在目标还是霜儿时才改，
     * 目标编号已经变成别的旧号时补丁记过一次就不再跑，点猎户交不掉。
     */
    private static function ensureHunter1265($db)
    {
        $flag = 'quest_hunter_1265_v2';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $col = @$db->query("SHOW COLUMNS FROM quest_def LIKE 'goal_ref'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        @$db->query("INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (1585,30440,'猎户',7,'blue')
            ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id), name=VALUES(name), page=VALUES(page)");
        @$db->query("INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
            SELECT 10,14,-9,1585,'below_img' FROM DUAL
            WHERE NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=10 AND dty=14 AND npc_id=1585)");
        $sql = "UPDATE quest_def SET giver_npc=1585, turnin_npc=1585, goal_type='talk', goal_ref='1585', goal_qty=1 WHERE id=1265";
        if (!$db->query($sql)) return;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    /**
     * 恢复药方捕兽夹这一段：对话里的人和快速传送对不上，点了不交任务。
     * 1265 去猎户，1266 去松林入口的捕兽夹，1272 仍在被夹住的鹿那里，1273/1274 才是小乞丐。
     */
    private static function ensureTrapMainline($db)
    {
        $flag = 'quest_trap_mainline_1265';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $col = @$db->query("SHOW COLUMNS FROM quest_def LIKE 'goal_ref'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        @$db->query("INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (1585,30440,'猎户',7,'blue')
            ON DUPLICATE KEY UPDATE legacy_id=VALUES(legacy_id), name=VALUES(name), page=VALUES(page)");
        @$db->query("INSERT INTO map_npc (dtx,dty,seq,npc_id,pos)
            SELECT 10,14,-9,1585,'below_img' FROM DUAL
            WHERE NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=10 AND dty=14 AND npc_id=1585)");
        $sql = "UPDATE quest_def SET giver_npc=1585, turnin_npc=1585, goal_ref='1585' WHERE id=1265 AND goal_ref='1536'";
        if (!$db->query($sql)) return;
        $sql = "UPDATE quest_def SET giver_npc=1565, turnin_npc=1565, goal_ref='1565' WHERE id=1266 AND goal_ref='1537'";
        if (!$db->query($sql)) return;
        $sql = "UPDATE quest_def SET quick_dtx=11, quick_dty=10, quick_fee=100 WHERE id=1272 AND quick_dtx=21 AND quick_dty=8";
        if (!$db->query($sql)) return;
        $sql = "UPDATE quest_def SET giver_npc=1587, turnin_npc=1587, goal_ref='1587', quick_dtx=21, quick_dty=22, quick_fee=100 WHERE id=1273 AND goal_ref='1562'";
        if (!$db->query($sql)) return;
        $sql = "UPDATE quest_def SET giver_npc=1587, turnin_npc=1587, goal_ref='1587', quick_dtx=21, quick_dty=22, quick_fee=100 WHERE id=1274 AND goal_ref='1579'";
        if (!$db->query($sql)) return;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    private static function ensureXiyuBonus($db)
    {
        $flag = 'xiyu_reward_exp_pack';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $col = @$db->query("SHOW COLUMNS FROM quest_def LIKE 'reward_exp'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        $col = @$db->query("SHOW COLUMNS FROM quest_def LIKE 'reward_items'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        if (!class_exists('TiangongItems', false)) class_exists('TiangongItems');
        if (!class_exists('TiangongItems', false)) return;
        $pack = (int)TiangongItems::ensureName($db, '〖幸运财富包〗');
        if ($pack <= 0) return;
        $sql = "UPDATE quest_def SET reward_exp = reward_exp + 1000000,
            tag = IF(tag IS NULL OR tag='', '西域', tag),
            reward_items = CASE
                WHEN reward_items IS NULL OR reward_items = '' THEN CONCAT($pack, ':1')
                WHEN CONCAT(',', reward_items, ',') LIKE '%,$pack:%' THEN reward_items
                ELSE CONCAT(reward_items, ',', $pack, ':1')
            END
            WHERE id IN (2104,2105,2201,2202,2203,2204,2205,2206)";
        if (!$db->query($sql)) return;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    /** 今天被胜利页提前交掉的城南荒野每日，交回进行中，让人去新手训练员交。只跑一次。 */
    private static function ensureTrainerReopen($db)
    {
        $flag = 'trainer_daily_reopen_once';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;
        $col = @$db->query("SHOW COLUMNS FROM player_quest LIKE 'done_at'");
        $has = $col && $col->num_rows > 0;
        if ($col) $col->free();
        if (!$has) return;
        $sql = "UPDATE player_quest SET state='active', done_at=NULL
            WHERE quest_id IN (2101,2102,2103) AND state='done'
            AND done_at IS NOT NULL AND DATE(done_at)=CURDATE()";
        if (!$db->query($sql)) return;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    private static function rows($sql, $types = '', $p = array())
    {
        self::ensureLiveFixes();
        $st = ItemDb::conn()->prepare($sql);
        if ($types !== '') { $refs = array($types); foreach ($p as $k => $v) $refs[] = &$p[$k]; call_user_func_array(array($st, 'bind_param'), $refs); }
        $st->execute(); $res = $st->get_result(); $o = $res ? $res->fetch_all(MYSQLI_ASSOC) : array(); $st->close();
        return $o;
    }

    public static function title($q)
    {
        $k = $q['kind'];
        if ($k === '转职') return "【转职—" . $q['name'] . "】"; // 参考：【转职—东海危机】
        if (!empty($q['tag'])) return $q['name'] . '(' . $q['tag'] . ')';
        if ($k === '活动' || $k === '支线' || $k === '关键') return "〖{$k}〗" . $q['name'];
        return "【{$k}】" . $q['name'];
    }

    /** 已接的某类任务（117/121 任务页 xy750 用；「主线」含「关键」） */
    public static function activeByKind($pid, $kind)
    {
        $o = array();
        foreach (self::active($pid) as $q) {
            $k = isset($q['kind']) ? $q['kind'] : '';
            if ($k === $kind || ($kind === '主线' && $k === '关键')) $o[] = $q;
        }
        return $o;
    }

    /** 主线页把「关键」一并算进主线。 */
    public static function isMainlineKind($q)
    {
        $k = isset($q['kind']) ? $q['kind'] : '';
        return ($k === '主线' || $k === '关键');
    }

    /** 当前这一环要去哪：取对白标题【……】，方便已接列表看出找谁。 */
    public static function objective($q)
    {
        $d = isset($q['descr']) ? (string)$q['descr'] : '';
        if (preg_match('/【([^】]+)】/u', $d, $m)) return $m[1];
        return '';
    }

    /** 已接列表用的标题：任务名 + 当前目标，例如 大雁塔除妖(新) 【大雁塔外和萧晓月说话】 */
    public static function progressLabel($q)
    {
        $lab = self::title($q);
        $obj = self::objective($q);
        if ($obj !== '') $lab .= ' 【' . $obj . '】';
        return $lab;
    }

    /** 当前可接的主线/关键，按 id 从早到晚。 */
    public static function availableMainline($pid, $level)
    {
        $o = array();
        foreach (self::available($pid, $level) as $q) {
            if (self::isMainlineKind($q)) $o[] = $q;
        }
        return $o;
    }

    /* ---------- mainline-level-gate：主线下一环有等级门槛（如 患难之交 1156 需 35 级）时不再「消失」 ---------- */
    /** 上一环已做完、只差等级的主线下一环（不含菜单任务、不含 9999 占位）。 */
    private static $gateCache = array();
    public static function gatedMainline($pid, $level)
    {
        $ck = (int)$pid . ',' . (int)$level;
        if (isset(self::$gateCache[$ck])) return self::$gateCache[$ck];
        $o = array();
        foreach (self::available($pid, 9998) as $q) {
            if (!self::isMainlineKind($q) || (int)$q['in_menu'] || (int)$q['min_level'] <= (int)$level) continue;
            if (!self::rows("SELECT 1 AS x FROM quest_def WHERE next_id=? LIMIT 1", 'i', array((int)$q['id']))) continue;
            $o[] = $q;
        }
        return self::$gateCache[$ck] = $o;
    }

    /** 某 NPC 处只差等级的主线环节 */
    public static function gatedAt($pid, $level, $npcId)
    {
        $o = array();
        foreach (self::gatedMainline($pid, $level) as $q) if ((int)$q['giver_npc'] === (int)$npcId) $o[] = $q;
        return $o;
    }

    /** 门槛环节的上一环（已完成的那条），详情页沿用它的对白（官方：喜福会 / 下一步需要35级进行）。 */
    public static function gatePrev($pid, $q)
    {
        $r = self::rows("SELECT d.* FROM quest_def d JOIN player_quest p ON p.quest_id=d.id AND p.player_id=? AND p.state='done' WHERE d.next_id=? ORDER BY p.done_at DESC LIMIT 1", 'ii', array((int)$pid, (int)$q['id']));
        return $r ? $r[0] : null;
    }

    /** 官方系统提示：[主线]等级达到35级后在白虎大街跟被打书生说话！ */
    public static function gateHint($q)
    {
        $where = '';
        if ($q['quick_dtx'] !== null && $q['quick_dty'] !== null) {
            $r = self::rows("SELECT name FROM map_loc WHERE dtx=? AND dty=? LIMIT 1", 'ii', array((int)$q['quick_dtx'], (int)$q['quick_dty']));
            if ($r) $where = (string)$r[0]['name'];
        }
        if ($where === '' && isset($q['area'])) $where = (string)$q['area'];
        $npc = (int)$q['giver_npc'] > 0 ? self::npcName($q['giver_npc']) : '';
        return '等级达到' . (int)$q['min_level'] . '级后' . ($where !== '' ? '在' . $where : '') . ($npc !== '' ? '跟' . $npc . '说话' : '继续主线') . '！';
    }

    /** 没有已接主线时，把当前这一环自动接上，进度一直留在已接里。 */
    public static function ensureCurrentMainline($pid, $level)
    {
        $pid = (int)$pid;
        $level = (int)$level;
        if (self::activeByKind($pid, '主线')) return;
        $av = self::availableMainline($pid, $level);
        if (!$av || \Hxxy\Module\Quest\YucunCrab::isBoss($av[0])) return;
        self::accept($pid, $av[0]['id'], $level);
    }

    /** 交完主线/关键后自动接下环，避免已接空掉。 */
    private static function acceptNextMainline($pid, $q)
    {
        $nextId = isset($q['next_id']) ? (int)$q['next_id'] : 0;
        if ($nextId <= 0) return;
        $n = self::def($nextId);
        if (!$n || !self::isMainlineKind($n) || \Hxxy\Module\Quest\YucunCrab::isBoss($n)) return;
        self::accept($pid, $nextId, self::level($pid));
        // unbroken-3：goal=none 的下一环（如 1007 前往长安城）自动接上后立刻完成并接下环，
        // 否则玩家已有船票，任务却停在 1007，船夫处只出空目的地列表。
        if (isset($n['goal_type']) && $n['goal_type'] === 'none') {
            $st = self::state($pid, $nextId);
            if ($st && isset($st['state']) && $st['state'] === 'active') {
                self::complete($pid, $nextId);
            }
        }
    }

    /**
     * 0437：渔村新号任务修正（幂等）。
     * - id=9「新手试炼／教训海贼」改由大宝(35)发布并交任务发奖，不再走村长(1390)。
     * - 下调 1101/1103/1007 超额经验，使按正常顺序做完指定渔村任务后停在 9 级。
     */
    public static function ensureYucun0437()
    {
        static $done = false;
        if ($done) return;
        class_exists('PatchFlag');
        $flag = 'quest_yucun_0437';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $c = ItemDb::conn();
        if (!$c) return;
        if (class_exists('PatchFlag', false) && PatchFlag::has($c, $flag)) {
            $done = true;
            return;
        }

        $st = $c->query("SELECT id, name, giver_npc, turnin_npc, reward_exp, accept_exp FROM quest_def WHERE id IN (9,1101,1103,1007)");
        if (!$st) return;
        $rows = array();
        while ($r = $st->fetch_assoc()) $rows[(int)$r['id']] = $r;
        $st->free();
        if (!$rows) return;

        if (isset($rows[9]) && (int)$rows[9]['giver_npc'] === 1390) {
            $sql = "UPDATE quest_def SET name='教训海贼', giver_npc=35, turnin_npc=35, "
                 . "descr='大宝：渔村码头东边的海岸常有海贼出没，去击败3个海贼练练手吧！', "
                 . "menu_loc='东海渔村集市', menu_goto='0,3' WHERE id=9 AND giver_npc=1390";
            $c->query($sql);
        }
        if (isset($rows[1101]) && (int)$rows[1101]['reward_exp'] === 16510) {
            $c->query("UPDATE quest_def SET reward_exp=2000 WHERE id=1101 AND reward_exp=16510");
        }
        if (isset($rows[1103]) && (int)$rows[1103]['reward_exp'] === 163000) {
            $c->query("UPDATE quest_def SET reward_exp=2500 WHERE id=1103 AND reward_exp=163000");
        }
        if (isset($rows[1007]) && (int)$rows[1007]['accept_exp'] === 15600) {
            $c->query("UPDATE quest_def SET accept_exp=800 WHERE id=1007 AND accept_exp=15600");
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
    }

    /**
     * 0438：只调船夫任务 1008「坐船去长安」的交任务经验。
     * 0437 之后为 9 级余 9410，距 10 级还需 11200。原 reward_exp=146250 会远超 11 级所需。
     * 改为 1790：9410+1790=11200，刚好到 10 级。接取经验 200 若在交任务时补发，则略过 200，仍是 10 级。
     * 若库中 done_level=10，9 级无法交任务，改为 0（否则无法实现「9 级跟船夫交完升到 10 级」）。
     */
    public static function ensureYucun0438()
    {
        static $done = false;
        if ($done) return;
        class_exists('PatchFlag');
        $flag = 'quest_yucun_0438';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $c = ItemDb::conn();
        if (!$c) return;
        if (class_exists('PatchFlag', false) && PatchFlag::has($c, $flag)) {
            $done = true;
            return;
        }
        $st = $c->query("SELECT id, reward_exp, accept_exp, done_level FROM quest_def WHERE id=1008 LIMIT 1");
        if (!$st) return;
        $row = $st->fetch_assoc();
        $st->free();
        if (!$row) return;
        if ((int)$row['reward_exp'] === 146250) {
            $c->query("UPDATE quest_def SET reward_exp=1790 WHERE id=1008 AND reward_exp=146250");
        }
        if ((int)$row['done_level'] === 10) {
            $c->query("UPDATE quest_def SET done_level=0 WHERE id=1008 AND done_level=10");
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
    }

    /**
     * 鼠尾药引：对话里写成 10 个，交任务只要 5 个。
     * 动物碎齿仍可凑这 5 个，但道具名保持原样，不改成鼠尾。
     */
    public static function shuWeiHua($descr, $need)
    {
        $descr = (string)$descr;
        if ((int)$need !== 5) return $descr;
        if (!preg_match('/鼠尾|动物碎齿|大老鼠/u', $descr)) return $descr;
        if (str_contains($descr, '瘟疫')) return $descr;
        $descr = str_replace('10个动物碎齿', '5个鼠尾', $descr);
        $descr = str_replace('10个鼠尾', '5个鼠尾', $descr);
        return str_replace('动物碎齿', '鼠尾', $descr);
    }

    public static function ensureShuWei()
    {
        self::ensureShuWeiItem();
        static $done = false;
        if ($done) return;
        class_exists('PatchFlag');
        $flag = 'quest_shuwei_5';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $c = ItemDb::conn();
        if (!$c) return;
        if (class_exists('PatchFlag', false) && PatchFlag::has($c, $flag)) {
            $done = true;
            return;
        }
        $st = @$c->query("SELECT id, descr, goal_ref, goal_qty FROM quest_def WHERE goal_type='item' AND (descr LIKE '%鼠尾%' OR descr LIKE '%动物碎齿%' OR descr LIKE '%大老鼠%')");
        if (!$st) return;
        $rows = array();
        while ($r = $st->fetch_assoc()) $rows[] = $r;
        $st->free();
        $up = $c->prepare('UPDATE quest_def SET descr=?, goal_ref=? WHERE id=?');
        if (!$up) return;
        foreach ($rows as $r) {
            $need = self::shuWeiNeed($r);
            $new = self::shuWeiHua($r['descr'], $need);
            $ref = str_replace('动物碎齿', '鼠尾', (string)$r['goal_ref']);
            if ($new === (string)$r['descr'] && $ref === (string)$r['goal_ref']) continue;
            $id = (int)$r['id'];
            $up->bind_param('ssi', $new, $ref, $id);
            $up->execute();
            unset(self::$defCache[$id]);
        }
        $up->close();
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
    }

    /** 9424 才是任务鼠尾。早先把动物碎齿改名成鼠尾，背包里会看到两个鼠尾。 */
    private static function ensureShuWeiItem()
    {
        static $done = false;
        if ($done) return;
        class_exists('PatchFlag');
        $flag = 'quest_shuwei_item';
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return;
        }
        $c = ItemDb::conn();
        if (!$c) return;
        if (class_exists('PatchFlag', false) && PatchFlag::has($c, $flag)) {
            $done = true;
            return;
        }
        @$c->query("UPDATE item_def SET name='动物碎齿' WHERE name='鼠尾' AND id<>9424");
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
    }

    /** 这一环真正要交的数量。带冒号的目标数量写在编号后面。 */
    private static function shuWeiNeed($q)
    {
        $ref = isset($q['goal_ref']) ? (string)$q['goal_ref'] : '';
        if (str_contains($ref, ':')) {
            $n = 0;
            foreach (array_filter(explode(',', $ref)) as $part) {
                $a = explode(':', $part);
                $n += (isset($a[1]) && (int)$a[1] > 0) ? (int)$a[1] : 1;
            }
            if ($n > 0) return $n;
        }
        $n = (int)$q['goal_qty'];
        return $n < 1 ? 1 : $n;
    }

    /** 鼠尾和动物碎齿是同一份药引，两种编号的数量加在一起。 */
    private static function shuWeiQty($pid, $id)
    {
        $id = (int)$id;
        $n = (int)ItemDb::qty($pid, $id);
        $d = ItemDb::def($id);
        $name = $d ? (string)$d['name'] : '';
        if ($name !== '鼠尾' && $name !== '动物碎齿') return $n;
        foreach (self::rows("SELECT id FROM item_def WHERE name IN ('鼠尾','动物碎齿')") as $r) {
            $oid = (int)$r['id'];
            if ($oid > 0 && $oid !== $id) $n += (int)ItemDb::qty($pid, $oid);
        }
        return $n;
    }

    /**
     * 0442：80 级李白「在天宫接引殿选择阵营加入」引导（幂等）。
     * 有同名/同类文案则接到已有任务上并改触发与文案；否则新增 id=1680（被占用则改用空号）。
     */
    public static function ensureLibaiCampGuide0442()
    {
        static $done = false;
        if ($done) return;
        $done = true;
        class_exists('LibaiCampGuide');
        if (class_exists('LibaiCampGuide', false)) {
            LibaiCampGuide::ensure();
        }
    }


    private static $defCache = array();
    private static $levelCache = array();

    public static function def($id) {
        $id = (int)$id;
        if (isset(self::$defCache[$id])) return self::$defCache[$id];
        self::ensureYucun0437();
        self::ensureYucun0438();
        self::ensureLibaiCampGuide0442();
        self::ensureShuWei();
        $r = self::rows("SELECT * FROM quest_def WHERE id=?", 'i', array($id));
        return self::$defCache[$id] = ($r ? $r[0] : null);
    }

    /** 按任务名称和发布 NPC 查找任务定义（用于村长家新手主线）。 */
    public static function findByNameAndNpc($name, $npcId)
    {
        $r = self::rows("SELECT * FROM quest_def WHERE name=? AND kind='主线' AND giver_npc=? ORDER BY id LIMIT 1", 'si', array((string)$name, (int)$npcId));
        return $r ? $r[0] : null;
    }

    /** 解析单个或逗号分隔的怪物编号，例如 335,336。 */
    private static function goalRefs($q)
    {
        $raw = isset($q['goal_ref']) ? (string)$q['goal_ref'] : '';
        $parts = preg_split('/[,;\s]+/', $raw);
        $ids = array();
        foreach ($parts as $part) {
            $id = (int)$part;
            if ($id > 0 && !in_array($id, $ids, true)) $ids[] = $id;
        }
        return $ids;
    }

    /** 从共享任务表导入旧新手任务状态；不再拼接 yxrw+玩家ID 表名。 */
    public static function migrateLegacyCrabTask($pid, $qid)
    {
        $pid = (int)$pid; $qid = (int)$qid;
        if (!xy_is_player_id($pid) || $qid <= 0) return false;
        $c = ItemDb::conn();
        $st = $c->prepare("SELECT rwbl,yisg,ysg FROM xy_player_yxrw WHERE wjid=? AND rwid=1 AND rwfl=1 ORDER BY id LIMIT 1");
        if (!$st) return false;
        $st->bind_param('i', $pid);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$row) return false;

        $legacyState = (int)$row['rwbl'];
        if ($legacyState !== 2 && $legacyState !== 3) return false;
        $target = (int)$row['ysg'] > 0 ? (int)$row['ysg'] : 8;
        $progress = max(0, min($target, (int)$row['yisg']));
        $state = ($legacyState === 3) ? 'done' : 'active';
        $ins = $c->prepare("INSERT IGNORE INTO player_quest (player_id,quest_id,state,progress,done_at) VALUES (?,?,?,?,?)");
        if (!$ins) return false;
        $doneAt = $state === 'done' ? date('Y-m-d H:i:s') : null;
        $ins->bind_param('iisis', $pid, $qid, $state, $progress, $doneAt);
        $ok = $ins->execute();
        $ins->close();
        return $ok;
    }

    public static function state($pid, $qid) { $r = self::rows("SELECT * FROM player_quest WHERE player_id=? AND quest_id=?", 'ii', array((int)$pid, (int)$qid)); return $r ? $r[0] : null; }

    /** 可接任务：等级够；未接过，或每日任务今天之前完成；前置任务（有 next_id 指向它的）须已完成 */
    public static function available($pid, $level, $kind = '')
    {
        self::ensureYucun0437();
        self::ensureYucun0438();
        self::ensureLibaiCampGuide0442();
        self::ensureShuWei();
        $sql = "SELECT q.* FROM quest_def q LEFT JOIN player_quest p ON p.quest_id=q.id AND p.player_id=?
                WHERE q.min_level<=? AND (p.quest_id IS NULL OR (q.kind='每日' AND p.state='done' AND DATE(p.done_at)<CURDATE()))
                AND NOT EXISTS (SELECT 1 FROM quest_def pre LEFT JOIN player_quest pp ON pp.quest_id=pre.id AND pp.player_id=? WHERE pre.next_id=q.id AND (pp.state IS NULL OR pp.state<>'done')
                                AND NOT (pre.kind IN ('主线','关键') AND pre.in_menu=0 AND pre.id<>1001
                                         AND NOT EXISTS (SELECT 1 FROM quest_def pre3 WHERE pre3.next_id=pre.id)))
                AND NOT (q.kind IN ('主线','关键') AND q.in_menu=0 AND q.id<>1001
                         AND NOT EXISTS (SELECT 1 FROM quest_def pre2 WHERE pre2.next_id=q.id))";
        // yucun-chuanpiao：主线/关键里没有任何上一环指向、又不在[未接]菜单的孤立环节（如 客栈奇遇/糖葫芦/恢复药方 断链行）
        // 不再当成「可接」，避免出现在【未接主线】、或在店小二等 NPC 处被提前接走打乱主线。
        // mainline-gaojia-chain：这种被跳过的孤立环节也不再算作下一环的「必须先完成」的上一环，
        // 否则 1084→1086（1085 也指向 1086）、1284→1286（1285）这类「两个上一环」会永远卡住，主线显示 暂无。
        $locked = \Hxxy\Module\Quest\StreetQuest::lockedAt((int)$level);
        if ($locked) $sql .= ' AND q.id NOT IN (' . implode(',', $locked) . ')';
        $t = 'iii'; $p = array((int)$pid, (int)$level, (int)$pid);
        if ($kind !== '') { $sql .= " AND q.kind=?"; $t .= 's'; $p[] = $kind; }
        return self::rows($sql . " ORDER BY q.id", $t, $p);
    }

    public static function active($pid)
    {
        self::ensureYucun0437();
        self::ensureYucun0438();
        self::ensureLibaiCampGuide0442();
        self::ensureShuWei();
        return self::rows("SELECT q.*, p.progress, p.state FROM player_quest p JOIN quest_def q ON q.id=p.quest_id WHERE p.player_id=? AND p.state='active' ORDER BY p.accepted_at, q.id", 'i', array((int)$pid));
    }

    /** 某 NPC 发布且玩家正在进行的任务。 */
    public static function activeAt($pid, $npcId)
    {
        $o = array();
        foreach (self::active($pid) as $q) if ((int)$q['giver_npc'] === (int)$npcId) $o[] = $q;
        return $o;
    }

    /** 同一个 NPC 有后续主线时判断能否继续，兼容交完上一环时已自动接取。 */
    public static function canContinueMainlineAt($pid, $level, $npcId, $qid)
    {
        $q = self::def($qid);
        $nextId = (int)($q['next_id'] ?? 0);
        if ($nextId <= 0 || (self::state($pid, $qid)['state'] ?? '') !== 'done') return false;
        $next = self::def($nextId);
        if (!$next || (int)$next['giver_npc'] !== (int)$npcId || !self::isMainlineKind($next)) return false;
        $state = self::state($pid, $nextId);
        if ($state) return $state['state'] === 'active';
        foreach (self::availableAt($pid, $level, $npcId) as $candidate) {
            if ((int)$candidate['id'] === $nextId) return true;
        }
        return false;
    }

    /** 接受（参考：点开任务即接） */
    public static function accept($pid, $qid, $level)
    {
        foreach (self::available($pid, $level) as $q) if ((int)$q['id'] === (int)$qid) {
            if ($q['kind'] === '阵营') { class_exists('AchieveDb'); if (AchieveDb::camp($pid) === '') return false; }
            self::rows("INSERT INTO player_quest (player_id,quest_id,state,progress,done_at) VALUES (?,?,'active',0,NULL) ON DUPLICATE KEY UPDATE state='active',progress=0,accepted_at=NOW(),done_at=NULL", 'ii', array((int)$pid, (int)$qid));
            if ((int)$qid === 1103) { require_once __DIR__ . '/QuestCargoChest.php'; QuestCargoChest::clear($pid); }
            // yucun-chuanpiao：主线自动接（交完上一环 / 任务页兜底）只写进度，不发接取奖励；
            // 记为「接取奖励待发」，在发布 NPC 处或交任务时补发（acceptRef 会立刻发掉并改为已发）。
            if (self::hasAcceptReward($q)) { class_exists('PlayerDb'); PlayerDb::set($pid, 'qacc_' . (int)$qid, '0'); }
            return true;
        }
        return false;
    }

    /* ---------- yucun-chuanpiao：接取奖励（accept_exp / accept_silver / accept_items）不再因自动接取而丢失 ---------- */
    private static function hasAcceptReward($q)
    {
        if (!self::isMainlineKind($q)) return false;
        return (int)$q['accept_exp'] > 0 || (int)$q['accept_silver'] > 0 || trim((string)$q['accept_items']) !== '';
    }

    /** 直接发接取奖励（经验/银两/物品），返回文字行 */
    private static function giveAcceptReward($pid, $q)
    {
        $out = self::giveExp($pid, (int)$q['accept_exp']);
        if ((int)$q['accept_silver'] > 0) { class_exists('PlayerDb'); PlayerDb::addSilver($pid, $q['accept_silver']); $out[] = '银两+' . $q['accept_silver']; }
        return array_merge($out, self::giveList($pid, $q['accept_items'], 'quest:' . $q['id']));
    }

    /** 这个任务的接取物品是否已经发过（物品日志里有 quest:ID 的该物品入账） */
    private static function acceptItemsLogged($pid, $q)
    {
        $ids = array();
        foreach (array_filter(explode(',', (string)$q['accept_items'])) as $pr) { $a = explode(':', $pr); if ((int)$a[0] > 0) $ids[] = (int)$a[0]; }
        if (!$ids) return true;
        $r = self::rows("SELECT COUNT(*) n FROM item_log WHERE player_id=? AND operator=? AND delta>0 AND item_id IN (" . implode(',', $ids) . ")", 'is', array((int)$pid, 'quest:' . (int)$q['id']));
        return $r && (int)$r[0]['n'] > 0;
    }

    /**
     * 补发自动接取时没发的接取奖励。只发一次（player_kv qacc_ID：0=待发 1=已发）。
     * 旧数据（本包之前被自动接取、没有标记）：只有接取物品在物品日志里查不到时才补发。
     * $allowDone=true 允许对已完成的任务补发（只用于 1007 船票/村长的信 这种卡死主线的情况）。
     */
    public static function grantPendingAccept($pid, $q, $allowDone = false)
    {
        if (!$q || !self::hasAcceptReward($q)) return array();
        $s = self::state($pid, $q['id']);
        if (!$s || ($s['state'] !== 'active' && !($allowDone && $s['state'] === 'done'))) return array();
        class_exists('PlayerDb');
        $k = 'qacc_' . (int)$q['id'];
        $f = (string)PlayerDb::get($pid, $k, '');
        if ($f === '1') return array();
        if ($f !== '0') {
            if (trim((string)$q['accept_items']) === '' || self::acceptItemsLogged($pid, $q)) { PlayerDb::set($pid, $k, '1'); return array(); }
        }
        PlayerDb::set($pid, $k, '1'); // 先标记再发，防止重复点击重复领取
        return self::giveAcceptReward($pid, $q);
    }

    /** 某 NPC 发布的进行中主线：补发待发的接取奖励 */
    public static function grantPendingAt($pid, $npcId)
    {
        $out = array();
        foreach (self::activeAt($pid, $npcId) as $q) $out = array_merge($out, self::grantPendingAccept($pid, $q));
        return $out;
    }

    /**
     * 1008 坐船去长安：1007 已完成却没拿到船票（自动接取丢了接取物品）时，在船夫处补发 1007 的接取物品。
     * 只在：1007 已完成、1008 未完成、背包无船票、且从没以 1007 名义拿过船票 时发一次。
     */
    public static function repairSailTicket($pid)
    {
        $s8 = self::state($pid, 1008);
        if ($s8 && $s8['state'] === 'done') return array();
        if (ItemDb::qty($pid, 9402) > 0) return array();
        $q7 = self::def(1007);
        if (!$q7) return array();
        return self::grantPendingAccept($pid, $q7, true);
    }

    /** 需要完成的目标数量。对话任务填 0 视为谈一次即可完成；击杀/物品填 0 也按 1 处理，避免未做就交。 */
    public static function needQty($q)
    {
        $fu = \Hxxy\Module\Quest\QuestService::kai();
        if ($fu->shiDuo($q)) return $fu->xuYao($q);
        $n = (int)$q['goal_qty'];
        if ($q['goal_type'] === 'none') return $n < 0 ? 0 : $n;
        return $n < 1 ? 1 : $n;
    }

    public static function progress($pid, $q)
    {
        $fu = \Hxxy\Module\Quest\QuestService::kai();
        if ($fu->shiDuo($q)) return $fu->jinDuHe($pid, $q);
        if ($q['goal_type'] === 'item') {
            $goals = self::itemGoals($q);
            if (count($goals) > 1) {
                foreach ($goals as $g) {
                    if (self::shuWeiQty($pid, $g['id']) < $g['qty']) return 0;
                }
                return self::needQty($q);
            }
            return min(self::needQty($q), self::shuWeiQty($pid, (int)$q['goal_ref']));
        }
        if ($q['goal_type'] === 'none') return (int)$q['goal_qty'];
        if ($q['goal_type'] === 'skill') return self::hasSkill($pid, (int)$q['goal_ref']) ? self::needQty($q) : 0;
        $s = self::state($pid, $q['id']);
        return $s ? (int)$s['progress'] : 0;
    }

    /** 对话任务的谈话对象。没填目标编号时，跟发布 NPC 谈话即完成。 */
    public static function talkTarget($q)
    {
        if ($q['goal_type'] !== 'talk') return 0;
        if ((int)$q['goal_ref'] > 0) return (int)$q['goal_ref'];
        return (int)$q['giver_npc'];
    }

    public static function goalName($q)
    {
        if ($q['goal_type'] === 'item') { $d = ItemDb::def((int)$q['goal_ref']); return $d ? $d['name'] : '物品'; }
        if ($q['goal_type'] === 'kill') { require_once __DIR__ . '/NpcStore.php'; $ids = self::goalRefs($q); $m = $ids ? NpcStore::combat((int)$ids[0]) : null; return $m ? ltrim($m['name'], '*') : '怪物'; }
        if ($q['goal_type'] === 'talk') {
            $tid = self::talkTarget($q);
            return $tid > 0 ? '与' . self::npcName($tid) . '对话' : '';
        }
        return '';
    }

    /** 本场击杀刚完成的任务提示，由 killMsgs 一并输出 */
    private static $killExtra = array();

    /** 击杀怪物：未接的对应击杀任务先自动接上，再推进进度；进度满了自动交（教训xxx 直接进战斗，无法先点对话接任务） */
    public static function onKill($pid, $monsterId)
    {
        $pid = (int)$pid;
        $monsterId = (int)$monsterId;
        $lv = self::level($pid);
        foreach (self::available($pid, $lv) as $q) {
            if ($q['goal_type'] === 'kill' && in_array($monsterId, self::goalRefs($q), true)) {
                self::accept($pid, $q['id'], $lv);
            }
        }
        // goal_ref 支持单编号或逗号分隔编号（例如 335,336）。
        self::rows("UPDATE player_quest p JOIN quest_def q ON q.id=p.quest_id SET p.progress=LEAST(GREATEST(q.goal_qty,1),p.progress+1)
                    WHERE p.player_id=? AND p.state='active' AND q.goal_type='kill'
                    AND q.goal_ref NOT LIKE '%:%'
                    AND FIND_IN_SET(?, REPLACE(REPLACE(q.goal_ref,' ',''),';',','))>0", 'is', array($pid, (string)$monsterId));
        \Hxxy\Module\Quest\QuestService::kai()->jiSha($pid, $monsterId);
        foreach (self::active($pid) as $q) {
            if ($q['goal_type'] !== 'kill' || !in_array($monsterId, self::goalRefs($q), true)) continue;
            if (self::progress($pid, $q) < self::needQty($q)) continue;
            if ((int)$q['id'] === 9 || (isset($q['name']) && $q['name'] === '教训海贼')) continue;
            $msg = '任务:' . self::goalName($q) . '(' . self::progress($pid, $q) . '/' . self::needQty($q) . ')';
            $rewards = self::complete($pid, $q['id']);
            self::$killExtra[] = $msg;
            if (is_array($rewards)) {
                foreach ($rewards as $line) {
                    if ($line !== '' && $line !== null) self::$killExtra[] = $line;
                }
            }
        }
    }

    /** 完成并领奖；返回奖励文字数组或 false */
    public static function complete($pid, $qid)
    {
        $q = self::def($qid); $s = self::state($pid, $qid);
        if (!$q || !$s || $s['state'] !== 'active' || self::progress($pid, $q) < self::needQty($q)) return false;
        $fu = \Hxxy\Module\Quest\QuestService::kai();
        if ($fu->shiDuo($q) && !$fu->quanBu($pid, $q)) return false;
        if (!empty($q['done_level']) && self::level($pid) < (int)$q['done_level']) return false;
        if ((int)$qid === 1103) { require_once __DIR__ . '/QuestCargoChest.php'; QuestCargoChest::clear($pid); }
        $out = self::grantPendingAccept($pid, $q); // yucun-chuanpiao：自动接取没发的接取奖励，交任务时补上（如 1007 船票/村长的信/经验）
        $loseLines = array();
        if ($q['goal_type'] === 'item') {
            $goals = self::itemGoals($q);
            if (!$goals) {
                ItemDb::consume($pid, (int)$q['goal_ref'], self::needQty($q), 'quest', 'quest:' . $qid);
                $loseLines[] = '失去' . self::itemName($q['goal_ref']) . 'x' . self::needQty($q);
            } else {
                foreach ($goals as $g) {
                    ItemDb::consume($pid, $g['id'], $g['qty'], 'quest', 'quest:' . $qid);
                    $loseLines[] = '失去' . self::itemName($g['id']) . 'x' . $g['qty'];
                }
            }
        }
        if (isset($q['tag']) && $q['tag'] !== '') { // 参考服格式：经验(一次最多升一级) / 银两 / 失去 / 得到
            self::rows("UPDATE player_quest SET state='done', done_at=NOW() WHERE player_id=? AND quest_id=?", 'ii', array((int)$pid, (int)$qid));
            $oneLevel = !in_array((int)$qid, \Hxxy\Module\Quest\StreetQuest::MERCHANT, true);
            $out = array_merge($out, self::giveExp($pid, (int)$q['reward_exp'], $oneLevel));
            if ((int)$q['reward_silver'] > 0) { class_exists('PlayerDb'); PlayerDb::addSilver($pid, $q['reward_silver']); $out[] = "银两+" . $q['reward_silver']; }
            \Hxxy\Module\Quest\QuestService::kai()->jiHuo($pid, $q);
            if (isset($q['kind']) && $q['kind'] === '赏金') $out[] = '【活跃度】+5';
            if ($loseLines) $out = array_merge($out, $loseLines);
            $out = array_merge($out, self::giveList($pid, $q['reward_items'], 'quest:' . $qid));
            self::acceptNextMainline($pid, $q);
            return $out;
        }
        self::rows("UPDATE player_quest SET state='done', done_at=NOW() WHERE player_id=? AND quest_id=?", 'ii', array((int)$pid, (int)$qid));
        class_exists('PlayerDb');
        if ((int)$q['reward_exp'] > 0) { $__up = PlayerDb::addExp($pid, $q['reward_exp']); $out[] = "经验+" . $q['reward_exp']; if ($__up) $out[] = "恭喜你！升级了（目前等级：" . $__up . "级）"; }
        if ((int)$q['reward_silver'] > 0) { PlayerDb::addSilver($pid, $q['reward_silver']); $out[] = "银两+" . $q['reward_silver']; }
        if ($q['reward_item']) { $__iq = (int)$q['reward_item_qty']; if ($__iq < 1) $__iq = 1; \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$q['reward_item'], $__iq, 'quest', 'quest:' . $qid); $d = ItemDb::def($q['reward_item']); $out[] = "得到" . $d['name'] . "x" . $__iq; }
        if ($q['kind'] === '阵营') { class_exists('AchieveDb'); AchieveDb::addCampGx($pid, 10); $out[] = "阵营贡献+10"; }
        \Hxxy\Module\Quest\QuestService::kai()->jiHuo($pid, $q);
        self::acceptNextMainline($pid, $q);
        return $out;
    }

    /* ---------- NPC 接/交任务（quest_def.giver_npc = npc_def.id） ---------- */

    /** 由对话页的 legacy id + 玩家所在坐标 解析 npc_def.id（legacy id 可能重复，优先当前地点的对话 NPC） */
    public static function npcAt($legacy, $dtx, $dty)
    {
        $legacy = (int)$legacy;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        // 先按 legacy_id 找（地图常驻 NPC）。找不到再按 npc_def.id 找：
        // 仙泉渌水罗衣等任务 NPC 是动态挂上去的，点击编号用的是 npc_def.id
        // （它们的 legacy_id 和后期主线 NPC 冲突，不能拿来点）。
        $r = self::rows("SELECT n.id FROM npc_def n LEFT JOIN map_npc m ON m.npc_id=n.id AND m.dtx=? AND m.dty=? WHERE n.legacy_id=? ORDER BY (m.npc_id IS NULL), (n.page<>7), n.id LIMIT 1", 'iii', array($dtx, $dty, $legacy));
        if ($r) return (int)$r[0]['id'];
        $r = self::rows("SELECT n.id FROM npc_def n LEFT JOIN map_npc m ON m.npc_id=n.id AND m.dtx=? AND m.dty=? WHERE n.id=? ORDER BY (m.npc_id IS NULL), n.id LIMIT 1", 'iii', array($dtx, $dty, $legacy));
        return $r ? (int)$r[0]['id'] : 0;
    }

    public static function npcName($id)
    {
        $r = self::rows("SELECT name FROM npc_def WHERE id=?", 'i', array((int)$id));
        return $r ? preg_replace('/（.*$|\(.*$/u', '', $r[0]['name']) : 'NPC';
    }

    /** 某 NPC 可给的任务 */
    public static function availableAt($pid, $level, $npcId)
    {
        $o = array();
        foreach (self::available($pid, $level) as $q) if ((int)$q['giver_npc'] === (int)$npcId) $o[] = $q;
        return $o;
    }

    /** 对话类任务：与目标 NPC 对话即完成进度 */
    public static function onTalk($pid, $npcId)
    {
        self::rows("UPDATE player_quest p JOIN quest_def q ON q.id=p.quest_id SET p.progress=GREATEST(q.goal_qty,1)
                    WHERE p.player_id=? AND p.state='active' AND q.goal_type='talk'
                    AND (q.goal_ref=? OR ((q.goal_ref IS NULL OR q.goal_ref='' OR q.goal_ref='0') AND q.giver_npc=?))",
                    'isi', array((int)$pid, (string)(int)$npcId, (int)$npcId));
    }

    /** 交任务的 NPC：对话任务=目标 NPC；其它=发布 NPC；无则 0（任务菜单交） */
    public static function turnInNpc($q)
    {
        if (!empty($q['turnin_npc'])) return (int)$q['turnin_npc'];
        if ($q['goal_type'] === 'talk') { $tid = self::talkTarget($q); if ($tid > 0) return $tid; }
        return (int)$q['giver_npc'];
    }

    /** 在某 NPC 处可交的已接任务 */
    public static function completableAt($pid, $npcId)
    {
        $o = array();
        foreach (self::active($pid) as $q) if ((int)$q['giver_npc'] > 0 && self::turnInNpc($q) === (int)$npcId && self::progress($pid, $q) >= self::needQty($q)) $o[] = $q;
        return $o;
    }

    public static function npcHere($npcId, $dtx, $dty)
    {
        return (bool)self::rows("SELECT 1 FROM map_npc WHERE npc_id=? AND dtx=? AND dty=? LIMIT 1", 'iii', array((int)$npcId, (int)$dtx, (int)$dty));
    }

    /* ---------- 参考服(西游踏凌霄)新手任务扩展 ---------- */
    /** 等级直接从共享角色表读取，不再打开 zt.ini。 */
    public static function level($pid)
    {
        $pid = (int)$pid;
        if (isset(self::$levelCache[$pid])) return self::$levelCache[$pid];
        $a = 0; $b = 0;
        $r = self::rows("SELECT dj AS level FROM all_zt WHERE wjid=? LIMIT 1", 'i', array($pid));
        if ($r) $a = (int)$r[0]['level'];
        $r = self::rows("SELECT level FROM player_char WHERE player_id=? LIMIT 1", 'i', array($pid));
        if ($r) $b = (int)$r[0]['level'];
        return self::$levelCache[$pid] = max($a, $b);
    }

    public static function itemName($id) { $d = ItemDb::def((int)$id); return $d ? $d['name'] : '物品'; }

    /** goal_ref: "id" / "id:qty" / "id:qty:name,id:qty:name" */
    public static function itemGoals($q)
    {
        $out = array();
        $ref = isset($q['goal_ref']) ? (string)$q['goal_ref'] : '';
        if ($ref === '') return $out;
        $parts = array_filter(explode(',', $ref));
        $multi = count($parts) > 1;
        foreach ($parts as $pr) {
            $a = explode(':', $pr);
            $id = (int)$a[0];
            if ($id <= 0) continue;
            if ($multi) {
                $n = (isset($a[1]) && (int)$a[1] > 0) ? (int)$a[1] : 1;
            } else {
                $n = (isset($a[1]) && (int)$a[1] > 0) ? (int)$a[1] : self::needQty($q);
            }
            $out[] = array('id' => $id, 'qty' => $n);
        }
        return $out;
    }

    /** "id:qty,id:qty" → 发放，返回 得到Xxn */
    public static function giveList($pid, $list, $op)
    {
        $out = array();
        foreach (array_filter(explode(',', (string)$list)) as $pr) {
            $a = explode(':', $pr); $id = (int)$a[0]; $n = isset($a[1]) ? (int)$a[1] : 1;
            if ($id <= 0 || $n <= 0) continue;
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $id, $n, 'quest', $op);
            $out[] = '得到' . self::itemName($id) . 'x' . $n;
        }
        return $out;
    }

    /** 任务经验直接调用原生数据库接口；保留“一次任务奖励最多升一级”规则。 */
    public static function giveExp($pid, $n, $oneLevel = true)
    {
        $n = (int)$n;
        if ($n <= 0) return array();
        class_exists('PlayerDb');
        $up = PlayerDb::addExp((int)$pid, $n, $oneLevel ? 1 : 0, (bool)$oneLevel);
        $out = array('经验+' . $n);
        if ($up === false) return array('经验发放失败：角色数据库记录不存在或写入失败。');
        if ($up) $out[] = '升级了，你目前为' . $up . '级！';
        return $out;
    }

    /** 技能只使用共享 xy_player_jnn 表，wjid 隔离玩家。 */
    public static function hasSkill($pid, $jnid)
    {
        $pid = (int)$pid; $jnid = (int)$jnid;
        if (!\Hxxy\Player\IdService::isValidPlayerId($pid) || $jnid <= 0) return false;
        $c = ItemDb::conn();
        $st = $c->prepare("SELECT 1 FROM xy_player_jnn WHERE wjid=? AND jnid=? LIMIT 1");
        if (!$st) return false;
        $st->bind_param('ii', $pid, $jnid);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $yes = $res && $res->num_rows > 0;
        $st->close();
        return $yes;
    }

    /** 学技能写共享表，学成后刷新 jn.ini，技能页和战斗快捷才能立刻看到。 */
    public static function refreshSkillIni($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return;
        class_exists('DbIniStore');
        if (!class_exists('DbIniStore', false)) return;
        $paths = array(
            hxxy_wan() . '/fqxy/ache/' . $pid . '/jn.ini',
            'ache/' . $pid . '/jn.ini',
        );
        foreach ($paths as $f) {
            DbIniStore::unlinkPath($f);
        }
    }

    /** 技能缓存里的技能数量和表不一致时需要重建（例如已经学会挥砍但 jn.ini 还是旧的）。 */
    public static function skillIniStale($pid, $file)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || $file === '') return true;
        $c = ItemDb::conn();
        $st = $c->prepare('SELECT COUNT(*) FROM xy_player_jnn WHERE wjid=?');
        if (!$st) return true;
        $st->bind_param('i', $pid);
        if (!$st->execute()) { $st->close(); return true; }
        $res = $st->get_result();
        $dbCount = $res ? (int)$res->fetch_row()[0] : 0;
        $st->close();
        if (!class_exists('iniFile', false)) {
            $iniClass = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($iniClass)) require_once $iniClass;
        }
        if (!class_exists('iniFile', false)) return true;
        $iniFile = new iniFile($file);
        $ids = $iniFile->getCategory('技能id');
        if (!is_array($ids)) return true;
        unset($ids['初始']);
        return count($ids) !== $dbCount;
    }

    public static function learnSkill($pid, $jnid)
    {
        return \Hxxy\Module\Skill\SkillService::kai()->xue((int) $pid, (int) $jnid);
    }

    /** 接任务并发放接取奖励；goal=none 立即完成。返回奖励文字数组或 false */
    public static function acceptRef($pid, $q)
    {
        if (!self::accept($pid, $q['id'], self::level($pid))) return false;
        if (self::hasAcceptReward($q)) { class_exists('PlayerDb'); PlayerDb::set($pid, 'qacc_' . (int)$q['id'], '1'); }
        $out = self::giveAcceptReward($pid, $q);
        if ($q['goal_type'] === 'none') { $r = self::complete($pid, $q['id']); if ($r) $out = array_merge($out, $r); }
        return $out;
    }

    /** talk 目标：在目标 NPC 处触发的对话（有 talk_text 的任务），返回 [文字, 奖励[]] 或 null */
    public static function talkAt($pid, $npcId)
    {
        foreach (self::active($pid) as $q) {
            if ($q['goal_type'] !== 'talk' || self::talkTarget($q) !== (int)$npcId || empty($q['talk_text'])) continue;
            if (self::progress($pid, $q) >= self::needQty($q)) continue;
            self::rows("UPDATE player_quest SET progress=? WHERE player_id=? AND quest_id=?", 'iii', array(self::needQty($q), (int)$pid, (int)$q['id']));
            return array($q['talk_text'], self::giveList($pid, $q['talk_items'], 'quest:' . $q['id']));
        }
        return null;
    }

    /** 击杀/掉落后的任务进度提示（参考：任务:螃蟹(1/4)） */
    public static function killMsgs($pid, $monsterId, $dropIds = array())
    {
        $o = self::$killExtra;
        self::$killExtra = array();
        foreach (self::active($pid) as $q) {
            if (($q['goal_type'] === 'kill' && in_array((int)$monsterId, self::goalRefs($q), true)) || ($q['goal_type'] === 'item' && in_array((int)$q['goal_ref'], $dropIds)))
                $o[] = '任务:' . self::goalName($q) . '(' . self::progress($pid, $q) . '/' . self::needQty($q) . ')';
        }
        return $o;
    }

    /** 任务表里出现的 NPC 原始行（发布/交付/对话目标），QuestNpcUi 地图标记用 */
    public static function questNpcRows() { return self::rows("SELECT giver_npc,turnin_npc,goal_type,goal_ref FROM quest_def"); }
    public static function rows2name($id) { $r = self::rows("SELECT name FROM npc_def WHERE id=?", 'i', array((int)$id)); return $r ? $r[0]['name'] : 'NPC'; }

    public static function sub($s, $name) { return str_replace('{name}', $name, $s); }

    /**
     * 对白分页：单独一行的 --- 作为分段符。
     * 无分段时返回整段（0 或 1 页），现有任务行为不变。
     */
    public static function talkPages($text)
    {
        $text = str_replace("\r\n", "\n", (string)$text);
        $text = trim($text);
        if ($text === '') return array();
        $parts = preg_split('/\n---+\n/', $text);
        $out = array();
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p !== '') $out[] = $p;
        }
        return $out;
    }

    /**
     * 当前要显示的对白页。带 qid+qdlg+qpg 时翻到指定页，否则从第 1 页开始。
     * 返回 text/last/pg/total/extra（继续链接附加参数）。
     */
    public static function talkPageView($text, $qid, $kind)
    {
        $pages = self::talkPages($text);
        if (!$pages) {
            return array('text' => '', 'last' => true, 'pg' => 1, 'total' => 0, 'extra' => '');
        }
        $total = count($pages);
        $pg = 1;
        if (isset($_GET['qid']) && (int)$_GET['qid'] === (int)$qid
            && isset($_GET['qdlg']) && (string)$_GET['qdlg'] === (string)$kind
            && isset($_GET['qpg'])) {
            $pg = (int)$_GET['qpg'];
        }
        if ($pg < 1) $pg = 1;
        if ($pg > $total) $pg = $total;
        $last = ($pg >= $total);
        $extra = '&&qdlg=' . rawurlencode((string)$kind) . '&qid=' . (int)$qid . '&qpg=' . ($pg + 1);
        return array(
            'text' => $pages[$pg - 1],
            'last' => $last,
            'pg' => $pg,
            'total' => $total,
            'extra' => $extra,
        );
    }

    /** 已接、未完成、且在该 NPC 处有 talk_text 的对话任务（不改进度、不发奖） */
    public static function talkPending($pid, $npcId)
    {
        foreach (self::active($pid) as $q) {
            if ($q['goal_type'] !== 'talk' || self::talkTarget($q) !== (int)$npcId || $q['talk_text'] === '' || $q['talk_text'] === null) continue;
            if (self::progress($pid, $q) >= self::needQty($q)) continue;
            return $q;
        }
        return null;
    }

    /** 提交对话目标进度并发放 talk_items */
    public static function talkCommit($pid, $q)
    {
        self::rows("UPDATE player_quest SET progress=? WHERE player_id=? AND quest_id=?", 'iii', array(self::needQty($q), (int)$pid, (int)$q['id']));
        return self::giveList($pid, $q['talk_items'], 'quest:' . $q['id']);
    }

    /**
     * 兜底：别处调用了本类不存在的静态方法时不整页空白，
     * 同时把方法名和调用位置写到 /tmp/questdb_missing.log（宝塔文件管理可查看）。
     */
    public static function __callStatic($name, $args)
    {
        $bt = debug_backtrace();
        $at = '';
        foreach ($bt as $f) {
            if (isset($f['file']) && $f['file'] !== __FILE__) { $at = $f['file'] . ':' . (isset($f['line']) ? $f['line'] : 0); break; }
        }
        $msg = date('Y-m-d H:i:s') . ' QuestDb::' . $name . ' undefined, called at ' . $at;
        error_log($msg);
        @file_put_contents('/tmp/questdb_missing.log', $msg . "\n", FILE_APPEND);
        return null;
    }
}
