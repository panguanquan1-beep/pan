<?php
/** 数据地图回退：当 MapStore 尚未导入对应 zone 时，用 data 文件渲染。 */
require_once __DIR__ . '/MapRenderer.php';
$__featMapFile = __DIR__ . '/data/lunhui.php';
$__featLocs = include $__featMapFile;
$__featDty = isset($dty) ? (int)$dty : 0;
if (isset($__featLocs[$__featDty])) {
    $__tpbl = isset($tpbl) ? $tpbl : 0;
    MapRenderer::render($__featLocs[$__featDty], $wjid, $a1, $cmid, $cdid, $clj, $npc, $__tpbl, '', 94, $__featDty);
} else {
    echo "<font color=red>地图数据异常</font><br/>";
}
