<?php
/**
 * 8点在线礼包：每天 8:00-9:30（与晚间礼包同一套时钟）由玩家手动领取一次。
 * 号从 10000 起。是不是玩家用 xy_is_player_id，不要再用大于 10000000。
 * PHP 5.6。
 */
class_exists('PlayerDb');
class_exists('FuliActive');

class MorningLogin
{
    const ITEM_NAME = '【西游8点在线礼包】';
    const KV = 'morning_login_pack_day';
    const PAGE = 814;

    public static function itemId()
    {
        $id = FuliActive::itemIdByName(self::ITEM_NAME);
        if ($id > 0) return $id;
        return self::ensureItem();
    }

    public static function ensureItem()
    {
        class_exists('ItemDb');
        $db = ItemDb::conn();
        if (!$db) return 0;
        $name = self::ITEM_NAME;
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? LIMIT 1');
        if ($st) {
            $st->bind_param('s', $name);
            $st->execute();
            $res = $st->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($row) return (int)$row['id'];
        }
        $cat = 5;
        $type = '其它';
        $desc = '每天8:00-9:30在线领取的礼包。';
        $extra = '';
        $bind = 1;
        $bindType = 1;
        $trade = 8;
        $weight = 1;
        $level = 1;
        $stack = 1;
        $maxStack = 99999999;
        $usable = 0;
        $sell = 0;
        $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 0, 1, 0)';
        $ins = $db->prepare($sql);
        if (!$ins) return 0;
        $ins->bind_param('sisssiiiiiiiii', $name, $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $sell);
        $ok = $ins->execute();
        $id = $ok ? (int)$ins->insert_id : 0;
        $ins->close();
        return $id;
    }

    public static function inWindow($ts = null)
    {
        if ($ts === null) {
            $ts = time();
        }
        $hm = (int)date('Hi', $ts);
        return $hm >= 800 && $hm <= 930;
    }

    public static function grantedToday($pid, $ts = null)
    {
        if ($ts === null) {
            $ts = time();
        }
        return PlayerDb::get((int)$pid, self::KV, '') === date('Y-m-d', $ts);
    }

    public static function shouldSkipPage($cmdd, $npcc)
    {
        $cmdd = (int)$cmdd;
        if (in_array($cmdd, array(1, 298, 334, 766, 767, 811, self::PAGE), true)) {
            return true;
        }
        if ($cmdd === 750) {
            $k = is_string($npcc) ? $npcc : '';
            if ($k === 'qkl_v' || $k === 'logout') {
                return true;
            }
        }
        return false;
    }

    /**
     * 玩家手动领取。返回 ok / already / window / fail。
     */
    public static function claim($pid)
    {
        $pid = (int)$pid;
        if (!\Hxxy\Player\IdService::isValidPlayerId($pid)) {
            return 'fail';
        }
        if (!self::inWindow()) {
            return 'window';
        }
        if (self::grantedToday($pid)) {
            return 'already';
        }
        $id = self::itemId();
        if ($id <= 0 || !ItemDb::def($id)) {
            return 'fail';
        }
        $gave = \Hxxy\Player\BagService::kai()->legacyGive($pid, $id, 1, 'morning', 'claim');
        if ($gave === false) {
            return 'fail';
        }
        PlayerDb::set($pid, self::KV, date('Y-m-d'));
        return 'ok';
    }

    public static function canClaim($pid)
    {
        $pid = (int)$pid;
        return \Hxxy\Player\IdService::isValidPlayerId($pid) && self::inWindow() && !self::grantedToday($pid);
    }

    /**
     * 场景顶部礼物公告。仅在 8:00-9:30 且今日未领时显示，点进去到 814 领取。
     */
    public static function renderBanner($pid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (isset($GLOBALS['cmdd']) && self::shouldSkipPage($GLOBALS['cmdd'], isset($GLOBALS['npcc']) ? $GLOBALS['npcc'] : 0)) {
            return;
        }
        if (!self::canClaim($pid)) {
            return;
        }
        class_exists('RefImg');
        $img = RefImg::tag('g1570_gth', '感叹号');
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = self::PAGE;
        $npc[] = 0;
        echo $img . "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'><font color=red>【8点在线礼包请在时限内领取查收~】</font></a><br/>";
    }
}
