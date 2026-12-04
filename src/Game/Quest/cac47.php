<?php
// 天牢：显示当前罪恶点（即角色恶名值）。善果成熟/摘取已取消。
include("./State/zt_ini.php");
$emz = $iniFile->getItem('玩家信息', '恶名值');
if ($emz === '' || $emz === null) {
    $emz = 0;
}
$emz = (int)$emz;
echo "<font color=red>罪恶点：" . $emz . "</font>" . "<br>";
