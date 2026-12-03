<?php
/**
 * 如意回馈系统核心数据类
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php'; // 领奖励发物品必须用到

class RuyiDb
{
    // --- 1. 西游币 ---
    public static function getXiyouCoin($pid) {
        return (int)PlayerDb::get($pid, 'xiyou_coin', '0');
    }
    public static function addXiyouCoin($pid, $amount) {
        $current = self::getXiyouCoin($pid);
        $new = $current + (int)$amount;
        if ($new < 0) $new = 0; 
        PlayerDb::set($pid, 'xiyou_coin', (string)$new);
        return $new;
    }

    // --- 2. 如意积分 ---
    public static function getPoints($pid) {
        return (int)PlayerDb::get($pid, 'ruyi_points', '0');
    }
    public static function addPoints($pid, $amount) {
        $current = self::getPoints($pid);
        $new = $current + (int)$amount;
        if ($new < 0) $new = 0;
        PlayerDb::set($pid, 'ruyi_points', (string)$new);
        return $new;
    }

    // --- 3. 每日开箱额度（每日消费统计，按北京时间日期重置） ---
    public static function today() {
        $dt = new DateTime('now', new DateTimeZone('Asia/Shanghai'));
        return $dt->format('Y-m-d');
    }

    public static function addDailyQuota($pid, $amount) {
        $today = self::today();
        $lastDate = PlayerDb::get($pid, 'daily_box_date', '');
        $currentQuota = (int)PlayerDb::get($pid, 'daily_box_quota', '0');
        
        if ($lastDate != $today) {
            PlayerDb::set($pid, 'daily_box_date', $today);
            PlayerDb::set($pid, 'daily_box_quota', (string)(int)$amount);
            PlayerDb::set($pid, 'daily_box_claimed', ''); 
            return (int)$amount;
        } else {
            $newQuota = $currentQuota + (int)$amount;
            PlayerDb::set($pid, 'daily_box_quota', (string)$newQuota);
            return $newQuota;
        }
    }

    public static function getDailyQuota($pid) {
        $today = self::today();
        $lastDate = PlayerDb::get($pid, 'daily_box_date', '');
        if ($lastDate != $today) return 0;
        return (int)PlayerDb::get($pid, 'daily_box_quota', '0');
    }

    public static function hasClaimedBoxReward($pid, $need) {
        $claimedStr = PlayerDb::get($pid, 'daily_box_claimed', '');
        $claimedArr = $claimedStr === '' ? array() : explode(',', $claimedStr);
        return in_array((string)$need, $claimedArr);
    }

    // 领取开箱档位奖励
    public static function claimBoxReward($pid, $need) {
        $need = (int)$need;
        $today = self::today();
        $lastDate = PlayerDb::get($pid, 'daily_box_date', '');
        
        if ($lastDate != $today) return "你今天还没有开过宝箱，无法领取哦！";
        
        $currentQuota = self::getDailyQuota($pid);
        if ($currentQuota < $need) return "领取失败：今日开箱额度为{$currentQuota}，还差" . ($need - $currentQuota) . "才能领取！";
        
        if (self::hasClaimedBoxReward($pid, $need)) return "领取失败：你已经领取过该档位奖励了！";

        // 记录已领取
        $claimedStr = PlayerDb::get($pid, 'daily_box_claimed', '');
        $claimedArr = $claimedStr === '' ? array() : explode(',', $claimedStr);
        $claimedArr[] = (string)$need;
        PlayerDb::set($pid, 'daily_box_claimed', implode(',', $claimedArr));

        // 真实发奖 (你需要把下面的 ID 换成你数据库真实物品ID)
        // 物品 id 对照玄武门参考服档位（限时加赠也一并发放）
        $rewards = array(
            50    => array('items' => array(9322=>100, 10034=>2, 9307=>88, 10052=>1)),
            100   => array('items' => array(9322=>200, 10055=>2, 10034=>5, 10052=>3)),
            200   => array('items' => array(9322=>450, 10034=>12, 10052=>10)),
            500   => array('items' => array(9322=>1300, 10034=>35, 10052=>45)),
            1000  => array('items' => array(9322=>2500, 10034=>80, 10052=>150)),
            2000  => array('items' => array(9322=>5000, 10034=>180, 10054=>1, 10052=>500)),
            5000  => array('items' => array(9322=>18000, 10044=>2, 10034=>500, 10054=>3, 10052=>1800)),
            10000 => array('items' => array(9322=>50000, 10044=>5, 10045=>10, 10054=>9, 10052=>6000))
        );

        if (!isset($rewards[$need])) return "参数错误：找不到该档位的奖励配置！";
        
        $msg = array("【领取成功】你获得了：");
        foreach ($rewards[$need]['items'] as $itemId => $qty) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$itemId, (int)$qty, 'daily_box_reward', 'box_' . $need);
            $d = ItemDb::def((int)$itemId);
            $msg[] = "得到" . $d['name'] . "x" . $qty;
        }
        return implode("<br/>", $msg);
    }
    /* ---------------- 4. 如意 VIP 等级 ---------------- */
public static function getVipLevel($pid) {
    // 显示/特权用的如意等级：只按回馈中心已领取的最高一档算（领了礼包才有对应 VIP），
    // 积分够了但没领不算。与旧字段 ruyi_vip_lv（旧领取流程/GM 设定）取较大值。
    $fromKv = (int)PlayerDb::get($pid, 'ruyi_vip_lv', '0');
    $claimed = self::claimedTiers($pid);
    $fromClaim = 0;
    foreach ($claimed as $lv => $one) {
        if ((int)$lv > $fromClaim) $fromClaim = (int)$lv;
    }
    return ($fromClaim > $fromKv) ? $fromClaim : $fromKv;
}

/** 按当前积分可达到的档位（只用于判断能不能领取某档回馈礼包） */
public static function getPointsLevel($pid) {
    $pts = self::getPoints($pid);
    for ($i = 22; $i >= 1; $i--) {
        if ($pts >= self::needPoints($i)) return $i;
    }
    return 0;
}

/* ---------------- 5. 查 VIP 配置 (备用) ---------------- */
public static function getDef($level) {
    $sql = "SELECT * FROM ruyi_def WHERE level=?";
    $st = ItemDb::conn()->prepare($sql);
    $st->bind_param('i', $level);
    $st->execute();
    $r = $st->get_result()->fetch_assoc();
    $st->close();
    return $r;
}
// 获取所有档位配置
public static function getAllDefs() {
    $sql = "SELECT * FROM ruyi_def ORDER BY level ASC";
    $st = ItemDb::conn()->prepare($sql);
    $st->execute(); 
    $res = $st->get_result(); 
    $o = $res ? $res->fetch_all(MYSQLI_ASSOC) : array(); 
    $st->close();
    return $o;
}

/**
 * 核心领取逻辑 (如意VIP等级回馈 - 门槛制)
 * @param int $pid 玩家ID
 * @param int $level 领取的等级档位 (比如12)
 * @return string|bool 成功返回true，失败返回错误文字
 */
public static function claim($pid, $level)
{
    $pid = (int)$pid;
    $level = (int)$level;

    // 1. 获取当前配置
    $d = self::getDef($level);
    if (!$d) return "参数错误：没有这个档位！";

    // 2. 获取玩家当前状态
    $currentVip = self::getVipLevel($pid);
    $currentPoints = self::getPoints($pid);

    // 3. 顺序校验 (只能从前往后一级一级领，不能跳级)
    if ($level != $currentVip + 1) {
        return "领取失败：请先领取前置等级的奖励！(您当前VIP{$currentVip})";
    }

    // 4. 门槛校验 (积分达标即可)
    if ($currentPoints < $d['need_points']) {
        return "领取失败：如意积分不足！需要{$d['need_points']}点，您只有{$currentPoints}点。";
    }

    // 【注意】门槛制不需要扣除积分！所以这里把扣积分的代码删掉了！

    // 5. 修改VIP等级并保存 (记录你已经领到了这一级)
    PlayerDb::set($pid, 'ruyi_vip_lv', (string)$level);

    // 6. 真实发放奖励
    $reward_msg = array();
    $reward_msg[] = "恭喜你成功领取了VIP" . $level . "特权奖励！";

    // 发银两
    if (isset($d['reward_silver']) && $d['reward_silver'] > 0) {
        PlayerDb::addSilver($pid, $d['reward_silver']);
        $reward_msg[] = "银两+" . $d['reward_silver'];
    }

    // 发物品
    if (isset($d['reward_item']) && $d['reward_item'] > 0) {
        $qty = isset($d['reward_item_qty']) ? (int)$d['reward_item_qty'] : 1;
        if (\Hxxy\Player\BagService::kai()->legacyGive($pid, $d['reward_item'], $qty, 'ruyi_vip', 'vip_' . $level)) {
            $item = ItemDb::def($d['reward_item']);
            $reward_msg[] = "得到" . $item['name'] . "x" . $qty;
        }
    }
    
    // 如果有返积分、西游币等，可以继续在这里加...
    
    // 返回成功信息给前端
    return implode("<br/>", $reward_msg);
}

    /* ---------------- 6. 档位积分门槛（与参考服列表一致） ---------------- */
    public static function needPoints($level)
    {
        $level = (int)$level;
        $map = array(
            1 => 150, 2 => 500, 3 => 1000, 4 => 2300, 5 => 5000,
            6 => 10000, 7 => 20000, 8 => 30000, 9 => 50000, 10 => 80000,
            11 => 130000, 12 => 200000, 13 => 300000, 14 => 400000, 15 => 500000,
            16 => 600000, 17 => 700000, 18 => 800000, 19 => 900000, 20 => 1000000,
            21 => 1100000, 22 => 1200000
        );
        if (isset($map[$level])) return $map[$level];
        $d = self::getDef($level);
        if ($d && isset($d['need_points'])) return (int)$d['need_points'];
        return 0;
    }

    /* ---------------- 7. 每月回馈礼包（按截图核对：物品公式 + 银两 n²×3亿） ----------------
     * 物品数量（n=如意等级）：
     *   【1万修炼经验卷轴】n²、【一万夫妻声望卷轴】n³、【1万法宝经验卷轴】n²、
     *   【幸运秘药】n、【魔化石】n²、【万能果】n³、〖醉子鸡〗2n、
     *   〖锻造的兵器宝石箱〗n、〖锻造的防具宝石箱〗n、【强化精魄】n、
     *   【万能仙果】3n、〖极品仓库扩容卷〗n、〖站岗符〗n²
     * 银两 = n² × 300000000（踏凌霄 n=3、情人谷 n=8、如意21、花果山 VIP20 四张领取图均对得上）
     * 括号按踏凌霄截图像素：实心【】 / 空心〖〗。
     */
    public static function monthlyItemIds()
    {
        // 已有：万能果35、魔化石36、强化精魄9301、万能仙果9317；其余见 054 SQL（10070 起）
        return array(
            'xl' => 10070,   // 【1万修炼经验卷轴】
            'fq' => 10071,   // 【一万夫妻声望卷轴】
            'fb' => 10072,   // 【1万法宝经验卷轴】
            'xy' => 10073,   // 【幸运秘药】
            'mh' => 36,      // 【魔化石】
            'wng' => 35,     // 【万能果】
            'zzj' => 10074,  // 〖醉子鸡〗
            'bq' => 10075,   // 〖锻造的兵器宝石箱〗
            'fj' => 10076,   // 〖锻造的防具宝石箱〗
            'qh' => 9301,    // 【强化精魄】
            'wxg' => 9317,   // 【万能仙果】
            'ck' => 10077,   // 〖极品仓库扩容卷〗
            'zg' => 10078,   // 〖站岗符〗
            'sd' => 10079,   // 【副本扫荡令】
            'xf' => 10080    // 【夫妻心法升级券】（名称取自页面，括号未在领取图中见到）
        );
    }

    public static function monthlyPack($level)
    {
        $n = (int)$level;
        if ($n < 1) return null;
        $n2 = $n * $n;
        $n3 = $n2 * $n;
        $ids = self::monthlyItemIds();
        $rows = array(
            array($ids['xl'], '【1万修炼经验卷轴】', $n2),
            array($ids['fq'], '【一万夫妻声望卷轴】', $n3),
            array($ids['fb'], '【1万法宝经验卷轴】', $n2),
            array($ids['xy'], '【幸运秘药】', $n),
            array($ids['mh'], '【魔化石】', $n2),
            array($ids['wng'], '【万能果】', $n3),
            array($ids['zzj'], '〖醉子鸡〗', 2 * $n),
            array($ids['bq'], '〖锻造的兵器宝石箱〗', $n),
            array($ids['fj'], '〖锻造的防具宝石箱〗', $n),
            array($ids['qh'], '【强化精魄】', $n),
            array($ids['wxg'], '【万能仙果】', 3 * $n),
            array($ids['ck'], '〖极品仓库扩容卷〗', $n),
            array($ids['zg'], '〖站岗符〗', $n2)
        );
        $items = array();
        for ($i = 0; $i < count($rows); $i++) {
            $items[] = array('id' => (int)$rows[$i][0], 'name' => $rows[$i][1], 'qty' => (int)$rows[$i][2]);
        }
        return array(
            'level' => $n,
            'silver' => sprintf('%.0f', $n2 * 300000000.0),
            'items' => $items
        );
    }

    /** 按参考领取结果的文案：银两+N / 得到名称xN（不带空格） */
    public static function formatPack($pack)
    {
        if (!$pack) return '';
        $lines = array();
        $lines[] = '银两+' . $pack['silver'];
        for ($i = 0; $i < count($pack['items']); $i++) {
            $it = $pack['items'][$i];
            $lines[] = '得到' . $it['name'] . 'x' . (int)$it['qty'];
        }
        return implode("<br/>", $lines);
    }

    public static function thisMonth()
    {
        $dt = new DateTime('now', new DateTimeZone('Asia/Shanghai'));
        return $dt->format('Y-m');
    }

    public static function givePack($pid, $pack, $reason, $op)
    {
        $pid = (int)$pid;
        if (!$pack) return '没有可发放的礼包。';
        if ($pack['silver'] !== '' && $pack['silver'] !== '0' && (string)$pack['silver'] !== '0') {
            PlayerDb::addSilver($pid, $pack['silver']);
        }
        for ($i = 0; $i < count($pack['items']); $i++) {
            $it = $pack['items'][$i];
            \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$it['id'], (int)$it['qty'], $reason, $op);
        }
        return self::formatPack($pack);
    }

    /** 每月回馈：按当前如意等级发一次（北京时间自然月） */
    public static function claimMonthly($pid)
    {
        $pid = (int)$pid;
        $lv = self::getVipLevel($pid);
        if ($lv < 1) {
            return '领取失败：你还不是如意用户，请先由上往下依次领取回馈。';
        }
        $month = self::thisMonth();
        $last = (string)PlayerDb::get($pid, 'ruyi_month_claim', '');
        if ($last === $month) {
            return '本月已经领取过如意每月回馈了。';
        }
        $pack = self::monthlyPack($lv);
        $msg = self::givePack($pid, $pack, 'ruyi_monthly', 'month_' . $month);
        PlayerDb::set($pid, 'ruyi_month_claim', $month);
        return $msg;
    }

    public static function hasMonthlyClaimed($pid)
    {
        return (string)PlayerDb::get($pid, 'ruyi_month_claim', '') === self::thisMonth();
    }

    /** 每日【副本扫荡令】：数量 = 如意等级 × 5 */
    public static function claimSweep($pid)
    {
        $pid = (int)$pid;
        $lv = self::getVipLevel($pid);
        if ($lv < 1) {
            return '领取失败：你还不是如意用户。';
        }
        $today = self::today();
        if ((string)PlayerDb::get($pid, 'ruyi_daily_sweep', '') === $today) {
            return '今日已经领取过【副本扫荡令】了。';
        }
        $ids = self::monthlyItemIds();
        $qty = $lv * 5;
        \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$ids['sd'], $qty, 'ruyi_sweep', 'sweep_' . $today);
        PlayerDb::set($pid, 'ruyi_daily_sweep', $today);
        return '得到【副本扫荡令】x' . $qty;
    }

    /**
     * 每日夫妻声望 / 心法升级券：流程和每日一次已接入，
     * 但参考号上不能点领取，具体数量未记录到，故暂不发放，以免写错。
     */
    public static function dailyFameStatus($pid)
    {
        $claimed = ((string)PlayerDb::get($pid, 'ruyi_daily_fame', '') === self::today());
        return array('claimed' => $claimed, 'qty_known' => false);
    }

    public static function dailyXinfaStatus($pid)
    {
        $claimed = ((string)PlayerDb::get($pid, 'ruyi_daily_xinfa', '') === self::today());
        return array('claimed' => $claimed, 'qty_known' => false);
    }

    /* ---------------- 8. 每页物品属性数量（如意5以上，1-100） ---------------- */
    public static function getPageSize($pid)
    {
        $n = (int)PlayerDb::get($pid, 'ruyi_page_size', '0');
        if ($n >= 1 && $n <= 100) return $n;
        return 0;
    }

    public static function setPageSize($pid, $n)
    {
        $pid = (int)$pid;
        $n = (int)$n;
        if (self::getVipLevel($pid) < 5) {
            return '此功能为如意5以上专享。';
        }
        if ($n < 1 || $n > 100) {
            return '请输入1-100之间的数量';
        }
        PlayerDb::set($pid, 'ruyi_page_size', (string)$n);
        return true;
    }

    public static function vipImg($level)
    {
        require_once __DIR__ . '/VipIcon.php';
        return VipIcon::src($level);
    }


    /* ---------------- 9. 1-22 档一次性回馈（与每月领取记录分开） ---------------- */
    public static function claimedTiers($pid)
    {
        $s = (string)PlayerDb::get($pid, 'ruyi_tier_claimed', '');
        $o = array();
        if ($s === '') return $o;
        $parts = explode(',', $s);
        for ($i = 0; $i < count($parts); $i++) {
            $n = (int)$parts[$i];
            if ($n >= 1 && $n <= 22) $o[$n] = 1;
        }
        return $o;
    }

    public static function hasTierClaimed($pid, $level)
    {
        $c = self::claimedTiers($pid);
        return isset($c[(int)$level]);
    }

    public static function markTierClaimed($pid, $level)
    {
        $c = self::claimedTiers($pid);
        $c[(int)$level] = 1;
        $keys = array_keys($c);
        sort($keys, SORT_NUMERIC);
        PlayerDb::set($pid, 'ruyi_tier_claimed', implode(',', $keys));
    }

    /* ---------------- 10. VIP 等级礼包（1-22 档，与每月回馈完全分开） ----------------
     * 1-22 档内容均来自参考服预览页原文（只点开看、未点确认领取、未发奖）。
     * 括号按原文保留：同一名称出现〖〗和【】时，按两件不同物品发放。
     */
    public static function vipItemIds()
    {
        return array(
            'zzfh' => 9201,   // 〖至尊大富豪〗
            'fjzh' => 10045,  // 【冠军防具宝石召唤箱】
            'wqzh' => 10044,  // 【冠军武器宝石召唤箱】
            'bj8'  => 9309,   // 〖八级魔化五爪金龙召唤箱〗
            'lgxy' => 9314,   // 〖灵气固元心法〗
            'hzjl' => 10081,  // 【皇者如意精灵】
            'dwjl' => 10082,  // 【帝王如意精灵】（参考页写作【帝,王如意精灵】，按帝王收录）
            'zcjb' => 10083,  // 〖招财进宝〗
            'ahyr' => 10084,  // 暗黑妖娆女神召唤卡（参考原文无括号）
            'xhd'  => 10085,  // 〖玄魂丹〗
            'sls'  => 9308,   // 〖圣灵石〗
            'gzsz' => 10086,  // 〖怪物重伤致命卡〗
            'lrs'  => 10087,  // 【老人参】（宝宝）
            'ht'   => 10088,  // 〖河图〗
            'swyb' => 10089,  // 〖十万亿银两包〗
            'cjfh' => 10090,  // 〖超级大富豪〗
            'yjtx' => 10091,  // 【异界天心宝石召唤箱】
            // 以下为 1-10 档新增或复用
            'jcfj_s' => 10092, // 【加持的防具宝石箱】
            'jcfj_h' => 10055, // 〖加持的防具宝石箱〗（052 已有）
            'xjf'    => 205,   // 〖小积分丹〗
            'bmw'    => 200,   // 【保命丸】
            'wng'    => 35,    // 【万能果】
            'dzfj_s' => 10093, // 【锻造的防具宝石箱】
            'dzfj_h' => 10076, // 〖锻造的防具宝石箱〗（054 已有）
            'xfh_h'  => 9204,  // 〖小富豪〗
            'xfh_s'  => 10094, // 【小富豪】
            'fh_h'   => 9203,  // 〖富豪〗
            'fh_s'   => 10095, // 【富豪】
            'dfh_s'  => 10096, // 【大富豪】
            'zzfh_s' => 10097, // 【至尊大富豪】（与 9201 〖至尊大富豪〗分开）
            'swql'   => 9319,  // 〖三万夫妻声望卷轴〗
            'mh'     => 36,    // 【魔化石】
            'jcbq'   => 10098, // 〖加持的兵器宝石箱〗
            'cjlx'   => 9318,  // 〖超级修炼仙丹大礼包〗
            'zjf'    => 10099, // 〖中积分丹〗
            'wyb5'   => 10100, // 〖5亿银两包〗
            'cjry'   => 10101, // 【超级如意精灵】
            'cygg'   => 10102, // 〖财源滚滚〗
            'cqfj'   => 10051  // 【财气防具宝石召唤箱】（052 已有）
        );
    }

    /** 构造物品行 */
    private static function vipRow($id, $name, $qty, $hidden = false)
    {
        $row = array('id' => (int)$id, 'name' => $name, 'qty' => (int)$qty);
        if ($hidden) {
            $row['hidden'] = 1;
        }
        return $row;
    }

    /**
     * VIP 等级礼包（1-22 均有内容）。silver 用字符串，避免大数字溢出。
     */
    public static function vipPack($level)
    {
        $lv = (int)$level;
        $ids = self::vipItemIds();
        $defs = array(
            1 => array('100000000', 0, array(
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 1),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 15),
                self::vipRow($ids['bmw'], '【保命丸】', 10),
                self::vipRow($ids['wng'], '【万能果】', 888)
            ), '回馈积分达到150点才能领取，成为回馈VIP1！回馈礼包包括1亿银两，【加持的防具宝石箱】x1，〖小积分丹〗x15，【保命丸】x10，【万能果】x888！'),
            2 => array('500000000', 0, array(
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 3),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 85),
                self::vipRow($ids['bmw'], '【保命丸】', 30),
                self::vipRow($ids['wng'], '【万能果】', 1888),
                self::vipRow($ids['dzfj_s'], '【锻造的防具宝石箱】', 1)
            ), '回馈积分达到500点才能领取，成为回馈VIP2！回馈礼包包括5亿银两，【加持的防具宝石箱】x3，〖小积分丹〗x85，【保命丸】x30，【万能果】x1888，【锻造的防具宝石箱】！'),
            3 => array('1500000000', 0, array(
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 10),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 125),
                self::vipRow($ids['bmw'], '【保命丸】', 50),
                self::vipRow($ids['wng'], '【万能果】', 3888),
                self::vipRow($ids['xfh_h'], '〖小富豪〗', 1),
                self::vipRow($ids['dzfj_s'], '【锻造的防具宝石箱】', 3)
            ), '回馈积分达到1000点才能领取，成为回馈VIP3！回馈礼包包括15亿银两，【加持的防具宝石箱】x10，〖小积分丹〗x125，【保命丸】x50，【万能果】x3888，〖小富豪〗x1，【锻造的防具宝石箱】x3！'),
            4 => array('5000000000', 0, array(
                self::vipRow($ids['jcfj_h'], '〖加持的防具宝石箱〗', 15),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 300),
                self::vipRow($ids['bmw'], '【保命丸】', 100),
                self::vipRow($ids['wng'], '【万能果】', 1888),
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 20),
                self::vipRow($ids['xfh_h'], '〖小富豪〗', 2),
                self::vipRow($ids['fh_h'], '〖富豪〗', 1)
            ), '回馈积分达到2300点才能领取，成为回馈VIP4！回馈礼包包括50亿银两，〖加持的防具宝石箱〗x15，〖小积分丹〗x300，【保命丸】x100，【万能果】x1888，【加持的防具宝石箱】x20，〖小富豪〗x2，〖富豪〗x1！'),
            5 => array('10000000000', 0, array(
                self::vipRow($ids['jcfj_h'], '〖加持的防具宝石箱〗', 20),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 400),
                self::vipRow($ids['swql'], '〖三万夫妻声望卷轴〗', 10),
                self::vipRow($ids['mh'], '【魔化石】', 30),
                self::vipRow($ids['bmw'], '【保命丸】', 100),
                self::vipRow($ids['wng'], '【万能果】', 18888),
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 23),
                self::vipRow($ids['xfh_s'], '【小富豪】', 3),
                self::vipRow($ids['fh_s'], '【富豪】', 2),
                self::vipRow($ids['dfh_s'], '【大富豪】', 1)
            ), '回馈积分达到5000点才能领取，成为回馈VIP5！回馈礼包包括100亿银两，〖加持的防具宝石箱〗x20，〖小积分丹〗x400，〖三万夫妻声望卷轴〗x10，【魔化石】x30，【保命丸】x100，【万能果】x18888，【加持的防具宝石箱】x23，【小富豪】x3，【富豪】x2，【大富豪】x1！'),
            6 => array('30000000000', 200000, array(
                self::vipRow($ids['jcfj_h'], '〖加持的防具宝石箱〗', 30),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 855),
                self::vipRow($ids['swql'], '〖三万夫妻声望卷轴〗', 50),
                self::vipRow($ids['mh'], '【魔化石】', 100),
                self::vipRow($ids['bmw'], '【保命丸】', 300),
                self::vipRow($ids['wng'], '【万能果】', 28888),
                self::vipRow($ids['jcfj_s'], '【加持的防具宝石箱】', 12),
                self::vipRow($ids['xfh_s'], '【小富豪】', 5),
                self::vipRow($ids['fh_s'], '【富豪】', 3),
                self::vipRow($ids['dfh_s'], '【大富豪】', 2)
            ), '回馈积分达到10000点才能领取，成为回馈VIP6！回馈礼包包括300亿银两，〖加持的防具宝石箱〗x30，〖小积分丹〗x855，〖三万夫妻声望卷轴〗x50，【魔化石】x100，【保命丸】x300，【万能果】x28888，【加持的防具宝石箱】x12，【小富豪】x5，【富豪】x3，【大富豪】x2，20万点生命属性永久加成'),
            7 => array('100000000000', 500000, array(
                self::vipRow($ids['jcfj_h'], '〖加持的防具宝石箱〗', 80),
                self::vipRow($ids['jcbq'], '〖加持的兵器宝石箱〗', 30),
                self::vipRow($ids['xjf'], '〖小积分丹〗', 1855),
                self::vipRow($ids['swql'], '〖三万夫妻声望卷轴〗', 150),
                self::vipRow($ids['mh'], '【魔化石】', 300),
                self::vipRow($ids['bmw'], '【保命丸】', 500),
                self::vipRow($ids['wng'], '【万能果】', 38888),
                self::vipRow($ids['dzfj_s'], '【锻造的防具宝石箱】', 18),
                self::vipRow($ids['xfh_s'], '【小富豪】', 7),
                self::vipRow($ids['fh_s'], '【富豪】', 5),
                self::vipRow($ids['dfh_s'], '【大富豪】', 4),
                self::vipRow($ids['zzfh_s'], '【至尊大富豪】', 1)
            ), '回馈积分达到20000点才能领取，成为回馈VIP7！回馈礼包包括1000亿银两，〖加持的防具宝石箱〗x80，〖加持的兵器宝石箱〗x30，〖小积分丹〗x1855，〖三万夫妻声望卷轴〗x150，【魔化石】x300，【保命丸】x500，【万能果】x38888，【锻造的防具宝石箱】x18，【小富豪】x7，【富豪】x5，【大富豪】x4，【至尊大富豪】x1，50万点生命属性永久加成'),
            8 => array('300000000000', 700000, array(
                self::vipRow($ids['cjlx'], '〖超级修炼仙丹大礼包〗', 80),
                self::vipRow($ids['zjf'], '〖中积分丹〗', 150),
                self::vipRow($ids['bmw'], '【保命丸】', 800),
                self::vipRow($ids['wng'], '【万能果】', 58888),
                self::vipRow($ids['wyb5'], '〖5亿银两包〗', 8),
                self::vipRow($ids['dzfj_s'], '【锻造的防具宝石箱】', 25),
                self::vipRow($ids['xfh_s'], '【小富豪】', 9),
                self::vipRow($ids['fh_s'], '【富豪】', 7),
                self::vipRow($ids['dfh_s'], '【大富豪】', 6),
                self::vipRow($ids['zzfh_s'], '【至尊大富豪】', 2)
            ), '回馈积分达到30000点才能领取，成为回馈VIP8！回馈礼包包括3000亿银两，〖超级修炼仙丹大礼包〗x80，〖中积分丹〗x150，【保命丸】x800，【万能果】x58888，〖5亿银两包〗x8，【锻造的防具宝石箱】x25，【小富豪】x9，【富豪】x7，【大富豪】x6，【至尊大富豪】x2，70万点生命属性永久加成'),
            9 => array('1000000000000', 1500000, array(
                self::vipRow($ids['cjlx'], '〖超级修炼仙丹大礼包〗', 150),
                self::vipRow($ids['zjf'], '〖中积分丹〗', 450),
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 3),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 3),
                self::vipRow($ids['dzfj_s'], '【锻造的防具宝石箱】', 15),
                self::vipRow($ids['dzfj_h'], '〖锻造的防具宝石箱〗', 10),
                self::vipRow($ids['cjry'], '【超级如意精灵】', 1, true),
                self::vipRow($ids['cygg'], '〖财源滚滚〗', 1),
                self::vipRow(11518, '【混沌战神宠物蛋】', 1, true)
            ), '回馈积分达到50000点才能领取，成为回馈VIP9！回馈礼包包括1万亿银两，〖超级修炼仙丹大礼包〗x150，〖中积分丹〗x450，〖至尊大富豪〗x3，【冠军武器宝石召唤箱】x3,【锻造的防具宝石箱】x15，〖锻造的防具宝石箱〗x10，150万点生命属性永久加成，【超级如意精灵】x1，〖财源滚滚〗x1'),
            10 => array('10000000000000', 2500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 5),
                self::vipRow($ids['cqfj'], '【财气防具宝石召唤箱】', 10),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 3),
                self::vipRow($ids['cjry'], '【超级如意精灵】', 1, true)
            ), '回馈积分达到80000点才能领取，成为回馈VIP10！回馈礼包包括10万亿银两，〖至尊大富豪〗x5，【财气防具宝石召唤箱】x10,【冠军武器宝石召唤箱】x3,250万点生命属性永久加成，【超级如意精灵】x1'),
            11 => array('50000000000000', 3500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 7),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 7),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 3),
                self::vipRow($ids['bj8'], '〖八级魔化五爪金龙召唤箱〗', 1)
            ), '回馈积分达到130000点才能领取，成为回馈VIP11！回馈礼包包括50万亿银两，〖至尊大富豪〗x7，【冠军防具宝石召唤箱】x7,【冠军武器宝石召唤箱】x3,350万点生命属性永久加成，〖八级魔化五爪金龙召唤箱〗x1'),
            12 => array('100000000000000', 4500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 9),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 10),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 10)
            ), '回馈积分达到200000点才能领取，成为回馈VIP12！回馈礼包包括100万亿银两，〖至尊大富豪〗x9，【冠军防具宝石召唤箱】x10,【冠军武器宝石召唤箱】x10,450万点生命属性永久加成！'),
            13 => array('200000000000000', 5000000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 15),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 15),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 15),
                self::vipRow($ids['lgxy'], '〖灵气固元心法〗', 1),
                self::vipRow($ids['hzjl'], '【皇者如意精灵】', 1, true)
            ), '回馈积分达到300000点才能领取，成为回馈VIP13！回馈礼包包括200万亿银两，〖至尊大富豪〗x15，【冠军防具宝石召唤箱】x15,【冠军武器宝石召唤箱】x15,〖灵气固元心法〗,【皇者如意精灵】,500万点生命属性永久加成！'),
            14 => array('600000000000000', 6000000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 25),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 20),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 20),
                self::vipRow($ids['lgxy'], '〖灵气固元心法〗', 1)
            ), '回馈积分达到400000点才能领取，成为回馈VIP14！回馈礼包包括600万亿银两，〖至尊大富豪〗x25，【冠军防具宝石召唤箱】x20,【冠军武器宝石召唤箱】x20,〖灵气固元心法〗,600万点生命属性永久加成！'),
            15 => array('700000000000000', 7000000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 35),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 35),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 35),
                self::vipRow($ids['dwjl'], '【帝王如意精灵】', 1, true)
            ), '回馈积分达到500000点才能领取，成为回馈VIP15！回馈礼包包括700万亿银两，〖至尊大富豪〗x35，【冠军防具宝石召唤箱】x35,【冠军武器宝石召唤箱】x35,【帝王如意精灵】700万点生命属性永久加成！'),
            16 => array('1050000000000000', 10500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 55),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 55),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 55),
                self::vipRow($ids['zcjb'], '〖招财进宝〗', 1),
                self::vipRow($ids['ahyr'], '暗黑妖娆女神召唤卡', 1)
            ), '回馈积分达到600000点才能领取，成为回馈VIP16！回馈礼包包括1050万亿银两，〖至尊大富豪〗x55，【冠军防具宝石召唤箱】x55,【冠军武器宝石召唤箱】x55,〖招财进宝〗，暗黑妖娆女神召唤卡，1050万点生命属性永久加成！'),
            17 => array('1450000000000000', 14500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 75),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 75),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 75),
                self::vipRow($ids['xhd'], '〖玄魂丹〗', 50)
            ), '回馈积分达到700000点才能领取，成为回馈VIP17！回馈礼包包括1450万亿银两，〖至尊大富豪〗x75，【冠军防具宝石召唤箱】x75,【冠军武器宝石召唤箱】x75,〖玄魂丹〗x50，1450万点生命属性永久加成！'),
            18 => array('2050000000000000', 20500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 105),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 105),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 105),
                self::vipRow($ids['xhd'], '〖玄魂丹〗', 75)
            ), '回馈积分达到800000点才能领取，成为回馈VIP18！回馈礼包包括2050万亿银两，〖至尊大富豪〗x105，【冠军防具宝石召唤箱】x105,【冠军武器宝石召唤箱】x105,〖玄魂丹〗x75，神之玄武，2050万点生命属性永久加成！'),
            19 => array('3050000000000000', 30500000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 125),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 125),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 125),
                self::vipRow($ids['xhd'], '〖玄魂丹〗', 85),
                self::vipRow($ids['sls'], '〖圣灵石〗', 10)
            ), '回馈积分达到900000点才能领取，成为回馈VIP19！回馈礼包包括3050万亿银两，〖至尊大富豪〗x125，【冠军防具宝石召唤箱】x125,【冠军武器宝石召唤箱】x125,〖玄魂丹〗x85，〖圣灵石〗x10，神之白虎，3050万点生命属性永久加成！'),
            20 => array('4050000000000000', 40500000, array(
                self::vipRow($ids['lrs'], '【老人参】（宝宝）', 1),
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 135),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 135),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 135),
                self::vipRow($ids['sls'], '〖圣灵石〗', 20)
            ), '回馈积分达到1000000点才能领取，成为回馈VIP20！回馈礼包包括4050万亿银两，【老人参】（宝宝），〖至尊大富豪〗x135，【冠军防具宝石召唤箱】x135,【冠军武器宝石召唤箱】x135,〖圣灵石〗x20，4050万点生命属性永久加成！'),
            21 => array('6000000000000000', 125000000, array(
                self::vipRow($ids['zzfh'], '〖至尊大富豪〗', 145),
                self::vipRow($ids['fjzh'], '【冠军防具宝石召唤箱】', 145),
                self::vipRow($ids['wqzh'], '【冠军武器宝石召唤箱】', 145),
                self::vipRow($ids['ht'], '〖河图〗', 25)
            ), '回馈积分达到1100000点才能领取，成为回馈VIP21！回馈礼包包括6000万亿银两，〖至尊大富豪〗x145，【冠军防具宝石召唤箱】x145,【冠军武器宝石召唤箱】x145,〖河图〗x25，神之朱雀，1亿2500万点生命属性永久加成！'),
            22 => array('0', 0, array(
                self::vipRow($ids['swyb'], '〖十万亿银两包〗', 1000),
                self::vipRow($ids['cjfh'], '〖超级大富豪〗', 25),
                self::vipRow($ids['yjtx'], '【异界天心宝石召唤箱】', 70)
            ), '回馈积分达到1200000点才能领取，成为回馈VIP22！回馈礼包包括〖十万亿银两包〗x1000，〖超级大富豪〗x25，【异界天心宝石召唤箱】x70。')
        );
        if (!isset($defs[$lv])) return null;
        $d = $defs[$lv];
        return array(
            'level' => $lv,
            'silver' => $d[0],
            'hp' => (int)$d[1],
            'items' => $d[2],
            'preview' => $d[3]
        );
    }

    /** 发放文案（VIP 礼包）。参考服未点到结算页，格式按「银两+ / 得到名称xN」，生命加成为单独一行。 */
    public static function formatVipPack($pack)
    {
        if (!$pack) return '';
        $lines = array();
        if ($pack['silver'] !== '' && $pack['silver'] !== '0' && $pack['silver'] !== 0) {
            $lines[] = '银两+' . $pack['silver'];
        }
        if ((int)$pack['hp'] > 0) {
            $lines[] = '生命属性永久加成+' . (int)$pack['hp'];
        }
        for ($i = 0; $i < count($pack['items']); $i++) {
            $it = $pack['items'][$i];
            if (!empty($it['hidden'])) {
                continue;
            }
            $lines[] = '得到' . $it['name'] . 'x' . (int)$it['qty'];
        }
        return implode("<br/>", $lines);
    }

    /** 等级不够时用参考服原文（才能领取 + 礼包清单） */
    public static function vipPreviewNeed($pack)
    {
        return $pack ? $pack['preview'] : '';
    }

    /** 等级够时去掉「才能领取」句，保留「成为回馈VIPN！回馈礼包包括…」 */
    public static function vipPreviewHave($pack)
    {
        if (!$pack) return '';
        $p = $pack['preview'];
        $pos = strpos($p, '回馈礼包包括');
        if ($pos === false) return $p;
        return '成为回馈VIP' . (int)$pack['level'] . '！' . substr($p, $pos);
    }

    public static function giveVipPack($pid, $pack, $reason, $op)
    {
        $pid = (int)$pid;
        if (!$pack) return '没有可发放的礼包。';
        if ($pack['silver'] !== '' && $pack['silver'] !== '0' && $pack['silver'] !== 0) {
            PlayerDb::addSilver($pid, $pack['silver']);
        }
        if ((int)$pack['hp'] > 0) {
            ItemDb::addBonus($pid, 'hp', (int)$pack['hp']);
        }
        if (!class_exists('PlayerBless', false)) {
            require_once __DIR__ . '/PlayerBless.php';
        }
        PlayerBless::ensureItems();
        $blessMsgs = array();
        for ($i = 0; $i < count($pack['items']); $i++) {
            $it = $pack['items'][$i];
            $itName = isset($it['name']) ? $it['name'] : '';
            if (PlayerBless::isAutoPackItem((int)$it['id'], $itName)) {
                $bm = PlayerBless::applyByItem($pid, (int)$it['id'], $itName);
                if ($bm !== '') {
                    $blessMsgs[] = $bm;
                }
                continue;
            }
            if ((int)$it['id'] === 11518) {
                if (!class_exists('PetSystem', false)) {
                    require_once __DIR__ . '/PetSystem.php';
                }
                PetSystem::ensureHundunEgg();
            }
            \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$it['id'], (int)$it['qty'], $reason, $op);
            if ((int)$it['id'] === 11518) {
                if (!class_exists('HundunEggNotice', false)) {
                    require_once __DIR__ . '/HundunEggNotice.php';
                }
                HundunEggNotice::markClaimed($pid);
            }
        }
        $guardMsgs = PlayerBless::applyVipGuards($pid, isset($pack['level']) ? (int)$pack['level'] : 0);
        $msg = self::formatVipPack($pack);
        $extra = array_merge($blessMsgs, $guardMsgs);
        if (count($extra) > 0) {
            if ($msg !== '') {
                $msg .= "<br/>";
            }
            $msg .= implode("<br/>", $extra);
        }
        return $msg;
    }

    /**
     * 领取某一档 VIP 等级礼包（一次性，不占用每月回馈记录）。
     * 要求当前如意等级 >= 该档、该档有已记录的礼包内容、且尚未领过。
     */
    public static function claimTier($pid, $level)
    {
        $pid = (int)$pid;
        $level = (int)$level;
        $pack = self::vipPack($level);
        if (!$pack) {
            return '该档 VIP 礼包内容尚未从参考服记录到，暂不开放领取。';
        }
        if (self::hasTierClaimed($pid, $level)) {
            return '你已经领取过该档回馈了。';
        }
        if (self::getPointsLevel($pid) < $level) {
            return '领取失败：回馈积分还不够该档。';
        }
        if ($level > 1 && !self::hasTierClaimed($pid, $level - 1)) {
            return '领取失败：请先领取如意' . ($level - 1) . '级回馈，必须由低到高依次领取。';
        }
        $msg = self::giveVipPack($pid, $pack, 'ruyi_vip_tier', 'tier_' . $level);
        self::markTierClaimed($pid, $level);
        return $msg;
    }


}
