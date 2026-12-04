<?php
/**
 * 腾云符目的地跳转（菜单由 xy476 / teleport_menu 画出）。
 * PHP 5.6。
 */
if (!class_exists('TengyunDest', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('TengyunDest');
}
class_exists('TianlaoLock');

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    $arg = isset($npcc) ? (string)$npcc : '';
    $idx = 0;
    if (preg_match('/^go_([0-9]+)$/', $arg, $m)) $idx = (int)$m[1];
    elseif (ctype_digit($arg)) $idx = (int)$arg;
    if (TianlaoLock::inJail($wjid)) {
        echo TianlaoLock::denyMsg();
    } else {
    $it = TengyunDest::go($wjid, $idx);
    if ($it) {
        echo "<font color=black>你腾云驾雾来到了" . $it[0] . "！</font><br/>";
    } else {
        echo "<font color=black>要移动到哪里呢</font><br/>";
    }
    }
    include("./template/xy002.php");
    include("./ini/jsini.php");
}
?>
