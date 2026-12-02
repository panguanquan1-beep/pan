<?php
/**
 * 战斗公式可调参数表（2026-11-26 0436 再调：大幅度提高输出、降低受击）
 *
 * 所有入口必须通过 combat_formula_param() 读取，禁止把这些数字再散落到 sh/pk/ltpk 里。
 * 需要调数值时只改本文件。
 *
 * 未改：JINGANG_PCT=0.12、自愈规则、暴击×2、怪物打人元素攻=0、命中公式形态。
 */
return array(
    // 金刚：单次掉血上限 = 目标生命上限 × JINGANG_PCT；全地图/副本/通天塔同一套。
    'JINGANG_MODE' => 'percent_maxhp',
    'JINGANG_PCT' => 0.12,

    // 物理减伤：PhysRed = clamp(EffDef / (EffDef + K_DEF), 0, PHYS_RED_CAP)
    // 2026-11-26 0436：K_DEF 1200万→800万；PHYS_RED_CAP 0.70→0.50（高防怪不能再吃掉大部分玩家伤害）。
    'K_DEF' => 8000000,
    'PHYS_RED_CAP' => 0.50,

    // 等级压制：只作用于物理减伤，不作用于元素乘区。
    // LvRatio = clamp((守方等级 + K_LV_OFF) / (攻方等级 + K_LV_OFF), K_LV_MIN, K_LV_MAX)
    // 2026-11-26 0436：K_LV_MIN 0.80→1.00（高等级怪打人不再把玩家防御压薄）。K_LV_MAX 保持 1.00。
    // 区间收成 [1.00, 1.00] 后，等级差不再改变物理减伤。
    'K_LV_OFF' => 200,
    'K_LV_MIN' => 1.00,
    'K_LV_MAX' => 1.00,

    // 受击元素减伤（怪物打玩家/宠物：元素攻强制为 0）
    // ElemRed = clamp(K_ELEM_DEF * 三系防御合计 / 1000, 0, ELEM_RED_CAP)
    // 2026-11-26 0436：K_ELEM_DEF 0.06→0.08。
    // ELEM_RED_CAP 0.80→0.90：若只把 PHYS_RED_CAP 降到 0.50，高防玩家受击会变高，用元素减伤上限把受击再压下来。
    'K_ELEM_DEF' => 0.08,
    'ELEM_RED_CAP' => 0.90,

    // 输出元素倍率：Net = (冰攻-冰防)+(火攻-火防)+(雷攻-雷防)，单系可为负
    // ElemMul = clamp(1 + K_ELEM_ATK * Net / 1000, ELEM_MUL_MIN, ELEM_MUL_MAX)
    // 2026-11-26 0436：K_ELEM_ATK 0.04→0.06；ELEM_MUL_MAX 1.80→2.50。
    'K_ELEM_ATK' => 0.06,
    'ELEM_MUL_MIN' => 0.20,
    'ELEM_MUL_MAX' => 2.50,

    // 命中率：100% * (命中 + K_HIT_BONUS - 闪避) / 闪避；闪避为 0 时 100%
    'K_HIT_BONUS' => 65,

    // PVE 守方四率补正，锁定为 0（不再 +2）
    'PVE_DEFENDER_RATE_ADJUST' => 0,

    // 暴击倍率（发生时）；未暴击为 1。抗暴只影响判定。
    'CRIT_MUL' => 2.0,
);
