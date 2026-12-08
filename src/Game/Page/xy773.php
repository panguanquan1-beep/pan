<?php
/**
 * 副本门口的【国家挑战副本】（页号 773）。
 * 说明文已经写在 FubenAlign::nationText，缺的是这个页。
 */
class_exists('FubenAlign');

echo '<font color=black>' . htmlspecialchars(FubenAlign::nationText(), ENT_QUOTES, 'UTF-8') . '</font><br/>';
FubenAlign::echoBack((int)$wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
