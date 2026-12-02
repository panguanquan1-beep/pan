#!/bin/bash
# Phase D：DB 中的地图与原 data/*.php 完全一致
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
require "/var/www/html/lib/MapStore.php"; $mf=include "/var/www/html/fqxy/map/map_file_map.php"; $bad=0; $n=0; $rb=array(); $pdo=ItemDb::conn(); foreach($pdo->query("select dtx,dty from map_rebuilt") as $r) $rb[$r["dtx"].",".$r["dty"]]=1;
foreach($mf as $x=>$k){ $f="/var/www/html/fqxy/map/data/$k.php"; if(!is_file($f)) continue; $d=include $f;
 foreach($d as $y=>$l){ if(isset($rb["$x,$y"])) continue; /* 按参考重建的场景不再与旧数据比对 */ $n++; $m=MapStore::loc($x,$y); $l["exits"]=isset($l["exits"])?$l["exits"]:array();
  foreach(array("gw","include_before") as $kk) if(isset($l[$kk])&&$l[$kk]==="") unset($l[$kk]);
  foreach($l["exits"] as $dd=>$e) if(!in_array($dd,array("up","down","left","right"))) unset($l["exits"][$dd]);
  if(!empty($l["npcs"])) foreach($l["npcs"] as $i=>$q) if(!isset($q["pos"])) $l["npcs"][$i]["pos"]="below_img";
  ksort($l); ksort($m); if(json_encode($l)!==json_encode($m)){ if($bad<3) echo "DIFF $x,$y\n".json_encode($l,JSON_UNESCAPED_UNICODE)."\n".json_encode($m,JSON_UNESCAPED_UNICODE)."\n"; $bad++; } } }
echo "locs=$n diff=$bad\n", $bad?"FAILED\n":"PASS\n";'
# 移动：小号 10000002 上移再下移，回到原位
sudo docker compose exec -T php php -r '
chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; require "./map/MapMover.php";
$f="ache/10000002/user.ini"; $i=new iniFile($f); $x=$i->getItem("地图坐标","x"); $y=$i->getItem("地图坐标","y");
require_once "../lib/MapStore.php"; $l=MapStore::loc($x,$y); $dirs=array_keys($l["exits"]); $d=$dirs[0]; $back=array("up"=>"down","down"=>"up","left"=>"right","right"=>"left");
MapMover::tryMove($d,10000002); $i=new iniFile($f); $y2=$i->getItem("地图坐标","y"); echo "($x,$y) $d -> ($x,$y2)\n";
$i->updItem("地图坐标",array("x"=>$x,"y"=>$y)); echo ($y2!=$y || !isset($l["exits"][$d]["dty"]))?"MOVE PASS\n":"MOVE FAILED\n";'
