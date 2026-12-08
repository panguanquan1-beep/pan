<?php
/**
 * 批量使用物品（一次性结算）
 *
 * 老写法（xy707 里 for 循环 include item_use.php）每用一个就往服务器跑一遍完整流程：
 * 校验 SQL + 扣减 SQL + 效果 SQL + 次数 SQL + ini 刷新，用 50 个就是 50 轮，
 * 于是“批量使用”变成“把 50 次单次使用排成一队”，既慢又产生大量无效数据。
 *
 * 这里改成：先算“有效数量 N”（受 拥有数量 / 总限用次数 / 每日限用次数 / 系列共用次数 四道闸门限制），
 * 再把“单次效果 × N”一次性写进库，只扣一次物品、只记一次次数、只刷新一次状态。
 *
 * 支持批量的效果类型：stat_bonus / add_hp / item_hp / heal / bag_capacity / gift（纯数值奖励） / hunyuan_bless / ruyi_privilege / title
 * 不支持（会提示逐个使用）：learn_skill / teleport_menu / battle_regen / house_scepter /
 *   return_town，以及含 pick 自选、random 随机、chance 概率、items 附赠 的 gift。
 *
 * PHP 5.6 兼容。
 */
class_exists('PlayerDb');

class ItemBatchUse
{
    /** 能一次乘出来的效果类型 */
    private static $OK_TYPES = array('stat_bonus', 'add_hp', 'item_hp', 'heal', 'bag_capacity', 'gift', 'sw_bonus', 'hunyuan_bless', 'ruyi_privilege', 'title');

    private static function attrLabel($k)
    {
        $m = array('atk_ice' => '攻击元素冰', 'atk_fire' => '攻击元素火', 'atk_thunder' => '攻击元素雷',
            'def_ice' => '防御元素冰', 'def_fire' => '防御元素火', 'def_thunder' => '防御元素雷',
            'crit_rate' => '暴击几率%', 'dodge_rate' => '闪避几率%', 'hit_rate' => '命中几率%',
            'crit_resist' => '抗暴击率%', 'crit_dmg' => '爆伤上限%');
        if (isset($m[$k])) return $m[$k];
        return isset(ItemDb::$ATTRS[$k]) ? ItemDb::$ATTRS[$k] : $k;
    }

    /** 数值或区间「a-b」→ 一次的实际数值（字符串） */
    private static function roll($v)
    {
        $v = trim((string)$v);
        if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $v, $m)) {
            $a = (int)$m[1]; $b = (int)$m[2];
            if ($a > $b) { $t = $a; $a = $b; $b = $t; }
            return (string)mt_rand($a, $b);
        }
        return preg_replace('/\D/', '', $v);
    }

    /** 效果里的属性表：键必须是 ItemDb::$ATTRS 里登记过的，值 ×N */
    private static function statsTimes($eff, $n)
    {
        $out = array();
        if (!is_array($eff)) return $out;
        foreach ($eff as $k => $v) {
            if (!isset(ItemDb::$ATTRS[$k])) continue;
            $v = (int)$v;
            if ($v === 0) continue;
            $out[$k] = $v * (int)$n;
        }
        return $out;
    }

    /**
     * 批量使用入口。
     *
     * @param int $pid   玩家ID（wjid）
     * @param int $rowId 背包行ID（player_item.id）
     * @param int $want  玩家填的数量
     * @param int $level 玩家当前等级（用于 level_req 校验，传 0 则跳过）
     * @return array ok / n / want / msgs / why / refresh
     */
    public static function run($pid, $rowId, $want, $level = 0)
    {
        $pid = (int)$pid; $rowId = (int)$rowId; $want = (int)$want;
        if ($want < 1) $want = 1;
        // 不设 9999 上限：最终有效数量由下方 min($want, $capN) 控制，
        // $capN 已包含背包实际拥有数量、总限用、每日限用、系列限用。

        $res = array('ok' => false, 'n' => 0, 'want' => $want, 'msgs' => array(), 'why' => '', 'refresh' => false);

        $r = ItemDb::row($pid, $rowId);
        if (!$r || $r['location'] !== 'bag' || !$r['batch_use']) {
            $res['why'] = '该物品不能批量使用！';
            return $res;
        }
        $d = ItemDb::def($r['item_id']);
        if (!$d) { $res['why'] = '物品数据不存在！'; return $res; }

        $eff = $d['use_effect'] ? json_decode($d['use_effect'], true) : array();
        if (!is_array($eff)) $eff = array();

        // ---- 使用前的硬校验（和单次使用一致） ----
        if (!$d['usable'] || (string)$d['effect_type'] === '') {
            $res['why'] = '该物品不能直接使用！';
            return $res;
        }
        if (!empty($r['locked'])) { $res['why'] = '物品已上锁，请先解锁！'; return $res; }
        if ((int)$level > 0 && (int)$level < (int)$d['level_req']) {
            $res['why'] = '等级不足，需要等级' . (int)$d['level_req'] . '级！';
            return $res;
        }
        if (!empty($eff['pick']) && self::effectIds($eff['pick'])) {
            $res['why'] = '该物品需要使用时选择，不能批量使用！';
            return $res;
        }
        $block = ItemDb::useBlockReason($pid, $d, $eff);
        if ($block !== '') { $res['why'] = $block; return $res; }

        $type = (string)$d['effect_type'];
        if (!in_array($type, self::$OK_TYPES)) {
            $res['why'] = '该物品含一次性/随机效果，不支持批量使用，请逐个使用。';
            return $res;
        }
        if ($type === 'gift' && (!empty($eff['random']) || !empty($eff['chance']) || !empty($eff['items']))) {
            $res['why'] = '该物品含随机/附赠内容，不支持批量使用，请逐个使用。';
            return $res;
        }
        if ($type === 'stat_bonus' && !self::statsTimes($eff, 1)) {
            $res['why'] = '该物品暂无使用效果！';
            return $res;
        }

        // ---- 计算有效数量 N：拥有数量、总限用、每日限用、系列限用，取最小 ----
        $qty = (int)$r['qty'];
        $capN = self::maxUsable($pid, $r, $d, $eff);

        $n = min($want, $capN);

        if ($n <= 0) {
            if ($dailyMax > 0 && ItemDb::dailyUseCount($pid, $d['id']) >= $dailyMax) {
                $res['why'] = '该物品今日已达使用上限' . $dailyMax . '次！';
            } elseif ($maxUse > 0 && ItemDb::useCount($pid, $d['id']) >= $maxUse) {
                $res['why'] = '该物品已达使用上限' . $maxUse . '次！';
            } elseif (!empty($eff['grp_max']) && ItemDb::groupUseCount($pid, (string)$eff['grp']) >= (int)$eff['grp_max']) {
                $g = isset($eff['grp_label']) ? (string)$eff['grp_label'] : (string)$eff['grp'];
                $res['why'] = '〖' . $g . '〗系列道具已达累计使用上限' . (int)$eff['grp_max'] . '次！';
            } elseif ($qty <= 0) {
                $res['why'] = '你没有' . $d['name'] . '！';
            } else {
                $res['why'] = '无法使用！';
            }
            return $res;
        }

        // ---- 一次性扣减 ----
        $after = ItemDb::consumeRow($pid, $r['id'], $n, 'use:' . $type);
        if ($after === false) {
            $res['why'] = '你没有' . $d['name'] . '！';
            return $res;
        }

        $msgs = array();
        $ok = true;

        // ---- 按“单次效果 × N”一次性结算 ----
        switch ($type) {
            case 'stat_bonus': {
                $stats = self::statsTimes($eff, $n);
                $parts = array();
                foreach ($stats as $k => $v) {
                    if (!ItemDb::addBonus($pid, $k, $v)) { $ok = false; break; }
                    $parts[] = self::attrLabel($k) . ($v > 0 ? '+' : '') . $v;
                }
                if ($ok) {
                    $msgs[] = '使用成功！永久提升' . implode(' ', $parts);
                    $res['refresh'] = true;
                }
                break;
            }
            case 'add_hp':
            case 'item_hp': {
                $x = (int)$d['effect_x'];
                if ($x <= 0) { $ok = false; $res['why'] = '该物品暂无使用效果！'; break; }
                $add = $x * $n;
                $zf = self::ztIni($pid);
                $curHp = $zf ? (int)$zf->getItem('玩家信息', '红') : 0;
                if ($zf) $zf->updItem('玩家信息', array('红' => $curHp + $add));
                if (!ItemDb::addBonus($pid, 'hp', $add)) { $ok = false; break; }
                $msgs[] = '使用了' . $d['name'] . 'x' . $n . '，HP上限+' . $add;
                $res['refresh'] = true;
                break;
            }
            case 'heal': {
                $addHp = (int)$d['effect_x'];
                $addMp = (int)$d['effect_y'];
                if (!empty($eff['hp_pct']) || !empty($eff['mp_pct'])) {
                    $zt = self::ztIni($pid, 'ztt.ini');
                    $mxHp = $zt ? (float)$zt->getItem('玩家信息', '血') : 0;
                    $mxMp = $zt ? (float)$zt->getItem('玩家信息', '蓝') : 0;
                    if ((!empty($eff['hp_pct']) && $mxHp <= 0) || (!empty($eff['mp_pct']) && $mxMp <= 0)) {
                        $ok = false;
                        $res['why'] = '请先打开一次状态页，再使用' . $d['name'] . '！';
                        break;
                    }
                    if (!empty($eff['hp_pct'])) $addHp += (int)floor($mxHp * (int)$eff['hp_pct'] / 100);
                    if (!empty($eff['mp_pct'])) $addMp += (int)floor($mxMp * (int)$eff['mp_pct'] / 100);
                }
                $hpTotal = $addHp * $n;
                $mpTotal = $addMp * $n;
                $zf = self::ztIni($pid);
                if ($zf) {
                    $zf->updItem('玩家信息', array(
                        '红' => (int)$zf->getItem('玩家信息', '红') + $hpTotal,
                        '蓝' => (int)$zf->getItem('玩家信息', '蓝') + $mpTotal,
                    ));
                }
                $hl = array();
                if ($hpTotal > 0) $hl[] = 'hp+' . $hpTotal;
                if ($mpTotal > 0) $hl[] = 'mp+' . $mpTotal;
                $msgs[] = '使用了' . $d['name'] . 'x' . $n . ($hl ? '，恢复' . implode(' ', $hl) : '');
                $res['refresh'] = true;
                break;
            }
            case 'sw_bonus': { // 084：夫妻声望卷类，单次 effect_value × N 一次入库
                $per = (int)$d['effect_value'];
                if ($per <= 0) { $ok = false; $res['why'] = '该物品暂无使用效果！'; break; }
                class_exists('CouplePrestige');
                $total = $per * $n;
                if (!CouplePrestige::add($pid, $total)) { $ok = false; $res['why'] = '发放夫妻声望失败，请稍后再试！'; break; }
                $msgs[] = '失去' . $d['name'] . 'x' . $n;
                $msgs[] = '获得' . $total . '夫妻声望！！';
                break;
            }
            case 'hunyuan_bless': {
                class_exists('HunyuanBless');
                $mins = HunyuanBless::apply($pid, $n);
                if ($mins <= 0) { $ok = false; $res['why'] = '使用失败，请稍后再试！'; break; }
                $msgs[] = HunyuanBless::useMessage($mins, $n);
                break;
            }
            case 'ruyi_privilege': {
                class_exists('FuliActive');
                $days = (int)$d['effect_x'];
                if ($days < 1) $days = 28;
                FuliActive::grantRuyi($pid, $days * $n);
                $msgs[] = '使用了' . $d['name'] . 'x' . $n . '，获得' . ($days * $n) . '天如意特权祝福。';
                $left = FuliActive::ruyiLeftText($pid);
                if ($left !== '') $msgs[] = '祝福剩余：' . $left;
                break;
            }
            case 'title': {
                class_exists('TitleDb');
                $tid = (int)$d['effect_value'];
                $td = TitleDb::def($tid);
                if (!$td) { $ok = false; $res['why'] = '称号不存在！'; break; }
                if (empty($td['upgradeable']) && ($n > 1 || TitleDb::level($pid, $tid) > 0)) {
                    $ok = false;
                    $res['why'] = '你已拥有称号[' . $td['name'] . ']，不能重复使用！';
                    break;
                }
                $lv = TitleDb::grantTimes($pid, $tid, $n);
                if ($lv <= 0) { $ok = false; $res['why'] = '称号发放失败，请稍后再试！'; break; }
                $attr = isset($td['attr']) ? (string)$td['attr'] : 'hp';
                $label = isset(TitleDb::$ATTR_NAME[$attr]) ? TitleDb::$ATTR_NAME[$attr] : '生命';
                $msgs[] = '使用成功！获得称号' . TitleDb::html($td, $lv);
                $msgs[] = $label . '+' . ((int)$td['per_use'] * $n);
                $res['refresh'] = true;
                break;
            }
            case 'bag_capacity': {
                $add = (int)$d['effect_x'];
                if ($add <= 0) { $ok = false; $res['why'] = '该物品暂无使用效果！'; break; }
                if (!PlayerDb::addBagCapacity($pid, $add * $n)) { $ok = false; $res['why'] = '背包容量增加失败，请稍后重试！'; break; }
                $msgs[] = '使用了' . $d['name'] . 'x' . $n . '，背包容量+' . ($add * $n);
                break;
            }
            case 'gift': {
                $lines = array('失去' . $d['name'] . 'x' . $n);
                $stats = array();
                if (!empty($eff['stats'])) $stats = self::statsTimes($eff['stats'], $n);
                if ($stats) {
                    $parts = array();
                    foreach ($stats as $k => $v) {
                        if (!ItemDb::addBonus($pid, $k, $v)) { $ok = false; break; }
                        $parts[] = self::attrLabel($k) . ($v > 0 ? '+' : '') . $v;
                    }
                    if ($ok) { $res['refresh'] = true; $lines[] = '永久提升' . implode(' ', $parts); }
                }
                if ($ok && !empty($eff['silver'])) {
                    // 每次单独掷点数，再一次性入账（区间型如「最少-最多」也按 N 次掷）
                    // 32 位 PHP 下 5亿×100 会溢出，这里固定值用 bcmath 一次乘，区间值用 bcadd 累加。
                    $raw = trim((string)$eff['silver']);
                    if (preg_match('/^\d+$/', $raw)) {
                        $total = function_exists('bcmul') ? bcmul($raw, (string)$n, 0) : sprintf('%.0f', (float)$raw * $n);
                    } else {
                        $total = '0';
                        for ($i = 0; $i < $n; $i++) {
                            $one = (string)self::roll($raw);
                            $total = function_exists('bcadd') ? bcadd($total, $one, 0) : sprintf('%.0f', (float)$total + (float)$one);
                        }
                    }
                    if ((float)$total > 0 && PlayerDb::addSilver($pid, $total)) $lines[] = '银两+' . $total;
                    elseif ((float)$total > 0) { $ok = false; }
                }
                if ($ok && !empty($eff['exp'])) {
                    if (!empty($eff['exp_free'])) {
                        // 详情没写「一次最多升1级」：经验全额计入，可连续升级
                        $per = (int)self::roll($eff['exp']);
                        $total = $per * $n;
                        $up = PlayerDb::addExp($pid, $total, 0, false);
                        if ($up === false) { $ok = false; $lines[] = '经验发放失败：角色数据库记录不存在或写入失败。'; }
                        else {
                            $lines[] = '经验+' . $total;
                            if ($up) $lines[] = '升级了，你目前为' . $up . '级！';
                        }
                    } else {
                        // 详情写明「一次最多升1级」：N 次使用各升一级，但只在最后写一次库
                        $per = (int)self::roll($eff['exp']);
                        $up = PlayerDb::addExpRepeated($pid, $per, $n);
                        if ($up === false) { $ok = false; $lines[] = '经验发放失败：角色数据库记录不存在或写入失败。'; }
                        else {
                            $lines[] = '经验+' . ($per * $n);
                            if ($up) $lines[] = '升级了，你目前为' . $up . '级！';
                        }
                    }
                }
                if ($ok && !empty($eff['ruyi_points'])) {
                    class_exists('RuyiDb');
                    RuyiDb::addPoints($pid, (int)$eff['ruyi_points'] * $n);
                    $lines[] = '如意积分+' . ((int)$eff['ruyi_points'] * $n);
                }
                if ($ok && !empty($eff['daily_amount'])) {
                    class_exists('RuyiDb');
                    RuyiDb::addDailyQuota($pid, (int)$eff['daily_amount'] * $n);
                }
                $msgs = $lines;
                break;
            }
        }

        if (!$ok) {
            // 效果没写成功：把物品退回去，保证玩家不白白损失
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $d['id'], $n, 'use_refund');
            $res['n'] = 0;
            if ($res['why'] === '') $res['why'] = '使用失败，物品已退回！';
            return $res;
        }

        // ---- 次数只记一次（总数 / 系列 / 每日） ----
        if (!empty($d['max_use']) || $type === 'stat_bonus' || $type === 'add_hp') {
            ItemDb::addBonus($pid, 'use_' . (int)$d['id'], $n);
        }
        if (!empty($eff['grp'])) {
            ItemDb::addGroupUse($pid, (string)$eff['grp'], $n);
        }
        if (!empty($d['daily_max']) && (int)$d['daily_max'] > 0) {
            ItemDb::addDailyUse($pid, $d['id'], $n);
        }

        $res['ok'] = true;
        $res['n'] = $n;
        $res['msgs'] = $msgs;
        if ($n < $want) {
            $res['msgs'][] = '（申请' . $want . '个，按上限实际使用' . $n . '个）';
        }
        return $res;
    }

    /**
     * 本次最多能用几个：拥有数量 × 总限用剩余 × 每日剩余 × 系列剩余，取最小。
     * 页面（选数量那页）也可以直接调它来显示“最多可选几个”。
     */
    public static function maxUsable($pid, $r, $d, $eff = null)
    {
        if ($eff === null) {
            $eff = $d['use_effect'] ? json_decode($d['use_effect'], true) : array();
            if (!is_array($eff)) $eff = array();
        }
        $cap = (int)$r['qty'];
        $maxUse = isset($d['max_use']) ? (int)$d['max_use'] : 0;
        $dailyMax = isset($d['daily_max']) ? (int)$d['daily_max'] : 0;
        if ($maxUse > 0) $cap = min($cap, max(0, $maxUse - ItemDb::useCount((int)$pid, (int)$d['id'])));
        if ($dailyMax > 0) $cap = min($cap, max(0, $dailyMax - ItemDb::dailyUseCount((int)$pid, (int)$d['id'])));
        if (!empty($eff['grp'])) {
            $gn = (string)$eff['grp'];
            if (!empty($eff['grp_max'])) $cap = min($cap, max(0, (int)$eff['grp_max'] - ItemDb::groupUseCount((int)$pid, $gn)));
            if (!empty($eff['grp_daily'])) $cap = min($cap, max(0, (int)$eff['grp_daily'] - ItemDb::groupDailyCount((int)$pid, $gn)));
        }
        return $cap > 0 ? $cap : 0;
    }

    /** 拿 zt.ini / ztt.ini（需要 iniFile 类，模板里通常已加载） */
    private static function ztIni($pid, $file = 'zt.ini')
    {
        if (!class_exists('iniFile', false)) {
            $p = dirname(__DIR__, 2) . '/src/Game/Runtime/iniclass.php';
            if (is_file($p)) require_once $p;
        }
        if (!class_exists('iniFile', false)) return null;
        return new iniFile('ache/' . (int)$pid . '/' . $file);
    }

    /** use_effect 里 pick/random 的 id 列表（"11,12" 或 "11-13"） */
    private static function effectIds($v)
    {
        $out = array();
        foreach (array_filter(explode(',', (string)$v)) as $part) {
            $part = trim($part);
            if (strpos($part, '-') !== false) {
                $a = explode('-', $part);
                $x = (int)$a[0]; $y = isset($a[1]) ? (int)$a[1] : $x;
                if ($x > $y) { $t = $x; $x = $y; $y = $t; }
                for ($i = $x; $i <= $y; $i++) if ($i > 0) $out[] = $i;
            } elseif ((int)$part > 0) {
                $out[] = (int)$part;
            }
        }
        return $out;
    }
}
