<?php
include_once("./Front/helpers.php");
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){

include("./State/zt_ini.php");
$sex=($iniFile->getItem('玩家信息','性别'));
$__story = new iniFile('ache/' . (int) $wjid . '/user.ini');
if ((int) $npcc === 0) {
    $__saved = (int) $__story->getItem('开局', '下一步');
    if ($__saved > 0 && $__story->getItem('开局', '完成') != '1') {
        $npcc = $__saved;
    }
}
$__rememberNext = function ($n) use ($__story) {
    $__story->updItem('开局', ['下一步' => (int) $n]);
    if (class_exists('DbIniStore', false)) {
        DbIniStore::flushAll();
    }
};

if($npcc ==0){
	$img='pic/login/img1.png';
	echo '<img src="'.$img.' "alt="图片"/><br>';
	echo "<font color=black>大唐年间，妖魔四起，无数百姓处于水深火热之中！</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=2;
	$__rememberNext(2);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>天兵下凡</font></a><br>";
} elseif($npcc ==2){
	$img='pic/login/img2.png';
	echo '<img src="'.$img.' "alt="图片"/><br>';
	echo "<font color=black>十万天兵天将与众妖魔战斗的难解难分！</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=99;
	$__rememberNext(99);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>五道杠,前来相助</font></a><br>";
} elseif($npcc ==99){
	$img='pic/login/img3.png';
	echo '<img src="'.$img.' "alt="图片"/><br>';
	echo "<font color=black>不断有英雄侠女从亿万百姓中脱颖而出，踏上降妖除魔的征程！</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=100;
	$__rememberNext(100);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>开始征程</font></a><br>";
} elseif($npcc ==100){
	echo "<font color=black>你正睡得昏昏沉沉中……</font><br>";
	echo "<font color=black>看到西牛贺州起了一阵怪风</font><br>";
	echo "<font color=black>你正想去查看……</font><br>";
	echo "<font color=black>突然，那阵怪风正在向你逼近，越来越近～越来越近...</font><br>";
	echo "<font color=black>你正想大声呼救……</font><br>";
	echo "<font color=black>哇哇！妖怪啊~</font><br>";
	echo "<font color=black>妖怪，既然落在你的手里，要杀要剐不用多说！</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=101;
	$__rememberNext(101);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>村民</font></a><br>";
} elseif($npcc ==101){
	(new iniFile('ache/'.$wjid.'/user.ini'))->updItem('开局',array('梦醒'=>'1'));
	echo "<font color=black>村民：什么妖怪啊~ 小子，又在做你的大侠梦了吧？村长在找你呢，快去村长家找村长吧。(往左一步就是村长家了)</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=102;
	$__rememberNext(102);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=102;
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回场景</font></a><br>";
} elseif($npcc ==102){
	echo "<font color=black>你正睡得昏昏沉沉中……</font><br>";
	echo "<font color=black>看到西牛贺州起了一阵怪风</font><br>";
	echo "<font color=black>你正想去查看……</font><br>";
	echo "<font color=black>突然，那阵怪风正在向你逼近，越来越近～越来越近...</font><br>";
	echo "<font color=black>你正想大声呼救……</font><br>";
	echo "<font color=black>哇哇！妖怪啊~</font><br>";
	echo "<font color=black>妖怪，既然落在你的手里，要杀要剐不用多说！</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=101;
	$__rememberNext(101);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue><font color=red>!</font>村民</font></a><br>";
	echo "<font color=black>心想：刚才那是梦？可怎么会这么真实呢！</font><br>";
	echo "<font color=black>先不管这些了，还是先去村长家找村长吧。</font><br>";
	echo "<font color=black>请选择出口</font><br>";
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=295; $npc[]=103;
	$__rememberNext(103);
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>左:村长家</font></a><br>";
} elseif($npcc ==103){
	$uf = new iniFile('ache/'.$wjid.'/user.ini');
	$uf->updItem('开局',array('完成'=>'1','下一步'=>'0'));
	$uf->updItem('地图坐标',array('x'=>'0','y'=>'1')); // 村长家（渔村广场为 0,0）
	if ($uf->getItem('开局','礼包') != '1') {
		class_exists('PlayerDb');
		class_exists('QuestDb');
		// 参考服初始包：饭团x10、清酒x10、短剑x1、鱼巾x1、新手礼包（1级）x1、【小蟠桃】x3。回城卷改由村长第一段对话发放。
		$__bag = \Hxxy\Player\BagService::kai();
		foreach (array(9406 => 10, 9407 => 10, 34 => 1, 13 => 1, 9430 => 1, 9408 => 3) as $iid => $n) {
			$__bag->legacyGive($wjid, $iid, $n, 'starter', 'open');
		}
		// 开局已接「村长的担心」，不发奖励；与村长对话后再给回城卷并进入螃蟹泛滥。
		if (!QuestDb::state($wjid, 1001)) {
			QuestDb::accept($wjid, 1001, QuestDb::level($wjid));
		}
		$uf->updItem('开局',array('礼包'=>'1'));
	}

    // 新手剧情只在节点103（已完成村民对话并选择“左：村长家”）后弹出每日公告。
    // 进入游戏走 766 编号，由 xy.php 写超链接表后再点，不再 exit、也不复用旧 cmd。
    $newbieNoticeDate = $uf->getItem('开局','公告确认');
    $noticeToday = date('Y-m-d');
    if ($newbieNoticeDate != $noticeToday) {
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
        include('./Page/xy761.php');
        include('./State/jsini.php');
        return;
    }

	// 当天已确认公告时，正常生成进入村长家的超链接。
	$cmid=$cmid+1; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
	echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>进入游戏</font></a><br>";
} elseif ((int)$npcc === 97) {
    $__story->updItem('地图坐标', array('x' => 1, 'y' => 0));
    $__story->updItem('上次坐标', array('x' => 1, 'y' => 0));
    $__story->updItem('门派选择', array('跳过' => 1, '显示中' => 0));
    $GLOBALS['__menpaiSceneHeld'] = true;
    include __DIR__ . '/../xy002.php';
    $GLOBALS['__menpaiSceneHeld'] = false;
    $__streetShown = true;
} elseif ($npcc == 3 || $npcc == 4 || $npcc == 5 || $npcc == 6 || $npcc == 8) {
    // 10级拜师：3=月宫，4=龙宫(门派2)，5=普陀山，6=将军府(门派1)，8=方寸山(门派4)。

    $__mpMap = array(3 => 3, 4 => 2, 5 => 5, 6 => 1, 8 => 4);
    $__mpNew = (int)$__mpMap[(int)$npcc];
    $__currentMp = (int)$iniFile->getItem('玩家信息', '门派');

    if ((int)$__mpNew === 3 && (int)$sex !== 2) {
        echo '<font color=black>月宫自来只收女徒，谢绝男子入内。</font><br/>';
    } elseif (\Hxxy\Module\Menpai\Gate::hasMenpai($__currentMp)) {
        // 防止重复点击旧拜师链接而重复领取奖励。
        echo '你已经加入' . \Hxxy\Module\Menpai\Gate::ming($__currentMp) . '，无需重复拜师。<br/>';
    } else {
        $__pid = (int)$wjid;
        $__db = ItemDb::conn();
        $__st = $__db->prepare('UPDATE all_zt SET mpp=? WHERE wjid=?');
        if (!$__st) {
            error_log('Menpai join prepare failed: ' . $__db->error);
            echo '<font color=red>拜师失败：门派数据更新失败，请联系管理员。</font><br/>';
        } else {
            $__st->bind_param('ii', $__mpNew, $__pid);
            if (!$__st->execute()) {
                error_log('Menpai join execute failed: ' . $__st->error);
                echo '<font color=red>拜师失败：门派数据保存失败，请联系管理员。</font><br/>';
            } else {
                // 同步旧 all_zt 字段和角色 zt.ini / PlayerStore 数据。
                $iniFile->updItem('玩家信息', array('门派' => (string)$__mpNew));
                $__story->updItem('门派选择', array('跳过' => 0, '显示中' => 0));
                // 发放经验、银两、门派物品和初始技能。
                include __DIR__ . '/xy295_kit.php';
            }
        }
        if (isset($__st) && $__st) { $__st->close(); }
    }

    $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>继续</font></a><br>";
} else {
    // 避免未知 NPC 参数时显示纯空白。
    echo '<font color=red>拜师页面参数异常，请返回游戏后重新选择。</font><br/>';
}
if (empty($__streetShown)) {
echo "<br>";
include("fhgame.php");
}
} else { }	
include("./State/jsini.php");
?>