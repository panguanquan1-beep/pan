<?php
/**
 * 金不换初始婚饰，以及月下老人处的前三档升级。
 *
 * 结婚戒指 / 结婚项链的属性和价格按参考服物品页。
 * 纸婚、水晶、银婚的成品属性参考服没有打开，这里按结婚那一档的 2 倍、3 倍、4 倍写，需要等级仍是 31。
 * 银婚之后到天宫披香殿，找金童继续升级。
 *
 * PHP 5.6。
 */
class_exists('ItemDb');
class_exists('PatchFlag');

class HunshiShop
{
    const SHOP = 30116;
    const PRICE = 5000000;

    public static function isMenu($legacy)
    {
        $legacy = (int)$legacy;
        return $legacy === 30116 || $legacy === 30168 || $legacy === 1333;
    }

    public static function ensure()
    {
        static $done = false;
        if ($done) return true;
        $db = ItemDb::conn();
        if (!$db) return false;
        $key = PatchFlag::key('hunshi1_', self::catalog());
        if (PatchFlag::has($db, $key)) {
            $done = true;
            return true;
        }
        $ids = array();
        foreach (self::catalog() as $row) {
            $id = self::putItem($db, $row);
            if ($id > 0) $ids[$row['name']] = $id;
        }
        self::putShop($db, $ids);
        if (method_exists('ItemDb', 'clearDef')) {
            foreach ($ids as $id) ItemDb::clearDef($id);
        }
        PatchFlag::set($db, $key);
        $done = true;
        return true;
    }

    /** @return array<string,int> */
    public static function ids()
    {
        self::ensure();
        $out = array();
        $db = ItemDb::conn();
        if (!$db) return $out;
        foreach (self::catalog() as $row) {
            $name = $row['name'];
            $st = $db->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1');
            if (!$st) continue;
            $st->bind_param('s', $name);
            $st->execute();
            $res = $st->get_result();
            $hit = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($hit) $out[$name] = (int)$hit['id'];
        }
        return $out;
    }

    public static function render($wjid, $npcc, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        self::ensure();
        $npcc = (string)$npcc;
        if ($npcc === 'hun_go') {
            self::goShop((int)$wjid);
            echo "<font color=black>你来到了长安城珠宝店。</font><br/>";
            self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'hun_ok_') === 0) {
            self::upgrade((int)$wjid, (int)substr($npcc, 7));
            echo "<br/>";
            self::link('返回升级', 245, 'hun_list', $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo "<br/>";
            self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($npcc, 'hun_') === 0 && $npcc !== 'hun_list') {
            self::needPage((int)$wjid, (int)substr($npcc, 4), $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        echo "<font color=black>这里可以将婚姻装备进行升级！</font><br/>";
        $ids = self::ids();
        $pairs = array(
            array('【结婚戒指】', '【结婚项链】'),
            array('【纸婚戒指】', '【纸婚项链】'),
            array('【水晶婚戒】', '【水晶婚链】'),
        );
        foreach ($pairs as $pair) {
            self::upLink($pair[0], $ids, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo " ";
            self::upLink($pair[1], $ids, $wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo "<br/>";
        }
        echo "============================<br/>";
        echo "<font color=black>下一阶段升级请到天宫披香殿，找金童升级</font><br/>";
        echo "============================<br/>";
        self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    private static function upLink($name, $ids, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (!isset($ids[$name])) {
            echo "<font color=black>升级" . $name . "</font>";
            return;
        }
        self::link('升级' . $name, 245, 'hun_' . $ids[$name], $wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    private static function needPage($pid, $fromId, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $step = self::stepByFrom($fromId);
        if (!$step) {
            echo "<font color=black>这里不能升级这件婚饰。</font><br/>";
            self::link('返回游戏', 2, 0, $pid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        echo "<font color=black>升级需要" . $step['from'] . "、" . $step['swWen'] . "【夫妻】声望、" . $step['ylWen'] . "银两！</font><br/>";
        if (self::ready($pid, $fromId, $step)) {
            self::link('确定升级', 245, 'hun_ok_' . $fromId, $pid, $a1, $cmid, $cdid, $clj, $npc);
            echo "<br/>";
        }
        self::link('返回游戏', 2, 0, $pid, $a1, $cmid, $cdid, $clj, $npc);
    }

    private static function upgrade($pid, $fromId)
    {
        $step = self::stepByFrom($fromId);
        if (!$step) {
            echo "<font color=black>这里不能升级这件婚饰。</font><br/>";
            return;
        }
        $ids = self::ids();
        $toId = isset($ids[$step['to']]) ? (int)$ids[$step['to']] : 0;
        if ($toId <= 0) {
            echo "<font color=black>升级目标还没准备好。</font><br/>";
            return;
        }
        if (!self::ready($pid, $fromId, $step)) {
            echo "<font color=black>升级需要" . $step['from'] . "、" . $step['swWen'] . "【夫妻】声望、" . $step['ylWen'] . "银两！</font><br/>";
            return;
        }
        $bag = \Hxxy\Player\BagService::kai();
        if (!$bag->kouWuPin($pid, $fromId, '1', 'hunshi_up')) {
            echo "<font color=black>背包里没有" . $step['from'] . "。穿在身上的请先卸下来。</font><br/>";
            return;
        }
        if (!PlayerDb::addSilver($pid, -1 * (int)$step['silver'])) {
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_up_back');
            echo "<font color=black>银两不足，婚饰已经退回背包。</font><br/>";
            return;
        }
        if (!CouplePrestige::add($pid, -1 * (int)$step['sw'])) {
            PlayerDb::addSilver($pid, (int)$step['silver']);
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_up_back');
            echo "<font color=black>夫妻声望不足，材料已经退回。</font><br/>";
            return;
        }
        if ($bag->faDaoJu($pid, $toId, '1', 'hunshi_up') !== 'ok') {
            CouplePrestige::add($pid, (int)$step['sw']);
            PlayerDb::addSilver($pid, (int)$step['silver']);
            $bag->faDaoJu($pid, $fromId, '1', 'hunshi_up_back');
            echo "<font color=black>升级没有完成，材料已经退回。</font><br/>";
            return;
        }
        echo "<font color=black>失去" . $step['from'] . "x1</font><br/>";
        echo "<font color=black>夫妻声望-" . $step['swWen'] . "</font><br/>";
        echo "<font color=black>银两-" . $step['ylWen'] . "</font><br/>";
        echo "<font color=black>得到" . $step['to'] . "x1</font><br/>";
    }

    private static function ready($pid, $fromId, $step)
    {
        if (self::bagQty($pid, $fromId) < 1) return false;
        if (CouplePrestige::get($pid) < (int)$step['sw']) return false;
        return self::silverEnough($pid, (int)$step['silver']);
    }

    private static function bagQty($pid, $itemId)
    {
        $db = \Hxxy\Player\BagService::kai()->lianJie();
        $st = $db->prepare("SELECT COALESCE(SUM(qty),0) FROM player_item WHERE player_id=? AND location='bag' AND item_id=? AND locked=0");
        $st->execute(array((int)$pid, (int)$itemId));
        return (int)$st->fetchColumn();
    }

    private static function silverEnough($pid, $need)
    {
        $db = \Hxxy\Player\BagService::kai()->lianJie();
        $st = $db->prepare('SELECT bbyl FROM all_yl WHERE wjid=? LIMIT 1');
        $st->execute(array((int)$pid));
        $have = $st->fetchColumn();
        if ($have === false) return false;
        $have = ltrim((string)$have, '0');
        if ($have === '') $have = '0';
        $need = (string)(int)$need;
        if (function_exists('bccomp')) return bccomp($have, $need, 0) >= 0;
        if (strlen($have) !== strlen($need)) return strlen($have) > strlen($need);
        return strcmp($have, $need) >= 0;
    }

    private static function stepByFrom($fromId)
    {
        $fromId = (int)$fromId;
        $ids = self::ids();
        foreach (self::steps() as $step) {
            if (isset($ids[$step['from']]) && (int)$ids[$step['from']] === $fromId) return $step;
        }
        return null;
    }

    private static function goShop($pid)
    {
        if (class_exists('TianlaoLock', false) && TianlaoLock::inJail($pid)) return;
        class_exists('iniFile');
        if (!class_exists('iniFile', false)) return;
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => 1, 'y' => 149));
    }

    private static function link($wen, $ye, $code, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $ye;
        $npc[] = $code;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>" . $wen . "</font></a>";
    }

    private static function steps()
    {
        return array(
            array('from' => '【结婚戒指】', 'to' => '【纸婚戒指】', 'sw' => 20000, 'silver' => 15000000, 'swWen' => '20000', 'ylWen' => '1500万'),
            array('from' => '【结婚项链】', 'to' => '【纸婚项链】', 'sw' => 20000, 'silver' => 15000000, 'swWen' => '20000', 'ylWen' => '1500万'),
            array('from' => '【纸婚戒指】', 'to' => '【水晶婚戒】', 'sw' => 60000, 'silver' => 60000000, 'swWen' => '60000', 'ylWen' => '6000万'),
            array('from' => '【纸婚项链】', 'to' => '【水晶婚链】', 'sw' => 60000, 'silver' => 60000000, 'swWen' => '60000', 'ylWen' => '6000万'),
            array('from' => '【水晶婚戒】', 'to' => '【银婚婚戒】', 'sw' => 150000, 'silver' => 150000000, 'swWen' => '15万', 'ylWen' => '1亿5000万'),
            array('from' => '【水晶婚链】', 'to' => '【银婚项链】', 'sw' => 150000, 'silver' => 150000000, 'swWen' => '15万', 'ylWen' => '1亿5000万'),
        );
    }

    private static function catalog()
    {
        $base = array('atk' => array(82, 118), 'def' => array(47, 68), 'matk' => array(43, 62));
        $rows = array(
            array('id' => 11640, 'name' => '【结婚戒指】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 1, 'desc' => '一个结婚用的戒指！可以在月下老人处升级！', 'shop' => 1),
            array('id' => 11641, 'name' => '【结婚项链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 1, 'desc' => '一个结婚用的项链！可以在月下老人处升级！', 'shop' => 2),
            array('id' => 11642, 'name' => '【纸婚戒指】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 2, 'desc' => '纸婚戒指。可以在月下老人处升级！', 'shop' => 0),
            array('id' => 11643, 'name' => '【纸婚项链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 2, 'desc' => '纸婚项链。可以在月下老人处升级！', 'shop' => 0),
            array('id' => 11644, 'name' => '【水晶婚戒】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 3, 'desc' => '水晶婚戒。可以在月下老人处升级！', 'shop' => 0),
            array('id' => 11645, 'name' => '【水晶婚链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 3, 'desc' => '水晶婚链。可以在月下老人处升级！', 'shop' => 0),
            array('id' => 11646, 'name' => '【银婚婚戒】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 4, 'desc' => '银婚婚戒。下一阶段请到天宫披香殿找金童升级！', 'shop' => 0),
            array('id' => 11647, 'name' => '【银婚项链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 4, 'desc' => '银婚项链。下一阶段请到天宫披香殿找金童升级！', 'shop' => 0),
            array('id' => 11648, 'name' => '【珊瑚婚戒】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 5, 'desc' => '珊瑚婚戒。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11649, 'name' => '【珊瑚婚链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 5, 'desc' => '珊瑚婚链。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11650, 'name' => '【金婚戒指】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 6, 'desc' => '金婚戒指。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11651, 'name' => '【金婚项链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 6, 'desc' => '金婚项链。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11652, 'name' => '【钻石婚戒】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 7, 'desc' => '钻石婚戒。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11653, 'name' => '【钻石婚链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 7, 'desc' => '钻石婚链。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11654, 'name' => '【心心】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 8, 'desc' => '心心。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11655, 'name' => '【相印】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 8, 'desc' => '相印。可以在天宫披香殿金童处升级！', 'shop' => 0),
            array('id' => 11656, 'name' => '【心心戒指】', 'slot' => 9, 'type' => '防具-婚戒', 'mul' => 9, 'desc' => '心心戒指。这是最高的婚戒。', 'shop' => 0),
            array('id' => 11657, 'name' => '【相印项链】', 'slot' => 10, 'type' => '防具-婚链', 'mul' => 9, 'desc' => '相印项链。这是最高的婚链。', 'shop' => 0),
        );
        foreach ($rows as $i => $row) {
            $m = (int)$row['mul'];
            $rows[$i]['attrs'] = array(
                'atk' => array($base['atk'][0] * $m, $base['atk'][1] * $m),
                'def' => array($base['def'][0] * $m, $base['def'][1] * $m),
                'matk' => array($base['matk'][0] * $m, $base['matk'][1] * $m),
                'atk_ice' => array(10 * $m, 10 * $m),
                'atk_fire' => array(10 * $m, 10 * $m),
                'atk_thunder' => array(10 * $m, 10 * $m),
                'def_ice' => array($m, $m),
                'def_fire' => array($m, $m),
                'def_thunder' => array($m, $m),
            );
        }
        return $rows;
    }

    private static function putItem($db, $row)
    {
        $name = $row['name'];
        $want = (int)$row['id'];
        $id = 0;
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id ASC LIMIT 1');
        if ($st) {
            $st->bind_param('s', $name);
            $st->execute();
            $res = $st->get_result();
            $hit = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($hit) $id = (int)$hit['id'];
        }
        if ($id <= 0) {
            $st = $db->prepare('SELECT name FROM item_def WHERE id=? LIMIT 1');
            $taken = null;
            if ($st) {
                $st->bind_param('i', $want);
                $st->execute();
                $res = $st->get_result();
                $taken = $res ? $res->fetch_assoc() : null;
                $st->close();
            }
            if (!$taken) $id = $want;
        }
        $slot = (int)$row['slot'];
        $type = $row['type'];
        $desc = $row['desc'];
        $level = 31;
        $weight = 1;
        $bind = 1;
        $bindType = 1;
        $stack = 0;
        $maxStack = 1;
        $holes = 0;
        $cat = 1;
        $trade = 3;
        if ($id <= 0) {
            $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,0,0,0,1,1,?)';
            $st = $db->prepare($sql);
            if (!$st) return 0;
            $st->bind_param('siissiiiiiiii', $name, $cat, $slot, $type, $desc, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $holes);
            if (!$st->execute()) { $st->close(); return 0; }
            $id = (int)$st->insert_id;
            $st->close();
        } else {
            $exists = false;
            $st = $db->prepare('SELECT id FROM item_def WHERE id=? LIMIT 1');
            if ($st) {
                $st->bind_param('i', $id);
                $st->execute();
                $res = $st->get_result();
                $exists = $res && $res->fetch_assoc();
                $st->close();
            }
            if (!$exists && $id === $want) {
                $sql = 'INSERT INTO item_def (id,name,category_id,slot_id,type_text,description,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,0,0,0,1,1,?)';
                $st = $db->prepare($sql);
                if (!$st) return 0;
                $st->bind_param('isiissiiiiiiii', $id, $name, $cat, $slot, $type, $desc, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $holes);
                if (!$st->execute()) { $st->close(); return 0; }
                $st->close();
            } else {
                $sql = 'UPDATE item_def SET name=?, category_id=?, slot_id=?, type_text=?, description=?, bind=?, bind_type=?, trade_type=?, weight=?, level_req=?, stackable=?, max_stack=?, usable=0, can_sell=0, can_drop=1, enabled=1, base_holes=? WHERE id=?';
                $st = $db->prepare($sql);
                if ($st) {
                    $st->bind_param('siissiiiiiiiii', $name, $cat, $slot, $type, $desc, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $holes, $id);
                    $st->execute();
                    $st->close();
                }
            }
        }
        if ($row['shop'] > 0) {
            $price = (string)self::PRICE;
            $st = $db->prepare('UPDATE item_def SET price=?, buy_price=? WHERE id=?');
            if ($st) {
                $st->bind_param('ssi', $price, $price, $id);
                $st->execute();
                $st->close();
            }
        }
        self::putAttrs($db, $id, $row['attrs']);
        return $id;
    }

    private static function putAttrs($db, $id, $attrs)
    {
        $st = $db->prepare('DELETE FROM item_attr WHERE item_id=?');
        if ($st) {
            $st->bind_param('i', $id);
            $st->execute();
            $st->close();
        }
        $st = $db->prepare('INSERT INTO item_attr (item_id, attr_key, min_val, max_val) VALUES (?,?,?,?)');
        if (!$st) return;
        foreach ($attrs as $k => $v) {
            $min = (int)$v[0];
            $max = (int)$v[1];
            $st->bind_param('isii', $id, $k, $min, $max);
            $st->execute();
        }
        $st->close();
    }

    private static function putShop($db, $ids)
    {
        $shop = self::SHOP;
        $st = $db->prepare('DELETE FROM npc_shop WHERE shop_id=?');
        if ($st) {
            $st->bind_param('i', $shop);
            $st->execute();
            $st->close();
        }
        $price = (string)self::PRICE;
        foreach (self::catalog() as $row) {
            if ((int)$row['shop'] <= 0 || !isset($ids[$row['name']])) continue;
            $item = (int)$ids[$row['name']];
            $sort = (int)$row['shop'];
            $st = $db->prepare('INSERT INTO npc_shop (shop_id, item_id, price, sort) VALUES (?,?,?,?)');
            if (!$st) {
                $st = $db->prepare('INSERT INTO npc_shop (shop_id, item_id, price) VALUES (?,?,?)');
                if (!$st) continue;
                $st->bind_param('iis', $shop, $item, $price);
            } else {
                $st->bind_param('iisi', $shop, $item, $price, $sort);
            }
            $st->execute();
            $st->close();
        }
    }
}
