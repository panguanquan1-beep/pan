<?php
/**
 * 住宅地图模块
 * 由原版 template/xy002.php 直接 include；不单独占用页面ID，不增加独立住宅路由。
 * PHP 5.6 兼容。住宅内部房间、管家对话、家具操作均在本文件中分发。
 */
if (!class_exists('HouseDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HouseDb');
}
require_once dirname(dirname(__DIR__)) . '/lib/ItemDb.php';
require_once dirname(dirname(__DIR__)) . '/lib/CurrencyDb.php';
class_exists('PlayerStore');

if (!function_exists('hm_h')) {
    function hm_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    function hm_one($db, $sql, $types, $params) {
        $st = $db->prepare($sql); if (!$st) return null;
        if ($types !== '') { $refs = array($types); foreach ($params as $i => $v) $refs[] = &$params[$i]; call_user_func_array(array($st, 'bind_param'), $refs); }
        if (!$st->execute()) { $st->close(); return null; }
        $res = $st->get_result(); $row = $res ? $res->fetch_assoc() : null; $st->close(); return $row ? $row : null;
    }
    function hm_rows($db, $sql, $types, $params) {
        $st = $db->prepare($sql); if (!$st) return array();
        if ($types !== '') { $refs = array($types); foreach ($params as $i => $v) $refs[] = &$params[$i]; call_user_func_array(array($st, 'bind_param'), $refs); }
        if (!$st->execute()) { $st->close(); return array(); }
        $res = $st->get_result(); $out = array(); while ($res && ($row = $res->fetch_assoc())) $out[] = $row; $st->close(); return $out;
    }
    function hm_exec($db, $sql, $types, $params) {
        $st = $db->prepare($sql); if (!$st) return false;
        if ($types !== '') { $refs = array($types); foreach ($params as $i => $v) $refs[] = &$params[$i]; call_user_func_array(array($st, 'bind_param'), $refs); }
        $ok = $st->execute(); $st->close(); return $ok;
    }
    function hm_page_link($text, $page, $param = 0, $accesskey = '') {
        global $wjid, $a1, $cmid, $cdid, $clj, $npc;
        $cmid++; $cdid[] = $cmid; $clj[] = (int)$page; $npc[] = $param;
        $ak = $accesskey !== '' ? " accesskey='" . hm_h($accesskey) . "'" : '';
        return "<a href='xy.php?uid=" . (int)$wjid . "&&cmd=" . (int)$cmid . "&&sid=" . hm_h($a1) . "'" . $ak . "><font color=blue>" . $text . "</font></a>";
    }
    function hm_link($text, $param, $accesskey = '') {
        return hm_page_link($text, 2, $param, $accesskey);
    }
    function hm_form_url($param) {
        global $wjid, $a1, $cmid, $cdid, $clj, $npc;
        $cmid++; $cdid[] = $cmid; $clj[] = 2; $npc[] = (string)$param;
        return 'xy.php?uid=' . (int)$wjid . '&&cmd=' . (int)$cmid . '&&sid=' . rawurlencode((string)$a1);
    }
    function hm_log($db, $pid, $action, $objectId, $detail) {
        $st = $db->prepare("INSERT INTO xy_house_log (player_id,operator_id,action_code,object_type,object_id,detail) VALUES (?,? ,?,'furniture',?,?)");
        if ($st) { $pid=(int)$pid; $oid=(int)$objectId; $a=(string)$action; $d=(string)$detail; $st->bind_param('iisis',$pid,$pid,$a,$oid,$d); $st->execute(); $st->close(); }
    }
    function hm_pay($db, $pid, $currency, $amount, &$error) {
        $error=''; $pid=(int)$pid; $amount=(int)ceil((float)$amount);
        if ($amount <= 0) return true;
        if ($currency === 'silver') {
            if (!\Hxxy\Player\BagService::kai()->legacyDebit( $pid, $amount)) { $error='银两不足或扣除失败，需要 '.$amount.' 两。'; return false; }
            return true;
        }
        if ($currency === 'goldbean') {
            $table='wp'.$pid;
            if (!preg_match('/^wp[0-9]{8,}$/',$table)) { $error='玩家物品表编号无效。'; return false; }
            $r=hm_one($db,'SELECT wpsl FROM `'.$table.'` WHERE wpid=127 LIMIT 1 FOR UPDATE','',array());
            if (!$r) { $error='没有找到背包中的〖金豆〗。'; return false; }
            if ((int)$r['wpsl'] < $amount) { $error='金豆不足，需要 '.$amount.' 个。'; return false; }
            if (!hm_exec($db,'UPDATE `'.$table.'` SET wpsl=wpsl-? WHERE wpid=127 AND wpsl>=?','ii',array($amount,$amount))) { $error='扣除金豆失败。'; return false; }
            return true;
        }
        $error='家具货币类型不受支持。'; return false;
    }
    function hm_attr_text($db, $fid, $level) {
        $rows=hm_rows($db,'SELECT attr_key,attr_value,value_type FROM xy_furniture_attr WHERE furniture_id=? AND level=? ORDER BY attr_key','ii',array((int)$fid,(int)$level));
        if (!$rows) return '暂无属性加成';
        $names=array('hp'=>'生命','mp'=>'法力','atk'=>'攻击','def'=>'防御','matk'=>'法攻','speed'=>'速度','crit_rate'=>'暴击率','crit_dmg'=>'暴击伤害','dodge_rate'=>'闪避','hit_rate'=>'命中','crit_resist'=>'抗暴','lifesteal'=>'吸血','atk_ice'=>'冰攻','atk_fire'=>'火攻','atk_thunder'=>'雷攻','def_ice'=>'冰防','def_fire'=>'火防','def_thunder'=>'雷防','ind_atk'=>'元素攻击','ind_def'=>'元素防御');
        $out=array(); foreach($rows as $r) { $k=$r['attr_key']; $n=isset($names[$k])?$names[$k]:$k; $v=(float)$r['attr_value']; $out[]=$n.($r['value_type']==='percent'?' +'.$v.'%':' +'.$v); }
        return implode('，',$out);
    }
    function hm_set_state($ini, $instanceId, $room, $view, $originX, $originY) {
        $ini->updItem('住宅地图',array('实例ID'=>(int)$instanceId,'房间'=>(string)$room,'视图'=>(string)$view,'原地图X'=>(int)$originX,'原地图Y'=>(int)$originY));
    }
}

$hm_player=(int)$wjid;
$hm_ini=new iniFile('ache/'.$hm_player.'/user.ini');
$hm_param=isset($npcc)?trim((string)$npcc):'';
$hm_state=$hm_ini->getCategory('住宅地图');
$hm_savedId=isset($hm_state['实例ID'])?(int)$hm_state['实例ID']:0;
$hm_worldX=(int)$hm_ini->getItem('地图坐标','x');
$hm_worldY=(int)$hm_ini->getItem('地图坐标','y');

// 使用腾云符或其他世界传送改变世界坐标时，自动退出住宅地图模式。
if ($hm_savedId>0 && ((int)$hm_ini->getItem('住宅地图','原地图X')!==$hm_worldX || (int)$hm_ini->getItem('住宅地图','原地图Y')!==$hm_worldY)) {
    $hm_ini->delCategory('住宅地图'); $hm_state=array(); $hm_savedId=0;
}

$hm_action=''; $hm_actionId=0; $hm_actionRoom='';
if ($hm_param==='hm_home') $hm_action='home';
elseif (preg_match('/^hm_enter_([0-9]+)$/',$hm_param,$m)) { $hm_action='enter'; $hm_actionId=(int)$m[1]; }
elseif (preg_match('/^hm_room_([0-9]+)_([a-z0-9_]+)$/i',$hm_param,$m)) { $hm_action='room'; $hm_actionId=(int)$m[1]; $hm_actionRoom=$m[2]; }
elseif (preg_match('/^hm_(npc|shop|items|back|return_cross|return_location|exit|quick)_([0-9]+)$/',$hm_param,$m)) { $hm_action=$m[1]; $hm_actionId=(int)$m[2]; }
elseif ($hm_param==='hm_cancel') $hm_action='cancel';
elseif ($hm_param==='hm_refresh' || $hm_param==='' || $hm_param==='0') $hm_action='refresh';

$hm_house=null; $hm_instance=$hm_savedId; $hm_room=isset($hm_state['房间'])?(string)$hm_state['房间']:'hall'; $hm_view=isset($hm_state['视图'])?(string)$hm_state['视图']:'map';
$hm_originX=isset($hm_state['原地图X'])?(int)$hm_state['原地图X']:$hm_worldX;
$hm_originY=isset($hm_state['原地图Y'])?(int)$hm_state['原地图Y']:$hm_worldY;

if ($hm_action==='home') {
    $hm_house=HouseDb::activeHouse($hm_player);
    if ($hm_house && isset($hm_house['house_instance_id'])) {
        $hm_instance=(int)$hm_house['house_instance_id']; $hm_room='hall'; $hm_view='map'; $hm_originX=$hm_worldX; $hm_originY=$hm_worldY;
        hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
    } else {
        echo "你目前还没有可进入的住宅。<br/>请前往开封广场的房屋管理处购买住宅。<br/>";
        echo hm_link('返回当前地点','hm_cancel');
        return true;
    }
} elseif ($hm_action==='enter') {
    $hm_house=HouseDb::houseByInstance($hm_actionId);
    if ($hm_house && HouseDb::canVisitHouse($hm_house,$hm_player)) {
        $hm_instance=$hm_actionId; $hm_room='hall'; $hm_view='map'; $hm_originX=$hm_worldX; $hm_originY=$hm_worldY;
        hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
    } else {
        echo "住宅不存在或你没有进入权限。<br/>";
        echo hm_link('返回当前地点','hm_cancel');
        return true;
    }
} elseif ($hm_action==='cancel') {
    $hm_ini->delCategory('住宅地图');
    return false;
} elseif ($hm_action==='return_cross' || $hm_action==='quick') {
    $hm_ini->updItem('地图坐标',array('x'=>1,'y'=>0));
    $hm_ini->delCategory('住宅地图');
    return false;
} elseif ($hm_action==='return_location' || $hm_action==='exit') {
    if ($hm_savedId>0) $hm_house=HouseDb::houseByInstance($hm_savedId);
    if (!$hm_house) $hm_house=HouseDb::houseByInstance($hm_actionId);
    if ($hm_house) {
        $mapCode=isset($hm_house['world_map_code'])?trim((string)$hm_house['world_map_code']):'';
        $locationCode=isset($hm_house['location_code'])?trim((string)$hm_house['location_code']):'';
        if ($mapCode!=='' && $locationCode!=='' && ctype_digit($mapCode) && ctype_digit($locationCode)) {
            $rx=(int)$mapCode; $ry=(int)$locationCode;
        } else {
            // 编辑器尚未写入坐标时，按房屋管理处默认所在的开封广场返回。
            $rx=70; $ry=0;
        }
        $hm_ini->updItem('地图坐标',array('x'=>$rx,'y'=>$ry));
    }
    $hm_ini->delCategory('住宅地图');
    return false;
} elseif ($hm_savedId>0) {
    $hm_house=HouseDb::houseByInstance($hm_savedId);
}

// 已经处于住宅状态时，根据 xy002 分发参数更新当前房间或对话视图。
if ($hm_instance<=0 && $hm_savedId>0) $hm_instance=$hm_savedId;
if ($hm_instance>0 && !$hm_house) $hm_house=HouseDb::houseByInstance($hm_instance);
if ($hm_house && !HouseDb::canVisitHouse($hm_house,$hm_player)) {
    $hm_ini->delCategory('住宅地图');
    echo "你已没有进入这套住宅的权限。<br/>";
    return true;
}
if ($hm_house && $hm_actionId>0 && $hm_actionId!==$hm_instance) {
    // 只有显式 enter 才能切换到另一套住宅；其他动作不能跨住宅操作。
    $hm_action='refresh';
}
if ($hm_house && $hm_action==='room' && $hm_actionId===$hm_instance && HouseDb::roomAccess($hm_house['house_type'],$hm_actionRoom)) {
    $hm_room=$hm_actionRoom; $hm_view='map'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
} elseif ($hm_house && $hm_action==='npc' && $hm_actionId===$hm_instance) {
    $hm_room='butler'; $hm_view='butler'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
} elseif ($hm_house && $hm_action==='shop' && $hm_actionId===$hm_instance) {
    $hm_room='butler'; $hm_view='shop'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
} elseif ($hm_house && $hm_action==='items' && $hm_actionId===$hm_instance) {
    $hm_room='butler'; $hm_view='items'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
} elseif ($hm_house && $hm_action==='back' && $hm_actionId===$hm_instance) {
    $hm_room='butler'; $hm_view='butler'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY);
}

// 无住宅上下文时，不接管普通世界地图。
if (!$hm_house || $hm_instance<=0) return false;
if (!HouseDb::schemaReady()) { echo "住宅数据库尚未安装完整。<br/>"; return true; }
if (!HouseDb::roomInfo($hm_room) || !HouseDb::roomAccess($hm_house['house_type'],$hm_room)) { $hm_room='hall'; $hm_view='map'; hm_set_state($hm_ini,$hm_instance,$hm_room,$hm_view,$hm_originX,$hm_originY); }
$hm_roomInfo=HouseDb::roomInfo($hm_room);
$hm_isOwner=isset($hm_house['owner_player_id']) && (int)$hm_house['owner_player_id']===$hm_player && !empty($hm_house['player_house_id']);
$hm_db=ItemDb::conn();
$hm_message=''; $hm_messageOk=false;

// 家具购买、升级、摆放、收回均由本地图文件处理；POST 请求仍通过 xy002 的一次性 cmd 校验。
if (isset($zsspd) && (int)$zsspd===1 && $_SERVER['REQUEST_METHOD']==='POST' && $hm_isOwner && $hm_room==='butler' && in_array($hm_view,array('shop','items'),true)) {
    $hm_formAction=isset($_POST['furniture_action'])?(string)$_POST['furniture_action']:'';
    $hm_db->begin_transaction(); $hm_ok=false; $hm_err='操作失败，请检查家具配置。';
    if ($hm_formAction==='buy') {
        $fid=isset($_POST['furniture_id'])?(int)$_POST['furniture_id']:0;
        $def=hm_one($hm_db,'SELECT id,name,base_price,currency,max_level FROM xy_furniture_def WHERE id=? AND enabled=1 LIMIT 1 FOR UPDATE','i',array($fid));
        $rooms=hm_rows($hm_db,"SELECT DISTINCT fr.room_code FROM xy_furniture_room fr JOIN xy_house_type_room tr ON tr.room_code=fr.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_house_room_def rd ON rd.room_code=fr.room_code AND rd.enabled=1 JOIN xy_house_slot_def sl ON sl.room_code=fr.room_code AND sl.enabled=1 AND (sl.furniture_category='' OR sl.furniture_category=(SELECT category FROM xy_furniture_def WHERE id=?)) WHERE fr.furniture_id=?",'sii',array($hm_house['house_type'],$fid,$fid));
        if (!$def || !$rooms) $hm_err='该家具不存在、未启用，或当前住宅不能使用。';
        else {
            $cost=(int)ceil((float)$def['base_price']); $payError='';
            if (hm_exec($hm_db,"INSERT INTO xy_player_furniture (player_id,furniture_id,furniture_level,item_status,acquired_at) VALUES (?,?,1,'inventory',NOW())",'ii',array($hm_player,$fid))) {
                if (hm_pay($hm_db,$hm_player,(string)$def['currency'],$cost,$payError)) { $newId=(int)$hm_db->insert_id; hm_log($hm_db,$hm_player,'furniture_buy',$newId,$def['name'].' / '.$cost.' '.$def['currency']); $hm_ok=true; $hm_err='购买成功：'.$def['name'].'。'; }
                else $hm_err=$payError;
            } else $hm_err='购买家具失败：'.$hm_db->error;
        }
    } elseif ($hm_formAction==='upgrade') {
        $pfid=isset($_POST['player_furniture_id'])?(int)$_POST['player_furniture_id']:0;
        $item=hm_one($hm_db,"SELECT pf.id,pf.furniture_level,pf.item_status,fd.id AS furniture_id,fd.name,fd.base_price,fd.currency,fd.max_level FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status IN ('inventory','placed') AND fd.enabled=1 LIMIT 1 FOR UPDATE",'ii',array($pfid,$hm_player));
        if (!$item) $hm_err='找不到这件家具，或家具当前不可升级。';
        elseif ((int)$item['furniture_level'] >= (int)$item['max_level']) $hm_err='这件家具已经达到最高等级。';
        else {
            $from=(int)$item['furniture_level']; $to=$from+1; $cost=(int)ceil((float)$item['base_price']*$from); $payError='';
            $fuKuan = hm_pay($hm_db,$hm_player,(string)$item['currency'],$cost,$payError);
            if ($fuKuan && hm_exec($hm_db,'UPDATE xy_player_furniture SET furniture_level=? WHERE id=? AND player_id=? AND furniture_level=?','iiii',array($to,$pfid,$hm_player,$from))) { hm_log($hm_db,$hm_player,'furniture_upgrade',$pfid,$item['name'].' '.$from.'→'.$to.' / '.$cost); $hm_ok=true; $hm_err='升级成功：'.$item['name'].' 已升至 '.$to.' 级。'; }
            else {
                if ($fuKuan && (string)$item['currency']==='silver') { \Hxxy\Player\BagService::kai()->legacyAdjust($hm_player,(string)$cost,'bag'); }
                $hm_err=$payError!==''?$payError:'家具升级失败。';
            }
        }
    } elseif ($hm_formAction==='place') {
        $pfid=isset($_POST['player_furniture_id'])?(int)$_POST['player_furniture_id']:0; $room=isset($_POST['room_code'])?preg_replace('/[^a-z0-9_]/i','',$_POST['room_code']):''; $slotId=isset($_POST['slot_id'])?(int)$_POST['slot_id']:0;
        $item=hm_one($hm_db,"SELECT pf.id,pf.furniture_id,fd.name,fd.category FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE pf.id=? AND pf.player_id=? AND pf.item_status='inventory' AND fd.enabled=1 LIMIT 1 FOR UPDATE",'ii',array($pfid,$hm_player));
        $roomOk=hm_one($hm_db,'SELECT 1 AS ok FROM xy_house_room_def r JOIN xy_house_type_room tr ON tr.room_code=r.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_furniture_room fr ON fr.room_code=r.room_code AND fr.furniture_id=? WHERE r.room_code=? AND r.enabled=1 LIMIT 1','sis',array($hm_house['house_type'],$item?(int)$item['furniture_id']:0,$room));
        $slot=hm_one($hm_db,"SELECT id,slot_name FROM xy_house_slot_def WHERE id=? AND room_code=? AND enabled=1 AND (furniture_category='' OR furniture_category=?) LIMIT 1",'iss',array($slotId,$room,$item?(string)$item['category']:''));
        if (!$item || !$roomOk || !$slot) $hm_err='家具、房间或摆放位置不匹配。';
        else {
            $cap=hm_one($hm_db,'SELECT max_furniture FROM xy_house_def WHERE id=? LIMIT 1','i',array((int)$hm_house['house_def_id']));
            $cnt=hm_one($hm_db,'SELECT COUNT(*) AS n FROM xy_house_furniture WHERE player_house_id=? AND is_placed=1','i',array((int)$hm_house['player_house_id']));
            if ($cap && $cnt && (int)$cnt['n'] >= (int)$cap['max_furniture']) $hm_err='住宅摆放数量已达到上限。';
            else {
                $used=hm_one($hm_db,'SELECT id FROM xy_house_furniture WHERE player_house_id=? AND room_code=? AND slot_id=? LIMIT 1 FOR UPDATE','isi',array((int)$hm_house['player_house_id'],$room,$slotId));
                if ($used) $hm_err='这个位置已经摆放了家具。';
                else {
                    $now=date('Y-m-d H:i:s');
                    if (hm_exec($hm_db,'INSERT INTO xy_house_furniture (player_house_id,player_id,player_furniture_id,room_code,slot_id,is_placed,placed_at) VALUES (?,?,?,?,?,1,?)','iiisis',array((int)$hm_house['player_house_id'],$hm_player,$pfid,$room,$slotId,$now)) && hm_exec($hm_db,"UPDATE xy_player_furniture SET item_status='placed' WHERE id=? AND player_id=? AND item_status='inventory'",'ii',array($pfid,$hm_player))) { hm_log($hm_db,$hm_player,'furniture_place',$pfid,$item['name'].' / '.$room.' / '.$slot['slot_name']); $hm_ok=true; $hm_err='摆放成功：'.$item['name'].'。'; }
                    else $hm_err='摆放失败：'.$hm_db->error;
                }
            }
        }
    } elseif ($hm_formAction==='recall') {
        $pfid=isset($_POST['player_furniture_id'])?(int)$_POST['player_furniture_id']:0;
        $place=hm_one($hm_db,"SELECT hf.id,hf.room_code,hf.slot_id,fd.name FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id JOIN xy_furniture_def fd ON fd.id=pf.furniture_id WHERE hf.player_house_id=? AND hf.player_id=? AND pf.id=? AND hf.is_placed=1 LIMIT 1 FOR UPDATE",'iii',array((int)$hm_house['player_house_id'],$hm_player,$pfid));
        if (!$place) $hm_err='没有找到这件已摆放的家具。';
        elseif (hm_exec($hm_db,'DELETE FROM xy_house_furniture WHERE id=?','i',array((int)$place['id'])) && hm_exec($hm_db,"UPDATE xy_player_furniture SET item_status='inventory' WHERE id=? AND player_id=?",'ii',array($pfid,$hm_player))) { hm_log($hm_db,$hm_player,'furniture_recall',$pfid,$place['name'].' / '.$place['room_code']); $hm_ok=true; $hm_err='已收回家具：'.$place['name'].'。'; }
    } else $hm_err='无效的家具操作。';
    if ($hm_ok) $hm_db->commit(); else $hm_db->rollback();
    $hm_message=$hm_err; $hm_messageOk=$hm_ok;
}

// 地图主体：完全沿用原版 WAP 文字/链接排版，不显示房屋名称或房屋类型。
$hm_roomName=isset($hm_roomInfo['room_name'])?(string)$hm_roomInfo['room_name']:'住宅';
$hm_notLink=hm_page_link('未接',750,'weijie');
$hm_taskLink=hm_page_link('任务',750,'renwu');
$hm_refreshLink=hm_link('刷新','hm_refresh','5');
echo hm_h($hm_roomName) . $hm_notLink . '|' . $hm_taskLink . '|' . $hm_refreshLink . "<br/>";
if (!empty($hm_roomInfo['description'])) echo hm_h($hm_roomInfo['description']) . "<br/>";

// 只显示房间内实际摆放的家具；未摆放的家具不产生房间装饰或属性。
if (!empty($hm_house['player_house_id'])) {
    $hm_placed=hm_rows($hm_db,"SELECT fd.name,fd.description,pf.furniture_level,sl.slot_name FROM xy_house_furniture hf JOIN xy_player_furniture pf ON pf.id=hf.player_furniture_id AND pf.player_id=hf.player_id AND pf.item_status='placed' JOIN xy_furniture_def fd ON fd.id=pf.furniture_id AND fd.enabled=1 JOIN xy_house_slot_def sl ON sl.id=hf.slot_id WHERE hf.player_house_id=? AND hf.is_placed=1 AND hf.room_code=? ORDER BY sl.sort_order,hf.id",'is',array((int)$hm_house['player_house_id'],$hm_room));
    if ($hm_placed) foreach ($hm_placed as $hm_p) echo hm_h($hm_p['slot_name']).'：'.hm_h($hm_p['name']).'（'.(int)$hm_p['furniture_level'].'级）<br/>';
}

// 管家是地图 NPC：房间地图只显示 NPC 链接，点击后才打开对话。
if ($hm_room==='butler' && $hm_view==='map') echo hm_link('大管家','hm_npc_'.$hm_instance)."<br/>";

if ($hm_room==='butler' && $hm_view==='butler') {
    echo "大管家：主人，有什么需要帮忙的吗？<br/>";
    echo hm_link('购买家具','hm_shop_'.$hm_instance).'&nbsp;|&nbsp;'.hm_link('我的家具','hm_items_'.$hm_instance)."<br/>";
    echo hm_link('返回十字街头','hm_return_cross_'.$hm_instance)."<br/>";
    $hm_returnName=trim((string)$hm_house['location_name']); if ($hm_returnName==='') $hm_returnName='开封广场';
    echo hm_link('返回'.$hm_returnName,'hm_return_location_'.$hm_instance)."<br/>";
    echo hm_link('返回房间','hm_back_'.$hm_instance)."<br/>";
} elseif ($hm_room==='butler' && ($hm_view==='shop' || $hm_view==='items')) {
    echo "大管家：".($hm_view==='shop'?'主人，请挑选需要的家具。':'主人，这是您目前拥有的家具。')."<br/>";
    if (!$hm_isOwner) echo "只有房屋主人可以购买、升级、摆放或收回家具。<br/>";
    elseif ($hm_view==='shop') {
        $catalog=hm_rows($hm_db,"SELECT DISTINCT fd.id,fd.name,fd.description,fd.category,fd.base_price,fd.currency,fd.max_level FROM xy_furniture_def fd JOIN xy_furniture_room fr ON fr.furniture_id=fd.id JOIN xy_house_type_room tr ON tr.room_code=fr.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_house_slot_def sl ON sl.room_code=fr.room_code AND sl.enabled=1 AND (sl.furniture_category='' OR sl.furniture_category=fd.category) WHERE fd.enabled=1 ORDER BY fd.sort_order,fd.id",'s',array($hm_house['house_type']));
        if (!$catalog) echo "家具商店暂时没有上架商品。<br/>";
        foreach ($catalog as $f) {
            $cur=$f['currency']==='silver'?'银两':($f['currency']==='goldbean'?'金豆':$f['currency']);
            echo "<b>".hm_h($f['name'])."</b>（".(int)ceil((float)$f['base_price']).$cur."）最高".(int)$f['max_level']."级<br/>";
            if (!empty($f['description'])) echo hm_h($f['description'])."<br/>";
            echo "1级属性：".hm_h(hm_attr_text($hm_db,$f['id'],1))."<br/>";
            $url=hm_form_url('hm_shop_'.$hm_instance);
            echo "<form method='post' action='".hm_h($url)."'><input type='hidden' name='furniture_action' value='buy'/><input type='hidden' name='furniture_id' value='".(int)$f['id']."'/><input type='submit' value='购买'/></form><br/>";
        }
    } else {
        $owned=hm_rows($hm_db,"SELECT pf.id,pf.furniture_id,pf.furniture_level,pf.item_status,fd.name,fd.category,fd.base_price,fd.currency,fd.max_level,hf.room_code,rd.room_name,sl.slot_name FROM xy_player_furniture pf JOIN xy_furniture_def fd ON fd.id=pf.furniture_id LEFT JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id AND hf.player_id=pf.player_id AND hf.is_placed=1 LEFT JOIN xy_house_room_def rd ON rd.room_code=hf.room_code LEFT JOIN xy_house_slot_def sl ON sl.id=hf.slot_id WHERE pf.player_id=? AND pf.item_status IN ('inventory','placed') ORDER BY pf.item_status,pf.id",'i',array($hm_player));
        if (!$owned) echo "你还没有家具。<br/>";
        foreach ($owned as $it) {
            echo "<b>".hm_h($it['name'])."</b>（".(int)$it['furniture_level']."级，".($it['item_status']==='placed'?'已摆放':'背包中')."）<br/>";
            echo "当前属性：".hm_h(hm_attr_text($hm_db,$it['furniture_id'],$it['furniture_level']))."<br/>";
            if ($it['item_status']==='placed') echo "位置：".hm_h($it['room_name'])." / ".hm_h($it['slot_name'])."<br/>";
            if ((int)$it['furniture_level']<(int)$it['max_level']) {
                $cost=(int)ceil((float)$it['base_price']*(int)$it['furniture_level']); $cur=$it['currency']==='silver'?'银两':($it['currency']==='goldbean'?'金豆':$it['currency']);
                echo "下一级费用：".$cost.$cur." "; $url=hm_form_url('hm_items_'.$hm_instance);
                echo "<form method='post' action='".hm_h($url)."'><input type='hidden' name='furniture_action' value='upgrade'/><input type='hidden' name='player_furniture_id' value='".(int)$it['id']."'/><input type='submit' value='升级'/></form>";
            }
            if ($it['item_status']==='placed') {
                $url=hm_form_url('hm_items_'.$hm_instance);
                echo "<form method='post' action='".hm_h($url)."'><input type='hidden' name='furniture_action' value='recall'/><input type='hidden' name='player_furniture_id' value='".(int)$it['id']."'/><input type='submit' value='收回家具'/></form>";
            } else {
                $slots=hm_rows($hm_db,"SELECT rd.room_code,rd.room_name,sl.id AS slot_id,sl.slot_name FROM xy_furniture_room fr JOIN xy_house_room_def rd ON rd.room_code=fr.room_code AND rd.enabled=1 JOIN xy_house_type_room tr ON tr.room_code=rd.room_code AND tr.house_type=? AND tr.enabled=1 JOIN xy_house_slot_def sl ON sl.room_code=rd.room_code AND sl.enabled=1 AND (sl.furniture_category='' OR sl.furniture_category=?) WHERE fr.furniture_id=? ORDER BY rd.sort_order,sl.sort_order",'ssi',array($hm_house['house_type'],$it['category'],$it['furniture_id']));
                if ($slots) foreach ($slots as $s) {
                    $url=hm_form_url('hm_items_'.$hm_instance);
                    echo "<form method='post' action='".hm_h($url)."'><input type='hidden' name='furniture_action' value='place'/><input type='hidden' name='player_furniture_id' value='".(int)$it['id']."'/><input type='hidden' name='room_code' value='".hm_h($s['room_code'])."'/><input type='hidden' name='slot_id' value='".(int)$s['slot_id']."'/><input type='submit' value='摆放到".hm_h($s['room_name'].'-'.$s['slot_name'])."'/></form>";
                }
            }
            echo "<br/>";
        }
    }
    if ($hm_message!=='') echo "<font color=".($hm_messageOk?'green':'red').">".hm_h($hm_message)."</font><br/>";
    echo hm_link('返回管家对话','hm_back_'.$hm_instance)."<br/>";
} else {
    echo "请选择出口<br/>";
    // 会客大厅的外部门：返回官宅/住宅编辑器指定的世界地点。
    if ($hm_room==='hall') {
        $hm_returnName=trim((string)$hm_house['location_name']); if ($hm_returnName==='') $hm_returnName='开封广场';
        echo "你看到:<br/>发现新区域<br/>";
        echo hm_link('进入'.$hm_returnName,'hm_exit_'.$hm_instance)."<br/>";
    }
    $hm_links=HouseDb::roomLinks($hm_room);
    $hm_dirNames=array('up'=>'上','down'=>'下','left'=>'左','right'=>'右');
    foreach ($hm_links as $dir=>$target) {
        if (!HouseDb::roomAccess($hm_house['house_type'],$target['to_room_code'])) continue;
        $label=(isset($hm_dirNames[$dir])?$hm_dirNames[$dir]:''). '：'.hm_h($target['room_name']);
        echo hm_link($label,'hm_room_'.$hm_instance.'_'.$target['to_room_code'])."<br/>";
    }
    echo "---更多操作---<br/>";
    echo hm_page_link('查看地图(0)',750,'map').'&nbsp;|&nbsp;'.hm_link('快速回城','hm_quick_'.$hm_instance)."<br/>";
}

return true;
?>
