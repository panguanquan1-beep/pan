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



//存入ini缓存文件

//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="ztt.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(false){ // 不再缓存：每次重新计算（装备/命石/加成随时变化）

} else{




///////////////////////////////////////////////装备加成/////////////////////////////
// 身上装备、宝石、强化、套装和永久加成。
$__eqt = \Hxxy\Module\Equip\EquipmentService::equipTotals((int) $wjid);
$zbhp = $__eqt['hp']; $zbgj = $__eqt['atk']; $zbmg = $__eqt['matk']; $zbfy = $__eqt['def'];
$zbbg = $__eqt['atk_ice']; $zbhg = $__eqt['atk_fire']; $zblg = $__eqt['atk_thunder'];
// 命石：每点 hp+625 / 攻击+400 / 防御+500 / 魔攻+375（参考 状态·命石）
class_exists('PlayerDb');
$__ms = PlayerDb::mingshiEffect($wjid);
$zbhp += $__ms['hp']; $zbgj += $__ms['攻击']; $zbfy += $__ms['防御']; $zbmg += $__ms['魔攻'];
// 阵营精炼（我的装备页"精炼等级"四格）：加成为估计值，见 docs/camp_refine.md
class_exists('AchieveDb');
$__cr = AchieveDb::campRefineEffect($wjid);
$zbhp += $__cr['hp']; $zbgj += $__cr['atk']; $zbfy += $__cr['def']; $zbmg += $__cr['matk'];
// 称号物品加成（title_def，占位值见 docs/titles.md）
if (!class_exists('TitleDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('TitleDb');
}
$__tt = TitleDb::effect($wjid);
$zbhp += $__tt['hp']; $zbgj += $__tt['atk']; $zbfy += $__tt['def']; $zbmg += $__tt['matk'];
$zbbf = $__eqt['def_ice']; $zbhf = $__eqt['def_fire']; $zblf = $__eqt['def_thunder'];
$zbtzid = array();
$tzhpp=$tzgjp=$tzmgp=$tzfyp=$tzbgp=$tzhgp=$tzlgp=$tzbfp=$tzhfp=$tzlfp=0;
///////////////////////////////////////////////装备加成/////////////////////////////


///////////////////////////////////////////////获取所有称号加成/////////////////////////////
//调用tx.ini是否存在
include("./State/tx_ini.php");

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
 include("./Item/txxx.php");

$txhp=$max1+$txhp;
$txgj=$max2+$txgj;
$txfy=$max3+$txfy;
$txmg=$max4+$txmg;


}
///////////////////////////////////////////////获取所有称号加成/////////////////////////////

///////////////////////////////////////////////获取所有属性丹药加成/////////////////////////////
//调用dyxx.ini是否存在
include("./State/dyxx_ini.php");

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

include("./Battle/dysx.php");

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
if (!class_exists('HouseDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HouseDb');
}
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





$inina="zt.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
# 获取一个分类下所有数据$
$wjxx=($iniFile->getCategory('玩家信息'));

	include("./State/xl_ini.php");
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
include("./Battle/xlxx01.php");
	

	//修炼加

//套装属性加
include("./Battle/tzmzzt.php");
//套装属性加
	
	



$__fu = \Hxxy\Module\Attribute\AttributeService::kai();
$__di = $__fu->diShu((int)$wjxx['等级'], (int)$wjxx['门派']);
$csdjhp = $__di['hp'];
$csdjgj = $__di['atk'];
$csdjmg = $__di['matk'];
$csdjfy = $__di['def'];

if (!class_exists('CaishenBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CaishenBless');
}
$__csxfEff = CaishenBless::effect($wjid);
if (!class_exists('Party', false)) {
    }
Party::pruneOffline($wjid);
$__gtPct = GuardToken::bonusPercents($wjid);
$__ptPct = Party::bonusPercents($wjid);
$__zsPct = (int)PlayerDb::get((int)$wjid, 'zs_pct', '0');

$__kuoMing = array(
    'speed' => '速度', 'crit_rate' => '暴击', 'crit_dmg' => '暴击伤害',
    'dodge_rate' => '闪避', 'hit_rate' => '命中', 'crit_resist' => '抗暴',
    'lifesteal' => '吸血', 'ind_atk' => '独立攻击', 'ind_def' => '独立防御'
);
$__kuoJu = array();
foreach ($__kuoMing as $__key => $__field) {
    $__kuoJu[$__field] = isset($__houseFurnitureBonus[$__key]) ? (float)$__houseFurnitureBonus[$__key] : 0;
    $__pctKey = $__key . '_pct';
    $__kuoJu[$__field . '_pct'] = isset($__houseFurnitureBonus[$__pctKey]) ? (float)$__houseFurnitureBonus[$__pctKey] : 0;
}
$__kuoZhuang = array();
if (isset($__eqt) && is_array($__eqt)) {
    foreach ($__kuoMing as $__key => $__field) {
        if ($__key === 'speed') {
            continue;
        }
        $__kuoZhuang[$__field] = isset($__eqt[$__key]) ? (float)$__eqt[$__key] : 0;
    }
}

$__mian = $__fu->suan($__di, array(
    'deng' => (int)$wjxx['等级'],
    'dan' => array('hp' => $dyhp ?? 0, 'mp' => $dymp ?? 0, 'atk' => $dygj ?? 0, 'matk' => $dymg ?? 0, 'def' => $dyfy ?? 0),
    'tou' => array('hp' => $txhp ?? 0, 'atk' => $txgj ?? 0, 'def' => $txfy ?? 0, 'matk' => $txmg ?? 0),
    'zhuang' => array(
        'hp' => $zbhp, 'atk' => $zbgj, 'matk' => $zbmg, 'def' => $zbfy,
        'atk_ice' => $zbbg, 'atk_fire' => $zbhg, 'atk_thunder' => $zblg,
        'def_ice' => $zbbf, 'def_fire' => $zbhf, 'def_thunder' => $zblf,
    ),
    'xiu' => array('hp' => $xljc01 ?? 0, 'atk' => $xljc02 ?? 0, 'matk' => $xljc03 ?? 0, 'def' => $xljc04 ?? 0),
    'tao' => array(
        'hp' => $tzhpp ?? 0, 'atk' => $tzgjp ?? 0, 'matk' => $tzmgp ?? 0, 'def' => $tzfyp ?? 0,
        'atk_ice' => $tzbgp ?? 0, 'atk_fire' => $tzhgp ?? 0, 'atk_thunder' => $tzlgp ?? 0,
        'def_ice' => $tzbfp ?? 0, 'def_fire' => $tzhfp ?? 0, 'def_thunder' => $tzlfp ?? 0,
    ),
    'jiaju' => array(
        'hp' => $jjhpsx, 'mp' => $jjmpsx, 'atk' => $jjgjsx, 'matk' => $jjmgsx, 'def' => $jjfysx,
        'atk_ice' => $jjbgsx, 'atk_fire' => $jjhgsx, 'atk_thunder' => $jjlgsx,
        'def_ice' => $jjbfsx, 'def_fire' => $jjhfsx, 'def_thunder' => $jjlfsx,
    ),
    'jiajuBai' => $__houseFurniturePct,
    'cai' => array(
        'hp' => $__csxfEff['hp'], 'atk' => $__csxfEff['atk'], 'matk' => $__csxfEff['matk'], 'def' => $__csxfEff['def'],
    ),
    'dui' => array(
        'atk' => (float)$__gtPct['atk'] + (float)$__ptPct['atk'],
        'def' => (float)$__gtPct['def'] + (float)$__ptPct['def'],
    ),
    'zhong' => $__zsPct,
    'kuoJu' => $__kuoJu,
    'kuoZhuang' => $__kuoZhuang,
));

$maxhp = $__mian['血'];
$maxmp = $__mian['蓝'];
$djgj = $__mian['max攻击'];
$djmg = $__mian['max魔攻'];
$djfy = $__mian['max防御'];
$gjj = $__mian['攻击'];
$maxgj = $__mian['max攻击'];
$fyy = $__mian['防御'];
$maxfy = $__mian['max防御'];
$mgg = $__mian['魔攻'];
$maxmg = $__mian['max魔攻'];
$bg = $__mian['冰攻'];
$hg = $__mian['火攻'];
$lg = $__mian['雷攻'];
$bf = $__mian['冰防'];
$hf = $__mian['火防'];
$lf = $__mian['雷防'];

$inina = "ztt.ini";
$path = 'ache/' . $wjid;
$file = $path . "/" . $inina;
DbIniStore::filePutContents($file, "[玩家基础信息]");
$iniFile = new iniFile($file);
$iniFile->addItem('玩家信息', ['初始' => 123]);
$iniFile->addCategory('玩家信息', [
    '血' => $maxhp, '蓝' => $maxmp,
    '攻击' => $gjj, 'max攻击' => $maxgj,
    '防御' => $fyy, 'max防御' => $maxfy,
    '魔攻' => $mgg, 'max魔攻' => $maxmg,
    '冰攻' => $bg, '火攻' => $hg, '雷攻' => $lg,
    '冰防' => $bf, '火防' => $hf, '雷防' => $lf,
]);

}

$wjxx1 = $__mian;
if (!class_exists('CountrySystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CountrySystem');
}
CountrySystem::applyToStats($wjxx1, (int)$wjid);
if (!class_exists('SchoolBook', false)) {
    class_exists('SchoolBook');
}
if (class_exists('SchoolBook', false)) {
    SchoolBook::applyToStats($wjxx1, (int)$wjid);
}
$GLOBALS['__ztt_item_ext'] = true;
if (isset($iniFile) && is_object($iniFile)) {
    foreach (array('等级','吸血','暴击','暴击伤害','命中','抗暴','闪避','独立攻击','独立防御','重伤','攻击','max攻击','防御','max防御','魔攻','max魔攻') as $__extKey) {
        if (isset($wjxx1[$__extKey])) {
            $iniFile->updItem('玩家信息', array($__extKey => $wjxx1[$__extKey]));
        }
    }
}
$__ztf = new iniFile($path . '/zt.ini');
$__cur = $__ztf->getCategory('玩家信息');
$__fix = array();
if (!empty($wjxx1['血']) && isset($__cur['红']) && (int)$__cur['红'] > (int)$wjxx1['血']) $__fix['红'] = (int)$wjxx1['血'];
if (!empty($wjxx1['蓝']) && isset($__cur['蓝']) && (int)$__cur['蓝'] > (int)$wjxx1['蓝']) $__fix['蓝'] = (int)$wjxx1['蓝'];
if ($__fix) $__ztf->updItem('玩家信息', $__fix);
if (isset($wjxx) && is_array($wjxx)) foreach ($__fix as $__k => $__v) $wjxx[$__k] = $__v;

?>
