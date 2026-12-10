<?php
class_exists('PkBattle');
include_once dirname(__FILE__) . '/../Battle/pk_official.php';

$arr1 = explode("_", (string)$npcc);
$ckid = isset($arr1[1]) ? $arr1[1] : "";
$wjid1=$wjid;
//阻塞代码防止出现脏数据//自己的id锁
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($ckid!=""){
$wjid=$ckid;
} else{
$wjid=$npcc;
} 
$ininalock2=$wjid."_lock".".txt";//对方的id锁
include("./State/ozsini.php");
if($zsspd==1&&$zsspd2==1){
include("./State/user_ini.php");
$dtx=($iniFile->getItem('地图坐标','x'));
$dty=($iniFile->getItem('地图坐标','y'));
$sw=1;	
if($dty==22||$dty==23){
if($dtx==22){
$sw=2;	
} else{
} 
} else{
} 

if($dty==46||$dty==47){
if($dtx==1){
$sw=2;	
} else{
} 
} else{
} 

$wjid=$wjid1;
$__from742 = (isset($_GET['from']) && (int)$_GET['from'] === 742);
$pkqy = 0;
$__pkFailMessage = '';
if($sw!=1){
    $yymid = (int)$iniFile->getItem('最后页面id','页面id');
    if($__from742) $yymid = 742;
    if($yymid==742){
        echo "<font color=red>安全区内不能发起PK！</font><br>";
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=742; $npc[]=(int)$npcc;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回玩家资料</font></a><br>";
    }
}
if($sw==1){
		

$wjid=$wjid1;
include("./State/user_ini.php");
$yymid=(int)$iniFile->getItem('最后页面id','页面id');
if($__from742) $yymid = 742;
if($yymid==93 || $yymid==742){
    if($yymid==742){
        // 742 是新的玩家资料页：仅允许对在线、非本人、同一地点的玩家发起PK。
        include_once("./Front/player_online.php");
        include_once("./Item/player_view.php");
        $ckid = (int)$npcc;
        $pkqy = 2;
        if(!xy_is_player_id($ckid)){
            $__pkFailMessage = '玩家资料无效，无法发起PK';
        } elseif($ckid == (int)$wjid1){
            $__pkFailMessage = '不能向自己发起PK';
        } elseif(!xy_player_is_online($ckid)){
            $__pkFailMessage = '对方已离线，无法发起PK';
        } else {
            $myPos = pv_pos($wjid1);
            $targetPos = pv_pos($ckid);
            if($myPos !== '' && $targetPos !== '' && $myPos === $targetPos){
                $pkqy = 1;
            } else {
                $__pkFailMessage = '对方已不在同一地点，无法发起PK';
            }
        }
    } else {
        // 旧版93入口保持原有判定。
        include("./State/user_ini.php");
        $dtxm=($iniFile->getItem('地图坐标','x'));
        $dtym=($iniFile->getItem('地图坐标','y'));
        if($dtxm==$dtx&&$dtym==$dty){ $pkqy=1; } else{ $pkqy=2; }
        if($wjid==10000001){ $pkqy=1; }
    }

if($pkqy==1){
    $__tgt = ($yymid==742) ? (int)$ckid : (int)$npcc;
    $__block = PkBattle::startPkBlockReason((int)$wjid1, $__tgt);
    if($__block !== ''){
        $__pkFailMessage = $__block;
        $pkqy = 2;
    }
}

//验证是否在同一地点	
if($pkqy==1){	



	
include("./State/zt_ini.php");
$username=($iniFile->getItem('玩家信息','玩家名字'));

$wjid1=$wjid;
$ckid=$npcc;
$wjid=$ckid;

include("./State/pkbl_ini.php");
$iniFile->addItem('玩家id',[$wjid1 => $wjid1]); 
$iniFile->addItem('玩家pk',[$wjid1 => '2']); 
$iniFile->addItem('玩家名字',[$wjid1 => $username]); 
$iniFile->addItem('玩家伤害',[$wjid1 => '0']); 
$iniFile->addItem('玩家攻击语',[$wjid1 => '0']); 
$iniFile->addItem('被打死',[$wjid1 => '1']); 
include("./State/pksw_ini.php");

$pkk003=($iniFile->getItem('pk验证','初始'));







function str_rand($length = 32, $char = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ') {
if(!is_int($length) || $length < 0) {
return false;
}
$string = '';
for($i = $length; $i > 0; $i--) {
$string .= $char[mt_rand(0, strlen($char) - 1)];
}
return $string;
}



$aa = md5(uniqid(microtime(true),true));

if($pkk003==123){
$iniFile->updItem('pk验证', ['初始' => $aa]);
} else{

} 
} else{
} 

} elseif($yymid==522){  

$arr = explode("_",$npcc);
$jnid=$arr[0];
$ckid=$arr[1];
$wjid1=$wjid;
$wjid=$ckid;
include("./State/pksw_ini.php");
$pkk003=($iniFile->getItem('pk验证','初始'));
} else{
	
	


	
} 


//验证是否在同一地点	
if($pkqy!=2){







if($pkk003==123){
//写入自己pk验证
$wjid=$wjid1;
include("./State/pkyz_ini.php");
$iniFile->updItem('pk验证', ['初始' => $aa]);
} else{
	
if($yymid==93 || $yymid==742){
//写入自己pk验证
$wjid=$wjid1;
include("./State/pkyz_ini.php");
$iniFile->updItem('pk验证', ['初始' => $pkk003]);
} else{
}
	
} 





//判断对手是否已死亡或者在死亡时间内
$wjid=$ckid;
include("./State/pksw_ini.php");
$pkk002=($iniFile->getItem('玩家名字','初始'));
$pkk003=($iniFile->getItem('pk验证','初始'));



$wjid=$wjid1;
include("./State/pkyz_ini.php");
$pkk004=($iniFile->getItem('pk验证','初始'));



if($pkk003==$pkk004 || PkBattle::sameFight($wjid1, $ckid)){  
//获取对方玩家的属性
$wjxx="";//初始防止冲突
$wjxx1="";//初始防止冲突
$wjid=$ckid;

include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("./Battle/ztt.php");
include("./Battle/zfzt.php");
$nmz=$wjxx[玩家名字];
$nhp=$wjxx[红];
$nmp=$wjxx[蓝];
$nmaxhp=$wjxx1[血];
$nmaxmp=$wjxx1[蓝];


if($yymid==522){
$nmaxgj=$wjxx1[max攻击];
$nmaxmg=$wjxx1[max魔攻];
$nmaxfy=$wjxx1[max防御];
$nbg=$wjxx1[冰攻];
$nhg=$wjxx1[火攻];
$nlg=$wjxx1[雷攻];
$nbf=$wjxx1[冰防];
$nhf=$wjxx1[火防];
$nlf=$wjxx1[雷防];
} else{
} 
$pk_def_stats = (isset($wjxx1) && is_array($wjxx1)) ? $wjxx1 : array();

//获取对方玩家的属性


//获取自己的属性
$wjxx="";//初始防止冲突
$wjxx1="";//初始防止冲突
$wjid=$wjid1;
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("./Battle/ztt.php");
include("./Battle/zfzt.php");
$omz=$wjxx[玩家名字];
$ohp=$wjxx[红];
$omp=$wjxx[蓝];
$omaxhp=$wjxx1[血];
$omaxmp=$wjxx1[蓝];

if($yymid==522){
$omaxgj=$wjxx1[max攻击];
$omaxmg=$wjxx1[max魔攻];
$omaxfy=$wjxx1[max防御];
$obg=$wjxx1[冰攻];
$ohg=$wjxx1[火攻];
$olg=$wjxx1[雷攻];
$obf=$wjxx1[冰防];
$ohf=$wjxx1[火防];
$olf=$wjxx1[雷防];
} else{
} 

//获取自己的属性




$wjid=$wjid1;
//运算伤害：只有真正点了攻击/技能才出手；刷新或被拉进战斗（jnid=0）只看当前战况，不出手。
$__pkJnidNow = 0;
if (isset($jnid) && !is_array($jnid) && strpos((string)$jnid, '_') === false) {
    $__pkJnidNow = (int)$jnid;
}
$__isPkAction = ((int)$yymid == 522 && $__pkJnidNow > 0);
if($__isPkAction){
include("./Battle/pk01.php");
$__pkUsedJnid = $__pkJnidNow;
$__pkSkillForLine = PkBattle::skillName($__pkUsedJnid);
} else{
} 





//获取对方玩家的属性
$wjxx="";//初始防止冲突
$wjxx1="";//初始防止冲突
$wjid=$ckid;
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("./Battle/ztt.php");
include("./Battle/zfzt.php");
$nmz=$wjxx[玩家名字];
$nhp=$wjxx[红];
$nmp=$wjxx[蓝];
$nmaxhp=$wjxx1[血];
$nmaxmp=$wjxx1[蓝];



//获取对方玩家的属性


//获取自己的属性
$wjxx="";//初始防止冲突
$wjxx1="";//初始防止冲突
$wjid=$wjid1;
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("./Battle/ztt.php");
include("./Battle/zfzt.php");
$omz=$wjxx[玩家名字];
$ohp=$wjxx[红];
$omp=$wjxx[蓝];
$omaxhp=$wjxx1[血];
$omaxmp=$wjxx1[蓝];



//获取自己的属性


//判断对手或者自己死亡

if($nhp<=1){


$wjid=$ckid;	
echo "<font color=red>".$nmz."被你打死了</font>"."<br>";
//死亡
include("./State/pksw_ini.php");

$nowtime=date('Y-m-d H:i:s');
$iniFile->updItem('死亡时间', ['初始' => $nowtime]);
$iniFile->updItem('玩家名字', ['初始' => $omz]);
$iniFile->updItem('玩家id', ['初始' => $wjid1]);
$iniFile->updItem('pk验证', ['初始' => '123']);

include("./State/pkbl_ini.php");
$iniFile->updItem('被打死', [$wjid1 => '2']);




//恢复对手满血

include("./State/zt_ini.php");
$npkzzz=($iniFile->getItem('玩家信息','恶名值'));
$iniFile->updItem('玩家信息', ['红' => $nmaxhp]);


if($npkzzz>=10){
//更改位置
include("./State/user_ini.php");
$iniFile->updItem('地图坐标', ['x' => '1']);
$iniFile->updItem('地图坐标', ['y' => '46']);
//更新缓存数据
$xtxx=$nmz."杀人如麻~~必遭天谴！！（已被".$omz."抓进天牢）";
include("./Mail/msgg02.php");
} else{
//更改位置
include("./State/user_ini.php");
// 普通PK死亡回长安十字街头(1,0)，不再去地府(22,22)
$iniFile->updItem('地图坐标', ['x' => '1']);
$iniFile->updItem('地图坐标', ['y' => '0']);


if($npkzzz<=998){
$wjid=$wjid1;	
//加pk值
include("./State/zt_ini.php");
$pkzzz=($iniFile->getItem('玩家信息','恶名值'));
$pkzzz=$pkzzz+1;
$iniFile->updItem('玩家信息', ['恶名值' => $pkzzz]);
echo "<font color=red>由于你主动发起恶名值+1（当前恶名:".$pkzzz."）</font>"."<br>";
//加pk值
} else{
} 

} 





$wjid=$wjid1;
//清除附近位置
include("./State/user_ini.php");
$dtx=($iniFile->getItem('地图坐标','x'));
$dty=($iniFile->getItem('地图坐标','y'));
//路径
$ydtx=$dtx;
$ydty=$dty;
include("./Battle/mapid.php");
$path='acher/map';
$ininame = $path."/".$inina;
$iniFile = new iniFile($ininame);
# 删除一个子项
$iniFile->delItem('玩家时间值'.$dtx.'x'.$dty, $ckid);
# 删除一个子项
$iniFile->delItem('玩家vip值'.$dtx.'x'.$dty, $ckid);
# 删除一个子项
$iniFile->delItem('玩家id值'.$dtx.'x'.$dty, $ckid);
# 删除一个子项
$iniFile->delItem('玩家名字值'.$dtx.'x'.$dty, $ckid);
# 删除一个子项
$iniFile->delItem('国家名字值'.$dtx.'x'.$dty, $ckid);
# 删除一个子项
$iniFile->delItem('国家职务名字值'.$dtx.'x'.$dty, $ckid);
//清除附近位置



$GLOBALS['__pkWinner'] = $wjid1;
$GLOBALS['__pkLoser'] = $ckid;
include("Page/xy523.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");


//解锁


//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini

exit;


} else{
} 

if($ohp<=1){



$wjid=$wjid1;	
echo "<font color=red>很遗憾！！你被".$nmz."打死掉了</font>"."<br>";
if (class_exists('Zhuanzhi109')) {
    $__zzTax = Zhuanzhi109::deathTax(isset($wjid) ? $wjid : 0);
    if ($__zzTax !== '') echo $__zzTax;
}
//死亡
include("./State/pksw_ini.php");

$nowtime=date('Y-m-d H:i:s');
$iniFile->updItem('死亡时间', ['初始' => $nowtime]);
$iniFile->updItem('玩家名字', ['初始' => $nmz]);
$iniFile->updItem('玩家id', ['初始' => $ckid]);
$iniFile->updItem('pk验证', ['初始' => '123']);

include("./State/pkbl_ini.php");
$iniFile->updItem('被打死', [$ckid => '2']);

//恢复自己满血
include("./State/zt_ini.php");
$iniFile->updItem('玩家信息', ['红' => $omaxhp]);

$wjid=$wjid1;



//清除附近位置

include("./State/user_ini.php");
$dtx=($iniFile->getItem('地图坐标','x'));
$dty=($iniFile->getItem('地图坐标','y'));







include("./State/zt_ini.php");
$npkzzz=($iniFile->getItem('玩家信息','恶名值'));

if($npkzzz>=10){
//更改位置
include("./State/user_ini.php");
$iniFile->updItem('地图坐标', ['x' => '1']);
$iniFile->updItem('地图坐标', ['y' => '46']);
//更新缓存数据
$xtxx=$omz."杀人如麻~~必遭天谴！！（已被".$nmz."抓进天牢）";
include("./Mail/msgg02.php");
} else{
//更改位置
include("./State/user_ini.php");
// 普通PK死亡回长安十字街头(1,0)，不再去地府(22,22)
$iniFile->updItem('地图坐标', ['x' => '1']);
$iniFile->updItem('地图坐标', ['y' => '0']);
$wjid=$ckid;	
include("./State/zt_ini.php");
$npkzzzq=($iniFile->getItem('玩家信息','恶名值'));
if($npkzzzq==0){
$wjid=$wjid1;	
//加pk值
include("./State/zt_ini.php");
$pkzzz=($iniFile->getItem('玩家信息','恶名值'));
$pkzzz=$pkzzz+1;
$iniFile->updItem('玩家信息', ['恶名值' => $pkzzz]);
echo "<font color=red>由于你主动发起恶名值+1（当前恶名:".$pkzzz."）</font>"."<br>";
//加pk值
} else{
} 



} 


$wjid=$wjid1;



//路径
$ydtx=$dtx;
$ydty=$dty;
include("./Battle/mapid.php");
$path='acher/map';
$ininame = $path."/".$inina;

$iniFile = new iniFile($ininame);
# 删除一个子项
$iniFile->delItem('玩家时间值'.$dtx.'x'.$dty, $wjid);
# 删除一个子项
$iniFile->delItem('玩家vip值'.$dtx.'x'.$dty, $wjid);
# 删除一个子项
$iniFile->delItem('玩家id值'.$dtx.'x'.$dty, $wjid);
# 删除一个子项
$iniFile->delItem('玩家名字值'.$dtx.'x'.$dty, $wjid);
# 删除一个子项
$iniFile->delItem('国家名字值'.$dtx.'x'.$dty, $wjid);
# 删除一个子项
$iniFile->delItem('国家职务名字值'.$dtx.'x'.$dty, $wjid);
//清除附近位置

	
$GLOBALS['__pkWinner'] = $ckid;
$GLOBALS['__pkLoser'] = $wjid1;
PkBattle::stealSilver($wjid1, $ckid);
include("Page/xy395.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");


//解锁

//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini
exit;











} else{
} 













//提取玩家伤害语
include("./State/pkblxx_ini.php");
$pk001=($iniFile->getItem('玩家名字',$ckid));
$pk002=($iniFile->getItem('玩家攻击语',$ckid));
$pk003=($iniFile->getItem('玩家伤害',$ckid));
$pk004=$pk001.$pk002;
$iniFile->delItem('玩家名字', $ckid);
$iniFile->delItem('玩家攻击语', $ckid);
$iniFile->delItem('玩家伤害', $ckid);
//提取玩家伤害语
if($pk004!=""){
echo "<font color=red>".$pk004."造成了".$pk003."点伤害</font>"."<br>";
} else{
}
$__pkCSkill = $iniFile->getItem('还击技能', $ckid);
if ($__pkCSkill === null || $__pkCSkill === '') {
    $__pkCSkill = $iniFile->getItem('还击技能', (string)$ckid);
}
$__pkCDmg = $iniFile->getItem('还击伤害', $ckid);
if ($__pkCDmg === null || $__pkCDmg === '') {
    $__pkCDmg = $iniFile->getItem('还击伤害', (string)$ckid);
}
$iniFile->delItem('还击技能', $ckid);
$iniFile->delItem('还击伤害', $ckid);
if ($__pkCSkill !== null && $__pkCSkill !== '' && (string)$__pkCSkill !== '123') {
    echo "<font color=red>你向".$pk001."使用了".$__pkCSkill;
    if ((int)$__pkCDmg > 0) {
        echo "，造成了".$__pkCDmg."点伤害";
    }
    echo "</font>"."<br>";
}


// PK 中场不再单独排版：伤害已算完，画面直接走打怪战斗页 xy010
$wjid=$wjid1;
$__pkRenderOnly = 1;
$GLOBALS['__pkRenderOnly'] = 1;
$__bvPkCmd = 522;
$__pkRound = !empty($__isPkAction);
if (isset($nmz) && $nmz !== '') $nname = $nmz;
if (isset($__pkUsedJnid)) $jnidd = (int)$__pkUsedJnid;
elseif (isset($jnid) && !is_array($jnid) && strpos((string)$jnid, '_') === false) $jnidd = (int)$jnid;
if (isset($__pkSkillForLine) && $__pkSkillForLine !== '') $jnmz = $__pkSkillForLine;
$jnfor = 0;
include_once("./Battle/pk_official.php");
if (function_exists('pk_official_write_opponent')) pk_official_write_opponent($ckid);
include("Page/xy010.php");

$wjid=$wjid1;
if((int)$yymid==742){
    $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=742; $npc[]=(int)$ckid;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回玩家资料</font></a><br>";
}

} else{
$wjid=$wjid1;	
include("./State/zt_ini.php");
$username=($iniFile->getItem('玩家信息','玩家名字'));
	
if($pkk002==$username){
echo "<font color=black>对手已被你打死掉了！！</font>"."<br>";
} else{
echo "<font color=black>已被".$pkk002."打死掉了！！</font>"."<br>";	
} 
	$wjid=$wjid1;
	PkBattle::endFight($wjid1, isset($ckid) ? $ckid : 0);

	
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
if((int)$yymid==742){
    $clj[]=742; $npc[]=(int)$ckid;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回玩家资料</font></a><br>";
} else {
    $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
}

	
	
	
	
} 



} else{
if($__pkFailMessage !== '') {
    echo '<font color=black>' . htmlspecialchars($__pkFailMessage, ENT_QUOTES, 'UTF-8') . '</font><br>';
} else {
    echo "<font color=black>对手已离开(不在同一地点)</font><br>";
}
$cmid=$cmid+1;
$cdid[]=$cmid;
if((int)$yymid==742){
    $clj[]=742; $npc[]=(int)$ckid;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回玩家资料</font></a><br>";
} else {
    $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
} 
}


} else{
PkBattle::endFight($wjid1, PkBattle::parseOpponent(isset($npcc) ? $npcc : (isset($ckid) ? $ckid : 0)));
	echo "<font color=black>对手还在投胎中（死亡状态）</font>"."<br>";
	//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
	
} 




} else{	
}

//解锁当前使用的ini
include("./State/ojsini.php");
//解锁当前使用的ini























?>