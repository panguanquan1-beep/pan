#!/bin/bash
# Phase D：任务流程（小号 10000002；结束后还原经验/银两/物品/任务记录）
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; require_once "../lib/QuestDb.php"; require_once "../lib/PlayerDb.php";
$id=10000002; $ok=true; function chk($c,$m){ global $ok; echo ($c?"ok  ":"FAIL")." $m\n"; if(!$c)$ok=false; }
$c0=PlayerDb::char($id); $it0=ItemDb::qty($id,8);
$av=array_map(function($q){return (int)$q["id"];}, QuestDb::available($id,10)); chk(in_array(1,$av)&&!in_array(2,$av),"可接含1不含2(前置)");
chk(QuestDb::accept($id,1,10),"接受任务1"); chk(!QuestDb::complete($id,1),"未完成不能交");
for($i=0;$i<12;$i++) QuestDb::onKill($id,363); $q=QuestDb::def(1); chk(QuestDb::progress($id,$q)==10,"击杀进度封顶10");
$r=QuestDb::complete($id,1); chk($r!==false,"完成: ".json_encode($r,JSON_UNESCAPED_UNICODE));
$c1=PlayerDb::char($id); chk((bcsub($c1["exp"],$c0["exp"])==="5000" || (int)$c1["level"]>(int)$c0["level"]) && bcsub($c1["silver_bag"],$c0["silver_bag"])==="2000","经验+5000或升级 银两+2000(DB)");
$av=array_map(function($q){return (int)$q["id"];}, QuestDb::available($id,10)); chk(in_array(2,$av)&&!in_array(1,$av),"后续任务2解锁，每日任务1当天不可再接");
// 还原
$f=new iniFile("ache/$id/zt.ini"); $f->updItem("玩家信息",array("经验"=>$c0["exp"],"等级"=>$c0["level"])); ItemDb::conn()->query("UPDATE all_zt SET dj=".(int)$c0["level"]." WHERE wjid=$id"); $f=new iniFile("ache/$id/yl.ini"); $f->updItem("背包仓库银两",array("背包银两"=>$c0["silver_bag"]));
ItemDb::conn()->query("DELETE FROM player_quest WHERE player_id=$id"); chk(PlayerDb::char($id)["exp"]===$c0["exp"],"已还原");
echo $ok?"PASS\n":"FAILED\n";'
