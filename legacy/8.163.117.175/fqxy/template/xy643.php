<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./ini/zsini.php");
if($zsspd==1){

include("./mb/bhmjmbbtime.php");//秘宝活动开启时间
if ($hdtime==2) {

$file01="./mb/mb".$npcc.".php";


if(DbIniStore::fileExists($file01)){
$a=filemtime($file01);
$startdate=date("Y-m-d H:i:s",$a);
$enddate=date('Y-m-d H:i:s');
$date=floor((strtotime($enddate)-strtotime($startdate))/86400);
$hour=floor((strtotime($enddate)-strtotime($startdate))%86400/3600);
$minute=floor((strtotime($enddate)-strtotime($startdate))%86400/60);
$second=floor((strtotime($enddate)-strtotime($startdate))%86400%60);
if($second <= $msgtime){
$xtmsg=1;		
} else{
DbIniStore::unlinkPath($file01); //删除文件  
$xtmsg=2;	
$mbsjtime= rand(1, 60);
$mbtime=date("Y-m-d H:i:s",strtotime("+".$mbsjtime."seconds"));
$zlmb='$mb';
DbIniStore::filePutContents($file01,"<?
$zlmb='".$mbtime."';
?>");	
} 




}else{
$xtmsg=2;	
$mbsjtime= rand(1, 60);
$mbtime=date("Y-m-d H:i:s",strtotime("+".$mbsjtime."seconds"));
$zlmb='$mb';
DbIniStore::filePutContents($file01,"<?
$zlmb='".$mbtime."';
?>");	
}




include("./wj/bhmj.php");












}else{
echo "<font color=red>对不起~~~【采花大盗】时间已过~~请于明日再来</font>"."<br>";
}

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";


} else{	
}
//解锁当前使用的ini
include("./ini/jsini.php");
//解锁当前使用的ini
?>