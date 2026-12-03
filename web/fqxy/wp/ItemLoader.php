<?php
/**
 * 旧调用兼容：include("./wp/wpxx.php") 设置 $wpmz $wpms $wpjd $wpjg $wpdj $wpzl $wpbd $wpfl $gmjg
 * 数据来源已改为 item_def。先按 item_def.id 匹配，再按 legacy_id 匹配。
 * 已删除的旧物品不报错，返回占位值（$wpcz=0 表示物品不存在）。新代码请直接用 lib/ItemDb.php。
 */
if (!isset($npcc)) {
    return;
}
$npcc = (int)$npcc;
require_once __DIR__ . '/../../lib/ItemDb.php';
$__d = ItemDb::def($npcc);
if (!$__d) {
    foreach (ItemDb::defs() as $__r) {
        if ((int)$__r['legacy_id'] === $npcc) { $__d = $__r; break; }
    }
}
if ($__d) {
    $wpcz = 1;
    $wpmz = $__d['name'];
    $wpms = $__d['description'];
    $wpjd = (int)$__d['bean_price'];
    $wpjg = $__d['sell_price'];
    $wpdj = (int)$__d['level_req'];
    $wpzl = (int)$__d['weight'];
    $wpbd = (int)$__d['bind'];
    $wpfl = (int)$__d['category_id'];
    $gmjg = $__d['buy_price'];
} else {
    $wpcz = 0;
    $wpmz = '已删除物品#' . $npcc;
    $wpms = ''; $wpjd = 0; $wpjg = 0; $wpdj = 999999; $wpzl = 0; $wpbd = 1; $wpfl = 0; $gmjg = 0;
}
unset($__d, $__r);
