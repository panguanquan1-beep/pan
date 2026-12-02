<?php

declare(strict_types=1);

namespace Hxxy\Auth;

use Hxxy\Config\AppConfig;
use Hxxy\Http\Clock;

/**
 * 选区之后的进游戏。账号行不存在就回登录，不再插入默认口令。
 * 进区成功后，游戏会话里的「玩家验证」仍改成玩家号，和旧 yxCurl 一样。
 */
final class EnterService
{
    public static function enter(int $wjid, string $pass, string $zone): void
    {
        if ($wjid <= 10000000 || $pass === '' || $zone === '') {
            self::redirect('login.php');
        }
        $credential = AccountService::readCredential($wjid, $pass);
        if (!$credential['ok']) {
            self::redirect('login.php?r=' . rawurlencode('请重新登录'));
        }
        $realUid = $wjid >= 10000000 ? $wjid - 10000000 : $wjid;
        if (!AccountService::accountExists($realUid)) {
            self::redirect('login.php?r=' . rawurlencode('请重新登录'));
        }

        require_once AppConfig::legacyRoot() . '/lib/PlayerInit.php';
        \PlayerInit::ensure($wjid);

        $year = (int) date('Y');
        $month = (int) date('m');
        $day = (int) date('d');
        $hour = (int) date('H');
        $minute = (int) date('i');
        $second = (int) date('s');
        $file = AppConfig::fqxyRoot() . '/ache/' . $wjid . '/user.ini';
        $sid = '';
        if (\DbIniStore::fileExists($file)) {
            $ini = new \iniFile($file);
            $old = $ini->getCategory('验证信息');
            $oldSid = isset($old['玩家游戏码']) ? (string) $old['玩家游戏码'] : '';
            $elapsed = Clock::coarseSeconds($year, $month, $day, $hour, $minute, $second)
                - Clock::coarseSeconds(
                    (int) ($old['年'] ?? 0),
                    (int) ($old['月'] ?? 0),
                    (int) ($old['日'] ?? 0),
                    (int) ($old['时'] ?? 0),
                    (int) ($old['分'] ?? 0),
                    (int) ($old['秒'] ?? 0)
                );
            if ($oldSid !== '' && Clock::reuseSid($elapsed)) {
                $sid = $oldSid;
            }
        }
        if ($sid === '') {
            $sid = 'AUTO_SID_' . random_int(10000, 99999);
        }

        $existed = \DbIniStore::fileExists($file);
        if (!$existed) {
            $text = "[验证信息]\r\n"
                . 'uid = ' . $wjid . "\r\n"
                . '玩家id = ' . $wjid . "\r\n"
                . '玩家验证 = ' . $wjid . "\r\n"
                . '玩家游戏码 = ' . $sid . "\r\n"
                . '年 = ' . $year . "\r\n"
                . '月 = ' . $month . "\r\n"
                . '日 = ' . $day . "\r\n"
                . '时 = ' . $hour . "\r\n"
                . '分 = ' . $minute . "\r\n"
                . '秒 = ' . $second . "\r\n"
                . "cmid值 = 1\r\nxcmid值 = 1\r\ndcmid值 = 1\r\n"
                . "[最后页面id]\r\n页面id = 1\r\n"
                . "[地图坐标]\r\nx = 0\r\ny = 0\r\n";
            \DbIniStore::filePutContents($file, $text);
        } else {
            $ini = new \iniFile($file);
            $ini->updItem('验证信息', [
                'uid' => $wjid,
                '玩家id' => $wjid,
                '玩家验证' => $wjid,
                '玩家游戏码' => $sid,
                '年' => $year,
                '月' => $month,
                '日' => $day,
                '时' => $hour,
                '分' => $minute,
                '秒' => $second,
            ]);
        }

        require_once AppConfig::legacyRoot() . '/lib/GuardToken.php';
        \GuardToken::clearOnLogin($wjid, $sid);
        \GuardToken::deliverVipGift($wjid);
        \DbIniStore::flushAll();

        $target = 'xy.php?uid=' . rawurlencode((string) $wjid) . '&cmd=1&sid=' . rawurlencode($sid);
        self::redirect($target);
    }

    private static function redirect(string $url): never
    {
        if (!headers_sent()) {
            header('Location: ' . $url);
            exit;
        }
        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        echo '<meta http-equiv="refresh" content="0;url=' . $safe . '" />';
        echo '<a href="' . $safe . '">进入游戏</a>';
        exit;
    }
}
