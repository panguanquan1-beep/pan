<?php
if (!class_exists('HunyuanBless', false)) {
    class_exists('HunyuanBless');
}
$__hyAdd = 0;
if (isset($wjid)) $__hyAdd = (int)HunyuanBless::onCast($wjid);
if ($__hyAdd > 0) {
    $GLOBALS['__battle_heal_echoed'] = 1;
    $GLOBALS['__hunyuan_mp_gain'] = (int)($GLOBALS['__hunyuan_mp_gain'] ?? 0) + $__hyAdd;
}





//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
//获取返回战斗页面

if($yymid==130){


if ($dxsh>0) {
include("./State/npc_ini.php");
$npcc=($iniFile->getItem('怪物编号','1号'));
$bossid=$npcc;

/*
if ($wjid==10000009) {
$dxsh=800000000;
}else {
}

*/

include("./State/boss_ini.php");
include_once("./Battle/combat/DamageCalculator.php");
$guaiwuhp=($iniFile->getItem('世界BOSS属性','血'));
$__bossDef = array('hp' => $guaiwuhp, 'maxhp' => $guaiwuhp);
if (isset($guaiwu) && is_array($guaiwu)) $__bossDef = $guaiwu;
$__bossSet = combat_settle_hp($guaiwuhp, isset($__bossDef['maxhp']) ? $__bossDef['maxhp'] : $guaiwuhp, $dxsh, $__bossDef, array(
    'npc_id' => isset($npcc) ? (int)$npcc : 0,
    'slot' => 1,
    'heal_key' => 'boss:' . (isset($npcc) ? $npcc : '0'),
));
$dxssh = $__bossSet['new_hp_s'];
$dxsh = $__bossSet['hp_loss'];
if (isset($__pveMonsterLoss)) $__pveMonsterLoss[1] = combat_hp_removed($guaiwuhp, $dxssh);
$iniFile->updItem('世界BOSS属性', array('血' => $dxssh));
}else {
}


} elseif($yymid ==389){
	


if($ncww02 >0){//优先伤害宠物
include_once("./Battle/combat/DamageCalculator.php");
$ncwwjsh=$dxsh;
$wjid=$ckid;
$zbid=$ncwidd;
include("./State/cw_ini.php");
$__petHpNow = $iniFile->getItem('宠物hp',$zbid);
if ($__petHpNow === '' || $__petHpNow === null) $__petHpNow = $ncww02;
$__petMax = (isset($ncww03) ? $ncww03 : $__petHpNow);
$__petDef = (isset($ncwxx1) && is_array($ncwxx1)) ? $ncwxx1 : array('hp' => $__petHpNow, 'maxhp' => $__petMax);
$__petSet = combat_settle_hp($__petHpNow, $__petMax, $dxsh, $__petDef, array(
    'allow_heal' => true,
    'heal_key' => 'pkpet:' . $zbid,
));
$dxssh = $__petSet['new_hp_s'];
$dxsh = $__petSet['hp_loss'];
$ncwwjsh = $dxsh;
$iniFile->updItem('宠物hp', array($zbid => $dxssh));
if (combat_num($dxssh) <= 0) {
    $iniFile->updItem('宠物hp', array($zbid => '0'));
    $iniFile->updItem('宠物出战状态', array($zbid => '1'));
    $dxssh = '0';
}
include("./State/pk_ini.php");
$iniFile->updItem('玩家伤害', array($wjid1 => $ncwwjsh));
$jnmz1="对你使用了对你使用了一招".$jnmz;
$iniFile->updItem('玩家攻击语', array($wjid1 => $jnmz1));
$wjid=$wjid1;

} else{
include_once("./Battle/combat/DamageCalculator.php");
$ncwwjsh=$dxsh;	
$wjid=$ckid;
include("./State/zt_ini.php");
$guaiwuhp=($iniFile->getItem('玩家信息','红'));
$__pkMax = $guaiwuhp;
if (isset($nmaxhp)) $__pkMax = $nmaxhp;
$__pkDef = array('hp' => $guaiwuhp, 'maxhp' => $__pkMax);
if (isset($pk_def_stats) && is_array($pk_def_stats)) $__pkDef = $pk_def_stats;
$__pkSet = combat_settle_hp($guaiwuhp, $__pkMax, $dxsh, $__pkDef, array(
    'allow_heal' => true,
    'heal_key' => 'pkplayer:' . $ckid,
));
$dxssh = $__pkSet['new_hp_s'];
$dxsh = $__pkSet['hp_loss'];
$ncwwjsh = $dxsh;
$iniFile->updItem('玩家信息', array('红' => $dxssh));
include("./State/pk_ini.php");
$iniFile->updItem('玩家伤害', array($wjid1 => $ncwwjsh));
$jnmz1="对你使用了对你使用了一招".$jnmz;
$iniFile->updItem('玩家攻击语', array($wjid1 => $jnmz1));
$ncwwjsh1=$dxssh;

$wjid=$wjid1;

} 






}else{
include("./State/npc_ini.php");
// 群战时写到当前目标槽（默认 1 号）；不要动 怪物2号属性['初始']（那是返回战斗页 id）
$__gbSlot = isset($GLOBALS['__gbTarget']) ? (int)$GLOBALS['__gbTarget'] : 1;
if ($__gbSlot < 1 || $__gbSlot > 3) $__gbSlot = 1;
// 击晕/冰冻：玩家本回合被控则本次伤害作废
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
$__ccMsgs = array();
$__pvePlayerBlocked = CombatControl::playerBlocked($iniFile, $__ccMsgs);
if ($__pvePlayerBlocked) {
    $dxsh = 0;
    foreach ($__ccMsgs as $__m) echo "<font color=#FF6600>" . htmlspecialchars($__m, ENT_QUOTES, 'UTF-8') . "</font><br/>";
}
if (isset($guaiwu['hp'])) {
    $__gbHpNow = $guaiwu['hp'];
} elseif (isset($guaiwu[hp])) {
    $__gbHpNow = $guaiwu[hp];
} else {
    $__gbHpNow = $iniFile->getItem('怪物' . $__gbSlot . '号属性', 'hp');
}
// 武财神试炼场：识别塔怪（31200/31120）
$__wcsId = (int)$iniFile->getItem('怪物编号', $__gbSlot . '号');
$__wcsPid = isset($wjid) ? (int)$wjid : (isset($GLOBALS['wjid']) ? (int)$GLOBALS['wjid'] : 0);
$__wcsFloorNow = 0;
class_exists('WucaiTrial');
if ($__wcsPid > 0 && WucaiTrial::isTowerNpc($__wcsId)) {
    $__wcsFloorNow = WucaiTrial::currentFloor($__wcsPid);
    // 本地 32 位 PHP 无法承载 666 亿血量/376 亿自愈，测试掉落时用一口价斩杀；player_kv 可随时关闭
    if (WucaiTrial::testClear($__wcsPid)) {
        $dxsh = $__gbHpNow;
        echo "<font color=#FF0000>【试炼场·测试斩杀】本回合直接击穿第" . $__wcsFloorNow . "层守卫。</font><br/>";
    }
}
include_once("./Battle/combat/DamageCalculator.php");
$__wcsHealNow = WucaiTrial::isTowerNpc($__wcsId) ? (float)WucaiTrial::healValue($__wcsPid, $__wcsFloorNow) : 0.0;
$__defForSettle = (isset($guaiwu) && is_array($guaiwu)) ? $guaiwu : array();
$__maxHpNow = 0;
if (isset($__defForSettle['maxhp'])) $__maxHpNow = $__defForSettle['maxhp'];
elseif (isset($__defForSettle['max血'])) $__maxHpNow = $__defForSettle['max血'];
if ((function_exists('combat_num') ? combat_num($__maxHpNow) : (float)$__maxHpNow) <= 0) $__maxHpNow = $__gbHpNow;
if (WucaiTrial::isTowerNpc($__wcsId) && $__wcsHealNow > 0) {
    $__haveHeal = (isset($__defForSettle['自愈']) && (float)$__defForSettle['自愈'] > 0);
    if (!$__haveHeal) $__defForSettle['自愈'] = $__wcsHealNow;
}
$__allowHeal = true;
if (WucaiTrial::isTowerNpc($__wcsId) && $__wcsPid > 0 && WucaiTrial::testClear($__wcsPid)) {
    $__allowHeal = false;
}
$__set = combat_settle_hp($__gbHpNow, $__maxHpNow, $dxsh, $__defForSettle, array(
    'npc_id' => $__wcsId,
    'slot' => $__gbSlot,
    'heal_key' => $__wcsId . ':' . $__gbSlot,
    'allow_heal' => $__allowHeal,
));
$dxssh = $__set['new_hp_s'];
$dxsh = $__set['hp_loss'];
if (isset($__pveMonsterLoss)) $__pveMonsterLoss[$__gbSlot] = combat_hp_removed($__gbHpNow, $dxssh);
$iniFile->updItem('怪物' . $__gbSlot . '号属性', array('hp' => $dxssh));
// 只累计本场实际掉血（已过金刚）；自愈只在 settle 里发生一次。
if (WucaiTrial::isTowerNpc($__wcsId)) {
    WucaiTrial::addBattleDamage($__wcsPid, $dxsh);
} elseif ($__wcsId > 0 && isset($wjid)) {
    WucaiTrial::addBattleDamage((int)$wjid, $dxsh);
}
// 击晕/冰冻/麻痹：命中后按累计几率给怪物上控制
$__ccPid = isset($wjid) ? (int)$wjid : (isset($GLOBALS['wjid']) ? (int)$GLOBALS['wjid'] : 0);
$__ccNpc = (int)$iniFile->getItem('怪物编号', $__gbSlot . '号');
$__ccFloor = 0;
if ($__ccPid > 0 && $__ccNpc > 0) {
    class_exists('WucaiTrial');
    if (WucaiTrial::isTowerNpc($__ccNpc)) $__ccFloor = WucaiTrial::currentFloor($__ccPid);
    if (!empty($GLOBALS['__control_rolled'])) {
        // 命中前的控制判定已在 sh06/sh07 完成，避免同一击重复 roll。
        if (!empty($GLOBALS['__control_messages'])) {
            foreach ($GLOBALS['__control_messages'] as $__m) {
                echo "<font color=#00AEEF>" . htmlspecialchars($__m, ENT_QUOTES, 'UTF-8') . "</font><br/>";
            }
        }
    } else {
        $__ccHitMsgs = array();
        $__ccStats = isset($wjxx1) && is_array($wjxx1) ? $wjxx1 : null;
        CombatControl::afterPlayerHit($iniFile, $__ccPid, $__ccNpc, $__ccFloor, $__ccHitMsgs, $__ccStats);
        foreach ($__ccHitMsgs as $__m) echo "<font color=#00AEEF>" . htmlspecialchars($__m, ENT_QUOTES, 'UTF-8') . "</font><br/>";
    }
}



}









?>


