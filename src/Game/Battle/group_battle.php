<?php
/**
 * 遇怪页文案 + 同场多怪连打（复用 npc_ini 的 怪物1/2/3号 槽位）
 *
 * 注意：怪物2号属性['初始'] 在本工程里被用来存「返回战斗页面 id」（10/130/…），
 * 写 2 号属性时绝不要改动「初始」。
 */

if (!function_exists('gb_encounter_intro')) {

    /** 遇怪页描述（严格按参考抓包；没有抓到的才退回「一只名字～」） */
    function gb_encounter_intro($id, $name)
    {
        $id = (int)$id;
        $name = (string)$name;
        $byId = array(
            90001 => '一只螃蟹～',
            90002 => '一只螃蟹，看起来很厉害的样子～',
            445   => '一只特别大的大螃蟹～',
            90008 => '萌萌的小海龟~',
        );
        if (isset($byId[$id])) {
            return $byId[$id];
        }
        $byName = array(
            '螃蟹' => '一只螃蟹～',
            '洞穴蟹' => '一只螃蟹，看起来很厉害的样子～',
            '【大螃蟹】' => '一只特别大的大螃蟹～',
            '小海龟' => '萌萌的小海龟~',
            '练武弟子' => '正在努力练武的弟子！',
            '护教弟子' => '一队护教的弟子！',
        );
        if (isset($byName[$name])) {
            return $byName[$name];
        }
        return '一只' . $name . '～';
    }

    /** 台词前的说话人。洞穴蟹在参考服里仍写「螃蟹：」 */
    function gb_talk_speaker($id, $name)
    {
        $id = (int)$id;
        if ($id === 90002 || $name === '洞穴蟹') {
            return '螃蟹';
        }
        if ($id === 90032 || $id === 90033 || $id === 90034) {
            return '【梦魇】';
        }
        return $name;
    }

    /** 遇怪图查找名；洞穴蟹用螃蟹那张图，alt 也是「螃蟹」 */
    function gb_img_lookup($id, $name)
    {
        $id = (int)$id;
        if ($id === 90002 || $name === '洞穴蟹') {
            return '螃蟹';
        }
        return $name;
    }

    /** 当前场景里与 $monsterId 相同、可攻击（page=10）的怪数量 */
    function gb_same_count_on_map($wjid, $monsterId)
    {
        include_once __DIR__ . '/../Item/player_view.php';
        if (!class_exists('MapStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MapStore');
}
        $monsterId = (int)$monsterId;
        $pos = explode(',', pv_pos($wjid) . ',');
        $dtx = (int)$pos[0];
        $dty = (int)$pos[1];
        // 冰晶塔普通怪由 gw/bjt.php 动态输出，不在 map_npc 里；按房间配置的只数拉群战
        class_exists('IceTower');
        if ($dtx === IceTower::DTX && isset(IceTower::$ROOM_MOBS[$dty])) {
            return max(1, (int)IceTower::$ROOM_MOBS[$dty][1]);
        }
        // 普通老君炉二层白色火鸟：场上可按最多 3 只掷骰（走进有时 1 只有时 3 只）
        if ($dtx === 98 && $monsterId === 90185) {
            return 3;
        }
        $loc = MapStore::loc($dtx, $dty);
        if (!$loc || empty($loc['npcs']) || !is_array($loc['npcs'])) {
            return 1;
        }
        $n = 0;
        foreach ($loc['npcs'] as $npc) {
            if (!isset($npc['id']) || (int)$npc['id'] !== $monsterId) {
                continue;
            }
            $cmd = isset($npc['cmd']) ? (int)$npc['cmd'] : 10;
            if ($cmd === 10 || $cmd === 18) {
                $n++;
            }
        }
        return $n < 1 ? 1 : $n;
    }

    /** 当前格子上可开战的怪物。宝箱不算进这批，点宝箱仍然单打。 */
    function gb_page_fighters($wjid)
    {
        try {
            include_once __DIR__ . '/../Item/player_view.php';
            if (!class_exists('MapStore', false)) {
                class_exists('MapStore');
            }
            class_exists('NpcStore');
            $pos = explode(',', pv_pos($wjid) . ',');
            $loc = MapStore::loc((int)$pos[0], (int)$pos[1], $wjid);
            if (!$loc || empty($loc['npcs']) || !is_array($loc['npcs'])) {
                return array();
            }
            $npcs = $loc['npcs'];
            // 跟地图同一套显隐。睡房里藏着的旧黑衣头领不能被黑衣大汉的群战拉进来。
            try {
                if (!class_exists('QuestHeiyi', false)) {
                    class_exists('QuestHeiyi');
                }
                if (class_exists('QuestHeiyi', false)) {
                    $npcs = QuestHeiyi::applyToNpcs($npcs, (int)$wjid, (int)$pos[0], (int)$pos[1]);
                }
            } catch (Throwable $e) {
            }
            $chest = class_exists('NpcStore', false) ? (int)NpcStore::CARGO_CHEST : 90020;
            $ids = array();
            foreach ($npcs as $npc) {
                $id = isset($npc['id']) ? (int)$npc['id'] : 0;
                $cmd = isset($npc['cmd']) ? (int)$npc['cmd'] : 10;
                $name = isset($npc['name']) ? (string)$npc['name'] : '';
                if ($id <= 0 || $id === $chest || ($cmd !== 10 && $cmd !== 18)) {
                    continue;
                }
                // 主线单挑和区域 Boss 不进这批。否则大雁塔门口打狐妖女会把千面塔妖拉进来。
                if (gb_pack_excluded($id, $name)) {
                    continue;
                }
                if (class_exists('NpcStore', false) && NpcStore::combat($id) === null) {
                    continue;
                }
                $ids[] = $id;
            }
            return $ids;
        } catch (Throwable $e) {
            return array();
        }
    }

    /** 主线单挑、区域 Boss 单独打，也不做别人的陪打。 */
    function gb_pack_excluded($id, $name = '')
    {
        $id = (int)$id;
        if (in_array($id, array(703, 709, 710, 31130, 31131, 31132, 31133), true)) {
            return true;
        }
        $name = (string)$name;
        return $name !== '' && strpos($name, '杀死') !== false;
    }

    /** 这一场要打的怪物。点中的在最前，其余从本页怪物里抽，不够就重复本页上的。 */
    function gb_companion_ids($clicked, $fighters, $count)
    {
        $clicked = (int)$clicked;
        $count = (int)$count;
        if ($count < 1) {
            $count = 1;
        }
        if ($count === 1) {
            return array($clicked);
        }
        $source = array();
        foreach ($fighters as $id) {
            $id = (int)$id;
            if ($id > 0) {
                $source[] = $id;
            }
        }
        if (!$source) {
            $source = array_fill(0, $count, $clicked);
        }
        $pool = array();
        $skipped = false;
        foreach ($source as $id) {
            if (!$skipped && $id === $clicked) {
                $skipped = true;
                continue;
            }
            $pool[] = $id;
        }
        shuffle($pool);
        $picked = array($clicked);
        while (count($picked) < $count && $pool) {
            $picked[] = array_shift($pool);
        }
        while (count($picked) < $count) {
            $picked[] = (int)$source[array_rand($source)];
        }
        return $picked;
    }

    /**
     * 连打只数。参考抓包没有明确几率，取能被玩家感觉到、又不是几乎每次都群殴的值：
     * 场上 1 只：必打 1；
     * 场上 2 只：50% 打 1，50% 打 2；
     * 场上 3 只及以上（最多拉 3 只）：40% 打 1，35% 打 2，25% 打 3。
     */
    function gb_roll_count($available)
    {
        $available = (int)$available;
        if ($available <= 1) {
            return 1;
        }
        if ($available === 2) {
            return (mt_rand(1, 100) <= 50) ? 1 : 2;
        }
        $r = mt_rand(1, 100);
        if ($r <= 40) {
            return 1;
        }
        if ($r <= 75) {
            return 2;
        }
        return 3;
    }

    /** 把 $row 写成战斗槽位属性（不写「初始」） */
    include_once __DIR__ . '/combat/DamageCalculator.php';
    function gb_attr_from_row($row, $id = 0)
    {
        $hp = isset($row['hp']) ? $row['hp'] : 0;
        $maxhp = (isset($row['maxhp']) && $row['maxhp'] !== '' && $row['maxhp'] !== null) ? $row['maxhp'] : $hp;
        $mp = isset($row['mp']) ? $row['mp'] : 0;
        $name = isset($row['name']) ? $row['name'] : '';
        if ($id <= 0 && isset($row['id'])) {
            $id = (int)$row['id'];
        }
        $jingang = 0;
        if (function_exists('combat_detect_jingang_flag')) {
            $jingang = combat_detect_jingang_flag($id, $name);
        } elseif ($name !== '' && strpos((string)$name, '[金刚]') !== false) {
            $jingang = 1;
        }
        $atk = isset($row['atk']) ? $row['atk'] : 0;
        return array(
            'hp' => $hp,
            'maxhp' => $maxhp,
            'mp' => $mp,
            '等级' => isset($row['lv']) ? $row['lv'] : 0,
            '名称' => $name,
            '攻击' => $atk,
            'max攻击' => $atk,
            '魔攻' => isset($row['matk']) ? $row['matk'] : 0,
            'max魔攻' => isset($row['matk']) ? $row['matk'] : 0,
            '防御' => isset($row['def']) ? $row['def'] : 0,
            'max防御' => isset($row['def']) ? $row['def'] : 0,
            '魔防' => isset($row['mdef']) ? $row['mdef'] : 0,
            '冰攻' => isset($row['ice_atk']) ? $row['ice_atk'] : 0,
            '火攻' => isset($row['fire_atk']) ? $row['fire_atk'] : 0,
            '雷攻' => isset($row['thunder_atk']) ? $row['thunder_atk'] : 0,
            '冰防' => isset($row['ice_def']) ? $row['ice_def'] : 0,
            '火防' => isset($row['fire_def']) ? $row['fire_def'] : 0,
            '雷防' => isset($row['thunder_def']) ? $row['thunder_def'] : 0,
            '自愈' => isset($row['self_heal']) ? $row['self_heal'] : 0,
            '独立攻击' => isset($row['ind_atk']) ? $row['ind_atk'] : 0,
            '独立防御' => isset($row['ind_def']) ? $row['ind_def'] : 0,
            '暴击' => isset($row['crit']) ? $row['crit'] : 0,
            '命中' => isset($row['hit']) ? $row['hit'] : 0,
            '闪避' => isset($row['dodge']) ? $row['dodge'] : 0,
            '抗暴' => isset($row['crit_resist']) ? $row['crit_resist'] : 0,
            '抗晕' => isset($row['stun_resist']) ? $row['stun_resist'] : (isset($row['抗晕']) ? $row['抗晕'] : 0),
            '金刚' => $jingang,
        );
    }

    /** 按当前怪物编号回写自愈/独立攻击/独立防御，避免上一场（如武财神）残留把本场伤害吃掉或打出天价独立伤。不改 hp。 */
    function gb_sync_indie_heal($iniFile)
    {
        if (!$iniFile) {
            return;
        }
        for ($i = 1; $i <= 3; $i++) {
            $id = (int)$iniFile->getItem('怪物编号', $i . '号');
            if ($id <= 0) {
                $iniFile->updItem('怪物' . $i . '号属性', array(
                    '自愈' => '0', '独立攻击' => '0', '独立防御' => '0',
                    '金刚' => '0', '抗晕' => '0',
                ));
                continue;
            }
            $row = NpcStore::combat($id);
            $heal = (isset($row) && isset($row['self_heal'])) ? $row['self_heal'] : 0;
            $iatk = (isset($row) && isset($row['ind_atk'])) ? $row['ind_atk'] : 0;
            $idef = (isset($row) && isset($row['ind_def'])) ? $row['ind_def'] : 0;
            $name = (isset($row) && isset($row['name'])) ? $row['name'] : '';
            $jg = 0;
            if (function_exists('combat_detect_jingang_flag')) {
                $jg = combat_detect_jingang_flag($id, $name);
            } elseif ($name !== '' && strpos((string)$name, '[金刚]') !== false) {
                $jg = 1;
            }
            $anti = (isset($row) && isset($row['stun_resist'])) ? $row['stun_resist'] : 0;
            $section = '怪物' . $i . '号属性';
            $sync = array(
                '自愈' => $heal, '独立攻击' => $iatk, '独立防御' => $idef,
                '金刚' => $jg, '抗晕' => $anti,
            );
            $tuned = NpcStore::isTunedMonster($id);
            if (is_array($row) && ($id === NpcStore::TUTORIAL_PIRATE || $id === NpcStore::CARGO_CHEST || $tuned)) {
                // 海贼用原来的攻防。？宝箱和早期怪用压低后的攻防。当前血量不往上加。
                foreach (array(
                    '攻击' => 'atk', 'max攻击' => 'atk', '魔攻' => 'matk', 'max魔攻' => 'matk',
                    '防御' => 'def', 'max防御' => 'def', '魔防' => 'mdef',
                    '冰攻' => 'ice_atk', '火攻' => 'fire_atk', '雷攻' => 'thunder_atk',
                    '冰防' => 'ice_def', '火防' => 'fire_def', '雷防' => 'thunder_def',
                ) as $field => $stat) {
                    if (array_key_exists($stat, $row)) {
                        $sync[$field] = $row[$stat];
                    }
                }
                if (($id === NpcStore::CARGO_CHEST || $tuned) && isset($row['maxhp'])) {
                    $cached = $iniFile->getCategory($section);
                    if (!is_array($cached)) {
                        $cached = array();
                    }
                    $sync['maxhp'] = $row['maxhp'];
                    if (isset($cached['hp']) && is_numeric($cached['hp']) && $cached['hp'] > $row['maxhp']) {
                        $sync['hp'] = $row['maxhp'];
                    }
                }
            }
            $iniFile->updItem($section, $sync);
        }
    }

    /** 开场写入 2/3 号槽（1 号已由调用方写入）。本页有两只以上就从这些怪里抽，官方指定阵容优先。 */
    function gb_init_companions($iniFile, $monsterId, $wjid)
    {
        $monsterId = (int)$monsterId;
        $blank = array(
            'hp' => '0', 'maxhp' => '0', 'mp' => '0', '等级' => '0', '攻击' => '0', 'max攻击' => '0', '魔攻' => '0',
            '防御' => '0', 'max防御' => '0', '魔防' => '0', '冰攻' => '0', '火攻' => '0', '雷攻' => '0',
            '冰防' => '0', '火防' => '0', '雷防' => '0',
            '自愈' => '0', '独立攻击' => '0', '独立防御' => '0',
            '暴击' => '0', '命中' => '0', '闪避' => '0', '抗暴' => '0', '抗晕' => '0', '金刚' => '0',
        );
        $iniFile->updItem('怪物编号', array('2号' => '0', '3号' => '0'));
        $iniFile->updItem('怪物2号属性', $blank);
        $iniFile->updItem('怪物3号属性', $blank);

        $available = gb_same_count_on_map($wjid, $monsterId);
        $fighters = gb_page_fighters($wjid);
        if (gb_pack_excluded($monsterId)) {
            $available = 1;
            $fighters = array($monsterId);
        } elseif (in_array($monsterId, $fighters, true) && count($fighters) > $available) {
            $available = count($fighters);
        }
        $count = gb_roll_count($available);
        if (!empty($GLOBALS['gb_force_count'])) {
            $count = (int)$GLOBALS['gb_force_count'];
            unset($GLOBALS['gb_force_count']);
        }
        // 连环洞困难【豹妖头领】官方开战带两只巡逻豹妖
        if ($monsterId === 90199 && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90194, 90194);
            $count = 3;
        }
        // 通天水府普通【倚海龙王】官方开战：Boss 在前，后两格冰鳞护卫、鲷鱼巡守
        if ($monsterId === 90135 && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90130, 90131);
            $count = 3;
        }
        // 枉死城普通 Boss 官方开战：Boss + 两只怨魂(160688)
        if (in_array($monsterId, array(90081, 90082, 90083), true) && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90203, 90203);
            $count = 3;
        }
        // 枉死城困难 Boss 官方开战：Boss + 两只 223037 的怨魂（本轮未见单独查看）
        if (in_array($monsterId, array(90084, 90085, 90086), true) && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90204, 90204);
            $count = 3;
        }
        // 白骨陵墓：【食尸鬼】单只；其余五只官方是两只腐尸鬼在前、Boss 在后。现先按 Boss 在前 + 两只腐尸鬼。
        if (in_array($monsterId, array(90072, 90073, 90074, 90075, 90076), true) && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90205, 90205);
            $count = 3;
        }
        // 波月洞【巡逻妖将】官方开战：Boss 在前，后两格巡逻小妖
        if ($monsterId === 90093 && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90206, 90206);
            $count = 3;
        }
        // 小雷音寺普通【黄眉大王】官方开战：黄眉带两只邪僧
        if ($monsterId === 90172 && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90218, 90218);
            $count = 3;
        }
        // 米山【拳大之鸡】/【羽鸡仙】官方带一只巡逻天兵
        if ($monsterId === 90224 && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90222);
            $count = 2;
        }
        // 米山其余 Boss、面山全部 Boss 官方带两只巡逻天兵
        if (in_array($monsterId, array(90225, 90226, 90227, 90228, 90229, 90230, 90231, 90232, 90233, 90234, 90235), true) && empty($GLOBALS['gb_force_mids'])) {
            $GLOBALS['gb_force_mids'] = array(90222, 90222);
            $count = 3;
        }
        if (class_exists('FubenAlign') && method_exists('FubenAlign', 'maybeCostBajiaoGu')) {
            $__bone = FubenAlign::maybeCostBajiaoGu(isset($wjid) ? $wjid : 0, $monsterId);
            if ($__bone !== '') $GLOBALS['fb_pre_fight_line'] = $__bone;
        }
        // VIP 练级区刷新开战：官方实录为 1 或 3 只（未见 2 只）。
        // 仅当本请求由 ruyi_vip_refresh 打了标记时覆盖；点名进入不标记，仍按地图计数（该区为 1）。
        if (!class_exists('VipLjZone', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('VipLjZone');
        }
        if (class_exists('VipLjZone', false) && method_exists('VipLjZone', 'takeRefreshPack')) {
            $vipPack = (int)VipLjZone::takeRefreshPack();
            if ($vipPack === 1 || $vipPack === 3) {
                $count = $vipPack;
            }
        }
        if ($count >= 2 && empty($GLOBALS['gb_force_mids'])) {
            $pack = gb_companion_ids($monsterId, $fighters, $count);
            $GLOBALS['gb_force_mids'] = array_slice($pack, 1);
        }
        if ($count < 2) {
            return $count;
        }
        $row = NpcStore::combat($monsterId);
        if ($row === null) {
            return 1;
        }
        $attr = gb_attr_from_row($row, $monsterId);
        $forceMids = array();
        if (!empty($GLOBALS['gb_force_mids']) && is_array($GLOBALS['gb_force_mids'])) {
            $forceMids = $GLOBALS['gb_force_mids'];
            unset($GLOBALS['gb_force_mids']);
        }
        for ($i = 2; $i <= $count; $i++) {
            $slotId = $monsterId;
            if (isset($forceMids[$i - 2])) {
                $slotId = (int)$forceMids[$i - 2];
                $slotRow = NpcStore::combat($slotId);
                $slotAttr = ($slotRow !== null) ? gb_attr_from_row($slotRow, $slotId) : $attr;
            } else {
                $slotAttr = $attr;
            }
            $iniFile->updItem('怪物编号', array($i . '号' => $slotId));
            $iniFile->updItem('怪物' . $i . '号属性', $slotAttr);
        }
        return $count;
    }

    /** 读取 1/2/3 号仍在场的槽（id>0）。含已死去但本回合刚打死的由调用方决定。 */
    function gb_slots($iniFile)
    {
        $out = array();
        for ($i = 1; $i <= 3; $i++) {
            $id = (int)$iniFile->getItem('怪物编号', $i . '号');
            if ($id <= 0) {
                continue;
            }
            $attr = $iniFile->getCategory('怪物' . $i . '号属性');
            $hp = isset($attr['hp']) ? (int)$attr['hp'] : 0;
            $out[$i] = array('id' => $id, 'hp' => $hp, 'attr' => $attr);
        }
        return $out;
    }

    function gb_first_living($slots)
    {
        foreach ($slots as $i => $s) {
            if ((int)$s['hp'] > 0) {
                return (int)$i;
            }
        }
        return 0;
    }

    function gb_living_ids($slots)
    {
        $ids = array();
        foreach ($slots as $s) {
            if ((int)$s['hp'] > 0) {
                $ids[] = (int)$s['id'];
            }
        }
        return $ids;
    }

    /**
     * 战斗页 HP 行。还活着的怪当前血用逗号隔开。
     * 本回合掉了血的，在当前血后面写上扣掉的数量：HP:249635680-15902687。
     */
    function gb_hp_line($slots, $dmgMap, $petDmg, $isRound, $petTarget = 1)
    {
        $parts = array();
        if (!is_array($dmgMap)) {
            $dmgMap = array();
        }
        foreach ($slots as $i => $s) {
            $hp = 0.0;
            if (isset($s['attr']['hp'])) {
                $hp = (float)$s['attr']['hp'];
            } elseif (isset($s['hp'])) {
                $hp = (float)$s['hp'];
            }
            if ($hp < 0) {
                $hp = 0;
            }
            $loss = isset($dmgMap[$i]) ? (float)$dmgMap[$i] : 0;
            if ($isRound && (int)$i === (int)$petTarget && (float)$petDmg > 0) {
                $loss += (float)$petDmg;
            }
            if ($hp <= 0 && $loss <= 0) {
                continue;
            }
            $text = sprintf('%.0f', $hp);
            if ($loss > 0) {
                $text .= '-' . sprintf('%.0f', $loss);
            }
            $parts[] = $text;
        }
        if (!$parts) {
            return 'HP:0';
        }
        return 'HP:' . implode(',', $parts);
    }

    function gb_all_dead($slots)
    {
        if (!$slots) {
            return true;
        }
        foreach ($slots as $s) {
            if ((int)$s['hp'] > 0) {
                return false;
            }
        }
        return true;
    }

    /**
     * 群攻时把场上尚未拉进本场的同名怪补进空槽（最多 3 只）。
     * 不改 怪物2号属性['初始']。世界 BOSS 和 PK 不拉怪。
     */
    function gb_fill_aoe_companions($iniFile, $wjid)
    {
        $yymid = (int)$iniFile->getItem('怪物2号属性', '初始');
        if ($yymid == 130 || $yymid == 389 || $yymid == 522) {
            return 0;
        }
        $slots = gb_slots($iniFile);
        $filled = 0;
        $monsterId = 0;
        for ($i = 1; $i <= 3; $i++) {
            if (isset($slots[$i]) && (int)$slots[$i]['id'] > 0) {
                $filled++;
                if ($monsterId <= 0) {
                    $monsterId = (int)$slots[$i]['id'];
                }
            }
        }
        if ($monsterId <= 0) {
            $monsterId = (int)$iniFile->getItem('怪物编号', '1号');
        }
        if ($monsterId <= 0) {
            return 0;
        }
        $want = gb_same_count_on_map($wjid, $monsterId);
        if ($want > 3) {
            $want = 3;
        }
        if ($filled >= $want) {
            return 0;
        }
        $row = NpcStore::combat($monsterId);
        if ($row === null) {
            return 0;
        }
        $attr = gb_attr_from_row($row, $monsterId);
        $added = 0;
        for ($i = 1; $i <= 3 && $filled < $want; $i++) {
            $id = (int)$iniFile->getItem('怪物编号', $i . '号');
            if ($id > 0) {
                continue;
            }
            $iniFile->updItem('怪物编号', array($i . '号' => $monsterId));
            $iniFile->updItem('怪物' . $i . '号属性', $attr);
            $filled++;
            $added++;
        }
        return $added;
    }
}
