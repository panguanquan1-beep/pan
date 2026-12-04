<?php
// 身上银两显示（统一格式 N兆N亿N万N两，不封顶）
include_once(__DIR__ . "/../Front/helpers.php");
$wjxx = array('背包银两' => \Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag'));
$yl = \Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'bag');
echo "<font color=black>" . fmt_silver($wjxx['背包银两']) . "</font><br>";
