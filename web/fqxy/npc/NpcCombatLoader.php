<?php
/**
 * NPC 战斗属性加载器
 *
 * 替代原 npcxx.php + npcxx01~14 的巨型 if-elseif
 * 设置与旧版完全相同的全局变量，保证战斗逻辑零改动：
 *   $nname $ndj $nhp $nmaxhp $nmp $nmaxmp
 *   $ngj $nmg $nfy $nmf
 *   $nbg $nhg $nlg $nbf $nhf $nlf
 *   $ntake
 *
 * 用法（与旧 include("./npc/npcxx.php") 相同）：
 *   include("./npc/NpcCombatLoader.php");
 *   或继续 include("./npc/npcxx.php");（已改为转发到本加载器）
 */

if (!isset($npcc)) {
    return;
}

$npcc = (int)$npcc;

// 特殊主线 NPC（旧逻辑空块）
if ($npcc == 5196 || $npcc == 5197) {
    return;
}

// Phase E：怪物战斗属性来自 DB（monster_def）
$npcCombatRow = NpcStore::combat($npcc);
if ($npcCombatRow === null) {
    // 回退：尝试旧文件（兼容未转换的 ID）
    $fallback = true;
} else {
    $fallback = false;
    $d = $npcCombatRow;

    $nname  = isset($d['name']) ? $d['name'] : ('NPC'.$npcc);
    $ndj    = isset($d['lv']) ? (int)$d['lv'] : 1;
    // 生命/攻防/自愈/独立攻防不用 (int)，避免 32 位截断千亿级数值。
    $nhp    = isset($d['hp']) ? $d['hp'] : 100;
    $nmaxhp = isset($d['maxhp']) && $d['maxhp'] !== '' && $d['maxhp'] !== null ? $d['maxhp'] : $nhp;
    $nmp    = isset($d['mp']) ? $d['mp'] : 0;
    $nmaxmp = isset($d['maxmp']) ? $d['maxmp'] : $nmp;
    $ngj    = isset($d['atk']) ? $d['atk'] : 0;
    $nmg    = isset($d['matk']) ? $d['matk'] : 0;
    $nfy    = isset($d['def']) ? $d['def'] : 0;
    $nmf    = isset($d['mdef']) ? $d['mdef'] : 0;
    $nbg    = isset($d['ice_atk']) ? $d['ice_atk'] : 0;
    $nhg    = isset($d['fire_atk']) ? $d['fire_atk'] : 0;
    $nlg    = isset($d['thunder_atk']) ? $d['thunder_atk'] : 0;
    $nbf    = isset($d['ice_def']) ? $d['ice_def'] : 0;
    $nhf    = isset($d['fire_def']) ? $d['fire_def'] : 0;
    $nlf    = isset($d['thunder_def']) ? $d['thunder_def'] : 0;
    $ntake  = isset($d['talk']) ? $d['talk'] : '';
    $natkmin  = isset($d['atk_min']) ? $d['atk_min'] : 0;
    $nmatkmin = isset($d['matk_min']) ? $d['matk_min'] : 0;
    $ndefmin  = isset($d['def_min']) ? $d['def_min'] : 0;
    $nselfheal = isset($d['self_heal']) ? $d['self_heal'] : 0;
    $nindatk = isset($d['ind_atk']) ? $d['ind_atk'] : 0;
    $ninddef = isset($d['ind_def']) ? $d['ind_def'] : 0;
    $nantistun = isset($d['stun_resist']) ? $d['stun_resist'] : (isset($d['抗晕']) ? $d['抗晕'] : 0);
    if (isset($d['exp'])) {
        $npjy = (int)$d['exp'];
    }
}

// 武财神试炼场（dtx=95 共 500 层）：无论旧编号 31120 是否还有 monster_def 行，
// 都按当前层动态覆盖，避免回退分支复用上一场（灵气固元心法）的缓存属性。
if ((int)$npcc === 31200 || (int)$npcc === 31120) {
    class_exists('WucaiTrial');
    $__wcsFloor = WucaiTrial::currentFloor(isset($wjid) ? (int)$wjid : 0);
    $__wcs = WucaiTrial::stats($__wcsFloor);
    $nname    = $__wcs['name'];
    $ndj      = (int)$__wcs['lv'];
    $nhp      = $__wcs['hp'];
    $nmaxhp   = $__wcs['hp'];
    $nmp      = 0;
    $nmaxmp   = 0;
    $ngj      = $__wcs['atk_max'];
    $natkmin  = $__wcs['atk_min'];
    $nmg      = $__wcs['matk_max'];
    $nmatkmin = $__wcs['matk_min'];
    $nfy      = $__wcs['def_max'];
    $ndefmin  = $__wcs['def_min'];
    $nmf      = 0;
    $nselfheal = $__wcs['heal'];
    $nindatk  = isset($__wcs['ind_atk']) ? (int)$__wcs['ind_atk'] : 0;
    $ninddef  = isset($__wcs['ind_def']) ? (int)$__wcs['ind_def'] : 0;
    $npjy     = 0;
    $fallback = false;
}

if ($fallback) {    // 旧版分段加载（仅作兜底，正常不应走到）
    if ($npcc >= 1 && $npcc <= 100) {
        include(__DIR__ . "/npcxx01.php");
    } elseif ($npcc >= 101 && $npcc <= 200) {
        include(__DIR__ . "/npcxx02.php");
    } elseif ($npcc >= 201 && $npcc <= 300) {
        include(__DIR__ . "/npcxx03.php");
    } elseif ($npcc >= 301 && $npcc <= 400) {
        include(__DIR__ . "/npcxx04.php");
    } elseif ($npcc >= 401 && $npcc <= 500) {
        include(__DIR__ . "/npcxx05.php");
    } elseif ($npcc >= 501 && $npcc <= 600) {
        include(__DIR__ . "/npcxx06.php");
    } elseif ($npcc >= 601 && $npcc <= 700) {
        include(__DIR__ . "/npcxx07.php");
    } elseif ($npcc >= 701 && $npcc <= 800) {
        include(__DIR__ . "/npcxx08.php");
    } elseif ($npcc >= 801 && $npcc <= 900) {
        include(__DIR__ . "/npcxx09.php");
    } elseif ($npcc >= 901 && $npcc <= 1000) {
        include(__DIR__ . "/npcxx10.php");
    } elseif ($npcc >= 1001 && $npcc <= 1100) {
        include(__DIR__ . "/npcxx11.php");
    } elseif ($npcc >= 1101 && $npcc <= 1200) {
        include(__DIR__ . "/npcxx12.php");
    } elseif ($npcc >= 1201 && $npcc <= 1300) {
        include(__DIR__ . "/npcxx13.php");
    } elseif ($npcc >= 1301 && $npcc <= 1400) {
        include(__DIR__ . "/npcxx14.php");
    } else {
        echo "<font color=black>没有这个id编号".$npcc."请尝试联系gm解决此问题！！</font><br>";
    }
}

// 2026-11-26：未配置的元素攻防保持 0，不再用怪物等级代入。
$__npcLevel = isset($ndj) ? (int)$ndj : 1;
if ($__npcLevel < 1) $__npcLevel = 1;
if (!isset($nbg) || $nbg === '' || $nbg === null) $nbg = 0;
if (!isset($nhg) || $nhg === '' || $nhg === null) $nhg = 0;
if (!isset($nlg) || $nlg === '' || $nlg === null) $nlg = 0;
if (!isset($nbf) || $nbf === '' || $nbf === null) $nbf = 0;
if (!isset($nhf) || $nhf === '' || $nhf === null) $nhf = 0;
if (!isset($nlf) || $nlf === '' || $nlf === null) $nlf = 0;

// 2026-11-26：怪物四率未配置则为 0，不再给 1% 底数。
$ncrit = (isset($d['crit']) && $d['crit'] !== '' && $d['crit'] !== null) ? $d['crit'] : 0;
$nhit = (isset($d['hit']) && $d['hit'] !== '' && $d['hit'] !== null) ? $d['hit'] : 0;
$ndodge = (isset($d['dodge']) && $d['dodge'] !== '' && $d['dodge'] !== null) ? $d['dodge'] : 0;
$nanticrit = (isset($d['crit_resist']) && $d['crit_resist'] !== '' && $d['crit_resist'] !== null) ? $d['crit_resist'] : 0;
if (!isset($nantistun)) $nantistun = 0;

// 武财神赵公明、武财神关羽：四项战斗属性固定为
// 暴击 100%、抗暴 65%、命中 100%、闪避 30%，不再按等级默认值。
if ((int)$npcc === 31200 || (int)$npcc === 31120) {
    $ncrit = 100;
    $nanticrit = 65;
    $nhit = 100;
    $ndodge = 30;
}

// 金刚标记：名称含 [金刚]，或通天塔官方资料 open_name 带 [金刚]。
$njingang = 0;
if (isset($nname) && strpos((string)$nname, '[金刚]') !== false) {
    $njingang = 1;
}
if (!$njingang && isset($npcc) && (int)$npcc > 0) {
    if (!class_exists('TttOfficial', false)) {
        (static function () {
            $d = __DIR__;
            for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                $p = dirname($d);
                if ($p === $d) break;
                $d = $p;
            }
            if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
        })();
        class_exists('TttOfficial');
    }
    if (class_exists('TttOfficial', false) && method_exists('TttOfficial', 'midInfo')) {
        $__ti = TttOfficial::midInfo($npcc);
        if (is_array($__ti) && !empty($__ti['open_name']) && strpos((string)$__ti['open_name'], '[金刚]') !== false) {
            $njingang = 1;
        }
    }
    if (!$njingang && !class_exists('EmsyAbyssData', false)) {
        $__eaF = __DIR__ . '/../../lib/EmsyAbyssData.php';
        if (is_file($__eaF)) require_once $__eaF;
    }
    if (!$njingang && class_exists('EmsyAbyssData', false) && method_exists('EmsyAbyssData', 'bossRow')) {
        $__er = EmsyAbyssData::bossRow($npcc);
        if (is_array($__er) && !empty($__er['tags']) && is_array($__er['tags']) && in_array('金刚', $__er['tags'], true)) {
            $njingang = 1;
        }
    }
}
?>
