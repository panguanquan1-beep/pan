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
$cwid=$zbid;
$inina="cwzbb_".$zbid.".ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file)){

} else{
	

   //连接数据库提取数据写入ini 
   
$inina="cwzbb_".$zbid.".ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[宠物装备信息]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('序列',['初始' => 123]); 
$iniFile->addItem('装备id',['初始' => 1234]); 
$iniFile->addItem('装备idd',['初始' => 1234]); 
$iniFile->addItem('装备名字',['初始' => 123]); 
$iniFile->addItem('id',['初始' => 123]); 
$iniFile->addItem('装备星级',['初始' => 123]);
$iniFile->addItem('装备孔1',['初始' => 123]);
$iniFile->addItem('装备孔2',['初始' => 123]);
$iniFile->addItem('装备孔3',['初始' => 123]);
$iniFile->addItem('装备孔4',['初始' => 123]);
$iniFile->addItem('装备孔5',['初始' => 123]);
$iniFile->addItem('装备镶嵌1',['初始' => 123]);
$iniFile->addItem('装备镶嵌2',['初始' => 123]);
$iniFile->addItem('装备镶嵌3',['初始' => 123]);
$iniFile->addItem('装备镶嵌4',['初始' => 123]);
$iniFile->addItem('装备镶嵌5',['初始' => 123]);
$iniFile->addItem('装备分类',['初始' => 123]);
$iniFile->addItem('装备分类id',['初始' => 123]);
include("./sql/mysql.php");//调用数据库连接 




	//判断表是否存在
$q2="cwzbb".$wjid;
if(mysql_num_rows(PlayerSqlCompat::query("SHOW TABLES LIKE '". $q2."'"))==1) {

} else {
//建立新表	
$mysql002=$wjid;
 //宠物身上装备
$mysql003="cwzbb".$mysql002;
PlayerSqlCompat::query("set names utf8");
$sql = " CREATE  TABLE  $mysql003 
(  `id` int( 11  )  NOT  NULL default  '0' COMMENT  '编号ID',
`zbid` int( 11  )  NOT  NULL default  '0' COMMENT  '装备ID',
`zbxj` int( 11  )  NOT  NULL default  '0' COMMENT  '装备星级',
`zbk1` int( 11  )  NOT  NULL default  '0' COMMENT  '装备孔1',
`zbxq1` int( 11  )  NOT  NULL default  '0' COMMENT  '镶嵌1',
`zbk2` int( 11  )  NOT  NULL default  '0' COMMENT  '装备孔2',
`zbxq2` int( 11  )  NOT  NULL default  '0' COMMENT  '镶嵌2',
`zbk3` int( 11  )  NOT  NULL default  '0' COMMENT  '装备孔3',
`zbxq3` int( 11  )  NOT  NULL default  '0' COMMENT  '镶嵌3',
`zbk4` int( 11  )  NOT  NULL default  '0' COMMENT  '装备孔4',
`zbxq4` int( 11  )  NOT  NULL default  '0' COMMENT  '镶嵌4',
`zbk5` int( 11  )  NOT  NULL default  '0' COMMENT  '装备孔5',
`zbxq5` int( 11  )  NOT  NULL default  '0' COMMENT  '镶嵌5',
`zbfl` int( 11  )  NOT  NULL default  '0' COMMENT  '装备分类',
 `cwid` text NOT  NULL  COMMENT  '宠物ID')
DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci";
PlayerSqlCompat::query($sql,$conn);
}















$q2="cwzbb".$wjid;
PlayerSqlCompat::query("set names utf8");
$str="select * from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
//把有值的数据存入一个数组
$m=0;




 while(!!$row=mysql_fetch_array($result)){


 
 
 if($row[cwid]==$cwid){
 
 
$m=$m+1;

$npcc=$row[zbid];
$npcc1=$row[id];
$zbidd=$npcc."_".$npcc1;
$iniFile->addCategory('序列', [$zbidd=>$m ]);


//调用物品信息
include("./wp/zbxx.php");
$iniFile->addCategory('装备名字', [$zbidd=> $wp1]);

$iniFile->addCategory('装备星级', [$zbidd=> $row[zbxj]]);
$iniFile->addCategory('装备孔1', [$zbidd=> $row[zbk1]]);
$iniFile->addCategory('装备孔2', [$zbidd=> $row[zbk2]]);
$iniFile->addCategory('装备孔3', [$zbidd=> $row[zbk3]]);
$iniFile->addCategory('装备孔4', [$zbidd=> $row[zbk4]]);
$iniFile->addCategory('装备孔5', [$zbidd=> $row[zbk5]]);

$iniFile->addCategory('装备镶嵌1', [$zbidd=> $row[zbxq1]]);
$iniFile->addCategory('装备镶嵌2', [$zbidd=> $row[zbxq2]]);
$iniFile->addCategory('装备镶嵌3', [$zbidd=> $row[zbxq3]]);
$iniFile->addCategory('装备镶嵌4', [$zbidd=> $row[zbxq4]]);
$iniFile->addCategory('装备镶嵌5', [$zbidd=> $row[zbxq5]]);
$iniFile->addCategory('装备分类', [$zbidd=> $row[zbfl]]);
$iniFile->addCategory('装备分类id', [$row[zbfl]=> $zbidd]);
$iniFile->addCategory('装备id', [$zbidd=> $zbidd]);
$iniFile->addCategory('装备idd', [$zbidd=> $npcc]);


}

   
   
   

   







}








}


$iniFile = new iniFile($file);




?>