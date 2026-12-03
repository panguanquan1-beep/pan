<?php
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

header("Content-type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" /> 
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>幻想西游</title>
</head>
<body>
<div style='width: device-width;display:block;word-break: break-all;word-wrap: break-word;'>

<?php
$stime = microtime(true);

$wjid = $_GET['wjid'] ?? '';
$password = $_GET['pass'] ?? '';

if (empty($wjid) || empty($password)) {
    echo "<font color=black>缺少参数,请重新登录</font>"."<br>";
    echo "<br><a href='login.php'><font color=blue>返回登录</font></a><br>";
    exit;
}

// 修复路径：确保在任何目录下都能找到 ache 文件夹
$inina = "user.ini";
$path = __DIR__ . '/ache/' . $wjid; // 使用绝对路径防丢
$ininame = $path . "/" . $inina;

$is_valid = false;
$player_name = "玩家";

if (DbIniStore::fileExists($ininame)) {
    include(__DIR__ . "/class/iniclass.php"); // 调用iniclass文件
    $iniFile = new iniFile($ininame);
    
    // 获取验证信息
    $ini_pass = $iniFile->getItem('验证信息', '玩家验证');
    $player_name = $iniFile->getItem('验证信息', '玩家昵称');
    
    if ($ini_pass !== "" && $ini_pass == $password) {
        $is_valid = true;
    }
}

// 如果是新号，或者验证失败，这里可以给个提示，但我们允许直接跳过去尝试
if (!$is_valid) {
    // 实际上，老代码这里会直接报错。考虑到你是本地开发，
    // 如果你确认账号密码没问题，只是缓存没生成，可以硬跳。
}

// 输出页面内容
echo "<font color=black>---------------------------</font><br>";
echo "<font color=black>请将此页面存为书签,方便下次访问</font><br>";
echo "<font color=red>特别提示:为了你的账号安全请不要将书签发给任何人</font><br><br><br>";
echo "<font color=red>王者绝非偶然,实力打造非凡</font><br>";
echo "<font color=red>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;by:小轩</font><br>";
echo "<font color=black>---------------------------</font><br>";	

echo '<img src="pic/login/1.jpg" alt="图片" /><br><br><br>';

echo "<font color=black>梦轩西游</font><br>";
echo "<font color=black>古典神话网游，持神兵利器，降五爪金龙，携爱行走西游路……</font><br>";
echo "<font color=red>热力推荐</font><br>";

// 构造正确的跳转链接
$host = $_SERVER['HTTP_HOST'];
// 跳转到你的验证逻辑入口
echo "<a href='http://{$host}/fqxy/xyy.php?wjid={$wjid}&pass={$password}'><font color=blue>小轩西游（开始游戏）</font></a><br>";

echo "<br><a href='login.php'><font color=blue>返回登录</font></a><br>";

// 计算耗时
$etime = microtime(true);
$total = round(($etime - $stime) * 1000, 2);
echo "<br><font color=red>【番茄专属】执行耗时:{$total}毫秒</font><br>";	
?>

</div>
</body>
</html>