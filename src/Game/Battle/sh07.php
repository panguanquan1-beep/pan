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
 * 玩家 → 怪物 法术伤害（兼容层）
 */
include_once("./Battle/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./Item/func1.php");
}

$atkStats = isset($wjxx1) && is_array($wjxx1) ? $wjxx1 : array();
$defStats = isset($guaiwu) && is_array($guaiwu) ? $guaiwu : array();
$skillMul = isset($shxs) ? $shxs : 1;

// 重置本次出手的控制判定标记，避免上一击的状态串到下一击。
$GLOBALS['__control_rolled'] = 1;
$GLOBALS['__control_messages'] = array();
$GLOBALS['__control_triggered'] = '';

// 读取当前目标已有控制状态；已有麻痹时本次伤害强制暴击。
$__controlStatus = '';
$__controlNpcId = 0;
$__controlFloor = 0;
if (!function_exists('xy_is_player_id')) {
    require_once __DIR__ . '/../Front/player_online.php';
}
if (isset($iniFile) && is_object($iniFile) && isset($wjid) && xy_is_player_id($wjid)) {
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
    $__controlSlot = isset($GLOBALS['__gbTarget']) ? (int)$GLOBALS['__gbTarget'] : 1;
    if ($__controlSlot < 1 || $__controlSlot > 3) $__controlSlot = 1;
    $__controlNpcId = (int)$iniFile->getItem('怪物编号', $__controlSlot . '号');
    if ($__controlNpcId > 0) {
        class_exists('WucaiTrial');
        if (WucaiTrial::isTowerNpc($__controlNpcId)) $__controlFloor = WucaiTrial::currentFloor((int)$wjid);
        $__ccNow = CombatControl::active($iniFile, '怪物');
        if ($__ccNow[1] > 0) $__controlStatus = $__ccNow[0];
    }
}

$__npcIdOpt = isset($__controlNpcId) ? (int)$__controlNpcId : 0;
$combat_last_result = combat_calc_damage_v2($atkStats, $defStats, combat_merge_formula_opts(array(
    'skill_mul'   => $skillMul,
    'jnsh'        => isset($jnsh) ? $jnsh : 1,
    'type'        => 'magic',
    'target_status' => $__controlStatus,
    'min_damage'  => 0,
    'attacker_kind' => 'player',
    'defender_kind' => 'monster',
    'npc_id'      => $__npcIdOpt,
)));

// 命中后才判定本次是否新触发控制；未命中不触发。
if (empty($combat_last_result['is_dodge']) && (int)$__controlNpcId > 0 && isset($wjid)) {
    $__trigger = CombatControl::beforePlayerHit(
        $iniFile, (int)$wjid, $__controlNpcId, $__controlFloor,
        $GLOBALS['__control_messages'], $atkStats
    );
    if ($__trigger === 'paralyze' && $__controlStatus !== 'paralyze') {
        $combat_last_result = combat_calc_damage_v2($atkStats, $defStats, combat_merge_formula_opts(array(
            'skill_mul'   => $skillMul,
            'jnsh'        => isset($jnsh) ? $jnsh : 1,
            'type'        => 'magic',
            'target_status' => 'paralyze',
            'forced_hit'  => true,
            'min_damage'  => 0,
            'attacker_kind' => 'player',
            'defender_kind' => 'monster',
            'npc_id'      => $__npcIdOpt,
        )));
    }
}

$s = $combat_last_result['raw'];
if (DbIniStore::isFile(__DIR__ . '/shxxx01.php')) {
    include(__DIR__ . '/shxxx01.php');
}

$dxsh = $combat_last_result['damage'];

if (!empty($combat_last_result['lifesteal_heal'])) {
    if (!isset($wjxx) || !is_array($wjxx) || !isset($wjxx['红'])) {
        include("./State/zt_ini.php");
        $wjxx = $iniFile->getCategory('玩家信息');
    }
    $heal = combat_num($combat_last_result['lifesteal_heal']);
    if ($heal > 0 && isset($wjxx['红'])) {
        $before = (float)$wjxx['红'];
        $maxhp = isset($wjxx1['血']) ? (float)$wjxx1['血'] : 999999999.0;
        $newhp = $before + $heal;
        if ($newhp > $maxhp) $newhp = $maxhp;
        $wjxx['红'] = sprintf('%.0f', $newhp);
        if (isset($wjid)) {
            include_once("./State/zt_ini.php");
            if (isset($iniFile)) {
                $iniFile->updItem('玩家信息', array('红' => $wjxx['红']));
            }
        }
        $GLOBALS['__lifesteal_applied'] = true;
        $gain = $newhp - $before;
        if ($gain > 0) {
            echo "<font color=#00AA00>吸血：回复 " . sprintf('%.0f', $gain) . " 点生命</font><br/>";
        } else {
            echo "<font color=#00AA00>吸血：已触发（生命已满，本次无可回复）</font><br/>";
        }
    }
}
?>
