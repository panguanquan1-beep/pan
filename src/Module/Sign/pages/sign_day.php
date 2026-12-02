<?php

$jie = \Hxxy\Module\Sign\SignInService::kai()->qian((int) ($wjid ?? ($GLOBALS['wjid'] ?? 0)));
$lian = new \Hxxy\View\Lian();
$huiEwai = '&&act=sign';
include dirname(__DIR__) . '/views/sign_result.php';
if (is_file('./fhgame.php')) {
    include './fhgame.php';
}
