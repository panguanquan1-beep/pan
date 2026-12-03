<?php
/**
 * 已领取过 VIP9/10/13/15/18/19/21 回馈的玩家，场景顶公告补发加持并收回旧物品。
 * 新领取的礼包已自动生效，不会看到这条公告。PHP 5.6。
 */
class VipPackCorrect
{
    const PAGE = 831;
    const KV = 'vip_pack_correct_0392';
    const BANNER = '【公告】VIP9及以上玩家请点击更正VIP礼包～';

    public static function fixTiers()
    {
        return array(9, 10, 13, 15, 18, 19, 21);
    }

    public static function recycleNames()
    {
        return array('【超级如意精灵】', '【皇者如意精灵】', '【帝王如意精灵】', '〖怪物重伤致命卡〗');
    }

    public static function recycleIds()
    {
        // 不包含 10101：该编号可能是五彩羽毛，只按准确物品名回收超级如意精灵
        return array(10081, 10082, 10086);
    }

    public static function done($pid)
    {
        if (!class_exists('PlayerDb', false)) {
            require_once __DIR__ . '/PlayerDb.php';
        }
        return PlayerDb::get((int)$pid, self::KV, '') === '1';
    }

    public static function markDone($pid)
    {
        if (!class_exists('PlayerDb', false)) {
            require_once __DIR__ . '/PlayerDb.php';
        }
        PlayerDb::set((int)$pid, self::KV, '1');
    }

    public static function hasOldClaim($pid)
    {
        if (!class_exists('RuyiDb', false)) {
            require_once __DIR__ . '/RuyiDb.php';
        }
        $pid = (int)$pid;
        $tiers = self::fixTiers();
        for ($i = 0; $i < count($tiers); $i++) {
            if (RuyiDb::hasTierClaimed($pid, (int)$tiers[$i])) {
                return true;
            }
        }
        return false;
    }

    public static function isRecycleItem($id, $name)
    {
        $name = trim((string)$name);
        $id = (int)$id;
        if ($name !== '' && in_array($name, self::recycleNames(), true)) {
            return true;
        }
        if ($id > 0 && in_array($id, self::recycleIds(), true)) {
            return true;
        }
        return false;
    }

    public static function leftoverRows($pid)
    {
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        $pid = (int)$pid;
        $all = ItemDb::bagList($pid, 0, 'bag', true);
        $wh = ItemDb::bagList($pid, 0, 'warehouse');
        if (is_array($wh)) {
            $all = array_merge($all, $wh);
        }
        $out = array();
        $seen = array();
        for ($i = 0; $i < count($all); $i++) {
            $r = $all[$i];
            $rid = isset($r['id']) ? (int)$r['id'] : 0;
            if ($rid <= 0 || isset($seen[$rid])) {
                continue;
            }
            $name = isset($r['name']) ? $r['name'] : '';
            $iid = isset($r['item_id']) ? (int)$r['item_id'] : 0;
            if (!self::isRecycleItem($iid, $name)) {
                continue;
            }
            $seen[$rid] = 1;
            $out[] = $r;
        }
        return $out;
    }

    public static function missingBless($pid)
    {
        if (!class_exists('PlayerBless', false)) {
            require_once __DIR__ . '/PlayerBless.php';
        }
        if (!class_exists('RuyiDb', false)) {
            require_once __DIR__ . '/RuyiDb.php';
        }
        $pid = (int)$pid;
        $defs = PlayerBless::defs();
        foreach ($defs as $key => $d) {
            if (empty($d['vip']) || !is_array($d['vip'])) {
                continue;
            }
            $need = 0;
            for ($i = 0; $i < count($d['vip']); $i++) {
                if (RuyiDb::hasTierClaimed($pid, (int)$d['vip'][$i])) {
                    $need++;
                }
            }
            if ($need > 0 && PlayerBless::countOf($pid, $key) < $need) {
                return true;
            }
        }
        return false;
    }

    public static function canShow($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return false;
        }
        if (self::done($pid)) {
            return false;
        }
        if (!self::hasOldClaim($pid)) {
            return false;
        }
        return self::missingBless($pid) || count(self::leftoverRows($pid)) > 0;
    }

    /**
     * 返回 array(status => ok|already|deny|fail, lines => array)
     */
    public static function correct($pid)
    {
        $pid = (int)$pid;
        $out = array('status' => 'fail', 'lines' => array());
        if ($pid <= 10000000) {
            return $out;
        }
        if (self::done($pid)) {
            $out['status'] = 'already';
            return $out;
        }
        if (!self::hasOldClaim($pid)) {
            $out['status'] = 'deny';
            return $out;
        }
        if (!class_exists('PlayerBless', false)) {
            require_once __DIR__ . '/PlayerBless.php';
        }
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        PlayerBless::ensureItems();

        $lines = array();
        $defs = PlayerBless::defs();
        if (!class_exists('RuyiDb', false)) {
            require_once __DIR__ . '/RuyiDb.php';
        }
        foreach ($defs as $key => $d) {
            if (empty($d['vip']) || !is_array($d['vip'])) {
                continue;
            }
            $need = 0;
            for ($i = 0; $i < count($d['vip']); $i++) {
                if (RuyiDb::hasTierClaimed($pid, (int)$d['vip'][$i])) {
                    $need++;
                }
            }
            if ($need <= 0) {
                continue;
            }
            $cur = PlayerBless::countOf($pid, $key);
            if ($cur < $need) {
                $msg = PlayerBless::apply($pid, $key, $need - $cur);
                if ($msg !== '') {
                    $lines[] = $msg;
                }
            }
        }

        $taken = array();
        $rows = self::leftoverRows($pid);
        for ($i = 0; $i < count($rows); $i++) {
            $r = $rows[$i];
            $n = ItemDb::forceTakeRow($pid, (int)$r['id'], 'vip_pack_correct', '0392');
            if ($n > 0) {
                $nm = isset($r['name']) ? $r['name'] : ('物品' . (int)$r['item_id']);
                if (!isset($taken[$nm])) {
                    $taken[$nm] = 0;
                }
                $taken[$nm] += $n;
            }
        }
        foreach ($taken as $nm => $n) {
            $lines[] = '收回' . $nm . 'x' . (int)$n;
        }

        self::markDone($pid);
        $out['status'] = 'ok';
        $out['lines'] = $lines;
        return $out;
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
        $clj[] = self::PAGE;
        $npc[] = 0;
        echo $img . "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'><font color=red>" . self::BANNER . "</font></a><br/>";
    }
}
