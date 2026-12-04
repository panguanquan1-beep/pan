<?php
//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

if (!class_exists('PetEquipSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PetEquipSystem');
}

$cwidd=$npcc;
$arr1 = explode("_",$cwidd);
$cwzbfl=(int)$arr1[0];
$cwidx1=isset($arr1[1]) ? $arr1[1] : '';
$cwidx2=isset($arr1[2]) ? $arr1[2] : '';
$cwidx=$cwidx1."_".$cwidx2;

if($cwidd!="" && $cwzbfl>=3 && $cwzbfl<=12){
    $ymid=($iniFile->getItem('背包页面','页面id'));
    include("./ini/yl_ini.php");
    $iniFile->updItem('背包页面', ['页面id' => '372']);

    $rows = PetEquipSystem::listWearable($wjid, $cwzbfl, $cwidx);
    if(count($rows)>=1){
        echo "<font color=black>可以给宠物穿戴的装备如下：</font><br>";
        $ik=0;
        foreach($rows as $r){
            $ik++;
            echo "<font color=black>".$ik.".</font>";
            $nm = $r['name'];
            if((int)$r['enhance_lv']>0) $nm .= "+".(int)$r['enhance_lv'];
            echo "<font color=black>".$nm."</font>";
            $strt=(int)$r['item_id']."_".(int)$r['id']."_".$cwidd;
            $cmid=$cmid+1;
            $cdid[]=$cmid;
            $clj[]=373;
            $npc[]=$strt;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>穿戴</font></a>"."<br>";
        }
    } else {
        echo "<font color=black>你的背包里没有可放进这个部位的装备</font>";
    }
    echo "<br>";
} else {
    echo "<font color=black>宠物装备参数有误</font><br>";
}

//返回上级
$cmid=$cmid+1;$cdid[]=$cmid;$clj[]=366;$npc[]=$cwidx;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回上级</font></a>"."<br>";
//返回宠物
$cmid=$cmid+1;$cdid[]=$cmid;$clj[]=362;$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回宠物</font></a>"."<br>";
echo "<br>";
//返回游戏
$cmid=$cmid+1;$cdid[]=$cmid;$clj[]=2;$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
include("fhgame.php");

} else {
    echo "<font color=red>穿戴宠物装备有误！！请联系GM解决此问题</font>"."<br>";
    echo "<br>";
    $cmid=$cmid+1;$cdid[]=$cmid;$clj[]=2;$npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";
}
//解锁当前使用的ini
include("./ini/jsini.php");
?>
