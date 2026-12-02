#!/bin/bash
# Phase D/E：DB 中怪物/NPC 数据与原数据文件一致
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
require "/var/www/html/lib/NpcStore.php"; $bad=0;
foreach(array("combat_stats"=>"combat","dialogue"=>"dialogue") as $f=>$m){ $d=include "/var/www/html/fqxy/npc/data/$f.php";
 foreach($d as $id=>$r){ $x=NpcStore::$m($id); foreach($r as $k=>$v) if(!isset($x[$k]) || (string)$x[$k]!==(string)$v){ if($bad<3) echo "DIFF $f $id $k [$v] [".@$x[$k]."]\n"; $bad++; } } echo "$f ".count($d)."\n"; }
echo $bad?"FAILED\n":"PASS\n";'
# 战斗加载器读 DB
sudo docker compose exec -T php php -r 'chdir("/var/www/html/fqxy"); $npcc=413; include "./npc/NpcCombatLoader.php"; echo "413 $nname lv$ndj hp$nhp atk$ngj\n"; echo ($nname!=="" && $nhp>0)?"LOADER PASS\n":"LOADER FAILED\n";'
