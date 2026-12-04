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






include("./ini/zt_ini.php");
$fb1=($iniFile->getItem('玩家信息','法宝经验'));
$fb2=($iniFile->getItem('玩家信息','修炼经验'));
require_once __DIR__ . '/../../lib/CurrencyDb.php';
$fb3=\Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag');
if($fb1>=$fbb1&&$fb2>=$fbb2&&$fb3>=$fbb3){

include("./sql/mysql.php");//调用数据库连接 
include("./ini/zt_ini.php");
$fbbb1=$fb1-$fbb1;
$fbbb2=$fb2-$fbb2;
$fbbb3 = \Hxxy\Player\BagService::kai()->legacyAdjust((int)$wjid, '-' . (string)$fbb3, 'bag');
if ($fbbb3 === false) {
    echo "<font color=red>银两扣除失败，请刷新后重试。</font><br>";
} else {
$iniFile->updItem('玩家信息', ['法宝经验' => $fbbb1]);
$iniFile->updItem('玩家信息', ['修炼经验' => $fbbb2]);

$npcc=$zbidx;
include("./wp/zbxx.php");//装备信息
echo "<font color=black>恭喜你！升级".$wp1."成功</font>"."<br>";

//数字转汉字
$yl=$fbb1;
include("./pz/ylts.php");
$manzu1=$manzu1."<font color=black>失去：".$ylxx."法宝经验</font>"."<br>";
//数字转汉字
$yl=$fbb2;
include("./pz/ylts.php");
$manzu1=$manzu1."<font color=black>失去：".$ylxx."修炼经验</font>"."<br>";
//数字转汉字
$yl=$fbb3;
include("./pz/ylts.php");
$manzu1=$manzu1."<font color=black>失去：".$ylxx."银两</font>"."<br>";
//	输出满足提示语言
echo $manzu1;
$npcc=$zbidx;
include("./pz/ini_pzz016.php");//升级
}

} else{	

//数字转汉字
$yl=$fbb1;
include("./pz/ylts.php");
$wpts=$wpts.$ylxx."法宝经验";	
//数字转汉字
$yl=$fbb2;
include("./pz/ylts.php");
$wpts=$wpts.$ylxx."修炼经验";	
//数字转汉字
$yl=$fbb3;
include("./pz/ylts.php");
$wpts=$wpts.$ylxx."银两";	

echo "<font color=black>对不起！升级".$ms1."需要".$wpts."</font>"."<br>";
} 










?>
