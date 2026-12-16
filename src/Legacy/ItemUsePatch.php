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
        self::silverStack($db);
        self::ruyi($db);
        self::fuhao($db);
        self::coupleScroll($db);
        self::pills($db);
        self::gem3Pack($db);
    }

    /**
     * 〖三级宝石礼包〗详情与打开效果。
     * 黄宝石三、红宝石三、蓝宝石三各随机 14～27 个。编号按物品全名现查，不写死。
     * 礼包行还不存在时不记标志，下次再补。
     */
    public static function gem3PackEffect(array $ids)
    {
        if (count($ids) !== 3) return '';
        $parts = array();
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id <= 0) return '';
            $parts[] = $id . ':14-27';
        }
        return '{"items":"' . implode(',', $parts) . '"}';
    }

    private static function gem3Pack($db)
    {
        $cols = self::cols($db);
        foreach (array('description', 'usable', 'consume_on_use', 'effect_type', 'use_effect') as $c) {
            if (empty($cols[$c])) return;
        }
        $names = array('黄宝石三', '红宝石三', '蓝宝石三');
        $ids = array();
        foreach ($names as $name) {
            $id = self::itemIdByName($db, $name, !empty($cols['enabled']));
            if ($id <= 0) return;
            $ids[] = $id;
        }
        $effect = self::gem3PackEffect($ids);
        if ($effect === '') return;
        $desc = '随机获得各色三级宝石！';
        $pack = '〖三级宝石礼包〗';
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('gem3pack_', array($desc, $effect));
        if (PatchFlag::has($db, $flag)) return;
        $chk = @$db->prepare('SELECT id FROM item_def WHERE name=? LIMIT 1');
        if (!$chk) return;
        $chk->bind_param('s', $pack);
        $chk->execute();
        $got = $chk->get_result();
        $row = $got ? $got->fetch_assoc() : null;
        $chk->close();
        if (!$row) return;
        $st = @$db->prepare("UPDATE item_def SET description=?, usable=1, consume_on_use=1, effect_type='gift', use_effect=? WHERE name=?");
        if (!$st) return;
        $st->bind_param('sss', $desc, $effect, $pack);
        if (!$st->execute()) {
            $st->close();
            return;
        }
        $st->close();
        if (class_exists('ItemDb', false) && method_exists('ItemDb', 'clearDef')) ItemDb::clearDef();
        PatchFlag::set($db, $flag);
    }

    /** 启用中的最小编号；没有启用列或没有启用行时，用全名里最小的编号。 */
    private static function itemIdByName($db, $name, $hasEnabled)
    {
        $sql = $hasEnabled
            ? 'SELECT id FROM item_def WHERE name=? AND enabled=1 ORDER BY id ASC LIMIT 1'
            : 'SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1';
        $id = self::firstId($db, $sql, $name);
        if ($id > 0 || !$hasEnabled) return $id;
        return self::firstId($db, 'SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1', $name);
    }

    private static function firstId($db, $sql, $name)
    {
        $st = @$db->prepare($sql);
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    /**
     * 冰火雷神丹、至尊灵丹/至尊仙丹的永久属性。认不出来返回空数组。
     * 冰火雷神丹、高级神丹、元丹都是对应元素 +1。至尊丹对应几率 +1。
     * @return array<string,int>
     */
    public static function pillStats($name)
    {
        $s = preg_replace('/[〖〗【】\[\]『』\s]/u', '', (string)$name);
        if (!is_string($s) || $s === '') return array();
        $s = str_replace(array('（', '）', '(', ')'), '', $s);
        if (strpos($s, '宝箱') !== false || strpos($s, '礼包') !== false || strpos($s, '礼盒') !== false) return array();
        if (strpos($s, '至尊灵丹') !== false || strpos($s, '至尊仙丹') !== false) {
            if (strpos($s, '暴击') !== false) return array('crit_rate' => 1);
            if (strpos($s, '闪避') !== false) return array('dodge_rate' => 1);
            if (strpos($s, '命中') !== false) return array('hit_rate' => 1);
            if (strpos($s, '抗暴') !== false || strpos($s, '抗爆') !== false) return array('crit_resist' => 1);
            return array();
        }
        $elem = '';
        if (strpos($s, '冰神丹') !== false || strpos($s, '冰元丹') !== false) $elem = 'ice';
        elseif (strpos($s, '火神丹') !== false || strpos($s, '火元丹') !== false) $elem = 'fire';
        elseif (strpos($s, '雷神丹') !== false || strpos($s, '雷元丹') !== false) $elem = 'thunder';
        if ($elem === '') return array();
        $gong = strpos($s, '攻') !== false;
        $fang = strpos($s, '防') !== false;
        if (!$gong && !$fang) return array();
        $out = array();
        if ($gong) $out['atk_' . $elem] = 1;
        if ($fang) $out['def_' . $elem] = 1;
        return $out;
    }

    /** 线上这些丹效果是空的，点使用会失败。按名字补上永久属性。 */
    private static function pills($db)
    {
        $cols = self::cols($db);
        foreach (array('effect_type', 'use_effect', 'usable', 'consume_on_use') as $c) {
            if (empty($cols[$c])) return;
        }
        $res = @$db->query("SELECT id, name FROM item_def WHERE name LIKE '%神丹%' OR name LIKE '%元丹%' OR name LIKE '%至尊灵丹%' OR name LIKE '%至尊仙丹%'");
        if (!$res) return;
        $plan = array();
        while ($row = $res->fetch_assoc()) {
            $stats = self::pillStats($row['name']);
            if (!$stats) continue;
            $plan[] = array((int)$row['id'], $stats);
        }
        if (!$plan) return;
        usort($plan, function ($a, $b) { return $a[0] - $b[0]; });
        $sig = array();
        foreach ($plan as $one) $sig[$one[0]] = json_encode($one[1]);
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('pill1_', $sig);
        if (PatchFlag::has($db, $flag)) return;
        $hasBatch = !empty($cols['batch_use']);
        $sql = 'UPDATE item_def SET usable=1, consume_on_use=1, effect_type=?, use_effect=?';
        if ($hasBatch) $sql .= ', batch_use=1';
        $sql .= ' WHERE id=?';
        $st = @$db->prepare($sql);
        if (!$st) return;
        $type = 'stat_bonus';
        $json = '';
        $id = 0;
        $st->bind_param('ssi', $type, $json, $id);
        foreach ($plan as $one) {
            $json = json_encode($one[1]);
            $id = (int)$one[0];
            if (!$st->execute()) { $st->close(); return; }
        }
        $st->close();
        if (class_exists('ItemDb', false) && method_exists('ItemDb', 'clearDef')) ItemDb::clearDef();
        PatchFlag::set($db, $flag);
    }

    /**
     * 夫妻声望卷按名字里的数量加夫妻声望。
     * 认「三万」「一万」「1千」「50万」「十五万」，卷和卷轴都算。
     * 认不出来返回 0。
     */
    public static function coupleScrollAmount($name)
    {
        $s = preg_replace('/[〖〗【】\s]/u', '', (string)$name);
        $s = preg_replace('/[（(].*$/u', '', $s);
        if (!preg_match('/^(.+)夫妻声望卷轴?$/u', $s, $m)) return 0;
        $head = $m[1];
        if (preg_match('/^(\d+)亿$/u', $head, $n)) return (int)$n[1] * 100000000;
        if (preg_match('/^(\d+)万$/u', $head, $n)) return (int)$n[1] * 10000;
        if (preg_match('/^(\d+)千$/u', $head, $n)) return (int)$n[1] * 1000;
        if (preg_match('/^\d+$/', $head)) return (int)$head;
        $cn = self::cnAmount($head);
        if ($cn === '' || $cn === '0') return 0;
        return (int)$cn;
    }

    /** 线上有的卷效果是空的，有的被写成永久加血。统一改成夫妻声望。 */
    private static function coupleScroll($db)
    {
        $cols = self::cols($db);
        foreach (array('effect_type', 'effect_value', 'usable', 'consume_on_use') as $c) {
            if (empty($cols[$c])) return;
        }
        $res = @$db->query("SELECT id, name FROM item_def WHERE name LIKE '%夫妻声望卷%'");
        if (!$res) return;
        $plan = array();
        while ($row = $res->fetch_assoc()) {
            $amt = self::coupleScrollAmount($row['name']);
            if ($amt <= 0) continue;
            $plan[] = array((int)$row['id'], $amt);
        }
        if (!$plan) return;
        usort($plan, function ($a, $b) { return $a[0] - $b[0]; });
        $sig = array();
        foreach ($plan as $one) $sig[$one[0]] = $one[1];
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('fqsw1_', $sig);
        if (PatchFlag::has($db, $flag)) return;
        $hasBatch = !empty($cols['batch_use']);
        $hasEff = !empty($cols['use_effect']);
        $sql = 'UPDATE item_def SET usable=1, consume_on_use=1, effect_type=?, effect_value=?';
        $types = 'si';
        if ($hasBatch) { $sql .= ', batch_use=1'; }
        if ($hasEff) { $sql .= ', use_effect=?'; $types .= 's'; }
        $sql .= ' WHERE id=?';
        $types .= 'i';
        $st = @$db->prepare($sql);
        if (!$st) return;
        $type = 'sw_bonus';
        $empty = '';
        $amt = 0;
        $id = 0;
        if ($hasEff) $st->bind_param($types, $type, $amt, $empty, $id);
        else $st->bind_param($types, $type, $amt, $id);
        foreach ($plan as $one) {
            $amt = (int)$one[1];
            $id = (int)$one[0];
            if (!$st->execute()) { $st->close(); return; }
        }
        $st->close();
        ItemDb::clearDef();
        PatchFlag::set($db, $flag);
    }

    /** 去掉括号后正好是这类称号名。十大富豪不在这里。 */
    public static function fuhaoCore($name)
    {
        $s = preg_replace('/[〖〗【】\s]/u', '', (string)$name);
        $s = preg_replace('/[（(].*$/u', '', $s);
        $order = array('超级大富豪', '至尊大富豪', '小富豪', '大富豪', '富豪');
        foreach ($order as $one) {
            if ($s === $one) return $one;
        }
        return '';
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

    /**
     * 银两包一次会发几千上万个，单堆 999999 的旧上限会把整笔发放挡成失败。
     * 这里只把银两包偏小的上限拉到 999999999；0 或 NULL 仍按不封顶处理。
     */
    private static function silverStack($db)
    {
        $cols = self::cols($db);
        if (empty($cols['max_stack'])) return;
        $res = @$db->query("SELECT id, name, max_stack FROM item_def WHERE name LIKE '%银两包%' AND max_stack > 0 AND max_stack < 999999999");
        if (!$res) return;
        $plan = array();
        while ($row = $res->fetch_assoc()) {
            if (self::amountFromName((string)$row['name']) === '') continue;
            $plan[(int)$row['id']] = (string)$row['max_stack'];
        }
        if (!$plan) return;
        ksort($plan);
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('ylpackmax1_', array('999999999', $plan));
        if (PatchFlag::has($db, $flag)) return;
        $st = @$db->prepare('UPDATE item_def SET max_stack = 999999999 WHERE id = ? AND max_stack > 0 AND max_stack < 999999999');
        if (!$st) return;
        foreach (array_keys($plan) as $id) {
            $st->bind_param('i', $id);
            if (!$st->execute()) { $st->close(); return; }
        }
        $st->close();
        PatchFlag::set($db, $flag);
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

    /**
     * 富豪称号：线上 055/056 入库时效果是空的，使用会提示不能直接使用。
     * 称号和生命按已经配好的 title_def：小 3 万、富豪 10 万、大 25 万、至尊 50 万、超级 1000 万。
     */
    private static function fuhao($db)
    {
        if (!self::ensureTitleTables($db)) return;
        $cols = self::cols($db);
        foreach (array('effect_type', 'effect_value', 'usable', 'consume_on_use', 'batch_use') as $c) {
            if (empty($cols[$c])) return;
        }
        $specs = self::fuhaoSpecs();
        $ids = array();
        foreach ($specs as $spec) {
            $tid = self::ensureTitle($db, $spec);
            if ($tid <= 0) return;
            $ids[$spec['name']] = $tid;
        }
        $res = @$db->query("SELECT id, name FROM item_def WHERE name LIKE '%富豪%'");
        if (!$res) return;
        $plan = array();
        while ($row = $res->fetch_assoc()) {
            $core = self::fuhaoCore($row['name']);
            if ($core === '' || !isset($ids[$core])) continue;
            $plan[] = array((int)$row['id'], (string)$row['name'], $core, $ids[$core]);
        }
        if (!$plan) return;
        usort($plan, function ($a, $b) { return $a[0] - $b[0]; });
        $sig = array();
        foreach ($plan as $one) $sig[$one[0]] = $one[2] . ':' . $one[3];
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false)) return;
        $flag = PatchFlag::key('fuhao1_', $sig);
        if (PatchFlag::has($db, $flag)) return;
        $hasDesc = !empty($cols['description']);
        $hasExtra = !empty($cols['extra_desc']);
        $hasMax = !empty($cols['max_use']);
        $hasEff = !empty($cols['use_effect']);
        $sql = 'UPDATE item_def SET usable=1, consume_on_use=1, batch_use=?, effect_type=?, effect_value=?';
        $types = 'isi';
        if ($hasMax) { $sql .= ', max_use=?'; $types .= 'i'; }
        if ($hasEff) { $sql .= ', use_effect=?'; $types .= 's'; }
        if ($hasDesc) { $sql .= ', description=?'; $types .= 's'; }
        if ($hasExtra) { $sql .= ', extra_desc=?'; $types .= 's'; }
        $sql .= ' WHERE id=?';
        $types .= 'i';
        $st = @$db->prepare($sql);
        if (!$st) return;
        $type = 'title';
        foreach ($plan as $one) {
            $spec = $specs[$one[2]];
            $batch = (int)$spec['batch'];
            $tid = (int)$one[3];
            $max = (int)$spec['max_use'];
            $eff = (string)$spec['effect'];
            $desc = (string)$spec['desc'];
            $extra = (strpos($one[1], '【') !== false) ? (string)$spec['extra_s'] : (string)$spec['extra_h'];
            $id = (int)$one[0];
            $bind = array($types, &$batch, &$type, &$tid);
            if ($hasMax) $bind[] = &$max;
            if ($hasEff) $bind[] = &$eff;
            if ($hasDesc) $bind[] = &$desc;
            if ($hasExtra) $bind[] = &$extra;
            $bind[] = &$id;
            if (!call_user_func_array(array($st, 'bind_param'), $bind)) { $st->close(); return; }
            if (!$st->execute()) { $st->close(); return; }
        }
        $st->close();
        PatchFlag::set($db, $flag);
    }

    private static function fuhaoSpecs()
    {
        $grp = '{"grp":"1","grp_label":"小富豪","grp_max":300}';
        return array(
            '小富豪' => array('name' => '小富豪', 'id' => 4, 'disp' => '{lv}级小富豪', 'color' => 'red', 'hp' => 30000, 'sort' => 40, 'item' => 9204, 'batch' => 0, 'max_use' => 300, 'effect' => $grp, 'desc' => '使用后获得称号【小富豪】并永久生命+30000！', 'extra_h' => '限用300次！(与【小富豪】共用次数！)', 'extra_s' => '限用300次！(与〖小富豪〗共用次数！)'),
            '富豪' => array('name' => '富豪', 'id' => 3, 'disp' => '{lv}级富豪', 'color' => '#ff0669', 'hp' => 100000, 'sort' => 30, 'item' => 9203, 'batch' => 0, 'max_use' => 0, 'effect' => '', 'desc' => '使用后获得称号【富豪】，永久生命+100000，可重复使用，每次称号+1级、属性叠加', 'extra_h' => '', 'extra_s' => ''),
            '大富豪' => array('name' => '大富豪', 'id' => 2, 'disp' => '{lv}级大富豪', 'color' => 'red', 'hp' => 250000, 'sort' => 20, 'item' => 9202, 'batch' => 1, 'max_use' => 0, 'effect' => '', 'desc' => '别看我胖，我这是钱多撑的！使用后获得【大富豪】专属称号，血条已加厚，请放心输出。', 'extra_h' => '永久增加250000HP上限！', 'extra_s' => '永久增加250000HP上限！'),
            '至尊大富豪' => array('name' => '至尊大富豪', 'id' => 1, 'disp' => '☆{lv}级☆至尊大富豪☆', 'color' => 'red', 'hp' => 500000, 'sort' => 10, 'item' => 9201, 'batch' => 1, 'max_use' => 0, 'effect' => '', 'desc' => '金钱的力量震碎血条上限！获得【至尊大富豪】称号，让你的血量和你的存款一样深不可测。', 'extra_h' => '永久增加500000HP上限！', 'extra_s' => '永久增加500000HP上限！'),
            '超级大富豪' => array('name' => '超级大富豪', 'id' => 33, 'disp' => '★{lv}级★超级大富豪★', 'color' => 'red', 'hp' => 10000000, 'sort' => 10, 'item' => 10090, 'batch' => 0, 'max_use' => 0, 'effect' => '', 'desc' => '什么叫‘超级’？就是血条长得能绕地球三圈！获得【超级大富豪】称号，行走的纯金超级血库，流出来的不是血，是神仙水！', 'extra_h' => '增加1000万hp上限！！', 'extra_s' => '增加1000万hp上限！！'),
        );
    }

    private static function ensureTitleTables($db)
    {
        $ok = @$db->query("CREATE TABLE IF NOT EXISTS title_def (
            id INT NOT NULL,
            name VARCHAR(32) NOT NULL,
            disp VARCHAR(64) NOT NULL,
            suffix VARCHAR(32) NOT NULL DEFAULT '',
            color VARCHAR(16) NOT NULL DEFAULT '',
            upgradeable TINYINT NOT NULL DEFAULT 0,
            attr VARCHAR(16) NOT NULL DEFAULT 'hp',
            per_use INT NOT NULL DEFAULT 0,
            sort INT NOT NULL DEFAULT 0,
            item_id INT NOT NULL DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if (!$ok) return false;
        $ok = @$db->query("CREATE TABLE IF NOT EXISTS player_title (
            player_id INT NOT NULL,
            title_id INT NOT NULL,
            level INT NOT NULL DEFAULT 1,
            got_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (player_id, title_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        return (bool)$ok;
    }

    /** @return int 称号 id，写失败返回 0 */
    private static function ensureTitle($db, $spec)
    {
        $id = (int)$spec['id'];
        $name = (string)$spec['name'];
        $st = @$db->prepare('SELECT id, name FROM title_def WHERE id=?');
        if (!$st) return 0;
        $st->bind_param('i', $id);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if ($row && (string)$row['name'] !== '' && (string)$row['name'] !== $name) {
            $by = @$db->prepare('SELECT id FROM title_def WHERE name=? LIMIT 1');
            if (!$by) return 0;
            $by->bind_param('s', $name);
            $by->execute();
            $got = $by->get_result();
            $hit = $got ? $got->fetch_assoc() : null;
            $by->close();
            return $hit ? (int)$hit['id'] : 0;
        }
        $disp = (string)$spec['disp'];
        $color = (string)$spec['color'];
        $hp = (int)$spec['hp'];
        $sort = (int)$spec['sort'];
        $item = (int)$spec['item'];
        if (!$row) {
            $ins = @$db->prepare("INSERT INTO title_def (id,name,disp,suffix,color,upgradeable,attr,per_use,sort,item_id) VALUES (?,?,?,'',?,1,'hp',?,?,?)");
            if (!$ins) return 0;
            $ins->bind_param('isssiii', $id, $name, $disp, $color, $hp, $sort, $item);
            $ok = $ins->execute();
            $ins->close();
            return $ok ? $id : 0;
        }
        $up = @$db->prepare("UPDATE title_def SET disp=?, color=?, upgradeable=1, attr='hp', per_use=?, sort=?, item_id=? WHERE id=? AND name=?");
        if (!$up) return 0;
        $up->bind_param('ssiiiis', $disp, $color, $hp, $sort, $item, $id, $name);
        $ok = $up->execute();
        $up->close();
        return $ok ? $id : 0;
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
