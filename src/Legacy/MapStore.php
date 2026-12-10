<?php
/** Phase D：地图/NPC 读取（DB），返回与旧 data/*.php 相同结构的数组 */
class_exists('MapExitRepair');

class MapStore
{
    private static $cache = array();

    public static function forgetZone($dtx)
    {
        $dtx = (int)$dtx;
        foreach (array_keys(self::$cache) as $k) {
            if (strpos($k, $dtx . ',') === 0) unset(self::$cache[$k]);
        }
    }

    public static function hasZone($dtx)
    {
        MapExitRepair::ensure();
        // 天宫补丁只在天宫区域执行，避免每次走路/刷景都跑 ensureHouse 和物品扫描
        if ((int)$dtx === 23) {
            class_exists('TiangongMap');
            if (class_exists('TiangongMap', false)) TiangongMap::ensure();
        }
        $st = ItemDb::conn()->prepare("SELECT 1 FROM map_zone WHERE dtx=?");
        $st->bind_param('i', $dtx); $st->execute(); $r = $st->get_result()->fetch_row(); $st->close();
        if ($r) return true;
        class_exists('FubenAlignNeed');
        if (class_exists('FubenAlignNeed', false) && FubenAlignNeed::hasVirtualZone($dtx)) return true;
        return false;
    }

    /** 某地点；不存在返回 null。$pid 用于过滤“当天已击杀”的限次怪物（缺省取全局 $wjid） */
    public static function loc($dtx, $dty, $pid = 0)
    {
        MapExitRepair::ensure();
        if (!class_exists('QuestHeiyi', false)) {
            class_exists('QuestHeiyi');
        }
        if (class_exists('QuestHeiyi', false)) {
            QuestHeiyi::ensureWailiuBoy();
        }
        if (!class_exists('MapNpcTrim', false)) {
            class_exists('MapNpcTrim');
        }
        if (class_exists('MapNpcTrim', false)) {
            MapNpcTrim::ensure();
        }
        class_exists('DbSlim');
        if (class_exists('DbSlim', false)) {
            DbSlim::ensure();
        }
        // 天宫补丁只在天宫区域执行，避免每次走路/刷景都跑 ensureHouse 和物品扫描
        if ((int)$dtx === 23) {
            class_exists('TiangongMap');
            if (class_exists('TiangongMap', false)) TiangongMap::ensure();
        }
        $dtx = (int)$dtx; $dty = (int)$dty;
        $pid = (int)$pid;
        if ($pid <= 0 && isset($GLOBALS['wjid'])) $pid = (int)$GLOBALS['wjid'];
        // 缓存必须带上玩家：副本“当天击杀后消失”的状态是按玩家区分的
        $k = "$dtx,$dty,$pid";
        if (array_key_exists($k, self::$cache)) return self::$cache[$k];
        if ($dtx === 96) {
            return self::$cache[$k] = array(
                'name' => 'vip练级专区(危)',
                'desc' => '这里是如意特权的练级专区。',
                'exits' => array(),
            );
        }
        $db = ItemDb::conn();
        $st = $db->prepare("SELECT name,descr,monster_inc,include_before,body FROM map_loc WHERE dtx=? AND dty=?");
        $st->bind_param('ii', $dtx, $dty); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close();
        // 演武斗法图、四圣试真心等整图由代码生成，map_loc 没有行。
        // 这里若直接返回 null，后面的首领挂载走不到，场景上就没有任务怪。
        if (!$r) {
            class_exists('FubenAlignNeed');
            if (!class_exists('FubenAlignNeed', false) || !FubenAlignNeed::hasVirtualZone($dtx)) {
                return self::$cache[$k] = null;
            }
            $loc = array('name' => '', 'exits' => array());
            $npcs = array();
            $r = null;
        } else {
        $loc = array('name' => $r['name'], 'exits' => array());
        // 冰晶塔 dty=15：原版 bjt.php 明确显示为「黑暗角落」，数据库转换时误写成「塔沿」。
        // 仅修正这一处地点标题，不改地图出口、正文或任何副本数据。
        if ($dtx === 49 && $dty === 15) $loc['name'] = '黑暗角落';
        if ($r['descr'] !== null) $loc['desc'] = $r['descr'];
        if ($r['monster_inc'] !== null) $loc['gw'] = $r['monster_inc'];
        if (!empty($r['body'])) $loc['body'] = json_decode($r['body'], true);
        if ($r['include_before'] !== null) $loc['include_before'] = $r['include_before'];
        $st = $db->prepare("SELECT dir,name,label,to_dtx,to_dty FROM map_exit WHERE dtx=? AND dty=? ORDER BY seq, FIELD(dir,'up','down','left','right')");
        $st->bind_param('ii', $dtx, $dty); $st->execute(); $res = $st->get_result();
        while ($x = $res->fetch_assoc()) {
            $e = array('name' => $x['name']);
            if ($x['label'] !== null) $e['label'] = $x['label'];
            if ($x['to_dty'] !== null) $e['dty'] = (int)$x['to_dty'];
            if ($x['to_dtx'] !== null) $e['dtx'] = (int)$x['to_dtx'];
            $loc['exits'][$x['dir']] = $e;
        }
        $st->close();
        $st = $db->prepare("SELECT n.legacy_id,n.name,n.page,n.color,n.promo_icon,m.pos FROM map_npc m JOIN npc_def n ON n.id=m.npc_id WHERE m.dtx=? AND m.dty=? ORDER BY m.seq");
        if (!$st) {
            $st = $db->prepare("SELECT n.legacy_id,n.name,n.page,n.color,m.pos FROM map_npc m JOIN npc_def n ON n.id=m.npc_id WHERE m.dtx=? AND m.dty=? ORDER BY m.seq");
        }
        $st->bind_param('ii', $dtx, $dty); $st->execute(); $res = $st->get_result(); $npcs = array();
        while ($n = $res->fetch_assoc()) $npcs[] = array('id' => (int)$n['legacy_id'], 'name' => $n['name'], 'cmd' => (int)$n['page'], 'color' => $n['color'], 'pos' => $n['pos'], 'promo_icon' => isset($n['promo_icon']) ? $n['promo_icon'] : '');
        $st->close();
        }

        // 084：姻缘考验房【拾得】【寒山】当天被打死后从地图消失，次日 00:00:00 自动刷新出现
        if ($npcs) {
            $__ybPid = (int)$pid;
            if ($__ybPid <= 0 && isset($GLOBALS['wjid'])) $__ybPid = (int)$GLOBALS['wjid'];
            if ($__ybPid > 0) {
                foreach ($npcs as $__i => $__npcRow) {
                    if (YinyuanBoss::isBoss($__npcRow['id']) && YinyuanBoss::doneToday($__ybPid, $__npcRow['id'])) unset($npcs[$__i]);
                }
                $npcs = array_values($npcs);
            }
        }

        // 武财神试炼场：当日已击杀的层，守卫当天从地图消失（次日 00:00:00 刷新）
        if ($npcs && (int)$dtx === 95) {
            $__wcsPid = (int)$pid;
            if ($__wcsPid <= 0 && isset($GLOBALS['wjid'])) $__wcsPid = (int)$GLOBALS['wjid'];
            if ($__wcsPid > 0) {
                class_exists('WucaiTrial');
                $__wcsFloor = (int)$dty + 1;
                foreach ($npcs as $__i => $__npcRow) {
                    if (WucaiTrial::isTowerNpc($__npcRow['id']) && $__wcsFloor <= WucaiTrial::todayMax($__wcsPid)) unset($npcs[$__i]);
                }
                $npcs = array_values($npcs);
            }
        }
        // 新版国家系统：建国后，玄武大街【如意传送门】下方、【如意特权大使】上方出现国家领地入口。
        if ((int)$dtx === 1 && (int)$dty === 1 && $pid > 0) {
            class_exists('CountrySystem');
            if (CountrySystem::hasPortal($pid)) {
                $__hasPortalNpc = false;
                foreach ($npcs as $__pn) {
                    if ((int)$__pn['id'] === 1330) { $__hasPortalNpc = true; break; }
                }
                if (!$__hasPortalNpc) {
                    $__portal = array('id' => 1330, 'name' => '【国家领地入口】', 'cmd' => 7, 'color' => '#7a3b00', 'pos' => 'after_name', 'promo_icon' => '');
                    if (count($npcs) >= 2) array_splice($npcs, 2, 0, array($__portal));
                    else $npcs[] = $__portal;
                }
            }
        }
        if ($npcs) $loc['npcs'] = $npcs;

        // 长安兵马俑坑入口原来没有目的地，点了进不去。落到兵马俑坑(1,1)。
        if ($dtx === 1 && $dty === 93 && isset($loc['exits']) && is_array($loc['exits'])) {
            foreach ($loc['exits'] as $__dir => $__ex) {
                if (!is_array($__ex)) continue;
                $__nm = isset($__ex['name']) ? (string)$__ex['name'] : '';
                if (strpos($__nm, '兵马') === false) continue;
                if (!empty($__ex['dtx'])) continue;
                $loc['exits'][$__dir]['name'] = '兵马俑坑(1,1)';
                $loc['exits'][$__dir]['dtx'] = 19;
                $loc['exits'][$__dir]['dty'] = 11;
            }
        }
        // 【兵马大元帅】在兵马俑坑(4,4)。地图上没有时补上，才能打到玄铁令。
        $__bmyMarshal = ($dtx === 19 && ($dty === 44 || (isset($loc['name']) && strpos((string)$loc['name'], '(4,4)') !== false)));
        if ($__bmyMarshal) {
            $__hasMarshal = false;
            $__bmyNpcs = isset($loc['npcs']) ? $loc['npcs'] : array();
            foreach ($__bmyNpcs as $__bn) {
                if ((int)$__bn['id'] === 31131) { $__hasMarshal = true; break; }
            }
            if (!$__hasMarshal) {
                $__bmyNpcs[] = array('id' => 31131, 'name' => '【兵马大元帅】', 'cmd' => 10, 'color' => 'red', 'pos' => 'after_name', 'promo_icon' => '');
                $loc['npcs'] = $__bmyNpcs;
            }
        }

        // 雪山迷宫(7，9) 进入冰晶塔（dtx=49,dty=0 塔阶）；塔阶可返回迷宫。
        // scene_enter：由 MapRenderer 在地图图后、怪物列表前单独画链接，不进「请选择出口」。
        if ($dtx === 44 && $dty === 179) {
            if (!isset($loc['exits']['out'])) {
                $loc['exits']['out'] = array(
                    'name' => '进入【冰晶塔】',
                    'label' => '进入【冰晶塔】',
                    'dtx' => 49,
                    'dty' => 1,
                    'scene_enter' => 1,
                );
            }
        }
        if ($dtx === 49 && $dty === 0) {
            if (!isset($loc['exits']['out'])) {
                $loc['exits']['out'] = array(
                    'name' => '进入雪山迷宫',
                    'label' => '进入雪山迷宫',
                    'dtx' => 44,
                    'dty' => 179,
                );
            }
        }

        // 79转职：冰晶塔改为数据库地图后补梦魇(冰)/筋斗云
        class_exists('Zhuanzhi79');
        class_exists('Zhuanzhi109');
        $npcs = Zhuanzhi79::attachSceneNpcs(isset($loc['npcs']) ? $loc['npcs'] : array(), $dtx, $dty);
        $npcs = Zhuanzhi109::attachSceneNpcs($npcs, $dtx, $dty);
        if ($npcs) $loc['npcs'] = $npcs;
        else unset($loc['npcs']);

        // 冰晶塔：BOSS 未激活或当天已击杀时从地图消失（每天 00:00:00 刷新）
        if (!empty($loc['npcs']) && (int)$dtx === 49) {
            $__icePid = (int)$pid;
            if ($__icePid <= 0 && isset($GLOBALS['wjid'])) $__icePid = (int)$GLOBALS['wjid'];
            if ($__icePid > 0) {
                class_exists('IceTower');
                foreach ($loc['npcs'] as $__i => $__npcRow) {
                    if (IceTower::isBoss($__npcRow['id']) && !IceTower::bossVisible($__icePid, $__npcRow['id'])) unset($loc['npcs'][$__i]);
                }
                $loc['npcs'] = array_values($loc['npcs']);
                if (!$loc['npcs']) unset($loc['npcs']);
            }
        }
        // 副本对齐：官方风味、BOSS 显隐（不改 excel 场景名）
        // 普通长安/渔村/接引殿等不在目录中的格子不装入 FubenAlign。
        $__fbNeed = false;
        class_exists('FubenAlignNeed');
        if (class_exists('FubenAlignNeed', false)) {
            $__fbNeed = FubenAlignNeed::needsCatalog($dtx, $dty);
        } else {
            $__fbNeed = true;
        }
        $__fbPid = (int)$pid;
        if ($__fbPid <= 0 && isset($GLOBALS['wjid'])) $__fbPid = (int)$GLOBALS['wjid'];
        $__fbFlavor = '';
        if ($__fbNeed) {
            class_exists('FubenAlign');
            $__fbFlavor = FubenAlign::flavor($dtx, $dty);
        }
        if ($__fbFlavor !== '') $loc['desc'] = $__fbFlavor;
        if ($dtx === 49 && $__fbPid > 0) {
            class_exists('IceTower');
            $npcs2 = isset($loc['npcs']) ? $loc['npcs'] : array();
            $npcs2 = IceTower::attachBosses($npcs2, $dty, $__fbPid);
            if ($npcs2) $loc['npcs'] = $npcs2;
        }
        if ($__fbNeed && $__fbPid > 0 && class_exists('FubenAlign', false)) {
            $npcs3 = isset($loc['npcs']) ? $loc['npcs'] : array();
            $npcs3 = FubenAlign::attachBosses($npcs3, $dtx, $dty, $__fbPid);
            if (method_exists('FubenAlign', 'attachMobs')) {
                $npcs3 = FubenAlign::attachMobs($npcs3, $dtx, $dty, $__fbPid);
            }
            if (method_exists('FubenAlign', 'attachExtraNpcs')) {
                $npcs3 = FubenAlign::attachExtraNpcs($npcs3, $dtx, $dty, $__fbPid);
            }
            if ($npcs3) $loc['npcs'] = $npcs3;
        }
        // 池塘边「进入【变异竹林】」：落地格官方未记录，按连通推断落到入口枢纽紫竹径(dty=1)
        if ($dtx === 45 && $dty === 0 && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【变异竹林】',
                'label' => '进入【变异竹林】',
                'dtx' => 45,
                'dty' => 1,
                'scene_enter' => 1,
            );
        }
        // 白骨陵墓：大墓室进入内场第一间墓室
        if ($dtx === 46 && $dty === 0 && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【白骨陵墓】',
                'label' => '进入【白骨陵墓】',
                'dtx' => 46,
                'dty' => 1,
                'scene_enter' => 1,
            );
        }
        // 波月洞：金塔进入内场洞门
        if ($dtx === 25 && $dty === 26 && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【波月洞】',
                'label' => '进入【波月洞】',
                'dtx' => 50,
                'dty' => 0,
                'scene_enter' => 1,
            );
        }
        // 水帘：照海亭进入山洞
        if ($dtx === 24 && $dty === 22 && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【水帘洞天】',
                'label' => '进入【水帘洞天】',
                'dtx' => 24,
                'dty' => 26,
                'scene_enter' => 1,
            );
        }
        if ($dtx === 24 && ($dty === 18 || $dty === 24) && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【水帘洞天】',
                'label' => '【进入副本】',
                'dtx' => 24,
                'dty' => 26,
                'scene_enter' => 1,
            );
        }
        // 金兜山(3，4) 进入碎石阵
        if ($dtx === 54 && $dty === 1 && !isset($loc['exits']['in'])) {
            $loc['exits']['in'] = array(
                'name' => '进入【金兜洞】',
                'label' => '进入【金兜洞】',
                'dtx' => 53,
                'dty' => 0,
                'scene_enter' => 1,
            );
        }
        // 塔阶枢纽：官方下:冰风谷（另保留返回雪山迷宫在 dty=0）
        if ($dtx === 49 && $dty === 1 && !isset($loc['exits']['icewind'])) {
            $loc['exits']['icewind'] = array(
                'name' => '冰风谷',
                'label' => '冰风谷',
                'dtx' => 43,
                'dty' => 1,
            );
            // 官方枢纽「下:冰风谷」。若原下仍是塔阶，改挂到冰风谷，dty=0 仍可回到下层塔阶。
            if (isset($loc['exits']['down'])) {
                $loc['exits']['down'] = array(
                    'name' => '冰风谷',
                    'label' => '冰风谷',
                    'dtx' => 43,
                    'dty' => 0,
                );
            }
        }

        return self::$cache[$k] = $loc;
    }

    /** 某区域全部地点（dty => loc），供查看地图页 */
    public static function zone($dtx)
    {
        $st = ItemDb::conn()->prepare("SELECT dty FROM map_loc WHERE dtx=? ORDER BY dty");
        $st->bind_param('i', $dtx); $st->execute(); $res = $st->get_result(); $o = array();
        while ($r = $res->fetch_row()) $o[(int)$r[0]] = self::loc($dtx, $r[0]);
        $st->close();
        return $o;
    }
}
