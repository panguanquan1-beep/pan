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

// 新手主线对话：村长（任务 1-1）
include_once("./Front/helpers.php");
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");

if ($zsspd == 1) {
    $npcParts = explode('_', (string)$npcc);
    $validNpc = (count($npcParts) >= 3
        && (int)$npcParts[0] === 1
        && (int)$npcParts[1] === 1
        && (int)$npcParts[2] === 1);

    if (!$validNpc) {
        echo "任务入口无效，请返回村长家。<br>";
    } else {
        if (!isset($conn)) {
            include("./Sql/mysql.php");
        }

        $taskTable = "yxrw" . (int)$wjid;
        @PlayerSqlCompat::query("set names utf8", $conn);
        $taskSql = "SELECT rwbl, yisg, ysg FROM `" . $taskTable . "` WHERE rwid=1 AND rwfl=1 LIMIT 1";
        $taskResult = @PlayerSqlCompat::query($taskSql, $conn);
        $taskRow = $taskResult ? mysql_fetch_assoc($taskResult) : false;

        // 第一次见面自动创建初始任务（初见村长）
        if (!$taskRow) {
            $initSql = "INSERT INTO `" . $taskTable . "` (rwid, rwfl, rwbl, yisg, ysg, rwmz) VALUES (1, 1, 1, 0, 8, '初见村长')";
            @PlayerSqlCompat::query($initSql, $conn);
            $taskResult = @PlayerSqlCompat::query($taskSql, $conn);
            $taskRow = $taskResult ? mysql_fetch_assoc($taskResult) : false;
        }

        // 接取任务：直接更新玩家任务表，避免缓存对象覆盖任务状态。
        if ($taskRow && isset($_GET['quest_accept']) && $_GET['quest_accept'] == '1' && (int)$taskRow['rwbl'] === 1) {
            $acceptSql = "UPDATE `" . $taskTable . "` SET rwbl=2, yisg=0, ysg=8, rwmz='螃蟹泛滥' WHERE rwid=1 AND rwfl=1 AND rwbl=1";
            if (@PlayerSqlCompat::query($acceptSql, $conn)) {
                $taskResult = @PlayerSqlCompat::query($taskSql, $conn);
                $taskRow = $taskResult ? mysql_fetch_assoc($taskResult) : false;
                echo "<font color=green>你已接取主线任务【螃蟹泛滥】。</font><br>";
            } else {
                echo "<font color=red>任务接取失败，请重新点击。</font><br>";
            }
        }

        if ($taskRow) {
            $taskState = (int)$taskRow['rwbl'];
            $killed = (int)$taskRow['yisg'];
            $required = (int)$taskRow['ysg'];
            if ($required <= 0) {
                $required = 8;
            }

            // 同步旧任务 ini 缓存，村长家感叹号及任务栏读取的进度保持一致。
            if (!class_exists('iniFile')) {
                include_once("./Runtime/iniclass.php");
            }
            if (class_exists('iniFile')) {
                $taskIni = new iniFile('ache/' . (int)$wjid . '/zxrw.ini');
                $taskIni->updItem('任务变量', array('1_1' => $taskState));
                $taskIni->updItem('已杀怪', array('1_1' => $killed));
                $taskIni->updItem('要杀怪', array('1_1' => $required));
                $taskIni->updItem('任务名字', array('1_1' => '螃蟹泛滥'));
            }

            echo "<font color=red>村长</font><br>";
            if ($taskState === 1) {
                echo "村长：渔村外的沙滩最近出现了很多具有攻击性的螃蟹，年轻人，能帮我清理一些吗？<br>";
                $cmid = $cmid + 1;
                $cdid[] = $cmid;
                $clj[] = 762;
                $npc[] = '1_1_1';
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1&&quest_accept=1'><font color=blue>接受任务：螃蟹泛滥</font></a><br>";
                $cmid = $cmid + 1;
                $cdid[] = $cmid;
                $clj[] = 313;
                $npc[] = 'old_762';
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>快速前往沙滩（100银两）</font></a><br>";
            } elseif ($taskState === 2) {
                echo "村长：请帮我清理沙滩上的螃蟹，完成后再回来找我。<br>";
                echo "任务进度：" . $killed . "/" . $required . "<br>";
                $cmid = $cmid + 1;
                $cdid[] = $cmid;
                $clj[] = 313;
                $npc[] = 'old_762';
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>快速前往沙滩（100银两）</font></a><br>";
            } elseif ($taskState === 3) {
                echo "村长：干得不错！沙滩上的螃蟹已经清理完毕。第一阶段主线任务完成。<br>";
                echo "<font color=green>【螃蟹泛滥】已完成。</font><br>";
            } else {
                echo "村长：目前没有可继续处理的主线任务。<br>";
            }
        } else {
            echo "主线任务数据不存在，请刷新村长家后重试。<br>";
        }
    }

    echo "<br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    include("fhgame.php");
} else {
    echo "服务器开小差了<br>";
}

include("./State/jsini.php");
?>
