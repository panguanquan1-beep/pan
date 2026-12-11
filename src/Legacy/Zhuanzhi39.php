<?php
require_once __DIR__ . '/wan.php';

/**
 * 39级转职【转职—东海危机】—— 按参考服(西游踏凌霄) 2026-11-11 方寸山实录复刻。PHP 5.6 兼容。
 *
 * 流程（阶段存 player_kv.zz39，0=未开始，99=已完成）：
 *  师傅(云阳真人) → 天监台袁天罡 → 慎言堂龟八斗 → 莽林(4,1)异类龙族 → 传令官 → 打败传令官 → 传令官(饶命/交代)
 *  → 龟八斗(给4个〖妖气石〗) → 莽林1.3/3.3/4.0/4.3 四处污水源各取1个妖气的结晶 → 龟八斗(收4个结晶)
 *  → 莽林深处(3,1)双头海龙 → 击败双头海龙（虚弱）→ 双头海龙 → 龟八斗(回师门) → 师傅：转职=1，称谓按门派门槛。
 * 门派配置（师傅、称谓、属性加成、对白）在表 zhuanzhi_def；enabled=0 的门派不会触发。
 * 所有对白为参考服原文，{name}=玩家名。
 */
class_exists('QuestDb');
require_once __DIR__ . '/ItemDb.php';
class_exists('PlayerDb');

class Zhuanzhi39
{
    const QID = 1110;
    // NPC legacy id（npc_def.legacy_id）
    const N_YUAN = 30089, N_GUI = 30232, N_YILEI = 30340, N_CHUANLING = 30341, N_WUSHUI = 30342, N_HAILONG = 30343;
    const M_CHUANLING = 90030, M_HAILONG = 90031;   // 怪物编号（打败/击败 入口的 legacy_id）
    const I_STONE = 9800, I_CRYSTAL = 9801, I_APPLE = 9803, I_RED_APPLE = 9804;

    /** 地点 */
    public static $LOC = array(
        'tianjian' => array(1, 23),    // 天监台
        'shenyan'  => array(324, 2),   // 慎言堂（龟八斗）
        'ml41'     => array(3, 15),    // 海底莽林(4，1)
        'ml13'     => array(3, 4),     // 海底莽林(1，3)
        'deep31'   => array(6, 14),    // 海底莽林深处(3，1)
    );
    /** 四处被污染的水源（位掩码 1/2/4/8） */
    public static $SOURCES = array('3,4' => 1, '3,6' => 2, '3,7' => 4, '320,32' => 8);

    /* ---------- 状态 ---------- */
    public static function stage($pid) { return (int)PlayerDb::get($pid, 'zz39', '0'); }
    public static function setStage($pid, $s) { PlayerDb::set($pid, 'zz39', (string)(int)$s); }
    public static function zhuanzhi($pid) { return (int)PlayerDb::get($pid, 'zhuanzhi', '0'); }

    private static function one($sql, $t = '', $p = array())
    {
        $st = ItemDb::conn()->prepare($sql); if (!$st) return null;
        if ($t !== '') { $r = array($t); foreach ($p as $k => $v) $r[] = &$p[$k]; call_user_func_array(array($st, 'bind_param'), $r); }
        $st->execute(); $res = $st->get_result(); $row = $res ? $res->fetch_assoc() : null; $st->close(); return $row;
    }
    private static function exec($sql, $t, $p)
    {
        $st = ItemDb::conn()->prepare($sql); if (!$st) return false;
        $r = array($t); foreach ($p as $k => $v) $r[] = &$p[$k]; call_user_func_array(array($st, 'bind_param'), $r);
        $ok = $st->execute(); $st->close(); return $ok;
    }

    /** 门派配置（只取 enabled=1） */
    public static function def($mp)
    {
        self::ensureExtra();
        return self::one("SELECT * FROM zhuanzhi_def WHERE mp=? AND zz=1 AND enabled=1", 'i', array((int)$mp));
    }

    /**
     * 月宫、普陀山补进转职表。gx 不导入 SQL，所以在读配置时写入。
     * 39 和 79 都挂在门派里已有的师傅身上：嫦娥、观音菩萨。
     */
    public static function ensureExtra()
    {
        if (!class_exists('PatchFlag', false)) class_exists('PatchFlag');
        if (!class_exists('PatchFlag', false) || PatchFlag::known('zzmp35a')) {
            self::bindSectMasters();
            return;
        }
        $db = ItemDb::conn();
        if (!$db || PatchFlag::has($db, 'zzmp35a')) {
            self::bindSectMasters();
            return;
        }
        $rows = array(
            array(3, 1, 39, 1231, 301, 16, '去长思馆', '嫦娥', '玉女', 936, 381, 97, 270,
                '【到长安城天监台与袁天罡说话】嫦娥：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！嫦娥:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
                '嫦娥：你的表现袁天师已经告诉我了！现在擢升你为月宫玉女！{name}：谢谢师傅'),
            array(5, 1, 39, 1253, 13, 3, '去潮音洞', '观音菩萨', '行者', 936, 381, 97, 270,
                '【到长安城天监台与袁天罡说话】观音菩萨：{name}近来可有偷懒？{name}：弟子不敢，习武锻炼徒儿时刻也不曾松懈！观音菩萨:你现如今也修行这么久了，也该是看看你修行成果的时候了！我已经请了袁天罡先生来考验，你去找他吧！{name}：徒儿领命！',
                '观音菩萨：你的表现袁天师已经告诉我了！现在擢升你为普陀山行者！{name}：谢谢师傅'),
            array(3, 2, 79, 1231, 301, 16, '去长思馆', '嫦娥', '仙女', 0, 1619, 321, 1335,
                '【去东营房与程咬金说话】嫦娥:你如果想提升自己的话，就去找长安的程咬金吧！',
                "嫦娥:我已经收到了咬金给我的信，我现在正式宣布西王母对你的任命:册封{name}为月宫仙女！\n等级解封至99级！\n基础属性提升！\n可以阵营区域兑换新的师门技能书！"),
            array(5, 2, 79, 1253, 13, 3, '去潮音洞', '观音菩萨', '尊者', 0, 1619, 321, 1335,
                '【去东营房与程咬金说话】观音菩萨:你如果想提升自己的话，就去找长安的程咬金吧！',
                "观音菩萨:我已经收到了咬金给我的信，我现在正式宣布菩萨对你的任命:册封{name}为普陀山尊者！\n等级解封至99级！\n基础属性提升！\n可以阵营区域兑换新的师门技能书！"),
        );
        $sel = $db->prepare('SELECT mp FROM zhuanzhi_def WHERE mp=? AND zz=?');
        $ins = $db->prepare('INSERT INTO zhuanzhi_def (mp,zz,min_level,master_npc,master_dtx,master_dty,go_label,master_name,chengwei,bonus_hp,bonus_atk,bonus_def,bonus_matk,start_text,done_text,enabled) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)');
        $upd = $db->prepare('UPDATE zhuanzhi_def SET min_level=?,master_npc=?,master_dtx=?,master_dty=?,go_label=?,master_name=?,chengwei=?,bonus_hp=?,bonus_atk=?,bonus_def=?,bonus_matk=?,start_text=?,done_text=?,enabled=1 WHERE mp=? AND zz=?');
        if (!$sel || !$ins || !$upd) return;
        foreach ($rows as $r) {
            $mp = (int)$r[0];
            $zz = (int)$r[1];
            $sel->bind_param('ii', $mp, $zz);
            $sel->execute();
            $have = $sel->get_result()->fetch_row();
            if ($have) {
                $upd->bind_param('iiiisssiiiissii', $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], $r[8], $r[9], $r[10], $r[11], $r[12], $r[13], $r[14], $mp, $zz);
                if (!$upd->execute()) { $sel->close(); $ins->close(); $upd->close(); return; }
            } else {
                $ins->bind_param('iiiiiisssiiiiss', $r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], $r[8], $r[9], $r[10], $r[11], $r[12], $r[13], $r[14]);
                if (!$ins->execute()) { $sel->close(); $ins->close(); $upd->close(); return; }
            }
        }
        $sel->close();
        $ins->close();
        $upd->close();
        PatchFlag::set($db, 'zzmp35a');
        self::bindSectMasters();
    }

    private static function bindSectMasters()
    {
        class_exists('SectMasterFix');
        if (class_exists('SectMasterFix', false)) SectMasterFix::ensure();
    }
    public static function allDefs()
    {
        self::ensureExtra();
        $o = array(); $res = ItemDb::conn()->query("SELECT * FROM zhuanzhi_def WHERE zz=1 ORDER BY FIELD(mp,1,2,4,3,5)");
        while ($res && ($r = $res->fetch_assoc())) $o[] = $r;
        return $o;
    }

    private static function info($pid)
    {
        require_once hxxy_play() . '/Item/player_view.php';
        return pv_info($pid);
    }
    private static function name($pid) { $i = self::info($pid); return $i['玩家名字']; }
    private static function h($s, $pid) { return htmlspecialchars(str_replace('{name}', self::name($pid), $s), ENT_QUOTES, 'UTF-8'); }

    /** 可以在师傅处开始：等级、门派、未转职 */
    public static function canStart($pid, &$def = null)
    {
        $i = self::info($pid);
        $def = self::def($i['门派']);
        if (!$def) return false;
        return self::stage($pid) === 0 && self::zhuanzhi($pid) < 1 && (int)$i['等级'] >= (int)$def['min_level'];
    }

    /* ---------- 地图：任务提示标记（1=叹号未接/待交 2=问号进行中，0=无）---------- */
    public static function markType($pid, $legacy, $npcDefId)
    {
        $legacy = (int)$legacy; $s = self::stage($pid);
        if ($s >= 99) return 0;
        $i = self::info($pid); $d = self::def($i['门派']);
        if ($d && (int)$npcDefId === (int)$d['master_npc']) {
            if ($s === 0) return self::canStart($pid) ? 1 : 0; // 未接：叹号
            return $s === 20 ? 1 : 0; // 完成待交：叹号
        }
        if ($s === 0) return 0;
        switch ($legacy) {
            case self::N_YUAN: return $s === 1 ? 2 : 0; // 进行中：问号
            case self::N_GUI:
                if (in_array($s, array(11, 14, 19), true)) return 1;   // 回来报告：叹号
                return in_array($s, array(2, 3, 12, 15), true) ? 2 : 0;
            case self::N_YILEI: return $s === 4 ? 2 : 0;
            case self::N_CHUANLING:
                if ($s === 7) return 1; // 待交：叹号
                return in_array($s, array(5, 6, 8, 9), true) ? 2 : 0;
            case self::N_WUSHUI: return $s === 13 ? 2 : 0;
            case self::N_HAILONG:
                if ($s === 18) return 1; // 待交：叹号
                return ($s === 16 || $s === 17) ? 2 : 0;
        }
        return 0;
    }

    /* ---------- 地图：按阶段显示/隐藏任务 NPC ---------- */
    public static function hidden($pid, $legacy, $dtx, $dty)
    {
        $legacy = (int)$legacy;
        if (!in_array($legacy, array(self::N_YILEI, self::N_CHUANLING, self::N_WUSHUI, self::N_HAILONG, self::M_CHUANLING, self::M_HAILONG), true)) return false;
        $s = self::stage($pid);
        switch ($legacy) {
            case self::N_YILEI: return $s !== 4;
            case self::N_CHUANLING: return !($s >= 5 && $s <= 10);
            case self::M_CHUANLING: return $s !== 6;
            case self::N_WUSHUI:
                $k = (int)$dtx . ',' . (int)$dty; if ($s !== 13 || !isset(self::$SOURCES[$k])) return true;
                return ((int)PlayerDb::get($pid, 'zz39_src', '0') & self::$SOURCES[$k]) !== 0;
            case self::N_HAILONG: return !($s >= 16 && $s <= 18);
            case self::M_HAILONG: return $s !== 17;
        }
        return false;
    }

    /* ---------- 击杀 ---------- */
    public static function onKill($pid, $monsterId)
    {
        return \Hxxy\Module\Job\ZhuanzhiStore::kai()->ji39((int)$pid, (int)$monsterId)->hang;
    }

    /* ---------- 页面小工具 ---------- */
    private static function L($text, $page, $arg = 0, $ak = '') { return iv_link($text, $page, $arg, '', $ak); }
    private static $cur = 0;
private static function back($full) { return iv_link('返回' . iv_h($full), 7, self::$cur, '&&npcplain=1'); } // 返回NPC：显示NPC本身页面，不再进任务对话
    private static function sep() { return "-----------------------------<br/>-----------------------------<br/>"; }
    private static function game() { return self::L('返回游戏', 2, 0, '0') . "<br/>"; }
    private static function scene() { return self::L('返回场景', 2, 0) . "<br/>"; }
    private static function cont($legacy) { return self::L('继续', 7, $legacy) . "<br/>"; }
    private static function go() { return self::L('继续', 313, 'zz39') . "<br/>"; }
    private static function quick($fee) { return self::L('快速进行任务(' . (int)$fee . '两)', 313, 'zz39') . "<br/>"; }
    private static function exp($pid, $n) { return implode('<br/>', array_map('iv_h', QuestDb::giveExp($pid, $n))) . "<br/>"; }
    private static function silver($pid, $n) { PlayerDb::addSilver($pid, $n); return '银两+' . (int)$n . "<br/>"; }
    private static function give($pid, $item, $n) { \Hxxy\Player\BagService::kai()->legacyGive($pid, $item, $n, 'quest', 'zz39'); return '得到' . iv_h(QuestDb::itemName($item)) . 'x' . (int)$n . "<br/>"; }
    private static function lose($pid, $item, $n) { ItemDb::consume($pid, $item, $n, 'quest', 'zz39'); return '失去' . iv_h(QuestDb::itemName($item)) . 'x' . (int)$n . "<br/>"; }
    private static function jiang($jie)
    {
        $s = '';
        foreach ($jie->hang as $line) $s .= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '<br/>';
        return $s;
    }
    private static function bu($pid, $yuan, $xin, $jing = 0, $yin = 0, $gei = array(), $kou = array())
    {
        return \Hxxy\Module\Job\ZhuanzhiStore::kai()->tuiJin((int)$pid, 'zz39', (int)$yuan, (int)$xin, (int)$jing, (int)$yin, $gei, $kou);
    }
    private static function npcFull($legacy, $npcDefId) { return QuestDb::rows2name($npcDefId); }

    private static function questOn($pid)
    {
        self::exec("INSERT INTO player_quest (player_id,quest_id,state,progress,done_at) VALUES (?,?,'active',0,NULL) ON DUPLICATE KEY UPDATE state='active',done_at=NULL", 'ii', array((int)$pid, self::QID));
    }

    /**
     * NPC 点击：返回要输出的 HTML；不归本流程管时返回 null（走原 NPC 页面）。
     * $legacy=npc_def.legacy_id，$npcDefId=npc_def.id（解析好的）
     */
    public static function handleNpc($pid, $legacy, $npcDefId)
    {
        $legacy = (int)$legacy; self::$cur = $legacy; $s = self::stage($pid);
        $i = self::info($pid); $mpDef = self::def($i['门派']);
        $full = QuestDb::rows2name($npcDefId);
        $foot = self::sep() . self::back($full) . "<br/>" . self::game();

        // 师傅：开始 / 完成
        if ($mpDef && (int)$npcDefId === (int)$mpDef['master_npc']) {
            if ($s === 0 && self::canStart($pid)) {
                self::setStage($pid, 1); self::questOn($pid);
                return self::h($mpDef['start_text'], $pid) . "<br/>"
                    . '(PS:可以在' . iv_h(isset($mpDef['master_name']) && $mpDef['master_name'] !== '' ? $mpDef['master_name'] : QuestDb::npcName($npcDefId)) . '处使用〖金豆〗快捷完成39级转职！)' . "<br/>"
                    . self::quick(100) . $foot;
            }
            if ($s === 20) return self::finish($pid, $mpDef, $full);
            return null;
        }
        switch ($legacy) {
        case self::N_YUAN:
            if ($s !== 1) return null;
            $jie = self::bu($pid, 1, 2, 800);
            if (!$jie->ok) return self::jiang($jie) . self::game();
            return self::h('袁天罡：你就是{name}？你师傅既然然我来考验你，哪我不会客气的！{name}:麻烦袁天师了，不知如何试验？袁天罡：我测出东海有异样可是考验你的好机会，你去龙宫找龟八斗便知！', $pid) . "<br/>"
                . "（PS：可以在师门师傅处使用金豆快捷完成39级转职任务！<br/>（龙宫：紫云公主，将军府：秦安，方寸山：云阳真人，月宫：嫦娥，普陀山：观音菩萨）<br/>）<br/>"
                . self::jiang($jie) . self::quick(500) . $foot;
        case self::N_GUI:
            if ($s === 2) { $jie = self::bu($pid, 2, 3, 1200, 800); if (!$jie->ok) return self::jiang($jie) . self::game();
                return self::h('军师龟八斗：来者何人?{name}：小子是袁天师让我来接受考验的，打扰军师休息还望见谅！龟八斗：额，原来是袁天师让你来的!', $pid) . "<br/>"
                    . self::jiang($jie) . self::cont($legacy); }
            if ($s === 3) { $jie = self::bu($pid, 3, 4, 1300); if (!$jie->ok) return self::jiang($jie) . self::game();
                return "【在莽林（4.1）调查】<br/>军师龟八斗：最近东海莽林出现了很多异样，哪里的水族说是龙族作怪，我东海龙族哪儿会伤害我水族呢？你去调查下<br/>"
                    . self::jiang($jie) . self::quick(500) . $foot; }
            if ($s === 11) { $jie = self::bu($pid, 11, 12, 1500, 0, array(array(self::I_STONE, 4, '〖妖气石〗'))); if (!$jie->ok) return self::jiang($jie) . self::game();
                return self::h('军师龟八斗：你可回来了，进展怎样？我正找你呢！{name}：军师，在下已经查明，莽林的异物是一个叫做【双头海龙】的怪物！', $pid) . "<br/>"
                    . self::jiang($jie) . self::cont($legacy); }
            if ($s === 12) { self::setStage($pid, 13); PlayerDb::set($pid, 'zz39_src', '0');
                return "【使用〖妖气石〗到被污染的水源收集妖气结晶x4给东海龙宫慎言堂军师龟八斗】<br/>"
                    . self::h('军师龟八斗：是他？{name}：军师可曾认识？军师龟八斗：这可是我龙族的一段不堪回首的记忆啊！这个待会再说，莽林的四处水源已经被妖气的结晶污染你去你先去取回4个妖气的结晶来', $pid) . "<br/>"
                    . "（被污染的水源:莽林1.3/3.3/4.0/4.3）<br/>（取出妖气的结晶需要〖妖气石〗，可以在蟠桃仙子处兑换或者像其他玩家购买，可以在长安城拍卖行进行购买）<br/>"
                    . self::go(); }
            if ($s === 14) {
                if (ItemDb::qty($pid, self::I_CRYSTAL) < 4) return null;
                $jie = self::bu($pid, 14, 15, 0, 0, array(), array(array(self::I_CRYSTAL, 4, '妖气的结晶')));
                if (!$jie->ok) return self::jiang($jie) . self::game();
                return self::h('军师龟八斗：天下龙族本为一源！哪双头海龙只因当年大禹治水时兴风作浪，犯下天条早该被永远封印在莽林深处，无奈天下风云变幻，哪斯怕是也想乘机解除封印！{name}：军师这可如何是好？', $pid) . "<br/>"
                    . self::jiang($jie) . self::cont($legacy); }
            if ($s === 15) { $jie = self::bu($pid, 15, 16, 0, 0, array(array(self::I_APPLE, 3, QuestDb::itemName(self::I_APPLE)))); if (!$jie->ok) return self::jiang($jie) . self::game();
                $t = self::h('【莽林深处3.1与双头海龙对话】军师龟八斗：刚才我让你去取走妖气的结晶，便是中断了它力量的来源，现在定然虚弱，你去会会他吧！{name}：遵命！', $pid) . "<br/>";
                return $t . self::jiang($jie) . $t . self::go(); }
            if ($s === 19) { $jie = self::bu($pid, 19, 20, 0, 0, array(array(self::I_RED_APPLE, 1, QuestDb::itemName(self::I_RED_APPLE)))); if (!$jie->ok) return self::jiang($jie) . self::game();
                $o = "【回师门找师傅说话】军师龟八斗：好样的，你的本事的确不凡，日后必然飞升天道！袁天师让我告诉你，你回到师门找你师傅去吧！<br/>"
                    . "（龙宫：公主绣房&nbsp;-紫云公主<br/>将军府：将军府-&nbsp;秦安<br/>方寸山：讲经堂-云阳真人<br/>月宫：长思馆-嫦娥<br/>普陀山：潮音洞-观音菩萨）<br/>"
                    . self::jiang($jie);
                foreach (self::allDefs() as $d) if ($d['go_label'] !== '') $o .= self::L(iv_h($d['go_label']), 313, 'zz39_m' . (int)$d['mp']) . "<br/>";
                return $o; }
            return null;
        case self::N_YILEI:
            if ($s !== 4) return null;
            $jie = self::bu($pid, 4, 5, 0, 500);
            if (!$jie->ok) return self::jiang($jie) . self::game();
            return "你远远的望见一个奇异的身影在莽林里翻腾而去<br/>" . self::jiang($jie) . self::game() . self::scene();
        case self::N_CHUANLING:
            if ($s === 5) { self::setStage($pid, 6);
                return self::h('【在海底莾林(4，1)打败传令官】传令官：你看什么看，小心把你眼睛挖出来！{name}：什么？找打！', $pid) . "<br/>（组队更好打！）<br/>" . self::game() . self::scene(); }
            if ($s === 6) return self::h('【在海底莾林(4，1)打败传令官】传令官：你看什么看，小心把你眼睛挖出来！{name}：什么？找打！', $pid) . "<br/>（组队更好打！）<br/>" . self::game() . self::scene();
            if ($s === 7) { self::setStage($pid, 8); return "传令官：饶命啊大侠！<br/>" . self::game() . self::scene(); }
            if ($s === 8) { $jie = self::bu($pid, 8, 9, 800); if (!$jie->ok) return self::jiang($jie) . self::game();
                return self::h('{name}:快说你是干嘛的，刚才那是谁？吧你知道的全说出来！传令官:真的要全部说出来吗？', $pid) . "<br/>" . self::jiang($jie) . self::cont($legacy); }
            if ($s === 9) { self::setStage($pid, 10);
                return self::h('【返回回龙宫慎言堂找龟八斗】传令官：其实我只是来打酱油的，顺便传下令而已，刚才那个是莽林的大王【双头海龙】，他一直很恨龙宫的龙族....（此处略去一万字）{name}："额，原来是这样,看来还是先去报告军师才是上策”（龟八斗在龙宫【慎言堂】）', $pid) . "<br/>" . self::go(); }
            return null;
        case self::N_WUSHUI:
            if (PlayerDb::get($pid, 'zz39_wsc', '0') === '1') { PlayerDb::set($pid, 'zz39_wsc', '0'); return self::sourceContinue($pid); }
            if ($s !== 13) return null;
            $pos = explode(',', pv_pos($pid) . ','); $k = (int)$pos[0] . ',' . (int)$pos[1];
            if (!isset(self::$SOURCES[$k])) return null;
            $mask = (int)PlayerDb::get($pid, 'zz39_src', '0');
            if ($mask & self::$SOURCES[$k]) return null;
            if (ItemDb::qty($pid, self::I_STONE) < 1) return "你身上没有〖妖气石〗！<br/>" . self::game() . self::scene();
            $jie = \Hxxy\Module\Job\ZhuanzhiStore::kai()->quShui((int)$pid, (int)self::$SOURCES[$k]);
            if (!$jie->ok) return self::jiang($jie) . self::game() . self::scene();
            return "你放入了〖妖气石〗～<br/>" . self::jiang($jie) . self::L('继续', 7, self::N_WUSHUI) . "<br/>";
        case self::N_HAILONG:
            if ($s === 16) { self::setStage($pid, 17);
                return self::h('【在海底深处（3，1）杀掉虚弱的双头海龙】{name}：这就是双头海龙？长得挺奇葩的！看我不了结了你！', $pid) . "<br/>(记得先带上足够的药品与双头海龙决一死战)<br/>" . self::game() . self::scene(); }
            if ($s === 17) return self::h('【在海底深处（3，1）杀掉虚弱的双头海龙】{name}：这就是双头海龙？长得挺奇葩的！看我不了结了你！', $pid) . "<br/>(记得先带上足够的药品与双头海龙决一死战)<br/>" . self::game() . self::scene();
            if ($s === 18) { $jie = self::bu($pid, 18, 19, 2800); if (!$jie->ok) return self::jiang($jie) . self::game();
                return self::h('{name}：你死了没？又踢上几脚，看来真的死了，我还是去找军师吧！', $pid) . "<br/>" . self::jiang($jie) . self::go(); }
            return null;
        }
        return null;
    }

    /** 污水源取完一处后的「继续」页（参考：快去下一个地方…；第4处：你触发了筋斗云～） */
    public static function sourceContinue($pid)
    {
        $s = self::stage($pid);
        if ($s === 14 && PlayerDb::get($pid, 'zz39_jdy', '0') === '1') { PlayerDb::set($pid, 'zz39_jdy', '0'); return "你触发了筋斗云～<br/>" . self::go(); }
        if ($s === 13) return "快去下一个地方继续收集吧！<br/>（海底莽林1.3/3.3/4.0/4.3）<br/>" . self::game();
        return null;
    }

    /**
     * 「快速进行任务」与对白里的「继续」传送：返回 array(dtx,dty,fee) 或 null。不接受客户端坐标。
     */
    public static function travel($pid, $arg)
    {
        $s = self::stage($pid);
        if (preg_match('/^zz39_m([0-9])$/', (string)$arg, $m)) {
            if ($s !== 20) return null;
            $d = self::one("SELECT * FROM zhuanzhi_def WHERE mp=? AND zz=1", 'i', array((int)$m[1]));
            return $d ? array((int)$d['master_dtx'], (int)$d['master_dty'], 0) : null;
        }
        // 场景顶栏「快速开始！」：免费传到本门 39 级转职师傅处
        if ($arg === 'zz39_qs') {
            if ($s !== 0 || self::zhuanzhi($pid) >= 1) return null;
            if (self::levelOf($pid) < 39) return null;
            $i = self::info($pid);
            $d = self::def(is_array($i) ? $i['门派'] : 0);
            return $d ? array((int)$d['master_dtx'], (int)$d['master_dty'], 0) : null;
        }
        if ($arg !== 'zz39') return null;
        $map = array(1 => array('tianjian', 100), 2 => array('shenyan', 500), 4 => array('ml41', 500),
                     10 => array('shenyan', 0), 13 => array('ml13', 0), 14 => array('shenyan', 0), 16 => array('deep31', 0), 19 => array('shenyan', 0));
        if (!isset($map[$s])) return null;
        if ($s === 13 && (int)PlayerDb::get($pid, 'zz39_src', '0') !== 0) return null;
        if ($s === 10) self::setStage($pid, 11);
        $l = self::$LOC[$map[$s][0]];
        return array($l[0], $l[1], $map[$s][1]);
    }

    /** 师傅处完成转职 */
    private static function finish($pid, $d, $full)
    {
        unset($d);
        $jie = \Hxxy\Module\Job\ZhuanzhiStore::kai()->wan39((int)$pid);
        ob_start();
        \Hxxy\Module\Job\JobPage::xian($jie);
        $hua = ob_get_clean();
        return $hua . self::back($full) . "<br/>" . self::game();
    }

    /** 地图上看到的等级。角色表还没写到 39 时，以场景用的 zt.ini 为准。 */
    private static function levelOf($pid)
    {
        $i = self::info($pid);
        $lv = is_array($i) ? (int)$i['等级'] : 0;
        if ($lv >= 39) return $lv;
        $path = 'ache/' . (int)$pid . '/zt.ini';
        if (!class_exists('DbIniStore') || !DbIniStore::isFile($path) || !class_exists('iniFile')) return $lv;
        try {
            $ini = new iniFile($path);
            return max($lv, (int)$ini->getItem('玩家信息', '等级'));
        } catch (Exception $e) {
            return $lv;
        }
    }

    /** 场景顶栏：满 39 级且尚未转职时提示回师门（参考服红字+感叹号+快速开始） */
    public static function renderBanner($pid, $a1, &$cmid, &$cdid, &$clj, &$npc, $level = null)
    {
        $s = self::stage($pid);
        $lv = $level === null ? self::levelOf($pid) : max((int)$level, self::levelOf($pid));
        if ($lv < 39 || self::zhuanzhi($pid) >= 1 || $s !== 0) return;
        class_exists('RefImg');
        $img = RefImg::tag('g1570_gth', '感叹号');
        echo '<font color="red">' . $img . '【重要】您已经达到39级可以回师门找师傅进行转职获得属性提升！（【十字街头张果老传送】龙宫：紫云公主，将军府：秦安，方寸山：云阳真人，月宫：嫦娥，普陀山：观音菩萨）</font>';
        $i = self::info($pid);
        $def = self::def(is_array($i) ? $i['门派'] : 0);
        if ($def && $lv >= (int)$def['min_level']) {
            $cmid++;
            $cdid[] = $cmid;
            $clj[] = 313;
            $npc[] = 'zz39_qs';
            echo "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'>快速开始！</a>";
        }
        echo "<br/>";
    }

    /** 我的任务 → 详情：当前阶段说明 */
    public static function detail($pid)
    {
        $s = self::stage($pid);
        $t = array(1 => '【在长安城天监台与袁天罡说话】', 2 => '你去龙宫找龟八斗便知！', 3 => '你去龙宫找龟八斗便知！', 4 => '【在莽林（4.1）调查】',
                   5 => '你远远的望见一个奇异的身影在莽林里翻腾而去', 6 => '【在海底莾林(4，1)打败传令官】（组队更好打！）', 7 => '【在海底莾林(4，1)打败传令官】（组队更好打！）',
                   8 => '【在海底莾林(4，1)打败传令官】', 9 => '【在海底莾林(4，1)打败传令官】', 10 => '【返回回龙宫慎言堂找龟八斗】', 11 => '【返回回龙宫慎言堂找龟八斗】',
                   12 => '【返回回龙宫慎言堂找龟八斗】', 13 => '【使用〖妖气石〗到被污染的水源收集妖气结晶x4给东海龙宫慎言堂军师龟八斗】（被污染的水源:莽林1.3/3.3/4.0/4.3）',
                   14 => '【使用〖妖气石〗到被污染的水源收集妖气结晶x4给东海龙宫慎言堂军师龟八斗】', 15 => '【莽林深处3.1与双头海龙对话】', 16 => '【莽林深处3.1与双头海龙对话】',
                   17 => '【在海底深处（3，1）杀掉虚弱的双头海龙】', 18 => '【在海底深处（3，1）杀掉虚弱的双头海龙】', 19 => '【回师门找师傅说话】', 20 => '【回师门找师傅说话】');
        $o = isset($t[$s]) ? $t[$s] . "<br/>" : '';
        if ($s === 6 || $s === 7) $o .= '传令官x1,已完成x' . ($s === 7 ? 1 : 0) . ';<br/>';
        if ($s === 13 || $s === 14) $o .= '妖气的结晶x4,已完成x' . min(4, ItemDb::qty($pid, self::I_CRYSTAL)) . ';<br/>';
        if ($s === 17 || $s === 18) $o .= '【双头海龙】(虚弱)x1,已完成x' . ($s === 18 ? 1 : 0) . ';<br/>';
        return $o;
    }
}
