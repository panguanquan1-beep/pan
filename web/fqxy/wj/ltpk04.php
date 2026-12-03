<?php
if (!class_exists('HunyuanBless', false)) {
    require_once dirname(__DIR__) . '/../lib/HunyuanBless.php';
}
if (isset($wjid)) HunyuanBless::onCast($wjid);







//将pk信息写入对方
include_once("./wj/combat/DamageCalculator.php");
if (combat_num($dxsh) >= 1) {
include("./ini/ltbwsx_ini.php");
$pkhp=($iniFile->getItem('擂台玩家属性','玩家hp'));
$__pkMax = $pkhp;
if (isset($nmaxhp)) $__pkMax = $nmaxhp;
$__pkDef = array();
if (isset($lt_def_stats) && is_array($lt_def_stats)) $__pkDef = $lt_def_stats;
elseif (isset($pk_def_stats) && is_array($pk_def_stats)) $__pkDef = $pk_def_stats;
$__set = combat_settle_hp($pkhp, $__pkMax, $dxsh, $__pkDef, array(
    'allow_heal' => true,
    'heal_key' => 'ltopp',
));
$pkhp = $__set['new_hp_s'];
$dxsh = $__set['hp_loss'];
$iniFile->updItem('擂台玩家属性', array('玩家hp' => $pkhp));
}	














?>


