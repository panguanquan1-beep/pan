<?php

// 战斗页写的是 func1.php，大数函数实际在 funk1.php。已加载过就不再包含，避免函数重复声明。
if (!function_exists('calc')) {
    require_once __DIR__ . '/funk1.php';
}
