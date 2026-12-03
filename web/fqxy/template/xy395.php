<?php
// 被打死不再展示「马上复活」页：自动解除死亡状态并回到场景
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    include_once("./wj/pk_official.php");
    require_once dirname(__FILE__) . '/../../lib/PkBattle.php';
    $__loseId = !empty($GLOBALS['__pkLoser']) ? (int)$GLOBALS['__pkLoser'] : (int)$wjid;
    $__winId = !empty($GLOBALS['__pkWinner']) ? (int)$GLOBALS['__pkWinner'] : (isset($ckid) ? (int)$ckid : 0);
    PkBattle::endFight($__loseId, $__winId);
    include("template/xy002.php");
} else {
}
include("./ini/jsini.php");
?>
