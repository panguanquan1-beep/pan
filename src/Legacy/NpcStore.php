<?php
/** Phase D/E：NPC 对话信息（npc_info）与怪物战斗属性（monster_def） */

class NpcStore
{
    public const TUTORIAL_PIRATE = 337;
    public const CARGO_CHEST = 90020;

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
        $row = $r ? self::strip($r, array_combine(self::$MON_COLS, self::$MON_COLS)) : null;
        $row = self::storyMonster($id, $row);
        if ($id === self::CARGO_CHEST) {
            $row = self::cargoChest(is_array($row) ? $row : array());
        }
        return self::$c[$k] = $row;
    }

    /**
     * 客栈主线的黑衣人。怪物表里同号可能是后期怪，血量会到一千多万。
     * 这里固定成原对白里的数值：大汉 500，头领 700。
     *
     * @param array<string,mixed>|null $row
     * @return array<string,mixed>|null
     */
    private static function storyMonster($id, $row)
    {
        $dahan = array(
            'name' => '黑衣大汉', 'lv' => 10,
            'hp' => 500, 'maxhp' => 500, 'mp' => 200, 'maxmp' => 200,
            'atk' => 676, 'matk' => 676, 'def' => 168, 'mdef' => 168,
            'ice_atk' => 13, 'fire_atk' => 13, 'thunder_atk' => 13,
            'ice_def' => 8, 'fire_def' => 8, 'thunder_def' => 8,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
        );
        $touling = array(
            'name' => '黑衣头领', 'lv' => 12,
            'hp' => 700, 'maxhp' => 700, 'mp' => 300, 'maxmp' => 300,
            'atk' => 434, 'matk' => 434, 'def' => 213, 'mdef' => 213,
            'ice_atk' => 15, 'fire_atk' => 15, 'thunder_atk' => 15,
            'ice_def' => 9, 'fire_def' => 9, 'thunder_def' => 9,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
        );
        $yatou = array(
            'name' => '野蛮丫头', 'lv' => 12,
            'hp' => 800, 'maxhp' => 800, 'mp' => 300, 'maxmp' => 300,
            'atk' => 786, 'atk_min' => 786, 'matk' => 434, 'matk_min' => 434,
            'def' => 213, 'def_min' => 213, 'mdef' => 213,
            'ice_atk' => 17, 'fire_atk' => 17, 'thunder_atk' => 17,
            'ice_def' => 9, 'fire_def' => 9, 'thunder_def' => 9,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
            'exp' => 1200, 'talk' => '啊~~~哒哒~~~哒~~~~',
        );
        // 701 在怪物表里和后期怪撞号。歪柳巷「教训野蛮丫头」用原对白里的 12 级数值。
        $sheet = array(446 => $dahan, 698 => $dahan, 447 => $touling, 699 => $touling, 701 => $yatou);
        if (!isset($sheet[$id])) {
            return $row;
        }
        if (!is_array($row)) {
            $row = array();
        }
        foreach ($sheet[$id] as $k => $v) {
            $row[$k] = $v;
        }
        return $row;
    }

    /** 张二娘「丢失的货物」的？宝箱。数据库里的原攻击过高，压到渔村打得过的上限。 */
    private static function cargoChest(array $row)
    {
        if (!isset($row['name']) || $row['name'] === '') {
            $row['name'] = '？宝箱';
        }
        foreach (array(
            'hp' => 180, 'maxhp' => 180,
            'atk' => 40, 'atk_min' => 40, 'matk' => 30, 'matk_min' => 30,
            'def' => 40, 'def_min' => 40, 'mdef' => 40,
            'ice_atk' => 0, 'fire_atk' => 0, 'thunder_atk' => 0,
            'ice_def' => 0, 'fire_def' => 0, 'thunder_def' => 0,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
        ) as $stat => $cap) {
            $cur = isset($row[$stat]) && is_numeric($row[$stat]) ? $row[$stat] + 0 : $cap;
            $row[$stat] = min($cur, $cap);
        }
        $row['hp'] = min($row['hp'], $row['maxhp']);
        foreach (array('atk', 'matk', 'def') as $stat) {
            $row[$stat . '_min'] = min($row[$stat . '_min'], $row[$stat]);
        }
        return $row;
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
