<?php



//阻塞代码防止出现脏数据//自己的id锁
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");



/////////公共锁
$path='acher/lock';//路径
$lockmz='allboss_lock.txt';//文件
include("./State/all_lock.php");
/////////公共锁


if($zsspd==1&&$all_lock2==1){


	

		//////////pk和死亡
include("./Invite/yq5.php");	






include("./State/user_ini.php");
$yymid=($iniFile->getItem('最后页面id','页面id'));



include("./State/npc_ini.php");
include_once("./Battle/battle_return.php");
if($yymid==2||$yymid==3||$yymid==4||$yymid==5||$yymid==6||$yymid==7||$yymid==20||$yymid==313||$yymid==351||$yymid==123){


$bossid=$npcc;
include("./State/boss_ini.php");
$hp=($iniFile->getItem('世界BOSS属性','血'));
$iniFile->updItem('世界BOSS属性', ['初始' => $bossid]);






include("./State/npc_ini.php");
include("./Dialogue/bossxx.php");
$xname=$nname;
$nhp=$hp;
$nmp=$nmaxhp;

//检测boss是否已死
if($hp<=0){
	
include("Page/xy387.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
//解锁当前使用的ini
include("./State/jszsini.php");
//解锁当前使用的ini


//解锁当前使用的ini
include("./State/all_lock1.php");
//解锁当前使用的ini
exit;
	
	
} else{	
}






//第一次战斗将怪物属性写入	
// 世界BOSS走旧 bossxx 文件。未配置元素/四率保持 0，不按等级或 1% 底数代入。
$__npcLevel = isset($ndj) ? (int)$ndj : 1;
if ($__npcLevel < 1) $__npcLevel = 1;
if (!isset($nbg) || $nbg === '' || $nbg === null) $nbg = 0;
if (!isset($nhg) || $nhg === '' || $nhg === null) $nhg = 0;
if (!isset($nlg) || $nlg === '' || $nlg === null) $nlg = 0;
if (!isset($nbf) || $nbf === '' || $nbf === null) $nbf = 0;
if (!isset($nhf) || $nhf === '' || $nhf === null) $nhf = 0;
if (!isset($nlf) || $nlf === '' || $nlf === null) $nlf = 0;
if (!isset($ncrit) || $ncrit === '' || $ncrit === null) $ncrit = 0;
if (!isset($nhit) || $nhit === '' || $nhit === null) $nhit = 0;
if (!isset($ndodge) || $ndodge === '' || $ndodge === null) $ndodge = 0;
if (!isset($nanticrit) || $nanticrit === '' || $nanticrit === null) $nanticrit = 0;
$iniFile->updItem('怪物编号', array('1号' => $npcc));
$iniFile->updItem('怪物1号属性', array(
    'hp' => $nhp, 'maxhp' => $nmaxhp, '等级' => $__npcLevel, 'mp' => $nmp,
    '攻击' => $ngj, 'max攻击' => $ngj, '魔攻'=> $nmg, 'max魔攻' => $nmg, '防御'=> $nfy, 'max防御' => $nfy, '魔防'=> $nmf,
    '冰攻'=> $nbg,'火攻'=> $nhg,'雷攻'=> $nlg,'冰防'=> $nbf,'火防'=> $nhf,'雷防'=> $nlf,
    '独立攻击'=> isset($nindatk) ? $nindatk : 0,'独立防御'=> isset($ninddef) ? $ninddef : 0,
    '暴击'=> isset($ncrit) ? $ncrit : 0,'命中'=> isset($nhit) ? $nhit : 0,'闪避'=> isset($ndodge) ? $ndodge : 0,'抗暴'=> isset($nanticrit) ? $nanticrit : 0,
    '抗晕'=> isset($nantistun) ? $nantistun : 0,
    '金刚'=> isset($njingang) ? $njingang : 0,
    '自愈'=> isset($nselfheal) ? $nselfheal : 0,
    '名称'=> isset($nname) ? $nname : '',
));
$iniFile->updItem('怪物2号属性', ['初始' => '130']);//写入战斗页面







//查询是否有出战宠物
include("./State/cw_ini.php");
$cwcz=($iniFile->getCategory('宠物出战状态'));
$m=count($cwcz,0)-1; 
if($m>=1){
$cwczid1=($iniFile->getCategory('宠物id'));	
foreach(array_keys($cwcz) as $key){
$cwcz1[]=$cwcz[$key];
}
foreach(array_keys($cwczid1) as $key){
$cwcz3[]=$cwczid1[$key];
}
$i=-1;
for($x=0;$x<=$m;$x++){	
$i=$i+1;
if($cwcz1[$i]==2){
$cwidd=$cwcz3[$i];
$cwcz2=2;	
break;
} 
} 
} else{
$cwcz2=1;		
} 
//查询是否有出战宠物
include("./State/npc_ini.php");
$iniFile->updItem('怪物编号', ['初始' => $cwcz2]);//宠物出战状态
$iniFile->updItem('怪物1号属性', ['初始' => $cwidd]);//宠物出战id




} elseif($yymid==130||$yymid==248||$yymid==247||$yymid==14||$yymid==15||$yymid==16||$yymid==17||$yymid==19||$yymid==249||$yymid==348||br_is_resume_page($yymid)){  
include("./State/npc_ini.php");
$npcc=($iniFile->getItem('怪物编号','1号'));


$cwcz2=($iniFile->getItem('怪物编号','初始'));//宠物出战状态
$cwidd=($iniFile->getItem('怪物1号属性','初始'));//宠物出战id


$bossid=$npcc;
include("./State/boss_ini.php");
$hp=($iniFile->getItem('世界BOSS属性','血'));
include("./Dialogue/bossxx.php");
$xname=$nname;
$nhp=$hp;
$nmp=$nmaxhp;



} else{	
}





//获取宠物属性
if($cwcz2==2||$cwcz2==3){
$zbid=$cwidd;
include("./State/cw_ini.php");
$cww01=($iniFile->getItem('宠物名字',$zbid));
$cww02=($iniFile->getItem('宠物hp',$zbid));
$zbid=$cwidd;
include("./Battle/cwztt.php");
$cww03=$cwxx1[血];
} else{
} 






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

$jnfl=$jnfl1;
$jnid=$jnid1;
$jnnamex=$jnmz1;
$jn=1;
include("./Battle/jnxx.php");

$jnfl=$jnfl2;
$jnid=$jnid2;
$jnnamex=$jnmz2;
$jn=2;
include("./Battle/jnxx.php");

$jnfl=$jnfl3;
$jnid=$jnid3;
$jnnamex=$jnmz3;
$jn=3;
include("./Battle/jnxx.php");





//调用zt.ini是否存在
   
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("Battle/ztt.php");
//动态祝福加成数据

include("Battle/zfzt.php");
//玩家对npc和怪物的战斗摸班id提取	


//调用zt.ini是否存在
   
include("./State/zt_ini.php");
$wjxx=($iniFile->getCategory('玩家信息'));
include("Battle/ztt.php");
//动态祝福加成数据

include("Battle/zfzt.php");
//玩家对npc和怪物的战斗摸班id提取	

echo "<font color=black>$nname:</font>"."<br>";


if($cmdd==348&&$mppppd!=1){
	

if($cwcz2==2){
echo "<font color=black>体力:(".$nhp."/".$nmaxhp.")-".$dxsh.",-".$cwdxsh."</font>"."<br>";
} else{	
echo "<font color=black>体力:(".$nhp."/".$nmaxhp.")-".$dxsh."</font>"."<br>";
}


} else{	
echo "<font color=black>体力:(".$nhp."/".$nmaxhp.")</font>"."<br>";
}

if($nmaxmp>=1){

echo "<font color=black>内力:(".$nmp."/".$nmaxmp.")</font>"."<br>";
}




echo "<font color=black>----------</font>"."<br>";
echo "<font color=red>自己:</font>"."<br>";
if($cmdd==348||$cmdd==249&&$mppppd!=1){
echo "<font color=black>体力:(".$wjxx[红]."/".$wjxx1[血].")-".$wjsh."</font>"."<br>";
} else{	
echo "<font color=black>体力:(".$wjxx[红]."/".$wjxx1[血].")</font>"."<br>";
}

echo "<font color=black>内力:(".$wjxx[蓝]."/".$wjxx1[蓝].")</font>"."<br>";



//获取宠物属性
if($cwcz2==2){
$zbid=$cwidd;
include("./State/cw_ini.php");
echo "<font color=red>宠物:</font>"."<br>";	
echo "<font color=red>".$cww01."</font>"."<br>";	
if($cmdd==348||$cmdd==249&&$mppppd!=1){
echo "<font color=black>体力:(".$cww02."/".$cww03.")-".$cwwjsh."</font>"."<br>";
} else{	
echo "<font color=black>体力:(".$cww02."/".$cww03.")</font>"."<br>";
}
} elseif ($cwcz2==3) {
echo "<font color=red>宠物:</font>"."<br>";	
echo "<font color=red>".$cww01."（已阵亡）</font>"."<br>";	

} else{
} 

echo "<font color=black>----------</font>"."<br>";




$jnfl=$jnfl4;
$jnid=$jnid4;
$jnnamex=$jnmz4;
$jn=4;
include("./Battle/jnxx.php");

$jnfl=$jnfl5;
$jnid=$jnid5;
$jnnamex=$jnmz5;
$jn=5;
include("./Battle/jnxx.php");

$jnfl=$jnfl6;
$jnid=$jnid6;
$jnnamex=$jnmz6;
$jn=6;
include("./Battle/jnxx.php");

$jnfl=$jnfl7;
$jnid=$jnid7;
$jnnamex=$jnmz7;
$jn=7;
include("./Battle/jnxx.php");

$jnfl=$jnfl8;
$jnid=$jnid8;
$jnnamex=$jnmz8;
$jn=8;
include("./Battle/jnxx.php");

$jnfl=$jnfl9;
$jnid=$jnid9;
$jnnamex=$jnmz9;
$jn=9;
include("./Battle/jnxx.php");

echo "<font color=black>===================</font>"."<br>";


//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=14;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>快捷键设置</font></a>"."<br>";
echo "<br>";







//cmd及超链接值
include("fhgame.php");




} else{	
}
//解锁当前使用的ini
include("./State/jszsini.php");
//解锁当前使用的ini


//解锁当前使用的ini
include("./State/all_lock1.php");
//解锁当前使用的ini












?>





