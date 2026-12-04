<?php
// 批量使用：选择数量（只显示总限用次数）
include_once("./Item/item_view.php");
$r = ItemDb::row($wjid, $npcc);
echo iv_link('[我的物品]', 701, 0, iv_context_extra()) . "<br/>";

if (!$r || $r['location'] !== 'bag' || !$r['batch_use']) {
    echo "该物品不能批量使用！<br/>";
} else {
    $__d = ItemDb::def($r['item_id']);
    $maxUse = isset($__d['max_use']) ? (int)$__d['max_use'] : 0;
    $usedTotal = ($maxUse > 0) ? ItemDb::useCount($wjid, $__d['id']) : 0;

    echo iv_name($r, false) . " x" . iv_qty($r['qty']) . "<br/>";
    if ($maxUse > 0) {
        echo "该物品限用" . $maxUse . "次，你已经使用" . $usedTotal . "次！<br/>";
    }
    $dailyMax = isset($__d['daily_max']) ? (int)$__d['daily_max'] : 0;
    if ($dailyMax > 0) {
        echo "该物品每日限用" . $dailyMax . "次，今天已使用" . ItemDb::dailyUseCount($wjid, $__d['id']) . "次！<br/>";
    }
    $__e706 = $__d['use_effect'] ? json_decode($__d['use_effect'], true) : array();
    if (is_array($__e706) && !empty($__e706['grp'])) {
        $__g706 = isset($__e706['grp_label']) ? $__e706['grp_label'] : $__e706['grp'];
        if (!empty($__e706['grp_max'])) echo "〖" . iv_h($__g706) . "〗系列累计限用" . (int)$__e706['grp_max'] . "次，已使用" . ItemDb::groupUseCount($wjid, $__e706['grp']) . "次！<br/>";
        if (!empty($__e706['grp_daily'])) echo "〖" . iv_h($__g706) . "〗系列每日限用" . (int)$__e706['grp_daily'] . "次，今天已使用" . ItemDb::groupDailyCount($wjid, $__e706['grp']) . "次！<br/>";
    }

    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 707;
    $npc[] = $r['id'];
    // 本次最多能用几个：背包拥有 / 总限用剩余 / 每日剩余 / 系列剩余 取最小
    if (!class_exists('ItemBatchUse', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('ItemBatchUse');
}
    $__e706b = $__d['use_effect'] ? json_decode($__d['use_effect'], true) : array();
    if (!is_array($__e706b)) $__e706b = array();
    $__cap = ItemBatchUse::maxUsable($wjid, $r, $__d, $__e706b);
    echo "背包里 " . iv_qty($r['qty']) . " 个，本次最多可用 " . (int)$__cap . " 个。<br/>";
    echo "<form action='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1' method='post'>";
    echo "<input type='text' name='use_qty' value='1' style='width:80px;' /> ";
    echo "<input type='submit' value='提交' />";
    echo "</form>";
}
iv_footer_detail();