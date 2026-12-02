<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}



//存入ini缓存文件

//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="ztt.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(false){ // 不再缓存：每次重新计算（装备/命石/加成随时变化）

} else{




///////////////////////////////////////////////装备加成/////////////////////////////
// 新物品系统：穿戴装备 + 镶嵌宝石 + 永久加成（player_stat_bonus），见 lib/ItemDb.php
require_once(__DIR__ . "/../../lib/ItemDb.php");
$__eqt = ItemDb::equipTotals($wjid);
$zbhp = $__eqt['hp']; $zbgj = $__eqt['atk']; $zbmg = $__eqt['matk']; $zbfy = $__eqt['def'];
$zbbg = $__eqt['atk_ice']; $zbhg = $__eqt['atk_fire']; $zblg = $__eqt['atk_thunder'];
// 命石：每点 hp+625 / 攻击+400 / 防御+500 / 魔攻+375（参考 状态·命石）
require_once(__DIR__ . "/../../lib/PlayerDb.php");
$__ms = PlayerDb::mingshiEffect($wjid);
$zbhp += $__ms['hp']; $zbgj += $__ms['攻击']; $zbfy += $__ms['防御']; $zbmg += $__ms['魔攻'];
// 阵营精炼（我的装备页"精炼等级"四格）：加成为估计值，见 docs/camp_refine.md
require_once(__DIR__ . "/../../lib/AchieveDb.php");
$__cr = AchieveDb::campRefineEffect($wjid);
$zbhp += $__cr['hp']; $zbgj += $__cr['atk']; $zbfy += $__cr['def']; $zbmg += $__cr['matk'];
// 称号物品加成（title_def，占位值见 docs/titles.md）
require_once(__DIR__ . "/../../lib/TitleDb.php");
$__tt = TitleDb::effect($wjid);
$zbhp += $__tt['hp']; $zbgj += $__tt['atk']; $zbfy += $__tt['def']; $zbmg += $__tt['matk'];
$zbbf = $__eqt['def_ice']; $zbhf = $__eqt['def_fire']; $zblf = $__eqt['def_thunder'];
$zbtzid = array();
$tzhpp=$tzgjp=$tzmgp=$tzfyp=$tzbgp=$tzhgp=$tzlgp=$tzbfp=$tzhfp=$tzlfp=0;
///////////////////////////////////////////////装备加成/////////////////////////////


///////////////////////////////////////////////获取所有称号加成/////////////////////////////
//调用tx.ini是否存在
include("./ini/tx_ini.php");

//ini文件名字
$inina="tx.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);

# 获取一个分类下所有数据
$txid=($iniFile->getCategory('头衔id'));
$m=count($txid,0)-1; 
$i=0;
foreach(array_keys($txid) as $key){
$keytxid[]=$txid[$key];
}
for($d=0;$d<$m;$d++){
$i=$i+1;
$npcc=$keytxid[$i];
 include("./wp/txxx.php");

$txhp=$max1+$txhp;
$txgj=$max2+$txgj;
$txfy=$max3+$txfy;
$txmg=$max4+$txmg;


}
///////////////////////////////////////////////获取所有称号加成/////////////////////////////

///////////////////////////////////////////////获取所有属性丹药加成/////////////////////////////
//调用dyxx.ini是否存在
include("./ini/dyxx_ini.php");

//ini文件名字
$inina="dyxx.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
# 获取一个分类下所有数据
$dyid=($iniFile->getCategory('物品id'));
# 获取一个分类下所有数据
$dysycs=($iniFile->getCategory('物品使用次数'));
//将ini值存入数组方便使用
$m=count($dyid,0)-1; 
$i=0;

foreach(array_keys($dysycs) as $key){
$keydysycs[]=$dysycs[$key];
}
foreach(array_keys($dyid) as $key){
$keydyid[]=$dyid[$key];
}

$dyhp=0;
$dymp=0;
$dygj=0;
$dymg=0;
$dyfy=0;
for($d=0;$d<$m;$d++){
$i=$i+1;
$npcc=$keydyid[$i];

include("./wj/dysx.php");

if($wpzz2=="血"){
$dyhp=$max*$keydysycs[$i]+$dyhp;
} elseif($wpzz2 =="max攻击"){
$dygj=$max*$keydysycs[$i]+$dygj;
} elseif($wpzz2 =="max魔攻"){
$dymg=$max*$keydysycs[$i]+$dymg;
} elseif($wpzz2 =="max防御"){
$dyfy=$max*$keydysycs[$i]+$dyfy;


} else{

}







}

///////////////////////////////////////////////获取所有属性丹药加成/////////////////////////////







///////////////////////////////////////////////住宅属性（新数据库家具系统）/////////////////////////////
// 不再读取旧 jj.ini / 家具定义 INI。只统计真正摆放在住宅里的家具。
require_once(__DIR__ . "/../../lib/HouseDb.php");
$__houseFurnitureBonus = HouseDb::placedFurnitureBonus($wjid);
$jjhpsx = isset($__houseFurnitureBonus['hp']) ? (float)$__houseFurnitureBonus['hp'] : 0;
$jjmpsx = isset($__houseFurnitureBonus['mp']) ? (float)$__houseFurnitureBonus['mp'] : 0;
$jjgjsx = isset($__houseFurnitureBonus['atk']) ? (float)$__houseFurnitureBonus['atk'] : 0;
$jjmgsx = isset($__houseFurnitureBonus['matk']) ? (float)$__houseFurnitureBonus['matk'] : 0;
$jjfysx = isset($__houseFurnitureBonus['def']) ? (float)$__houseFurnitureBonus['def'] : 0;
$jjbgsx = isset($__houseFurnitureBonus['atk_ice']) ? (float)$__houseFurnitureBonus['atk_ice'] : 0;
$jjhgsx = isset($__houseFurnitureBonus['atk_fire']) ? (float)$__houseFurnitureBonus['atk_fire'] : 0;
$jjlgsx = isset($__houseFurnitureBonus['atk_thunder']) ? (float)$__houseFurnitureBonus['atk_thunder'] : 0;
$jjbfsx = isset($__houseFurnitureBonus['def_ice']) ? (float)$__houseFurnitureBonus['def_ice'] : 0;
$jjhfsx = isset($__houseFurnitureBonus['def_fire']) ? (float)$__houseFurnitureBonus['def_fire'] : 0;
$jjlfsx = isset($__houseFurnitureBonus['def_thunder']) ? (float)$__houseFurnitureBonus['def_thunder'] : 0;
// 百分比加成先保存，待基础属性和其他常规加成算出后再换算，防止在基础值未生成时误算。
$__houseFurniturePct = array();
foreach ($__houseFurnitureBonus as $__hk => $__hv) {
    if (substr($__hk, -4) === '_pct') $__houseFurniturePct[substr($__hk, 0, -4)] = (float)$__hv;
}
///////////////////////////////////////////////住宅属性结束///////////////////////////////////////////


///////////////////////////////////////////////星盘属性/////////////////////////////
/*
include("./ini/xp_ini.php");

# 获取一个分类下所有数据
$xpkq=($iniFile->getCategory('星盘开启'));
$xpid=($iniFile->getCategory('星盘id'));
$m=count($xpid,0)-1; 

foreach(array_keys($xpkq) as $key){
$keyxpkq[]=$xpkq[$key];
}
foreach(array_keys($xpid) as $key){
$keyxpid[]=$xpid[$key];
}
$i=0;

for($d=0;$d<$m;$d++){

$i=$i+1;
$xpwpid=$keyxpid[$i];


if($xpwpid>=717&&$xpwpid<=728||$xpwpid>=731&&$xpwpid<=736||$xpwpid>=825&&$xpwpid<=830){   
include("./wj/xpsx.php");
	
$xphpsx=$xphpsx+$xphp;//星盘血
$xpgjsx=$xpgjsx+$xpgj;//星盘攻击
$xpmgsx=$xpmgsx+$xpmg;//星盘魔攻
$xpfysx=$xpfysx+$xpfy;//星盘防御
$xpbgsx=$xpbgsx+$xpbg;
$xphgsx=$xphgsx+$xphg;
$xplgsx=$xplgsx+$xplg;
$xpbfsx=$xpbfsx+$xpbf;
$xphfsx=$xphfsx+$xphf;
$xplfsx=$xplfsx+$xplf;

} else{

}
	
	
	
	

}






///////////////////////////////////////////////星盘属性/////////////////////////////
*/





$inina="zt.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
# 获取一个分类下所有数据$
$wjxx=($iniFile->getCategory('玩家信息'));

//初始maxhp，maxmp，攻击，防御，魔攻







	
	/*
	//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*2;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
	
	*/
if($wjxx[门派]==1){//将军府
//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*2;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*4+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
} elseif($wjxx[门派]==2){//龙宫

//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*2;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*3+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;


} elseif($wjxx[门派]==3){//月宫

//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*4;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;


} elseif($wjxx[门派]==4){//方寸山

//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*2;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*4+300;


} elseif($wjxx[门派]==5){//普陀山

//maxhp
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*3;
//maxmp
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
//攻击
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
//防御
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
//魔攻
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*4+300;



} else{//无门派（普通百姓）：中性基础属性
$djhp=($wjxx[等级]+15)*($wjxx[等级]+15)*2;
$djmp=ceil(($wjxx[等级]+30)*($wjxx[等级]+20)/ 4);
$djgj=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
$djfy=($wjxx[等级]+1)*($wjxx[等级]+1)*2+200;
$djmg=($wjxx[等级]+1)*($wjxx[等级]+2)*3+300;
}
	
	
	
	
	include("./ini/xl_ini.php");
	$xldj1=($iniFile->getItem('修炼等级','1'));
	$xldj2=($iniFile->getItem('修炼等级','2'));
	$xldj3=($iniFile->getItem('修炼等级','3'));
	$xldj4=($iniFile->getItem('修炼等级','4'));
	
	//修炼加
$xldjj1=$xldj1;
$xldjj2=$xldj2;
$xldjj3=$xldj3;
$xldjj4=$xldj4;
//调用比例换算
include("./wj/xlxx01.php");
	

	//修炼加

//套装属性加
include("./wj/tzmzzt.php");
//套装属性加
	
	



$csdjhp=$djhp;
$csdjgj=$djgj;
$csdjmg=$djmg;
$csdjfy=$djfy;

// 家具百分比属性以等级基础值 + 丹药/称号/装备/修炼/套装/星盘加成为基数。
$__houseBase = array(
    'hp' => $csdjhp + $dyhp + $txhp + $zbhp + $xljc01 + $tzhpp + $xphpsx,
    'mp' => $djmp + $dymp,
    'atk' => $csdjgj + $dygj + $txgj + $zbgj + $xljc02 + $tzgjp + $xpgjsx,
    'matk' => $csdjmg + $dymg + $txmg + $zbmg + $xljc03 + $tzmgp + $xpmgsx,
    'def' => $csdjfy + $dyfy + $txfy + $zbfy + $xljc04 + $tzfyp + $xpfysx,
    'atk_ice' => $wjxx['等级'] + $zbbg + $tzbgp + $xpbgsx,
    'atk_fire' => $wjxx['等级'] + $zbhg + $tzhgp + $xphgsx,
    'atk_thunder' => $wjxx['等级'] + $zblg + $tzlgp + $xplgsx,
    'def_ice' => $wjxx['等级'] + $zbbf + $tzbfp + $xpbfsx,
    'def_fire' => $wjxx['等级'] + $zbhf + $tzhfp + $xphfsx,
    'def_thunder' => $wjxx['等级'] + $zblf + $tzlfp + $xplfsx
);
foreach ($__houseFurniturePct as $__hk => $__hv) {
    if (isset($__houseBase[$__hk])) {
        $delta = (float)$__houseBase[$__hk] * $__hv / 100;
        if ($__hk === 'hp') $jjhpsx += $delta;
        elseif ($__hk === 'mp') $jjmpsx += $delta;
        elseif ($__hk === 'atk') $jjgjsx += $delta;
        elseif ($__hk === 'matk') $jjmgsx += $delta;
        elseif ($__hk === 'def') $jjfysx += $delta;
        elseif ($__hk === 'atk_ice') $jjbgsx += $delta;
        elseif ($__hk === 'atk_fire') $jjhgsx += $delta;
        elseif ($__hk === 'atk_thunder') $jjlgsx += $delta;
        elseif ($__hk === 'def_ice') $jjbfsx += $delta;
        elseif ($__hk === 'def_fire') $jjhfsx += $delta;
        elseif ($__hk === 'def_thunder') $jjlfsx += $delta;
    }
}

//加成后的属性

//maxhp
$maxhp=$djhp+$dyhp+$txhp+$zbhp+$jjhpsx+$xljc01+$tzhpp+$xphpsx;
//maxmp
$maxmp=$djmp+$dymp+$jjmpsx;

//攻击
$djgj=$djgj+$dygj+$txgj+$zbgj+$jjgjsx+$xljc02+$tzgjp+$xpgjsx;
//魔攻
$djmg=$djmg+$dymg+$txmg+$zbmg+$jjmgsx+$xljc03+$tzmgp+$xpmgsx;
//防御
$djfy=$djfy+$dyfy+$txfy+$zbfy+$jjfysx+$xljc04+$tzfyp+$xpfysx;

// 财神赐福（关帝庙(危)·武财神）：已分配点数换算成血/防/攻/魔加成，战斗与状态页同源
require_once(__DIR__ . "/../../lib/CaishenBless.php");
$__csxfEff = CaishenBless::effect($wjid);
$maxhp += $__csxfEff['hp'];
$djfy  += $__csxfEff['def'];
$djgj  += $__csxfEff['atk'];
$djmg  += $__csxfEff['matk'];
unset($__csxfEff);

/*

echo "调试信息"."</br>";
echo "hp:"."</br>";
echo "基础+".$csdjhp."</br>";
echo "丹药+".$dyhp."</br>";
echo "头衔+".$txhp."</br>";
echo "装备+".$zbhp."</br>";
echo "家具+".$jjhpsx."</br>";
echo "修炼+".$xljc01."</br>";
echo "套装+".$xljc01."</br>";
echo "星盘+".$xphpsx."</br>";
echo "</br>";
echo "攻击:"."</br>";
echo "基础+".$csdjgj."</br>";
echo "丹药+".$dygj."</br>";
echo "头衔+".$txgj."</br>";
echo "装备+".$zbgj."</br>";
echo "家具+".$jjgjsx."</br>";
echo "修炼+".$xljc02."</br>";
echo "套装+".$tzgjp."</br>";
echo "星盘+".$xpgjsx."</br>";
echo "</br>";

echo "魔攻:"."</br>";
echo "基础+".$csdjmg."</br>";
echo "丹药+".$dymg."</br>";
echo "头衔+".$txmg."</br>";
echo "装备+".$zbmg."</br>";
echo "家具+".$jjmgsx."</br>";
echo "修炼+".$xljc03."</br>";
echo "套装+".$tzmgp."</br>";
echo "星盘+".$xpmgsx."</br>";
echo "</br>";

echo "防御:"."</br>";
echo "基础+".$csdjfy."</br>";
echo "丹药+".$dyfy."</br>";
echo "头衔+".$txfy."</br>";
echo "装备+".$zbfy."</br>";
echo "家具+".$jjfysx."</br>";
echo "修炼+".$xljc04."</br>";
echo "套装+".$tzfyp."</br>";
echo "星盘+".$xpfysx."</br>";
echo "</br>";
*/

// 离线队员先踢出，再计算站岗符/组队加成。
if (!class_exists('Party', false)) {
    require_once(__DIR__ . "/../../lib/Party.php");
}
Party::pruneOffline($wjid);

// 站岗符金甲神加成：每名物攻/魔攻+13%、防御+10%；至臻灵符生效后翻倍。
// 在这里叠加到最终属性上，状态页与战斗（DamageCalculator 读 ztt.ini）同源生效。
require_once(__DIR__ . "/../../lib/GuardToken.php");
$__gtPct = GuardToken::bonusPercents($wjid);
$__ptPct = Party::bonusPercents($wjid);
$__teamAtk = (float)$__gtPct['atk'] + (float)$__ptPct['atk'];
$__teamDef = (float)$__gtPct['def'] + (float)$__ptPct['def'];
if ($__teamAtk) {
    $djgj = (int)round($djgj * (1 + $__teamAtk / 100));
    $djmg = (int)round($djmg * (1 + $__teamAtk / 100));
}
if ($__teamDef) {
    $djfy = (int)round($djfy * (1 + $__teamDef / 100));
}
unset($__gtPct, $__ptPct, $__teamAtk, $__teamDef);

$gjj = ceil(($djgj)/ 1.3);
$maxgj=$djgj;

$fyy = ceil(($djfy)/ 1.3);
$maxfy=$djfy;

$mgg = ceil(($djmg)/ 1.3);
$maxmg=$djmg;

$bg=$wjxx[等级]+$zbbg+$jjbgsx+$tzbgp+$xpbgsx;
$hg=$wjxx[等级]+$zbhg+$jjhgsx+$tzhgp+$xphgsx;
$lg=$wjxx[等级]+$zblg+$jjlgsx+$tzlgp+$xplgsx;

$bf=$wjxx[等级]+$zbbf+$jjbfsx+$tzbfp+$xpbfsx;
$hf=$wjxx[等级]+$zbhf+$jjhfsx+$tzhfp+$xphfsx;
$lf=$wjxx[等级]+$zblf+$jjlfsx+$tzlfp+$xplfsx;










 
$inina="ztt.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家基础信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('玩家信息',['初始' => 123]);
$iniFile->addCategory('玩家信息', ['血' => $maxhp, '蓝' => $maxmp,'攻击' => $gjj,'max攻击' => $maxgj,'防御' => $fyy,'max防御' => $maxfy,'魔攻' => $mgg,'max魔攻' => $maxmg,'冰攻' => $bg, '火攻' => $hg,'雷攻' => $lg,'冰防' => $bf, '火防' => $hf,'雷防' => $lf]);




}

$inina="ztt.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);

$wjxx1=($iniFile->getCategory('玩家信息'));
// 扩展属性每次都从“装备/家具/永久加成”重新算，先清掉 ztt.ini 里上一轮缓存值，
// 否则下一轮会把缓存值再叠加一次（吸血 5→10→15 越滚越大）。
foreach (array('吸血','暴击','暴击伤害','命中','抗暴','闪避','独立攻击','独立防御','重伤') as $__extReset) {
    unset($wjxx1[$__extReset]);
}
// 重伤（0~100 百分点）：武财神试炼场的 zs_pct 是同一口径，战斗公式用它削减对方自愈。
$__zsPct = (int)PlayerDb::get((int)$wjid, 'zs_pct', '0');
if ($__zsPct < 0) $__zsPct = 0;
if ($__zsPct > 100) $__zsPct = 100;
$wjxx1['重伤'] = $__zsPct;
// 家具扩展属性只取实际摆放的家具；不摆放在房间中的库存家具不会计入战斗属性。
$__houseExtendedMap = array(
    'speed' => '速度', 'crit_rate' => '暴击', 'crit_dmg' => '暴击伤害',
    'dodge_rate' => '闪避', 'hit_rate' => '命中', 'crit_resist' => '抗暴',
    'lifesteal' => '吸血', 'ind_atk' => '独立攻击', 'ind_def' => '独立防御'
);
foreach ($__houseExtendedMap as $__key => $__field) {
    $__flat = isset($__houseFurnitureBonus[$__key]) ? (float)$__houseFurnitureBonus[$__key] : 0;
    $__pctKey = $__key . '_pct';
    $__pct = isset($__houseFurnitureBonus[$__pctKey]) ? (float)$__houseFurnitureBonus[$__pctKey] : 0;
    // 没有家具加成时不创建字段，保留 DamageCalculator 原有默认值。
    if ($__flat != 0 || $__pct != 0) {
        $__defaultBase = 0;
        $__base = isset($wjxx1[$__field]) ? (float)$wjxx1[$__field] : $__defaultBase;
        $wjxx1[$__field] = $__base + $__flat + ($__base * $__pct / 100);
    }
}
// 物品永久加成（player_stat_bonus，如至尊灵丹的命中/暴击）+ 装备上的扩展属性计入战斗属性。
// 原来只有状态页把 equipTotals 的这些键加在显示上，战斗（DamageCalculator 读 $wjxx1）拿不到。
$__itemExtMap = array(
    'crit_rate' => '暴击', 'crit_dmg' => '暴击伤害', 'dodge_rate' => '闪避', 'hit_rate' => '命中',
    'crit_resist' => '抗暴', 'lifesteal' => '吸血', 'ind_atk' => '独立攻击', 'ind_def' => '独立防御'
);
if (isset($__eqt) && is_array($__eqt)) {
    foreach ($__itemExtMap as $__key => $__field) {
        $__add = isset($__eqt[$__key]) ? (float)$__eqt[$__key] : 0;
        if ($__add == 0) continue;
        $__defaultBase = 0;
        $__base = isset($wjxx1[$__field]) ? (float)$wjxx1[$__field] : $__defaultBase;
        $wjxx1[$__field] = $__base + $__add;
    }
}
require_once __DIR__ . "/../../lib/CountrySystem.php";
CountrySystem::applyToStats($wjxx1, (int)$wjid);
$GLOBALS['__ztt_item_ext'] = true; // 状态页(xy011)据此不再重复相加
// 四率初始为 0，只叠加装备/丹药/家具；不再加「等级/4」底数。
$__plv = 0;
if (isset($wjxx) && is_array($wjxx) && isset($wjxx['等级'])) {
    $__plv = (int)$wjxx['等级'];
}
if ($__plv <= 0) {
    $__ztLvFile = new iniFile($path . '/zt.ini');
    $__ztLv = $__ztLvFile->getCategory('玩家信息');
    if (isset($__ztLv['等级'])) $__plv = (int)$__ztLv['等级'];
    unset($__ztLvFile, $__ztLv);
}
if ($__plv < 1) $__plv = 1;
$wjxx1['等级'] = $__plv;
unset($__plv);
// 把扩展战斗属性同步进 ztt.ini：状态页/战斗页读缓存时也能看到吸血、暴击、命中等，
// 不再只存在于本次请求的 $wjxx1 内存里。
if (isset($iniFile) && is_object($iniFile)) {
    foreach (array('等级','吸血','暴击','暴击伤害','命中','抗暴','闪避','独立攻击','独立防御','重伤') as $__extKey) {
        if (isset($wjxx1[$__extKey])) {
            $iniFile->updItem('玩家信息', array($__extKey => $wjxx1[$__extKey]));
        }
    }
}
unset($__itemExtMap, $__add);
// HP/MP 上限钳制：当前值不得超过重算后的上限（修复新角色 1000/512 溢出）
$__ztf = new iniFile($path . '/zt.ini');
$__cur = $__ztf->getCategory('玩家信息'); $__fix = array();
if (!empty($wjxx1['血']) && isset($__cur['红']) && (int)$__cur['红'] > (int)$wjxx1['血']) $__fix['红'] = (int)$wjxx1['血'];
if (!empty($wjxx1['蓝']) && isset($__cur['蓝']) && (int)$__cur['蓝'] > (int)$wjxx1['蓝']) $__fix['蓝'] = (int)$wjxx1['蓝'];
if ($__fix) $__ztf->updItem('玩家信息', $__fix);
if (isset($wjxx) && is_array($wjxx)) foreach ($__fix as $__k => $__v) $wjxx[$__k] = $__v;
unset($__ztf, $__cur, $__fix);









?>


