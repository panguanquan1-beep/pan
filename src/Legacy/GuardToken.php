<?php
/**
 * 站岗符 / 金甲神组队。
 *
 * 规则（2026-11-16 新规则）：
 *  - 道具类别：书籍，负重 0，孔方兄（书符）处 10 万银两购买。
 *  - 未与玩家组队时使用，召唤 1 名金甲神；最多 4 名。
 *  - 背包至少有 4 张站岗符时，每次登录自动消耗 4 张并召唤 4 名金甲神。
 *  - 每名金甲神提供：物攻 +13%、魔攻 +13%、防御 +10%。
 *  - VIP 等级≥3 时，通过系统消息发放 1 个不可交易、只能使用一次的
 *    【至臻·站岗灵符】；使用后每名金甲神的加成翻倍（13/13/10 -> 26/26/20）。
 *
 * 金甲神不写入 dw.ini（避免与玩家组队、踢人、战斗查玩家冲突）。
 * 状态保存在 ache/{wjid}/zgf.ini（经 DbIniStore）。
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/wan.php';
if (!class_exists('DbIniStore', false)) {
    require_once hxxy_wan() . '/lib/DbIniStore.php';
}

class GuardToken
{
    const ITEM_ID = 10078;
    const ZHIZHEN_ITEM_ID = 11517;
    const MAX_SHEN = 4;
    const AUTO_MIN = 4;

    const BASE_ATK_PCT = 13;
    const BASE_DEF_PCT = 10;
    const ZHIZHEN_MULT = 2;

    const VIP_GIFT_MIN = 3;
    const KV_VIP_GIFT = 'zgf_zhizhen_vip3';
    const SYSTEM_SENDER_ID = 10000000;

    public static function iniPath($wjid)
    {
        return 'ache/' . (int)$wjid . '/zgf.ini';
    }

    public static function bagQty($wjid)
    {
        $n = \Hxxy\Player\BagService::kai()->legacyQty($wjid, self::ITEM_ID, 'bag');

        return is_int($n) ? $n : (int) $n;
    }

    /**
     * 是否已加入玩家队伍（dw.ini 已加队伍id 为玩家 wjid）。
     * 与玩家组队期间，金甲神不生效，也不能使用站岗符。
     */
    public static function isInPlayerParty($wjid)
    {
        $wjid = (int)$wjid;
        if ($wjid <= 0) {
            return false;
        }
        self::ensureIniClass();
        $path = 'ache/' . $wjid . '/dw.ini';
        if (!DbIniStore::fileExists($path)) {
            return false;
        }
        $ini = new iniFile($path);
        $dwid = $ini->getItem('队伍id', '已加队伍id');
        return ((int)$dwid > 10000000);
    }

    public static function count($wjid)
    {
        $st = self::readState($wjid);
        $n = (int)$st['shen'];
        if ($n < 0) {
            $n = 0;
        }
        if ($n > self::MAX_SHEN) {
            $n = self::MAX_SHEN;
        }
        return $n;
    }

    /** 至臻·站岗灵符是否已经使用过（使用后永久翻倍）。 */
    public static function zhizhenActive($wjid)
    {
        $st = self::readState($wjid);
        return ((int)$st['zhizhen'] > 0) ? 1 : 0;
    }

    /** 兼容旧调用；新规则下 1 表示已翻倍，0 表示未翻倍。 */
    public static function zhizhenUses($wjid)
    {
        return self::zhizhenActive($wjid);
    }

    /** 每名金甲神提供的攻%/防%；至臻灵符生效后翻倍。 */
    public static function perShenPercents($wjid)
    {
        $mult = self::zhizhenActive($wjid) ? self::ZHIZHEN_MULT : 1;
        return array(
            'atk' => self::BASE_ATK_PCT * $mult,
            'def' => self::BASE_DEF_PCT * $mult,
        );
    }

    /**
     * 当前合计攻%/防%。已与玩家组队时不生效。
     */
    public static function bonusPercents($wjid)
    {
        if (self::isInPlayerParty($wjid)) {
            return array('atk' => 0, 'def' => 0);
        }
        $n = self::count($wjid);
        if ($n <= 0) {
            return array('atk' => 0, 'def' => 0);
        }
        $per = self::perShenPercents($wjid);
        return array(
            'atk' => $per['atk'] * $n,
            'def' => $per['def'] * $n,
        );
    }

    public static function usePrecheck($wjid)
    {
        if (self::isInPlayerParty($wjid)) {
            return '你已与玩家组队，无法使用站岗符！';
        }
        if (self::count($wjid) >= self::MAX_SHEN) {
            return '金甲神已满（最多4名）。';
        }
        return '';
    }

    public static function zhizhenPrecheck($wjid)
    {
        if (self::zhizhenActive($wjid)) {
            return '你已经使用过【至臻·站岗灵符】，组队加成已经翻倍，不能重复使用！';
        }
        return '';
    }

    /**
     * 召唤一名金甲神。成功返回空字符串，失败返回原因。
     */
    public static function summon($wjid)
    {
        $deny = self::usePrecheck($wjid);
        if ($deny !== '') {
            return $deny;
        }
        $st = self::readState($wjid);
        $st['shen'] = (int)$st['shen'] + 1;
        self::writeState($wjid, $st);
        self::refreshStats($wjid);
        return '';
    }

    /**
     * 按槽位取消一名金甲神（槽位 1..当前数量）。成功 true。
     */
    public static function dismiss($wjid, $slot)
    {
        $slot = (int)$slot;
        $st = self::readState($wjid);
        $n = (int)$st['shen'];
        if ($slot < 1 || $slot > $n) {
            return false;
        }
        $st['shen'] = $n - 1;
        self::writeState($wjid, $st);
        self::refreshStats($wjid);
        return true;
    }

    public static function dismissAll($wjid)
    {
        $st = self::readState($wjid);
        if ((int)$st['shen'] <= 0) {
            return false;
        }
        $st['shen'] = 0;
        self::writeState($wjid, $st);
        self::refreshStats($wjid);
        return true;
    }

    /**
     * 角色进入游戏：新的登录码先清掉上次的金甲神（至臻翻倍状态保留）。
     * 未与玩家组队，且背包站岗符不少于 AUTO_MIN 张时，自动消耗 4 张并召唤 4 名。
     * 同一登录码不重复清理、不重复消耗。返回本次自动召唤数量。
     */
    public static function clearOnLogin($wjid, $sid = '')
    {
        $wjid = (int)$wjid;
        $sid = (string)$sid;
        $st = self::readState($wjid);
        if ($sid !== '' && (string)$st['login'] === $sid) {
            return 0;
        }
        $st['login'] = $sid;
        $st['shen'] = 0;
        self::writeState($wjid, $st);
        self::refreshStats($wjid);
        if (!class_exists('Party', false)) {
            require_once __DIR__ . '/Party.php';
        }
        // 重新登录视为掉线回来：退出原先的玩家队伍，再按站岗符规则重新召唤。
        Party::leaveOrDissolve($wjid);
        if (self::isInPlayerParty($wjid)) {
            return 0;
        }
        $qty = self::bagQty($wjid);
        if ($qty < self::AUTO_MIN) {
            return 0;
        }
        // 每次登录固定召唤 4 名，消耗 4 张（多余站岗符保留）。
        $need = self::MAX_SHEN;
        $got = 0;
        $i = 0;
        $bao = \Hxxy\Player\BagService::kai();
        while ($i < $need) {
            if ($bao->legacyConsume($wjid, self::ITEM_ID, 1, 'use:guard_token_auto', 'guard_token_auto') === false) {
                break;
            }
            $got++;
            $i++;
        }
        if ($got > 0) {
            $st = self::readState($wjid);
            $st['shen'] = $got;
            self::writeState($wjid, $st);
            self::refreshStats($wjid);
        }
        return $got;
    }

    /**
     * 如意回馈 VIP 等级（不是角色头像 VIP）。
     */
    public static function vipLevel($wjid)
    {
        require_once hxxy_wan() . '/lib/RuyiDb.php';
        return (int)RuyiDb::getVipLevel((int)$wjid);
    }

    public static function vipGiftClaimed($wjid)
    {
        require_once __DIR__ . '/PlayerDb.php';
        return PlayerDb::get((int)$wjid, self::KV_VIP_GIFT, '') === '1';
    }

    /**
     * 登录时发放 VIP≥3 专属【至臻·站岗灵符】x1，并通过系统消息通知。
     * 每个角色只发放一次。返回给登录页的提示文字；无需发放时返回空字符串。
     * 标记和发货在 hxbag 锁里的同一笔事务：先占住标记行，再发货，最后写成已发。
     */
    public static function deliverVipGift($wjid)
    {
        $wjid = (int)$wjid;
        if ($wjid <= 0) {
            return '';
        }
        $lv = self::vipLevel($wjid);
        if ($lv < self::VIP_GIFT_MIN) {
            return '';
        }
        if (self::vipGiftClaimed($wjid)) {
            return '';
        }
        if (!self::yinDaiBao()) {
            return '';
        }

        $bao = \Hxxy\Player\BagService::kai();
        if (!$bao->suoWan($wjid)) {
            return '';
        }
        $cheng = false;
        try {
            $bao->kaiShiWu();
            $db = $bao->lianJie();
            $jian = self::KV_VIP_GIFT;
            $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
                ->execute(array($wjid, $jian, '0'));
            $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1 FOR UPDATE');
            $cha->execute(array($wjid, $jian));
            if ((string)$cha->fetchColumn() === '1') {
                $bao->tiJiaoWu();
                return '';
            }
            if ($bao->faDaoJu($wjid, self::ZHIZHEN_ITEM_ID, '1', 'vip3_zhizhen') !== 'ok') {
                $bao->cheHuiWu();
                return '';
            }
            $gai = $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ? AND v <> ?');
            $gai->execute(array('1', $wjid, $jian, '1'));
            if ($gai->rowCount() !== 1) {
                $bao->cheHuiWu();
                return '';
            }
            $bao->tiJiaoWu();
            $cheng = true;
        } catch (\Throwable $e) {
            $bao->cheHuiWu();
            return '';
        } finally {
            $bao->jieWan($wjid);
        }
        if (!$cheng) {
            return '';
        }

        return self::gaoZhiLiBao($wjid, $lv);
    }

    /** 礼包已经提交之后才写留言。写失败也不再发第二次。 */
    private static function gaoZhiLiBao($wjid, $lv)
    {
        require_once __DIR__ . '/ChatStore.php';
        $msg = '【系统消息】尊贵的VIP' . (int)$lv . '用户，感谢你的支持！系统已向你发放【至臻·站岗灵符】x1（不可交易，只能使用一次），已放入背包。使用后金甲神组队加成翻倍。';
        $msg = ChatStore::sanitize($msg);
        $sent = ChatStore::addToIni(ChatStore::sltFile($wjid), 0, '系统', 0, $msg, false);
        ChatStore::addToIni(ChatStore::slttFile($wjid), 0, '系统', 0, $msg, true);
        if (!$sent) {
            $html = '<font color=red>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</font>';
            ChatStore::appendSys($html);
            ChatStore::appendQueue($html);
        }
        ChatStore::setPlayerNotice($wjid);
        return $msg;
    }

    private static function yinDaiBao()
    {
        if (class_exists('Hxxy\\Player\\BagService', false)) {
            return true;
        }
        $gen = __DIR__;
        $i = 0;
        while ($i < 6) {
            if (is_file($gen . '/src/autoload.php')) {
                require_once $gen . '/src/autoload.php';
                break;
            }
            if (basename($gen) === 'src' && is_file($gen . '/autoload.php')) {
                require_once $gen . '/autoload.php';
                break;
            }
            $p = dirname($gen);
            if ($p === $gen) {
                break;
            }
            $gen = $p;
            $i++;
        }
        return class_exists('Hxxy\\Player\\BagService', true);
    }

    /**
     * 兼容旧领取页。新规则改为登录时系统消息自动发放，不再从页面领取。
     */
    public static function claimVipGift($wjid)
    {
        $out = array('ok' => false, 'msg' => '', 'gains' => array());
        $msg = self::deliverVipGift($wjid);
        if ($msg === '') {
            $out['msg'] = self::vipGiftClaimed($wjid)
                ? 'VIP3专属好礼已通过系统消息自动发放，无需重复领取。'
                : '当前未达到VIP3，暂无法领取。';
            return $out;
        }
        $out['ok'] = true;
        $out['gains'][] = $msg;
        return $out;
    }

    /**
     * 使用【至臻·站岗灵符】。成功返回提示语，失败返回错误（不应消耗）。
     */
    public static function useZhizhen($wjid)
    {
        $deny = self::zhizhenPrecheck($wjid);
        if ($deny !== '') {
            return $deny;
        }
        $st = self::readState($wjid);
        $st['zhizhen'] = 1;
        self::writeState($wjid, $st);
        self::refreshStats($wjid);
        $per = self::perShenPercents($wjid);
        $tot = self::bonusPercents($wjid);
        $n = self::count($wjid);
        $msg = '使用成功！【至臻·站岗灵符】已生效，金甲神组队加成翻倍。每名金甲神：物攻/魔攻+' . self::fmtPct($per['atk']) . '%，防御+' . self::fmtPct($per['def']) . '%';
        if ($n > 0) {
            $msg .= '。当前' . $n . '名金甲神累计：物攻/魔攻+' . self::fmtPct($tot['atk']) . '%，防御+' . self::fmtPct($tot['def']) . '%';
        } else {
            $msg .= '。当前尚无金甲神，召唤后将自动享受翻倍加成。';
        }
        return $msg;
    }

    public static function fmtPct($v)
    {
        $v = (float)$v;
        if (abs($v - round($v)) < 0.00001) {
            return (string)(int)round($v);
        }
        return rtrim(rtrim(sprintf('%.2f', $v), '0'), '.');
    }

    /**
     * 组队管理页：金甲神列表（无玩家队伍时）。
     */
    public static function renderTeamLines($wjid, &$cmid, &$cdid, &$clj, &$npc, $a1)
    {
        $n = self::count($wjid);
        $per = self::perShenPercents($wjid);
        $tot = self::bonusPercents($wjid);
        $double = self::zhizhenActive($wjid);
        echo "[组队管理]<br>";
        if ($double) {
            echo "<font color=red>【至臻·站岗灵符】已生效：每名金甲神加成翻倍</font><br>";
        }
        $atk = self::fmtPct($per['atk']);
        $def = self::fmtPct($per['def']);
        $i = 1;
        while ($i <= $n) {
            echo "<font color=black>" . $i . ".***金甲神***(" . $atk . "%/" . $def . "%)</font>";
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 801;
            $npc[] = $i;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>取消</font></a><br>";
            $i++;
        }
        echo "<font color=black>每名金甲神：物攻/魔攻+" . $atk . "%，防御+" . $def . "%</font><br>";
        echo "<font color=black>累计：物攻/魔攻+" . self::fmtPct($tot['atk']) . "%，防御+" . self::fmtPct($tot['def']) . "%</font><br>";
    }

    public static function refreshStats($wjid)
    {
        $f = 'ache/' . (int)$wjid . '/ztt.ini';
        if (DbIniStore::isFile($f) || DbIniStore::fileExists($f)) {
            DbIniStore::unlinkPath($f);
        }
    }

    private static function ensureIniClass()
    {
        if (class_exists('iniFile', false)) {
            return;
        }
        $root = hxxy_wan();
        $cands = array(
            $root . '/fqxy/class/iniclass.php',
            $root . '/class/iniclass.php',
        );
        $i = 0;
        while ($i < count($cands)) {
            if (is_file($cands[$i])) {
                require_once $cands[$i];
                return;
            }
            $i++;
        }
    }

    private static function ensureFile($wjid)
    {
        $wjid = (int)$wjid;
        $file = self::iniPath($wjid);
        if (DbIniStore::fileExists($file)) {
            return $file;
        }
        $text = "[站岗符]\r\n金甲神数量 = 0\r\n至臻翻倍 = 0\r\n上次登录码 = \r\n";
        DbIniStore::filePutContents($file, $text);
        return $file;
    }

    private static function readState($wjid)
    {
        self::ensureIniClass();
        $file = self::ensureFile($wjid);
        $ini = new iniFile($file);
        $shen = $ini->getItem('站岗符', '金甲神数量');
        $zhizhen = $ini->getItem('站岗符', '至臻翻倍');
        $login = $ini->getItem('站岗符', '上次登录码');
        return array(
            'shen' => (int)$shen,
            'zhizhen' => (int)$zhizhen > 0 ? 1 : 0,
            'login' => ($login === null || $login === false) ? '' : (string)$login,
        );
    }

    private static function writeState($wjid, $st)
    {
        self::ensureIniClass();
        $file = self::ensureFile($wjid);
        $ini = new iniFile($file);
        $shen = (int)$st['shen'];
        if ($shen < 0) {
            $shen = 0;
        }
        if ($shen > self::MAX_SHEN) {
            $shen = self::MAX_SHEN;
        }
        $zhizhen = !empty($st['zhizhen']) ? 1 : 0;
        $login = isset($st['login']) ? (string)$st['login'] : '';
        $ini->updItem('站岗符', array(
            '金甲神数量' => $shen,
            '至臻翻倍' => $zhizhen,
            '上次登录码' => $login,
        ));
    }
}
