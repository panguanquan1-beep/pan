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
 * 数据驱动传送钩子
 * 在 xy020.php 的 $csm=$npcc; 之后 include 本文件
 * 若已处理，$__teleport_done 为 true
 */
$__teleport_done = false;

$teleportFile = dirname(__FILE__) . '/teleport_data.php';
if (!DbIniStore::fileExists($teleportFile)) {
    // 无配置文件
} else {
    $teleports = include($teleportFile);
    if (is_array($teleports)) {
        $tid = isset($npcc) ? intval($npcc) : 0;
        if ($tid === 500) { require_once __DIR__ . '/../../lib/MenpaiGate.php'; if (!MenpaiGate::canSail($wjid)) $tid = 0; } // 船夫：交船票后才能去南城客栈
        if ($tid > 0 && isset($teleports[$tid])) {
            $t = $teleports[$tid];
            if (isset($t['dtx']) && isset($t['dty'])) {
                if (!isset($iniFile) || !is_object($iniFile)) {
                    $inina = "user.ini";
                    $path = 'ache/' . $wjid;
                    $ininame = $path . "/" . $inina;
                    $iniFile = new iniFile($ininame);
                }
                $dtx = intval($t['dtx']);
                $dty = intval($t['dty']);
                $iniFile->updItem('地图坐标', array('x' => $dtx, 'y' => $dty));
                $__teleport_done = true;
            }
        }
    }
}
