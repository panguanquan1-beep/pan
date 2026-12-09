<?php
/**
 * 玩家组队：邀请校验、离线踢出、资料页/列表用的 VIP 图。
 * 组队加成与金甲神相同：队伍里每名成员（含自己）物攻/魔攻+13%、防御+10%；满员4人即52%/40%，至臻翻倍。
 * 在线判定与全服一致：超过 30 分钟无有效游戏请求视为离线。
 * PHP 5.6 兼容。
 */
require_once __DIR__ . '/wan.php';
require_once __DIR__ . '/../Game/Front/player_online.php';
if (!class_exists('DbIniStore', false)) {
    class_exists('DbIniStore');
}

class Party
{
    const MAX_MEMBERS = 4;

    public static function vipImgHtml($pid)
    {
        if (!class_exists('RuyiDb', false)) {
            class_exists('RuyiDb');
        }
        $vip = (int)RuyiDb::getVipLevel((int)$pid);
        if ($vip <= 0) {
            return '';
        }
        return '<img src="' . RuyiDb::vipImg($vip) . '" alt="VIP' . $vip . '" style="width:18px;height:18px;vertical-align:middle;"/>';
    }

    public static function ensureOnlineFn()
    {
        $f = hxxy_play() . '/Front/player_online.php';
        if (is_file($f)) {
            include_once $f;
        }
    }

    public static function isOnline($pid)
    {
        self::ensureOnlineFn();
        if (!function_exists('xy_player_is_online')) {
            return true;
        }
        return xy_player_is_online((int)$pid);
    }

    public static function dwPath($pid)
    {
        return 'ache/' . (int)$pid . '/dw.ini';
    }

    public static function partyId($pid)
    {
        $pid = (int)$pid;
        if (!xy_is_player_id($pid)) {
            return 0;
        }
        $path = self::dwPath($pid);
        if (!DbIniStore::fileExists($path)) {
            return 0;
        }
        $ini = new iniFile($path);
        $dwid = (int)$ini->getItem('队伍id', '已加队伍id');
        return xy_is_player_id($dwid) ? $dwid : 0;
    }

    public static function memberIds($leaderId)
    {
        $leaderId = (int)$leaderId;
        $out = array();
        $path = self::dwPath($leaderId);
        if (!DbIniStore::fileExists($path)) {
            return $out;
        }
        $ini = new iniFile($path);
        $cat = $ini->getCategory('玩家id');
        if (!is_array($cat)) {
            return $out;
        }
        foreach ($cat as $k => $v) {
            if ($k === '初始' || $k === '排序') {
                continue;
            }
            $id = (int)$v;
            if (xy_is_player_id($id) && !in_array($id, $out)) {
                $out[] = $id;
            }
        }
        return $out;
    }

    public static function teamSize($leaderId)
    {
        return count(self::memberIds($leaderId));
    }

    public static function isGuardFull($pid)
    {
        if (!class_exists('GuardToken', false)) {
            require_once __DIR__ . '/GuardToken.php';
        }
        return GuardToken::count((int)$pid) >= GuardToken::MAX_SHEN;
    }

    /** 把一名队员从队长名单里删掉，并清空其已加队伍id。 */
    public static function removeMember($leaderId, $memberId)
    {
        $leaderId = (int)$leaderId;
        $memberId = (int)$memberId;
        if (!xy_is_player_id($leaderId) || !xy_is_player_id($memberId)) {
            return;
        }
        $path = self::dwPath($leaderId);
        if (DbIniStore::fileExists($path)) {
            $ini = new iniFile($path);
            $seq = $ini->getItem('玩家排序1', $memberId);
            if ($seq !== null && $seq !== '' && $seq !== false) {
                $zbidd = $memberId . '_' . $seq;
                $ini->delItem('玩家排序', $zbidd);
                $ini->delItem('玩家排序1', $memberId);
                $ini->delItem('玩家id', $seq);
                $ini->delItem('玩家vip', $seq);
                $ini->delItem('玩家名字', $seq);
            }
        }
        $mp = self::dwPath($memberId);
        if (DbIniStore::fileExists($mp)) {
            $mini = new iniFile($mp);
            $mini->updItem('队伍id', array('已加队伍id' => '0'));
        }
    }

    /** 解散队伍：清空所有成员的已加队伍id，并清掉队长名单。 */
    public static function dissolve($leaderId)
    {
        $leaderId = (int)$leaderId;
        if (!xy_is_player_id($leaderId)) {
            return;
        }
        $members = self::memberIds($leaderId);
        if (!in_array($leaderId, $members)) {
            $members[] = $leaderId;
        }
        foreach ($members as $id) {
            $p = self::dwPath($id);
            if (DbIniStore::fileExists($p)) {
                $ini = new iniFile($p);
                $ini->updItem('队伍id', array('已加队伍id' => '0'));
            }
        }
        $lp = self::dwPath($leaderId);
        if (DbIniStore::fileExists($lp)) {
            $ini = new iniFile($lp);
            $cat = $ini->getCategory('玩家id');
            if (is_array($cat)) {
                foreach ($cat as $seq => $mid) {
                    if ($seq === '初始' || $seq === '排序') {
                        continue;
                    }
                    $mid = (int)$mid;
                    $zbidd = $mid . '_' . $seq;
                    $ini->delItem('玩家排序', $zbidd);
                    $ini->delItem('玩家排序1', $mid);
                    $ini->delItem('玩家id', $seq);
                    $ini->delItem('玩家vip', $seq);
                    $ini->delItem('玩家名字', $seq);
                }
            }
            $ini->updItem('队伍id', array('已加队伍id' => '0'));
        }
    }

    /** 自己离开：若是队长则解散，否则从队长名单移除。 */
    public static function leaveOrDissolve($pid)
    {
        $pid = (int)$pid;
        $dwid = self::partyId($pid);
        if ($dwid <= 0) {
            return;
        }
        if ($dwid === $pid) {
            self::dissolve($pid);
        } else {
            self::removeMember($dwid, $pid);
            $left = self::memberIds($dwid);
            $onlyLeader = (count($left) === 0 || (count($left) === 1 && (int)$left[0] === $dwid));
            if ($onlyLeader) {
                self::dissolve($dwid);
            }
        }
    }

    /**
     * 掉线或重新登录：退出玩家队伍，并清掉金甲神（至臻翻倍保留）。
     */
    public static function dropDueToOffline($pid)
    {
        $pid = (int)$pid;
        if (!xy_is_player_id($pid)) {
            return;
        }
        self::leaveOrDissolve($pid);
        if (!class_exists('GuardToken', false)) {
            require_once __DIR__ . '/GuardToken.php';
        }
        GuardToken::dismissAll($pid);
    }

    /**
     * 清理自己所在队伍里已经离线的成员。
     * 队长离线则整队解散；只剩队长一人也解散，方便重新使用站岗符。
     */
    public static function pruneOffline($pid)
    {
        $pid = (int)$pid;
        $dwid = self::partyId($pid);
        if ($dwid <= 0) {
            return;
        }
        if (!self::isOnline($dwid)) {
            self::dissolve($dwid);
            return;
        }
        $members = self::memberIds($dwid);
        foreach ($members as $id) {
            if ($id === $dwid) {
                continue;
            }
            if (!self::isOnline($id)) {
                self::removeMember($dwid, $id);
            }
        }
        $left = self::memberIds($dwid);
        $onlyLeader = (count($left) === 0 || (count($left) === 1 && (int)$left[0] === $dwid));
        if ($onlyLeader) {
            self::dissolve($dwid);
            return;
        }
        self::enforceMax($dwid);
    }

    /**
     * 实际人数：名单里的成员，若队长已建队但未写入名单则把队长也算上。
     * 尚未建队（名单为空且没有已加队伍id）时为 0。
     */
    public static function effectiveSize($leaderId)
    {
        $leaderId = (int)$leaderId;
        if (!xy_is_player_id($leaderId)) {
            return 0;
        }
        $ids = self::memberIds($leaderId);
        if (!in_array($leaderId, $ids)) {
            $dwid = self::partyId($leaderId);
            if ($dwid === $leaderId || count($ids) > 0) {
                $ids[] = $leaderId;
            }
        }
        return count($ids);
    }

    /** 超过 4 人时，按后加入的顺序踢出多余队员（不踢队长）。 */
    public static function enforceMax($leaderId)
    {
        $leaderId = (int)$leaderId;
        if (!xy_is_player_id($leaderId)) {
            return;
        }
        $ids = self::memberIds($leaderId);
        if (!in_array($leaderId, $ids)) {
            $ids[] = $leaderId;
        }
        $over = count($ids) - self::MAX_MEMBERS;
        if ($over <= 0) {
            return;
        }
        $path = self::dwPath($leaderId);
        if (!DbIniStore::fileExists($path)) {
            return;
        }
        $ini = new iniFile($path);
        $seqs = array();
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id === $leaderId) {
                continue;
            }
            $seqs[$id] = (int)$ini->getItem('玩家排序1', $id);
        }
        arsort($seqs, SORT_NUMERIC);
        $n = 0;
        foreach ($seqs as $id => $seq) {
            if ($n >= $over) {
                break;
            }
            self::removeMember($leaderId, $id);
            $n++;
        }
    }

    /** 队伍里除自己以外的队员人数（含队长，不含自己）。 */
    public static function otherMemberCount($pid)
    {
        $pid = (int)$pid;
        $dwid = self::partyId($pid);
        if ($dwid <= 0) {
            return 0;
        }
        $ids = self::memberIds($dwid);
        if (!in_array($dwid, $ids)) {
            $ids[] = $dwid;
        }
        $n = 0;
        foreach ($ids as $id) {
            if ((int)$id !== $pid) {
                $n++;
            }
        }
        return $n;
    }

    /** 每名队友提供的攻%/防%；至臻灵符生效后与金甲神一样翻倍。 */
    public static function perMemberPercents($pid)
    {
        if (!class_exists('GuardToken', false)) {
            require_once __DIR__ . '/GuardToken.php';
        }
        return GuardToken::perShenPercents($pid);
    }

    /**
     * 当前玩家组队合计攻%/防%。未加入玩家队伍时为 0。
     * 按「队伍总人数 × 每名比例」计算，自己也算一份，与满员4名金甲神相同。
     */
    public static function bonusPercents($pid)
    {
        $pid = (int)$pid;
        $dwid = self::partyId($pid);
        if ($dwid <= 0) {
            return array('atk' => 0, 'def' => 0);
        }
        $n = self::effectiveSize($dwid);
        if ($n <= 0) {
            return array('atk' => 0, 'def' => 0);
        }
        $per = self::perMemberPercents($pid);
        return array(
            'atk' => $per['atk'] * $n,
            'def' => $per['def'] * $n,
        );
    }

    public static function fmtPct($v)
    {
        if (!class_exists('GuardToken', false)) {
            require_once __DIR__ . '/GuardToken.php';
        }
        return GuardToken::fmtPct($v);
    }
}
