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

include_once("./wj/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./wp/func1.php");
}

$atkStats = (isset($wjxx1) && is_array($wjxx1)) ? $wjxx1 : array();
if (isset($omaxgj)) $atkStats['max攻击'] = $omaxgj;
if (isset($omaxmg)) $atkStats['max魔攻'] = $omaxmg;

$defStats = array();
if (isset($pk_def_stats) && is_array($pk_def_stats)) {
    $defStats = $pk_def_stats;
} elseif (isset($lt_def_stats) && is_array($lt_def_stats)) {
    $defStats = $lt_def_stats;
}
if (isset($nmaxfy)) $defStats['max防御'] = $nmaxfy;
if (isset($nmaxgj) && !isset($defStats['max攻击'])) $defStats['max攻击'] = $nmaxgj;
if (isset($nmaxmg) && !isset($defStats['max魔攻'])) $defStats['max魔攻'] = $nmaxmg;
if (isset($n_anti_crit)) $defStats['抗暴'] = $n_anti_crit;
if (isset($n_dodge)) $defStats['闪避'] = $n_dodge;

$__pkJnid = 0;
if (isset($jnid) && (int)$jnid > 0) {
    $__pkJnid = (int)$jnid;
} elseif (isset($jnidd) && (int)$jnidd > 0) {
    $__pkJnid = (int)$jnidd;
}

/**
 * PK：攻方 → 守方 法术伤害（与打怪同一套公式，仍减同一防御）
 */
$combat_last_result = combat_calc_damage_v2($atkStats, $defStats, combat_merge_formula_opts(array(
    'skill_mul' => isset($shxs) ? $shxs : 1,
    'jnsh'      => isset($jnsh) ? $jnsh : 1,
    'type'      => 'magic',
    'basic_attack' => ($__pkJnid === 1),
    'min_damage' => 0,
    'attacker_kind' => 'player',
    'defender_kind' => 'player',
)));

$s = $combat_last_result['raw'];
if (class_exists('DbIniStore', false) && DbIniStore::isFile(__DIR__ . '/shxxx01.php')) {
    include(__DIR__ . '/shxxx01.php');
} elseif (is_file(__DIR__ . '/shxxx01.php')) {
    // shxxx01 只改 $s，不再改写已算出的 $dxsh，避免把新公式再随机缩小。
    include(__DIR__ . '/shxxx01.php');
}
$dxsh = !empty($combat_last_result['is_dodge']) ? 0 : combat_num($combat_last_result['damage']);

// 吸血：沿用 combat_calc 已算出的 lifesteal_heal；0 伤害不回血
if (!empty($combat_last_result['lifesteal_heal'])) {
    if (!isset($wjxx) || !is_array($wjxx) || !isset($wjxx['红'])) {
        include("./ini/zt_ini.php");
        $wjxx = $iniFile->getCategory('玩家信息');
    }
    $heal = combat_num($combat_last_result['lifesteal_heal']);
    if ($heal > 0 && isset($wjxx['红'])) {
        $before = (float)$wjxx['红'];
        $maxhp = isset($wjxx1['血']) ? (float)$wjxx1['血'] : (isset($omaxhp) ? (float)$omaxhp : 999999999.0);
        $newhp = $before + $heal;
        if ($newhp > $maxhp) $newhp = $maxhp;
        $wjxx['红'] = sprintf('%.0f', $newhp);
        if (isset($wjid)) {
            include_once("./ini/zt_ini.php");
            if (isset($iniFile)) {
                $iniFile->updItem('玩家信息', array('红' => $wjxx['红']));
            }
        }
        $GLOBALS['__lifesteal_applied'] = true;
        $GLOBALS['__lifesteal_total'] = isset($GLOBALS['__lifesteal_total'])
            ? $GLOBALS['__lifesteal_total'] + $heal : $heal;
        $GLOBALS['__pkLifeGain'] = $heal;
        echo "生命+" . sprintf('%.0f', $heal) . "<br/>";
        $GLOBALS['__battle_heal_echoed'] = 1;
    }
}
?>
