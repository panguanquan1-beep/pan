<?php



$jnfor=($jnfor ?? 0)+1;
if($jnfor==1){
//获取返回战斗页面
include("./State/npc_ini.php");
$yymid=($iniFile->getItem('怪物2号属性','初始'));
//获取返回战斗页面


}else{
}

// PK 中场与打怪页共用本文件：技能仍走 522/389（jnid_对手id），其它快捷同样是可点蓝链
$__isPkBar = false;
$__pkBarCmd = 0;
if (isset($__bvPkCmd) && (int)$__bvPkCmd > 0) {
    $__isPkBar = true;
    $__pkBarCmd = (int)$__bvPkCmd;
} elseif ($yymid==389 || $yymid==522) {
    $__isPkBar = true;
    $__pkBarCmd = ($yymid==522) ? 522 : 389;
}

if($yymid==130){
$cljpost=348;

} elseif($__isPkBar){

$cljpost=$__pkBarCmd;

} elseif($yymid==389){

$cljpost=390;

}else{
$cljpost=348;
}

// 旧快捷位（含默认技能）可能把捕捉记成了普通攻击技能。药品分类不受影响。
if ((int)$jnid === 3 && in_array((int)$jnfl, array(1, 3), true)) {
    $jnfl = 3;
    $jnnamex = '捕捉';
}
$__scName = ($jn >= 8 ? '快捷(宠物)' : '快捷');
$__scPicker = $jn >= 8 ? 804 : 15;
$__showName = str_replace(array('【','】','〖','〗'), '', isset($jnnamex) ? $jnnamex : '');
if ($__showName === '' && isset($jnname)) $__showName = $jnname;


if($jnid>0){

$jnnamepd=mb_substr($jnnamex,0,1,"UTF8");
if($jnnamepd=="【"||$jnnamepd=="〖"){

$jnname=mb_substr($jnnamex,2,4,"UTF8");
}else{

$jnname=mb_substr($jnnamex,0,2,"UTF8");
}
if ($__showName === '') $__showName = $jnname;



if($jnfl==1){//战斗技能

	//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$cljpost;
$__skillNpc=$jnid;
if ($__isPkBar && isset($ckid) && $ckid!=='' && $ckid!==null) {
    $__skillNpc=$jnid."_".$ckid;
}
$npc[]=$__skillNpc;
$__hlt = (!$__isPkBar && (int)$cljpost === 348 && isset($GLOBALS['__huiHeLing'])) ? (string)$GLOBALS['__huiHeLing'] : '';
$__hltQ = ($__hlt !== '') ? '&&hlt='.$__hlt : '';
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1".$__hltQ."' accesskey='$jn'><font color=blue>".$__showName."</font></a>";


} elseif($jnfl ==2){//药品技能

include("./State/dy_ini.php");
$dysl=($iniFile->getItem('丹药数量',$jnid));
if($dysl>=1){
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=248;
$npc[]=$jnid;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__showName."</font></a>";
}else{
$szid=$jn;
$szmz="快捷".$szid;
include("./State/zd_ini.php");
$iniFile->updItem('快捷技能id', [$szmz => '0']);
$iniFile->updItem('快捷分类', [$szmz => '0']);
$iniFile->updItem('快捷名字', [$szmz => '0']);
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__scPicker;
$npc[]=$jn;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__scName."</font></a>";


}

} elseif($jnfl ==3){//捕捉技能
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$__hltBu = '';
if ($__isPkBar) {
    $clj[]=807;
    $npc[]=$ckid;
} else {
    $clj[]=249;
    $npc[]=$npcc;
    if (isset($GLOBALS['__huiHeLing']) && (string)$GLOBALS['__huiHeLing'] !== '') {
        $__hltBu = '&&hlt=' . $GLOBALS['__huiHeLing'];
    }
}
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1".$__hltBu."' accesskey='$jn'><font color=blue>".$__showName."</font></a>";
} elseif($jnfl ==4){//查看技能
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
if ($__isPkBar) {
    $clj[]=808;
    $npc[]=$ckid;
} else {
    $clj[]=19;
    $npc[]=$npcc;
}
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__showName."</font></a>";

} elseif((int)$jnfl === 6 || (int)$jnfl === 7){//装备、其它
$__bagRow = class_exists('ItemDb', false) ? ItemDb::row($wjid, $jnid) : null;
if (is_array($__bagRow) && (int)$__bagRow['qty'] > 0 && (isset($__bagRow['location']) ? $__bagRow['location'] : '') === 'bag') {
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=703;
$npc[]=$jnid;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__showName."</font></a>";
}else{
$szmz="快捷".$jn;
include("./State/zd_ini.php");
$iniFile->updItem('快捷技能id', [$szmz => '0']);
$iniFile->updItem('快捷分类', [$szmz => '0']);
$iniFile->updItem('快捷名字', [$szmz => '0']);
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__scPicker;
$npc[]=$jn;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__scName."</font></a>";
}

} elseif($jnfl ==5){//宠物快捷物品
include("./State/dy_ini.php");
$dysl=($iniFile->getItem('丹药数量',$jnid));
if($dysl>=1){
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=806;
$npc[]=$jnid;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__showName."</font></a>";
}else{
$szmz="快捷".$jn;
include("./State/zd_ini.php");
$iniFile->updItem('快捷技能id', [$szmz => '0']);
$iniFile->updItem('快捷分类', [$szmz => '0']);
$iniFile->updItem('快捷名字', [$szmz => '0']);
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=804;
$npc[]=$jn;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>快捷(宠物)</font></a>";
}

}else{

// 未知分类也给出可点的快捷位，避免灰字
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__scPicker;
$npc[]=$jn;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__scName."</font></a>";

}




}else{


//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=$__scPicker;
$npc[]=$jn;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' accesskey='$jn'><font color=blue>".$__scName."</font></a>";

}



// 分隔符按参考服：1|2|3 换行，4|5|6 换行，7 后面由战斗页接「|查看|逃跑」，8|9 换行
if($jn==3||$jn==6||$jn==9){
echo "<br/>";
}elseif($jn==7){
if (empty($__bvRow7Tail) && empty($__pkRow7Tail)) echo "<br/>"; // 战斗页在后面接「&nbsp;|&nbsp;查看&nbsp;|&nbsp;逃跑」
}elseif($jn==8){
echo "|";
}else{
echo "&nbsp;|&nbsp;";
}
