<?php
// 如意9补领【混沌战神宠物蛋】。点击公告即发放，领过不再显示。PHP 5.6。
include_once __DIR__ . '/../wp/item_view.php';
include_once __DIR__ . '/../core/page_bootstrap.php';
if (!class_exists('HundunEggNotice', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HundunEggNotice');
}

$__res = 'fail';
if (page_lock()) {
    $__res = HundunEggNotice::claim(isset($wjid) ? (int)$wjid : 0);
    page_unlock();
}
if ($__res === 'ok') {
    echo "得到【混沌战神宠物蛋】x1<br/>";
    echo "已放入你的背包，打开即可获得混沌战神。<br/>";
} elseif ($__res === 'already') {
    echo "你已经领取过【混沌战神宠物蛋】了。<br/>";
} elseif ($__res === 'low') {
    echo "此奖励仅限如意9及以上领取。<br/>";
} else {
    echo "领取失败。<br/>";
}
echo iv_link('返回游戏', 2, 0) . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";
