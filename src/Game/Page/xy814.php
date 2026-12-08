<?php
// 8点在线礼包领取页。PHP 5.6。由玩家手动点领取，不自动发放。
include_once __DIR__ . '/../Item/item_view.php';
if (!class_exists('MorningLogin', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MorningLogin');
}

$pid = isset($wjid) ? (int)$wjid : 0;
$result = MorningLogin::claim($pid);
echo "每天早上都会有好礼相送哦~<br/>";
if ($result === 'ok') {
    echo "得到【西游8点在线礼包】x1<br/>";
} elseif ($result === 'already') {
    echo "今日已经领取过了！<br/>";
} elseif ($result === 'window') {
    echo "不在领取时间（每天8:00-9:30）！<br/>";
} else {
    echo "领取失败！<br/>";
}
echo iv_link('返回游戏', 2, 0) . "<br/>";
echo iv_link('返回场景', 2, 0) . "<br/>";
