<?php

/**
 * 游戏页门闩。由 public/xy.php 在全局作用域引入，旧模板里的 $wjid、$iniFile 才能写回去。
 * 顺序与 fqxy/xy.php 一致：维护窗、访问记录、会话、点太快、账号、sid、30 分钟、
 * 非法刷新、乾坤锁、PK，然后按页号打开旧模板。
 */

use Hxxy\Config\AppConfig;
use Hxxy\Http\Clock;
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
$a1 = $_GET['sid'] ?? '';
$cmd = $_GET['cmd'] ?? '';
\Hxxy\Http\LoginController::kai();
$wjid = \Hxxy\Http\LoginController::juesehao();
if (!\Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
    xy_go_login('请重新登录');
}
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
if (!DbIniStore::fileExists($file)) {
    $initData = "[验证信息]\r\nuid = " . $wjid . "\r\n玩家游戏码 = " . $a1
        . "\r\n年 = " . date('Y') . "\r\n月 = " . date('m') . "\r\n日 = " . date('d')
        . "\r\n时 = " . date('H') . "\r\n分 = " . date('i') . "\r\n秒 = " . date('s')
        . "\r\ncmid值 = 1\r\n";
    DbIniStore::filePutContents($file, $initData);
}

if (DbIniStore::fileExists($file)) {
    $stime1 = microtime(true);
    include 'Runtime/iniclass.php';
    include './State/sjyz_ini.php';
    $stime2 = $iniFile->getItem('毫秒时间', '时间');
    if (!is_numeric($stime2)) {
        $stime2 = '0';
    }
    include './Item/funk1.php';
    $stime1 = calc((string) $stime1, '1000', 'mul');
    $stime2 = calc((string) $stime2, '1000', 'mul');
    $stime3 = calc((string) $stime1, (string) $stime2, 'sub');

    $__noticeClick = (isset($_GET['skip_notice']) && (string) $_GET['skip_notice'] === '1')
        || (isset($_GET['temp_skip']) && (string) $_GET['temp_skip'] === '1');
    if (!$__noticeClick && $cmd !== '' && \Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
        include './State/user_ini.php';
        $__noticeClj = (int) $iniFile->getItem('超链接值', $cmd);
        if ($__noticeClj === 766 || $__noticeClj === 767) {
            $__noticeClick = true;
        }
    }

    if ($stime3 > 100 || $__noticeClick) {
        $stime = microtime(true);
        if (\Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
            include './State/user_ini.php';
            $ininame = 'ache/' . $wjid . '/user.ini';
            $iniFile = new iniFile($ininame);

            $cljid = $iniFile->getItem('验证信息', 'cmid值');
            $__lastNpc = $iniFile->getItem('最后页面id', 'npcid');
            if ($__lastNpc === null || $__lastNpc === '') {
                $__lastNpc = 0;
            }
            $iniFile->updItem('最后页面id', ['页面id' => $cljid, '上次npcid' => $__lastNpc]);

            if ($cljid == 0) {
                $cljid = 1;
                $iniFile->updItem('验证信息', ['cmid值' => $cljid]);
            } else {
                $cljid = $iniFile->getItem('超链接值', $cmd);
                if ($cljid == '') {
                    $cljid = $iniFile->getItem('最后页面id', '页面id');
                    if ($cljid == 3 || $cljid == 4 || $cljid == 5 || $cljid == 6) {
                        $cljid = 2;
                        $iniFile->updItem('验证信息', ['cmid值' => $cljid]);
                    }
                    $npcc = $iniFile->getItem('最后页面id', 'npcid');
                } else {
                    $iniFile->updItem('验证信息', ['cmid值' => $cljid]);
                    $npcc = $iniFile->getItem('超链接npc值', $cmd);
                    $iniFile->updItem('最后页面id', ['npcid' => $npcc]);
                }
            }

            $user = $iniFile->getCategory('验证信息');
            $xyid = $user['uid'] ?? '';
            $tzm = $user['玩家游戏码'] ?? '';
            $b1 = $user['年'] ?? '';
            $b2 = $user['月'] ?? '';
            $b3 = $user['日'] ?? '';
            $b4 = $user['时'] ?? '';
            $b5 = $user['分'] ?? '';
            $b6 = $user['秒'] ?? '';
            $cid = $user['cmid值'] ?? 0;
            $xcid = $user['xcmid值'] ?? 0;
            $dcid = $user['dcmid值'] ?? 0;
            if ($cid == 0) {
                $cid = 1;
            }
            $a4 = $dcid + 1;
            $cmid = $dcid + 1;
            $cdid[] = $cmid;
            $clj[] = 2;
            $npc[] = 0;
        } else {
            xy_go_login('账号异常，请重新登录');
        }

        if (($cmd == 1 || $cmd === '1') && \Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
            \Hxxy\Auth\PlayerBootstrap::kai()->ensure((int) $wjid);
        }
        if (($cmd == 1 || $cmd === '1') && $a1 != '' && $tzm != $a1) {
            $iniFile->updItem('验证信息', ['玩家游戏码' => $a1]);
            $tzm = $a1;
        }
        if ($tzm != $a1) {
            xy_go_login('登录失效，请重新登录');
        }

        $xx = time();
        $yy = @mktime((int) $b4, (int) $b5, (int) $b6, (int) $b2, (int) $b3, (int) $b1);
        $xxx = $yy ? ($xx - $yy) : 999999999;
        if (!Clock::sessionAlive((int) $xxx)) {
            if (\Hxxy\Player\IdService::isValidPlayerId((int) $wjid)) {
                Party::dropDueToOffline((int) $wjid);
            }
            xy_go_login('登录超时，请重新登录');
        }

        if (($cmd >= $xcid && $cmd <= $dcid) || $cmd == 1 || (int) $cid === 766 || (int) $cid === 767) {
            $cmdd = $cid;
            $iniFile->updItem('验证信息', [
                '年' => date('Y') * 1,
                '月' => date('m') * 1,
                '日' => date('d') * 1,
                '时' => date('H') * 1,
                '分' => date('i') * 1,
                '秒' => date('s') * 1,
            ]);
        } else {
            $yymid = $iniFile->getItem('最后页面id', '页面id');
            $__noticeDate = $iniFile->getItem('每日公告', '日期');
            if ((string) $__noticeDate !== date('Y-m-d')) {
                $cmdd = 766;
                $iniFile->updItem('验证信息', ['cmid值' => 766]);
            } elseif (PageRouter::inRefreshWhitelist((int) $yymid)) {
                $cmdd = $iniFile->getItem('最后页面id', '页面id');
                $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
            } else {
                $__mpShow = ((int) $iniFile->getItem('门派选择', '显示中') === 1);
                if (!$__mpShow) {
                    $__dtxMp = (int) $iniFile->getItem('地图坐标', 'x');
                    $__userIniMp = $iniFile;
                    include './State/zt_ini.php';
                    $__mpv = $iniFile->getItem('玩家信息', '门派');
                    $__lvm = (int) $iniFile->getItem('玩家信息', '等级');
                    $iniFile = $__userIniMp;
                    if (\Hxxy\Module\Menpai\Gate::isChangan($__dtxMp) && !\Hxxy\Module\Menpai\Gate::hasMenpai((int) $__mpv) && $__lvm >= \Hxxy\Module\Menpai\Gate::MIN_LEVEL) {
                        $__mpShow = true;
                    }
                }
                if ($__mpShow) {
                    $cmdd = 2;
                    $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
                } else {
                    $__storyNext = (int) $iniFile->getItem('开局', '下一步');
                    $__storyDone = (string) $iniFile->getItem('开局', '完成');
                    if ($__storyNext > 0 && $__storyDone !== '1') {
                        $cmdd = 295;
                        $npcc = $__storyNext;
                        $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
                        $iniFile->updItem('最后页面id', ['页面id' => $cmdd, 'npcid' => $__storyNext]);
                    } else {
                        include './State/zt_ini.php';
                        $jcmz = $iniFile->getItem('玩家信息', '玩家名字');
                        if ($jcmz == '') {
                            $cmdd = 298;
                        } else {
                            $cmdd = 334;
                        }
                        $__userIniMp = isset($__userIniMp) ? $__userIniMp : new iniFile('ache/' . $wjid . '/user.ini');
                        $iniFile = $__userIniMp;
                        $iniFile->updItem('验证信息', ['cmid值' => $cmdd]);
                    }
                }
            }
        }

        if ((string) $cmd === '1') {
            $__ztFile = AppConfig::fqxyRoot() . '/ache/' . (int) $wjid . '/zt.ini';
            $__ztData = DbIniStore::isFile($__ztFile) ? @DbIniStore::parseIniFile($__ztFile, true, INI_SCANNER_RAW) : false;
            $__playerName = (is_array($__ztData) && isset($__ztData['玩家信息']['玩家名字']))
                ? trim((string) $__ztData['玩家信息']['玩家名字'])
                : '';
            if ($__playerName !== '') {
                $cmdd = 1;
                $npcc = 0;
                $iniFile->updItem('验证信息', ['cmid值' => 1]);
                $iniFile->updItem('最后页面id', ['页面id' => 1, 'npcid' => 0]);
            }
        }

        include './State/user_ini.php';
        if ((string) $iniFile->getItem('开局', '完成') !== '1' && ((int) $cmdd === 334 || (int) $cmdd === 298)) {
            $__named = false;
            $__ztNow = new iniFile('ache/' . (int) $wjid . '/zt.ini');
            $__named = trim((string) $__ztNow->getItem('玩家信息', '玩家名字')) !== '';
            if ($__named || (int) $cmdd === 334) {
                $__storyNext = (int) $iniFile->getItem('开局', '下一步');
                $cmdd = 295;
                $npcc = $__storyNext > 0 ? $__storyNext : 2;
                $iniFile->updItem('验证信息', ['cmid值' => 295]);
                $iniFile->updItem('最后页面id', ['页面id' => 295, 'npcid' => $npcc]);
            }
        }
        $bugstime1 = calc($stime1, '10', 'mul');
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

        $route = PageRouter::resolve((int) $cmdd);
        if ($route['action'] === 'missing') {
            echo "<h2 style='color:red;'>拦截：找不到对应的页面模块(xy0X.php)！</h2><br>";
            echo '当前的页面ID(cmdd)是: ' . $cmdd . '<br>';
            exit;
        }
        $__pageThrew = null;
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
                // 页面中途中断时也要把已经画出来的链接写回去，否则下一次点击会被判非法刷新。
                $__pageThrew = $e;
            }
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
        $etime = microtime(true);
        $total = substr((string) ($etime - $stime), 0, 5) * 1000;
    } else {
        include './State/user_ini.php';
        $iniFile->updItem('验证信息', ['cmid值' => 2]);
        include 'shuax.php';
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
} else {
    xy_go_login('请重新登录');
}

if (class_exists('DbIniStore', false)) {
    DbIniStore::flushAll();
}
if (function_exists('xy_filter_offline_player_links') && ob_get_level() > 0) {
    $__xyHtml = ob_get_clean();
    $__xyHtml = xy_filter_offline_player_links(
        $__xyHtml,
        isset($cdid) ? $cdid : [],
        isset($clj) ? $clj : [],
        isset($npc) ? $npc : []
    );
    echo $__xyHtml;
}
?>
</div>
</body>
</html>
