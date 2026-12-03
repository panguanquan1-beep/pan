<?php
// 纯数据库版：不再创建物理目录或文件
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

$inina = "user.ini";
$path = '../ache/' . $wjid;
$file = $path . "/" . $inina;

if (DbIniStore::fileExists($file)) {
    $hf = 2;
} else {
    // 使用 DB 创建初始状态（不再 mkdir）
    include("../sql/mysql.php"); // 注意：建议后续改为 mysqli
    mysql_query("set names utf8");
    $sql = mysql_query("select uid,password,name from o_user_list where password='$password'", $conn);
    $info1 = @mysql_fetch_array($sql);
    $pass1 = $info1['password'];
    $uid = $info1['uid'];
    $name = $info1['name'];
    $wjini = $uid + 10000000;

    if ($uid != "") {
        $hf = 2;
        DbIniStore::filePutContents($file, "[小轩家园玩家信息]");
        $iniFile = new iniFile($file);
        $iniFile->addItem('验证信息', ['初始' => 123]);
        $iniFile->addCategory('验证信息', ['玩家id' => $wjini, '玩家验证' => $pass1, '玩家昵称' => $name]);
    } else {
        $hf = 1;
    }
}

if ($hf == 2) {
    $iniFile = new iniFile($file);
}
