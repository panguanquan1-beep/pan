<?php
/**
 * 新地图加载器
 * 优先 data/ + MapRenderer；数据异常时给出提示，避免整页空白
 */
require_once __DIR__ . '/MapRenderer.php';

function load_and_render_map($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0, $fjmap = 0)
{
    // VIP 练级区不进世界地图表，坐标 96 直接画专区。
    if ((int)$dtx === 96) {
        if (!class_exists('VipLjZone', false)) {
            class_exists('VipLjZone');
        }
        if (class_exists('VipLjZone', false)) {
            VipLjZone::renderScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return true;
        }
    }
    // Phase D：地图数据来自 DB（map_loc/map_exit/map_npc）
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
    $__hasZone = MapStore::hasZone($dtx);
    if (!$__hasZone) {
        if (!class_exists('FubenAlignNeed', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('FubenAlignNeed');
        }
        if (class_exists('FubenAlignNeed', false)) {
            $__hasZone = FubenAlignNeed::hasVirtualZone($dtx);
        } elseif (class_exists('FubenAlign')) {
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
        class_exists('IceTower');
        if ($loc !== null) {
            IceTower::fixLoc($loc, $dtx, $dty);
        }
    }
    // 天宫由 TiangongMap / 接引殿阵营修正直接处理，不必为此装入 FubenAlign。
    if ((int)$dtx === 23) {
        if (!class_exists('TiangongMap', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('TiangongMap');
        }
        if (class_exists('TiangongMap', false) && TiangongMap::isZone($dtx) && $loc !== null) {
            TiangongMap::fixLoc($loc, $dtx, $dty, (int)$wjid);
        }
        if (!class_exists('FactionCamp', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('FactionCamp');
        }
        if (class_exists('FactionCamp', false) && FactionCamp::isJieyindian($dtx, $dty)) {
            FactionCamp::fixJieyindian($loc, (int)$wjid);
        }
    }
    $__needFix = true;
    if (!class_exists('FubenAlignNeed', false)) {
        (static function () {
            $d = __DIR__;
            for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                $p = dirname($d);
                if ($p === $d) break;
                $d = $p;
            }
            if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
        })();
        class_exists('FubenAlignNeed');
    }
    if (class_exists('FubenAlignNeed', false)) {
        $__needFix = FubenAlignNeed::needsFixLoc($dtx, $dty);
    }
    if ($__needFix) {
        class_exists('FubenAlign');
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
