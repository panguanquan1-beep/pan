<?php
/**
 * 如意特权 VIP 练级专区（危）。独立实例 dtx=96，不写入世界地图表。
 * PHP 5.6。
 */
require_once __DIR__ . '/FuliActive.php';
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/TianlaoLock.php';
require_once __DIR__ . '/StreetFeat.php';

class VipLjZone
{
    const DTX = 96;
    const DTY = 0;
    const TOWN_X = 1;
    const TOWN_Y = 0;
    const MOB_ID = 31134;
    const BLESS_SEC = 600;

    public static function mobId()
    {
        return self::MOB_ID;
    }

    public static function coords($pid)
    {
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        return array(
            (int)$ini->getItem('地图坐标', 'x'),
            (int)$ini->getItem('地图坐标', 'y'),
        );
    }

    public static function isHere($pid)
    {
        $c = self::coords($pid);
        return $c[0] === self::DTX && $c[1] === self::DTY;
    }

    public static function blessActive($pid)
    {
        $until = PlayerDb::get($pid, 'ruyi_vip_bless_until', '');
        return $until !== '' && $until > date('Y-m-d H:i:s');
    }

    public static function claimedToday($pid)
    {
        return PlayerDb::get($pid, 'ruyi_vip_bless_day', '') === date('Y-m-d');
    }

    public static function grantBless($pid)
    {
        PlayerDb::set($pid, 'ruyi_vip_bless_day', date('Y-m-d'));
        PlayerDb::set($pid, 'ruyi_vip_bless_until', date('Y-m-d H:i:s', time() + self::BLESS_SEC));
    }

    /**
     * 本次请求内，刷新自动开战的只数（仅 1 或 3）。点名进入不设此标记。
     */
    private static $refreshPack = 0;

    public static function markRefreshPack()
    {
        // 官方实录刷新为 1 只或 3 只，未见 2 只；几率未写明，各半。
        self::$refreshPack = (mt_rand(1, 2) === 1) ? 1 : 3;
    }

    /**
     * 战斗初始化取走刷新只数；没有标记则返回 0。
     */
    public static function takeRefreshPack()
    {
        $n = (int)self::$refreshPack;
        self::$refreshPack = 0;
        if ($n === 1 || $n === 3) {
            return $n;
        }
        return 0;
    }

    public static function teleport($pid, $x, $y)
    {
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => (int)$x, 'y' => (int)$y));
    }

    public static function enter($pid)
    {
        if (class_exists('TianlaoLock', false) && TianlaoLock::inJail($pid)) {
            return 'jail';
        }
        self::teleport($pid, self::DTX, self::DTY);
        return 'ok';
    }

    public static function leave($pid)
    {
        self::teleport($pid, self::TOWN_X, self::TOWN_Y);
        return 'ok';
    }

    public static function echoContinue($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo StreetFeat::a('继续', 763, 'ruyi_use_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function echoBlessGot($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo "获得vip冲级区挑战祝福10分钟！<br/>";
        self::echoContinue($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    /**
     * @return string|array|null  'scene' / array('fight'=>id) / null（已输出页面）
     */
    public static function dispatch($arg, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = (int)$wjid;
        if ($arg === 'ruyi_use_leave') {
            self::leave($wjid);
            return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($arg === 'ruyi_use_enter') {
            if (!FuliActive::hasRuyi($wjid)) {
                echo "需要如意特权才能进入vip练级区！<br/>";
                echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return null;
            }
            if (!self::blessActive($wjid)) {
                echo "祝福期内才能使用vip练级区！<br/>";
                echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return null;
            }
            if (class_exists('TianlaoLock', false) && TianlaoLock::inJail($wjid)) {
                echo TianlaoLock::denyMsg();
                echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return null;
            }
            self::enter($wjid);
            return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($arg === 'ruyi_use_zone') {
            if (!FuliActive::hasRuyi($wjid)) {
                echo "需要如意特权才能进入vip练级区！<br/>";
                echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return null;
            }
            if (self::blessActive($wjid)) {
                if (class_exists('TianlaoLock', false) && TianlaoLock::inJail($wjid)) {
                    echo TianlaoLock::denyMsg();
                    echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                    return null;
                }
                self::enter($wjid);
                return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if (self::claimedToday($wjid)) {
                echo "今天已经领取一次了！<br/>";
                echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return null;
            }
            self::grantBless($wjid);
            self::echoBlessGot($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return null;
        }
        if ($arg === 'ruyi_atk_confirm') {
            // 点场景「黄金小妖」先出确认页，不直接开战（官方实录）
            if (!self::isHere($wjid) || !self::blessActive($wjid)) {
                return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            echo "vip练级专区<br/>";
            echo StreetFeat::a('攻击黄金小妖', 763, 'ruyi_atk_fight', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo "=====================<br/>";
            echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return null;
        }
        if ($arg === 'ruyi_atk_fight') {
            // 确认页上的「攻击黄金小妖」：固定 1 只（官方点名进入是 1 只）
            if (!self::isHere($wjid) || !self::blessActive($wjid)) {
                return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            return array('fight' => self::MOB_ID);
        }
        if ($arg === 'ruyi_vip_refresh') {
            if (!self::isHere($wjid)) {
                return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if (!self::blessActive($wjid)) {
                // 祝福到期：不踢人，刷新只重载场景，不再出怪、不开战
                return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if (mt_rand(1, 100) <= 97) {
                self::markRefreshPack();
                return array('fight' => self::MOB_ID);
            }
            return StreetFeat::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        echo "功能无法使用！<br/>";
        echo StreetFeat::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        return null;
    }
}
