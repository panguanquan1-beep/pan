<?php
// 单个排行榜：[N.名字[数值]]；国战资格排行榜 25 条，其它榜前 3（参考 311/313、256）
include_once("./Item/player_view.php");
$boards = pv_boards();
$k = (int)$npcc;
if (!isset($boards[$k])) $k = 1;
echo "[" . $boards[$k][0] . "]<br/>";
$rows = pv_board_rows($k);
if (!$rows) echo "暂无排名<br/>";
foreach ($rows as $i => $r) echo iv_link(($i + 1) . '.' . iv_h($r[1]) . '[' . $r[2] . ']', 742, $r[0]) . "<br/>";
echo iv_link('返回排行榜', 740, 0) . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
