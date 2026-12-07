<?php

declare(strict_types=1);

// 只使用连接级临时表。例：DB_CHECK_NAME=pan_flow_check php scripts/level_gift_check.php
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Config\AppConfig;
use Hxxy\Http\PageRouter;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;

function check(bool $ok, string $text): void
{
    if (!$ok) {
        throw new RuntimeException($text);
    }
    echo "通过：$text\n";
}

$name = getenv('DB_CHECK_NAME');
if (!$name) {
    throw new RuntimeException('请指定 DB_CHECK_NAME');
}
$host = getenv('DB_CHECK_HOST') ?: 'localhost';
$port = (int) (getenv('DB_CHECK_PORT') ?: 3306);
$user = getenv('DB_CHECK_USER') ?: 'root';
$pass = getenv('DB_CHECK_PASS') ?: '';
$socket = getenv('DB_CHECK_SOCKET') ?: null;
$db = new mysqli($host, $user, $pass, $name, $port, $socket);
$db->set_charset('utf8mb4');
$endpoint = $socket ? "unix_socket=$socket" : "host=$host;port=$port";
$pdo = new PDO("mysql:$endpoint;dbname=$name;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
AppConfig::boot(dirname(__DIR__));
(new ReflectionProperty(Database::class, 'gameMysqli'))->setValue(null, $db);
(new ReflectionProperty(Database::class, 'pdo'))->setValue(null, [ConnectionKind::Game->value => $pdo]);
PatchFlag::prime('player_kv_v_text');
PlayerStore::$disabled = true;

foreach ([
    'player_kv' => 'player_id INT, k VARCHAR(32), v TEXT, PRIMARY KEY (player_id, k)',
    'game_state_store' => 'path_hash CHAR(64) PRIMARY KEY, path_key TEXT, data_json TEXT, raw_text TEXT, source_md5 CHAR(32), updated_at DATETIME',
    'game_state_text' => 'path_hash CHAR(64) PRIMARY KEY, text_value TEXT',
    'game_state_kv' => 'path_hash CHAR(64), section_name VARCHAR(80), field_name VARCHAR(80), field_value TEXT, seq INT',
] as $table => $fields) {
    if (!$db->query("CREATE TEMPORARY TABLE $table ($fields) ENGINE=InnoDB")) {
        throw new RuntimeException($db->error);
    }
}
$pdo->exec("CREATE TEMPORARY TABLE player_kv (player_id INT, k VARCHAR(32), v TEXT, PRIMARY KEY (player_id, k)) ENGINE=InnoDB");
$pdo->exec("CREATE TEMPORARY TABLE player_item (
    id INT AUTO_INCREMENT PRIMARY KEY, player_id INT, item_id INT, location VARCHAR(16), qty BIGINT,
    holes INT, max_holes INT, bound TINYINT, locked INT NOT NULL DEFAULT 0
) ENGINE=InnoDB");
$pdo->exec("CREATE TEMPORARY TABLE item_def (
    id INT PRIMARY KEY, name VARCHAR(80), stackable TINYINT, max_stack VARCHAR(20),
    bind_type TINYINT, base_holes INT, enabled TINYINT
) ENGINE=InnoDB");
$pdo->exec("CREATE TEMPORARY TABLE item_log (
    id INT AUTO_INCREMENT PRIMARY KEY, player_id INT, item_id INT, player_item_id INT,
    location VARCHAR(16), delta VARCHAR(40), qty_after VARCHAR(40), reason VARCHAR(40), operator VARCHAR(20)
) ENGINE=InnoDB");
$pdo->exec("INSERT INTO item_def (id, name, stackable, max_stack, bind_type, base_holes, enabled) VALUES
    (9452, '斗篷', 1, '999999', 0, 0, 1),
    (10552, '仙丹', 1, '999999', 0, 0, 1)");

$route = PageRouter::resolve(797);
check($route['action'] === 'template' && str_ends_with((string) $route['template'], 'xy797.php'), '等级奖励领取页已经挂上');

chdir(AppConfig::playRoot());
$players = [];
$setLevel = static function (int $pid, int $level): void {
    $zt = new iniFile("ache/$pid/zt.ini");
    $zt->addCategory('玩家信息', ['等级' => (string) $level]);
};
$render = static function (int $pid, int $lv): string {
    global $wjid, $npcc, $a1, $cmid, $cdid, $clj, $npc;
    $wjid = $pid;
    $npcc = $lv;
    $a1 = 'sid';
    $cmid = 0;
    $cdid = [];
    $clj = [];
    $npc = [];
    ob_start();
    try {
        include AppConfig::playRoot() . '/Page/xy797.php';
        return (string) ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
};
$qty = static function (int $pid, int $item) use ($pdo): int {
    $st = $pdo->prepare('SELECT COALESCE(SUM(qty), 0) FROM player_item WHERE player_id = ? AND item_id = ?');
    $st->execute([$pid, $item]);
    return (int) $st->fetchColumn();
};
$mark = static function (int $pid, int $lv) use ($pdo): string {
    $st = $pdo->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
    $st->execute([$pid, LevelGift::kvKey($lv)]);
    $value = $st->fetchColumn();
    return $value === false ? '' : (string) $value;
};
$lockDirs = [];
register_shutdown_function(static function () use (&$lockDirs): void {
    foreach ($lockDirs as $dir) {
        @unlink($dir . '/' . basename($dir) . '_lock.txt');
        @rmdir($dir);
    }
});
$player = static function () use (&$players, &$lockDirs): int {
    $pid = random_int(99000000, 99999999);
    $dir = AppConfig::playRoot() . '/ache/' . $pid;
    if (file_exists($dir)) {
        throw new RuntimeException('测试角色的锁目录已存在');
    }
    $players[] = $pid;
    $lockDirs[] = $dir;
    return $pid;
};

$ready = $player();
$setLevel($ready, 10);
$unknown = $render($ready, 0);
check(str_contains($unknown, '这份等级奖励现在不能领取。') && $qty($ready, 9452) === 0, '未知档位不发奖');
$first = $render($ready, 10);
check(str_contains($first, '继续加油！升级还有更多豪礼哟！')
    && str_contains($first, '得到【海贼头子的飘逸斗篷】x1')
    && str_contains($first, '返回游戏')
    && str_contains($first, 'color=blue')
    && $qty($ready, 9452) === 1
    && $mark($ready, 10) === '1', '10级领取页显示原文并发放斗篷');
$again = $render($ready, 10);
check(str_contains($again, '这份等级奖励现在不能领取。')
    && !str_contains($again, '得到')
    && $qty($ready, 9452) === 1, '重复打开领取页不会再发一次');

$low = $player();
$setLevel($low, 9);
$early = $render($low, 10);
check(str_contains($early, '这份等级奖励现在不能领取。') && $qty($low, 9452) === 0, '等级不够时不发奖');

$high = $player();
$setLevel($high, 80);
check(LevelGift::claim($high, 80)['ok'] === false && $qty($high, 10552) === 0, '80级公告没有领取');
$partial = LevelGift::claim($high, 70);
check($partial['ok'] === false && $qty($high, 10552) === 0 && $mark($high, 70) !== '1', '70级缺一件时整档撤回');
$pdo->exec("INSERT INTO item_def (id, name, stackable, max_stack, bind_type, base_holes, enabled) VALUES (10122, '印记', 1, '999999', 0, 0, 1)");
$full = LevelGift::claim($high, 70);
check($full['ok'] === true
    && $full['gains'] === ['得到【仙魔灵丹(攻)】x10', '得到〖仙魂印记〗x1']
    && $qty($high, 10552) === 10
    && $qty($high, 10122) === 1
    && $mark($high, 70) === '1', '70级两件奖励一起到账');
check(LevelGift::claim($high, 70)['ok'] === false && $qty($high, 10552) === 10, '70级重复领取不再发放');
