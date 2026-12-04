<?php
// 他人资料上的护法详情（自己状态页不显示这些行）
include_once __DIR__ . '/../wp/item_view.php';
if (!class_exists('PlayerBless', false)) {
    if (!class_exists('PlayerBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerBless');
}
}
$pp = explode('_', (string)$npcc);
$oid = (int)$pp[0];
$key = isset($pp[1]) ? $pp[1] : '';
PlayerBless::renderDetail($oid, $key);
echo iv_link('返回上一级', 742, $oid) . "<br/>";
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
