<?php
/** 称号物品（title_def / player_title）：参考状态页称号行；颜色/格式按参考 HTML，加成值见 docs/titles.md */
class TitleDb
{
    private static function ku()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }

    private static function rows($sql, $types = '', $p = array())
    {
        $st = self::ku()->prepare($sql);
        if (!$st) {
            return array();
        }
        if ($types !== '') { $refs = array($types); foreach ($p as $k => $v) $refs[] = &$p[$k]; call_user_func_array(array($st, 'bind_param'), $refs); }
        $st->execute(); $res = $st->get_result(); $o = $res ? $res->fetch_all(MYSQLI_ASSOC) : array(); $st->close();
        return $o;
    }
    public static function def($id) { $r = self::rows("SELECT * FROM title_def WHERE id=?", 'i', array((int)$id)); return $r ? $r[0] : null; }
    public static function owned($pid) { return self::rows("SELECT d.*, p.level FROM player_title p JOIN title_def d ON d.id=p.title_id WHERE p.player_id=? ORDER BY d.sort, d.id", 'i', array((int)$pid)); }
    public static function level($pid, $tid) { $r = self::rows("SELECT level FROM player_title WHERE player_id=? AND title_id=?", 'ii', array((int)$pid, (int)$tid)); return $r ? (int)$r[0]['level'] : 0; }

    /** 使用称号物品前检查：返回错误文字或 '' */
    public static function checkUse($pid, $tid)
    {
        $d = self::def($tid);
        if (!$d) return '称号不存在！';
        if (!$d['upgradeable'] && self::level($pid, $tid) > 0) return '你已拥有称号[' . $d['name'] . ']，不能重复使用！';
        return '';
    }
    /** 授予/升级，返回新等级 */
    public static function grant($pid, $tid)
    {
        return self::grantTimes($pid, $tid, 1);
    }

    /** 一次使用 n 个可升级称号，等级加 n。返回新等级，失败为 0。 */
    public static function grantTimes($pid, $tid, $n)
    {
        $pid = (int)$pid;
        $tid = (int)$tid;
        $n = (int)$n;
        if ($pid <= 0 || $tid <= 0 || $n < 1) return 0;
        self::rows("INSERT INTO player_title (player_id,title_id,level) VALUES (?,?,?) ON DUPLICATE KEY UPDATE level=level+?", 'iiii', array($pid, $tid, $n, $n));
        return self::level($pid, $tid);
    }
    /** 授予称号但已有则保持原等级，不升级。用于成就绑定。 */
    public static function grantOnce($pid, $tid)
    {
        $tid = (int)$tid;
        if ($tid <= 0) return 0;
        if (self::level($pid, $tid) > 0) return self::level($pid, $tid);
        self::rows("INSERT IGNORE INTO player_title (player_id,title_id,level) VALUES (?,?,1)", 'ii', array((int)$pid, $tid));
        return self::level($pid, $tid);
    }
    public static function revoke($pid, $tid = 0)
    {
        if ($tid) self::rows("DELETE FROM player_title WHERE player_id=? AND title_id=?", 'ii', array((int)$pid, (int)$tid));
        else self::rows("DELETE FROM player_title WHERE player_id=?", 'i', array((int)$pid));
    }
    /** 单个称号 HTML：[<font color>disp</font>]suffix（与参考一致） */
    public static function html($d, $lv)
    {
        $t = str_replace('{lv}', (int)$lv, $d['disp']); // disp 内可含 &nbsp;，按参考原样输出
        if ($d['color'] !== '') $t = '<font color="' . htmlspecialchars($d['color'], ENT_QUOTES, 'UTF-8') . '">' . $t . '</font>';
        return '[' . $t . ']' . $d['suffix'];
    }
    public static function line($pid)
    {
        $s = ''; foreach (self::owned($pid) as $d) $s .= self::html($d, $d['level']); return $s;
    }
    /** 属性加成合计：可升级的 per_use×等级，其他 per_use */
    public static function effect($pid)
    {
        $o = array('hp' => 0, 'atk' => 0, 'def' => 0, 'matk' => 0);
        foreach (self::owned($pid) as $d) if (isset($o[$d['attr']])) $o[$d['attr']] += (int)$d['per_use'] * ($d['upgradeable'] ? (int)$d['level'] : 1);
        return $o;
    }
    public static $ATTR_NAME = array('hp' => '生命', 'atk' => '攻击', 'def' => '防御', 'matk' => '魔攻');
}
