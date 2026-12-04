<?php
/**
 * 武圣-关羽（奖励兑换）：npc_def 1094 / legacy 30068 / page 7
 * 货币：第一~第八项【关羽的印信】11084；第九项【财神的金印章】11415。
 * 清单与价格存库（wcs_exchange：item_id / token_id / qty / cost / label / sort），改表即可调整。
 * 支持「批量兑换」：先选数量，再一次性扣费、发物。
 */
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';
class_exists('PlayerDb');

class WushengExchange
{
    const NPC = 30068;
    const MAX_BATCH = 9999;

    private static function qty($pid, $itemId)
    {
        return (int)ItemDb::qty((int)$pid, (int)$itemId, 'bag');
    }

    private static function itemName($itemId)
    {
        $d = ItemDb::def((int)$itemId);
        return $d ? $d['name'] : ('物品' . (int)$itemId);
    }

    private static function tokenOf($row)
    {
        return isset($row['token_id']) && (int)$row['token_id'] > 0 ? (int)$row['token_id'] : 11084;
    }

    /** 按 id 取一条启用的兑换项 */
    private static function rowById($id)
    {
        foreach (self::rows() as $r) {
            if ((int)$r['id'] === (int)$id) return $r;
        }
        return null;
    }

    /** 实际兑换：$n 为兑换份数 */
    public static function execute($pid, $id, $n)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        $hit = self::rowById($id);
        if (!$hit) return "没有这个兑换项。<br/>";
        if ($n < 1 || $n > self::MAX_BATCH) return "兑换数量需在 1~" . self::MAX_BATCH . " 之间。<br/>";

        $token = self::tokenOf($hit);
        $costEach = (int)$hit['cost'];
        $costTotal = $costEach * $n;
        $have = self::qty($pid, $token);
        $tname = self::itemName($token);

        if ($have < $costTotal) {
            return $tname . "不足：兑换 " . $n . " 份需要 " . $costTotal . " 个，背包中 " . $have . " 个（仓库里的请先取回背包）。<br/>";
        }
        if (ItemDb::consume($pid, $token, $costTotal, 'wcs_exchange', 'npc:' . self::NPC) === false) {
            return "扣除兑换凭证失败。<br/>";
        }
        $itemId = (int)$hit['item_id'];
        $qty = (int)$hit['qty'] * $n;
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $itemId, $qty, 'wcs_exchange', 'npc:' . self::NPC) === false) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $token, $costTotal, 'wcs_exchange_refund', 'npc:' . self::NPC);
            return "发放物品失败，兑换凭证已退回。<br/>";
        }
        return "兑换成功：消耗" . $tname . "x" . $costTotal . "，得到" . self::itemName($itemId) . "x" . $qty . "。<br/>";
    }

    public static function rows()
    {
        $db = ItemDb::conn();
        $out = array();
        $rs = $db->query("SELECT * FROM wcs_exchange WHERE enabled=1 ORDER BY sort, id");
        if ($rs) {
            while ($r = $rs->fetch_assoc()) $out[] = $r;
            $rs->free();
        }
        return $out;
    }

    public static function render($pid, $a1, &$cmid, &$cdid, &$clj, &$npc, $act = '')
    {
        $pid = (int)$pid;
        if (preg_match('/^ex(\d+)_n(\d+)$/', (string)$act, $m)) {
            echo self::execute($pid, (int)$m[1], (int)$m[2]);
            self::renderList($pid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (preg_match('/^ex(\d+)$/', (string)$act, $m)) {
            $row = self::rowById((int)$m[1]);
            if ($row) {
                self::renderBatch($pid, $row, $a1, $cmid, $cdid, $clj, $npc);
                return;
            }
        }
        self::renderList($pid, $a1, $cmid, $cdid, $clj, $npc);
    }

    private static function renderList($pid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $ci = self::qty($pid, 11084);
        $jy = self::qty($pid, 11415);
        echo "<font color=red>武圣-关羽（奖励兑换）</font><br/>";
        echo "这里可以兑换武财神关羽的宝物。击杀武财神关羽（第301~500层）必得【关羽的印信】x1。<br/>";
        echo "你当前拥有：【关羽的印信】" . $ci . " 个；【财神的金印章】" . $jy . " 个。<br/>";
        echo "==========<br/>";
        foreach (self::rows() as $r) {
            $d = ItemDb::def((int)$r['item_id']);
            $nm = $d ? $d['name'] : ('物品' . (int)$r['item_id']);
            $label = $r['label'] !== '' ? $r['label'] : ($nm . 'x' . (int)$r['qty']);
            $token = self::tokenOf($r);
            echo $label . "：需" . self::itemName($token) . "x" . (int)$r['cost'] . " ";
            echo self::link('批量兑换', 'ex' . (int)$r['id'], $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo "==========<br/>";
        echo self::link('返回上一级', '', $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::link('返回游戏', '', $pid, $a1, $cmid, $cdid, $clj, $npc, 2) . "<br/>";
    }

    private static function renderBatch($pid, $row, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $token = self::tokenOf($row);
        $costEach = (int)$row['cost'];
        $have = self::qty($pid, $token);
        $max = $costEach > 0 ? (int)floor($have / $costEach) : 0;
        if ($max > self::MAX_BATCH) $max = self::MAX_BATCH;
        $itemName = self::itemName((int)$row['item_id']);
        $tname = self::itemName($token);

        echo "<font color=red>批量兑换</font><br/>";
        echo $itemName . "x" . (int)$row['qty'] . "<br/>";
        echo "单价：" . $tname . "x" . $costEach . "（1 份）<br/>";
        echo "你当前拥有" . $tname . " " . $have . " 个，最多可兑换 " . $max . " 份。<br/>";
        echo "==========<br/>";
        if ($max < 1) {
            echo "凭证不足，无法兑换。<br/>";
        } else {
            $counts = array(1, 5, 10, 50);
            if ($max > 100) $counts[] = 100;
            $counts[] = $max;
            $counts = array_values(array_unique(array_filter($counts, function ($v) use ($max) { return $v >= 1 && $v <= $max; })));
            echo "选择兑换份数：";
            foreach ($counts as $c) {
                echo self::link('x' . $c, 'ex' . (int)$row['id'] . '_n' . $c, $pid, $a1, $cmid, $cdid, $clj, $npc) . " ";
            }
            echo "<br/>合计消耗" . $tname . "：按所选份数 ×" . $costEach . "<br/>";
        }
        echo "==========<br/>";
        echo self::link('返回兑换清单', '', $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::link('返回游戏', '', $pid, $a1, $cmid, $cdid, $clj, $npc, 2) . "<br/>";
    }

    private static function link($text, $act, $pid, $a1, &$cmid, &$cdid, &$clj, &$npca, $page = 7)
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = $page;
        if ($page === 7) {
            $npca[] = self::NPC;
            $extra = '&&npc=' . self::NPC . ($act !== '' ? '&&wse=' . $act : '');
        } else {
            $npca[] = 0;
            $extra = '';
        }
        return "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid={$a1}{$extra}'><font color=blue>{$text}</font></a>";
    }
}
