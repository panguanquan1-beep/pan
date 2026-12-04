<?php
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

if ($jnidd == 1) {
    $jnmz = '普攻';
    $jnms = '对单个目标造成普通伤害';
} elseif ($jnidd == 2) {
    $jnmz = '挥砍';
    $jnms = '对单个目标造成较高的伤害';
} elseif ($jnidd == 3) {
    $jnmz = '捕捉';
    $jnms = '战斗中使用可将对手收为宠物（对玩家无效）';
} elseif ($jnidd == 4) {
    $jnmz = '排山';
    $jnms = '排山倒海。一位仙剑侠客在城南荒野传授的武功~';
} elseif ($jnidd == 5) {
    $jnmz = '举火';
    $jnms = '举火烧天势。';
} elseif ($jnidd == 6) {
    $jnmz = '霸王枪';
    $jnms = '霸王枪。';
} elseif ($jnidd == 7) {
    $jnmz = '风波未宁';
    $jnms = '风波未宁。';
} elseif ($jnidd == 8) {
    $jnmz = '十二叉';
    $jnms = '风波十二叉。';
} elseif ($jnidd == 9) {
    $jnmz = '佛光普度'; $jnms = '普陀山专用特殊技能';
} elseif ($jnidd == 10) {
    $jnmz = '如来神掌'; $jnms = '普陀山专用特殊技能';
} elseif ($jnidd == 11) {
    $jnmz = '天师正道';
    $jnms = '天师正道。';
} elseif ($jnidd == 12) {
    $jnmz = '五雷咒';
    $jnms = '五雷咒。';
} elseif ($jnidd == 13) {
    $jnmz = '迷魂心法'; $jnms = '月宫专用特殊技能';
} elseif ($jnidd == 14) {
    $jnmz = '回梦心法'; $jnms = '月宫专用特殊技能';
} elseif ($jnidd == 15) {
    $jnmz = '查看'; $jnms = '观察敌人的详细情况';
} elseif (MenpaiSkillSystem::isSectSkill($jnidd)) {
    $d = MenpaiSkillSystem::skill($jnidd);
    $jnmz = $d['short'];
    $jnms = $d['name'] . '：' . $d['desc'] . '消耗' . (int)$d['cost'] . '点魔力。';
}
?>
