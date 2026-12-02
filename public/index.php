<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

Hxxy\Bootstrap::init();
Hxxy\View\PortalPage::render();
