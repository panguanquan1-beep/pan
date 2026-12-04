<?php
class_exists('PkBattle');



$arr1 = explode("_",$npcc);
$ckid=$arr1[1];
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
$zl=2;	
} else{
} 
} else{
} 

	$wjid=$wjid1;
if($sw==1){
	
$wjid=$wjid1;
include("./State/user_ini.php");
$yymid=($iniFile->getItem('最后页面id','页面id'));
include_once("./Battle/battle_return.php");
$__pkInFight = ((int)$yymid == 389);
if (!$__pkInFight && br_is_resume_page($yymid) && (int)br_return_id() == 389) {
    $__pkInFight = 1;
}
// 从物品/状态返回时 npcc 为对手 id（无下划线），补 $ckid，避免被当成开打
if ($__pkInFight && (int)$yymid != 389) {
    if (($ckid==="" || $ckid===null) && $npcc!=="" && $npcc!==null && strpos((string)$npcc, '_') === false) {
        $ckid=$npcc;
    }
}
if (!empty($GLOBALS['__pkResumeCkid'])) {
    $ckid = $GLOBALS['__pkResumeCkid'];
    $__pkInFight = 1;
}
if (!empty($GLOBALS['__pkSkipCombat'])) {
    $__pkSkipCombat = 1;
} else {
    $__pkSkipCombat = 0;
}

if($__pkInFight){
if($yymid==389 && empty($__pkSkipCombat) && strpos((string)$npcc, '_') !== false){
$arr = explode("_",$npcc);
$jnid=$arr[0];
$ckid=$arr[1];
}
$wjid1=$wjid;
$wjid=$ckid;
include("./State/pksw_ini.php");
$pkk003=($iniFile->getItem('pk验证','初始'));
} else{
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


/*
 * 生成32位唯一字符串
 */
$aa = md5(uniqid(microtime(true),true));

if($pkk003==123){
$iniFile->updItem('pk验证', ['初始' => $aa]);
} else{

} 
} 



if($pkk003==123){
//写入自己pk验证
$wjid=$wjid1;
include("./State/pkyz_ini.php");
$iniFile->updItem('pk验证', ['初始' => $aa]);
} else{
//写入自己pk验证
$wjid=$wjid1;
include("./State/pkyz_ini.php");
$iniFile->updItem('pk验证', ['初始' => $pkk003]);
echo "</br>";
} 


//判断对手是否已死亡或者在死亡时间内
$wjid=$ckid;
include("./State/pksw_ini.php");
$pkk002=($iniFile->getItem('玩家名字','初始'));
$pkk003=($iniFile->getItem('pk验证','初始'));



$wjid=$wjid1;
include("./State/pkyz_ini.php");
$pkk004=($iniFile->getItem('pk验证','初始'));


if($pkk003==$pkk004){  
include("./State/npc_ini.php");
$iniFile->updItem('怪物2号属性', array('初始' => '389'));//写入战斗页面

//获取对方玩家的属性
$wjxx="";//初始防止冲突
$wjxx1="";//初始防止冲突
$wjid=$ckid;
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("./Battle/ztt.php");
include("./Battle/zfzt.php");


if($yymid==389){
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

if($yymid==389){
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

//运算伤害

if($yymid==389 && empty($__pkSkipCombat) && isset($jnid) && $jnid!=='' && $jnid!==null){
ob_start();
include("./Battle/pk01.php");
$__pk01Out = ob_get_clean();
if ($__pk01Out !== '') {
    $__pk01Parts = preg_split('/<br\s*\/?>/i', $__pk01Out);
    foreach ($__pk01Parts as $__pk01Line) {
        if (strpos($__pk01Line, '使用了一招') !== false) {
            continue;
        }
        if (trim(strip_tags($__pk01Line)) === '') {
            continue;
        }
        echo $__pk01Line;
        echo "<br/>";
    }
}
include_once("./Battle/pk_official.php");
if (!isset($omz) || $omz==='') {
    // 稍后会重读名字；这里先用当前会话玩家名兜底
}
$__pkSkillForLine = '';
if (isset($jnmz) && $jnmz!=='') {
    $__pkSkillForLine = $jnmz;
} elseif (isset($jnid)) {
    $jnidd = $jnid;
    $jnmz = '';
    include("./Item/jnxx.php");
    if (isset($jnmz)) $__pkSkillForLine = $jnmz;
}
$GLOBALS['__pkRound'] = 1;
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
include_once("./Battle/pk_official.php");
if (empty($GLOBALS['__pkActionLine']) && isset($omz) && isset($nmz)) {
    $__sk = isset($__pkSkillForLine) ? $__pkSkillForLine : '';
    $GLOBALS['__pkActionLine'] = pk_official_action_line($omz, $nmz, $__sk, isset($jnid) ? $jnid : 0);
}
$GLOBALS['__pkWinName'] = isset($nmz) ? $nmz : '';
$GLOBALS['__pkWinSelf'] = isset($omz) ? $omz : '';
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

/*
if($npkzzz==0){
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
*/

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

$wjid=$wjid1;	

include("./State/pkbl_ini.php");
$iniFile->delItem('玩家id', $ckid);
$iniFile->delItem('玩家pk', $ckid);
$iniFile->delItem('玩家名字', $ckid);
$iniFile->delItem('玩家伤害', $ckid);
$iniFile->delItem('玩家攻击语', $ckid);
$iniFile->delItem('被打死', $ckid);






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
include("./State/user_ini.php");
//更改位置
// 普通PK死亡回长安十字街头(1,0)，不再去地府(22,22)
$iniFile->updItem('地图坐标', ['x' => '1']);
$iniFile->updItem('地图坐标', ['y' => '0']);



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
/*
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
*/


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






class_exists('PkBattle');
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

include_once("./Battle/pk_official.php");
pk_official_write_opponent($ckid);

$__pkRound = !empty($GLOBALS['__pkRound']) || !empty($GLOBALS['__pkCatchFail']) || !empty($GLOBALS['__pkActionLine']);
if (empty($GLOBALS['__pkActionLine']) && $__pkRound && isset($omz) && isset($nmz)) {
    $__sk = isset($__pkSkillForLine) ? $__pkSkillForLine : '';
    $GLOBALS['__pkActionLine'] = pk_official_action_line($omz, $nmz, $__sk, isset($jnid) ? $jnid : 0);
}

// 默认技能占用第 1 个战斗快捷位（与 PvE xy010 一致）
class_exists('PlayerDb');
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

$__jdef = (int)PlayerDb::get($wjid, 'jn_default', '0');
$__jini = (class_exists('DbIniStore', false) && DbIniStore::isFile("ache/$wjid/jn.ini")) ? DbIniStore::parseIniFile("ache/$wjid/jn.ini", true, INI_SCANNER_RAW) : array();
if ($__jdef <= 0 && (int)$jnfl1 == 0 && (int)$jnid1 == 0) {
    if (class_exists('DbIniStore', false) && !DbIniStore::isFile("ache/$wjid/jn.ini")) { $__keep = $iniFile; include("./State/jn_ini.php"); $iniFile = $__keep; }
    $__jini = (class_exists('DbIniStore', false) && DbIniStore::isFile("ache/$wjid/jn.ini")) ? DbIniStore::parseIniFile("ache/$wjid/jn.ini", true, INI_SCANNER_RAW) : array();
    if (isset($__jini['技能名字'][1])) $__jdef = 1;
    elseif (!empty($__jini['技能名字'])) foreach ($__jini['技能名字'] as $__k => $__v) { if ((int)$__k > 0) { $__jdef = (int)$__k; break; } }
}
if ($__jdef > 0 && isset($__jini['技能名字'][$__jdef])) { $jnfl1 = 1; $jnid1 = $__jdef; $jnmz1 = $__jini['技能名字'][$__jdef]; }

// 伤害显示
$__dxShow = 0;
if (isset($dxsh) && $dxsh !== '') {
    $__dxShow = (int)$dxsh;
}
$__wjShow = 0;
if (isset($pk003) && (int)$pk003 >= 1) {
    $__wjShow = (int)$pk003;
} elseif (isset($wjsh) && $wjsh !== '') {
    $__wjShow = (int)$wjsh;
}
$__mpCost = 0;
if ($__pkRound && isset($kcmp) && (!isset($jnid) || (int)$jnid != 1)) {
    $__mpCost = (int)$kcmp;
}
$__lifeGain = 0;
if (!empty($GLOBALS['__pkLifeGain'])) {
    $__lifeGain = (int)$GLOBALS['__pkLifeGain'];
} elseif (!empty($GLOBALS['__lifesteal_total'])) {
    $__lifeGain = (int)$GLOBALS['__lifesteal_total'];
}

// PK 中场不再单独排版：伤害已算完，画面直接走打怪战斗页 xy010
$wjid=$wjid1;
$__pkRenderOnly = 1;
$GLOBALS['__pkRenderOnly'] = 1;
$__bvPkCmd = 389;
if (isset($nmz) && $nmz !== '') $nname = $nmz;
if (isset($jnid) && $jnid !== '' && $jnid !== null && !is_array($jnid) && strpos((string)$jnid, '_') === false) {
    $jnidd = (int)$jnid;
}
if (isset($__pkSkillForLine) && $__pkSkillForLine !== '') $jnmz = $__pkSkillForLine;
$jnfor = 0;
include_once("./Battle/pk_official.php");
if (function_exists('pk_official_write_opponent')) pk_official_write_opponent($ckid);
include("Page/xy010.php");

} else{



$wjid=$wjid1;	
include("./State/zt_ini.php");
$username=($iniFile->getItem('玩家信息','玩家名字'));
	
if($pkk002==$username){
echo "<font color=black>对手已被你打死掉了！！</font>"."<br>";
} else{
echo "<font color=black>已被".$pkk002."打死掉了！！</font>"."<br>";	
} 
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";

	
	
	
	
} 

} else{
	include("./State/pkbl_ini.php");
$iniFile->delItem('玩家id', $npcc);
$iniFile->delItem('玩家pk', $npcc);
$iniFile->delItem('玩家名字', $npcc);
$iniFile->delItem('玩家伤害', $npcc);
$iniFile->delItem('玩家攻击语', $npcc);
$iniFile->delItem('被打死', $npcc);


	if($zl==2){
	echo "<font color=black>对手正在蹲大牢~~</font>"."<br>";
} else{
	echo "<font color=black>对手还在投胎中（死亡状态）</font>"."<br>";	
} 
	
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