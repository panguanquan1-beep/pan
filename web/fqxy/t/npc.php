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

// 1. 必须先引入数据库连接
// 根据分析，连接文件在 /sql/mysql.php
include '../sql/mysql.php';

// 2. 获取 NPC ID
$npc_id = (int)$_GET['id'];
if ($npc_id <= 0) { 
    echo "【系统】：无效的 NPC ID。"; 
    exit; 
}

// 3. 从数据库读取
$sql = "SELECT * FROM `npc` WHERE `id` = $npc_id";
$result = PlayerSqlCompat::query($sql);
$npc = mysql_fetch_array($result);

if (!$npc) { 
    echo "【系统】：找不到此人。"; 
    exit; 
}

// --- 界面开始 (完全模仿源码包的文本风格) ---
echo "------------------------------------------<br>";
echo "<b>" . $npc['title'] . " " . $npc['name'] . "</b><br>";
echo "------------------------------------------<br>";
echo $npc['dialog'] . "<br>";
echo "------------------------------------------<br>";

// 4. 这里的链接必须根据你的目录结构精准计算
// 假设你现在的页面在 /t/npc.php，而主页在 /index.php 或 /xy.php
echo "<a href='../xy.php'>【返回主界面】</a> | ";
echo "<a href='../map.php'>【返回地图】</a><br>";

// 模仿源码包的“更多操作”区块
echo "<br>--- 更多操作 ---<br>";
echo "<a href='../status.php'>【个人状态】</a> | ";
echo "<a href='../bag.php'>【物品背包】</a><br>";
echo "------------------------------------------<br>";
?>