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

$npcc1 = intval($npcc);
$npcc = $npcc1;

// 获取称号名称
include("./wp/txxx.php");

// 富豪系列（可重复使用升级）：151小富豪、152富豪、153大富豪、1046至尊大富豪
$fuhhaoIds = array(151, 152, 153, 1046);

if (in_array($npcc1, $fuhhaoIds)) {

    include("./sql/mysql.php");

    $q2 = "tx" . intval($wjid);
    $levelTable = "txlevel" . intval($wjid);

    PlayerSqlCompat::query("set names utf8");

    // 创建独立等级表
    $sql = "CREATE TABLE IF NOT EXISTS `$levelTable` (
        `txid` INT NOT NULL PRIMARY KEY,
        `level` INT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

    if (!PlayerSqlCompat::query($sql, $conn)) {
        die("称号等级表创建失败：" . mysql_error());
    }

    // 检查玩家是否已经拥有该称号
    $check = PlayerSqlCompat::query(
        "SELECT txid FROM `$q2` WHERE txid='$npcc1' LIMIT 1",
        $conn
    );

    if (!$check) {
        die("称号查询失败：" . mysql_error());
    }

    if (mysql_num_rows($check) == 0) {
        // 首次获得称号
        $sql = "INSERT INTO `$q2` (txid,txxs)
                VALUES ('$npcc1','1')";
        if (!PlayerSqlCompat::query($sql, $conn)) {
            die("称号发放失败：" . mysql_error());
        }
    }

    // 对应系列独立增加一级
    $sql = "INSERT INTO `$levelTable` (txid,level)
            VALUES ('$npcc1',1)
            ON DUPLICATE KEY UPDATE level=level+1";

    if (!PlayerSqlCompat::query($sql, $conn)) {
        die("称号升级失败：" . mysql_error());
    }

    // 读取最新等级
    $result = PlayerSqlCompat::query(
        "SELECT level FROM `$levelTable`
         WHERE txid='$npcc1' LIMIT 1",
        $conn
    );

    $row = mysql_fetch_array($result);
    $titleLevel = intval($row['level']);

    // 删除旧称号缓存
    $cache = "ache/" . intval($wjid) . "/tx.ini";
    if (DbIniStore::fileExists($cache)) {
        DbIniStore::unlinkPath($cache);
    }

    echo "<font color=red>恭喜！"
       . $wpmz . "升级到" . $titleLevel
       . "级！</font><br>";

    $wpsy = 2;   // 使用成功（消耗道具）

    // 恢复物品ID
    $npcc = $npcc1;

} else {

    // 其他称号继续使用原来的“只能使用一次”逻辑
    include("./ini/tx_ini.php");

    $inina = "tx.ini";
    $path = "ache/" . intval($wjid);
    $ininame = $path . "/" . $inina;

    $iniFile = new iniFile($ininame);
    $txid = $iniFile->getItem('头衔名字', $npcc);

    if ($txid != "") {
        $wpsy = 1;
        echo "<font color=black>对不起！你已经获得过了"
           . $wpmz . "称号了！</font><br>";
    } else {
        include("./sql/mysql.php");

        $q2 = "tx" . intval($wjid);
        PlayerSqlCompat::query("set names utf8");

        $sql = "INSERT INTO `$q2` (txid,txxs)
                VALUES ('$npcc','1')";

        if (!PlayerSqlCompat::query($sql, $conn)) {
            die("称号发放失败：" . mysql_error());
        }

        if (DbIniStore::fileExists($ininame)) {
            DbIniStore::unlinkPath($ininame);
        }

        echo "<font color=black>恭喜你！获得了"
           . $wpmz . "称号！</font><br>";

        $wpsy = 2;
        include("./ini/tx_ini.php");
        $npcc = $npcc1;
    }
}
?>