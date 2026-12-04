<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){



//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
$cljpost=$yymid;
//获取返回战斗页面




include("./Sql/mysql.php");//调用数据库连接 
$sl=1;
include("./Battle/dyxx.php");
$__battleDrug = 1; // 战斗中使用药品，ini_pz07 按参考服格式输出
include("./Table/ini_pz07.php");//调用ini缓存位置
if($wpsy==2){
$__newHealUsed=0;
if (!class_exists('ItemDb', false)) {
}
$__dHeal = class_exists('ItemDb', false) ? ItemDb::def($npcc) : null;
if ($__dHeal && isset($__dHeal['effect_type']) && $__dHeal['effect_type'] === 'heal' && ItemDb::qty($wjid, $npcc, 'bag') >= $sl) {
$__left = ItemDb::consume($wjid, $npcc, $sl, 'use:heal', 'battle');
if ($__left !== false) {
$__newHealUsed=1;
if ((int)$__left === 0) {
$jnypsc=2;//在快捷键上使用完被清零
}
if (class_exists('DbIniStore', false)) {
DbIniStore::unlinkPath('ache/'.$wjid.'/dy.ini');
}
}
}
unset($__dHeal, $__left);
if($__newHealUsed!=1){
include("./Item/wpxx.php");
$wwpfl=$wpfl;//物品分类
$wpid=$npcc;//物品id
$wpkc=$sl;//	需要扣除的量
include("./Table/ini_pz01.php");//缓存位置
include("./Table/ini_pzz04.php");//扣除
}

if($jnypsc==2){//使用完清理快捷键防止空白

} else{	
}






if($__newHealUsed!=1){
$kcrl=$sl;
//背包容量变更
include("./Table/ini_pzz05.php");
}

} else{	
}






if($yymid==130){

include("Page/xy130.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
} elseif($yymid ==389){
	//获取返回战斗页面
include("./State/pkxx_ini.php");
$pkwjid=($iniFile->getItem('怪物编号','1号'));
	$npcc=$pkwjid;
	
include("Page/xy389.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
	
	
	
} else{	
include("Page/xy010.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
}












} else{	
}
//解锁当前使用的ini
include("./State/jsini.php");
//解锁当前使用的ini
?>
