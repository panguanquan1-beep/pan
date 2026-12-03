<?php
/**
 * 师门书符处：批量兑换混元灵符（clj=803）
 * 每个 10 万两银两 + 10000 师门声望。
 */
include_once("./core/helpers.php");
include_once("./wp/item_view.php");
require_once dirname(__DIR__) . "/../lib/HunyuanBless.php";

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    HunyuanBless::renderExchange((int)$wjid, (int)$npcc);
    echo "====================<br/>";
    echo iv_link('返回游戏', 2, 0) . "<br/>";
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
include("./ini/jsini.php");
