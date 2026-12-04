<?php
/**
 * 个人声望>>>>获取声望（clj=836）
 * 1【金豆】兑换各区域声望，清单与批量/单次按钮对照官方截图。
 */
if (!class_exists('PrestigeExchange', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PrestigeExchange');
}
PrestigeExchange::renderPage($wjid, isset($npcc) ? $npcc : '', $a1, $cmid, $cdid, $clj, $npc);
