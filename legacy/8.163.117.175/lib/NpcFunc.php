<?php
require_once __DIR__ . '/TianlaoLock.php';
/**
 * GM 可配置的 NPC 对白、商店、传送。
 * 商店 key 形如 n{npc_def.id}，与旧 npc_shop 的数字 shop_id 互不干扰。
 */
class NpcFunc
{
    public static function conn()
    {
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        return ItemDb::conn();
    }

    private static function rows($sql, $types, $params)
    {
        $db = self::conn();
        if (!$db) return array();
        $st = $db->prepare($sql);
        if (!$st) return array();
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $k => $v) $refs[] = &$params[$k];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result();
        $out = array();
        if ($res) {
            while ($row = $res->fetch_assoc()) $out[] = $row;
        }
        $st->close();
        return $out;
    }

    private static function one($sql, $types, $params)
    {
        $r = self::rows($sql, $types, $params);
        return $r ? $r[0] : null;
    }

    private static function tableExists($name)
    {
        $db = self::conn();
        if (!$db) return false;
        $name = $db->real_escape_string($name);
        $res = $db->query("SHOW TABLES LIKE '{$name}'");
        return $res && $res->num_rows > 0;
    }

    public static function defByLegacy($legacy, $dtx, $dty)
    {
        if (!class_exists('QuestDb', false)) {
            require_once __DIR__ . '/QuestDb.php';
        }
        $id = QuestDb::npcAt((int)$legacy, (int)$dtx, (int)$dty);
        if (!$id) return null;
        return self::one('SELECT * FROM npc_def WHERE id=? LIMIT 1', 'i', array((int)$id));
    }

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

    public static function shopRows($npcId)
    {
        if ($npcId <= 0 || !self::tableExists('npc_func_shop')) return array();
        return self::rows(
            'SELECT s.item_id, s.price, s.sort, d.name, d.color, d.weight FROM npc_func_shop s JOIN item_def d ON d.id=s.item_id WHERE s.npc_id=? AND d.enabled=1 ORDER BY s.sort, s.item_id',
            'i',
            array((int)$npcId)
        );
    }

    public static function shopRow($npcId, $itemId)
    {
        if ($npcId <= 0 || !self::tableExists('npc_func_shop')) return null;
        return self::one(
            'SELECT s.item_id, s.price, s.sort, d.name, d.color, d.weight FROM npc_func_shop s JOIN item_def d ON d.id=s.item_id WHERE s.npc_id=? AND s.item_id=? LIMIT 1',
            'ii',
            array((int)$npcId, (int)$itemId)
        );
    }

    public static function teleports($npcId)
    {
        if ($npcId <= 0 || !self::tableExists('npc_teleport')) return array();
        return self::rows(
            'SELECT * FROM npc_teleport WHERE npc_id=? ORDER BY sort, id',
            'i',
            array((int)$npcId)
        );
    }

    public static function teleport($id)
    {
        if ($id <= 0 || !self::tableExists('npc_teleport')) return null;
        return self::one('SELECT * FROM npc_teleport WHERE id=? LIMIT 1', 'i', array((int)$id));
    }

    /** 玩家等级：以 zt.ini [玩家信息] 等级 为准 */
    public static function playerLevel($pid)
    {
        if (!class_exists('iniFile', false)) {
            include_once dirname(__DIR__) . '/fqxy/class/iniclass.php';
        }
        if (!function_exists('iv_player_level')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        return (int)iv_player_level((int)$pid);
    }

    /** 任务是否已完成（player_quest.state = done） */
    public static function questDone($pid, $questId)
    {
        if ((int)$questId <= 0) return true;
        $r = self::one('SELECT state FROM player_quest WHERE player_id=? AND quest_id=? LIMIT 1', 'ii', array((int)$pid, (int)$questId));
        return $r && isset($r['state']) && $r['state'] === 'done';
    }

    public static function questName($questId)
    {
        $r = self::one('SELECT name FROM quest_def WHERE id=? LIMIT 1', 'i', array((int)$questId));
        return $r ? (string)$r['name'] : (string)(int)$questId;
    }

    /** 玩家阵营（PlayerDb camp：阐教 / 截教，空=未加入） */
    public static function playerCamp($pid)
    {
        if (!class_exists('AchieveDb', false)) require_once dirname(__DIR__) . '/lib/AchieveDb.php';
        return (string)AchieveDb::camp((int)$pid);
    }

    /**
     * 传送开放条件判定（等级 / 关键任务 / 阵营 / 总开关）。
     * 字段缺失时按“不限制”处理，保证没跑 075 之前老数据照样能用。
     * @return bool 通过返回 true，否则 false 并给出 $reason 文案
     */
    public static function teleportGate($pid, $row, &$reason = null)
    {
        $reason = '';
        if (TianlaoLock::inJail($pid)) {
            $reason = '天牢中不能使用传送，请找牢头赎罪后再离开。';
            return false;
        }
        if (!$row) { $reason = '没有这个目的地！'; return false; }
        if (isset($row['enabled']) && (int)$row['enabled'] === 0) {
            $reason = '该传送暂未开放。';
            return false;
        }
        $minLv = isset($row['min_lv']) ? (int)$row['min_lv'] : 0;
        if ($minLv > 0) {
            $lv = self::playerLevel($pid);
            if ($lv < $minLv) {
                $reason = '需要' . $minLv . '级才能传送（当前' . $lv . '级）。';
                return false;
            }
        }
        $quest = isset($row['req_quest']) ? (int)$row['req_quest'] : 0;
        if ($quest > 0 && !self::questDone($pid, $quest)) {
            $reason = '需完成任务「' . self::questName($quest) . '」后才能传送。';
            return false;
        }
        $camp = isset($row['req_camp']) ? trim((string)$row['req_camp']) : '';
        if ($camp !== '') {
            $mine = self::playerCamp($pid);
            if ($mine !== $camp) {
                $reason = '需要加入' . $camp . ($mine === '' ? '（你还没有加入阵营）' : '（你当前是' . $mine . '）') . '。';
                return false;
            }
        }
        return true;
    }

    /** 目的地格子是否存在（map_loc 有行） */
    public static function cellExists($dtx, $dty)
    {
        if (!class_exists('FactionCamp', false)) {
            $__fc = dirname(__FILE__) . '/FactionCamp.php';
            if (is_file($__fc)) require_once $__fc;
        }
        if (class_exists('FactionCamp', false) && FactionCamp::isVirtualCell($dtx, $dty)) return true;
        $r = self::one('SELECT dtx FROM map_loc WHERE dtx=? AND dty=? LIMIT 1', 'ii', array((int)$dtx, (int)$dty));
        return $r ? true : false;
    }

    /** 商店链接里的 npc 参数：n{npc_def.id} 或旧数字 shop_id */
    public static function shopKey($npcId)
    {
        return 'n' . (int)$npcId;
    }

    public static function parseShopKey($npcc)
    {
        $p = explode('_', (string)$npcc);
        $key = isset($p[0]) ? $p[0] : '';
        if ($key !== '' && ($key[0] === 'n' || $key[0] === 'N')) {
            return array('func', (int)substr($key, 1), $key, $p);
        }
        return array('legacy', (int)$key, (string)((int)$key), $p);
    }

    public static function shopGoods($npcc)
    {
        $info = self::parseShopKey($npcc);
        if ($info[0] === 'func') return self::shopRows($info[1]);
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        return ItemDb::shopItems($info[1]);
    }

    public static function shopGood($npcc, $itemId)
    {
        $info = self::parseShopKey($npcc);
        if ($info[0] === 'func') return self::shopRow($info[1], $itemId);
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        return ItemDb::shopItem($info[1], $itemId);
    }

    public static function shopKeyFromNpc($npcc)
    {
        $info = self::parseShopKey($npcc);
        return $info[2];
    }

    private static function pos($pid)
    {
        if (!function_exists('pv_pos')) {
            include_once dirname(__DIR__) . '/fqxy/wp/player_view.php';
        }
        $pos = explode(',', pv_pos($pid) . ',');
        return array((int)$pos[0], (int)$pos[1]);
    }

    /**
     * 对白（可分段）。返回 mid 表示还没到最后一段，不要再画商店/传送/旧对话页。
     */
    public static function renderIntro($pid, $legacy)
    {
        $pos = self::pos($pid);
        $def = self::defByLegacy($legacy, $pos[0], $pos[1]);
        if (!$def) return '';
        $pages = self::talkPages(isset($def['talk']) ? $def['talk'] : '');
        $hasShop = self::shopRows((int)$def['id']) ? true : false;
        $hasTp = self::teleports((int)$def['id']) ? true : false;
        if (!$pages && !$hasShop && !$hasTp) return '';
        if (!$pages) return 'last';

        $name = isset($def['name']) ? $def['name'] : 'NPC';
        echo '<font color=red>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</font><br>';

        $pg = isset($_GET['npg']) ? (int)$_GET['npg'] : 1;
        if (isset($_GET['nact']) && $_GET['nact'] === 'talk' && isset($_GET['npg'])) $pg = (int)$_GET['npg'];
        if ($pg < 1) $pg = 1;
        if ($pg > count($pages)) $pg = count($pages);
        $text = $pages[$pg - 1];
        foreach (explode("\n", $text) as $line) {
            echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br>';
        }
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        if ($pg < count($pages)) {
            echo iv_link('继续', 7, (int)$legacy, '&&nact=talk&npg=' . ($pg + 1)) . '<br>';
            return 'mid';
        }
        return 'last';
    }

    public static function renderActions($pid, $legacy)
    {
        $pos = self::pos($pid);
        $def = self::defByLegacy($legacy, $pos[0], $pos[1]);
        if (!$def) return;
        $npcId = (int)$def['id'];
        $shop = self::shopRows($npcId);
        $tps = self::teleports($npcId);
        if (!$shop && !$tps) return;
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        if ($shop) {
            echo iv_link('买东西', 736, self::shopKey($npcId)) . '<br>';
        }
        if (!class_exists('KaitianmenQuest', false)) {
            require_once __DIR__ . '/KaitianmenQuest.php';
        }
        $tps = KaitianmenQuest::filterTeleports($def, $tps, $pid); // KAITIANMEN_TP_HOOK
        KaitianmenQuest::renderDestHeader($def);
        $lv = self::playerLevel($pid);
        foreach ($tps as $tp) {
            $label = isset($tp['label']) ? $tp['label'] : '传送';
            $cost = isset($tp['cost_silver']) ? (int)$tp['cost_silver'] : 0;
            if ($cost > 0 && strpos($label, '（') === false && strpos($label, '(') === false) {
                // 只显示一次"两"：整万显示为 N万两，其余按实际数字
                if ($cost % 10000 === 0) $costTxt = ($cost / 10000) . '万两';
                else $costTxt = $cost . '两';
                $label .= '（' . $costTxt . '）';
            }
            $why = '';
            if (self::teleportGate($pid, $tp, $why)) {
                echo iv_link($label, 7, (int)$legacy, '&&nact=tp&tid=' . (int)$tp['id']) . '<br>';
            } else {
                // 未达条件：显示为灰色提示，点了没反应，避免误扣银两
                $need = array();
                if (isset($tp['min_lv']) && (int)$tp['min_lv'] > $lv) $need[] = '需' . (int)$tp['min_lv'] . '级';
                if (isset($tp['req_quest']) && (int)$tp['req_quest'] > 0 && !self::questDone($pid, (int)$tp['req_quest'])) $need[] = '需完成任务「' . self::questName((int)$tp['req_quest']) . '」';
                if (isset($tp['req_camp']) && trim((string)$tp['req_camp']) !== '' && self::playerCamp($pid) !== trim((string)$tp['req_camp'])) $need[] = '需加入' . trim((string)$tp['req_camp']);
                $note = $need ? implode('，', $need) : $why;
                echo '<font color=gray>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '（未开放：' . htmlspecialchars($note, ENT_QUOTES, 'UTF-8') . '）</font><br>';
            }
        }
    }

    /**
     * @return true|string 成功返回 true，失败返回提示文案
     */
    public static function doTeleport($pid, $legacy, $tid)
    {
        $row = self::teleport((int)$tid);
        if (!$row) return '没有这个目的地！';
        $pos = self::pos($pid);
        $def = self::defByLegacy($legacy, $pos[0], $pos[1]);
        if (!$def || (int)$def['id'] !== (int)$row['npc_id']) return '这里无法使用这个传送。';
        $why = '';
        if (!self::teleportGate($pid, $row, $why)) return $why;
        $toX = (int)$row['dtx'];
        $toY = (int)$row['dty'];
        // 平时进天宫（接引仙子「天宫」等）按表内坐标走，已入营也不改落到指挥营地。
        // 目的地格子必须真实存在，否则会把玩家丢到空白坐标
        if (!self::cellExists($toX, $toY)) return '这个目的地还没有地图，暂时不能传送。';
        $cost = isset($row['cost_silver']) ? (string)$row['cost_silver'] : '0';
        if (!function_exists('iv_silver')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        if ($cost !== '0' && $cost !== '') {
            if (bccomp((string)iv_silver($pid), $cost) < 0) return '你的银两不足！';
            if (iv_silver_add($pid, '-' . $cost) === false) return '扣银两失败！';
        }
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => $toX, 'y' => $toY));
        return true;
    }

    /** 南城客栈店小二介绍页：参考服有「1000两购买“村长的信”」直购项。 */
    public static function renderXiaoerBuy($legacy)
    {
        if ((int)$legacy !== 30323) return;
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        echo iv_link('1000两购买“村长的信”', 7, (int)$legacy, '&&npcplain=1&nact=buyletter') . '<br>';
        echo '<font color=black>店小二：客官！吃点什么？要不要间上好的客房？</font><br>';
        echo '=====================<br>';
    }

    /**
     * @return string 提示文案；不是店小二则返回空串
     */
    public static function buyCunzhangLetter($pid, $legacy)
    {
        if ((int)$legacy !== 30323) return '';
        if (!function_exists('iv_silver')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        require_once __DIR__ . '/ItemDb.php';
        $cost = '1000';
        if (bccomp((string)iv_silver($pid), $cost) < 0) return '你的银两不足！';
        if (iv_silver_add($pid, '-' . $cost) === false) return '扣银两失败！';
        if (ItemDb::give($pid, 9403, 1, 'shop', 'xiaoer:letter') === false) {
            iv_silver_add($pid, $cost);
            return '购买失败！';
        }
        $d = ItemDb::def(9403);
        $name = $d ? $d['name'] : '村长的信';
        return '得到' . $name . 'x1';
    }
}
