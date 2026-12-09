<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}



$__pkRenderOnly = !empty($GLOBALS['__pkRenderOnly']);
if ($__pkRenderOnly) {
    if (isset($wjid1) && (int)$wjid1 > 0) $wjid = $wjid1;
    $zsspd = 1;
    // 以玩家当前真正出战的宠物为准，忽略「初始」占位，避免空的「宠物 / 生命(/)」残留。
    include_once dirname(__FILE__) . '/../Battle/pk_official.php';
    $cwcz2 = 1;
    $cwidd = '';
    $cww01 = '';
    $cww02 = '';
    $cww03 = '';
    if (function_exists('pk_official_out_pet')) {
        $__outPet = pk_official_out_pet();
        $__outName = (is_array($__outPet) && isset($__outPet['name'])) ? trim((string)$__outPet['name']) : '';
        if ($__outName !== '' && $__outName !== '123') {
            $cwcz2 = !empty($__outPet['dead']) ? 3 : 2;
            $cwidd = $__outPet['id'];
            $cww01 = $__outName;
            $cww02 = $__outPet['hp'];
            $cww03 = $__outPet['maxhp'];
        }
    }
}

//阻塞代码防止出现脏数据
if (!$__pkRenderOnly) {
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
}
if($zsspd==1){
if (!$__pkRenderOnly) {



include("./State/user_ini.php");
$yymid=($iniFile->getItem('最后页面id','页面id'));
if ((int)($npcc ?? 0) === QuestCargoChest::NPC_LEGACY
    && !QuestCargoChest::visible($wjid, $iniFile->getItem('地图坐标', 'x'), $iniFile->getItem('地图坐标', 'y'))) {
    include_once("./Front/helpers.php");
    echo "这里暂时没有可打开的宝箱。<br/>" . cmd_back_game() . "<br/>";
    include("./State/jsini.php");
    return;
}


include("./State/npc_ini.php");
include_once("./Battle/battle_return.php");
class_exists('WucaiTrial');
// 试炼场内任何非塔怪编号（旧链接 31120、旧缓存 9314 等）统一归一到 31200，
// 保证战斗属性/名称都由当前层重新生成，不再复用灵气固元心法的缓存。
if (WucaiTrial::onTowerMap(isset($wjid) ? (int)$wjid : 0)
    && (!isset($npcc) || !WucaiTrial::isTowerNpc($npcc))) {
    $npcc = WucaiTrial::NPC_ID;
}
// 武财神：地图上第一次点守卫时，上一页可能是 10（战斗恢复页），不能沿用旧「灵气固元心法」的怪物缓存；
// 只有缓存怪物不是塔怪编号、或缓存血量已为 0（已击杀/换层）时才强制重新初始化；
// 正在打的塔怪（编号 31200 且血量>0）照常恢复，避免吃药/放技能回来被重置满血。
$__wcsMon = (int)$iniFile->getItem('怪物编号', '1号');
$__wcsHpCache = $iniFile->getItem('怪物1号属性', 'hp');
$__wcsFresh = WucaiTrial::isTowerNpc(isset($npcc) ? (int)$npcc : 0)
    && (!isset($cmdd) || ((int)$cmdd !== 348 && (int)$cmdd !== 249))
    && (!WucaiTrial::isTowerNpc($__wcsMon) || (float)$__wcsHpCache <= 0);
if($__wcsFresh||$yymid==1||$yymid==2||$yymid==3||$yymid==4||$yymid==5||$yymid==6||$yymid==7||$yymid==18||$yymid==20||$yymid==313||$yymid==351||$yymid==123||$yymid==763){
 $iniFile->updItem('怪物2号属性', ['初始' => '10']);//写入战斗页面

// 武财神试炼场：当层今日已击杀则不再刷新，禁止重复开战刷奖励
if (WucaiTrial::isTowerNpc($npcc)) {
    $__wcsF = WucaiTrial::currentFloor($wjid);
    if ($__wcsF <= WucaiTrial::todayMax($wjid)) {
        echo "<font color=black>本层武财神今日已被击杀，本层不再刷新；请点击战胜页面的【进入下一层】继续。</font><br/>";
        echo WucaiTrial::sceneLink($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
}

 include("./Dialogue/npcxx.php");//攻击模板
 
 include("./State/npc_ini.php");
 
//第一次战斗将怪物属性写入	
// 击晕/冰冻状态：每场战斗清零
$iniFile->updItem('战斗控制', ['怪物' => '', '玩家' => '']);
$iniFile->updItem('怪物编号', ['1号' => $npcc]);
$__npcLevel = isset($ndj) ? (int)$ndj : 1;
if ($__npcLevel < 1) $__npcLevel = 1;
$__npcMaxHp = isset($nmaxhp) ? $nmaxhp : $nhp;
$iniFile->updItem('怪物1号属性', array(
    'hp' => $nhp,
    'maxhp' => $__npcMaxHp,
    '等级' => $__npcLevel,
    'mp' => $nmp,
    '攻击' => $ngj,
    'max攻击' => $ngj,
    '魔攻' => $nmg,
    'max魔攻' => $nmg,
    '防御' => $nfy,
    'max防御' => $nfy,
    '魔防' => $nmf,
    '冰攻' => $nbg,
    '火攻' => $nhg,
    '雷攻' => $nlg,
    '冰防' => $nbf,
    '火防' => $nhf,
    '雷防' => $nlf,
    '自愈' => isset($nselfheal) ? $nselfheal : 0,
    '独立攻击' => isset($nindatk) ? $nindatk : 0,
    '独立防御' => isset($ninddef) ? $ninddef : 0,
    '暴击' => isset($ncrit) ? $ncrit : 0,
    '命中' => isset($nhit) ? $nhit : 0,
    '闪避' => isset($ndodge) ? $ndodge : 0,
    '抗暴' => isset($nanticrit) ? $nanticrit : 0,
    '抗晕' => isset($nantistun) ? $nantistun : 0,
    '金刚' => isset($njingang) ? $njingang : 0,
    '名称' => isset($nname) ? $nname : '',
));
// 伽蓝广纳：每场战斗重新累计本场伤害
class_exists('WucaiTrial');
WucaiTrial::resetBattleDamage($wjid);
include_once("./Battle/group_battle.php");
gb_init_companions($iniFile, $npcc, $wjid); // 场上有 2～3 只同名怪时，有几率连打
$__zhanLing = \Hxxy\Module\Combat\BattleService::kai()->faLing((int) $wjid);
$iniFile->updItem('战斗令牌', ['值' => $__zhanLing]);
// 参考服战斗开始页不显示怪物台词（docs/战斗页参考/01_战斗开始.html）
// echo "<font color=black>$nname:$ntake</font>"."<br>";
//第一次战斗宠物id写入
//查询是否有出战宠物。按宠物键找，跳过「初始」占位；缓存没有再看表。
include("./State/cw_ini.php");
$cwcz2=1;
$cwidd='';
class_exists('PetSystem');
if (class_exists('PetSystem', false)) {
$cwidd=(string)PetSystem::battleOutId($wjid, $iniFile);
if ($cwidd!=='') $cwcz2=2;
}
//查询是否有出战宠物
include("./State/npc_ini.php");
$iniFile->updItem('怪物编号', ['初始' => $cwcz2]);//宠物出战状态
$iniFile->updItem('怪物1号属性', ['初始' => $cwidd]);//宠物出战id









} elseif($yymid==10||$yymid==248||$yymid==247||$yymid==14||$yymid==15||$yymid==16||$yymid==17||$yymid==19||$yymid==249||$yymid==348||br_is_resume_page($yymid)){  
include("./State/npc_ini.php");
$npcc=($iniFile->getItem('怪物编号','1号'));

$cwcz2=($iniFile->getItem('怪物编号','初始'));//宠物出战状态
$cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id
include("./Dialogue/npcxx.php");//攻击模板


} else{	
}



$nhp=($iniFile->getItem('怪物1号属性','hp'));

$nmp=($iniFile->getItem('怪物1号属性','mp'));





//获取宠物属性
if($cwcz2==2||$cwcz2==3){
$zbid=$cwidd;
include("./State/cw_ini.php");
$cww01=($iniFile->getItem('宠物名字',$zbid));
$cww02=($iniFile->getItem('宠物hp',$zbid));
$__cwMaxHp=($iniFile->getItem('宠物maxhp',$zbid));
if (($cww02===null || $cww02==='' || (float)$cww02<=0) && (float)$__cwMaxHp>0) {
$cww02=$__cwMaxHp;
$iniFile->updItem('宠物hp', array($zbid => $__cwMaxHp));
}
$zbid=$cwidd;
include("./Battle/cwztt.php");
$cww03=$cwxx1[血];
} else{
} 





} // end PvE init (PK 中场只走下面的打怪页渲染)

include("./State/zd_ini.php");
# 获取一个分类下所有数据
$jnnid=($iniFile->getCategory('快捷技能id'));
$jnnfl=($iniFile->getCategory('快捷分类'));
$jnnmz=($iniFile->getCategory('快捷名字'));
//将ini值存入数组方便使用
foreach(array_keys($jnnid) as $key){
$keyjnnid[]=$jnnid[$key];
}
foreach(array_keys($jnnfl) as $key){
$keyjnnfl[]=$jnnfl[$key];
}
foreach(array_keys($jnnmz) as $key){
$keyjnnmz[]=$jnnmz[$key];
}

$jnid1=$keyjnnid[1];
$jnid2=$keyjnnid[2];
$jnid3=$keyjnnid[3];
$jnid4=$keyjnnid[4];
$jnid5=$keyjnnid[5];
$jnid6=$keyjnnid[6];
$jnid7=$keyjnnid[7];
$jnid8=$keyjnnid[8];
$jnid9=$keyjnnid[9];


$jnfl1=$keyjnnfl[1];
$jnfl2=$keyjnnfl[2];
$jnfl3=$keyjnnfl[3];
$jnfl4=$keyjnnfl[4];
$jnfl5=$keyjnnfl[5];
$jnfl6=$keyjnnfl[6];
$jnfl7=$keyjnnfl[7];
$jnfl8=$keyjnnfl[8];
$jnfl9=$keyjnnfl[9];


$jnmz1=$keyjnnmz[1];
$jnmz2=$keyjnnmz[2];
$jnmz3=$keyjnnmz[3];
$jnmz4=$keyjnnmz[4];
$jnmz5=$keyjnnmz[5];
$jnmz6=$keyjnnmz[6];
$jnmz7=$keyjnnmz[7];
$jnmz8=$keyjnnmz[8];
$jnmz9=$keyjnnmz[9];

// 技能页「设为默认」：默认技能占用第 1 个战斗快捷位（DB player_kv jn_default）
$__jdef = \Hxxy\Module\Skill\SkillService::kai()->moRen((int) $wjid);
$GLOBALS['__huiHeLing'] = '';
if (!$__pkRenderOnly) {
    $GLOBALS['__huiHeLing'] = \Hxxy\Module\Combat\BattleService::kai()->faHuiHe((int) $wjid);
}
$__jini = DbIniStore::isFile("ache/$wjid/jn.ini") ? DbIniStore::parseIniFile("ache/$wjid/jn.ini", true, INI_SCANNER_RAW) : array();
// 新角色无快捷技能也无默认：取第一个已学技能，保证能出手
if ($__jdef <= 0 && (int)$jnfl1 == 0 && (int)$jnid1 == 0) {
    if (!DbIniStore::isFile("ache/$wjid/jn.ini")) { $__keep = $iniFile; include("./State/jn_ini.php"); $iniFile = $__keep; }
    $__jini = DbIniStore::isFile("ache/$wjid/jn.ini") ? DbIniStore::parseIniFile("ache/$wjid/jn.ini", true, INI_SCANNER_RAW) : array();
    if (isset($__jini['技能名字'][1])) $__jdef = 1; // 普攻
    elseif (!empty($__jini['技能名字'])) foreach ($__jini['技能名字'] as $__k => $__v) { if ((int)$__k > 0) { $__jdef = (int)$__k; break; } }
}
if ($__jdef > 0 && isset($__jini['技能名字'][$__jdef])) { $jnfl1 = 1; $jnid1 = $__jdef; $jnmz1 = $__jini['技能名字'][$__jdef]; }
// 第 1 行快捷（1|2|3）先缓存，等读到玩家血量后再按参考服顺序输出
ob_start();
$jnfl=$jnfl1;
$jnid=$jnid1;
$jnnamex=$jnmz1;
$jn=1;
include("./Battle/jnxx.php");

$jnfl=$jnfl2;
$jnid=$jnid2;
$jnnamex=$jnmz2;
$jn=2;
include("./Battle/jnxx.php");

$jnfl=$jnfl3;
$jnid=$jnid3;
$jnnamex=$jnmz3;
$jn=3;
include("./Battle/jnxx.php");
$__bvRow1 = ob_get_clean();





//调用zt.ini是否存在
   
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("Battle/ztt.php");
//动态祝福加成数据

include("Battle/zfzt.php");
//玩家对npc和怪物的战斗摸班id提取	

// ===== 战斗页（技能语/HP行/自己/吸血/快捷栏/底部提示）=====
include_once("./Battle/pk_official.php");
if ($__pkRenderOnly) {
    $__bvRound = !empty($__pkRound) || !empty($GLOBALS['__pkRound']);
} else {
    $__bvRound = isset($__pveRound);
}
$__bvHp = (int)$wjxx['红']; $__bvHpMax = (int)$wjxx1['血'];
if ($__pkRenderOnly && isset($ckid) && xy_is_player_id($ckid)) {
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 522;
    $npc[] = '0_' . (int)$ckid;
    $__pkRefreshUrl = 'xy.php?uid=' . $wjid . '&&cmd=' . $cmid . '&&sid=' . $a1;
    echo '<meta http-equiv="refresh" content="5;url=' . htmlspecialchars($__pkRefreshUrl, ENT_QUOTES, 'UTF-8') . '" />';
    echo '<a href="' . htmlspecialchars($__pkRefreshUrl, ENT_QUOTES, 'UTF-8') . '"><font color=blue>刷新</font></a><br/>';
}
if ($__pkRenderOnly) battle_echo_round_top($__bvRound);
// 血量低于 1/4 时提示（当前血，含本回合已扣）。
if ($__bvHpMax > 0 && $__bvHp * 4 < $__bvHpMax) {
    echo "<font color=\"red\">【警告】</font>你的血量过低！请注意回复血量！<br/>";
}
if ($__pkRenderOnly && $__bvRound) {
    $__bvSkill = '';
    if (isset($jnmz) && $jnmz !== '') $__bvSkill = $jnmz;
    $__bvJnid = 0;
    if (isset($jnidd)) $__bvJnid = (int)$jnidd;
    elseif (isset($jnid)) $__bvJnid = (int)$jnid;
    $__bvAct = pk_official_action_line(isset($wjxx['玩家名字']) ? $wjxx['玩家名字'] : '', $nname, $__bvSkill, $__bvJnid);
    if ($__bvAct !== '') echo $__bvAct . "<br/>";
} elseif (!$__pkRenderOnly && $__bvRound && $__pveRound['action'] !== '') {
    battle_echo_pve_gains($__pveRound);
    echo $__pveRound['action'] . "<br/>";
}
echo $__bvRow1;
$__keZhuo = in_array((int) $npcc, array(719, 720, 721, 722, 723, 724, 725, 726, 727, 728, 729), true);
echo $nname . ($__keZhuo ? '[可捉]' : '') . "<br/>";
if ($__pkRenderOnly) {
    $__dxRaw = 0;
    if (isset($dxsh) && $dxsh !== '') $__dxRaw = abs((int)$dxsh);
    if ($__bvRound && $__dxRaw > 0) {
        echo "HP:" . $nhp . "-" . $__dxRaw . "<br/>";
    } else {
        echo "HP:" . $nhp . "<br/>";
    }
    if ($__bvRound) {
        $__defSk = isset($GLOBALS['__pkDefSkillName']) ? $GLOBALS['__pkDefSkillName'] : '';
        if ($__defSk === '') $__defSk = '普攻';
        $__selfName = isset($wjxx['玩家名字']) ? $wjxx['玩家名字'] : '';
        echo $nname . "向" . $__selfName . "使用了" . $__defSk . "！<br/>";
    }
    if (!empty($GLOBALS['__cwAtkLine'])) {
        echo $GLOBALS['__cwAtkLine'] . "<br/>";
    }
} else {
    if ($__bvRound) {
        echo $__pveRound['monsterHpLine'] . "<br/>";
        echo $__pveRound['monsterActions'];
    } else {
        include_once("./Battle/group_battle.php");
        include("./State/npc_ini.php");
        echo gb_hp_line(gb_slots($iniFile), array(), 0, false) . "<br/>";
    }
}
echo "自己:<br/>";
echo "生命(" . $wjxx['红'] . "/" . $wjxx1['血'] . ")" . ($__bvRound ? " -" . ($__pkRenderOnly ? (int)$wjsh : $__pveRound['playerLoss']) : "") . "<br/>";
$__bvMpCost = 0;
if ($__pkRenderOnly && $__bvRound && isset($kcmp) && (!isset($jnidd) || (int)$jnidd != 1)) {
    $__bvMpCost = (int)$kcmp;
}
echo "内力(" . $wjxx['蓝'] . "/" . $wjxx1['蓝'] . ")" . ($__pkRenderOnly && $__bvRound ? " -" . $__bvMpCost : "") . "<br/>";
battle_echo_lifesteal_tip(isset($wjxx1) ? $wjxx1 : array());
// 只有真正出战且有名字的宠物才显示，避免「宠物 / 生命(/)」残留。
$__cwName = isset($cww01) ? trim((string)$cww01) : '';
if ($__cwName === '' || $__cwName === '123') {
    if (!empty($__pkRenderOnly) && function_exists('pk_official_out_pet')) {
        $__outPet = pk_official_out_pet();
        $__outName = (is_array($__outPet) && isset($__outPet['name'])) ? trim((string)$__outPet['name']) : '';
        if ($__outName !== '' && $__outName !== '123') {
            $cwcz2 = !empty($__outPet['dead']) ? 3 : 2;
            $cwidd = $__outPet['id'];
            $cww01 = $__outName;
            $cww02 = $__outPet['hp'];
            $cww03 = $__outPet['maxhp'];
            $__cwName = $__outName;
        } else {
            $cwcz2 = 1;
            $__cwName = '';
        }
    } elseif ((int)$cwcz2 === 2 && isset($cwidd) && (string)$cwidd !== '') {
        $__cwName = '宠物';
        $cww01 = $__cwName;
    } else {
        $cwcz2 = 1;
        $__cwName = '';
    }
}
if($cwcz2==2 && $__cwName !== ''){
echo "宠物:<br/>" . $cww01 . "<br/>";
$__bvPetLoss = $__pkRenderOnly
    ? ((($cmdd ?? 0)==348 || ($cmdd ?? 0)==249) && $mppppd!=1 ? ($cwwjsh ?? 0) : null)
    : ($__pveRound['petLoss'] ?? null);
echo "生命(" . $cww02 . "/" . $cww03 . ")" . ($__bvPetLoss !== null ? " -" . $__bvPetLoss : "") . "<br/>";
} elseif ($cwcz2==3 && $__cwName !== '') {
echo "宠物:<br/>" . $cww01 . "（已阵亡）<br/>";
}
$__bvRow7Tail = 1;




$jnfl=$jnfl4;
$jnid=$jnid4;
$jnnamex=$jnmz4;
$jn=4;
include("./Battle/jnxx.php");

$jnfl=$jnfl5;
$jnid=$jnid5;
$jnnamex=$jnmz5;
$jn=5;
include("./Battle/jnxx.php");

$jnfl=$jnfl6;
$jnid=$jnid6;
$jnnamex=$jnmz6;
$jn=6;
include("./Battle/jnxx.php");

$jnfl=$jnfl7;
$jnid=$jnid7;
$jnnamex=$jnmz7;
$jn=7;
include("./Battle/jnxx.php");

ob_start(); // 8、9 快捷缓存，放到「查看|逃跑」后面
$jnfl=$jnfl8;
$jnid=$jnid8;
$jnnamex=$jnmz8;
$jn=8;
include("./Battle/jnxx.php");

$jnfl=$jnfl9;
$jnid=$jnid9;
$jnnamex=$jnmz9;
$jn=9;
include("./Battle/jnxx.php");
$__bvRow89 = ob_get_clean();

// 固定按钮：查看(看怪物) / 逃跑(直接回场景) / 状态 / 物品 / 宠物 / 聊天 / 快捷键设置
$__bvL = function ($text, $page, $npcId) use (&$cmid, &$cdid, &$clj, &$npc, $wjid, $a1) {
    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = $page; $npc[] = $npcId;
    return "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>" . $text . "</font></a>";
};
if ($__pkRenderOnly) {
    $__viewPage = 808; $__viewNpc = isset($ckid) ? $ckid : 0;
    $__fleePage = 393; $__fleeNpc = isset($ckid) ? $ckid : 0;
} else {
    $__viewPage = 19; $__viewNpc = $npcc;
    $__fleePage = 2; $__fleeNpc = 0;
}
echo "&nbsp;|&nbsp;" . $__bvL('查看', $__viewPage, $__viewNpc) . "&nbsp;|&nbsp;" . $__bvL('逃跑', $__fleePage, $__fleeNpc) . "<br/>";
// 第 8、9 快捷（jnxx 在 7 之后不换行，所以要在查看/逃跑之后再输出）
echo $__bvRow89;
echo $__bvL('状态', 11, 0) . "&nbsp;|&nbsp;" . $__bvL('物品', 701, 0) . "&nbsp;|&nbsp;" . $__bvL('宠物', 362, 0) . "<br/>";
echo $__bvL('聊天', 21, 0) . "&nbsp;|&nbsp;" . $__bvL('快捷键设置', 14, 0) . "<br/>";
echo "==========<br/>";
echo "（如果打不过敌人，就看看物品栏有没有更加强力的装备，并在战斗中使用更加强力的技能，点击快捷设置可以修改快捷技能物品的摆放）~<br/>";
echo "==========<br/>";


} else{	
}
//解锁当前使用的ini（PK 中场由调用方解锁，避免重复解锁）
if (!$__pkRenderOnly) {
include("./State/jsini.php");
}
//解锁当前使用的ini


?>