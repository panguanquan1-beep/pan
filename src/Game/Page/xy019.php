<?php



//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
$cljpost=$yymid;
//获取返回战斗页面

if($yymid==130){



include("./Dialogue/bossxx.php");
echo "<font color=red>$nname</font>"."<br>";
echo "<font color=black>生命:"."$nmaxhp</font>"."<br>";




} else{	
include("Dialogue/npcxx.php");
if($nccp!=2){

//攻击
$maxgj=$ngj;
$ngj = ceil(($ngj)/ 1.3);
//魔攻
$maxmg=$nmg;
$nmg = ceil(($nmg)/ 1.3);
//防御
$maxfy=$nfy;
$nfy = ceil(($nfy)/ 1.3);
//魔防
$maxmf=$nmf;
$nmf = ceil(($nmf)/ 1.3);
// 按参考服「查看」页格式（docs/战斗页参考/09_查看怪物.html）；元素参考服显示为 ???
include("./State/npc_ini.php");
$__vHp = $iniFile->getItem('怪物1号属性','hp');
if ($__vHp === null || $__vHp === '' || $__vHp === false) $__vHp = $nmaxhp;
echo $nname . "<br/>";
echo "等级:" . $ndj . "级<br/>";
// 084：怪物若有截图口径的区间下限（atk_min/matk_min/def_min），直接按库里的区间显示
if (!empty($natkmin) && (int)$natkmin > 0 && (int)$natkmin <= (int)$maxgj) $ngj = (int)$natkmin;
if (!empty($nmatkmin) && (int)$nmatkmin > 0 && (int)$nmatkmin <= (int)$maxmg) $nmg = (int)$nmatkmin;
if (!empty($ndefmin) && (int)$ndefmin > 0 && (int)$ndefmin <= (int)$maxfy) $nfy = (int)$ndefmin;
$__vHeal = (!empty($nselfheal) && (float)$nselfheal > 0) ? $nselfheal : 0;
echo "体力:" . $__vHp . "/" . $nmaxhp . "<br/>";
echo "攻击:" . $ngj . "-" . $maxgj . "<br/>";
echo "防御:" . $nfy . "-" . $maxfy . "<br/>";
echo "魔攻:" . $nmg . "-" . $maxmg . "<br/>";
$__vIndAtk = isset($nindatk) ? (int)$nindatk : 0;
$__vIndDef = isset($ninddef) ? (int)$ninddef : 0;
echo "独立攻击:" . $__vIndAtk . "<br/>独立防御:" . $__vIndDef . "<br/>自愈量：" . $__vHeal . "<br/>";
echo "攻击元素:冰+???&nbsp;&nbsp;火+???&nbsp;&nbsp;&nbsp;雷+???&nbsp;&nbsp;<br/>";
echo "防御元素:冰+???&nbsp;&nbsp;火+???&nbsp;&nbsp;&nbsp;雷+???&nbsp;<br/>";
$__vNew = 1;
//echo "<font color=black>魔防:"."$nmf"."-"."$maxmf</font>"."<br>";


} else{	

echo "<font color=black>对不起这个npc未添加请联系gm解决编号：".$npcc."</font>"."<br>";



}


}
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$cljpost;
$npc[]=0;
if (!empty($__vNew)) {
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回战斗</a><br/>==========<br/>";
} else {
echo "<br>";
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
include("fhgame.php");
}





?>