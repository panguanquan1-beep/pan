<?php
/**
 * 《西游踏凌霄》住宅系统数据层 V1，兼容 PHP 5.6。
 * 不读取旧 INI；只读取 xy_house_* / xy_furniture_* 新表。
 */
class HouseDb
{
    private static function db() { return ItemDb::conn(); }

    private static $schemaReady = null;

    public static function resetSchemaReadyForTest()
    {
        self::$schemaReady = null;
    }

    /** 管理页用来确认房屋表已经齐。缺表时返回 false，不在这里建表。 */
    public static function installSchema()
    {
        return self::schemaReady();
    }

    public static function schemaReady()
    {
        if (self::$schemaReady !== null) return self::$schemaReady;
        // 不能只检查表名：早期独立 GM V1 曾创建过同名但字段不兼容的旧表。
        // 只在进程首次（且持久标志缺失时）读取 information_schema。
        $required = array(
            'xy_house_schema' => array('schema_key','schema_value'),
            'xy_house_def' => array('id','code','name','house_type','description','base_price','currency','max_furniture','enabled','sort_order'),
            'xy_house_instance' => array('id','house_def_id','instance_code','house_name','world_map_code','location_code','location_name','world_x','world_y','entry_enabled','access_mode','instance_status'),
            'xy_player_house' => array('id','player_id','house_instance_id','ownership_status','acquired_at'),
            'xy_house_room_def' => array('room_code','room_name','map_x','map_y','sort_order','enabled'),
            'xy_house_type_room' => array('house_type','room_code','enabled'),
            'xy_house_room_link' => array('from_room_code','direction','to_room_code','sort_order','enabled'),
            'xy_house_slot_def' => array('id','room_code','slot_code','slot_name','enabled'),
            'xy_furniture_def' => array('id','code','name','category','description','max_level','base_price','currency','enabled','sort_order'),
            'xy_furniture_room' => array('furniture_id','room_code'),
            'xy_furniture_attr' => array('furniture_id','level','attr_key','attr_value','value_type'),
            'xy_player_furniture' => array('id','player_id','furniture_id','furniture_level','item_status','acquired_at'),
            'xy_house_furniture' => array('id','player_house_id','player_id','player_furniture_id','room_code','slot_id','is_placed','placed_at'),
            'xy_house_guest' => array('id','player_house_id','guest_player_id','permission','expires_at'),
            'xy_house_storage' => array('id','player_house_id','player_id','item_id','quantity'),
            'xy_house_log' => array('id','player_id','operator_id','action_code','object_type','object_id','detail')
        );
        class_exists('PatchFlag');
        $flag = 'house_sch_' . md5(serialize($required));
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            return self::$schemaReady = true;
        }
        $db = self::db();
        if (class_exists('PatchFlag', false) && $db && PatchFlag::has($db, $flag)) {
            return self::$schemaReady = true;
        }
        $tables = array_keys($required);
        $quoted = array();
        foreach ($tables as $table) $quoted[] = "'" . $db->real_escape_string($table) . "'";
        $sql = "SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN (" . implode(',', $quoted) . ")";
        $r = $db->query($sql);
        if (!$r) return self::$schemaReady = false;
        $found = array();
        while ($row = $r->fetch_assoc()) {
            if (!isset($found[$row['TABLE_NAME']])) $found[$row['TABLE_NAME']] = array();
            $found[$row['TABLE_NAME']][$row['COLUMN_NAME']] = 1;
        }
        $r->free();
        foreach ($required as $table => $columns) {
            if (empty($found[$table])) return self::$schemaReady = false;
            foreach ($columns as $column) {
                if (!isset($found[$table][$column])) return self::$schemaReady = false;
            }
        }
        if (class_exists('PatchFlag', false) && $db) PatchFlag::set($db, $flag);
        return self::$schemaReady = true;
    }

    public static function activeHouse($playerId)
    {
        $playerId = (int)$playerId;
        if ($playerId <= 0 || !self::schemaReady()) return null;
        $sql = "SELECT ph.id AS player_house_id, ph.player_id, ph.player_id AS owner_player_id, ph.house_instance_id,
                       hi.instance_code, hi.house_name, hi.world_map_code, hi.location_code,
                       hi.location_name, hi.world_x, hi.world_y, hi.access_mode,
                       hd.id AS house_def_id, hd.code AS house_code, hd.house_type, hd.name AS house_type_name
                FROM xy_player_house ph
                INNER JOIN xy_house_instance hi ON hi.id=ph.house_instance_id AND hi.entry_enabled=1
                INNER JOIN xy_house_def hd ON hd.id=hi.house_def_id AND hd.enabled=1
                WHERE ph.player_id=? AND ph.ownership_status='active' AND hi.instance_status='owned'
                LIMIT 1";
        $st = self::db()->prepare($sql);
        if (!$st) return null;
        $st->bind_param('i', $playerId);
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    public static function roomAccess($houseType, $roomCode)
    {
        $houseType = (string)$houseType;
        $roomCode = (string)$roomCode;
        if (!in_array($houseType, array('residence','mansion','official'), true)) return false;
        $st = self::db()->prepare("SELECT enabled FROM xy_house_type_room WHERE house_type=? AND room_code=? LIMIT 1");
        if (!$st) return false;
        $st->bind_param('ss', $houseType, $roomCode);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return ($row && (int)$row['enabled'] === 1);
    }

    public static function rooms($houseType, $includeLocked)
    {
        $houseType = (string)$houseType;
        if (!in_array($houseType, array('residence','mansion','official'), true)) return array();
        if ($includeLocked) {
            $sql = "SELECT r.*, IF(COALESCE(p.enabled,0)=1,1,0) AS has_access
                    FROM xy_house_room_def r LEFT JOIN xy_house_type_room p
                    ON p.room_code=r.room_code AND p.house_type=?
                    WHERE r.enabled=1 ORDER BY r.sort_order";
        } else {
            $sql = "SELECT r.*,1 AS has_access FROM xy_house_room_def r
                    INNER JOIN xy_house_type_room p ON p.room_code=r.room_code AND p.house_type=? AND p.enabled=1
                    WHERE r.enabled=1 ORDER BY r.sort_order";
        }
        $st = self::db()->prepare($sql);
        if (!$st) return array();
        $st->bind_param('s', $houseType);
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result(); $out = array();
        while ($res && ($row = $res->fetch_assoc())) $out[] = $row;
        $st->close();
        return $out;
    }

    public static function roomLinks($roomCode)
    {
        $roomCode = (string)$roomCode;
        $st = self::db()->prepare("SELECT l.direction,l.to_room_code,r.room_name
            FROM xy_house_room_link l INNER JOIN xy_house_room_def r ON r.room_code=l.to_room_code AND r.enabled=1
            WHERE l.from_room_code=? AND l.enabled=1 ORDER BY l.sort_order,l.id");
        if (!$st) return array();
        $st->bind_param('s', $roomCode);
        if (!$st->execute()) { $st->close(); return array(); }
        $res=$st->get_result(); $out=array();
        while ($res && ($row=$res->fetch_assoc())) $out[$row['direction']]=$row;
        $st->close();
        return $out;
    }

    /** 根据住宅实例 ID 读取房屋；用于世界地图上的官宅入口。 */
    public static function houseByInstance($instanceId)
    {
        $instanceId = (int)$instanceId;
        if ($instanceId <= 0 || !self::schemaReady()) return null;
        $sql = "SELECT ph.id AS player_house_id, ph.player_id AS owner_player_id,
                       ph.ownership_status, hi.id AS instance_id, hi.instance_code,
                       hi.house_name, hi.world_map_code, hi.location_code, hi.location_name,
                       hi.world_x, hi.world_y, hi.access_mode, hi.instance_status,
                       hd.id AS house_def_id, hd.code AS house_code, hd.house_type,
                       hd.name AS house_type_name
                FROM xy_house_instance hi
                INNER JOIN xy_house_def hd ON hd.id=hi.house_def_id AND hd.enabled=1
                LEFT JOIN xy_player_house ph ON ph.house_instance_id=hi.id AND ph.ownership_status='active'
                WHERE hi.id=? AND hi.entry_enabled=1 AND hi.instance_status<>'disabled'
                LIMIT 1";
        $st = self::db()->prepare($sql);
        if (!$st) return null;
        $st->bind_param('i', $instanceId);
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    /** 房屋访问控制：房主始终可进；public 公开；friends 需在访客表；private 仅房主。 */
    public static function canVisitHouse($house, $playerId)
    {
        if (!is_array($house)) return false;
        $playerId = (int)$playerId;
        if ($playerId <= 0) return false;
        if (isset($house['owner_player_id']) && (int)$house['owner_player_id'] === $playerId) return true;
        $mode = isset($house['access_mode']) ? (string)$house['access_mode'] : 'private';
        if ($mode === 'public') return true;
        if ($mode !== 'friends' || empty($house['player_house_id'])) return false;
        $houseId = (int)$house['player_house_id'];
        $st = self::db()->prepare("SELECT id FROM xy_house_guest
            WHERE player_house_id=? AND guest_player_id=?
              AND permission IN ('visit','room_use')
              AND (expires_at IS NULL OR expires_at>NOW()) LIMIT 1");
        if (!$st) return false;
        $st->bind_param('ii', $houseId, $playerId);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? true : false;
    }

    /** 读取单个房间定义。 */
    public static function roomInfo($roomCode)
    {
        $roomCode = (string)$roomCode;
        if ($roomCode === '') return null;
        $st = self::db()->prepare("SELECT * FROM xy_house_room_def WHERE room_code=? AND enabled=1 LIMIT 1");
        if (!$st) return null;
        $st->bind_param('s', $roomCode);
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }

    public static function placedFurnitureBonus($playerId)
    {
        $playerId = (int)$playerId;
        $bonus = array('hp'=>0,'mp'=>0,'atk'=>0,'def'=>0,'matk'=>0,'speed'=>0,
            'crit_rate'=>0,'crit_dmg'=>0,'dodge_rate'=>0,'hit_rate'=>0,'crit_resist'=>0,
            'lifesteal'=>0,'atk_ice'=>0,'atk_fire'=>0,'atk_thunder'=>0,
            'def_ice'=>0,'def_fire'=>0,'def_thunder'=>0,'ind_atk'=>0,'ind_def'=>0);
        if ($playerId <= 0 || !self::schemaReady()) return self::jiaGuanJia($playerId, $bonus);
        if (class_exists('HouseFurniture')) {
            class_exists('HouseFurniture');
            $house = self::activeHouse($playerId);
            if ($house) HouseFurniture::ensurePalaceScepter($house);
        }
        // 帝王权杖只登记了 1 级各元素+200，实际加成按当前等级叠加：200 x 等级。
        $sql = "SELECT a.attr_key,a.value_type,SUM(
                    a.attr_value * IF(fd.code='master_diwang_quanzhang' AND a.level>0,
                        pf.furniture_level / a.level, 1)
                ) AS total_value
                FROM xy_house_furniture hf
                INNER JOIN xy_player_house ph ON ph.id=hf.player_house_id AND ph.player_id=hf.player_id AND ph.ownership_status='active'
                INNER JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id AND pf.item_status='placed'
                INNER JOIN xy_furniture_def fd ON fd.id=pf.furniture_id AND fd.enabled=1
                INNER JOIN xy_furniture_attr a ON a.furniture_id=pf.furniture_id AND a.level=(
                    SELECT MAX(a2.level) FROM xy_furniture_attr a2
                    WHERE a2.furniture_id=pf.furniture_id AND a2.level<=pf.furniture_level
                )
                WHERE hf.player_id=? AND hf.is_placed=1
                GROUP BY a.attr_key,a.value_type";
        $st=self::db()->prepare($sql);
        if (!$st) return self::jiaGuanJia($playerId, $bonus);
        $st->bind_param('i',$playerId);
        if (!$st->execute()) { $st->close(); return self::jiaGuanJia($playerId, $bonus); }
        $res=$st->get_result();
        while ($res && ($row=$res->fetch_assoc())) {
            $key=$row['attr_key'];
            if (preg_match('/^[a-z][a-z0-9_]{0,31}$/',$key)) {
                if (isset($row['value_type']) && $row['value_type']==='percent') $key .= '_pct';
                if (!isset($bonus[$key])) $bonus[$key]=0;
                $bonus[$key]+=(float)$row['total_value'];
            }
        }
        $st->close();
        return self::jiaGuanJia($playerId, $bonus);
    }

    private static function jiaGuanJia($playerId, $bonus)
    {
        if (!is_array($bonus)) $bonus = array();
        if (class_exists('Hxxy\\Module\\House\\GuanJiaJiaJu')) {
            \Hxxy\Module\House\GuanJiaJiaJu::heRu((int)$playerId, $bonus);
        }
        return $bonus;
    }

    public static function applyFurnitureBonus($playerId, &$stats)
    {
        if (!is_array($stats)) $stats=array();
        $bonus=self::placedFurnitureBonus($playerId);
        foreach ($bonus as $key=>$value) {
            if (substr($key,-4)==='_pct') {
                $baseKey=substr($key,0,-4);
                if (!isset($stats[$baseKey])) $stats[$baseKey]=0;
                $stats[$baseKey]+=$stats[$baseKey]*$value/100;
            } else {
                if (!isset($stats[$key])) $stats[$key]=0;
                $stats[$key]+=$value;
            }
        }
        return $bonus;
    }

    public static function officialHousesAt($mapCode, $locationCode)
    {
        if (!self::schemaReady()) return array();
        $mapCode=(string)$mapCode; $locationCode=(string)$locationCode;
        $sql="SELECT hi.id,hi.instance_code,hi.house_name,hi.location_name,hi.access_mode,
                     ph.player_id,hd.house_type
              FROM xy_house_instance hi
              INNER JOIN xy_house_def hd ON hd.id=hi.house_def_id AND hd.house_type='official' AND hd.enabled=1
              LEFT JOIN xy_player_house ph ON ph.house_instance_id=hi.id AND ph.ownership_status='active'
              WHERE hi.entry_enabled=1 AND hi.instance_status<>'disabled'
                AND hi.world_map_code=? AND hi.location_code=? ORDER BY hi.id";
        $st=self::db()->prepare($sql);
        if (!$st) return array();
        $st->bind_param('ss',$mapCode,$locationCode);
        if (!$st->execute()) { $st->close(); return array(); }
        $res=$st->get_result(); $out=array();
        while ($res && ($row=$res->fetch_assoc())) $out[]=$row;
        $st->close(); return $out;
    }
}
?>
