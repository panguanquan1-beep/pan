<?php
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


if($txid>=673&&$txid<=679||$txid >=914&&$txid <=921||$txid >=954&&$txid <=964||$txid >=1034&&$txid <=1045){

$picmz="gif";
} else{
$picmz="png";
}

$img='pic/txpic/'.$txid.".".$picmz;
if(!DbIniStore::fileExists($img)){
echo "<font color=black>".$txmzsp."称号图片还未制作</font>"; 
$imgg=$txid.".".$picmz;
echo "<font color=black>图片名称:</font>";
echo "<font color=red>".$imgg."</font>"."<br>"; 

	} else{
	
		
$img='pic/txpic/'.$txid.".".$picmz;
echo '<img src="'.$img.' "alt="图片"/〉';
echo "<br>";	
echo "<br>";	



	}





?>




