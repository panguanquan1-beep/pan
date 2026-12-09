<?php
require_once __DIR__ . '/wan.php';

/**
 * 宠物系统（对照 西游踏凌霄 / 再梦西游 截图）
 * PHP 5.6：不用 ??、标量类型、类型属性。
 */
if (!class_exists('PlayerSqlCompat', false)) {
    class_exists('PlayerSqlCompat');
}
if (!class_exists('DbIniStore', false)) {
    class_exists('DbIniStore');
}
if (!class_exists('PetEquipSystem', false)) {
    class_exists('PetEquipSystem');
}

class PetSystem
{
    const CAP = 8;
    const PAGE_CAREER = 815;
    const PAGE_TOOL = 816;
    const PAGE_RECYCLE = 817;
    const PAGE_RECYCLE_OK = 818;
    const PAGE_SKILL = 819;
    const PAGE_USE_BAG = 821;
    const PAGE_USE_APPLY = 822;
    const PAGE_BOARD = 823;
    const PAGE_BEAD = 824;

    public static function expNeed($level)
    {
        $n = ((int)$level) + 1;
        return $n * $n * $n * 10;
    }

    public static function h($s)
    {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }

    public static function ensureSchema()
    {
        static $done = false;
        if ($done) return true;
        class_exists('PatchFlag');
        $flag = 'pet_' . md5('cwjy|cwzy|cwmrjn|xy_player_cwjn|xy_player_cw_bonus|hundun11518');
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return true;
        }
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        $db = ItemDb::conn();
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $flag)) {
            $done = true;
            return true;
        }
        $cols = array(
            'cwjy' => "ALTER TABLE `xy_player_cw` ADD COLUMN `cwjy` BIGINT NOT NULL DEFAULT 0 COMMENT '宠物经验'",
            'cwzy' => "ALTER TABLE `xy_player_cw` ADD COLUMN `cwzy` TINYINT NOT NULL DEFAULT 0 COMMENT '宠物职业 0未选 1将军府 2龙宫 3方寸山'",
            'cwmrjn' => "ALTER TABLE `xy_player_cw` ADD COLUMN `cwmrjn` VARCHAR(64) NOT NULL DEFAULT '' COMMENT '默认主动技能'",
        );
        foreach ($cols as $name => $sql) {
            $r = @$db->query("SHOW COLUMNS FROM `xy_player_cw` LIKE '" . $db->real_escape_string($name) . "'");
            if (!$r || $r->num_rows === 0) {
                @$db->query($sql);
            }
        }
        $t = @$db->query("SHOW TABLES LIKE 'xy_player_cwjn'");
        if (!$t || $t->num_rows === 0) {
            @$db->query("CREATE TABLE IF NOT EXISTS `xy_player_cwjn` (
  `wjid` bigint(20) NOT NULL DEFAULT 0,
  `cwid` varchar(64) NOT NULL DEFAULT '' COMMENT '宠物键',
  `jnid` int(11) NOT NULL DEFAULT 0 COMMENT '技能id',
  `jnmz` varchar(64) NOT NULL DEFAULT '' COMMENT '技能名',
  `jndj` int(11) NOT NULL DEFAULT 1 COMMENT '技能等级',
  `jnxs` int(11) NOT NULL DEFAULT 1 COMMENT '伤害系数',
  `jnsl` int(11) NOT NULL DEFAULT 0 COMMENT '熟练度',
  `jnlx` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0被动 1主动',
  KEY `idx_wjid_cwid` (`wjid`,`cwid`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='宠物技能'");
        }
        $t2 = @$db->query("SHOW TABLES LIKE 'xy_player_cw_bonus'");
        if (!$t2 || $t2->num_rows === 0) {
            @$db->query("CREATE TABLE IF NOT EXISTS `xy_player_cw_bonus` (
  `wjid` bigint(20) NOT NULL DEFAULT 0,
  `cwid` varchar(64) NOT NULL DEFAULT '' COMMENT '宠物键',
  `attr_key` varchar(64) NOT NULL DEFAULT '',
  `value` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`wjid`,`cwid`(32),`attr_key`),
  KEY `idx_wjid_cwid` (`wjid`,`cwid`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='宠物丹药加成与使用次数'");
        }
        self::ensureHundunEgg($db);
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        $done = true;
        return true;
    }

    const HUNDUN_EGG_ID = 11518;
    const HUNDUN_SPECIES = 8;

    /** 若未跑 081 SQL，运行时补上【混沌战神宠物蛋】定义 */
    public static function ensureHundunEgg($db = null)
    {
        if (!class_exists('ItemDb', false)) {
            require_once __DIR__ . '/ItemDb.php';
        }
        if ($db === null) {
            $db = ItemDb::conn();
        }
        if (!$db) return false;
        $sql = "INSERT INTO `item_def`
  (`id`,`name`,`category_id`,`type_text`,`description`,`bind`,`bind_type`,`trade_type`,
   `weight`,`level_req`,`stackable`,`max_stack`,`usable`,`consume_on_use`,`effect_type`,`effect_x`,
   `can_sell`,`can_drop`,`enabled`)
VALUES
  (11518,'【混沌战神宠物蛋】',3,'消耗品','使用可以获得宠物！',1,1,1,
   0,1,1,99999999,1,1,'pet_egg',8,
   0,1,1)
ON DUPLICATE KEY UPDATE
  `name`=VALUES(`name`),`category_id`=VALUES(`category_id`),`type_text`=VALUES(`type_text`),
  `description`=VALUES(`description`),`bind`=VALUES(`bind`),`bind_type`=VALUES(`bind_type`),
  `trade_type`=VALUES(`trade_type`),`weight`=VALUES(`weight`),`level_req`=VALUES(`level_req`),
  `stackable`=VALUES(`stackable`),`max_stack`=VALUES(`max_stack`),`usable`=VALUES(`usable`),
  `consume_on_use`=VALUES(`consume_on_use`),`effect_type`=VALUES(`effect_type`),`effect_x`=VALUES(`effect_x`),
  `can_sell`=VALUES(`can_sell`),`can_drop`=VALUES(`can_drop`),`enabled`=VALUES(`enabled`)";
        @$db->query($sql);
        return true;
    }

    public static function loadIni($pid)
    {
        global $wjid, $iniFile;
        $old = $wjid;
        $wjid = (int)$pid;
        include "./State/cw_ini.php";
        $wjid = $old;
        self::syncExt($pid, $iniFile);
        return $iniFile;
    }

    /**
     * 把职业/经验/默认技能在 ini 与表之间对齐。
     * 旧档经验只在 ini 里：若表里还是 0 而 ini 有经验，先把 ini 写进表，避免冲掉。
     */
    public static function syncExt($pid, $ini)
    {
        if (!$ini) return;
        self::ensureSchema();
        $ids = self::petIds($ini);
        if (!$ids) return;
        foreach ($ids as $petId) {
            $rid = self::rowId($petId);
            if ($rid <= 0) continue;
            $rs = PlayerSqlCompat::query("select * from xy_player_cw where wjid=" . (int)$pid . " and id=" . $rid);
            $row = $rs ? mysql_fetch_array($rs) : false;
            $dbExp = ($row && isset($row['cwjy'])) ? (int)$row['cwjy'] : 0;
            $dbZy = ($row && isset($row['cwzy'])) ? (int)$row['cwzy'] : 0;
            $dbMr = ($row && isset($row['cwmrjn'])) ? (string)$row['cwmrjn'] : '';
            $iniExp = (int)$ini->getItem('宠物经验', $petId);
            $iniZyRaw = $ini->getItem('宠物职业', $petId);
            $iniMr = $ini->getItem('宠物默认技能', $petId);
            $hasZy = !($iniZyRaw === null || $iniZyRaw === false || $iniZyRaw === '');
            $iniZy = $hasZy ? (int)$iniZyRaw : $dbZy;
            if ($iniMr === null || $iniMr === false) $iniMr = $dbMr;
            $fields = array();
            if ($dbExp == 0 && $iniExp > 0) {
                $fields['cwjy'] = $iniExp;
            } else if ($dbExp > 0 && $iniExp == 0) {
                $ini->updItem('宠物经验', array($petId => $dbExp));
            }
            if (!$hasZy && $dbZy > 0) {
                $ini->updItem('宠物职业', array($petId => $dbZy));
            } else if ($hasZy && $iniZy != $dbZy) {
                $fields['cwzy'] = $iniZy;
            } else if (!$hasZy) {
                $ini->updItem('宠物职业', array($petId => $dbZy));
            }
            if ((string)$iniMr === '' && $dbMr !== '') {
                $ini->updItem('宠物默认技能', array($petId => $dbMr));
            } else if ((string)$iniMr !== '' && (string)$iniMr !== $dbMr) {
                $fields['cwmrjn'] = (string)$iniMr;
            }
            // 表里还没有这一只时，不要把缓存里的出战标记改回休息。
            if ($row && isset($row['cwcz'])) {
                $dbCz = (int)$row['cwcz'];
                if ($dbCz !== 2 && $dbCz !== 3) $dbCz = 1;
                $iniCz = (string)$ini->getItem('宠物出战状态', $petId);
                if ($iniCz !== (string)$dbCz) {
                    $ini->updItem('宠物出战状态', array($petId => (string)$dbCz));
                }
            }
            if ($fields) self::saveFields($pid, $petId, $fields);
        }
    }

    /**
     * 这场战斗该带哪只宠物。先看缓存里的出战标记，没有再看表。
     * 表里是出战、缓存还停在休息时，把缓存改过来，战斗才能读到。
     */
    public static function battleOutId($pid, $ini = null)
    {
        $pid = (int)$pid;
        if (!$ini) $ini = self::loadIni($pid);
        $id = self::outPetId($ini);
        if ($id !== '') return $id;
        if ($pid <= 0) return '';
        self::ensureSchema();
        $rs = PlayerSqlCompat::query('select cwid,id from xy_player_cw where wjid=' . $pid . ' and cwcz=2 order by id limit 1');
        $row = ($rs && function_exists('mysql_fetch_array')) ? mysql_fetch_array($rs) : false;
        if (!$row) return '';
        $cwid = isset($row['cwid']) ? (int)$row['cwid'] : (isset($row[0]) ? (int)$row[0] : 0);
        $rid = isset($row['id']) ? (int)$row['id'] : (isset($row[1]) ? (int)$row[1] : 0);
        if ($cwid <= 0 || $rid <= 0) return '';
        $id = $cwid . '_' . $rid;
        $ids = self::petIds($ini);
        if (!in_array($id, $ids, true)) {
            if (class_exists('DbIniStore', false)) DbIniStore::unlinkPath('ache/' . $pid . '/cw.ini');
            $ini = self::loadIni($pid);
            $again = self::outPetId($ini);
            return $again !== '' ? $again : $id;
        }
        $ini->updItem('宠物出战状态', array($id => '2'));
        return $id;
    }

    /** 宠物阵亡或收回时，把表里的出战标记清掉，避免下一场又被带上。 */
    public static function markRest($pid, $petId)
    {
        $rid = self::rowId($petId);
        if ($rid <= 0) return;
        self::ensureSchema();
        PlayerSqlCompat::query('update xy_player_cw set cwcz=1 where wjid=' . (int)$pid . ' and id=' . $rid);
    }

    public static function petIds($ini)
    {
        $ids = array();
        if (!$ini) return $ids;
        $cat = $ini->getCategory('序列');
        if (!is_array($cat)) {
            $cat = $ini->getCategory('宠物id');
        }
        if (!is_array($cat)) return $ids;
        $keys = array();
        foreach ($cat as $k => $v) {
            if ((string)$k === '初始') continue;
            $keys[] = (string)$k;
        }
        // 序列值为排序号，键才是宠物id
        if ($ini->getCategory('序列')) {
            $seq = $ini->getCategory('序列');
            $pairs = array();
            foreach ($keys as $k) {
                $pairs[] = array((int)$seq[$k], $k);
            }
            usort($pairs, function ($a, $b) {
                if ($a[0] == $b[0]) return 0;
                return ($a[0] < $b[0]) ? -1 : 1;
            });
            foreach ($pairs as $p) $ids[] = $p[1];
            return $ids;
        }
        return $keys;
    }

    public static function countPets($ini)
    {
        return count(self::petIds($ini));
    }

    public static function isOut($ini, $petId)
    {
        $st = $ini->getItem('宠物出战状态', $petId);
        return (string)$st === '2';
    }

    public static function outPetId($ini)
    {
        $cat = $ini->getCategory('宠物出战状态');
        if (!is_array($cat)) return '';
        foreach ($cat as $k => $v) {
            if ((string)$k === '初始') continue;
            if ((string)$v === '2') return (string)$k;
        }
        return '';
    }

    public static function item($ini, $sec, $petId, $default)
    {
        $v = $ini->getItem($sec, $petId);
        if ($v === null || $v === false || $v === '') return $default;
        return $v;
    }

    public static function originalName($ini, $petId)
    {
        return (string)self::item($ini, '宠物原始名字', $petId, '');
    }

    public static function nickName($ini, $petId)
    {
        $n = (string)self::item($ini, '宠物名字', $petId, '');
        if ($n === '无' || $n === '123') return '';
        return $n;
    }

    /** 列表/标题用显示名：有自定义昵称则 昵称:【原名】，否则 【原名】或已带括号的原名 */
    public static function displayName($ini, $petId)
    {
        $orig = self::originalName($ini, $petId);
        $nick = self::nickName($ini, $petId);
        if ($nick !== '' && $nick !== $orig) {
            return self::h($nick) . ':【' . self::h($orig) . '】';
        }
        if ($orig === '') $orig = $nick;
        if (strpos($orig, '【') !== false) return self::h($orig);
        return '【' . self::h($orig) . '】';
    }

    public static function careerId($ini, $petId)
    {
        return (int)self::item($ini, '宠物职业', $petId, 0);
    }

    public static function careerTitle($cid)
    {
        $map = array(
            1 => '将军府神兽',
            2 => '龙宫神兽',
            3 => '方寸山神兽',
        );
        return isset($map[(int)$cid]) ? $map[(int)$cid] : '';
    }

    public static function defaultSkill($ini, $petId)
    {
        return (string)self::item($ini, '宠物默认技能', $petId, '');
    }

    /** 主人等级：zt.ini 玩家信息 等级，读不到再试 PlayerDb。 */
    public static function playerLevel($pid)
    {
        $pid = (int)$pid;
        $lv = 0;
        if (!class_exists('iniFile', false)) {
            $ic = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($ic)) include_once $ic;
        }
        if (class_exists('iniFile', false)) {
            $f = new iniFile('ache/' . $pid . '/zt.ini');
            $lv = (int)$f->getItem('玩家信息', '等级');
        }
        if ($lv <= 0) {
            class_exists('PlayerDb');
            if (class_exists('PlayerDb', false)) {
                $ch = PlayerDb::char($pid);
                if ($ch && isset($ch['level'])) $lv = (int)$ch['level'];
            }
        }
        return $lv;
    }

    /** 现有解封上限（cwjfdj.php）；没有或为 0 时不加这层限制。 */
    public static function jiefengCap()
    {
        global $jfdj, $wjjfdj, $wjjfdj1;
        $oldJ = isset($jfdj) ? $jfdj : null;
        $oldW = isset($wjjfdj) ? $wjjfdj : null;
        $oldW1 = isset($wjjfdj1) ? $wjjfdj1 : null;
        include "./Battle/cwjfdj.php";
        $cap = isset($jfdj) ? (int)$jfdj : 0;
        if ($oldJ !== null) $jfdj = $oldJ;
        if ($oldW !== null) $wjjfdj = $oldW;
        if ($oldW1 !== null) $wjjfdj1 = $oldW1;
        return $cap;
    }

    /**
     * 宠物等级上限：永远比主人低 5 级，且不超过现有解封上限。
     * cap = min(max(1, playerLevel-5), 解封cap>0 ? 解封cap : 该值)
     * 主人不足 6 级时上限为 1，不能再升。
     */
    public static function levelCap($pid = 0)
    {
        if ((int)$pid <= 0) {
            global $wjid;
            $pid = isset($wjid) ? (int)$wjid : 0;
        }
        $ownerCap = self::playerLevel($pid) - 5;
        if ($ownerCap < 1) $ownerCap = 1;
        $jf = self::jiefengCap();
        if ($jf > 0 && $jf < $ownerCap) return $jf;
        return $ownerCap;
    }

    public static function capHitMessage($pid)
    {
        $cap = self::levelCap($pid);
        $jf = self::jiefengCap();
        $ownerCap = self::playerLevel($pid) - 5;
        if ($ownerCap < 1) $ownerCap = 1;
        if ($jf > 0 && $cap == $jf && $jf <= $ownerCap) {
            return "当前宠物等级已达到目前未解封等级" . $cap . "级（无法获得经验）";
        }
        return "宠物等级需比主人低5级（当前上限" . $cap . "级）";
    }

    public static function rowId($petId)
    {
        $arr = explode('_', (string)$petId);
        return isset($arr[1]) ? (int)$arr[1] : 0;
    }

    /** 宠物键 8_12 里的物种 cwid */
    public static function speciesId($petId)
    {
        $arr = explode('_', (string)$petId);
        return isset($arr[0]) ? (int)$arr[0] : 0;
    }

    public static function saveFields($pid, $petId, $fields)
    {
        self::ensureSchema();
        $rid = self::rowId($petId);
        if ($rid <= 0 || !is_array($fields) || !$fields) return false;
        $sets = array();
        $map = array(
            'cwdj' => 'cwdj',
            'cwjy' => 'cwjy',
            'cwzy' => 'cwzy',
            'cwmrjn' => 'cwmrjn',
            'cwcz' => 'cwcz',
        );
        foreach ($fields as $k => $v) {
            if (!isset($map[$k])) continue;
            if ($k === 'cwmrjn') {
                $sets[] = "cwmrjn='" . addslashes((string)$v) . "'";
            } else {
                $sets[] = $map[$k] . '=' . (int)$v;
            }
        }
        if (!$sets) return false;
        PlayerSqlCompat::query('set names utf8');
        PlayerSqlCompat::query('update xy_player_cw set ' . implode(',', $sets) . ' where wjid=' . (int)$pid . ' and id=' . $rid);
        return true;
    }

    public static function setIni($ini, $sec, $petId, $val)
    {
        if ($ini) $ini->updItem($sec, array($petId => $val));
    }

    public static function persistExpLevel($pid, $petId, $ini, $level, $exp)
    {
        self::saveFields($pid, $petId, array('cwdj' => (int)$level, 'cwjy' => (int)$exp));
        self::setIni($ini, '宠物等级', $petId, (int)$level);
        self::setIni($ini, '宠物经验', $petId, (int)$exp);
    }

    public static function persistCareer($pid, $petId, $ini, $cid)
    {
        self::saveFields($pid, $petId, array('cwzy' => (int)$cid));
        self::setIni($ini, '宠物职业', $petId, (int)$cid);
    }

    public static function persistDefaultSkill($pid, $petId, $ini, $name)
    {
        self::saveFields($pid, $petId, array('cwmrjn' => (string)$name));
        self::setIni($ini, '宠物默认技能', $petId, (string)$name);
    }

    public static function clearStatCache($pid, $petId)
    {
        $base = hxxy_wan() . '/fqxy/ache/' . (int)$pid;
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath($base . '/cwztt_' . $petId . '.ini');
        }
    }

    /** 重建计算属性，并把当前生命同步为新上限 */
    public static function refreshStats($pid, $petId, $ini)
    {
        global $wjid, $zbid, $cwidd, $iniFile, $cwxx1;
        self::clearStatCache($pid, $petId);
        $oldW = $wjid;
        $oldZ = isset($zbid) ? $zbid : null;
        $oldIni = isset($iniFile) ? $iniFile : null;
        $wjid = (int)$pid;
        $zbid = $petId;
        $cwidd = $petId;
        include "./Battle/cwztt.php";
        $maxhp = 0;
        if (isset($cwxx1['血'])) $maxhp = (int)$cwxx1['血'];
        if ($ini) {
            if ($maxhp > 0) {
                $ini->updItem('宠物hp', array($petId => $maxhp));
                $ini->updItem('宠物maxhp', array($petId => $maxhp));
            }
        }
        $wjid = $oldW;
        if ($oldZ !== null) $zbid = $oldZ;
        if ($oldIni !== null) $iniFile = $oldIni;
        return isset($cwxx1) ? $cwxx1 : array();
    }

    public static function stats($pid, $petId)
    {
        global $wjid, $zbid, $cwidd, $iniFile, $cwxx1;
        $oldW = $wjid;
        $oldZ = isset($zbid) ? $zbid : null;
        $oldIni = isset($iniFile) ? $iniFile : null;
        $wjid = (int)$pid;
        $zbid = $petId;
        $cwidd = $petId;
        include "./Battle/cwztt.php";
        $wjid = $oldW;
        if ($oldZ !== null) $zbid = $oldZ;
        if ($oldIni !== null) $iniFile = $oldIni;
        return isset($cwxx1) ? $cwxx1 : array();
    }

    /**
     * 强制升级：仅当经验已够升 1 级但没有自动升时，做一次普通升级（扣 need、留余经验）。
     * 返回 true=已升级，'cap'=已到上限，false=经验不够（静默）。
     */
    public static function forceLevelUp($pid, $petId, $ini)
    {
        $lv = (int)self::item($ini, '宠物等级', $petId, 1);
        $exp = (int)self::item($ini, '宠物经验', $petId, 0);
        $cap = self::levelCap($pid);
        $need = self::expNeed($lv);
        if ($cap > 0 && $lv >= $cap) return 'cap';
        if ($exp < $need) return false;
        $exp = $exp - $need;
        $lv = $lv + 1;
        self::persistExpLevel($pid, $petId, $ini, $lv, $exp);
        self::refreshStats($pid, $petId, $ini);
        return true;
    }

    /**
     * 给宠物加经验并按新公式连续升级。
     * $times3=false 时不加战斗里的 3 倍。
     * 返回 array(level, exp, gained, levels)。
     */
    public static function addExp($pid, $petId, $ini, $gained, $useBattleMul)
    {
        $gained = (int)$gained;
        if ($useBattleMul) $gained = $gained * 3;
        $lv = (int)self::item($ini, '宠物等级', $petId, 1);
        $exp = (int)self::item($ini, '宠物经验', $petId, 0);
        $cap = self::levelCap($pid);
        $exp = $exp + $gained;
        $up = 0;
        $hitCap = false;
        while (true) {
            $need = self::expNeed($lv);
            if ($cap > 0 && $lv >= $cap && $exp >= $need) {
                $exp = $need;
                $hitCap = true;
                break;
            }
            if ($exp >= $need) {
                $exp = $exp - $need;
                $lv = $lv + 1;
                $up++;
            } else {
                break;
            }
        }
        self::persistExpLevel($pid, $petId, $ini, $lv, $exp);
        if ($up > 0) self::refreshStats($pid, $petId, $ini);
        return array('level' => $lv, 'exp' => $exp, 'gained' => $gained, 'levels' => $up, 'cap' => $hitCap);
    }

    public static function skillCatalog()
    {
        return array(
            1 => array(
                'id' => 1,
                'name' => '击晕',
                'type' => 0,
                'desc' => "【被动】:宠物使用击晕、持久蹦跶、群冰、狂暴、神力、地狱火、黄金龙·龙游九天、裂云技能时有几率触发！\n有一定几率击晕对手一回合！(击晕几率随着技能等级提升，通过熟练度提升技能等级（1~3级）需要设为主动默认)",
            ),
            2 => array(
                'id' => 2,
                'name' => '普攻[npc]',
                'type' => 1,
                'desc' => '',
            ),
            201 => array(
                'id' => 201,
                'name' => '战神冲击',
                'type' => 1,
                'desc' => "混沌战神向对手发起冲击！\n(pk专用)\n基础伤害:\n会对敌方造成敌方最大生命值*0.005+自身最大生命值*0.001*技能等级的真实伤害！（无视防御的真实伤害）\n在打怪时伤害为0！\n升级条件:技能熟练度大于技能等级x350，【灵兽灵石】x技能等级，技能等级上限100级！",
            ),
            202 => array(
                'id' => 202,
                'name' => '神力',
                'type' => 1,
                'desc' => '',
            ),
            203 => array(
                'id' => 203,
                'name' => '霸王',
                'type' => 1,
                'desc' => '',
            ),
            204 => array(
                'id' => 204,
                'name' => '飞鸟',
                'type' => 1,
                'desc' => '',
            ),
            205 => array(
                'id' => 205,
                'name' => '无坚不摧',
                'type' => 1,
                'desc' => '',
            ),
        );
    }

    /** 新宠物默认技能 id 列表（即展示顺序） */
    public static function defaultSkillIds($species)
    {
        if ((int)$species === self::HUNDUN_SPECIES) {
            return array(201, 2);
        }
        return array(1, 2);
    }

    public static function skills($pid, $petId)
    {
        self::ensureSchema();
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $db = ItemDb::conn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $rs = $db->query("SELECT * FROM `xy_player_cwjn` WHERE wjid={$pid} AND cwid='{$esc}' ORDER BY jnid ASC");
        $out = array();
        if ($rs) {
            while ($r = $rs->fetch_assoc()) $out[] = $r;
        }
        return $out;
    }

    public static function skillsForPage($pid, $petId)
    {
        $list = self::skills($pid, $petId);
        $order = self::defaultSkillIds(self::speciesId($petId));
        $rank = array();
        foreach ($order as $i => $id) {
            $rank[(int)$id] = $i;
        }
        usort($list, function ($a, $b) use ($rank) {
            $ia = (int)$a['jnid'];
            $ib = (int)$b['jnid'];
            $ra = isset($rank[$ia]) ? $rank[$ia] : (1000 + $ia);
            $rb = isset($rank[$ib]) ? $rank[$ib] : (1000 + $ib);
            if ($ra == $rb) return 0;
            return ($ra < $rb) ? -1 : 1;
        });
        return $list;
    }

    public static function grantDefaultSkills($pid, $petId)
    {
        self::ensureSchema();
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $db = ItemDb::conn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $cat = self::skillCatalog();
        $ids = self::defaultSkillIds(self::speciesId($petId));
        $have = array();
        foreach (self::skills($pid, $petId) as $row) {
            $have[(int)$row['jnid']] = $row;
        }
        $added = false;
        foreach ($ids as $id) {
            $id = (int)$id;
            if (isset($have[$id])) continue;
            if (!isset($cat[$id])) continue;
            $sk = $cat[$id];
            $name = $db->real_escape_string($sk['name']);
            $db->query("INSERT INTO `xy_player_cwjn` (wjid,cwid,jnid,jnmz,jndj,jnxs,jnsl,jnlx) VALUES ({$pid},'{$esc}'," . $id . ",'{$name}',1,1,0," . (int)$sk['type'] . ")");
            $added = true;
        }
        return $added || count($have) > 0;
    }

    public static function hatchPrecheck($pid)
    {
        self::ensureSchema();
        $ini = self::loadIni($pid);
        if (self::countPets($ini) >= self::CAP) {
            return '对不起，你的宠物背包已满了！请及时清理，以免错过绝世好宠哦';
        }
        return '';
    }

    /** 按物种孵化一只宠物，写入 cw{wjid}（与 ini_pzz034 同一路径） */
    public static function hatchEgg($pid, $speciesCwid)
    {
        $pid = (int)$pid;
        $speciesCwid = (int)$speciesCwid;
        $deny = self::hatchPrecheck($pid);
        if ($deny !== '') {
            return array('ok' => 0, 'html' => '<font color=red>' . $deny . '</font><br/>');
        }

        global $wjid, $cwid, $nname, $ndj, $iniFile;
        $oldWjid = isset($wjid) ? $wjid : null;
        $oldCwid = isset($cwid) ? $cwid : null;
        $wjid = $pid;
        $cwid = $speciesCwid;

        $cwd = getcwd();
        $cwDir = hxxy_play() . '/Pet';
        if (is_dir($cwDir)) {
            chdir($cwDir);
        }
        $nname = '';
        $ndj = 1;
        if (is_file('cwxx.php')) {
            include 'cwxx.php';
        }
        if ($cwd) chdir($cwd);

        if (!isset($nname) || $nname === '' || !isset($cwid) || $cwid === '') {
            if ($oldWjid !== null) $wjid = $oldWjid;
            if ($oldCwid !== null) $cwid = $oldCwid;
            return array('ok' => 0, 'html' => '<font color=black>对不起！这只宠物有误联系GM解决</font><br/>');
        }

        // 随机变异 / 品质（与 ini_pzz034 相同）
        $cwxj = 0;
        $cwcz = 1;
        $cwby = 1;
        $cwxb = 1;
        $bz = rand(1, 100);
        if ($bz >= 1 && $bz <= 50) {
            $cwby = 2;
            $bz = rand(1, 100);
            if ($bz >= 1 && $bz <= 50) {
                $cwby = 3;
                $bz = rand(1, 100);
                if ($bz >= 1 && $bz <= 50) {
                    $cwby = 4;
                    $bz = rand(1, 100);
                    if ($bz >= 1 && $bz <= 50) {
                        $cwby = 5;
                        $bz = rand(1, 100);
                        if ($bz >= 1 && $bz <= 50) {
                            $cwby = 6;
                        }
                    }
                }
            }
        }
        $bz = rand(1, 100);
        if ($bz >= 1 && $bz <= 50) {
            $cwxb = 2;
            $bz = rand(1, 100);
            if ($bz >= 1 && $bz <= 50) {
                $cwxb = 3;
                $bz = rand(1, 100);
                if ($bz >= 1 && $bz <= 50) {
                    $cwxb = 4;
                    $bz = rand(1, 100);
                    if ($bz >= 1 && $bz <= 50) {
                        $cwxb = 5;
                        $bz = rand(1, 100);
                        if ($bz >= 1 && $bz <= 50) {
                            $cwxb = 6;
                        }
                    }
                }
            }
        }

        $mysql = hxxy_play() . '/Sql/mysql.php';
        if (is_file($mysql)) {
            include $mysql;
        }
        $q2 = 'cw' . $pid;
        PlayerSqlCompat::query('set names utf8');
        $sql1 = PlayerSqlCompat::query("select MAX(id) from $q2");
        $abc = $sql1 ? mysql_fetch_array($sql1) : false;
        $maxid = ($abc && $abc[0] !== '' && $abc[0] !== null) ? $abc[0] : 0;
        $maxidd = $maxid + 1;
        $nnameEsc = addslashes($nname);
        $sql = "insert into $q2 (id,cwid,cwmz,cwdj,cwxj,cwby,cwxb,cwcz)  values('$maxidd','$cwid','$nnameEsc','$ndj','$cwxj','$cwby','$cwxb','$cwcz')";
        if (!PlayerSqlCompat::query($sql)) {
            if ($oldWjid !== null) $wjid = $oldWjid;
            if ($oldCwid !== null) $cwid = $oldCwid;
            return array('ok' => 0, 'html' => '<font color=black>对不起！这只宠物有误联系GM解决</font><br/>');
        }

        $inina = 'cw.ini';
        $path = 'ache/' . $pid;
        $ininame = $path . '/' . $inina;
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath($ininame);
        }
        $petId = $cwid . '_' . $maxidd;
        self::ensureSchema();
        self::grantDefaultSkills($pid, $petId);
        $ini = self::loadIni($pid);
        self::persistDefaultSkill($pid, $petId, $ini, '普攻[npc]');

        $cw04x = $cwxb;
        if ($cw04x == 1) {
            $cw04x = '普品';
        } elseif ($cw04x == 2) {
            $cw04x = '极品';
        } elseif ($cw04x == 3) {
            $cw04x = '灵品';
        } elseif ($cw04x == 4) {
            $cw04x = '仙品';
        } elseif ($cw04x == 5) {
            $cw04x = '神品';
        } elseif ($cw04x == 6) {
            $cw04x = '圣品';
        } else {
            $cw04x = '普品';
        }
        $cw19x = $cwby;
        if ($cw19x == 1) {
            $cw19x = '无变异';
        } elseif ($cw19x == 2) {
            $cw19x = '一级变异';
        } elseif ($cw19x == 3) {
            $cw19x = '二级变异';
        } elseif ($cw19x == 4) {
            $cw19x = '三级变异';
        } elseif ($cw19x == 5) {
            $cw19x = '四级变异';
        } elseif ($cw19x == 6) {
            $cw19x = '五级变异';
        } else {
            $cw19x = '无变异';
        }
        if ($cwxb >= 2 && $cwby >= 2) {
            $html = '<font color=red>恭喜你！！获得了' . $cw19x . '的' . $nname . '（' . $cw04x . '）！！</font><br/>';
        } elseif ($cwxb >= 2) {
            $html = '<font color=red>恭喜你！！获得了' . $nname . '（' . $cw04x . '）！！</font><br/>';
        } elseif ($cwby >= 2) {
            $html = '<font color=red>恭喜你！！获得了' . $cw19x . '的' . $nname . '！！</font><br/>';
        } else {
            $html = '<font color=red>恭喜你！！获得了' . $nname . '！！</font><br/>';
        }

        if ($oldWjid !== null) $wjid = $oldWjid;
        if ($oldCwid !== null) $cwid = $oldCwid;
        return array('ok' => 1, 'html' => $html, 'petId' => $petId, 'name' => $nname);
    }

    public static function playerMaxHp($pid)
    {
        $pid = (int)$pid;
        $max = 0;
        if (!class_exists('iniFile', false)) {
            $ic = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($ic)) include_once $ic;
        }
        if (class_exists('iniFile', false) && $pid > 0) {
            $f = new iniFile('ache/' . $pid . '/ztt.ini');
            $max = (int)$f->getItem('玩家信息', '血');
            if ($max <= 0) {
                $f2 = new iniFile('ache/' . $pid . '/zt.ini');
                $max = (int)$f2->getItem('玩家信息', '红');
            }
        }
        return $max;
    }

    public static function skillLevelOf($pid, $petId, $jnid)
    {
        $jnid = (int)$jnid;
        foreach (self::skills($pid, $petId) as $sk) {
            if ((int)$sk['jnid'] === $jnid) {
                $lv = (int)$sk['jndj'];
                return $lv > 0 ? $lv : 1;
            }
        }
        return 1;
    }

    /** 战神冲击真实伤害（PK）；打怪时由调用方置 0 */
    public static function impactTrueDamage($enemyMaxHp, $selfMaxHp, $skillLevel)
    {
        $enemyMaxHp = (float)$enemyMaxHp;
        $selfMaxHp = (float)$selfMaxHp;
        $skillLevel = (int)$skillLevel;
        if ($skillLevel < 1) $skillLevel = 1;
        if ($enemyMaxHp < 0) $enemyMaxHp = 0.0;
        if ($selfMaxHp < 0) $selfMaxHp = 0.0;
        $dmg = floor($enemyMaxHp * 0.005 + $selfMaxHp * 0.001 * $skillLevel);
        if ($dmg < 0) $dmg = 0.0;
        return $dmg;
    }

    /**
     * 若默认技能是战神冲击，返回伤害与台词；否则 use=0。
     * $isPk 为假时伤害固定 0。
     */
    public static function tryImpactSkill($pid, $petId, $isPk, $selfMaxHp, $enemyMaxHp)
    {
        $out = array('use' => 0, 'damage' => 0, 'line' => '');
        if ($petId === '' || $petId === null) return $out;
        $ini = null;
        // 尽量只读默认技能，避免再同步一遍
        if (!class_exists('iniFile', false)) {
            $ic = hxxy_play() . '/Runtime/iniclass.php';
            if (is_file($ic)) include_once $ic;
        }
        $name = '';
        global $wjid, $iniFile;
        $oldWjid = isset($wjid) ? $wjid : null;
        $oldIni = isset($iniFile) ? $iniFile : null;
        $wjid = (int)$pid;
        if (is_file('./State/cw_ini.php')) {
            include './State/cw_ini.php';
            if (isset($iniFile) && is_object($iniFile)) {
                $name = (string)$iniFile->getItem('宠物默认技能', $petId);
            }
        }
        if ($oldWjid !== null) $wjid = $oldWjid;
        if ($oldIni !== null) $iniFile = $oldIni;
        if ($name !== '战神冲击') return $out;
        $lv = self::skillLevelOf($pid, $petId, 201);
        $dmg = $isPk ? self::impactTrueDamage($enemyMaxHp, $selfMaxHp, $lv) : 0;
        $out['use'] = 1;
        $out['damage'] = $dmg;
        $out['line'] = '混沌战神向对手发起冲击！';
        return $out;
    }

    public static function scrollAmount($name)
    {
        if ($name === '【宠物经验卷（大）】') return 1050000;
        if ($name === '【宠物经验卷（小）】') return 55000;
        if ($name === '【宠物经验卷】') return 150000;
        return 0;
    }

    public static function isPetUseItem($rowOrName)
    {
        if (is_array($rowOrName)) {
            $name = isset($rowOrName['name']) ? $rowOrName['name'] : '';
            if (self::scrollAmount($name) > 0) return true;
            $d = self::itemDefOf($rowOrName);
            if (self::isPetBannedItem($d)) return false;
            if (self::isPetStatPill($d)) return true;
            if (self::menpaiSkillByItem($d, $name)) return true;
            return false;
        }
        return self::scrollAmount($rowOrName) > 0;
    }

    public static function parseToolNpc($npcc)
    {
        $s = (string)$npcc;
        $p = strpos($s, '|');
        if ($p === false) return array('', $s);
        return array(substr($s, 0, $p), substr($s, $p + 1));
    }

    public static function toolNpc($act, $petId)
    {
        return $act . '|' . $petId;
    }

    public static function echoDivider()
    {
        echo "<font color=black>========</font><br/>";
    }

    public static function echoBackGame()
    {
        include_once "./Front/helpers.php";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
    }

    public static function echoCultivation()
    {
        echo "<font color=black>【魂石】修炼未开启！(使用『异兽丸』开启修炼，永久提升宠物HP上限)</font><br/>";
        echo "<font color=black>【魄石】修炼未开启！(使用『猛兽丸』开启修炼，永久提升宠物独立攻击)</font><br/>";
        echo "<font color=black>【灵兽之心】修炼未开启！(使用『灵兽丸』开启修炼，永久提升宠物独立攻击)</font><br/>";
    }

    public static function echoAltar($petId)
    {
        include_once "./Front/helpers.php";
        echo "<font color=black>这里便是水陆大会的【神龙祭台】</font><br/>";
        echo "<font color=black>召唤各种神龙将会为你的宠物提供强大的属性！</font><br/>";
        $rows = array(
            array('火', 'fire'),
            array('冰', 'ice'),
            array('雷', 'thunder'),
        );
        foreach ($rows as $r) {
            echo "<font color=black>【" . $r[0] . "神龙】</font>";
            echo cmd_a('召唤[防]', self::PAGE_TOOL, self::toolNpc('longdef', $petId));
            echo cmd_a('召唤[攻]', self::PAGE_TOOL, self::toolNpc('longatk', $petId));
            echo "<font color=black> (召唤一次获得元素：" . $r[0] . "+1)</font><br/>";
        }
    }

    public static function echoToolRow($ini, $petId)
    {
        include_once "./Front/helpers.php";
        $name = self::displayName($ini, $petId);
        echo cmd_a('水晶珠(测试)', self::PAGE_BEAD, $petId);
        echo "<font color=black>|</font>";
        echo cmd_a('强制升级', self::PAGE_TOOL, self::toolNpc('up', $petId));
        echo "<font color=black>|</font>";
        echo cmd_a('属性更新', self::PAGE_TOOL, self::toolNpc('stat', $petId));
        echo "<font color=black>|</font>";
        echo cmd_a('回收' . $name, self::PAGE_RECYCLE, $petId);
        echo "<br/>";
    }

    public static function equipSummary($pid, $petId)
    {
        $rows = PetEquipSystem::equipped($pid, $petId);
        if (!$rows) return '';
        $parts = array();
        foreach ($rows as $e) {
            $nm = isset($e['name']) && $e['name'] !== '' ? $e['name'] : ('装备' . (isset($e['zbid']) ? $e['zbid'] : ''));
            $bit = self::h($nm);
            $pi = isset($e['player_item_id']) ? (int)$e['player_item_id'] : 0;
            if ($pi > 0 && class_exists('ItemDb', false)) {
                $gems = ItemDb::gems($pi);
                if ($gems) {
                    $cnt = array();
                    $order = array();
                    foreach ($gems as $g) {
                        $gn = (string)$g['name'];
                        if (!isset($cnt[$gn])) {
                            $cnt[$gn] = 0;
                            $order[] = $gn;
                        }
                        $cnt[$gn] = $cnt[$gn] + 1;
                    }
                    $gs = array();
                    foreach ($order as $gn) {
                        $gs[] = self::h($gn) . ($cnt[$gn] > 1 ? ('x' . $cnt[$gn]) : '');
                    }
                    $bit .= '（' . implode(',', $gs) . '）';
                }
            }
            $parts[] = $bit;
        }
        if (!$parts) return '';
        return '装备：' . implode('，', $parts);
    }

    /** 扩展战斗属性行（吸血/暴击/爆伤/闪避/抗暴/命中/独立攻防），格式同玩家状态页，>0 才显示 */
    public static function echoExtStats($st, $ini = null, $petId = '')
    {
        if (!is_array($st)) return;
        $ext = array(
            '吸血' => '吸血:+%d%%', '暴击' => '暴击率:+%d%%', '暴击伤害' => '暴击伤害:+%d%%',
            '闪避' => '闪避率:+%d%%', '抗暴' => '抗暴率:+%d%%', '命中' => '命中率:+%d%%',
        );
        foreach ($ext as $k => $fmt) {
            $v = isset($st[$k]) ? (int)$st[$k] : 0;
            if ($v > 0) echo "<font color=black>" . sprintf($fmt, $v) . "</font><br/>";
        }
        $indAtk = isset($st['独立攻击']) ? (int)$st['独立攻击'] : 0;
        $indDef = isset($st['独立防御']) ? (int)$st['独立防御'] : 0;
        if ($ini && $petId !== '') {
            $indAtk += (int)self::item($ini, '宠物独立攻击', $petId, 0);
            $indDef += (int)self::item($ini, '宠物独立防御', $petId, 0);
        }
        if ($indAtk > 0) echo "<font color=black>独立攻击:" . $indAtk . "</font><br/>";
        if ($indDef > 0) echo "<font color=black>独立防御:" . $indDef . "</font><br/>";
    }

    public static function echoPetBody($pid, $ini, $petId, $showOutPrefix)
    {
        include_once "./Front/helpers.php";
        include_once "./Item/item_view.php";
        $st = self::stats($pid, $petId);
        $lv = (int)self::item($ini, '宠物等级', $petId, 1);
        $hp = (int)self::item($ini, '宠物hp', $petId, 0);
        $maxhp = isset($st['血']) ? (int)$st['血'] : (int)self::item($ini, '宠物maxhp', $petId, $hp);
        if ($hp <= 0 && $maxhp > 0) $hp = $maxhp;
        $atk1 = isset($st['攻击']) ? $st['攻击'] : self::item($ini, '宠物攻击', $petId, 0);
        $atk2 = isset($st['max攻击']) ? $st['max攻击'] : $atk1;
        $matk1 = isset($st['魔攻']) ? $st['魔攻'] : self::item($ini, '宠物魔攻', $petId, 0);
        $matk2 = isset($st['max魔攻']) ? $st['max魔攻'] : $matk1;
        $def1 = isset($st['防御']) ? $st['防御'] : self::item($ini, '宠物防御', $petId, 0);
        $def2 = isset($st['max防御']) ? $st['max防御'] : $def1;
        $iceA = isset($st['冰攻']) ? (int)$st['冰攻'] : (int)self::item($ini, '宠物冰攻', $petId, 0);
        $fireA = isset($st['火攻']) ? (int)$st['火攻'] : (int)self::item($ini, '宠物火攻', $petId, 0);
        $thA = isset($st['雷攻']) ? (int)$st['雷攻'] : (int)self::item($ini, '宠物雷攻', $petId, 0);
        $iceD = isset($st['冰防']) ? (int)$st['冰防'] : (int)self::item($ini, '宠物冰防', $petId, 0);
        $fireD = isset($st['火防']) ? (int)$st['火防'] : (int)self::item($ini, '宠物火防', $petId, 0);
        $thD = isset($st['雷防']) ? (int)$st['雷防'] : (int)self::item($ini, '宠物雷防', $petId, 0);
        $exp = (int)self::item($ini, '宠物经验', $petId, 0);
        $need = self::expNeed($lv);
        $career = self::careerId($ini, $petId);
        $out = self::isOut($ini, $petId);
        $name = self::displayName($ini, $petId);

        $prefix = '';
        if ($showOutPrefix && $out) $prefix .= '(出战中)';
        echo "<font color=black>" . $prefix . $lv . "级" . $name . "</font><br/>";

        if ($career > 0) {
            $title = self::careerTitle($career);
            echo "<font color=black>职业:" . self::h($title) . "</font><br/>";
        } else {
            echo cmd_a('职业:待选择', self::PAGE_CAREER, $petId) . "<br/>";
        }
        echo "<font color=black>生命:" . $hp . "/" . $maxhp . "</font><br/>";
        echo "<font color=black>攻击:" . $atk1 . "-" . $atk2 . "</font><br/>";
        echo "<font color=black>魔攻:" . $matk1 . "-" . $matk2 . "</font><br/>";
        echo "<font color=black>防御:" . $def1 . "-" . $def2 . "</font><br/>";
        self::echoExtStats($st, $ini, $petId);
        if ($iceA > 0 || $fireA > 0 || $thA > 0) {
            echo "<font color=black>攻击元素:冰+" . $iceA . " 火+" . $fireA . " 雷+" . $thA . "</font><br/>";
        }
        if ($iceD > 0 || $fireD > 0 || $thD > 0) {
            echo "<font color=black>防御元素:冰+" . $iceD . " 火+" . $fireD . " 雷+" . $thD . "</font><br/>";
        }
        echo "<font color=black>经验:" . $exp . "/" . $need . "</font><br/>";
        echo cmd_a('宠物装备', 366, $petId) . "<br/>";
        echo cmd_a('宠物技能', self::PAGE_SKILL, $petId) . "<br/>";
        echo cmd_a('使用物品', self::PAGE_USE_BAG, $petId) . "<br/>";
        if ($out) {
            echo cmd_a('收回' . $name, 364, $petId) . "<br/>";
        } else {
            echo cmd_a('放出' . $name, 363, $petId) . "<br/>";
        }
        $sum = self::equipSummary($pid, $petId);
        if ($sum !== '') {
            echo "<font color=black>" . $sum . "</font><br/>";
        }
    }

    public static function echoPetList($ini, $viewId)
    {
        include_once "./Front/helpers.php";
        $ids = self::petIds($ini);
        $n = count($ids);
        echo "<font color=black>你有宠物：" . $n . "/" . self::CAP . "</font><br/>";
        $i = 0;
        foreach ($ids as $id) {
            $i++;
            $lv = (int)self::item($ini, '宠物等级', $id, 1);
            $name = self::displayName($ini, $id);
            echo "<font color=black>" . $i . ".</font>";
            echo cmd_a($name, 362, $id);
            echo "<font color=black>(" . $lv . ") </font>";
            if (self::isOut($ini, $id)) {
                echo cmd_a('收回', 364, $id);
            } else {
                echo cmd_a('放出', 363, $id);
            }
            echo "<br/>";
        }
        echo cmd_a('挂牌宠物列表', self::PAGE_BOARD, 0) . "<br/>";
    }

    /** 综合页：当前宠物详情 + 工具/修炼/祭台 + 列表 */
    public static function echoMainPage($pid, $petId, $msg)
    {
        include_once "./Front/helpers.php";
        self::ensureSchema();
        $ini = self::loadIni($pid);
        self::grantAllDefaults($pid, $ini);
        $ids = self::petIds($ini);
        if ($petId === 'list' || $petId === '0' || $petId === 0 || $petId === '') {
            $petId = self::outPetId($ini);
            if ($petId === '' && $ids) $petId = $ids[0];
        }
        if ($msg !== '') {
            echo "<font color=black>" . $msg . "</font><br/>";
        }
        if ($petId !== '' && in_array((string)$petId, $ids, true)) {
            self::grantDefaultSkills($pid, $petId);
            self::echoPetBody($pid, $ini, $petId, true);
            self::echoDivider();
            self::echoToolRow($ini, $petId);
            self::echoCultivation();
            self::echoAltar($petId);
            self::echoDivider();
        }
        self::echoPetList($ini, $petId);
        self::echoBackGame();
    }

    public static function grantAllDefaults($pid, $ini)
    {
        foreach (self::petIds($ini) as $id) {
            self::grantDefaultSkills($pid, $id);
        }
    }

    public static function validPet($ini, $petId)
    {
        if ($petId === '' || $petId === '0') return false;
        return in_array((string)$petId, self::petIds($ini), true);
    }

    public static function careerSchool($cid)
    {
        $map = array(1 => '将军府', 2 => '龙宫', 3 => '方寸山');
        return isset($map[(int)$cid]) ? $map[(int)$cid] : '';
    }

    public static function schoolFromReqClass($req)
    {
        $req = (string)$req;
        if ($req === '') return '';
        if (strpos($req, '将军府') !== false) return '将军府';
        if (strpos($req, '龙宫') !== false) return '龙宫';
        if (strpos($req, '方寸山') !== false) return '方寸山';
        return '';
    }

    public static function schoolWearBlock($ini, $petId, $reqClass)
    {
        $school = self::schoolFromReqClass($reqClass);
        if ($school === '') return '';
        $career = self::careerId($ini, $petId);
        if ($career <= 0) return '需要先选择职业';
        $mine = self::careerSchool($career);
        if ($mine !== $school) return '这是' . $school . '师门装备';
        return '';
    }

    public static function itemDefOf($row)
    {
        if (!is_array($row)) return null;
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $id = 0;
        if (isset($row['item_id'])) $id = (int)$row['item_id'];
        if ($id <= 0 && isset($row['id']) && !isset($row['qty'])) $id = (int)$row['id'];
        return $id > 0 ? ItemDb::def($id) : null;
    }

    public static function isPetBannedItem($d)
    {
        if (!$d || !is_array($d)) return false;
        $keys = array('description', 'extra_desc', 'extra_lines', 'use_message');
        $blob = '';
        foreach ($keys as $k) {
            if (isset($d[$k]) && $d[$k] !== null && $d[$k] !== '') $blob .= "\n" . $d[$k];
        }
        $words = array('宠物不能用', '宠物不可用', '不能给宠物', '不可给宠物', '无法给宠物');
        foreach ($words as $w) {
            if (strpos($blob, $w) !== false) return true;
        }
        return false;
    }

    public static function isPetStatPill($d)
    {
        if (!$d || !is_array($d)) return false;
        $et = isset($d['effect_type']) ? (string)$d['effect_type'] : '';
        return ($et === 'stat_bonus' || $et === 'add_hp' || $et === 'item_hp');
    }

    public static function menpaiSkillBookList()
    {
        if (!class_exists('MenpaiSkillSystem', false)) {
            class_exists('MenpaiSkillSystem');
        }
        $out = array();
        foreach (MenpaiSkillSystem::all() as $id => $sk) {
            $sk['id'] = (int)$id;
            $out[(int)$id] = $sk;
        }
        return $out;
    }

    public static function normalizeBookName($name)
    {
        $n = (string)$name;
        $n = str_replace(array('〖', '〗', '【', '】'), '', $n);
        $n = str_replace(array('(技能书)', '（技能书）'), '', $n);
        return trim($n);
    }

    /** 仅识别六种师门技能书（learn_skill 且 effect_x=101-106，或名称对应这六个技能）。 */
    public static function menpaiSkillByItem($d, $name)
    {
        $books = self::menpaiSkillBookList();
        if (is_array($d) && isset($d['effect_type']) && $d['effect_type'] === 'learn_skill') {
            $xid = isset($d['effect_x']) ? (int)$d['effect_x'] : 0;
            if (isset($books[$xid])) return $books[$xid];
        }
        $n = self::normalizeBookName($name !== '' && $name !== null ? $name : (is_array($d) && isset($d['name']) ? $d['name'] : ''));
        if ($n === '') return null;
        foreach ($books as $sk) {
            if ($sk['name'] === $n) return $sk;
        }
        return null;
    }

    public static function skillDesc($jnid, $jnmz = '')
    {
        $cat = self::skillCatalog();
        $id = (int)$jnid;
        if (isset($cat[$id]) && isset($cat[$id]['desc']) && $cat[$id]['desc'] !== '') {
            return $cat[$id]['desc'];
        }
        if (!class_exists('MenpaiSkillSystem', false)) {
            class_exists('MenpaiSkillSystem');
        }
        $sk = MenpaiSkillSystem::skill($id);
        if ($sk && !empty($sk['desc'])) return $sk['desc'];
        if ($jnmz !== '') {
            $hit = self::menpaiSkillByItem(null, $jnmz);
            if ($hit && !empty($hit['desc'])) return $hit['desc'];
        }
        return '';
    }

    public static function skillWeaponText($jnid)
    {
        if (!class_exists('MenpaiSkillSystem', false)) {
            class_exists('MenpaiSkillSystem');
        }
        $sk = MenpaiSkillSystem::skill((int)$jnid);
        if ($sk && !empty($sk['weapon'])) return $sk['weapon'];
        return '任意';
    }

    public static function hasSkill($pid, $petId, $jnid)
    {
        $jnid = (int)$jnid;
        foreach (self::skills($pid, $petId) as $sk) {
            if ((int)$sk['jnid'] === $jnid) return true;
        }
        return false;
    }

    public static function learnSkill($pid, $petId, $sk)
    {
        self::ensureSchema();
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $db = ItemDb::conn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $id = (int)$sk['id'];
        if (self::hasSkill($pid, $petId, $id)) return false;
        $name = $db->real_escape_string($sk['name']);
        $ok = $db->query("INSERT INTO `xy_player_cwjn` (wjid,cwid,jnid,jnmz,jndj,jnxs,jnsl,jnlx) VALUES ({$pid},'{$esc}',{$id},'{$name}',1,1,0,1)");
        return (bool)$ok;
    }

    public static function bonusConn()
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        return ItemDb::conn();
    }

    public static function bonusValue($pid, $petId, $key)
    {
        self::ensureSchema();
        $db = self::bonusConn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $k = $db->real_escape_string((string)$key);
        $rs = $db->query("SELECT value FROM `xy_player_cw_bonus` WHERE wjid={$pid} AND cwid='{$esc}' AND attr_key='{$k}' LIMIT 1");
        if ($rs && ($r = $rs->fetch_assoc())) return (int)$r['value'];
        return 0;
    }

    public static function addPetBonus($pid, $petId, $key, $v)
    {
        self::ensureSchema();
        $db = self::bonusConn();
        $pid = (int)$pid;
        $v = (int)$v;
        if ($v == 0) return true;
        $esc = $db->real_escape_string((string)$petId);
        $k = $db->real_escape_string((string)$key);
        $ok = $db->query("INSERT INTO `xy_player_cw_bonus` (wjid,cwid,attr_key,value) VALUES ({$pid},'{$esc}','{$k}',{$v}) ON DUPLICATE KEY UPDATE value=value+VALUES(value)");
        return (bool)$ok;
    }

    public static function setPetBonus($pid, $petId, $key, $v)
    {
        self::ensureSchema();
        $db = self::bonusConn();
        $pid = (int)$pid;
        $v = (int)$v;
        $esc = $db->real_escape_string((string)$petId);
        $k = $db->real_escape_string((string)$key);
        $ok = $db->query("INSERT INTO `xy_player_cw_bonus` (wjid,cwid,attr_key,value) VALUES ({$pid},'{$esc}','{$k}',{$v}) ON DUPLICATE KEY UPDATE value=VALUES(value)");
        return (bool)$ok;
    }

    /** 属性加成（不含 use_/daily_/ug 计数键） */
    public static function statBonuses($pid, $petId)
    {
        self::ensureSchema();
        $db = self::bonusConn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $rs = $db->query("SELECT attr_key,value FROM `xy_player_cw_bonus` WHERE wjid={$pid} AND cwid='{$esc}'");
        $out = array();
        if ($rs) {
            while ($r = $rs->fetch_assoc()) {
                $k = (string)$r['attr_key'];
                if (strpos($k, 'use_') === 0 || strpos($k, 'daily_') === 0 || strpos($k, 'ug') === 0) continue;
                $out[$k] = (int)$r['value'];
            }
        }
        return $out;
    }

    /** 已吃丹药：use_<物品ID> */
    public static function usedPills($pid, $petId)
    {
        self::ensureSchema();
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $db = self::bonusConn();
        $pid = (int)$pid;
        $esc = $db->real_escape_string((string)$petId);
        $rs = $db->query("SELECT attr_key,value FROM `xy_player_cw_bonus` WHERE wjid={$pid} AND cwid='{$esc}' AND attr_key LIKE 'use\\_%' ORDER BY attr_key");
        $out = array();
        if ($rs) {
            while ($r = $rs->fetch_assoc()) {
                $id = (int)substr($r['attr_key'], 4);
                if ($id <= 0) continue;
                $def = ItemDb::def($id);
                $name = $def ? $def['name'] : ('物品#' . $id);
                $out[] = array('name' => $name, 'count' => (int)$r['value']);
            }
        }
        return $out;
    }

    public static function petUseCount($pid, $petId, $itemId)
    {
        return self::bonusValue($pid, $petId, 'use_' . (int)$itemId);
    }

    public static function petDailyUseCount($pid, $petId, $itemId)
    {
        return self::petDailyCounter($pid, $petId, 'daily_use_' . (int)$itemId, 'daily_use_date_' . (int)$itemId);
    }

    public static function petAddDailyUse($pid, $petId, $itemId, $n = 1)
    {
        $n = (int)$n;
        if ($n <= 0) return true;
        $key = 'daily_use_' . (int)$itemId;
        $dateKey = 'daily_use_date_' . (int)$itemId;
        self::petDailyCounter($pid, $petId, $key, $dateKey);
        return self::addPetBonus($pid, $petId, $key, $n);
    }

    public static function petDailyCounter($pid, $petId, $key, $dateKey)
    {
        $today = (int)date('Ymd');
        $last = self::bonusValue($pid, $petId, $dateKey);
        if ($last !== $today) {
            self::setPetBonus($pid, $petId, $key, 0);
            self::setPetBonus($pid, $petId, $dateKey, $today);
            return 0;
        }
        return self::bonusValue($pid, $petId, $key);
    }

    public static function petGroupUseCount($pid, $petId, $grp)
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        return self::bonusValue($pid, $petId, 'ug_' . ItemDb::groupKey($grp));
    }

    public static function petGroupDailyCount($pid, $petId, $grp)
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $k = ItemDb::groupKey($grp);
        return self::petDailyCounter($pid, $petId, 'ugd_' . $k, 'ugdt_' . $k);
    }

    public static function petAddGroupUse($pid, $petId, $grp, $n = 1)
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $n = (int)$n;
        if ($n <= 0) return true;
        $k = ItemDb::groupKey($grp);
        self::petDailyCounter($pid, $petId, 'ugd_' . $k, 'ugdt_' . $k);
        self::addPetBonus($pid, $petId, 'ugd_' . $k, $n);
        return self::addPetBonus($pid, $petId, 'ug_' . $k, $n);
    }

    /** 与 ItemDb::useBlockReason 相同文案，次数记在这只宠物上。 */
    public static function petUseBlockReason($pid, $petId, $d, $eff)
    {
        if (!empty($d['max_use']) && self::petUseCount($pid, $petId, $d['id']) >= (int)$d['max_use'])
            return '该物品已达使用上限' . (int)$d['max_use'] . '次！';
        if (!empty($d['daily_max']) && (int)$d['daily_max'] > 0 && self::petDailyUseCount($pid, $petId, $d['id']) >= (int)$d['daily_max'])
            return '该物品今日已达使用上限' . (int)$d['daily_max'] . '次！';
        if (is_array($eff) && !empty($eff['grp'])) {
            $gn = (string)$eff['grp'];
            $label = isset($eff['grp_label']) ? (string)$eff['grp_label'] : $gn;
            if (!empty($eff['grp_max']) && self::petGroupUseCount($pid, $petId, $gn) >= (int)$eff['grp_max'])
                return '〖' . $label . '〗系列道具已达累计使用上限' . (int)$eff['grp_max'] . '次！';
            if (!empty($eff['grp_daily']) && self::petGroupDailyCount($pid, $petId, $gn) >= (int)$eff['grp_daily'])
                return '〖' . $label . '〗系列道具今日已达使用上限' . (int)$eff['grp_daily'] . '次！';
        }
        return '';
    }

    public static function attrLabel($k)
    {
        $m = array(
            'atk_ice' => '攻击元素冰', 'atk_fire' => '攻击元素火', 'atk_thunder' => '攻击元素雷',
            'def_ice' => '防御元素冰', 'def_fire' => '防御元素火', 'def_thunder' => '防御元素雷',
            'crit_rate' => '暴击几率%', 'dodge_rate' => '闪避几率%', 'hit_rate' => '命中几率%',
            'crit_resist' => '抗暴击率%', 'crit_dmg' => '爆伤上限%',
        );
        if (isset($m[$k])) return $m[$k];
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        return isset(ItemDb::$ATTRS[$k]) ? ItemDb::$ATTRS[$k] : $k;
    }

    public static function applyStatMap($pid, $petId, $stats)
    {
        $msg = array();
        if (!is_array($stats)) return $msg;
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        foreach ($stats as $k => $v) {
            if (!isset(ItemDb::$ATTRS[$k]) || (int)$v == 0) continue;
            self::addPetBonus($pid, $petId, $k, (int)$v);
            $msg[] = self::attrLabel($k) . ((int)$v > 0 ? '+' : '') . (int)$v;
        }
        return $msg;
    }

    /**
     * 给已放出的宠物使用背包物品。
     * 返回 array('ok'=>bool,'msg'=>string)
     */
    public static function useBagItem($pid, $petId, $ini, $rowId)
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
        $rowId = (int)$rowId;
        $row = ItemDb::row($pid, $rowId);
        if (!$row || $row['location'] !== 'bag') {
            return array('ok' => false, 'msg' => '此物品不能给宠物使用');
        }
        $d = ItemDb::def($row['item_id']);
        $iname = $row['name'];
        $pname = self::displayName($ini, $petId);
        $okLine = "失去" . self::h($iname) . "x1<br/>给" . $pname . "使用" . self::h($iname) . "成功";

        if (self::isPetBannedItem($d)) {
            return array('ok' => false, 'msg' => '此物品不能给宠物使用');
        }

        $amt = self::scrollAmount($iname);
        if ($amt > 0) {
            if (ItemDb::consumeRow($pid, $rowId, 1, 'pet_use') === false) {
                return array('ok' => false, 'msg' => '物品不足');
            }
            self::addExp($pid, $petId, $ini, $amt, false);
            return array('ok' => true, 'msg' => $okLine);
        }

        $book = self::menpaiSkillByItem($d, $iname);
        if ($book) {
            $career = self::careerId($ini, $petId);
            if ($career <= 0) {
                return array('ok' => false, 'msg' => '需要先选择职业');
            }
            $mine = self::careerSchool($career);
            if ($mine !== $book['school']) {
                return array('ok' => false, 'msg' => '这是' . $book['school'] . '师门技能');
            }
            if (self::hasSkill($pid, $petId, $book['id'])) {
                return array('ok' => false, 'msg' => '已经学会了该技能，无需再学习！');
            }
            if (ItemDb::consumeRow($pid, $rowId, 1, 'pet_use_skill') === false) {
                return array('ok' => false, 'msg' => '物品不足');
            }
            if (!self::learnSkill($pid, $petId, $book)) {
                \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$d['id'], 1, 'pet_use_refund');
                return array('ok' => false, 'msg' => '学习技能失败！');
            }
            return array('ok' => true, 'msg' => $okLine . "<br/>学会了" . self::h($book['name']));
        }

        if (self::isPetStatPill($d)) {
            $eff = array();
            if (!empty($d['use_effect'])) {
                $tmp = json_decode($d['use_effect'], true);
                if (is_array($tmp)) $eff = $tmp;
            }
            $stats = $eff;
            $et = (string)$d['effect_type'];
            if ($et === 'item_hp') {
                $stats = array('hp' => (int)$d['effect_x']);
            }
            $has = false;
            if (is_array($stats)) {
                foreach ($stats as $k => $v) {
                    if (isset(ItemDb::$ATTRS[$k]) && (int)$v != 0) { $has = true; break; }
                }
            }
            if (!$has) {
                return array('ok' => false, 'msg' => '该物品暂无使用效果！');
            }
            $block = self::petUseBlockReason($pid, $petId, $d, $eff);
            if ($block !== '') {
                return array('ok' => false, 'msg' => $block);
            }
            if (!empty($row['locked'])) {
                return array('ok' => false, 'msg' => '物品已上锁，请先解锁！');
            }
            if (ItemDb::consumeRow($pid, $rowId, 1, 'pet_use_pill') === false) {
                return array('ok' => false, 'msg' => '物品不足');
            }
            $gained = self::applyStatMap($pid, $petId, $stats);
            if (!$gained) {
                \Hxxy\Player\BagService::kai()->legacyGive($pid, (int)$d['id'], 1, 'pet_use_refund');
                return array('ok' => false, 'msg' => '该物品暂无使用效果！');
            }
            self::addPetBonus($pid, $petId, 'use_' . (int)$d['id'], 1);
            if (!empty($eff['grp'])) {
                self::petAddGroupUse($pid, $petId, (string)$eff['grp']);
            }
            if (!empty($d['daily_max']) && (int)$d['daily_max'] > 0) {
                self::petAddDailyUse($pid, $petId, $d['id']);
            }
            self::refreshStats($pid, $petId, $ini);
            $msg = $okLine;
            if ($et === 'item_hp') {
                $msg .= "<br/>使用成功！永久提升" . implode(' ', $gained);
            } else {
                $msg .= "<br/>使用成功！永久提升" . implode(' ', $gained);
            }
            return array('ok' => true, 'msg' => $msg);
        }

        return array('ok' => false, 'msg' => '此物品不能给宠物使用');
    }

    public static function echoBeadPage($pid, $petId)
    {
        include_once "./Front/helpers.php";
        $ini = self::loadIni($pid);
        if (!self::validPet($ini, $petId)) {
            echo "<font color=black>宠物有误！！请联系GM解决此问题</font><br/>";
            echo cmd_a('返回游戏', 2, 0) . "<br/>";
            return;
        }
        $name = self::displayName($ini, $petId);
        echo "<font color=black>" . $name . "已使用的丹药</font><br/>";
        $list = self::usedPills($pid, $petId);
        if (!$list) {
            echo "<font color=black>暂无已使用丹药</font><br/>";
        } else {
            foreach ($list as $r) {
                echo "<font color=black>" . self::h($r['name']) . " x" . (int)$r['count'] . "</font><br/>";
            }
        }
        echo cmd_a('返回上级', 362, $petId) . "<br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
    }
}
