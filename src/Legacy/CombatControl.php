<?php
/**
 * 击晕 / 冰冻 / 麻痹 控制类
 *
 * 规则：
 * - 击晕：命中后按累计击晕几率触发，2 回合内无法反击，受到的伤害正常计算。
 * - 冰冻：命中后按累计冰冻几率触发，随机持续 1~3 回合，期间无法反击，伤害正常计算。
 * - 麻痹：命中后按累计麻痹几率触发，1 回合内无法反击；触发当次伤害强制暴击，且对方元素防降低 50%。
 * - 三种控制不叠加；目标已被控制时不再重复触发。
 * - 门派被动：将军府 +1% 击晕，龙宫 +1% 冰冻，方寸山 +1% 麻痹。
 * - 装备/套装上的 stun_rate、freeze_rate、paralyze_rate 会计入累计几率。
 * - 怪物侧：只有武财神试炼场的守卫会击晕玩家（赵公明 5%、关羽 8%），其他怪不控制。
 * - 几率上限：击晕/冰冻/麻痹 100%，抗晕 100%。
 *
 * 状态存战斗 ini（npc_ini）的「战斗控制」分组：
 *   怪物 = "stun|2" / "freeze|3" / "paralyze|1"；玩家被控制时 玩家 = "stun|1"
 */
require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';
if (is_file(dirname(__DIR__, 2) . '/web/lib/DbIniStore.php')) require_once dirname(__DIR__, 2) . '/web/lib/DbIniStore.php';

class CombatControl
{
    const CAP_STUN     = 100;
    const CAP_FREEZE   = 100;
    const CAP_PARALYZE = 100;
    const CAP_RESIST   = 100;

    /** 读取玩家门派：优先用本次战斗已经算好的 $wjxx1，避免重复读状态。 */
    public static function menpai($pid, $playerStats = null)
    {
        if (is_array($playerStats) && isset($playerStats['门派'])) return (int)$playerStats['门派'];
        if (class_exists('DbIniStore')) {
            $path = dirname(__DIR__, 2) . '/web/fqxy/ache/' . (int)$pid . '/zt.ini';
            $d = DbIniStore::load($path);
            if (isset($d['玩家信息']['门派'])) return (int)$d['玩家信息']['门派'];
        }
        return 0;
    }

    /** 玩家装备 + 门派被动提供的控制几率（%） */
    public static function rates($pid, $playerStats = null)
    {
        $t = ItemDb::equipTotals((int)$pid);
        $stun = isset($t['stun_rate']) ? (int)$t['stun_rate'] : 0;
        $frz  = isset($t['freeze_rate']) ? (int)$t['freeze_rate'] : 0;
        $par  = isset($t['paralyze_rate']) ? (int)$t['paralyze_rate'] : 0;
        $res  = isset($t['stun_resist']) ? (int)$t['stun_resist'] : 0;

        // 门派被动：将军府 1% 击晕，龙宫 1% 冰冻，方寸山 1% 麻痹
        $mp = self::menpai($pid, $playerStats);
        if ($mp === 1) $stun += 1;
        elseif ($mp === 2) $frz += 1;
        elseif ($mp === 4) $par += 1;

        if ($stun < 0) $stun = 0;
        if ($frz < 0) $frz = 0;
        if ($par < 0) $par = 0;
        if ($res < 0) $res = 0;
        if ($stun > self::CAP_STUN) $stun = self::CAP_STUN;
        if ($frz > self::CAP_FREEZE) $frz = self::CAP_FREEZE;
        if ($par > self::CAP_PARALYZE) $par = self::CAP_PARALYZE;
        if ($res > self::CAP_RESIST) $res = self::CAP_RESIST;
        return array('stun' => $stun, 'freeze' => $frz, 'paralyze' => $par, 'resist' => $res);
    }

    /** 塔怪击晕玩家的基础几率（%）；其他怪 0 */
    public static function monsterStunChance($npcId, $floor)
    {
        if ($npcId !== 31200 && $npcId !== 31120) return 0;
        return ((int)$floor >= 301) ? 8 : 5;
    }

    /** 读取某方的控制状态：array(type, rounds) */
    public static function active($iniFile, $who)
    {
        $v = $iniFile->getItem('战斗控制', $who);
        if (!$v || strpos($v, '|') === false) return array('', 0);
        list($type, $rounds) = explode('|', $v, 2);
        $rounds = (int)$rounds;
        if ($rounds <= 0 || !in_array($type, array('stun', 'freeze', 'paralyze'), true)) return array('', 0);
        return array($type, $rounds);
    }

    /** 写入/消耗控制状态（rounds<=0 表示清除） */
    public static function setState($iniFile, $who, $type, $rounds)
    {
        if ($rounds <= 0 || $type === '') $iniFile->updItem('战斗控制', array($who => ''));
        else $iniFile->updItem('战斗控制', array($who => $type . '|' . (int)$rounds));
    }

    /**
     * 玩家出手命中前：读取/触发怪物控制状态。
     * 返回当前本次伤害应使用的状态（paralyze 会强制暴击并降低元素防 50%）。
     */
    public static function beforePlayerHit($iniFile, $pid, $npcId, $floor, &$msg, $playerStats = null)
    {
        list($type, $rounds) = self::active($iniFile, '怪物');
        if ($rounds > 0) {
            // 已有控制：本次伤害按该状态结算，不再叠加新控制
            return $type;
        }

        $r = self::rates($pid, $playerStats);
        $anti = self::monsterStunResist($iniFile, $npcId);
        $factor = (100.0 - $anti) / 100.0;
        if ($factor < 0) $factor = 0.0;
        // 击晕：2 回合无法反击（受怪物抗晕抵消）
        if ($r['stun'] > 0 && mt_rand(1, 10000) <= (int)round($r['stun'] * $factor * 100)) {
            self::setState($iniFile, '怪物', 'stun', 2);
            $msg[] = '你击晕了对手，2 回合内它无法反击！';
            return 'stun';
        }
        // 冰冻：随机 1~3 回合
        if ($r['freeze'] > 0 && mt_rand(1, 10000) <= (int)round($r['freeze'] * $factor * 100)) {
            $n = mt_rand(1, 3);
            self::setState($iniFile, '怪物', 'freeze', $n);
            $msg[] = '你冰冻了对手，持续 ' . $n . ' 回合，期间无法反击！';
            return 'freeze';
        }
        // 麻痹：1 回合无法反击；当次伤害强制暴击，元素防 -50%
        if ($r['paralyze'] > 0 && mt_rand(1, 10000) <= (int)round($r['paralyze'] * $factor * 100)) {
            self::setState($iniFile, '怪物', 'paralyze', 1);
            $msg[] = '你麻痹了对手，1 回合内它无法反击；本次伤害强制暴击，元素防降低 50%！';
            return 'paralyze';
        }
        return '';
    }

    /** 读怪物抗晕；字段缺失则补 0。 */
    public static function monsterStunResist($iniFile, $npcId)
    {
        $anti = 0.0;
        $slot = isset($GLOBALS['__gbTarget']) ? (int)$GLOBALS['__gbTarget'] : 1;
        if ($slot < 1 || $slot > 3) $slot = 1;
        if ($iniFile && is_object($iniFile) && method_exists($iniFile, 'getItem')) {
            $v = $iniFile->getItem('怪物' . $slot . '号属性', '抗晕');
            if ($v === '' || $v === null) {
                $v = $iniFile->getItem('怪物' . $slot . '号属性', 'stun_resist');
            }
            if ($v === '' || $v === null) {
                if (method_exists($iniFile, 'updItem')) {
                    $iniFile->updItem('怪物' . $slot . '号属性', array('抗晕' => '0'));
                }
                $anti = 0.0;
            } else {
                $anti = (float)$v;
            }
        }
        if ($anti < 0) $anti = 0.0;
        if ($anti > self::CAP_RESIST) $anti = (float)self::CAP_RESIST;
        return $anti;
    }

    /** 玩家出手命中后：兼容旧调用点；若已由 beforePlayerHit 触发则直接返回。 */
    public static function afterPlayerHit($iniFile, $pid, $npcId, $floor, &$msg, $playerStats = null)
    {
        if (!empty($GLOBALS['__control_rolled'])) return;
        $GLOBALS['__control_rolled'] = 1;
        $GLOBALS['__control_messages'] = array();
        $type = self::beforePlayerHit($iniFile, $pid, $npcId, $floor, $GLOBALS['__control_messages'], $playerStats);
        foreach ($GLOBALS['__control_messages'] as $m) $msg[] = $m;
        if ($type !== '') $GLOBALS['__control_triggered'] = $type;
    }

    /** 怪物出手后：按几率击晕玩家（受抗晕抵消） */
    public static function afterMonsterHit($iniFile, $pid, $npcId, $floor, &$msg)
    {
        list($type, $rounds) = self::active($iniFile, '玩家');
        if ($rounds > 0) return;
        $chance = self::monsterStunChance($npcId, $floor);
        if ($chance <= 0) return;
        $r = self::rates($pid);
        $chance = $chance * (100 - $r['resist']) / 100;
        if ($chance <= 0) return;
        if (mt_rand(1, 1000) <= (int)round($chance * 10)) {
            self::setState($iniFile, '玩家', 'stun', 1);
            $msg[] = '你被对手击晕，本回合无法行动！';
        }
    }

    /** 玩家本回合是否被控（被控则伤害作废） */
    public static function playerBlocked($iniFile, &$msg)
    {
        list($type, $rounds) = self::active($iniFile, '玩家');
        if ($rounds <= 0) return false;
        $rounds--;
        self::setState($iniFile, '玩家', $type, $rounds);
        $label = ($type === 'freeze') ? '你被冰冻，' : (($type === 'paralyze') ? '你被麻痹，' : '你被击晕，');
        $msg[] = $label . '本回合无法行动！';
        return true;
    }

    /** 怪物本回合是否被控（被控则伤害作废） */
    public static function monsterBlocked($iniFile, &$msg)
    {
        list($type, $rounds) = self::active($iniFile, '怪物');
        if ($rounds <= 0) return false;
        $rounds--;
        self::setState($iniFile, '怪物', $type, $rounds);
        $label = ($type === 'freeze') ? '对手被冰冻中，' : (($type === 'paralyze') ? '对手被麻痹中，' : '对手被击晕中，');
        $msg[] = $label . '本回合无法反击！';
        return true;
    }
}
