<?php
require_once __DIR__ . '/../../lib/PlayerSqlCompat.php';
require_once __DIR__ . '/../../lib/PetSystem.php';
require_once __DIR__ . '/../../lib/PetEquipSystem.php';
include_once "./core/helpers.php";

if (!class_exists('DbIniStore', false)) {
    require_once __DIR__ . '/../../lib/DbIniStore.php';
}

$ininalock = $wjid . "_lock" . ".txt";
include "./ini/zsini.php";
if ($zsspd == 1) {
    $petId = (string)$npcc;
    $ini = PetSystem::loadIni($wjid);
    if (!PetSystem::validPet($ini, $petId)) {
        echo "<font color=red>宠物有误！！请联系GM解决此问题</font><br/>";
        echo cmd_a('返回游戏', 2, 0) . "<br/>";
        include "./ini/jsini.php";
        return;
    }
    $name = PetSystem::displayName($ini, $petId);
    echo "<font color=red>你成功将" . $name . "回收了！</font><br/>";
    PetEquipSystem::restoreAll($wjid, $petId);
    include "./sql/mysql.php";
    $arr = explode("_", $petId);
    $cwidd2 = isset($arr[1]) ? $arr[1] : '';
    $q2 = "cw" . $wjid;
    PlayerSqlCompat::query("set names utf8");
    if ($cwidd2 != "") {
        PlayerSqlCompat::query("delete from $q2 where id=$cwidd2");
    }
    $q2 = "cwzbb" . $wjid;
    PlayerSqlCompat::query("set names utf8");
    PlayerSqlCompat::query("delete from $q2 where cwid='" . addslashes($petId) . "'");
    if (class_exists('ItemDb', false)) {
        $db = ItemDb::conn();
        if ($db) {
            $esc = $db->real_escape_string($petId);
            $db->query("DELETE FROM `xy_player_cwjn` WHERE wjid=" . (int)$wjid . " AND cwid='" . $esc . "'");
        }
    }
    $path = 'ache/' . $wjid;
    DbIniStore::unlinkPath($path . "/cwzbb_" . $petId . ".ini");
    DbIniStore::unlinkPath($path . "/cwztt_" . $petId . ".ini");
    DbIniStore::unlinkPath($path . "/cw.ini");
    echo cmd_a('返回宠物', 362, 0) . "<br/>";
    echo "<br/>";
    echo cmd_a('返回游戏', 2, 0) . "<br/>";
    include "fhgame.php";
}
include "./ini/jsini.php";
