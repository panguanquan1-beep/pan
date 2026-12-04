<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
	
echo "<font color=red>我的VIP：</font>";

//调用zt.ini是否存在
include("./State/zt_ini.php");
$wjvip=($iniFile->getItem('玩家信息','vip等级'));
if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
} $img=VipIcon::src($wjvip);
echo '<img src="'.$img.'" style="width:18px;height:18px;" alt="图片"/>';
echo "<br><br>";	

include("./State/zt_ini.php");
$vipjy=($iniFile->getItem('玩家信息','vip经验'));

// ========== 修改点1：重新校准 0-22 级的经验区间和下一级所需经验 ==========
if($vipjy>=0&&$vipjy<=9){ $vip=0; $vipjy2=10;
} elseif($vipjy>=10&&$vipjy<=49){ $vip=1; $vipjy2=50;
} elseif($vipjy>=50&&$vipjy<=99){ $vip=2; $vipjy2=100;
} elseif($vipjy>=100&&$vipjy<=199){ $vip=3; $vipjy2=200;
} elseif($vipjy>=200&&$vipjy<=399){ $vip=4; $vipjy2=400;
} elseif($vipjy>=400&&$vipjy<=499){ $vip=5; $vipjy2=500;
} elseif($vipjy>=500&&$vipjy<=599){ $vip=6; $vipjy2=600;
} elseif($vipjy>=600&&$vipjy<=999){ $vip=7; $vipjy2=1000;
} elseif($vipjy>=1000&&$vipjy<=1499){ $vip=8; $vipjy2=1500;
} elseif($vipjy>=1500&&$vipjy<=1999){ $vip=9; $vipjy2=2000;
} elseif($vipjy>=2000&&$vipjy<=2999){ $vip=10; $vipjy2=3000;
} elseif($vipjy>=3000&&$vipjy<=4999){ $vip=11; $vipjy2=5000;
} elseif($vipjy>=5000&&$vipjy<=6999){ $vip=12; $vipjy2=7000;
} elseif($vipjy>=7000&&$vipjy<=8999){ $vip=13; $vipjy2=9000;
} elseif($vipjy>=9000&&$vipjy<=10999){ $vip=14; $vipjy2=11000;
} elseif($vipjy>=11000&&$vipjy<=12999){ $vip=15; $vipjy2=13000;
} elseif($vipjy>=13000&&$vipjy<=14999){ $vip=16; $vipjy2=15000;
} elseif($vipjy>=15000&&$vipjy<=16999){ $vip=17; $vipjy2=17000;
} elseif($vipjy>=17000&&$vipjy<=18999){ $vip=18; $vipjy2=19000;
} elseif($vipjy>=19000&&$vipjy<=24999){ $vip=19; $vipjy2=25000;
} elseif($vipjy>=25000&&$vipjy<=29999){ $vip=20; $vipjy2=30000; // 之前这里错写成25000
} elseif($vipjy>=30000&&$vipjy<=34999){ $vip=21; $vipjy2=35000; // 之前这里错写成29000
} elseif($vipjy>=35000&&$vipjy<=39999){ $vip=22; $vipjy2=40000; // 之前这里错写成33000
} else{ $vip=22; $vipjy2=9999999; } 

// ========== 修改点2：解除 <=24999 的限制，一直显示升级提示 ==========
if($vipjy < 40000 && $vipjy >= 0){ 
    $vipjy1=$vipjy2-$vipjy;
    echo "<font color=red>差".$vipjy1."点vip积分即可升级为</font>";
    $wjvip=$vip+1;
    if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
} $img=VipIcon::src($wjvip);
    echo '<img src="'.$img.'" style="width:18px;height:18px;" alt="图片"/><br><br>';	
}

// ========== 修改点3：用循环代替几百行冗余代码，直接支持 1-22 级导航 ==========
if($npcc < 1 || $npcc > 22) { $npcc = 1; } // 安全限制，防止越界

$nav_str = "";
for ($i = 1; $i <= 22; $i++) {
    if ($npcc == $i) {
        // 当前所在页，文字变黑无链接
        $nav_str .= "<font color=black>V{$i}特权</font>";
    } else {
        // 其他页，生成蓝色链接
        $cmid=$cmid+1; $cdid[]=$cmid; $clj[]=306; $npc[]=$i;
        $nav_str .= "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>V{$i}特权</font></a>";
    }
    // 每行排3个，排版好看点
    if ($i % 3 == 0) { $nav_str .= "<br>"; } 
    else { $nav_str .= "<font color=black>|</font>"; }
}
echo $nav_str;

// 引入特权内容
include("./Battle/viptq.php");

echo "<br>";	

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

//cmd及超链接值
include("fhgame.php");

} else{	
}
//解锁当前使用的ini
include("./State/jsini.php");
//解锁当前使用的ini
?>