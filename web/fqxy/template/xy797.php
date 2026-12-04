<?php
// 升级公告领取页（clj=797，npc=档位等级）
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
if (!class_exists('LevelGift', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('LevelGift');
}

$__gift = array('ok' => false, 'tips' => array(), 'gains' => array());
if (page_lock()) {
    $__gift = LevelGift::claim($wjid, isset($npcc) ? (int)$npcc : 0);
    page_unlock();
}
foreach ($__gift['tips'] as $__line) {
    echo $__line . "<br/>";
}
foreach ($__gift['gains'] as $__line) {
    echo $__line . "<br/>";
}
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";
