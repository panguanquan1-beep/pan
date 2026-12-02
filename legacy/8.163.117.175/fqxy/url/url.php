<?php
$urlid=1;//1为本地2为服务器

if ($urlid==1) {//本地游戏地址
    $xxjyurl = $_SERVER['HTTP_HOST'];//返回官网地址(自带端口)
    $url = $_SERVER['HTTP_HOST'];//游戏地址(自带端口)
} elseif($urlid==2){
    $xxjyurl="101.200.44.226";//返回官网地址
    //$url="101.200.44.226";//1-2游戏地址
    $url="39.98.55.119";//3游戏地址
}else{
    $xxjyurl = $_SERVER['HTTP_HOST'];//返回官网地址
    $url = $_SERVER['HTTP_HOST'];//游戏地址
}
?>