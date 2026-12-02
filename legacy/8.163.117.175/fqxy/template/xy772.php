<?php
/**
 * 通用副本激活 / 特殊入口（斩妖台进入、老君炉通行证、炉口、枉死城付费进门）
 * PHP 5.6
 */
require_once __DIR__ . '/../../lib/FubenAlign.php';
require_once __DIR__ . '/../../lib/PlayerDb.php';

$__id = isset($npcc) ? (string)$npcc : '';
$wjid = (int)$wjid;

if (!class_exists('EmsyAbyss', false)) {
    $__emsy = dirname(__FILE__) . '/../../lib/EmsyAbyss.php';
    if (is_file($__emsy)) require_once $__emsy;
}
if (!function_exists('fb_back')) {
function fb_back($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
{
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
}
}

if (!function_exists('fb_warp')) {
function fb_warp($wjid, $dtx, $dty)
{
    global $iniFile;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
    $GLOBALS['iniFile'] = $iniFile;
    $GLOBALS['dtx'] = (int)$dtx;
    $GLOBALS['dty'] = (int)$dty;
}
}

if (!function_exists('fb_warp_scene')) {
function fb_warp_scene($wjid, $dtx, $dty)
{
    fb_warp($wjid, $dtx, $dty);
}
}

if (!function_exists('fb_go_scene')) {
function fb_go_scene($wjid, $dtx, $dty)
{
    fb_warp_scene($wjid, $dtx, $dty);
    if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
        $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile = $GLOBALS['iniFile'];
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $GLOBALS['wjid'] = (int)$wjid;
    $GLOBALS['dtx'] = (int)$dtx;
    $GLOBALS['dty'] = (int)$dty;
    $GLOBALS['cmdd'] = 2;
    $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    // 官方「渡船（传送）」无确认页，直接落到目标场景。
    // 必须把调用方（xy.php）的 $a1、$cmid 等引进本函数，再 include xy002；
    // 否则场景页拿不到 sid/链接表，页面空白。
    foreach (array('a1', 'cmid', 'cdid', 'clj', 'npc', 'iniFile', 'zsspd', 'fp', 'ininalock', 'ydtx', 'ydty') as $__k) {
        if (array_key_exists($__k, $GLOBALS)) {
            $$__k =& $GLOBALS[$__k];
        }
    }
    $cmdd = 2;
    $npcc = 0;
    $dtx = (int)$dtx;
    $dty = (int)$dty;
    include __DIR__ . '/xy002.php';
}
}

// 必须在 fb_go_scene 定义之后再派发深渊入口，否则扣费后落地场景是空白页。
// 点深渊 Boss 要走 FubenAutoAtk::startFight；这里先加载，避免开战类不存在而落到残页。
if (!class_exists('FubenAutoAtk', false)) {
    $__aa = dirname(__FILE__) . '/../../lib/FubenAutoAtk.php';
    if (is_file($__aa)) require_once $__aa;
}
$__campMen = dirname(__DIR__, 4) . '/src/Module/Faction/pages/camp_gate.php';
if (is_file($__campMen) && include $__campMen) {
    return;
}
if (strpos($__id, 'camp_shop_') === 0 || strpos($__id, 'camp_ex_') === 0) {
    require dirname(__DIR__, 4) . '/src/Module/Faction/pages/camp_shop.php';
    return;
}
if (!class_exists('FactionCamp', false)) {
    $__fc = dirname(__FILE__) . '/../../lib/FactionCamp.php';
    if (is_file($__fc)) require_once $__fc;
}
if (!class_exists('FactionCampShop', false)) {
    $__fcs = dirname(__FILE__) . '/../../lib/FactionCampShop.php';
    if (is_file($__fcs)) require_once $__fcs;
}
if (class_exists('FactionCamp', false)) {
    $__campOut = FactionCamp::handle772($__id, $wjid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    if ($__campOut !== null) {
        echo $__campOut;
        return;
    }
}
if (!class_exists('TiangongReward', false)) {
    $__tr = dirname(__FILE__) . '/../../lib/TiangongReward.php';
    if (is_file($__tr)) require_once $__tr;
}
if (strpos($__id, 'tg_') === 0) {
    if ($__id === 'tg_ljl' || $__id === 'tg_laojun') {
        $__id = 'ljl_laojun';
        $npcc = 'ljl_laojun';
    } elseif ($__id === 'tg_zyt') {
        $__id = 'zyt_enter';
        $npcc = 'zyt_enter';
    } elseif ($__id === 'tg_qlwrf') {
        $__id = 'ql_from_bridge';
        $npcc = 'ql_from_bridge';
    } elseif ($__id === 'tg_pantao') {
        fb_go_scene($wjid, 32, 12);
        return;
    } elseif (strpos($__id, 'tg_zhuansheng_') === 0 || $__id === 'tg_fengshen' || $__id === 'tg_gem3') {
        echo TiangongReward::renderEntranceStub('兑换消耗未见', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
}

if (class_exists('EmsyAbyss', false)) {
    $__emsyOut = EmsyAbyss::handle772($__id, $wjid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    if ($__emsyOut === '__handled__') {
        return;
    }
    if ($__emsyOut === '__fight__') {
        if (class_exists('FubenAutoAtk', false) && method_exists('FubenAutoAtk', 'fightHtml')) {
            echo FubenAutoAtk::fightHtml();
        }
        return;
    }
    if ($__emsyOut !== null) {
        echo $__emsyOut;
        return;
    }
}


// ----- 斩妖台：进入先打幽魂，再落到 (4,0) -----
if ($__id === 'ttt_up') {
    $ini = new iniFile('ache/' . $wjid . '/user.ini');
    $cur = (int)$ini->getItem('地图坐标', 'y');
    if (!FubenAlign::tttFloorCleared($wjid, $cur)) {
        echo '<font color=black>还没有打完本层的守卫！</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    // 打完本层后直接落入下一层场景，不再出只有「继续」的空白中间页。
    fb_go_scene($wjid, 78, $cur + 1);
    return;
}

if ($__id === 'zyt_enter') {
    // 官方没有「你进入了… / 继续」页，立刻两波幽魂（每波两只），打完落到 (4，0)
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAlign::zytStartEnter($wjid);
    $GLOBALS['gb_force_count'] = 2;
    if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
        FubenAutoAtk::startFight(90141, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
    }
    // 开战未打出时直接落到 (4，0)，仍不编进入确认页
    FubenAlign::zytOnYouhunKill($wjid);
    FubenAlign::zytOnYouhunKill($wjid);
    FubenAlign::zytOnYouhunKill($wjid);
    FubenAlign::zytOnYouhunKill($wjid);
    if (isset($iniFile) && is_object($iniFile)) {
        $iniFile->updItem('地图坐标', array('x' => 33, 'y' => 4));
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    }
    $dtx = 33; $dty = 4; $ydtx = 33; $ydty = 4; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 33; $GLOBALS['dty'] = 4; $GLOBALS['ydtx'] = 33; $GLOBALS['ydty'] = 4;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    include 'template/xy002.php';
    return;
}

if ($__id === 'zyt_yajiang') {
    echo '<font color=black>斩妖台牙将:斩妖台，神魔尽斩！</font><br/>';
    echo FubenAlign::fubenMarkHtml($wjid, 'zyt');
    echo FubenAlign::link('【副本】激活斩妖台(每日)', 772, 'zyt', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo FubenAlign::link('攻击斩妖台牙将(副本)', 772, 'zyt_yajiang_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '<font color=black>斩妖台牙将:你或许现在能打赢我，可是这斩妖台内得怪物，没有一个不惧怕我的!</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'zyt_yajiang_atk') {
    // 官方有攻击选项，但未打、属性未记录，不编造战报
    echo '<font color=black>斩妖台牙将:你或许现在能打赢我，可是这斩妖台内得怪物，没有一个不惧怕我的!</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'zyt_leigong') {
    echo '<font color=black>雷公:是的，电母是我老婆。</font><br/>';
    echo FubenAlign::link('攻击雷公', 772, 'zyt_leigong_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'zyt_leigong_atk') {
    echo '<font color=black>雷公:是的，电母是我老婆。</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'zyt_dianmu') {
    echo '<font color=black>电母:也就我看得上雷公。</font><br/>';
    echo FubenAlign::link('攻击电母', 772, 'zyt_dianmu_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'zyt_dianmu_atk') {
    echo '<font color=black>电母:也就我看得上雷公。</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if (strpos($__id, 'zyt_stone') === 0) {
    $__parts = explode(':', $__id, 2);
    $__from = isset($__parts[1]) ? (int)$__parts[1] : 80;
    if ($__from !== 88 && $__from !== 80) {
        $__from = 80;
    }
    $__mlao = ($__from === 88) ? 91 : 90;
    echo '<font color=black>吱~石壁滑动了~</font><br/>';
    echo FubenAlign::link('去密牢', 772, 'zyt_mlao:' . $__mlao, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo FubenAlign::link('去【斩妖台】', 772, 'zyt_from_mlao:' . $__from, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if (strpos($__id, 'zyt_mlao') === 0) {
    $__parts = explode(':', $__id, 2);
    $__to = isset($__parts[1]) ? (int)$__parts[1] : 90;
    if ($__to !== 91) $__to = 90;
    // 官方去密牢无确认、不立刻开战
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 33, 'y' => $__to));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 33; $dty = $__to; $ydtx = 33; $ydty = $__to; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 33; $GLOBALS['dty'] = $__to; $GLOBALS['ydtx'] = 33; $GLOBALS['ydty'] = $__to;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    if (is_file(__DIR__ . '/../../lib/FubenAutoAtk.php')) {
        require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
        if (class_exists('FubenAutoAtk', false)) {
            FubenAutoAtk::markSeen((int)$wjid, 33, $__to);
        }
    }
    include 'template/xy002.php';
    return;
}

if (strpos($__id, 'zyt_from_mlao') === 0) {
    $__parts = explode(':', $__id, 2);
    $__to = isset($__parts[1]) ? (int)$__parts[1] : 80;
    if ($__to !== 88) $__to = 80;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 33, 'y' => $__to));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 33; $dty = $__to; $ydtx = 33; $ydty = $__to; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 33; $GLOBALS['dty'] = $__to; $GLOBALS['ydtx'] = 33; $GLOBALS['ydty'] = $__to;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    if (is_file(__DIR__ . '/../../lib/FubenAutoAtk.php')) {
        require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
        if (class_exists('FubenAutoAtk', false)) {
            FubenAutoAtk::markSeen((int)$wjid, 33, $__to);
        }
    }
    include 'template/xy002.php';
    return;
}

// ----- 老君炉普通：扣【副本通行证】x1 后激活（官方拒绝句在无证/已完成时出现） -----
if (!function_exists('ljl_ok_lines')) {
function ljl_ok_lines($row)
{
    if (!empty($row['ok_lines']) && is_array($row['ok_lines'])) return $row['ok_lines'];
    return explode(' / ', $row['ok_text']);
}
}
if (!function_exists('ljl_echo_ok')) {
function ljl_echo_ok($row)
{
    foreach (ljl_ok_lines($row) as $__line) {
        echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    }
}
}
if (!function_exists('ljl_back')) {
function ljl_back($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $withUp)
{
    if ($withUp) {
        echo FubenAlign::link('返回上一级', 772, 'ljl_laojun', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
}
}

if ($__id === 'ljl_laojun') {
    echo '<font color=black>兜率宫</font><br/>';
    echo '<font color=black>太上老君：嫦娥总是缠着我要仙丹！可是天意让她和后羿分开，仙丹也救不了他们！</font><br/>';
    echo '<font color=black>可以从这里进入【老君炉】进行冒险！</font><br/>';
    echo '<font color=black>要移动到哪个区域？</font><br/>';
    echo FubenAlign::fubenMarkHtml($wjid, 'ljl');
    echo FubenAlign::link('【老君炉(普通)】副本（每日）', 772, 'ljl_n', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '<font color=black>要移动到那个区域？</font><br/>';
    echo FubenAlign::link('老君炉炉口(10万两)', 772, 'ljl_kou', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ljl_n') {
    $row = FubenAlign::inst('ljl');
    $r = FubenAlign::activateReadyOnly($wjid, 'ljl');
    if (is_array($r) && isset($r[0]) && $r[0] === 'claimed') {
        foreach ($r[1] as $line) {
            echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        ljl_back($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    FubenAlign::sync($wjid, 'ljl');
    if (FubenAlign::claimed($wjid, 'ljl') || (FubenAlign::qtyNamed($wjid, '【副本通行证】') < 1 && !FubenAlign::active($wjid, 'ljl'))) {
        echo '<font color=black>挑战需要【副本通行证】x1或者你已经完成了【老君炉(普通)】副本！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if (FubenAlign::active($wjid, 'ljl')) {
        // 已激活再点：同一段成功文案，不扣通行证，只有返回游戏
        ljl_echo_ok($row);
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if (!FubenAlign::consumeNamed($wjid, '【副本通行证】', 1, 'fuben', 'fb:ljl:pass')) {
        echo '<font color=black>挑战需要【副本通行证】x1或者你已经完成了【老君炉(普通)】副本！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    FubenAlign::forceActivate($wjid, 'ljl');
    ljl_echo_ok($row);
    echo '<font color=black>失去【副本通行证】x1</font><br/>';
    ljl_back($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if ($__id === 'ljl_explore') {
    $__toY = FubenAlign::ljlEnterDty($wjid);
    fb_warp($wjid, 34, $__toY);
    // 点继续进场景时不要被当成刚走进来而自动开战
    FubenAutoAtk::markSeen($wjid, 34, $__toY);
    echo '<font color=black>你进入了老君炉！</font><br/>';
    echo FubenAlign::plainLink('继续', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if (!function_exists('ljl_land')) {
function ljl_land($wjid, $toX, $toY)
{
    global $iniFile;
    $toX = (int)$toX;
    $toY = (int)$toY;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => $toX, 'y' => $toY));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $GLOBALS['dtx'] = $toX; $GLOBALS['dty'] = $toY;
    $GLOBALS['ydtx'] = $toX; $GLOBALS['ydty'] = $toY;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
}
}

if ($__id === 'ljl_f2') {
    if (!FubenAlign::ljlFloor2Open($wjid)) {
        echo '<font color=black>还没有激活老君炉副本！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    // 官方：无确认页。困难直接落到二层(0，4)不开战；普通点击后立刻打三只白色火鸟，打完才在二层(0，4)。
    fb_warp($wjid, 98, 40);
    FubenAutoAtk::markSeen($wjid, 98, 40);
    if (FubenAlign::ljlHardRunning($wjid)) {
        ljl_land($wjid, 98, 40);
        return;
    }
    $GLOBALS['gb_force_count'] = 3;
    FubenAutoAtk::startFight(FubenAlign::LJL_HUONIAO_ID, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    ljl_land($wjid, 98, 40);
    return;
}

if ($__id === 'ljl_f1') {
    // 官方：【返回一层】无确认，直接落到一层(0，0)，不是(0，4)，不立刻开战
    FubenAutoAtk::markSeen($wjid, 34, 0);
    ljl_land($wjid, 34, 0);
    return;
}

if ($__id === 'ljl_panchi') {
    echo '<font color=black>老君炉一层</font><br/>';
    echo FubenAlign::link('攻击白色蟠螭', 772, 'ljl_panchi_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ljl_panchi_atk') {
    FubenAutoAtk::startFight(FubenAlign::LJL_PANCHI_ID, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ljl_h_reset') {
    $__r = FubenAlign::resetLjlHard($wjid);
    if (is_array($__r) && isset($__r[0]) && $__r[0] === 'error') {
        echo '<font color=black>' . htmlspecialchars($__r[1], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    if (is_array($__r) && isset($__r[1]) && is_array($__r[1])) {
        foreach ($__r[1] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'ljl_kou') {
    require_once __DIR__ . '/../../lib/CurrencyDb.php';
    if (!CurrencyDb::adjust($wjid, '-100000', 'bag')) {
        echo '<font color=black>银两不足！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    echo '<font color=black>银两-100000</font><br/>';
    // 官方：扣费后直接落炉口场景，无 772 确认页。必须改当前 $iniFile 句柄。
    $__kx = FubenAlign::LJK_DTX;
    $__ky = FubenAlign::LJK_DTY;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => $__kx, 'y' => $__ky));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = $__kx; $dty = $__ky; $ydtx = $__kx; $ydty = $__ky; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $__kx; $GLOBALS['dty'] = $__ky;
    $GLOBALS['ydtx'] = $__kx; $GLOBALS['ydty'] = $__ky;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'wsc_riyougui') {
    echo '<font color=black>日游鬼：我在找我的弟弟，他叫夜游鬼，有人告诉我他就在这，可是找了很多年还没找到。</font><br/>';
    // 官方有此升级项但本轮未点，只显示不编升级页
    echo '<font color=blue>【混世兽爪】升级为【判官兽爪】</font><br/>';
    echo FubenAlign::link('攻击日游鬼（副本传送+宠物武器升级）', 772, 'wsc_riyougui_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '<font color=black>要移动到那个区域？</font><br/>';
    echo FubenAlign::link('【枉死城】(10万两)', 772, 'wsc_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'wsc_riyougui_atk') {
    // 官方未打、属性未记录，不编造战报
    echo '<font color=black>日游鬼：我在找我的弟弟，他叫夜游鬼，有人告诉我他就在这，可是找了很多年还没找到。</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'wsc_duanming') {
    echo '<font color=black>短命鬼：我赚了很多钱，但还没等我好好享受我就已经死了～哎！</font><br/>';
    echo '<font color=blue>买东西</font><br/>';
    echo '<font color=blue>卖东西</font><br/>';
    echo FubenAlign::link('攻击短命鬼', 772, 'wsc_duanming_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'wsc_duanming_atk') {
    echo '<font color=black>短命鬼：我赚了很多钱，但还没等我好好享受我就已经死了～哎！</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'wsc_enter') {
    require_once __DIR__ . '/../../lib/CurrencyDb.php';
    if (!CurrencyDb::adjust($wjid, '-100000', 'bag')) {
        echo '<font color=black>银两不足！</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    echo '<font color=black>银两-100000</font><br/>';
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 47, 'y' => 0));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 47; $dty = 0; $ydtx = 47; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 47; $GLOBALS['dty'] = 0; $GLOBALS['ydtx'] = 47; $GLOBALS['ydty'] = 0;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    if (is_file(__DIR__ . '/../../lib/FubenAutoAtk.php')) {
        require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
        if (class_exists('FubenAutoAtk', false)) {
            FubenAutoAtk::markSeen((int)$wjid, 47, 0);
        }
    }
    include 'template/xy002.php';
    return;
}

if ($__id === 'byzzl_house' || $__id === 'sldt_house') {
    echo '<font color=black>你没有该房屋的所有权！</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

// 官方池塘边「进入【变异竹林】」：直接落到入口(45,1)并立刻开战，无确认页
if ($__id === 'byzzl_enter') {
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 45, 'y' => 1));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 45; $dty = 1; $ydtx = 45; $ydty = 1; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 45; $GLOBALS['dty'] = 1;
    $GLOBALS['ydtx'] = 45; $GLOBALS['ydty'] = 1;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if (!function_exists('fb_warp_scene')) {
function fb_warp_scene($wjid, $dtx, $dty)
{
    global $iniFile, $cmdd, $npcc, $ydtx, $ydty;
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $GLOBALS['dtx'] = (int)$dtx; $GLOBALS['dty'] = (int)$dty;
    $GLOBALS['ydtx'] = (int)$dtx; $GLOBALS['ydty'] = (int)$dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    $cmdd = 2; $npcc = 0; $ydtx = (int)$dtx; $ydty = (int)$dty;
}
}

// 官方「进入【水帘洞天】」：落到内场第一格(24,26)并立刻开战
if ($__id === 'sldt_enter') {
    fb_warp_scene($wjid, 24, 26);
    include 'template/xy002.php';
    return;
}

if ($__id === 'sldt_huaguo') {
    echo '<font color=black>请选择前往的位置</font><br/>';
    echo '<font color=black>仙石涧为困难副本任务点</font><br/>';
    echo '<font color=black>照海亭为普通副本任务点</font><br/>';
    echo FubenAlign::link('去仙石涧', 772, 'sldt_to_xian', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo FubenAlign::link('去照海亭', 772, 'sldt_to_zhao', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    return;
}

if ($__id === 'sldt_to_zhao') {
    fb_warp_scene($wjid, 24, 22);
    include 'template/xy002.php';
    return;
}

if ($__id === 'sldt_to_xian') {
    fb_warp_scene($wjid, 24, 24);
    include 'template/xy002.php';
    return;
}

if ($__id === 'ttsf_xiapo') {
    echo '<font color=black>这里待了很多年的虾婆</font><br/>';
    echo '<font color=black>虾婆：哪里来的野小子？</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'ttsf_from_river') {
    // 官方离开后见到此链接，本轮未点；落到已记录的水府大门
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 81, 'y' => 0));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 81; $dty = 0; $ydtx = 81; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 81; $GLOBALS['dty'] = 0;
    $GLOBALS['ydtx'] = 81; $GLOBALS['ydty'] = 0;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

$__ttsfUp = array(
    'ttsf_up_yj115' => '升级需要【元帅戟（115级）】,【紫色结晶】x10,【紫色精华】x10，【千年寒冰】x10，50亿银两',
    'ttsf_up_lw115' => '升级需要【龙王叉（115级）】,【紫色结晶】x10,【紫色精华】x10，【千年寒冰】x10，50亿银两',
    'ttsf_up_tz115' => '升级需要【天尊棍（115级）】,【紫色结晶】x10,【紫色精华】x10，【千年寒冰】x10，50亿银两',
    'ttsf_up_yj120' => '升级需要【元帅戟（120级）】,玄武石四x30,金刚石四x30,佛印石x30，【千年冰魄】x10，150亿银两',
    'ttsf_up_lw120' => '升级需要【龙王叉（120级）】,玄武石四x30,金刚石四x30,佛印石x30，【千年冰魄】x10，150亿银两',
    'ttsf_up_tz120' => '升级需要【天尊棍（120级）】,玄武石四x30,金刚石四x30,佛印石x30，【千年冰魄】x10，150亿银两',
);
if (isset($__ttsfUp[$__id])) {
    echo '<font color=black>' . htmlspecialchars($__ttsfUp[$__id], ENT_QUOTES, 'UTF-8') . '</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}


// ----- 囚灵：未名仙 / 激活·领奖 / 双龙桥离开（官方 2026-11-23 原文） -----
if ($__id === 'ql_xian') {
    echo '<font color=black>【囚灵无日峰】</font><br/>';
    echo '<font color=black>【未名仙】:本地区为一个复杂的迷宫副本，请谨慎前往，否则你有可能无法出来！</font><br/>';
    echo '<font color=black>欢迎加入官方QQ群：377202648</font><br/>';
    echo '<font color=black>备用群：180967229</font><br/>';
    echo FubenAlign::fubenMarkHtml($wjid, 'qlwrf');
    echo FubenAlign::plainLink('激活副本【囚灵无日峰】（每日）', 772, 'qlwrf', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    // 官方有此链接，但没点过（会扣金豆），效果不明：只照抄文字，不做成可点
    echo '<font color=black>重置每日任务（〖金豆〗x10）</font><br/>';
    echo '<font color=black>【未名仙】:妖力过强，凭吾的所有修行，也只能把凶妖封印于此。 待强者将妖物尽杀</font><br/>';
    echo FubenAlign::plainLink('【双龙桥(阵营)】(2万两)', 772, 'ql_bridge', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    echo '<font color=black>=====================</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'qlwrf') {
    FubenAlign::sync($wjid, 'qlwrf');
    if (FubenAlign::claimed($wjid, 'qlwrf')) {
        // 官方：只有「返回游戏」，点了回到未名仙对话
        echo '<font color=black>你今天已经领取一次任务了！</font><br/>';
        echo FubenAlign::plainLink('返回游戏', 772, 'ql_xian', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        return;
    }
    $__r = FubenAlign::activate($wjid, 'qlwrf');
    $row = FubenAlign::inst('qlwrf');
    if (is_array($__r) && isset($__r[0]) && $__r[0] === 'claimed') {
        foreach ($__r[1] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    } else {
        // 新激活与已激活未打完同一段文字（后者官方未测，按激活文显示）
        foreach (explode(' / ', $row['ok_text']) as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
    echo FubenAlign::plainLink('返回上一级', 772, 'ql_xian', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    return;
}

if ($__id === 'ql_bridge') {
    require_once __DIR__ . '/../../lib/CurrencyDb.php';
    if (!CurrencyDb::adjust($wjid, '-20000', 'bag')) {
        echo '<font color=black>银两不足！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    // 官方：无确认页，「银两-20000」后直接落【双龙桥】场景
    echo '<font color=black>银两-20000</font><br/>';
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 105, 'y' => 0));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 105; $dty = 0; $ydtx = 105; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 105; $GLOBALS['dty'] = 0;
    $GLOBALS['ydtx'] = 105; $GLOBALS['ydty'] = 0;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0;
    $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'ql_difu') {
    require_once __DIR__ . '/../../lib/CurrencyDb.php';
    if (!CurrencyDb::adjust($wjid, '-20000', 'bag')) {
        echo '<font color=black>银两不足！</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    echo '<font color=black>银两-20000</font><br/>';
    fb_warp($wjid, 22, 2);
    echo '<font color=black>这里便是鬼门关了。来来往往都是数不尽的鬼魂</font><br/>';
    echo FubenAlign::plainLink('继续', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'ql_from_bridge') {
    fb_warp($wjid, 99, 2);
    echo FubenAlign::plainLink('继续', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

// ----- 盘丝困难分阶段 -----
if ($__id === 'psd_chu' || $__id === 'psd_ban') {
    $__mid = ($__id === 'psd_chu') ? 90180 : 90181;
    $GLOBALS['gb_force_count'] = 3;
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAutoAtk::startFight($__mid, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'psd_h') {
    $row = FubenAlign::inst('psd_h');
    if (FubenAlign::active($wjid, 'psd_h') && FubenAlign::psdStage1Done($wjid) && !FubenAlign::psdMidClaimed($wjid)) {
        PlayerDb::addExp($wjid, 350000000);
        PlayerDb::addSilver($wjid, 350000000);
        if (!class_exists('HunyuanBless', false) && is_file(__DIR__ . '/../../lib/HunyuanBless.php')) {
            require_once __DIR__ . '/../../lib/HunyuanBless.php';
        }
        if (class_exists('HunyuanBless') && method_exists('HunyuanBless', 'prestigeAdd')) {
            HunyuanBless::prestigeAdd($wjid, 17, 1000, '朱紫国声望');
        } elseif (class_exists('XianhunUpgrade') && method_exists('XianhunUpgrade', 'prestigeAdd')) {
            XianhunUpgrade::prestigeAdd($wjid, 17, 1000, '朱紫国声望');
        }
        FubenAlign::markPsdMid($wjid);
        FubenAlign::setPsdHardStage($wjid, 2);
        echo '<font color=black>【在洞口进行下一阶段任务】</font><br/>';
        echo '<font color=black>朱紫国声望+1000</font><br/>';
        echo '<font color=black>银两+350000000</font><br/>';
        echo '<font color=black>经验+350000000</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    $__r = FubenAlign::activate($wjid, 'psd_h');
    if (is_array($__r) && isset($__r[0]) && $__r[0] === 'error') {
        echo '<font color=black>' . htmlspecialchars($__r[1], ENT_QUOTES, 'UTF-8') . '</font><br/>';
    } elseif ($__r === 'done') {
        echo '<font color=black>' . htmlspecialchars($row['done_text'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    } elseif ($__r === 'already') {
        ljl_echo_ok($row);
    } else {
        FubenAlign::setPsdHardStage($wjid, 1);
        ljl_echo_ok($row);
    }
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'psd_h2') {
    if (!FubenAlign::psdMidClaimed($wjid)) {
        echo '<font color=black>请先完成第一阶段！</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    $row = FubenAlign::inst('psd_h2');
    if (FubenAlign::psdHardStage($wjid) === 3 && FubenAlign::psdHardSpidersDone($wjid) && !FubenAlign::psdMid2Claimed($wjid)) {
        PlayerDb::addExp($wjid, 350000000);
        PlayerDb::addSilver($wjid, 350000000);
        if (!class_exists('HunyuanBless', false) && is_file(__DIR__ . '/../../lib/HunyuanBless.php')) {
            require_once __DIR__ . '/../../lib/HunyuanBless.php';
        }
        if (class_exists('HunyuanBless') && method_exists('HunyuanBless', 'prestigeAdd')) {
            HunyuanBless::prestigeAdd($wjid, 17, 1000, '朱紫国声望');
        } elseif (class_exists('XianhunUpgrade') && method_exists('XianhunUpgrade', 'prestigeAdd')) {
            XianhunUpgrade::prestigeAdd($wjid, 17, 1000, '朱紫国声望');
        }
        FubenAlign::markPsdMid2($wjid);
        FubenAlign::setPsdHardStage($wjid, 4);
        echo '<font color=black>【在石室查看情况】</font><br/>';
        echo '<font color=black>第二阶段已经完成！请到副本石室查看情况！</font><br/>';
        echo '<font color=black>朱紫国声望+1000</font><br/>';
        echo '<font color=black>银两+350000000</font><br/>';
        echo '<font color=black>经验+350000000</font><br/>';
        echo FubenAlign::link('继续', 772, 'psd_h2_go', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return;
    }
    if (FubenAlign::psdHardStage($wjid) >= 3) {
        ljl_echo_ok($row);
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    FubenAlign::setPsdHardStage($wjid, 3);
    FubenAlign::forceActivate($wjid, 'psd_h');
    ljl_echo_ok($row);
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'psd_h2_go') {
    $ini = new iniFile('ache/' . $wjid . '/user.ini');
    $ini->updItem('地图坐标', array('x' => 82, 'y' => 6));
    $GLOBALS['dtx'] = 82; $GLOBALS['dty'] = 6;
    $GLOBALS['ydtx'] = 82; $GLOBALS['ydty'] = 6;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $ini;
    include 'template/xy002.php';
    return;
}

if ($__id === 'psd_look') {
    if (FubenAlign::psdHardStage($wjid) < 4 || FubenAlign::claimed($wjid, 'psd_h')) {
        echo '<font color=black>没有这个目的地！</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    if (FubenAlign::bossDone($wjid, 'psd_h', 90177)) {
        require_once __DIR__ . '/../../lib/FuliActive.php';
        FuliActive::addPoints($wjid, 10);
        PlayerDb::addExp($wjid, 550000000);
        PlayerDb::addSilver($wjid, 550000000);
        if (!class_exists('HunyuanBless', false) && is_file(__DIR__ . '/../../lib/HunyuanBless.php')) {
            require_once __DIR__ . '/../../lib/HunyuanBless.php';
        }
        if (class_exists('HunyuanBless') && method_exists('HunyuanBless', 'prestigeAdd')) {
            HunyuanBless::prestigeAdd($wjid, 17, 10000, '朱紫国声望');
        } elseif (class_exists('XianhunUpgrade') && method_exists('XianhunUpgrade', 'prestigeAdd')) {
            XianhunUpgrade::prestigeAdd($wjid, 17, 10000, '朱紫国声望');
        }
        FubenAlign::giveNamed($wjid, '〖朱紫丸〗', 2, 'fuben', 'fb:psd_h');
        FubenAlign::giveNamed($wjid, '【盘丝洞宝箱】', 1, 'fuben', 'fb:psd_h');
        PlayerDb::set($wjid, FubenAlign::pkey('psd_h', 'claimed'), FubenAlign::today());
        echo '<font color=black>任务完成！</font><br/>';
        echo '<font color=black>你成功清剿了【盘丝洞】(困难)副本！</font><br/>';
        echo '<font color=black>朱紫国声望+10000</font><br/>';
        echo '<font color=black>活跃度+10</font><br/>';
        echo '<font color=black>银两+550000000</font><br/>';
        echo '<font color=black>经验+550000000</font><br/>';
        echo '<font color=black>【活跃度】+10</font><br/>';
        echo '<font color=black>得到〖朱紫丸〗x2</font><br/>';
        echo '<font color=black>得到【盘丝洞宝箱】x1</font><br/>';
        fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return;
    }
    FubenAlign::markPsdStory($wjid);
    echo '<font color=black>【杀掉黑寡妇蛛妖】</font><br/>';
    echo '<font color=black>黑寡妇蛛妖看见你杀掉了她的姐妹，自知肯定也不是你的对手</font><br/>';
    echo '<font color=black>只见黑寡妇蛛妖吃掉其余六只蛛妖，顿时实力大涨~</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'sld_ling') {
    $__mid = FubenAlign::sldEnterLing($wjid);
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAutoAtk::startFight($__mid, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'lhdong_xunluo') {
    echo '<font color=black>什么人？敢到这里来？</font><br/>';
    echo FubenAlign::link('攻击巡逻豹妖', 772, 'lhdong_xunluo_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'lhdong_xunluo_atk') {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAutoAtk::startFight(FubenAlign::LHDONG_XUNLUO_ID, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'bglm_enter' || $__id === 'byd_enter') {
    $__isBglm = ($__id === 'bglm_enter');
    $__mid = $__isBglm ? 90205 : 90206;
    $__dx = $__isBglm ? 46 : 50;
    $__dy = $__isBglm ? 1 : 0;
    $__key = $__isBglm ? 'bglm' : 'byd';
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAlign::gateEnterStart($wjid, $__key, 2, $__dx, $__dy);
    $GLOBALS['gb_force_count'] = 3;
    if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
        FubenAutoAtk::startFight($__mid, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
    }
    $__i = 0;
    while ($__i < 6) {
        FubenAlign::gateEnterOnKill($wjid, $__key, 3);
        $__i++;
    }
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => $__dx, 'y' => $__dy));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = $__dx; $dty = $__dy; $ydtx = $__dx; $ydty = $__dy; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $__dx; $GLOBALS['dty'] = $__dy; $GLOBALS['ydtx'] = $__dx; $GLOBALS['ydty'] = $__dy;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'byd_kanmen' || $__id === 'byd_shoumen') {
    $__who = ($__id === 'byd_kanmen') ? '看门小妖' : '守门小妖';
    echo '<font color=black>' . $__who . '：谁？哪个部分的？出示信物，否则以细作论处！</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'lhd_wuji') {
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => 408, 'y' => 4));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = 408; $dty = 4; $ydtx = 408; $ydty = 4; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = 408; $GLOBALS['dty'] = 4; $GLOBALS['ydtx'] = 408; $GLOBALS['ydty'] = 4;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'yld_yishi') {
    echo '<font color=black>脾气古怪的医师：最讨厌花花草草了。</font><br/>';
    echo '<font color=black>脾气古怪的医师。</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

if ($__id === 'yld_shinyu') {
    echo '<font color=black>一个长的很俊俏的侍女。</font><br/>';
    echo '<font color=black>（17级）装备轻纱长裙，长筒靴</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}


if ($__id === 'ywdt_chechi') {
    echo '<font color=black>【演武斗法图】</font><br/>';
    echo '<font color=black>该副本存在两种挑战模式</font><br/>';
    echo '<font color=black>1.强杀模式：玩家受到各种不良状态直接击败boss，可获得额外奖励。</font><br/>';
    echo '<font color=black>2.破阵模式：玩家可通过破阵降低副本难度以击败boss，完成副本。</font><br/>';
    echo FubenAlign::fubenMarkHtml($wjid, 'ywdt');
    echo FubenAlign::link('激活副本【斗法演武图】（每日）', 772, 'ywdt', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo FubenAlign::link('【返回车迟国】', 772, 'ywdt_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '<font color=black>两种挑战模式可根据玩家自身属性混合选择</font><br/>';
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_leave') {
    // 官方无确认页，直接落到车迟国中心广场 27,0
    fb_warp($wjid, FubenAlign::YWDT_LEAVE_DTX, FubenAlign::YWDT_LEAVE_DTY);
    if (isset($iniFile) && is_object($iniFile)) {
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    }
    $dtx = FubenAlign::YWDT_LEAVE_DTX; $dty = FubenAlign::YWDT_LEAVE_DTY;
    $ydtx = $dtx; $ydty = $dty; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
    $GLOBALS['ydtx'] = $dtx; $GLOBALS['ydty'] = $dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'ywdt_huasheng') {
    echo '<font color=black>花园</font><br/>';
    echo '<font color=black>【卷集画圣】:只有使用斗法演武图，才能进去里面。</font><br/>';
    echo '<font color=black>斗法演武图的使用效果只维持一天</font><br/>';
    echo FubenAlign::link('传送到【演武斗法图】', 772, 'ywdt_teleport', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_teleport') {
    if (!FubenAlign::ywdtBlessed($wjid)) {
        // 官方未记下无祝福点传送的失败页，沿用画圣原文，不另编
        echo '<font color=black>花园</font><br/>';
        echo '<font color=black>【卷集画圣】:只有使用斗法演武图，才能进去里面。</font><br/>';
        echo '<font color=black>斗法演武图的使用效果只维持一天</font><br/>';
        echo FubenAlign::link('传送到【演武斗法图】', 772, 'ywdt_teleport', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '=====================<br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    fb_warp($wjid, FubenAlign::YWDT_DTX, 0);
    if (isset($iniFile) && is_object($iniFile)) {
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    }
    $dtx = FubenAlign::YWDT_DTX; $dty = 0; $ydtx = $dtx; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
    $GLOBALS['ydtx'] = $dtx; $GLOBALS['ydty'] = $dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'ywdt_jingxu') {
    echo '<font color=black>花园</font><br/>';
    echo '<font color=black>静虚道长：这世上还有什么比金钱更有吸引力</font><br/>';
    echo '<font color=blue>【每天】智渊寺之仇</font><br/>';
    echo '<font color=blue>兑换〖兵器入门二〗</font><br/>';
    echo '<font color=blue>兑换〖兵器进阶二〗</font><br/>';
    echo '<font color=blue>兑换〖法术入门二〗</font><br/>';
    echo '<font color=blue>兑换〖法术进阶二〗</font><br/>';
    echo '<font color=black>静虚道长：真看不惯那些秃驴！</font><br/>';
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_yang_info') {
    echo '<font color=black>羊力国师：如今的我，凭着新的修为，确信不败，你要挑战试试吗？</font><br/>';
    echo '<font color=black>【提示：直接往场景【离魂蚀骨水】挑战羊力国师难度稍大，玩家可选择先到场景【离魂龙穴】破阵后获得有效buff再挑战羊力国师】</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if ($__id === 'ywdt_lu_info') {
    echo '<font color=black>鹿力国师：过去的失败，羞愧，现在已境界提升了，不会再败</font><br/>';
    echo '<font color=black>【提示：直接到场景【透甲戮杀地】挑战鹿力国师难度大，玩家可选择先到场景【恶灵深谷】进行破阵获得有效buff再来挑战鹿力国师】</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if ($__id === 'ywdt_hu_info') {
    echo '<font color=black>虎力国师：斗法失败后，我天天训练自己，小娃要来挑战试试吗？</font><br/>';
    echo '<font color=black>【提示：直接到场景【剪刀断头台】挑战虎力国师难度稍高，玩家可选择先到场景【无限剑阵】破阵后获得有效buff再去挑战虎力国师】</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if ($__id === 'ywdt_pozhen_yang') {
    echo '<font color=black>请准备〖妖魔内丹〗×1999再来挑战</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_pozhen_hu') {
    echo '<font color=black>请准备〖妖魔内丹〗x1999再来挑战</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_pozhen_lu') {
    echo '<font color=black>请准备〖妖魔内丹〗x1999再来挑战</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'ywdt_diren' || $__id === 'ywdt_bai') {
    $__nm = ($__id === 'ywdt_diren') ? '地稔根' : '山白芷根';
    FubenAlign::giveNamed($wjid, $__nm, 2, 'fuben', 'fb:ywdt:gather');
    echo '<font color=black>' . $__nm . 'x2</font><br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}

if ($__id === 'ywdt_chest_yang' || $__id === 'ywdt_chest_lu' || $__id === 'ywdt_chest_hu') {
    $__who = str_replace('ywdt_chest_', '', $__id);
    $__open = array(
        'yang' => '你马上打开宝物',
        'lu' => '你立刻打开宝物',
        'hu' => '你赶紧打开宝物',
    );
    $__items = array(
        'yang' => array(array('〖15万法宝经验卷轴〗', 2), array('【1万修炼经验卷轴】', 3)),
        'lu' => array(array('〖15万法宝经验卷轴〗', 2), array('【1万修炼经验卷轴】', 3)),
        'hu' => array(array('〖武器强化珠〗', 3), array('【1万修炼经验卷轴】', 3), array('〖15万法宝经验卷轴〗', 2)),
    );
    $__need = array('yang' => FubenAlign::YWDT_YANG_ID, 'lu' => FubenAlign::YWDT_LU_ID, 'hu' => FubenAlign::YWDT_HU_ID);
    if (!FubenAlign::bossDone($wjid, 'ywdt', $__need[$__who]) || FubenAlign::ywdtChestTaken($wjid, $__who)) {
        echo '<font color=black>没有这个宝物！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    FubenAlign::ywdtMarkChest($wjid, $__who);
    echo '<font color=black>' . $__open[$__who] . '</font><br/>';
    foreach ($__items[$__who] as $__it) {
        FubenAlign::giveNamed($wjid, $__it[0], $__it[1], 'fuben', 'fb:ywdt:chest:' . $__who);
        echo '<font color=black>得到' . $__it[0] . 'x' . $__it[1] . '</font><br/>';
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
    return;
}



if ($__id === 'sssx_furen') {
    echo '<font color=black>【苑亭大宅】</font><br/>';
    echo '<font color=black>老妇人：大院内进山贼了，谁来帮我救救我的三个女儿</font><br/>';
    echo FubenAlign::fubenMarkHtml($wjid, 'sssx');
    echo FubenAlign::link('【副本】四圣试真心（挑战模式）', 772, 'sssx_challenge', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    echo FubenAlign::sssxBangHtml();
    echo '<font color=blue>【副本】四圣试真心（剧情模式）</font><br/>';
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'sssx_challenge') {
    $__r = FubenAlign::activate($wjid, 'sssx');
    if (is_array($__r) && isset($__r[0]) && $__r[0] === 'claimed') {
        foreach ($__r[1] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        echo FubenAlign::plainLink('返回上一级', 772, 'sssx_furen', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__r === 'done') {
        $__row = FubenAlign::inst('sssx');
        echo '<font color=black>' . htmlspecialchars($__row['done_text'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if (is_array($__r) && isset($__r[0]) && $__r[0] === 'error') {
        echo '<font color=black>' . htmlspecialchars($__r[1], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    // 激活成功或进行中再点：官方成功页只有「继续」，点后落到【琴】。进行中再点官方未见，不另编失败页。
    $__row = FubenAlign::inst('sssx');
    echo '<font color=black>' . htmlspecialchars($__row['ok_text'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
    echo FubenAlign::plainLink('继续', 772, 'sssx_go', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    return;
}

if ($__id === 'sssx_go') {
    if (!FubenAlign::active($wjid, 'sssx') && !FubenAlign::claimed($wjid, 'sssx')) {
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    fb_warp($wjid, FubenAlign::SSSX_DTX, 0);
    if (isset($iniFile) && is_object($iniFile)) {
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    }
    $dtx = FubenAlign::SSSX_DTX; $dty = 0; $ydtx = $dtx; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
    $GLOBALS['ydtx'] = $dtx; $GLOBALS['ydty'] = $dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'sssx_leave') {
    if (!FubenAlign::allBossDone($wjid, 'sssx')) {
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    fb_warp($wjid, FubenAlign::SSSX_HUB_DTX, FubenAlign::SSSX_HUB_DTY);
    if (isset($iniFile) && is_object($iniFile)) {
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    }
    $dtx = FubenAlign::SSSX_HUB_DTX; $dty = FubenAlign::SSSX_HUB_DTY;
    $ydtx = $dtx; $ydty = $dty; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
    $GLOBALS['ydtx'] = $dtx; $GLOBALS['ydty'] = $dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}




if ($__id === 'xyg_guard' || $__id === 'xyg_explore' || $__id === 'xyg_exchange' || $__id === 'xyg_herb'
    || $__id === 'xrg_hunter' || $__id === 'xrg_heart' || $__id === 'xrg_exchange'
    || $__id === 'xyd_leave' || $__id === 'xyd_qinglong' || $__id === 'xyd_cliff' || $__id === 'xyd_herb'
    || $__id === 'jmg_leave' || $__id === 'jmg_baizu') {

    if (!function_exists('fb_warp_scene')) {
        function fb_warp_scene($wjid, $dtx, $dty) {
            global $iniFile, $a1, $cmid, $cdid, $clj, $npc;
            fb_warp($wjid, $dtx, $dty);
            if (!isset($iniFile) || !is_object($iniFile)) {
                $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile->updItem('验证信息', array('cmid值' => 2));
            $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
            $GLOBALS['iniFile'] = $iniFile;
            $GLOBALS['dtx'] = (int)$dtx;
            $GLOBALS['dty'] = (int)$dty;
            $GLOBALS['ydtx'] = (int)$dtx;
            $GLOBALS['ydty'] = (int)$dty;
            $GLOBALS['cmdd'] = 2;
            $GLOBALS['npcc'] = 0;
            include 'template/xy002.php';
        }
    }

    if ($__id === 'xyg_herb') {
        $n = (int)PlayerDb::get($wjid, 'fb_xyg_herb', '0');
        $ok = false;
        if ($n < 1 && (FubenAlign::active($wjid, 'xyg') || FubenAlign::claimed($wjid, 'xyg'))) $ok = true;
        if ($n === 1 && FubenAlign::active($wjid, 'xyg2') && !FubenAlign::claimed($wjid, 'xyg2')) $ok = true;
        if ($ok) {
            FubenAlign::giveNamed($wjid, '山白芷根', 2, 'fuben', 'fb:xyg:herb');
            PlayerDb::set($wjid, 'fb_xyg_herb', (string)($n + 1));
            echo '<font color=black>得到山白芷根x2</font><br/>';
        } else {
            echo '<font color=black>山白芷根(2)</font><br/>';
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }

    if ($__id === 'xyg_exchange') {
        $ice = FubenAlign::qtyNamed($wjid, '〖冰之气息〗');
        $fire = FubenAlign::qtyNamed($wjid, '〖火之气息〗');
        echo '<font color=black>你当前拥有' . (int)$ice . '个〖冰之气息〗，' . (int)$fire . '个〖火之气息〗。请输入兑换数量:</font><br/>';
        echo '<font color=blue>提交</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }

    if ($__id === 'xyg_guard' || $__id === 'xyg_explore') {
        if ($__id === 'xyg_guard' && FubenAlign::readyToClaim($wjid, 'xyg2')) {
            $lines = FubenAlign::claim($wjid, 'xyg2');
            foreach ($lines as $__line) {
                echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo FubenAlign::plainLink('返回看门人的灵魂（激活副本）', 772, 'xyg_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (FubenAlign::claimed($wjid, 'xyg') && FubenAlign::active($wjid, 'xyg2') && !FubenAlign::claimed($wjid, 'xyg2') && !FubenAlign::readyToClaim($wjid, 'xyg2') && $__id === 'xyg_guard') {
            $row = FubenAlign::inst('xyg');
            $skip = 3;
            $i = 0;
            foreach ($row['claim_lines'] as $__line) {
                $i++;
                if ($i <= $skip) continue;
                echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo FubenAlign::plainLink('返回看门人的灵魂（激活副本）', 772, 'xyg_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if ($__id === 'xyg_explore') {
            if (FubenAlign::readyToClaim($wjid, 'xyg')) {
                $lines = FubenAlign::claim($wjid, 'xyg');
                foreach ($lines as $__line) {
                    echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                }
                echo FubenAlign::plainLink('返回上一级', 772, 'xyg_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
                FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
                return;
            }
            if (FubenAlign::claimed($wjid, 'xyg2')) {
                $row = FubenAlign::inst('xyg');
                foreach ($row['ok_lines'] as $__line) {
                    echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                }
                FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
                return;
            }
            $r = FubenAlign::activate($wjid, 'xyg');
            $row = FubenAlign::inst('xyg');
            if ($r === 'ok' || $r === 'already' || $r === 'reclick') {
                foreach ($row['ok_lines'] as $__line) {
                    echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
                }
                FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
                return;
            }
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        // 看门人对白：虚弱灵魂 + 探索 + 兑换（第二段进行中不出探索）
        echo '<font color=black>虚弱的灵魂，好像风一吹就会散掉。</font><br/>';
        if (!(FubenAlign::claimed($wjid, 'xyg') && FubenAlign::active($wjid, 'xyg2') && !FubenAlign::claimed($wjid, 'xyg2'))) {
            $mk = 2;
            if (FubenAlign::readyToClaim($wjid, 'xyg') || FubenAlign::claimed($wjid, 'xyg2')) $mk = 1;
            echo FubenAlign::fubenMarkByKind($mk);
            echo FubenAlign::link('【副本】探索雪玉宫', 772, 'xyg_explore', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        echo FubenAlign::link('〖冰火神丹〗（〖冰之气息〗〖火之气息〗）', 772, 'xyg_exchange', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }

    if ($__id === 'xrg_exchange') {
        echo '<font color=black>〖千年冰魂〗x10兑换〖雪人宝箱〗</font><br/>';
        echo '<font color=blue>提交</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }

    if ($__id === 'xrg_heart') {
        if (FubenAlign::readyToClaim($wjid, 'xrg')) {
            $lines = FubenAlign::claim($wjid, 'xrg');
            foreach ($lines as $__line) {
                echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo FubenAlign::plainLink('返回上一级', 772, 'xrg_hunter', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (FubenAlign::claimed($wjid, 'xrg')) {
            echo '<font color=black>穿得比较轻薄的壮汉。</font><br/>';
            echo FubenAlign::fubenMarkByKind(1);
            echo FubenAlign::link('【副本】雪人之心', 772, 'xrg_heart', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo FubenAlign::link('〖千年冰魂〗x10兑换〖雪人宝箱〗', 772, 'xrg_exchange', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '<font color=black>雪人猎手:这雪山上还有一座隐藏的宫殿。</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        $r = FubenAlign::activate($wjid, 'xrg');
        $row = FubenAlign::inst('xrg');
        foreach ($row['ok_lines'] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }

    if ($__id === 'xrg_hunter') {
        echo '<font color=black>穿得比较轻薄的壮汉。</font><br/>';
        $mk = 2;
        if (FubenAlign::readyToClaim($wjid, 'xrg') || FubenAlign::claimed($wjid, 'xrg')) $mk = 1;
        echo FubenAlign::fubenMarkByKind($mk);
        echo FubenAlign::link('【副本】雪人之心', 772, 'xrg_heart', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo FubenAlign::link('〖千年冰魂〗x10兑换〖雪人宝箱〗', 772, 'xrg_exchange', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>雪人猎手:这雪山上还有一座隐藏的宫殿。</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }

    if ($__id === 'xyd_leave') {
        fb_warp_scene($wjid, FubenAlign::XYD_DTX, 0);
        return;
    }
    if ($__id === 'xyd_qinglong') {
        fb_warp_scene($wjid, FubenAlign::QLS_DTX, FubenAlign::gridWide(3, 4));
        return;
    }
    if ($__id === 'xyd_cliff') {
        fb_warp_scene($wjid, FubenAlign::XYD_DTX, 2);
        return;
    }
    if ($__id === 'xyd_herb') {
        $n = (int)PlayerDb::get($wjid, 'fb_xyd_herb', '0');
        if ($n < 1) {
            FubenAlign::giveNamed($wjid, '地稔根', 2, 'fuben', 'fb:xyd:herb');
            PlayerDb::set($wjid, 'fb_xyd_herb', '1');
            echo '<font color=black>得到地稔根x2</font><br/>';
        } else {
            echo '<font color=black>地稔根(2)</font><br/>';
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'jmg_leave') {
        fb_warp_scene($wjid, FubenAlign::JMG_DTX, 0);
        return;
    }
    if ($__id === 'jmg_baizu') {
        fb_warp_scene($wjid, FubenAlign::BZS_DTX, FubenAlign::gridWide(0, 6));
        return;
    }
}

if ($__id === 'jdd_enter') {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAlign::gateEnterStart($wjid, 'jdd', 1, FubenAlign::JDD_DTX, 0);
    if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
        FubenAutoAtk::startFight(FubenAlign::JDD_XUNLUO_ID, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
    }
    FubenAlign::gateEnterOnKill($wjid, 'jdd', 1);
    if (!isset($iniFile) || !is_object($iniFile)) {
        $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
    }
    $iniFile->updItem('地图坐标', array('x' => FubenAlign::JDD_DTX, 'y' => 0));
    $iniFile->updItem('验证信息', array('cmid值' => 2));
    $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
    $dtx = FubenAlign::JDD_DTX; $dty = 0; $ydtx = $dtx; $ydty = 0; $cmdd = 2; $npcc = 0;
    $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
    $GLOBALS['ydtx'] = $dtx; $GLOBALS['ydty'] = $dty;
    $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
    include 'template/xy002.php';
    return;
}

if ($__id === 'jdd_duanwei') {
    echo '<font color=black>短尾牛精:什么人？</font><br/>';
    echo FubenAlign::link('攻击短尾牛精', 772, 'jdd_duanwei_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'jdd_duanwei_atk') {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    FubenAutoAtk::startFight(FubenAlign::JDD_DUANWEI_ID, $wjid);
    if (FubenAutoAtk::fightStarted()) {
        echo FubenAutoAtk::fightHtml();
        return;
    }
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}

if ($__id === 'jdd_shanshen') {
    echo '<font color=black>【金兜山】</font><br/>';
    echo '<font color=black>这位被揍得鼻青脸肿的山神~</font><br/>';
    echo '<font color=blue>兑换带有血迹的求救信(激活困难【金兜洞】副本)</font><br/>';
    echo FubenAlign::sssxBangHtml();
    echo '<font color=blue>〖每日〗帮忙报仇</font><br/>';
    echo '<font color=blue>【点击生效】强制放弃【金兜洞】(困难副本)</font><br/>';
    echo '<font color=black>山神:到这儿当山神真是倒了八辈子霉了~</font><br/>';
    echo '=====================<br/>';
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}



if ($__id === 'slx_mys' || $__id === 'slx_stone' || $__id === 'ly_bell'
    || $__id === 'qfd_leave' || $__id === 'qfd_jing'
    || $__id === 'qfd_rulai' || $__id === 'qfd_rulai_atk'
    || $__id === 'qfd_anantuo' || $__id === 'qfd_anantuo_atk'
    || $__id === 'qfd_mohe' || $__id === 'qfd_mohe_atk'
    || $__id === 'qfd_randeng' || $__id === 'qfd_randeng_atk'
    || $__id === 'qfd_baixiong' || $__id === 'qfd_baixiong_atk') {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    if (!function_exists('fb_warp_scene')) {
        function fb_warp_scene($wjid, $dtx, $dty) {
            if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile = $GLOBALS['iniFile'];
            $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
            $GLOBALS['dtx'] = (int)$dtx;
            $GLOBALS['dty'] = (int)$dty;
        }
    }
    if ($__id === 'slx_mys') {
        FubenAlign::gateEnterStart($wjid, 'slx_mys', 1, FubenAlign::MYS_DTX, FubenAlign::gridWide(8, 10));
        $GLOBALS['gb_force_count'] = 2;
        if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
            FubenAutoAtk::startFight(FubenAlign::SLX_TUJING_ID, $wjid);
            if (FubenAutoAtk::fightStarted()) {
                echo FubenAutoAtk::fightHtml();
                return;
            }
        }
        FubenAlign::gateEnterOnKill($wjid, 'slx_mys', 2);
        fb_warp_scene($wjid, FubenAlign::MYS_DTX, FubenAlign::gridWide(8, 10));
        if (!isset($iniFile) || !is_object($iniFile)) {
            $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
        }
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
        $dtx = FubenAlign::MYS_DTX; $dty = FubenAlign::gridWide(8, 10);
        $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
        $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
        include 'template/xy002.php';
        return;
    }
    if ($__id === 'slx_stone') {
        $GLOBALS['gb_force_count'] = 3;
        FubenAutoAtk::startFight(FubenAlign::SLX_KUANG_ID, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ly_bell') {
        if (FubenAlign::lyBellCount($wjid) >= 3) {
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        if (FubenAlign::qtyNamed($wjid, '〖无字经〗') < 1) {
            echo '<font color=black>你没有〖无字经〗x1！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (!FubenAlign::consumeNamed($wjid, '〖无字经〗', 1, 'fuben', 'fb:ly:bell')) {
            echo '<font color=black>你没有〖无字经〗x1！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        FubenAlign::lyRingBell($wjid);
        echo '<font color=black>┗|｀O′|┛' . "\xC2\xA0" . '嗷~~</font><br/>';
        echo '<font color=black>失去〖无字经〗x1</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'qfd_leave') {
        fb_warp_scene($wjid, FubenAlign::QFD_DTX, 0);
        if (!isset($iniFile) || !is_object($iniFile)) {
            $iniFile = new iniFile('ache/' . $wjid . '/user.ini');
        }
        $iniFile->updItem('验证信息', array('cmid值' => 2));
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
        $dtx = FubenAlign::QFD_DTX; $dty = 0;
        $GLOBALS['dtx'] = $dtx; $GLOBALS['dty'] = $dty;
        $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
        include 'template/xy002.php';
        return;
    }
    if ($__id === 'qfd_jing') {
        if ((int)PlayerDb::get($wjid, 'fb_qfd_jing_at', '0') > 0) {
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        if (FubenAlign::qtyNamed($wjid, '〖无字经〗') < 20) {
            echo '<font color=black>你没有〖无字经〗x20！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (!FubenAlign::consumeNamed($wjid, '〖无字经〗', 20, 'fuben', 'fb:qfd:jing')) {
            echo '<font color=black>你没有〖无字经〗x20！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        PlayerDb::set($wjid, 'fb_qfd_jing_at', (string)time());
        echo '<font color=black>佛陀：感谢你为千佛殿的捐赠，大慧力王佛将会在1分钟后在力王殿对你进行考验（存在一分钟）！</font><br/>';
        echo '<font color=black>失去〖无字经〗x20</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    $qfdTalk = array(
        'qfd_rulai' => array('如来佛祖', '佛界之主，法力高深莫测，掌握着无边佛法和众佛与菩萨，修为乃丈六金身，贵为群佛之首，统领众多佛门弟子，以广大高等的无量佛法传教万佛。', 'qfd_rulai_atk', '攻击如来佛祖', 90308),
        'qfd_anantuo' => array('阿难陀', '佛陀十大弟子之一，天生容貌端正，其身光净如明镜，虽已出家，却屡遭妇女之诱惑，然他志操坚固，终得保全梵行', 'qfd_anantuo_atk', '攻击阿难陀', 90309),
        'qfd_mohe' => array('摩诃迦叶', '佛陀十大弟子之一，为佛陀弟子中最无执着之念者。', 'qfd_mohe_atk', '攻击摩诃迦叶', 90310),
        'qfd_randeng' => array('燃灯古佛', '燃灯古佛是纵三世佛之一的过去佛。', 'qfd_randeng_atk', '攻击燃灯古佛', 90311),
        'qfd_baixiong' => array('白雄尊者', '燃灯上古佛的坐下弟子。', 'qfd_baixiong_atk', '攻击白雄尊者', 90312),
    );
    if (isset($qfdTalk[$__id])) {
        $inf = $qfdTalk[$__id];
        echo '<font color=black>' . $inf[1] . '</font><br/>';
        echo FubenAlign::link($inf[3], 772, $inf[2], $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    $qfdAtk = array(
        'qfd_rulai_atk' => 90308,
        'qfd_anantuo_atk' => 90309,
        'qfd_mohe_atk' => 90310,
        'qfd_randeng_atk' => 90311,
        'qfd_baixiong_atk' => 90312,
    );
    if (isset($qfdAtk[$__id])) {
        FubenAutoAtk::startFight($qfdAtk[$__id], $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
}




if (is_string($__id) && (strpos($__id, 'anku_') === 0 || strpos($__id, 'zdzy_') === 0 || strpos($__id, 'emgc_') === 0)) {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    if (!function_exists('fb_warp_scene')) {
        function fb_warp_scene($wjid, $dtx, $dty) {
            if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile = $GLOBALS['iniFile'];
            $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
            $GLOBALS['dtx'] = (int)$dtx;
            $GLOBALS['dty'] = (int)$dty;
        }
    }
    if (!function_exists('fb_go_scene')) {
        function fb_go_scene($wjid, $dtx, $dty) {
            fb_warp_scene($wjid, $dtx, $dty);
            if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile = $GLOBALS['iniFile'];
            $iniFile->updItem('验证信息', array('cmid值' => 2));
            $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
            $GLOBALS['dtx'] = (int)$dtx; $GLOBALS['dty'] = (int)$dty;
            $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
            include 'template/xy002.php';
        }
    }
    $nbsp = "\xC2\xA0";
    if ($__id === 'anku_lanze') {
        echo '<font color=black>涧口广场</font><br/>';
        echo '<font color=black>记载通晓万物的神兽，被女娲点化为守门灵。</font><br/>';
        echo '<font color=black>羊首龙身，通体青色，双目如日月同辉，角上缠绕青铜锁链</font><br/>';
        echo FubenAlign::fubenMarkByKind(2);
        echo FubenAlign::link('【副本】浊气入侵地脉暗库', 772, 'anku_quest', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>巡逻者·蓝泽：巡查散落在不周山的浊气</font><br/>';
        echo '=====================<br/>';
        echo FubenAlign::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return;
    }
    if ($__id === 'anku_quest') {
        echo '<font color=black>【杀掉被浊气感染的风之护法 被浊气感染的土之护法 被浊气感染的地脉看守者】巡逻者·蓝泽:少侠，我在巡查中，发现地脉暗库已经被浊气入侵了。为了阻止浊气进一步侵蚀，请帮我清理已经浊气感染的人们！</font><br/>';
        echo FubenAlign::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return;
    }
    if ($__id === 'anku_nation') {
        echo '<font color=black>' . FubenAlign::nationText() . '</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'anku_guard') {
        PlayerDb::set($wjid, 'fb_anku_wei_exp', '0');
        $GLOBALS['gb_force_count'] = 2;
        if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
            FubenAutoAtk::startFight(FubenAlign::ANKU_WEI_ID, $wjid);
            if (FubenAutoAtk::fightStarted()) {
                echo FubenAutoAtk::fightHtml();
                return;
            }
        }
        echo '<font color=black>堕落护卫</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'zdzy_qingyang') {
        echo '<font color=black>【白雾森林】(2,1)</font><br/>';
        echo '<font color=black>一袭月白青纹濯毒轻纱长裙，衣料轻薄如雾、通透细腻，贴合窈窕曲线。领口微敞，露出精致纤巧的锁骨与细腻肩颈，腰束一枚碧玉灵纹腰佩，狠狠掐出不盈一握的纤细柳腰。裙摆层叠垂落，侧边开衩雅致，走动时隐约露出修长莹润的双腿，步态轻盈似踏风凌波，不染凡尘。</font><br/>';
        echo FubenAlign::fubenMarkByKind(2);
        echo FubenAlign::link('【副本】濯毒镇渊' . $nbsp . '-' . $nbsp . '九首归寂', 772, 'zdzy_quest', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>灵汐濯毒' . $nbsp . '-青泱：九首毒渊浊气翻涌，相柳残魂复苏，此方天地，恐无宁日了……</font><br/>';
        echo '=====================<br/>';
        echo FubenAlign::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return;
    }
    if ($__id === 'zdzy_quest') {
        echo '<font color=black>【杀掉【相柳-九首怨姬】【幻毒蛇灵】【浊血蛇祭】【骨甲蛇将】】</font><br/>';
        echo '<font color=black>灵汐濯毒-青泱:少侠，你可感知到不周山深处翻涌的毒瘴？上古凶神相柳的残魂凝聚体【相柳-九首怨姬】破封在即，，本是九头蛇身的共工重臣，被大禹斩杀后，怨念与不周山浊气交融千年，化为人首蛇身的女体怨魂。上半身是妖娆女子形态，下半身盘踞着九头巨蛇，一旦让其冲出封印，西牛贺洲生灵尽遭荼毒，取经大道亦会彻底断绝。万年以来，我以自身灵体吸纳毒渊浊气，护佑不周山一方安宁。如今封印日渐松动，相柳九首怨力复苏，毒瘴即将蔓延三界、侵扰西游取经大道。她自身灵力耗损殆尽，无力独自镇压凶神，故而等候有缘少侠，托付剿灭毒渊、重固封印的宿命任务。</font><br/>';
        echo FubenAlign::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return;
    }
    if ($__id === 'zdzy_xiangliu') {
        echo '<font color=black>九首祭坛广场</font><br/>';
        echo '<font color=black>上古凶神相柳的残魂凝聚体，被大禹斩杀后，怨念与不周山浊气交融千年，化为人首蛇身的女体怨魂。上半身肌肤苍白如纸，却在脖颈、锁骨处蔓延着暗青色毒纹，腰肢纤细不盈一握，身着半透的暗黑毒纱长裙，纱料紧贴身形，胸前与腰侧大面积镂空，露出细腻却带着邪气的肌肤。一头墨绿长发如蛇般蜿蜒垂落，发间点缀着细小的蛇鳞饰品，唇色是妖异的暗紫，眼眸竖瞳泛着毒光，眉眼间带着慵懒又残忍的媚意。下半身是九条首尾相连的巨型蛇身。</font><br/>';
        echo FubenAlign::link('攻击【相柳-九首怨姬】', 772, 'zdzy_go_xiangliu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>【相柳-九首怨姬】:浊气~~~的力量真强！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'zdzy_go_xiangliu') {
        if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
            FubenAutoAtk::startFight(FubenAlign::ZDZY_XIANGLIU_ID, $wjid);
            if (FubenAutoAtk::fightStarted()) {
                echo FubenAutoAtk::fightHtml();
                return;
            }
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'zdzy_leave') {
        fb_go_scene($wjid, FubenAlign::ZDZY_DTX, 0);
        return;
    }
    // 当前坐标：优先读 user.ini（模板里 $dtx/$dty 不一定是全局），再退回全局
    $__emIni = (isset($iniFile) && is_object($iniFile)) ? $iniFile : ((isset($GLOBALS['iniFile']) && is_object($GLOBALS['iniFile'])) ? $GLOBALS['iniFile'] : null);
    $__emDtx = ($__emIni && $__emIni->getItem('地图坐标', 'x') !== null && $__emIni->getItem('地图坐标', 'x') !== '') ? (int)$__emIni->getItem('地图坐标', 'x') : (isset($GLOBALS['dtx']) ? (int)$GLOBALS['dtx'] : 0);
    $__emDty = ($__emIni && $__emIni->getItem('地图坐标', 'y') !== null && $__emIni->getItem('地图坐标', 'y') !== '') ? (int)$__emIni->getItem('地图坐标', 'y') : (isset($GLOBALS['dty']) ? (int)$GLOBALS['dty'] : 0);
    if ($__id === 'emgc_guide') {
        echo '<font color=black>恶魔广场出现时间如下：</font><br/>';
        echo '<font color=black>每日时间：上午10:00～10:36，下午14:00～14:36，晚上20:00～20:36，凌时00:00～00:36</font><br/>';
        echo '<font color=black>此为恶魔广场出现时间。</font><br/>';
        echo '<font color=black>在此感谢广大玩家的支持！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'emgc_admin') {
        FubenAlign::emgcAdminHtml($wjid, $a1, $cmid, $cdid, $clj, $npc);
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if (strpos($__id, 'emgc_ex_') === 0) {
        $key = (string)substr($__id, strlen('emgc_ex_'));
        FubenAlign::emgcExchangeHtml($wjid, $key, $a1, $cmid, $cdid, $clj, $npc);
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if (strpos($__id, 'emgc_do_') === 0) {
        $rest = (string)substr($__id, strlen('emgc_do_'));
        $pos = strrpos($rest, '_');
        if ($pos === false) {
            echo '<font color=black>参数不对！</font><br/>';
            FubenAlign::emgcAdminHtml($wjid, $a1, $cmid, $cdid, $clj, $npc);
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        $key = substr($rest, 0, $pos);
        $n = (int)substr($rest, $pos + 1);
        $r = FubenAlign::emgcDoExchange($wjid, $key, $n);
        if (!empty($r['ok'])) {
            echo '<font color=black>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        } else {
            echo '<font color=red>' . htmlspecialchars($r['msg'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
        FubenAlign::emgcExchangeHtml($wjid, $key, $a1, $cmid, $cdid, $clj, $npc);
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if (strpos($__id, 'emgc_enter_') === 0) {
        $lv = (int)substr($__id, strlen('emgc_enter_'));
        $chk = FubenAlign::emgcEnterCheck($wjid, $lv);
        if (!$chk[0]) {
            echo '<font color=red>' . htmlspecialchars($chk[1], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            FubenAlign::emgcAdminHtml($wjid, $a1, $cmid, $cdid, $clj, $npc);
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        PlayerDb::set($wjid, 'fb_emgc_lv', (string)$lv);
        // 135 以上进门第一页按实测可能直接开战（见 FubenAlign::emgcHighFight）
        PlayerDb::set($wjid, 'fb_emgc_entered', $lv >= 135 ? '1' : '0');
        PlayerDb::set($wjid, 'fb_emgc_chain', '0');
        $dty = FubenAlign::emgcEnterDty($wjid);
        fb_go_scene($wjid, FubenAlign::EMGC_DTX, $dty);
        return;
    }
    if ($__id === 'emgc_leave') {
        $dtx = $__emDtx;
        $dty = $__emDty;
        if ($dtx === FubenAlign::EMGC_DTX) {
            FubenAlign::emgcRemember($wjid, $dty);
        }
        fb_go_scene($wjid, 70, 2);
        return;
    }
    if ($__id === 'emgc_yanfu') {
        if (FubenAlign::giveNamed($wjid, '盐肤木根', 2, 'fuben', 'emgc_yanfu')) {
            echo '<font color=black>得到盐肤木根x2</font><br/>';
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if (strpos($__id, 'emgc_atk_') === 0) {
        $mid = (int)substr($__id, strlen('emgc_atk_'));
        $names = array(
            90344 => '万年苍狼怪',
            90345 => '【万年苍狼王】',
            90346 => '万年花斑虎怪',
            90347 => '【万年花斑虎王】',
            90348 => '万年长鹿精',
            90349 => '【万年疯熊精】',
            90350 => '万年山妖',
            90351 => '十万年羚羊怪',
            90352 => '【十万年羚羊怪】',
        );
        $nm = isset($names[$mid]) ? $names[$mid] : '怪物';
        $atk = isset($_GET['emgcok']) ? 1 : 0;
        $emLv = FubenAlign::emgcLv($wjid);
        if (!isset($names[$mid]) || !FubenAlign::emgcPileHere($wjid, $__emDtx, $__emDty, $mid)) {
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        // 确认页；再点攻击才打
        if (!isset($GLOBALS['emgc_confirm_ok'])) {
            echo '<font color=black>' . FubenAlign::emgcTitle($emLv > 0 ? $emLv : 115) . '</font><br/>';
            if ($mid === FubenAlign::EMGC_LU_ID) {
                echo '<font color=black>万年长鹿精：你想干嘛</font><br/>';
            }
            echo FubenAlign::link('攻击' . $nm, 772, 'emgc_go_' . $mid, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            if ($mid === FubenAlign::EMGC_HU_KING_ID) {
                echo '<font color=black>【万年花斑虎王】：你对力量一无所知</font><br/>';
            }
            echo '=====================<br/>';
            echo FubenAlign::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            return;
        }
    }
    if (strpos($__id, 'emgc_go_') === 0) {
        $mid = (int)substr($__id, strlen('emgc_go_'));
        // 只打本格站桩里有的；出现时段外站桩清空，不再开战
        if (!FubenAlign::emgcPileHere($wjid, $__emDtx, $__emDty, $mid)) {
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
            FubenAutoAtk::startFight($mid, $wjid);
            if (FubenAutoAtk::fightStarted()) {
                echo FubenAutoAtk::fightHtml();
                return;
            }
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
}

if (is_string($__id) && (strpos($__id, 'cbd_') === 0 || strpos($__id, 'plzz_') === 0 || strpos($__id, 'smgd_') === 0 || strpos($__id, 'ylgc_') === 0 || $__id === 'gsw_enter' || $__id === 'gsw_water' || strpos($__id, 'lingzhi_') === 0)) {
    require_once __DIR__ . '/../../lib/FubenAutoAtk.php';
    if (!function_exists('fb_warp_scene')) {
        function fb_warp_scene($wjid, $dtx, $dty) {
            if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile = $GLOBALS['iniFile'];
            $iniFile->updItem('地图坐标', array('x' => (int)$dtx, 'y' => (int)$dty));
            $GLOBALS['dtx'] = (int)$dtx;
            $GLOBALS['dty'] = (int)$dty;
        }
    }
    if (!function_exists('fb_go_scene')) {
        function fb_go_scene($wjid, $dtx, $dty) {
            fb_warp_scene($wjid, $dtx, $dty);
            if (!isset($GLOBALS['iniFile']) || !is_object($GLOBALS['iniFile'])) {
                $GLOBALS['iniFile'] = new iniFile('ache/' . $wjid . '/user.ini');
            }
            $iniFile = $GLOBALS['iniFile'];
            $iniFile->updItem('验证信息', array('cmid值' => 2));
            $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
            $GLOBALS['dtx'] = (int)$dtx; $GLOBALS['dty'] = (int)$dty;
            $GLOBALS['cmdd'] = 2; $GLOBALS['npcc'] = 0; $GLOBALS['iniFile'] = $iniFile;
            include 'template/xy002.php';
        }
    }
    if ($__id === 'cbd_boat') {
        fb_go_scene($wjid, FubenAlign::CBD_DTX, FubenAlign::gridWide(3, 3));
        return;
    }
    if ($__id === 'cbd_gate') {
        fb_go_scene($wjid, FubenAlign::CBD_DTX, 0);
        return;
    }
    if ($__id === 'cbd_ruoshui') {
        fb_go_scene($wjid, FubenAlign::RSH_DTX, FubenAlign::gridWide(6, 0));
        return;
    }
    if ($__id === 'plzz_leave') {
        fb_go_scene($wjid, FubenAlign::PLZZ_DTX, 0);
        return;
    }
    if ($__id === 'smgd_leave') {
        fb_go_scene($wjid, FubenAlign::SMGD_DTX, 0);
        return;
    }
    if ($__id === 'ylgc_enter') {
        fb_go_scene($wjid, FubenAlign::YLGC_DTX, 0);
        return;
    }
    if ($__id === 'ylgc_back') {
        fb_go_scene($wjid, FubenAlign::SSSJ_DTX, 0);
        return;
    }
    if ($__id === 'gsw_enter') {
        FubenAlign::gateEnterStart($wjid, 'gsw', 1, FubenAlign::GSW_DTX, FubenAlign::gridWide(3, 2));
        if (class_exists('FubenAutoAtk') && method_exists('FubenAutoAtk', 'startFight')) {
            echo '<font color=black>一阵浓雾袭来~</font><br/>';
            echo '<font color=black>幻雾刺客将你带离了刚刚的地点，并向你发动攻击！</font><br/>';
            FubenAutoAtk::startFight(FubenAlign::YLGC_HUANWU_ID, $wjid);
            if (FubenAutoAtk::fightStarted()) {
                echo FubenAutoAtk::fightHtml();
                return;
            }
        }
        FubenAlign::gateEnterOnKill($wjid, 'gsw', 1);
        fb_go_scene($wjid, FubenAlign::GSW_DTX, FubenAlign::gridWide(3, 2));
        return;
    }
    if ($__id === 'plzz_taiyi') {
        echo '<font color=black>盘龙镇柱·衔烛之渊</font><br/>';
        echo '<font color=black>天尊高坐九色莲花座上，百亿瑞光之中。</font><br/>';
        echo FubenAlign::fubenMarkByKind(2);
        echo FubenAlign::link('【副本】盘龙镇柱·衔烛之渊', 772, 'plzz_quest', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>太乙救苦天尊：小仙卿，这下面就是盘龙镇柱·衔烛之渊。</font><br/>';
        echo '=====================<br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'plzz_quest') {
        FubenAlign::forceActivate($wjid, 'plzz');
        PlayerDb::set($wjid, 'fb_plzz_accept', '1');
        echo '<font color=black>【压制衔烛之龙·堕世形态】</font><br/>';
        echo '<font color=black>太乙救苦天尊??:小仙卿，可知那盘龙镇柱本是撑天脊骨？昔年共工撞断不周山，柱沉地渊，吾坐骑九灵元圣为镇时空裂隙，化出分身衔烛火守千年……而今浊气泄露，分身遭混沌侵蚀，烛龙堕世，吼声彻九泉，若放任必引三界倾覆，请少侠前往盘龙镇柱·衔烛之渊深处压制衔烛之龙·堕世形态！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'smgd_guard') {
        $mk = FubenAlign::bossDone($wjid, 'smgd', FubenAlign::SMGD_SHOUJIANG_ID) ? 2 : 1;
        echo '<font color=black>神秘的上古墓地</font><br/>';
        echo '<font color=black>天帝派来专门看守刑天尸体的守卫。</font><br/>';
        echo FubenAlign::fubenMarkByKind($mk);
        echo FubenAlign::link('【副本】异动的上古墓地', 772, 'smgd_quest', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>太乙救苦天尊：小仙卿，这下面就是盘龙镇柱·衔烛之渊。</font><br/>';
        echo '=====================<br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'smgd_quest') {
        FubenAlign::forceActivate($wjid, 'smgd');
        if (!FubenAlign::claimed($wjid, 'smgd')) {
            $lines = FubenAlign::forceGrant($wjid, 'smgd');
            foreach ($lines as $line) {
                echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo FubenAlign::plainLink('返回上一级', 772, 'smgd_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        echo '<font color=black>【副本】异动的墓地</font><br/>';
        echo '<font color=black>天帝的看守:自数万年前天帝成功斩杀刑天后，刑天把胸前两个乳头化为一双眼睛，并将肚脐当成嘴巴，一手执斧一手拿盾，不停挥舞。天帝为了防止再次出现这种问题，于是把他的手脚都斩断，然后分别埋葬。而这墓地之中就埋葬的刑天的左手，可是前段时间浊气爆发，墓地中的守将也被浊气感染了，再不干预恐怕刑天的左手也会被浊气侵蚀，那时候必然生灵涂炭。少侠，你拜托你趁早前往墓地深处，打击以下刑天的左手，防止他被浊气感染。对了开门需要的乾坤钥匙，可以在蓬莱仙岛兑换。</font><br/>';
        $sj = FubenAlign::bossDone($wjid, 'smgd', FubenAlign::SMGD_SHOUJIANG_ID) ? 1 : 0;
        echo '<font color=black>【刑天的左手】x1,已完成x0;【被浊气侵蚀的墓地守将】x1,已完成x' . $sj . ';</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'smgd_door') {
        if (!FubenAlign::bossDone($wjid, 'smgd', FubenAlign::SMGD_SHOUJIANG_ID)) {
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        if (FubenAlign::qtyNamed($wjid, '〖乾坤钥匙〗') < 1) {
            echo '<font color=black>你没有〖乾坤钥匙〗x1！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (!FubenAlign::consumeNamed($wjid, '〖乾坤钥匙〗', 1, 'fuben', 'fb:smgd:door')) {
            echo '<font color=black>你没有〖乾坤钥匙〗x1！</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        echo '<font color=black>失去〖乾坤钥匙〗x1</font><br/>';
        fb_go_scene($wjid, FubenAlign::SMGD_DTX, 7);
        return;
    }
    if ($__id === 'ylgc_tree') {
        $dailyMk = ((int)PlayerDb::get($wjid, 'fb_ylgc_heiyi', '0') > 0) ? 2 : 1;
        $fbMk = 1;
        echo '<font color=black>湿山秘境</font><br/>';
        echo '<font color=black>不知道到底他的身躯到底有多大，只是能感受到它经历了无尽的岁月。</font><br/>';
        echo FubenAlign::link('奖励兑换', 772, 'ylgc_shop', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo FubenAlign::fubenMarkByKind($dailyMk);
        echo FubenAlign::link('【每日】被盗的精气', 772, 'ylgc_daily', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo FubenAlign::fubenMarkByKind($fbMk);
        echo FubenAlign::link('【副本】永灵族的秘密加工厂', 772, 'ylgc_quest', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>上古树神：少侠，我都忘记了我有多少子孙了。</font><br/>';
        echo '=====================<br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_quest') {
        FubenAlign::forceActivate($wjid, 'ylgc');
        if (FubenAlign::readyToClaim($wjid, 'ylgc')) {
            $lines = FubenAlign::claim($wjid, 'ylgc');
            foreach ($lines as $line) {
                echo '<font color=black>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo FubenAlign::plainLink('返回上一级', 772, 'ylgc_tree', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        if (FubenAlign::claimed($wjid, 'ylgc')) {
            echo '<font color=black>今天已经领取过了</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
            return;
        }
        $k = (int)PlayerDb::get($wjid, 'fb_ylgc_kuang', '0');
        echo '<font color=black>【击杀永灵族加工技师】</font><br/>';
        echo '<font color=black>上古树神：少侠，你知道吗，在古树迷雾幻境里面发现了永灵族的一个秘密加工厂，这对不周山稳定可能构成威胁，麻烦少侠你去解决掉他们吧。</font><br/>';
        echo '<font color=black>(永灵族加工技术 需要先击杀：永灵族矿工' . $k . '/3)</font><br/>';
        $js = FubenAlign::bossDone($wjid, 'ylgc', FubenAlign::YLGC_JISHI_ID) ? 1 : 0;
        echo '<font color=black>【永灵族加工技师】x1,已完成x' . $js . ';</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_daily') {
        $n = (int)PlayerDb::get($wjid, 'fb_ylgc_heiyi', '0');
        echo '<font color=black>【消灭浊气黑衣贼x4】</font><br/>';
        echo '<font color=black>上古树神：少侠，前几日不知道从哪儿来了一些浊气，趁我不注意偷走了我的一些精气碎片，少侠能否追上这些贼人，免得的我精气落入坏人之手。</font><br/>';
        echo '<font color=black>（不周山遗迹全区域随机出现）</font><br/>';
        echo '<font color=black>浊气黑衣贼x4,已完成x' . $n . ';</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_shop') {
        echo '<font color=black>这里可以使用古树精气（碎片）兑换道具</font><br/>';
        echo '<font color=blue>〖古树精华〗（血）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（冰防）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（火防）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（雷防）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（雷攻）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（火攻）（古树精华（碎片）x25）</font><br/>';
        echo '<font color=blue>〖古树精华〗（冰攻）（古树精华（碎片）x25）</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'gsw_water') {
        $need = array('豆蔻仙子的精气', '茉莉仙子的精气', '月季仙子的精气', '荷花仙子的精气');
        $ok = true;
        foreach ($need as $nm) {
            if (FubenAlign::qtyNamed($wjid, $nm) < 1) {
                echo '<font color=black>你没有' . $nm . 'x1！</font><br/>';
                $ok = false;
                break;
            }
        }
        if ($ok) {
            $day = PlayerDb::get($wjid, 'fb_gsw_pick_day', '');
            if ($day !== FubenAlign::today()) {
                PlayerDb::set($wjid, 'fb_gsw_pick_day', FubenAlign::today());
                PlayerDb::set($wjid, 'fb_gsw_pick', '0');
            }
            $n = (int)PlayerDb::get($wjid, 'fb_gsw_pick', '0');
            if ($n >= 3) {
                echo '<font color=black>今天采摘果实次数：3/3</font><br/>';
            } else {
                $lost = true;
                foreach ($need as $nm) {
                    if (!FubenAlign::consumeNamed($wjid, $nm, 1, 'fuben', 'fb:gsw:water')) $lost = false;
                }
                if ($lost) {
                    FubenAlign::giveNamed($wjid, '【琅玕神树的果实】', 1, 'fuben', 'fb:gsw:water');
                    $n++;
                    PlayerDb::set($wjid, 'fb_gsw_pick', (string)$n);
                    echo '<font color=black>失去豆蔻仙子的精气x1</font><br/>';
                    echo '<font color=black>失去茉莉仙子的精气x1</font><br/>';
                    echo '<font color=black>失去月季仙子的精气x1</font><br/>';
                    echo '<font color=black>失去荷花仙子的精气x1</font><br/>';
                    echo '<font color=black>得到【琅玕神树的果实】x1</font><br/>';
                }
            }
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
    if ($__id === 'ylgc_sentry') {
        echo '<font color=black>大厅</font><br/>';
        echo '<font color=black>永灵族的哨兵。</font><br/>';
        echo FubenAlign::link('攻击永灵族哨兵', 772, 'ylgc_sentry_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>永灵族哨兵：禁止进入！</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_sentry_atk') {
        FubenAutoAtk::startFight(FubenAlign::YLGC_SHAOBING_ID, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_miner') {
        echo '<font color=black>大矿洞</font><br/>';
        echo '<font color=black>一个在辛苦挖矿的永灵族矿工。</font><br/>';
        echo FubenAlign::link('攻击永灵族矿工', 772, 'ylgc_miner_atk', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        echo '<font color=black>永灵族矿工：挖挖挖~~累死了~~</font><br/>';
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if ($__id === 'ylgc_miner_atk') {
        FubenAutoAtk::startFight(FubenAlign::YLGC_KUANGGONG_ID, $wjid);
        if (FubenAutoAtk::fightStarted()) {
            echo FubenAutoAtk::fightHtml();
            return;
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
    if (strpos($__id, 'lingzhi_') === 0) {
        $room = substr($__id, 8);
        $n = FubenAlign::lingzhiPick($wjid, $room);
        if ($n > 0) {
            echo '<font color=black>得到【紫色灵芝】x1</font><br/>';
            echo '<font color=black>你采到了一个【紫色灵芝】，运气好极了~</font><br/>';
            echo '<font color=black>每日可采集：' . $n . '/10</font><br/>';
            FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
            return;
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        return;
    }
}


$row = FubenAlign::inst($__id);
if (!$row) {
    echo '<font color=black>没有这个副本！</font><br/>';
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
}

$__r = FubenAlign::activate($wjid, $__id);
if (is_array($__r) && isset($__r[0]) && $__r[0] === 'claimed') {
    foreach ($__r[1] as $__line) {
        echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    }
} elseif ($__r === 'reclick') {
    if (!empty($row['reclick_lines']) && is_array($row['reclick_lines'])) {
        foreach ($row['reclick_lines'] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    } else {
        ljl_echo_ok($row);
    }
    fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
    return;
} elseif (is_array($__r) && isset($__r[0]) && $__r[0] === 'ok_cost') {
    if (!empty($row['ok_lines']) && is_array($row['ok_lines'])) {
        ljl_echo_ok($row);
    } else {
        $ok = $__r[1];
        foreach (explode(' / ', $ok) as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
    if (!empty($__r[2])) {
        foreach ($__r[2] as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
} elseif (is_array($__r) && isset($__r[0]) && $__r[0] === 'error') {
    echo '<font color=black>' . htmlspecialchars($__r[1], ENT_QUOTES, 'UTF-8') . '</font><br/>';
} elseif ($__r === 'already') {
    if (!empty($row['already_use_ok'])) {
        ljl_echo_ok($row);
    } else {
        $__already = isset($row['already_text']) ? $row['already_text'] : '';
        foreach (explode(' / ', $__already) as $__line) {
            echo '<font color=black>' . htmlspecialchars($__line, ENT_QUOTES, 'UTF-8') . '</font><br/>';
        }
    }
    if (!empty($row['already_only_game'])) {
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
} elseif ($__r === 'done') {
    echo '<font color=black>' . htmlspecialchars($row['done_text'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
    if (!empty($row['done_only_game'])) {
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
} else {
    ljl_echo_ok($row);
    if (!empty($row['ok_only_game']) && $__r === 'ok') {
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
        return;
    }
}
if (is_array($__r) && isset($__r[0]) && $__r[0] === 'claimed' && !empty($row['claim_parent'])) {
    echo FubenAlign::plainLink('返回上一级', 772, $row['claim_parent'], $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}
if ((!is_array($__r) || $__r === 'ok' || (isset($__r[0]) && $__r[0] !== 'claimed' && $__r[0] !== 'error' && $__r[0] !== 'ok_cost')) && !empty($row['ok_parent']) && $__r !== 'already' && $__r !== 'done') {
    echo FubenAlign::plainLink('返回上一级', 772, $row['ok_parent'], $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}
fb_back($wjid, $a1, $cmid, $cdid, $clj, $npc);
?>
