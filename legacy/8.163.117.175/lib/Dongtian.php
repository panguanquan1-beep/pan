<?php
/**
 * 洞天福地：祝福、小兽爪购买/升级、1-6 层地图与每日任务辅助。
 * PHP 5.6。第六层祝福链接原文为「领取通天福地第六层祝福」。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/FuliActive.php';

class Dongtian
{
    const DTX = 93;

    public static function floorNames()
    {
        return array(
            1 => '洞天福地第一层',
            2 => '洞天福地第二层',
            3 => '洞天福地第三层',
            4 => '洞天福地第四层',
            5 => '洞天福地第五层',
            6 => '洞天福地第六层',
        );
    }

    /** 参考号传送链接原文：【洞天福地】第N层（…万两） */
    public static function floorLinkText($floor)
    {
        $floor = (int)$floor;
        $labels = array(
            1 => '【洞天福地】第一层（1万两）',
            2 => '【洞天福地】第二层（2万两）',
            3 => '【洞天福地】第三层（3万两）',
            4 => '【洞天福地】第四层（4万两）',
            5 => '【洞天福地】第五层（10万两）',
            6 => '【洞天福地】第六层（100万两）',
        );
        return isset($labels[$floor]) ? $labels[$floor] : '';
    }

    /** 传送费用（两），与链接文案一致。 */
    public static function floorCost($floor)
    {
        $cost = array(
            1 => '10000',
            2 => '20000',
            3 => '30000',
            4 => '40000',
            5 => '100000',
            6 => '1000000',
        );
        $floor = (int)$floor;
        return isset($cost[$floor]) ? $cost[$floor] : '0';
    }


    public static function blessLinkText($floor)
    {
        $floor = (int)$floor;
        if ($floor === 6) return '领取通天福地第六层祝福';
        return '领取洞天福地第' . self::cnNum($floor) . '层祝福';
    }

    public static function cnNum($n)
    {
        $map = array(1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五', 6 => '六');
        return isset($map[$n]) ? $map[$n] : (string)$n;
    }

    public static function bless($pid, $floor)
    {
        $pid = (int)$pid;
        $floor = (int)$floor;
        if ($floor < 1 || $floor > 6) return '没有这一层！';
        PlayerDb::set($pid, 'dtfd_bless_floor', (string)$floor);
        PlayerDb::set($pid, 'dtfd_bless_until', date('Y-m-d H:i:s', time() + 20 * 60));
        return 'ok';
    }

    public static function canEnter($pid, $floor)
    {
        $until = PlayerDb::get($pid, 'dtfd_bless_until', '');
        $got = (int)PlayerDb::get($pid, 'dtfd_bless_floor', '0');
        if ($until === '' || $until < date('Y-m-d H:i:s')) return false;
        return $got === (int)$floor || $got >= (int)$floor;
    }

    public static function enter($pid, $floor)
    {
        $floor = (int)$floor;
        if ($floor < 1 || $floor > 6) return 'no_floor';
        if (!self::canEnter($pid, $floor)) return 'need_bless';
        $need = self::floorCost($floor);
        require_once __DIR__ . '/CurrencyDb.php';
        $have = CurrencyDb::balance($pid, 'bag');
        if (strlen($have) < strlen($need) || (strlen($have) === strlen($need) && $have < $need)) return 'need_silver';
        if ($need !== '0' && CurrencyDb::adjust($pid, '-'.$need, 'bag') === false) return 'need_silver';
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => self::DTX, 'y' => $floor - 1));
        return 'ok';
    }

    public static function fragId()
    {
        return FuliActive::itemIdByName('【宝物碎片】');
    }

    public static function clawId()
    {
        return FuliActive::itemIdByName('【小兽爪】');
    }

    public static function buyClaw($pid)
    {
        $pid = (int)$pid;
        $needSilver = '100000000';
        $needFrag = 100;
        $fid = self::fragId();
        $cid = self::clawId();
        require_once __DIR__ . '/CurrencyDb.php';
        if ($fid <= 0 || $cid <= 0 || ItemDb::qty($pid, $fid) < $needFrag) return 'need';
        $have = CurrencyDb::balance($pid, 'bag');
        if (strlen($have) < strlen($needSilver) || (strlen($have) === strlen($needSilver) && $have < $needSilver)) return 'need';
        if (CurrencyDb::adjust($pid, '-'.$needSilver, 'bag') === false) return 'need';
        if (!ItemDb::consume($pid, $fid, $needFrag, 'dongtian', 'buy_claw')) {
            CurrencyDb::adjust($pid, $needSilver, 'bag');
            return 'need';
        }
        ItemDb::give($pid, $cid, 1, 'dongtian', 'buy_claw');
        return 'ok';
    }

    public static function upClaw($pid)
    {
        $pid = (int)$pid;
        $needSilver = '3000000000';
        $needFrag = 500;
        $fid = self::fragId();
        $cid = self::clawId();
        require_once __DIR__ . '/CurrencyDb.php';
        if ($fid <= 0 || $cid <= 0 || ItemDb::qty($pid, $fid) < $needFrag || ItemDb::qty($pid, $cid) < 1) return 'need';
        $have = CurrencyDb::balance($pid, 'bag');
        if (strlen($have) < strlen($needSilver) || (strlen($have) === strlen($needSilver) && $have < $needSilver)) return 'need';
        if (CurrencyDb::adjust($pid, '-'.$needSilver, 'bag') === false) return 'need';
        if (!ItemDb::consume($pid, $fid, $needFrag, 'dongtian', 'up_claw')) {
            CurrencyDb::adjust($pid, $needSilver, 'bag');
            return 'need';
        }
        $up = FuliActive::itemIdByName('【小兽爪（升级）】');
        if ($up > 0) {
            ItemDb::consume($pid, $cid, 1, 'dongtian', 'up_claw');
            ItemDb::give($pid, $up, 1, 'dongtian', 'up_claw');
        }
        return 'ok';
    }
}
