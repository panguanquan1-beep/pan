<?php
/**
 * 仙魂 / 巨灵 / 师门套装升级与兑换
 * PHP 5.6
 */
class_exists('XianhunUpgrade');
XianhunUpgrade::renderPage($wjid, isset($npcc) ? $npcc : '', $a1, $cmid, $cdid, $clj, $npc);
include("fhgame.php");
