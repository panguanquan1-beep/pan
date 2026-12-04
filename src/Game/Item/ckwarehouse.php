<?php
// 仓库银两显示（统一格式 N兆N亿N万N两，不封顶）
include_once(__DIR__ . "/../Front/helpers.php");
$wjxx = array('仓库银两' => \Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'warehouse'));
$yl = \Hxxy\Player\BagService::kai()->legacyBalance($wjid, 'warehouse');
echo "<font color=black>" . fmt_silver($wjxx["仓库银两"]) . "</font><br>";
