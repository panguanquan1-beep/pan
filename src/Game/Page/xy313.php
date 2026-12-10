<?php
if (!class_exists('PlayerSqlCompat', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerSqlCompat');
}

// 任务快速前往：新任务只接受任务编号；村长旧新手任务保留一个受状态校验的专用入口。
// 不接受客户端传入任意坐标和费用，防止伪造低价或任意传送。
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");

if ($zsspd == 1) {
    $arg = (string)$npcc;
    $travel = null;

    $zzFree = false;
    if (preg_match('/^zz79(_[a-z0-9]+)?$/', $arg)) {
        class_exists('Zhuanzhi79');
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
        $zzT = Zhuanzhi79::travel($wjid, $arg);
        if ($zzT && QuestTravel::locationExists($zzT[0], $zzT[1])) {
            if ((int)$zzT[2] > 0) $travel = array('dtx' => $zzT[0], 'dty' => $zzT[1], 'fee' => (int)$zzT[2], 'zz' => 1);
            else { $zzFree = true; $ininame = 'ache/' . $wjid . '/user.ini'; $playerIni = new iniFile($ininame); $playerIni->updItem('地图坐标', array('x' => (int)$zzT[0], 'y' => (int)$zzT[1])); }
        }
    } else if (preg_match('/^zz39(_m[0-9]|_qs)?$/', $arg)) {
        // 39级转职：快速进行任务(100/500两) 与对白「继续」(免费) 的传送，目的地由任务阶段决定
        class_exists('Zhuanzhi39');
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
        $zzT = Zhuanzhi39::travel($wjid, $arg);
        if ($zzT && QuestTravel::locationExists($zzT[0], $zzT[1])) {
            if ((int)$zzT[2] > 0) $travel = array('dtx' => $zzT[0], 'dty' => $zzT[1], 'fee' => (int)$zzT[2], 'zz' => 1);
            else { $zzFree = true; $ininame = 'ache/' . $wjid . '/user.ini'; $playerIni = new iniFile($ininame); $playerIni->updItem('地图坐标', array('x' => (int)$zzT[0], 'y' => (int)$zzT[1])); }
        }
    } else if ($arg === 'zz109_lv') {
        class_exists('Zhuanzhi109');
        class_exists('PlayerDb');
        echo PlayerDb::manualRankUp($wjid);
        $zzFree = true;
    } else if (preg_match('/^zz109_(\d+)_(\d+)_(\d+)$/', $arg)) {
        class_exists('Zhuanzhi109');
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
        $zzT = Zhuanzhi109::travel($wjid, $arg);
        if ($zzT && QuestTravel::locationExists($zzT[0], $zzT[1])) {
            if ((int)$zzT[2] > 0) $travel = array('dtx' => $zzT[0], 'dty' => $zzT[1], 'fee' => (int)$zzT[2], 'zz' => 1);
            else { $zzFree = true; $ininame = 'ache/' . $wjid . '/user.ini'; $playerIni = new iniFile($ininame); $playerIni->updItem('地图坐标', array('x' => (int)$zzT[0], 'y' => (int)$zzT[1])); }
        }
    } else  if (preg_match('/^q_([1-9][0-9]{0,8})$/', $arg, $match)) {
        $qid = (int)$match[1];
        class_exists('QuestDb');
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}

        $quest = QuestDb::def($qid);
        $state = QuestDb::state($wjid, $qid);
        $configuredTravel = QuestTravel::get($quest);

        // 已接任务可以快速前往（物品可能已在包里，仍要送到交任务处）。
        // 刚在 NPC 处听完交代的任务（state=done）也会带「快速进行任务」，把人送到下一站
        // （例如清清交代把仙露带给杨中顺后，再传到回春药店）。
        if ($quest && $state && $configuredTravel
            && ($state['state'] === 'active' || ($qid !== 1101 && $state['state'] === 'done'))) {
            $travel = $configuredTravel;
        }
    } elseif ($arg === 'old_762') {
        // 兼容村长家旧新手任务：只有 yxrw 中“螃蟹泛滥”处于进行中且未完成时，才可前往沙滩。
        if (!isset($conn)) include("./Sql/mysql.php");
        $taskTable = 'yxrw' . (int)$wjid;
        $taskSql = "SELECT rwbl,yisg,ysg FROM `" . $taskTable . "` WHERE rwid=1 AND rwfl=1 LIMIT 1";
        $taskResult = @PlayerSqlCompat::query($taskSql, $conn);
        $taskRow = $taskResult ? mysql_fetch_assoc($taskResult) : false;
        if ($taskRow && (int)$taskRow['rwbl'] === 2 && (int)$taskRow['yisg'] < max(1, (int)$taskRow['ysg'])) {
            if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
            if (QuestTravel::locationExists(0, 28)) {
                $travel = array('dtx' => 0, 'dty' => 28, 'fee' => 100);
            }
        }
    } elseif (preg_match('/^([0-9]{1,3})_([0-9]{1,3})_([1-9][0-9]{0,8})$/', $arg, $match)) {
        // 兼容原版 ksrw.php / sgrw.php 的快速前往链接。
        // 注意：xy.php 通过 cmid 从玩家 user.ini 的“超链接npc值”读取 npcc，
        // 浏览器只提交 cmid，不会直接提交下面的坐标和费用；这里仍校验地图落点。
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
        $legacyX = (int)$match[1];
        $legacyY = (int)$match[2];
        $legacyFee = (int)$match[3];
        if (QuestTravel::locationExists($legacyX, $legacyY)) {
            $travel = array('dtx' => $legacyX, 'dty' => $legacyY, 'fee' => $legacyFee);
        }
    }

    if ($zzFree) {
        // 免费传送已完成
    } elseif ($travel === null) {
        echo "<font color=red>该任务当前不能快速前往，或任务目标地点未开放，未扣除银两。</font><br/>";
    } else {
        $fee = (int)$travel['fee'];
        $destX = (int)$travel['dtx'];
        $destY = (int)$travel['dty'];

        // 最后一道落点校验，必须在扣费之前。
        if (!class_exists('QuestTravel', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('QuestTravel');
}
        if ($fee <= 0 || !QuestTravel::locationExists($destX, $destY)) {
            echo "<font color=red>快速任务目标地点不存在，未扣除银两。</font><br/>";
        } else {
            $jieChuan = \Hxxy\Module\Dungeon\EdgePay::kai()->kouChuan((int)$wjid, (string)$fee, 'q_' . $destX . '_' . $destY);
            if ($jieChuan->ok) {
                if ($jieChuan->ma !== 'already') {
                    if (!empty($travel['zz'])) echo "银两-" . $fee . "<br/>";
                    else echo "<font color=black>失去：" . $fee . "银两</font><br/>";
                }

                // 只改变玩家位置，不修改任务进度、任务状态或奖励。
                $ininame = 'ache/' . $wjid . '/user.ini';
                $playerIni = new iniFile($ininame);
                $oldX = $playerIni->getItem('地图坐标', 'x');
                $oldY = $playerIni->getItem('地图坐标', 'y');
                $ydtx = $oldX;
                $ydty = $oldY;
                $playerIni->updItem('地图坐标', array('x' => $destX, 'y' => $destY));
            } else {
                $yl = $fee;
                include("./Table/ylts.php");
                echo "<font color=red>对不起，快速传送需要银两" . $ylxx . "两</font><br/>";
            }
        }
    }

    include("./Page/xy002.php"); // 游戏主页
}

// 解锁当前使用的 ini
include("./State/jsini.php");
?>
