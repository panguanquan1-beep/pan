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
 * 优化后的 mapid.php
 * 全部地图优先走数据驱动，失败回退原 PHP 文件
 */

include("./ini/zt_ini.php");
$wjxx = ($iniFile->getCategory('玩家信息'));

include("./ini/xtsz_ini.php");
$xtsz = ($iniFile->getCategory('显示设置'));
$tpbl = isset($xtsz['图片显示']) ? $xtsz['图片显示'] : 0;

$inina = "user.ini";
$path  = 'ache/' . $wjid;
$ininame = $path . "/" . $inina;
$iniFile = new iniFile($ininame);

$dtx = ($iniFile->getItem('地图坐标', 'x'));
$dty = ($iniFile->getItem('地图坐标', 'y'));

$fjmap = ($iniFile->getItem('验证信息', 'cmid值'));
if ($fjmap == 38 || $fjmap == 39 || $fjmap == 40 || $fjmap == 41) {
    $fjmap = 92;
}

if ($dty === "" || $dty === null) {
    $iniFile->addCategory('地图坐标', ['x' => '0', 'y' => '0']);
    $dtx = 0;
    $dty = 0;
}

// 旧住宅地图 71/72/73 已封存；异常直达时安全退回上一张正常地图。
if (in_array((int)$dtx, array(71,72,73), true)) {
    $oldX = $iniFile->getItem('上次坐标', 'x');
    $oldY = $iniFile->getItem('上次坐标', 'y');
    if ($oldX === null || $oldX === '' || in_array((int)$oldX, array(71,72,73), true)) { $oldX = 0; $oldY = 0; }
    $iniFile->updItem('地图坐标', array('x' => (int)$oldX, 'y' => (int)$oldY));
    $dtx = (int)$oldX; $dty = (int)$oldY;
    echo "<font color=red>旧住宅地图已停用，已返回上一个地点。</font><br>";
}

if (class_exists('Hxxy\\Module\\Activity\\Closed') && \Hxxy\Module\Activity\Closed::shiQu((int)$dtx)) {
    $oldX = $iniFile->getItem('上次坐标', 'x');
    $oldY = $iniFile->getItem('上次坐标', 'y');
    if ($oldX === null || $oldX === '' || \Hxxy\Module\Activity\Closed::shiQu((int)$oldX)) { $oldX = 0; $oldY = 0; }
    $iniFile->updItem('地图坐标', array('x' => (int)$oldX, 'y' => (int)$oldY));
    $dtx = (int)$oldX; $dty = (int)$oldY;
    echo "<font color=red>" . \Hxxy\Module\Activity\Closed::WEN . "</font><br>";
}

// ===== 长安城门槛 / 首次入长安选门派 =====
$__mpChoose = false;
if (\Hxxy\Module\Menpai\Gate::isChangan((int)$dtx)) {
    if ((int)$wjxx['等级'] < \Hxxy\Module\Menpai\Gate::MIN_LEVEL && !\Hxxy\Module\Menpai\Gate::hasMenpai((int)$wjxx['门派'])) {
        // 交过船票（任务1008完成）可以进长安：参考服9级坐船直达十字街头，此时还不弹拜师。
        // 其它途径仍拦下，并给出原因，避免人被弹回原地却不知道为什么。
        // yucun-chuanpiao：官方 9 级即可去长安（ENTER_LEVEL）；9 级起未拜师也放行，只是 10 级前不弹拜师。
        $__enterLv = \Hxxy\Module\Menpai\Gate::ENTER_LEVEL;
        if ((int)$wjxx['等级'] < $__enterLv && !\Hxxy\Module\Menpai\Gate::canSail((int)$wjid)) {
            $px = $iniFile->getItem('上次坐标', 'x'); $py = $iniFile->getItem('上次坐标', 'y');
            if ($px === null || $px === '' || \Hxxy\Module\Menpai\Gate::isChangan((int)$px)) { $px = 0; $py = 0; }
            $iniFile->updItem('地图坐标', array('x' => (int)$px, 'y' => (int)$py));
            $dtx = (int)$px; $dty = (int)$py;
            echo "<font color=red>未满9级且尚未加入门派，不能进入长安城。</font><br>";
        }
    } elseif (!\Hxxy\Module\Menpai\Gate::hasMenpai((int)$wjxx['门派'])) {
        if ((int)$iniFile->getItem('门派选择', '跳过') === 1) $iniFile->updItem('门派选择', array('跳过' => 0)); // [返回十字街头] 一次
        else $__mpChoose = true;
    }
}
if (!\Hxxy\Module\Menpai\Gate::isChangan((int)$dtx) && ($iniFile->getItem('上次坐标', 'x') != $dtx || $iniFile->getItem('上次坐标', 'y') != $dty)) {
    $iniFile->updItem('上次坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
}
// 记录是否停在拜师页：页面慢时双击/旧链接会被判“非法刷新”，xy.php 据此改为重新显示拜师页。
if ((int)$iniFile->getItem('门派选择', '显示中') !== ($__mpChoose ? 1 : 0)) {
    $iniFile->updItem('门派选择', array('显示中' => $__mpChoose ? 1 : 0));
}
if ($__mpChoose) {
    $sex = $wjxx['性别'];
    include(__DIR__ . '/../template/xy295_choose.php');
    return;
}

$mapFileMap = include __DIR__ . '/map_file_map.php';
$prefix = isset($mapFileMap[(int)$dtx]) ? $mapFileMap[(int)$dtx] : 'unknown';
$inina     = $prefix . $dtx . "x" . $dty . ".ini";
$ininalock = $prefix . $dtx . "x" . $dty . ".txt";

// ========== 新系统优先 ==========
// 冰晶塔结算改为点「激活【冰晶塔】副本（每日）」领取，不再走进塔阶自动发奖。

require_once __DIR__ . '/map_loader.php';
$usedNewSystem = load_and_render_map(
    (int)$dtx,
    (int)$dty,
    $wjid,
    $a1,
    $cmid,
    $cdid,
    $clj,
    $npc,
    $tpbl,
    $fjmap
);

// ========== 回退旧文件 ==========
if (!$usedNewSystem) {
    $oldFile = __DIR__ . '/' . $prefix . '.php';
    if ($prefix !== 'unknown' && DbIniStore::fileExists($oldFile) && $fjmap != 92) {
        // 特殊：新手村 mapdx 判断
        if ((int)$dtx === 0 && isset($mapdx) && $mapdx == 2) {
            // skip
        } else {
            include($oldFile);
        }
    } else {
        echo "Have a good night!.";
    }
}
?>
