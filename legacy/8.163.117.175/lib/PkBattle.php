<?php
/**
 * PK 共用：技能名、默认技能还击、拉进战斗、银两 1/1000。
 * PHP 5.6 compatible.
 */
if (!class_exists('PkBattle', false)) {

class PkBattle
{
    /** 战斗中/死亡/PK 相关页：刷新这些页时不要再强行拉进 522 */
    public static function battlePages()
    {
        return array(
            10, 15, 130, 248, 348, 349, 350,
            389, 390, 391, 392, 393, 394, 395, 396,
            522, 523,
            750,
            804, 805, 806, 807, 808,
        );
    }

    public static function skillName($jnid)
    {
        $jnid = (int)$jnid;
        if ($jnid <= 0) {
            return '普攻';
        }
        $jnidd = $jnid;
        $jnmz = '';
        $jnxx = dirname(__FILE__) . '/../fqxy/wp/jnxx.php';
        if (is_file($jnxx)) {
            include $jnxx;
        }
        if (isset($jnmz) && trim((string)$jnmz) !== '') {
            return trim((string)$jnmz);
        }
        return $jnid === 1 ? '普攻' : ('技能' . $jnid);
    }

    /**
     * 玩家战斗快捷里第一个攻击技能（分类 1），没有则普攻。
     * 返回 array(id, name, fl)
     */
    public static function defaultSkill($pid)
    {
        $out = array('id' => 1, 'name' => '普攻', 'fl' => 1);
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return $out;
        }
        $pdb = dirname(__FILE__) . '/PlayerDb.php';
        if (is_file($pdb)) {
            require_once $pdb;
        }
        $sid = 0;
        if (class_exists('PlayerDb', false)) {
            $sid = (int)PlayerDb::get($pid, 'jn_default', '0');
        }
        // 捕捉(3)、查看(15)不能作为还击技能
        if ($sid === 3 || $sid === 15) {
            $sid = 0;
        }
        if ($sid <= 0) {
            // 未设默认时，取已学技能里第一个可攻击技能（与技能页逻辑一致），不是快捷栏第一格
            $jf = 'ache/' . $pid . '/jn.ini';
            $ini = array();
            if (class_exists('DbIniStore', false) && DbIniStore::isFile($jf)) {
                $ini = DbIniStore::parseIniFile($jf, true, INI_SCANNER_RAW);
            }
            $names = isset($ini['技能名字']) && is_array($ini['技能名字']) ? $ini['技能名字'] : array();
            unset($names['初始']);
            foreach ($names as $k => $v) {
                $id = (int)$k;
                if ($id > 0 && $id !== 3 && $id !== 15) {
                    $sid = $id;
                    break;
                }
            }
        }
        if ($sid > 0) {
            return array('id' => $sid, 'name' => self::skillName($sid), 'fl' => 1);
        }
        return $out;
    }

    public static function defaultSkillName($pid)
    {
        $s = self::defaultSkill($pid);
        return $s['name'];
    }

    /**
     * 按技能等级取倍率，规则与 pk01 一致；读不到则 1。
     */
    public static function skillMul($pid, $jnid)
    {
        $jnid = (int)$jnid;
        $pid = (int)$pid;
        if ($jnid <= 1 || $pid <= 10000000) {
            return 1.0;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $jn = dirname(__FILE__) . '/../fqxy/ini/jn_ini.php';
        $jnlvl = 0;
        if (is_file($jn)) {
            include $jn;
            if (isset($iniFile) && is_object($iniFile)) {
                $jnlvl = (int)$iniFile->getItem('技能等级', $jnid);
                if ($jnlvl <= 0) {
                    $jnlvl = (int)$iniFile->getItem('技能等级', (string)$jnid);
                }
            }
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        $calc = dirname(__FILE__) . '/../fqxy/wj/combat/DamageCalculator.php';
        if (is_file($calc)) {
            include_once $calc;
        }
        if (function_exists('combat_official_level_mul')) {
            return combat_official_level_mul($jnlvl);
        }
        return 1.0;
    }

    /** 官方技能基础倍率（与 sh02/pk01 的 $shxs 同一来源） */
    public static function skillBaseMul($jnid)
    {
        $calc = dirname(__FILE__) . '/../fqxy/wj/combat/DamageCalculator.php';
        if (is_file($calc)) {
            include_once $calc;
        }
        if (function_exists('combat_official_base_mul')) {
            return combat_official_base_mul($jnid);
        }
        return 1.0;
    }

    public static function skillType($jnid)
    {
        $calc = dirname(__FILE__) . '/../fqxy/wj/combat/DamageCalculator.php';
        if (is_file($calc)) {
            include_once $calc;
        }
        if (function_exists('combat_official_skill_type')) {
            return combat_official_skill_type($jnid);
        }
        return 'phys';
    }

    /** 自己的 pkbl 里是否有「正在被该对手打」且还没死 */
    public static function sameFight($pid, $opp)
    {
        $pid = (int)$pid;
        $opp = (int)$opp;
        if ($pid <= 10000000 || $opp <= 10000000 || $pid === $opp) {
            return false;
        }
        if (self::markIsActive($pid, $opp)) {
            return true;
        }
        if (self::markIsActive($opp, $pid)) {
            return true;
        }
        return false;
    }

    /**
     * $owner 的 pkbl 是否记录了与 $opp 的进行中 PK（玩家pk==2 且未被打死）。
     */
    public static function markIsActive($owner, $opp)
    {
        $row = self::readPkMark($owner, $opp);
        if (!$row) {
            return false;
        }
        return ((int)$row['pk'] === 2 && (int)$row['dead'] !== 2);
    }

    public static function readPkMark($owner, $opp)
    {
        $owner = (int)$owner;
        $opp = (int)$opp;
        if ($owner <= 0 || $opp <= 0) {
            return null;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $owner;
        $f = dirname(__FILE__) . '/../fqxy/ini/pkbl_ini.php';
        if (is_file($f)) {
            include $f;
        }
        $pk = 0;
        $dead = 0;
        $id = 0;
        if (isset($iniFile) && is_object($iniFile)) {
            $pk = $iniFile->getItem('玩家pk', $opp);
            if ($pk === null || $pk === '') {
                $pk = $iniFile->getItem('玩家pk', (string)$opp);
            }
            $dead = $iniFile->getItem('被打死', $opp);
            if ($dead === null || $dead === '') {
                $dead = $iniFile->getItem('被打死', (string)$opp);
            }
            $id = $iniFile->getItem('玩家id', $opp);
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        if ($pk === null || $pk === '') {
            return null;
        }
        return array(
            'pk' => (int)$pk,
            'dead' => (int)$dead,
            'id' => $id !== null && $id !== '' ? (int)$id : $opp,
        );
    }

    /** 若自己正在被 PK 且还没死，返回对手 id，否则 0 */
    public static function pendingOpponent($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return 0;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/pkbl_ini.php';
        if (is_file($f)) {
            include $f;
        }
        $found = 0;
        if (isset($iniFile) && is_object($iniFile)) {
            $pkCat = $iniFile->getCategory('玩家pk');
            $idCat = $iniFile->getCategory('玩家id');
            $deadCat = $iniFile->getCategory('被打死');
            if (is_array($pkCat)) {
                foreach ($pkCat as $k => $v) {
                    if ($k === '初始') {
                        continue;
                    }
                    if ((int)$v !== 2) {
                        continue;
                    }
                    $dead = 0;
                    if (is_array($deadCat) && isset($deadCat[$k])) {
                        $dead = (int)$deadCat[$k];
                    }
                    if ($dead === 2) {
                        continue;
                    }
                    $opp = 0;
                    if (is_array($idCat) && isset($idCat[$k]) && (int)$idCat[$k] > 0) {
                        $opp = (int)$idCat[$k];
                    } else {
                        $opp = (int)$k;
                    }
                    if ($opp > 10000000 && $opp !== $pid) {
                        $found = $opp;
                        break;
                    }
                }
            }
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        return $found;
    }

    /**
     * 最近一次 PK 对手。$allowDead 为真时，被打死标记也算（给死亡提示页用）。
     */
    public static function lastOpponent($pid, $allowDead)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return 0;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/pkbl_ini.php';
        if (is_file($f)) {
            include $f;
        }
        $found = 0;
        $foundName = '';
        if (isset($iniFile) && is_object($iniFile)) {
            $pkCat = $iniFile->getCategory('玩家pk');
            $idCat = $iniFile->getCategory('玩家id');
            $deadCat = $iniFile->getCategory('被打死');
            $nameCat = $iniFile->getCategory('玩家名字');
            if (is_array($pkCat)) {
                foreach ($pkCat as $k => $v) {
                    if ($k === '初始') {
                        continue;
                    }
                    if ((int)$v !== 2 && (int)$v !== 4) {
                        continue;
                    }
                    $dead = 0;
                    if (is_array($deadCat) && isset($deadCat[$k])) {
                        $dead = (int)$deadCat[$k];
                    }
                    if (!$allowDead && $dead === 2) {
                        continue;
                    }
                    $opp = 0;
                    if (is_array($idCat) && isset($idCat[$k]) && (int)$idCat[$k] > 0) {
                        $opp = (int)$idCat[$k];
                    } else {
                        $opp = (int)$k;
                    }
                    if ($opp > 10000000 && $opp !== $pid) {
                        $found = $opp;
                        if (is_array($nameCat) && isset($nameCat[$k])) {
                            $foundName = (string)$nameCat[$k];
                        }
                        break;
                    }
                }
            }
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        if ($foundName !== '') {
            $GLOBALS['__pkLastOppName'] = $foundName;
        }
        return $found;
    }

    /** 非战斗页刷新时，返回应拉入的对手 id；否则 0。已被打死、对手已离线或战斗已结束则清场，不再拉进战斗。 */
    public static function shouldPull($pid, $cmdd)
    {
        $cmdd = (int)$cmdd;
        if (in_array($cmdd, self::battlePages(), true)) {
            return 0;
        }
        if (self::isDeadPendingReturn($pid)) {
            self::endFight($pid, self::opponentId($pid));
            return 0;
        }
        $opp = self::pendingOpponent($pid);
        if ($opp <= 0) {
            return 0;
        }
        if (self::isDeadPendingReturn($opp) || self::isPlayerOffline($opp)) {
            self::endFight($pid, $opp);
            return 0;
        }
        return $opp;
    }

    /** 从页面参数里取出对手玩家 id */
    public static function parseOpponent($npcc)
    {
        $npcc = trim((string)$npcc);
        if ($npcc === '') {
            return 0;
        }
        if (strpos($npcc, '_') !== false) {
            $arr = explode('_', $npcc);
            $id = (int)$arr[count($arr) - 1];
            return $id > 10000000 ? $id : 0;
        }
        $id = (int)$npcc;
        return $id > 10000000 ? $id : 0;
    }

    /** 进行中或最近一次 PK 的对手 */
    public static function opponentId($pid)
    {
        $opp = self::pendingOpponent($pid);
        if ($opp <= 0) {
            $opp = self::lastOpponent($pid, true);
        }
        return $opp;
    }

    /** 超过 30 分钟无有效游戏请求视为离线（与全服在线判定一致） */
    public static function isPlayerOffline($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return true;
        }
        $f = dirname(__FILE__) . '/../fqxy/core/player_online.php';
        if (is_file($f)) {
            include_once $f;
        }
        if (!function_exists('xy_player_is_online')) {
            return false;
        }
        return !xy_player_is_online($pid);
    }

    /** 若还停在 PK 页，把最后页面改回场景，避免再上线又进战斗页 */
    public static function resetPkLastPage($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) {
            return;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/user_ini.php';
        if (is_file($f)) {
            include $f;
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $page = (int)$iniFile->getItem('最后页面id', '页面id');
            if ($page === 522 || $page === 523) {
                $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
                $iniFile->updItem('验证信息', array('cmid值' => 2));
            }
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
    }

    /** 清掉一名玩家的 PK 战斗标记，并视情况把最后页面改出战斗页 */
    public static function clearPlayerFight($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return;
        }
        $official = dirname(__FILE__) . '/../fqxy/wj/pk_official.php';
        if (is_file($official)) {
            include_once $official;
        }
        if (function_exists('pk_official_clear_after_battle')) {
            pk_official_clear_after_battle($pid);
        }
        self::resetPkLastPage($pid);
    }

    /** 同时清掉双方的 PK 状态，结束这场战斗 */
    public static function endFight($a, $b = 0)
    {
        $a = (int)$a;
        $b = (int)$b;
        if ($a > 10000000) {
            self::clearPlayerFight($a);
        }
        if ($b > 10000000 && $b !== $a) {
            self::clearPlayerFight($b);
        }
    }

    /** 玩家当前记录的最后页面 id */
    public static function lastPageId($pid)
    {
        $pid = (int)$pid;
        $page = 0;
        if ($pid <= 10000000) {
            return 0;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/user_ini.php';
        if (is_file($f)) {
            include $f;
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $page = (int)$iniFile->getItem('最后页面id', '页面id');
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        return $page;
    }

    /**
     * 已经停在 PK 页，但战斗其实该结束了（已打死、对手离线、标记已空）时返回真，并清场。
     * 从玩家资料新点「发起PK」时最后页面还不是战斗页，不能当成残留战斗清掉。
     */
    public static function shouldLeaveBattle($pid, $cmdd, $npcc)
    {
        $cmdd = (int)$cmdd;
        if ($cmdd !== 522 && $cmdd !== 523) {
            return false;
        }
        if (isset($_GET['from']) && (int)$_GET['from'] === 742) {
            return false;
        }
        $pid = (int)$pid;
        $lastPage = self::lastPageId($pid);
        if ($lastPage !== 522 && $lastPage !== 523) {
            return false;
        }
        $opp = self::parseOpponent($npcc);
        if ($opp <= 0) {
            $opp = self::opponentId($pid);
        }
        if (self::isDeadPendingReturn($pid)) {
            self::endFight($pid, $opp);
            return true;
        }
        if ($opp > 0 && (self::isDeadPendingReturn($opp) || self::isPlayerOffline($opp))) {
            self::endFight($pid, $opp);
            return true;
        }
        $pending = self::pendingOpponent($pid);
        if ($pending > 0) {
            return false;
        }
        if ($opp > 0 && self::sameFight($pid, $opp)) {
            return false;
        }
        self::endFight($pid, $opp);
        return true;
    }

    /**
     * 将被打死方身上约 1/1000 的背包银两转给赢方。
     * 返回实际转移数量（整数，字符串或 0）。
     */
    public static function stealSilver($loser, $winner)
    {
        $loser = (int)$loser;
        $winner = (int)$winner;
        if ($loser <= 10000000 || $winner <= 10000000 || $loser === $winner) {
            return 0;
        }
        if (!empty($GLOBALS['__pkSilverDone'])) {
            return isset($GLOBALS['__pkSilverGain']) ? $GLOBALS['__pkSilverGain'] : 0;
        }
        $itemView = dirname(__FILE__) . '/../fqxy/wp/item_view.php';
        if (is_file($itemView)) {
            require_once $itemView;
        }
        if (!function_exists('iv_silver') || !function_exists('iv_silver_add')) {
            return 0;
        }
        $bal = iv_silver($loser);
        $take = '0';
        if (function_exists('bcdiv')) {
            $take = bcdiv((string)$bal, '1000', 0);
        } else {
            $take = (string)floor(((float)$bal) / 1000);
        }
        if ($take === '' || $take === '0' || !preg_match('/^\d+$/', (string)$take)) {
            $GLOBALS['__pkSilverDone'] = 1;
            $GLOBALS['__pkSilverGain'] = 0;
            return 0;
        }
        $left = iv_silver_add($loser, '-' . $take);
        if ($left === false) {
            $GLOBALS['__pkSilverDone'] = 1;
            $GLOBALS['__pkSilverGain'] = 0;
            return 0;
        }
        $got = iv_silver_add($winner, '+' . $take);
        if ($got === false) {
            // 退回，避免只扣不给
            iv_silver_add($loser, '+' . $take);
            $GLOBALS['__pkSilverDone'] = 1;
            $GLOBALS['__pkSilverGain'] = 0;
            return 0;
        }
        $GLOBALS['__pkSilverDone'] = 1;
        $GLOBALS['__pkSilverGain'] = $take;
        return $take;
    }

    /** 主城/都城等安全区地图（场景名带「危」的格子除外，允许 PK） */
    public static function cityMaps()
    {
        return array(
            0,  // 渔村
            1,  // 长安城
            24, // 傲来国
            25, // 宝象国
            26, // 乌鸡国
            27, // 车迟国
            28, // 女儿国
            29, // 祭赛国
            30, // 朱紫国
            41, // 比丘国
            62, // 凤仙郡
            63, // 玉华郡
            64, // 金平府
            68, // 天竺国
            70, // 开封
        );
    }

    public static function isSafeZone($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === 22 && ($dty === 22 || $dty === 23)) {
            return true;
        }
        if ($dtx === 1 && ($dty === 46 || $dty === 47)) {
            return true;
        }
        if (!in_array($dtx, self::cityMaps(), true)) {
            return false;
        }
        $name = '';
        $ms = dirname(__FILE__) . '/MapStore.php';
        if (is_file($ms)) {
            require_once $ms;
        }
        if (class_exists('MapStore', false)) {
            $loc = MapStore::loc($dtx, $dty, 0);
            if (is_array($loc) && isset($loc['name'])) {
                $name = (string)$loc['name'];
            }
        }
        if ($name !== '' && (function_exists('mb_strpos') ? mb_strpos($name, '危', 0, 'UTF-8') : strpos($name, '危')) !== false) {
            return false;
        }
        return true;
    }

    public static function playerPos($pid)
    {
        $pid = (int)$pid;
        $out = array(0, 0);
        if ($pid <= 0) {
            return $out;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/user_ini.php';
        if (is_file($f)) {
            include $f;
        }
        if (isset($iniFile) && is_object($iniFile)) {
            $out[0] = (int)$iniFile->getItem('地图坐标', 'x');
            $out[1] = (int)$iniFile->getItem('地图坐标', 'y');
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        return $out;
    }

    /** 被打死后尚未点「返回游戏」 */
    public static function isDeadPendingReturn($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return false;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/pkbl_ini.php';
        if (is_file($f)) {
            include $f;
        }
        $dead = false;
        if (isset($iniFile) && is_object($iniFile)) {
            $init = $iniFile->getItem('被打死', '初始');
            if ((int)$init === 999) {
                $dead = true;
            } else {
                $cat = $iniFile->getCategory('被打死');
                if (is_array($cat)) {
                    foreach ($cat as $k => $v) {
                        if ($k === '初始') {
                            continue;
                        }
                        if ((int)$v === 2 || (int)$v === 999) {
                            $dead = true;
                            break;
                        }
                    }
                }
            }
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        return $dead;
    }

    /** 正在打怪，或正在与别人 PK */
    public static function isInCombat($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 10000000) {
            return false;
        }
        if (self::pendingOpponent($pid) > 0) {
            return true;
        }
        global $wjid, $iniFile;
        $saveWj = isset($wjid) ? $wjid : null;
        $saveIni = isset($iniFile) ? $iniFile : null;
        $wjid = $pid;
        $f = dirname(__FILE__) . '/../fqxy/ini/npc_ini.php';
        if (is_file($f)) {
            include $f;
        }
        $page = 0;
        if (isset($iniFile) && is_object($iniFile)) {
            $page = (int)$iniFile->getItem('怪物2号属性', '初始');
        }
        $wjid = $saveWj;
        $iniFile = $saveIni;
        // xy010 战斗中写入 10；旧 PK 页可能是 389
        if ($page === 10 || $page === 389) {
            return true;
        }
        return false;
    }

    public static function isBusy($pid)
    {
        return self::isDeadPendingReturn($pid) || self::isInCombat($pid);
    }

    /**
     * 新发起 PK 时的拦截原因。空字符串表示可以开打。
     * 主城仍显示「发起PK」，点下去才提示安全区；被打死未返回或正在战斗则提示对方正忙。
     */
    public static function startPkBlockReason($attacker, $target)
    {
        $attacker = (int)$attacker;
        $target = (int)$target;
        $pos = self::playerPos($attacker);
        if (self::isSafeZone($pos[0], $pos[1])) {
            return '当前安全区不允许PK！';
        }
        $tpos = self::playerPos($target);
        if (self::isSafeZone($tpos[0], $tpos[1])) {
            return '当前安全区不允许PK！';
        }
        if (self::isBusy($target)) {
            return '对方正忙，等会再来吧';
        }
        return '';
    }
}

}
