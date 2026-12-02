<?php
require_once __DIR__ . '/wan.php';

/**
 * 混元灵符：使用后获得祝福，1 小时内战斗时每次出招回复 50 点内力。
 * 可叠加时长；批量使用按数量累加小时。
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/CurrencyDb.php';
require_once __DIR__ . '/PlayerDb.php';

class HunyuanBless
{
    const ITEM_ID = 10878;          // 混元灵符（无括号，书店/师门出售）
    const ITEM_ID_BOUND = 11336;    // 【混元灵符】，同样启用效果
    const SECONDS = 3600;
    const MP_PER_CAST = 50;
    const SILVER_COST = '100000';   // 师门兑换：10 万两 / 个
    const PRESTIGE_COST = 10000;    // 师门声望 / 个
    const SHOP_PRICE = 100000;      // 孔方兄银两售价（不扣声望）
    const BONUS_KEY = 'hunyuan_expire';
    const MAX_QTY = 99999;

    /** @var array 本请求已触发过回蓝的玩家 */
    private static $castDone = array();

    /**
     * 可兑换混元灵符的师门书符 NPC：legacy_id => array(swid, 门派声望名)
     * 含旧编号，避免旧地图点到时漏入口。
     */
    public static function shops()
    {
        return array(
            30229 => array(3, '龙宫声望'),
            174   => array(3, '龙宫声望'),
            30257 => array(4, '方寸山声望'),
            206   => array(4, '方寸山声望'),
            30186 => array(2, '将军府声望'),
            122   => array(2, '将军府声望'),
        );
    }

    public static function shopOf($legacy)
    {
        $all = self::shops();
        $legacy = (int)$legacy;
        return isset($all[$legacy]) ? $all[$legacy] : null;
    }

    public static function expire($pid)
    {
        return (int)ItemDb::bonusValue((int)$pid, self::BONUS_KEY);
    }

    public static function remainingSeconds($pid)
    {
        $left = self::expire($pid) - time();
        return $left > 0 ? $left : 0;
    }

    public static function remainingMinutes($pid)
    {
        $sec = self::remainingSeconds($pid);
        if ($sec <= 0) return 0;
        $m = (int)ceil($sec / 60);
        return $m < 1 ? 1 : $m;
    }

    /** 使用 n 张，从当前剩余（或现在）起叠加 n 小时。成功返回剩余分钟。 */
    public static function apply($pid, $n)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if ($pid <= 0 || $n <= 0) return 0;
        $now = time();
        $cur = self::expire($pid);
        $base = ($cur > $now) ? $cur : $now;
        $exp = $base + self::SECONDS * $n;
        $db = ItemDb::conn();
        $key = self::BONUS_KEY;
        $st = $db->prepare('INSERT INTO player_stat_bonus (player_id,attr_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)');
        if (!$st) return 0;
        $st->bind_param('isi', $pid, $key, $exp);
        $ok = $st->execute();
        $st->close();
        if (!$ok) return 0;
        $left = $exp - $now;
        $m = (int)ceil($left / 60);
        return $m < 1 ? 1 : $m;
    }

    public static function useMessage($minutes, $n)
    {
        $n = (int)$n;
        $prefix = ($n > 1) ? ('使用了混元灵符x' . $n . '，') : '使用了混元灵符，';
        return $prefix . '获得祝福：战斗时每次出招回复' . self::MP_PER_CAST . '点内力，混元灵符祝福还剩余' . (int)$minutes . '分钟';
    }

    /**
     * 出招时回复内力。不改动调用方正在使用的 $iniFile。
     * 同一请求同一玩家只触发一次。
     */
    public static function onCast($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return 0;
        if (!empty(self::$castDone[$pid])) return 0;
        if (self::remainingSeconds($pid) <= 0) return 0;
        self::$castDone[$pid] = true;

        $saved = isset($GLOBALS['iniFile']) ? $GLOBALS['iniFile'] : null;
        $add = self::MP_PER_CAST;
        $newMp = 0;
        try {
            $wjid = $pid;
            $ztFile = 'ache/' . $pid . '/zt.ini';
            $zttFile = 'ache/' . $pid . '/ztt.ini';
            if (!class_exists('iniFile', false)) {
                $p = hxxy_wan() . '/fqxy/class/iniclass.php';
                if (is_file($p)) require_once $p;
            }
            if (!class_exists('iniFile', false)) {
                if ($saved !== null) $GLOBALS['iniFile'] = $saved;
                return 0;
            }
            // 让 zt_ini 走标准加载（含 DbIniStore）
            $ztIni = hxxy_wan() . '/fqxy/ini/zt_ini.php';
            if (is_file($ztIni)) {
                include $ztIni;
                $ini = isset($GLOBALS['iniFile']) ? $GLOBALS['iniFile'] : null;
            } else {
                $ini = new iniFile($ztFile);
            }
            if (!$ini) {
                if ($saved !== null) $GLOBALS['iniFile'] = $saved;
                return 0;
            }
            $cur = (int)$ini->getItem('玩家信息', '蓝');
            $max = $cur + $add;
            $ztt = null;
            $zttIni = hxxy_wan() . '/fqxy/ini/ztt_ini.php';
            if (is_file($zttIni)) {
                include $zttIni;
                $ztt = isset($GLOBALS['iniFile']) ? $GLOBALS['iniFile'] : null;
            }
            if ($ztt) {
                $cap = (int)$ztt->getItem('玩家信息', '蓝');
                if ($cap > 0 && $max > $cap) $max = $cap;
            }
            // 重新写回 zt（ztt_ini 可能覆盖了 $iniFile）
            $ini = new iniFile($ztFile);
            $ini->updItem('玩家信息', array('蓝' => $max));
            $newMp = $max;
            if (isset($GLOBALS['wjxx']) && is_array($GLOBALS['wjxx'])) {
                $GLOBALS['wjxx']['蓝'] = $max;
            }
        } catch (Exception $e) {
            $newMp = 0;
        }
        if ($saved !== null) $GLOBALS['iniFile'] = $saved;
        return $add;
    }

    public static function prestigeGet($pid, $swid)
    {
        $db = ItemDb::conn();
        $pid = (int)$pid;
        $swid = (int)$swid;
        $st = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?');
        if (!$st) return 0;
        $st->bind_param('ii', $swid, $pid);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        return $r ? (int)$r['swzz'] : 0;
    }

    public static function prestigeAdd($pid, $swid, $delta, $name)
    {
        $pid = (int)$pid;
        $swid = (int)$swid;
        $delta = (int)$delta;
        if ($delta === 0) return true;
        $db = ItemDb::conn();
        $st = $db->prepare('SELECT swzz FROM xy_player_sw WHERE swid=? AND wjid=?');
        if (!$st) return false;
        $st->bind_param('ii', $swid, $pid);
        $st->execute();
        $r = $st->get_result()->fetch_assoc();
        $st->close();
        if (!$r) {
            $st = $db->prepare('INSERT INTO xy_player_sw (swid,swzz,wjid) VALUES (?,?,?)');
            if (!$st) return false;
            $zero = 0;
            $st->bind_param('iii', $swid, $zero, $pid);
            $ok = $st->execute();
            $st->close();
            if (!$ok) return false;
        }
        if ($delta < 0) {
            $need = -$delta;
            $st = $db->prepare('UPDATE xy_player_sw SET swzz=swzz-? WHERE swid=? AND wjid=? AND swzz>=?');
            if (!$st) return false;
            $st->bind_param('iiii', $need, $swid, $pid, $need);
            $ok = $st->execute();
            $aff = $st->affected_rows;
            $st->close();
            if (!$ok || $aff !== 1) return false;
        } else {
            $st = $db->prepare('UPDATE xy_player_sw SET swzz=swzz+? WHERE swid=? AND wjid=?');
            if (!$st) return false;
            $st->bind_param('iii', $delta, $swid, $pid);
            $ok = $st->execute();
            $st->close();
            if (!$ok) return false;
        }
        self::syncPrestigeIni($pid, $name);
        return true;
    }

    private static function syncPrestigeIni($pid, $name)
    {
        if (!class_exists('DbIniStore', false)) {
            $root = dirname(__DIR__);
            if (is_file($root . '/lib/DbIniStore.php')) require_once $root . '/lib/DbIniStore.php';
        }
        $file = 'ache/' . (int)$pid . '/sw.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::isFile($file)) return;
        if (!class_exists('iniFile', false)) {
            $p = hxxy_wan() . '/fqxy/class/iniclass.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('iniFile', false)) return;
        $shop = null;
        // 用当前值回写对应声望名
        $f = new iniFile($file);
        // 不知道 swid 时按传入的名字写
        // 调用方会再给当前值
    }

    private static function writePrestigeIni($pid, $name, $value)
    {
        if (!class_exists('DbIniStore', false)) {
            $root = dirname(__DIR__);
            if (is_file($root . '/lib/DbIniStore.php')) require_once $root . '/lib/DbIniStore.php';
        }
        $file = 'ache/' . (int)$pid . '/sw.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::isFile($file)) return;
        if (!class_exists('iniFile', false)) {
            $p = hxxy_wan() . '/fqxy/class/iniclass.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('iniFile', false)) return;
        $f = new iniFile($file);
        $f->updItem('声望值', array($name => (int)$value));
    }

    /** NPC 页追加「购买混元灵符」 */
    public static function renderNpcMenu($legacy)
    {
        if (!self::shopOf($legacy)) return;
        if (!function_exists('iv_link')) {
            $p = hxxy_wan() . '/fqxy/wp/item_view.php';
            if (is_file($p)) include_once $p;
        }
        if (!function_exists('iv_link')) return;
        echo iv_link('购买混元灵符', 803, (int)$legacy) . '<br/>';
    }

    /**
     * 师门兑换页：展示余额、批量输入、扣银两+师门声望并发货。
     * $npcc 为师门书符 NPC 的 legacy_id。
     */
    public static function renderExchange($pid, $legacy)
    {
        $shop = self::shopOf($legacy);
        if (!$shop) {
            echo '这里不能兑换混元灵符。<br/>';
            return;
        }
        $swid = $shop[0];
        $swName = $shop[1];
        $silver = \Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag');
        $sw = self::prestigeGet($pid, $swid);
        $done = false;

        if (isset($_POST['n'])) {
            $n = (int)$_POST['n'];
            if ($n < 1 || $n > self::MAX_QTY) {
                echo '请输入正确的数量（1-' . self::MAX_QTY . '）！<br/>';
            } else {
                $silverNeed = function_exists('bcmul') ? bcmul(self::SILVER_COST, (string)$n, 0) : sprintf('%.0f', (float)self::SILVER_COST * $n);
                $swNeed = self::PRESTIGE_COST * $n;
                if ($swNeed < 0 || $swNeed / self::PRESTIGE_COST !== $n) {
                    echo '数量过大，请减少后重试！<br/>';
                } elseif (self::cmpDigits($silver, $silverNeed) < 0) {
                    echo '你的银两不足！<br/>';
                } elseif ($sw < $swNeed) {
                    echo '你的师门声望不足！<br/>';
                } elseif (!\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $silverNeed, 'bag')) {
                    echo '扣除银两失败，请稍后再试！<br/>';
                } elseif (!self::prestigeAdd($pid, $swid, -$swNeed, $swName)) {
                    \Hxxy\Player\BagService::kai()->legacyAdjust($pid, $silverNeed, 'bag');
                    echo '扣除师门声望失败，请稍后再试！<br/>';
                } elseif (\Hxxy\Player\BagService::kai()->legacyGive($pid, self::ITEM_ID, $n, 'shimen_hunyuan') === false) {
                    \Hxxy\Player\BagService::kai()->legacyAdjust($pid, $silverNeed, 'bag');
                    self::prestigeAdd($pid, $swid, $swNeed, $swName);
                    echo '兑换失败，请稍后再试！<br/>';
                } else {
                    self::writePrestigeIni($pid, $swName, self::prestigeGet($pid, $swid));
                    echo '师门声望-' . $swNeed . '<br/>';
                    echo '银两-' . $silverNeed . '<br/>';
                    echo $swName . '-' . $swNeed . '<br/>';
                    echo '得到混元灵符x' . $n . '<br/>';
                    $done = true;
                }
            }
        }

        if (!$done) {
            $silver = \Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag');
            $sw = self::prestigeGet($pid, $swid);
            echo '你目前有' . $silver . '银两，' . $sw . '师门声望<br/>';
            echo '兑换一个需要10万两银两，10000师门声望！<br/>';
            echo '输入数量可以批量兑换<br/>';
            echo '<br/>';
            echo '请输入使用的数量:';
            if (function_exists('cmd_link')) {
                $fid = cmd_link(803, (int)$legacy);
                $sid = isset($GLOBALS['a1']) ? $GLOBALS['a1'] : '';
                $wjid = (int)$pid;
                echo "<form action='xy.php?uid={$wjid}&&cmd={$fid}&&sid={$sid}' method='post'>";
                echo '<input name="n" type="text" format="*N" style="-wap-input-format:*N" maxlength="5" value="1"/>';
                echo '<br/><input name="submit" type="submit" title="提交" value="提交"/></form>';
            }
        }
    }

    private static function cmpDigits($a, $b)
    {
        $a = ltrim(preg_replace('/\D/', '', (string)$a), '0');
        $b = ltrim(preg_replace('/\D/', '', (string)$b), '0');
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        if (strlen($a) < strlen($b)) return -1;
        if (strlen($a) > strlen($b)) return 1;
        return strcmp($a, $b);
    }
}
