<?php
/**
 * 0442：80 级后第一次点李白，谈话并当场完成「在天宫接引殿选择阵营加入」引导。
 * 奖励仅经验 +88888888，走 QuestDb::giveExp / PlayerDb::addExp。不发放【仙魔大战邀请函】。
 * PHP 5.6。
 */
class LibaiCampGuide
{
    const DEFAULT_QID = 1680;
    const NPC_ID = 1006;
    const LEGACY_ID = 20;
    const MIN_LEVEL = 80;
    const REWARD_EXP = 88888888;
    const TITLE = '【在天宫接引殿选择阵营加入】';
    const NAME = '在天宫接引殿选择阵营加入';

    /** 官方对白（玩家名用 {name}，与截图「达哥我在这:」同一位置）。 */
    const TALK = '李白:你听说又要爆发仙魔大战了吗？天宫接引殿都来了仙魔两界的使者呢！{name}:仙魔大战？打架可是我最喜欢的了！李白:哈哈~仙魔大战可是很危险了！既然你这么想打架那就去选择一个阵营，战斗吧！(在天宫接引殿选择阵营加入，【仙魔大战邀请函】可以从新手礼包和天宫奖励兑换获得！加入阵营后 请放弃此引导任务)';

    private static $qid = 0;

    public static function qid()
    {
        if (self::$qid > 0) {
            return self::$qid;
        }
        return self::DEFAULT_QID;
    }

    public static function descr()
    {
        return self::TITLE . '<br/>' . self::TALK;
    }

    /** 等级够且尚未完成时，第一次点击就要出对白并完成。 */
    public static function shouldTrigger($level, $state)
    {
        $state = (string)$state;
        return (int)$level >= self::MIN_LEVEL && $state !== 'done';
    }

    public static function isLibai($nid, $legacy = 0)
    {
        $nid = (int)$nid;
        $legacy = (int)$legacy;
        if ($nid === self::NPC_ID || $legacy === self::NPC_ID || $legacy === self::LEGACY_ID) {
            return true;
        }
        if (class_exists('KaitianmenQuest', false) || (is_file(__DIR__ . '/KaitianmenQuest.php') && require_once __DIR__ . '/KaitianmenQuest.php')) {
            if (KaitianmenQuest::isLibaiNpc($nid) || KaitianmenQuest::isLibaiNpc($legacy)) {
                return true;
            }
            $cfg = KaitianmenQuest::id('legacy_libai');
            if ($cfg > 0 && ($legacy === $cfg || $nid === $cfg)) {
                return true;
            }
        }
        return false;
    }

    public static function patchKey()
    {
        return 'lb0442_' . md5(self::NAME . "\0" . self::descr() . "\0" . (string)self::REWARD_EXP . "\0" . (string)self::NPC_ID);
    }

    public static function ensure()
    {
        static $done = false;
        if ($done) {
            return;
        }
        if (!class_exists('PatchFlag', false)) {
            $pf = __DIR__ . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = self::patchKey();
        if (!class_exists('QuestDb', false)) {
            require_once __DIR__ . '/QuestDb.php';
        }
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        $c = ItemDb::conn();
        if (!$c) {
            self::$qid = self::DEFAULT_QID;
            // 无库时不要把 $done 钉死在错误 qid 上；但 CLI 无 mysqli 时 conn 会失败，此处保持原行为。
            $done = true;
            return;
        }
        $name = self::NAME;
        $escName = $c->real_escape_string($name);
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($c, $flag))) {
            $st = $c->query("SELECT id FROM quest_def WHERE name='{$escName}' ORDER BY id LIMIT 1");
            $found = 0;
            if ($st) {
                $row = $st->fetch_assoc();
                $st->free();
                if ($row) $found = (int)$row['id'];
            }
            self::$qid = $found > 0 ? $found : self::DEFAULT_QID;
            $done = true;
            return;
        }
        $found = 0;
        $st = $c->query("SELECT id, name, descr FROM quest_def WHERE name='{$escName}' OR descr LIKE '%又要爆发仙魔大战了吗%' OR descr LIKE '%请放弃此引导任务%' ORDER BY id LIMIT 1");
        if ($st) {
            $row = $st->fetch_assoc();
            $st->free();
            if ($row) {
                $found = (int)$row['id'];
            }
        }
        $qid = $found > 0 ? $found : self::pickId($c);
        self::$qid = $qid;

        $descr = self::descr();
        $escDescr = $c->real_escape_string($descr);
        $exp = self::REWARD_EXP;
        $npc = self::NPC_ID;
        $sql = "INSERT INTO quest_def (id,kind,tag,area,name,min_level,giver_npc,turnin_npc,descr,goal_type,goal_ref,goal_qty,accept_exp,accept_silver,accept_items,done_text,done_level,reward_exp,reward_silver,reward_items,talk_text,talk_items,in_menu,menu_loc,menu_goto,next_id) VALUES "
            . "({$qid},'引导','新','','{$escName}',80,{$npc},{$npc},'{$escDescr}','talk','{$npc}',1,0,0,'','{$escDescr}',0,{$exp},0,'','','',0,'','',NULL) "
            . "ON DUPLICATE KEY UPDATE kind='引导', tag='新', area='', name='{$escName}', min_level=80, giver_npc={$npc}, turnin_npc={$npc}, descr='{$escDescr}', goal_type='talk', goal_ref='{$npc}', goal_qty=1, accept_exp=0, accept_items='', done_text='{$escDescr}', done_level=0, reward_exp={$exp}, reward_silver=0, reward_items='', reward_item=NULL, reward_item_qty=0, talk_text='', talk_items='', in_menu=0, next_id=NULL";
        $c->query($sql);
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
    }

    private static function pickId($c)
    {
        $prefer = self::DEFAULT_QID;
        $st = $c->query("SELECT id, name, descr FROM quest_def WHERE id={$prefer} LIMIT 1");
        if ($st) {
            $row = $st->fetch_assoc();
            $st->free();
            if (!$row) {
                return $prefer;
            }
            if ($row['name'] === self::NAME || strpos((string)$row['descr'], '又要爆发仙魔大战了吗') !== false) {
                return $prefer;
            }
        } else {
            return $prefer;
        }
        $st = $c->query("SELECT id FROM quest_def WHERE id>=1680 AND id<=1699");
        $used = array();
        if ($st) {
            while ($r = $st->fetch_assoc()) {
                $used[(int)$r['id']] = 1;
            }
            $st->free();
        }
        for ($i = 1680; $i <= 1699; $i++) {
            if (!isset($used[$i])) {
                return $i;
            }
        }
        $st = $c->query("SELECT MAX(id) AS m FROM quest_def");
        $m = 2401;
        if ($st) {
            $r = $st->fetch_assoc();
            $st->free();
            if ($r && (int)$r['m'] >= 2401) {
                $m = (int)$r['m'] + 1;
            }
        }
        return $m;
    }

    public static function state($pid)
    {
        self::ensure();
        $s = QuestDb::state((int)$pid, self::qid());
        return $s && isset($s['state']) ? $s['state'] : '';
    }

    public static function returnLinkLabel()
    {
        return '返回李白(国家传送).';
    }

    /**
     * 完成页纯文本拼装（不含 HTML 链接），供页面和测试使用。
     * $rewardLines 来自 QuestDb::complete / giveExp，例如 经验+88888888、升级了，你目前为87级！
     */
    public static function completePlain($playerName, $rewardLines)
    {
        $talk = str_replace('{name}', (string)$playerName, self::TALK);
        $lines = array(self::TITLE, $talk);
        if (is_array($rewardLines)) {
            foreach ($rewardLines as $ln) {
                $ln = trim((string)$ln);
                if ($ln !== '') {
                    $lines[] = $ln;
                }
            }
        }
        $lines[] = self::returnLinkLabel();
        $lines[] = '返回游戏';
        return $lines;
    }

    public static function render($wjid, $npcc, $nid, $lv, $playerName)
    {
        if (!self::isLibai($nid, $npcc)) {
            return false;
        }
        if (!empty($_GET['ktm']) || !empty($_GET['npcplain'])) {
            return false;
        }
        self::ensure();
        $st = self::state($wjid);
        if (!self::shouldTrigger($lv, $st)) {
            return false;
        }
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        if (!function_exists('iv_h')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        $rewards = self::completeNow($wjid, $lv);
        $name = (string)$playerName;
        $body = str_replace('&lt;br/&gt;', '<br/>', iv_h(str_replace('{name}', $name, self::descr())));
        echo $body . "<br/>";
        if (is_array($rewards)) {
            foreach ($rewards as $ln) {
                $ln = trim((string)$ln);
                if ($ln === '') {
                    continue;
                }
                echo iv_h($ln) . "<br/>";
            }
        }
        echo iv_link(self::returnLinkLabel(), 7, (int)$npcc, '&&npcplain=1') . "<br/>";
        echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
        return true;
    }

    public static function completeNow($pid, $level)
    {
        self::ensure();
        if (!class_exists('QuestDb', false)) {
            require_once __DIR__ . '/QuestDb.php';
        }
        $qid = self::qid();
        $pid = (int)$pid;
        $level = (int)$level;
        $st = QuestDb::state($pid, $qid);
        if ($st && isset($st['state']) && $st['state'] === 'done') {
            return array();
        }
        if (!$st || $st['state'] !== 'active') {
            $ok = QuestDb::accept($pid, $qid, $level);
            if ($ok === false) {
                self::forceAccept($pid, $qid);
            }
        }
        QuestDb::onTalk($pid, self::NPC_ID);
        $out = QuestDb::complete($pid, $qid);
        if ($out === false) {
            $st = QuestDb::state($pid, $qid);
            if ($st && isset($st['state']) && $st['state'] === 'done') {
                return array();
            }
            self::forceAccept($pid, $qid);
            QuestDb::onTalk($pid, self::NPC_ID);
            $out = QuestDb::complete($pid, $qid);
        }
        return is_array($out) ? $out : array();
    }

    private static function forceAccept($pid, $qid)
    {
        $pid = (int)$pid;
        $qid = (int)$qid;
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        $c = ItemDb::conn();
        if (!$c) {
            return;
        }
        $c->query("INSERT INTO player_quest (player_id,quest_id,state,progress,done_at) VALUES ({$pid},{$qid},'active',0,NULL) ON DUPLICATE KEY UPDATE state='active', progress=0, accepted_at=NOW(), done_at=NULL");
    }
}
