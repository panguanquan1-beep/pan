<?php


//调用zt.ini是否存在
include("./State/zt_ini.php");





//判断验证使用次数
$inina="zt.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
# 获取一个分类下所有数据$
$wjxx=($iniFile->getCategory('玩家信息'));

include("./Battle/ztt.php");
include("./Battle/dyxx.php");

if ($bnsy!=2){
if($wpzz2!="蓝"){
//动态祝福加成数据
include("Battle/zfzt.php");
} else{
}



//判断验证使用次数
$inina="zt.ini";
//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;	
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($ininame);
// 恢复量要等 dyxx 算完再用。提前用旧的 $xl 会把当前血原样写回，页面却显示加了血。
$xl1=$iniFile->getItem($wpzz1,$wpzz2);
if (!is_numeric($xl1)) {
$xl1=0;
}
$xl2=$xl*$sl+$xl1;

if (!empty($__healHp) && !empty($__healMp)) {
// 新物品同时回血回蓝（effect_x / effect_y）
$__curHp=(int)$iniFile->getItem('玩家信息','红');
$__curMp=(int)$iniFile->getItem('玩家信息','蓝');
$__maxHp=isset($wjxx1['血']) ? (int)$wjxx1['血'] : (isset($wjxx1[血]) ? (int)$wjxx1[血] : 0);
$__maxMp=isset($wjxx1['蓝']) ? (int)$wjxx1['蓝'] : (isset($wjxx1[蓝]) ? (int)$wjxx1[蓝] : 0);
$__didHp=0;
$__didMp=0;
$__upd=array();
if($__curHp<$__maxHp){
$__newHp=$__curHp+$__healHp*$sl;
if($__newHp>$__maxHp){
$__newHp=$__maxHp;
}
$__upd['红']=$__newHp;
$__didHp=1;
}
if($__curMp<$__maxMp){
$__newMp=$__curMp+$__healMp*$sl;
if($__newMp>$__maxMp){
$__newMp=$__maxMp;
}
$__upd['蓝']=$__newMp;
$__didMp=1;
}
if($__didHp==1||$__didMp==1){
$iniFile->updItem('玩家信息', $__upd);
$wpsy=2;//使用成功
if (!empty($__battleDrug)) {
echo "使用" . $wwpmz . "<br/>";
if($__didHp==1) echo "生命+" . ($__healHp*$sl) . "<br/>";
if($__didMp==1) echo "内力+" . ($__healMp*$sl) . "<br/>";
} else{
if($__didHp==1) echo "<font color=black>恭喜你！HP恢复".$__healHp*$sl."</font><br>";
if($__didMp==1) echo "<font color=black>恭喜你！MP恢复".$__healMp*$sl."</font><br>";
}
} else{
$wpsy=1;//使用失败
echo "<font color=black>对不起！你的".$wpzz3."已满不需要恢复了</font><br>";
}
unset($__curHp, $__curMp, $__maxHp, $__maxMp, $__didHp, $__didMp, $__upd, $__newHp, $__newMp, $__healHp, $__healMp);
} elseif ($xl2<$maxhp) {
//缓存修改
$iniFile->updItem($wpzz1, [$wpzz2 => $xl2]);
//缓存修改
$wpsy=2;//使用成功
$__gain=$xl2-$xl1;
if (!empty($__battleDrug)) echo "使用" . $wwpmz . "<br/>" . ($wpzz2 === '蓝' ? '内力' : '生命') . "+" . $__gain . "<br/>"; // 战斗中吃药：参考服格式
else echo "<font color=black>恭喜你！".$wpzz3."恢复".$__gain."</font><br>";
} elseif($xl2>=$maxhp&&$xl1<$maxhp){
$xl2=$maxhp;
//缓存修改
$iniFile->updItem($wpzz1, [$wpzz2 => $xl2]);
//缓存修改
$wpsy=2;//使用成功
$__gain=$xl2-$xl1;
if (!empty($__battleDrug)) echo "使用" . $wwpmz . "<br/>" . ($wpzz2 === '蓝' ? '内力' : '生命') . "+" . $__gain . "<br/>"; // 战斗中吃药：参考服格式
else echo "<font color=black>恭喜你！".$wpzz3."恢复".$__gain."</font><br>";


} else{
$wpsy=1;//使用失败

echo "<font color=black>对不起！你的".$wpzz3."已满不需要恢复了</font><br>";


}


} else{
$wpsy=1;//使用失败

echo "<font color=black>对不起！此物品不能在快捷键使用</font><br>";


}











?>
