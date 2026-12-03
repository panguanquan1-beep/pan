<?php
// Phase E：为有等级但缺战斗属性的怪物按同等级（最近等级）怪物的中位数补全属性（仅补 NULL 字段）
if (php_sapi_name() !== 'cli') exit;
require_once __DIR__ . '/../lib/ItemDb.php';
$db = ItemDb::conn();
$stats = array('hp','atk','matk','def','mdef','ice_atk','fire_atk','thunder_atk','ice_def','fire_def','thunder_def');
$by = array();
$res = $db->query("SELECT * FROM monster_def WHERE lv IS NOT NULL AND atk IS NOT NULL AND hp IS NOT NULL AND hp < 100000000000");
while ($r = $res->fetch_assoc()) foreach ($stats as $s) if ($r[$s] !== null) $by[(int)$r['lv']][$s][] = (float)$r[$s];
ksort($by);
$med = array();
foreach ($by as $lv => $a) foreach ($a as $s => $v) { sort($v); $med[$lv][$s] = $v[(int)(count($v) / 2)]; }
$lvls = array_keys($med);
function near($lv, $s) { global $med, $lvls; $best = null;
    foreach ($lvls as $l) if (isset($med[$l][$s])) { if ($best === null || abs($l - $lv) < abs($best - $lv)) $best = $l; }
    return $best === null ? null : (int)round($med[$best][$s] * max(1, $lv) / max(1, $best)); }
$n = 0;
$res = $db->query("SELECT id,lv FROM monster_def WHERE lv IS NOT NULL AND (atk IS NULL OR hp IS NULL)");
$rows = $res->fetch_all(MYSQLI_ASSOC);
foreach ($rows as $r) {
    $set = array(); $lv = (int)$r['lv'];
    foreach ($stats as $s) { $v = near($lv, $s); if ($v !== null) $set[] = "$s=IFNULL($s,$v)"; }
    $set[] = "maxhp=IFNULL(maxhp,hp)"; $set[] = "mp=IFNULL(mp,1000)"; $set[] = "maxmp=IFNULL(maxmp,mp)";
    $db->query("UPDATE monster_def SET " . implode(',', $set) . " WHERE id=" . (int)$r['id']);
    $db->query("UPDATE monster_def SET maxhp=hp WHERE id=" . (int)$r['id'] . " AND maxhp IS NULL");
    $n++;
}
echo "derived=$n\n";
