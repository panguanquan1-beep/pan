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



//阻塞代码防止出现脏数据
$ininalock=$wjid."_lock".".txt";
include("./State/zsini.php");
if($zsspd==1){
	



$npcc11=$npcc;//存值
$pd=0;//初始
$wpts="";//初始	
$wpdz1=array();//初始
$wpdz2=array();//初始
$wpdz3=array();//初始
$wpdz4=array();//初始
$wpdz5=array();//初始
//提供需要扣除的物品作为判读依据
$wpdz1[]="〖紫星币〗";//名字
$wpdz2[]=4;//物品分类
$wpdz3[]=944;//物品id
$wpdz4[]=10;//	需要扣除的量
$wpdz5[]=1;//	重量
//提供需要扣除的物品作为判读依据
include("./Table/ini_pzz026.php");
$npcc=$npcc11;//返还存值

if ($pd==2) {


//路径
$inina="color.ini";
$path='ache/'.$wjid;
//判断ini文件是否存在	
$ininame = $path."/".$inina;
DbIniStore::unlinkPath($ininame); //删除文件  	
echo "<font color=black>恭喜你！！重置完毕请在5分钟内抓紧答题</font>"."<br>";

} else{
echo "<font color=black>重置失败需要〖紫星币〗x10</font>"."<br>";

}	

		
	
//cmd及超链接值
$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a>"."<br>";


//cmd及超链接值
include("fhgame.php");


} else{	
}
//解锁当前使用的ini
include("./State/jsini.php");
//解锁当前使用的ini

	
?>