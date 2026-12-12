<?php
/**
 * 会客大厅家具点击文案（实录七件）与房间内已摆放家具显示。
 * 不再在进入大厅时自动摆放家具。PHP 5.6 兼容。
 */
class_exists('HouseDb');

class HouseFurniture
{
    public static function catalog()
    {
        return array(
            array(
                'code' => 'hall_hundun_jing',
                'name' => '混沌宝石镜',
                'category' => 'decoration',
                'slot_code' => 'hall_hundun_jing',
                'slot_name' => '混沌宝石镜位',
                'attr_key' => 'matk',
                'attr_value' => 22688,
                'click' => '你已经获得了本属性祝福，魔法攻击提升22688点！',
                'sort' => 1
            ),
            array(
                'code' => 'hall_couplet_shang',
                'name' => '上联：门迎四海千重福',
                'category' => 'wall',
                'slot_code' => 'hall_couplet_shang',
                'slot_name' => '上联位',
                'attr_key' => 'hp',
                'attr_value' => 118888,
                'click' => '你已经领取了本属性祝福，生命上限提升118888点！',
                'sort' => 2
            ),
            array(
                'code' => 'hall_couplet_xia',
                'name' => '下联：户纳乾坤万里财',
                'category' => 'wall',
                'slot_code' => 'hall_couplet_xia',
                'slot_name' => '下联位',
                'attr_key' => 'hp',
                'attr_value' => 118888,
                'click' => '你已经领取了本属性祝福，生命上限提升118888点！',
                'sort' => 3
            ),
            array(
                'code' => 'hall_couplet_heng',
                'name' => '横批：财福万千',
                'category' => 'wall',
                'slot_code' => 'hall_couplet_heng',
                'slot_name' => '横批位',
                'attr_key' => 'hp',
                'attr_value' => 118888,
                'click' => '你已经领取了本属性祝福，生命上限提升118888点！',
                'sort' => 4
            ),
            array(
                'code' => 'hall_qilin_pingfeng',
                'name' => '麒麟宝石屏风',
                'category' => 'screen',
                'slot_code' => 'hall_qilin_pingfeng',
                'slot_name' => '麒麟宝石屏风位',
                'attr_key' => 'atk',
                'attr_value' => 38329,
                'click' => '该家具物理攻击+38329',
                'sort' => 5
            ),
            array(
                'code' => 'hall_tieye_menshen',
                'name' => '铁叶门神',
                'category' => 'wall',
                'slot_code' => 'hall_tieye_menshen',
                'slot_name' => '铁叶门神位',
                'attr_key' => 'hp',
                'attr_value' => 1418888,
                'click' => '该家具HP+1418888',
                'sort' => 6
            ),
            array(
                'code' => 'hall_luohan_tu',
                'name' => '罗汉迎客图',
                'category' => 'wall',
                'slot_code' => 'hall_luohan_tu',
                'slot_name' => '罗汉迎客图位',
                'attr_key' => 'def',
                'attr_value' => 488766,
                'click' => '该家具 防御+488766',
                'sort' => 7
            )
        );
    }

    public static function scepterCode()
    {
        return 'master_diwang_quanzhang';
    }

    public static function scepterItemId()
    {
        return 9313;
    }

    /** 去掉【】〖〗后的房名，用于识别大唐帝王宫，不做模糊匹配。 */
    public static function normalizeHouseName($name)
    {
        $name = str_replace(array('【', '】', '〖', '〗'), '', (string)$name);
        return trim($name);
    }

    /**
     * 按房名（大唐帝王宫 / 【大唐帝王宫】）或预留 instance_code 识别。
     * 不把所有官宅当成帝王宫。库里若尚无该实例，不会在此创建房屋。
     */
    public static function isDiwangPalace($house)
    {
        if (!is_array($house)) return false;
        $name = self::normalizeHouseName(isset($house['house_name']) ? $house['house_name'] : '');
        if ($name === '大唐帝王宫') return true;
        $code = isset($house['instance_code']) ? (string)$house['instance_code'] : '';
        if ($code === 'official_datang_diwanggong' || $code === 'datang_diwanggong') return true;
        return false;
    }

    public static function scepterDefId()
    {
        if (!HouseDb::schemaReady()) return 0;
        $db = ItemDb::conn();
        $code = self::scepterCode();
        $st = $db->prepare('SELECT id FROM xy_furniture_def WHERE code=? AND enabled=1 LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $code);
        if (!$st->execute()) { $st->close(); return 0; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    public static function scepterSlotId()
    {
        if (!HouseDb::schemaReady()) return 0;
        $db = ItemDb::conn();
        $room = 'master';
        $code = self::scepterCode();
        $st = $db->prepare('SELECT id FROM xy_house_slot_def WHERE room_code=? AND slot_code=? AND enabled=1 LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('ss', $room, $code);
        if (!$st->execute()) { $st->close(); return 0; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    /** 玩家是否已有权杖家具（已放或未放都算已有，一人一件）。 */
    public static function playerScepterRow($playerId)
    {
        $playerId = (int)$playerId;
        $fid = self::scepterDefId();
        if ($playerId <= 0 || $fid <= 0) return null;
        $db = ItemDb::conn();
        $sql = "SELECT pf.id,pf.player_id,pf.furniture_id,pf.furniture_level,pf.item_status,
                       hf.id AS house_furniture_id,hf.is_placed,hf.room_code,hf.slot_id,hf.player_house_id
                FROM xy_player_furniture pf
                LEFT JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id AND hf.player_id=pf.player_id
                WHERE pf.player_id=? AND pf.furniture_id=? AND pf.item_status IN ('inventory','placed')
                ORDER BY pf.id LIMIT 1";
        $st = $db->prepare($sql);
        if (!$st) return null;
        $st->bind_param('ii', $playerId, $fid);
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    /**
     * 在指定房屋主人房摆放【帝王权杖】。已有则不重复插入。
     * 返回 ok / exists / fail。
     */
    public static function placeScepterForHouse($playerId, $house)
    {
        $playerId = (int)$playerId;
        if ($playerId <= 0 || !is_array($house) || !HouseDb::schemaReady()) return 'fail';
        $playerHouseId = isset($house['player_house_id']) ? (int)$house['player_house_id'] : 0;
        $ownerId = isset($house['owner_player_id']) ? (int)$house['owner_player_id'] : 0;
        if ($playerHouseId <= 0 || $ownerId !== $playerId) return 'fail';
        $fid = self::scepterDefId();
        $slotId = self::scepterSlotId();
        if ($fid <= 0 || $slotId <= 0) return 'fail';
        $exist = self::playerScepterRow($playerId);
        if ($exist && isset($exist['is_placed']) && (int)$exist['is_placed'] === 1
            && (int)$exist['player_house_id'] === $playerHouseId) {
            return 'exists';
        }
        $db = ItemDb::conn();
        $db->begin_transaction();
        $pfid = $exist ? (int)$exist['id'] : 0;
        if ($pfid <= 0) {
            $st = $db->prepare("INSERT INTO xy_player_furniture (player_id,furniture_id,furniture_level,item_status,acquired_at) VALUES (?,?,1,'placed',NOW())");
            if (!$st) { $db->rollback(); return 'fail'; }
            $st->bind_param('ii', $playerId, $fid);
            $ok = $st->execute();
            $pfid = (int)$db->insert_id;
            $st->close();
            if (!$ok || $pfid <= 0) { $db->rollback(); return 'fail'; }
        }
        $hfId = $exist && !empty($exist['house_furniture_id']) ? (int)$exist['house_furniture_id'] : 0;
        $room = 'master';
        if ($hfId > 0) {
            $st = $db->prepare('UPDATE xy_house_furniture SET player_house_id=?,player_id=?,room_code=?,slot_id=?,is_placed=1,placed_at=NOW() WHERE id=? AND player_id=?');
            if (!$st) { $db->rollback(); return 'fail'; }
            $st->bind_param('iisiii', $playerHouseId, $playerId, $room, $slotId, $hfId, $playerId);
            $ok = $st->execute();
            $st->close();
            if (!$ok) { $db->rollback(); return 'fail'; }
        } else {
            $st = $db->prepare("INSERT INTO xy_house_furniture (player_house_id,player_id,player_furniture_id,room_code,slot_id,is_placed,placed_at) VALUES (?,?,?,?,?,1,NOW())");
            if (!$st) { $db->rollback(); return 'fail'; }
            $st->bind_param('iiisi', $playerHouseId, $playerId, $pfid, $room, $slotId);
            $ok = $st->execute();
            $st->close();
            if (!$ok) { $db->rollback(); return 'fail'; }
        }
        $st = $db->prepare("UPDATE xy_player_furniture SET item_status='placed' WHERE id=? AND player_id=?");
        if ($st) {
            $st->bind_param('ii', $pfid, $playerId);
            $st->execute();
            $st->close();
        }
        $db->commit();
        \Hxxy\Module\House\HouseKeeper::clearZtt($playerId);
        return 'ok';
    }

    /** 大唐帝王宫且还没有权杖时，给房主补种一件到主人房。不调用 ensureHallFurniture。 */
    public static function ensurePalaceScepter($house)
    {
        if (!self::isDiwangPalace($house)) return;
        $ownerId = isset($house['owner_player_id']) ? (int)$house['owner_player_id'] : 0;
        $playerHouseId = isset($house['player_house_id']) ? (int)$house['player_house_id'] : 0;
        if ($ownerId <= 0 || $playerHouseId <= 0) return;
        self::placeScepterForHouse($ownerId, $house);
    }

    /**
     * 背包使用〖帝王权杖〗前的校验。非空字符串表示拒绝且不扣道具。
     * 帝王宫房主会先补种，再走「已有」分支。
     */
    public static function useScepterPrecheck($playerId)
    {
        $playerId = (int)$playerId;
        $house = HouseDb::activeHouse($playerId);
        if (!$house) return '你还没有住宅，无法使用〖帝王权杖〗！';
        if (self::isDiwangPalace($house)) {
            self::ensurePalaceScepter($house);
            return '主人房已有【帝王权杖】，无需再次使用。';
        }
        if (self::playerScepterRow($playerId)) {
            self::placeScepterForHouse($playerId, $house);
            return '主人房已有【帝王权杖】，无需再次使用。';
        }
        return '';
    }

    /** 预检通过并已扣道具后，把权杖放到自己房子的主人房。成功返回 true。 */
    public static function useScepterPlace($playerId)
    {
        $playerId = (int)$playerId;
        $house = HouseDb::activeHouse($playerId);
        if (!$house) return false;
        if (self::playerScepterRow($playerId)) return false;
        return self::placeScepterForHouse($playerId, $house) === 'ok';
    }

    public static function clickText($code)
    {
        $code = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$code);
        foreach (self::catalog() as $item) {
            if ($item['code'] === $code) return $item['click'];
        }
        if ($code === self::scepterCode()) {
            return '该家具冰火雷攻防各+200';
        }
        $cat = \Hxxy\Module\House\FurnitureBook::itemByCode($code);
        if ($cat) {
            return \Hxxy\Module\House\HouseKeeper::attrText($cat, 1);
        }
        return '这里没有这件家具。';
    }

    public static function roomCodeByDty($dty)
    {
        $map = array(0=>'hall',1=>'jewelry',2=>'training',3=>'butler',4=>'banquet',5=>'fishing',6=>'master',7=>'storage',8=>'alchemy',9=>'study',10=>'bath');
        $dty = (int)$dty;
        return isset($map[$dty]) ? $map[$dty] : '';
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

    /** 已废弃：进入会客大厅不再自动发放或摆放家具。 */
    public static function ensureHallFurniture($playerId, $house)
    {
        return;
    }

    public static function placedInRoom($playerHouseId, $roomCode)
    {
        $playerHouseId = (int)$playerHouseId;
        $roomCode = (string)$roomCode;
        if ($playerHouseId <= 0 || $roomCode === '' || !HouseDb::schemaReady()) return array();
        $db = ItemDb::conn();
        $sql = "SELECT fd.code,fd.name,pf.furniture_level,sl.sort_order,hf.id
                FROM xy_house_furniture hf
                INNER JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id
                INNER JOIN xy_furniture_def fd ON fd.id=pf.furniture_id AND fd.enabled=1
                LEFT JOIN xy_house_slot_def sl ON sl.id=hf.slot_id
                WHERE hf.player_house_id=? AND hf.room_code=? AND hf.is_placed=1
                ORDER BY sl.sort_order,hf.id";
        $st = $db->prepare($sql);
        if (!$st) return array();
        $st->bind_param('is', $playerHouseId, $roomCode);
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result();
        $out = array();
        while ($res && ($row = $res->fetch_assoc())) $out[] = $row;
        $st->close();
        return $out;
    }

    public static function renderRoomFurniture($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $mapDtx, $mapDty)
    {
        if ((int)$mapDtx !== 92) return;
        $room = self::roomCodeByDty($mapDty);
        if ($room === '') return;
        $house = self::currentHouse($wjid);
        if (!$house) return;
        $playerHouseId = isset($house['player_house_id']) ? (int)$house['player_house_id'] : 0;
        if ($playerHouseId <= 0) return;
        self::ensurePalaceScepter($house);
        $ownerId = isset($house['owner_player_id']) ? (int)$house['owner_player_id'] : 0;
        if ($ownerId > 0 && class_exists('Hxxy\\Module\\House\\GuanJiaJiaJu')) {
            foreach (\Hxxy\Module\House\GuanJiaJiaJu::roomPieces($ownerId, $room) as $piece) {
                $code = isset($piece['code']) ? (string)$piece['code'] : '';
                $name = isset($piece['name']) ? (string)$piece['name'] : '';
                if ($code === '' || $name === '') continue;
                $cmid++;
                $cdid[] = $cmid;
                $clj[] = 765;
                $npc[] = $code;
                $url = 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmid . '&&sid=' . rawurlencode((string)$a1);
                echo "<a href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "'><font color='blue'>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</font></a><br/>";
            }
        }
        $placed = self::placedInRoom($playerHouseId, $room);
        foreach ($placed as $row) {
            $code = isset($row['code']) ? (string)$row['code'] : '';
            $name = isset($row['name']) ? (string)$row['name'] : '';
            if ($code === '' || $name === '') continue;
            $lv = (int)$row['furniture_level'];
            $label = \Hxxy\Module\House\FurnitureBook::starName($name, $lv);
            $cmid++;
            $cdid[] = $cmid;
            $clj[] = 765;
            $npc[] = $code;
            $url = 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmid . '&&sid=' . rawurlencode((string)$a1);
            echo "<a href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "'><font color='blue'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</font></a><br/>";
        }
    }

    /** 会客大厅在「请选择出口」前输出「发现新区域」和进入开封广场。成功处理返回 true。 */
    public static function renderDiscoverExit($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $mapDtx, $mapDty, $loc)
    {
        if ((int)$mapDtx !== 92 || (int)$mapDty !== 0) return false;
        if (!is_array($loc) || empty($loc['exits']) || !isset($loc['exits']['out'])) return false;
        $exit = $loc['exits']['out'];
        $label = isset($exit['label']) ? $exit['label'] : (isset($exit['name']) ? $exit['name'] : '进入开封广场');
        echo "发现新区域<br/>";
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 3;
        $npc[] = 'go_out';
        $url = 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmid . '&&sid=' . rawurlencode((string)$a1);
        echo "<a href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</a><br/>";
        return true;
    }
}
