<?php




//调用大数运算
include("./Item/func1.php");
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
$__newSectSkillId = isset($jnidd) ? (int)$jnidd : 0;
// 师门技能现用 101-106；官方 4排山/5举火/7风波未宁/8风波十二叉/11天师正道/12五雷咒走下面旧分支。
if (MenpaiSkillSystem::isSectSkill($__newSectSkillId)) {
    $__skillInfo = MenpaiSkillSystem::skill($__newSectSkillId);
    $jnmz = $__skillInfo['short'];
    if (!empty($GLOBALS['__skillYiKou'])) {
        $GLOBALS['__sectSkillId'] = $__newSectSkillId;
        $kcmp = 0;
        $mppppd = 2;
        $shxs = isset($GLOBALS['__skillShxs']) ? (float)$GLOBALS['__skillShxs'] : 1.0;
        $shxss = $shxs;
        $jnsh = 1.0;
        $GLOBALS['__formula_opts'] = (isset($GLOBALS['__skillOpts']) && is_array($GLOBALS['__skillOpts'])) ? $GLOBALS['__skillOpts'] : array();
        if ($__skillInfo['type'] === 'magic') {
            $combat_defense_key = '魔防';
            include("./Battle/sh07.php");
            unset($combat_defense_key);
        } else {
            include("./Battle/sh06.php");
        }
        include("./Battle/sh04.php");
        include("./Battle/sh03.php");
        return;
    }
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
    $__skillLevelBefore = (int)$__skillNow['level'];
    $__skillLevelBefore = max(1, min(8, $__skillLevelBefore));
    $__skillCost = MenpaiSkillSystem::manaCost($__newSectSkillId);
    include("./State/zt_ini.php");
    $__skillMp = (int)$iniFile->getItem('玩家信息', '蓝');
    if ($__skillMp < $__skillCost) {
        $wjsh = 0; $dxsh = 0; $mppppd = 1;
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
    // 供 sect_skill_multi 使用：不要依赖后面可能被 jn_ini 改掉的 $jnidd
    $GLOBALS['__sectSkillId'] = $__newSectSkillId;
    $__skillIsPvp = (isset($cljpost) && (int)$cljpost === 389);
    $__sectMul = MenpaiSkillSystem::skillMultiplier($__newSectSkillId, $__skillLevelBefore, $__skillIsPvp);
    $kcmp = $__skillCost; $mppppd = 2; $shxs = $__sectMul; $shxss = $__sectMul;
    $jnsh = 1.0;
    $GLOBALS['__formula_opts'] = MenpaiSkillSystem::formulaOpts($__newSectSkillId, $__skillLevelBefore, $__skillIsPvp);
    if ($__skillInfo['type'] === 'magic') {
        $combat_defense_key = '魔防';
        include("./Battle/sh07.php");
        unset($combat_defense_key);
    } else {
        include("./Battle/sh06.php");
    }
    include("./Battle/sh04.php");
    include("./Battle/sh03.php");
    // 熟练度仍在后台正常累计并自动升级，但战斗页面不显示熟练度提示。
    return;
}
if ($jnidd==1) {
//////////////////////////////////////////////////普攻///////////////////////////////////////////////////	
$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;
include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////

//////////////////////////////////////////////////普攻///////////////////////////////////////////////////	

} elseif ($jnidd==2) {
//////////////////////////////////////////////////挥砍///////////////////////////////////////////////////	
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}



//////////////////////////////////////////////////挥砍///////////////////////////////////////////////////

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招挥砍</font>"."<br>";	
} elseif ($jnidd==3) {
	
	
	
	

	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////	
if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);
	


$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;
include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}
//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////
	
	
} elseif ($jnidd==4) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////	
if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);
	


$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;
include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}
// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招排山倒海</font>"."<br>";	

//////////////////////////////////////////////////排山倒海///////////////////////////////////////////////////
	
	
	
	//////////////////////////////////////////////////举火烧天势///////////////////////////////////////////////////
} elseif ($jnidd==5) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招举火烧天势</font>"."<br>";	

		//////////////////////////////////////////////////举火烧天势///////////////////////////////////////////////////


		
		
		//////////////////////////////////////////////////霸王枪///////////////////////////////////////////////////
} elseif ($jnidd==6) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}
// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招霸王枪</font>"."<br>";	

		//////////////////////////////////////////////////霸王枪///////////////////////////////////////////////////
	

	
	//////////////////////////////////////////////////风波未宁///////////////////////////////////////////////////
} elseif ($jnidd==7) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;


include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}
// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招风波未宁</font>"."<br>";	
		//////////////////////////////////////////////////风波未宁///////////////////////////////////////////////////

		
		
		//////////////////////////////////////////////////风波十二叉///////////////////////////////////////////////////
} elseif ($jnidd==8) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh06.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招风波十二叉</font>"."<br>";	
		//////////////////////////////////////////////////风波十二叉///////////////////////////////////////////////////
	

	
	//////////////////////////////////////////////////佛光普度///////////////////////////////////////////////////
} elseif ($jnidd==9) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招佛光普度</font>"."<br>";
		//////////////////////////////////////////////////佛光普度///////////////////////////////////////////////////

		
		
		//////////////////////////////////////////////////如来神掌///////////////////////////////////////////////////
} elseif ($jnidd==10) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招如来神掌</font>"."<br>";
		//////////////////////////////////////////////////如来神掌///////////////////////////////////////////////////
	
			
		
		
	//////////////////////////////////////////////////天师正道///////////////////////////////////////////////////
} elseif ($jnidd==11) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}
// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招天师正道</font>"."<br>";
		//////////////////////////////////////////////////天师正道///////////////////////////////////////////////////

		
		
		//////////////////////////////////////////////////五雷咒///////////////////////////////////////////////////
} elseif ($jnidd==12) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招五雷咒</font>"."<br>";
		//////////////////////////////////////////////////五雷咒///////////////////////////////////////////////////
	
				
		
	
	
	
	
	
	
		//////////////////////////////////////////////////迷魂心法///////////////////////////////////////////////////
} elseif ($jnidd==13) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}


// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招迷魂心法</font>"."<br>";
		//////////////////////////////////////////////////迷魂心法///////////////////////////////////////////////////

		
		
		//////////////////////////////////////////////////回梦心法///////////////////////////////////////////////////
} elseif ($jnidd==14) {
	//扣除mp

include("./Battle/sh05.php");//调用技能消耗mp
	if ($wjxx[蓝]>=$kcmp) {	
$ckmpr=$wjxx[蓝]-$kcmp;
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['蓝' => $ckmpr]);

$mppppd=2;	
$shxs = combat_official_base_mul($jnidd);
$shxss = $shxs;

include("./Battle/sh07.php");//造成对象伤害运算
include("./Battle/sh04.php");//造成对象伤害写入数据


//////////////////造成对象伤害//////////////////
//////////////////造成自己伤害//////////////////
include("./Battle/sh03.php");
//////////////////造成自己伤害//////////////////
}else {	
$wjsh=0;
$dxsh=0;
$mppppd=1;
}

// 参考服战斗页不显示出招提示 // echo "<font color=red>你对".$nname."使用了一招回梦心法</font>"."<br>";
		//////////////////////////////////////////////////回梦心法///////////////////////////////////////////////////
	
				
		
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
} else{	

} 


?>


