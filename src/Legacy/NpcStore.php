<?php
/** Phase D/E：NPC 对话信息（npc_info）与怪物战斗属性（monster_def） */

class NpcStore
{
    public const TUTORIAL_PIRATE = 337;

    // atk_min/matk_min/def_min/self_heal 为 084 新增的展示用列（截图口径的区间下限与自愈量）
    public static $MON_COLS = array('name','lv','hp','maxhp','mp','maxmp','atk','atk_min','matk','matk_min','def','def_min','mdef','ice_atk','fire_atk','thunder_atk','ice_def','fire_def','thunder_def','talk','exp','self_heal','ind_atk','ind_def');
    public static $INFO_COLS = array('name' => 'name', 'desc' => 'descr', 'can_attack' => 'can_attack', 'task_include' => 'task_include');
    private static $c = array();

    private static function strip($row, $map)
    {
        $o = array();
        foreach ($map as $k => $col) if ($row[$col] !== null) $o[$k] = is_numeric($row[$col]) && $k !== 'name' && $k !== 'talk' && $k !== 'desc' ? $row[$col] + 0 : $row[$col];
        return $o;
    }

    public static function combat($id)
    {
        $k = 'm' . (int)$id; if (array_key_exists($k, self::$c)) return self::$c[$k];
        $st = self::ku()->prepare("SELECT * FROM monster_def WHERE id=?"); $id = (int)$id;
        $st->bind_param('i', $id); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close();
        return self::$c[$k] = $r ? self::strip($r, array_combine(self::$MON_COLS, self::$MON_COLS)) : null;
    }

    public static function dialogue($id)
    {
        $k = 'd' . (int)$id; if (array_key_exists($k, self::$c)) return self::$c[$k];
        $st = self::ku()->prepare("SELECT * FROM npc_info WHERE id=?"); $id = (int)$id;
        $st->bind_param('i', $id); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close();
        return self::$c[$k] = $r ? self::strip($r, self::$INFO_COLS) : null;
    }

    public static function allCombat()
    {
        $o = array(); $res = self::ku()->query("SELECT * FROM monster_def ORDER BY id");
        while ($r = $res->fetch_assoc()) $o[(int)$r['id']] = self::strip($r, array_combine(self::$MON_COLS, self::$MON_COLS));
        return $o;
    }

    public static function allDialogue()
    {
        $o = array(); $res = self::ku()->query("SELECT * FROM npc_info ORDER BY id");
        while ($r = $res->fetch_assoc()) $o[(int)$r['id']] = self::strip($r, self::$INFO_COLS);
        return $o;
    }

    /** 整表替换（编辑器保存 / 导入） */
    public static function replaceCombat($data)
    {
        $db = self::ku(); $db->begin_transaction(); $db->query("DELETE FROM monster_def");
        $cols = array_merge(array('id'), self::$MON_COLS);
        $st = $db->prepare("INSERT INTO monster_def (" . implode(',', $cols) . ") VALUES (" . rtrim(str_repeat('?,', count($cols)), ',') . ")");
        foreach ($data as $id => $d) {
            $v = array((int)$id); foreach (self::$MON_COLS as $c) $v[] = isset($d[$c]) ? (string)$d[$c] : null;
            $refs = array(str_repeat('s', count($v))); foreach ($v as $i => $x) $refs[] = &$v[$i];
            call_user_func_array(array($st, 'bind_param'), $refs); $st->execute();
        }
        $st->close(); $db->commit(); self::$c = array();
    }

    public static function replaceDialogue($data)
    {
        $db = self::ku(); $db->begin_transaction(); $db->query("DELETE FROM npc_info");
        $st = $db->prepare("INSERT INTO npc_info (id,name,descr,can_attack,task_include) VALUES (?,?,?,?,?)");
        foreach ($data as $id => $d) {
            $id = (int)$id; $n = isset($d['name']) ? $d['name'] : ''; $ds = isset($d['desc']) ? $d['desc'] : null;
            $ca = isset($d['can_attack']) ? (int)$d['can_attack'] : null; $ti = isset($d['task_include']) ? $d['task_include'] : null;
            $st->bind_param('issis', $id, $n, $ds, $ca, $ti); $st->execute();
        }
        $st->close(); $db->commit(); self::$c = array();
    }

    private static function ku()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }
}
