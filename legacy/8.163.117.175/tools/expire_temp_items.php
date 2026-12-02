<?php
/**
 * 回收到期的 7 天临时套装。
 * 规则：删除临时装备本身，但先把已镶嵌宝石卸回背包（ItemDb::unsocket），绝不回收宝石。
 * 建议 cron：每 10 分钟执行一次。
 */
require_once dirname(__DIR__) . '/lib/ItemDb.php';

$db = ItemDb::conn();
$now = time();
$marker = 'guan_7d';
$removed = 0;
$keptGem = 0;
$failed = 0;

$sql = 'SELECT id,player_id,item_id,location,special_json FROM player_item '
     . 'WHERE special_json LIKE \'%"temp_set":"' . $marker . '"%\'';
$res = $db->query($sql);
if (!$res) { fwrite(STDERR, 'query failed: ' . $db->error . "\n"); exit(2); }

while ($r = $res->fetch_assoc()) {
    $meta = json_decode($r['special_json'], true);
    if (!is_array($meta) || !isset($meta['expire_at'])) continue;
    if ((int)$meta['expire_at'] > $now) continue;

    $pid = (int)$r['player_id'];
    $rowId = (int)$r['id'];
    $loc = (string)$r['location'];
    $slotId = 0;

    if ($loc === 'equip') {
        $q = $db->query('SELECT slot_id FROM player_equip WHERE player_id=' . $pid . ' AND player_item_id=' . $rowId . ' LIMIT 1');
        if ($q && ($e = $q->fetch_assoc())) $slotId = (int)$e['slot_id'];
        if ($slotId > 0) {
            // unequip 内部会逐个 unsocket，宝石回背包后再删除装备
            $ok = ItemDb::unequip($pid, $slotId);
            if (!$ok) {
                $failed++;
                fwrite(STDERR, "unequip failed pid=$pid row=$rowId slot=$slotId\n");
                continue;
            }
        }
    }

    // 背包/仓库/未成功卸下的宝石也全部拆回背包，保证宝石不随装备删除
    foreach (ItemDb::gems($rowId) as $g) {
        if (ItemDb::unsocket($pid, (int)$g['id'])) $keptGem++;
    }

    // 若仍有宝石未拆下，宁可保留装备，避免吞宝石
    $left = $db->query('SELECT COUNT(*) c FROM player_item_gem WHERE player_item_id=' . $rowId);
    $leftN = $left ? (int)$left->fetch_assoc()['c'] : 999;
    if ($leftN > 0) {
        $failed++;
        fwrite(STDERR, "gem still attached pid=$pid row=$rowId count=$leftN\n");
        continue;
    }

    $db->query('DELETE FROM player_equip WHERE player_id=' . $pid . ' AND player_item_id=' . $rowId);
    $db->query('DELETE FROM player_item_punch WHERE player_item_id=' . $rowId);
    if ($db->query('DELETE FROM player_item WHERE id=' . $rowId . ' AND player_id=' . $pid)) $removed++;
    else {
        $failed++;
        fwrite(STDERR, 'delete failed pid=' . $pid . ' row=' . $rowId . ': ' . $db->error . "\n");
    }
}
$res->free();
echo "expire_guan_set done: removed=$removed gems_returned=$keptGem failed=$failed\n";
