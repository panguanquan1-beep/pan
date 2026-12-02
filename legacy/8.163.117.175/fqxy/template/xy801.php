<?php
// 取消一名金甲神（$npcc 为槽位 1..4），返回组队管理页。
require_once __DIR__ . '/../../lib/GuardToken.php';

$__gtSlot = (int)$npcc;
if (GuardToken::dismiss($wjid, $__gtSlot)) {
    echo "<font color=black>已取消金甲神。</font><br>";
} else {
    echo "<font color=black>取消失败。</font><br>";
}
unset($__gtSlot);

include __DIR__ . '/xy111.php';
?>
