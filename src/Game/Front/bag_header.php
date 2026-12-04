<?php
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

/**
 * 背包类页面公共头部（书卷/材料/装备/商城/丹药/任务/农场/宝箱/其他 等）
 *
 * 旧页面大量重复：
 *   include seach / zsini / zt_ini / yl_ini / bbrl_ini
 *   以及「保存页面id方便分页」的判断
 *
 * 使用方式（可选）：
 *   include("./Front/bag_header.php");
 *   // 之后直接写列表逻辑，最后 include jsini 或 page_unlock()
 *
 * 会设置/更新：
 *   - 锁已获取（$zsspd==1 时才继续）
 *   - 背包页面 id 写入 yl.ini（若当前 cmdd 属于背包系列）
 */

// 阻塞锁
$ininalock = $wjid . "_lock.txt";
include("./State/zsini.php");

if ($zsspd != 1) {
    return; // 抢锁失败，调用方不应继续输出业务
}

// 搜索框（部分背包页有）
if (DbIniStore::isFile("seach.php")) {
    // 部分页面在锁前就 include 了 seach，这里不强制
}

include("./State/zt_ini.php");
include("./State/yl_ini.php");
include("./State/bbrl_ini.php");

// 保存页面 id 方便分页（与旧逻辑一致）
$bagPages = array(27, 28, 29, 30, 31, 32, 33, 34, 35, 82);
if (isset($cmdd) && in_array((int)$cmdd, $bagPages, true)) {
    $iniFile->updItem('背包页面', array('页面id' => $cmdd));
}
?>
