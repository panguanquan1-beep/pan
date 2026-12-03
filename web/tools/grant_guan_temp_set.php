<?php
/**
 * 发放“伽蓝纳祥套”（武财神关羽掉落套装）7 天临时套装。
 * 仅写 player_item，不改角色属性；每件带 special_json 过期标记。
 * 运行：php tools/grant_guan_temp_set.php
 */
require_once dirname(__DIR__) . '/lib/ItemDb.php';

$db = ItemDb::conn();
$itemIds = array(11506, 11507, 11508, 11509, 11510, 11511);
$expireAt = time() + 7 * 86400;
$marker = 'guan_7d';
$inserted = 0;
$skipped = 0;
$failed = 0;

$defs = array();
foreach ($itemIds as $id) {
    $r = $db->query('SELECT id,base_holes,bind_type FROM item_def WHERE id=' . (int)$id . ' LIMIT 1');
    $d = $r ? $r->fetch_assoc() : null;
    if (!$d) { fwrite(STDERR, "missing item_def: $id\n"); exit(2); }
    $defs[$id] = $d;
}

$players = $db->query('SELECT player_id FROM player_char ORDER BY player_id');
if (!$players) { fwrite(STDERR, "player_char query failed: " . $db->error . "\n"); exit(2); }

while ($p = $players->fetch_assoc()) {
    $pid = (int)$p['player_id'];
    foreach ($itemIds as $id) {
        $id = (int)$id;
        $has = $db->query(
            "SELECT id FROM player_item WHERE player_id=$pid AND item_id=$id AND special_json LIKE '%\"temp_set\":\"$marker\"%' LIMIT 1"
        );
        if ($has && $has->num_rows > 0) { $skipped++; continue; }

        $d = $defs[$id];
        $holes = (int)$d['base_holes'];
        $bound = ((int)$d['bind_type'] & 1) ? 1 : 0;
        $special = json_encode(array(
            'temp_set' => $marker,
            'expire_at' => $expireAt,
            'issued_at' => time(),
        ), JSON_UNESCAPED_UNICODE);
        $specialSql = $db->real_escape_string($special);
        $sql = "INSERT INTO player_item
            (player_id,item_id,location,qty,enhance_lv,holes,max_holes,refine_lv,locked,bound,use_count,special_json,item_level)
            VALUES ($pid,$id,'bag',1,0,$holes,$holes,0,0,$bound,0,'$specialSql',0)";
        if ($db->query($sql)) $inserted++;
        else { $failed++; fwrite(STDERR, "insert failed pid=$pid item=$id: " . $db->error . "\n"); }
    }
}
$players->free();
echo "grant_guan_temp_set done: inserted=$inserted skipped=$skipped failed=$failed expire_at=$expireAt\n";
