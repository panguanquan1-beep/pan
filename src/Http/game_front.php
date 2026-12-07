<?php

/**
 * 游戏页门闩。由 public/xy.php 在全局作用域引入，旧模板里的 $wjid、$iniFile 才能写回去。
 * 先验证会话，再决定恢复已显示的页面、短暂等待，或执行当前命令单中的一条命令。
 */

use Hxxy\Config\AppConfig;
use Hxxy\Http\Clock;
use Hxxy\Http\GameNavigation;
use Hxxy\Http\LinkBook;
use Hxxy\Http\PageRouter;

chdir(AppConfig::playRoot());

if (!function_exists('xy_go_login')) {
    function xy_go_login($reason)
    {
        $url = 'login.php';
        if ($reason !== '') {
            $url .= '?r=' . rawurlencode($reason);
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            header('Location: ' . $url);
            exit;
        }
        header('Content-type: text/html; charset=utf-8');
        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        echo '<meta http-equiv="refresh" content="0;url=' . $safe . '" />';
        echo '<a href="' . $safe . '">重新登录</a>';
        exit;
    }
}

if (!function_exists('xy_write_cmd_links')) {
    function xy_write_cmd_links($iniFile, $a4, $a5, $cdid, $clj, $npc)
    {
        LinkBook::write($iniFile, (int) $a4, (int) $a5, (array) $cdid, (array) $clj, (array) $npc);
        return true;
    }
}

ini_set('display_errors', '1');
error_reporting(E_ALL);
// PHP 5 里这些是 Notice，旧入口用 E_ALL & ~E_NOTICE 藏起来。PHP 8 升成 Warning 后会铺满页面。
if (!function_exists('xy_quiet_legacy_notice')) {
    function xy_quiet_legacy_notice(int $severity, string $message): bool
    {
        if ($severity !== E_WARNING && $severity !== E_NOTICE && $severity !== E_DEPRECATED) {
            return false;
        }
        $prefixes = [
            'Undefined variable',
            'Undefined array key',
            'Undefined index',
            'Undefined offset',
            'Undefined property',
            'Trying to access array offset',
            'Attempt to read property',
            'Attempt to modify property',
            'Trying to get property',
        ];
        foreach ($prefixes as $prefix) {
            if (strncmp($message, $prefix, strlen($prefix)) === 0) {
                return true;
            }
        }
        return false;
    }
}
set_error_handler('xy_quiet_legacy_notice');
ob_start();
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>幻想西游</title>
<link rel="shortcut icon" href="pic/ico/favicon.ico"/>
</head>
<body>
<div style='display:block;word-break:break-all;word-wrap:break-word;'>
<style>
html,body{margin:0;padding:0;}
body{padding:15px 2px 2px 15px;font-size:16px;line-height:1.2;-webkit-text-size-adjust:100%;text-size-adjust:100%;}
#search{ width:235px; height:32px; border-radius:10px; margin-top:5px; margin-bottom:5px; border:1px solid#ccc; background-color:transparent; transition:border-color ease-in-out .15s,box-shadow ease-in-out .15s; }
#search1{ width:82px; height:38px; background:#0086DB; border:0; border-radius:10px; margin-top:5px; color:white; font-size:16px; cursor:pointer; }
input:focus{ border-color:#66AFE9!important; outline:0; box-shadow:inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgba(102,175,233,0.6); }
::-webkit-input-placeholder{ text-indent:20px; font-size:16px; }
::-moz-input-placeholder{ text-indent:20px; font-size:16px; }
</style>
<?php
error_reporting(E_ALL & ~E_NOTICE);

$__aq = AppConfig::playRoot() . '/aqbf.php';
if (is_file($__aq)) {
    include $__aq;
}

$ip1 = $_SERVER['REMOTE_ADDR'] ?? '';
$ip2 = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
$inina = $ip1 . '.ini';
$path = './ip';
$file = $path . '/' . $inina;
if (!DbIniStore::fileExists($file)) {
    DbIniStore::filePutContents($file, $ip1);
}

$a1 = '';
$a2 = '';
$cmd = '';
$uid = '';
$a1 = is_string($_GET['sid'] ?? null) ? $_GET['sid'] : '';
$cmd = is_string($_GET['cmd'] ?? null) ? $_GET['cmd'] : '';
\Hxxy\Http\LoginController::kai();
$wjid = \Hxxy\Http\LoginController::juesehao();
if (!\Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
    xy_go_login('请重新登录');
}
header('Cache-Control: private, no-cache');
header_remove('Pragma');
$cdid = [];
$clj = [];
$npc = [];

$__online = AppConfig::playRoot() . '/Front/player_online.php';
if (is_file($__online)) {
    require_once $__online;
}

$inina = 'user.ini';
$path = 'ache/' . $wjid;
$file = $path . '/' . $inina;
if (DbIniStore::fileExists($file)) {
    include 'Runtime/iniclass.php';
    include './Item/funk1.php';
    $__userPath = 'ache/' . $wjid . '/user.ini';
    $iniFile = new iniFile($__userPath);
    $user = $iniFile->getCategory('验证信息');
    if ($a1 === '' || !hash_equals((string)($user['玩家游戏码'] ?? ''), $a1)) {
        xy_go_login('登录失效，请重新登录');
    }
    $yy = @mktime((int)($user['时'] ?? 0), (int)($user['分'] ?? 0), (int)($user['秒'] ?? 0),
        (int)($user['月'] ?? 0), (int)($user['日'] ?? 0), (int)($user['年'] ?? 0));
    if (!$yy || !Clock::sessionAlive(time() - $yy)) {
        Party::dropDueToOffline((int)$wjid);
        xy_go_login('登录超时，请重新登录');
    }

    $dcid = (int)($user['dcmid值'] ?? 0);
    $__backGame = ($_GET['backgame'] ?? '') === '1';
    $__resume = ($_GET['resume'] ?? '') === '1';
    $__enter = !$__resume && !$__backGame && GameNavigation::isEntry($cmd, $a1, $dcid);
    $cmdd = ($__resume || $__backGame) ? 0 : GameNavigation::linkedPage($iniFile, $cmd, (int)($user['xcmid值'] ?? 0), $dcid);
    $__resumeUrl = GameNavigation::resumeUrl((int)$wjid, $a1);
    $__lastClick = (float)(new iniFile('ache/' . $wjid . '/sjyz.ini'))->getItem('毫秒时间', '时间');
    $__now = microtime(true);
    $__until = GameNavigation::waitUntil($a1, $__now, $__lastClick, $__resume || $__enter || $__backGame);
    if ($__until > $__now) {
        ob_end_clean();
        echo GameNavigation::waitPage($__resumeUrl, $__until - $__now);
        return;
    }

    $__lastPage = (int)($user['cmid值'] ?? 1);
    if ($__backGame) {
        $cmdd = 2;
        $npcc = 0;
    } elseif ($__enter) {
        \Hxxy\Auth\PlayerBootstrap::kai()->ensure((int)$wjid);
        $__name = (new iniFile('ache/' . $wjid . '/zt.ini'))->getItem('玩家信息', '玩家名字');
        $cmdd = trim((string)$__name) !== '' ? 1 : 2;
        $npcc = 0;
    } elseif ($cmdd > 0 && $cmdd !== 334) {
        $npcc = $iniFile->getItem('超链接npc值', $cmd);
    } else {
        $__saved = GameNavigation::restore($a1, $dcid);
        if ($__saved !== null) {
            ob_end_clean();
            echo $__saved;
            return;
        }
        // 更新前的旧存档没有快照，只恢复战斗或场景，丢弃旧请求的操作参数。
        $_GET = ['uid' => (string)$wjid, 'sid' => $a1];
        $_POST = [];
        $_REQUEST = $_GET;
        include_once './Battle/battle_return.php';
        $__fallback = br_target();
        $cmdd = $__fallback['page'];
        $npcc = $__fallback['npc'];
        if ($cmdd === 10) $__lastPage = 10;
    }

    $iniFile = new iniFile($__userPath);
    $iniFile->updItem('最后页面id', [
        '页面id' => $__lastPage, '上次npcid' => $iniFile->getItem('最后页面id', 'npcid') ?? 0, 'npcid' => $npcc,
    ]);
    $iniFile->updItem('验证信息', [
        'cmid值' => $cmdd, '年' => date('Y'), '月' => date('m'), '日' => date('d'),
        '时' => date('H'), '分' => date('i'), '秒' => date('s'),
    ]);
    $a4 = $cmid = $dcid + 1;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;

    if ($cmdd === 298 && (string)$iniFile->getItem('开局', '完成') !== '1'
        && trim((string)(new iniFile('ache/' . $wjid . '/zt.ini'))->getItem('玩家信息', '玩家名字')) !== '') {
        $cmdd = 295;
        $npcc = (int)$iniFile->getItem('开局', '下一步') ?: 2;
        $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
        $iniFile->updItem('最后页面id', ['npcid' => $npcc]);
    }
    $bugstime1 = (int)($__now * 10000);
    $bugx = $iniFile->getItem('地图坐标', 'x');
    $bugy = $iniFile->getItem('地图坐标', 'y');
    $bugym = $iniFile->getItem('最后页面id', '页面id');
    $clj[] = '';
    $cdid[] = '';
    $npc[] = '';

    if (isset($wjid) && isset($a1) && \Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
        if (GongnengSet::needVerify((int) $wjid, $a1)) {
            $__qklAllow = false;
            $__cmdd = (int) $cmdd;
            if ($__cmdd === 750) {
                $__qk = is_string($npcc) ? (string) $npcc : '';
                if ($__qk === 'qkl_v' || $__qk === 'logout') {
                    $__qklAllow = true;
                }
            }
            if (in_array($__cmdd, PageRouter::LOCK_ALLOW, true)) {
                $__qklAllow = true;
            }
            if (!$__qklAllow) {
                $cmdd = 750;
                $npcc = 'qkl_v';
            }
        }
    }

    if (isset($wjid) && \Hxxy\Player\IdService::isValidPlayerId((int) $wjid) && isset($cmdd)) {
        $__pkOpp = PkBattle::shouldPull((int) $wjid, (int) $cmdd);
        if ($__pkOpp > 0) {
            $cmdd = 522;
            $npcc = '0_' . $__pkOpp;
            $GLOBALS['__pkPullIn'] = 1;
        } elseif (PkBattle::shouldLeaveBattle((int) $wjid, (int) $cmdd, isset($npcc) ? $npcc : 0)) {
            $cmdd = 2;
            $npcc = 0;
            $GLOBALS['__pkLeaveBattle'] = 1;
            echo '<font color=black>战斗已经结束</font><br/>';
        }
    }

    if (isset($wjid, $cmdd) && (int) $cmdd === 2 && \Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
        try {
            foreach (\Hxxy\Module\Menpai\Gate::buQi((int) $wjid) as $__armLine) {
                echo '<font color=black>' . htmlspecialchars((string) $__armLine, ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
        } catch (Throwable $e) {
            error_log('menpai arm: ' . $e->getMessage());
        }
    }

    $route = PageRouter::resolve((int) $cmdd);
    if ($route['action'] === 'missing') {
        echo "<h2 style='color:red;'>拦截：找不到对应的页面模块(xy0X.php)！</h2><br>";
        echo '当前的页面ID(cmdd)是: ' . $cmdd . '<br>';
        exit;
    }
    $__formPage = (int)$cmdd;
    $__formNpc = $npcc;
    $__formQuery = $_GET;
    $__navSid = $a1;
    $__navPlayer = (int)$wjid;
    $__pageThrew = null;
    $__ordinaryFinish = false;
    $__pageBufferLevel = ob_get_level();
    $__closePage = "</div>\n</body>\n</html>";
    // 部分旧战斗页在写好新命令后直接 exit；它们显示的结算页也应能恢复。
    register_shutdown_function(static function () use (&$__ordinaryFinish, $__pageBufferLevel, $__userPath, $dcid, $__navSid, $__resumeUrl, $__closePage) {
        if ($__ordinaryFinish || ob_get_level() !== $__pageBufferLevel || http_response_code() >= 300) return;
        if (in_array(error_get_last()['type'] ?? 0, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) return;
        $last = (int)(new iniFile($__userPath))->getItem('验证信息', 'dcmid值');
        if ($last <= $dcid || !DbIniStore::flushAll()) return;
        $tail = GameNavigation::historyScript($__navSid, $last, $__resumeUrl) . $__closePage;
        GameNavigation::remember($__navSid, $last, (string)ob_get_contents() . $tail);
        echo $tail;
    });
    if ($route['action'] === 'house_off') {
        echo '<font color="red">房屋系统正在重构，旧住宅、官宅及家具功能已全部停用。</font><br/>';
        echo '<font color="black">后续将通过新的数据库系统重新开放。</font><br/>';
        echo "<a href='xy.php?uid=" . (int) $wjid . "&&cmd=" . (int) $cmid . "&&sid=" . htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8') . "'><font color='blue'>返回游戏</font></a><br/>";
    } elseif ($route['action'] === 'activity_off') {
        echo '<font color="red">' . \Hxxy\Module\Activity\Closed::WEN . '</font><br/>';
        echo "<a href='xy.php?uid=" . (int) $wjid . "&&cmd=" . (int) $cmid . "&&sid=" . htmlspecialchars((string) $a1, ENT_QUOTES, 'UTF-8') . "'><font color='blue'>返回游戏</font></a><br/>";
    } elseif (DbIniStore::isFile($route['template'])) {
        try {
            include $route['template'];
        } catch (Throwable $e) {
            // 页面中途中断时也要把已经画出来的链接写回去。
            $__pageThrew = $e;
        }
    }
    $__ordinaryFinish = true;

    if ($__pageThrew === null && ob_get_level() === $__pageBufferLevel) {
        include_once './Front/helpers.php';
        $__prepared = GameNavigation::bindSelfPosts((string)ob_get_contents(), static function () use ($__formPage, $__formNpc, $__formQuery, $__navPlayer, $__navSid) {
            $query = array_diff_key($__formQuery, array_flip(['cmd', 'uid', 'sid', 'resume', 'hlt']));
            return 'xy.php?' . http_build_query([
                'uid' => $__navPlayer, 'cmd' => cmd_link($__formPage, $__formNpc), 'sid' => $__navSid,
            ] + $query);
        });
        ob_clean();
        echo $__prepared;
    }

    $path = 'ache/' . $wjid;
    $ininame = $path . '/user.ini';
    $iniFile = new iniFile($ininame);
    $a5 = $cmid;
    $iniFile->addCategory('验证信息', ['xcmid值' => $a4, 'dcmid值' => $a5]);
    $iniFile->updItem('验证信息', ['xcmid值' => $a4, 'dcmid值' => $a5]);
    xy_write_cmd_links($iniFile, $a4, $a5, $cdid, $clj, $npc);
    if ($__pageThrew instanceof Throwable) {
        throw $__pageThrew;
    }

    $time = microtime(true);
    include './State/sjyz_ini.php';
    $iniFile->updItem('毫秒时间', ['时间' => $time]);

    if ((int) $wjid === \Hxxy\Player\IdService::START_PLAYER_ID) {
        $ininame = 'ache/' . $wjid . '/user.ini';
        $iniFile = new iniFile($ininame);
        $yymid = $iniFile->getItem('最后页面id', '页面id');
        $symid = $iniFile->getItem('验证信息', 'cmid值');
        echo '<font color=red>----------调试信息-----------</font><br>';
        echo '<font color=black>上次页面ID：' . $yymid . '</font><br>';
        echo '<font color=black>本次页面ID：' . $symid . '</font><br>';
        echo '<font color=red>----------调试信息-----------</font><br>';
    }

    $__flushed = DbIniStore::flushAll();
    $__xyHtml = (string)ob_get_clean();
    if (function_exists('xy_filter_offline_player_links')) {
        $__xyHtml = xy_filter_offline_player_links($__xyHtml, $cdid, $clj, $npc);
    }
    $__xyHtml .= GameNavigation::historyScript($__navSid, (int)$a5, $__resumeUrl) . $__closePage;
    if ($__flushed) GameNavigation::remember($__navSid, (int)$a5, $__xyHtml);
    echo $__xyHtml;
} else {
    xy_go_login('请重新登录');
}
