<?php

declare(strict_types=1);

namespace Hxxy\Module\Sign;

use Hxxy\View\Lian;

/** 福利中心。旧的 307 只打开这里。 */
final class FuliPage
{
    public static function xian(string $ye = '', bool $congDaShi = false): void
    {
        $wan = (int) ($GLOBALS['wjid'] ?? 0);
        if (\FubenAlign::qlInZone($wan)) {
            echo '本区域禁用该功能！<br/>';
            global $a1, $cmid, $cdid, $clj, $npc;
            \FubenAlign::echoBack($wan, $a1, $cmid, $cdid, $clj, $npc, 0);

            return;
        }
        $deng = (int) \QuestDb::level($wan);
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
                'jing' => (int) $dang['jing'],
                'yin' => (int) $dang['yin'],
                'yi' => in_array($id, $shu['ling'], true),
            ];
        }
        $ruYi = ['kai' => false, 'sheng' => ''];
        $ruYi['kai'] = \FuliActive::hasRuyi($wan);
        $ruYi['sheng'] = \FuliActive::ruyiLeftText($wan);
        if ($shu['ming'] === '') {
            $shu['ming'] = \FuliActive::playerName($wan);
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
