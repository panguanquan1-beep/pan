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
$wp3pd=$gmjg*$sl;

include("./State/yl_ini.php");
$yl=\Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag');
if($wp3pd<=$yl){
include("./State/bbrl_ini.php");
$bbrla=($iniFile->getItem('背包已用容量','容量'));

$ddfz=$sl*$wpzl;
$br1=$bbrla+$ddfz;
include("./State/zt_ini.php");
$br2=($iniFile->getItem('玩家信息','背包容量'));
//判断负重
if($br1<=$br2){

include("./State/yl_ini.php");
$yll=$yl-$wp3pd;
include("./Sql/mysql.php");//调用数据库连接 
$q2="all_yl"; //数据库位置 
$result = \Hxxy\Player\BagService::kai()->legacySetBalance((int)$wjid, (string)$yll, 'bag') !== false;
include("./State/yl_ini.php");
//缓存修改


//数字转汉字
$yl=$wp3pd;
include("./Table/ylts.php");
echo "<font color=black>失去：".$ylxx."银两</font>"."<br>";

$wpkc=$sl;
$npcc1=$npcc;

$npcc=$wpid;
include("./Item/wpxx.php");
$wwpfl=$wpfl;
//得到物品代码
include("./Table/ini_pz01.php");
include("./Table/ini_pzz022.php");

$kcrl="";
//背包容量变更加
$kcrl=$sl*$wpzl+$kcrl;
include("./Table/ini_pzz09.php");

$npcc=$npcc1;



$dqwp=1;
include("Page/xy246.php");
//不走xy.php直接调用xy文件需要加pz01配置
include("./Table/pz01.php");
} else{
$dqwp=0;
echo "<font color=red>对不起！购买".$wpmz."x".$sl."负重不足</font>"."<br>";
}
} else {
$dqwp=0;
echo "<font color=red>对不起！购买".$wpmz."x".$sl."所携带的银两不足</font>"."<br>";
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




