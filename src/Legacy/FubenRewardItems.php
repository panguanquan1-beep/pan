<?php
/**
 * 通天水府、压龙洞领奖按物品全名发放。名字对不上 item_def 时整笔奖励回滚。
 * 只补缺的名字。已有同名且有效果的不改；效果为空的经验卷和演武图补上使用效果。PHP 5.6。
 */
class FubenRewardItems
{
    public static function ensure()
    {
        static $done = false;
        if ($done) {
            return true;
        }
        class_exists('ItemDb');
        class_exists('PatchFlag');
        if (!class_exists('ItemDb', false) || !method_exists('ItemDb', 'conn')) {
            return false;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return false;
        }
        $key = PatchFlag::key('fbreward1_', self::specs());
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $key)) {
            $done = true;
            return true;
        }
        $qi = true;
        foreach (self::specs() as $spec) {
            if (!self::put($db, $spec)) {
                $qi = false;
            }
        }
        if ($qi && class_exists('PatchFlag', false)) {
            PatchFlag::set($db, $key);
        }
        if (method_exists('ItemDb', 'clearDef')) {
            ItemDb::clearDef();
        }
        $done = true;
        return true;
    }

    private static function specs()
    {
        return array(
            array(
                'id' => 11648,
                'name' => '【5亿经验卷轴】',
                'category_id' => 6,
                'type_text' => '卷轴',
                'description' => '使用后获得5亿经验。',
                'usable' => 1,
                'consume_on_use' => 1,
                'effect_type' => 'gift',
                'use_effect' => '{"exp":"500000000","exp_free":1}',
            ),
            array(
                'id' => 11649,
                'name' => '【副本小礼物】',
                'category_id' => 8,
                'type_text' => '礼盒',
                'description' => '副本通关赠送的小礼物。',
                'usable' => 0,
                'consume_on_use' => 0,
                'effect_type' => '',
                'use_effect' => '',
            ),
            array(
                'id' => 11650,
                'name' => '【千年寒冰】',
                'category_id' => 4,
                'type_text' => '材料',
                'description' => '通天水府的寒冰，可用来升级115级师门兵器。',
                'usable' => 0,
                'consume_on_use' => 0,
                'effect_type' => '',
                'use_effect' => '',
            ),
            array(
                'id' => 11651,
                'name' => '【千年冰魄】',
                'category_id' => 4,
                'type_text' => '材料',
                'description' => '通天水府的冰魄，可用来升级120级师门兵器。',
                'usable' => 0,
                'consume_on_use' => 0,
                'effect_type' => '',
                'use_effect' => '',
            ),
            array(
                'id' => 11652,
                'name' => '〖演武斗法图〗',
                'category_id' => 6,
                'type_text' => '卷轴',
                'description' => '使用后获得进入【斗法演武图】的祝福，效果保留一天。',
                'usable' => 1,
                'consume_on_use' => 1,
                'effect_type' => 'ywdt_bless',
                'use_effect' => '',
            ),
            array(
                'id' => 10092,
                'name' => '【加持的防具宝石箱】',
                'category_id' => 8,
                'type_text' => '宝箱',
                'description' => '',
                'bind' => 1,
                'bind_type' => 1,
                'trade_type' => 8,
                'usable' => 1,
                'consume_on_use' => 0,
                'effect_type' => '',
                'use_effect' => '',
                'can_sell' => 0,
            ),
        );
    }

    private static function put($db, $spec)
    {
        $name = $spec['name'];
        $st = $db->prepare('SELECT id, effect_type FROM item_def WHERE name = ? ORDER BY id ASC LIMIT 1');
        if (!$st) {
            return false;
        }
        $st->bind_param('s', $name);
        $st->execute();
        $st->bind_result($haveId, $haveEff);
        $found = $st->fetch();
        $st->close();
        if ($found) {
            if (($haveEff === null || $haveEff === '') && $spec['effect_type'] !== '') {
                $eff = $spec['effect_type'];
                $use = $spec['use_effect'];
                $usable = (int) $spec['usable'];
                $consume = (int) $spec['consume_on_use'];
                $up = $db->prepare('UPDATE item_def SET usable = ?, consume_on_use = ?, effect_type = ?, use_effect = ? WHERE id = ? AND (effect_type = \'\' OR effect_type IS NULL)');
                if ($up) {
                    $up->bind_param('iissi', $usable, $consume, $eff, $use, $haveId);
                    $up->execute();
                    $up->close();
                }
            }
            return true;
        }
        $id = (int) $spec['id'];
        $busy = $db->prepare('SELECT id FROM item_def WHERE id = ? LIMIT 1');
        $taken = false;
        if ($busy) {
            $busy->bind_param('i', $id);
            $busy->execute();
            $busy->bind_result($busyId);
            $taken = (bool) $busy->fetch();
            $busy->close();
        }
        $cat = (int) $spec['category_id'];
        $type = $spec['type_text'];
        $desc = $spec['description'];
        $bind = isset($spec['bind']) ? (int) $spec['bind'] : 0;
        $bindType = isset($spec['bind_type']) ? (int) $spec['bind_type'] : 0;
        $trade = isset($spec['trade_type']) ? (int) $spec['trade_type'] : 3;
        $weight = 1;
        $stack = 1;
        $usable = (int) $spec['usable'];
        $consume = (int) $spec['consume_on_use'];
        $eff = $spec['effect_type'];
        $use = $spec['use_effect'];
        $sell = isset($spec['can_sell']) ? (int) $spec['can_sell'] : 0;
        if ($taken) {
            $ins = $db->prepare('INSERT INTO item_def (name,category_id,type_text,description,bind,bind_type,trade_type,weight,stackable,usable,consume_on_use,effect_type,use_effect,can_sell) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            if (!$ins) {
                return false;
            }
            // name cat type desc bind bindType trade weight stack usable consume effect use sell
            $ins->bind_param('sissiiiiiiissi', $name, $cat, $type, $desc, $bind, $bindType, $trade, $weight, $stack, $usable, $consume, $eff, $use, $sell);
        } else {
            $ins = $db->prepare('INSERT INTO item_def (id,name,category_id,type_text,description,bind,bind_type,trade_type,weight,stackable,usable,consume_on_use,effect_type,use_effect,can_sell) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            if (!$ins) {
                return false;
            }
            // id name cat type desc bind bindType trade weight stack usable consume effect use sell
            $ins->bind_param('isissiiiiiiissi', $id, $name, $cat, $type, $desc, $bind, $bindType, $trade, $weight, $stack, $usable, $consume, $eff, $use, $sell);
        }
        $ok = $ins->execute();
        $ins->close();
        return (bool) $ok;
    }
}
