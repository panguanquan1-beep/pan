<?php

require __DIR__ . '/boot.php';

Hxxy\Bootstrap::init(dirname(__DIR__));

require Hxxy\Http\Site::gameFrontFile();
