<?php
include_once("./Battle/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./Item/func1.php");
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

$__pkJnid = 0;
if (isset($jnid) && (int)$jnid > 0) {
    $__pkJnid = (int)$jnid;
} elseif (isset($jnidd) && (int)$jnidd > 0) {
    $__pkJnid = (int)$jnidd;
}

/**
 * 擂台 PK 法术伤害（与打怪同一套公式，仍减同一防御）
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
$dxsh = !empty($combat_last_result['is_dodge']) ? 0 : combat_num($combat_last_result['damage']);
?>
