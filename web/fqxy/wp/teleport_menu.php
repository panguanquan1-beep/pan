<?php
// 腾云符传送菜单（背包使用腾云符后进入；符已在使用时扣除）
require_once __DIR__ . '/../../lib/TengyunDest.php';
TengyunDest::renderMenu($wjid, $a1, $cmid, $cdid, $clj, $npc);
?>
