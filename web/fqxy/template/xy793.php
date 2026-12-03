<?php
// 〖金龙宝箱〗开箱已并入 xy703：结果写在背包页顶部，不再单独出结果页。
// 若仍进入本页（旧链接），不扣箱，直接回到背包。
include_once("./wp/item_view.php");
$npcc = isset($_GET['bagcat']) ? max(0, (int)$_GET['bagcat']) : 0;
require dirname(__DIR__, 4) . '/src/Player/pages/bag_list.php';
