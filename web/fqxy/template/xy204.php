<?php
include_once(__DIR__ . "/xy750_gongneng.php");

$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){
    gn_page_xianshi();
    include("fhgame.php");
} else{
}
include("./ini/jsini.php");
?>
