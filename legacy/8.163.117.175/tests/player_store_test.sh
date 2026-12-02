#!/bin/bash
# DB-only 状态存储测试。使用测试号 10000002，测试后还原银两。
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; require_once "../lib/PlayerDb.php";
$id=10000002; $f="ache/$id/yl.ini"; $ok=true; $diskMtime=is_file($f)?filemtime($f):0;
function chk($c,$m){ global $ok; echo ($c?"ok  ":"FAIL")." $m\n"; if(!$c)$ok=false; }
$i=new iniFile($f); $orig=$i->getItem("背包仓库银两","背包银两");
$i->updItem("背包仓库银两",array("背包银两"=>"123456"));
$db=PlayerStore::fromDb($id,"yl"); chk(isset($db["背包仓库银两"]["背包银两"]) && $db["背包仓库银两"]["背包银两"]==="123456","写入统一数据库");
$c=PlayerDb::char($id); chk($c && $c["silver_bag"]==="123456","同步 player_char");
chk(DbIniStore::exists($f),"数据库记录存在");
chk((!is_file($f) && $diskMtime===0) || (is_file($f) && filemtime($f)===$diskMtime),"写入不修改磁盘文件");
$i2=new iniFile($f); chk($i2->getItem("背包仓库银两","背包银两")==="123456","重新读取数据库");
$i2->updItem("背包仓库银两",array("背包银两"=>$orig)); chk(PlayerDb::char($id)["silver_bag"]===(string)$orig,"恢复原银两");
echo $ok?"PASS\n":"FAILED\n";'
