<?php
include_once("./core/helpers.php");

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){
// ================= 强行给公告跳转放行 =================
if (isset($_GET['skip_notice']) || isset($_GET['temp_skip'])) {
    include("./ini/sjyz_ini.php");
    $time = microtime(true);
    $iniFile->updItem('毫秒时间', ['时间' => $time]);
}
// ======================================================
// =========== 每日零点强制弹窗检测 (针对老玩家) ===========
$today = date('Y-m-d');
$uIni = new iniFile('ache/'.$wjid.'/user.ini');
$lastNoticeDate = $uIni->getItem('每日公告', '日期');

// 1. 点“进入游戏”（当天确认公告）
if (isset($_GET['skip_notice']) && $_GET['skip_notice'] == 1) {
    $uIni->updItem('每日公告', array('日期' => $today));
    // 新手节点103完成后，单独记录“新手公告已确认”，避免早期误弹窗的日期影响正确触发。
    if ($uIni->getItem('开局','完成') == '1') {
        $uIni->updItem('开局', array('公告确认' => $today));
    }
    $lastNoticeDate = $today;
}

// 2. 点“返回”（临时放行一次，不记录日期）
$tempSkip = (isset($_GET['temp_skip']) && $_GET['temp_skip'] == 1);

$noticeZtIni = new iniFile('ache/'.$wjid.'/zt.ini');
$noticeName = trim((string)$noticeZtIni->getItem('玩家信息','玩家名字'));
$noticeSex = (int)$noticeZtIni->getItem('玩家信息','性别');
$jcmp_temp = $noticeZtIni->getItem('玩家信息','门派');
$noticeDreamStarted = ($uIni->getItem('开局','梦醒') == '1');
$noticeTutorialDone = ($uIni->getItem('开局','完成') == '1');

// 必须先完成角色取名；新手已进入剧情后，必须等到节点103完成开局。
$hasPlayerIdentity = ($noticeName !== '' && $noticeSex >= 1);
$jcok_temp = ($hasPlayerIdentity && ($noticeTutorialDone || ($jcmp_temp >= 1 && !$noticeDreamStarted)));

// 3. 拦截判断：未确认、玩家身份有效、开局条件满足且不是临时返回时弹窗。
if ($lastNoticeDate != $today && $jcok_temp && !$tempSkip) {
    // 使用本次请求已有的超链接编号。不能使用本页新生成但尚未写入 user.ini 的 $cmid。
    $cmid = (string)$cmd;
    $is_newbie = false;
    include("./template/xy761.php");
    include("./ini/jsini.php"); 
    exit; 
}
// ========================================================
//检测封号
include("./ini/alluser_ini.php");

$jy01=($iniFile->getItem('封号信息','永久'));
$jy02=($iniFile->getItem('封号信息','封号时间'));
$jy03=($iniFile->getItem('封号信息','解除变量'));

if($jy01!=2){

if($jy03 >= 1){	
$startdate=$jy02;
$enddate=date('Y-m-d H:i:s');
$minute=floor((strtotime($enddate)-strtotime($startdate)));	

if($minute <= $jy03){
$jybl=2;
$minute1=$jy03-$minute;
$minute=floor($minute1/60);
$second=$minute1%60;

if($minute > 0){	
$jyts1="由于该账号违反游戏规定已做封停处理，具体原因请咨询管理员";
$minute10=floor($minute/60);
if($minute10 > 0){	
$minute9=floor($minute10/24);
if($minute9 > 0){
$second=$minute10%24;
$jyts=$minute9."天".$second."小时";
$fhbl=2;
} else{
$second=$minute%60;
$jyts=$minute10."时".$second."分";
$fhbl=2;
}
} else{
$jyts=$minute."分".$second."秒";
$fhbl=2;
} 
} else{
$jyts1="由于该账号违反游戏规定已做封停处理，具体原因请咨询管理员";	
$jyts=$second."秒";
$fhbl=2;
} 
} else{
$jyts1="[否]";
}
} else{	
$jyts1="[否]";
} 
} else{	
$jyts1="由于该账号违反游戏规定已做封停处理，具体原因请咨询管理员";
$jyts="【永久封停】";
$fhbl=2;
}

if($fhbl!=2){

//游戏开局
include("./ini/zt_ini.php");
// 保留角色资料对象：user_ini.php 会把 $iniFile 切换到 user.ini。
$playerStateIni = $iniFile;
include("./ini/user_ini.php");

// 角色名、门派、性别属于 zt.ini；开局完成标记属于 user.ini。
$jcmz = $playerStateIni->getItem('玩家信息','玩家名字');
$jcmp = $playerStateIni->getItem('玩家信息','门派');
$jcxb = $playerStateIni->getItem('玩家信息','性别');
$jcok = (($jcmp >= 1) || ($iniFile->getItem('开局','完成') == '1'));
if($jcmz==""||!$jcok||$jcxb==0){

if($jcxb==0 || $jcmz==""){ 
    // 只要缺名字或性别，全部统一去 297 页面一次性填完
    include("template/xy297.php");
    include("./pz/pz01.php");
} elseif(!$jcok){ 
    include("template/xy295.php");
    include("./pz/pz01.php");
} else{ }
exit;
} else{}

//调用slt.ini是否存在
include("./ini/slt_ini.php");

# 获取一个分类下所有数据
$ltpx1=($iniFile->getCategory('玩家排序'));
$m=0;
$m=count($ltpx1,0)-1; 	

if($m>=1){
foreach(array_keys($ltpx1) as $key){
$keyltpx1[]=$ltpx1[$key];
}
$tmp1="排序";
$arr1=$keyltpx1;
foreach( $arr1 as $k=>$v) {
    if($tmp1 == $v) unset($arr1[$k]);
}
$ltmax1=max($arr1);
if($ltmax1=="排序"){
$ltmax1=0;
} else{}
$wjfy=($iniFile->getItem('玩家发言',$ltmax1));
$wjfymz=($iniFile->getItem('玩家名字',$ltmax1));
$wjfyid=($iniFile->getItem('玩家id',$ltmax1));
$wjfyvip=($iniFile->getItem('玩家vip',$ltmax1));

$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=108;
$npc[]=$wjfyid;
echo "<font color=black>[私聊]</font>";
$img='pic/vip/'."vip".$wjfyvip.'.png';
echo '<img src="'.$img.' "alt="图片"/〉';
echo "<br>";
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>".$wjfymz."</font></a>";
echo "<font color=black>对你说：".$wjfy."</font><br>";

$zbidd2=$wjfyid."_".$ltmax1;

$iniFile->delItem('玩家排序', $zbidd2);
$iniFile->delItem('玩家id', $ltmax1);
$iniFile->delItem('玩家vip', $ltmax1);
$iniFile->delItem('玩家名字', $ltmax1);
$iniFile->delItem('玩家发言', $ltmax1);		
} else{}

//系统动态msg
include("./msg/msgg01.php");
//系统静态msg
include("./msg/msgg03.php");

///玩家操作造成的msg
include("./ini/msg_ini.php");
$inina="msg.ini";
$path='ache/'.$wjid;
$ininame = $path."/".$inina;	
$iniFile = new iniFile($ininame);

$msg1=($iniFile->getCategory('玩家排序'));
$m=0;
$m=count($msg1,0)-1; 	

if($m>=1){
foreach(array_keys($msg1) as $key){
$keymsg1[]=$msg1[$key];
}
$tmp1="排序";
$arr3=$keymsg1;
foreach( $arr3 as $k=>$v) {
    if($tmp1 == $v) unset($arr3[$k]);
}
$ltmax1=max($arr3);
if($ltmax1=="排序"){
$ltmax1=0;
} else{}

$wjfy=($iniFile->getItem('玩家发言',$ltmax1));
$wjfymz=($iniFile->getItem('玩家名字',$ltmax1));
$wjfyid=($iniFile->getItem('玩家id',$ltmax1));
$wjfyvip=($iniFile->getItem('玩家vip',$ltmax1));

$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=108;
$npc[]=$wjfyid;
echo "<font color=black>[系统]</font>";
if($wjfyvip>=0&&$wjfyvip<=998){
$img='pic/vip/'."vip".$wjfyvip.'.png';
echo '<img src="'.$img.' "alt="图片"/>';
echo "<font color=black>".$wjfymz.$wjfy."</font><br>";
} else{	
if($wjfyvip==999){
$img='pic/vip/'."vip".$wjfyvip.'.png';
echo '<img src="'.$img.' "alt="图片"/>';		
} else{}
echo "<font color=red>".$wjfymz.$wjfy."</font><br>";
} 

$zbidd2=$wjfyid."_".$ltmax1;
$iniFile->delItem('玩家排序', $zbidd2);
$iniFile->delItem('玩家id', $ltmax1);
$iniFile->delItem('玩家vip', $ltmax1);
$iniFile->delItem('玩家名字', $ltmax1);
$iniFile->delItem('玩家发言', $ltmax1);		
} else{}

//////////组队邀请
include("./yq/yq1.php");
//////////国家邀请
include("./yq/yq2.php");	
//////////住宅邀请
include("./yq/yq3.php");	
//////////结婚邀请
include("./yq/yq4.php");	
//////////pk和死亡
include("./yq/yq5.php");	

//邀请变量
if($blzd1==1&&$blzd2==1&&$blzd3==1&&$blzd4==1){

//调用zt.ini是否存在  
include("./ini/zt_ini.php");
$bpid=($iniFile->getItem('玩家信息','帮派id'));
if($bpid>=1){
$bpmz=($iniFile->getItem('玩家信息','帮派名字'));
$bpzw=($iniFile->getItem('玩家信息','帮派职务'));
} else{}

// 游戏地图/住宅地图统一由 xy002 分发。住宅状态通过本次 cmd 的 NPC 参数传入，不修改世界地图坐标。
$__xy2HouseParam = isset($npcc) ? (string)$npcc : '';
// INI-safe HX2__ token: bare '|' is parsed as an expression by parse_ini_file and destroys the payload.
$__xy2HouseMode = (strpos($__xy2HouseParam, 'HX2__') === 0 || strpos($__xy2HouseParam, 'HX2|') === 0);
if ($__xy2HouseMode) {
    ob_start();
    include("./wp/house_xy002.php");
    $ivMapHtml = ob_get_clean();
    $ivSeenHtml = '';
} else {
//游戏首页页面模板
ob_start();
include("./map/mapid.php");
$ivMapHtml = ob_get_clean();
ob_start();
//查询当前地图玩家

if($dtx==78&&$ydtx==78||$dtx==79&&$ydtx==79){
$fjwjpd=2;
} else{}

if($dtx==1&&$ydtx==78||$dtx==1&&$ydtx==79){
$fjwjpd=2;
} else{} 
if($dtx==78||$dtx==79){
$fjwjpd=2;
} else{} 

if($fjwjpd!=2){
if($dtx==71||$dtx==72||$dtx==73||$ydtx==71||$ydtx==72||$ydtx==73){
include("./ini/fz_ini.php");
$fzpd=($iniFile->getItem('所处房间人id','初始'));

if($fzpd==123){
if($dtx==71){
$inina=$wjid."-"."mz".$dtx."x".$dty.".ini";
$ininalock=$wjid."-"."mz".$dtx."x".$dty.".txt";
} elseif ($dtx==72) {	
$inina=$wjid."-"."hz".$dtx."x".$dty.".ini";
$ininalock=$wjid."-"."hz".$dtx."x".$dty.".txt";
} elseif ($dtx==73) {	
$inina=$wjid."-"."gzai".$dtx."x".$dty.".ini";
$ininalock=$wjid."-"."gzai".$dtx."x".$dty.".txt";
} else{} 
} else{
if($dtx==71){
$inina=$fzpd."-"."mz".$dtx."x".$dty.".ini";
$ininalock=$fzpd."-"."mz".$dtx."x".$dty.".txt";
} elseif ($dtx==72) {	
$inina=$fzpd."-"."hz".$dtx."x".$dty.".ini";
$ininalock=$fzpd."-"."hz".$dtx."x".$dty.".txt";
} elseif ($dtx==73) {	
$inina=$fzpd."-"."gzai".$dtx."x".$dty.".ini";
$ininalock=$fzpd."-"."gzai".$dtx."x".$dty.".txt";
} else{} 
} 
include("./wj/zzwj.php");
} else{}

if($dtx!=71&&$dtx!=72&&$dtx!=73&&$ydtx!=71&&$ydtx!=72&&$ydtx!=73){
if($dtx==74){
include("./wj/gzwj.php");
} else{
include_once("./wp/player_view.php");
$ivMe = pv_pos($wjid); $ivSeen = array();
foreach (pv_all_ids() as $ivId) { if ($ivId != $wjid && pv_pos($ivId) === $ivMe) { $ivP = pv_info($ivId); if ($ivP) { $ivSeen[] = iv_h($ivP['玩家名字']); $ivVip = (int)(isset($ivP['vip等级']) ? $ivP['vip等级'] : 0); } } }
require_once(__DIR__ . "/../../lib/RefImg.php");
if (count($ivSeen) === 1 && !empty($ivVip)) $ivSeen[0] = RefImg::vip($ivVip) . $ivSeen[0];
if ($ivSeen) echo "你看到:" . iv_link(implode(',', array_slice($ivSeen, 0, 3)) . (count($ivSeen) > 3 ? '...' : ''), 750, 'seen') . "<br/>";
} 
} else{
if($dtx==1&&$ydtx==71||$dtx==1&&$ydtx==72||$dtx==1&&$ydtx==73){
$inina="cac".$dtx."x".$dty.".ini";
$ininalock="cac".$dtx."x".$dty.".txt";
include("./wj/fjwj.php");
} else{}
} 
} else{}

$ivSeenHtml = ob_get_clean();
}
echo str_replace('<!--SEEN-->', $ivSeenHtml, $ivMapHtml);
include_once("./wp/item_view.php");
$ivNa = function ($t) { return iv_link($t, 746, 2); };
$ivS = "&nbsp;|&nbsp;";
echo iv_link('拍卖市场', 692, 0) . "|" . $ivNa('基础操作屏蔽') . "<br/>";
echo iv_link('最新活动', 686, 0) . "|" . $ivNa('<font color="red">玩法交流中心</font>') . "<br/>";
echo iv_link('状态', 11, 0) . $ivS . iv_link('物品', 701, 0) . $ivS . iv_link('未接', 750, 'weijie') . $ivS . iv_link('商城', 53, 0) . "<br/>";
echo iv_link('队伍', 111, 0) . $ivS . iv_link('国家', 172, 0) . $ivS . iv_link('聊天', 21, 0) . $ivS . iv_link('宠物', 362, 0) . "<br/>";
// 新住宅系统入口：回到 xy002，由本页统一分发住宅地图。
echo iv_link('排行', 740, 0) . $ivS . iv_link('<font color="red">攻城</font>', 187, 0) . $ivS . iv_link('住宅', 2, 'HX2__0__hall__view__0__0') . $ivS . iv_link('好友', 751, 0) . "<br/>";
echo iv_link('功能', 750, 'gongneng') . $ivS . iv_link('修炼', 750, 'xiulian') . $ivS . iv_link('<font color="teal">腾云</font>', 476, 0) . $ivS . iv_link('<font color="red">福利</font>', 307, 1) . "<br/>";
echo iv_link('娱乐', 750, 'yule') . $ivS . iv_link('攻略', 750, 'gonglve') . $ivS . iv_link('宝宝', 750, 'baobao') . $ivS . iv_link('天赋', 750, 'tianfu') . "<br/>";
echo "---------------------<br/>";
echo iv_link('<font color="#ff00ff">游戏首页</font>', 1, 0) . "|3GQQ家园社区<br/>";
$weekarray = array("日", "一", "二", "三", "四", "五", "六");
echo $ivNa('小Q报时') . '：<font color="#ff00ff">' . date("H:i") . '</font><br/>';
echo '<font color="#ff00ff">' . date("Y年m月d日") . '&nbsp;星期' . $weekarray[date("w")] . '</font><br/>';
} else{}
} else{	
echo "<font color=black>【封号提示】</font>"."<br>";
echo "<font color=red>[自动解封]：".$jyts."</font>"."<br>";
echo "<font color=red>[封号描述]：".$jyts1."</font>"."<br>";
echo "<font color=blue>最终解释权归小轩GM所有，请您务必遵守游戏的规则，祝您生活愉快！！</font>"."<br>";
include("fhgame.php");
}
} else{}	
//解锁当前使用的ini
include("./ini/jsini.php");
?>