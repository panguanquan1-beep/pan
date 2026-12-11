<?php
/**
 * 0424 同名地点出口修正。
 * 只改 map_exit.to_dty（冰晶塔会补回缺失的官方方向出口）。
 * 绝不处理枉死城（dtx=47 / wsc）。
 */

class MapExitRepair
{
    const FLAG = 'samename_exit_0424';

    public static function ensure()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        if (!class_exists('ItemDb')) {
            return;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return;
        }

        class_exists('PatchFlag');
        $k = self::FLAG;
        // 海底莽林地图连通修复：独立版本标记，不受旧补丁标记影响。
        self::ensureHdmlConnectivity($db);
        self::ensureBmyGate($db);
        self::ensureDiyuHell($db);
        class_exists('SectMasterFix');
        if (class_exists('SectMasterFix', false)) SectMasterFix::ensure();
        if (class_exists('PatchFlag', false) && (PatchFlag::known($k) || PatchFlag::has($db, $k))) {
            return;
        }

        $patchFile = __DIR__ . '/map_exit_patch_0424.php';
        $mapFile = dirname(__DIR__, 2) . '/src/Game/World/map_file_map.php';
        if (!is_file($patchFile) || !is_file($mapFile)) {
            return;
        }
        $patch = include $patchFile;
        $maps = include $mapFile;
        if (!is_array($patch) || !is_array($maps)) {
            return;
        }
        $keyToDtx = array();
        foreach ($maps as $dtx => $key) {
            $keyToDtx[(string)$key] = (int)$dtx;
        }

        $ok = $db->begin_transaction();
        if (!$ok) {
            return;
        }

        $failed = false;
        foreach ($patch as $key => $rows) {
            if ($key === 'wsc') {
                continue;
            }
            if (!isset($keyToDtx[$key])) {
                continue;
            }
            $dtx = (int)$keyToDtx[$key];
            if ($dtx === 47) {
                continue;
            }
            if (!is_array($rows)) {
                continue;
            }
            $stU = $db->prepare('UPDATE map_exit SET to_dty=?, to_dtx=NULL WHERE dtx=? AND dty=? AND dir=?');
            if (!$stU) {
                $failed = true;
                break;
            }
            foreach ($rows as $r) {
                if (!is_array($r) || !isset($r['dty'], $r['dir'], $r['to_dty'])) {
                    continue;
                }
                $dty = (int)$r['dty'];
                $dir = (string)$r['dir'];
                $toDty = (int)$r['to_dty'];
                $stU->bind_param('iiis', $toDty, $dtx, $dty, $dir);
                if (!$stU->execute()) {
                    $failed = true;
                    break;
                }
            }
            $stU->close();
            if ($failed) {
                break;
            }

            // 冰晶塔被改乱时，官方方向出口可能被删或改错，按数据文件补回
            if ($key === 'bjt') {
                if (!self::upsertOfficialDirs($db, $dtx, $key)) {
                    $failed = true;
                    break;
                }
            }
        }

        if (!$failed) {
            if (class_exists('PatchFlag', false)) {
                if (!PatchFlag::set($db, $k)) $failed = true;
            } else {
                $failed = true;
            }
        }

        if ($failed) {
            $db->rollback();
            $done = false;
            return;
        }
        $db->commit();
    }

    /**
     * 修复海底莽林（dtx=3）内部断路及与海底/莽林深处的双向连接。
     * 只更新 map_exit 目标坐标；不改玩家坐标、地图名称、NPC 或任务数据。
     */
    private static function ensureHdmlConnectivity($db)
    {
        $flag = 'hdml_connectivity_20261120';
        class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;

        // from dtx,dty,dir => to dtx,dty；to_dtx 为 null 表示仍在当前地图区域。
        $fixes = array(
            array(3, 3, 'left', 4, 0),   // 海底莽林(1,4) -> 海底(4,4)
            array(4, 0, 'right', 3, 3),  // 海底(4,4) -> 海底莽林(1,4)
            array(3, 4, 'down', null, 11), // 海底莽林(1,3) -> 莽林深处(1,2)
            array(3, 10, 'left', null, 11),// 海底莽林(2,2) -> 莽林深处(1,2)
            array(3, 12, 'up', null, 11),  // 海底莽林(1,1) -> 莽林深处(1,2)
            array(3, 12, 'left', 6, 0),  // 海底莽林(1,1) -> 海底莽林深处(4,4)
            array(6, 0, 'right', 3, 12)  // 海底莽林深处(4,4) -> 海底莽林(1,1)
        );

        $check = @$db->prepare('SELECT 1 FROM map_exit WHERE dtx=? AND dty=? AND dir=?');
        $same = @$db->prepare('UPDATE map_exit SET to_dtx=NULL, to_dty=? WHERE dtx=? AND dty=? AND dir=?');
        $cross = @$db->prepare('UPDATE map_exit SET to_dtx=?, to_dty=? WHERE dtx=? AND dty=? AND dir=?');
        if (!$check || !$same || !$cross) {
            if ($check) $check->close();
            if ($same) $same->close();
            if ($cross) $cross->close();
            return;
        }

        if (!$db->begin_transaction()) {
            $check->close(); $same->close(); $cross->close();
            return;
        }
        $failed = false;
        foreach ($fixes as $f) {
            $fromDtx = (int)$f[0];
            $fromDty = (int)$f[1];
            $dir = (string)$f[2];
            $toDtx = $f[3] === null ? null : (int)$f[3];
            $toDty = (int)$f[4];

            $check->bind_param('iis', $fromDtx, $fromDty, $dir);
            if (!$check->execute()) { $failed = true; break; }
            $checkRes = $check->get_result();
            if (!$checkRes || !$checkRes->fetch_row()) { $failed = true; break; }

            if ($toDtx === null) {
                $same->bind_param('iiis', $toDty, $fromDtx, $fromDty, $dir);
                if (!$same->execute()) { $failed = true; break; }
            } else {
                $cross->bind_param('iiiis', $toDtx, $toDty, $fromDtx, $fromDty, $dir);
                if (!$cross->execute()) { $failed = true; break; }
            }
        }
        $check->close(); $same->close(); $cross->close();

        if (!$failed) {
            if (class_exists('PatchFlag', false)) {
                if (!PatchFlag::set($db, $flag)) $failed = true;
            } else {
                $failed = true;
            }
        }
        if ($failed) $db->rollback();
        else $db->commit();
    }

    /**
     * 长安兵马俑坑入口（1,93）右侧原来没有目的地。补到兵马俑坑(1,1)。
     */
    private static function ensureBmyGate($db)
    {
        $flag = 'bmy_gate_20261209';
        class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;

        $toDtx = 19;
        $toDty = 11;
        $name = '兵马俑坑(1,1)';
        $fromDtx = 1;
        $fromDty = 93;
        $dir = 'right';
        $ok = false;

        $find = @$db->prepare('SELECT dir FROM map_exit WHERE dtx=? AND dty=? AND name LIKE ? LIMIT 1');
        if ($find) {
            $like = '%兵马%';
            $find->bind_param('iis', $fromDtx, $fromDty, $like);
            if ($find->execute()) {
                $res = $find->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                if ($row && isset($row['dir']) && $row['dir'] !== '') $dir = (string)$row['dir'];
            }
            $find->close();
        }

        $has = false;
        $see = @$db->prepare('SELECT 1 FROM map_exit WHERE dtx=? AND dty=? AND dir=? LIMIT 1');
        if ($see) {
            $see->bind_param('iis', $fromDtx, $fromDty, $dir);
            if ($see->execute()) {
                $res = $see->get_result();
                $has = $res && $res->fetch_row();
            }
            $see->close();
        }
        if ($has) {
            $upd = @$db->prepare('UPDATE map_exit SET to_dtx=?, to_dty=?, name=? WHERE dtx=? AND dty=? AND dir=?');
            if ($upd) {
                $upd->bind_param('iisiis', $toDtx, $toDty, $name, $fromDtx, $fromDty, $dir);
                $ok = $upd->execute();
                $upd->close();
            }
        } else {
            $ins = @$db->prepare('INSERT INTO map_exit (dtx,dty,dir,name,seq,to_dtx,to_dty) VALUES (?,?,?,?,1,?,?)');
            if ($ins) {
                $ins->bind_param('iissii', $fromDtx, $fromDty, $dir, $name, $toDtx, $toDty);
                $ok = $ins->execute();
                $ins->close();
            }
        }
        if ($ok && class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
    }

    /**
     * 地府四扇地狱门按名字对准：剪刀 423、拔舌 422、铁树 424、蒸笼 425。
     * 宋帝王在剪刀地狱，蒸笼鬼在蒸笼地狱。
     */
    private static function ensureDiyuHell($db)
    {
        $flag = 'diyu_hell_door_20261211';
        class_exists('PatchFlag');
        if (class_exists('PatchFlag', false) && (PatchFlag::known($flag) || PatchFlag::has($db, $flag))) return;

        $doors = array(
            array('剪刀地狱', 423),
            array('拔舌地狱', 422),
            array('铁树地狱(1,6)', 424),
            array('蒸笼地狱(1,6)', 425),
        );
        $st = @$db->prepare('UPDATE map_exit SET to_dtx=?, to_dty=0 WHERE dtx=22 AND name=?');
        if (!$st) return;
        $ok = true;
        foreach ($doors as $d) {
            $to = (int)$d[1];
            $name = $d[0];
            $st->bind_param('is', $to, $name);
            if (!$st->execute()) $ok = false;
        }
        $st->close();

        $titles = array(422 => '【拔舌地狱】', 423 => '【剪刀地狱】', 424 => '【铁树地狱】', 425 => '【蒸笼地狱】');
        $st2 = @$db->prepare('UPDATE map_loc SET name=? WHERE dtx=? AND dty=0');
        if ($st2) {
            foreach ($titles as $dtx => $nm) {
                $st2->bind_param('si', $nm, $dtx);
                if (!$st2->execute()) $ok = false;
            }
            $st2->close();
        }
        if ($ok && class_exists('PatchFlag', false)) {
            PatchFlag::set($db, $flag);
            if (class_exists('MapStore', false)) {
                MapStore::forgetZone(22);
                MapStore::forgetZone(422);
                MapStore::forgetZone(423);
                MapStore::forgetZone(424);
                MapStore::forgetZone(425);
            }
        }
    }

    private static function upsertOfficialDirs($db, $dtx, $key)
    {
        $file = dirname(__DIR__, 2) . '/src/Game/World/data/' . $key . '.php';
        if (!is_file($file)) {
            return false;
        }
        $data = include $file;
        if (!is_array($data)) {
            return false;
        }
        $dirOk = array('up'=>1,'down'=>1,'left'=>1,'right'=>1,'out'=>1,'in'=>1,'x1'=>1,'x2'=>1,'x3'=>1,'x4'=>1,'x5'=>1);
        $stQ = $db->prepare('SELECT to_dty FROM map_exit WHERE dtx=? AND dty=? AND dir=?');
        $stU = $db->prepare('UPDATE map_exit SET to_dty=?, to_dtx=NULL, name=? WHERE dtx=? AND dty=? AND dir=?');
        $stI = $db->prepare('INSERT INTO map_exit (dtx,dty,dir,name,seq,to_dtx,to_dty) VALUES (?,?,?,?,0,NULL,?)');
        if (!$stQ || !$stU || !$stI) {
            if ($stQ) $stQ->close();
            if ($stU) $stU->close();
            if ($stI) $stI->close();
            return false;
        }
        foreach ($data as $dty => $loc) {
            if (!is_array($loc) || empty($loc['exits']) || !is_array($loc['exits'])) {
                continue;
            }
            $dty = (int)$dty;
            foreach ($loc['exits'] as $dir => $e) {
                $dir = (string)$dir;
                if (!isset($dirOk[$dir]) || !is_array($e) || !isset($e['dty'])) {
                    continue;
                }
                $toDty = (int)$e['dty'];
                $name = isset($e['name']) ? (string)$e['name'] : '';
                $stQ->bind_param('iis', $dtx, $dty, $dir);
                if (!$stQ->execute()) {
                    $stQ->close(); $stU->close(); $stI->close();
                    return false;
                }
                $res = $stQ->get_result();
                $row = $res ? $res->fetch_row() : null;
                if ($row) {
                    $stU->bind_param('isiis', $toDty, $name, $dtx, $dty, $dir);
                    if (!$stU->execute()) {
                        $stQ->close(); $stU->close(); $stI->close();
                        return false;
                    }
                } else {
                    $stI->bind_param('iissi', $dtx, $dty, $dir, $name, $toDty);
                    if (!$stI->execute()) {
                        $stQ->close(); $stU->close(); $stI->close();
                        return false;
                    }
                }
            }
        }
        $stQ->close();
        $stU->close();
        $stI->close();
        return true;
    }
}
