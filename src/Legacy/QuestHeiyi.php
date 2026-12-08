<?php
/** 长安主线任务 NPC 显隐：南城客栈 / 睡房 / 仙泉 / 城南荒野 / 朱雀大街。PHP 5.6 兼容。 */
class_exists('QuestDb');

class QuestHeiyi
{
    const NPC_LEGACY = 696;
    const NPC_NAME = '黑衣客商';
    const HEIYI_ID = 1446;
    /** 1010 已接取，到 1013 交完之前都显示 */
    public static $QUEST_IDS = array(1010, 1011, 1012, 1013);
    /** 解药用完后的晚上，客栈再出现黑衣客商 */
    public static $EVENING_QUESTS = array(1043, 1044, 1045);

    const ZDS_ID = 1447;
    const ZDS_LEGACY = 30324;
    const ZDS_NAME = '醉道士';
    /** 赶走醉道士接取后，到醉道士离去（1025 交完）前显示 */
    public static $ZDS_QUESTS = array(1014, 1015, 1016, 1017, 1018, 1019, 1020, 1021, 1022, 1023, 1024, 1025);
    /** 城南荒野（0，1）找醉道士：突然想起交完后，1047 已接到 1055 交完 */
    public static $ZDS_WILD_QUESTS = array(1047, 1048, 1049, 1050, 1051, 1052, 1053, 1054, 1055);

    const KE_ID = 1448;
    const KE_LEGACY = 30325;
    const KE_NAME = '黑衣客人';
    /** 送菜到客房期间，睡房出现黑衣客人（原 rid 28–36） */
    public static $KE_QUESTS = array(1016, 1017, 1018, 1019, 1020, 1021, 1022, 1023, 1024, 1025);

    const TOULING_LEGACY = 447;
    const TOULING_NAME = '黑衣头领';

    const XIANLU_OLD_ID = 1450;
    const XIANLU_OLD_LEGACY = 697;
    const XIANLU_OLD_NAME = '采集仙露';
    const LUOYI_ID = 1601;
    const LUOYI_LEGACY = 30401;
    const LUOYI_NAME = '渌水罗衣';
    public static $LUOYI_QUESTS = array(1038, 2210); // 1038 去仙泉取仙露时就要显示渌水罗衣，不能等 1038 交完才出现
    const SHAONU_ID = 1602;
    const SHAONU_LEGACY = 30402;
    const SHAONU_NAME = '泉中少女';
    public static $SHAONU_QUESTS = array(2211);
    const FANGXIA_ID = 1603;
    const FANGXIA_LEGACY = 30403;
    const FANGXIA_NAME = '放下衣服走开';
    public static $FANGXIA_QUESTS = array(2212);
    const LANGJI_ID = 1604;
    const LANGJI_LEGACY = 30404;
    const LANGJI_NAME = '一片狼藉。。';
    public static $LANGJI_QUESTS = array(1067, 2215); // 1067 快传到仙泉时就要能点一片狼藉，不能等 1067 交完才出现
    const XUEFA_ID = 1605;
    const XUEFA_LEGACY = 30405;
    const XUEFA_NAME = '跟醉道士学法术';
    public static $XUEFA_QUESTS = array(1051);
    public static $QINGQING_XIANQUAN_QUESTS = array(2213, 2214, 1067, 2215, 2216, 1068, 1069, 1070, 1071, 1072, 1075);

    const MANG_ID = 1451;
    const MANG_LEGACY = 30326;
    const MANG_NAME = '一阵忙碌之后';
    public static $MANG_QUESTS = array(1042);

    const XIANGQI_ID = 1452;
    const XIANGQI_LEGACY = 30327;
    const XIANGQI_NAME = '你突然想起…';
    public static $XIANGQI_QUESTS = array(1046);

    const LIANXI_ID = 1453;
    const LIANXI_LEGACY = 30328;
    const LIANXI_NAME = '练习仙法';
    public static $LIANXI_QUESTS = array(1056);

    const KOUDAI_ID = 1454;
    const KOUDAI_LEGACY = 30329;
    const KOUDAI_NAME = '大麻布口袋';
    public static $KOUDAI_QUESTS = array(1059);

    const QINGQING_ID = 1455;
    const QINGQING_LEGACY = 30330;
    const QINGQING_NAME = '清清';
    public static $QINGQING_QUESTS = array(1060, 1064, 1065);

    /**
     * 歪柳巷小男孩。只留卖糖人那一格（南边，从白虎大街上来）。
     * 北边往城隍庙的那格站着香客，不再挂小男孩。
     */
    private static $boyId = null;

    public static function wailiuBoyId()
    {
        if (self::$boyId !== null) return (int)self::$boyId;
        self::$boyId = 0;
        $ids = array();
        $best = 0;
        try {
            $c = ItemDb::conn();
            if (!$c) return 0;
            $st = @$c->query("SELECT id FROM npc_def WHERE name='小男孩' ORDER BY id");
            if (!$st) return 0;
            while ($r = $st->fetch_assoc()) $ids[] = (int)$r['id'];
            $st->free();
            if (!$ids) return 0;
            $best = in_array(1488, $ids, true) ? 1488 : $ids[0];
            $q = @$c->query("SELECT goal_ref, giver_npc, turnin_npc FROM quest_def WHERE name='糖葫芦' OR descr LIKE '%小男孩%' OR descr LIKE '%糖葫芦%'");
            if ($q) {
                $score = array();
                foreach ($ids as $i) $score[$i] = 0;
                while ($r = $q->fetch_assoc()) {
                    foreach (array('goal_ref', 'giver_npc', 'turnin_npc') as $k) {
                        $v = isset($r[$k]) ? (int)$r[$k] : 0;
                        if ($v && isset($score[$v])) $score[$v]++;
                    }
                }
                $q->free();
                arsort($score);
                $top = (int)key($score);
                if ($top > 0 && $score[$top] > 0) $best = $top;
            }
            self::$boyId = $best;
        } catch (Exception $e) {
            if ($best <= 0 && $ids) $best = in_array(1488, $ids, true) ? 1488 : $ids[0];
            self::$boyId = $best;
        }
        return (int)self::$boyId;
    }

    public static function showWailiuBoy($npcs, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        if ((int)$dtx !== 1) return $npcs;
        if ((int)$dty === 52) {
            $out = array();
            foreach ($npcs as $n) {
                $name = isset($n['name']) ? $n['name'] : '';
                $base = preg_replace('/（.*$|\(.*$/u', '', $name);
                if ($base === '小男孩') continue;
                $out[] = $n;
            }
            return $out;
        }
        if ((int)$dty !== 51) return $npcs;
        $out = array();
        $kept = false;
        foreach ($npcs as $n) {
            $name = isset($n['name']) ? $n['name'] : '';
            $base = preg_replace('/（.*$|\(.*$/u', '', $name);
            if ($base === '小男孩') {
                if ($kept) continue;
                $n['id'] = 91;
                $n['name'] = '小男孩';
                $n['cmd'] = 7;
                $n['color'] = 'blue';
                $n['pos'] = 'below_img';
                $kept = true;
            }
            $out[] = $n;
        }
        if (!$kept) {
            array_unshift($out, array(
                'id' => 91,
                'name' => '小男孩',
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        return $out;
    }

    private static function hangBoy($c, $dty, $npcId)
    {
        $dty = (int)$dty;
        $npcId = (int)$npcId;
        if ($dty <= 0 || $npcId <= 0) return false;
        $has = @$c->query("SELECT pos FROM map_npc WHERE dtx=1 AND dty=$dty AND npc_id=$npcId LIMIT 1");
        $row = $has ? $has->fetch_assoc() : null;
        if ($has) $has->free();
        if ($row) {
            if (!isset($row['pos']) || $row['pos'] !== 'below_img') {
                @$c->query("UPDATE map_npc SET pos='below_img' WHERE dtx=1 AND dty=$dty AND npc_id=$npcId");
            }
            return true;
        }
        @$c->query("INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) SELECT 1,$dty,-2,$npcId,'below_img' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM map_npc WHERE dtx=1 AND dty=$dty AND seq=-2)");
        $has = @$c->query("SELECT 1 FROM map_npc WHERE dtx=1 AND dty=$dty AND npc_id=$npcId LIMIT 1");
        $placed = $has && $has->fetch_row();
        if ($has) $has->free();
        if ($placed) return true;
        $seq = -3;
        $mx = @$c->query("SELECT IFNULL(MIN(seq),0)-1 AS s FROM map_npc WHERE dtx=1 AND dty=$dty");
        if ($mx && ($r = $mx->fetch_assoc())) $seq = (int)$r['s'];
        if ($mx) $mx->free();
        if ($seq >= -2) $seq = -3;
        $ins = $c->prepare('INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (1,?,?,?,\'below_img\')');
        if (!$ins) return false;
        $ins->bind_param('iii', $dty, $seq, $npcId);
        $ins->execute();
        $ins->close();
        $has = @$c->query("SELECT 1 FROM map_npc WHERE dtx=1 AND dty=$dty AND npc_id=$npcId LIMIT 1");
        $placed = $has && $has->fetch_row();
        if ($has) $has->free();
        return (bool)$placed;
    }

    /** 香客那条歪柳巷上的小男孩撤掉。已经挂过的号也删。 */
    private static function dropPilgrimBoy()
    {
        static $done = false;
        if ($done) return;
        class_exists('PatchFlag');
        $flag = 'quest_wailiu_boy_candy_only';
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
        @$c->query("DELETE m FROM map_npc m INNER JOIN npc_def n ON n.id=m.npc_id WHERE m.dtx=1 AND m.dty=52 AND n.name='小男孩'");
        if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
        $done = true;
        if (class_exists('MapStore', false)) MapStore::forgetZone(1);
    }

    private static function dropBoyRow($c, $dty, $npcId)
    {
        $dty = (int)$dty;
        $npcId = (int)$npcId;
        if ($dty <= 0 || $npcId <= 0) return;
        @$c->query("DELETE FROM map_npc WHERE dtx=1 AND dty=$dty AND npc_id=$npcId");
    }

    public static function ensureWailiuBoy()
    {
        static $done = false;
        if ($done) return;
        try {
            self::dropPilgrimBoy();
            class_exists('PatchFlag');
            $flag = 'quest_wailiu_boy_v2';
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
            self::$boyId = null;
            $boy = self::wailiuBoyId();
            if ($boy <= 0) {
                @$c->query("INSERT INTO npc_def (id,legacy_id,name,page,color) VALUES (1488,91,'小男孩',7,'blue')");
                self::$boyId = null;
                $boy = self::wailiuBoyId();
            }
            if ($boy <= 0) return;
            @$c->query("UPDATE npc_def SET legacy_id=91, page=7 WHERE id=$boy AND name='小男孩'");
            $south = self::hangBoy($c, 51, $boy);
            self::dropBoyRow($c, 52, $boy);
            if (!$south) return;
            if (class_exists('PatchFlag', false)) PatchFlag::set($c, $flag);
            $done = true;
            MapStore::forgetZone(1);
        } catch (Exception $e) {
            return;
        }
    }

    const DAHAN_ID = 1456;
    const DAHAN_LEGACY = 30331;
    const DAHAN_NAME = '黑衣大汉';
    public static $DAHAN_QUESTS = array(1061, 1062, 1063);

    const JIAOXUN_ID = 1457;
    const JIAOXUN_LEGACY = 698;
    const JIAOXUN_NAME = '教训黑衣大汉';
    public static $JIAOXUN_QUESTS = array(1063);

    const POPO_ID = 1458;
    const POPO_LEGACY = 30332;
    const POPO_NAME = '婆婆';
    public static $POPO_QUESTS = array(2216, 1068, 1069, 1070, 1071, 1072);

    const MAYI_ID = 1459;
    const MAYI_LEGACY = 30333;
    const MAYI_NAME = '将婆婆的尸体掩埋';
    public static $MAYI_QUESTS = array(1073);

    const MU_ID = 1460;
    const MU_LEGACY = 30334;
    const MU_NAME = '师傅之墓';
    public static $MU_QUESTS = array(1074, 1075);

    const YANG_ID = 1449;
    const YANG_LEGACY = 54;
    const YANG_NAME = '杨中顺';

    public static function anyActive($pid, $ids)
    {
        if (!is_array($ids) || !$ids) return false;
        $pid = (int)$pid;
        foreach ($ids as $qid) {
            $s = QuestDb::state($pid, $qid);
            if ($s && isset($s['state']) && $s['state'] === 'active') return true;
        }
        return false;
    }

    /**
     * 任务链是否应显示对应 NPC：尚未全部完成，且已有进行中、已完成其中一环，或第一环已可接。
     */
    public static function chainOpen($pid, $ids)
    {
        if (!is_array($ids) || !$ids) return false;
        $pid = (int)$pid;
        $anyActive = false;
        $anyDone = false;
        $allDone = true;
        foreach ($ids as $qid) {
            $s = QuestDb::state($pid, $qid);
            if ($s && isset($s['state']) && $s['state'] === 'active') $anyActive = true;
            if ($s && isset($s['state']) && $s['state'] === 'done') $anyDone = true;
            else $allDone = false;
        }
        if ($allDone) return false;
        if ($anyActive || $anyDone) return true;
        $first = (int)$ids[0];
        $lv = QuestDb::level($pid);
        foreach (QuestDb::available($pid, $lv) as $q) {
            if ((int)$q['id'] === $first) return true;
        }
        return false;
    }

    public static function visible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 96) return false;
        return self::anyActive($pid, self::$QUEST_IDS) || self::chainOpen($pid, self::$EVENING_QUESTS);
    }

    public static function zdsVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 96) return false;

        // 1014-1019 期间醉道士已有进行中的任务时正常显示。
        if (self::anyActive($pid, self::$ZDS_QUESTS)) return true;

        // 关键修复：1019「黑衣客人拒绝桂花酒」完成后，下一环 1020
        // 才由醉道士发布。此时 1019 已 done、1020 尚未接取，
        // 单纯检查 active 会把醉道士隐藏，玩家无法继续主线。
        // 只在 1019 已完成后，检查 1020-1025 这段后续任务链是否仍开放，
        // 避免主线尚未进行到这里时提前显示醉道士。
        $handoff = QuestDb::state($pid, 1019);
        if (!$handoff || !isset($handoff['state']) || $handoff['state'] !== 'done') return false;

        $nextChain = array_slice(self::$ZDS_QUESTS, 6); // 1020-1025
        return self::chainOpen($pid, $nextChain);
    }

    public static function zdsWildVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 307 || (int)$dty !== 34) return false;
        if (self::chainOpen($pid, self::$ZDS_WILD_QUESTS)) return true;
        // 未把 1046 改成客栈「突然想起」时，1046 本身就是去荒野找醉道士
        $s = QuestDb::state($pid, 1046);
        if ($s && isset($s['state']) && $s['state'] === 'active') {
            $q = QuestDb::def(1046);
            if ($q && QuestDb::talkTarget($q) === self::ZDS_ID) return true;
        }
        return false;
    }

    public static function keVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 98) return false;
        return self::anyActive($pid, self::$KE_QUESTS);
    }

    public static function xianluVisible($pid, $dtx, $dty)
    {
        return false; // 121：采集仙露改为渌水罗衣链，旧采集入口不再显示
    }

    public static function mangVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 96) return false;
        return self::chainOpen($pid, self::$MANG_QUESTS);
    }

    public static function xiangqiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 96) return false;
        if (self::chainOpen($pid, self::$XIANGQI_QUESTS)) return true;
        // 1045 交完到 1046 尚未交完：走进南城客栈或快传到此都应直接看到「你突然想起…」，不必再点刷新
        $s45 = QuestDb::state($pid, 1045);
        if (!$s45 || !isset($s45['state']) || $s45['state'] !== 'done') return false;
        $s46 = QuestDb::state($pid, 1046);
        if ($s46 && isset($s46['state']) && $s46['state'] === 'done') return false;
        return true;
    }

    public static function lianxiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 307 || (int)$dty !== 34) return false;
        return self::chainOpen($pid, self::$LIANXI_QUESTS);
    }

    public static function koudaiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 98) return false;
        return self::chainOpen($pid, self::$KOUDAI_QUESTS);
    }

    public static function qingqingVisible($pid, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === 1 && $dty === 98) return self::chainOpen($pid, self::$QINGQING_QUESTS);
        if ($dtx === 1 && $dty === 88) return self::chainOpen($pid, self::$QINGQING_XIANQUAN_QUESTS);
        return false;
    }

    public static function luoyiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$LUOYI_QUESTS);
    }

    public static function shaonuVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$SHAONU_QUESTS);
    }

    public static function fangxiaVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$FANGXIA_QUESTS);
    }

    public static function langjiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$LANGJI_QUESTS);
    }

    public static function xuefaVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 307 || (int)$dty !== 34) return false;
        return self::chainOpen($pid, self::$XUEFA_QUESTS);
    }

    public static function dahanVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 98) return false;
        return self::chainOpen($pid, self::$DAHAN_QUESTS);
    }

    public static function jiaoxunVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 98) return false;
        return self::chainOpen($pid, self::$JIAOXUN_QUESTS);
    }

    public static function popoVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$POPO_QUESTS);
    }

    public static function mayiVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$MAYI_QUESTS);
    }

    public static function muVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 88) return false;
        return self::chainOpen($pid, self::$MU_QUESTS);
    }

    /**
     * 从地图 NPC 列表里按任务显隐：黑衣客商、醉道士、睡房黑衣客人，
     * 以及仙泉渌水罗衣链、客栈事件、城南荒野「练习仙法」。
     * 未迁到新任务库的「黑衣头领」先隐藏，避免睡房里一直站着。
     */
    public static function yangInnVisible($pid, $dtx, $dty)
    {
        if ((int)$dtx !== 1 || (int)$dty !== 96) return false;
        $s31 = QuestDb::state($pid, 1031);
        if (!$s31 || $s31['state'] !== 'done') return false;
        $s32 = QuestDb::state($pid, 1032);
        if ($s32 && $s32['state'] === 'done') return false;
        return true;
    }

    public static function applyToNpcs($npcs, $pid, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        $pid = (int)$pid;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $showHeiyi = self::visible($pid, $dtx, $dty);
        $showZds = self::zdsVisible($pid, $dtx, $dty) || self::zdsWildVisible($pid, $dtx, $dty);
        $showKe = self::keVisible($pid, $dtx, $dty);
        $showXianlu = self::xianluVisible($pid, $dtx, $dty);
        $showLuoyi = self::luoyiVisible($pid, $dtx, $dty);
        $showShaonu = self::shaonuVisible($pid, $dtx, $dty);
        $showFangxia = self::fangxiaVisible($pid, $dtx, $dty);
        $showLangji = self::langjiVisible($pid, $dtx, $dty);
        $showXuefa = self::xuefaVisible($pid, $dtx, $dty);
        $showMang = self::mangVisible($pid, $dtx, $dty);
        $showXiangqi = self::xiangqiVisible($pid, $dtx, $dty);
        $showLianxi = self::lianxiVisible($pid, $dtx, $dty);
        $showKoudai = self::koudaiVisible($pid, $dtx, $dty);
        $showQingqing = self::qingqingVisible($pid, $dtx, $dty);
        $showDahan = self::dahanVisible($pid, $dtx, $dty);
        $showJiaoxun = self::jiaoxunVisible($pid, $dtx, $dty);
        $showPopo = self::popoVisible($pid, $dtx, $dty);
        $showMayi = self::mayiVisible($pid, $dtx, $dty);
        $showMu = self::muVisible($pid, $dtx, $dty);
        $showYang = self::yangInnVisible($pid, $dtx, $dty);
        $out = array();
        $hadHeiyi = false;
        $hadZds = false;
        $hadKe = false;
        $hadXianlu = false;
        $hadLuoyi = false;
        $hadShaonu = false;
        $hadFangxia = false;
        $hadLangji = false;
        $hadXuefa = false;
        $hadMang = false;
        $hadXiangqi = false;
        $hadLianxi = false;
        $hadKoudai = false;
        $hadQingqing = false;
        $hadDahan = false;
        $hadJiaoxun = false;
        $hadPopo = false;
        $hadMayi = false;
        $hadMu = false;
        $hadYang = false;
        foreach ($npcs as $n) {
            $id = isset($n['id']) ? (int)$n['id'] : 0;
            $name = isset($n['name']) ? $n['name'] : '';
            $base = preg_replace('/（.*$|\(.*$/u', '', $name);
            if ($id === self::NPC_LEGACY || $id === self::HEIYI_ID || $name === self::NPC_NAME || $base === self::NPC_NAME) {
                $hadHeiyi = true;
                if ($showHeiyi) $out[] = $n;
                continue;
            }
            if ($id === self::ZDS_LEGACY || $id === self::ZDS_ID || $name === self::ZDS_NAME || $base === self::ZDS_NAME) {
                $hadZds = true;
                if ($showZds) $out[] = $n;
                continue;
            }
            if ($id === self::KE_LEGACY || $id === self::KE_ID || $name === self::KE_NAME || $base === self::KE_NAME) {
                $hadKe = true;
                if ($showKe) $out[] = $n;
                continue;
            }
            if ($id === self::XIANLU_OLD_LEGACY || $id === self::XIANLU_OLD_ID || $name === self::XIANLU_OLD_NAME || $base === self::XIANLU_OLD_NAME) {
                $hadXianlu = true;
                continue;
            }
            if ($id === self::LUOYI_LEGACY || $id === self::LUOYI_ID || $name === self::LUOYI_NAME || $base === self::LUOYI_NAME) {
                $hadLuoyi = true;
                if ($showLuoyi) $out[] = $n;
                continue;
            }
            if ($id === self::SHAONU_LEGACY || $id === self::SHAONU_ID || $name === self::SHAONU_NAME || $base === self::SHAONU_NAME) {
                $hadShaonu = true;
                if ($showShaonu) $out[] = $n;
                continue;
            }
            if ($id === self::FANGXIA_LEGACY || $id === self::FANGXIA_ID || $name === self::FANGXIA_NAME || $base === self::FANGXIA_NAME) {
                $hadFangxia = true;
                if ($showFangxia) $out[] = $n;
                continue;
            }
            if ($id === self::LANGJI_LEGACY || $id === self::LANGJI_ID || $name === self::LANGJI_NAME || $base === self::LANGJI_NAME) {
                $hadLangji = true;
                if ($showLangji) $out[] = $n;
                continue;
            }
            if ($id === self::XUEFA_LEGACY || $id === self::XUEFA_ID || $name === self::XUEFA_NAME || $base === self::XUEFA_NAME) {
                $hadXuefa = true;
                if ($showXuefa) $out[] = $n;
                continue;
            }
            if ($id === self::MANG_LEGACY || $id === self::MANG_ID || $name === self::MANG_NAME || $base === self::MANG_NAME) {
                $hadMang = true;
                if ($showMang) $out[] = $n;
                continue;
            }
            if ($id === self::XIANGQI_LEGACY || $id === self::XIANGQI_ID || $name === self::XIANGQI_NAME || $base === self::XIANGQI_NAME) {
                $hadXiangqi = true;
                if ($showXiangqi) $out[] = $n;
                continue;
            }
            if ($id === self::LIANXI_LEGACY || $id === self::LIANXI_ID || $name === self::LIANXI_NAME || $base === self::LIANXI_NAME) {
                $hadLianxi = true;
                if ($showLianxi) $out[] = $n;
                continue;
            }
            if ($id === self::JIAOXUN_LEGACY || $id === self::JIAOXUN_ID || $name === self::JIAOXUN_NAME || $base === self::JIAOXUN_NAME) {
                $hadJiaoxun = true;
                if ($showJiaoxun) $out[] = $n;
                continue;
            }
            if ($id === self::KOUDAI_LEGACY || $id === self::KOUDAI_ID || $name === self::KOUDAI_NAME || $base === self::KOUDAI_NAME) {
                $hadKoudai = true;
                if ($showKoudai) $out[] = $n;
                continue;
            }
            if ($id === self::QINGQING_LEGACY || $id === self::QINGQING_ID || (($name === self::QINGQING_NAME || $base === self::QINGQING_NAME) && $dtx === 1 && ($dty === 98 || $dty === 88))) {
                $hadQingqing = true;
                if ($showQingqing) $out[] = $n;
                continue;
            }
            if ($id === self::DAHAN_LEGACY || $id === self::DAHAN_ID || $name === self::DAHAN_NAME || $base === self::DAHAN_NAME) {
                $hadDahan = true;
                if ($showDahan) $out[] = $n;
                continue;
            }
            if ($id === self::POPO_LEGACY || $id === self::POPO_ID || $name === self::POPO_NAME || $base === self::POPO_NAME) {
                $hadPopo = true;
                if ($showPopo) $out[] = $n;
                continue;
            }
            if ($id === self::MAYI_LEGACY || $id === self::MAYI_ID || $name === self::MAYI_NAME || $base === self::MAYI_NAME) {
                $hadMayi = true;
                if ($showMayi) $out[] = $n;
                continue;
            }
            if ($id === self::MU_LEGACY || $id === self::MU_ID || $name === self::MU_NAME || $base === self::MU_NAME) {
                $hadMu = true;
                if ($showMu) $out[] = $n;
                continue;
            }
            if ($id === self::YANG_LEGACY || $id === self::YANG_ID || $name === self::YANG_NAME || $base === self::YANG_NAME) {
                // 药店格子（1,22）上的杨中顺始终保留；客栈（1,96）只在 1031 交完、1032 未交时显示。
                if ((int)$dtx === 1 && (int)$dty === 96) {
                    $hadYang = true;
                    if ($showYang) $out[] = $n;
                    continue;
                }
                $out[] = $n;
                continue;
            }
            if ($id === self::TOULING_LEGACY || $id === 1187) {
                // 只隐藏睡房里原 447/1187 黑衣头领。客栈新挂的「黑衣头领」由 QuestMainlineVis 显隐。
                continue;
            }
            $out[] = $n;
        }
        if (!$hadHeiyi && $showHeiyi) {
            array_unshift($out, array(
                'id' => self::NPC_LEGACY,
                'name' => self::NPC_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadZds && $showZds) {
            array_unshift($out, array(
                'id' => self::ZDS_LEGACY,
                'name' => self::ZDS_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadKe && $showKe) {
            array_unshift($out, array(
                'id' => self::KE_LEGACY,
                'name' => self::KE_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadLuoyi && $showLuoyi) {
            array_unshift($out, array(
                'id' => self::LUOYI_ID,
                'name' => self::LUOYI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadShaonu && $showShaonu) {
            array_unshift($out, array(
                'id' => self::SHAONU_ID,
                'name' => self::SHAONU_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadFangxia && $showFangxia) {
            array_unshift($out, array(
                'id' => self::FANGXIA_ID,
                'name' => self::FANGXIA_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadLangji && $showLangji) {
            array_unshift($out, array(
                'id' => self::LANGJI_ID,
                'name' => self::LANGJI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadXuefa && $showXuefa) {
            array_unshift($out, array(
                'id' => self::XUEFA_ID,
                'name' => self::XUEFA_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadMang && $showMang) {
            array_unshift($out, array(
                'id' => self::MANG_LEGACY,
                'name' => self::MANG_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadXiangqi && $showXiangqi) {
            array_unshift($out, array(
                'id' => self::XIANGQI_LEGACY,
                'name' => self::XIANGQI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadLianxi && $showLianxi) {
            array_unshift($out, array(
                'id' => self::LIANXI_LEGACY,
                'name' => self::LIANXI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadKoudai && $showKoudai) {
            array_unshift($out, array(
                'id' => self::KOUDAI_LEGACY,
                'name' => self::KOUDAI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadQingqing && $showQingqing) {
            array_unshift($out, array(
                'id' => self::QINGQING_LEGACY,
                'name' => self::QINGQING_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadDahan && $showDahan) {
            array_unshift($out, array(
                'id' => self::DAHAN_LEGACY,
                'name' => self::DAHAN_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadJiaoxun && $showJiaoxun) {
            array_unshift($out, array(
                'id' => self::JIAOXUN_LEGACY,
                'name' => self::JIAOXUN_NAME,
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadPopo && $showPopo) {
            array_unshift($out, array(
                'id' => self::POPO_LEGACY,
                'name' => self::POPO_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadMayi && $showMayi) {
            array_unshift($out, array(
                'id' => self::MAYI_LEGACY,
                'name' => self::MAYI_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadMu && $showMu) {
            array_unshift($out, array(
                'id' => self::MU_LEGACY,
                'name' => self::MU_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        if (!$hadYang && $showYang) {
            array_unshift($out, array(
                'id' => self::YANG_LEGACY,
                'name' => self::YANG_NAME,
                'cmd' => 7,
                'color' => 'blue',
                'pos' => 'below_img',
            ));
        }
        class_exists('QuestMainlineVis');
        $out = QuestMainlineVis::apply($out, $pid, $dtx, $dty);
        return self::showWailiuBoy($out, $dtx, $dty);
    }
}
