<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

/**
 * 怪物 → 玩家 伤害（兼容层）
 * 输出：$wjsh，并写回玩家红
 */
include_once("./Battle/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./Item/func1.php");
}

// 击晕/冰冻：怪物被控时本回合不行动
if (!class_exists('CombatControl', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CombatControl');
}
$__ccCtrlMsgs = array();
$__ccSkip = false;
if (isset($iniFile)) $__ccSkip = CombatControl::monsterBlocked($iniFile, $__ccCtrlMsgs);
foreach ($__ccCtrlMsgs as $__m) echo "<font color=#00AEEF>" . htmlspecialchars($__m, ENT_QUOTES, 'UTF-8') . "</font><br/>";

// 非特殊页面才结算反伤
if (!isset($cljpost) || $cljpost != 389) {
    include_once __DIR__ . '/group_battle.php';
    $defStats = isset($wjxx1) && is_array($wjxx1) ? $wjxx1 : array();

    // PVE 守方四率补正：默认 0（FormulaConfig::PVE_DEFENDER_RATE_ADJUST）
    if (function_exists('combat_pve_player_rate_adjust')) {
        $defStats = combat_pve_player_rate_adjust($defStats);
    }

    // 场上每只还活着的怪各打一刀，与战斗页多行「使用了普攻」一致。
    // 走 v2 普攻（攻减防 + 独立穿透），不再用旧公式，也不再误用玩家技能倍率 $shxs。
    $__atkList = array();
    if (function_exists('gb_slots') && isset($iniFile)) {
        $__gbSlotsHit = gb_slots($iniFile);
        foreach ($__gbSlotsHit as $__s) {
            if (function_exists('combat_num')) {
                if (combat_num($__s['hp']) <= 0) {
                    continue;
                }
            } elseif ((float)$__s['hp'] <= 0) {
                continue;
            }
            $__a = (isset($__s['attr']) && is_array($__s['attr'])) ? $__s['attr'] : array();
            if (!isset($__a['max攻击']) && isset($__a['攻击'])) {
                $__a['max攻击'] = $__a['攻击'];
            }
            $__atkList[] = $__a;
        }
        unset($__gbSlotsHit, $__s, $__a);
    }
    if (!$__atkList) {
        $atkStats = isset($guaiwu) && is_array($guaiwu) ? $guaiwu : array();
        if (!isset($atkStats['max攻击']) && isset($atkStats['攻击'])) {
            $atkStats['max攻击'] = $atkStats['攻击'];
        }
        $__atkList[] = $atkStats;
    }

    $wjsh = 0;
    $combat_last_result = array('damage' => 0, 'is_crit' => false, 'is_dodge' => false, 'raw' => 0);
    foreach ($__atkList as $atkStats) {
        if (isset($__pveMonsterAttacks) && !$__ccSkip) {
            $__pveMonsterAttacks[] = !empty($atkStats['名称']) ? $atkStats['名称'] : ($nname ?? '怪物');
        }
        $__one = combat_calc_damage_v2($atkStats, $defStats, array(
            'type' => 'phys',
            'basic_attack' => true,
            'min_damage' => 0,
            'pve' => true,
            'attacker_kind' => 'monster',
            'defender_kind' => 'player',
        ));
        $combat_last_result = $__one;
        if (!empty($__one['is_dodge'])) {
            continue;
        }
        $wjsh = $wjsh + (function_exists('combat_num') ? combat_num($__one['damage']) : (float)$__one['damage']);
    }
    $combat_last_result['damage'] = $wjsh;
    unset($__atkList, $__one);

    $s = $combat_last_result['raw'];
    if (DbIniStore::isFile(__DIR__ . '/shxxx01.php')) {
        include(__DIR__ . '/shxxx01.php');
    }

    $wjsh = function_exists('combat_num') ? combat_num($combat_last_result['damage']) : (float)$combat_last_result['damage'];
    if ($__ccSkip) $wjsh = 0;

    if ($wjsh >= 0) {
        if (!isset($wjxx['红']) || $wjxx['红'] === '' || $wjxx['红'] === null) {
            include("./State/zt_ini.php");
            $__brHp = $iniFile->getItem('玩家信息', '红');
            if ($__brHp !== '' && $__brHp !== null) {
                if (!isset($wjxx) || !is_array($wjxx)) $wjxx = array();
                $wjxx['红'] = $__brHp;
            }
        }
        if (isset($wjxx['红']) && $wjxx['红'] !== '' && $wjxx['红'] !== null) {
            $__maxp = 0;
            if (isset($wjxx1) && is_array($wjxx1) && isset($wjxx1['血'])) $__maxp = $wjxx1['血'];
            $__set = combat_settle_hp($wjxx['红'], $__maxp, $wjsh, $defStats, array(
                'allow_heal' => true,
                'heal_key' => 'player',
            ));
            $wjssh = $__set['new_hp_s'];
            $wjsh = $__set['hp_loss'];
            if (isset($__pveHpLoss)) {
                $__pveHpLoss += combat_hp_removed($wjxx['红'], $wjssh);
            }
            include("./State/zt_ini.php");
            $iniFile->updItem('玩家信息', array('红' => $wjssh));
            $wjxx['红'] = $wjssh;
        }
        // 怪物命中后按几率击晕玩家（抗晕抵消）
        if (!$__ccSkip && isset($wjid)) {
            $__ccNpc = (int)$iniFile->getItem('怪物编号', '1号');
            $__ccFloor = 0;
            if ($__ccNpc > 0) {
                class_exists('WucaiTrial');
                if (WucaiTrial::isTowerNpc($__ccNpc)) $__ccFloor = WucaiTrial::currentFloor((int)$wjid);
                $__ccHitMsgs = array();
                CombatControl::afterMonsterHit($iniFile, (int)$wjid, $__ccNpc, $__ccFloor, $__ccHitMsgs);
                foreach ($__ccHitMsgs as $__m) echo "<font color=#FF6600>" . htmlspecialchars($__m, ENT_QUOTES, 'UTF-8') . "</font><br/>";
            }
        }
    }
}
?>
