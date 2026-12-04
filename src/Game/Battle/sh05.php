<?php

if (!empty($GLOBALS['__skillYiKou'])) {
    $kcmp = 0;
    return;
}

include_once("./Battle/combat/DamageCalculator.php");
$__mpSkillId = 0;
if (isset($jnidd) && (int)$jnidd > 0) {
    $__mpSkillId = (int)$jnidd;
} elseif (isset($jnid) && (int)$jnid > 0) {
    $__mpSkillId = (int)$jnid;
}
$__mpCfg = combat_official_skill($__mpSkillId);
if ($__mpCfg && isset($__mpCfg['mp'])) {
    $kcmp = $__mpCfg['mp'];
}

?>
