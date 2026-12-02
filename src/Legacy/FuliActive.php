<?php
require_once __DIR__ . '/wan.php';

/**
 * 福利中心：活跃度、档位领取、如意特权判定与每日领取。
 * PHP 5.6。文案以 2026-11-12 参考号实录为准。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once hxxy_wan() . '/lib/RuyiDb.php';
require_once hxxy_wan() . '/lib/TianlaoLock.php';

class FuliActive
{
    public static $TIERS = array(20, 50, 100, 200, 300, 500, 700);

    /** 活跃度来源（完成一次计，每天每类只加一次） */
    public static $SOURCES = array(
        'daily' => array('pts' => 5, 'label' => '【每日】'),
        'bounty' => array('pts' => 5, 'label' => '【赏金】'),
        'fb' => array('pts' => 15, 'label' => '【副本】'),
        'couple' => array('pts' => 10, 'label' => '【夫妻】'),
        'dongtian' => array('pts' => 10, 'label' => '【洞天】'),
        'camp' => array('pts' => 10, 'label' => '【阵营】'),
        'ghost' => array('pts' => 15, 'label' => '【抓鬼】'),
        'shenshou' => array('pts' => 10, 'label' => '【超级神兽】'),
    );

    public static function today()
    {
        return date('Y-m-d');
    }

    public static function ensureDay($pid)
    {
        $pid = (int)$pid;
        $d = PlayerDb::get($pid, 'fuli_day', '');
        if ($d !== self::today()) {
            PlayerDb::set($pid, 'fuli_day', self::today());
            PlayerDb::set($pid, 'fuli_pts', '0');
            PlayerDb::set($pid, 'fuli_src', '');
            PlayerDb::set($pid, 'fuli_claimed', '');
        }
    }

    public static function points($pid)
    {
        self::ensureDay($pid);
        return (int)PlayerDb::get($pid, 'fuli_pts', '0');
    }

    /** 完成一类活跃来源，每天只加一次。返回实际增加的点数。 */
    public static function addSource($pid, $key)
    {
        if (!isset(self::$SOURCES[$key])) return 0;
        self::ensureDay($pid);
        $src = PlayerDb::get($pid, 'fuli_src', '');
        $have = $src === '' ? array() : explode(',', $src);
        if (in_array($key, $have, true)) return 0;
        $have[] = $key;
        $add = (int)self::$SOURCES[$key]['pts'];
        PlayerDb::set($pid, 'fuli_src', implode(',', $have));
        PlayerDb::set($pid, 'fuli_pts', (string)(self::points($pid) + $add));
        return $add;
    }

    /** 直接增加活跃度（不限制每天一次）。赏金任务每次交都会 +5。 */
    public static function addPoints($pid, $n)
    {
        $n = (int)$n;
        if ($n <= 0) return 0;
        self::ensureDay($pid);
        PlayerDb::set($pid, 'fuli_pts', (string)(self::points($pid) + $n));
        return $n;
    }

    public static function claimedTiers($pid)
    {
        self::ensureDay($pid);
        $s = PlayerDb::get($pid, 'fuli_claimed', '');
        if ($s === '') return array();
        $o = array();
        foreach (explode(',', $s) as $t) {
            if ($t !== '') $o[] = (int)$t;
        }
        return $o;
    }

    /**
     * 领取档位奖励。奖励内容参考号未录到，用普通经验/银两/【小蟠桃】，禁止金豆。
     * 返回文案数组或错误字符串。
     */
    public static function claimTier($pid, $tier)
    {
        $pid = (int)$pid;
        $tier = (int)$tier;
        if (!in_array($tier, self::$TIERS, true)) return '没有这个档位！';
        self::ensureDay($pid);
        if (self::points($pid) < $tier) return '你的活跃度不足！';
        $have = self::claimedTiers($pid);
        if (in_array($tier, $have, true)) return '你已经领取过这个档位的奖励了！';
        $have[] = $tier;
        PlayerDb::set($pid, 'fuli_claimed', implode(',', $have));
        $out = array();
        $exp = $tier * 100;
        $silver = $tier * 500;
        $peach = 9408;
        $peachN = $tier >= 100 ? (int)($tier / 50) : 0;
        if ($exp > 0) {
            $up = PlayerDb::addExp($pid, $exp);
            $out[] = '经验+' . $exp;
            if ($up) $out[] = '恭喜你！升级了（目前等级：' . $up . '级）';
        }
        if ($silver > 0) {
            PlayerDb::addSilver($pid, $silver);
            $out[] = '银两+' . $silver;
        }
        if ($peachN > 0 && ItemDb::def($peach)) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $peach, $peachN, 'fuli', 'tier:' . $tier);
            $out[] = '得到【小蟠桃】x' . $peachN;
        }
        return $out;
    }

    public static function itemIdByName($name)
    {
        $name = (string)$name;
        $st = ItemDb::conn()->prepare('SELECT id FROM item_def WHERE name=? LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    public static function exchangeTitle($pid, $kind)
    {
        $pid = (int)$pid;
        if ($kind === 'shard') {
            $from = self::itemIdByName('【活跃达人(碎片)】');
            $to = self::itemIdByName('【活跃达人】');
            $need = 1;
            if ($from <= 0 || $to <= 0) return '兑换道具尚未入库！';
            if (ItemDb::qty($pid, $from) < $need) return '你的【活跃达人(碎片)】不足！';
            if (!ItemDb::consume($pid, $from, $need, 'fuli', 'title_shard')) return '扣除失败！';
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $to, 1, 'fuli', 'title_shard');
            return array('失去【活跃达人(碎片)】x1', '得到【活跃达人】x1');
        }
        if ($kind === 'super') {
            $from = self::itemIdByName('【活跃达人】');
            $to = self::itemIdByName('【超级活跃达人】');
            if ($from <= 0 || $to <= 0) return '兑换道具尚未入库！';
            if (ItemDb::qty($pid, $from) < 10) return '你的【活跃达人】不足！';
            if (!ItemDb::consume($pid, $from, 10, 'fuli', 'title_super')) return '扣除失败！';
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $to, 1, 'fuli', 'title_super');
            return array('失去【活跃达人】x10', '得到【超级活跃达人】x1');
        }
        return '无法兑换！';
    }

    /** 快速传送目的地（落到对应 NPC 所在场景） */
    public static function travelTarget($key)
    {
        /* 目的地以 NPC 在 map_npc 里的实际挂载点为准：NPC 换位置/换场景后这里自动跟着走，
           查不到时退回下面这份既有坐标，保证传送不会失效。 */
        static $names = array(
            'trainer' => '新手训练员',
            'merchant' => '西域商人',
            'ruyimen' => '如意传送门',
            'yuexia' => '月下老人',
            'duobao' => '多宝道人',
            'libai' => '李白(国家传送)',
            'shenyuan' => '上古深渊',
        );
        static $fallback = array(
            'trainer' => array(1, 15),
            'merchant' => array(1, 6),
            'ruyimen' => array(1, 1),
            'yuexia' => array(7, 13),
            'duobao' => array(1, 6),
            'libai' => array(1, 0),
            'shenyuan' => array(1, 2),
        );
        if (!isset($names[$key])) return null;

        $conn = ItemDb::conn();
        if ($conn) {
            $kw = $conn->real_escape_string($names[$key]);
            $res = $conn->query("SELECT n.dtx,n.dty FROM map_npc n JOIN npc_def d ON d.id=n.npc_id WHERE d.name LIKE '%{$kw}%' ORDER BY n.dtx,n.dty LIMIT 1");
            $row = $res ? $res->fetch_row() : null;
            if ($row && (int)$row[0] >= 0 && (int)$row[1] >= 0) return array((int)$row[0], (int)$row[1]);
        }
        return isset($fallback[$key]) ? $fallback[$key] : null;
    }

    public static function go($pid, $key)
    {
        if (TianlaoLock::inJail($pid)) return false;
        $t = self::travelTarget($key);
        if (!$t) return false;
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => (int)$t[0], 'y' => (int)$t[1]));
        return true;
    }

    public static function hasRuyi($pid)
    {
        return self::ruyiUntil($pid) !== '';
    }

    public static function ruyiUntil($pid)
    {
        $pid = (int)$pid;
        $until = PlayerDb::get($pid, 'ruyi_until', '');
        if ($until !== '' && $until >= date('Y-m-d H:i:s')) return $until;
        return '';
    }

    public static function ruyiLeftText($pid)
    {
        $until = self::ruyiUntil($pid);
        if ($until === '') return '';
        $sec = strtotime($until) - time();
        if ($sec < 0) $sec = 0;
        $d = (int)floor($sec / 86400);
        $h = (int)floor(($sec % 86400) / 3600);
        $m = (int)floor(($sec % 3600) / 60);
        if ($d > 0) return $d . '天' . $h . '小时（至' . $until . '）';
        if ($h > 0) return $h . '小时' . $m . '分钟（至' . $until . '）';
        return $m . '分钟（至' . $until . '）';
    }

    public static function grantRuyi($pid, $days)
    {
        $days = (int)$days;
        if ($days < 1) $days = 28;
        $until = PlayerDb::get($pid, 'ruyi_until', '');
        $base = ($until !== '' && $until > date('Y-m-d H:i:s')) ? strtotime($until) : time();
        PlayerDb::set($pid, 'ruyi_until', date('Y-m-d H:i:s', $base + $days * 86400));
        return true;
    }

    public static function expMul($pid)
    {
        $mul = 1;
        if (self::hasRuyi($pid)) $mul = 4;
        $bless = PlayerDb::get($pid, 'dtfd_bless_until', '');
        if ($bless !== '' && $bless > date('Y-m-d H:i:s')) $mul = $mul * 2;
        $vipb = PlayerDb::get($pid, 'ruyi_vip_bless_until', '');
        if (self::hasRuyi($pid) && $vipb !== '' && $vipb > date('Y-m-d H:i:s')) $mul = $mul * 2;
        return $mul < 1 ? 1 : $mul;
    }

    public static function extraBagWeight($pid)
    {
        return self::hasRuyi($pid) ? 10000 : 0;
    }

    public static function playerName($pid)
    {
        $ini = new iniFile('ache/' . (int)$pid . '/zt.ini');
        $n = $ini->getItem('玩家信息', '玩家名字');
        return $n !== null && $n !== '' ? $n : '少侠';
    }
}
