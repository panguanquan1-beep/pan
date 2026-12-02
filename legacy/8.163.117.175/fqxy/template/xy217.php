<?php

include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (page_lock()) {
    require dirname(__DIR__, 4) . '/src/Module/Marriage/pages/princess.php';
    page_unlock();
}
