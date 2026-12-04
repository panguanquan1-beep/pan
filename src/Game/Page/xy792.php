<?php
// 八级魔化五爪金龙召唤箱 -> 发放逻辑
include_once("./Item/item_view.php");
include_once("./Front/page_bootstrap.php");

$out = "";
// $npcc 接收传过来的龙物品ID（比如 9542）
$dragon_id = (int)$npcc;

if ($dragon_id <= 0) {
    $out .= "参数错误，未知的召唤兽！<br/>";
} else {
    // 获取龙的名称用于显示
    $dragon_def = ItemDb::def($dragon_id);
    $dragon_name = $dragon_def ? $dragon_def['name'] : '未知金龙';
    
    // 发放给玩家
    \Hxxy\Player\BagService::kai()->legacyGive($wjid, $dragon_id, 1, 'use_box');
    
    // 输出提示（完全遵照你的要求，极简）
    $out .= "得到" . $dragon_name . " x1<br/>";
}

$out .= "----------<br/>";
$out .= iv_link('返回游戏', 2, 0, '', '0') . "<br/>";

echo $out;
?>