<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}






if($sll!=0){
if($sl>=1&&$sl<=1000){
$wp3pd=$wpjd*$sl;

// 金豆统一使用新物品系统 item_def.id=9322
require_once __DIR__ . '/../../lib/ItemDb.php';
$yl=(int)ItemDb::qty($wjid, 9322);
if($wp3pd<=$yl){
include("./ini/bbrl_ini.php");
$bbrla=($iniFile->getItem('背包已用容量','容量'));

$ddfz=$sl*$wpzl;
$br1=$bbrla+$ddfz;
include("./ini/zt_ini.php");
$br2=($iniFile->getItem('玩家信息','背包容量'));
//判断负重
if($br1<=$br2){

$yll=$yl-$wp3pd;
// 扣除背包中的〖金豆〗(9322)，扣除失败按金豆不足处理
if (ItemDb::consume($wjid, 9322, $wp3pd, 'shop_buy', 'sc_' . $wpid) === false) {
echo "<font color=red>对不起！购买".$wpmz."x".$sl."〖金豆〗不足</font>"."<br>";
$dqwp=0;
return;
}
echo "<font color=black>失去：〖金豆〗x".$wp3pd."</font>"."<br>";

$wpkc=$sl;
$npcc1=$npcc;

$npcc=$wpid;
include("./wp/wpxx.php");
$wwpfl=$wpfl;
//得到物品代码
include("./pz/ini_pz01.php");
include("./pz/ini_pzz022.php");
$wpsl=($iniFile->getItem($wpzzz,$wpid));



$kcrl="";
//背包容量变更加
$kcrl=$sl*$wpzl+$kcrl-$wp3pd;
include("./pz/ini_pzz09.php");

$npcc=$npcc1;



$dqwp=1;
include("template/xy053.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./pz/pz01.php");
} else{
$dqwp=0;
echo "<font color=red>对不起！购买负重不足</font>"."<br>";
}
} else {
$dqwp=0;
echo "<font color=red>对不起！购买".$wpmz."x".$sl."〖金豆〗不足</font>"."<br>";
echo "<br>";
}
} else {
$dqwp=0;
echo "<font color=red>每次购买只能在1-1000之间</font>"."<br>";
echo "<br>";
}
} else {
$dqwp=0;
echo "<font color=red>输入有误请重新输入</font>"."<br>";
echo "<br>";
}


?>




