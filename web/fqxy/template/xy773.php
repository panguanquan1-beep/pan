<?php
require_once __DIR__ . '/../../lib/FubenAlign.php';
echo '<font color=black>' . htmlspecialchars(FubenAlign::nationText(), ENT_QUOTES, 'UTF-8') . '</font><br/>';
FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
?>
