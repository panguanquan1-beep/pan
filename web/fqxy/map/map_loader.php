<?php
/**
 * 新地图加载器
 * 优先 data/ + MapRenderer；数据异常时给出提示，避免整页空白
 */
require_once __DIR__ . '/MapRenderer.php';

function load_and_render_map($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0, $fjmap = 0)
{
    // Phase D：地图数据来自 DB（map_loc/map_exit/map_npc）
    require_once __DIR__ . '/../../lib/MapStore.php';
    $__hasZone = MapStore::hasZone($dtx);
    if (!$__hasZone) {
        if (!class_exists('FubenAlignNeed', false)) {
            $__needf = __DIR__ . '/../../lib/FubenAlignNeed.php';
            if (is_file($__needf)) require_once $__needf;
        }
        if (class_exists('FubenAlignNeed', false)) {
            $__hasZone = FubenAlignNeed::hasVirtualZone($dtx);
        } elseif (is_file(__DIR__ . '/../../lib/FubenAlign.php')) {
            require_once __DIR__ . '/../../lib/FubenAlign.php';
            $__hasZone = FubenAlign::hasVirtualZone($dtx);
        }
    }
    if (!$__hasZone) {
        return false;
    }
    $loc = MapStore::loc($dtx, $dty, (int)$wjid);
    $__needIce = ((int)$dtx === 49 || ((int)$dtx === 44 && ((int)$dty === 179 || (int)$dty === 79)));
    if (!$__needIce && is_array($loc) && !empty($loc['exits'])) {
        foreach ($loc['exits'] as $__e) {
            if (!is_array($__e)) continue;
            $__nm = isset($__e['name']) ? $__e['name'] : '';
            $__lb = isset($__e['label']) ? $__e['label'] : '';
            if (strpos($__nm, '进入【冰晶塔】') !== false || strpos($__lb, '进入【冰晶塔】') !== false) {
                $__needIce = true;
                break;
            }
        }
    }
    unset($__e, $__nm, $__lb);
    if ($__needIce) {
        require_once __DIR__ . '/../../lib/IceTower.php';
        if ($loc !== null) {
            IceTower::fixLoc($loc, $dtx, $dty);
        }
    }
    // 天宫由 TiangongMap / 接引殿阵营修正直接处理，不必为此装入 FubenAlign。
    if ((int)$dtx === 23) {
        if (!class_exists('TiangongMap', false)) {
            $__tg = __DIR__ . '/../../lib/TiangongMap.php';
            if (is_file($__tg)) require_once $__tg;
        }
        if (class_exists('TiangongMap', false) && TiangongMap::isZone($dtx) && $loc !== null) {
            TiangongMap::fixLoc($loc, $dtx, $dty, (int)$wjid);
        }
        if (!class_exists('FactionCamp', false)) {
            $__fc = __DIR__ . '/../../lib/FactionCamp.php';
            if (is_file($__fc)) require_once $__fc;
        }
        if (class_exists('FactionCamp', false) && FactionCamp::isJieyindian($dtx, $dty)) {
            FactionCamp::fixJieyindian($loc, (int)$wjid);
        }
    }
    $__needFix = true;
    if (!class_exists('FubenAlignNeed', false)) {
        $__needf = __DIR__ . '/../../lib/FubenAlignNeed.php';
        if (is_file($__needf)) require_once $__needf;
    }
    if (class_exists('FubenAlignNeed', false)) {
        $__needFix = FubenAlignNeed::needsFixLoc($dtx, $dty);
    }
    if ($__needFix) {
        require_once __DIR__ . '/../../lib/FubenAlign.php';
        FubenAlign::fixLoc($loc, $dtx, $dty, (int)$wjid);
    }
    if ($loc === null || (empty($loc['name']) && empty($loc['exits']))) {
        echo "<font color=red>当前位置数据异常(dtx={$dtx},dty={$dty})，请刷新或联系管理员</font><br>";
        return true;
    }

    if ($fjmap == 92 && (int)$dtx !== 92) {
        return true;
    }

    if (empty($loc['name'])) {
        $loc['name'] = '未知地点';
    }

    $gw = isset($loc['gw']) ? $loc['gw'] : '';
    try {
        // dtx/dty 就是 world_map_code/location_code 对应的世界地图区域和地点编号。
        MapRenderer::render($loc, $wjid, $a1, $cmid, $cdid, $clj, $npc, $tpbl, $gw, (int)$dtx, (int)$dty);
    } catch (Exception $e) {
        echo "<font color=red>地图渲染异常：" . htmlspecialchars($e->getMessage()) . "</font><br>";
    }

    return true;
}
