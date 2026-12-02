<?php
require_once __DIR__ . '/wan.php';

// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/** 成就中心（achievement_def / player_achievement）与阵营（player_kv: camp, camp_gx） */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/CurrencyDb.php';

class AchieveDb
{
    public static $CATS = array(array('角色', '属性', '活动'), array('装备', '国家', '强化'), array('修炼', '宠物', '畅玩'));
    public static $CAMPS = array('阐教', '截教');

    private static function rows($sql, $types = '', $p = array())
    {
        $st = ItemDb::conn()->prepare($sql);
        if ($types !== '') { $refs = array($types); foreach ($p as $k => $v) $refs[] = &$p[$k]; call_user_func_array(array($st, 'bind_param'), $refs); }
        $st->execute(); $res = $st->get_result(); $o = $res ? $res->fetch_all(MYSQLI_ASSOC) : array(); $st->close();
        return $o;
    }

    private static function iniCount($pid, $file, $sec)
    {
        $f = hxxy_wan() . '/fqxy/ache/' . (int) $pid . '/' . $file;
        $a = DbIniStore::isFile($f) ? DbIniStore::parseIniFile($f, true, INI_SCANNER_RAW) : array();
        return isset($a[$sec]) ? max(0, count($a[$sec]) - (isset($a[$sec]['初始']) ? 1 : 0)) : 0;
    }

  /** 当前进度值 */
public static function value($pid, $type)
{
    // 如意VIP等级
    if ($type === 'vip') {
        require_once hxxy_wan() . '/lib/RuyiDb.php';
        return (int)RuyiDb::getVipLevel($pid);
    }

    $c = PlayerDb::char($pid);

    switch ($type) {
        case 'level': return (int)$c['level'];
        case 'silver': return (int)\Hxxy\Player\BagService::kai()->legacyBalance($pid, 'bag');
        case 'country': return (int)$c['country_id'] > 0 ? 1 : 0;

        // 下面原来的 case 全部保留，不要删除
            case 'mingshi': return array_sum(PlayerDb::mingshi($pid));
            case 'quests': $r = self::rows("SELECT COUNT(*) n FROM player_quest WHERE player_id=? AND state='done'", 'i', array((int)$pid)); return (int)$r[0]['n'];
            case 'equip': return count(ItemDb::equipped($pid));
            case 'enhance': $m = 0; foreach (ItemDb::equipped($pid) as $e) $m = max($m, (int)$e['enhance_lv'] + (int)$e['refine_lv']); return $m;
            case 'skills': return self::iniCount($pid, 'jn.ini', '技能名字');
            case 'pets': return self::iniCount($pid, 'cw.ini', '序列');
            case 'camp': return (int)PlayerDb::get($pid, 'camp_gx', '0');
        }
        return 0;
    }

    public static function byCat($cat) { return self::rows("SELECT * FROM achievement_def WHERE category=? ORDER BY id", 's', array($cat)); }
    public static function def($id) { $r = self::rows("SELECT * FROM achievement_def WHERE id=?", 'i', array((int)$id)); return $r ? $r[0] : null; }
    public static function claimed($pid, $id) { return (bool)self::rows("SELECT 1 FROM player_achievement WHERE player_id=? AND ach_id=?", 'ii', array((int)$pid, (int)$id)); }
    public static function titles($pid) { return self::rows("SELECT d.* FROM player_achievement p JOIN achievement_def d ON d.id=p.ach_id WHERE p.player_id=? ORDER BY p.claimed_at", 'i', array((int)$pid)); }

    /** 领取：true / 错误文字 */
    public static function claim($pid, $id)
    {
        $d = self::def($id);
        if (!$d) return '没有这个成就！';
        if (self::claimed($pid, $id)) return '你已经领取过了！';
        if (self::value($pid, $d['cond_type']) < (int)$d['cond_value']) return '你还没有达成该成就！';
        self::rows("INSERT IGNORE INTO player_achievement (player_id,ach_id) VALUES (?,?)", 'ii', array((int)$pid, (int)$id));
        return true;
    }

    /* ---------- 阵营 ---------- */
    public static function camp($pid) { return (string)PlayerDb::get($pid, 'camp', ''); }
    public static function joinCamp($pid, $name)
    {
        if (!in_array($name, self::$CAMPS, true) || self::camp($pid) !== '') return false;
        PlayerDb::set($pid, 'camp', $name); PlayerDb::set($pid, 'camp_gx', '0');
        return true;
    }
    /* ---------- 阵营精炼（我的装备页"精炼等级：[白][白][白][白]"） ----------
     * 参考：四格，颜色 白→绿→蓝→紫→粉 表示每格精炼档位；属于阵营功能，加属性（用户确认）。
     * 每格加成属性、每档数值、升级消耗 参考页未抓到 —— 以下均为【估计值】，见 docs/camp_refine.md */
    public static $REFINE_SLOTS = array(1 => array('hp', 'HP', 500), 2 => array('atk', '攻击', 200), 3 => array('def', '防御', 250), 4 => array('matk', '魔攻', 150));
    public static $REFINE_TIERS = array(array('白', ''), array('绿', 'green'), array('蓝', 'blue'), array('紫', 'purple'), array('粉', '#FF69B4'));
    public static function campRefine($pid)
    {
        $o = array();
        foreach (self::$REFINE_SLOTS as $k => $d) $o[$k] = max(0, min(4, (int)PlayerDb::get($pid, 'camp_ref' . $k, '0')));
        return $o;
    }
    /** 升级消耗阵营贡献值（估计）：100×(下一档) */
    public static function campRefineCost($lv) { return $lv >= 4 ? 0 : 100 * ($lv + 1); }
    public static function campRefineUp($pid, $k)
    {
        if (self::camp($pid) === '') return '请先加入阵营';
        if (!isset(self::$REFINE_SLOTS[$k])) return '参数错误';
        $r = self::campRefine($pid); $c = self::campRefineCost($r[$k]);
        if (!$c) return '已达到最高精炼等级';
        $gx = (int)PlayerDb::get($pid, 'camp_gx', '0');
        if ($gx < $c) return '阵营贡献值不足（需要' . $c . '）';
        PlayerDb::set($pid, 'camp_gx', (string)($gx - $c)); PlayerDb::set($pid, 'camp_ref' . $k, (string)($r[$k] + 1));
        return true;
    }
    /** 阵营精炼属性加成 key=>值（hp/atk/def/matk） */
    public static function campRefineEffect($pid)
    {
        $t = array('hp' => 0, 'atk' => 0, 'def' => 0, 'matk' => 0);
        foreach (self::campRefine($pid) as $k => $lv) $t[self::$REFINE_SLOTS[$k][0]] += $lv * self::$REFINE_SLOTS[$k][2];
        return $t;
    }
    /** "[白][绿]..." 四格显示 */
    public static function campRefineSquares($pid)
    {
        $s = '';
        foreach (self::campRefine($pid) as $lv) { $t = self::$REFINE_TIERS[$lv]; $s .= $t[1] ? "[<font color=\"{$t[1]}\">{$t[0]}</font>]" : "[{$t[0]}]"; }
        return $s;
    }
    public static function addCampGx($pid, $n) { PlayerDb::set($pid, 'camp_gx', (string)((int)PlayerDb::get($pid, 'camp_gx', '0') + (int)$n)); }
}
