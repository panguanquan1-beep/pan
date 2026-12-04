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
    include_once __DIR__ . '/../Mail/chat_ui.php';
    chat_page_nation($wjid);
    include("fhgame.php");
} else {
    echo "系统锁获取失败，请稍后再试。";
}

include("./State/jsggini.php");
?>
