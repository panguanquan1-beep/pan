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

// 这里的代码直接被路由 include，不需要再次连接数据库
$npc_id = (int)$_GET['id'];

if ($npc_id <= 0) {
    die("【错误】：找不到目标 NPC");
}

// 使用更安全的查询方式（如果你的 PHP 版本支持，建议改用 mysqli）
$sql = "SELECT * FROM `npc` WHERE `id` = $npc_id";
$result = PlayerSqlCompat::query($sql);
$npc = mysql_fetch_array($result);

if (!$npc) {
    die("【错误】：该 NPC 已离开");
}

// 统一输出格式
echo "------------------------------------------<br>";
echo "<b>" . htmlspecialchars($npc['title']) . " " . htmlspecialchars($npc['name']) . "</b><br>";
echo "------------------------------------------<br>";
echo nl2br(htmlspecialchars($npc['dialog'])) . "<br>";
echo "------------------------------------------<br>";

// 这里的链接全部统一通过路由传递，再也不会 404
echo "<br><a href='xy.php?page=map'>【返回地图】</a> | ";
echo "<a href='xy.php?page=main'>【游戏首页】</a><br>";
echo "------------------------------------------<br>";
?>