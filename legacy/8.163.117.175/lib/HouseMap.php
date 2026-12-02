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

/**
 * 住宅地图适配器：住宅内外统一由 xy002 -> mapid.php -> MapRenderer 分发。
 * 住宅资料、房间和通道全部读取数据库；user.ini 只保存玩家当前所在住宅/房间状态。
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/HouseDb.php';
require_once __DIR__ . '/ItemDb.php';

class HouseMap
{
    const SECTION = '住宅地图';

    private static function playerIni($playerId)
    {
        $playerId = (int)$playerId;
        $path = 'ache/' . $playerId . '/user.ini';
        if (!class_exists('iniFile') || !DbIniStore::isFile($path)) return null;
        return new iniFile($path);
    }

    public static function session($playerId)
    {
        $ini = self::playerIni($playerId);
        if (!$ini) return array('instance_id'=>0,'room_code'=>'','view'=>'map');
        $data = $ini->getCategory(self::SECTION);
        return array(
            'instance_id' => isset($data['instance_id']) ? (int)$data['instance_id'] : 0,
            'room_code' => isset($data['room_code']) ? preg_replace('/[^a-z0-9_]/i','',(string)$data['room_code']) : '',
            'view' => isset($data['view']) && $data['view'] === 'butler' ? 'butler' : 'map'
        );
    }

    public static function save($playerId, $instanceId, $roomCode, $view)
    {
        $ini = self::playerIni($playerId);
        if (!$ini) return false;
        $ini->updItem(self::SECTION, array(
            'instance_id' => (int)$instanceId,
            'room_code' => preg_replace('/[^a-z0-9_]/i','',(string)$roomCode),
            'view' => $view === 'butler' ? 'butler' : 'map'
        ));
        return true;
    }

    public static function clear($playerId)
    {
        $ini = self::playerIni($playerId);
        if (!$ini) return false;
        $ini->updItem(self::SECTION, array('instance_id'=>0,'room_code'=>'','view'=>'map'));
        return true;
    }

    /** 处理 xy002 收到的住宅指令；返回提示文字，空字符串表示正常。 */
    public static function handleRequest($playerId, $argument)
    {
        $playerId = (int)$playerId;
        $argument = trim((string)$argument);
        if ($argument === 'house_exit') {
            self::clear($playerId);
            return '';
        }

        // 兼容早期 156 房间链接：仍然由 xy002 接管，不再加载独立住宅页面。
        if (preg_match('/^house_enter_room:([0-9]+):([a-z0-9_]+)$/i', $argument, $m)) {
            $notice = self::handleRequest($playerId, 'house_enter:' . (int)$m[1]);
            if ($notice !== '') return $notice;
            $ctx = self::current($playerId);
            $roomCode = preg_replace('/[^a-z0-9_]/i','',$m[2]);
            if (!$ctx || !HouseDb::roomAccess($ctx['house']['house_type'], $roomCode)) {
                return '这个房间不存在或当前住宅类型尚未开放。';
            }
            self::save($playerId, $ctx['instance_id'], $roomCode, $roomCode === 'butler' ? 'butler' : 'map');
            return '';
        }

        if (preg_match('/^house_enter:([0-9]+)$/', $argument, $m)) {
            if (!HouseDb::schemaReady()) {
                self::clear($playerId);
                return '住宅数据库尚未安装完整，暂时无法进入。';
            }
            $instanceId = (int)$m[1];
            $house = $instanceId > 0 ? HouseDb::houseByInstance($instanceId) : HouseDb::activeHouse($playerId);
            if (!$house) {
                self::clear($playerId);
                return '你目前没有可进入的住宅，请前往开封广场房屋管理处购买。';
            }
            if (!HouseDb::canVisitHouse($house, $playerId)) {
                self::clear($playerId);
                return '你没有进入这套住宅的权限。';
            }
            $instanceId = isset($house['instance_id']) ? (int)$house['instance_id'] : (int)$house['house_instance_id'];
            if (!HouseDb::roomAccess($house['house_type'], 'hall')) {
                self::clear($playerId);
                return '这套住宅没有开放会客大厅，暂时无法进入。';
            }
            self::save($playerId, $instanceId, 'hall', 'map');
            return '';
        }

        if ($argument === 'house_butler') {
            $ctx = self::current($playerId);
            if (!$ctx) return '请先进入住宅，再前往管家房。';
            if ($ctx['room_code'] !== 'butler') return '请先进入管家房，再与管家交谈。';
            self::save($playerId, $ctx['instance_id'], 'butler', 'butler');
            return '';
        }

        if ($argument === 'house_map') {
            $ctx = self::current($playerId);
            if (!$ctx) return '当前没有正在访问的住宅。';
            self::save($playerId, $ctx['instance_id'], $ctx['room_code'], 'map');
            return '';
        }

        if (preg_match('/^house_room:([a-z0-9_]+)$/i', $argument, $m)) {
            $ctx = self::current($playerId);
            $roomCode = preg_replace('/[^a-z0-9_]/i','',$m[1]);
            if (!$ctx || !HouseDb::roomAccess($ctx['house']['house_type'], $roomCode)) {
                return '这个房间不存在或当前住宅类型尚未开放。';
            }
            self::save($playerId, $ctx['instance_id'], $roomCode, 'map');
            return '';
        }
        return '';
    }

    /** 返回已验证的住宅上下文；无有效住宅状态返回 null。 */
    public static function current($playerId)
    {
        $s = self::session($playerId);
        if ($s['instance_id'] <= 0) return null;
        if (!HouseDb::schemaReady()) { self::clear($playerId); return null; }
        $house = HouseDb::houseByInstance($s['instance_id']);
        if (!$house || !HouseDb::canVisitHouse($house, (int)$playerId)) {
            self::clear($playerId);
            return null;
        }
        $roomCode = $s['room_code'] !== '' ? $s['room_code'] : 'hall';
        if (!HouseDb::roomAccess($house['house_type'], $roomCode)) {
            $roomCode = 'hall';
            self::save($playerId, (int)$s['instance_id'], $roomCode, 'map');
        }
        $room = HouseDb::roomInfo($roomCode);
        if (!$room) {
            self::clear($playerId);
            return null;
        }
        return array(
            'instance_id' => (int)$s['instance_id'],
            'player_house_id' => isset($house['player_house_id']) ? (int)$house['player_house_id'] : 0,
            'room_code' => $roomCode,
            'view' => $s['view'],
            'house' => $house,
            'room' => $room
        );
    }

    /** 从数据库房间连接生成 MapRenderer 可识别的地图结构。 */
    public static function location($ctx)
    {
        if (!is_array($ctx) || empty($ctx['room'])) return null;
        $room = $ctx['room'];
        $house = $ctx['house'];
        $loc = array(
            'name' => htmlspecialchars((string)$room['room_name'], ENT_QUOTES, 'UTF-8'),
            'desc' => htmlspecialchars((string)$house['house_name'], ENT_QUOTES, 'UTF-8') . ' · ' . htmlspecialchars((string)$room['description'], ENT_QUOTES, 'UTF-8'),
            'exits' => array(),
            'is_house_map' => 1
        );

        $prefix = array('up'=>'上:','down'=>'下:','left'=>'左:','right'=>'右:');
        foreach (HouseDb::roomLinks($ctx['room_code']) as $direction => $target) {
            $toRoom = isset($target['to_room_code']) ? $target['to_room_code'] : '';
            if ($toRoom === '' || !HouseDb::roomAccess($house['house_type'], $toRoom)) continue;
            $label = (isset($prefix[$direction]) ? $prefix[$direction] : '') . (string)$target['room_name'];
            $loc['exits'][$direction] = array(
                'name' => (string)$target['room_name'],
                'label' => htmlspecialchars($label, ENT_QUOTES, 'UTF-8'),
                'dtx' => 0,
                'dty' => 0
            );
        }
        $loc['exits']['out'] = array(
            'name' => '离开住宅',
            'label' => '离开住宅（返回原地点）',
            'dtx' => 0,
            'dty' => 0
        );

        // 管家作为地图上的 NPC 出现，点击后仍由 xy002 分发到管家交互界面。
        if ($ctx['room_code'] === 'butler') {
            $loc['npcs'] = array(array(
                'id' => 0,
                'npc_param' => 'house_butler',
                'name' => '住宅管家',
                'cmd' => 2,
                'color' => 'blue',
                'pos' => 'below_img'
            ));
        }

        // 显示本房间已摆放家具；家具定义/等级/属性仍全部以数据库为准。
        if (!empty($ctx['player_house_id'])) {
            $db = ItemDb::conn();
            $st = $db->prepare("SELECT sl.slot_name,fd.name,pf.furniture_level FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id JOIN xy_furniture_def fd ON fd.id=pf.furniture_id JOIN xy_house_slot_def sl ON sl.id=hf.slot_id WHERE hf.player_house_id=? AND hf.room_code=? AND hf.is_placed=1 ORDER BY sl.sort_order,hf.id");
            if ($st) {
                $pid = (int)$ctx['player_house_id'];
                $rc = (string)$ctx['room_code'];
                $st->bind_param('is', $pid, $rc);
                if ($st->execute()) {
                    $res = $st->get_result();
                    $items = array();
                    while ($res && ($r = $res->fetch_assoc())) {
                        $items[] = htmlspecialchars($r['slot_name'], ENT_QUOTES, 'UTF-8') . '：' . htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') . '（' . (int)$r['furniture_level'] . '级）';
                    }
                    if ($items) $loc['desc'] .= '<br>已摆放家具：' . implode('；', $items);
                }
                $st->close();
            }
        }
        return $loc;
    }

    /** 供 xy003/xy004/xy005/xy006 共用：在住宅内移动房间，不动世界地图坐标。 */
    public static function move($playerId, $direction)
    {
        $ctx = self::current($playerId);
        if (!$ctx) return false;
        $direction = strtolower((string)$direction);
        if ($direction === 'out' || $direction === 'leave') {
            self::clear($playerId);
            return true;
        }
        $links = HouseDb::roomLinks($ctx['room_code']);
        if (!isset($links[$direction])) return true;
        $target = $links[$direction];
        $toRoom = isset($target['to_room_code']) ? (string)$target['to_room_code'] : '';
        if ($toRoom !== '' && HouseDb::roomAccess($ctx['house']['house_type'], $toRoom)) {
            self::save($playerId, $ctx['instance_id'], $toRoom, 'map');
        }
        return true;
    }
}
