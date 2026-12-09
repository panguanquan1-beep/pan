<?php
/**
 * 仙魂套装升级、天宫奖励兑换（clj=809）
 */
if (!class_exists('XianhunUpgrade', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('XianhunUpgrade');
}
XianhunUpgrade::renderPage($wjid, isset($npcc) ? $npcc : '', $a1, $cmid, $cdid, $clj, $npc);
