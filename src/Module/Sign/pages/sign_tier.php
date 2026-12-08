<?php

$jie = \Hxxy\Module\Sign\SignInService::kai()->lingLei((int) ($wjid ?? ($GLOBALS['wjid'] ?? 0)), (int) ($npcc ?? 0));
$lian = new \Hxxy\View\Lian();
$huiEwai = '&&act=sign';
include dirname(__DIR__) . '/views/sign_result.php';
include \Hxxy\Config\AppConfig::playRoot() . '/Page/fhgame.php';
