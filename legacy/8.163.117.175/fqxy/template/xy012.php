<?php
include_once("./wj/battle_return.php");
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

include_once("./core/page_bootstrap.php");
// 我的技能（参考 113_st_技能）：上半部分为选中技能详情，下半部分为技能列表。
// npc = 技能id（0=默认技能）；npc = "def_<id>" 设为默认（存 DB player_kv）。
include_once("./wp/item_view.php");
require_once __DIR__ . '/../../lib/PlayerDb.php';
require_once __DIR__ . '/../../lib/MenpaiSkillSystem.php';
// 技能页读取前先按共享技能表同步缓存，避免直接读到旧的空 jn.ini。
include_once("./ini/jn_ini.php");
$jf = "ache/$wjid/jn.ini";
$ini = DbIniStore::isFile($jf) ? DbIniStore::parseIniFile($jf, true, INI_SCANNER_RAW) : array();
$names = isset($ini['技能名字']) ? $ini['技能名字'] : array();
$lvs = isset($ini['技能等级']) ? $ini['技能等级'] : array();
$profs = isset($ini['技能熟练度']) ? $ini['技能熟练度'] : array();
unset($names['初始'], $lvs['初始'], $profs['初始']);
$sel = (string)$npcc;
if (strpos($sel, 'def_') === 0) {
    $sid = (int)substr($sel, 4);
    if (isset($names[$sid]) && page_lock()) { PlayerDb::set($wjid, 'jn_default', $sid); page_unlock(); }
    $sel = $sid;
}
$def = (int)PlayerDb::get($wjid, 'jn_default', '0');
if (!isset($names[$def])) { $def = 0; foreach ($names as $k => $v) { if ($k != 15 && $k != 3) { $def = $k; break; } } }
$sel = (int)$sel;
if (!isset($names[$sel])) $sel = $def;
echo "[我的技能]<br/>";
if (!$names) {
    echo "你还没有学会任何技能<br/>";
} else {
    $jnidd = $sel; $jnmz = $names[$sel]; $jnms = '';
    ob_start(); include("./wp/jnxx.php"); ob_end_clean();
    $lv = (int)$lvs[$sel];
    $mul = array(1 => 100, 2 => 150, 4 => 200);
    $base = MenpaiSkillSystem::isSectSkill($sel) ? 0 : (isset($mul[$sel]) ? $mul[$sel] : (($sel >= 5 && $sel <= 14) ? 300 : 0));
    $exp = isset($profs[$sel]) ? (int)$profs[$sel] : 0;
    if ($sel == 4) {
        // 参考服技能页：标题排山，副标排山倒海。战斗公式仍走原 sh02（与参考服 无消耗/1.6倍 不完全一致，121 不改公式）。
        echo iv_h($jnmz) . "<br/>";
        echo "排山倒海<br/>";
        echo "一位仙剑侠客在城南荒野传授的武功~<br/>";
        echo "魔攻<br/>";
        echo "特效:无消耗，在PK战斗中造成对方生命值上限百分之1的伤害(这个伤害值不超过自身物理攻击上限的0.05倍)，在打怪战斗中造成对方生命值上限百分之1的伤害(这个伤害值不超过自身魔法攻击上限的0.5倍)<br/>";
        echo "攻击一个目标，造成自身魔法攻击上限1.6倍的额外伤害<br/>";
        echo "技能等级:$lv<br/>";
        echo "伤害系数:2<br/>";
        echo "兵器类型:任意<br/>";
        echo "技能熟练度:$exp<br/>";
    } else {
        echo iv_h($jnmz) . "<br/>" . iv_h($jnms) . "<br/>";
        if ($base) { $mx = $lv * $base - $lv * 2; echo "伤害:" . ceil($mx / 1.3) . "-" . $mx . "点<br/>"; }
        if (MenpaiSkillSystem::isSectSkill($sel)) {
            $skillInfo = MenpaiSkillSystem::skill($sel);
            if (!empty($skillInfo['multi'])) {
                echo "攻击类型:群攻（同场全部目标，最多3只）<br/>";
            } else {
                echo "攻击类型:单体<br/>";
            }
            echo "兵器类型:" . iv_h($skillInfo['weapon']) . "<br/>";
            echo "技能等级:$lv<br/>";
            echo "技能熟练度:$exp<br/>";
        } elseif ($sel != 3 && $sel != 15) {
            echo "技能等级:$lv<br/>";
        }
    }
    echo iv_link('查看被动心法', 746, '12_0') . "<br/>=====================<br/>";
    echo ($sel == $def ? '默认技能' : iv_link('设为默认', 12, 'def_' . $sel)) . " " . iv_link('废除', 746, '12_' . $sel) . "<br/>";
    echo iv_link('自创新技能', 746, '12_0') . "<br/>----------<br/>";
    $i = 0;
    foreach ($names as $id => $nm) {
        $i++;
        $t = ($id == 3 || $id == 15) ? $nm : $nm . "(" . (int)$lvs[$id] . ")";
        if ($id == $def) $t .= "(默认)";
        echo "$i." . iv_link(iv_h($t), 12, $id) . "<br/>";
    }
}
echo "----------<br/>" . iv_link('我的状态', 11, 0) . "<br/>" . br_iv_link('0') . "<br/>";
