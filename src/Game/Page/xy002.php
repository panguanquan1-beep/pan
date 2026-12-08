<?php
include_once("./Front/helpers.php");
class_exists('ChatStore');

// 公聊发送成功提示：按玩家保存，只显示一次；刷新主页后不再保留。
if (isset($wjid) && ChatStore::consumePlayerNotice((int)$wjid)) {
    echo '<font color=green>消息发送成功！</font><br/>';
}

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
include_once("./Battle/battle_return.php");
br_leave_fight();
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

// 1. 点“进入游戏”（当天确认公告）。链接编号或地址参数都可以确认，避免有的手机丢掉 skip_notice。
$noticeSkip = (isset($_GET['skip_notice']) && $_GET['skip_notice'] == 1)
    || (isset($npcc) && (string)$npcc === 'skip_notice');
if ($noticeSkip) {
    $uIni->updItem('每日公告', array('日期' => $today));
    // 新手节点103完成后，单独记录“新手公告已确认”，避免早期误弹窗的日期影响正确触发。
    if ($uIni->getItem('开局','完成') == '1') {
        $uIni->updItem('开局', array('公告确认' => $today));
    }
    $lastNoticeDate = $today;
    $npcc = 0;
}

// 2. 点“返回”（临时放行一次，不记录日期）。766/767 页会先设好 $tempSkip。
$tempSkip = (!empty($tempSkip))
    || (isset($_GET['temp_skip']) && $_GET['temp_skip'] == 1)
    || (isset($npcc) && (string)$npcc === 'temp_skip');
if ($tempSkip) {
    $npcc = 0;
}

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
    // 进入/返回用独立页面编号（766 确认、767 临时返回），不靠地址参数或字符串 npc。
    // 先自增，避免和 xy.php 预登记的默认编号撞车。
    $cmid = $cmid + 1;
    $enter_cmd = (int)$cmid;
    $cdid[] = $cmid;
    $clj[] = 766;
    $npc[] = 0;
    $cmid = $cmid + 1;
    $back_cmd = (int)$cmid;
    $cdid[] = $cmid;
    $clj[] = 767;
    $npc[] = 0;
    $cmid = $cmid + 1;
    if (function_exists('xy_notice_bind_cmds')) xy_notice_bind_cmds();
    $is_newbie = false;
    include("./Page/xy761.php");
    include("./State/jsini.php");
    return;
}
// ========================================================
//检测封号
$fhbl = 0;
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
// 保留角色资料对象：user_ini.php 会把 $iniFile 切换到 user.ini。
$playerStateIni = $iniFile;
include("./State/user_ini.php");

// 角色名、门派、性别属于 zt.ini；开局完成标记属于 user.ini。
$jcmz = $playerStateIni->getItem('玩家信息','玩家名字');
$jcmp = $playerStateIni->getItem('玩家信息','门派');
$jcxb = $playerStateIni->getItem('玩家信息','性别');
$storyDone = ($iniFile->getItem('开局','完成') == '1');
if ($storyDone) {
    if (trim((string) $jcmz) === '') {
        $jcmz = '玩家' . (int) $wjid;
        $playerStateIni->updItem('玩家信息', ['玩家名字' => $jcmz]);
    }
    if ((int) $jcxb === 0) {
        $jcxb = 1;
        $playerStateIni->updItem('玩家信息', ['性别' => 1]);
    }
}
$jcok = (($jcmp >= 1) || $storyDone);
if(!$storyDone && ($jcmz==""||!$jcok||$jcxb==0)){
if ($iniFile->getItem('开局', '已取名') == '1' && trim((string) $jcmz) !== '' && (int) $jcxb === 0) {
    $jcxb = 1;
    $playerStateIni->updItem('玩家信息', ['性别' => 1]);
}
$__storyNext = (int) $iniFile->getItem('开局', '下一步');
if ($iniFile->getItem('开局', '已取名') == '1' && $__storyNext <= 0) {
    $__storyNext = 2;
}
if ($__storyNext > 0 && $iniFile->getItem('开局', '完成') != '1') {
    $npcc = $__storyNext;
    include("Page/xy295.php");
    include("./Table/pz01.php");
    return;
}

if($jcxb==0 || $jcmz==""){ 
    // 只要缺名字或性别，全部统一去 297 页面一次性填完
    include("Page/xy297.php");
    include("./Table/pz01.php");
} elseif(!$jcok){ 
    include("Page/xy295.php");
    include("./Table/pz01.php");
} else{ }
return;
} else{}

//调用slt.ini是否存在
class_exists('ChatStore');
include_once(__DIR__ . "/../Mail/chat_ui.php");
$__gnSt = GongnengSet::load((int)$wjid);
$__gnPage = GongnengSet::isOn($__gnSt, '页面聊天');
$__gnPriv = $__gnPage && GongnengSet::isOn($__gnSt, '私聊信息');
$__gnAnn = $__gnPage && GongnengSet::isOn($__gnSt, '场景公告');
$__gnLimit = GongnengSet::msgCount((int)$wjid);
$__gnShown = 0;
include("./State/slt_ini.php");
// slt.ini 是主页未读私聊收件箱：显示前不按30分钟清理；单条显示后由下方代码删除。
$iniFile = new iniFile('ache/' . (int)$wjid . '/slt.ini');

# 获取一个分类下所有数据
$ltpx1=($iniFile->getCategory('玩家排序'));
$m=0;
$m=count($ltpx1,0)-1; 	

if($m>=1 && !empty($__gnPriv) && $__gnShown < $__gnLimit){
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
if (function_exists('chat_vip_img')) {
    echo chat_vip_img($wjfyvip);
}
echo "<br>";
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>".$wjfymz."</font></a>";
echo "<font color=black>对你说：".$wjfy."</font><br>";
$__gnShown++;

$zbidd2=$wjfyid."_".$ltmax1;

$iniFile->delItem('玩家排序', $zbidd2);
$iniFile->delItem('玩家id', $ltmax1);
$iniFile->delItem('玩家vip', $ltmax1);
$iniFile->delItem('玩家名字', $ltmax1);
$iniFile->delItem('玩家发言', $ltmax1);
if (class_exists('ChatStore', false)) {
    $iniFile->delItem('玩家时间', $ltmax1);
}
} else{}

if (!empty($__gnPage) && $__gnShown < $__gnLimit) {
    chat_scene_public_nation((int)$wjid, $__gnSt, $__gnLimit, $__gnShown);
}

//系统动态msg（受 页面聊天 + 游戏公告(场景中) + 显示信息条数 控制）
if (!empty($__gnAnn) && $__gnShown < $__gnLimit) {
    $__gnM = $__gnLimit - $__gnShown;
    if (isset($m)) { $__gnOldM = $m; }
    $m = $__gnM;
    ob_start();
    include("./Mail/msgg01.php");
    $__gnHtml = ob_get_clean();
    if (isset($__gnOldM)) { $m = $__gnOldM; }
    if ($__gnHtml !== '') {
        $__gnParts = preg_split('/<br\s*\/?>/i', $__gnHtml);
        foreach ($__gnParts as $__gnLine) {
            if (trim(strip_tags($__gnLine)) === '') continue;
            if ($__gnShown >= $__gnLimit) break;
            echo $__gnLine . "<br>";
            $__gnShown++;
        }
    }
}

///玩家操作造成的msg
include("./State/msg_ini.php");
$inina="msg.ini";
$path='ache/'.$wjid;
$ininame = $path."/".$inina;	
$iniFile = new iniFile($ininame);

$msg1=($iniFile->getCategory('玩家排序'));
$m=0;
$m=count($msg1,0)-1; 	

if($m>=1 && !empty($__gnAnn) && $__gnShown < $__gnLimit){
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
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
if($wjfyvip>=0&&$wjfyvip<=998){
$__sv=(int)RuyiDb::getVipLevel($wjfyid);
if($__sv>0){ echo '<img src="'.RuyiDb::vipImg($__sv).'" alt="VIP'.$__sv.'" style="width:18px;height:18px;vertical-align:middle;"/>'; }
echo "<font color=black>".$wjfymz.$wjfy."</font><br>";
$__gnShown++;
} else{	
if($wjfyvip==999){
$__sv=(int)RuyiDb::getVipLevel($wjfyid);
if($__sv>0){ echo '<img src="'.RuyiDb::vipImg($__sv).'" alt="VIP'.$__sv.'" style="width:18px;height:18px;vertical-align:middle;"/>'; }
} else{}
echo "<font color=red>".$wjfymz.$wjfy."</font><br>";
$__gnShown++;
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
//////////住宅邀请
include("./Invite/yq3.php");	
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

// ===== 新住宅地图入口/离开动作：仍由原版 xy002 -> mapid -> MapStore/MapRenderer 分发 =====
$__houseActionParam = isset($npcc) ? trim((string)$npcc) : '';
$__houseUserIni = new iniFile('ache/' . (int)$wjid . '/user.ini');
$__houseActionDone = false;
if ($__houseActionParam !== '' && (strpos($__houseActionParam, 'house_enter_') === 0 || $__houseActionParam === 'house_leave_origin' || $__houseActionParam === 'house_leave_cross' || $__houseActionParam === 'house_leave_kf')) {
    try {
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
        if (!class_exists('MapStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MapStore');
}
        if (!HouseDb::schemaReady()) {
            echo "<font color=red>住宅数据库尚未安装完整，暂时无法进入住宅。</font><br/>";
            $__houseActionDone = true;
        } elseif (preg_match('/^house_enter_([0-9]+)$/', $__houseActionParam, $__houseMatch)) {
            $__houseRequestedId = (int)$__houseMatch[1];
            $__houseRecord = $__houseRequestedId > 0
                ? HouseDb::houseByInstance($__houseRequestedId)
                : HouseDb::activeHouse((int)$wjid);
            if (!$__houseRecord || !HouseDb::canVisitHouse($__houseRecord, (int)$wjid)) {
                if ($__houseRequestedId === 0 && !$__houseRecord) {
                    echo "你尚未购买住宅！<br/>";
                } else {
                    echo "你没有该房屋的所有权！<br/>";
                }
                $__houseActionDone = true;
            } elseif (!MapStore::hasZone(92) || MapStore::loc(92, 0) === null) {
                echo "<font color=red>住宅地图数据尚未导入数据库，请先导入住宅地图 SQL。</font><br/>";
                $__houseActionDone = true;
            } else {
                $__oldMapX = (int)$__houseUserIni->getItem('地图坐标', 'x');
                $__oldMapY = (int)$__houseUserIni->getItem('地图坐标', 'y');
                $__oldHouseState = $__houseUserIni->getCategory('住宅状态');
                if ($__oldMapX !== 92 || empty($__oldHouseState['instance_id'])) {
                    $__returnX = isset($__houseRecord['world_map_code']) && is_numeric($__houseRecord['world_map_code']) ? (int)$__houseRecord['world_map_code'] : 1;
                    $__returnY = isset($__houseRecord['location_code']) && is_numeric($__houseRecord['location_code']) ? (int)$__houseRecord['location_code'] : 0;
                    $__returnName = isset($__houseRecord['location_name']) ? trim((string)$__houseRecord['location_name']) : '';
                    if ($__returnX === 92 || !MapStore::hasZone($__returnX) || MapStore::loc($__returnX, $__returnY) === null) {
                        $__returnX = 1; $__returnY = 0; $__returnName = '十字街头';
                    }
                } else {
                    $__returnX = isset($__oldHouseState['return_dtx']) ? (int)$__oldHouseState['return_dtx'] : 1;
                    $__returnY = isset($__oldHouseState['return_dty']) ? (int)$__oldHouseState['return_dty'] : 0;
                    $__returnName = isset($__oldHouseState['return_name']) ? (string)$__oldHouseState['return_name'] : '十字街头';
                }
                $__instanceId = isset($__houseRecord['instance_id']) ? (int)$__houseRecord['instance_id'] : (isset($__houseRecord['house_instance_id']) ? (int)$__houseRecord['house_instance_id'] : $__houseRequestedId);
                $__houseUserIni->updItem('住宅状态', array(
                    'instance_id' => $__instanceId,
                    'house_type' => (string)$__houseRecord['house_type'],
                    'return_dtx' => $__returnX,
                    'return_dty' => $__returnY,
                    'return_name' => $__returnName
                ));
                $__houseUserIni->updItem('地图坐标', array('x' => 92, 'y' => 0));
                $__houseActionDone = true;
            }
        } elseif ($__houseActionParam === 'house_leave_cross' || $__houseActionParam === 'house_leave_origin' || $__houseActionParam === 'house_leave_kf') {
            $__houseState = $__houseUserIni->getCategory('住宅状态');
            if ($__houseActionParam === 'house_leave_cross') {
                // 管家路线一：固定返回十字街头（dtx=1,dty=0）。
                $__leaveX = 1; $__leaveY = 0;
            } elseif ($__houseActionParam === 'house_leave_kf') {
                // 会客大厅外部出口：固定进入开封广场（dtx=70,dty=0）。
                $__leaveX = 70; $__leaveY = 0;
            } else {
                // 管家路线二：返回官宅/住宅编辑器配置的所在地。
                $__leaveX = isset($__houseState['return_dtx']) ? (int)$__houseState['return_dtx'] : 1;
                $__leaveY = isset($__houseState['return_dty']) ? (int)$__houseState['return_dty'] : 0;
                if ($__leaveX === 92 || !MapStore::hasZone($__leaveX) || MapStore::loc($__leaveX, $__leaveY) === null) {
                    $__leaveX = 1; $__leaveY = 0;
                }
            }
            // 目标地图必须存在，避免链接执行后落入空地图。
            if (!MapStore::hasZone($__leaveX) || MapStore::loc($__leaveX, $__leaveY) === null) {
                $__leaveX = 1; $__leaveY = 0;
            }
            $__houseUserIni->updItem('地图坐标', array('x' => $__leaveX, 'y' => $__leaveY));
            $__houseUserIni->delCategory('住宅状态');
            $__houseActionDone = true;
        }
    } catch (Exception $__houseActionError) {
        error_log('House map route error: ' . $__houseActionError->getMessage());
        echo "<font color=red>住宅地图切换失败，请检查住宅数据。</font><br/>";
        $__houseActionDone = true;
    }
}
// 住宅坐标不得在没有有效实例权限时停留，避免旧坐标或手动改值进入公共住宅区。
if ((int)$__houseUserIni->getItem('地图坐标', 'x') === 92 && !$__houseActionDone) {
    try {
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
        $__houseState = $__houseUserIni->getCategory('住宅状态');
        $__currentHouseId = isset($__houseState['instance_id']) ? (int)$__houseState['instance_id'] : 0;
        $__currentHouse = $__currentHouseId > 0 ? HouseDb::houseByInstance($__currentHouseId) : null;
        if (!$__currentHouse || !HouseDb::canVisitHouse($__currentHouse, (int)$wjid)) {
            $__fallbackX = isset($__houseState['return_dtx']) ? (int)$__houseState['return_dtx'] : 1;
            $__fallbackY = isset($__houseState['return_dty']) ? (int)$__houseState['return_dty'] : 0;
            if ($__fallbackX === 92) { $__fallbackX = 1; $__fallbackY = 0; }
            $__houseUserIni->updItem('地图坐标', array('x' => $__fallbackX, 'y' => $__fallbackY));
            $__houseUserIni->delCategory('住宅状态');
            echo "<font color=red>住宅访问状态已失效，已返回原所在地。</font><br/>";
        }
    } catch (Exception $__houseStateError) {
        error_log('House map state check error: ' . $__houseStateError->getMessage());
        $__houseUserIni->updItem('地图坐标', array('x' => 1, 'y' => 0));
        $__houseUserIni->delCategory('住宅状态');
    }
}
// ===== 新住宅地图路由结束 =====

//游戏首页页面模板
ob_start();
include("./World/mapid.php");
$ivMapHtml = ob_get_clean();
if (class_exists('FubenAutoAtk')) {
    if (!class_exists('FubenAutoAtk', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('FubenAutoAtk');
}
    if (class_exists('FubenAutoAtk', false) && FubenAutoAtk::takeFightHtml()) {
        include("./State/jsini.php");
        return;
    }
}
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
include("./State/fz_ini.php");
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
include("./Battle/zzwj.php");
} else{}

if($dtx!=71&&$dtx!=72&&$dtx!=73&&$dtx!=92&&$ydtx!=71&&$ydtx!=72&&$ydtx!=73&&$ydtx!=92){
if($dtx==74){
include("./Battle/gzwj.php");
} else{
include_once("./Item/player_view.php");
if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
$ivMe = pv_pos($wjid); $ivSeen = array();
foreach (pv_all_ids() as $ivId) {
    if ($ivId != $wjid && xy_player_is_online($ivId) && pv_pos($ivId) === $ivMe) {
        $ivP = pv_info($ivId);
        if ($ivP) {
            // 附近玩家 VIP 图用如意回馈等级，不是角色/充值 VIP
            $ivVip = (int)RuyiDb::getVipLevel($ivId);
            $ivImg = '';
            if ($ivVip > 0) {
                $ivImg = '<img src="' . RuyiDb::vipImg($ivVip) . '" alt="VIP' . $ivVip . '" style="width:18px;height:18px;vertical-align:middle;"/>';
            }
            $ivSeen[] = $ivImg . iv_h($ivP['玩家名字']);
        }
    }
}
if ($ivSeen) echo "你看到:" . iv_link(implode(',', array_slice($ivSeen, 0, 3)) . (count($ivSeen) > 3 ? '...' : ''), 750, 'seen') . "<br/>";
} 
} else{
if($dtx==1&&$ydtx==71||$dtx==1&&$ydtx==72||$dtx==1&&$ydtx==73){
$inina="cac".$dtx."x".$dty.".ini";
$ininalock="cac".$dtx."x".$dty.".txt";
include("./Battle/fjwj.php");
} else{}
} 
} else{}

$ivSeenHtml = ob_get_clean();
echo str_replace('<!--SEEN-->', $ivSeenHtml, $ivMapHtml);
include_once("./Item/item_view.php");
class_exists('SceneMenu'); // KAITIANMEN_MALL_LINK
$ivNa = function ($t) { return iv_link($t, 746, 2); };
$ivS = "|";
$__wei = false;
if (isset($dtx) && (class_exists('MapStore') || class_exists('MapStore', false))) {
    $__loc = MapStore::loc((int) $dtx, (int) ($dty ?? 0));
    $__wei = is_array($__loc) && isset($__loc['name']) && str_contains((string) $__loc['name'], '(危)');
}
echo ($__wei ? '拍卖市场' : iv_link('拍卖市场', 692, 0)) . "|" . $ivNa('基础操作屏蔽') . "<br/>";
echo iv_link('最新活动', 686, 0) . "|" . $ivNa('<font color="red">玩法交流中心</font>') . "<br/>";
echo iv_link('状态', 11, 0) . $ivS . iv_link('物品', 701, 0) . $ivS . iv_link('未接', 750, 'weijie') . $ivS . SceneMenu::mallLink($wjid) . "<br/>";
echo iv_link('队伍', 111, 0) . $ivS . iv_link('国家', 172, 0) . $ivS . iv_link('聊天', 21, 0) . $ivS . iv_link('宠物', 362, 0) . "<br/>";
// 住宅由 xy002 根据入口参数切换 user.ini 地图坐标，再交给原版 mapid.php 加载数据地图。
echo iv_link('排行', 740, 0) . $ivS . iv_link('<font color="red">攻城</font>', 187, 0) . $ivS . iv_link('住宅', 2, 'house_enter_0') . $ivS . iv_link('好友', 751, 0) . "<br/>";
echo iv_link('功能', 750, 'gongneng') . $ivS . iv_link('修炼', 750, 'xiulian') . $ivS . iv_link('<font color="teal">腾云</font>', 476, 0) . $ivS . iv_link('<font color="red">福利</font>', 307, 1) . "<br/>";
echo iv_link('娱乐', 750, 'yule') . $ivS . iv_link('攻略', 750, 'gonglve') . $ivS . ($__wei ? '宝宝' : iv_link('宝宝', 750, 'baobao')) . $ivS . iv_link('天赋', 750, 'tianfu') . "<br/>";
echo "---------------------<br/>";
echo iv_link('<font color="#ff00ff">游戏首页</font>', 1, 0) . "<br/>";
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
include("./State/jsini.php");
?>
