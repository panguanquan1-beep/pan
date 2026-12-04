<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/**
 * 统一战斗计算核心（2026-11-26 重构）
 *
 * 阶段顺序：
 *   A 读属性 → B 命中 → C 技能倍与生命百分比 → D 独立穿透
 *   → E 物理减伤+等级压制 → F 线性元素乘区
 *   → G PreCrit = max(0, ElemPart + Pierce + HpPart + ExtraFlat)
 *   → H 暴击 ×2 → I 金刚 → J 由写血入口做自愈/吸血/死亡
 *
 * 物理读攻击上限，法术读魔攻上限，都减同一物理防御。没有魔防，不算反伤。
 * 参数全部来自 FormulaConfig.php / SkillConfig.php，禁止在入口散落魔法数。
 * 大数用浮点，写回 sprintf('%.0f')，禁止 (int) / PHP_INT_MAX 截断生命与伤害。
 */

if (!function_exists('combat_attr')) {

    function combat_attr_config() {
        static $cfg = null;
        if ($cfg === null) {
            $f = __DIR__ . '/AttrConfig.php';
            $cfg = (is_file($f) || (class_exists('DbIniStore', false) && DbIniStore::isFile($f))) ? include $f : array();
            if (!is_array($cfg)) $cfg = array();
        }
        return $cfg;
    }

    function combat_formula_config() {
        static $cfg = null;
        if ($cfg === null) {
            $f = __DIR__ . '/FormulaConfig.php';
            $cfg = is_file($f) ? include $f : array();
            if (!is_array($cfg)) $cfg = array();
        }
        return $cfg;
    }

    function combat_formula_param($key, $default = 0) {
        $cfg = combat_formula_config();
        if (isset($cfg[$key])) return $cfg[$key];
        return $default;
    }

    function combat_skill_config() {
        static $cfg = null;
        if ($cfg === null) {
            $f = __DIR__ . '/SkillConfig.php';
            $cfg = is_file($f) ? include $f : array();
            if (!is_array($cfg)) $cfg = array();
        }
        return $cfg;
    }

    function combat_official_skill($skillId) {
        $cfg = combat_skill_config();
        $id = (int)$skillId;
        if (isset($cfg['skills'][$id])) return $cfg['skills'][$id];
        return null;
    }

    function combat_official_base_mul($skillId) {
        $d = combat_official_skill($skillId);
        if ($d && isset($d['base_mul'])) return (float)$d['base_mul'];
        return 1.0;
    }

    function combat_official_level_mul($level) {
        $cfg = combat_skill_config();
        $level = (int)$level;
        if ($level <= 0) return 1.0;
        if (isset($cfg['level_mul'][$level])) return (float)$cfg['level_mul'][$level];
        return 1.0;
    }

    function combat_official_skill_type($skillId) {
        $d = combat_official_skill($skillId);
        if ($d && isset($d['type']) && $d['type'] === 'magic') return 'magic';
        return 'phys';
    }

    function combat_official_is_basic($skillId) {
        $d = combat_official_skill($skillId);
        return ($d && !empty($d['basic_attack']));
    }

    function combat_attr($stats, $key) {
        $cfg = combat_attr_config();
        $default = isset($cfg[$key]['default']) ? $cfg[$key]['default'] : 0;
        if (!is_array($stats)) return $default;
        if (!isset($stats[$key]) || $stats[$key] === '' || $stats[$key] === null) {
            return $default;
        }
        return $stats[$key];
    }

    /**
     * 属性值转浮点：兼容「147-191」区间（取上限）。
     * 不用 (int)，避免 32 位截断千亿级数值。
     */
    function combat_num($v) {
        if (is_array($v)) return 0.0;
        $s = trim((string)$v);
        if ($s === '') return 0.0;
        $s = str_replace(array(',', '，', ' '), '', $s);
        if (strpos($s, '-') !== false) {
            $parts = explode('-', $s);
            $s = trim(end($parts));
        }
        return (float)$s;
    }

    function combat_fmt($v) {
        $v = (float)$v;
        if ($v < 0) $v = 0.0;
        return sprintf('%.0f', $v);
    }

    function combat_clamp($v, $min, $max) {
        $v = (float)$v;
        $min = (float)$min;
        $max = (float)$max;
        if ($v < $min) return $min;
        if ($v > $max) return $max;
        return $v;
    }

    function combat_stat($stats, $key) {
        $v = combat_num(combat_attr($stats, $key));
        if ($v > 0) return $v;
        $fallback = array(
            'max攻击' => '攻击',
            'max防御' => '防御',
            'max魔攻' => '魔攻',
        );
        if (isset($fallback[$key])) {
            return combat_num(combat_attr($stats, $fallback[$key]));
        }
        return 0.0;
    }

    function combat_indie($stats, $kind) {
        if ($kind === 'atk') {
            $v = combat_stat($stats, '独立攻击');
            if ($v <= 0) $v = combat_num(combat_attr($stats, 'ind_atk'));
            return $v;
        }
        $v = combat_stat($stats, '独立防御');
        if ($v <= 0) $v = combat_num(combat_attr($stats, 'ind_def'));
        return $v;
    }

    function combat_level($stats) {
        $lv = combat_num(combat_attr($stats, '等级'));
        if ($lv <= 0) $lv = combat_num(combat_attr($stats, 'lv'));
        if ($lv <= 0) $lv = combat_num(combat_attr($stats, 'ndj'));
        return $lv;
    }

    function combat_stat_hp_max($stats) {
        $keys = array('maxhp', 'max血', '最大血', '生命上限', 'max生命', '血');
        $i = 0;
        $n = count($keys);
        while ($i < $n) {
            $v = combat_num(combat_attr($stats, $keys[$i]));
            if ($v > 0) return $v;
            $i = $i + 1;
        }
        if (is_array($stats) && isset($stats['hp'])) {
            $v = combat_num($stats['hp']);
            if ($v > 0) return $v;
        }
        return 0.0;
    }

    function combat_name_of($stats) {
        if (!is_array($stats)) return '';
        $keys = array('name', '名称', 'nname', '名字');
        foreach ($keys as $k) {
            if (isset($stats[$k]) && $stats[$k] !== '' && $stats[$k] !== null) {
                return (string)$stats[$k];
            }
        }
        return '';
    }

    function combat_has_jingang($stats, $npcId = 0) {
        if (is_array($stats)) {
            if (isset($stats['金刚']) && $stats['金刚'] !== '' && $stats['金刚'] !== null && (float)$stats['金刚'] != 0) {
                return true;
            }
            $name = combat_name_of($stats);
            if ($name !== '' && strpos($name, '[金刚]') !== false) return true;
        }
        $npcId = (int)$npcId;
        if ($npcId <= 0 && is_array($stats)) {
            if (isset($stats['npc_id'])) $npcId = (int)$stats['npc_id'];
            elseif (isset($stats['id'])) $npcId = (int)$stats['id'];
        }
        if ($npcId > 0) {
            if (!class_exists('TttOfficial', false)) {
                (static function () {
                    $d = __DIR__;
                    for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                        $p = dirname($d);
                        if ($p === $d) break;
                        $d = $p;
                    }
                    if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
                })();
                class_exists('TttOfficial');
            }
            if (class_exists('TttOfficial', false) && method_exists('TttOfficial', 'midInfo')) {
                $info = TttOfficial::midInfo($npcId);
                if (is_array($info)) {
                    if (!empty($info['open_name']) && strpos((string)$info['open_name'], '[金刚]') !== false) return true;
                    if (!empty($info['tags']) && is_array($info['tags']) && in_array('金刚', $info['tags'], true)) return true;
                }
            }
            if (!class_exists('EmsyAbyssData', false)) {
                $f = dirname(__DIR__) . '/../../lib/EmsyAbyssData.php';
                if (is_file($f)) require_once $f;
            }
            if (class_exists('EmsyAbyssData', false)) {
                if (method_exists('EmsyAbyssData', 'midInfo')) {
                    $info = EmsyAbyssData::midInfo($npcId);
                    if (is_array($info) && !empty($info['tags']) && is_array($info['tags']) && in_array('金刚', $info['tags'], true)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    function combat_jingang_cap($stats, $npcId = 0) {
        if (!combat_has_jingang($stats, $npcId)) return 0.0;
        $mode = combat_formula_param('JINGANG_MODE', 'percent_maxhp');
        $maxhp = combat_stat_hp_max($stats);
        if ($mode === 'percent_maxhp') {
            $pct = (float)combat_formula_param('JINGANG_PCT', 0.12);
            if ($pct < 0) $pct = 0.0;
            return $maxhp * $pct;
        }
        return 0.0;
    }

    function combat_lv_ratio($atkLv, $defLv) {
        $off = (float)combat_formula_param('K_LV_OFF', 200);
        $mn = (float)combat_formula_param('K_LV_MIN', 0.50);
        $mx = (float)combat_formula_param('K_LV_MAX', 1.50);
        $atkLv = (float)$atkLv;
        $defLv = (float)$defLv;
        if ($atkLv <= 0 || $defLv <= 0) return 1.0;
        $ratio = ($defLv + $off) / ($atkLv + $off);
        return combat_clamp($ratio, $mn, $mx);
    }

    function combat_hit_chance($attacker, $defender) {
        $hit = combat_num(combat_attr($attacker, '命中'));
        $dodge = combat_num(combat_attr($defender, '闪避'));
        if ($dodge <= 0) return 100.0;
        $bonus = (float)combat_formula_param('K_HIT_BONUS', 65);
        $rate = 100.0 * ($hit + $bonus - $dodge) / $dodge;
        return combat_clamp($rate, 0.0, 100.0);
    }

    function combat_is_dodge($attacker, $defender) {
        $chance = combat_hit_chance($attacker, $defender);
        if ($chance >= 100.0) return false;
        if ($chance <= 0.0) return true;
        return mt_rand(1, 10000) > (int)round($chance * 100);
    }

    function combat_is_dodge_v2($attacker, $defender) {
        return combat_is_dodge($attacker, $defender);
    }

    function combat_crit_chance($attacker, $defender) {
        $crit = combat_num(combat_attr($attacker, '暴击'));
        $anti = combat_num(combat_attr($defender, '抗暴'));
        if ($anti < 0) $anti = 0;
        return combat_clamp($crit - $anti, 0.0, 100.0);
    }

    function combat_is_crit_v2($attacker, $defender) {
        $chance = combat_crit_chance($attacker, $defender);
        if ($chance >= 100.0) return true;
        if ($chance <= 0.0) return false;
        return mt_rand(1, 10000) <= (int)round($chance * 100);
    }

    function combat_pve_player_rate_adjust($stats, $amount = null) {
        if ($amount === null) {
            $amount = combat_formula_param('PVE_DEFENDER_RATE_ADJUST', 0);
        }
        $amount = (float)$amount;
        if (!is_array($stats) || $amount == 0.0) return $stats;
        foreach (array('暴击', '命中', '闪避', '抗暴') as $key) {
            $stats[$key] = combat_num(isset($stats[$key]) ? $stats[$key] : 0) + $amount;
        }
        return $stats;
    }

    function combat_detect_jingang_flag($npcId, $name) {
        $dummy = array('名称' => $name, '金刚' => 0);
        return combat_has_jingang($dummy, $npcId) ? 1 : 0;
    }

    function combat_self_heal_key($opt) {
        if (isset($opt['heal_key']) && $opt['heal_key'] !== '') return (string)$opt['heal_key'];
        $slot = isset($opt['slot']) ? (int)$opt['slot'] : 0;
        $npc = isset($opt['npc_id']) ? (int)$opt['npc_id'] : 0;
        return $npc . ':' . $slot;
    }

    function combat_self_heal_used($opt) {
        if (!isset($GLOBALS['__combat_self_healed']) || !is_array($GLOBALS['__combat_self_healed'])) {
            $GLOBALS['__combat_self_healed'] = array();
        }
        $k = combat_self_heal_key($opt);
        return !empty($GLOBALS['__combat_self_healed'][$k]);
    }

    function combat_self_heal_mark($opt) {
        if (!isset($GLOBALS['__combat_self_healed']) || !is_array($GLOBALS['__combat_self_healed'])) {
            $GLOBALS['__combat_self_healed'] = array();
        }
        $GLOBALS['__combat_self_healed'][combat_self_heal_key($opt)] = 1;
    }

    /**
     * 阶段 J 辅助：按已算出的伤害写血前，套金刚、再自愈。返回大数字符串字段。
     * $opt: npc_id, slot, heal_key, allow_heal (默认 true)
     */
    function combat_settle_hp($currentHp, $maxHp, $damage, $defender, $opt = array()) {
        if (!is_array($opt)) $opt = array();
        $cur = combat_num($currentHp);
        $max = combat_num($maxHp);
        if ($max <= 0) $max = combat_stat_hp_max($defender);
        $dmg = combat_num($damage);
        if ($dmg < 0) $dmg = 0.0;
        $npcId = isset($opt['npc_id']) ? (int)$opt['npc_id'] : 0;
        $cap = combat_jingang_cap($defender, $npcId);
        $jingangApplied = 0;
        $hpLoss = $dmg;
        if ($cap > 0 && $hpLoss > $cap) {
            $hpLoss = $cap;
            $jingangApplied = 1;
        }
        $after = $cur - $hpLoss;
        $heal = 0.0;
        $allowHeal = !isset($opt['allow_heal']) || $opt['allow_heal'];
        // 致死一击不再被自愈救回，否则有自愈的怪永远打不完。
        if ($after > 0 && $allowHeal && is_array($defender) && !combat_self_heal_used($opt)) {
            $heal = combat_num(combat_attr($defender, '自愈'));
            if ($heal > 0) {
                $after = $after + $heal;
                if ($max > 0 && $after > $max) $after = $max;
                combat_self_heal_mark($opt);
            }
        }
        if ($after < 0) $after = 0.0;
        $died = ($after <= 0);
        if ($died) $after = 0.0;
        return array(
            'hp_loss' => $hpLoss,
            'hp_loss_s' => combat_fmt($hpLoss),
            'heal' => $heal,
            'heal_s' => combat_fmt($heal),
            'new_hp' => $after,
            'new_hp_s' => combat_fmt($after),
            'died' => $died ? 1 : 0,
            'jingang_applied' => $jingangApplied,
            'jingang_cap' => $cap,
        );
    }

    function combat_merge_formula_opts($opt) {
        if (!is_array($opt)) $opt = array();
        if (isset($GLOBALS['__formula_opts']) && is_array($GLOBALS['__formula_opts'])) {
            foreach ($GLOBALS['__formula_opts'] as $k => $v) {
                if (!isset($opt[$k]) || $opt[$k] === '' || $opt[$k] === null) {
                    $opt[$k] = $v;
                }
            }
        }
        return $opt;
    }

    /**
     * 新伤害规则。
     * $opt 主要字段：
     *   skill_mul, jnsh, type(phys|magic), basic_attack,
     *   hp_ratio, hp_cap_ratio, hp_cap_stat, extra_flat, true_damage,
     *   attacker_kind(player|monster|pet), defender_kind(player|monster|pet),
     *   npc_id, forced_hit, forced_miss, forced_crit, forced_no_crit, target_status
     */
    function combat_calc_damage_v2($attacker, $defender, $opt = array()) {
        if (!is_array($opt)) $opt = array();
        $empty = array(
            'damage' => 0,
            'damage_s' => '0',
            'is_crit' => false,
            'is_dodge' => false,
            'lifesteal_heal' => 0,
            'lifesteal_heal_s' => '0',
            'reflect' => 0,
            'raw' => 0,
            'self_heal_cut' => 0,
            'wound_pct' => 0,
            'target_status' => isset($opt['target_status']) ? (string)$opt['target_status'] : '',
            'hp_loss' => 0,
            'pierce' => 0,
            'hp_part' => 0,
            'elem_part' => 0,
            'phys_red' => 0,
            'elem_mul' => 1,
            'elem_red' => 0,
            'lv_ratio' => 1,
            'jingang_cap' => 0,
            'jingang_applied' => 0,
            'pre_crit' => 0,
        );

        $atkKind = isset($opt['attacker_kind']) ? $opt['attacker_kind'] : 'player';
        $defKind = isset($opt['defender_kind']) ? $opt['defender_kind'] : 'monster';
        $targetStatus = isset($opt['target_status']) ? (string)$opt['target_status'] : '';
        $npcId = isset($opt['npc_id']) ? (int)$opt['npc_id'] : 0;
        $empty['target_status'] = $targetStatus;

        // ----- A 读属性 -----
        if (!is_array($attacker)) $attacker = array();
        if (!is_array($defender)) $defender = array();
        $forceZeroAtkElem = ($atkKind === 'monster' && ($defKind === 'player' || $defKind === 'pet'));
        if ($forceZeroAtkElem) {
            $attacker['冰攻'] = 0;
            $attacker['火攻'] = 0;
            $attacker['雷攻'] = 0;
        }
        // 麻痹：元素防御减半（与 CombatControl 既有说明一致）
        if ($targetStatus === 'paralyze') {
            $defender['冰防'] = combat_num(combat_attr($defender, '冰防')) * 0.5;
            $defender['火防'] = combat_num(combat_attr($defender, '火防')) * 0.5;
            $defender['雷防'] = combat_num(combat_attr($defender, '雷防')) * 0.5;
        }

        $type = isset($opt['type']) ? $opt['type'] : 'phys';
        $basicAttack = !empty($opt['basic_attack']);
        $skillMul = isset($opt['skill_mul']) ? (float)$opt['skill_mul'] : 1.0;
        if ($skillMul <= 0) $skillMul = 1.0;
        $jnsh = isset($opt['jnsh']) ? (float)$opt['jnsh'] : 1.0;
        if ($jnsh <= 0) $jnsh = 1.0;
        if ($basicAttack) {
            $skillMul = 1.0;
        } else {
            $skillMul = $skillMul * $jnsh;
        }

        $attackPanel = ($type === 'magic')
            ? combat_stat($attacker, 'max魔攻')
            : combat_stat($attacker, 'max攻击');
        $defensePanel = combat_stat($defender, 'max防御');

        // ----- B 命中 -----
        $miss = !empty($opt['forced_miss']);
        if (!$miss && empty($opt['forced_hit']) && empty($opt['true_damage']) && combat_is_dodge_v2($attacker, $defender)) {
            $miss = true;
        }
        if ($miss) {
            $empty['is_dodge'] = true;
            return $empty;
        }

        $hpRatio = isset($opt['hp_ratio']) ? (float)$opt['hp_ratio'] : 0.0;
        $hpCapRatio = isset($opt['hp_cap_ratio']) ? (float)$opt['hp_cap_ratio'] : 0.0;
        $hpCapStat = isset($opt['hp_cap_stat']) ? $opt['hp_cap_stat'] : (($type === 'magic') ? 'max魔攻' : 'max攻击');
        $extraFlat = isset($opt['extra_flat']) ? combat_num($opt['extra_flat']) : 0.0;
        $trueDamage = isset($opt['true_damage']) ? combat_num($opt['true_damage']) : 0.0;

        $hasJingang = combat_has_jingang($defender, $npcId);
        $jingangCap = $hasJingang ? combat_jingang_cap($defender, $npcId) : 0.0;

        // ----- D 独立穿透（不受物理防御、等级压制、元素乘区） -----
        $pierce = combat_indie($attacker, 'atk') - combat_indie($defender, 'def');
        if ($pierce < 0) $pierce = 0.0;

        // ----- C 生命百分比 -----
        $hpPart = 0.0;
        if ($trueDamage <= 0 && $hpRatio > 0) {
            $maxhp = combat_stat_hp_max($defender);
            $hpPart = $maxhp * $hpRatio;
            $skillCap = 0.0;
            if ($hpCapRatio > 0) {
                $skillCap = combat_stat($attacker, $hpCapStat) * $hpCapRatio;
            }
            if ($hasJingang) {
                $cap = $skillCap;
                if ($cap < $jingangCap) $cap = $jingangCap;
                if ($cap > 0 && $hpPart > $cap) $hpPart = $cap;
            } elseif ($skillCap > 0 && $hpPart > $skillCap) {
                $hpPart = $skillCap;
            }
        }

        if ($trueDamage > 0) {
            $physPart = 0.0;
            $elemPart = 0.0;
            $physRed = 0.0;
            $elemMul = 1.0;
            $elemRed = 0.0;
            $lvRatio = 1.0;
            $preCrit = $trueDamage;
            if ($preCrit < 0) $preCrit = 0.0;
        } else {
            // ----- E 物理减伤 + 等级压制 -----
            $atkLv = combat_level($attacker);
            $defLv = combat_level($defender);
            $lvRatio = combat_lv_ratio($atkLv, $defLv);
            $effDef = $defensePanel * $lvRatio;
            $kDef = (float)combat_formula_param('K_DEF', 20000000);
            $physCap = (float)combat_formula_param('PHYS_RED_CAP', 0.85);
            $physRed = 0.0;
            if ($effDef + $kDef > 0) {
                $physRed = $effDef / ($effDef + $kDef);
            }
            $physRed = combat_clamp($physRed, 0.0, $physCap);
            $atkPart = $attackPanel * $skillMul;
            $physPart = $atkPart * (1.0 - $physRed);

            // ----- F 线性元素乘区 -----
            $iceNet = combat_num(combat_attr($attacker, '冰攻')) - combat_num(combat_attr($defender, '冰防'));
            $fireNet = combat_num(combat_attr($attacker, '火攻')) - combat_num(combat_attr($defender, '火防'));
            $thunNet = combat_num(combat_attr($attacker, '雷攻')) - combat_num(combat_attr($defender, '雷防'));
            $net = $iceNet + $fireNet + $thunNet;
            $elemMul = 1.0;
            $elemRed = 0.0;
            if ($forceZeroAtkElem) {
                $defSum = combat_num(combat_attr($defender, '冰防'))
                    + combat_num(combat_attr($defender, '火防'))
                    + combat_num(combat_attr($defender, '雷防'));
                $kEd = (float)combat_formula_param('K_ELEM_DEF', 0.04);
                $eCap = (float)combat_formula_param('ELEM_RED_CAP', 0.80);
                $elemRed = combat_clamp($kEd * $defSum / 1000.0, 0.0, $eCap);
                $elemPart = $physPart * (1.0 - $elemRed);
            } else {
                $kEa = (float)combat_formula_param('K_ELEM_ATK', 0.025);
                $eMin = (float)combat_formula_param('ELEM_MUL_MIN', 0.20);
                $eMax = (float)combat_formula_param('ELEM_MUL_MAX', 1.80);
                $elemMul = combat_clamp(1.0 + $kEa * $net / 1000.0, $eMin, $eMax);
                $elemPart = $physPart * $elemMul;
            }

            // ----- G 汇总 -----
            $preCrit = $elemPart + $pierce + $hpPart + $extraFlat;
            if ($preCrit < 0) $preCrit = 0.0;
        }

        // ----- H 暴击：全部减伤之后，固定 2.0 -----
        $paralyzed = ($targetStatus === 'paralyze');
        if (!empty($opt['forced_no_crit'])) {
            $isCrit = false;
        } elseif (!empty($opt['forced_crit']) || $paralyzed) {
            $isCrit = true;
        } else {
            $isCrit = combat_is_crit_v2($attacker, $defender);
        }
        $critMul = 1.0;
        if ($isCrit) {
            $critMul = (float)combat_formula_param('CRIT_MUL', 2.0);
            if ($critMul < 1.0) $critMul = 1.0;
        }
        $raw = $preCrit * $critMul;

        // ----- I 金刚 -----
        $hpLoss = $raw;
        $jingangApplied = 0;
        if ($jingangCap > 0 && $hpLoss > $jingangCap) {
            $hpLoss = $jingangCap;
            $jingangApplied = 1;
        }
        if ($hpLoss < 0) $hpLoss = 0.0;

        $ls = combat_num(combat_attr($attacker, '吸血'));
        $heal = 0.0;
        if ($ls > 0 && $hpLoss > 0) {
            $heal = floor($hpLoss * $ls / 100.0);
            if ($heal < 0) $heal = 0.0;
        }

        return array(
            'damage' => $hpLoss,
            'damage_s' => combat_fmt($hpLoss),
            'is_crit' => $isCrit,
            'is_dodge' => false,
            'lifesteal_heal' => $heal,
            'lifesteal_heal_s' => combat_fmt($heal),
            'reflect' => 0,
            'raw' => $raw,
            'self_heal_cut' => 0,
            'wound_pct' => 0,
            'target_status' => $targetStatus,
            'hp_loss' => $hpLoss,
            'pierce' => $pierce,
            'hp_part' => $hpPart,
            'elem_part' => isset($elemPart) ? $elemPart : 0,
            'phys_red' => isset($physRed) ? $physRed : 0,
            'elem_mul' => isset($elemMul) ? $elemMul : 1,
            'elem_red' => isset($elemRed) ? $elemRed : 0,
            'lv_ratio' => isset($lvRatio) ? $lvRatio : 1,
            'jingang_cap' => $jingangCap,
            'jingang_applied' => $jingangApplied,
            'pre_crit' => $preCrit,
            'skill_mul' => $skillMul,
        );
    }

    function combat_calc_damage($attacker, $defender, $opt = array()) {
        if (!is_array($opt)) $opt = array();
        return combat_calc_damage_v2($attacker, $defender, $opt);
    }

    function combat_add_hp($current, $delta, $maxHp = 0) {
        $cur = combat_num($current);
        $d = combat_num($delta);
        $n = $cur + $d;
        $max = combat_num($maxHp);
        if ($max > 0 && $n > $max) $n = $max;
        if ($n < 0) $n = 0.0;
        return combat_fmt($n);
    }
}

?>
