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
        if (class_exists('Zhuanzhi109')) {
            $z = Zhuanzhi109::monster((int)$id);
            if ($z !== null) return self::$c[$k] = $z;
        }
        $st = self::ku()->prepare("SELECT * FROM monster_def WHERE id=?"); $id = (int)$id;
        $st->bind_param('i', $id); $st->execute(); $r = $st->get_result()->fetch_assoc(); $st->close();
        $row = $r ? self::strip($r, array_combine(self::$MON_COLS, self::$MON_COLS)) : null;
        if ($row === null) $row = self::dungeonStandin($id);
        if ($row === null && (int)$id === 31131) $row = self::marshalStandin();
        $row = self::storyMonster($id, $row);
        $row = self::paintEarly($id, $row);
        if ($id === self::CARGO_CHEST) {
            $row = self::cargoChest(is_array($row) ? $row : array());
        }
        return self::$c[$k] = $row;
    }

    /** 早期街面和城南荒野。战斗回写时用来把已经开打的高血收下来。 */
    public static function isTunedMonster($id)
    {
        return self::earlySpec((int)$id) !== null;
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

    /**
     * 长安街面和城南荒野。
     *
     * 街面人物原来套的是空模板：血 = 等级×2000，攻 = 等级×211。
     * 29 级人物攻击大约 3000、生命大约 4000，70 级小流氓按这个模板一刀一万四，只有大老鼠打得过。
     * 大老鼠、野兔用的是 (等级+2)×(等级+3)×3+80 这一套。街面按原等级收进 8 到 20 级，走同一套。
     * 城南荒野的野兔、野狼、山猪固定成原对白里的 15 级 1200 血。怪物表里的后期数值不再盖过来。
     *
     * @param array<string,mixed>|null $row
     * @return array<string,mixed>|null
     */
    private static function paintEarly($id, $row)
    {
        // 松树林刷的是 353/354。怪物表里这两号仍叫老狼，进战后名字以这里为准。
        if ($id === 353 || $id === 354) {
            if (!is_array($row)) {
                $row = array();
            }
            $row['name'] = $id === 354 ? '【梅花鹿】' : '梅花鹿';
        }
        $spec = self::earlySpec($id);
        if ($spec === null) {
            return $row;
        }
        if (!is_array($row)) {
            $row = array();
        }
        foreach ($spec as $k => $v) {
            $row[$k] = $v;
        }
        return $row;
    }

    /** @return array<string,int|string>|null */
    private static function earlySpec($id)
    {
        static $sheet = null;
        if ($sheet === null) {
            $sheet = self::buildEarlySheet();
        }
        return isset($sheet[$id]) ? $sheet[$id] : null;
    }

    /** @return array<int,array<string,int|string>> */
    private static function buildEarlySheet()
    {
        $sheet = array();
        // 原模板等级。收进 8～20 级，避免 60～120 级空模板。
        $town = array(
            30 => array('金甲卫士', 90), 43 => array('游侠儿', 80),
            60 => array('大学士贺知章', 80), 65 => array('御林军校尉', 90),
            78 => array('大管家李丁', 85), 81 => array('衙役', 70),
            87 => array('大和尚', 90), 88 => array('游方僧人', 90), 89 => array('法明长老', 110),
            92 => array('小女孩', 60), 93 => array('江湖艺人', 90), 94 => array('香客', 75),
            95 => array('进香客', 65), 96 => array('许愿女', 75), 97 => array('庙祝', 80),
            98 => array('袁守诚', 90), 99 => array('白衣秀士', 68),
            103 => array('小流氓', 70), 104 => array('穷汉', 90), 105 => array('黑狗', 60),
            107 => array('花母鸡', 40), 108 => array('大公鸡', 40),
            110 => array('丰永贵', 90), 111 => array('打手', 60), 113 => array('老板魏录齐', 70),
            114 => array('王小二', 60), 115 => array('苦力', 60), 116 => array('李玉娘', 90),
            120 => array('雾渊道长', 120), 127 => array('枣红马', 40), 131 => array('马官', 90),
            133 => array('僧人', 85), 143 => array('兵马俑', 60), 144 => array('钱秀才', 60),
            145 => array('宠物店老板', 60), 163 => array('渔夫李定', 65),
            210 => array('猎户', 90), 713 => array('酒鬼', 60),
        );
        foreach ($town as $nid => $one) {
            $lv = (int)round($one[1] * 20 / 90);
            if ($lv < 8) {
                $lv = 8;
            }
            if ($lv > 20) {
                $lv = 20;
            }
            $sheet[$nid] = self::smallCurve($one[0], $lv, 400 + $lv * 50, $lv * 12);
        }
        // 城南荒野：原对白 15 级、1200 血、攻击 998。土狗跟野兔同一档。
        foreach (array(363 => '野兔', 364 => '野狼', 365 => '山猪', 30291 => '土狗') as $nid => $name) {
            $sheet[$nid] = self::smallCurve($name, 15, 1200, 150);
        }
        // 狼王、猪王比野兔厚，29 级打得死，不会一刀秒人。
        $sheet[30290] = self::smallCurve('【野狼王】', 22, 3600, 1200);
        $sheet[30294] = self::smallCurve('【山猪王】', 22, 3600, 1200);
        // 大老鼠保持原对白，不套街面模板。
        $sheet[150] = self::smallCurve('大老鼠', 5, 200, 500, 100, 0);
        // 长安主线杀怪。原攻击近万，是同一类偏高的式子；任务从 1 级就能接到。
        $sheet[700] = self::smallCurve('小流氓', 10, 600, 200, 80, 50);
        $sheet[700]['atk'] = 813;
        $sheet[700]['atk_min'] = 813;
        $sheet[700]['matk'] = 434;
        $sheet[700]['matk_min'] = 434;
        $sheet[700]['def'] = 113;
        $sheet[700]['def_min'] = 113;
        $sheet[700]['mdef'] = 213;
        $sheet[702] = self::smallCurve('众酒客', 10, 200, 200);
        $sheet[702]['atk'] = 1856;
        $sheet[702]['atk_min'] = 1856;
        $sheet[704] = self::smallCurve('凌月', 22, 2800, 700);
        $sheet[705] = self::smallCurve('绿衣女子', 22, 3000, 600);
        $sheet[706] = self::smallCurve('飞贼', 20, 2600, 500);
        $sheet[707] = self::smallCurve('萧晓月', 15, 2300, 300);
        $sheet[707]['atk'] = 2804;
        $sheet[707]['atk_min'] = 2804;
        $sheet[707]['matk'] = 1654;
        $sheet[707]['matk_min'] = 1654;
        $sheet[707]['def'] = 1284;
        $sheet[707]['def_min'] = 1284;
        return $sheet;
    }

    /**
     * 跟野兔同一套：攻击 (等级+2)×(等级+3)×3+80，防御 (等级+1)²×2+50。
     *
     * @return array<string,int|string>
     */
    private static function smallCurve($name, $lv, $hp, $exp, $atkPad = 80, $defPad = 50)
    {
        $lv = (int)$lv;
        $mp = (int)ceil(($lv + 30) * ($lv + 20) / 4) - 113;
        if ($mp < 1) {
            $mp = 1;
        }
        $atk = ($lv + 2) * ($lv + 3) * 3 + (int)$atkPad;
        $matk = ($lv + 1) * ($lv + 2) * 3 + 50;
        $def = ($lv + 1) * ($lv + 1) * 2 + (int)$defPad;
        if ($def < 1) {
            $def = 1;
        }
        $el = $lv - 3;
        if ($el < 0) {
            $el = 0;
        }
        return array(
            'name' => $name, 'lv' => $lv,
            'hp' => (int)$hp, 'maxhp' => (int)$hp, 'mp' => $mp, 'maxmp' => $mp,
            'atk' => $atk, 'atk_min' => $atk, 'matk' => $matk, 'matk_min' => $matk,
            'def' => $def, 'def_min' => $def, 'mdef' => $def,
            'ice_atk' => $el, 'fire_atk' => $el, 'thunder_atk' => $el,
            'ice_def' => $el, 'fire_def' => $el, 'thunder_def' => $el,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
            'exp' => (int)$exp,
        );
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

    /**
     * 演武斗法图、四圣试真心的任务怪不在怪物表里。
     * 点下去会提示没有这个编号，场景上也不当成可打的怪。
     * 数值沿用已经在表里的副本首领，只换名字。
     */
    private static function dungeonStandin($id)
    {
        $id = (int)$id;
        $names = array(
            90207 => '【羊力国师】',
            90208 => '【鹿力国师】',
            90209 => '【虎力国师】',
            90210 => '挑战【大小姐-真真】',
            90211 => '挑战【二小姐-爱爱】',
            90212 => '挑战【三小姐--怜怜】',
            90213 => '【黎山老母--化身】',
        );
        if (!isset($names[$id])) return null;
        $tpl = null;
        foreach (array(90173, 90172, 90218, 90206, 90203, 90135) as $tid) {
            $st = self::ku()->prepare('SELECT * FROM monster_def WHERE id=?');
            if (!$st) continue;
            $st->bind_param('i', $tid);
            $st->execute();
            $r = $st->get_result()->fetch_assoc();
            $st->close();
            if ($r) {
                $tpl = self::strip($r, array_combine(self::$MON_COLS, self::$MON_COLS));
                break;
            }
        }
        if (!is_array($tpl)) {
            $tpl = array(
                'lv' => 160,
                'hp' => 8000000, 'maxhp' => 8000000,
                'mp' => 200000, 'maxmp' => 200000,
                'atk' => 12000, 'matk' => 12000,
                'def' => 6000, 'mdef' => 6000,
                'ice_atk' => 0, 'fire_atk' => 0, 'thunder_atk' => 0,
                'ice_def' => 0, 'fire_def' => 0, 'thunder_def' => 0,
                'talk' => '', 'exp' => 0,
                'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
            );
        }
        $tpl['name'] = $names[$id];
        return $tpl;
    }

    /** 兵马俑坑(4,4)【兵马大元帅】。怪物表没有这一行时仍能进战斗。 */
    private static function marshalStandin()
    {
        return array(
            'name' => '【兵马大元帅】', 'lv' => 70,
            'hp' => 28000, 'maxhp' => 28000, 'mp' => 2000, 'maxmp' => 2000,
            'atk' => 8000, 'atk_min' => 6000, 'matk' => 4000, 'matk_min' => 3000,
            'def' => 3000, 'def_min' => 2000, 'mdef' => 2000,
            'ice_atk' => 20, 'fire_atk' => 20, 'thunder_atk' => 20,
            'ice_def' => 20, 'fire_def' => 20, 'thunder_def' => 20,
            'talk' => '', 'exp' => 6000,
            'self_heal' => 0, 'ind_atk' => 0, 'ind_def' => 0,
        );
    }

    private static function ku()
    {
        return \Hxxy\Infrastructure\Db\Database::gameMysqli();
    }
}
