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

/** 开封广场房屋管理员：民宅/豪宅/官宅购买与住宅转让。PHP 5.6 兼容。 */
require_once __DIR__ . '/../../lib/ItemDb.php';
require_once __DIR__ . '/../../lib/CurrencyDb.php';
require_once __DIR__ . '/../../lib/PlayerStore.php';
require_once __DIR__ . '/../../lib/HouseDb.php';
require_once __DIR__ . '/../class/iniclass.php';

if (!function_exists('xy174_one')) {
    function xy174_one($db, $sql, $types, $params)
    {
        $st = $db->prepare($sql);
        if (!$st) return null;
        if ($types !== '') { $refs=array($types); foreach ($params as $i=>$v) $refs[]=&$params[$i]; call_user_func_array(array($st,'bind_param'),$refs); }
        if (!$st->execute()) { $st->close(); return null; }
        $res=$st->get_result(); $row=$res?$res->fetch_assoc():null; $st->close(); return $row?$row:null;
    }
    function xy174_exec($db, $sql, $types, $params)
    {
        $st=$db->prepare($sql); if(!$st) return false;
        if($types!==''){ $refs=array($types); foreach($params as $i=>$v) $refs[]=&$params[$i]; call_user_func_array(array($st,'bind_param'),$refs); }
        $ok=$st->execute(); $st->close(); return $ok;
    }
    function xy174_player_name($db,$pid)
    {
        $r=xy174_one($db,'SELECT name FROM player_char WHERE player_id=? LIMIT 1','i',array((int)$pid));
        if($r && trim((string)$r['name'])!=='') return (string)$r['name'];
        $r=xy174_one($db,'SELECT username AS name FROM all_zt WHERE wjid=? LIMIT 1','i',array((int)$pid));
        return $r?(string)$r['name']:'';
    }
    function xy174_resolve_player($db,$text)
    {
        $text=trim((string)$text); if($text==='') return null;
        if(ctype_digit($text)) {
            $pid=(int)$text;
            if($pid<10000000) return null;
            $name=xy174_player_name($db,$pid);
            return $name!==''?array('player_id'=>$pid,'name'=>$name):null;
        }
        $r=xy174_one($db,'SELECT player_id,name FROM player_char WHERE name=? LIMIT 1','s',array($text));
        if($r) return array('player_id'=>(int)$r['player_id'],'name'=>(string)$r['name']);
        $r=xy174_one($db,'SELECT wjid AS player_id,username AS name FROM all_zt WHERE username=? LIMIT 1','s',array($text));
        return $r?array('player_id'=>(int)$r['player_id'],'name'=>(string)$r['name']):null;
    }
    function xy174_sync_legacy_house($pid,$name,$instanceId,$houseType)
    {
        $pid=(int)$pid; if($pid<10000000) return;
        $path=__DIR__.'/../ache/'.$pid.'/zt.ini';
        if(!DbIniStore::isFile($path)) return;
        $ini=new iniFile($path);
        $typeNum=$houseType==='residence'?1:($houseType==='mansion'?2:($houseType==='official'?3:0));
        $ini->updItem('玩家信息',array('住宅名字'=>(string)$name,'住宅id'=>(int)$instanceId,'住宅分类'=>$typeNum));
    }
    function xy174_add_log($db,$pid,$action,$instanceId,$detail)
    {
        $st=$db->prepare('INSERT INTO xy_house_log (player_id,operator_id,action_code,object_type,object_id,detail) VALUES (?,?,?,\'house\',?,?)');
        if($st){ $pid=(int)$pid; $op=$pid; $iid=(int)$instanceId; $a=(string)$action; $d=(string)$detail; $st->bind_param('iisis',$pid,$op,$a,$iid,$d); $st->execute(); $st->close(); }
    }
    function xy174_debit($db,$pid,$currency,$price,&$error)
    {
        $error=''; $pid=(int)$pid; $price=(int)ceil((float)$price);
        if($price<=0) return true;
        if($currency==='silver') {
            if(!CurrencyDb::debitWithin($db,$pid,$price)){ $error='银两不足或扣除失败，需要 '.$price.' 两。'; return false; }
            return true;
        }
        if($currency==='goldbean') {
            require_once dirname(__DIR__).'/../lib/ItemDb.php';
            if(ItemDb::qty($pid, 9322) < $price){ $error='金豆不足，需要 '.$price.' 个。'; return false; }
            if(!ItemDb::consume($pid, 9322, $price, 'house', 'buy')){ $error='扣除金豆失败。'; return false; }
            return true;
        }
        $error='该住宅设置了暂不支持的货币类型。'; return false;
    }
    function xy174_purchase($pid,$type,$instanceId,&$message)
    {
        $db=ItemDb::conn(); $pid=(int)$pid; $message='';
        if($pid<10000000){ $message='玩家账号验证失败。'; return false; }
        $db->begin_transaction();
        $owned=xy174_one($db,"SELECT id FROM xy_player_house WHERE player_id=? LIMIT 1 FOR UPDATE",'i',array($pid));
        if($owned){ $db->rollback(); $message='每名玩家只能拥有一套住宅，你已经有住宅了。'; return false; }
        $instance=null; $houseType=$type; $houseName=''; $price=0; $currency='silver';
        if($type==='residence' || $type==='mansion') {
            $code=$type==='residence'?'system_residence':'system_mansion';
            $def=xy174_one($db,'SELECT id,house_type,name,base_price,currency,enabled FROM xy_house_def WHERE code=? LIMIT 1 FOR UPDATE','s',array($code));
            if(!$def || (int)$def['enabled']!==1 || $def['house_type']!==$type){ $db->rollback(); $message='住宅商品尚未初始化，请联系管理员。'; return false; }
            $defId=(int)$def['id']; $price=(float)$def['base_price']; $currency=(string)$def['currency'];
            if($type==='residence') {
                $row=xy174_one($db,"SELECT house_name FROM xy_house_instance WHERE house_name LIKE '小桥人家%号' ORDER BY id DESC LIMIT 1",'',array());
                $n=1;
                if($row && preg_match('/小桥人家([0-9]+)号/', $row['house_name'], $mm)) $n=((int)$mm[1])+1;
                $houseName='小桥人家'.$n.'号';
            } else {
                $houseName='豪宅';
            }
        } elseif($type==='official') {
            $instance=xy174_one($db,"SELECT hi.*,hd.house_type FROM xy_house_instance hi JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE hi.id=? AND hd.house_type='official' AND hd.enabled=1 AND hi.entry_enabled=1 AND hi.instance_status='available' LIMIT 1 FOR UPDATE",'i',array((int)$instanceId));
            if(!$instance){ $db->rollback(); $message='这套官宅已经售出或暂未开放购买。'; return false; }
            $defId=(int)$instance['house_def_id']; $price=(float)$instance['sale_price']; $currency=(string)$instance['sale_currency']; $houseName=(string)$instance['house_name'];
        } else { $db->rollback(); $message='住宅类型无效。'; return false; }
        if($type==='residence' || $type==='mansion') {
            $instanceCode='player_'.$type.'_'.$pid.'_'.date('YmdHis').'_'.mt_rand(100,999);
            $status='owned'; $map=''; $place=''; $placeName=''; $access='private'; $entry=1;
            $st=$db->prepare('INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status) VALUES (?,?,?,?,?,?,?,?,?)');
            if(!$st){ $db->rollback(); $message='创建住宅失败：'.$db->error; return false; }
            $st->bind_param('isssssiss',$defId,$instanceCode,$houseName,$map,$place,$placeName,$entry,$access,$status);
            $ok=$st->execute(); if(!$ok) $message='创建住宅失败：'.$st->error; $st->close();
            if(!$ok){ $db->rollback(); return false; }
            $instanceId=(int)$db->insert_id;
        }
        $st=$db->prepare("INSERT INTO xy_player_house (player_id,house_instance_id,ownership_status,acquired_at) VALUES (?,?,'active',NOW())");
        if(!$st){ $db->rollback(); $message='登记住宅所有权失败：'.$db->error; return false; }
        $instanceId=(int)$instanceId; $st->bind_param('ii',$pid,$instanceId); $ok=$st->execute(); if(!$ok)$message='登记住宅所有权失败：'.$st->error; $st->close();
        if(!$ok){ $db->rollback(); return false; }
        if(!xy174_exec($db,"UPDATE xy_house_instance SET instance_status='owned' WHERE id=?",'i',array($instanceId))){ $db->rollback(); $message='更新住宅状态失败。'; return false; }
        // 到此住宅和所有权记录已建立；最后才扣款，减少非事务型旧金豆表造成的误扣风险。
        $payError='';
        if(!xy174_debit($db,$pid,$currency,$price,$payError)){ $db->rollback(); $message=$payError; return false; }
        xy174_add_log($db,$pid,'house_purchase',$instanceId,$houseName.' / '.$price.' '.$currency);
        $db->commit();
        if($currency==='goldbean') @DbIniStore::unlinkPath(__DIR__.'/../ache/'.$pid.'/sc.ini');
        xy174_sync_legacy_house($pid,$houseName,$instanceId,$houseType);
        $message='购买成功，已经拥有'.$houseName.'。可从主页面“住宅”进入。';
        return true;
    }
    function xy174_transfer($pid,$targetText,&$message)
    {
        $db=ItemDb::conn(); $pid=(int)$pid; $message='';
        $target=xy174_resolve_player($db,$targetText);
        if(!$target){ $message='没有找到接收方角色，请填写准确角色名或玩家 ID。'; return false; }
        $targetId=(int)$target['player_id'];
        if($targetId===$pid){ $message='不能把住宅转让给自己。'; return false; }
        $db->begin_transaction();
        $own=xy174_one($db,"SELECT ph.id AS player_house_id,ph.house_instance_id,hi.house_name,hd.house_type FROM xy_player_house ph JOIN xy_house_instance hi ON hi.id=ph.house_instance_id JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE ph.player_id=? AND ph.ownership_status='active' LIMIT 1 FOR UPDATE",'i',array($pid));
        if(!$own){ $db->rollback(); $message='你目前没有可转让的住宅。'; return false; }
        $other=xy174_one($db,"SELECT id FROM xy_player_house WHERE player_id=? LIMIT 1 FOR UPDATE",'i',array($targetId));
        if($other){ $db->rollback(); $message='接收方已经拥有住宅，不能再接收第二套。'; return false; }
        $phId=(int)$own['player_house_id']; $houseId=(int)$own['house_instance_id'];
        if(!xy174_exec($db,"UPDATE xy_player_house SET player_id=?,acquired_at=NOW() WHERE id=? AND player_id=? AND ownership_status='active'",'iii',array($targetId,$phId,$pid))) {
            $db->rollback(); $message='更新住宅所有权失败。'; return false;
        }
        // 已摆放的家具和住宅仓库属于房屋，随房屋转让；未摆放的玩家背包家具不转移。
        $moveFurniture=xy174_exec($db,'UPDATE xy_player_furniture pf JOIN xy_house_furniture hf ON hf.player_furniture_id=pf.id SET pf.player_id=? WHERE hf.player_house_id=? AND pf.player_id=?','iii',array($targetId,$phId,$pid));
        $movePlacement=xy174_exec($db,'UPDATE xy_house_furniture SET player_id=? WHERE player_house_id=? AND player_id=?','iii',array($targetId,$phId,$pid));
        $moveStorage=xy174_exec($db,'UPDATE xy_house_storage SET player_id=? WHERE player_house_id=? AND player_id=?','iii',array($targetId,$phId,$pid));
        if(!$moveFurniture || !$movePlacement || !$moveStorage){ $db->rollback(); $message='住宅已尝试转让，但家具或仓库数据更新失败，已取消本次转让；请检查数据库日志。'; return false; }
        xy174_add_log($db,$targetId,'house_transfer_in',$houseId,'从玩家 '.$pid.' 接收 '.$own['house_name']);
        $db->commit();
        xy174_sync_legacy_house($pid,'',0,'');
        xy174_sync_legacy_house($targetId,(string)$own['house_name'],$houseId,(string)$own['house_type']);
        $message='住宅已转让给【'.$target['name'].'】。房屋和已摆放家具、仓库内容均保留。';
        return true;
    }
}


if (!function_exists('xy174_form_route')) {
    /** 为每个 POST 表单分配独立的一次性游戏链接，沿用 xy.php 原有防刷新校验。 */
    function xy174_form_route(&$cmid, &$cdid, &$clj, &$npc, $wjid, $sid)
    {
        $cmid++; $cdid[]=$cmid; $clj[]=174; $npc[]=0;
        return 'xy.php?uid='.(int)$wjid.'&&cmd='.(int)$cmid.'&&sid='.rawurlencode((string)$sid);
    }
}

$playerId=(int)$wjid;
$ininalock=$playerId.'_lock.txt';
include('./ini/zsini.php');
$message=''; $messageType='success';
$db=ItemDb::conn();
if(isset($zsspd) && (int)$zsspd===1 && $_SERVER['REQUEST_METHOD']==='POST') {
    $action=isset($_POST['house_action'])?(string)$_POST['house_action']:'';
    if($action==='buy_standard') {
        $type=isset($_POST['house_type'])?(string)$_POST['house_type']:'';
        $ok=xy174_purchase($playerId,$type,0,$message); $messageType=$ok?'success':'error';
    } elseif($action==='buy_official') {
        $id=isset($_POST['instance_id'])?(int)$_POST['instance_id']:0;
        $ok=xy174_purchase($playerId,'official',$id,$message); $messageType=$ok?'success':'error';
    } elseif($action==='transfer') {
        $to=isset($_POST['target_player'])?$_POST['target_player']:'';
        $ok=xy174_transfer($playerId,$to,$message); $messageType=$ok?'success':'error';
    }
}

$owned=xy174_one($db,"SELECT ph.id AS player_house_id,ph.house_instance_id,hi.house_name,hi.location_name,hi.world_map_code,hi.location_code,hi.access_mode,hd.house_type,hd.name AS type_name FROM xy_player_house ph JOIN xy_house_instance hi ON hi.id=ph.house_instance_id JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE ph.player_id=? AND ph.ownership_status='active' LIMIT 1",'i',array($playerId));
$nameRow=xy174_one($db,'SELECT name FROM player_char WHERE player_id=? LIMIT 1','i',array($playerId));
$playerName=$nameRow && $nameRow['name']!==''?$nameRow['name']:'玩家';
$residence=xy174_one($db,"SELECT id,name,base_price,currency FROM xy_house_def WHERE code='system_residence' AND house_type='residence' AND enabled=1 LIMIT 1",'',array());
$mansion=xy174_one($db,"SELECT id,name,base_price,currency FROM xy_house_def WHERE code='system_mansion' AND house_type='mansion' AND enabled=1 LIMIT 1",'',array());
$officials=array();
$hasSaleCols=true;
$st=$db->prepare("SELECT hi.id,hi.house_name,hi.location_name,hi.sale_price,hi.sale_currency FROM xy_house_instance hi JOIN xy_house_def hd ON hd.id=hi.house_def_id WHERE hd.house_type='official' AND hd.enabled=1 AND hi.entry_enabled=1 AND hi.instance_status='available' ORDER BY hd.sort_order,hi.id");
if($st && $st->execute()){ $res=$st->get_result(); while($res && ($r=$res->fetch_assoc())) $officials[]=$r; $st->close(); }
else { $hasSaleCols=false; if($st) $st->close(); }

if(isset($zsspd) && (int)$zsspd===1) {
    echo "<font color=red>房屋管理员</font><br>欢迎来到住宅管理处，民宅、豪宅和官宅都可以在这里购买。<br>-------------------------<br>";
    if($message!=='') echo ($messageType==='success'?"<font color=red>":"<font color=red>").htmlspecialchars($message,ENT_QUOTES,'UTF-8')."</font><br>-------------------------<br>";
    if($owned) {
        $typeName=$owned['house_type']==='residence'?'民宅':($owned['house_type']==='mansion'?'豪宅':'官宅');
        $ownedName=htmlspecialchars($owned['house_name'],ENT_QUOTES,'UTF-8');
        if($owned['house_type']==='official') echo "你当前拥有：<font color=red>".$ownedName."</font>（".$typeName."）<br>";
        else echo "你当前拥有：<font color=red>【".$ownedName."】</font>（".$typeName."）<br>";
        if($owned['location_name']!=='') echo "所在地：".htmlspecialchars($owned['location_name'],ENT_QUOTES,'UTF-8')."<br>";
        echo "每名玩家只能拥有一套住宅。<br>";
        $formUrl=xy174_form_route($cmid,$cdid,$clj,$npc,$wjid,$a1);
        echo "<form method='post' action='".htmlspecialchars($formUrl,ENT_QUOTES,'UTF-8')."'>将住宅转让给（填写接收方角色名或玩家 ID）：<br><input type='text' name='target_player' maxlength='32' required><br><input type='hidden' name='house_action' value='transfer'><input type='submit' value='确认转让' onclick=\"return confirm('确认将住宅及已摆放家具转让给该玩家？');\"></form>";
        echo "<br><font color=gray>转让不会清空房屋、已摆放家具和房屋仓库；未摆放的背包家具不会转移。</font><br>";
        $cmid++; $cdid[]=$cmid; $clj[]=155; $npc[]=0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>进入我的住宅</font></a><br>";
    } else {
        echo "你目前没有住宅。请选择购买：<br><br>";
        if($residence) {
            $price=(int)$residence['base_price']; $currency=$residence['currency']==='silver'?'银两':'金豆';
            $formUrl=xy174_form_route($cmid,$cdid,$clj,$npc,$wjid,$a1);
            echo "【民宅】（".$price.$currency."）<br><form method='post' action='".htmlspecialchars($formUrl,ENT_QUOTES,'UTF-8')."'><input type='hidden' name='house_action' value='buy_standard'><input type='hidden' name='house_type' value='residence'><input type='submit' value='购买民宅' onclick=\"return confirm('确认购买民宅？');\"></form><br>";
        } else echo "<font color=red>民宅商品尚未初始化。</font><br>";
        if($mansion) {
            $price=(int)$mansion['base_price']; $currency=$mansion['currency']==='silver'?'银两':'金豆';
            $formUrl=xy174_form_route($cmid,$cdid,$clj,$npc,$wjid,$a1);
            echo "【豪宅】（".$price.$currency."）<br><form method='post' action='".htmlspecialchars($formUrl,ENT_QUOTES,'UTF-8')."'><input type='hidden' name='house_action' value='buy_standard'><input type='hidden' name='house_type' value='mansion'><input type='submit' value='购买豪宅' onclick=\"return confirm('确认购买豪宅？');\"></form><br>";
        } else echo "<font color=red>豪宅商品尚未初始化。</font><br>";
        echo "-------------------------<br><font color=red>可购买官宅</font><br>";
        if($officials) {
            foreach($officials as $h) {
                $currency=$h['sale_currency']==='silver'?'银两':'金豆';
                echo htmlspecialchars($h['house_name'],ENT_QUOTES,'UTF-8')."（".htmlspecialchars($h['location_name'],ENT_QUOTES,'UTF-8')."）";
                echo "<br>价格：".(int)$h['sale_price'].$currency;
                $formUrl=xy174_form_route($cmid,$cdid,$clj,$npc,$wjid,$a1);
                echo "<form method='post' action='".htmlspecialchars($formUrl,ENT_QUOTES,'UTF-8')."'><input type='hidden' name='house_action' value='buy_official'><input type='hidden' name='instance_id' value='".(int)$h['id']."'><input type='submit' value='购买此官宅' onclick=\"return confirm('确认购买这套官宅？');\"></form><br>";
            }
        } else echo "目前没有开放出售的官宅。<br>";
    }
    echo "-------------------------<br>";
    $cmid++; $cdid[]=$cmid; $clj[]=2; $npc[]=0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    include('fhgame.php');
}
include('./ini/jsini.php');
?>
