<?php


$urlid=1;//1为本地2为服务器

if ($urlid==1) {//本地游戏地址
$xxjyurl = $_SERVER['HTTP_HOST'];
} elseif($urlid==2){  
$xxjyurl="101.200.44.226";//返回官网地址
}else{
$xxjyurl = $_SERVER['HTTP_HOST'];
}


?>




