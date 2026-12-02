<?php

$duan = explode('_', (string) ($npcc ?? ''));
$hangId = (int) ($duan[0] ?? 0);
$baoHang = (int) ($duan[1] ?? 0);
$n = max(1, (int) ($duan[2] ?? 1));
$jie = \Hxxy\Module\Forge\ForgeService::kai()->xiang((int) ($wjid ?? 0), $hangId, $baoHang, $n);
$GLOBALS['ivTopMsg'] = $jie->html;
$GLOBALS['npcc'] = $jie->hangId;
$npcc = $jie->hangId;
\Hxxy\Player\BagDetailPage::xian();
