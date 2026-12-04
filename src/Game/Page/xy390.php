<?php

//阻塞代码防止出现脏数据//自己的id锁
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
include("./State/pkxx_ini.php");
$npcck=($iniFile->getItem('怪物编号','2号'));
$wjid1=$wjid;
$ckid=$npcck;
$wjid=$ckid;
$ininalock2=$wjid."_lock".".txt";//对方的id锁
include("./State/ozsini.php");
if($zsspd==1&&$zsspd2==1){
	
	
	//查询是否有出战宠物
include("./State/cw_ini.php");
$ncwcz=($iniFile->getCategory('宠物出战状态'));
$m=count($ncwcz,0)-1; 
if($m>=1){
$ncwczid1=($iniFile->getCategory('宠物id'));	
foreach(array_keys($ncwcz) as $key){
$ncwcz1[]=$ncwcz[$key];
}
foreach(array_keys($ncwczid1) as $key){
$ncwcz3[]=$ncwczid1[$key];
}
$i=-1;
for($x=0;$x<=$m;$x++){	
$i=$i+1;
if($ncwcz1[$i]==2){
$ncwidd=$ncwcz3[$i];
$ncwcz2=2;	
break;
} 
} 
} else{
$ncwcz2=1;		
} 
	
	$zbid=$ncwidd;
include("./State/cw_ini.php");
//获取宠物属性
if($ncwcz2==2||$ncwcz2==3){
$zbid=$ncwidd;
include("./State/cw_ini.php");
$ncww01=($iniFile->getItem('宠物名字',$zbid));
$ncww02=($iniFile->getItem('宠物hp',$zbid));
$zbid=$ncwidd;
$cwidd=$zbid;
include("./Battle/cwztt.php");
$ncwxx1=($iniFile->getCategory('宠物信息'));
$ncww03=$ncwxx1[血];
} else{
} 

	
	
	
$wjid=$wjid1;	
//人物对战人物
$jnidd=$npcc;	
include("./State/pkxx_ini.php");
$nwjxx=($iniFile->getCategory('怪物1号属性'));

include("./Item/jnxx.php");
include_once("./Battle/pk_official.php");
$__defName = isset($nwjxx['名字']) ? $nwjxx['名字'] : (isset($nwjxx[名字]) ? $nwjxx[名字] : '');
$__keepIni = $iniFile;
include("./State/zt_ini.php");
$__atkName = $iniFile->getItem('玩家信息', '玩家名字');
$iniFile = $__keepIni;
$__sk = isset($jnmz) ? $jnmz : '';
$GLOBALS['__pkActionLine'] = pk_official_action_line($__atkName, $__defName, $__sk, isset($jnidd) ? $jnidd : (isset($npcc) ? $npcc : 0));
$GLOBALS['__pkRound'] = 1;

include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
$cljpost=$yymid;



include("./Battle/sh01.php");//调用怪物和自己基础数据
include("./Battle/sh02.php");//运算伤害数据




//查询是否有出战宠物
include("./State/npc_ini.php");

$cwcz2=($iniFile->getItem('怪物编号','初始'));//宠物出战状态
$cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id

if($cwcz2==2){
$zbid=$cwidd;
include("./State/cw_ini.php");
//获取宠物属性
if($cwcz2==2||$cwcz2==3){
$zbid=$ncwidd;
include("./State/cw_ini.php");
$cww01=($iniFile->getItem('宠物名字',$zbid));
$cww02=($iniFile->getItem('宠物hp',$zbid));
$zbid=$cwidd;
$cwidd=$zbid;
include("./Battle/cwztt.php");
$cwxx1=($iniFile->getCategory('宠物信息'));
$cww03=$cwxx1[血];
} else{
} 
$cwpdsh=2;
include("./Battle/cwsh01.php");//调用怪物和自己基础数据
include("./Battle/cwsh02.php");//调用怪物和自己基础数据

} else{

}

if($ncwcz2==2){

include("./State/npc_ini.php");
$cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id
include("./Battle/cwsh01.php");//调用怪物和自己基础数据
include("./Battle/cwsh02.php");//调用怪物和自己基础数据
} else{
} 





include("./State/pk_ini.php");
$swid=($iniFile->getItem('被打死','初始'));

if($swid!=999){
//判断谁死亡了

if($ncwwjsh1<0){
//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini
$wjid=$wjid1;	
$npcc=$ckid;
include("Page/xy391.php");
include("./Table/pz01.php");


} elseif ($wjxx[红]<0){

//解锁当前使用的ini
include("./State/ojsini.php");
$wjid=$wjid1;
$npcc=$ckid;
include("Page/xy392.php");
include("./Table/pz01.php");

} elseif ($wjxx[红]>0&&$ncwwjsh1>0) {//正在战斗未分出胜负


//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini
$wjid=$wjid1;	
$npcc=$ckid;
$GLOBALS['__pkSkipCombat'] = 1;
if (isset($ckid) && $ckid !== '' && $ckid !== null) {
    $GLOBALS['__pkResumeCkid'] = $ckid;
}
include("Page/xy389.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
} else{	
//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini
$wjid=$wjid1;	
$npcc=$ckid;
$GLOBALS['__pkSkipCombat'] = 1;
if (isset($ckid) && $ckid !== '' && $ckid !== null) {
    $GLOBALS['__pkResumeCkid'] = $ckid;
}
include("Page/xy389.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");

}
} else{	




//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini
$wjid=$wjid1;	
$npcc=$ckid;
include_once("./Battle/pk_official.php");
if (function_exists('pk_official_clear_after_battle')) {
    pk_official_clear_after_battle($wjid);
}
include("Page/xy002.php");
include("./Table/pz01.php");




}





} else{	
}



//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini





?>