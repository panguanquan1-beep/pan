<?php
// 他人资料上的护法详情（自己状态页不显示这些行）
include_once __DIR__ . '/../wp/item_view.php';
if (!class_exists('PlayerBless', false)) {
    require_once __DIR__ . '/../../lib/PlayerBless.php';
}
$pp = explode('_', (string)$npcc);
$oid = (int)$pp[0];
$key = isset($pp[1]) ? $pp[1] : '';
PlayerBless::renderDetail($oid, $key);
echo iv_link('返回上一级', 742, $oid) . "<br/>";
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
