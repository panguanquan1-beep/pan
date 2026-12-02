<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){
//人物
$jnidd=$npcc;	
include("./ini/npc_ini.php");
$npcc=($iniFile->getItem('怪物编号','1号'));
include("npc/npcxx.php");//攻击模板



include("./wp/jnxx.php");
$dgts="<font color=black>你对".$nname."使用了一招".$jnmz."</font>"."<br>";
include("./wj/sh01.php");//调用怪物和自己基础数据
include_once("./wj/group_battle.php");
include("./ini/npc_ini.php");
$__gbSlots = gb_slots($iniFile);
$__gbTarget = gb_first_living($__gbSlots);
if ($__gbTarget < 1) $__gbTarget = 1;
$GLOBALS['__gbTarget'] = $__gbTarget;
if ($__gbTarget != 1 && isset($__gbSlots[$__gbTarget]['attr'])) {
    $guaiwu = $__gbSlots[$__gbTarget]['attr'];
}
include("./wj/sh02.php");//运算伤害数据
include("./wj/sect_skill_multi.php");//新师门群攻：同步攻击其余目标（熟练度只加一次）
//人物



//宠物
include("./ini/npc_ini.php");
$cwcz2=($iniFile->getItem('怪物编号','初始'));//宠物出战状态
//获取宠物属性
if($cwcz2==2){
$cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id
include("./wj/cwsh01.php");//调用怪物和宠物基础数据
include("./wj/cwsh02.php");//运算伤害数据
} else{
} 


//宠物





if($mppppd!=1){

} else{	
echo "<font color=black>对不起！你的MP不足以使用".$jnmz."</font>"."<br>";
} 



include("./ini/npc_ini.php");
include_once("./wj/group_battle.php");
include_once("./wj/battle_return.php");
$__gbSlotsNow = gb_slots($iniFile);
$__gbAllDead = gb_all_dead($__gbSlotsNow);
br_recover_and_retarget();
include("./ini/npc_ini.php");
$__gbSlotsNow = gb_slots($iniFile);
$__gbAllDead = gb_all_dead($__gbSlotsNow);

include("./wj/battle_regen.php"); // 保命丹类：每回合自动回血（存活且未全歼时）
if($wjssh!=""&&$wjssh<=0){//自己死亡
include("template/xy349.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./pz/pz01.php");
} elseif ($__gbAllDead){//全部对手倒下才算赢（群战可能打死一只还有下一只）
include("template/xy350.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./pz/pz01.php");
} elseif ($dxssh!=""&&$wjssh!=""&&$wjssh>0&&$dxssh>0) {//正在战斗未分出胜负
include("./wj/battle_continue.php");
} else{	


if($mppppd==1){
include("./wj/battle_continue.php");
} else{	
echo "<font color=black>对不起！战斗信息有误！联系GM解决</font>"."<br>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
echo "<br>";
//cmd及超链接值
include("fhgame.php");
}
} 






} else{	

} 
//解锁当前使用的ini
include("./ini/jsini.php");
//解锁当前使用的ini




?>