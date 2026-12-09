<?php
require_once __DIR__ . '/wan.php';

/**
 * 【关键】开天门（天宫传送）：75 级才在李白处显示。
 * 交完 100 内丹后点「继续」传送到天宫接引殿；完成后李白出现 天宫（2万两），通天塔接引仙子出现 天宫(8万两)。
 * 单独装，不依赖 129。PHP 5.6。
 */
class KaitianmenQuest
{
    private static $cfg = null;

    public static function cfg()
    {
        if (self::$cfg !== null) {
            return self::$cfg;
        }
        $f = __DIR__ . '/kaitianmen_ids.php';
        $c = array();
        if (is_file($f)) {
            $c = include $f;
            if (!is_array($c)) {
                $c = array();
            }
        }
        self::$cfg = $c;
        return self::$cfg;
    }

    public static function id($key)
    {
        $c = self::cfg();
        return isset($c[$key]) ? (int)$c[$key] : 0;
    }

    public static function qids()
    {
        $o = array();
        foreach (array('q_libai', 'q_xianzi', 'q_neidan', 'q_turnin') as $k) {
            $id = self::id($k);
            if ($id > 0) {
                $o[$k] = $id;
            }
        }
        return $o;
    }

    public static function isKeyNpc($nid)
    {
        $nid = (int)$nid;
        if ($nid <= 0) {
            return false;
        }
        $libai = self::id('npc_libai');
        $xianzi = self::id('npc_xianzi');
        return ($libai > 0 && $nid === $libai) || ($xianzi > 0 && $nid === $xianzi);
    }

    public static function isLibaiNpc($nid, $legacy = 0)
    {
        $nid = (int)$nid;
        $legacy = (int)$legacy;
        $id = self::id('npc_libai');
        $leg = self::id('legacy_libai');
        if ($id > 0 && ($nid === $id || $legacy === $id)) {
            return true;
        }
        if ($leg > 0 && ($nid === $leg || $legacy === $leg)) {
            return true;
        }
        return false;
    }

    public static function isXianziNpc($nid, $legacy = 0)
    {
        $nid = (int)$nid;
        $legacy = (int)$legacy;
        $id = self::id('npc_xianzi');
        $leg = self::id('legacy_xianzi');
        if ($id > 0 && ($nid === $id || $legacy === $id)) {
            return true;
        }
        if ($leg > 0 && ($nid === $leg || $legacy === $leg)) {
            return true;
        }
        // 地图点击号可能是 npc_def.id 1257 或 legacy 30201
        if ($legacy === 1257 || $nid === 1257 || $legacy === 30201 || $nid === 30201) {
            return true;
        }
        return false;
    }

    /** 通天塔接引仙子(传送) 的点击号（cmd 7）。 */
    public static function isXianziClick($legacy)
    {
        return self::isXianziNpc(0, $legacy);
    }

    public static function questDone($pid, $qid)
    {
        if ($qid <= 0) {
            return false;
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        $s = QuestDb::state($pid, $qid);
        return $s && isset($s['state']) && $s['state'] === 'done';
    }

    public static function questState($pid, $qid)
    {
        if ($qid <= 0) {
            return '';
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        $s = QuestDb::state($pid, $qid);
        return $s && isset($s['state']) ? $s['state'] : '';
    }

    /** 开天门整条（交完 100 内丹）是否已完成。完成后李白出现天宫传送。 */
    public static function chainDone($pid)
    {
        $qid = self::id('q_neidan');
        return $qid > 0 && self::questDone($pid, $qid);
    }

    /**
     * 李白处 ❗【关键】开天门（天宫传送）：仅 lv>=75，且 1601 尚未接取。
     */
    public static function showLibaiEntry($pid, $lv)
    {
        $qid = self::id('q_libai');
        if ($qid <= 0 || (int)$lv < 75) {
            return false;
        }
        $st = self::questState($pid, $qid);
        return $st === '';
    }

    /**
     * 接引仙子处 ❗【关键】开天门：已在李白处接过（1601 已完成），且 100 内丹尚未交完。
     */
    public static function showXianziEntry($pid, $lv)
    {
        $q1 = self::id('q_libai');
        $q3 = self::id('q_neidan');
        if ($q1 <= 0) {
            return false;
        }
        if (!self::questDone($pid, $q1)) {
            return false;
        }
        if ($q3 > 0 && self::questDone($pid, $q3)) {
            return false;
        }
        return true;
    }

    /** 普通点开李白/接引仙子时，不要自动进任务对话页（官方是 NPC 页上的 ❗ 入口）。 */
    public static function plainNpc($wjid, $nid, $lv)
    {
        if (!self::isKeyNpc($nid)) {
            return false;
        }
        if (!empty($_GET['ktm'])) {
            return false;
        }
        return true;
    }

    public static function foot($npcc)
    {
        if (!function_exists('iv_link')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        return iv_link('返回上一级', 7, $npcc, '&&npcplain=1') . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
    }

    public static function h($s, $name)
    {
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        if (!function_exists('iv_h')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        return str_replace('&lt;br/&gt;', '<br/>', iv_h(QuestDb::sub($s, $name)));
    }

    public static function playerName($pid)
    {
        if (!function_exists('pv_info')) {
            include_once hxxy_play() . '/Item/player_view.php';
        }
        $me = pv_info($pid);
        return isset($me['玩家名字']) ? $me['玩家名字'] : '';
    }

    /** 交完 100 内丹后的官方交任文案（不含「失去」行）。 */
    public static function turninTalk()
    {
        $q4 = self::id('q_turnin');
        if ($q4 > 0) {
            if (!class_exists('QuestDb', false)) {
                class_exists('QuestDb');
            }
            $q = QuestDb::def($q4);
            if ($q && !empty($q['descr'])) {
                return $q['descr'];
            }
        }
        return '接引仙子：公子果然不简单，就算你通过考试了吧。记得等下到了天庭可不要乱跑哦，南天门的增长天王会告诉你哪些地方可以去哪些地方不可以的。(天宫传送已开启)';
    }

    /**
     * 处理 ktm 任务对话。成功渲染返回 true。
     * ktm=to_tg 时移动到天宫接引殿并设置 $GLOBALS['__ktmGo']，由 xy007 转去场景页。
     */
    public static function renderTalk($wjid, $npcc, $nid, $lv)
    {
        $ktm = isset($_GET['ktm']) ? (string)$_GET['ktm'] : '';
        if ($ktm === '') {
            return false;
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        $name = self::playerName($wjid);
        $foot = self::foot($npcc);
        $q1 = self::id('q_libai');
        $q2 = self::id('q_xianzi');
        $q3 = self::id('q_neidan');

        if ($ktm === 'libai' && self::isLibaiNpc($nid, $npcc) && self::showLibaiEntry($wjid, $lv)) {
            $q = QuestDb::def($q1);
            if (!$q) {
                return false;
            }
            $r = QuestDb::acceptRef($wjid, $q);
            if ($r === false) {
                return false;
            }
            echo self::h(isset($q['descr']) ? $q['descr'] : '', $name) . "<br/>";
            echo $foot;
            return true;
        }

        if (($ktm === 'xianzi' || $ktm === 'xianzi1') && self::isXianziNpc($nid, $npcc) && (self::showXianziEntry($wjid, $lv) || self::chainDone($wjid))) {
            if ($q3 > 0 && self::questState($wjid, $q3) === 'active') {
                return self::renderNeidan($wjid, $npcc, $q3, $name, $foot);
            }
            if ($q3 > 0 && self::questDone($wjid, $q3)) {
                return self::renderTurninPage($wjid, $npcc, $q3, $name);
            }
            if ($q2 > 0 && self::questDone($wjid, $q2)) {
                return self::renderNeidanAccept($wjid, $npcc, $q3, $name, $foot, $lv);
            }
            $q = QuestDb::def($q2);
            if (!$q) {
                return false;
            }
            $r = QuestDb::acceptRef($wjid, $q);
            if ($r === false) {
                return false;
            }
            $area = (isset($q['area']) && $q['area'] !== '') ? (iv_h($q['area']) . "<br/>") : '';
            echo $area . self::h(isset($q['descr']) ? $q['descr'] : '', $name) . "<br/>";
            if (is_array($r)) {
                foreach ($r as $line) {
                    if ($line === '' || $line === null) {
                        continue;
                    }
                    echo iv_h($line) . "<br/>";
                }
            }
            echo iv_link('继续', 7, $npcc, '&&ktm=xianzi2') . "<br/>";
            return true;
        }

        if ($ktm === 'xianzi2' && self::isXianziNpc($nid, $npcc)) {
            return self::renderNeidanAccept($wjid, $npcc, $q3, $name, $foot, $lv);
        }

        if ($ktm === 'neidan' && self::isXianziNpc($nid, $npcc)) {
            return self::renderNeidan($wjid, $npcc, $q3, $name, $foot);
        }

        if ($ktm === 'to_tg') {
            // 点「继续」必须进天宫。地图点击号可能是 1257/30201，npcAt 偶发对不上时仍传送。
            if (self::isXianziNpc($nid, $npcc) || self::questDone($wjid, $q3) || self::questState($wjid, $q3) === 'active') {
                return self::goTiangong($wjid, $q3);
            }
        }

        return false;
    }

    private static function renderNeidanAccept($wjid, $npcc, $q3, $name, $foot, $lv)
    {
        if ($q3 <= 0) {
            return false;
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        $st = self::questState($wjid, $q3);
        if ($st === 'active') {
            return self::renderNeidan($wjid, $npcc, $q3, $name, $foot);
        }
        if ($st === 'done') {
            return self::renderTurninPage($wjid, $npcc, $q3, $name);
        }
        $q = QuestDb::def($q3);
        if (!$q) {
            return false;
        }
        $r = QuestDb::acceptRef($wjid, $q);
        if ($r === false) {
            return false;
        }
        echo self::h(isset($q['descr']) ? $q['descr'] : '', $name) . "<br/>";
        if (is_array($r)) {
            foreach ($r as $line) {
                if ($line === '' || $line === null) {
                    continue;
                }
                echo iv_h($line) . "<br/>";
            }
        }
        echo $foot;
        return true;
    }

    private static function renderNeidan($wjid, $npcc, $q3, $name, $foot)
    {
        if ($q3 <= 0) {
            return false;
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        $q = QuestDb::def($q3);
        if (!$q) {
            return false;
        }
        $st = self::questState($wjid, $q3);
        if ($st === '') {
            $r = QuestDb::acceptRef($wjid, $q);
            if ($r === false) {
                return false;
            }
            $q = QuestDb::def($q3);
        }
        if (self::questDone($wjid, $q3)) {
            return self::renderTurninPage($wjid, $npcc, $q3, $name);
        }
        $progress = QuestDb::progress($wjid, $q);
        $need = QuestDb::needQty($q);
        if ($progress >= $need) {
            $r = QuestDb::complete($wjid, $q3);
            if ($r === false && !self::questDone($wjid, $q3)) {
                echo self::h(isset($q['descr']) ? $q['descr'] : '', $name) . "<br/>";
                echo $foot;
                return true;
            }
            self::acceptTurnin($wjid);
            return self::renderTurninPage($wjid, $npcc, $q3, $name);
        }
        echo self::h(isset($q['descr']) ? $q['descr'] : '', $name) . "<br/>";
        $gn = QuestDb::goalName($q);
        if ($gn !== '') {
            echo iv_h($gn) . "：" . $progress . "/" . $need . "<br/>";
        }
        echo $foot;
        return true;
    }

    /** 交完内丹后的中途页：开封标题 + 官方对白 + 失去行 + 继续（无返回、无经验银两）。 */
    private static function renderTurninPage($wjid, $npcc, $q3, $name)
    {
        if (!function_exists('iv_link')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        self::acceptTurnin($wjid);
        echo "开封<br/>";
        echo self::h(self::turninTalk(), $name) . "<br/>";
        echo "失去『妖魔内丹』x100<br/>";
        echo iv_link('继续', 7, $npcc, '&&ktm=to_tg') . "<br/>";
        return true;
    }

    private static function acceptTurnin($wjid)
    {
        $q4 = self::id('q_turnin');
        if ($q4 <= 0) {
            return;
        }
        if (self::questDone($wjid, $q4) || self::questState($wjid, $q4) === 'active') {
            if (self::questState($wjid, $q4) === 'active') {
                $q = QuestDb::def($q4);
                if ($q) {
                    QuestDb::complete($wjid, $q4);
                }
            }
            return;
        }
        $q = QuestDb::def($q4);
        if ($q) {
            QuestDb::acceptRef($wjid, $q);
        }
    }

    /** 点「继续」后落到天宫接引殿 (23,0)。 */
    private static function goTiangong($wjid, $q3)
    {
        if ($q3 > 0 && self::questState($wjid, $q3) === 'active') {
            if (!class_exists('QuestDb', false)) {
                class_exists('QuestDb');
            }
            $q = QuestDb::def($q3);
            if ($q && QuestDb::progress($wjid, $q) >= QuestDb::needQty($q)) {
                QuestDb::complete($wjid, $q3);
            }
        }
        if ($q3 > 0 && !self::questDone($wjid, $q3)) {
            return false;
        }
        self::acceptTurnin($wjid);
        if (!class_exists('iniFile', false)) {
            $iniClass = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($iniClass)) {
                require_once $iniClass;
            }
        }
        self::moveToTiangong($wjid);
        $GLOBALS['__ktmGo'] = true;
        return true;
    }

    /** 在普通 NPC 页插入 ❗ 任务入口（李白 / 接引仙子）。 */
    public static function renderNpcLinks($wjid, $legacy)
    {
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        if (!function_exists('pv_pos')) {
            include_once hxxy_play() . '/Item/player_view.php';
        }
        if (!function_exists('iv_link')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        $pos = explode(',', pv_pos($wjid) . ',');
        $nid = QuestDb::npcAt((int)$legacy, (int)$pos[0], (int)$pos[1]);
        if ($nid <= 0) {
            return;
        }
        $lv = QuestDb::level($wjid);
        if (self::isLibaiNpc($nid, $legacy) && self::showLibaiEntry($wjid, $lv)) {
            echo iv_link('❗【关键】开天门（天宫传送）', 7, (int)$legacy, '&&ktm=libai') . "<br/>";
        }
        if (self::isXianziNpc($nid, $legacy)) {
            if (self::showXianziEntry($wjid, $lv)) {
                echo iv_link('『关键』开天门', 7, (int)$legacy, '&&ktm=xianzi') . "<br/>";
            }
            echo "接引仙子:来来往往的英豪，看多了~<br/>";
        }
    }

    /**
     * 李白的传送表里如果没有地府、傲来国，补上这两条（各 2 万两）。
     * 已有同目的地时不重复插入。
     */
    public static function ensureLibaiRoads($npcId)
    {
        static $done = array();
        $npcId = (int)$npcId;
        if ($npcId <= 0 || isset($done[$npcId])) return;
        $done[$npcId] = true;
        if (!class_exists('ItemDb')) return;
        $db = ItemDb::conn();
        if (!$db) return;
        $tbl = @$db->query("SHOW TABLES LIKE 'npc_teleport'");
        if (!$tbl || $tbl->num_rows < 1) return;
        if ($tbl) $tbl->free();
        $cr = @$db->query('SHOW COLUMNS FROM npc_teleport');
        if (!$cr) return;
        $cols = array();
        while ($c = $cr->fetch_assoc()) $cols[$c['Field']] = $c;
        $cr->free();
        if (empty($cols['npc_id']) || empty($cols['dtx']) || empty($cols['dty'])) return;

        $roads = array(
            array('label' => '地府(2万两)', 'dtx' => 22, 'dty' => 0, 'cost' => 20000, 'sort' => 20, 'mark' => '地府'),
            array('label' => '傲来国(2万两)', 'dtx' => 24, 'dty' => 0, 'cost' => 20000, 'sort' => 21, 'mark' => '傲来'),
        );
        $have = array();
        $st = @$db->prepare('SELECT label, dtx, dty FROM npc_teleport WHERE npc_id=?');
        if (!$st) return;
        $st->bind_param('i', $npcId);
        if ($st->execute()) {
            $res = $st->get_result();
            while ($res && ($row = $res->fetch_assoc())) $have[] = $row;
        }
        $st->close();

        foreach ($roads as $road) {
            $skip = false;
            foreach ($have as $row) {
                $label = isset($row['label']) ? (string)$row['label'] : '';
                if ($label !== '' && strpos($label, $road['mark']) !== false) { $skip = true; break; }
                if ((int)$row['dtx'] === (int)$road['dtx'] && (int)$row['dty'] === (int)$road['dty']) { $skip = true; break; }
            }
            if ($skip) continue;
            $fields = array(
                'npc_id' => $npcId,
                'label' => $road['label'],
                'dtx' => (int)$road['dtx'],
                'dty' => (int)$road['dty'],
                'cost_silver' => (int)$road['cost'],
                'sort' => (int)$road['sort'],
                'enabled' => 1,
                'min_lv' => 0,
                'req_quest' => 0,
                'req_camp' => '',
            );
            $names = array();
            $marks = array();
            $types = '';
            $params = array();
            $blocked = false;
            foreach ($cols as $field => $meta) {
                if ($field === 'id') continue;
                if (array_key_exists($field, $fields)) {
                    $names[] = '`' . $field . '`';
                    $marks[] = '?';
                    $val = $fields[$field];
                    $types .= is_int($val) ? 'i' : 's';
                    $params[] = $val;
                    continue;
                }
                $nullOk = isset($meta['Null']) && $meta['Null'] === 'YES';
                $hasDefault = array_key_exists('Default', $meta) && $meta['Default'] !== null;
                $extra = isset($meta['Extra']) ? (string)$meta['Extra'] : '';
                if (!$nullOk && !$hasDefault && stripos($extra, 'auto_increment') === false) {
                    $blocked = true;
                    break;
                }
            }
            if ($blocked || !$names) continue;
            $sql = 'INSERT INTO npc_teleport (' . implode(',', $names) . ') VALUES (' . implode(',', $marks) . ')';
            $ins = @$db->prepare($sql);
            if (!$ins) continue;
            $bind = array($types);
            foreach ($params as $k => $v) $bind[] = &$params[$k];
            call_user_func_array(array($ins, 'bind_param'), $bind);
            $ins->execute();
            $ins->close();
        }
    }

    /**
     * 过滤传送：
     * 李白完成前隐藏活动大厅/宠物岛/开封广场/天宫，地府和傲来国保留。
     * 交完 100 内丹后保留天宫、地府、傲来国。
     * 通天塔接引仙子(传送)：完成前只保留 长安城（免费）；
     * 交完 100 内丹后出现官方 天宫(8万两)。不处理天宫接引殿 1614。
     */
    public static function filterTeleports($def, $tps, $pid = 0)
    {
        if (!$tps || !is_array($tps)) {
            return $tps;
        }
        $name = isset($def['name']) ? $def['name'] : '';
        $nid = isset($def['id']) ? (int)$def['id'] : 0;
        $isLibai = self::isLibaiNpc($nid) || $name === '李白' || strpos($name, '李白(国家传送)') !== false;
        $isXianzi = self::isXianziNpc($nid) || (strpos($name, '接引仙子') !== false && strpos($name, '传送') !== false && strpos($name, '退出阵营') === false);
        $done = $pid > 0 ? self::chainDone($pid) : false;
        $out = array();
        foreach ($tps as $tp) {
            $label = isset($tp['label']) ? $tp['label'] : '';
            if (self::isHiddenDest($label, $isLibai, $done, $isXianzi)) {
                continue;
            }
            $out[] = $tp;
        }
        return $out;
    }

    public static function isHiddenDest($label, $isLibai, $chainDone = false, $isXianzi = false)
    {
        $s = (string)$label;
        if ($isLibai) {
            if ($chainDone) {
                if (strpos($s, '天宫') !== false) return false;
                if (strpos($s, '地府') !== false) return false;
                if (strpos($s, '傲来') !== false) return false;
                return true;
            }
            if (strpos($s, '天宫') !== false) {
                return true;
            }
            if (strpos($s, '活动大厅') !== false || strpos($s, '宠物岛') !== false || strpos($s, '开封广场') !== false) {
                return true;
            }
            return false;
        }
        if ($isXianzi) {
            if (strpos($s, '长安城') !== false) {
                return false;
            }
            if (strpos($s, '天宫') !== false) {
                return !$chainDone;
            }
            // 官方接引仙子页：完成前只有长安城（免费），完成后加天宫(8万两)
            return true;
        }
        return false;
    }

    /** 官方错字「那个」，仅李白/接引仙子传送列表前输出。 */
    public static function renderDestHeader($def)
    {
        if (!$def) {
            return;
        }
        $nid = isset($def['id']) ? (int)$def['id'] : 0;
        $name = isset($def['name']) ? $def['name'] : '';
        if (self::isLibaiNpc($nid) || self::isXianziNpc($nid) || $name === '李白' || strpos($name, '李白(国家传送)') !== false || (strpos($name, '接引仙子') !== false && strpos($name, '传送') !== false && strpos($name, '退出阵营') === false)) {
            echo "要移动到那个区域？<br/>";
        }
    }

    /** 天宫接引殿坐标（dtx=23,dty=0）。平时进天宫一律落这里，不按阵营改落点。 */
    public static function tiangongPos($wjid = 0)
    {
        return array(23, 0);
    }

    public static function moveToTiangong($wjid)
    {
        $wjid = (int)$wjid;
        $pos = self::tiangongPos($wjid);
        $x = $pos[0];
        $y = $pos[1];
        if (!class_exists('iniFile', false)) {
            $iniClass = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($iniClass)) {
                require_once $iniClass;
            }
        }
        if (class_exists('iniFile', false)) {
            $paths = array(
                'ache/' . $wjid . '/user.ini',
                hxxy_wan() . '/fqxy/ache/' . $wjid . '/user.ini',
            );
            foreach ($paths as $fp) {
                $dir = dirname($fp);
                if (is_dir($dir) || $fp === $paths[0]) {
                    $ini = new iniFile($fp);
                    $ini->updItem('地图坐标', array('x' => $x, 'y' => $y));
                    break;
                }
            }
        }
        return array($x, $y);
    }

    /**
     * 通天塔接引仙子普通页（官方结构）。
     * 通天塔
     * 天宫可是个好地方，你想上去吗？
     * 『关键』开天门   （仅 showXianziEntry 时）
     * 接引仙子:来来往往的英豪，看多了~
     * 要移动到那个区域？
     * 长安城（免费）  /  完成后加 天宫(8万两)
     * =====================
     * 返回游戏
     */
    public static function renderPlainXianzi($wjid, $legacy)
    {
        if (!self::isXianziClick($legacy)) {
            return false;
        }
        if (!empty($_GET['ktm'])) {
            return false;
        }
        if (!class_exists('QuestDb', false)) {
            class_exists('QuestDb');
        }
        if (!function_exists('pv_pos')) {
            include_once hxxy_play() . '/Item/player_view.php';
        }
        if (!function_exists('iv_link')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        $pos = explode(',', pv_pos($wjid) . ',');
        $dtx = (int)$pos[0];
        $dty = (int)$pos[1];
        $nid = QuestDb::npcAt((int)$legacy, $dtx, $dty);
        if ($nid <= 0) {
            $nid = self::id('npc_xianzi');
        }
        $lv = QuestDb::level($wjid);
        $showEntry = self::isXianziNpc($nid, $legacy) && self::showXianziEntry($wjid, $lv);
        $def = null;
        if ($nid > 0) {
            $def = \Hxxy\Module\Npc\NpcDesk::kai()->defByLegacy((int)$legacy, $dtx, $dty);
            if (!$def) {
                $def = array('id' => $nid, 'name' => '接引仙子(传送)');
            }
        }
        $tps = array();
        if ($nid > 0) {
            $tps = \Hxxy\Module\Npc\NpcDesk::kai()->teleports((int)$nid);
        }
        $tps = self::filterTeleports($def ? $def : array('id' => $nid, 'name' => '接引仙子(传送)'), $tps, $wjid);
        echo self::plainXianziHtml($legacy, $showEntry, $tps);
        return true;
    }

    /**
     * 拼官方接引仙子页 HTML。$tps 为 npc_teleport 行（含 label、cost_silver、id）。
     */
    public static function plainXianziHtml($legacy, $showEntry, $tps)
    {
        if (!function_exists('iv_link')) {
            include_once hxxy_play() . '/Item/item_view.php';
        }
        $h = "通天塔<br/>";
        $h .= "天宫可是个好地方，你想上去吗？<br/>";
        if ($showEntry) {
            $h .= iv_link('『关键』开天门', 7, (int)$legacy, '&&ktm=xianzi') . "<br/>";
        } else {
            $h .= "<br/>";
        }
        $h .= "接引仙子:来来往往的英豪，看多了~<br/>";
        $h .= "要移动到那个区域？<br/>";
        if (is_array($tps)) {
            foreach ($tps as $tp) {
                $label = isset($tp['label']) ? $tp['label'] : '传送';
                $cost = isset($tp['cost_silver']) ? (int)$tp['cost_silver'] : 0;
                if ($cost > 0 && strpos($label, '（') === false && strpos($label, '(') === false) {
                    if ($cost % 10000 === 0) $costTxt = ($cost / 10000) . '万两';
                    else $costTxt = $cost . '两';
                    $label .= '（' . $costTxt . '）';
                }
                $tid = isset($tp['id']) ? (int)$tp['id'] : 0;
                if ($tid > 0) {
                    $h .= iv_link($label, 7, (int)$legacy, '&&nact=tp&tid=' . $tid) . "<br/>";
                } else {
                    $h .= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "<br/>";
                }
            }
        }
        $h .= "=====================<br/>";
        $h .= "<br/>";
        $h .= iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
        return $h;
    }
}
