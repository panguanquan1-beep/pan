<?php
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

/**
 * 统一移动处理入口
 * 由 xy003/004/005/006 引入，变量 $moveDirection 必须已设置
 *
 * 流程：
 * 1. PK/死亡检查 + 锁
 * 2. 尝试数据驱动移动（MapMover）
 * 3. 成功 → 直接渲染主页面
 * 4. 失败 → 回退到原 xy00x_old.php 硬编码逻辑
 */

if (empty($moveDirection)) {
    echo "移动方向未指定";
    exit;
}

//////////pk和死亡
include("./yq/yq5.php");

//阻塞代码防止出现脏数据
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");

if ($zsspd == 1) {

    // 战斗状态检查（与原逻辑一致）
    include("./ini/bl_ini.php");
    $wjfyid = ($iniFile->getCategory('玩家id'));
    $mm01 = count($wjfyid, 0) - 1;

    include("./ini/bl1_ini.php");
    $wjfyid = ($iniFile->getCategory('玩家id'));
    $mm02 = count($wjfyid, 0) - 1;

    // 原文件这里重复读了一次，保持一致
    $wjfyid = ($iniFile->getCategory('玩家id'));
    $mm04 = count($wjfyid, 0) - 1;

    if ($mm01 >= 1 || $mm02 >= 1 || $mm04 >= 1) {
        // 有战斗/状态，不移动，直接回主页
        include("./template/xy002.php");
    } else {

        // ========== 1. 优先：数据驱动移动 ==========
        require_once __DIR__ . '/MapMover.php';
        $moved = MapMover::tryMove($moveDirection, $wjid);

        if ($moved) {
            // 坐标已更新，直接渲染游戏主页
            include("./template/xy002.php");
        } else {
            // ========== 2. 回退：原硬编码移动逻辑 ==========
            // 部署说明：
            //   把原来的 xy003.php 改名为 xy003_old.php
            //   把原来的 xy004.php 改名为 xy004_old.php
            //   把原来的 xy005.php 改名为 xy005_old.php
            //   把原来的 xy006.php 改名为 xy006_old.php
            // 然后本文件会自动 include 对应的 _old 文件

            $oldFileMap = [
                'up'    => 'xy003_old.php',
                'down'  => 'xy004_old.php',
                'left'  => 'xy005_old.php',
                'right' => 'xy006_old.php',
            ];

            $oldFile = __DIR__ . '/../template/' . $oldFileMap[$moveDirection];

            if (DbIniStore::fileExists($oldFile)) {
                // 原文件是完整页面（含锁、渲染），直接 include 即可
                // 注意：原文件自己会再做一次锁和 PK 检查，重复但无害
                include($oldFile);
            } else {
                // 既没有数据文件，也没有旧文件备份 → 坐标不变，回主页
                include("./template/xy002.php");
            }
        }
    }
}

//解锁当前使用的ini
include("./ini/jsini.php");
?>
