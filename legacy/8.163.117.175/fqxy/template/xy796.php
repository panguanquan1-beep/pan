<?php
// 灵气石 - 心法打孔逻辑
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
require_once(__DIR__ . "/../../lib/PlayerDb.php");
require_once(__DIR__ . "/../../lib/CurrencyDb.php");

$rowId = (int)$npcc; 
$r = ItemDb::row($wjid, $rowId);

// 使用 slot_id == 13 来兼容所有种类的灵气石
if (!$r || (int)$r['slot_id'] !== 13) {
    die("物品异常，未找到灵气石！<br/><a href='javascript:history.back();'>返回</a>");
}

$xinfa_lv = (int)PlayerDb::get($wjid, 'lingqi_xinfa_lv', '0');
$punched_count = (int)PlayerDb::get($wjid, 'lingqi_punched_count', '0');

// 检查是否满足打孔条件
if ($xinfa_lv <= 1 || $punched_count >= ($xinfa_lv - 1)) {
    die("你不满足心法打孔条件或次数已用尽！<br/><a href='javascript:history.back();'>返回</a>");
}

$cost = 10000000; // 消耗 1000 万银两
$user_silver = CurrencyDb::balance($wjid, 'bag'); // all_yl 为唯一余额来源

if (strlen($user_silver) < strlen((string)$cost) || (strlen($user_silver) === strlen((string)$cost) && strcmp($user_silver, (string)$cost) < 0)) {
    die("银两不足，打孔需要 " . fmt_silver($cost) . " 两！<br/><a href='javascript:history.back();'>返回</a>");
}

// 先从唯一银两表扣款；扣款失败不得执行打孔。
if (!PlayerDb::addSilver($wjid, -$cost)) {
    die("银两扣除失败，请刷新后重试！<br/><a href='javascript:history.back();'>返回</a>");
}

// 给物品增加 20 个孔 (第三个参数 true 代表同时更新最大孔数)
if (!ItemDb::addHoles($wjid, $rowId, 20, true)) {
    PlayerDb::addSilver($wjid, $cost);
    die("打孔失败，银两已退回。<br/><a href='javascript:history.back();'>返回</a>");
}

// 记录打孔次数，防止无限打孔
PlayerDb::set($wjid, 'lingqi_punched_count', (string)($punched_count + 1));

// 提示成功
echo "打孔成功！消耗了 " . fmt_silver($cost) . " 银两。<br/>";
echo "----------<br/>";
echo iv_link('返回我的物品', 701, 0) . "<br/>";