<?php
/**
 * 如意9及以上补领【混沌战神宠物蛋】公告。
 * 场景顶部显示，点击即发放一枚；领过或已由 VIP9 礼包发过则不再显示。
 * PHP 5.6。
 */
class HundunEggNotice
{
    const ITEM_ID = 11518;
    const ITEM_NAME = '【混沌战神宠物蛋】';
    const PAGE_CLAIM = 825;
    const KV = 'ruyi9_hundun_egg';
    const BANNER = '【公告】如意9及以上可补领【混沌战神宠物蛋】x1';

    public static function claimed($pid)
    {
        require_once __DIR__ . '/PlayerDb.php';
        return PlayerDb::get((int)$pid, self::KV, '') === '1';
    }

    public static function markClaimed($pid)
    {
        require_once __DIR__ . '/PlayerDb.php';
        PlayerDb::set((int)$pid, self::KV, '1');
    }

    public static function ruyiLevel($pid)
    {
        require_once __DIR__ . '/RuyiDb.php';
        return (int)RuyiDb::getVipLevel((int)$pid);
    }

    public static function hasEggItem($pid)
    {
        require_once __DIR__ . '/ItemDb.php';
        $pid = (int)$pid;
        return ItemDb::qty($pid, self::ITEM_ID, 'bag') > 0
            || ItemDb::qty($pid, self::ITEM_ID, 'warehouse') > 0;
    }

    public static function canShow($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return false;
        }
        if (self::claimed($pid)) {
            return false;
        }
        if (self::ruyiLevel($pid) < 9) {
            return false;
        }
        if (self::hasEggItem($pid)) {
            self::markClaimed($pid);
            return false;
        }
        return true;
    }

    /**
     * 返回 ok / already / low / fail。
     */
    public static function claim($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return 'fail';
        }
        if (self::claimed($pid) || self::hasEggItem($pid)) {
            if (!self::claimed($pid)) {
                self::markClaimed($pid);
            }
            return 'already';
        }
        if (self::ruyiLevel($pid) < 9) {
            return 'low';
        }
        require_once __DIR__ . '/ItemDb.php';
        require_once __DIR__ . '/PetSystem.php';
        PetSystem::ensureHundunEgg();
        $after = \Hxxy\Player\BagService::kai()->legacyGive($pid, self::ITEM_ID, 1, 'ruyi9_hundun_egg', 'notice');
        if ($after === false) {
            return 'fail';
        }
        self::markClaimed($pid);
        return 'ok';
    }

    public static function renderBanner($pid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $pid = (int)$pid;
        if (!self::canShow($pid)) {
            return;
        }
        require_once __DIR__ . '/RefImg.php';
        $img = RefImg::tag('g1570_gth', '感叹号');
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = self::PAGE_CLAIM;
        $npc[] = 0;
        echo $img . "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'><font color=red>" . self::BANNER . "</font></a><br/>";
    }
}
