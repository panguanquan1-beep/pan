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


if($npcc==1){

echo "<font color=red>你确定要花费10金豆用于兑换〖玄铁令〗吗</font>"."<br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=213;
$npc[]=2;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>确认</font></a>";
echo "<font color=black>|</font>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>取消</font></a>"."<br/>";



}elseif($npcc==2){

include("./ini/sc_ini.php");
$wpsl=($iniFile->getItem('商城数量','127'));

if($wpsl>=10){
$xtl=($iniFile->getItem('商城数量','266'));

if($xtl>=1){

$xtl=$xtl+1;
include("./sql/mysql.php");//调用数据库连接 
$q2="wp".$wjid;
$strsql = "update $q2 set wpsl=$xtl where wpid=266";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);






} else{	


include("./sql/mysql.php");//调用数据库连接 
	//新增数据
	//获取最大值	
$q2="wp".$wjid;	
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxid=0;
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}

$q2="wp".$wjid;
$sql = "insert into $q2 (id,wpid,wpsl,wpfl)  values('$maxidd','266','1','4')";
 if (!PlayerSqlCompat::query($sql,$conn))
 {
   die('Error: ' . mysql_error());
 }




}

$wpsl=$wpsl-10;
$q2="wp".$wjid;
$strsql = "update $q2 set wpsl=$wpsl where wpid=127";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);

$inina="sc.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件 





$kcrl=9;



//背包容量变更
include("./pz/ini_pzz05.php");	











echo "<font color=red>恭喜你！！获得〖玄铁令〗x1</font>"."<br>";
echo "<font color=red>失去〖金豆〗x10</font>"."<br>";

} else{	
echo "<font color=red>对不起！！兑换〖玄铁令〗金豆不足</font>"."<br>";
}






}elseif($npcc==3){




echo "<font color=red>你确定要花费10金豆用于兑换〖求婚玫瑰〗吗</font>"."<br>";

//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=213;
$npc[]=4;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>确认</font></a>";
echo "<font color=black>|</font>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>取消</font></a>"."<br/>";


}elseif($npcc==4){



include("./ini/sc_ini.php");
$wpsl=($iniFile->getItem('商城数量','127'));

if($wpsl>=10){
$xtl=($iniFile->getItem('商城数量','397'));

if($xtl>=1){

$xtl=$xtl+1;
include("./sql/mysql.php");//调用数据库连接 
$q2="wp".$wjid;
$strsql = "update $q2 set wpsl=$xtl where wpid=397";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);






} else{	


include("./sql/mysql.php");//调用数据库连接 
	//新增数据
	//获取最大值	
$q2="wp".$wjid;	
PlayerSqlCompat::query("set names utf8");
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxid=0;
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}

$q2="wp".$wjid;
$sql = "insert into $q2 (id,wpid,wpsl,wpfl)  values('$maxidd','397','1','4')";
 if (!PlayerSqlCompat::query($sql,$conn))
 {
   die('Error: ' . mysql_error());
 }




}

$wpsl=$wpsl-10;
$q2="wp".$wjid;
$strsql = "update $q2 set wpsl=$wpsl where wpid=127";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);

$inina="sc.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件 

echo "<font color=red>恭喜你！！获得〖求婚玫瑰〗x1</font>"."<br>";
echo "<font color=red>失去〖金豆〗x10</font>"."<br>";

} else{	
echo "<font color=red>对不起！！兑换〖求婚玫瑰〗金豆不足</font>"."<br>";
}




















} else{	
}
echo "<br/>";
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br/>";


} else{	
}
//解锁当前使用的ini
include("./ini/jsini.php");
//解锁当前使用的ini

?>