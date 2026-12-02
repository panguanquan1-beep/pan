<?php
/**
 * 0351 功能分发：福利传送/领取、任务接交、洞天、试炼、银庄等。
 * PHP 5.6。
 */
require_once __DIR__ . '/../../lib/StreetFeat.php';

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    $arg = isset($npcc) ? (string)$npcc : '';
    $__ret = StreetFeat::dispatch($arg, $wjid, $a1, $cmid, $cdid, $clj, $npc);
    if ($__ret === 'scene') {
        // 重要：释放 763 页持有的玩家锁后，再载入会自行加锁的 xy002。
        // 把最后页面写成 2，避免场景链接着完后点怪时仍按 763 开战、怪物编号写成 0。
        include("./ini/jsini.php");
        include("./ini/user_ini.php");
        $iniFile->updItem('最后页面id', array('页面id' => 2, 'npcid' => 0));
        include("./template/xy002.php");
        return;
    }
    if (is_array($__ret) && !empty($__ret['fight'])) {
        // 召唤开战：先释放 763 锁，把最后页面写成可初始化战斗的 7，再载入 xy010。
        if (!empty($__ret['lost'])) {
            echo $__ret['lost'];
        }
        include("./ini/jsini.php");
        $npcc = (int)$__ret['fight'];
        include("./ini/user_ini.php");
        $iniFile->updItem('最后页面id', array('页面id' => 7));
        include("./template/xy010.php");
        return;
    }
    include("fhgame.php");
    include("./ini/jsini.php");
}
?>
