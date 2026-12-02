<?php

$jie = \Hxxy\Module\Forge\ForgeService::kai()->jingLian((int) ($wjid ?? 0), (int) ($npcc ?? 0));
$GLOBALS['ivTopMsg'] = $jie->html;
$GLOBALS['npcc'] = $jie->hangId > 0 ? $jie->hangId : (int) ($npcc ?? 0);
$npcc = $GLOBALS['npcc'];
\Hxxy\Player\BagDetailPage::xian();
