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
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

// 打造婚饰会先写好 $swmz 再进来读声望。这里中途会改这个变量，离开前还回去。
$__swmzCaller = isset($swmz) ? $swmz : null;
$__swidCaller = isset($swid) ? $swid : null;

//判断ini文件是否存在如不没有则从数据库提取并且写入ini
$inina="sw.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
if(DbIniStore::fileExists($file))
{


}
else
{
	
	
	   
$inina="sw.ini";
$path='ache/'.$wjid;
$file = $path."/".$inina;	
//创建文件
DbIniStore::filePutContents($file,"[玩家]");
# 实例化ini文件操作类，并载入 .ini文件
$iniFile = new iniFile($file);
$iniFile->addItem('声望值',['初始' => 123]); 

	
	
	
	
	
   //连接数据库提取数据写入ini 
   
include("./Sql/mysql.php");//调用数据库连接 


$q2="sw".$wjid;
PlayerSqlCompat::query("set names utf8");
$str="select swid,swzz from $q2";
$result=PlayerSqlCompat::query($str) or die('SQL语句有误');
//把有值的数据存入一个数组
 while(!!$row=mysql_fetch_array($result)){


//调用声望信息
$swid=$row[swid];
include("./Item/swxx.php");
$iniFile->addCategory('声望值', [$swmz=> $row[swzz]]);

}

}


$iniFile = new iniFile($file);

// 补齐 swxx.php 已登记、但缓存里还没有的声望名（只加缺失项，不改已有值）
$__swHave = $iniFile->getCategory('声望值');
if (!is_array($__swHave)) {
    $__swHave = array();
}
$__needFill = false;
for ($__i = 1; $__i <= 19; $__i++) {
    $swid = $__i;
    $swmz = '';
    include("./Item/swxx.php");
    if ($swmz === '' || $swmz === null) {
        continue;
    }
    if (!array_key_exists($swmz, $__swHave)) {
        $__needFill = true;
        break;
    }
}
if ($__needFill) {
    include("./Sql/mysql.php");
    $q2 = "sw" . $wjid;
    $__res = PlayerSqlCompat::query("select swid,swzz from $q2");
    $__fromDb = array();
    if ($__res) {
        while ($__row = mysql_fetch_array($__res)) {
            $swid = $__row['swid'];
            $swmz = '';
            include("./Item/swxx.php");
            if ($swmz !== '' && $swmz !== null) {
                $__fromDb[$swmz] = $__row['swzz'];
            }
        }
    }
    for ($__i = 1; $__i <= 19; $__i++) {
        $swid = $__i;
        $swmz = '';
        include("./Item/swxx.php");
        if ($swmz === '' || $swmz === null) {
            continue;
        }
        if (array_key_exists($swmz, $__swHave)) {
            continue;
        }
        $__val = isset($__fromDb[$swmz]) ? $__fromDb[$swmz] : 0;
        $iniFile->addCategory('声望值', array($swmz => $__val));
    }
    unset($__fromDb, $__res, $__row, $__val);
}
unset($__swHave, $__needFill, $__i);

// 副本声望写在 xy_player_sw。页面以前只读 sw.ini，领奖文案有加声望，这里仍是 0。
// 库里的数比页面高时，把页面补上。页面已经更高的（例如旧档傲来国）不往下改。
if (class_exists('ItemDb', false) || class_exists('ItemDb')) {
    class_exists('ItemDb');
}
if (class_exists('ItemDb', false) && method_exists('ItemDb', 'conn')) {
    $__db = ItemDb::conn();
    $__pid = (int)$wjid;
    $__st = $__db ? $__db->prepare('SELECT swid, swzz FROM xy_player_sw WHERE wjid=?') : false;
    if ($__st) {
        $__st->bind_param('i', $__pid);
        $__st->execute();
        $__rs = $__st->get_result();
        $__now = $iniFile->getCategory('声望值');
        if (!is_array($__now)) $__now = array();
        if ($__rs) {
            while ($__row = $__rs->fetch_assoc()) {
                $swid = (int)$__row['swid'];
                $swmz = '';
                include("./Item/swxx.php");
                if ($swmz === '' || $swmz === null) continue;
                $__sqlv = (int)$__row['swzz'];
                $__have = isset($__now[$swmz]) ? (int)$__now[$swmz] : 0;
                if ($__sqlv > $__have) {
                    $iniFile->updItem('声望值', array($swmz => $__sqlv));
                    $__now[$swmz] = $__sqlv;
                }
            }
        }
        $__st->close();
        unset($__rs, $__row, $__now, $__sqlv, $__have);
    }
    unset($__db, $__pid, $__st);
}

if ($__swmzCaller !== null) $swmz = $__swmzCaller;
if ($__swidCaller !== null) $swid = $__swidCaller;


?>
