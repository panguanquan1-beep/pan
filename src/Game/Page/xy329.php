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
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

/**
 * 状态页修改昵称。参考服：银两 + 【易容丹】x1。
 * 第 n 次费用 = n × 10400000 两。第 4 次正好是 41600000 两。
 * 路由：cmdd==329 → Page/xy329.php
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./State/zsini.php");
if ($zsspd == 1) {

    class_exists('PlayerDb');
    class_exists('ItemDb');
    class_exists('BigQty');

    $doneTimes = 0;
    if (class_exists('PlayerDb', false)) {
        $doneTimes = (int)PlayerDb::get($wjid, 'rename_times', '0');
    }
    if ($doneTimes < 0) {
        $doneTimes = 0;
    }
    $thisTime = $doneTimes + 1;
    $needSilver = (string)($thisTime * 10400000);

    $pillId = 0;
    $pillHave = '0';
    if (class_exists('ItemDb', false)) {
        $pillRow = ItemDb::one("SELECT id FROM item_def WHERE name='【易容丹】' ORDER BY id LIMIT 1");
        if ($pillRow && isset($pillRow['id'])) {
            $pillId = (int)$pillRow['id'];
            $pillHave = (string)ItemDb::qty($wjid, $pillId, 'bag');
        }
    }

    $bag = \Hxxy\Player\BagService::kai();
    $silverHave = $bag->legacyBalance($wjid, 'bag');

    include("./State/zt_ini.php");
    $oldName = $iniFile->getItem('玩家信息', '玩家名字');
    if ($oldName === '' || $oldName === null) {
        $oldName = '';
    }

    $taken = false;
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
        } elseif (BigQty::cmp($silverHave, $needSilver) < 0) {
            echo "<font color=red>银两不足</font><br>";
        } elseif ($pillId <= 0 || BigQty::cmp($pillHave, '1') < 0) {
            echo "<font color=red>【易容丹】不足</font><br>";
        } else {
            $dup = ItemDb::one('SELECT wjid FROM all_zt WHERE username=? AND wjid<>? LIMIT 1', 'si', array($newName, (int)$wjid));
            if ($dup && (int)$dup['wjid'] > 0) {
                echo "<font color=red>这个名字太火爆了换一个吧！！</font><br>";
            } else {
                $db = ItemDb::conn();
                $safeNew = $db->real_escape_string($newName);
                $safeOld = $db->real_escape_string((string)$oldName);
                $wrote = $db->query("UPDATE all_zt SET username='" . $safeNew . "' WHERE wjid=" . (int)$wjid);
                if (!$wrote) {
                    echo "<font color=red>使用失败！</font><br>";
                } else {
                    include("./State/zt_ini.php");
                    $iniFile->updItem('玩家信息', array('玩家名字' => $newName));
                    if (!$bag->legacyDebit($wjid, $needSilver)) {
                        $db->query("UPDATE all_zt SET username='" . $safeOld . "' WHERE wjid=" . (int)$wjid);
                        $iniFile->updItem('玩家信息', array('玩家名字' => $oldName));
                        echo "<font color=red>银两不足</font><br>";
                    } else {
                        $left = ItemDb::consume($wjid, $pillId, '1', 'rename');
                        if ($left === false) {
                            $bag->legacyAdjust($wjid, $needSilver, 'bag');
                            $db->query("UPDATE all_zt SET username='" . $safeOld . "' WHERE wjid=" . (int)$wjid);
                            $iniFile->updItem('玩家信息', array('玩家名字' => $oldName));
                            echo "<font color=red>【易容丹】不足</font><br>";
                        } else {
                            if (class_exists('PlayerDb', false)) {
                                PlayerDb::set($wjid, 'rename_times', (string)$thisTime);
                            }
                            $doneTimes = $thisTime;
                            $thisTime = $doneTimes + 1;
                            $needSilver = (string)($thisTime * 10400000);
                            $silverHave = $bag->legacyBalance($wjid, 'bag');
                            $pillHave = (string)ItemDb::qty($wjid, $pillId, 'bag');
                            $oldName = $newName;
                            $taken = true;
                            echo "<font color=red>名字已改为：" . htmlspecialchars($newName, ENT_QUOTES, 'UTF-8') . "</font><br>";
                        }
                    }
                }
            }
        }
    }

    if (!empty($taken)) {
        $paid = (string)($doneTimes * 10400000);
        echo "<font color=black>失去" . $paid . "两银两，【易容丹】x1</font><br>";
    }

    echo "<font color=black>修改名字将收取一定的费用，你目前为第" . $thisTime . "次修改，该次修改的需要" . $needSilver . "两银两， 【易容丹】x1</font><br>";
    echo "<font color=black>你身上有银两:" . $silverHave . "两， 【易容丹】x" . $pillHave . "</font><br>";

    $showName = htmlspecialchars((string)$oldName, ENT_QUOTES, 'UTF-8');
    include_once("./Front/helpers.php");
    $postCmd = cmd_link(329, 0);
?>
<form action="xy.php?uid=<?php echo (int)$wjid; ?>&&cmd=<?php echo (int)$postCmd; ?>&&sid=<?php echo htmlspecialchars((string)$a1, ENT_QUOTES, 'UTF-8'); ?>" method="POST">
名字：<input type="text" name="wjtoke" id="search" value="<?php echo $showName; ?>"><br>
<input type="submit" name="submit" value="修改" id="search1"><br>
</form>
<?php
    echo "<br>";
    echo cmd_a('返回我的状态', 11) . "<br>";
    echo cmd_a('返回游戏', 2) . "<br>";

    include("fhgame.php");

} else {
}
include("./State/jsini.php");
?>
