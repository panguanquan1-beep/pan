<?php
// PK 中使用捕捉：对玩家无效，显示官方「捕捉失败！」后回到 PK 页

$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {
    include_once("./Battle/pk_official.php");

    include("./State/zt_ini.php");
    $__atk = $iniFile->getItem('玩家信息', '玩家名字');
    $__defId = $npcc;
    $wjid1 = $wjid;
    if ($__defId !== '' && $__defId !== null) {
        $wjid = $__defId;
        include("./State/zt_ini.php");
        $__def = $iniFile->getItem('玩家信息', '玩家名字');
        $wjid = $wjid1;
    } else {
        $__def = '对手';
    }
    $GLOBALS['__pkCatchFail'] = 1;
    $GLOBALS['__pkActionLine'] = pk_official_action_line($__atk, $__def, '捕捉', 3);
    $GLOBALS['__pkSkipCombat'] = 1;
    $GLOBALS['__pkResumeCkid'] = $__defId;
    $npcc = $__defId;
    include("Page/xy389.php");
    include("./Table/pz01.php");
} else {
}
include("./State/jsini.php");
