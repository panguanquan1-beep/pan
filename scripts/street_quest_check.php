<?php

declare(strict_types=1);

// 使用 DB_CHECK_DSN/USER/PASS 和连接级临时表，不改已导入的游戏数据。
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Module\Quest\QuestBoard;

class iniFile
{
    public function getItem($section, $name): string { return '测试角色'; }
}
function pv_info($id): array { return ['等级' => QuestDb::level($id), '玩家名字' => '测试角色']; }
function iv_h($label): string { return htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); }
function iv_link($label, $page, $arg = 0, ...$rest): string { return '<a data-cmd="' . iv_h((string)$arg) . '">' . $label . '</a>'; }

$dsn = getenv('DB_CHECK_DSN') ?: throw new RuntimeException('请指定 DB_CHECK_DSN');
$config = [];
foreach (explode(';', substr($dsn, strlen('mysql:'))) as $setting) {
    [$key, $value] = explode('=', $setting, 2) + [1 => ''];
    $config[$key] = $value;
}
$db = new mysqli($config['host'] ?? 'localhost', getenv('DB_CHECK_USER') ?: 'root', getenv('DB_CHECK_PASS') ?: '',
    $config['dbname'] ?? '', (int)($config['port'] ?? 3306), $config['unix_socket'] ?? null);
$db->set_charset('utf8mb4');
$db->query("CREATE TABLE IF NOT EXISTS map_patch_flag (k varchar(64) NOT NULL, applied_at datetime NOT NULL, PRIMARY KEY (k))");
$db->query("CREATE TABLE IF NOT EXISTS item_def (id INT PRIMARY KEY, name VARCHAR(80))");
(new ReflectionProperty(ItemDb::class, 'db'))->setValue(null, $db);
AppConfig::boot(dirname(__DIR__));
$pdo = new PDO(
    'mysql:host=' . ($config['host'] ?? '127.0.0.1') . ';port=' . (int) ($config['port'] ?? 3306) . ';dbname=' . ($config['dbname'] ?? '') . ';charset=utf8mb4',
    getenv('DB_CHECK_USER') ?: 'root',
    getenv('DB_CHECK_PASS') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
(new ReflectionProperty(Database::class, 'pdo'))->setValue(null, [ConnectionKind::Game->value => $pdo]);
foreach (['quest_yucun_0437', 'quest_yucun_0438', 'quest_shuwei_item', 'quest_shuwei_5', LibaiCampGuide::patchKey()] as $flag) PatchFlag::prime($flag);
foreach ([
    'all_zt' => 'wjid INT PRIMARY KEY, dj INT',
    'player_char' => 'player_id INT PRIMARY KEY, level INT',
    'player_quest' => 'player_id INT, quest_id INT, state VARCHAR(10), done_at DATETIME, accepted_at DATETIME, progress INT DEFAULT 0',
    'quest_def' => 'id INT PRIMARY KEY, kind VARCHAR(10), tag TEXT, name TEXT, giver_npc INT, min_level INT DEFAULT 1, in_menu INT DEFAULT 1,
                    next_id INT, descr TEXT, area TEXT, menu_loc TEXT, menu_goto TEXT,
                    goal_type VARCHAR(16) NOT NULL DEFAULT \'\', goal_ref TEXT, goal_qty INT NOT NULL DEFAULT 1',
    'npc_def' => 'id INT PRIMARY KEY, name TEXT',
] as $table => $columns) {
    $db->query("CREATE TEMPORARY TABLE $table ($columns)");
}
$db->query('INSERT INTO all_zt VALUES (10029,29),(10030,30),(10031,29)');
$db->query("INSERT INTO npc_def VALUES (2104,'新手训练员'),(2109,'西域商人'),(2108,'多宝道人')");
$db->query("INSERT INTO quest_def (id,kind,tag,name,giver_npc) VALUES
    (2103,'每日','','区域boss挑战狂人',2104),(2206,'赏金','西域','西域商人的请求',2109),(2106,'每日','洞天','洞天福地冒险',2108)");
$db->query("INSERT INTO player_quest (player_id,quest_id,state,accepted_at) VALUES (10031,2206,'active',NOW())");

$npcOffers = static function (string $page, int $pid): array {
    $cmid = 0;
    $cdid = $clj = $npc = [];
    ob_start();
    StreetFeat::$page($pid, 'fixture', $cmid, $cdid, $clj, $npc);
    ob_end_clean();
    return array_values(array_filter($npc, static fn ($value) => str_starts_with((string)$value, 'qaccept_')));
};

foreach ([10029 => false, 10030 => true] as $wjid => $visible) {
    $list = QuestBoard::hua('weijie', '');
    foreach (['xinshou' => '区域boss挑战狂人', 'xiyu' => '西域商人的请求', 'duobao' => '洞天福地冒险'] as $page => $title) {
        if (str_contains($list, $title) !== $visible || (bool)$npcOffers($page, $wjid) !== $visible) {
            throw new RuntimeException("$title 等级门槛不符");
        }
    }
}
if ($npcOffers('xiyu', 10031) !== ['qaccept_2206']) {
    throw new RuntimeException('29级仍应能访问已接的赏金任务，但不能看到新的赏金');
}
echo "通过：三组活动的未接任务在29级隐藏、30级显示，旧的已接赏金仍可访问\n";

$db->query("INSERT INTO npc_def VALUES (1390,'村长')");
$db->query("INSERT INTO quest_def (id,kind,tag,name,giver_npc,in_menu,descr,area) VALUES
    (1001,'主线','','村长的担心',1390,0,'村长：{name}，请来村长家。','东海渔村'),
    (9001,'支线','','沿途见闻',0,1,'查看后自行接取。','')");
$db->query("UPDATE quest_def SET descr='多宝道人：去第一层看看。', menu_loc='朱雀大街', menu_goto='1,6' WHERE id=2106");
$wjid = 10030;
$list = QuestBoard::hua('weijie', '');
foreach ([1001, 9001, 2103, 2206, 2106] as $qid) {
    if (!str_contains($list, 'data-cmd="mq_' . $qid . '"')) {
        throw new RuntimeException("可接任务 $qid 没有详情链接");
    }
}
$chief = QuestBoard::hua('mq', '1001');
$solo = QuestBoard::hua('mq', '9001');
$dongtian = QuestBoard::hua('mq', '2106');
if (!str_contains($chief, '任务起始NPC：村长') || !str_contains($chief, '所在地点：东海渔村')
    || !str_contains($chief, '村长：测试角色，请来村长家。') || str_contains($chief, 'data-cmd="qd_')
    || !str_contains($solo, '查看后自行接取。') || !str_contains($solo, 'data-cmd="qd_9001">接受任务')
    || !str_contains($dongtian, '去第一层看看。') || !str_contains($dongtian, 'data-cmd="mg_2106"')) {
    throw new RuntimeException('可接详情应显示任务说明和正确的接取入口');
}
if (QuestDb::state(10030, 1001) || QuestDb::state(10030, 9001)) {
    throw new RuntimeException('看列表及详情不应接取任务');
}
$wjid = 10029;
if (!str_contains(QuestBoard::hua('mq', '2106'), '当前没有这个可接任务')) {
    throw new RuntimeException('29级不能通过旧链接查看尚未解锁的可接任务');
}
echo "通过：所有可接任务都能浏览详情，查看详情不会接取任务\n";

$wjid = 10030;
$db->query("INSERT INTO player_quest (player_id,quest_id,state,accepted_at) VALUES
    (10030,2106,'active','2026-01-01 08:02:00'),(10030,1001,'active','2026-01-01 08:01:00'),
    (10030,2206,'active','2026-01-01 08:00:00')");
for ($i = 0; $i < 18; $i++) {
    $qid = 3000 + $i;
    $db->execute_query("INSERT INTO quest_def (id,kind,tag,name,giver_npc) VALUES (?,'支线','',?,0)", [$qid, "沿途任务$i"]);
    $db->execute_query("INSERT INTO player_quest (player_id,quest_id,state,accepted_at) VALUES (10030,?,'active','2026-01-01 08:03:00')", [$qid]);
}
$first = QuestBoard::hua('renwu', '');
$second = QuestBoard::hua('renwu', '1');
if (!str_contains($first, 'data-cmd="rw_2206">1.') || !str_contains($first, 'data-cmd="rw_1001">2.')
    || !str_contains($first, 'data-cmd="rw_2106">3.') || !str_contains($first, 'data-cmd="rw_3016">20.')
    || str_contains($first, '其他已接') || str_contains($first, '已接主线') || str_contains($first, 'rw_3017')
    || !str_contains($second, 'data-cmd="rw_3017">21.')) {
    throw new RuntimeException('不同类型的任务应一起按接取时间排序，跨页连续编号');
}
echo "通过：已接任务不分组，按接取时间统一排序，翻页连续编号\n";
