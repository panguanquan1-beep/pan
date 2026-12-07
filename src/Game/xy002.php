<?php
include_once("./Front/helpers.php");

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
// ================= 强行给公告跳转放行 =================
if (isset($_GET['skip_notice']) || isset($_GET['temp_skip'])) {
    include("./State/sjyz_ini.php");
    $time = microtime(true);
    $iniFile->updItem('毫秒时间', ['时间' => $time]);
}
// ======================================================
// =========== 每日零点强制弹窗检测 (针对老玩家) ===========
$today = date('Y-m-d');
$uIni = new iniFile('ache/'.$wjid.'/user.ini');
$lastNoticeDate = $uIni->getItem('每日公告', '日期');

// 1. 点“进入游戏”（永久放行）
if (isset($_GET['skip_notice']) && $_GET['skip_notice'] == 1) {
    $uIni->updItem('每日公告', array('日期' => $today));
    $lastNoticeDate = $today;
}

// 2. 点“返回”（临时放行一次，不记录日期）
$tempSkip = (isset($_GET['temp_skip']) && $_GET['temp_skip'] == 1);

$jcmp_temp = $uIni->getItem('玩家信息','门派');
$jcok_temp = (($jcmp_temp>=1)||($uIni->getItem('开局','完成')=='1'));

// 3. 拦截判断：没标日期 且 不是新号 且 不是临时返回 就弹窗！
if ($lastNoticeDate != $today && $jcok_temp && !$tempSkip) {
    $is_newbie = false; 
    include("./Page/xy761.php");
    include("./State/jsini.php"); 
    exit; 
}
// ========================================================
//检测封号
include("./State/alluser_ini.php");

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
include("./State/zt_ini.php");
// 同步写入 user.ini，防止读不到名字被踢
include("./State/user_ini.php");
$iniFile->updItem('验证信息', ['玩家名字' => $wjtake]); // 如果 user.ini 里有这个分类的话
$jcmz=($iniFile->getItem('玩家信息','玩家名字'));
$jcmp=($iniFile->getItem('玩家信息','门派'));
$jcxb=($iniFile->getItem('玩家信息','性别'));

$jcok=(($jcmp>=1)||((new iniFile('ache/'.$wjid.'/user.ini'))->getItem('开局','完成')=='1'));
if($jcmz==""||!$jcok||$jcxb==0){

if($jcxb==0 || $jcmz==""){ 
    // 只要缺名字或性别，全部统一去 297 页面一次性填完
    include("Page/xy297.php");
    include("./Table/pz01.php");
} elseif(!$jcok){ 
    include("Page/xy295.php");
    include("./Table/pz01.php");
} else{ }
exit;
} else{}

//调用slt.ini是否存在
include("./State/slt_ini.php");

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
if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
} $img=VipIcon::src($wjfyvip);
echo '<img src="'.$img.'" style="width:18px;height:18px;" alt="图片"/〉';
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
include("./Mail/msgg01.php");

///玩家操作造成的msg
include("./State/msg_ini.php");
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
if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
} $img=VipIcon::src($wjfyvip);
echo '<img src="'.$img.'" style="width:18px;height:18px;" alt="图片"/>';
echo "<font color=black>".$wjfymz.$wjfy."</font><br>";
} else{	
if($wjfyvip==999){
if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
} $img=VipIcon::src($wjfyvip);
echo '<img src="'.$img.'" style="width:18px;height:18px;" alt="图片"/>';		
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
include("./Invite/yq1.php");
//////////国家邀请
include("./Invite/yq2.php");	
//////////旧住宅邀请已停用
$blzd3=1;
//////////结婚邀请
include("./Invite/yq4.php");	
//////////pk和死亡
include("./Invite/yq5.php");	

//邀请变量
if($blzd1==1&&$blzd2==1&&$blzd3==1&&$blzd4==1){

//调用zt.ini是否存在  
include("./State/zt_ini.php");
$bpid=($iniFile->getItem('玩家信息','帮派id'));
if($bpid>=1){
$bpmz=($iniFile->getItem('玩家信息','帮派名字'));
$bpzw=($iniFile->getItem('玩家信息','帮派职务'));
} else{}

//游戏首页页面模板
ob_start();
include("./World/mapid.php");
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

// 旧住宅/豪宅/官宅地图编号 71/72/73 与豪宅社区 315 已停用。
if (in_array((int)$dtx, array(71,72,73,315), true) || in_array((int)$ydtx, array(71,72,73,315), true)) {
    $dtx=24; $dty=0; $ydtx=24; $ydty=0;
    if (isset($iniFile) && is_object($iniFile)) $iniFile->updItem('地图坐标', array('x'=>24,'y'=>0));
}

if($fjwjpd!=2){
if($dtx==74){
include("./Battle/gzwj.php");
} else{
include_once("./Item/player_view.php");
$ivMe = pv_pos($wjid); $ivSeen = array();
foreach (pv_all_ids() as $ivId) { if ($ivId != $wjid && pv_pos($ivId) === $ivMe) { $ivP = pv_info($ivId); if ($ivP) { $ivSeen[] = iv_h($ivP['玩家名字']); $ivVip = (int)(isset($ivP['vip等级']) ? $ivP['vip等级'] : 0); } } }
if (!class_exists('RefImg', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RefImg');
}
if (count($ivSeen) === 1 && !empty($ivVip)) $ivSeen[0] = RefImg::vip($ivVip) . $ivSeen[0];
if ($ivSeen) echo "你看到:" . iv_link(implode(',', array_slice($ivSeen, 0, 3)) . (count($ivSeen) > 3 ? '...' : ''), 750, 'seen') . "<br/>";
}
}

$ivSeenHtml = ob_get_clean();
echo str_replace('<!--SEEN-->', $ivSeenHtml, $ivMapHtml);
include_once("./Item/item_view.php");
class_exists('SceneMenu'); // KAITIANMEN_MALL_LINK
$ivNa = function ($t) { return iv_link($t, 746, 2); };
$ivS = "&nbsp;|&nbsp;";
echo iv_link('拍卖市场', 692, 0) . "|" . $ivNa('基础操作屏蔽') . "<br/>";
echo iv_link('最新活动', 686, 0) . "|" . $ivNa('<font color="red">玩法交流中心</font>') . "<br/>";
echo iv_link('状态', 11, 0) . $ivS . iv_link('物品', 701, 0) . $ivS . iv_link('未接', 750, 'weijie') . $ivS . SceneMenu::mallLink($wjid) . "<br/>";
$__ztNow = new iniFile('ache/' . $wjid . '/zt.ini');
if ((int)$dtx === \Hxxy\Module\Menpai\Gate::CHANGAN_DTX
    && (int)$__ztNow->getItem('玩家信息', '等级') >= \Hxxy\Module\Menpai\Gate::MIN_LEVEL
    && !\Hxxy\Module\Menpai\Gate::hasMenpai((int)$__ztNow->getItem('玩家信息', '门派'))
    && (int)$uIni->getItem('门派选择', '跳过') === 1) {
    echo iv_link('拜师', 295, 98) . "<br/>";
}
echo iv_link('队伍', 111, 0) . $ivS . iv_link('国家', 172, 0) . $ivS . iv_link('聊天', 21, 0) . $ivS . iv_link('宠物', 362, 0) . "<br/>";
echo iv_link('排行', 740, 0) . $ivS . iv_link('<font color="red">攻城</font>', 187, 0) . $ivS . iv_link('好友', 751, 0) . "<br/>";
echo iv_link('功能', 750, 'gongneng') . $ivS . iv_link('修炼', 750, 'xiulian') . $ivS . iv_link('<font color="teal">腾云</font>', 476, 0) . $ivS . iv_link('<font color="red">福利</font>', 307, 1) . "<br/>";
echo iv_link('娱乐', 750, 'yule') . $ivS . iv_link('攻略', 750, 'gonglve') . $ivS . iv_link('宝宝', 750, 'baobao') . $ivS . iv_link('天赋', 750, 'tianfu') . "<br/>";
echo "---------------------<br/>";
echo iv_link('<font color="#ff00ff">游戏首页</font>', 2, 0) . "<br/>";
$weekarray = array("日", "一", "二", "三", "四", "五", "六");
echo $ivNa('小Q报时') . '：<font color="#ff00ff">' . date("H:i") . '</font><br/>';
echo '<font color="#ff00ff">' . date("Y年m月d日") . '&nbsp;星期' . $weekarray[date("w")] . '</font><br/>';
} else{}
} else{	
echo "<font color=black>【封号提示】</font>"."<br>";
echo "<font color=red>[自动解封]：".$jyts."</font>"."<br>";
echo "<font color=red>[封号描述]：".$jyts1."</font>"."<br>";
echo "<font color=blue>最终解释权归小轩GM所有，请您务必遵守游戏的规则，祝您生活愉快！！</font>"."<br>";
include __DIR__ . "/Page/fhgame.php";
}
} else{}	
//解锁当前使用的ini
include("./State/jsini.php");
?>
