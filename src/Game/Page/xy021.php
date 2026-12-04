<?php
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
$ggmz = "lt";
$ininalock1 = $ggmz . "_lock" . ".txt";
include("./State/zsggini.php");

if ($zsspd == 1 && $zsspd1 == 1) {
    include("./State/lt_ini.php");
    include_once __DIR__ . '/../Mail/chat_ui.php';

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

include("./State/jsggini.php");
?>
