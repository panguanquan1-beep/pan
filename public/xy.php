<?php

require dirname(__DIR__) . '/src/autoload.php';

Hxxy\Bootstrap::init();

require Hxxy\Http\Site::gameFrontFile();
