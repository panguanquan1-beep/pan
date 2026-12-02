<?php
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
$ggmz = "lt";
$ininalock1 = $ggmz . "_lock" . ".txt";
include("./ini/zsggini.php");

if ($zsspd == 1 && $zsspd1 == 1) {
    include("./ini/lt_ini.php");
    include_once __DIR__ . '/../msg/chat_ui.php';

    $__chatSub = is_string($npcc) ? (string)$npcc : '';
    if ($__chatSub === 'recent_p') {
        chat_page_recent_player($wjid);
    } elseif ($__chatSub === 'recent_s') {
        chat_page_recent_sys($wjid);
    } elseif ($__chatSub === 'mbox') {
        chat_page_mailbox($wjid);
    } else {
        chat_page_public($wjid);
    }

    include("fhgame.php");
} else {
    echo "系统锁获取失败，请稍后再试。";
}

include("./ini/jsggini.php");
?>
