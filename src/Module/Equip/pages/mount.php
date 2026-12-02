<?php

$zuo = \Hxxy\Module\Equip\MountStore::kai()->kan((int) ($wjid ?? 0));
$lian = new \Hxxy\View\Lian();
include dirname(__DIR__) . '/views/mount.php';
