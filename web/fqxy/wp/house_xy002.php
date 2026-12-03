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
 * 住宅地图由 xy002 统一分发。
 * 所有住宅房间、管家交互、家具购买/升级/摆放/收回都通过原版 cmd 链接回到页面 2。
 * 界面采用原版 WAP 文字流：白底、黑字、蓝色下划线链接，不使用卡片/表格/独立表单。
 * PHP 5.6 兼容；住宅/家具定义与玩家家具数据只读写数据库。
 */
require_once __DIR__ . '/house_common.php';
require_once dirname(dirname(__DIR__)) . '/lib/ItemDb.php';
require_once __DIR__ . '/../../lib/CurrencyDb.php';
require_once dirname(dirname(__DIR__)) . '/lib/PlayerStore.php';

if (!function_exists('xy2h_h')) {
    function xy2h_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    function xy2h_one($db, $sql, $types, $params) {
        $st = $db->prepare($sql);
        if (!$st) return null;
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? $row : null;
    }
    function xy2h_rows($db, $sql, $types, $params) {
        $st = $db->prepare($sql);
        if (!$st) return array();
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result();
        $out = array();
        while ($res && ($r = $res->fetch_assoc())) $out[] = $r;
        $st->close();
        return $out;
    }
    function xy2h_exec($db, $sql, $types, $params) {
        $st = $db->prepare($sql);
        if (!$st) return false;
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        $ok = $st->execute();
        $st->close();
        return $ok;
    }
    function xy2h_exec_affected($db, $sql, $types, $params) {
        $st = $db->prepare($sql);
        if (!$st) return -1;
        if ($types !== '') {
            $refs = array($types);
            foreach ($params as $i => $v) $refs[] = &$params[$i];
            call_user_func_array(array($st, 'bind_param'), $refs);
        }
        $ok = $st->execute();
        $affected = $ok ? (int)$st->affected_rows : -1;
        $st->close();
        return $affected;
    }
    function xy2h_link($label, $instanceId, $room, $action, $objectId, $arg) {
        $room = preg_replace('/[^a-z0-9_]/i', '', (string)$room);
        $action = preg_replace('/[^a-z0-9_]/i', '', (string)$action);
        $arg = preg_replace('/[^a-zA-Z0-9_:\-]/', '', (string)$arg);
        $payload = 'HX2__' . (int)$instanceId . '__' . $room . '__' . $action . '__' . (int)$objectId . '__' . $arg;
        return cmd_a($label, 2, $payload, 'blue');
    }
    function xy2h_attr_text($db, $furnitureId, $level) {
        $furnitureId = (int)$furnitureId;
        $level = (int)$level;
        if ($level < 1) $level = 1;
        $rows = xy2h_rows($db, 'SELECT attr_key,attr_value,value_type FROM xy_furniture_attr WHERE furniture_id=? AND level=? ORDER BY attr_key', 'ii', array($furnitureId, $level));
        if (!$rows) {
            $rows = xy2h_rows($db, 'SELECT attr_key,attr_value,value_type,level FROM xy_furniture_attr WHERE furniture_id=? AND level=(SELECT MAX(level) FROM xy_furniture_attr WHERE furniture_id=? AND level<=?) ORDER BY attr_key', 'iii', array($furnitureId, $furnitureId, $level));
        }
        if (!$rows) return '暂无属性加成';
        $def = xy2h_one($db, 'SELECT code FROM xy_furniture_def WHERE id=? LIMIT 1', 'i', array($furnitureId));
        if ($def && $def['code'] === 'master_diwang_quanzhang') {
            foreach ($rows as $i => $r) {
                $defined = isset($r['level']) ? (int)$r['level'] : 0;
                if ($defined <= 0) $defined = 1;
                $rows[$i]['attr_value'] = (float)$r['attr_value'] * $level / $defined;
            }
        }
        $names = array('hp'=>'生命','mp'=>'内力','atk'=>'物理攻击','def'=>'防御','matk'=>'魔法攻击','speed'=>'速度','crit_rate'=>'暴击率','crit_dmg'=>'暴击伤害','dodge_rate'=>'闪避','hit_rate'=>'命中','crit_resist'=>'抗暴','lifesteal'=>'吸血','atk_ice'=>'冰攻击','atk_fire'=>'火攻击','atk_thunder'=>'雷攻击','def_ice'=>'冰防御','def_fire'=>'火防御','def_thunder'=>'雷防御','ind_atk'=>'独立攻击','ind_def'=>'独立防御');
        $out = array();
        foreach ($rows as $r) {
            $k = (string)$r['attr_key'];
            $n = isset($names[$k]) ? $names[$k] : $k;
            $v = (float)$r['attr_value'];
            $vs = rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
            $out[] = $n . ' +' . $vs . ($r['value_type'] === 'percent' ? '%' : '');
        }
        return implode('，', $out);
    }
    function xy2h_money_name($currency) {
        if ($currency === 'silver') return '银两';
        if ($currency === 'goldbean') return '金豆';
        return (string)$currency;
    }
    function xy2h_pay($db, $pid, $currency, $amount, &$error) {
        $error = '';
        $pid = (int)$pid;
        $amount = (int)ceil((float)$amount);
        if ($amount <= 0) return true;
        if ($currency === 'silver') {
            if (!\Hxxy\Player\BagService::kai()->legacyDebit( $pid, $amount)) { $error = '银两不足或扣除失败，需要 ' . $amount . ' 两。'; return false; }
            return true;
        }
        if ($currency === 'goldbean') {
            $beanId = \Hxxy\Module\House\FurnitureBook::goldBeanItemId();
            if (ItemDb::qty($pid, $beanId) < $amount) { $error = '金豆不足，需要 ' . $amount . ' 个。'; return false; }
            if (!ItemDb::consume($pid, $beanId, $amount, 'house', 'furniture')) { $error = '扣除金豆失败。'; return false; }
            return true;
        }
        $error = '家具货币类型不受支持。';
        return false;
    }
    function xy2h_log($db, $pid, $action, $objectId, $detail) {
        $pid = (int)$pid; $objectId = (int)$objectId;
        $st = $db->prepare("INSERT INTO xy_house_log (player_id,operator_id,action_code,object_type,object_id,detail) VALUES (?,?,?,'furniture',?,?)");
        if ($st) {
            $action = (string)$action; $detail = (string)$detail;
            $st->bind_param('iisis', $pid, $pid, $action, $objectId, $detail);
            $st->execute(); $st->close();
        }
    }
    function xy2h_room_name($roomCode) {
        $names = array('hall'=>'会客大厅','jewelry'=>'珠宝阁','training'=>'演武厅','butler'=>'管家房','banquet'=>'大宴会厅','fishing'=>'钓鱼阁','master'=>'主人房','storage'=>'房屋仓库','alchemy'=>'炼丹室','study'=>'书房','bath'=>'浴室');
        return isset($names[$roomCode]) ? $names[$roomCode] : '住宅';
    }
}

$xy2h_pid = isset($wjid) ? (int)$wjid : 0;
$xy2h_raw = isset($npcc) ? (string)$npcc : '';
// 新格式只使用字母、数字和下划线，确保 iniFile 保存后 parse_ini_file 不会把分隔符当成运算符。
if (strpos($xy2h_raw, 'HX2__') === 0) {
    $xy2h_parts = explode('__', $xy2h_raw);
} else {
    // 兼容未更新前的旧 HX2|... 链接。
    $xy2h_parts = explode('|', $xy2h_raw);
}
$xy2h_instance = (isset($xy2h_parts[1]) && ctype_digit((string)$xy2h_parts[1])) ? (int)$xy2h_parts[1] : 0;
$xy2h_room = isset($xy2h_parts[2]) ? preg_replace('/[^a-z0-9_]/i', '', $xy2h_parts[2]) : 'hall';
$xy2h_action = isset($xy2h_parts[3]) ? preg_replace('/[^a-z0-9_]/i', '', $xy2h_parts[3]) : 'view';
$xy2h_object = (isset($xy2h_parts[4]) && ctype_digit((string)$xy2h_parts[4])) ? (int)$xy2h_parts[4] : 0;
$xy2h_arg = isset($xy2h_parts[5]) ? preg_replace('/[^a-zA-Z0-9_:\-]/', '', $xy2h_parts[5]) : '';
if (!in_array($xy2h_room, array('hall','jewelry','training','butler','banquet','fishing','master','storage','alchemy','study','bath'), true)) $xy2h_room = 'hall';
if (!in_array($xy2h_action, array('view','map','talk','catalog','inventory','detail','catalog_detail','choose_place','buy','upgrade','place','recall','leave_cross','leave_home'), true)) $xy2h_action = 'view';

$xy2h_db = ItemDb::conn();
$xy2h_message = '';
$xy2h_message_error = false;

if (!HouseDb::schemaReady()) {
    echo "<font color=red>住宅系统数据库结构不完整，暂时无法进入。</font><br>";
} else {
    if ($xy2h_instance > 0) {
        $xy2h_house = HouseDb::houseByInstance($xy2h_instance);
    } else {
        $xy2h_house = HouseDb::activeHouse($xy2h_pid);
        if ($xy2h_house && isset($xy2h_house['house_instance_id'])) $xy2h_instance = (int)$xy2h_house['house_instance_id'];
    }

    if (!$xy2h_house) {
        echo "你目前还没有可进入的住宅。<br>";
        echo "请前往开封广场房屋管理处购买住宅。<br>";
        echo cmd_a('前往房屋管理处', 174, 0, 'blue') . "<br>";
        echo cmd_a('返回游戏', 2, 0, 'blue') . "<br>";
    } elseif (!HouseDb::canVisitHouse($xy2h_house, $xy2h_pid)) {
        echo "<font color=red>你没有进入这套住宅的权限。</font><br>";
        echo cmd_a('返回游戏', 2, 0, 'blue') . "<br>";
    } elseif (!HouseDb::roomInfo($xy2h_room) || !HouseDb::roomAccess($xy2h_house['house_type'], $xy2h_room)) {
        $xy2h_room = 'hall';
        $xy2h_action = 'view';
        echo "该房间不属于此类住宅的开放范围，已返回会客大厅。<br>";
    }

    // 从住宅离开时，直接写回原版 user.ini 地图坐标，再调用原版 mapid.php 渲染世界地图。
    if (isset($xy2h_house) && $xy2h_house && HouseDb::canVisitHouse($xy2h_house, $xy2h_pid)
        && in_array($xy2h_action, array('leave_cross','leave_home'), true)) {
        $xy2h_target_x = 1;
        $xy2h_target_y = 0;
        if ($xy2h_action === 'leave_home') {
            $xy2h_target_x = isset($xy2h_house['world_map_code']) ? (int)$xy2h_house['world_map_code'] : -1;
            $xy2h_target_y = isset($xy2h_house['location_code']) ? (int)$xy2h_house['location_code'] : -1;
            $xy2h_target_name = isset($xy2h_house['location_name']) ? trim((string)$xy2h_house['location_name']) : '';
            if ($xy2h_target_x < 0 || $xy2h_target_y < 0 || $xy2h_target_name === '') {
                echo "这套住宅尚未设置有效的世界地图所在地。<br>";
                echo xy2h_link('返回管家对话', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
                return;
            }
        }
        $xy2h_user_ini = dirname(__DIR__) . '/ache/' . $xy2h_pid . '/user.ini';
        if (DbIniStore::isFile($xy2h_user_ini)) {
            if (!class_exists('iniFile')) require_once dirname(__DIR__) . '/class/iniclass.php';
            $xy2h_user_store = new iniFile($xy2h_user_ini);
            $xy2h_user_store->updItem('地图坐标', array('x' => $xy2h_target_x, 'y' => $xy2h_target_y));
            // 复用游戏本身的地图渲染、NPC、出口和发现新区域显示，不另做住宅外部地图。
            include('./map/mapid.php');
            return;
        }
        echo "无法读取玩家地图资料，暂时不能离开住宅。<br>";
        echo xy2h_link('返回管家对话', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
        return;
    }

    if (isset($xy2h_house) && $xy2h_house && HouseDb::canVisitHouse($xy2h_house, $xy2h_pid) && HouseDb::roomAccess($xy2h_house['house_type'], $xy2h_room)) {
        $xy2h_is_owner = isset($xy2h_house['owner_player_id']) && (int)$xy2h_house['owner_player_id'] === $xy2h_pid && !empty($xy2h_house['player_house_id']);
        $xy2h_player_house_id = $xy2h_is_owner ? (int)$xy2h_house['player_house_id'] : (isset($xy2h_house['player_house_id']) ? (int)$xy2h_house['player_house_id'] : 0);
        $xy2h_room_info = HouseDb::roomInfo($xy2h_room);

        // 操作通过原版一次性 cmd 超链接触发；刷新同一 cmd 会被游戏原有防刷新机制拦截。
        if (in_array($xy2h_action, array('buy','upgrade','place','recall'), true)) {
            if (!$xy2h_is_owner || $xy2h_room !== 'butler') {
                $xy2h_message = '只有房屋主人可以在管家房操作家具。';
                $xy2h_message_error = true;
            } else {
                // 同步银两数据库镜像后再开启事务，避免过期 ini 覆盖余额。
                $xy2h_db->begin_transaction();
                $xy2h_ok = false;
                $xy2h_err = '操作失败，请检查家具配置。';

                $__hbDone = false;
                if ($xy2h_action === 'buy' || $xy2h_action === 'upgrade') {
                    $__defCode = null;
                    if ($xy2h_action === 'buy') {
                        $__d0 = xy2h_one($xy2h_db, 'SELECT code FROM xy_furniture_def WHERE id=? AND enabled=1 LIMIT 1', 'i', array($xy2h_object));
                        $__defCode = $__d0 ? $__d0['code'] : null;
                    } else {
                        $__d0 = xy2h_one($xy2h_db, 'SELECT fd.code FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? LIMIT 1', 'ii', array($xy2h_object, $xy2h_pid));
                        $__defCode = $__d0 ? $__d0['code'] : null;
                    }
                    $__cat = $__defCode ? \Hxxy\Module\House\FurnitureBook::itemByCode($__defCode) : null;
                    if ($__cat) {
                        $xy2h_db->rollback();
                        if ($xy2h_action === 'buy') $flash = \Hxxy\Module\House\HouseKeeper::craft($xy2h_pid, $xy2h_house, $__cat['orig_id']);
                        else $flash = \Hxxy\Module\House\HouseKeeper::upgrade($xy2h_pid, $xy2h_house, $__cat['orig_id']);
                        $xy2h_ok = !empty($flash['ok']);
                        $xy2h_err = $flash['msg'];
                        $__hbDone = true;
                    }
                }
                if ($__hbDone) {
                    $xy2h_message = $xy2h_err;
                    $xy2h_message_error = !$xy2h_ok;
                    $xy2h_action = 'talk';
                } elseif ($xy2h_action === 'buy') {
                    $def = xy2h_one($xy2h_db, 'SELECT id,name,category,base_price,currency,max_level FROM xy_furniture_def WHERE id=? AND enabled=1 LIMIT 1 FOR UPDATE', 'i', array($xy2h_object));
                    $compatible = $def ? xy2h_one($xy2h_db, "SELECT 1 AS ok FROM xy_furniture_room fr JOIN xy_house_type_room tr ON tr.room_code=fr.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_house_slot_def sl ON sl.room_code=fr.room_code AND sl.enabled=1 AND (sl.furniture_category='' OR sl.furniture_category=?) WHERE fr.furniture_id=? LIMIT 1", 'ssi', array($xy2h_house['house_type'], $def['category'], $xy2h_object)) : null;
                    if (!$def || !$compatible) {
                        $xy2h_err = '这件家具不存在、未上架，或当前住宅不能使用。';
                    } else {
                        $payError = '';
                        $cost = (int)ceil((float)$def['base_price']);
                        $fuKuan = xy2h_pay($xy2h_db, $xy2h_pid, (string)$def['currency'], $cost, $payError);
                        if ($fuKuan && xy2h_exec($xy2h_db, "INSERT INTO xy_player_furniture (player_id,furniture_id,furniture_level,item_status,acquired_at) VALUES (?,?,1,'inventory',NOW())", 'ii', array($xy2h_pid, $xy2h_object))) {
                            $newId = (int)$xy2h_db->insert_id;
                            xy2h_log($xy2h_db, $xy2h_pid, 'furniture_buy', $newId, $def['name'] . ' / ' . $cost . ' ' . $def['currency']);
                            $xy2h_ok = true;
                            $xy2h_err = '购买成功！' . $def['name'] . ' 已放入家具列表。';
                        } else {
                            if ($fuKuan && (string)$def['currency'] === 'silver') {
                                \Hxxy\Player\BagService::kai()->legacyAdjust($xy2h_pid, (string)$cost, 'bag');
                            }
                            $xy2h_err = $payError !== '' ? $payError : '购买家具失败。';
                        }
                    }
                } elseif ($xy2h_action === 'upgrade') {
                    $item = xy2h_one($xy2h_db, "SELECT pf.id,pf.furniture_level,fd.id AS furniture_id,fd.code,fd.name,fd.base_price,fd.currency,fd.max_level FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status IN ('inventory','placed') AND fd.enabled=1 LIMIT 1 FOR UPDATE", 'ii', array($xy2h_object, $xy2h_pid));
                    $xy2h_max_lv = $item ? (int)$item['max_level'] : 0;
                    if ($item && isset($item['code']) && $item['code'] === 'master_diwang_quanzhang' && class_exists(\Hxxy\Module\House\FurnitureBook::class)) {
                        $xy2h_max_lv = \Hxxy\Module\House\FurnitureBook::scepterSafetyLevelCap();
                    }
                    if (!$item) $xy2h_err = '找不到这件家具，无法升级。';
                    elseif ((int)$item['furniture_level'] >= $xy2h_max_lv) $xy2h_err = '这件家具已经达到最高等级。';
                    else {
                        $from = (int)$item['furniture_level']; $to = $from + 1;
                        $cost = (int)ceil((float)$item['base_price'] * $from); $payError = '';
                        $fuKuan = xy2h_pay($xy2h_db, $xy2h_pid, (string)$item['currency'], $cost, $payError);
                        if ($fuKuan && xy2h_exec_affected($xy2h_db, 'UPDATE xy_player_furniture SET furniture_level=? WHERE id=? AND player_id=? AND furniture_level=?', 'iiii', array($to, $xy2h_object, $xy2h_pid, $from)) === 1) {
                            xy2h_log($xy2h_db, $xy2h_pid, 'furniture_upgrade', $xy2h_object, $item['name'] . ' ' . $from . '→' . $to . ' / ' . $cost);
                            $xy2h_ok = true; $xy2h_err = '升级成功！' . $item['name'] . ' 已升至 ' . $to . ' 级。';
                        } else {
                            if ($fuKuan && (string)$item['currency'] === 'silver') {
                                \Hxxy\Player\BagService::kai()->legacyAdjust($xy2h_pid, (string)$cost, 'bag');
                            }
                            $xy2h_err = $payError !== '' ? $payError : '家具升级失败。';
                        }
                    }
                } elseif ($xy2h_action === 'place') {
                    $placeParts = explode(':', $xy2h_arg, 2);
                    $targetRoom = isset($placeParts[0]) ? preg_replace('/[^a-z0-9_]/i', '', $placeParts[0]) : '';
                    $slotId = (isset($placeParts[1]) && ctype_digit($placeParts[1])) ? (int)$placeParts[1] : 0;
                    $item = xy2h_one($xy2h_db, "SELECT pf.id,pf.furniture_id,fd.name,fd.category FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status='inventory' AND fd.enabled=1 LIMIT 1 FOR UPDATE", 'ii', array($xy2h_object, $xy2h_pid));
                    $roomOk = ($item && HouseDb::roomAccess($xy2h_house['house_type'], $targetRoom)) ? xy2h_one($xy2h_db, 'SELECT 1 AS ok FROM xy_furniture_room WHERE furniture_id=? AND room_code=? LIMIT 1', 'is', array((int)$item['furniture_id'], $targetRoom)) : null;
                    $slot = $item ? xy2h_one($xy2h_db, "SELECT id,slot_name FROM xy_house_slot_def WHERE id=? AND room_code=? AND enabled=1 AND (furniture_category='' OR furniture_category=?) LIMIT 1", 'iss', array($slotId, $targetRoom, $item['category'])) : null;
                    if (!$item || !$roomOk || !$slot || !$xy2h_player_house_id) {
                        $xy2h_err = '家具、房间或摆放位置不匹配。';
                    } else {
                        $cap = xy2h_one($xy2h_db, 'SELECT max_furniture FROM xy_house_def WHERE id=? LIMIT 1', 'i', array((int)$xy2h_house['house_def_id']));
                        $count = xy2h_one($xy2h_db, 'SELECT COUNT(*) AS n FROM xy_house_furniture WHERE player_house_id=? AND is_placed=1', 'i', array($xy2h_player_house_id));
                        $used = xy2h_one($xy2h_db, 'SELECT id FROM xy_house_furniture WHERE player_house_id=? AND room_code=? AND slot_id=? AND is_placed=1 LIMIT 1 FOR UPDATE', 'isi', array($xy2h_player_house_id, $targetRoom, $slotId));
                        if ($used) $xy2h_err = '这个位置已经摆放了家具。';
                        elseif ($cap && $count && (int)$count['n'] >= (int)$cap['max_furniture']) $xy2h_err = '住宅摆放家具数量已达到上限。';
                        else {
                            $now = date('Y-m-d H:i:s');
                            if (xy2h_exec($xy2h_db, 'INSERT INTO xy_house_furniture (player_house_id,player_id,player_furniture_id,room_code,slot_id,is_placed,placed_at) VALUES (?,?,?,?,?,1,?)', 'iiisis', array($xy2h_player_house_id, $xy2h_pid, $xy2h_object, $targetRoom, $slotId, $now)) && xy2h_exec_affected($xy2h_db, "UPDATE xy_player_furniture SET item_status='placed' WHERE id=? AND player_id=? AND item_status='inventory'", 'ii', array($xy2h_object, $xy2h_pid)) === 1) {
                                xy2h_log($xy2h_db, $xy2h_pid, 'furniture_place', $xy2h_object, $item['name'] . ' / ' . $targetRoom . ' / ' . $slot['slot_name']);
                                $xy2h_ok = true; $xy2h_err = '摆放成功！' . $item['name'] . ' 已放置到' . xy2h_room_name($targetRoom) . '。';
                            } else $xy2h_err = '摆放家具失败。';
                        }
                    }
                } elseif ($xy2h_action === 'recall') {
                    $place = xy2h_one($xy2h_db, 'SELECT hf.id,hf.room_code,fd.name FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE hf.player_house_id=? AND hf.player_id=? AND pf.id=? AND hf.is_placed=1 LIMIT 1 FOR UPDATE', 'iii', array($xy2h_player_house_id, $xy2h_pid, $xy2h_object));
                    if (!$place) $xy2h_err = '没有找到这件已摆放的家具。';
                    elseif (xy2h_exec($xy2h_db, 'DELETE FROM xy_house_furniture WHERE id=?', 'i', array((int)$place['id'])) && xy2h_exec($xy2h_db, "UPDATE xy_player_furniture SET item_status='inventory' WHERE id=? AND player_id=?", 'ii', array($xy2h_object, $xy2h_pid))) {
                        xy2h_log($xy2h_db, $xy2h_pid, 'furniture_recall', $xy2h_object, $place['name'] . ' / ' . $place['room_code']);
                        $xy2h_ok = true; $xy2h_err = '已收回家具：' . $place['name'] . '。';
                    }
                }

                if (empty($__hbDone)) {
                    if ($xy2h_ok) $xy2h_db->commit(); else $xy2h_db->rollback();
                    $xy2h_message = $xy2h_err;
                    $xy2h_message_error = !$xy2h_ok;
                }
            }
            // 家具操作完成后回到管家 NPC 对话，不把家具清单直接铺在房间地图上。
            $xy2h_action = 'talk';
        }

        // 地图标题行沿用原版：地点名 + 未接/任务/刷新。
        echo xy2h_h($xy2h_room_info['room_name']);
        echo cmd_a('未接', 750, 'weijie', 'blue') . '|' . cmd_a('任务', 750, 'renwu', 'blue') . '|';
        echo xy2h_link('刷新', $xy2h_instance, $xy2h_room, 'view', 0, '') . "<br>";
        if ($xy2h_message !== '') echo ($xy2h_message_error ? '<font color=red>' : '<font color=black>') . xy2h_h($xy2h_message) . '</font><br>';

        if ($xy2h_action === 'map') {
            echo "住宅小地图<br>";
            $mapRooms = HouseDb::rooms($xy2h_house['house_type'], true);
            $roomGrid = array();
            foreach ($mapRooms as $mr) {
                $mx = (int)$mr['map_x']; $my = (int)$mr['map_y'];
                if ($mx < -2 || $mx > 2 || $my < -2 || $my > 2) continue;
                $roomGrid[$my][$mx] = $mr;
            }
            for ($my = -2; $my <= 2; $my++) {
                $line = array();
                for ($mx = -2; $mx <= 2; $mx++) {
                    if (!isset($roomGrid[$my][$mx])) continue;
                    $mr = $roomGrid[$my][$mx];
                    if ((int)$mr['has_access'] === 1) $line[] = xy2h_link(xy2h_h($mr['room_name']), $xy2h_instance, $mr['room_code'], 'view', 0, '');
                    else $line[] = '<font color=gray>' . xy2h_h($mr['room_name']) . '</font>';
                }
                if ($line) echo implode('　', $line) . "<br>";
            }
            echo xy2h_link('返回当前房间', $xy2h_instance, $xy2h_room, 'view', 0, '') . "<br>";
        } elseif ($xy2h_room === 'butler') {
            // 管家房地图只显示 NPC 入口；家具操作必须先点击 NPC 进入对话。
            if ($xy2h_action === 'view') {
                echo "管家房里站着一位管家。<br>";
                echo xy2h_link('管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            } elseif ($xy2h_action === 'talk') {
                \Hxxy\Module\House\HouseKeeper::renderTalk($xy2h_pid, $a1, $cmid, $cdid, $clj, $npc, $xy2h_house);
            } elseif ($xy2h_action === 'catalog') {
                \Hxxy\Module\House\HouseKeeper::renderShop($xy2h_pid, $a1, $cmid, $cdid, $clj, $npc);
                return;
            } elseif ($xy2h_action === 'inventory') {
                \Hxxy\Module\House\HouseKeeper::renderInventory($xy2h_pid, $a1, $cmid, $cdid, $clj, $npc, null);
                return;
            } elseif ($xy2h_action === 'inventory_old_unused') {
                echo "我的家具<br>";
                if (!$xy2h_is_owner) {
                    echo "只有房屋主人可以查看和管理家具。<br>";
                } else {
                    $owned = xy2h_rows($xy2h_db, "SELECT pf.id,pf.furniture_level,pf.item_status,fd.name FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.player_id=? AND pf.item_status IN ('inventory','placed') ORDER BY pf.id", 'i', array($xy2h_pid));
                    if (!$owned) echo "你还没有购买家具。<br>";
                    foreach ($owned as $it) {
                        $xy2h_nm = class_exists(\Hxxy\Module\House\FurnitureBook::class) ? \Hxxy\Module\House\FurnitureBook::starName($it['name'], (int)$it['furniture_level']) : ($it['name'] . '（' . (int)$it['furniture_level'] . '级）');
                        echo xy2h_link(xy2h_h($xy2h_nm), $xy2h_instance, 'butler', 'detail', (int)$it['id'], '') . '（' . ($it['item_status'] === 'placed' ? '已摆放' : '未摆放') . '）<br>';
                    }
                    echo "---------------------<br>已摆放家具分布<br>";
                    $roomOrder = array('hall','master','training','butler','fishing','alchemy','study','bath','jewelry','banquet','storage');
                    foreach ($roomOrder as $rc) {
                        if (!HouseDb::roomAccess($xy2h_house['house_type'], $rc)) continue;
                        $roomItems = $xy2h_player_house_id ? xy2h_rows($xy2h_db, 'SELECT pf.id,fd.name,pf.furniture_level FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE hf.player_house_id=? AND hf.room_code=? AND hf.is_placed=1 ORDER BY hf.slot_id,hf.id', 'is', array($xy2h_player_house_id, $rc)) : array();
                        echo xy2h_h(xy2h_room_name($rc));
                        if ($roomItems) {
                            echo ' ';
                            $first = true;
                            foreach ($roomItems as $placedItem) {
                                if (!$first) echo '|';
                                $xy2h_pnm = class_exists(\Hxxy\Module\House\FurnitureBook::class) ? \Hxxy\Module\House\FurnitureBook::starName($placedItem['name'], (int)$placedItem['furniture_level']) : $placedItem['name'];
                                echo xy2h_link(xy2h_h($xy2h_pnm), $xy2h_instance, 'butler', 'detail', (int)$placedItem['id'], '');
                                $first = false;
                            }
                        }
                        echo "<br>";
                    }
                    echo "---------------------<br>目前住宅已经为你提升属性如下：<br>";
                    $bonus = HouseDb::placedFurnitureBonus($xy2h_pid);
                    $statValue = function ($key) use ($bonus) {
                        $v = isset($bonus[$key]) ? (float)$bonus[$key] : 0;
                        $out = rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
                        $pctKey = $key . '_pct';
                        if (isset($bonus[$pctKey]) && (float)$bonus[$pctKey] != 0) {
                            $pct = rtrim(rtrim(number_format((float)$bonus[$pctKey], 2, '.', ''), '0'), '.');
                            $out .= '（+' . $pct . '%）';
                        }
                        return $out;
                    };
                    echo '生命上限：' . $statValue('hp') . '　内力上限：' . $statValue('mp') . "<br>";
                    echo '物理攻击：' . $statValue('atk') . '　魔法攻击：' . $statValue('matk') . "<br>";
                    echo '防御上限：' . $statValue('def') . "<br>";
                    echo '攻击元素：冰+' . $statValue('atk_ice') . ' 火+' . $statValue('atk_fire') . ' 雷+' . $statValue('atk_thunder') . "<br>";
                    echo '防御元素：冰+' . $statValue('def_ice') . ' 火+' . $statValue('def_fire') . ' 雷+' . $statValue('def_thunder') . "<br>";
                    echo '独立防御：' . $statValue('ind_def') . "<br>";
                    echo '独立攻击：' . $statValue('ind_atk') . "<br>";
                }
                echo xy2h_link('返回管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            } elseif ($xy2h_action === 'catalog_detail') {
                $f = xy2h_one($xy2h_db, 'SELECT id,name,description,category,base_price,currency,max_level FROM xy_furniture_def WHERE id=? AND enabled=1 LIMIT 1', 'i', array($xy2h_object));
                if (!$f) echo "这件家具不存在或已经下架。<br>";
                else {
                    echo xy2h_h($f['name']) . "<br>";
                    if ($f['description'] !== '') echo xy2h_h($f['description']) . "<br>";
                    echo '价格：' . (int)ceil((float)$f['base_price']) . xy2h_h(xy2h_money_name($f['currency'])) . "<br>最高等级：" . (int)$f['max_level'] . "级<br>1级属性：" . xy2h_h(xy2h_attr_text($xy2h_db, $f['id'], 1)) . "<br>";
                    if ($xy2h_is_owner) echo xy2h_link('购买', $xy2h_instance, 'butler', 'buy', (int)$f['id'], '') . "<br>";
                }
                echo xy2h_link('返回家具商店', $xy2h_instance, 'butler', 'catalog', 0, '') . "<br>";
                echo xy2h_link('返回管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            } elseif ($xy2h_action === 'detail') {
                $it = xy2h_one($xy2h_db, "SELECT pf.id,pf.furniture_id,pf.furniture_level,pf.item_status,fd.code,fd.name,fd.description,fd.base_price,fd.currency,fd.max_level,hf.room_code,rd.room_name,sl.slot_name FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id LEFT JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id AND hf.player_id=pf.player_id AND hf.is_placed=1 LEFT JOIN xy_house_room_def rd ON rd.room_code=hf.room_code LEFT JOIN xy_house_slot_def sl ON sl.id=hf.slot_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status IN ('inventory','placed') LIMIT 1", 'ii', array($xy2h_object, $xy2h_pid));
                if (!$it) echo "找不到这件家具。<br>";
                else {
                    $xy2h_dname = class_exists(\Hxxy\Module\House\FurnitureBook::class) ? \Hxxy\Module\House\FurnitureBook::starName($it['name'], (int)$it['furniture_level']) : ($it['name'] . '（' . (int)$it['furniture_level'] . '级）');
                    echo xy2h_h($xy2h_dname) . "<br>";
                    if (class_exists(\Hxxy\Module\House\FurnitureBook::class) && isset($it['code']) && $it['code'] === 'master_diwang_quanzhang') {
                        foreach (\Hxxy\Module\House\FurnitureBook::scepterAttrDetailLines((int)$it['furniture_level']) as $xy2h_line) {
                            echo xy2h_h($xy2h_line) . "<br>";
                        }
                    } else {
                        echo '当前属性：' . xy2h_h(xy2h_attr_text($xy2h_db, $it['furniture_id'], $it['furniture_level'])) . "<br>";
                    }
                    if ($it['item_status'] === 'placed') {
                        echo '摆放位置：' . xy2h_h($it['room_name'] . ' / ' . $it['slot_name']) . "<br>";
                        if ($xy2h_is_owner) echo xy2h_link('收回家具', $xy2h_instance, 'butler', 'recall', (int)$it['id'], '') . "<br>";
                    } elseif ($xy2h_is_owner) {
                        $xy2h_cap = (int)$it['max_level'];
                        if (isset($it['code']) && $it['code'] === 'master_diwang_quanzhang' && class_exists(\Hxxy\Module\House\FurnitureBook::class)) {
                            $xy2h_cap = \Hxxy\Module\House\FurnitureBook::scepterSafetyLevelCap();
                        }
                        if ((int)$it['furniture_level'] < $xy2h_cap) {
                            $upgradeCost = (int)ceil((float)$it['base_price'] * (int)$it['furniture_level']);
                            echo '升级费用：' . $upgradeCost . xy2h_h(xy2h_money_name($it['currency'])) . "<br>";
                            echo xy2h_link('升级家具', $xy2h_instance, 'butler', 'upgrade', (int)$it['id'], '') . "<br>";
                        }
                        echo xy2h_link('选择摆放位置', $xy2h_instance, 'butler', 'choose_place', (int)$it['id'], '') . "<br>";
                    }
                }
                echo xy2h_link('返回我的家具', $xy2h_instance, 'butler', 'inventory', 0, '') . "<br>";
                echo xy2h_link('返回管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            } elseif ($xy2h_action === 'choose_place') {
                $it = xy2h_one($xy2h_db, "SELECT pf.id,pf.furniture_id,fd.name,fd.category FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status='inventory' AND fd.enabled=1 LIMIT 1", 'ii', array($xy2h_object, $xy2h_pid));
                if (!$it) echo "这件家具不在背包中。<br>";
                else {
                    echo "选择摆放房间和位置<br>";
                    $slots = xy2h_rows($xy2h_db, 'SELECT DISTINCT rd.room_code,rd.room_name,sl.id AS slot_id,sl.slot_name FROM xy_furniture_room fr JOIN xy_house_room_def rd ON rd.room_code=fr.room_code AND rd.enabled=1 JOIN xy_house_type_room tr ON tr.room_code=rd.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_house_slot_def sl ON sl.room_code=rd.room_code AND sl.enabled=1 AND (sl.furniture_category=\'\' OR sl.furniture_category=?) WHERE fr.furniture_id=? ORDER BY rd.sort_order,sl.sort_order', 'ssi', array($xy2h_house['house_type'], $it['category'], $it['furniture_id']));
                    if (!$slots) echo "这件家具没有适用的摆放位置。<br>";
                    foreach ($slots as $slotRow) {
                        $occupied = xy2h_one($xy2h_db, 'SELECT id FROM xy_house_furniture WHERE player_house_id=? AND room_code=? AND slot_id=? AND is_placed=1 LIMIT 1', 'isi', array($xy2h_player_house_id, $slotRow['room_code'], (int)$slotRow['slot_id']));
                        if ($occupied) echo xy2h_h($slotRow['room_name'] . '：' . $slotRow['slot_name']) . '（已使用）<br>';
                        else echo xy2h_link(xy2h_h($slotRow['room_name'] . '：' . $slotRow['slot_name']), $xy2h_instance, 'butler', 'place', (int)$it['id'], $slotRow['room_code'] . ':' . (int)$slotRow['slot_id']) . "<br>";
                    }
                }
                echo xy2h_link('返回我的家具', $xy2h_instance, 'butler', 'inventory', 0, '') . "<br>";
                echo xy2h_link('返回管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            } else {
                echo xy2h_link('管家', $xy2h_instance, 'butler', 'talk', 0, '') . "<br>";
            }
        } else {
            // 普通住宅房间：显示该房间家具，保留原版地图的出口文字和超链接。
            if ($xy2h_player_house_id) {
                $placed = xy2h_rows($xy2h_db, 'SELECT pf.id,fd.name,pf.furniture_level,sl.slot_name FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id JOIN xy_furniture_def fd ON fd.id=pf.furniture_id JOIN xy_house_slot_def sl ON sl.id=hf.slot_id WHERE hf.player_house_id=? AND hf.room_code=? AND hf.is_placed=1 ORDER BY sl.sort_order,hf.id', 'is', array($xy2h_player_house_id, $xy2h_room));
                if ($placed) {
                    foreach ($placed as $p) {
                        $xy2h_rnm = class_exists(\Hxxy\Module\House\FurnitureBook::class) ? \Hxxy\Module\House\FurnitureBook::starName($p['name'], (int)$p['furniture_level']) : ($p['name'] . '（' . (int)$p['furniture_level'] . '级）');
                        echo xy2h_link(xy2h_h($xy2h_rnm), $xy2h_instance, 'butler', 'detail', (int)$p['id'], '') . "<br>";
                    }
                }
            }
            if ($xy2h_room_info['description'] !== '') echo xy2h_h($xy2h_room_info['description']) . "<br>";
        }

        // 会客大厅增加住宅所在世界地点的外部出口；地点名来自官宅编辑器数据库字段。
        if ($xy2h_room === 'hall' && isset($xy2h_house['world_map_code'], $xy2h_house['location_code'], $xy2h_house['location_name'])
            && ctype_digit((string)$xy2h_house['world_map_code']) && ctype_digit((string)$xy2h_house['location_code'])
            && trim((string)$xy2h_house['location_name']) !== '') {
            echo "发现新区域<br>";
            echo xy2h_link('进入' . xy2h_h($xy2h_house['location_name']), $xy2h_instance, 'hall', 'leave_home', 0, '') . "<br>";
        }
        if ($xy2h_action !== 'map') {
            echo "请选择出口<br>";
            $links = HouseDb::roomLinks($xy2h_room);
            $directionLabels = array('up'=>'上:','down'=>'下:','left'=>'左:','right'=>'右:');
            $directionOrder = array('up','down','left','right');
            $hasExit = false;
            foreach ($directionOrder as $direction) {
                if (!isset($links[$direction])) continue;
                $target = $links[$direction];
                if (!HouseDb::roomAccess($xy2h_house['house_type'], $target['to_room_code'])) continue;
                $hasExit = true;
                echo xy2h_link($directionLabels[$direction] . xy2h_h($target['room_name']), $xy2h_instance, $target['to_room_code'], 'view', 0, '') . "<br>";
            }
            if (!$hasExit) echo "暂无可通行出口。<br>";
        }
        echo "---更多操作---<br>";
        echo xy2h_link('查看地图(0)', $xy2h_instance, $xy2h_room, 'map', 0, '') . ' | ' . cmd_a('快速回城', 37, 1, 'blue') . "<br>";
    }
}
?>
