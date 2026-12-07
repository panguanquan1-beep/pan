<?php
/**
 * 三门派新师门技能系统（PHP 5.6）
 * 将军府：101 灵蛇出洞 / 102 拔草寻蛇
 * 龙宫：103 风波叉法 / 104 风波十二叉
 * 方寸山：105 谈笑退天兵 / 106 勇斗二郎神
 * 普陀山：9 佛光普度 / 10 如来神掌（107、108 是同一套，留给已经学会新编号的角色）
 * 月宫：13 迷魂心法 / 14 回梦心法（109、110 同上）
 * 官方技能 4 排山倒海、5 举火烧天势、7 风波未宁、8 风波十二叉、11 天师正道、12 五雷咒保持原编号。
 * 熟练度每次成功施放 +1；1-8级；等级提升只影响技能最终倍率。
 */

class MenpaiSkillSystem
{
    const VERSION = '20261117_v1';
    const MAX_LEVEL = 8;

    /** 武财神两套套装兵器：不限制门派，装备后可施放全部门派技能。 */
    private static $universalWeapons = array(
        11500 => '玄坛金鞭',
        11506 => '镇财关刀'
    );

    private static $skills = array(
        101 => array(
            'short' => '灵蛇', 'name' => '灵蛇出洞', 'school' => '将军府', 'weapon' => '枪',
            'type' => 'phys', 'cost' => 8, 'multi' => 0, 'base' => 300, 'ratio' => 0.35,
            'pk_ratio' => 0.40,
            'desc' => '霸王枪法第一卷！攻击一个敌人，基础伤害300点，附加自身物理攻击上限0.35倍的额外伤害；PK中额外增加自身物理攻击上限0.4倍的伤害。'
        ),
        102 => array(
            'short' => '拔草', 'name' => '拔草寻蛇', 'school' => '将军府', 'weapon' => '枪',
            'type' => 'phys', 'cost' => 10, 'multi' => 1, 'base' => 200, 'ratio' => 0.20,
            'pk_ratio' => 0,
            'desc' => '【群攻】霸王枪法第二卷！攻击同场全部目标（最多3只），基础伤害200点，附加自身物理攻击上限0.2倍的额外伤害。'
        ),
        103 => array(
            'short' => '风波', 'name' => '风波叉法', 'school' => '龙宫', 'weapon' => '叉',
            'type' => 'phys', 'cost' => 10, 'multi' => 1, 'base' => 200, 'ratio' => 0.25,
            'pk_ratio' => 0,
            'desc' => '【群攻】风波叉法！攻击同场全部目标（最多3只），基础伤害200点，附加自身物理攻击上限0.25倍的额外伤害。'
        ),
        104 => array(
            'short' => '风叉', 'name' => '风波十二叉', 'school' => '龙宫', 'weapon' => '叉',
            'type' => 'phys', 'cost' => 41, 'multi' => 0, 'base' => 0, 'ratio' => 2.20,
            'pk_ratio' => 5.45,
            'desc' => '风波十二叉！攻击一个目标，附加自身物理攻击上限2.2倍的额外伤害；PK中额外增加自身物理攻击上限5.45倍的伤害。'
        ),
        105 => array(
            'short' => '谈笑', 'name' => '谈笑退天兵', 'school' => '方寸山', 'weapon' => '棍',
            'type' => 'magic', 'cost' => 11, 'multi' => 1, 'base' => 200, 'ratio' => 1.90,
            'pk_ratio' => 0,
            'desc' => '【群攻】千钧棒法第二卷！攻击同场全部目标（最多3只），基础伤害200点，附加自身魔法攻击上限1.9倍的额外伤害。'
        ),
        106 => array(
            'short' => '勇斗', 'name' => '勇斗二郎神', 'school' => '方寸山', 'weapon' => '棍',
            'type' => 'magic', 'cost' => 48, 'multi' => 0, 'base' => 0, 'ratio' => 3.00,
            'pk_ratio' => 0, 'hp_ratio' => 0.17, 'hp_cap_ratio' => 9,
            'desc' => '勇斗二郎神！攻击一个目标，附加自身魔法攻击上限3倍的额外伤害；杀怪战斗额外造成目标生命上限17%的伤害，该部分最多不超过自身魔法攻击上限9倍。'
        ),
        107 => array(
            'short' => '佛光', 'name' => '佛光普度', 'school' => '普陀山', 'weapon' => '杖',
            'type' => 'magic', 'cost' => 11, 'multi' => 1, 'base' => 200, 'ratio' => 1.80,
            'pk_ratio' => 0, 'weapon_optional' => 1,
            'desc' => '【群攻】佛光普度！攻击同场全部目标（最多3只），基础伤害200点，附加自身魔法攻击上限1.8倍的额外伤害。'
        ),
        108 => array(
            'short' => '如来', 'name' => '如来神掌', 'school' => '普陀山', 'weapon' => '杖',
            'type' => 'magic', 'cost' => 48, 'multi' => 0, 'base' => 0, 'ratio' => 3.00,
            'pk_ratio' => 0, 'hp_ratio' => 0.12, 'hp_cap_ratio' => 8, 'weapon_optional' => 1,
            'desc' => '如来神掌！攻击一个目标，附加自身魔法攻击上限3倍的额外伤害；杀怪战斗额外造成目标生命上限12%的伤害，该部分最多不超过自身魔法攻击上限8倍。'
        ),
        109 => array(
            'short' => '迷魂', 'name' => '迷魂心法', 'school' => '月宫', 'weapon' => '剑',
            'type' => 'magic', 'cost' => 10, 'multi' => 1, 'base' => 200, 'ratio' => 1.40,
            'pk_ratio' => 0, 'weapon_optional' => 1,
            'desc' => '【群攻】迷魂心法！攻击同场全部目标（最多3只），基础伤害200点，附加自身魔法攻击上限1.4倍的额外伤害。'
        ),
        110 => array(
            'short' => '回梦', 'name' => '回梦心法', 'school' => '月宫', 'weapon' => '剑',
            'type' => 'magic', 'cost' => 40, 'multi' => 0, 'base' => 0, 'ratio' => 2.20,
            'pk_ratio' => 0, 'hp_ratio' => 0.22, 'hp_cap_ratio' => 6, 'weapon_optional' => 1,
            'desc' => '回梦心法！攻击一个目标，附加自身魔法攻击上限2.2倍的额外伤害；杀怪战斗额外造成目标生命上限22%的伤害，该部分最多不超过自身魔法攻击上限6倍。'
        )
    );

    /** 升到对应等级所需的累计熟练度。 */
    private static $thresholds = array(
        1 => 0,
        2 => 100,
        3 => 300,
        4 => 600,
        5 => 1000,
        6 => 1500,
        7 => 2200,
        8 => 3000
    );

    /** 保留旧技能系统已经使用过的成长节奏，限制为 8 级。 */
    private static $levelMultiplier = array(
        1 => '1.00', 2 => '1.10', 3 => '1.20', 4 => '1.40',
        5 => '1.50', 6 => '1.60', 7 => '1.70', 8 => '1.80'
    );

    public static function all()
    {
        return self::$skills;
    }

    /** 先拜师的角色学的是 9/10/13/14，和后来的 107-110 是同一门技能。 */
    private static $same = array(9 => 107, 10 => 108, 13 => 109, 14 => 110);

    private static function canon($skillId)
    {
        $id = (int)$skillId;
        return isset(self::$same[$id]) ? self::$same[$id] : $id;
    }

    public static function isSectSkill($skillId)
    {
        return isset(self::$skills[self::canon($skillId)]);
    }

    public static function isMulti($skillId)
    {
        $id = self::canon($skillId);
        return isset(self::$skills[$id]) && !empty(self::$skills[$id]['multi']);
    }

    public static function skill($skillId)
    {
        $id = self::canon($skillId);
        return isset(self::$skills[$id]) ? self::$skills[$id] : null;
    }

    /** 读取玩家当前穿戴的主武器；slot_id=1 为兵器槽。 */
    public static function equippedWeapon($playerId)
    {
        $playerId = (int)$playerId;
        if ($playerId <= 10000000) return false;
        $db = ItemDb::conn();
        $st = $db->prepare('SELECT d.id,d.name,d.type_text,d.sub_type FROM player_equip e JOIN player_item p ON p.id=e.player_item_id JOIN item_def d ON d.id=p.item_id WHERE e.player_id=? AND e.slot_id=1 LIMIT 1');
        if (!$st) return false;
        $st->bind_param('i', $playerId);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : false;
        $st->close();
        return $row ? $row : false;
    }

    /** 只有装备了对应兵器的玩家才能施放师门技能；未装备或剑等其他武器一律禁止。 */
    public static function weaponCheck($playerId, $skillId, &$message = '')
    {
        $d = self::skill($skillId);
        if (!$d) return true;
        // 普陀、月宫入门还没发杖和剑，先按说明施放，不拦「只有装备杖才能使用」。
        if (!empty($d['weapon_optional'])) return true;
        $weapon = self::equippedWeapon($playerId);
        if ($weapon) {
            $__wid = isset($weapon['id']) ? (int)$weapon['id'] : 0;
            $__wname = isset($weapon['name']) ? (string)$weapon['name'] : '';
            $__universal = isset(self::$universalWeapons[$__wid]);
            if (!$__universal && $__wname !== '') {
                foreach (self::$universalWeapons as $__uname) {
                    if (strpos($__wname, $__uname) !== false) { $__universal = true; break; }
                }
            }
            if ($__universal) return true;
        }
        if (!$weapon) {
            $message = '该技能只有装备' . $d['weapon'] . '才能使用！';
            return false;
        }
        $sub = isset($weapon['sub_type']) ? trim((string)$weapon['sub_type']) : '';
        $typeText = isset($weapon['type_text']) ? trim((string)$weapon['type_text']) : '';
        $name = isset($weapon['name']) ? trim((string)$weapon['name']) : '';
        $haystack = $sub . ' ' . $typeText . ' ' . $name;
        $expected = $d['weapon'];
        $matched = false;
        if ($sub !== '' && $sub !== '兵器' && $sub !== '武器') {
            $matched = ($sub === $expected || strpos($sub, $expected) !== false);
        }
        if (!$matched && $typeText !== '') {
            $matched = (strpos($typeText, $expected) !== false);
        }
        if (!$matched) {
            if ($expected === '枪') $matched = (strpos($name, '枪') !== false);
            elseif ($expected === '叉') $matched = (strpos($name, '叉') !== false);
            elseif ($expected === '棍') $matched = (preg_match('/棍|棒/', $name) === 1);
            elseif ($expected === '杖') $matched = (strpos($name, '杖') !== false);
            elseif ($expected === '剑') $matched = (strpos($name, '剑') !== false);
        }
        if (!$matched) {
            $message = '该技能只有装备' . $expected . '才能使用！';
            return false;
        }
        return true;
    }

    public static function manaCost($skillId)
    {
        $d = self::skill($skillId);
        return $d ? (int)$d['cost'] : 0;
    }

    public static function levelMultiplier($level)
    {
        $level = (int)$level;
        if ($level < 1) $level = 1;
        if ($level > self::MAX_LEVEL) $level = self::MAX_LEVEL;
        return (float)self::$levelMultiplier[$level];
    }

    private static function integerString($value)
    {
        if ($value === null || $value === '') return '0';
        $s = trim((string)$value);
        if (preg_match('/^-?\d+(?:\.\d+)?$/', $s)) {
            if (strpos($s, '.') !== false) $s = substr($s, 0, strpos($s, '.'));
            $negative = (isset($s[0]) && $s[0] === '-');
            $digits = $negative ? substr($s, 1) : $s;
            $digits = ltrim($digits, '0');
            if ($digits === '') return '0';
            return ($negative ? '-' : '') . $digits;
        }
        if (is_numeric($value)) return sprintf('%.0f', (float)$value);
        return '0';
    }

    private static function bigAdd($a, $b)
    {
        $a = self::integerString($a); $b = self::integerString($b);
        if (function_exists('bcadd')) return bcadd($a, $b, 0);
        return (string)((float)$a + (float)$b);
    }

    private static function bigMulRatio($value, $ratio)
    {
        $value = self::integerString($value);
        $ratio = (string)$ratio;
        if (function_exists('bcmul')) return bcmul($value, $ratio, 0);
        return sprintf('%.0f', (float)$value * (float)$ratio);
    }

    private static function safeResult($value)
    {
        $value = self::integerString($value);
        if (function_exists('bccomp')) {
            if (bccomp($value, '0', 0) < 0) return '0';
        } else {
            if ((float)$value < 0) return '0';
        }
        // 不以 PHP_INT_MAX / (int) 截断千亿级伤害
        return $value;
    }

    public static function nextThreshold($level)
    {
        $level = (int)$level;
        if ($level >= self::MAX_LEVEL) return null;
        $next = $level + 1;
        return isset(self::$thresholds[$next]) ? self::$thresholds[$next] : null;
    }

    public static function current($playerId, $skillId)
    {
        $playerId = (int)$playerId; $skillId = (int)$skillId;
        if ($playerId <= 10000000 || !self::isSectSkill($skillId)) return false;
        $db = ItemDb::conn();
        $st = $db->prepare('SELECT jndj,jnjy FROM xy_player_jnn WHERE wjid=? AND jnid=? ORDER BY id LIMIT 1');
        if (!$st) return false;
        $st->bind_param('ii', $playerId, $skillId);
        if (!$st->execute()) { $st->close(); return false; }
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : false;
        $st->close();
        if (!$row) return false;
        $lv = (int)$row['jndj'];
        if ($lv < 1) $lv = 1;
        if ($lv > self::MAX_LEVEL) $lv = self::MAX_LEVEL;
        return array('level' => $lv, 'proficiency' => (int)$row['jnjy']);
    }

    /** 成功施放後呼叫一次；返回升級前後資訊。 */
    public static function recordUse($playerId, $skillId)
    {
        $playerId = (int)$playerId; $skillId = (int)$skillId;
        if ($playerId <= 10000000 || !self::isSectSkill($skillId)) return false;
        $db = ItemDb::conn();
        $st = $db->prepare('UPDATE xy_player_jnn SET jnjy=jnjy+1 WHERE wjid=? AND jnid=?');
        if (!$st) return false;
        $st->bind_param('ii', $playerId, $skillId);
        $ok = $st->execute();
        $affected = $st->affected_rows;
        $st->close();
        if (!$ok || $affected < 1) return false;

        $now = self::current($playerId, $skillId);
        if (!$now) return false;
        $oldLevel = (int)$now['level'];
        $exp = (int)$now['proficiency'];
        $newLevel = $oldLevel;
        while ($newLevel < self::MAX_LEVEL && $exp >= self::$thresholds[$newLevel + 1]) {
            $newLevel++;
        }
        if ($newLevel !== $oldLevel) {
            $st = $db->prepare('UPDATE xy_player_jnn SET jndj=? WHERE wjid=? AND jnid=?');
            if ($st) {
                $st->bind_param('iii', $newLevel, $playerId, $skillId);
                $st->execute();
                $st->close();
            }
        }
        self::invalidateSkillCache($playerId);
        return array(
            'level_before' => $oldLevel,
            'level_after' => $newLevel,
            'proficiency' => $exp,
            'next' => self::nextThreshold($newLevel),
            'leveled' => ($newLevel > $oldLevel)
        );
    }

    private static function invalidateSkillCache($playerId)
    {
        $file = dirname(__DIR__, 2) . '/web' . '/fqxy/ache/' . (int)$playerId . '/jn.ini';
        if (class_exists('DbIniStore', false)) {
            DbIniStore::unlinkPath($file);
        } elseif (is_file($file)) {
            @unlink($file);
        }
    }

    /** 根据截图设定的基础值和攻击上限比例，计算技能额外伤害。 */
    /**
     * 师门技能对本次伤害的倍率：1 + (ratio [+ pk_ratio]) × 等级成长。
     * 谈笑约 2.9 起，勇斗约 4.0 起，随技能等级再涨；不再只加一段可忽略的固定额外伤害。
     */
    public static function skillMultiplier($skillId, $level, $isPvp)
    {
        $d = self::skill($skillId);
        if (!$d) return 1.0;
        $level = max(1, min(self::MAX_LEVEL, (int)$level));
        $lv = isset(self::$levelMultiplier[$level]) ? (float)self::$levelMultiplier[$level] : 1.0;
        $ratio = isset($d['ratio']) ? (float)$d['ratio'] : 0.0;
        if ($isPvp && !empty($d['pk_ratio'])) {
            $ratio = $ratio + (float)$d['pk_ratio'];
        }
        $mul = 1.0 + $ratio * $lv;
        if ($mul < 1.0) {
            $mul = 1.0;
        }
        return $mul;
    }

    public static function bonusDamage($skillId, $attacker, $defender, $level, $isPvp)
    {
        $d = self::skill($skillId);
        if (!$d || !is_array($attacker)) return 0;
        $statKey = ($d['type'] === 'magic') ? 'max魔攻' : 'max攻击';
        $stat = isset($attacker[$statKey]) ? self::integerString($attacker[$statKey]) : '0';
        if (substr($stat, 0, 1) === '-') $stat = '0';

        // 攻击比例已改到 skillMultiplier 乘在本次伤害上；这里只保留技能表里的固定基础伤害（随等级成长）。
        $core = (string)(int)$d['base'];
        $level = max(1, min(self::MAX_LEVEL, (int)$level));
        $core = self::bigMulRatio($core, self::$levelMultiplier[$level]);

        // 勇斗二郎神的 17% 生命特效按截图保留 9 倍魔攻硬上限，不让等级倍率突破该上限。
        $hpExtra = '0';
        if (!$isPvp && !empty($d['hp_ratio']) && is_array($defender)) {
            $maxHp = '0';
            foreach (array('maxhp', 'max_hp', '生命上限', 'max生命') as $k) {
                if (isset($defender[$k]) && is_numeric($defender[$k])) { $maxHp = self::integerString($defender[$k]); break; }
            }
            if ($maxHp === '0' && isset($defender['hp']) && is_numeric($defender['hp'])) {
                $maxHp = self::integerString($defender['hp']);
            }
            $hpExtra = self::bigMulRatio($maxHp, (string)$d['hp_ratio']);
            $cap = self::bigMulRatio($stat, (string)$d['hp_cap_ratio']);
            if (function_exists('bccomp')) {
                if (bccomp($hpExtra, $cap, 0) > 0) $hpExtra = $cap;
            } elseif ((float)$hpExtra > (float)$cap) {
                $hpExtra = $cap;
            }
        }

        return self::safeResult(self::bigAdd($core, $hpExtra));
    }

    /**
     * 把生命百分比与固定基础伤害交给统一公式（hp_ratio / extra_flat），
     * 不要在算出总伤后再追加，否则会跳过元素/暴击/金刚顺序，也可能重复结算。
     */
    public static function formulaOpts($skillId, $level, $isPvp)
    {
        $d = self::skill($skillId);
        $opts = array();
        if (!$d) return $opts;
        $level = max(1, min(self::MAX_LEVEL, (int)$level));
        $lv = isset(self::$levelMultiplier[$level]) ? (float)self::$levelMultiplier[$level] : 1.0;
        $core = isset($d['base']) ? ((float)$d['base'] * $lv) : 0.0;
        if ($core > 0) {
            $opts['extra_flat'] = $core;
        }
        if (!$isPvp && !empty($d['hp_ratio'])) {
            $opts['hp_ratio'] = (float)$d['hp_ratio'];
            if (!empty($d['hp_cap_ratio'])) {
                $opts['hp_cap_ratio'] = (float)$d['hp_cap_ratio'];
            }
            $opts['hp_cap_stat'] = (isset($d['type']) && $d['type'] === 'magic') ? 'max魔攻' : 'max攻击';
        }
        return $opts;
    }

    public static function addBonusToDamage($damage, $skillId, $attacker, $defender, $level, $isPvp)
    {
        // 已并入 combat_calc_damage_v2，保留函数以免旧调用报错。
        return $damage;
    }

    /** 本次施放成功后显示熟练度和自动升级消息。 */
    public static function useMessage($skillId, $result)
    {
        $d = self::skill($skillId);
        if (!$d) return '';
        if (!$result || !isset($result['proficiency'])) {
            return '<font color=red>【' . htmlspecialchars($d['short'], ENT_QUOTES, 'UTF-8') . '】本次熟练度记录失败，请联系GM检查技能数据表。</font><br/>';
        }
        if (!empty($result['leveled'])) {
            return '<font color=green>【' . htmlspecialchars($d['short'], ENT_QUOTES, 'UTF-8') . '】熟练度+' . '1，技能自动升至' . (int)$result['level_after'] . '级！</font><br/>';
        }
        if ((int)$result['level_after'] >= self::MAX_LEVEL) {
            return '<font color=green>【' . htmlspecialchars($d['short'], ENT_QUOTES, 'UTF-8') . '】熟练度+1，技能已达8级上限。</font><br/>';
        }
        return '<font color=green>【' . htmlspecialchars($d['short'], ENT_QUOTES, 'UTF-8') . '】熟练度+1。</font><br/>';
    }
}
?>
