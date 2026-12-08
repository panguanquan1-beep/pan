<?php



// 怪物 → 宠物：与玩家被怪物攻击（sh03）同一套 v2 公式：命中/闪避、暴击/抗暴、独立攻防，
// PVE 守方四率补正默认 0。不再退回旧 /300 公式。
include_once("./Battle/combat/DamageCalculator.php");
if (!function_exists('calc')) {
    include_once("./Item/func1.php");
}
$__cwDefStats = (isset($cwsx) && is_array($cwsx)) ? $cwsx : array();
if (!isset($__cwDefStats['max防御']) && isset($__cwDefStats['防御'])) {
    $__cwDefStats['max防御'] = $__cwDefStats['防御'];
}
if (function_exists('combat_pve_player_rate_adjust')) {
    $__cwDefStats = combat_pve_player_rate_adjust($__cwDefStats);
}
$__cwAtkStats = (isset($guaiwu) && is_array($guaiwu)) ? $guaiwu : array();
if (!isset($__cwAtkStats['max攻击']) && isset($__cwAtkStats['攻击'])) {
    $__cwAtkStats['max攻击'] = $__cwAtkStats['攻击'];
}
$__cwHit = combat_calc_damage_v2($__cwAtkStats, $__cwDefStats, array(
    'type' => 'phys',
    'basic_attack' => true,
    'min_damage' => 0,
    'pve' => true,
    'attacker_kind' => 'monster',
    'defender_kind' => 'pet',
));
$cwwjsh = !empty($__cwHit['is_dodge']) ? 0 : combat_num($__cwHit['damage']);

if ($cwwjsh>=0) {
	
//调用cw.ini是否存在
include("./State/cw_ini.php");
$ztcwhp=($iniFile->getItem('宠物hp',$ztcwid));
$__cwMax = 0;
if (isset($cwsx) && is_array($cwsx) && isset($cwsx['血'])) $__cwMax = $cwsx['血'];
$__set = combat_settle_hp($ztcwhp, $__cwMax, $cwwjsh, isset($cwsx) ? $cwsx : array(), array(
    'allow_heal' => true,
    'heal_key' => 'mypet:' . $ztcwid,
));
$cwwjssh = $__set['new_hp_s'];
$cwwjsh = $__set['hp_loss'];
if (isset($__pvePetLoss)) $__pvePetLoss = combat_hp_removed($ztcwhp, $cwwjssh);
$iniFile->updItem('宠物hp', array($ztcwid => $cwwjssh));

if (combat_num($cwwjssh) <= 0) {
$cwwjssh = '0';
$iniFile->updItem('宠物hp', array($ztcwid => '0'));
include("./State/npc_ini.php");
$iniFile->updItem('怪物编号', array('初始' => '3'));//宠物阵亡，生命归零下阵，不回满血
include("./State/cw_ini.php");
$iniFile->updItem('宠物出战状态', array($ztcwid => '1'));
class_exists('PetSystem');
if (class_exists('PetSystem', false) && isset($wjid)) {
    PetSystem::markRest($wjid, $ztcwid);
}
}






}else {
}










?>


