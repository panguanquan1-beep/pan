<?php
/**
 * 快速回城 / 回城卷目标计算
 * 规则：
 * 1) 张果老（npc_def 1005）能传送到的地图（按 dtx），整张图任一位置都回十字街头(1,0)；
 * 2) 冰晶塔(dtx=49)、武财神试炼场(dtx=95)同样回十字街头；
 * 3) 从长安城拆出来的室内图（如化生寺 dtx=300，只在自己这张图的 dty=0）
 *    只要能走回长安城(dtx=1)，也回十字街头。只沿着 dtx=1、414 和 dtx>=300 的拆分图走，
 *    不会把大雁塔、野外迷宫算进去。
 * 4) 渔村（dtx=0）整张图一律回渔村广场(0,0)，不送长安。
 * 5) 其余地图保持原逻辑：回到当前区域中心(dty=0)。
 *    若人已经在该中心（用卷会原地不动），改为送回十字街头（渔村除外）。
 *
 * 张果老的传送清单直接读 npc_teleport（按 dtx 取“地图”，不只比对一个格子），
 * 以后在张果老那里加/删传送点，快速回城自动跟随，不用改代码。
 *
 * 回城卷照旧扣 1 张（在 item_use.php 里先扣后换算）。
 */
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';

class QuickReturn
{
    const ZGL_NPC = 1005;   // 十字街头·张果老(开封传送)
    const TOWN_X  = 1;      // 十字街头
    const TOWN_Y  = 0;
    const YUCUN_X = 0;      // 东海渔村·渔村广场
    const YUCUN_Y = 0;

    /** 张果老能传送到的地图编号集合（按 dtx 归类），键为 dtx */
    public static function zones()
    {
        static $zoneSet = null;
        if ($zoneSet !== null) return $zoneSet;

        $zoneSet = array();
        $db = ItemDb::conn();
        $npc = self::ZGL_NPC;
        $st = $db->prepare("SELECT dtx FROM npc_teleport WHERE npc_id=? AND enabled=1");
        if ($st) {
            $st->bind_param('i', $npc);
            if ($st->execute()) {
                $res = $st->get_result();
                while ($r = $res->fetch_assoc()) $zoneSet[(int)$r['dtx']] = true;
            }
            $st->close();
        }
        return $zoneSet;
    }

    /** 兼容旧调用：返回 "dtx,dty" 形式的地点集合 */
    public static function destinations()
    {
        $set = array();
        foreach (self::zones() as $dtx => $v) $set[$dtx . ',*'] = true;
        return $set;
    }

    /** 当前所在地图是否属于“张果老可传送地图” */
    public static function inZglZone($dtx)
    {
        $z = self::zones();
        return isset($z[(int)$dtx]);
    }

    /**
     * 长安城里拆出去的场景（化生寺、厢房等）：
     * 从 dtx=1 出发，只经过 dtx=1、长安国家区(414) 和 dtx>=300 的拆分图。
     * 键为 dtx。
     */
    public static function changanSideZones()
    {
        static $set = null;
        if ($set !== null) return $set;

        $set = array();
        $db = ItemDb::conn();
        $res = $db->query("SELECT dtx, to_dtx FROM map_exit");
        if (!$res) return $set;

        $adj = array();
        while ($r = $res->fetch_assoc()) {
            $a = (int)$r['dtx'];
            $b = (int)$r['to_dtx'];
            if (!isset($adj[$a])) $adj[$a] = array();
            $adj[$a][$b] = true;
            if (!isset($adj[$b])) $adj[$b] = array();
            $adj[$b][$a] = true;
        }
        $res->free();

        $q = array(self::TOWN_X);
        $seen = array(self::TOWN_X => true);
        while ($q) {
            $cur = array_shift($q);
            if (!isset($adj[$cur])) continue;
            foreach ($adj[$cur] as $n => $unused) {
                if (isset($seen[$n])) continue;
                // 不走进旧的野外/迷宫图（dtx<300 且不是长安城、国家区）
                if ($n !== self::TOWN_X && $n !== 414 && $n < 300) continue;
                $seen[$n] = true;
                $q[] = $n;
            }
        }
        unset($seen[self::TOWN_X]);
        $set = $seen;
        return $set;
    }

    /** 未满 10 级且未入门派，不能进长安；回城落到渔村广场，避免扣了卷却被门槛弹回原地。 */
    public static function blockedFromChangan($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        $db = ItemDb::conn();
        $st = $db->prepare("SELECT dj, mpp FROM all_zt WHERE wjid=? LIMIT 1");
        if (!$st) return false;
        $st->bind_param('i', $pid);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$row) return false;
        $lv = (int)$row['dj'];
        $mp = $row['mpp'];
        return $lv < \Hxxy\Module\Menpai\Gate::MIN_LEVEL && !\Hxxy\Module\Menpai\Gate::hasMenpai((int)$mp);
    }

    /** 返回 array(目标 dtx, 目标 dty) */
    public static function target($dtx, $dty, $pid = 0)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($pid <= 0 && isset($GLOBALS['wjid'])) $pid = (int)$GLOBALS['wjid'];

        // 渔村整张图一律回渔村广场，不要因「已在区域中心」或张果老可传送而送到长安十字街头
        if ($dtx === self::YUCUN_X) {
            return array(self::YUCUN_X, self::YUCUN_Y);
        }

        // 武财神试炼场（dtx=95）：击杀后本层守卫当日消失、且塔内无上下出口，允许快速回城脱身
        if ($dtx === 95) $dest = array(self::TOWN_X, self::TOWN_Y);
        // 冰晶塔（dtx=49）：如意传送门可直达的副本地图，整张地图任一房间快速回城都回十字街头
        elseif ($dtx === 49) $dest = array(self::TOWN_X, self::TOWN_Y);
        elseif (self::inZglZone($dtx)) $dest = array(self::TOWN_X, self::TOWN_Y);
        else {
            $side = self::changanSideZones();
            if (isset($side[$dtx])) $dest = array(self::TOWN_X, self::TOWN_Y);
            // 其余地图：回到当前区域中心。若人已经在中心（会原地不动），改送十字街头。
            elseif ($dty === 0 && !($dtx === self::TOWN_X && $dty === self::TOWN_Y)) {
                $dest = array(self::TOWN_X, self::TOWN_Y);
            } else {
                $dest = array($dtx, 0);
            }
        }

        // 新手进不了长安：送到渔村广场，不要先写十字街头再被 mapid 弹回原地
        if ($dest[0] === self::TOWN_X && $dest[1] === self::TOWN_Y && self::blockedFromChangan($pid)) {
            return array(self::YUCUN_X, self::YUCUN_Y);
        }
        return $dest;
    }

    /** 是否本次是“回十字街头” */
    public static function toTown($dtx, $dty, $pid = 0)
    {
        $t = self::target($dtx, $dty, $pid);
        return ($t[0] === self::TOWN_X && $t[1] === self::TOWN_Y);
    }
}
