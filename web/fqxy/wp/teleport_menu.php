<?php
// 腾云符传送菜单（背包使用腾云符后进入；符已在使用时扣除）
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
TengyunDest::renderMenu($wjid, $a1, $cmid, $cdid, $clj, $npc);
?>
