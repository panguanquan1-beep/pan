<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Auth\AccountService;
use Hxxy\Config\AppConfig;
use Hxxy\View\ZonePage;

Hxxy\Bootstrap::init();

$wjid = (int) ($_GET['wjid'] ?? 0);
$pass = (string) ($_GET['pass'] ?? '');
$credential = AccountService::readCredential($wjid, $pass);
if (!$credential['ok']) {
    header('Location: login.php');
    exit;
}
ZonePage::render($wjid, $pass, $credential['name'], AppConfig::zone2Url());
