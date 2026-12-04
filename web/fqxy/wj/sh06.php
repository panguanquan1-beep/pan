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
 * 玩家 → 怪物 物理伤害（兼容层）
 * 实际计算：combat/DamageCalculator.php
 * 输出全局：$dxsh（以及可选 $combat_last_result）
 */
include_once("./wj/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./wp/func1.php");
}

// 攻方：玩家 $wjxx1  守方：怪物 $guaiwu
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
if (isset($iniFile) && is_object($iniFile) && isset($wjid) && (int)$wjid > 10000000) {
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
    'type'        => 'phys',
    'target_status' => $__controlStatus,
    'min_damage'  => 0,
    'attacker_kind' => 'player',
    'defender_kind' => 'monster',
    'npc_id'      => $__npcIdOpt,
    'basic_attack' => (isset($jnidd) && (int)$jnidd === 1),
)));

// 命中后才判定本次是否新触发控制；未命中不触发。
if (empty($combat_last_result['is_dodge']) && (int)$__controlNpcId > 0 && isset($wjid)) {
    $__trigger = CombatControl::beforePlayerHit(
        $iniFile, (int)$wjid, $__controlNpcId, $__controlFloor,
        $GLOBALS['__control_messages'], $atkStats
    );
    if ($__trigger === 'paralyze' && $__controlStatus !== 'paralyze') {
        // 本次新触发麻痹：按麻痹效果重算当前伤害（强制暴击）。
        $combat_last_result = combat_calc_damage_v2($atkStats, $defStats, combat_merge_formula_opts(array(
            'skill_mul'   => $skillMul,
            'jnsh'        => isset($jnsh) ? $jnsh : 1,
            'type'        => 'phys',
            'target_status' => 'paralyze',
            'forced_hit'  => true,
            'min_damage'  => 0,
            'attacker_kind' => 'player',
            'defender_kind' => 'monster',
            'npc_id'      => $__npcIdOpt,
            'basic_attack' => (isset($jnidd) && (int)$jnidd === 1),
        )));
    }
}

// 旧版爆表处理仍走原文件（若存在）
$s = $combat_last_result['raw'];
if (DbIniStore::isFile(__DIR__ . '/shxxx01.php')) {
    include(__DIR__ . '/shxxx01.php');
}

$dxsh = $combat_last_result['damage'];

// 吸血：立刻加回玩家红（若有）
// 实战里 sh01 只保证 $wjxx1 存在，个别入口（技能/宠物混合页）可能没有 $wjxx，
// 这里补齐一次，避免吸血因为拿不到当前血量而静默失效。
if (!empty($combat_last_result['lifesteal_heal'])) {
    if (!isset($wjxx) || !is_array($wjxx) || !isset($wjxx['红'])) {
        include("./ini/zt_ini.php");
        $wjxx = $iniFile->getCategory('玩家信息');
    }
    $heal = combat_num($combat_last_result['lifesteal_heal']);
    if ($heal > 0 && isset($wjxx['红'])) {
        // 32 位 PHP：血量/回复用浮点比较、整数样字符串落库，避免 (int) 溢出成负数
        $before = (float)$wjxx['红'];
        $maxhp = isset($wjxx1['血']) ? (float)$wjxx1['血'] : 999999999.0;
        $newhp = $before + $heal;
        if ($newhp > $maxhp) $newhp = $maxhp;
        $wjxx['红'] = sprintf('%.0f', $newhp);
        // 写回 zt.ini
        if (isset($wjid)) {
            include_once("./ini/zt_ini.php");
            if (isset($iniFile)) {
                $iniFile->updItem('玩家信息', array('红' => $wjxx['红']));
            }
        }
        $GLOBALS['__lifesteal_applied'] = true;
        $GLOBALS['__lifesteal_total'] = isset($GLOBALS['__lifesteal_total'])
            ? $GLOBALS['__lifesteal_total'] + $heal : $heal;
        $gain = $newhp - $before;
        if ($gain > 0) {
            echo "<font color=#00AA00>吸血：回复 " . sprintf('%.0f', $gain) . " 点生命</font><br/>";
        } else {
            echo "<font color=#00AA00>吸血：已触发（生命已满，本次无可回复）</font><br/>";
        }
    }
}
?>
