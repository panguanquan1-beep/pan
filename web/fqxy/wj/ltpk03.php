<?php
/**
 * 擂台还击：与主动攻击同一套 combat_calc_damage_v2。
 */
include_once("./wj/combat/DamageCalculator.php");

$__cntSkillId = 1;
$__cntBase = 1.0;
$__cntLvMul = 1.0;
$__cntType = 'phys';
if (class_exists('PkBattle', false) || is_file(dirname(__FILE__) . '/../../lib/PkBattle.php')) {
    require_once dirname(__FILE__) . '/../../lib/PkBattle.php';
    $__opp = isset($ckid) ? $ckid : 0;
    $__defSk = PkBattle::defaultSkill($__opp);
    $__cntSkillId = isset($__defSk['id']) ? (int)$__defSk['id'] : 1;
    $__cntBase = PkBattle::skillBaseMul($__cntSkillId);
    $__cntLvMul = PkBattle::skillMul($__opp, $__cntSkillId);
    $__cntType = PkBattle::skillType($__cntSkillId);
}
$__cntBasic = ($__cntSkillId <= 1);

$atkStats = array();
if (isset($lt_def_stats) && is_array($lt_def_stats)) {
    $atkStats = $lt_def_stats;
} elseif (isset($pk_def_stats) && is_array($pk_def_stats)) {
    $atkStats = $pk_def_stats;
}
if (isset($nmaxgj)) $atkStats['max攻击'] = $nmaxgj;
if (isset($nmaxmg)) $atkStats['max魔攻'] = $nmaxmg;

$defStats = (isset($wjxx1) && is_array($wjxx1)) ? $wjxx1 : array();
if (isset($omaxfy)) $defStats['max防御'] = $omaxfy;
if (isset($omaxgj) && !isset($defStats['max攻击'])) $defStats['max攻击'] = $omaxgj;
if (isset($omaxmg) && !isset($defStats['max魔攻'])) $defStats['max魔攻'] = $omaxmg;

// 原 ltpk03 在门派 3/4/5 时用魔攻还击；现按默认技能类型读取（法术用魔攻上限）。
$__cnt = combat_calc_damage_v2($atkStats, $defStats, array(
    'skill_mul' => $__cntBase,
    'jnsh' => $__cntLvMul,
    'type' => $__cntType,
    'basic_attack' => $__cntBasic,
    'attacker_kind' => 'player',
    'defender_kind' => 'player',
    'min_damage' => 0,
));
$wjsh = !empty($__cnt['is_dodge']) ? 0 : combat_num($__cnt['damage']);
if ($wjsh < 0) $wjsh = 0;

if ($wjsh >= 1) {
    include("./ini/zt_ini.php");
    $opkhp = $iniFile->getItem('玩家信息', '红');
    $__max = 0;
    if (isset($omaxhp)) $__max = $omaxhp;
    elseif (isset($wjxx1['血'])) $__max = $wjxx1['血'];
    $__set = combat_settle_hp($opkhp, $__max, $wjsh, $defStats, array(
        'allow_heal' => true,
        'heal_key' => 'ltself',
    ));
    $opkhp = $__set['new_hp_s'];
    $wjsh = $__set['hp_loss'];
    $iniFile->updItem('玩家信息', array('红' => $opkhp));
}
?>
