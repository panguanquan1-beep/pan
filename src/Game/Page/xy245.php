<?php

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
    class_exists('HunshiShop');
    HunshiShop::render($wjid, isset($npcc) ? $npcc : '', $a1, $cmid, $cdid, $clj, $npc);
    echo "<br>";
} else{
}
include("./State/jsini.php");
