<?php
/**
 * 新师门群攻技能的多目标结算。
 * 主目标已由 sh02.php 完整处理（包含本回合一次熟练度+1和怪物反击）；
 * 本文件只把伤害分发给其余存活怪物，不再次增加熟练度，也不重复触发怪物反击。
 * 若开场未把场上同名怪全部拉进战斗，这里会补进空槽后再打（最多 3 只）。
 */
if (!class_exists('MenpaiSkillSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MenpaiSkillSystem');
}
include_once __DIR__ . '/group_battle.php';

$__gbFirstTarget = isset($GLOBALS['__gbTarget']) ? (int)$GLOBALS['__gbTarget'] : 1;
$__gbSkillDamageMap = array();
if ($__gbFirstTarget < 1 || $__gbFirstTarget > 3) $__gbFirstTarget = 1;
$__gbSkillDamageMap[$__gbFirstTarget] = isset($dxsh) ? $dxsh : 0;

$__gbSkillId = 0;
// 优先用 sh02 记下的本次师门技能编号。jn_ini 重建缓存时可能把 $jnidd
// 改成玩家技能表的最后一项（龙宫通常是单体 104），不能再用被改过的值。
if (isset($GLOBALS['__sectSkillId']) && (int)$GLOBALS['__sectSkillId'] > 0) {
    $__gbSkillId = (int)$GLOBALS['__sectSkillId'];
} elseif (isset($__newSectSkillId) && (int)$__newSectSkillId > 0) {
    $__gbSkillId = (int)$__newSectSkillId;
} elseif (isset($jnidd) && (int)$jnidd > 0) {
    $__gbSkillId = (int)$jnidd;
} elseif (isset($jnid) && (int)$jnid > 0) {
    $__gbSkillId = (int)$jnid;
}

if (MenpaiSkillSystem::isMulti($__gbSkillId)) {
    // sh03.php 会把 $iniFile 切换到玩家 zt.ini，这里必须重新载入 npc.ini 再读取槽位。
    include("./State/npc_ini.php");
    if (isset($wjid) && function_exists('gb_fill_aoe_companions')) {
        gb_fill_aoe_companions($iniFile, $wjid);
    }
    $__gbMultiSlots = gb_slots($iniFile);
    foreach ($__gbMultiSlots as $__gbSlotNo => $__gbSlot) {
        $__gbSlotNo = (int)$__gbSlotNo;
        if ($__gbSlotNo === $__gbFirstTarget || (isset($__gbSlot['hp']) && (float)$__gbSlot['hp'] <= 0)) continue;

        $GLOBALS['__gbTarget'] = $__gbSlotNo;
        $guaiwu = $iniFile->getCategory('怪物' . $__gbSlotNo . '号属性');
        if (!is_array($guaiwu) || !$guaiwu) continue;

        // 额外目标只结算玩家伤害，不再让它们重复反击。
        if (!class_exists('MenpaiSkillSystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MenpaiSkillSystem');
}
        $d = MenpaiSkillSystem::skill($__gbSkillId);
        $levelForBonus = isset($__skillLevelBefore) ? (int)$__skillLevelBefore : (isset($jnlvl) ? (int)$jnlvl : 1);
        $GLOBALS['__formula_opts'] = MenpaiSkillSystem::formulaOpts($__gbSkillId, $levelForBonus, false);
        if ($d && $d['type'] === 'magic') {
            $combat_defense_key = '魔防';
            include("./Battle/sh07.php");
            unset($combat_defense_key);
        } else {
            include("./Battle/sh06.php");
        }
        include("./Battle/sh04.php");
        $__gbSkillDamageMap[$__gbSlotNo] = isset($dxsh) ? $dxsh : 0;
        // sh04/sh06 可能再次切换 $iniFile，下一只怪前重新载入 npc.ini。
        include("./State/npc_ini.php");
    }
}

$GLOBALS['__gbDmgMap'] = $__gbSkillDamageMap;
// 不让后续其他脚本误把第一目标当作群攻循环的当前目标。
$GLOBALS['__gbTarget'] = $__gbFirstTarget;
unset($GLOBALS['__formula_opts']);
?>
