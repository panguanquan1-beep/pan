<?php

//获取自己属性
//调用zt.ini是否存在
include("./State/zt_ini.php");
include("./Battle/ztt.php");

include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
//动态祝福加成数据
include("./Battle/zfzt.php");

//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
$cljpost=$yymid;
//获取返回战斗页面






if($cljpost ==389){


if($ncww02 >0){//优先获得宠物数据
//获取玩家属性
include("./State/pkxx_ini.php");
# 获取一个分类下所有数据$
$guaiwu=($iniFile->getCategory('怪物2号属性'));

} else{
//获取玩家属性
include("./State/pkxx_ini.php");	
# 获取一个分类下所有数据$
$guaiwu=($iniFile->getCategory('怪物1号属性'));

} 


} else{
//获取怪物属性
include("./State/npc_ini.php");
include_once("./Battle/group_battle.php");
if (function_exists('gb_sync_indie_heal')) {
    gb_sync_indie_heal($iniFile);
}
# 获取一个分类下所有数据$
$guaiwu=($iniFile->getCategory('怪物1号属性'));
} 


$gw1=$guaiwu[冰攻]-$wjxx1[冰防];
$gw2=$guaiwu[火攻]-$wjxx1[火防];
$gw3=$guaiwu[雷攻]-$wjxx1[雷防];
$gw4=$wjxx1[冰攻]-$guaiwu[冰防];
$gw5=$wjxx1[火攻]-$guaiwu[火防];
$gw6=$wjxx1[雷攻]-$guaiwu[雷防];
$gg1=$gw1+$gw2+$gw3;
$gg2=$gw4+$gw5+$gw6;
//伤害公式


include("./State/jn_ini.php");
// 技能等级必须按技能编号取。战斗页会把 $npcc 改成怪物编号，不能用 $npcc 当技能 id。
$__skillIdForLv = 0;
if (isset($jnidd) && (int)$jnidd > 0) {
    $__skillIdForLv = (int)$jnidd;
} elseif (isset($jnid) && (int)$jnid > 0) {
    $__skillIdForLv = (int)$jnid;
} elseif (isset($npcc) && (int)$npcc > 0) {
    $__skillIdForLv = (int)$npcc;
}
$jnlvl=($iniFile->getItem('技能等级',$__skillIdForLv));
if (!class_exists('MenpaiSkillSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MenpaiSkillSystem');
}
include_once __DIR__ . '/combat/DamageCalculator.php';
if (MenpaiSkillSystem::isSectSkill($__skillIdForLv)) {
    $jnlvl = max(1, min(8, (int)$jnlvl));
    $jnsh = MenpaiSkillSystem::levelMultiplier($jnlvl);
    $kcmp = MenpaiSkillSystem::manaCost($__skillIdForLv);
    return;
}
$jnsh = combat_official_level_mul($jnlvl);
$kcmp = 10;
if ((int)$jnlvl == 2) $kcmp = 15;
elseif ((int)$jnlvl == 3) $kcmp = 20;
elseif ((int)$jnlvl == 4) $kcmp = 25;
elseif ((int)$jnlvl == 5) $kcmp = 30;
elseif ((int)$jnlvl == 6) $kcmp = 35;
elseif ((int)$jnlvl == 7) $kcmp = 40;
elseif ((int)$jnlvl == 8) $kcmp = 45;
elseif ((int)$jnlvl == 9) $kcmp = 50;
elseif ((int)$jnlvl == 10) $kcmp = 60;
elseif ((int)$jnlvl == 11) $kcmp = 70;




?>


