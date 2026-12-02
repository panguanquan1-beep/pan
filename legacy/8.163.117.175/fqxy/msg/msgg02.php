<?php
if (!isset($__gnBattleSkip)) {
    $__gnBattleSkip = false;
    if (isset($wjid) && (int)$wjid > 0) {
        require_once dirname(__DIR__) . '/../lib/GongnengSet.php';
        $__gnBt = GongnengSet::load((int)$wjid);
        if (!GongnengSet::isOn($__gnBt, '战斗公告')) {
            $__gnBattleSkip = true;
        }
    }
}
if (!empty($__gnBattleSkip)) {
    return;
}

// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

// msgg02.php
$msg = $xtxx; // 系统消息文字
$msgcolor = isset($msgcolor) ? $msgcolor : "red"; // 颜色

// 防破坏格式处理
$safe_msg = str_replace(array("\r", "\n", "|"), array("", "", "｜"), $msg);

// 完整的展示 HTML 代码
$display_html = "<font color='" . $msgcolor . "'>[系统]" . $safe_msg . "</font>";

require_once dirname(__DIR__) . '/../lib/ChatStore.php';
ChatStore::appendSys($display_html);
ChatStore::appendQueue($display_html);
?>