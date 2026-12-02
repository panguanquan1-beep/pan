<?php

declare(strict_types=1);

namespace Hxxy\Module\House;

use Hxxy\Config\AppConfig;

/**
 * 管家：打造、升级、摆放，以及客栈式对话页。
 * 家具价格在 FurnitureBook。扣材料走游戏库同一条连接，和状态库是一笔事务。
 */
final class HouseKeeper

{
    public static function butlerNpcId()
    {
        return 990001;
    }

    public static function currentHouse($playerId)
    {
        $playerId = (int)$playerId;
        if ($playerId <= 0 || !HouseDb::schemaReady()) return null;
        try {
            $ini = new iniFile('ache/' . $playerId . '/user.ini');
            $state = $ini->getCategory('住宅状态');
            $instanceId = isset($state['instance_id']) ? (int)$state['instance_id'] : 0;
            if ($instanceId <= 0) return null;
            $house = HouseDb::houseByInstance($instanceId);
            if (!$house || !HouseDb::canVisitHouse($house, $playerId)) return null;
            return $house;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function isOwner($house, $playerId)
    {
        if (!is_array($house)) return false;
        $owner = isset($house['owner_player_id']) ? (int)$house['owner_player_id'] : 0;
        return $owner > 0 && $owner === (int)$playerId;
    }

    public static function ownerName($house)
    {
        if (!is_array($house)) return '';
        $ownerId = isset($house['owner_player_id']) ? (int)$house['owner_player_id'] : 0;
        if ($ownerId <= 0) return '';
        if (!function_exists('pv_info')) {
            $pv = AppConfig::fqxyRoot() . '/wp/player_view.php';
            if (is_file($pv)) {
                include_once $pv;
            }
        }
        if (function_exists('pv_info')) {
            $info = pv_info($ownerId);
            if (is_array($info) && isset($info['玩家名字']) && $info['玩家名字'] !== '') {
                return (string)$info['玩家名字'];
            }
        }
        return '';
    }

    public static function houseTypeOf($house)
    {
        if (!is_array($house) || !isset($house['house_type'])) return '';
        $t = (string)$house['house_type'];
        if ($t === 'residence' || $t === 'mansion' || $t === 'official') return $t;
        return '';
    }

    public static function defIdByCode($code)
    {
        $code = (string)$code;
        if ($code === '') return 0;
        $db = self::ku();
        $st = $db->prepare('SELECT id FROM xy_furniture_def WHERE code=? AND enabled=1 LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $code);
        if (!$st->execute()) { $st->close(); return 0; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    public static function ownedRow($playerId, $origId)
    {
        $item = FurnitureBook::item($origId);
        if (!$item) return null;
        $fid = self::defIdByCode($item['code']);
        if ($fid <= 0) return null;
        $db = self::ku();
        $sql = "SELECT pf.id,pf.player_id,pf.furniture_id,pf.furniture_level,pf.item_status,
                       hf.id AS house_furniture_id,hf.is_placed,hf.room_code,hf.slot_id
                FROM xy_player_furniture pf
                LEFT JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id AND hf.player_id=pf.player_id AND hf.is_placed=1
                WHERE pf.player_id=? AND pf.furniture_id=? AND pf.item_status IN ('inventory','placed')
                ORDER BY pf.id LIMIT 1";
        $st = $db->prepare($sql);
        if (!$st) return null;
        $playerId = (int)$playerId;
        $st->bind_param('ii', $playerId, $fid);
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    public static function ownedList($playerId)
    {
        $playerId = (int)$playerId;
        $db = self::ku();
        $sql = "SELECT pf.id,pf.furniture_id,pf.furniture_level,pf.item_status,fd.code,fd.name,
                       hf.is_placed
                FROM xy_player_furniture pf
                INNER JOIN xy_furniture_def fd ON fd.id=pf.furniture_id AND fd.enabled=1
                LEFT JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id AND hf.player_id=pf.player_id AND hf.is_placed=1
                WHERE pf.player_id=? AND pf.item_status IN ('inventory','placed')
                ORDER BY pf.id";
        $st = $db->prepare($sql);
        if (!$st) return array();
        $st->bind_param('i', $playerId);
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result();
        $out = array();
        while ($res && ($row = $res->fetch_assoc())) {
            $cat = FurnitureBook::itemByCode($row['code']);
            if (!$cat) continue;
            $row['orig_id'] = $cat['orig_id'];
            $row['catalog'] = $cat;
            $out[] = $row;
        }
        $st->close();
        return $out;
    }

    public static function resolveItemId($legacyId, $name)
    {
        $legacyId = (int)$legacyId;
        $name = (string)$name;
        if ($legacyId === 127 || $name === '〖金豆〗' || $name === '金豆') {
            return FurnitureBook::goldBeanItemId();
        }
        $db = self::ku();
        $st = $db->prepare('SELECT id FROM item_def WHERE legacy_id=? LIMIT 1');
        if ($st) {
            $st->bind_param('i', $legacyId);
            if ($st->execute()) {
                $res = $st->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                $st->close();
                if ($row) return (int)$row['id'];
            } else {
                $st->close();
            }
        }
        if ($legacyId > 0) {
            $st = $db->prepare('SELECT id FROM item_def WHERE id=? LIMIT 1');
            if ($st) {
                $st->bind_param('i', $legacyId);
                if ($st->execute()) {
                    $res = $st->get_result();
                    $row = $res ? $res->fetch_assoc() : null;
                    $st->close();
                    if ($row) return (int)$row['id'];
                } else {
                    $st->close();
                }
            }
        }
        $a = $name;
        $b = '【' . $name . '】';
        $c = '〖' . $name . '〗';
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? OR name=? OR name=? LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('sss', $a, $b, $c);
        if (!$st->execute()) { $st->close(); return 0; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    public static function costItemId($cost)
    {
        if (!is_array($cost)) return 0;
        if (isset($cost['item_id']) && (int)$cost['item_id'] > 0) return (int)$cost['item_id'];
        $legacy = isset($cost['legacy_id']) ? $cost['legacy_id'] : 0;
        $name = isset($cost['name']) ? $cost['name'] : '';
        return self::resolveItemId($legacy, $name);
    }

    public static function costText($costs)
    {
        $parts = array();
        $n = count($costs);
        $i = 0;
        foreach ($costs as $c) {
            $i++;
            $name = $c['name'];
            $qty = (int)$c['qty'];
            $bit = $name . 'x' . $qty;
            if ($i < $n) $bit .= '，';
            $parts[] = $bit;
        }
        return implode('', $parts);
    }

    public static function canAfford($playerId, $costs, &$missingText)
    {
        $missingText = '';
        foreach ($costs as $c) {
            $itemId = self::costItemId($c);
            if ($itemId <= 0) {
                $missingText = self::costText($costs);
                return false;
            }
            if (self::shuLiang($playerId, $itemId) < (int)$c['qty']) {
                $missingText = self::costText($costs);
                return false;
            }
        }
        return true;
    }

    public static function deductCosts($playerId, $costs, $reason, $autoCommit)
    {
        $playerId = (int)$playerId;
        $db = self::ku();
        if ($autoCommit) $db->begin_transaction();
        foreach ($costs as $c) {
            $itemId = self::costItemId($c);
            $need = (int)$c['qty'];
            if ($itemId <= 0 || $need <= 0) { if ($autoCommit) $db->rollback(); return false; }
            $st = $db->prepare("SELECT id,qty FROM player_item WHERE player_id=? AND location='bag' AND item_id=? AND locked=0 AND qty>0 ORDER BY id FOR UPDATE");
            if (!$st) { if ($autoCommit) $db->rollback(); return false; }
            $st->bind_param('ii', $playerId, $itemId);
            if (!$st->execute()) { $st->close(); if ($autoCommit) $db->rollback(); return false; }
            $res = $st->get_result();
            $rows = array();
            $sum = 0;
            while ($res && ($r = $res->fetch_assoc())) {
                $rows[] = $r;
                $sum += (int)$r['qty'];
            }
            $st->close();
            if ($sum < $need) { if ($autoCommit) $db->rollback(); return false; }
            $left = $need;
            foreach ($rows as $r) {
                if ($left <= 0) break;
                $rowId = (int)$r['id'];
                $have = (int)$r['qty'];
                $take = $have < $left ? $have : $left;
                $upd = $db->prepare('UPDATE player_item SET qty=qty-? WHERE id=? AND player_id=? AND qty>=? AND locked=0');
                if (!$upd) { if ($autoCommit) $db->rollback(); return false; }
                $upd->bind_param('iiii', $take, $rowId, $playerId, $take);
                $ok = $upd->execute() && $upd->affected_rows === 1;
                $upd->close();
                if (!$ok) { if ($autoCommit) $db->rollback(); return false; }
                $del = $db->prepare('DELETE FROM player_item WHERE id=? AND qty=0');
                if ($del) { $del->bind_param('i', $rowId); $del->execute(); $del->close(); }
                $left -= $take;
            }
            if ($left > 0) { if ($autoCommit) $db->rollback(); return false; }
        }
        if ($autoCommit) $db->commit();
        return true;
    }

    public static function clearZtt($playerId)
    {
        $playerId = (int)$playerId;
        if (!class_exists('DbIniStore', false)) {
            return;
        }
        \DbIniStore::unlinkPath('ache/' . $playerId . '/ztt.ini');
        \DbIniStore::unlinkPath(AppConfig::fqxyRoot() . '/ache/' . $playerId . '/ztt.ini');
    }

    public static function craft($playerId, $house, $origId)
    {
        $out = array('ok' => false, 'msg' => '', 'color' => 'red');
        $item = FurnitureBook::item($origId);
        if (!$item || !self::isOwner($house, $playerId)) {
            $out['msg'] = '未获取到家具信息请联系gm进行解决';
            return $out;
        }
        if (FurnitureBook::isScepter($item) || (isset($item['in_shop']) && !$item['in_shop'])) {
            $out['msg'] = '该家具不可打造';
            return $out;
        }
        $ht = self::houseTypeOf($house);
        if ($ht === '' || $item['house_type'] !== $ht) {
            $out['msg'] = '未获取到住宅信息请联系gm进行解决';
            return $out;
        }
        $jjmz = $item['craft_jjmz'] !== '' ? $item['craft_jjmz'] : $item['name'];
        if (self::ownedRow($playerId, $origId)) {
            $out['msg'] = '对不起！打造' . $jjmz . '需要：已拥有该家具';
            return $out;
        }
        $fid = self::defIdByCode($item['code']);
        if ($fid <= 0) {
            $out['msg'] = '对不起！打造' . $jjmz . '需要：' . self::costText($item['craft']);
            return $out;
        }
        $missing = '';
        if (!self::canAfford($playerId, $item['craft'], $missing)) {
            $out['msg'] = '对不起！打造' . $jjmz . '需要：' . $missing;
            return $out;
        }
        $db = self::ku();
        $db->begin_transaction();
        if (!self::deductCosts($playerId, $item['craft'], 'furn_craft', false)) {
            $db->rollback();
            $out['msg'] = '对不起！打造' . $jjmz . '需要：' . self::costText($item['craft']);
            return $out;
        }
        $st = $db->prepare("INSERT INTO xy_player_furniture (player_id,furniture_id,furniture_level,item_status,acquired_at) VALUES (?,?,1,'inventory',NOW())");
        if (!$st) {
            $db->rollback();
            $out['msg'] = '对不起！打造' . $jjmz . '需要：' . self::costText($item['craft']);
            return $out;
        }
        $playerId = (int)$playerId;
        $st->bind_param('ii', $playerId, $fid);
        $ok = $st->execute();
        $st->close();
        if (!$ok) {
            $db->rollback();
            $out['msg'] = '对不起！打造' . $jjmz . '需要：' . self::costText($item['craft']);
            return $out;
        }
        $db->commit();
        $out['ok'] = true;
        $out['msg'] = '恭喜你！打造' . $jjmz . '成功';
        $out['color'] = 'red';
        return $out;
    }

    public static function upgrade($playerId, $house, $origId)
    {
        $out = array('ok' => false, 'msg' => '', 'color' => 'black');
        $item = FurnitureBook::item($origId);
        if (!$item || !self::isOwner($house, $playerId)) {
            $out['msg'] = '未获取到家具信息请联系gm进行解决';
            return $out;
        }
        $owned = self::ownedRow($playerId, $origId);
        $jjmz = $item['name'];
        if ($owned) $jjmz = FurnitureBook::starName($item['name'], (int)$owned['furniture_level']);
        if (!$owned) {
            $out['msg'] = '对不起！升级' . $jjmz . '需要：尚未拥有该家具';
            $out['color'] = 'red';
            return $out;
        }
        $lv = (int)$owned['furniture_level'];
        if (FurnitureBook::isScepter($item)) {
            if ($lv >= FurnitureBook::scepterSafetyLevelCap()) {
                $out['msg'] = $jjmz . '已达到当前升级上限';
                return $out;
            }
            $costs = FurnitureBook::scepterUpgradeCost();
        } else {
            if (!$item['can_upgrade'] || $lv >= (int)$item['max_level']) {
                $out['msg'] = $jjmz . '已达到满级无须升级';
                return $out;
            }
            if (!isset($item['upgrade'][$lv]) || !$item['upgrade'][$lv]) {
                $out['msg'] = $jjmz . '已达到满级无须升级';
                return $out;
            }
            $costs = $item['upgrade'][$lv];
        }
        $missing = '';
        if (!self::canAfford($playerId, $costs, $missing)) {
            $out['msg'] = '对不起！升级' . $jjmz . '需要：' . $missing;
            $out['color'] = 'red';
            return $out;
        }
        $db = self::ku();
        $db->begin_transaction();
        if (!self::deductCosts($playerId, $costs, 'furn_upgrade', false)) {
            $db->rollback();
            $out['msg'] = '对不起！升级' . $jjmz . '需要：' . self::costText($costs);
            $out['color'] = 'red';
            return $out;
        }
        $newLv = $lv + 1;
        $pfid = (int)$owned['id'];
        $st = $db->prepare('UPDATE xy_player_furniture SET furniture_level=? WHERE id=? AND player_id=? AND furniture_level=?');
        if (!$st) {
            $db->rollback();
            $out['msg'] = '对不起！升级' . $jjmz . '需要：' . self::costText($costs);
            $out['color'] = 'red';
            return $out;
        }
        $playerId = (int)$playerId;
        $st->bind_param('iiii', $newLv, $pfid, $playerId, $lv);
        $ok = $st->execute() && $st->affected_rows === 1;
        $st->close();
        if (!$ok) {
            $db->rollback();
            $out['msg'] = '对不起！升级' . $jjmz . '需要：' . self::costText($costs);
            $out['color'] = 'red';
            return $out;
        }
        $db->commit();
        self::clearZtt($playerId);
        $out['ok'] = true;
        $out['msg'] = '恭喜你！升级' . $jjmz . '成功';
        return $out;
    }

    public static function place($playerId, $house, $origId, $doPlace)
    {
        $out = array('ok' => false, 'msg' => '', 'color' => 'black');
        $item = FurnitureBook::item($origId);
        if (!$item || !self::isOwner($house, $playerId)) {
            $out['msg'] = '未获取到家具信息请联系gm进行解决';
            return $out;
        }
        $owned = self::ownedRow($playerId, $origId);
        $jjmz = $item['name'];
        if (!$owned) {
            $out['msg'] = '你还未拥有家具';
            return $out;
        }
        $playerHouseId = isset($house['player_house_id']) ? (int)$house['player_house_id'] : 0;
        if ($playerHouseId <= 0) {
            $out['msg'] = '未获取到住宅信息请联系gm进行解决';
            return $out;
        }
        $db = self::ku();
        $pfid = (int)$owned['id'];
        $placed = isset($owned['is_placed']) && (int)$owned['is_placed'] === 1;
        if ($doPlace) {
            if ($placed) {
                $out['ok'] = true;
                $out['msg'] = '你摆放' . $jjmz . '！！';
                return $out;
            }
            $room = $item['room_code'];
            $code = $item['code'];
            $st = $db->prepare("SELECT id FROM xy_house_slot_def WHERE room_code=? AND slot_code=? AND enabled=1 LIMIT 1");
            if (!$st) { $out['msg'] = '未获取到家具信息请联系gm进行解决'; return $out; }
            $st->bind_param('ss', $room, $code);
            $st->execute();
            $res = $st->get_result();
            $slot = $res ? $res->fetch_assoc() : null;
            $st->close();
            if (!$slot) { $out['msg'] = '未获取到家具信息请联系gm进行解决'; return $out; }
            $slotId = (int)$slot['id'];
            $chk = $db->prepare('SELECT id FROM xy_house_furniture WHERE player_house_id=? AND room_code=? AND slot_id=? AND is_placed=1 LIMIT 1');
            if ($chk) {
                $chk->bind_param('isi', $playerHouseId, $room, $slotId);
                $chk->execute();
                $cres = $chk->get_result();
                $busy = $cres && $cres->fetch_assoc();
                $chk->close();
                if ($busy) {
                    $out['msg'] = '该位置已有家具';
                    return $out;
                }
            }
            $playerId = (int)$playerId;
            $exist = $db->prepare('SELECT id FROM xy_house_furniture WHERE player_furniture_id=? LIMIT 1');
            $oldId = 0;
            if ($exist) {
                $exist->bind_param('i', $pfid);
                $exist->execute();
                $eres = $exist->get_result();
                $erow = $eres ? $eres->fetch_assoc() : null;
                $exist->close();
                if ($erow) $oldId = (int)$erow['id'];
            }
            if ($oldId > 0) {
                $ins = $db->prepare('UPDATE xy_house_furniture SET player_house_id=?,player_id=?,room_code=?,slot_id=?,is_placed=1,placed_at=NOW() WHERE id=?');
                if (!$ins) { $out['msg'] = '摆放失败'; return $out; }
                $ins->bind_param('iisii', $playerHouseId, $playerId, $room, $slotId, $oldId);
                $ok = $ins->execute();
                $ins->close();
            } else {
                $ins = $db->prepare("INSERT INTO xy_house_furniture (player_house_id,player_id,player_furniture_id,room_code,slot_id,is_placed,placed_at) VALUES (?,?,?,?,?,1,NOW())");
                if (!$ins) { $out['msg'] = '摆放失败'; return $out; }
                $ins->bind_param('iiisi', $playerHouseId, $playerId, $pfid, $room, $slotId);
                $ok = $ins->execute();
                $ins->close();
            }
            if (!$ok) { $out['msg'] = '摆放失败'; return $out; }
            $upd = $db->prepare("UPDATE xy_player_furniture SET item_status='placed' WHERE id=? AND player_id=?");
            if ($upd) { $upd->bind_param('ii', $pfid, $playerId); $upd->execute(); $upd->close(); }
            self::clearZtt($playerId);
            $out['ok'] = true;
            $out['msg'] = '你摆放' . $jjmz . '！！';
            return $out;
        }
        if (isset($item['cannot_unplace']) && $item['cannot_unplace']) {
            $out['msg'] = $item['name'] . '不可取消摆放';
            return $out;
        }
        if (!$placed) {
            $out['ok'] = true;
            $out['msg'] = '你取消摆放' . $jjmz . '！！';
            return $out;
        }
        $upd = $db->prepare('DELETE FROM xy_house_furniture WHERE player_furniture_id=? AND player_id=?');
        if ($upd) { $upd->bind_param('ii', $pfid, $playerId); $upd->execute(); $upd->close(); }
        $upd = $db->prepare("UPDATE xy_player_furniture SET item_status='inventory' WHERE id=? AND player_id=?");
        if ($upd) { $upd->bind_param('ii', $pfid, $playerId); $upd->execute(); $upd->close(); }
        self::clearZtt($playerId);
        $out['ok'] = true;
        $out['msg'] = '你取消摆放' . $jjmz . '！！';
        return $out;
    }

    public static function attrText($item, $level)
    {
        $level = (int)$level;
        if ($level < 1) $level = 1;
        if (FurnitureBook::isScepter($item)) {
            return FurnitureBook::scepterAttrText($level);
        }
        if (isset($item['attr_static']) && $item['attr_static'] !== '') {
            return $item['attr_static'];
        }
        $vals = array(
            'jjhp' => 0, 'jjgj' => 0, 'jjmg' => 0, 'jjfy' => 0,
            'jjbg' => 0, 'jjhg' => 0, 'jjlg' => 0, 'jjbf' => 0, 'jjhf' => 0, 'jjlf' => 0
        );
        $keyMap = array(
            'hp' => 'jjhp', 'atk' => 'jjgj', 'matk' => 'jjmg', 'def' => 'jjfy',
            'atk_ice' => 'jjbg', 'atk_fire' => 'jjhg', 'atk_thunder' => 'jjlg',
            'def_ice' => 'jjbf', 'def_fire' => 'jjhf', 'def_thunder' => 'jjlf'
        );
        if (isset($item['attrs'][$level]) && is_array($item['attrs'][$level])) {
            foreach ($item['attrs'][$level] as $k => $v) {
                if (isset($keyMap[$k])) $vals[$keyMap[$k]] = $v;
            }
        }
        $fmt = isset($item['attr_fmt']) ? (string)$item['attr_fmt'] : '';
        if ($fmt === '') {
            if (isset($item['shop_preview']) && $item['shop_preview'] !== '') return $item['shop_preview'];
            return '暂无属性';
        }
        foreach ($vals as $var => $v) {
            $fmt = str_replace('".$' . $var . '."', (string)$v, $fmt);
            $fmt = str_replace('$' . $var, (string)$v, $fmt);
        }
        return $fmt;
    }

    public static function e($s)
    {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }

    public static function link($text, $pageId, $npcId, &$cmid, &$cdid, &$clj, &$npc, $wjid, $sid, $color)
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = (int)$pageId;
        $npc[] = $npcId;
        $url = 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmid . '&&sid=' . rawurlencode((string)$sid);
        return "<a href='" . self::e($url) . "'><font color=" . $color . ">" . $text . "</font></a>";
    }

    public static function backButler($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo self::link('返回管家', 7, self::butlerNpcId(), $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
    }

    public static function pageFooter($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc, $withButler)
    {
        echo "<br>";
        if ($withButler) self::backButler($wjid, $sid, $cmid, $cdid, $clj, $npc);
        echo self::link('返回游戏', 2, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        echo "<font color=black>----------------------</font>" . "<br>";
        include AppConfig::fqxyRoot() . '/template/fhgame.php';
    }

    public static function requireOwnerHouse($wjid)
    {
        $house = self::currentHouse($wjid);
        if (!$house || !self::isOwner($house, $wjid)) return null;
        return $house;
    }

    public static function renderTalk($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc, $house)
    {
        echo "<font color=red>管家</font>" . "<br>";
        if (self::isOwner($house, $wjid)) {
            echo "<font color=black>主人,有什么我能帮助你的吗？</font>" . "<br>";
            echo self::link('房屋改名', 165, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
            echo self::link('打造家具', 157, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
            echo self::link('查看家具及摆放情况', 160, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
            echo self::link('邀请好友', 166, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
            echo self::link('踢出玩家', 169, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        } else {
            echo "<font color=black>亲爱的客人！欢迎参观可不要惹主人生气哦</font>" . "<br>";
        }
    }

    public static function renderShop($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc)
    {
        $house = self::currentHouse($wjid);
        if (!$house || !self::isOwner($house, $wjid)) {
            echo "<font color=black>未获取到住宅信息请联系gm进行解决</font>" . "<br>";
            self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        $ht = self::houseTypeOf($house);
        $label = FurnitureBook::houseTypeLabel($ht);
        $owner = self::ownerName($house);
        if ($ht === '' || $label === '') {
            echo "<font color=black>未获取到住宅信息请联系gm进行解决</font>" . "<br>";
            self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        echo "<font color=black>" . self::e($owner) . "的" . $label . "可打造的家具如下：</font>" . "<br>";
        $order = FurnitureBook::shopOrder();
        $ids = isset($order[$ht]) ? $order[$ht] : array();
        foreach ($ids as $oid) {
            $item = FurnitureBook::item($oid);
            if (!$item) continue;
            if (self::ownedRow($wjid, $oid)) continue;
            echo self::link($item['shop_label'], 158, $oid, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue');
            echo "<font color=black>" . self::e($item['shop_cost_text']) . "</font>";
            echo self::link('打造', 159, $oid, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        }
        self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
    }

    public static function renderShopPreview($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc, $origId)
    {
        $item = FurnitureBook::item($origId);
        if (!$item) {
            echo "<font color=black>未获取到家具信息请联系gm进行解决</font>" . "<br>";
        } else {
            echo "<font color=red>" . self::e($item['name']) . "</font>" . "<br>";
            echo "<font color=black>" . self::e($item['shop_preview']) . "</font>" . "<br>";
        }
        echo self::link('返回上级', 157, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        echo "<br>";
        echo self::link('返回游戏', 2, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        echo "<font color=black>----------------------</font>" . "<br>";
        include AppConfig::fqxyRoot() . '/template/fhgame.php';
    }

    public static function renderInventory($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc, $flash)
    {
        if (is_array($flash) && isset($flash['msg']) && $flash['msg'] !== '') {
            $color = isset($flash['color']) ? $flash['color'] : 'black';
            echo "<font color=" . $color . ">" . self::e($flash['msg']) . "</font>" . "<br>";
        }
        echo "<font color=black>我的家具：</font>" . "<br>";
        $house = self::currentHouse($wjid);
        if (!$house || !self::isOwner($house, $wjid)) {
            echo "<font color=black>你还未拥有家具</font>" . "<br>";
            self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        $list = self::ownedList($wjid);
        if (!$list) {
            echo "<font color=black>你还未拥有家具</font>" . "<br>";
            self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
            return;
        }
        $n = 0;
        foreach ($list as $row) {
            $n++;
            $cat = $row['catalog'];
            $lv = (int)$row['furniture_level'];
            $label = FurnitureBook::starName($cat['name'], $lv);
            echo "<font color=black>" . $n . ".</font>";
            echo self::link($label, 161, $cat['orig_id'], $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue');
            $placed = isset($row['is_placed']) && (int)$row['is_placed'] === 1;
            $cannotUnplace = !empty($cat['cannot_unplace']);
            if ($placed) {
                echo "<font color=black>(已摆放)</font>";
                if (!$cannotUnplace) {
                    echo "<font color=black>|</font>";
                    echo self::link('取消摆放', 163, $cat['orig_id'], $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue');
                }
            } else {
                echo "<font color=black>(未摆放)</font>";
                echo "<font color=black>|</font>";
                echo self::link('摆放', 162, $cat['orig_id'], $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue');
            }
            $cap = (int)$cat['max_level'];
            if (FurnitureBook::isScepter($cat)) $cap = FurnitureBook::scepterSafetyLevelCap();
            $canUp = $cat['can_upgrade'] && $lv < $cap;
            if ($canUp) {
                echo "<font color=black>|</font>";
                echo self::link('升级', 164, $cat['orig_id'], $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
            } else {
                echo "<br>";
            }
        }
        self::pageFooter($wjid, $sid, $cmid, $cdid, $clj, $npc, true);
    }

    public static function renderDetail($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc, $origId)
    {
        $item = FurnitureBook::item($origId);
        $owned = self::ownedRow($wjid, $origId);
        if (!$item || !$owned) {
            echo "<font color=black>未获取到家具信息请联系gm进行解决</font>" . "<br>";
        } else {
            $lv = (int)$owned['furniture_level'];
            echo "<font color=red>" . self::e(FurnitureBook::starName($item['name'], $lv)) . "</font>" . "<br>";
            if (FurnitureBook::isScepter($item)) {
                foreach (FurnitureBook::scepterAttrDetailLines($lv) as $line) {
                    echo "<font color=black>" . self::e($line) . "</font>" . "<br>";
                }
            } else {
                echo "<font color=black>" . self::e(self::attrText($item, $lv)) . "</font>" . "<br>";
            }
            echo self::link('返回上级', 160, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        }
        echo self::link('返回游戏', 2, 0, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue') . "<br>";
        echo "<font color=black>----------------------</font>" . "<br>";
        include AppConfig::fqxyRoot() . '/template/fhgame.php';
    }

    private static function ku()
    {
        if (class_exists('DbIniStore', false) && method_exists('DbIniStore', 'conn')) {
            $db = \DbIniStore::conn();
            if ($db instanceof \mysqli) {
                return $db;
            }
        }
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }

    private static function shuLiang($playerId, $itemId)
    {
        $db = self::ku();
        $playerId = (int) $playerId;
        $itemId = (int) $itemId;
        $loc = 'bag';
        $st = $db->prepare('SELECT CAST(COALESCE(SUM(qty),0) AS CHAR) q FROM player_item WHERE player_id=? AND location=? AND item_id=?');
        if (!$st) {
            return 0;
        }
        $st->bind_param('isi', $playerId, $loc, $itemId);
        if (!$st->execute()) {
            $st->close();
            return 0;
        }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int) $row['q'] : 0;
    }

}
