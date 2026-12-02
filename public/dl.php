<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

Hxxy\Bootstrap::init();

(new Hxxy\Http\LoginController())->cl();
