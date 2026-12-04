<?php

$gw1=$nbg-$obf;
$gw2=$nhg-$ohf;
$gw3=$nlg-$olf;
$gw4=$obg-$nbf;
$gw5=$ohg-$nhf;
$gw6=$olg-$nlf;
$gg1=$gw1+$gw2+$gw3;
$gg2=$gw4+$gw5+$gw6;

include("./State/jn_ini.php");
include_once("./Battle/combat/DamageCalculator.php");
$jnlvl=($iniFile->getItem('技能等级',$npcc));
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

//调用大数运算
include("./Item/func1.php");
if (!class_exists('PlayerBless', false)) {
    if (!class_exists('PlayerBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerBless');
}
}
// 只在本请求缩放一次：对方有玄武则降我的攻，自己有玄武则降对方反击的攻
if (isset($ckid) && $ckid) {
    PlayerBless::scalePkAttack($omaxgj, $omaxmg, $ckid);
}
if (isset($wjid) && $wjid) {
    PlayerBless::scalePkAttack($nmaxgj, $nmaxmg, $wjid);
}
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
$__newSectSkillId = isset($jnid) ? (int)$jnid : (isset($npcc) ? (int)$npcc : 0);
if (MenpaiSkillSystem::isSectSkill($__newSectSkillId)) {
    $__skillInfo = MenpaiSkillSystem::skill($__newSectSkillId);
    $jnmz = $__skillInfo['short'];
    $__weaponError = '';
    if (!MenpaiSkillSystem::weaponCheck($wjid, $__newSectSkillId, $__weaponError)) {
        echo '<font color=red>' . htmlspecialchars($__weaponError, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        return;
    }
    $__skillNow = MenpaiSkillSystem::current($wjid, $__newSectSkillId);
    if (!$__skillNow) {
        echo '<font color=red>你尚未学会这项门派技能，不能使用。</font><br/>';
        return;
    }
    $__skillLevelBefore = max(1, min(8, (int)$__skillNow['level']));
    $__skillCost = MenpaiSkillSystem::manaCost($__newSectSkillId);
    include("./State/zt_ini.php");
    $__skillMp = (int)$iniFile->getItem('玩家信息', '蓝');
    if ($__skillMp < $__skillCost) {
        $dxsh = 0; $mppppd = 1;
        echo "<font color=black>对不起！你的MP不足以使用" . $jnmz . "（需要" . $__skillCost . "点魔力）</font><br/>";
        return;
    }
    // 先记录一次施放；若技能表写入失败，不扣魔力也不发动技能。
    $__skillUse = MenpaiSkillSystem::recordUse($wjid, $__newSectSkillId);
    if (!$__skillUse) {
        echo '<font color=red>技能数据保存失败，本次技能未发动，也未扣除魔力。请联系GM检查。</font><br/>';
        return;
    }
    $__skillMp -= $__skillCost;
    $iniFile->updItem('玩家信息', array('蓝' => $__skillMp));
    if (isset($wjxx) && is_array($wjxx)) $wjxx['蓝'] = $__skillMp;
    $__sectMul = MenpaiSkillSystem::skillMultiplier($__newSectSkillId, $__skillLevelBefore, true);
    $mppppd = 2; $shxs = $__sectMul;
    $jnsh = 1.0;
    $GLOBALS['__formula_opts'] = MenpaiSkillSystem::formulaOpts($__newSectSkillId, $__skillLevelBefore, true);
    if ($__skillInfo['type'] === 'magic') {
        include("./Battle/pk07.php");
    } else {
        include("./Battle/pk06.php");
    }

    include("./Battle/pk04.php");
    include("./Battle/pk03.php");
    // 熟练度仍在后台正常累计并自动升级，但战斗页面不显示熟练度提示。
    return;
}

if ($jnid==1) {

//////////////////////////////////////////////////普攻///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;
include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////

//////////////////////////////////////////////////普攻///////////////////////////////////////////////////	
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招普攻</font>"."<br>";	
} elseif ($jnid==2) {


//////////////////////////////////////////////////挥砍///////////////////////////////////////////////////	



$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////挥砍///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招挥砍</font>"."<br>";	


} elseif ($jnid==3) {


//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招排山倒海</font>"."<br>";	



} elseif ($jnid==4) {


//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招排山倒海</font>"."<br>";	


} elseif ($jnid==5) {


//////////////////////////////////////////////////举火烧天势///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////举火烧天势///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招举火烧天势</font>"."<br>";	


} elseif ($jnid==6) {


//////////////////////////////////////////////////霸王枪///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////霸王枪///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招举火烧天势</font>"."<br>";	



} elseif ($jnid==7) {


//////////////////////////////////////////////////风波未宁///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////风波未宁///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招风波未宁</font>"."<br>";	

} elseif ($jnid==8) {


//////////////////////////////////////////////////风波十二叉///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk06.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////风波十二叉///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招风波十二叉</font>"."<br>";	




} elseif ($jnid==9) {


//////////////////////////////////////////////////佛光普度///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////佛光普度///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招佛光普度</font>"."<br>";	





} elseif ($jnid==10) {


//////////////////////////////////////////////////如来神掌///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////如来神掌///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招如来神掌</font>"."<br>";	


} elseif ($jnid==11) {


//////////////////////////////////////////////////天师正道///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////天师正道///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招天师正道</font>"."<br>";	




} elseif ($jnid==12) {


//////////////////////////////////////////////////五雷咒///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////五雷咒///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招五雷咒</font>"."<br>";	



} elseif ($jnid==13) {


//////////////////////////////////////////////////迷魂心法///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////迷魂心法///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招迷魂心法</font>"."<br>";	



} elseif ($jnid==14) {


//////////////////////////////////////////////////回梦心法///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnid);
$shxss = $shxs;

include("./Battle/pk07.php");//造成对象伤害运算
include("./Battle/pk04.php");//造成对象伤害写入数据
//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/pk03.php");
//////////////////造成自己伤害//////////////////


//////////////////////////////////////////////////回梦心法///////////////////////////////////////////////////
// 官方战斗页改由模板输出出招语 // echo "<font color=red>你对".$nmz."使用了一招迷魂心法</font>"."<br>";	










} else{

}















?>


