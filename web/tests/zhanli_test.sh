#!/bin/bash
# 战力公式 CLI 测试：zhanli() 应等于 血+max攻击+max防御+max魔攻+15*(独立攻击+独立防御)
cd "$(dirname "$0")/../.." || exit 1
sudo docker compose exec -T php php -r 'chdir("/var/www/html/fqxy"); include "./class/iniclass.php"; include "./wp/player_view.php";
$bad=0; foreach (pv_all_ids() as $id) { $p=pv_info($id); if(!$p) continue; $s=$p["_stat"]; $t=ItemDb::equipTotals($id);
$e=(int)@$s["血"]+(int)@$s["max攻击"]+(int)@$s["max防御"]+(int)@$s["max魔攻"]+15*((int)$t["ind_atk"]+(int)$t["ind_def"]);
$z=zhanli($p); echo "$id ", $p["玩家名字"], " 战力=$z\n"; if((string)$e!==(string)$z){echo "FAIL expect $e\n";$bad=1;} } echo $bad?"FAILED\n":"PASS\n";'
