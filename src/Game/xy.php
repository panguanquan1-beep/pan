<?php

require __DIR__ . '/boot.php';

Hxxy\Bootstrap::init(defined('HXXY_SITE') ? HXXY_SITE : dirname($autoload));

require Hxxy\Http\Site::gameFrontFile();
