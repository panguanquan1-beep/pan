<?php
// 被打死不再展示「马上复活」页：自动解除死亡状态并回到场景
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    include_once("./Battle/pk_official.php");
    class_exists('PkBattle');
    $__loseId = !empty($GLOBALS['__pkLoser']) ? (int)$GLOBALS['__pkLoser'] : (int)$wjid;
    $__winId = !empty($GLOBALS['__pkWinner']) ? (int)$GLOBALS['__pkWinner'] : (isset($ckid) ? (int)$ckid : 0);
    PkBattle::endFight($__loseId, $__winId);
    include("Page/xy002.php");
} else {
}
include("./State/jsini.php");
?>
