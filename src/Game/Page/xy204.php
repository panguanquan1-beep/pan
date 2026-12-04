<?php
include_once(__DIR__ . "/xy750_gongneng.php");

$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
    gn_page_xianshi();
    include("fhgame.php");
} else{
}
include("./State/jsini.php");
?>
