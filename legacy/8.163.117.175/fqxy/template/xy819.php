<?php
// 宠物技能列表 / 详情（对照截图 4、7）
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";
include_once "./wp/item_view.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $raw = (string)$npcc;
    $act = '';
    $petId = $raw;
    $focus = '';
    $p = strpos($raw, '|');
    if ($p !== false) {
        $act = substr($raw, 0, $p);
        $rest = substr($raw, $p + 1);
        $p2 = strpos($rest, '|');
        if ($p2 !== false) {
            $focus = substr($rest, 0, $p2);
            $petId = substr($rest, $p2 + 1);
        } else {
            $petId = $rest;
        }
    }
    $ini = PetSystem::loadIni($wjid);
    if (!PetSystem::validPet($ini, $petId)) {
        echo "<font color=black>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    PetSystem::grantDefaultSkills($wjid, $petId);
    $skills = PetSystem::skillsForPage($wjid, $petId);
    $name = PetSystem::displayName($ini, $petId);

    if ($act === 'default' && $focus !== '') {
        PetSystem::persistDefaultSkill($wjid, $petId, $ini, $focus);
    }
    // 废除：不静默删除（源码没有废除流程）
    if ($act === 'abolish') {
        echo "<font color=black>废除技能暂未开放</font><br/>";
    }

    $cur = null;
    if ($focus !== '') {
        foreach ($skills as $sk) {
            if ((string)$sk['jnmz'] === $focus || (string)$sk['jnid'] === $focus) { $cur = $sk; break; }
        }
    }
    if ($cur === null && $skills) $cur = $skills[0];

    echo "<font color=black>[" . $name . "的技能]</font><br/>";
    if ($cur) {
        $jid = (int)$cur['jnid'];
        $desc = PetSystem::skillDesc($jid, isset($cur['jnmz']) ? $cur['jnmz'] : '');
        $__skTitle = $cur['jnmz'];
        $__defSk = PetSystem::defaultSkill($ini, $petId);
        if ($__defSk !== '' && ((string)$cur['jnmz'] === $__defSk || (string)$cur['jnid'] === $__defSk)) {
            $__skTitle .= '(默认)';
        }
        echo "<font color=black>" . PetSystem::h($__skTitle) . "</font><br/>";
        if ($desc !== '') {
            $lines = explode("\n", $desc);
            foreach ($lines as $ln) {
                echo "<font color=black>" . PetSystem::h($ln) . "</font><br/>";
            }
        }
        echo "<font color=black>技能等级:" . (int)$cur['jndj'] . "</font><br/>";
        echo "<font color=black>伤害系数:" . (int)$cur['jnxs'] . "</font><br/>";
        echo "<font color=black>兵器类型:" . PetSystem::h(PetSystem::skillWeaponText($jid)) . "</font><br/>";
        echo "<font color=black>技能熟练度:" . (int)$cur['jnsl'] . "</font><br/>";
        echo "<font color=black>查看被动心法</font><br/>";
        PetSystem::echoDivider();
        echo cmd_a('设为默认', 819, 'default|' . $cur['jnmz'] . '|' . $petId) . " ";
        echo cmd_a('废除', 819, 'abolish|' . $cur['jnmz'] . '|' . $petId);
        echo "<br/>";
        echo "<font color=black>--------</font><br/>";
    }
    $i = 0;
    foreach ($skills as $sk) {
        $i++;
        echo "<font color=black>" . $i . ".</font>";
        echo cmd_a(PetSystem::h($sk['jnmz']) . '(' . (int)$sk['jndj'] . ')', 819, 'view|' . $sk['jnmz'] . '|' . $petId);
        echo "<br/>";
    }
    echo cmd_a('返回宠物', 362, $petId) . "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
}
include "./ini/jsini.php";
