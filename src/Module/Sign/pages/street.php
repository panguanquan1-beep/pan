<?php

/**
 * 0351 功能分发。活跃度领取走 SignInService，其余仍由 StreetFeat 处理。
 */
$ininalock = $wjid . '_lock' . '.txt';
include './State/zsini.php';
if ($zsspd == 1) {
    $arg = isset($npcc) ? (string) $npcc : '';
    if (str_starts_with($arg, 'dtfd_')) {
        $jie = \Hxxy\Module\Dongtian\DongtianStore::kai()->dian((int) $wjid, $arg);
        if ($jie['qu'] === 'scene') {
            include './State/jsini.php';
            include './State/user_ini.php';
            $iniFile->updItem('最后页面id', ['页面id' => 2, 'npcid' => 0]);
            include './Page/xy002.php';

            return;
        }
        $wen = $jie['wen'];
        $lian = new \Hxxy\View\Lian();
        include dirname(__DIR__, 2) . '/Dongtian/views/note.php';
        include \Hxxy\Config\AppConfig::playRoot() . '/Page/fhgame.php';
        include './State/jsini.php';

        return;
    }
    if (str_starts_with($arg, 'fuli_claim_')) {
        $jie = \Hxxy\Module\Sign\SignInService::kai()->lingHuo((int) $wjid, (int) substr($arg, 11));
        $lian = new \Hxxy\View\Lian();
        $huiEwai = '&&act=active';
        include dirname(__DIR__) . '/views/sign_result.php';
        include \Hxxy\Config\AppConfig::playRoot() . '/Page/fhgame.php';
        include './State/jsini.php';

        return;
    }
    $__ret = StreetFeat::dispatch($arg, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    if ($__ret === 'scene') {
        include './State/jsini.php';
        include './State/user_ini.php';
        $iniFile->updItem('最后页面id', ['页面id' => 2, 'npcid' => 0]);
        include './Page/xy002.php';

        return;
    }
    if (is_array($__ret) && !empty($__ret['fight'])) {
        if (!empty($__ret['lost'])) {
            echo $__ret['lost'];
        }
        include './State/jsini.php';
        $npcc = (int) $__ret['fight'];
        include './State/user_ini.php';
        $iniFile->updItem('最后页面id', ['页面id' => 7]);
        include './Page/xy010.php';

        return;
    }
    include \Hxxy\Config\AppConfig::playRoot() . '/Page/fhgame.php';
    include './State/jsini.php';
}
