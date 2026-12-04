<?php
/**
 * 旧国战脚本兼容入口（地图 74）。
 * 地图 74 已迁移为数据库地图：map_loc / map_exit / map_npc。
 * 本文件不再读取“夺仗”变量、不再强制修改玩家坐标，也不再加载旧 template/xy388.php。
 */
if (!class_exists('MapStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('MapStore');
}
require_once __DIR__ . '/MapRenderer.php';

if (!isset($dtx) || $dtx === '' || $dtx === null) $dtx = 74;
if (!isset($dty) || $dty === '' || $dty === null) $dty = 0;
if (!isset($wjid)) $wjid = isset($GLOBALS['wjid']) ? (int)$GLOBALS['wjid'] : 0;
if (!isset($a1)) $a1 = '';
if (!isset($cmid)) $cmid = 0;
if (!isset($cdid)) $cdid = array();
if (!isset($clj)) $clj = array();
if (!isset($npc)) $npc = array();
if (!isset($tpbl)) $tpbl = 0;

$__warLoc = MapStore::loc((int)$dtx, (int)$dty, (int)$wjid);
if ($__warLoc === null) {
    echo "<font color=red>攻城地图数据异常（{$dtx},{$dty}），请刷新或联系管理员。</font><br>";
    return;
}
MapRenderer::render($__warLoc, (int)$wjid, $a1, $cmid, $cdid, $clj, $npc, (int)$tpbl, '', (int)$dtx, (int)$dty);
