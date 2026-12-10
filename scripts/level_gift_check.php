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
$morning = PageRouter::resolve(814);
check($morning['action'] === 'template' && str_ends_with((string) $morning['template'], 'xy814.php'), '8点在线礼包领取页已经挂上');
check(array_keys(LevelGift::tiers()) === [10, 12, 20, 29, 30, 40, 50, 60, 70, 80, 90, 99], '等级公告顺序含12、29、90、99');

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

$setLevel($ready, 11);
$early12 = $render($ready, 12);
check(str_contains($early12, '这份等级奖励现在不能领取。'), '11级领不了12级西游币');
$setLevel($ready, 12);
$coin = $render($ready, 12);
$coinKv = $pdo->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ?');
$coinKv->execute([$ready, 'xiyou_coin']);
check(str_contains($coin, '得到西游币x1000000') && (string) $coinKv->fetchColumn() === '1000000' && $mark($ready, 12) === '1', '12级发放西游币100万');
$again12 = $render($ready, 12);
$coinKv->execute([$ready, 'xiyou_coin']);
check(str_contains($again12, '这份等级奖励现在不能领取。') && (string) $coinKv->fetchColumn() === '1000000', '12级重复领取不再加西游币');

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

$pdo->exec("INSERT INTO item_def (id, name, stackable, max_stack, bind_type, base_holes, enabled) VALUES (10140, '〖如意毫毛〗', 1, '999999', 0, 0, 1)");
$mao = $player();
$setLevel($mao, 28);
check(LevelGift::claim($mao, 29)['ok'] === false && $qty($mao, 10140) === 0, '28级领不了如意毫毛');
$setLevel($mao, 29);
$hair = LevelGift::claim($mao, 29);
check($hair['ok'] === true && $hair['gains'] === ['得到〖如意毫毛〗x1'] && $qty($mao, 10140) === 1 && $mark($mao, 29) === '1', '29级发放如意毫毛');
check(LevelGift::claim($mao, 29)['ok'] === false && $qty($mao, 10140) === 1, '29级重复领取不再发放');

$wall = $player();
$setLevel($wall, 75);
foreach ([10, 12, 20, 29, 30, 40, 50, 60, 70] as $done) {
    $pdo->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?)')->execute([$wall, LevelGift::kvKey($done), '1']);
}
check(LevelGift::nextTier($wall, 75)['lv'] === 80 && LevelGift::claim($wall, 80)['ok'] === false, '七十五级停在八十级红字，不能领');
$setLevel($wall, 99);
check(LevelGift::nextTier($wall, 99)['lv'] === 90, '九十九级、七十以前领过后露出九十级');
ob_start();
LevelGift::renderSpiritLock(98);
$silent = (string) ob_get_clean();
ob_start();
LevelGift::renderSpiritLock(99);
$locked = (string) ob_get_clean();
check($silent === '' && str_contains($locked, '系统:你已经达到99级') && str_contains($locked, '灵气封锁'), '九十九级系统提示到了才出现');

$pdo->exec("INSERT INTO item_def (id, name, stackable, max_stack, bind_type, base_holes, enabled) VALUES
    (10092, '【加持的防具宝石箱】', 1, '999999', 0, 0, 1),
    (10116, '〖灵石〗', 1, '999999', 0, 0, 1),
    (9450, '【天宫仙丹(攻)】', 1, '999999', 0, 0, 1)");
$box = LevelGift::claim($wall, 90);
check($box['ok'] === true
    && $box['gains'] === ['得到【加持的防具宝石箱】x1']
    && str_contains($box['tips'][0], '传说中的宝物')
    && $qty($wall, 10092) === 1
    && $mark($wall, 90) === '1', '90级发放加持的防具宝石箱');
$cap = LevelGift::claim($wall, 99);
check($cap['ok'] === true
    && $cap['gains'] === ['得到【天宫仙丹(攻)】x30', '得到〖灵石〗x88', '得到【加持的防具宝石箱】x2']
    && $qty($wall, 9450) === 30
    && $qty($wall, 10116) === 88
    && $qty($wall, 10092) === 3
    && $mark($wall, 99) === '1'
    && LevelGift::nextTier($wall, 99) === null, '99级三件一起到账，公告撤掉');
check(LevelGift::claim($wall, 99)['ok'] === false && $qty($wall, 10116) === 88, '99级重复领取不再发放');
