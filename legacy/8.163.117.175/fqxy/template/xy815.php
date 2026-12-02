<?php
// 宠物职业选择
require_once __DIR__ . '/../../lib/PetSystem.php';
include_once "./core/helpers.php";
include_once "./wp/item_view.php";

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $petId = (string)$npcc;
    $ini = PetSystem::loadIni($wjid);
    if (!PetSystem::validPet($ini, $petId)) {
        echo "<font color=black>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $lv = (int)PetSystem::item($ini, '宠物等级', $petId, 1);
    $career = PetSystem::careerId($ini, $petId);
    $posted = isset($_POST['sl']) || isset($_POST['submit']);
    if ($lv < 50) {
        echo "<font color=black>宠物达到50级才能选择职业！</font><br/>";
        echo cmd_a('返回上一级', 362, $petId) . "<br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    if ($career > 0) {
        $title = PetSystem::careerTitle($career);
        echo "<font color=black>你的宠物已经成功进化为了" . PetSystem::h($title) . "！</font><br/>";
        echo "<font color=black>★" . PetSystem::displayName($ini, $petId) . "★</font><br/>";
        echo cmd_a('返回上一级', 362, $petId) . "<br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $pick = 0;
    if ($posted) {
        $raw = isset($_POST['sl']) ? trim($_POST['sl']) : '';
        if ($raw === '1' || $raw === '2' || $raw === '3') $pick = (int)$raw;
    }
    if ($pick >= 1 && $pick <= 3) {
        PetSystem::persistCareer($wjid, $petId, $ini, $pick);
        $title = PetSystem::careerTitle($pick);
        echo "<font color=black>你的宠物已经成功进化为了" . PetSystem::h($title) . "！</font><br/>";
        echo "<font color=black>★" . PetSystem::displayName($ini, $petId) . "★</font><br/>";
        echo cmd_a('返回上一级', 362, $petId) . "<br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    echo "<font color=black>在这里可以为你的宠物选择一个门派职业，以提高他的实力。选择职业后可以学习对应门派的技能书和师门装备！</font><br/>";
    echo "<font color=black>请选择输入</font><br/>";
    echo "<font color=black>1，将军府(物攻)</font><br/>";
    echo "<font color=black>2，龙宫(物攻)</font><br/>";
    echo "<font color=black>3，方寸山(魔攻)</font><br/>";
    $fid = cmd_link(815, $petId);
    echo "<form action='xy.php?uid=$wjid&&cmd=$fid&&sid=$a1' method='post'>";
    echo "<font color=black>选择:</font>";
    echo "<input name='sl' type='text'/>";
    echo "<input name='submit' type='submit' value='提交'/>";
    echo "</form>";
}
include "./ini/jsini.php";
