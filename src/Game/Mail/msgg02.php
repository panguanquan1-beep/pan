<?php
if (!isset($__gnBattleSkip)) {
    $__gnBattleSkip = false;
    if (isset($wjid) && (int)$wjid > 0) {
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
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

// msgg02.php
$msg = $xtxx; // 系统消息文字
$msgcolor = isset($msgcolor) ? $msgcolor : "red"; // 颜色

// 防破坏格式处理
$safe_msg = str_replace(array("\r", "\n", "|"), array("", "", "｜"), $msg);

// 完整的展示 HTML 代码
$display_html = "<font color='" . $msgcolor . "'>[系统]" . $safe_msg . "</font>";

class_exists('ChatStore');
ChatStore::appendSys($display_html);
ChatStore::appendQueue($display_html);
?>