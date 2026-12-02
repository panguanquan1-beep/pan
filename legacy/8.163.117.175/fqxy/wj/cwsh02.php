<?php
include_once("./wj/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include("./wp/func1.php");
}

//////////////////////////////////////////////////宠物普攻击///////////////////////////////////////////////////

$atkStats = (isset($cwsx) && is_array($cwsx)) ? $cwsx : array();
if (!isset($atkStats['max攻击']) && isset($atkStats['攻击'])) {
    $atkStats['max攻击'] = $atkStats['攻击'];
}
$defStats = (isset($guaiwu) && is_array($guaiwu)) ? $guaiwu : array();

$__cwImpact = null;
$__cwAtkLine = '对你使用了普通攻击';
if (!class_exists('PetSystem', false)) {
    $__ps = dirname(__DIR__) . '/../lib/PetSystem.php';
    if (is_file($__ps)) require_once $__ps;
}
if (class_exists('PetSystem', false)) {
    $__atkPid = isset($wjid1) ? $wjid1 : (isset($wjid) ? $wjid : 0);
    $__atkPet = isset($ztcwid) && $ztcwid !== '' ? $ztcwid : (isset($cwidd) ? $cwidd : '');
    $__isPk = (isset($cljpost) && (int)$cljpost == 389);
    $__selfMax = 0;
    if (isset($cwsx) && is_array($cwsx)) {
        if (isset($cwsx['血'])) $__selfMax = (float)$cwsx['血'];
        elseif (isset($cwsx[血])) $__selfMax = (float)$cwsx[血];
    }
    $__enemyMax = 0;
    if ($__isPk) {
        if (isset($ncwcz2) && (int)$ncwcz2 == 2) {
            if (isset($ncww03)) $__enemyMax = (float)$ncww03;
            if ($__enemyMax <= 0 && isset($ncwxx1) && is_array($ncwxx1)) {
                if (isset($ncwxx1['血'])) $__enemyMax = (float)$ncwxx1['血'];
                elseif (isset($ncwxx1[血])) $__enemyMax = (float)$ncwxx1[血];
            }
        } else {
            $__opp = isset($ckid) ? $ckid : 0;
            $__enemyMax = PetSystem::playerMaxHp($__opp);
        }
    }
    $__cwImpact = PetSystem::tryImpactSkill($__atkPid, $__atkPet, $__isPk, $__selfMax, $__enemyMax);
}

if ($__cwImpact && !empty($__cwImpact['use'])) {
    $__cwRaw = isset($__cwImpact['damage']) ? (float)$__cwImpact['damage'] : 0;
    $__cwAtkLine = $__cwImpact['line'];
    $__cwDefKind = 'player';
    if (isset($ncwcz2) && (int)$ncwcz2 == 2) $__cwDefKind = 'pet';
    $combat_last_result = combat_calc_damage_v2($atkStats, $defStats, array(
        'true_damage' => $__cwRaw,
        'forced_hit' => true,
        'forced_no_crit' => true,
        'attacker_kind' => 'pet',
        'defender_kind' => $__cwDefKind,
    ));
    $cwdxsh = combat_num($combat_last_result['damage']);
    $GLOBALS['__cwAtkLine'] = $__cwAtkLine;
    $GLOBALS['__cwAtkDmg'] = $cwdxsh;
} else {
$__cwDefKind = (isset($cljpost) && (int)$cljpost == 389) ? 'player' : 'monster';
if (isset($ncwcz2) && (int)$ncwcz2 == 2) $__cwDefKind = 'pet';
$combat_last_result = combat_calc_damage_v2($atkStats, $defStats, array(
    'skill_mul' => 1,
    'type' => 'phys',
    'basic_attack' => true,
    'min_damage' => 0,
    'attacker_kind' => 'pet',
    'defender_kind' => $__cwDefKind,
    'npc_id' => (isset($iniFile) && is_object($iniFile)) ? (int)$iniFile->getItem('怪物编号', '1号') : 0,
));
$cwdxsh = 0;
if (empty($combat_last_result['is_dodge'])) {
    $cwdxsh = combat_num($combat_last_result['damage']);
}

// 吸血：与玩家 sh06 同一规则（combat_calc 算出的 lifesteal_heal，回复不超过生命上限），回到宠物自己的生命
if ($cwdxsh > 0 && !empty($combat_last_result['lifesteal_heal'])) {
    $__cwHeal = combat_num($combat_last_result['lifesteal_heal']);
    $__cwHealPid = isset($wjid1) ? $wjid1 : (isset($wjid) ? $wjid : 0);
    $__cwHealPet = isset($ztcwid) && $ztcwid !== '' ? $ztcwid : (isset($cwidd) ? $cwidd : '');
    if ($__cwHeal > 0 && $__cwHealPet !== '' && $__cwHealPid) {
        $__cwSaveW = isset($wjid) ? $wjid : null;
        $__cwSaveZ = isset($zbid) ? $zbid : null;
        $wjid = $__cwHealPid;
        $zbid = $__cwHealPet;
        include("./ini/cw_ini.php");
        $__cwHp = $iniFile->getItem('宠物hp', $zbid);
        if ($__cwHp !== '' && $__cwHp !== null && $__cwHp !== false) {
            $__cwBefore = (float)$__cwHp;
            $__cwMax = 999999999.0;
            if (isset($cwsx['血']) && (float)$cwsx['血'] > 0) $__cwMax = (float)$cwsx['血'];
            $__cwNew = $__cwBefore + $__cwHeal;
            if ($__cwNew > $__cwMax) $__cwNew = $__cwMax;
            if ($__cwNew > $__cwBefore) {
                $iniFile->updItem('宠物hp', array($zbid => sprintf('%.0f', $__cwNew)));
                echo "<font color=#00AA00>吸血：宠物回复 " . sprintf('%.0f', $__cwNew - $__cwBefore) . " 点生命</font><br/>";
            }
        }
        if ($__cwSaveW !== null) $wjid = $__cwSaveW;
        if ($__cwSaveZ !== null) $zbid = $__cwSaveZ;
    }
}
}

if($cljpost ==389){


if($ncwcz2 ==2){//优先伤害宠物

$wjid=$ckid;
$zbid=$ncwidd;
include("./ini/cw_ini.php");
$ncww02=($iniFile->getItem('宠物hp',$zbid));
$__petMax = isset($ncww03) ? $ncww03 : $ncww02;
$__petDef = (isset($ncwxx1) && is_array($ncwxx1)) ? $ncwxx1 : array();
$__set = combat_settle_hp($ncww02, $__petMax, $cwdxsh, $__petDef, array(
    'allow_heal' => true,
    'heal_key' => 'pkpet2:' . $zbid,
));
$dxssh = $__set['new_hp_s'];
$cwdxsh = $__set['hp_loss'];
$iniFile->updItem('宠物hp', array($zbid => $dxssh));
include("./ini/pk_ini.php");
$iniFile->updItem('宠物伤害', array($wjid1 => $cwdxsh));
$iniFile->updItem('宠物攻击语', array($wjid1 => $__cwAtkLine));
include("./ini/cw_ini.php");
if (combat_num($dxssh) <= 0) {
    $iniFile->updItem('宠物hp', array($zbid => '0'));
    $iniFile->updItem('宠物出战状态', array($zbid => '1'));
    $dxssh = '0';
}




$wjid=$wjid1;

} else{
	
	

$wjid=$ckid;
include("./ini/zt_ini.php");
$guaiwuhp=($iniFile->getItem('玩家信息','红'));
$__pkMax = isset($nmaxhp) ? $nmaxhp : $guaiwuhp;
$__pkDef = (isset($pk_def_stats) && is_array($pk_def_stats)) ? $pk_def_stats : array();
$__set = combat_settle_hp($guaiwuhp, $__pkMax, $cwdxsh, $__pkDef, array(
    'allow_heal' => true,
    'heal_key' => 'pkplayer2:' . $ckid,
));
$dxssh = $__set['new_hp_s'];
$cwdxsh = $__set['hp_loss'];
$iniFile->updItem('玩家信息', array('红' => $dxssh));
include("./ini/pk_ini.php");
$iniFile->updItem('宠物伤害', [$wjid1 => $cwdxsh]);
$iniFile->updItem('宠物攻击语', [$wjid1 => $__cwAtkLine]);
$ncwwjsh1=$dxssh;
$wjid=$wjid1;

} 




}else {
	

	
	
	
include("./wj/cwsh04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./wj/cwsh03.php");
//////////////////造成自己伤害//////////////////
}



//////////////////////////////////////////////////宠物普攻击///////////////////////////////////////////////////


	

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	



?>


