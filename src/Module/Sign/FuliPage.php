<?php

declare(strict_types=1);

namespace Hxxy\Module\Sign;

use Hxxy\Config\AppConfig;
use Hxxy\View\Lian;

/** 福利中心。旧的 307 只打开这里。 */
final class FuliPage
{
    public static function xian(string $ye = '', bool $congDaShi = false): void
    {
        $wan = (int) ($GLOBALS['wjid'] ?? 0);
        $gen = AppConfig::legacyRoot();
        $qu = $gen . '/lib/FubenAlign.php';
        if (is_file($qu)) {
            require_once $qu;
        }
        if (class_exists(\FubenAlign::class, false) && \FubenAlign::qlInZone($wan)) {
            echo '本区域禁用该功能！<br/>';
            global $a1, $cmid, $cdid, $clj, $npc;
            \FubenAlign::echoBack($wan, $a1, $cmid, $cdid, $clj, $npc, 0);

            return;
        }
        $ren = $gen . '/lib/QuestDb.php';
        if (is_file($ren)) {
            require_once $ren;
        }
        $deng = class_exists(\QuestDb::class, false) ? (int) \QuestDb::level($wan) : 0;
        $lian = new Lian();
        $ye = $ye !== '' ? $ye : (string) ($_GET['act'] ?? 'active');
        if (!in_array($ye, ['active', 'sign', 'privilege', 'promo'], true)) {
            $ye = 'active';
        }
        $shu = SignInService::kai()->mian($wan);
        $shu['men'] = $deng >= 25;
        $shu['ming'] = self::ming($wan);
        $shu['jin'] = date('Y-m-d');
        $shu['dang'] = [];
        foreach (SignInService::HUO_DIAN as $dian) {
            $shu['dang'][] = ['dian' => $dian, 'yi' => in_array($dian, $shu['huoLing'], true)];
        }
        $shu['lei'] = [];
        foreach (SignInService::LEI as $id => $dang) {
            $shu['lei'][] = [
                'id' => $id,
                'wen' => $dang['wen'],
                'yi' => in_array($id, $shu['ling'], true),
            ];
        }
        $fu = $gen . '/lib/FuliActive.php';
        if (is_file($fu)) {
            require_once $fu;
        }
        $ruYi = ['kai' => false, 'sheng' => ''];
        if (class_exists(\FuliActive::class, false)) {
            $ruYi['kai'] = \FuliActive::hasRuyi($wan);
            $ruYi['sheng'] = \FuliActive::ruyiLeftText($wan);
            if ($shu['ming'] === '') {
                $shu['ming'] = \FuliActive::playerName($wan);
            }
        }
        if ($shu['ming'] === '') {
            $shu['ming'] = '少侠';
        }
        include __DIR__ . '/views/fuli.php';
    }

    private static function ming(int $wan): string
    {
        $wen = 'ache/' . $wan . '/zt.ini';
        if (!class_exists(\iniFile::class, false) || !class_exists(\DbIniStore::class, false) || !\DbIniStore::fileExists($wen)) {
            return '';
        }
        $ming = (string) (new \iniFile($wen))->getItem('玩家信息', '玩家名字');

        return $ming !== '' && $ming !== '123' ? $ming : '';
    }
}
