<?php
// 场景公告里的等级奖励领取提示。成功时显示该档原文，然后返回游戏。

include_once "./Front/page_bootstrap.php";
include_once "./Front/helpers.php";

global $wjid, $npcc;
$lv = (int) $npcc;
echo "<font color=black>";
if (!page_lock()) {
    echo "服务器开小差了，请稍后再试。</font><br>";
    return;
}
try {
    $result = LevelGift::claim((int) $wjid, $lv);
    if (!empty($result['ok'])) {
        foreach ($result['tips'] as $tip) {
            echo htmlspecialchars((string) $tip, ENT_QUOTES, 'UTF-8') . "<br>";
        }
        foreach ($result['gains'] as $gain) {
            echo htmlspecialchars((string) $gain, ENT_QUOTES, 'UTF-8') . "<br>";
        }
    } else {
        echo "这份等级奖励现在不能领取。<br>";
    }
} finally {
    page_unlock();
}
echo "</font><br>";
echo cmd_back_game();
