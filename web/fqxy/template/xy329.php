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

// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

/**
 * 修改角色昵称（10金豆）
 * 路由：cmdd==329 → template/xy329.php
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {

    $costBeans = 10; // 改名费用：金豆数量
    $beanWpid  = 127; // 〖金豆〗物品ID

    include("./ini/zt_ini.php");
    $oldName = $iniFile->getItem('玩家信息', '玩家名字');
    if ($oldName === '' || $oldName === null) {
        $oldName = '未知';
    }

    echo "<font color=black>当前昵称：</font><font color=red>" . $oldName . "</font><br>";
    echo "<font color=black>修改昵称需消耗〖金豆〗x" . $costBeans . "</font><br>";
    echo "<font color=black>要求：1～7个字，勿含特殊符号</font><br><br>";

    if (!empty($_POST['submit'])) {
        $newName = isset($_POST['wjtoke']) ? trim($_POST['wjtoke']) : '';
        $nameLen = 0;
        if ($newName !== '') {
            if (function_exists('mb_strlen')) {
                $nameLen = mb_strlen($newName, 'UTF-8');
            } else {
                $nameLen = iconv_strlen($newName, 'UTF-8');
            }
        }

        if ($newName === '') {
            echo "<font color=red>名字不能为空</font><br>";
        } elseif ($nameLen < 1 || $nameLen > 7) {
            echo "<font color=red>名字长度须为1～7个字</font><br>";
        } elseif (preg_match("/[ ';~`@#$%^&+=)(<>{}]|\\]|\\[|\\/|\\\\|\"|\\|/", $newName)) {
            echo "<font color=red>名字包含敏感字符，请重新输入</font><br>";
        } elseif ($newName === $oldName) {
            echo "<font color=red>新名字与当前名字相同</font><br>";
        } else {
            // 检查重名
            include("./sql/mysql.php");
            PlayerSqlCompat::query("set names utf8");
            $q2 = "all_zt";
            $safeName = addslashes($newName);
            $sql1 = PlayerSqlCompat::query("select wjid from $q2 where username='$safeName' limit 1", $conn);
            $row = @mysql_fetch_array($sql1);
            if ($row && isset($row['wjid']) && (int)$row['wjid'] > 0 && (int)$row['wjid'] != (int)$wjid) {
                echo "<font color=red>该名字已被使用，请换一个</font><br>";
            } else {
                // 检查金豆
                include("./ini/sc_ini.php");
                $wpsl = (int)$iniFile->getItem('商城数量', (string)$beanWpid);
                if ($wpsl < $costBeans) {
                    echo "<font color=red>金豆不足（需要" . $costBeans . "个，当前" . $wpsl . "个）</font><br>";
                } else {
                    // 扣金豆
                    $wpsl = $wpsl - $costBeans;
                    $qwp = "wp" . $wjid;
                    if ($wpsl <= 0) {
                        $strsql = "delete from $qwp where wpid=$beanWpid";
                        @PlayerSqlCompat::query($strsql);
                        $wpsl = 0;
                    } else {
                        $strsql = "update $qwp set wpsl=$wpsl where wpid=$beanWpid";
                        @PlayerSqlCompat::query($strsql);
                    }
                    // 刷新商城缓存
                    $scIni = 'ache/' . $wjid . '/sc.ini';
                    if (DbIniStore::isFile($scIni)) {
                        @DbIniStore::unlinkPath($scIni);
                    }

                    // 改数据库名字
                    $strsql = "update all_zt set username='$safeName' where wjid=$wjid";
                    @PlayerSqlCompat::query($strsql);

                    // 改 zt.ini
                    include("./ini/zt_ini.php");
                    $iniFile->updItem('玩家信息', array('玩家名字' => $newName));

                    echo "<font color=red>恭喜！昵称已改为：" . $newName . "</font><br>";
                    echo "<font color=red>失去〖金豆〗x" . $costBeans . "</font><br>";
                    $oldName = $newName;
                }
            }
        }
    }
?>
<form action="" method="POST">
<font color=black>请输入新昵称：</font><br>
<input type="text" name="wjtoke" placeholder="1-7个字" id="search"><br>
<input type="submit" name="submit" value="确认改名" id="search1"><br>
</form>
<?php
    echo "<br>";
    // 返回状态
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 11;
    $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回状态</font></a><br>";

    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";

    include("fhgame.php");

} else {
}
include("./ini/jsini.php");
?>
