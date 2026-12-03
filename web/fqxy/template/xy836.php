<?php
/**
 * 个人声望>>>>获取声望（clj=836）
 * 1【金豆】兑换各区域声望，清单与批量/单次按钮对照官方截图。
 */
require_once dirname(__FILE__) . '/../../lib/PrestigeExchange.php';
PrestigeExchange::renderPage($wjid, isset($npcc) ? $npcc : '', $a1, $cmid, $cdid, $clj, $npc);
