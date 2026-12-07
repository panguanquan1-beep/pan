<?php

declare(strict_types=1);

// 使用 DB_CHECK_DSN/USER/PASS 和连接级临时表，不改已导入的游戏数据。
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Module\Quest\QuestBoard;

class iniFile
{
    public function getItem($section, $name): string { return '测试角色'; }
}
function pv_info($id): array { return ['等级' => QuestDb::level($id)]; }
function iv_h($label): string { return htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); }
function iv_link($label, ...$args): string { return $label; }

$dsn = getenv('DB_CHECK_DSN') ?: throw new RuntimeException('请指定 DB_CHECK_DSN');
$config = [];
foreach (explode(';', substr($dsn, strlen('mysql:'))) as $setting) {
    [$key, $value] = explode('=', $setting, 2) + [1 => ''];
    $config[$key] = $value;
}
$db = new mysqli($config['host'] ?? 'localhost', getenv('DB_CHECK_USER') ?: 'root', getenv('DB_CHECK_PASS') ?: '',
    $config['dbname'] ?? '', (int)($config['port'] ?? 3306), $config['unix_socket'] ?? null);
$db->set_charset('utf8mb4');
(new ReflectionProperty(ItemDb::class, 'db'))->setValue(null, $db);
foreach (['quest_yucun_0437', 'quest_yucun_0438', LibaiCampGuide::patchKey()] as $flag) PatchFlag::prime($flag);
foreach ([
    'all_zt' => 'wjid INT PRIMARY KEY, dj INT',
    'player_char' => 'player_id INT PRIMARY KEY, level INT',
    'player_quest' => 'player_id INT, quest_id INT, state VARCHAR(10), done_at DATETIME, accepted_at DATETIME, progress INT DEFAULT 0',
    'quest_def' => 'id INT PRIMARY KEY, kind VARCHAR(10), tag TEXT, name TEXT, giver_npc INT, min_level INT DEFAULT 1, in_menu INT DEFAULT 1, next_id INT',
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
