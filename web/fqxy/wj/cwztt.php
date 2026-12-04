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
$inina="cwztt_".$zbid.".ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
// 旧版缓存没有暴击/闪避等扩展属性：缺字段就删掉缓存，下面会重新计算
if(DbIniStore::fileExists($file)){
$__cwChkIni = new iniFile($file);
$__cwChkCat = $__cwChkIni->getCategory('宠物信息');
if(!is_array($__cwChkCat) || !isset($__cwChkCat['暴击'])){
DbIniStore::unlinkPath($file);
}
unset($__cwChkIni, $__cwChkCat);
}
if(DbIniStore::fileExists($file)){

} else{

$cwidd=$zbid;


///////////////////////////////////////////////装备加成/////////////////////////////


$zbid=$cwidd;
//调用cwzbb.ini是否存在
include("./ini/cwzbb_ini.php");

$zbidx=($iniFile->getCategory('装备idd'));
$zbxj=($iniFile->getCategory('装备星级'));
$zbxq1=($iniFile->getCategory('装备镶嵌1'));
$zbxq2=($iniFile->getCategory('装备镶嵌2'));
$zbxq3=($iniFile->getCategory('装备镶嵌3'));
$zbxq4=($iniFile->getCategory('装备镶嵌4'));
$zbxq5=($iniFile->getCategory('装备镶嵌5'));



foreach(array_keys($zbidx) as $key){
$zbidxx[]=$zbidx[$key];
}
foreach(array_keys($zbxj) as $key){
$zbxjj[]=$zbxj[$key];
}
foreach(array_keys($zbxq1) as $key){
$keyzbxq1[]=$zbxq1[$key];
}
foreach(array_keys($zbxq2) as $key){
$keyzbxq2[]=$zbxq2[$key];
}
foreach(array_keys($zbxq3) as $key){
$keyzbxq3[]=$zbxq3[$key];
}
foreach(array_keys($zbxq4) as $key){
$keyzbxq4[]=$zbxq4[$key];
}
foreach(array_keys($zbxq5) as $key){
$keyzbxq5[]=$zbxq5[$key];
}

// 装备栏行ID（"装备ID_行ID"），用来识别新系统穿戴的玩家实例装备
$zbrowc=($iniFile->getCategory('装备id'));
$keyzbrow=array();
foreach(array_keys($zbrowc) as $key){
$keyzbrow[]=$zbrowc[$key];
}

// 新系统装备（玩家物品实例）：按玩家同一套算法（ItemDb::rowAttrs + 套装）统一计算，
// 含强化、镶嵌宝石、套装、暴击/闪避/命中/抗暴/吸血/独立攻防等；下面旧循环跳过这些行。
if (!class_exists('PetEquipSystem', false)) {
    if (!class_exists('PetEquipSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PetEquipSystem');
}
}
$__petEq = PetEquipSystem::totals($wjid, $cwidd);
$__petNewIds = $__petEq['rowIds'];
$__petEqT = $__petEq['totals'];

$zbhp=0;$zbgj=0;$zbmg=0;$zbfy=0;$zbbg=0;$zblg=0;$zbhg=0;$zbbf=0;$zblf=0;$zbhf=0;

$m=count($zbidx,0)-1; 
$i=0;

for($d=0;$d<$m;$d++){
$i=$i+1;

$__zrow = isset($keyzbrow[$i]) ? (string)$keyzbrow[$i] : '';
$__zp = strrpos($__zrow, '_');
$__zrid = ($__zp !== false) ? (int)substr($__zrow, $__zp + 1) : 0;
if($__zrid > 0 && isset($__petNewIds[$__zrid])){
continue;
}


//装备初始值
$zbidx=$zbidxx[$i];
$npcc=$zbidx;
 //调用装备信息
include("./wp/zbxx.php");
$xjxl=0;
$xjgj=0;
$xjmg=0;
$xjfy=0;
$xvjj=$zbxjj[$i];
include("wp/xj.php");



$zbhp=$zbhp+$wp14+$xjxl;
$zbgj=$zbgj+$wp15+$xjgj;
$zbmg=$zbmg+$wp16+$xjmg;
$zbfy=$zbfy+$wp17+$xjfy;
$zbbg=$zbbg+$wp18;
$zblg=$zblg+$wp19;
$zbhg=$zbhg+$wp20;
$zbbf=$zbbf+$wp21;
$zblf=$zblf+$wp22;
$zbhf=$zbhf+$wp23;

//装备镶嵌值
$bsid=$keyzbxq1[$i];
if($bsid>=1){
 //调用宝石信息
include("./wp/zbbs.php");
$zbhp=$zbhp+$bsxl;
$zbgj=$zbgj+$bsgj;
$zbmg=$zbmg+$bsmg;
$zbfy=$zbfy+$bsfy;
} else{

}

$bsid=$keyzbxq2[$i];
if($bsid>=1){
 //调用宝石信息
include("./wp/zbbs.php");
$zbhp=$zbhp+$bsxl;
$zbgj=$zbgj+$bsgj;
$zbmg=$zbmg+$bsmg;
$zbfy=$zbfy+$bsfy;
} else{

}
$bsid=$keyzbxq3[$i];
if($bsid>=1){
 //调用宝石信息
include("./wp/zbbs.php");
$zbhp=$zbhp+$bsxl;
$zbgj=$zbgj+$bsgj;
$zbmg=$zbmg+$bsmg;
$zbfy=$zbfy+$bsfy;
} else{

}
$bsid=$keyzbxq4[$i];
if($bsid>=1){
 //调用宝石信息
include("./wp/zbbs.php");
$zbhp=$zbhp+$bsxl;
$zbgj=$zbgj+$bsgj;
$zbmg=$zbmg+$bsmg;
$zbfy=$zbfy+$bsfy;
} else{

}

$bsid=$keyzbxq5[$i];
if($bsid>=1){
 //调用宝石信息
include("./wp/zbbs.php");
$zbhp=$zbhp+$bsxl;
$zbgj=$zbgj+$bsgj;
$zbmg=$zbmg+$bsmg;
$zbfy=$zbfy+$bsfy;
} else{

}



}
// 新系统装备合计（与玩家 equipTotals 同口径：基础+强化+宝石+套装）
$zbhp += (int)$__petEqT['hp'];
$zbgj += (int)$__petEqT['atk'];
$zbmg += (int)$__petEqT['matk'];
$zbfy += (int)$__petEqT['def'];
$zbbg += (int)$__petEqT['atk_ice'];
$zbhg += (int)$__petEqT['atk_fire'];
$zblg += (int)$__petEqT['atk_thunder'];
$zbbf += (int)$__petEqT['def_ice'];
$zbhf += (int)$__petEqT['def_fire'];
$zblf += (int)$__petEqT['def_thunder'];

///////////////////////////////////////////////装备加成/////////////////////////////





$zbid=$cwidd;

//调用cw.ini是否存在
include("./ini/cw_ini.php");

$cw03=($iniFile->getItem('宠物星级',$zbid));

$cw04=($iniFile->getItem('宠物品质',$zbid));




$cw06=($iniFile->getItem('宠物maxhp',$zbid));
$cw08=($iniFile->getItem('宠物maxmp',$zbid));
$cw09=($iniFile->getItem('宠物攻击',$zbid));
$cw10=($iniFile->getItem('宠物魔攻',$zbid));
$cw11=($iniFile->getItem('宠物防御',$zbid));
$cw19=($iniFile->getItem('宠物变异',$zbid));
$__cwMutRaw = (int)$cw19; // 99=SSS变异特殊标记
$cw20=($iniFile->getItem('宠物等级',$zbid));
//调用宠物属性加成
include("./wj/cwsx.php");


$arr1 = explode("_",$zbid);
$cwid=$arr1[0];

//获取宠物基础属性
include("./cw/cwxx.php");


//初始maxhp，maxmp，攻击，防御，魔攻

//maxhp
$djhp=ceil((($cw20+15)*($cw20+15)*2+$nmaxhp)*$cw04*$cw03*$cw19);

//maxmp
$djmp=ceil((($cw20+30)*($cw20+20)/ 4+$nmp)*$cw04*$cw03*$cw19);

//攻击
$djgj=ceil((($cw20+1)*($cw20+2)*3+$ngj)*$cw04*$cw03*$cw19+300);
//防御
$djfy=ceil((($cw20+1)*($cw20+1)*2+$nfy)*$cw04*$cw03*$cw19+200);
//魔攻
$djmg=ceil((($cw20+1)*($cw20+2)*3+$nmg)*$cw04*$cw03*$cw19+300);



//加成后的属性

//maxhp
$maxhp=$djhp+$zbhp;
if ($__cwMutRaw === 99) { $maxhp = 10000000000; }
//maxmp
$maxmp=$djmp;

//攻击
$djgj=$djgj+$zbgj;
if ($__cwMutRaw === 99) { $djgj = 1000000000; }
//魔攻
$djmg=$djmg+$zbmg;
//防御
$djfy=$djfy+$zbfy;







$gjj = ceil(($djgj)/ 1.3);
$maxgj=$djgj;

$fyy = ceil(($djfy)/ 1.3);
$maxfy=$djfy;

$mgg = ceil(($djmg)/ 1.3);
$maxmg=$djmg;

$bg=$nbg+$cw20+$zbbg;
$hg=$nhg+$cw20+$zbhg;
$lg=$nlg+$cw20+$zblg;

$bf=$nbf+$cw20+$zbbf;
$hf=$nhf+$cw20+$zbhf;
$lf=$nlf+$cw20+$zblf;

$__pb = array();
// 把该宠物已吃丹药的永久加成加到现有计算结果上（不改公式）
if (!class_exists('PetSystem', false)) {
    class_exists('PetSystem');
}
if (class_exists('PetSystem', false)) {
    $__pbPid = isset($wjid) ? $wjid : 0;
    $__pbId = isset($cwidd) ? $cwidd : (isset($zbid) ? $zbid : '');
    $__pb = PetSystem::statBonuses($__pbPid, $__pbId);
    if ($__pb) {
        if (!empty($__pb['hp'])) $maxhp += (int)$__pb['hp'];
        if (!empty($__pb['mp'])) $maxmp += (int)$__pb['mp'];
        if (!empty($__pb['atk'])) $djgj += (int)$__pb['atk'];
        if (!empty($__pb['matk'])) $djmg += (int)$__pb['matk'];
        if (!empty($__pb['def'])) $djfy += (int)$__pb['def'];
        if (!empty($__pb['atk_ice'])) $bg += (int)$__pb['atk_ice'];
        if (!empty($__pb['atk_fire'])) $hg += (int)$__pb['atk_fire'];
        if (!empty($__pb['atk_thunder'])) $lg += (int)$__pb['atk_thunder'];
        if (!empty($__pb['def_ice'])) $bf += (int)$__pb['def_ice'];
        if (!empty($__pb['def_fire'])) $hf += (int)$__pb['def_fire'];
        if (!empty($__pb['def_thunder'])) $lf += (int)$__pb['def_thunder'];
        $gjj = ceil(($djgj)/ 1.3);
        $maxgj=$djgj;
        $fyy = ceil(($djfy)/ 1.3);
        $maxfy=$djfy;
        $mgg = ceil(($djmg)/ 1.3);
        $maxmg=$djmg;
    }
}
// 扩展战斗属性：与玩家 ztt.php 同口径。
// 装备合计(equipTotals 同款) + 宠物永久加成(丹药，对应玩家的 player_stat_bonus)；
// 扩展属性初始为 0，只叠加装备/丹药；不再加暴击伤害底数 50，也不再加「等级/4」。
$__petExtMap = array(
    'crit_rate' => '暴击', 'crit_dmg' => '暴击伤害', 'dodge_rate' => '闪避', 'hit_rate' => '命中',
    'crit_resist' => '抗暴', 'lifesteal' => '吸血', 'ind_atk' => '独立攻击', 'ind_def' => '独立防御'
);
$__petExt = array();
foreach ($__petExtMap as $__k => $__f) {
    $__add = (isset($__petEqT[$__k]) ? (float)$__petEqT[$__k] : 0) + (isset($__pb[$__k]) ? (float)$__pb[$__k] : 0);
    $__petExt[$__f] = $__add;
}
unset($__k, $__f, $__add);

$zbid=$cwidd;
$inina="cwztt_".$zbid.".ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[宠物基础信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('宠物信息',['初始' => 123]);
$iniFile->addCategory('宠物信息', ['血' => $maxhp, '蓝' => $maxmp,'攻击' => $gjj,'max攻击' => $maxgj,'防御' => $fyy,'max防御' => $maxfy,'魔攻' => $mgg,'max魔攻' => $maxmg,'冰攻' => $bg, '火攻' => $hg,'雷攻' => $lg,'冰防' => $bf, '火防' => $hf,'雷防' => $lf,
    '暴击' => $__petExt['暴击'], '暴击伤害' => $__petExt['暴击伤害'], '闪避' => $__petExt['闪避'], '命中' => $__petExt['命中'],
    '抗暴' => $__petExt['抗暴'], '吸血' => $__petExt['吸血'], '独立攻击' => $__petExt['独立攻击'], '独立防御' => $__petExt['独立防御']]);




}

$zbid=$cwidd;
$inina="cwztt_".$zbid.".ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
$cwxx1=($iniFile->getCategory('宠物信息'));









?>


