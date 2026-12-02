<?php
include_once("./wj/battle_return.php");
include_once("./core/page_bootstrap.php");
// 成就中心（参考 116 成就首页 / 268 装备成就：[成就中心]>>>X成就 + 图片称号 + [领取]）
include_once("./core/helpers.php");
include_once("./wp/item_view.php");
require_once(__DIR__ . "/../../lib/AchieveDb.php");
$__a = (string)$npcc;
if (strpos($__a, 'lq_') === 0) { // 领取
    $__id = (int)substr($__a, 3); $__d = AchieveDb::def($__id);
    $__r = page_lock() ? AchieveDb::claim($wjid, $__id) : '操作太快了！'; page_unlock();
    echo $__r === true ? "领取成功！获得称号【" . iv_h($__d['name']) . "】<br/>" : iv_h($__r) . "<br/>";
    $__a = $__d ? $__d['category'] : '';
}
$__flat = array(); foreach (AchieveDb::$CATS as $__row) foreach ($__row as $__c) $__flat[] = $__c;
if (in_array($__a, $__flat, true)) {
    echo "[" . iv_link('成就中心', 688, 0) . "]&gt;&gt;&gt;" . iv_h($__a) . "成就<br/>";
    foreach (AchieveDb::byCat($__a) as $__d) {
        $__v = AchieveDb::value($wjid, $__d['cond_type']);
        echo '<img src="img/ach/' . iv_h($__d['img']) . '.png" alt="' . iv_h($__d['name']) . '"/>【' . iv_h($__d['name']) . '】<br/>';
        echo iv_h($__d['descr']) . "(" . min($__v, (int)$__d['cond_value']) . "/" . (int)$__d['cond_value'] . ")<br/>";
        if (AchieveDb::claimed($wjid, $__d['id'])) echo "已领取<br/>";
        else echo iv_link('领取', 688, 'lq_' . $__d['id']) . "<br/>";
    }
    echo "===========<br/>" . br_iv_link('') . "<br/>" . iv_link('返回场景', 1, 0) . "<br/>";
    return;
}
echo "--成就首页--<br/>在这里可以查看到各种可达成成就<br/>============<br/>";
foreach (AchieveDb::$CATS as $__row) {
    $__l = array(); foreach ($__row as $__c) $__l[] = $__c === '畅玩' && false ? '' : iv_link($__c, 688, $__c);
    echo implode('|', $__l) . "<br/>";
}
echo "============<br/>" . iv_link('返回上一级', 11, 0) . "<br/>" . br_iv_link('') . "<br/>";
