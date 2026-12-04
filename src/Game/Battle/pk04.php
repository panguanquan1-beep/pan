<?php
if (!class_exists('HunyuanBless', false)) {
    class_exists('HunyuanBless');
}
$__hyAdd = 0;
if (isset($wjid)) $__hyAdd = (int)HunyuanBless::onCast($wjid);
if ($__hyAdd > 0) {
    echo "内力+" . $__hyAdd . "<br/>";
    $GLOBALS['__battle_heal_echoed'] = 1;
    $GLOBALS['__hunyuan_mp_gain'] = $__hyAdd;
}





//将pk信息写入对方
$wjid=$wjid1;
include("./State/zt_ini.php");
$username=($iniFile->getItem('玩家信息','玩家名字'));
//将pk信息写入对方
class_exists('PkBattle');
$__pk04Name = PkBattle::skillName(isset($jnid) ? $jnid : 0);
$pkmsg = "对你使用了一招" . $__pk04Name;
$wjid=$ckid;
include("./State/pkblxx_ini.php");
$iniFile->updItem('玩家名字', [$wjid1 => $username]);
$iniFile->updItem('玩家攻击语', [$wjid1 => $pkmsg]);
$iniFile->updItem('玩家伤害', array($wjid1 => $dxsh));
//将pk信息写入对方
include_once("./Battle/combat/DamageCalculator.php");
if (combat_num($dxsh) >= 1) {
include("./State/zt_ini.php");
$pkhp=($iniFile->getItem('玩家信息','红'));
$__pkMax = $pkhp;
if (isset($nmaxhp)) $__pkMax = $nmaxhp;
$__pkDef = (isset($pk_def_stats) && is_array($pk_def_stats)) ? $pk_def_stats : array();
$__set = combat_settle_hp($pkhp, $__pkMax, $dxsh, $__pkDef, array(
    'allow_heal' => true,
    'heal_key' => 'pkopp:' . (isset($ckid) ? $ckid : 0),
));
$pkhp = $__set['new_hp_s'];
$dxsh = $__set['hp_loss'];
$iniFile->updItem('玩家信息', array('红' => $pkhp));
}	






$wjid=$wjid1;












?>


