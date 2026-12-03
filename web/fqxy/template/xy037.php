<?php
// 快速回城：等同使用背包里的回城卷（effect_type=return_town）
// 扣 1 张，保持当前 dtx，回到该区域中心 dty=0，提示「失去回城卷x1」，再进入场景页。
// 已在中心点也会扣卷。没有回城卷则提示「你没有回城卷！」并留在当前场景。
// 囚灵无日峰迷雾层/入口/五区：官方「此区域不支持回城」+ 返回游戏
require_once __DIR__ . '/../../lib/FubenAlign.php';
if (FubenAlign::qlInZone($wjid)) {
    echo "此区域不支持回城<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if (!class_exists('EmsyAbyss', false)) {
    $__emsy = dirname(__FILE__) . '/../../lib/EmsyAbyss.php';
    if (is_file($__emsy)) require_once $__emsy;
}
$__emsyIni = new iniFile('ache/' . $wjid . '/user.ini');
$__emsyDtx = (int)$__emsyIni->getItem('地图坐标', 'x');
$__emsyDty = (int)$__emsyIni->getItem('地图坐标', 'y');
if (class_exists('EmsyAbyss', false) && EmsyAbyss::huichengBlock($__emsyDtx, $__emsyDty)) {
    echo EmsyAbyss::huichengMessage() . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}
include_once("./wp/item_view.php");
include_once("./core/page_bootstrap.php");
require_once(__DIR__ . "/../../lib/ItemDb.php");

$ivTopMsg = '';
$itemUseOk = false;
if (page_lock()) {
    $__ini = new iniFile('ache/' . $wjid . '/user.ini');
    $__dtx = (int)$__ini->getItem('地图坐标', 'x');
    // 通天塔(78)/阴曹地府挑战(79)：通用 return_town 只把 y 改回 0，人还在挑战图里。
    // 快速回城按冰晶塔实测：扣回城卷后回到长安十字街头。拦住腾云的「正在挑战内」文案不改。
    if ($__dtx === 78 || $__dtx === 79) {
        $r = null;
        foreach (ItemDb::bagList($wjid, 0, 'bag') as $__row) {
            if (isset($__row['effect_type']) && $__row['effect_type'] === 'return_town'
                && empty($__row['locked']) && (int)$__row['qty'] > 0) {
                $r = $__row;
                break;
            }
        }
        if ($r === null) {
            $ivTopMsg = "你没有回城卷！<br/>";
        } elseif (ItemDb::consumeRow($wjid, $r['id'], 1, 'use:return_town') === false) {
            $ivTopMsg = "你没有回城卷！<br/>";
        } else {
            $__ini->updItem('地图坐标', array('x' => 1, 'y' => 0));
            $nm = isset($r['name']) ? $r['name'] : '回城卷';
            $ivTopMsg = "失去" . htmlspecialchars($nm, ENT_QUOTES, 'UTF-8') . "x1<br/>";
            $itemUseOk = true;
        }
        page_unlock();
        echo $ivTopMsg;
        include("./template/xy002.php");
        return;
    }

    $r = null;
    foreach (ItemDb::bagList($wjid, 0, 'bag') as $__row) {
        if (isset($__row['effect_type']) && $__row['effect_type'] === 'return_town'
            && empty($__row['locked']) && (int)$__row['qty'] > 0) {
            $r = $__row;
            break;
        }
    }
    if ($r === null) {
        $ivTopMsg = "你没有回城卷！<br/>";
    } else {
        ob_start();
        include("./wp/item_use.php");
        $ivTopMsg = ob_get_clean();
    }
    page_unlock();
}

echo $ivTopMsg;
include("./template/xy002.php");
