<?php
// 798 被两处共用：玄武门【金玉满堂】打开如意回馈中心；渔村村长的存钱罐仍只提示等级。
include_once "./Front/helpers.php";
if ((int)$npcc === 30015) {
    include __DIR__ . '/xy689.php';
    return;
}
echo "<font color=black>需要60级才能查看。</font><br>";
echo cmd_back_game();
