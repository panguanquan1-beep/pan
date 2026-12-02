<?php

$duan = explode('_', (string) ($npcc ?? ''));
$hangId = (int) ($duan[0] ?? 0);
$baoId = (int) ($duan[1] ?? 0);
if ($hangId <= 0 || $baoId <= 0) {
    $html = '卸下失败！参数错误。<br/>';
    $hui = $hangId;
} else {
    $jie = \Hxxy\Module\Forge\ForgeService::kai()->xieShi((int) ($wjid ?? 0), $hangId, $baoId);
    $html = $jie->html;
    $hui = $jie->hangId > 0 ? $jie->hangId : $hangId;
}
$GLOBALS['ivTopMsg'] = $html;
$GLOBALS['npcc'] = $hui;
$npcc = $hui;
\Hxxy\Player\BagDetailPage::xian();
