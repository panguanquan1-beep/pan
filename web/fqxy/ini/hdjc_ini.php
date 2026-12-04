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

//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="hdjc.ini";
$path='acher/hdjc';
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){
	
	
} else{
	
	
$inina="hdjc.ini";
$path='acher/hdjc';
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[奖金池]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);

$iniFile->addItem('奖金池',['初始' => 123]); 

include("./sql/mysql.php");//调用数据库连接 
	
	
//判断值是否存在



///////////////////////////摇点奖金池/////////////金豆
$xlidd=1;
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select xlid from $q2 where xlid=$xlidd",$conn);
$info1=@mysql_fetch_array($sql1);
$xlpd=$info1[xlid];
if($xlpd ==""){
//获取最大值
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}

$sql = "insert into $q2 (id,xlid,jc)  values('$maxidd','$xlidd','500')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
} else{
}
///////////////////////////摇点奖金池/////////////10金豆








///////////////////////////摇点奖金池/////////////20金豆



$xlidd=2;
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select xlid from $q2 where xlid=$xlidd",$conn);
$info1=@mysql_fetch_array($sql1);
$xlpd=$info1[xlid];
if($xlpd ==""){
//获取最大值
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}
$sql = "insert into $q2 (id,xlid,jc)  values('$maxidd','$xlidd','1000')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
} else{
}

///////////////////////////摇点奖金池/////////////20金豆




///////////////////////////摇点奖金池银两/////////////10金豆





$xlidd=3;
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select xlid from $q2 where xlid=$xlidd",$conn);
$info1=@mysql_fetch_array($sql1);
$xlpd=$info1[xlid];
if($xlpd ==""){
//获取最大值
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}
$sql = "insert into $q2 (id,xlid,jc)  values('$maxidd','$xlidd','2500000000')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
} else{
}

$xlidd=4;
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select xlid from $q2 where xlid=$xlidd",$conn);
$info1=@mysql_fetch_array($sql1);
$xlpd=$info1[xlid];
if($xlpd ==""){
//获取最大值
$q2="all_jc";
$sql1=PlayerSqlCompat::query("select MAX(id) from $q2");
$abc=mysql_fetch_array($sql1);
$maxid=$abc[0];
if($maxid ==""){
$maxidd=$maxid+1;
} else{
$maxidd=$maxid+1;
}
$sql = "insert into $q2 (id,xlid,jc)  values('$maxidd','$xlidd','5000000000')";
 if (!PlayerSqlCompat::query($sql,$conn)){
   die('Error: ' . mysql_error());
 }
} else{
}




//判断值是否存在

	
	
$q2="all_jc";
PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
$m=0;


 while(!!$row=mysql_fetch_array($result)){
	 
	 
$iniFile->addCategory('奖金池', [$row[xlid]=> $row[jc]]);
}








}






$iniFile = new iniFile($file);

	
	
	
	
	
	
	
	
	
	
	
	
	
	
?>