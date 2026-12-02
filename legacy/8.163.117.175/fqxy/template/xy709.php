<?php
// 我的装备（14个部位）
// 未结婚不显示婚饰部位：婚戒(9)、婚链(10)。参考服未结婚号（quest_run/252）亦无这两格。
include_once("./wp/item_view.php");
include_once("./wp/player_view.php");
if (!empty($ivTopMsg)) echo $ivTopMsg;
echo "[我的装备]<br/>";
$eq = ItemDb::equipped($wjid);
$__pv = pv_info($wjid);
$__married = $__pv && (int)$__pv['配偶id'] > 0;
foreach (ItemDb::slots() as $sid => $sname) {
    if (($sid == 9 || $sid == 10) && !$__married) {
        continue;
    }
    if (isset($eq[$sid])) {
        $e = $eq[$sid];
        // 获取纯名字（去掉品质后缀）并加上宝石数量
$pure_name = iv_name($e, false); // 通常传 false 就不带品质后缀了
$gem_count = isset($e['gem_count']) ? (int)$e['gem_count'] : 0;
$gem_str = $gem_count > 0 ? "({$gem_count})" : "";

echo iv_h($sname) . ":" . iv_link($pure_name . $gem_str, 702, $e['id']) . " | " . iv_link('卸下', 710, $sid) . "<br/>";
    } else {
        echo iv_h($sname) . ":" . iv_link('使用', 711, $sid) . "<br/>";
    }
}
// 套装行（参考账号2：在部位下方、精炼行上方）
echo "----------<br/>";
foreach (ItemDb::setStatus($eq) as $st) echo str_replace(': ', ':&nbsp;', iv_h(ItemDb::setLine($st))) . "<br/>";
// 精炼等级四格 = 阵营精炼（与装备颜色/品质无关）
require_once(__DIR__ . "/../../lib/AchieveDb.php");
echo "精炼等级：" . AchieveDb::campRefineSquares($wjid) . "<br/>----------<br/>";
include_once("./wj/battle_return.php");
echo iv_link('我的状态', 11, 0) . "<br/>" . iv_link('我的物品', 701, 0) . "<br/>" . br_iv_link('0') . "<br/>";
