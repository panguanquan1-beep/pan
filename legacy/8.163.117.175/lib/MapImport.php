<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/** Phase D：把 fqxy/map/data/*.php 全量导入地图表（地图编辑器保存后也会调用） */
require_once __DIR__ . '/ItemDb.php';
function map_import_all()
{
    $db = ItemDb::conn();
    $root = __DIR__ . '/../fqxy/map';
    $mf = include $root . '/map_file_map.php';
    $db->begin_transaction();
    foreach (array('map_npc', 'npc_def', 'map_exit', 'map_loc', 'map_zone') as $t) $db->query("DELETE FROM $t");
    $z = $db->prepare("INSERT INTO map_zone (dtx,map_key,name) VALUES (?,?,?)");
    $l = $db->prepare("INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (?,?,?,?,?,?)");
    $e = $db->prepare("INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (?,?,?,?,?,?,?,?)");
    $nd = $db->prepare("INSERT INTO npc_def (legacy_id,name,page,color) VALUES (?,?,?,?)");
    $mn = $db->prepare("INSERT INTO map_npc (dtx,dty,seq,npc_id,pos) VALUES (?,?,?,?,?)");
    $npcIds = array(); $cnt = array('zone' => 0, 'loc' => 0, 'exit' => 0, 'npc' => 0);
    foreach ($mf as $dtx => $key) {
        $f = "$root/data/$key.php"; if (!DbIniStore::isFile($f)) continue;
        $data = include $f; if (!is_array($data)) continue;
        $first = reset($data); $zn = is_array($first) && isset($first['name']) ? $first['name'] : $key;
        $z->bind_param('iss', $dtx, $key, $zn); $z->execute(); $cnt['zone']++;
        foreach ($data as $dty => $loc) {
            if (!is_array($loc)) continue;
            $name = isset($loc['name']) ? $loc['name'] : '未知地点';
            $desc = isset($loc['desc']) ? $loc['desc'] : null;
            $gw = isset($loc['gw']) && $loc['gw'] !== '' ? $loc['gw'] : null;
            $ib = isset($loc['include_before']) && $loc['include_before'] !== '' ? $loc['include_before'] : null;
            $l->bind_param('iissss', $dtx, $dty, $name, $desc, $gw, $ib); $l->execute(); $cnt['loc']++;
            if (!empty($loc['exits'])) {
                $exitSeq = 0;
                foreach ($loc['exits'] as $dir => $x) {
                    if (!in_array($dir, array('up', 'down', 'left', 'right', 'out'))) continue;
                    $xn = isset($x['name']) ? $x['name'] : '';
                    $xl = isset($x['label']) ? $x['label'] : null;
                    $seq = isset($x['seq']) ? (int)$x['seq'] : $exitSeq;
                    $tx = isset($x['dtx']) ? (int)$x['dtx'] : null;
                    $ty = isset($x['dty']) ? (int)$x['dty'] : null;
                    $e->bind_param('iisssiii', $dtx, $dty, $dir, $xn, $xl, $seq, $tx, $ty);
                    $e->execute(); $cnt['exit']++; $exitSeq++;
                }
            }
            if (!empty($loc['npcs'])) foreach (array_values($loc['npcs']) as $seq => $n) {
                $k = (int)$n['id'] . '|' . $n['name'] . '|' . (int)$n['cmd'];
                if (!isset($npcIds[$k])) {
                    $lid = (int)$n['id']; $nm = $n['name']; $pg = (int)$n['cmd']; $co = isset($n['color']) ? $n['color'] : 'blue';
                    $nd->bind_param('isis', $lid, $nm, $pg, $co); $nd->execute(); $npcIds[$k] = $db->insert_id; $cnt['npc']++;
                }
                $pos = isset($n['pos']) ? $n['pos'] : 'below_img'; $nid = $npcIds[$k];
                $mn->bind_param('iiiis', $dtx, $dty, $seq, $nid, $pos); $mn->execute();
            }
        }
    }
    $db->commit();
    return $cnt;
}
