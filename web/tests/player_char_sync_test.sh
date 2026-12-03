#!/bin/bash
# Phase C：ini → player_char 同步测试（对每个角色比对关键字段）+ fmt_silver 显示
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r 'chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; include "./core/helpers.php"; require "../lib/PlayerDb.php";
$bad=0; foreach (glob("ache/1*/zt.ini") as $f) { $id=(int)basename(dirname($f)); if(!PlayerDb::syncFromIni($id)) continue; $c=PlayerDb::char($id);
 $z=parse_ini_file($f,true,INI_SCANNER_RAW); $z=$z["玩家信息"]; $y=@parse_ini_file("ache/$id/yl.ini",true,INI_SCANNER_RAW);
 foreach(array("name"=>$z["玩家名字"],"level"=>(int)$z["等级"],"exp"=>ltrim($z["经验"],"0")?:"0","silver_bag"=>isset($y["背包仓库银两"]["背包银两"])?$y["背包仓库银两"]["背包银两"]:"0") as $k=>$v) if((string)$c[$k]!==(string)trim($v)){echo "FAIL $id $k db=".$c[$k]." ini=$v\n";$bad=1;}
 echo "$id {$c["name"]} lv{$c["level"]} 银两:".fmt_silver($c["silver_bag"])."\n"; } echo $bad?"FAILED\n":"PASS\n";'
