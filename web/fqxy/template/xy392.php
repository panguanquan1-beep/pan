<?php

//阻塞代码防止出现脏数据//自己的id锁
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
$wjid1=$wjid;
$ckid=$npcck;
$wjid=$ckid;
$ininalock2=$wjid."_lock".".txt";//对方的id锁
include("./ini/ozsini.php");
if($zsspd==1&&$zsspd2==1){
	

	$wjid=$wjid1;
	include("./ini/pk_ini.php");
	$username=($iniFile->getItem('玩家死亡','初始'));
	$wjid=$ckid;
	include("./ini/zt_ini.php");
$username=($iniFile->getItem('玩家信息','玩家名字'));
	
	$wjid=$wjid1;
		include("./ini/zt_ini.php");
        include("./wj/ztt.php");
        $__selfName = $iniFile->getItem('玩家信息','玩家名字');
        if (isset($wjxx1['血'])) {
            $iniFile->updItem('玩家信息', array('红' => $wjxx1['血']));
        } elseif (isset($wjxx1[血])) {
            $iniFile->updItem('玩家信息', array('红' => $wjxx1[血]));
        }

include_once("./wj/pk_official.php");
// 银两：本包未找到死亡税 / 转移公式，官方「银两-N」暂不显示
if (empty($GLOBALS['__pkActionLine'])) {
    $GLOBALS['__pkActionLine'] = pk_official_action_line($username, isset($__selfName) ? $__selfName : '', '普攻', 1);
}
echo $GLOBALS['__pkActionLine'] . "<br/>";
echo "你被" . $username . "打死了<br/>";



	
	
	
	
	
	
	
	
	
	
	
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a>"."<br>";
echo "<br>";


//cmd及超链接值
include("fhgame.php");
	
	
	
	
	
	
	
	
	
	
	
	$wjid1=$wjid;

} else{	
}

//解锁当前使用的ini
include("./ini/ojsini.php");
//解锁当前使用的ini





?>