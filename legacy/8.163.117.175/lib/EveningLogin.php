<?php
/**
 * 西游晚间登录礼包：每天 20:00-21:30（Asia/Shanghai）由玩家手动领取一次。
 * PHP 5.6。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/FuliActive.php';

class EveningLogin
{
    const ITEM_NAME = '【西游晚间登录礼包】';
    const ITEM_ID = 10756;
    const KV = 'evening_login_pack_day';

    public static function itemId()
    {
        $id = FuliActive::itemIdByName(self::ITEM_NAME);
        return $id > 0 ? $id : self::ITEM_ID;
    }

    public static function inWindow($ts = null)
    {
        if ($ts === null) {
            $ts = time();
        }
        $hm = (int)date('Hi', $ts);
        return $hm >= 2000 && $hm <= 2130;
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
        if (in_array($cmdd, array(1, 298, 334, 766, 767, 811), true)) {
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
        if ($pid <= 10000000) {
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
        PlayerDb::set($pid, self::KV, date('Y-m-d'));
        \Hxxy\Player\BagService::kai()->legacyGive($pid, $id, 1, 'evening', 'claim');
        return 'ok';
    }

    public static function canClaim($pid)
    {
        $pid = (int)$pid;
        return $pid > 10000000 && self::inWindow() && !self::grantedToday($pid);
    }

    /**
     * 场景顶部礼物公告。仅在 20:00-21:30 且今日未领时显示，点进去到 811 领取。
     */
    public static function renderBanner($pid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        if (!self::canClaim($pid)) {
            return;
        }
        require_once __DIR__ . '/RefImg.php';
        $img = RefImg::tag('g1570_gth', '感叹号');
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 811;
        $npc[] = 0;
        echo $img . "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'><font color=red>【这里有一份你的礼物请在时限内领取查收~】</font></a><br/>";
    }
}
