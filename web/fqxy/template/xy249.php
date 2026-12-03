<?php

//阻塞代码防止出现脏数据
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    include("./pz/pz06.php");
    include("./ini/npc_ini.php");
    $npcc = ($iniFile->getItem('怪物编号', '1号'));
    $yymid = ($iniFile->getItem('怪物2号属性', '初始'));
    if ($yymid == 130) {
        include("./npc/bossxx.php");
        echo "<font color=red>对不起！！你不能对" . htmlspecialchars((string)$nname, ENT_QUOTES, 'UTF-8') . "使用宠物捕捉！！！</font>" . "<br>";
        if ($zsspd == 1 && is_resource($fp)) {
            include("./ini/jsini.php");
        }
        include("template/xy130.php");
        include("./pz/pz01.php");
    } else {
        include("./npc/npcxx.php");
        if ($cwbz == 2) {
            $__hlt = isset($_GET['hlt']) ? (string)$_GET['hlt'] : '';
            $__jie = \Hxxy\Module\Pet\PetService::kai()->buHuo(
                (int)$wjid,
                $__hlt,
                (int)($cwid ?? 0),
                (int)($bzgl ?? 0),
                (string)($nname ?? ''),
                (int)($ndj ?? 1),
                (int)($tpgl ?? 0)
            );
            echo $__jie->hua;
            if ($__jie->ok) {
                include("./ini/user_ini.php");
                $bosid = $npcc;
                $dtx = ($iniFile->getItem('地图坐标', 'x'));
                $dty = ($iniFile->getItem('地图坐标', 'y'));
                include("./ini/qycw_ini.php");
                $enddate = date('Y-m-d H:i:s');
                $iniFile->updItem('boss', [$npcc => $enddate]);
            }
        } else {
            echo "<font color=red>对不起！！你不能对" . htmlspecialchars((string)$nname, ENT_QUOTES, 'UTF-8') . "使用宠物捕捉！！！</font>" . "<br>";
        }
        if ($zsspd == 1 && is_resource($fp)) {
            include("./ini/jsini.php");
        }
        include("./wj/battle_continue.php");
    }
}
if ($zsspd == 1 && is_resource($fp)) {
    include("./ini/jsini.php");
}
