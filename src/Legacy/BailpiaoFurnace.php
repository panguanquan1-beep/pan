<?php
/**
 * 白嫖炼丹炉（npc_def 1003 / legacy 30001）
 *
 * 规则（2026-11-14 需求）：
 *   第 k 次点击 → 获得 5 + 10*(k-1) 个 〖白嫖丹〗（item 11302）
 *   点完进入冷却 → 冷却 10 + 60*(k-1) 秒
 *   即第一次 5 个 / 冷却 10 秒，第二次 15 个 / 冷却 70 秒，第三次 25 个 / 冷却 130 秒……
 * 状态按玩家 ID 存在 player_kv，跟着角色走，重登/换设备都保留。
 * PHP 5.6 兼容。
 *
 * 说明：本游戏的页面链接用的是“一次性命令号”（cmd），页面渲染时必须自己申请新号，
 * 否则下一次点击会被 xy.php 判成“非法刷新”（页面ID 334）。所以按钮的 cmd 由 npc_dispatch 申请后传进来。
 */
class_exists('PlayerDb');
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';

class BailpiaoFurnace
{
    const ITEM_ID  = 11302;   // 〖白嫖丹〗
    const BASE_QTY = 5;       // 首次赠送
    const STEP_QTY = 10;      // 每次递增
    const BASE_CD  = 10;      // 首次冷却（秒）
    const STEP_CD  = 60;      // 每次递增（秒）

    const K_COUNT = 'bplg_count';   // 累计点击次数
    const K_NEXT  = 'bplg_next';    // 下次可点击时间戳
    const K_LAST  = 'bplg_last';    // 上次点击时间戳

    public static function count($pid)
    {
        $n = (int)PlayerDb::get($pid, self::K_COUNT, '0');
        return $n > 0 ? $n : 0;
    }

    public static function nextAt($pid)
    {
        $t = (int)PlayerDb::get($pid, self::K_NEXT, '0');
        return $t > 0 ? $t : 0;
    }

    /** 第 k 次点击给多少个（k 从 1 开始） */
    public static function rewardOf($k)
    {
        return self::BASE_QTY + self::STEP_QTY * ($k - 1);
    }

    /** 第 k 次点击后的冷却秒数（k 从 1 开始） */
    public static function cdOf($k)
    {
        return self::BASE_CD + self::STEP_CD * ($k - 1);
    }

    /** 还要等多少秒（0 = 可以点） */
    public static function remain($pid)
    {
        $left = self::nextAt($pid) - time();
        return $left > 0 ? $left : 0;
    }

    /**
     * 开炉一次。
     * 返回 array(ok=>bool, ...)：ok=false 时带 wait 秒数；ok=true 时带 k/qty/cd/next/total
     */
    public static function claim($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return array('ok' => false, 'wait' => 0, 'why' => 'nologin');

        $now  = time();
        $left = self::remain($pid);
        if ($left > 0) {
            return array('ok' => false, 'wait' => $left, 'count' => self::count($pid));
        }

        $k    = self::count($pid) + 1;
        $qty  = self::rewardOf($k);
        $cd   = self::cdOf($k);
        $prevNext = self::nextAt($pid);

        // 先占位（写次数和下次时间），防止连点导致重复发奖
        PlayerDb::set($pid, self::K_COUNT, (string)$k);
        PlayerDb::set($pid, self::K_NEXT, (string)($now + $cd));
        PlayerDb::set($pid, self::K_LAST, (string)$now);

        $before = (int)ItemDb::qty($pid, self::ITEM_ID, 'bag');
        $ret    = \Hxxy\Player\BagService::kai()->legacyGive($pid, self::ITEM_ID, $qty, '白嫖炼丹炉', '');
        $after  = (int)ItemDb::qty($pid, self::ITEM_ID, 'bag');

        if ($ret === false || $after < $before + $qty) {
            // 发奖失败：把次数和冷却退回去，避免玩家白等
            PlayerDb::set($pid, self::K_COUNT, (string)($k - 1));
            PlayerDb::set($pid, self::K_NEXT, (string)$prevNext);
            error_log('BailpiaoFurnace give failed pid=' . $pid . ' k=' . $k . ' qty=' . $qty);
            return array('ok' => false, 'wait' => 0, 'why' => 'give_failed');
        }

        return array(
            'ok' => true, 'k' => $k, 'qty' => $qty, 'cd' => $cd,
            'next' => $now + $cd, 'total' => $after,
        );
    }

    /** 秒数转“X分YY秒” */
    public static function fmt($sec)
    {
        $sec = (int)$sec;
        if ($sec < 0) $sec = 0;
        $m = (int)floor($sec / 60);
        $s = $sec % 60;
        return $m . '分' . str_pad((string)$s, 2, '0', STR_PAD_LEFT) . '秒';
    }

    /**
     * 渲染 NPC 页。
     * @param int    $pid     玩家ID（wjid）
     * @param string $a1      sid
     * @param int    $cmd     本次为“点击炼丹”申请到的新命令号
     * @param bool   $isClaim 本次请求是否来自“点击炼丹”按钮
     */
    public static function render($pid, $a1, $cmd, $isClaim = false)
    {
        $pid = (int)$pid;
        $a1  = (string)$a1;
        $cmd = (int)$cmd;

        echo '<font color=red>☆白嫖炼丹炉☆</font><br>';

        if ($pid <= 0) {
            echo '<font color=black>请先登录游戏再来开炉。</font><br>';
            return;
        }

        echo '<font color=black>这口炉子不收钱，只收手速。点一次给一次白嫖丹，点得越多给得越多，</font><br>';
        echo '<font color=black>但锅会越来越烫：每点一次，下次要多等一会儿。</font><br>';

        $msg = '';
        if ($isClaim) {
            $r = self::claim($pid);
            if (!empty($r['ok'])) {
                $msg = '<font color=red>第 ' . $r['k'] . ' 次开炉成功，获得 ' . $r['qty']
                     . ' 个〖白嫖丹〗（背包现有 ' . $r['total'] . ' 个）。</font><br>'
                     . '<font color=black>这次点完，锅要凉 ' . $r['cd'] . ' 秒（' . self::fmt($r['cd']) . '）。</font><br>';
            } elseif (isset($r['why']) && $r['why'] === 'give_failed') {
                $msg = '<font color=red>开炉失败：白嫖丹没能放进背包，请稍后再试。</font><br>';
            } elseif (isset($r['why']) && $r['why'] === 'nologin') {
                $msg = '<font color=red>请先登录游戏再来开炉。</font><br>';
            } else {
                $msg = '<font color=red>锅还烫着，还得等 ' . self::fmt($r['wait']) . ' 才能开炉。</font><br>';
            }
        }
        if ($msg !== '') echo '<br>' . $msg;

        $cnt = self::count($pid);
        $k   = $cnt + 1;

        echo '<br><font color=black>已开炉 ' . $cnt . ' 次，背包里有 '
           . (int)ItemDb::qty($pid, self::ITEM_ID, 'bag') . ' 个〖白嫖丹〗。</font><br>';
        echo '<font color=black>下一次（第 ' . $k . ' 次）：给 ' . self::rewardOf($k)
           . ' 个，点完冷却 ' . self::fmt(self::cdOf($k)) . '。</font><br><br>';

        // 按钮一直输出：冷却中点它只会提示剩余时间，不会白给，也不会走进“非法刷新”
        $link = 'xy.php?uid=' . $pid . '&&cmd=' . $cmd
              . '&&sid=' . htmlspecialchars($a1, ENT_QUOTES, 'UTF-8') . '&&bplc=1';
        $left = self::remain($pid);
        if ($left > 0) {
            echo '<font color=gray>炉子还烫手，还要等 <span id="bplgcd">' . self::fmt($left)
               . '</span> 才能开炉（现在点只会提示等待）。</font><br>';
            echo '<script>(function(){var s=' . (int)$left . ';var el=document.getElementById("bplgcd");'
               . 'if(!el)return;function f(v){var m=Math.floor(v/60),x=v%60;return m+"分"+(x<10?"0":"")+x+"秒";}'
               . 'var t=setInterval(function(){s--;if(s<=0){clearInterval(t);el.innerHTML="0秒";return;}'
               . 'el.innerHTML=f(s);},1000);})();</script>';
            echo '<a href=\'' . $link . '\'><font color=gray>点击炼丹（第 ' . $k . ' 次：'
               . self::rewardOf($k) . ' 个白嫖丹）</font></a><br>';
        } else {
            echo '<a href=\'' . $link . '\'><font color=blue>点击炼丹（第 ' . $k . ' 次：'
               . self::rewardOf($k) . ' 个白嫖丹）</font></a><br>';
        }
    }
}
