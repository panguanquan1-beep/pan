<?php
/**
 * 79级二次转职【转职-一路向西】—— 按参考服(西游冰雪谷 23~24区) 2026-11-12 龙宫实录复刻。PHP 5.6 兼容。
 *
 * 流程（阶段存 player_kv.zz79，0=未开始，99=已完成）：
 *  1 师傅已派去程咬金
 *  2 击杀雪莲精x5+雪豹x5
 *  3 程咬金第一次交差对白
 *  4 杀梦魇x3
 *  5 跟程咬金继续说话（得红苹果x1）
 *  6 收集【冰晶】x2
 *  7 已交冰晶，返回师门
 *  99 完成
 * 前提：zhuanzhi>=1（已 39 转职）且等级>=79。
 * 中间段三门派完全一样，只有开头与回师门册封按 zhuanzhi_def（zz=2）换师傅/任命/称谓。
 */
require_once __DIR__ . '/QuestDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerDb.php';

class Zhuanzhi79
{
    const QID = 9111; // 避开主线糖葫芦 1111（069 曾误占此号）
    const N_CHENG = 30104;   // 程咬金 npc_def.legacy_id
    const N_JINDOU = 30162;  // 筋斗云~东营房（免费）
    const M_LEI = 90032, M_HUO = 90033, M_BING = 90034;
    const I_ICE = 9805, I_PACK = 9806, I_RED = 9804;
    const BIT_LEI = 1, BIT_HUO = 2, BIT_BING = 4, BIT_ALL = 7;

    /** 地点：东营房 / 月宫休息室 / 月宫卧云轩 / 冰晶塔黑暗角落（数据库地图 dtx=49,dty=15） */
    public static $LOC = array(
        'dongying' => array(1, 81),
        'ygxxs'    => array(301, 7),
        'ygwyx'    => array(301, 15),
        'bjt'      => array(49, 15),
    );

    public static function stage($pid) { return (int)PlayerDb::get($pid, 'zz79', '0'); }
    public static function setStage($pid, $s) { PlayerDb::set($pid, 'zz79', (string)(int)$s); }
    public static function zhuanzhi($pid) { return (int)PlayerDb::get($pid, 'zhuanzhi', '0'); }
    public static function kv($pid, $k, $d = '0') { return PlayerDb::get($pid, $k, $d); }
    public static function setKv($pid, $k, $v) { PlayerDb::set($pid, $k, (string)$v); }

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

    /** 门派配置（zz=2，只取 enabled=1） */
    public static function def($mp)
    {
        return self::one("SELECT * FROM zhuanzhi_def WHERE mp=? AND zz=2 AND enabled=1", 'i', array((int)$mp));
    }

    private static function info($pid)
    {
        require_once __DIR__ . '/../fqxy/wp/player_view.php';
        return pv_info($pid);
    }
    private static function name($pid) { $i = self::info($pid); return $i['玩家名字']; }
    private static function h($s, $pid) { $s = htmlspecialchars(str_replace('{name}', self::name($pid), $s), ENT_QUOTES, 'UTF-8'); return str_replace(array("\r\n", "\n"), '<br/>', $s); }

    public static function canStart($pid, &$def = null)
    {
        $i = self::info($pid);
        $def = self::def($i['门派']);
        if (!$def) return false;
        return self::stage($pid) === 0 && self::zhuanzhi($pid) >= 1 && (int)$i['等级'] >= (int)$def['min_level'];
    }

    /** 师傅 NPC 页是否显示【转职-门派称谓】（完成后消失） */
    public static function showMasterMenu($pid, $npcDefId)
    {
        $i = self::info($pid);
        $d = self::def($i['门派']);
        if (!$d || (int)$npcDefId !== (int)$d['master_npc']) return false;
        $s = self::stage($pid);
        if ($s >= 99) return false;
        if ($s > 0) return true;
        return self::canStart($pid);
    }

    /** 程咬金【转职-一路向西】仅在阶段 1–6 显示 */
    public static function showChengMenu($pid)
    {
        $s = self::stage($pid);
        return $s >= 1 && $s <= 6;
    }

    public static function menuLabel($pid)
    {
        $i = self::info($pid);
        $d = self::def($i['门派']);
        if (!$d) return '';
        require_once __DIR__ . '/MenpaiGate.php';
        $mpName = isset(MenpaiGate::$NAMES[(int)$i['门派']]) ? MenpaiGate::$NAMES[(int)$i['门派']] : '';
        return '【转职-' . $mpName . $d['chengwei'] . '】';
    }

    /* ---------- 任务标记：1=叹号（可接/待交）2=问号（进行中）---------- */
    public static function markType($pid, $legacy, $npcDefId)
    {
        $legacy = (int)$legacy; $s = self::stage($pid);
        if ($s >= 99) return 0;
        $i = self::info($pid); $d = self::def($i['门派']);
        if ($d && (int)$npcDefId === (int)$d['master_npc']) {
            if ($s === 0) return self::canStart($pid) ? 1 : 0;
            return $s === 7 ? 1 : 0;
        }
        if ($legacy === self::N_CHENG) {
            if ($s === 3 || $s === 5) return 1;
            if ($s === 6 && (int)self::kv($pid, 'zz79_ice_asked', '0') === 1 && ItemDb::qty($pid, self::I_ICE) >= 2) return 1;
            if ($s >= 1 && $s <= 6) return 2;
        }
        if ($s === 4 && in_array($legacy, array(self::M_LEI, self::M_HUO, self::M_BING), true)) {
            $bit = self::myBit($legacy);
            if ($bit && (((int)self::kv($pid, 'zz79_my', '0') & $bit) === 0)) return 2;
        }
        return 0;
    }

    private static function myBit($monsterId)
    {
        $m = (int)$monsterId;
        if ($m === self::M_LEI) return self::BIT_LEI;
        if ($m === self::M_HUO) return self::BIT_HUO;
        if ($m === self::M_BING) return self::BIT_BING;
        return 0;
    }

    /* ---------- 地图：按阶段隐藏梦魇 / 免费筋斗云 ---------- */
    public static function hidden($pid, $legacy, $dtx, $dty)
    {
        $legacy = (int)$legacy;
        $s = self::stage($pid);
        if (in_array($legacy, array(self::M_LEI, self::M_HUO, self::M_BING), true)) {
            if ($s !== 4) return true;
            $bit = self::myBit($legacy);
            return $bit ? (((int)self::kv($pid, 'zz79_my', '0') & $bit) !== 0) : true;
        }
        if ($legacy === self::N_JINDOU) {
            return !($s >= 4 && $s <= 6);
        }
        return false;
    }

    /* ---------- 击杀（名称+地图；胶着一战可计多只）---------- */
    public static function monName($monsterId)
    {
        $id = (int)$monsterId;
        require_once __DIR__ . '/NpcStore.php';
        $row = NpcStore::combat($id);
        if ($row && !empty($row['name'])) return $row['name'];
        $map = array(
            414 => '雪莲精', 415 => '【雪莲精】', 416 => '雪豹',
            90032 => '【梦魇(雷)】', 90033 => '【梦魇(火)】', 90034 => '【梦魇(冰)】',
        );
        return isset($map[$id]) ? $map[$id] : '';
    }

    public static function onKill($pid, $monsterId, $dtx)
    {
        $s = self::stage($pid);
        $m = (int)$monsterId;
        $dtx = (int)$dtx;
        $o = array();
        $nm = self::monName($m);

        if ($s === 2 || $s === 3) {
            $nm2 = str_replace(array('*', '【', '】'), '', (string)$nm);
            $isLj = ($m === 414 || $m === 415 || $nm === '雪莲精' || $nm === '【雪莲精】' || $nm2 === '雪莲精');
            $isSb = ($m === 416 || $nm === '雪豹' || $nm2 === '雪豹');
            if ($dtx === 44 && $isLj) {
                $n = min(5, (int)self::kv($pid, 'zz79_lj', '0') + 1);
                self::setKv($pid, 'zz79_lj', (string)$n);
                $o[] = '任务:雪莲精(' . $n . '/5)';
            } elseif ($dtx === 43 && $isSb) {
                $n = min(5, (int)self::kv($pid, 'zz79_sb', '0') + 1);
                self::setKv($pid, 'zz79_sb', (string)$n);
                $o[] = '任务:雪豹(' . $n . '/5)';
            }
            if ($s === 2 && (int)self::kv($pid, 'zz79_lj', '0') >= 5 && (int)self::kv($pid, 'zz79_sb', '0') >= 5) {
                self::setStage($pid, 3);
            }
        }

        if ($s === 4) {
            $bit = self::myBit($m);
            if ($bit) {
                $mask = (int)self::kv($pid, 'zz79_my', '0');
                if (($mask & $bit) === 0) {
                    $mask |= $bit;
                    self::setKv($pid, 'zz79_my', (string)$mask);
                    $label = ($m === self::M_LEI) ? '【梦魇(雷)】' : (($m === self::M_HUO) ? '【梦魇(火)】' : '【梦魇(冰)】');
                    $o[] = '任务:' . $label . '(1/1)';
                    if ($mask === self::BIT_ALL) self::setStage($pid, 5);
                }
            }
        }
        return $o;
    }

    /* ---------- 页面小工具 ---------- */
    private static function L($text, $page, $arg = 0, $ak = '') { return iv_link($text, $page, $arg, '', $ak); }
    private static $cur = 0;
    private static function backUp() { return iv_link('返回上一级', 7, self::$cur, '&&npcplain=1') . "<br/>"; }
    private static function sep() { return "-----------------------------<br/>-----------------------------<br/>"; }
    private static function game() { return self::L('返回游戏', 2, 0, '0') . "<br/>"; }
    private static function give($pid, $item, $n) { ItemDb::give($pid, $item, $n, 'quest', 'zz79'); return '得到' . iv_h(QuestDb::itemName($item)) . 'x' . (int)$n . "<br/>"; }
    private static function lose($pid, $item, $n) { ItemDb::consume($pid, $item, $n, 'quest', 'zz79'); return '失去' . iv_h(QuestDb::itemName($item)) . 'x' . (int)$n . "<br/>"; }
    private static function questOn($pid)
    {
        self::exec("INSERT INTO player_quest (player_id,quest_id,state,progress,done_at) VALUES (?,?,'active',0,NULL) ON DUPLICATE KEY UPDATE state='active',done_at=NULL", 'ii', array((int)$pid, self::QID));
    }

    private static function instantGo($pid, $dtx, $dty)
    {
        if (class_exists('iniFile')) {
            $f = new iniFile('ache/' . (int)$pid . '/user.ini');
            $f->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
        }
        return '__ZZ79_GO__';
    }

    /**
     * 普通点 NPC：只处理筋斗云传送；师傅/程咬金菜单项走 handleTalk，不在这里自动接任。
     */
    public static function handleNpc($pid, $legacy, $npcDefId)
    {
        $legacy = (int)$legacy;
        if ($legacy === self::N_JINDOU) {
            $s = self::stage($pid);
            if ($s >= 4 && $s <= 6) {
                $l = self::$LOC['dongying'];
                return self::instantGo($pid, $l[0], $l[1]);
            }
        }
        return null;
    }

    /**
     * 点 NPC 页菜单【转职-…】（xy007 带 zz79=1）。
     */
    public static function handleTalk($pid, $legacy, $npcDefId)
    {
        $legacy = (int)$legacy; self::$cur = $legacy;
        $s = self::stage($pid);
        $i = self::info($pid);
        $mpDef = self::def($i['门派']);

        if ($mpDef && (int)$npcDefId === (int)$mpDef['master_npc']) {
            if ($s === 0 && self::canStart($pid)) {
                self::setStage($pid, 1); self::questOn($pid);
                return self::h($mpDef['start_text'], $pid) . "<br/>"
                    . self::L('快速进行任务(1000两)', 313, 'zz79') . "<br/>"
                    . self::sep() . self::backUp() . self::game();
            }
            if ($s === 1) {
                return self::h($mpDef['start_text'], $pid) . "<br/>"
                    . self::L('快速进行任务(1000两)', 313, 'zz79') . "<br/>"
                    . self::sep() . self::backUp() . self::game();
            }
            if ($s === 7) return self::finish($pid, $mpDef);
            if ($s > 0 && $s < 99) {
                return self::h($mpDef['start_text'], $pid) . "<br/>" . self::backUp() . self::game();
            }
            return null;
        }

        if ($legacy === self::N_CHENG) {
            return self::chengTalk($pid, $s);
        }
        return null;
    }

    private static function chengTalk($pid, $s)
    {
        $footUp = self::backUp() . self::game();
        $footGame = self::game();

        if ($s === 1) {
            self::setStage($pid, 2);
            self::setKv($pid, 'zz79_cyj_seen', '1');
            return self::killIntro() . self::L('快速进行任务(100两)', 313, 'zz79') . "<br/>"
                . self::sep() . $footUp;
        }
        if ($s === 2) {
            // 离开后再点：不再出现快速进行；只给返回游戏
            return self::killIntro() . $footGame;
        }
        if ($s === 3) {
            self::setStage($pid, 4);
            return "【继续跟程咬金说话】<br/>程咬金:额，小伙子还不错嘛，想提升自己的境界，太容易了！我可没有袁牛鼻子那么麻烦。<br/>" . $footUp;
        }
        if ($s === 4) {
            // 未杀完再点同一菜单：重申梦魇任务，无快速进行
            return "【杀掉梦魇X3后发长安城—东营房跟程咬金说话】程咬金:【冰雪妖姬】不知道什么时候勾结【梦魇】祸害长安百姓，一些居民入睡后就再也没有醒来了。这怎么坐视不理？你去干掉他们吧！(梦魇分别在:月宫休息室，月宫卧云轩，冰晶塔黑暗角落)<br/>" . $footUp;
        }
        if ($s === 5) {
            self::setStage($pid, 6);
            return "【跟程咬金继续说话】<br/>程咬金:跟我说话！继续任务！<br/>" . self::give($pid, self::I_RED, 1) . $footUp;
        }
        if ($s === 6) {
            $asked = (int)self::kv($pid, 'zz79_ice_asked', '0');
            if ($asked === 1 && ItemDb::qty($pid, self::I_ICE) >= 2) {
                $lose = self::lose($pid, self::I_ICE, 2);
                self::setStage($pid, 7);
                return "【返回师门找师傅说话】<br/>程咬金:感谢少侠的努力！我会等待更加强大的侠士来彻底解决的！<br/>（方寸山-讲经堂：云阳真人<br/>将军府-正厅：秦琼<br/>龙宫-龙宫正厅：鲸无敌）<br/>"
                    . $lose
                    . "【返回师门找师傅说话】<br/>程咬金:感谢少侠的努力！我会等待更加强大的侠士来彻底解决的！（方寸山：云阳真人，将军府：秦琼，龙宫：鲸无敌）<br/>"
                    . $footUp;
            }
            self::setKv($pid, 'zz79_ice_asked', '1');
            return "【收集【冰晶】x2】程咬金:你虽然帮我暂时解决了那些妖怪，但是始终没有彻底解决问题。你去找着东西来镇压这些怨气。<br/>"
                . "（【冰晶】通过【冰晶塔】副本获得！可以试试使用【神秘人参果】获得如意祝福后。点击页面 【福利】-【如意特权】-使用如意传送门快捷传送。也可以在商城-副本材料购买〖冰晶包〗使用获得）<br/>"
                . $footUp;
        }
        return null;
    }

    private static function killIntro()
    {
        return "【击杀雪莲精X5雪豹X5后到长安城—东营房跟程咬金说话】程咬金:现在长安西门外昆仑山上的妖怪时常袭扰过往的商贩，着实是个麻烦！没看我正忙着调兵遣将剿灭雪山上的妖怪吗？你还发什么呆啊？快去！<br/>"
            . "（雪莲精位于雪山迷宫，雪豹位于冰风谷）<br/>";
    }

    /** 师傅处完成二次转职 */
    private static function finish($pid, $d)
    {
        self::setStage($pid, 99);
        PlayerDb::set($pid, 'zhuanzhi', '2');
        if (class_exists('iniFile')) { $f = new iniFile('ache/' . (int)$pid . '/zt.ini'); $f->updItem('玩家信息', array('转职' => 2)); }
        foreach (array('hp' => 'bonus_hp', 'atk' => 'bonus_atk', 'def' => 'bonus_def', 'matk' => 'bonus_matk') as $k => $col) {
            $v = (int)$d[$col];
            if ($v !== 0) self::exec("INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=value+VALUES(value)", 'isi', array((int)$pid, $k, $v));
        }
        self::exec("UPDATE player_quest SET state='done',done_at=NOW() WHERE player_id=? AND quest_id=?", 'ii', array((int)$pid, self::QID));
        PlayerDb::addLevels($pid, 1);
        return self::h($d['done_text'], $pid) . "<br/>等级+1<br/>" . self::backUp() . self::game();
    }

    /**
     * 快速进行 / 筋斗云传送。返回 array(dtx,dty,fee) 或 null。
     * zz79：按阶段（师傅 1000 两去东营房 / 程咬金首次 100 两）。
     * zz79_ygxxs / zz79_ygwyx / zz79_bjt：东营房付费回程 10000。
     */
    public static function travel($pid, $arg)
    {
        $s = self::stage($pid);
        $arg = (string)$arg;
        if ($arg === 'zz79_ygxxs' && ($s >= 4 && $s <= 6)) { $l = self::$LOC['ygxxs']; return array($l[0], $l[1], 10000); }
        if ($arg === 'zz79_ygwyx' && ($s >= 4 && $s <= 6)) { $l = self::$LOC['ygwyx']; return array($l[0], $l[1], 10000); }
        if ($arg === 'zz79_bjt' && ($s >= 4 && $s <= 6)) { $l = self::$LOC['bjt']; return array($l[0], $l[1], 10000); }
        if ($arg === 'zz79_dyf' && $s >= 4 && $s <= 6) { $l = self::$LOC['dongying']; return array($l[0], $l[1], 0); }
        if ($arg !== 'zz79') return null;
        if ($s === 1) { $l = self::$LOC['dongying']; return array($l[0], $l[1], 1000); }
        if ($s === 2 && (int)self::kv($pid, 'zz79_cyj_seen', '0') === 1) {
            // 首次接取页上的 100 两：接取时已把 seen 置 1，允许这一次传送
            // 若已经离开再点，chengTalk 不再给出链接，这里仍校验：仅当刚接取尚未走动也可传
            $l = self::$LOC['dongying'];
            return array($l[0], $l[1], 100);
        }
        return null;
    }

    /** 场景顶部公告（MapRenderer，LevelGift 横幅之后） */
    public static function renderBanner($pid)
    {
        $s = self::stage($pid);
        $i = self::info($pid);
        $zz = self::zhuanzhi($pid);
        if ((int)$i['等级'] >= 79 && $zz === 1 && $s === 0) {
            echo '【关键】您已经达到79级可以回师门找师傅进行二次转职了否则无法继续升级！（方寸山：云阳真人，将军府：秦琼，龙宫：鲸无敌）PS:需要先完成39级转职任务(龙宫：紫云公主，将军府：秦安，方寸山：云阳真人)<br/>';
        }
        if ($s === 7) {
            echo '【重要】系统提示:【79转职返回师门找师傅说话】<br/>';
            echo '程咬金:感谢少侠的努力！我会等待更加强大的侠士来彻底解决的！（方寸山：云阳真人，将军府：秦琼，龙宫：鲸无敌）<br/>';
        }
    }

    /** 东营房三条付费筋斗云（梦魇阶段 4 至收集冰晶阶段 6），排在 NPC 之前 */
    public static function renderSceneLinks($pid, $dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $s = self::stage($pid);
        if ((int)$dtx !== 1 || (int)$dty !== 81) return;
        if ($s < 4 || $s > 6) return;
        $items = array(
            array('zz79_ygxxs', '筋斗云~月宫休息室(10000两)'),
            array('zz79_ygwyx', '筋斗云~月宫卧云轩(10000两)'),
            array('zz79_bjt', '筋斗云~冰晶塔黑暗角落(10000银两)'),
        );
        foreach ($items as $it) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 313;
            $npc[] = $it[0];
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>" . htmlspecialchars($it[1], ENT_QUOTES, 'UTF-8') . "</a><br/>";
        }
    }

    /** NPC 普通页追加转职菜单（师门书符同类：点进菜单才出对白） */
    public static function renderNpcMenu($pid, $legacy, $npcDefId)
    {
        $out = '';
        if (self::showMasterMenu($pid, $npcDefId)) {
            $lab = self::menuLabel($pid);
            if ($lab !== '') $out .= iv_link($lab, 7, $legacy, '&&zz79=1') . "<br/>";
        }
        if ((int)$legacy === self::N_CHENG && self::showChengMenu($pid)) {
            $out .= iv_link('【转职-一路向西】', 7, $legacy, '&&zz79=1') . "<br/>";
        }
        if ((int)$legacy === self::N_CHENG) {
            $out .= '程咬金：我就是人称福将的程咬金！<br/>';
        }
        if ($out !== '') echo $out;
    }

    /**
     * 数据库地图的转职场景 NPC 补挂。
     * 只在指定的 3 个场景内存局部补充，不写入/清空 map_* 表，避免影响副本。
     * 301,7=梦魇雷；301,15=梦魇火；49,15=冰晶塔黑暗角落的梦魇冰。
     */
    public static function attachSceneNpcs($npcs, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        $dtx = (int)$dtx;
        $dty = (int)$dty;

        $add = array();
        $rename = array();
        if ($dtx === 301 && $dty === 7) {
            $rename[self::M_LEI] = '【梦魇(雷)】';
            $add[] = array('id' => self::M_LEI, 'name' => '【梦魇(雷)】', 'cmd' => 10, 'color' => 'blue', 'pos' => 'below_img');
            $add[] = array('id' => self::N_JINDOU, 'name' => '筋斗云~东营房（免费）', 'cmd' => 7, 'color' => 'blue', 'pos' => 'below_img');
        } elseif ($dtx === 301 && $dty === 15) {
            $rename[self::M_HUO] = '【梦魇(火)】';
            $add[] = array('id' => self::M_HUO, 'name' => '【梦魇(火)】', 'cmd' => 10, 'color' => 'blue', 'pos' => 'below_img');
            $add[] = array('id' => self::N_JINDOU, 'name' => '筋斗云~东营房（免费）', 'cmd' => 7, 'color' => 'blue', 'pos' => 'below_img');
        } elseif ($dtx === 49 && $dty === 15) {
            $rename[self::M_BING] = '【梦魇(冰)】';
            $add[] = array('id' => self::M_BING, 'name' => '【梦魇(冰)】', 'cmd' => 10, 'color' => 'blue', 'pos' => 'below_img');
            $add[] = array('id' => self::N_JINDOU, 'name' => '筋斗云~东营房（免费）', 'cmd' => 7, 'color' => 'blue', 'pos' => 'below_img');
        }
        if (!$add) return $npcs;

        // 若数据库里已经有同 ID 的旧名称，只在这三个指定场景中改显示名，不改全局 npc_def。
        $have = array();
        foreach ($npcs as $i => $n) {
            if (!isset($n['id'])) continue;
            $id = (int)$n['id'];
            $have[$id] = true;
            if (isset($rename[$id])) {
                $npcs[$i]['name'] = $rename[$id];
                $npcs[$i]['cmd'] = 10;
                $npcs[$i]['color'] = 'blue';
                $npcs[$i]['pos'] = 'below_img';
            }
            if ($id === self::N_JINDOU) {
                $npcs[$i]['name'] = '筋斗云~东营房（免费）';
                $npcs[$i]['cmd'] = 7;
                $npcs[$i]['color'] = 'blue';
                $npcs[$i]['pos'] = 'below_img';
            }
        }
        $prefix = array();
        foreach ($add as $n) {
            if (empty($have[(int)$n['id']])) $prefix[] = $n;
        }
        return $prefix ? array_merge($prefix, $npcs) : $npcs;
    }

    /** 旧版 bjt.php 的 dty=15 分支仍保留原入口；新版数据库地图改由 attachSceneNpcs 在 49,16 挂载。 */
    public static function renderBjtRoom($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $pid = (int)$wjid;
        $s = self::stage($pid);
        $mask = (int)self::kv($pid, 'zz79_my', '0');
        if ($s === 4 && ($mask & self::BIT_BING) === 0) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 18;
            $npc[] = self::M_BING;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【梦魇】(冰)</font></a><br/>";
        }
        if ($s >= 4 && $s <= 6) {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 7;
            $npc[] = self::N_JINDOU;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>筋斗云~东营房（免费）</font></a><br/>";
        }
    }

    /** 我的任务 → 详情 */
    public static function detail($pid)
    {
        $s = self::stage($pid);
        $lj = (int)self::kv($pid, 'zz79_lj', '0');
        $sb = (int)self::kv($pid, 'zz79_sb', '0');
        $mask = (int)self::kv($pid, 'zz79_my', '0');
        $ice = min(2, ItemDb::qty($pid, self::I_ICE));
        if ($s === 1) return "【去东营房与程咬金说话】<br/>";
        if ($s === 2) {
            return "【击杀雪莲精X5雪豹X5后到长安城—东营房跟程咬金说话】程咬金:现在长安西门外昆仑山上的妖怪时常袭扰过往的商贩，着实是个麻烦！没看我正忙着调兵遣将剿灭雪山上的妖怪吗？你还发什么呆啊？快去！<br/>"
                . "（雪莲精位于雪山迷宫，雪豹位于冰风谷）<br/>"
                . "雪莲精x5,已完成x" . $lj . ";雪豹x5,已完成x" . $sb . ";<br/>";
        }
        if ($s === 3) return "【继续跟程咬金说话】<br/>";
        if ($s === 4) {
            $o = "【杀掉梦魇X3后发长安城—东营房跟程咬金说话】<br/>";
            $o .= "【梦魇(雷)】x1,已完成x" . (($mask & self::BIT_LEI) ? 1 : 0) . ";<br/>";
            $o .= "【梦魇(火)】x1,已完成x" . (($mask & self::BIT_HUO) ? 1 : 0) . ";<br/>";
            $o .= "【梦魇(冰)】x1,已完成x" . (($mask & self::BIT_BING) ? 1 : 0) . ";<br/>";
            return $o;
        }
        if ($s === 5) return "【跟程咬金继续说话】<br/>";
        if ($s === 6) return "【收集【冰晶】x2】<br/>【冰晶】x2,已完成x" . $ice . ";<br/>";
        if ($s === 7) return "【返回师门找师傅说话】程咬金:感谢少侠的努力！我会等待更加强大的侠士来彻底解决的！（方寸山：云阳真人，将军府：秦琼，龙宫：鲸无敌）<br/>";
        return '';
    }
}
