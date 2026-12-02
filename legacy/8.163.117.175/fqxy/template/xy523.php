<?php

include_once("./wj/pk_official.php");
require_once dirname(__FILE__) . '/../../lib/PkBattle.php';

$__lifeGain = 0;
if (!empty($GLOBALS['__pkLifeGain'])) {
    $__lifeGain = (int)$GLOBALS['__pkLifeGain'];
} elseif (!empty($GLOBALS['__lifesteal_total'])) {
    $__lifeGain = (int)$GLOBALS['__lifesteal_total'];
}
if ($__lifeGain > 0) {
    echo "生命+" . $__lifeGain . "<br/>";
}
$__winName = isset($GLOBALS['__pkWinName']) ? $GLOBALS['__pkWinName'] : (isset($nmz) ? $nmz : '');
$__selfName = isset($GLOBALS['__pkWinSelf']) ? $GLOBALS['__pkWinSelf'] : (isset($omz) ? $omz : '');
if (empty($GLOBALS['__pkActionLine']) && $__selfName !== '' && $__winName !== '') {
    $__sk = isset($__pkSkillForLine) ? $__pkSkillForLine : '';
    $__jn = isset($__pkUsedJnid) ? (int)$__pkUsedJnid : (isset($jnid) ? (int)$jnid : 0);
    $GLOBALS['__pkActionLine'] = pk_official_action_line($__selfName, $__winName, $__sk, $__jn);
}
if (!empty($GLOBALS['__pkActionLine'])) {
    echo $GLOBALS['__pkActionLine'] . "<br/>";
}
if ($__winName !== '') {
    echo "你将" . $__winName . "打死了，你赢了这场战斗<br/>";
} else {
    echo "你赢了这场战斗<br/>";
}
$__winId = isset($GLOBALS['__pkWinner']) ? (int)$GLOBALS['__pkWinner'] : (isset($wjid1) ? (int)$wjid1 : (isset($wjid) ? (int)$wjid : 0));
$__loseId = isset($GLOBALS['__pkLoser']) ? (int)$GLOBALS['__pkLoser'] : (isset($ckid) ? (int)$ckid : 0);
$__gain = PkBattle::stealSilver($__loseId, $__winId);
if ($__gain !== 0 && $__gain !== '0' && $__gain !== '') {
    echo "银两+" . $__gain . "<br/>";
}
PkBattle::endFight($__winId, $__loseId);
require_once __DIR__ . '/../../lib/CountrySystem.php';
$__warPvpMsg = CountrySystem::warOnPlayerKill($__winId, $__loseId);
if ($__warPvpMsg !== '') echo $__warPvpMsg . "<br/>";

$cmid=$cmid+1;
$cdid[]=$cmid;
$clj[]=2;
$npc[]=0;
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>返回游戏</a>"."<br/>";

?>
