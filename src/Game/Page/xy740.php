<?php
// 排行榜首页（参考 255_r：[排行榜] + 各榜链接 + 返回游戏）
include_once("./Item/player_view.php");
echo "[排行榜]<br/>";
foreach (pv_boards() as $k => $b) echo iv_link($b[0], 741, $k) . "<br/>";
echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
