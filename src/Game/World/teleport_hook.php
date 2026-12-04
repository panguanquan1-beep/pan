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
        if ($tid === 500) { if (!\Hxxy\Module\Menpai\Gate::canSail((int)$wjid)) $tid = 0; } // 船夫：交船票后才能去南城客栈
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
