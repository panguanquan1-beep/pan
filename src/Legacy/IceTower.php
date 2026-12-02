<?php
require_once __DIR__ . '/wan.php';

/**
 * 【冰晶塔】副本（dtx=49），按 2026-11-18 官方跑图对齐。
 *
 * 2026-11-23 用参考号逐房逐出口实测重做（hxxy-fuben-bjt-route）：
 *  活站 map_loc 为 15 格，同名房间各自单独一格：
 *   0 塔阶  1 塔门  2 塔沿(西1) 3 黑暗角落(西1) 4 西阁  5 塔沿(东1) 6 黑暗角落(东1)
 *   7 东阁  8 轮回阁 9 内塔门 10 黑暗角落(西2) 11 黑暗角落(东2) 12 舍利殿
 *   13 塔沿(西2) 14 塔沿(东2)
 *  BOSS：西阁 4、东阁 7、轮回阁 8、舍利殿 12。塔阶枢纽 dty=0。
 *
 * 每日在塔阶点「激活【冰晶塔】副本（每日）」；
 * 击杀四大 BOSS 后回到塔阶再点同一链接结算。
 * 不自动在走进塔阶时发奖。
 *
 * PHP 5.6
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';

class IceTower
{
    const DTX = 49;
    const HUB_DTY = 0;
    const CD_SEC = 180;

    /** BOSS：monster_def.id => array(房间dty, 名称, 房间名) */
    public static $BOSSES = array(
        90043 => array(4,  '【宝帐怙主】', '西阁'),
        90044 => array(7,  '【措达怙主】', '东阁'),
        90045 => array(8,  '【轮回使者】', '轮回阁'),
        90046 => array(12, '【堕落神将】', '舍利殿'),
    );

    /**
     * 普通怪：dty => array(怪物id, 数量)
     * 只按官方记录过的房间配置；未逐间点名的塔沿默认 1 只石佛怪。
     */
    /**
     * 15 个房间都按官方页面上的「N秒后XXX将会发起战斗」登记小怪（raw/bjt，2026-11-23）。
     * 西阁光明守护者 x3 为进门实测；其余房间官方可见为该种怪，数量按 1。
     * 东阁倒计时是黑暗守护者（不是石佛怪）。BOSS 房间同样有小怪，BOSS 仍须手动点。
     */
    public static $ROOM_MOBS = array(
        0  => array(90047, 1), // 塔阶：石佛怪
        1  => array(90047, 1), // 塔门：石佛怪
        2  => array(90047, 1), // 塔沿(西1)：石佛怪
        3  => array(90042, 1), // 黑暗角落(西1)：黑暗守护者
        4  => array(90048, 3), // 西阁：光明守护者 x3（90041 是上古深渊【青龙】）
        5  => array(90047, 1), // 塔沿(东1)：石佛怪
        6  => array(90042, 1), // 黑暗角落(东1)：黑暗守护者
        7  => array(90042, 1), // 东阁：黑暗守护者（官方倒计时，不是石佛怪）
        8  => array(90047, 1), // 轮回阁：石佛怪（另有【轮回使者】手动）
        9  => array(90048, 1), // 内塔门：光明守护者
        10 => array(90042, 1), // 黑暗角落(西2)：黑暗守护者
        11 => array(90042, 1), // 黑暗角落(东2)：黑暗守护者
        12 => array(90048, 1), // 舍利殿：光明守护者（另有【堕落神将】手动）
        13 => array(90047, 1), // 塔沿(西2)：石佛怪
        14 => array(90047, 1), // 塔沿(东2)：石佛怪
    );

    public static $COUNTDOWN = array(
        0 => '石佛怪', 1 => '石佛怪', 2 => '石佛怪', 3 => '黑暗守护者',
        4 => '光明守护者', 5 => '石佛怪', 6 => '黑暗守护者', 7 => '黑暗守护者',
        8 => '石佛怪', 9 => '光明守护者', 10 => '黑暗守护者', 11 => '黑暗守护者',
        12 => '光明守护者', 13 => '石佛怪', 14 => '石佛怪',
    );

    public static $FLAVOR = array(
        0 => '塔阶是由冰所铺，走在上面寒气逼人～',
        1 => '这是储存历代高僧舍利的宝塔的塔门。',
        2 => '在这里可以看到塔下的秀丽的景色。',
        5 => '在这里可以看到塔下的秀丽的景色。',
        13 => '在这里可以看到塔下的秀丽的景色。',
        14 => '在这里可以看到塔下的秀丽的景色。',
        3 => '这里非常的黑暗，无法看清路上有什么。',
        6 => '这里非常的黑暗，无法看清路上有什么。',
        10 => '这里非常的黑暗，无法看清路上有什么。',
        11 => '这里非常的黑暗，无法看清路上有什么。',
        4 => '这里是塔内一座小小的阁楼。',
        7 => '这里是塔内一座小小的阁楼。',
        8 => '历代高僧在此看透生死，超越轮回。',
        9 => '一座通向内塔核心部分的大门，虚掩着。',
        12 => '一个巨大的神将站在殿中央。',
    );

    public static function today()
    {
        return date('Y-m-d');
    }

    public static function sync($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return;
        if (PlayerDb::get($pid, 'bjt_day', '') !== self::today()) {
            PlayerDb::set($pid, 'bjt_day', self::today());
            PlayerDb::set($pid, 'bjt_active', '0');
            PlayerDb::set($pid, 'bjt_killed', '');
            PlayerDb::set($pid, 'bjt_claimed', '');
            for ($i = 0; $i <= 14; $i++) {
                PlayerDb::set($pid, 'bjt_r' . $i, '0');
            }
            self::clearCd($pid);
        }
    }

    public static function roomNeed($dty)
    {
        $dty = (int)$dty;
        return isset(self::$ROOM_MOBS[$dty]) ? (int)self::$ROOM_MOBS[$dty][1] : 0;
    }

    public static function roomKillCount($pid, $dty)
    {
        self::sync($pid);
        return max(0, (int)PlayerDb::get($pid, 'bjt_r' . (int)$dty, '0'));
    }

    public static function roomRemain($pid, $dty)
    {
        $need = self::roomNeed($dty);
        if ($need <= 0) return 0;
        return max(0, $need - self::roomKillCount($pid, $dty));
    }

    public static function active($pid)
    {
        self::sync($pid);
        return (int)PlayerDb::get($pid, 'bjt_active', '0') === 1;
    }

    /**
     * 点「激活【冰晶塔】副本（每日）」：
     *  - ok：刚激活
     *  - already：今日已激活未领奖
     *  - claimed：本次点击完成结算（数组在 claimLines 里）
     *  - done：今日已领过
     */
    public static function activate($pid)
    {
        self::sync($pid);
        if (self::readyToClaim($pid)) {
            return 'claimed';
        }
        if (self::claimed($pid)) return 'done';
        if (self::active($pid)) return 'already';
        PlayerDb::set($pid, 'bjt_active', '1');
        return 'ok';
    }

    private static function killedRaw($pid)
    {
        self::sync($pid);
        $s = (string)PlayerDb::get($pid, 'bjt_killed', '');
        return $s === '' ? array() : explode('|', trim($s, '|'));
    }

    public static function hasKilled($pid, $key)
    {
        return in_array((string)$key, self::killedRaw($pid), true);
    }

    private static function markKilled($pid, $key)
    {
        if (self::hasKilled($pid, $key)) return;
        $s = (string)PlayerDb::get($pid, 'bjt_killed', '');
        PlayerDb::set($pid, 'bjt_killed', trim($s, '|') === '' ? $key . '|' : trim($s, '|') . '|' . $key . '|');
    }

    public static function roomClear($pid, $dty)
    {
        return self::hasKilled($pid, 'r' . (int)$dty);
    }

    public static function isBoss($monsterId)
    {
        return isset(self::$BOSSES[(int)$monsterId]);
    }

    public static function bossName($monsterId)
    {
        $id = (int)$monsterId;
        return isset(self::$BOSSES[$id]) ? self::$BOSSES[$id][1] : '';
    }

    public static function bossDone($pid, $monsterId)
    {
        return self::hasKilled($pid, 'b' . (int)$monsterId);
    }

    public static function bossVisible($pid, $legacyId)
    {
        return self::isBoss($legacyId) && self::active($pid) && !self::bossDone($pid, $legacyId);
    }

    public static function allBossDone($pid)
    {
        foreach (self::$BOSSES as $id => $def) {
            if (!self::bossDone($pid, $id)) return false;
        }
        return true;
    }

    public static function claimed($pid)
    {
        self::sync($pid);
        return PlayerDb::get($pid, 'bjt_claimed', '') === self::today();
    }

    public static function readyToClaim($pid)
    {
        return self::active($pid) && self::allBossDone($pid) && !self::claimed($pid);
    }

    public static function itemIdByName($name)
    {
        require_once __DIR__ . '/FuliActive.php';
        $id = (int)FuliActive::itemIdByName($name);
        if ($id > 0) return $id;
        // 同名多行时 FuliActive 取 LIMIT 1，可能拿到旧小品；再偏爱 9000 以上
        $st = ItemDb::conn()->prepare('SELECT id FROM item_def WHERE name=? ORDER BY id DESC LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    public static function itemName($id)
    {
        $d = ItemDb::def((int)$id);
        return $d ? $d['name'] : ('物品' . (int)$id);
    }

    public static function giveNamed($pid, $name, $qty, $reason, $op)
    {
        $id = self::itemIdByName($name);
        if ($id <= 0) return false;
        if (!class_exists('BigQty', false)) require_once hxxy_wan() . '/lib/BigQty.php';
        return \Hxxy\Player\BagService::kai()->legacyGive($pid, $id, BigQty::norm($qty), $reason, $op) !== false;
    }

    /**
     * 活站已有的各色宝石/水晶一、二、三（不含礼包、碎片）。
     * 必须包含官方这次出现过的「红宝石一」「黄水晶二」。
     */
    public static $GEM_POOL = array(
        '红宝石一', '红宝石二', '红宝石三',
        '红水晶一', '红水晶二', '红水晶三',
        '蓝宝石一', '蓝宝石二', '蓝宝石三',
        '蓝水晶一', '蓝水晶二', '蓝水晶三',
        '黄宝石一', '黄宝石二', '黄宝石三',
        '黄水晶一', '黄水晶二', '黄水晶三',
    );

    /**
     * 四个 Boss 共用掉落：【冰晶】x1–2（必掉），再从 GEM_POOL 随机 1–3 种、每种 1–5 个。
     * @return array list of array(name, qty)
     */
    public static function rollBossDrops()
    {
        $out = array();
        $out[] = array('【冰晶】', mt_rand(1, 2));
        $pool = self::$GEM_POOL;
        $n = count($pool);
        for ($i = $n - 1; $i > 0; $i--) {
            $j = mt_rand(0, $i);
            $tmp = $pool[$i];
            $pool[$i] = $pool[$j];
            $pool[$j] = $tmp;
        }
        $kinds = mt_rand(1, 3);
        for ($i = 0; $i < $kinds; $i++) {
            $out[] = array($pool[$i], mt_rand(1, 5));
        }
        return $out;
    }


    public static function claim($pid)
    {
        $pid = (int)$pid;
        self::sync($pid);
        $jie = \Hxxy\Module\Dungeon\EdgePay::kai()->zhiXing($pid, function ($p) use ($pid) {
            if ((int)$p->zhi($pid, 'bjt_active') !== 1) return $p->cuo('wei', array());
            if ($p->zhi($pid, 'bjt_claimed') === $p->jin()) return $p->cheng('done', array('今天已经领过了。'));
            $biao = self::shaBiao($p->zhi($pid, 'bjt_killed'));
            foreach (self::$BOSSES as $id => $def) {
                unset($def);
                if (!in_array('b' . (int)$id, $biao, true)) return $p->cuo('wei', array());
            }
            $p->jiaHuo($pid, 15);
            $jing = $p->faJingYan($pid, 12750000);
            if (!$jing->ok) return $jing;
            $yin = $p->faYin($pid, 550000);
            if (!$yin->ok) return $yin;
            $tao = $p->faMing($pid, '【神秘蟠桃】', 3, false);
            if (!$tao->ok) return $tao;
            $li = $p->faMing($pid, '【副本小礼物】', 1, false);
            if (!$li->ok) return $li;
            $p->xie($pid, 'bjt_claimed', $p->jin());
            $hang = array('恭喜你完成了【冰晶塔】副本。', '活跃度+15');
            foreach (array($jing, $yin, $tao, $li) as $yi) {
                foreach ($yi->hang as $line) $hang[] = $line;
            }
            $hang[] = '【活跃度】+15';
            return $p->cheng('ok', $hang);
        });
        if ($jie->ma === 'wei') return array();
        return $jie->hang;
    }

    public static function onKill($pid, $monsterId, $dtx, $dty)
    {
        $pid = (int)$pid;
        $monsterId = (int)$monsterId;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $kong = array('task' => array(), 'drops' => array());
        if ($pid <= 0 || $dtx !== self::DTX) return $kong;
        self::sync($pid);
        $jie = \Hxxy\Module\Dungeon\EdgePay::kai()->zhiXing($pid, function ($p) use ($pid, $monsterId, $dty) {
            $p->xie($pid, 'bjt_cd_room', '-1');
            $p->xie($pid, 'bjt_cd_start', '0');
            if (self::isBoss($monsterId)) {
                $biao = self::shaBiao($p->zhi($pid, 'bjt_killed'));
                if (in_array('b' . $monsterId, $biao, true)) return $p->cheng('already', array());
                $s = self::jiaBiao($p->zhi($pid, 'bjt_killed'), 'b' . $monsterId);
                $s = self::jiaBiao($s, 'r' . $dty);
                $p->xie($pid, 'bjt_killed', $s);
                $hang = array('任务：' . self::bossName($monsterId) . '(1/1)');
                foreach (self::rollBossDrops() as $it) {
                    $gei = $p->faMing($pid, $it[0], (int)$it[1], true);
                    if (!$gei->ok) return $gei;
                    foreach ($gei->hang as $line) $hang[] = $line;
                }
                return $p->cheng('ok', $hang);
            }
            $biao = self::shaBiao($p->zhi($pid, 'bjt_killed'));
            if (in_array('r' . $dty, $biao, true)) return $p->cheng('already', array());
            $need = self::roomNeed($dty);
            if ($need > 0) {
                $count = (int)$p->zhi($pid, 'bjt_r' . $dty) + 1;
                $p->xie($pid, 'bjt_r' . $dty, (string)$count);
                if ($count >= $need) {
                    $p->xie($pid, 'bjt_killed', self::jiaBiao($p->zhi($pid, 'bjt_killed'), 'r' . $dty));
                }
                return $p->cheng('ok', array());
            }
            $p->xie($pid, 'bjt_killed', self::jiaBiao($p->zhi($pid, 'bjt_killed'), 'r' . $dty));
            return $p->cheng('ok', array());
        });
        return self::chai($jie);
    }

    private static function shaBiao($s)
    {
        $s = trim((string)$s, '|');
        return $s === '' ? array() : explode('|', $s);
    }

    private static function jiaBiao($s, $key)
    {
        $have = self::shaBiao($s);
        if (in_array((string)$key, $have, true)) return (string)$s;
        $s = trim((string)$s, '|');
        return $s === '' ? $key . '|' : $s . '|' . $key . '|';
    }

    private static function chai($jie)
    {
        $out = array('task' => array(), 'drops' => array());
        foreach ($jie->hang as $line) {
            if (strpos($line, '任务') === 0) $out['task'][] = $line;
            else $out['drops'][] = $line;
        }
        return $out;
    }

    public static function clearCd($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return;
        PlayerDb::set($pid, 'bjt_cd_room', '-1');
        PlayerDb::set($pid, 'bjt_cd_start', '0');
    }

    private static function ensureCdStart($pid, $dty)
    {
        $dty = (int)$dty;
        $room = (int)PlayerDb::get($pid, 'bjt_cd_room', '-1');
        $start = (int)PlayerDb::get($pid, 'bjt_cd_start', '0');
        if ($room !== $dty || $start <= 0) {
            $start = time();
            PlayerDb::set($pid, 'bjt_cd_room', (string)$dty);
            PlayerDb::set($pid, 'bjt_cd_start', (string)$start);
        }
        return $start;
    }

    public static function countdownHtml($dty, $pid)
    {
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!isset(self::$COUNTDOWN[$dty])) return '';
        if (!self::active($pid)) return '';
        if (self::roomClear($pid, $dty)) {
            self::clearCd($pid);
            return '';
        }
        $name = self::$COUNTDOWN[$dty];
        $start = self::ensureCdStart($pid, $dty);
        $remain = self::CD_SEC - (time() - $start);
        if ($remain < 0) $remain = 0;
        $html = '-' . $remain . '秒后' . $name . '将会发起战斗！<br/>';
        if ($remain <= 0) {
            $html .= '<script>(function(){var a=document.getElementById("bjtm0");if(a)location.href=a.href;})();</script>';
        }
        return $html;
    }

    public static function attachBosses($npcs, $dty, $pid)
    {
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!is_array($npcs)) $npcs = array();
        foreach (self::$BOSSES as $id => $def) {
            if ((int)$def[0] !== $dty) continue;
            if (!self::bossVisible($pid, $id)) continue;
            $npcs[] = array(
                'id' => $id,
                'name' => $def[1],
                'cmd' => 10,
                'color' => 'red',
                'pos' => 'below_img',
                'promo_icon' => 'g1570_gth',
            );
        }
        return $npcs;
    }

    /**
     * 纠正「进入【冰晶塔】」落点和塔门出口。
     * 活站 MapStore 把雪山迷宫(7，9)的进入写到 49,1（那是塔门），还把塔门的「下」改成冰风谷。
     * 官方实测：进入落到塔阶(49,0)；塔门的下是塔阶，不是冰风谷。
     * 不改 MapStore.php（国家系统），在 loc() 返回后把出口改对。
     */
    public static function fixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) return;
        if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();

        // 塔门不得通往冰风谷；下必须是塔阶
        if ($dtx === self::DTX && $dty === 1) {
            if (isset($loc['exits']['icewind'])) unset($loc['exits']['icewind']);
            $down = isset($loc['exits']['down']) ? $loc['exits']['down'] : null;
            $downName = is_array($down) && isset($down['name']) ? $down['name'] : '';
            $downDtx = is_array($down) && isset($down['dtx']) ? (int)$down['dtx'] : self::DTX;
            $downDty = is_array($down) && isset($down['dty']) ? (int)$down['dty'] : -1;
            if ($down === null || $downName === '冰风谷' || $downDtx !== self::DTX || $downDty !== self::HUB_DTY) {
                $loc['exits']['down'] = array(
                    'name' => '塔阶',
                    'label' => '下:塔阶',
                    'dtx' => self::DTX,
                    'dty' => self::HUB_DTY,
                );
            }
        }

        foreach ($loc['exits'] as $k => $e) {
            if (!is_array($e)) continue;
            $nm = isset($e['name']) ? $e['name'] : '';
            $lb = isset($e['label']) ? $e['label'] : '';
            // 只改「进入【冰晶塔】」。不能把其它副本带 scene_enter 的入口改到塔阶。
            $isEnter = strpos($nm, '进入【冰晶塔】') !== false || strpos($lb, '进入【冰晶塔】') !== false;
            if (!$isEnter) continue;
            $loc['exits'][$k]['dtx'] = self::DTX;
            $loc['exits'][$k]['dty'] = self::HUB_DTY;
            $loc['exits'][$k]['scene_enter'] = 1;
            if ($nm === '' ) $loc['exits'][$k]['name'] = '进入【冰晶塔】';
            if ($lb === '' ) $loc['exits'][$k]['label'] = '进入【冰晶塔】';
        }

        // 雪山迷宫(7，9) 两套坐标（179 为如意落点，79 为迷宫原格）都要能进塔阶
        if ($dtx === 44 && ($dty === 179 || $dty === 79)) {
            $has = false;
            foreach ($loc['exits'] as $e) {
                if (is_array($e) && !empty($e['scene_enter'])) { $has = true; break; }
            }
            if (!$has) {
                $loc['exits']['out'] = array(
                    'name' => '进入【冰晶塔】',
                    'label' => '进入【冰晶塔】',
                    'dtx' => self::DTX,
                    'dty' => self::HUB_DTY,
                    'scene_enter' => 1,
                );
            }
        }
    }
}
