<?php
/**
 * 官方通天塔（2026-11-24 实测）：开封广场上一步外口 70,1，
 * 点「进入通天塔」落到洞穴深处(危) 起至葫芦洞。PHP 5.6
 *
 * 不是旧版 dtx=78「通天塔（一层）」烈焰土熊玩法。
 */
require_once __DIR__ . '/TttOfficialData.php';
require_once __DIR__ . '/PlayerDb.php';

class TttOfficial
{
    const DTX = 143;
    const OUTER_DTX = 70;
    const OUTER_DTY = 1;
    const SHIZI_DTX = 1;
    const SHIZI_DTY = 0;
    const ENTER_LABEL = '进入通天塔';
    const MID_MIN = 93001;
    const MID_MAX = 93105;

    /** 自然日（Asia/Shanghai 0 点切换），与用户时区一致。 */
    public static function today()
    {
        $tz = function_exists('date_default_timezone_get') ? @date_default_timezone_get() : '';
        if ($tz !== 'Asia/Shanghai' && class_exists('DateTimeZone')) {
            $dt = new DateTime('now', new DateTimeZone('Asia/Shanghai'));
            return $dt->format('Y-m-d');
        }
        return date('Y-m-d');
    }

    /**
     * 跨日懒重置：清空当日击杀进度，必须从第一层打起。
     * 若角色还停在塔内二层及以上，送回第一层。不改怪物数值表。
     * 返回是否刚执行了跨日重置。
     */
    public static function sync($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        if (!class_exists('PlayerDb', false)) return false;
        $today = self::today();
        $d = (string)PlayerDb::get($pid, 'fb_ttt_day', '');
        if ($d === $today) return false;
        PlayerDb::set($pid, 'fb_ttt_day', $today);
        if (method_exists('PlayerDb', 'deleteLike')) {
            PlayerDb::deleteLike($pid, 'fb_ttt_k_');
        } else {
            $i = self::MID_MIN;
            while ($i <= self::MID_MAX) {
                PlayerDb::set($pid, self::killKey($i), '0');
                $i = $i + 1;
            }
        }
        self::sendToFloor1($pid);
        return true;
    }

    /** 若人还在通天塔且不是第一层，写回第一层坐标。 */
    public static function sendToFloor1($pid)
    {
        $pid = (int)$pid;
        $xy = self::readMapXY($pid);
        if ($xy === null) return;
        if ((int)$xy[0] !== self::DTX) return;
        $fl = self::floorOf($xy[1]);
        if ($fl <= 1) return;
        $dty = self::dtyOfFloor(1);
        self::writeMapXY($pid, self::DTX, $dty);
    }

    private static function readMapXY($pid)
    {
        $x = null;
        $y = 0;
        global $iniFile;
        if (isset($iniFile) && is_object($iniFile) && method_exists($iniFile, 'getItem')) {
            $ix = $iniFile->getItem('地图坐标', 'x');
            $iy = $iniFile->getItem('地图坐标', 'y');
            if ($ix !== '' && $ix !== null) {
                return array((int)$ix, (int)$iy);
            }
        }
        if (isset($GLOBALS['dtx']) && $GLOBALS['dtx'] !== '' && $GLOBALS['dtx'] !== null) {
            return array((int)$GLOBALS['dtx'], isset($GLOBALS['dty']) ? (int)$GLOBALS['dty'] : 0);
        }
        if (class_exists('iniFile')) {
            $path = 'ache/' . (int)$pid . '/user.ini';
            if (class_exists('DbIniStore', false) || is_file($path)) {
                $ini = new iniFile($path);
                $ix = $ini->getItem('地图坐标', 'x');
                $iy = $ini->getItem('地图坐标', 'y');
                if ($ix !== '' && $ix !== null) {
                    return array((int)$ix, (int)$iy);
                }
            }
        }
        return null;
    }

    private static function writeMapXY($pid, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (function_exists('fb_warp')) {
            fb_warp($pid, $dtx, $dty);
        }
        global $iniFile;
        if (isset($iniFile) && is_object($iniFile) && method_exists($iniFile, 'updItem')) {
            $iniFile->updItem('地图坐标', array('x' => $dtx, 'y' => $dty));
        } elseif (class_exists('iniFile')) {
            $path = 'ache/' . (int)$pid . '/user.ini';
            $ini = new iniFile($path);
            $ini->updItem('地图坐标', array('x' => $dtx, 'y' => $dty));
        }
        $GLOBALS['dtx'] = $dtx;
        $GLOBALS['dty'] = $dty;
    }

    public static function isZone($dtx)
    {
        return (int)$dtx === self::DTX;
    }

    public static function handles($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === self::OUTER_DTX && $dty === self::OUTER_DTY) return true;
        return self::isZone($dtx);
    }

    public static function isMid($mid)
    {
        $mid = (int)$mid;
        return $mid >= self::MID_MIN && $mid <= self::MID_MAX;
    }

    public static function floorOf($dty)
    {
        $n = (int)$dty + 1;
        if ($n < 1 || $n > 30) return 0;
        return $n;
    }

    public static function dtyOfFloor($n)
    {
        return (int)$n - 1;
    }

    public static function row($n)
    {
        $all = TttOfficialData::floors();
        $n = (int)$n;
        return isset($all[$n]) ? $all[$n] : null;
    }

    public static function midInfo($mid)
    {
        $mid = (int)$mid;
        foreach (TttOfficialData::floors() as $n => $row) {
            if (empty($row['mobs']) || !is_array($row['mobs'])) continue;
            foreach ($row['mobs'] as $m) {
                if ((int)$m['mid'] === $mid) {
                    $m['floor'] = (int)$n;
                    return $m;
                }
            }
        }
        return null;
    }

    public static function fixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if ($pid > 0) {
            $didReset = self::sync($pid);
            if ($didReset && self::isZone($dtx) && self::floorOf($dty) > 1) {
                $dty = self::dtyOfFloor(1);
            }
        }
        if ($dtx === self::OUTER_DTX && $dty === self::OUTER_DTY) {
            if (!is_array($loc)) $loc = array();
            if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();
            // 官方外口：发现新区域 + 进入通天塔，落到洞穴深处(危)。同一天内再进仍先落到第一层，当日已清进度保留；跨自然日（0 点）进度清空，必须从第一层打起。
            $loc['exits']['in'] = array(
                'name' => self::ENTER_LABEL,
                'label' => self::ENTER_LABEL,
                'dtx' => self::DTX,
                'dty' => self::dtyOfFloor(1),
            );
            return;
        }
        if (!self::isZone($dtx)) return;
        $n = self::floorOf($dty);
        $row = $n ? self::row($n) : null;
        if (!$row) return;
        if (!is_array($loc)) $loc = array();
        $loc['name'] = $row['scene'];
        $loc['desc'] = $row['desc'];
        $loc['descr'] = $row['desc'];
        $exits = array();
        if (!empty($row['exits_seen']) && is_array($row['exits_seen'])) {
            foreach ($row['exits_seen'] as $ex) {
                $ex = (string)$ex;
                if ($ex === '下:十字街头') {
                    $exits['down'] = array(
                        'name' => '十字街头',
                        'label' => '下:十字街头',
                        'dtx' => self::SHIZI_DTX,
                        'dty' => self::SHIZI_DTY,
                    );
                }
                // 没见到的方向不编
            }
        }
        $loc['exits'] = $exits;
        $loc['npcs'] = self::floorNpcs($pid, $n, $row);
        $loc['gw'] = '';
        $loc['include_before'] = '';
        $loc['body'] = array();
    }

    public static function floorNpcs($pid, $n, $row = null)
    {
        if ($row === null) $row = self::row($n);
        if (!$row) return array();
        $npcs = array();
        $bossDead = self::bossDead($pid, $n, $row);
        if ($bossDead) {
            $text = '';
            if (!empty($row['deaths'][0])) $text = $row['deaths'][0];
            if ($text !== '') {
                $npcs[] = array(
                    'id' => 'ttt_death:' . (int)$n,
                    'name' => $text,
                    'cmd' => 774,
                    'color' => 'black',
                    'pos' => 'below_img',
                );
            }
            return $npcs;
        }
        if (empty($row['mobs']) || !is_array($row['mobs'])) return $npcs;
        // 官方 2026-11-24：一层只出当前波次的一只怪。先出第一种小怪，
        // 该种打完再出下一种；全部小怪打完后才出【】黑框精英/Boss。
        // 洞穴深处只有【龟二蛋】、无其他小怪，进门即显示。葫芦洞无怪。
        foreach ($row['mobs'] as $m) {
            $need = isset($m['count']) ? (int)$m['count'] : 1;
            if ($need < 1) $need = 1;
            $have = self::killCount($pid, (int)$m['mid']);
            $left = $need - $have;
            if ($left < 1) continue;
            $name = $m['view_name'] !== '' ? $m['view_name'] : $m['open_name'];
            $npcs[] = array(
                'id' => 'ttt_mob:' . (int)$m['mid'],
                'name' => $name,
                'cmd' => 774,
                'color' => 'blue',
                'pos' => 'below_img',
            );
            return $npcs;
        }
        return $npcs;
    }

    public static function killKey($mid)
    {
        return 'fb_ttt_k_' . (int)$mid;
    }

    public static function killCount($pid, $mid)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !class_exists('PlayerDb', false)) return 0;
        self::sync($pid);
        return (int)PlayerDb::get($pid, self::killKey($mid), '0');
    }

    public static function markKill($pid, $mid)
    {
        $pid = (int)$pid;
        $info = self::midInfo($mid);
        if (!$info || $pid <= 0) return;
        self::sync($pid);
        $need = isset($info['count']) ? (int)$info['count'] : 1;
        \Hxxy\Module\Dungeon\EdgePay::kai()->zhiXing($pid, function ($p) use ($pid, $mid, $need) {
            $cur = (int)$p->zhi($pid, self::killKey($mid));
            if ($cur >= $need) return $p->cheng('already', array());
            $p->xie($pid, self::killKey($mid), (string)($cur + 1));
            return $p->cheng('ok', array());
        });
    }

    public static function bossDead($pid, $n, $row = null)
    {
        if ($row === null) $row = self::row($n);
        if (!$row || empty($row['mobs'])) return false;
        $boss = null;
        foreach ($row['mobs'] as $m) {
            if (!empty($m['is_boss'])) $boss = $m;
        }
        if ($boss === null) $boss = $row['mobs'][count($row['mobs']) - 1];
        $need = isset($boss['count']) ? (int)$boss['count'] : 1;
        return self::killCount($pid, (int)$boss['mid']) >= $need;
    }

    public static function onKill($pid, $monsterId, $dtx, $dty)
    {
        $out = array('task' => array(), 'drops' => array());
        if (!self::isMid($monsterId) && !self::isZone($dtx)) return $out;
        $info = self::midInfo($monsterId);
        if (!$info) return $out;
        self::markKill($pid, $monsterId);
        return $out;
    }

    public static function inspectHtml($mid)
    {
        $info = self::midInfo($mid);
        if (!$info || empty($info['inspect'])) return '';
        $i = $info['inspect'];
        $name = $info['view_name'] !== '' ? $info['view_name'] : $info['open_name'];
        $h = '';
        $h .= $name . "<br/>";
        $h .= '等级:' . $i['level'] . "级<br/>";
        $h .= '体力:' . $i['hp'][0] . '/' . $i['hp'][1] . "<br/>";
        $h .= '攻击:' . $i['atk'][0] . '-' . $i['atk'][1] . "<br/>";
        $h .= '防御:' . $i['def'][0] . '-' . $i['def'][1] . "<br/>";
        $h .= '魔攻:' . $i['matk'][0] . '-' . $i['matk'][1] . "<br/>";
        $h .= '独立攻击:' . $i['iatk'] . "<br/>";
        $h .= '独立防御:' . $i['idef'] . "<br/>";
        $h .= '自愈量：' . $i['regen'] . "<br/>";
        $h .= '攻击元素:' . $i['atk_elem'] . "<br/>";
        $h .= '防御元素:' . $i['def_elem'] . "<br/>";
        return $h;
    }

    public static function handle774($id, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $id = (string)$id;
        $pid = (int)$pid;
        $wjid = (int)$wjid;
        $didReset = ($pid > 0) ? self::sync($pid) : false;
        if ($didReset && (strpos($id, 'ttt_mob:') === 0 || strpos($id, 'ttt_next:') === 0 || strpos($id, 'ttt_death:') === 0)) {
            echo "新的一天，通天塔已从第一层重新开始。<br/>";
            if (function_exists('fb_go_scene')) {
                fb_go_scene($wjid, self::DTX, self::dtyOfFloor(1));
                return true;
            }
            if (class_exists('FubenAlign', false)) {
                echo FubenAlign::plainLink('继续', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            }
            return true;
        }
        if (strpos($id, 'ttt_death:') === 0) {
            $n = (int)substr($id, 10);
            $row = self::row($n);
            $text = ($row && !empty($row['deaths'][0])) ? $row['deaths'][0] : '';
            if ($text !== '') {
                echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . "<br/>";
            }
            if ($row && empty($row['is_last']) && $n < 30) {
                $next = $n + 1;
                if ($next < 1) $next = 1;
                if ($next > 30) $next = 30;
                if (function_exists('fb_go_scene')) {
                    // 击败本层后直接落入下一层场景，不再经过只有「继续」的空白中间页。
                    fb_go_scene($wjid, self::DTX, self::dtyOfFloor($next));
                    return true;
                }
                echo FubenAlign::plainLink('继续', 774, 'ttt_next:' . $n, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            }
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return true;
        }
        if (strpos($id, 'ttt_next:') === 0) {
            $n = (int)substr($id, 9);
            $next = $n + 1;
            if ($next < 1) $next = 1;
            if ($next > 30) $next = 30;
            $dtx = self::DTX;
            $dty = self::dtyOfFloor($next);
            if (function_exists('fb_go_scene')) {
                fb_go_scene($wjid, $dtx, $dty);
                return true;
            }
            if (isset($GLOBALS['iniFile']) && is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile']->updItem('地图坐标', array('x' => $dtx, 'y' => $dty));
            }
            $GLOBALS['dtx'] = $dtx;
            $GLOBALS['dty'] = $dty;
            echo FubenAlign::plainLink('继续', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            return true;
        }
        if (strpos($id, 'ttt_mob:') === 0) {
            $mid = (int)substr($id, 8);
            $info = self::midInfo($mid);
            if (!$info) {
                echo "找不到这只怪物！<br/>";
                FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
                return true;
            }
            $aa = dirname(__FILE__) . '/FubenAutoAtk.php';
            if (is_file($aa)) require_once $aa;
            if (class_exists('FubenAutoAtk', false) && method_exists('FubenAutoAtk', 'startFight')) {
                FubenAutoAtk::startFight($mid, $wjid);
                if (method_exists('FubenAutoAtk', 'fightStarted') && FubenAutoAtk::fightStarted()) {
                    $h = method_exists('FubenAutoAtk', 'fightHtml') ? (string)FubenAutoAtk::fightHtml() : '';
                    if ($h !== '') {
                        echo $h;
                        return true;
                    }
                }
            }
            // 开战未接上时，至少给出官方查看页，避免空白；带挑战/返回，不走残页。
            echo self::inspectHtml($mid);
            echo FubenAlign::plainLink('挑战', 774, 'ttt_mob:' . $mid, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return true;
        }
        return false;
    }
}
