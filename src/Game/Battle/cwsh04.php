<?php








//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
//获取返回战斗页面

if($yymid==130){
	
	
if ($cwdxsh>0) {
include("./State/npc_ini.php");
$npcc=($iniFile->getItem('怪物编号','1号'));
$bossid=$npcc;
include("./State/boss_ini.php");
include_once("./Battle/combat/DamageCalculator.php");
$guaiwuhp=($iniFile->getItem('世界BOSS属性','血'));
$__def = (isset($guaiwu) && is_array($guaiwu)) ? $guaiwu : array();
$__set = combat_settle_hp($guaiwuhp, $guaiwuhp, $cwdxsh, $__def, array(
    'npc_id' => isset($npcc) ? (int)$npcc : 0,
    'slot' => 1,
    'heal_key' => 'cwboss:' . (isset($npcc) ? $npcc : '0'),
));
$dxssh = $__set['new_hp_s'];
$cwdxsh = $__set['hp_loss'];
if (isset($__pvePetDamage)) $__pvePetDamage = combat_hp_removed($guaiwuhp, $dxssh);
$iniFile->updItem('世界BOSS属性', array('血' => $dxssh));
}else {
}

}else{
if ($cwdxsh>0) {
include("./State/npc_ini.php");
$__gbSlot = isset($GLOBALS['__gbTarget']) ? (int)$GLOBALS['__gbTarget'] : 1;
if ($__gbSlot < 1 || $__gbSlot > 3) $__gbSlot = 1;
$__gbCat = '怪物' . $__gbSlot . '号属性';
include_once("./Battle/combat/DamageCalculator.php");
$__gbHp = $iniFile->getItem($__gbCat, 'hp');
$__def = $iniFile->getCategory($__gbCat);
if (!is_array($__def)) $__def = (isset($guaiwu) && is_array($guaiwu)) ? $guaiwu : array();
$__max = isset($__def['maxhp']) ? $__def['maxhp'] : $__gbHp;
$__npc = (int)$iniFile->getItem('怪物编号', $__gbSlot . '号');
$__set = combat_settle_hp($__gbHp, $__max, $cwdxsh, $__def, array(
    'npc_id' => $__npc,
    'slot' => $__gbSlot,
    'heal_key' => $__npc . ':' . $__gbSlot,
));
$dxssh = $__set['new_hp_s'];
$cwdxsh = $__set['hp_loss'];
if (isset($__pvePetDamage)) $__pvePetDamage = combat_hp_removed($__gbHp, $dxssh);
$iniFile->updItem($__gbCat, array('hp' => $dxssh));

}else {
}
}











?>


