<?php
require_once __DIR__ . '/../lib/CurrencyDb.php';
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

ini_set('display_errors', 1);
error_reporting(E_ALL);
// 游戏会话用 URL 里的 sid，不使用 PHP $_SESSION。
// 游戏页不开启 PHP Session，避免同一玩家连续点击被 session 文件锁串行卡住。
ob_start();
header("Content-type: text/html; charset=utf-8");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" /> 
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>幻想西游</title>
<link rel="shortcut icon" href="pic/ico/favicon.ico"/>
</head>
<body>
<div style='display:block;word-break:break-all;word-wrap:break-word;'>

<style>
html,body{margin:0;padding:0;}
body{padding:15px 2px 2px 15px;font-size:16px;line-height:1.2;-webkit-text-size-adjust:100%;text-size-adjust:100%;}
#search{ width:235px; height:32px; border-radius:10px; margin-top:5px; margin-bottom:5px; border:1px solid#ccc; background-color:transparent; transition:border-color ease-in-out .15s,box-shadow ease-in-out .15s; }
#search1{ width:82px; height:38px; background:#0086DB; border:0; border-radius:10px; margin-top:5px; color:white; font-size:16px; cursor:pointer; }
input:focus{ border-color:#66AFE9!important; outline:0; -webkit-box-shadow:inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgba(102,175,233,0.6); -moz-box-shadow:inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgba(102,175,233,0.6); box-shadow:inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgba(102,175,233,0.6); }
::-webkit-input-placeholder{ text-indent:20px; font-size:16px; }
::-moz-input-placeholder{ text-indent:20px; font-size:16px; }
</style>

<?php
ini_set("error_reporting","E_ALL & ~E_NOTICE");//防止报错代码
ini_set("date.timezone","PRC");//时间效准代码

// 未登录/超时：清掉已缓冲的页面，直接跳登录（任意游戏链接一点即回登录）
if (!function_exists('xy_go_login')) {
function xy_go_login($reason) {
    $url = 'login.php';
    if ($reason !== '') {
        $url .= '?r=' . rawurlencode($reason);
    }
    while (ob_get_level() > 0) { ob_end_clean(); }
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    header('Content-type: text/html; charset=utf-8');
    echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" />';
    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">重新登录</a>';
    exit;
}
}

if (!function_exists('xy_write_cmd_links')) {
function xy_write_cmd_links($iniFile, $a4, $a5, $cdid, $clj, $npc)
{
    $links = array();
    $npcs = array();
    if ($a4 >= 1) {
        $i = -1;
        $q3 = $cdid[$i + 1];
        $links[$q3] = $clj[$i + 1];
        $npcs[$q3] = $npc[$i + 1];
        $aa = $a5 - $a4 + 1;
        $i = 1;
        for ($x = 0; $x < $aa - 1; $x++) {
            $q3 = $cdid[$i + 1];
            $links[$q3] = $clj[$i + 1];
            $npcs[$q3] = $npc[$i + 1];
            $i = $i + 1;
        }
    } else {
        $aa = $a5 - $a4 + 1;
        $i = -1;
        for ($x = 0; $x < $aa; $x++) {
            $q3 = $cdid[$i + 1];
            $links[$q3] = $clj[$i + 1];
            $npcs[$q3] = $npc[$i + 1];
            $i = $i + 1;
        }
    }
    $cljz1 = "";
    $cljz2 = "";
    if (method_exists($iniFile, 'replaceCategories')) {
        return $iniFile->replaceCategories(array(
            '超链接值' => $links,
            '超链接npc值' => $npcs,
        ));
    }
    $iniFile->delCategory('超链接值');
    $iniFile->delCategory('超链接npc值');
    $iniFile->addCategory('超链接值', $links);
    $iniFile->addCategory('超链接npc值', $npcs);
    return true;
}
}


//安全备份
include("aqbf.php");

$ip1 = $_SERVER['REMOTE_ADDR'];
$ip2 = $_SERVER['HTTP_X_FORWARDED_FOR'];
$inina=$ip1.".ini";
$path='./ip';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){
}else{	
//创建文件
DbIniStore::filePutContents($file,$ip1);		
}

//初始化变量以及接收传过来的数据
$a1="";
$a2="";
$cmd="";
$uid="";
$a1=$_GET['sid'];
$cmd=$_GET['cmd'];
$wjid=$_GET['uid'];

require_once(__DIR__ . '/core/player_online.php');

$inina="user.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	

// 自动建号逻辑：如果缓存不存在，生成初始状态
if(!DbIniStore::fileExists($file)){
    @mkdir('./ache/'.$wjid, 0777, true);
    $y = date('Y'); $m = date('m'); $d = date('d');
    $h = date('H'); $i = date('i'); $s = date('s');
    // 初始状态：给默认的 cmid（页面ID）为 1
    $initData = "[验证信息]\r\nuid = ".$wjid."\r\n玩家游戏码 = ".$a1."\r\n年 = ".$y."\r\n月 = ".$m."\r\n日 = ".$d."\r\n时 = ".$h."\r\n分 = ".$i."\r\n秒 = ".$s."\r\ncmid值 = 1\r\n";
    DbIniStore::filePutContents($file, $initData);
}

if(DbIniStore::fileExists($file)){
    // 下面保留你原本的代码不变...
//过快验证
$stime1=microtime(true);

//调用sjyz.ini是否存在
include("class/iniclass.php");//调用iniclass文件
include("./ini/sjyz_ini.php");
$inina="sjyz.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	

# 获取一个分类下某个子项的值
$stime2=($iniFile->getItem('毫秒时间','时间'));
include("./wp/funk1.php");
$stime1=calc($stime1,'1000','mul');
$stime2=calc($stime2,'1000','mul');
$stime3=calc($stime1,$stime2,'sub');


$__noticeClick = (isset($_GET['skip_notice']) && $_GET['skip_notice'] == 1)
    || (isset($_GET['temp_skip']) && $_GET['temp_skip'] == 1);
if (!$__noticeClick && isset($cmd) && $cmd !== '' && isset($wjid) && (int)$wjid > 10000000) {
    include("./ini/user_ini.php");
    $__noticeClj = (int)$iniFile->getItem('超链接值', $cmd);
    if ($__noticeClj === 766 || $__noticeClj === 767) {
        $__noticeClick = true;
    }
}
if($stime3 > 100 || $__noticeClick){

$stime=microtime(true);

//判断玩家的验证码是否合法
if($wjid > 10000000){
	
//调用user.ini是否存在
include("./ini/user_ini.php");
	
//ini文件名字
$inina="user.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	

# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);

// 登录与重进游戏均保留 user.ini 中原有地图坐标，不强制改地图。

//获取超连接
# 获取一个分类下某个子项的值
$cljid=($iniFile->getItem('验证信息','cmid值'));

// 先把上一页的 npcid 存成 上次npcid，再在后面写入本页 npc。
// 查看玩家页「返回上一页」需要同时回到上次的页面和 npc（如任务页 750 的 weijie）。
$__lastNpc = $iniFile->getItem('最后页面id', 'npcid');
if ($__lastNpc === null || $__lastNpc === '') {
    $__lastNpc = 0;
}
$iniFile->updItem('最后页面id', array('页面id' => $cljid, '上次npcid' => $__lastNpc));

if($cljid == 0){
	$cljid=1;
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('验证信息', ['cmid值' => $cljid]);
} else{
	
# 获取一个分类下某个子项的值
$cljid=($iniFile->getItem('超链接值',$cmd));
if($cljid ==""){
# 获取一个分类下某个子项的值
$cljid=($iniFile->getItem('最后页面id','页面id'));

if($cljid ==3||$cljid ==4||$cljid ==5||$cljid ==6){
	
$cljid=2;
$iniFile->updItem('验证信息', ['cmid值' => $cljid]);
} else{
	
	}

# 获取一个分类下某个子项的值
$npcc=($iniFile->getItem('最后页面id','npcid'));

} else{
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('验证信息', ['cmid值' => $cljid]);
$npcc=($iniFile->getItem('超链接npc值',$cmd));	
	
$iniFile->updItem('最后页面id', ['npcid' => $npcc]);

}
} 
# 获取一个分类下所有数据
$user=($iniFile->getCategory('验证信息'));	
$xyid="";
$xyid=$user[uid];
$tzm=$user[玩家游戏码];
$b1=$user[年];
$b2=$user[月];
$b3=$user[日];
$b4=$user[时];
$b5=$user[分];
$b6=$user[秒];
$cid=$user[cmid值];
$xcid=$user[xcmid值];
$dcid=$user[dcmid值];

if($cid == 0){
	$cid = 1;
} else{
} 

//最小值
$a4=$dcid+1;
//cmd及超链接值
$cmid=$dcid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
} else{
// 【拦截点1】
xy_go_login('账号异常，请重新登录');
}
// 新账号提前初始化 all_zt + 技能，避免 zt_ini.php 提前报错
if (($cmd==1 || $cmd==='1') && (int)$wjid > 10000000) {
    if (!class_exists('PlayerInit', false)) {
        require_once __DIR__ . '/../lib/PlayerInit.php';
    }
    PlayerInit::ensure((int)$wjid);
}
// cmd=1 进入游戏：以链接上的 sid 为准同步进缓存，避免重复点选区后特征码不一致
if(($cmd==1||$cmd==='1') && $a1!='' && $tzm!=$a1){
$iniFile->updItem('验证信息', array('玩家游戏码' => $a1));
$tzm=$a1;
}

//判断特征码是否合法
if($tzm ==$a1){
} else{
// 【拦截点2】
xy_go_login('登录失效，请重新登录');
}

//判断最后活动时间是否超过30分钟
$y= date('Y')*1;
$m= date('m')*1;
$d= date('d')*1;
$h= date('H')*1;
$i= date('i')*1;
$s= date('s')*1;
$xx=time();
$yy=@mktime((int)$b4,(int)$b5,(int)$b6,(int)$b2,(int)$b3,(int)$b1);
$xxx=$yy ? ($xx-$yy) : 999999999;

if($xxx >= 0 && $xxx < 1800){
} else{
// 【拦截点3：超时处理】
if (!class_exists('Party', false)) {
    require_once __DIR__ . '/../lib/Party.php';
}
if (isset($wjid) && (int)$wjid > 10000000) {
    Party::dropDueToOffline((int)$wjid);
}
xy_go_login('登录超时，请重新登录');
}

//修改时间信息方便下次验证时间
if($cmd >=$xcid&&$cmd <=$dcid||$cmd==1||(int)$cid===766||(int)$cid===767){
$cmdd=$cid;
$y= date('Y')*1;
$m= date('m')*1;
$d= date('d')*1;
$h= date('H')*1;
$i= date('i')*1;
$s= date('s')*1;

# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('验证信息', ['年' => $y,'月' => $m,'日' => $d,'时' => $h,'分' => $i,'秒' => $s]);

} else{

# 获取一个分类下某个子项的值
$yymid=($iniFile->getItem('最后页面id','页面id'));

// 公告未确认时，点「进入游戏」即使编号没落库，也不判非法刷新，直接确认进入。
$__noticeDate = $iniFile->getItem('每日公告', '日期');
if ((string)$__noticeDate !== date('Y-m-d')) {
    $cmdd = 766;
    $iniFile->updItem('验证信息', array('cmid值' => 766));
} elseif ($yymid ==458||$yymid ==26||$yymid ==27||$yymid ==28||$yymid ==30||$yymid ==31||$yymid ==32||$yymid ==33||$yymid ==34||$yymid ==37||$yymid ==21||$yymid ==38||$yymid ==39||$yymid ==40||$yymid ==41||$yymid ==55||$yymid ==97||$yymid ==108||$yymid ==122||$yymid ==124||$yymid ==171||$yymid ==185||$yymid ==218||$yymid ==212||$yymid ==221||$yymid ==224
||$yymid ==228||$yymid ==235||$yymid ==238||$yymid ==241||$yymid ==258||$yymid ==259||$yymid ==271||$yymid ==276||$yymid ==290||$yymid ==292||$yymid ==319||$yymid ==369||$yymid ==334||$yymid ==766||$yymid ==767
||$yymid ==423||$yymid ==462||$yymid ==463||$yymid ==465||$yymid ==468||$yymid ==469||$yymid ==474||$yymid ==498||$yymid ==501||$yymid ==489||$yymid ==490||$yymid ==492||$yymid ==506
||$yymid ==493||$yymid ==494||$yymid ==495||$yymid ==496||$yymid ==508||$yymid ==510||$yymid ==512||$yymid ==514||$yymid ==516||$yymid ==537||$yymid ==538||$yymid ==539||$yymid ==541
||$yymid ==542||$yymid ==543||$yymid ==544||$yymid ==545||$yymid ==548||$yymid ==301||$yymid ==580||$yymid ==581||$yymid ==680||$yymid ==682){

# 获取一个分类下某个子项的值
$cmdd=($iniFile->getItem('最后页面id','页面id'));

# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('验证信息', ['cmid值' => $cmdd]);	

} else {
// 停在长安拜师页时点了旧链接（双击/页面慢），不提示非法刷新，直接重新显示拜师页。
// 不只看「显示中」标记：这个标记若没落库，点拜师仍会误判。
$__mpShow = ((int)$iniFile->getItem('门派选择', '显示中') === 1);
if (!$__mpShow) {
    require_once __DIR__ . '/../lib/MenpaiGate.php';
    $__dtxMp = (int)$iniFile->getItem('地图坐标', 'x');
    $__userIniMp = $iniFile;
    include("./ini/zt_ini.php");
    $__mpv = $iniFile->getItem('玩家信息', '门派');
    $__lvm = (int)$iniFile->getItem('玩家信息', '等级');
    $iniFile = $__userIniMp;
    if (MenpaiGate::isChangan($__dtxMp) && !MenpaiGate::hasMenpai($__mpv) && $__lvm >= MenpaiGate::MIN_LEVEL) {
        $__mpShow = true;
    }
}
if ($__mpShow) {
    $cmdd = 2;
    $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
} else {

include("./ini/zt_ini.php");
$jcmz=($iniFile->getItem('玩家信息','玩家名字'));
	if($jcmz ==""){
		$cmdd=298;
	} else{
		$cmdd=334;
} 

# 修改一个分类下子项的值(也可以修改多个)
$__userIniMp = isset($__userIniMp) ? $__userIniMp : new iniFile('ache/' . $wjid . '/user.ini');
$iniFile = $__userIniMp;
$iniFile->updItem('验证信息', ['cmid值' => $cmdd]);	

}
}
}

// 已创建角色从选区进入时先到游戏首页（xy001）；地图坐标保持 user.ini 中保存的位置。
// 首页里的「进入游戏」再进入场景。尚未创建角色的新账号保留原版首次进入流程。
if ((string)$cmd === '1') {
    $__ztFile = __DIR__ . '/ache/' . (int)$wjid . '/zt.ini';
    $__ztData = DbIniStore::isFile($__ztFile) ? @DbIniStore::parseIniFile($__ztFile, true, INI_SCANNER_RAW) : false;
    $__playerName = (is_array($__ztData) && isset($__ztData['玩家信息']['玩家名字'])) ? trim((string)$__ztData['玩家信息']['玩家名字']) : '';
    if ($__playerName !== '') {
        $cmdd = 1;
        $npcc = 0;
        $iniFile->updItem('验证信息', array('cmid值' => 1));
        $iniFile->updItem('最后页面id', array('页面id' => 1, 'npcid' => 0));
    }
}

//////////////////////////////////////////////////数据结构///////////////////////////////////////
//调用user.ini是否存在
include("./ini/user_ini.php");
$bugstime1=calc($stime1,'10','mul');
$bugx=($iniFile->getItem('地图坐标','x'));
$bugy=($iniFile->getItem('地图坐标','y'));
// 保留玩家上次所在地点；不在登录时改写地图坐标。
$bugym=($iniFile->getItem('最后页面id','页面id'));

$clj[]="";
$cdid[]="";
$npc[]="";
// ================= 调试信息区 =================
// 将 if(1) 改为 if(0) 即可关闭此调试框
if (0) {
    // 获取缓存中的一些验证数据
    $debug_yymid = $iniFile->getItem('最后页面id','页面id');
    $debug_cmid = $iniFile->getItem('验证信息','cmid值');
    
    echo "<div style='background:#fff3cd; border:2px solid #dc3545; padding:10px; margin:10px; font-size:14px; color:#333; border-radius:6px; line-height:1.6; position:relative; z-index:9999; box-shadow: 0 2px 5px rgba(0,0,0,0.2);'>";
    echo "<div style='font-weight:bold; color:#dc3545; font-size:16px; margin-bottom:5px; border-bottom:1px dashed #dc3545; padding-bottom:5px;'>🛠️ 【页面调试信息】</div>";
    echo "<strong>当前加载的页面模块 ID (cmdd): <span style='font-size:20px; color:#d9534f;'>" . htmlspecialchars($cmdd) . "</span></strong><br>";
    echo "动作指令 (cmd): " . htmlspecialchars($cmd) . "<br>";
    echo "游戏码 (sid): " . htmlspecialchars($a1) . "<br>";
    echo "玩家ID (wjid): " . htmlspecialchars($wjid) . "<br>";
    echo "缓存中的上次页面ID (yymid): " . htmlspecialchars($debug_yymid) . "<br>";
    echo "缓存中的验证cmid值: " . htmlspecialchars($debug_cmid);
    echo "</div>";
}
// ==============================================

// 西游乾坤锁：已设置二级密码且本 sid 尚未验证时，不能进入游戏世界。
// 大厅（xy001）和公告等进游戏前的页面放行，只把「进入游戏」换成验证入口。
if (isset($wjid) && isset($a1) && (int)$wjid > 10000000) {
    require_once __DIR__ . '/../lib/GongnengSet.php';
    if (GongnengSet::needVerify((int)$wjid, $a1)) {
        $__qklAllow = false;
        $__cmdd = (int)$cmdd;
        if ($__cmdd === 750) {
            $__qk = is_string($npcc) ? (string)$npcc : '';
            if ($__qk === 'qkl_v' || $__qk === 'logout') $__qklAllow = true;
        }
        // 1 大厅，107 官方动态，336 增值仓库，以及登录前后的公告/引导页
        if (in_array($__cmdd, array(1, 107, 298, 334, 336, 766, 767, 811), true)) {
            $__qklAllow = true;
        }
        if (!$__qklAllow) {
            $cmdd = 750;
            $npcc = 'qkl_v';
        }
    }
}

// PK 拉人：正在被打时，刷新任何非战斗页都进入战斗页（不使用技能，不会出手）
// 若已停在 PK 页但战斗已结束、被打死或对手已离线，则清场并回到场景，避免再上线卡在战斗页。
if (isset($wjid) && (int)$wjid > 10000000 && isset($cmdd)) {
    require_once dirname(__FILE__) . '/../lib/PkBattle.php';
    $__pkOpp = PkBattle::shouldPull((int)$wjid, (int)$cmdd);
    if ($__pkOpp > 0) {
        $cmdd = 522;
        $npcc = '0_' . $__pkOpp;
        $GLOBALS['__pkPullIn'] = 1;
    } elseif (PkBattle::shouldLeaveBattle((int)$wjid, (int)$cmdd, isset($npcc) ? $npcc : 0)) {
        $cmdd = 2;
        $npcc = 0;
        $GLOBALS['__pkLeaveBattle'] = 1;
        echo "<font color=black>战斗已经结束</font><br/>";
    }
}

//npc
if($cmdd >=1&&$cmdd <=100){
include("xy01.php");	
} elseif($cmdd >=101&&$cmdd <=200){
include("xy02.php");	
} elseif($cmdd >=201&&$cmdd <=300){
include("xy03.php");
} elseif($cmdd >=301&&$cmdd <=400){
include("xy04.php");	
} elseif($cmdd >=401&&$cmdd <=500){
include("xy05.php");	
} elseif($cmdd >=501&&$cmdd <=600){
include("xy06.php");	
// 之前的代码大概长这样：
} elseif(($cmdd >=601 && $cmdd <=9999) || $cmdd == 32000){
    // 新功能页由 xy07 → router 自动映射 template/xyXXX.php；2101-2122 如意领取仍由 router 转到 xy787
    include("xy07.php");	
} else{
    // 【拦截点4】
    echo "<h2 style='color:red;'>拦截：找不到对应的页面模块(xy0X.php)！</h2><br>";
echo "当前的页面ID(cmdd)是: " . $cmdd . "<br>";
exit;
}

if($wjid ==10000001){
// echo "当前页面id：".$cmdd."<br>"; // 原GM调试信息，因上方已有详细调试，此处注释掉
} else{
}

//路径
$path='ache/'.$wjid;
$inina="user.ini";
$ininame = $path."/".$inina;

# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);

//最大值
$a5=$cmid;
//将cmd最小最大值写入
# 添加一个分类并直接添加子项
$iniFile->addCategory('验证信息', ['xcmid值' => $a4, 'dcmid值' => $a5]);
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('验证信息', ['xcmid值' => $a4,'dcmid值' => $a5]);

//写入超链接及其所对应的值（先在内存拼好，再一次写入，避免每个链接都 save）
$cljz1="";
$cljz2="";
xy_write_cmd_links($iniFile, $a4, $a5, $cdid, $clj, $npc);

$etime=microtime(true);
 $total=$etime-$stime;
 $total=substr($total,0,5)*1000;
 


} else{
include("./ini/user_ini.php");
$iniFile->updItem('验证信息', ['cmid值' => 2]);
	//调用过快页面
include("shuax.php");
	}

//过快验证
$time=microtime(true);
//调用sjyz.ini是否存在
include("./ini/sjyz_ini.php");
# 修改一个分类下子项的值(也可以修改多个)
$iniFile->updItem('毫秒时间', ['时间' => $time]);

if ($wjid==10000001) {//gm号可看
//ini文件名字
$inina="user.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	

# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);

//获取超连接
# 获取一个分类下某个子项的值
$yymid=($iniFile->getItem('最后页面id','页面id'));
//获取超连接
# 获取一个分类下某个子项的值
$symid=($iniFile->getItem('验证信息','cmid值'));
echo "<font color=red>----------调试信息-----------</font>"."<br>";
echo "<font color=black>上次页面ID：".$yymid."</font>"."<br>";
echo "<font color=black>本次页面ID：".$symid."</font>"."<br>";
echo "<font color=red>----------调试信息-----------</font>"."<br>";
} else{
} 

}else{
// 【拦截点5：最外层文件缺失】
xy_go_login('请重新登录');
}

// 先把本页状态写入数据库，再把缓冲页面发给玩家，避免点链接时超链接编号还没落库。
if (class_exists('DbIniStore', false)) {
    DbIniStore::flushAll();
}

// 统一处理所有页面的玩家资料链接：离线玩家显示黑字纯文本，不可点击。
if (function_exists('xy_filter_offline_player_links') && ob_get_level() > 0) {
    $__xyHtml = ob_get_clean();
    $__xyHtml = xy_filter_offline_player_links($__xyHtml, isset($cdid) ? $cdid : array(), isset($clj) ? $clj : array(), isset($npc) ? $npc : array());
    echo $__xyHtml;
}
?>
</div>
</body>
</html>