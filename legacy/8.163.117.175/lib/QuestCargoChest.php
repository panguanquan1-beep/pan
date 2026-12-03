<?php
if (!class_exists('QuestCargoChest', false)) {
    $__d = __DIR__;
    for ($__i = 0; $__i < 6 && !is_file($__d . '/src/autoload.php'); $__i++) {
        $__p = dirname($__d);
        if ($__p === $__d) { $__d = ''; break; }
        $__d = $__p;
    }
    if ($__d !== '' && is_file($__d . '/src/autoload.php')) {
        require_once $__d . '/src/autoload.php';
    }
    if ($__d !== '' && is_file($__d . '/src/Legacy/QuestCargoChest.php')) {
        require_once $__d . '/src/Legacy/QuestCargoChest.php';
    }
}
