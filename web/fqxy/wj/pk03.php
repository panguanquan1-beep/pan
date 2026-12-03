<?php
/**
 * PK 还击：与主动攻击同一套 combat_calc_damage_v2，不再走元素差/300 曲线和 shxxx01 随机缩放。
 */
require_once dirname(__FILE__) . '/../../lib/PkBattle.php';
include_once("./wj/combat/DamageCalculator.php");

$__defSk = PkBattle::defaultSkill(isset($ckid) ? $ckid : 0);
$GLOBALS['__pkDefSkillName'] = $__defSk['name'];
$GLOBALS['__pkDefSkillId'] = $__defSk['id'];

$__cntSkillId = isset($__defSk['id']) ? (int)$__defSk['id'] : 1;
$__cntBase = PkBattle::skillBaseMul($__cntSkillId);
$__cntLvMul = PkBattle::skillMul(isset($ckid) ? $ckid : 0, $__cntSkillId);
$__cntType = PkBattle::skillType($__cntSkillId);
$__cntBasic = ($__cntSkillId <= 1);

// 还击攻方 = 对方面板（pk_def_stats / nmax*），守方 = 自己（wjxx1 / omax*）
$atkStats = array();
if (isset($pk_def_stats) && is_array($pk_def_stats)) {
    $atkStats = $pk_def_stats;
} elseif (isset($lt_def_stats) && is_array($lt_def_stats)) {
    $atkStats = $lt_def_stats;
}
if (isset($nmaxgj)) $atkStats['max攻击'] = $nmaxgj;
if (isset($nmaxmg)) $atkStats['max魔攻'] = $nmaxmg;
if (isset($nbg)) $atkStats['冰攻'] = $nbg;
if (isset($nhg)) $atkStats['火攻'] = $nhg;
if (isset($nlg)) $atkStats['雷攻'] = $nlg;
if (isset($nbf)) $atkStats['冰防'] = $nbf;
if (isset($nhf)) $atkStats['火防'] = $nhf;
if (isset($nlf)) $atkStats['雷防'] = $nlf;

$defStats = (isset($wjxx1) && is_array($wjxx1)) ? $wjxx1 : array();
if (isset($omaxfy)) $defStats['max防御'] = $omaxfy;
if (isset($omaxgj) && !isset($defStats['max攻击'])) $defStats['max攻击'] = $omaxgj;
if (isset($omaxmg) && !isset($defStats['max魔攻'])) $defStats['max魔攻'] = $omaxmg;
if (isset($obg)) $defStats['冰攻'] = $obg;
if (isset($ohg)) $defStats['火攻'] = $ohg;
if (isset($olg)) $defStats['雷攻'] = $olg;
if (isset($obf)) $defStats['冰防'] = $obf;
if (isset($ohf)) $defStats['火防'] = $ohf;
if (isset($olf)) $defStats['雷防'] = $olf;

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
        'heal_key' => 'pkself:' . (isset($wjid1) ? $wjid1 : (isset($wjid) ? $wjid : 0)),
    ));
    $opkhp = $__set['new_hp_s'];
    $wjsh = $__set['hp_loss'];
    $iniFile->updItem('玩家信息', array('红' => $opkhp));
}

$__pkDefName = isset($GLOBALS['__pkDefSkillName']) ? $GLOBALS['__pkDefSkillName'] : '普攻';
$__pkAtkId = isset($wjid1) ? (int)$wjid1 : (isset($wjid) ? (int)$wjid : 0);
$__pkDefId = isset($ckid) ? (int)$ckid : 0;
$__pkKeepWj = isset($wjid) ? $wjid : null;
if ($__pkDefId > 10000000 && $__pkAtkId > 10000000) {
    $wjid = $__pkDefId;
    include("./ini/pkblxx_ini.php");
    $iniFile->addItem('还击技能', array($__pkAtkId => (string)$__pkDefName));
    $iniFile->addItem('还击伤害', array($__pkAtkId => (string)$wjsh));
    if ($__pkKeepWj !== null) {
        $wjid = $__pkKeepWj;
    }
}
?>
