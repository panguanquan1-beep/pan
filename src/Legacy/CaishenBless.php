<?php
/**
 * 财神赐福（关帝庙(危)·武财神，legacy 30067 / npc_def 1093）
 *
 * 原服页面元素（2026-11-15 手机截图）：
 *   武财神赐福
 *   你当前拥有财神点数0/25000点
 *   可用0点 修炼点数+1（每次450亿银两）|修炼点数+50（每次22500亿银两）|重置点数（2000亿银两）
 *   武财神赐福(血)： 0点 +1|+50|+500|+5000（每点效果：HP+1500）
 *   武财神赐福(防)： 0点 +1|+50|+500（每点效果：防御+800，限1000点）
 *   武财神赐福(攻)： 0点 +1|+50|+500|+5000（每点效果：攻击+400）
 *   武财神赐福(魔)： 0点 +1|+50|+500|+5000（每点效果：魔攻+350）
 *   --------
 *   当前已获得赐福：
 *   HP+0 / 防御+0 / 物理攻击+0 / 魔法攻击+0
 *
 * 数据：player_kv 的 csxf_pt（已购买总点数，上限25000）、csxf_hp/csxf_def/csxf_atk/csxf_mag（已分配点数）
 * 加成：在 fqxy/wj/ztt.php 重算属性时并入（血/防/攻/魔），战斗与状态页同时生效
 */
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';
class_exists('PlayerDb');
require_once dirname(__DIR__, 2) . '/web/lib/CurrencyDb.php';

class CaishenBless
{
    const MAX_POINTS     = 25000;
    const HP_PER         = 1500;
    const DEF_PER        = 800;
    const ATK_PER        = 400;
    const MATK_PER       = 350;
    const DEF_POINT_CAP  = 1000;   // 防御点数上限（截图标注）
    const PRICE_PER_POINT = '45000000000';      // 450亿银两/点
    const RESET_PRICE     = '200000000000';     // 2000亿银两/次

    const K_TOTAL = 'csxf_pt';
    const K_HP    = 'csxf_hp';
    const K_DEF   = 'csxf_def';
    const K_ATK   = 'csxf_atk';
    const K_MAG   = 'csxf_mag';

    /** 当前状态 */
    public static function state($pid)
    {
        $pid = (int)$pid;
        $total = (int)PlayerDb::get($pid, self::K_TOTAL, 0);
        $hp = (int)PlayerDb::get($pid, self::K_HP, 0);
        $def = (int)PlayerDb::get($pid, self::K_DEF, 0);
        $atk = (int)PlayerDb::get($pid, self::K_ATK, 0);
        $mag = (int)PlayerDb::get($pid, self::K_MAG, 0);
        $avail = $total - ($hp + $def + $atk + $mag);
        if ($avail < 0) $avail = 0;
        return array('total' => $total, 'hp' => $hp, 'def' => $def, 'atk' => $atk, 'mag' => $mag, 'avail' => $avail);
    }

    /** 战斗/属性加成：array(hp,def,atk,matk) */
    public static function effect($pid)
    {
        $s = self::state($pid);
        return array(
            'hp'   => $s['hp'] * self::HP_PER,
            'def'  => $s['def'] * self::DEF_PER,
            'atk'  => $s['atk'] * self::ATK_PER,
            'matk' => $s['mag'] * self::MATK_PER,
        );
    }

    /** 属性重算缓存作废（下次打开状态页/进战斗即带新加成） */
    public static function refreshStats($pid)
    {
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath('ache/' . $pid . '/ztt.ini');
            DbIniStore::unlinkPath(dirname(__DIR__, 2) . '/web' . '/fqxy/ache/' . $pid . '/ztt.ini');
        }
    }

    private static function link($text, $act, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npca)
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = 7;
        $npca[] = 30067;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}&&csxf={$act}'><font color=blue>{$text}</font></a>";
    }

    /** 解析并执行一个动作，返回提示文字 */
    public static function doAction($pid, $act)
    {
        $pid = (int)$pid;
        $act = (string)$act;
        if ($act === '') return '';
        $s = self::state($pid);

        // 购买修炼点数：buy1 / buy50
        if (preg_match('/^buy(\d+)$/', $act, $m)) {
            $n = (int)$m[1];
            if ($n <= 0) return '';
            if ($s['total'] + $n > self::MAX_POINTS) {
                return "财神点数最多只能有" . self::MAX_POINTS . "点，当前已拥有" . $s['total'] . "点。<br/>";
            }
            $cost = bcmul(self::PRICE_PER_POINT, (string)$n, 0);
            if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . $cost, 'bag') === false) {
                return "银两不足！" . self::yi($cost) . "银两才能修炼" . $n . "点。<br/>";
            }
            PlayerDb::set($pid, self::K_TOTAL, $s['total'] + $n);
            self::refreshStats($pid);
            return "修炼成功！修炼点数+" . $n . "点，消耗" . self::yi($cost) . "银两。<br/>";
        }

        // 重置已分配的点数（点数不退，退回“可用点”）
        if ($act === 'reset') {
            $used = $s['hp'] + $s['def'] + $s['atk'] + $s['mag'];
            if ($used <= 0) return "当前没有已分配的点数，无需重置。<br/>";
            if (\Hxxy\Player\BagService::kai()->legacyAdjust($pid, '-' . self::RESET_PRICE, 'bag') === false) {
                return "银两不足！重置需要" . self::yi(self::RESET_PRICE) . "银两。<br/>";
            }
            PlayerDb::set($pid, self::K_HP, 0);
            PlayerDb::set($pid, self::K_DEF, 0);
            PlayerDb::set($pid, self::K_ATK, 0);
            PlayerDb::set($pid, self::K_MAG, 0);
            self::refreshStats($pid);
            return "已重置点数，退回可用点" . $used . "点（消耗" . self::yi(self::RESET_PRICE) . "银两）。<br/>";
        }

        // 分配：add[hp|def|atk|mag][n]
        if (preg_match('/^add(hp|def|atk|mag)(\d+)$/', $act, $m)) {
            $kind = $m[1]; $n = (int)$m[2];
            if ($n <= 0) return '';
            if ($s['avail'] < $n) return "可用点不足！当前可用" . $s['avail'] . "点。<br/>";
            if ($kind === 'def' && $s['def'] + $n > self::DEF_POINT_CAP) {
                return "防御赐福限" . self::DEF_POINT_CAP . "点，当前已" . $s['def'] . "点。<br/>";
            }
            $map = array('hp' => array(self::K_HP, '血', self::HP_PER, 'HP'),
                         'def' => array(self::K_DEF, '防', self::DEF_PER, '防御'),
                         'atk' => array(self::K_ATK, '攻', self::ATK_PER, '攻击'),
                         'mag' => array(self::K_MAG, '魔', self::MATK_PER, '魔攻'));
            list($k, $label, $per, $effName) = $map[$kind];
            PlayerDb::set($pid, $k, $s[$kind] + $n);
            self::refreshStats($pid);
            return "武财神赐福(" . $label . ")+" . $n . "点，获得" . $effName . "+" . ($n * $per) . "。<br/>";
        }
        return '';
    }

    private static function yi($v)
    {
        // 亿单位展示
        $v = (string)$v;
        if (function_exists('bccomp') && bccomp($v, '100000000', 0) >= 0) {
            return bcdiv($v, '100000000', 0) . '亿';
        }
        return $v;
    }

    /** 渲染页面 */
    public static function render($pid, $a1, &$cmid, &$cdid, &$clj, &$npc, $claim = '')
    {
        $pid = (int)$pid;
        $msg = self::doAction($pid, $claim);
        if ($msg !== '') echo $msg;
        $s = self::state($pid);

        echo "<font color=red>武财神赐福</font><br/>";
        echo "你当前拥有财神点数" . $s['total'] . "/" . self::MAX_POINTS . "点<br/>";
        echo "可用" . $s['avail'] . "点 "
            . self::link('修炼点数+1（每次450亿银两）', 'buy1', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('修炼点数+50（每次22500亿银两）', 'buy50', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('重置点数（2000亿银两）', 'reset', $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";

        echo "<br/>";
        echo "武财神赐福(血)： " . $s['hp'] . "点 "
            . self::link('+1', 'addhp1', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+50', 'addhp50', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+500', 'addhp500', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+5000', 'addhp5000', $pid, $a1, $cmid, $cdid, $clj, $npc)
            . "（每点效果：HP+" . self::HP_PER . "）<br/>";

        echo "武财神赐福(防)： " . $s['def'] . "点 "
            . self::link('+1', 'adddef1', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+50', 'adddef50', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+500', 'adddef500', $pid, $a1, $cmid, $cdid, $clj, $npc)
            . "（每点效果：防御+" . self::DEF_PER . "，限" . self::DEF_POINT_CAP . "点）<br/>";

        echo "武财神赐福(攻)： " . $s['atk'] . "点 "
            . self::link('+1', 'addatk1', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+50', 'addatk50', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+500', 'addatk500', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+5000', 'addatk5000', $pid, $a1, $cmid, $cdid, $clj, $npc)
            . "（每点效果：攻击+" . self::ATK_PER . "）<br/>";

        echo "武财神赐福(魔)： " . $s['mag'] . "点 "
            . self::link('+1', 'addmag1', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+50', 'addmag50', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+500', 'addmag500', $pid, $a1, $cmid, $cdid, $clj, $npc) . "|"
            . self::link('+5000', 'addmag5000', $pid, $a1, $cmid, $cdid, $clj, $npc)
            . "（每点效果：魔攻+" . self::MATK_PER . "）<br/>";

        echo "<br/>--------<br/>";
        echo "当前已获得赐福:<br/>";
        echo "HP+" . ($s['hp'] * self::HP_PER) . "<br/>";
        echo "防御+" . ($s['def'] * self::DEF_PER) . "<br/>";
        echo "物理攻击+" . ($s['atk'] * self::ATK_PER) . "<br/>";
        echo "魔法攻击+" . ($s['mag'] * self::MATK_PER) . "<br/>";
        echo "==========<br/>";
        echo self::gameLink('返回游戏', 2, $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::gameLink('返回场景', 2, $pid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    private static function gameLink($text, $page, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npca)
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npca[] = 0;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>{$text}</font></a>";
    }
}
