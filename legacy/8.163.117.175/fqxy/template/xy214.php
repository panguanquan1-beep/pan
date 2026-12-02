<?php

include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (page_lock()) {
    $dong = 'jie';
    require dirname(__DIR__, 4) . '/src/Module/Marriage/pages/reply.php';
    page_unlock();
}
