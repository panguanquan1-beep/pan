<?php
// 战斗中使用宠物快捷物品，回当前战斗页

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    include_once("./Battle/pk_official.php");
    $__r = pk_official_use_pet_item($npcc);
    echo "<font color=black>" . $__r['msg'] . "</font><br/>";
    pk_official_return_battle();
} else {
}
include("./State/jsini.php");
