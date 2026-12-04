<?php
// 已领过的回馈礼包更正：补发加持属性，收回如意精灵和怪物重伤致命卡。PHP 5.6。
include_once __DIR__ . '/../wp/item_view.php';
include_once __DIR__ . '/../core/page_bootstrap.php';
if (!class_exists('VipPackCorrect', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipPackCorrect');
}

$__res = array('status' => 'fail', 'lines' => array());
if (page_lock()) {
    $__res = VipPackCorrect::correct(isset($wjid) ? (int)$wjid : 0);
    page_unlock();
}
if ($__res['status'] === 'ok') {
    echo "VIP礼包已更正。<br/>";
    if (!empty($__res['lines']) && is_array($__res['lines'])) {
        for ($__i = 0; $__i < count($__res['lines']); $__i++) {
            echo iv_h($__res['lines'][$__i]) . "<br/>";
        }
    }
    echo "加持属性已计入人物面板和战斗，自己的状态页不会显示加持文字。<br/>";
} elseif ($__res['status'] === 'already') {
    echo "你已经更正过VIP礼包了。<br/>";
} elseif ($__res['status'] === 'deny') {
    echo "只有以前领过回馈礼包的玩家才能更正。<br/>";
} else {
    echo "更正失败。<br/>";
}
echo iv_link('返回游戏', 2, 0) . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";
