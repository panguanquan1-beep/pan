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





//判断物品是否满足
$wpsl=($iniFile->getItem($wpzzz,$wpid));
$wpsll=$wpsl+$wpkc;

if($wpsl!=""){
$q2="wp".$wjid;
$strsql = "update $q2 set wpsl=$wpsll where wpid=$wpid";//物品id号必改值
$result = PlayerSqlCompat::query($strsql);
$iniFile->updItem($wpzzz, [$wpid => $wpsll]);
} else{

//获取最大值
$q2="wp".$wjid;
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];

if($maxid ==""){
$maxid=0;
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}

$npcc=$wpid;

include("./wp/wpxx.php");
$q2="wp".$wjid;
$sql = "insert into $q2 (id,wpid,wpsl,wpfl)  values('$maxidd','$npcc','$wpsll','$wpfl')";

 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }

 
 
 

if($wpfl ==1){
$inina="wp.ini";
} elseif($wpfl ==2){
$inina="cl.ini";
} elseif($wpfl ==4){
$inina="sc.ini";
} elseif($wpfl ==5){
$inina="dy.ini";
} elseif($wpfl ==6){
$inina="rw.ini";
} elseif($wpfl ==7){
$inina="nc.ini";
} elseif($wpfl ==8){
$inina="bx.ini";
} else{

}


//路径
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  

 


} 

 echo "<font color=black>得到了".$wpmz."x".$wpkc."</font>"."<br>";


?>
