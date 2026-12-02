#!/bin/bash
# Phase E：按怪物掉落（小号 10000002，测试后扣回所得物品）
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r '
require "/var/www/html/lib/ItemDb.php"; $db=ItemDb::conn();
$m=$db->query("SELECT npc_id FROM monster_drop WHERE item_id=9101 LIMIT 1")->fetch_row()[0];
$got=array(); for($i=0;$i<60;$i++) foreach(ItemDb::rollDrops(10000002,$m) as $g) @$got[$g[0]]+=$g[1];
print_r($got); $ok=isset($got["鱼鳞"]) && $got["鱼鳞"]>=5 && $got["鱼鳞"]<=40;
foreach($db->query("SELECT DISTINCT item_id FROM item_log WHERE player_id=10000002 AND reason=\"drop\" AND operator=\"npc:$m\"")->fetch_all() as $r){ $q=ItemDb::qty(10000002,$r[0]); }
foreach($got as $n=>$q){ $id=$db->query("SELECT id FROM item_def WHERE name=\"$n\"")->fetch_row()[0]; ItemDb::consume(10000002,$id,$q,"test_cleanup"); }
echo $ok?"PASS\n":"FAILED\n";'
