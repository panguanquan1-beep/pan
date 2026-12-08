<?php

declare(strict_types=1);

// 只使用连接级临时表，不改已导入的游戏数据。
// 例：DB_CHECK_DSN='mysql:dbname=hxxy;charset=utf8mb4' php scripts/yucun_quest_check.php
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Module\Menpai\Gate;
use Hxxy\Module\Quest\QuestService;
use Hxxy\Module\Quest\StreetQuest;
use Hxxy\Player\BagService;

// 测试只核对角色表，不触碰游戏运行时的状态缓存。
class PlayerStore
{
    public static function match($path): array { return [0, 'test']; }
}
class PlayerStateDb
{
    public static function exists($player, $domain): bool { return false; }
    public static function delete($player, $domain): bool { return true; }
}

function check(bool $ok, string $text): void
{
    if (!$ok) throw new RuntimeException($text);
    echo "通过：$text\n";
}

$dsn = getenv('DB_CHECK_DSN');
if ($dsn === false || $dsn === '') throw new RuntimeException('请指定 DB_CHECK_DSN');
$user = getenv('DB_CHECK_USER') ?: 'root';
$pass = getenv('DB_CHECK_PASS') ?: '';
$db = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
(new ReflectionProperty(Database::class, 'pdo'))->setValue(null, [ConnectionKind::Game->value => $db]);
$tables = [
    'all_zt' => 'wjid INT PRIMARY KEY, dj INT, bbrl INT DEFAULT 1000000',
    'player_char' => 'player_id INT PRIMARY KEY, level INT, exp BIGINT',
    'player_quest' => 'player_id INT, quest_id INT, state VARCHAR(10), progress INT DEFAULT 0, progress_json TEXT, accepted_at DATETIME DEFAULT CURRENT_TIMESTAMP, done_at DATETIME, PRIMARY KEY (player_id, quest_id)',
    'player_state_kv' => 'player_id INT, domain VARCHAR(20), section_name VARCHAR(20), field_name VARCHAR(20), field_value TEXT, seq INT, PRIMARY KEY (player_id, domain, section_name, field_name)',
    'player_kv' => 'player_id INT, k VARCHAR(32), v TEXT, PRIMARY KEY (player_id, k)',
    'player_item' => "id INT AUTO_INCREMENT PRIMARY KEY, player_id INT, item_id INT, location VARCHAR(10) DEFAULT 'bag', qty INT, locked INT DEFAULT 0",
    'item_log' => 'player_id INT, item_id INT, player_item_id INT, location VARCHAR(20), delta INT, qty_after INT, reason TEXT, operator TEXT',
    'item_def' => 'id INT PRIMARY KEY, name TEXT',
    'monster_def' => 'id INT PRIMARY KEY, name TEXT',
    'quest_def' => "id INT PRIMARY KEY, kind VARCHAR(10), next_id INT, in_menu INT DEFAULT 0, goal_type VARCHAR(10), goal_ref VARCHAR(512), goal_qty INT DEFAULT 1,
                    min_level INT DEFAULT 1, done_level INT DEFAULT 0, accept_exp INT DEFAULT 0, reward_exp INT DEFAULT 0, reward_silver INT DEFAULT 0,
                    name TEXT, giver_npc INT DEFAULT 0, area TEXT, descr TEXT, done_text TEXT",
];
foreach ($tables as $table => $columns) {
    $db->exec("CREATE TEMPORARY TABLE $table ($columns) ENGINE=InnoDB");
}
$db->exec("INSERT INTO quest_def (id,kind,next_id,goal_type,goal_ref,min_level,accept_exp,reward_exp) VALUES
    (1002,'主线',1003,'kill','336',1,0,500),
    (1003,'主线',NULL,'kill','445',1,0,500),
    (1006,'主线',1007,'talk','1390',3,0,0),
    (1007,'主线',1008,'none','',9,800,0),
    (1008,'主线',NULL,'item','9402',9,200,1790),
    (1101,'支线',NULL,'talk','30322',1,0,2000),
    (1102,'支线',NULL,'talk','8',1,0,1200),
    (1010,'主线',NULL,'none','',1,0,1500),
    (9,'主线',NULL,'kill','337',1,0,100)");
$db->exec("INSERT INTO item_def VALUES (9402,'船票')");
$db->exec("INSERT INTO monster_def VALUES (336,'潮水螃蟹'),(445,'【大螃蟹】'),(90001,'螃蟹')");
$db->exec("UPDATE quest_def SET giver_npc=1390, area='东海渔村', descr='', done_text='' WHERE id IN (1002,1003)");
$db->exec("UPDATE quest_def SET in_menu=1, name='螃蟹泛滥' WHERE id=1002");
$db->exec("UPDATE quest_def SET name='大螃蟹' WHERE id=1003");
$db->exec("UPDATE quest_def SET giver_npc=1393, area='东海渔村', name='坐船去长安', descr='', done_text='' WHERE id=1008");
$db->exec("UPDATE quest_def SET name='教训海贼', giver_npc=35, goal_qty=3, reward_exp=100 WHERE id=9");

$bag = new BagService($db);
$quest = new QuestService($bag);
$addPlayer = static function (int $id, int $level, int $exp) use ($db): void {
    $db->prepare('INSERT INTO player_char VALUES (?, ?, ?)')->execute([$id, $level, $exp]);
    $db->prepare('INSERT INTO all_zt (wjid,dj) VALUES (?, ?)')->execute([$id, $level]);
};
$active = static function (int $pid, int $qid) use ($db): void {
    $db->prepare("INSERT INTO player_quest (player_id,quest_id,state,progress) VALUES (?, ?, 'active', 1)")->execute([$pid, $qid]);
};
$stats = static function (int $pid) use ($db): array {
    $q = $db->prepare('SELECT level, exp FROM player_char WHERE player_id=?');
    $q->execute([$pid]);
    return array_map('intval', $q->fetch());
};

$addPlayer(10000, 8, 5700);
$active(10000, 1101);
$active(10000, 1006);
check($quest->jiao(10000, 1101)->shouCi && $stats(10000)['level'] === 9, '小兰任务仍正常发经验并升级');
check($quest->jiao(10000, 1006)->shouCi && $stats(10000)['level'] === 9
    && $db->query("SELECT state FROM player_quest WHERE player_id=10000 AND quest_id=1008")->fetchColumn() === 'active',
    '交完村长主线后停在9级，自动接到坐船任务');

$addPlayer(10001, 7, 500);
$active(10001, 1006);
check($quest->jiao(10001, 1006)->shouCi && $stats(10001)['level'] === 9, '不额外刷怪也能到9级接出村任务');

$addPlayer(10002, 9, 9000);
$active(10002, 1102);
$active(10002, 1008);
$res = $quest->jiao(10002, 1102);
check(str_contains($res->html, '经验+410<') && $stats(10002) === ['level'=>9,'exp'=>9410], '后交渔村支线仍停在9级');
check(!$quest->jiao(10002, 1008)->ok && !Gate::canSail(10002), '没交船票不能升级或传送');
$db->exec('INSERT INTO player_item (player_id,item_id,qty) VALUES (10002,9402,1)');
$db->exec("INSERT INTO player_kv VALUES (10002,'qacc_1008','0')");
$res = $quest->jiao(10002, 1008);
check($res->shouCi && str_contains($res->html, '经验+1790<') && Gate::canSail(10002)
    && $stats(10002) === ['level'=>10,'exp'=>0], '交票扣除物品并刚好升到10级，解锁坐船');
check(!$quest->jiao(10002, 1008)->shouCi && $stats(10002) === ['level'=>10,'exp'=>0]
    && (int) $db->query('SELECT COUNT(*) FROM player_item WHERE player_id=10002')->fetchColumn() === 0, '重复交票不再扣物品或发奖');

$addPlayer(10003, 9, 11199);
$active(10003, 1008);
$db->exec('INSERT INTO player_item (player_id,item_id,qty) VALUES (10003,9402,1)');
check(str_contains($quest->jiao(10003, 1008)->html, '经验+1<') && $stats(10003) === ['level'=>10,'exp'=>0], '已有较多打怪经验时只补差额');

$addPlayer(10004, 10, 350);
$active(10004, 1008);
$active(10004, 1010);
$db->exec('INSERT INTO player_item (player_id,item_id,qty) VALUES (10004,9402,1)');
check($quest->jiao(10004, 1008)->shouCi && $stats(10004) === ['level'=>10,'exp'=>350], '已达10级的旧存档不扣已有经验');
check($quest->jiao(10004, 1010)->shouCi && $stats(10004) === ['level'=>10,'exp'=>1850], '长安任务仍按原奖励发经验');

$addPlayer(10005, 5, 0);
$crabState = static function (int $id) use ($db): mixed {
    return $db->query('SELECT state FROM player_quest WHERE player_id=10005 AND quest_id=' . $id)->fetchColumn();
};
// 旧 NPC 页面通过 mysqli 查任务；夹具用同一 PDO 临时表提供这部分只读数据。
class QuestDb
{
    public static PDO $db;

    public static function npcAt($npc, $x, $y): int { return (int)$npc; }
    public static function rows2name($npc): string { return self::npcName($npc); }
    public static function npcName($npc): string
    {
        return match ((int)$npc) { 1390 => '村长', 1393 => '码头船夫', default => '强壮的渔夫' };
    }
    public static function def($id): ?array
    {
        $st = self::$db->prepare('SELECT * FROM quest_def WHERE id=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
    public static function level($pid): int { return 5; }
    public static function talkPending($pid, $npc): ?array { return null; }
    public static function sub($text, $name): string { return $text; }
    public static function talkPageView($text, $id, $kind): array { return ['text' => $text, 'last' => true]; }
    public static function canContinueMainlineAt($pid, $level, $npc, $qid): bool
    {
        $next = (int)(self::def($qid)['next_id'] ?? 0);
        return in_array($next, array_map('intval', array_column(self::availableAt($pid, $level, $npc), 'id')), true);
    }

    public static function completableAt($pid, $npc): array
    {
        return array_filter(self::activeAt($pid, $npc), static fn ($q) => $q['progress'] >= $q['goal_qty']);
    }

    public static function activeAt($pid, $npc): array
    {
        $st = self::$db->prepare("SELECT q.*, p.progress FROM quest_def q JOIN player_quest p ON q.id=p.quest_id
            WHERE q.giver_npc=? AND p.player_id=? AND p.state='active'");
        $st->execute([$npc, $pid]);
        return $st->fetchAll();
    }

    public static function availableAt($pid, $level, $npc): array
    {
        $st = self::$db->prepare("SELECT q.* FROM quest_def q LEFT JOIN quest_def pre ON pre.next_id=q.id
            LEFT JOIN player_quest p ON p.quest_id=pre.id AND p.player_id=?
            LEFT JOIN player_quest own ON own.quest_id=q.id AND own.player_id=?
            WHERE q.giver_npc=? AND own.quest_id IS NULL AND (p.state='done' OR (pre.id IS NULL AND q.in_menu=1))");
        $st->execute([$pid, $pid, $npc]);
        return $st->fetchAll();
    }
}
class Zhuanzhi39
{
    public static function handleNpc($pid, $npc, $nid): ?string { return null; }
}
function pv_info($pid): array { return ['玩家名字' => '测试角色']; }
function pv_pos($pid): string { return $GLOBALS['fixturePos']; }

QuestDb::$db = $db;
$npcPage = static function (int $pid, int $npcc): string {
    global $wjid, $a1;
    $wjid = $pid;
    $a1 = 'fixture';
    $GLOBALS['fixturePos'] = match ($npcc) { 1390 => '0,1', 1393 => '0,6', default => '0,2' };
    ob_start();
    require dirname(__DIR__) . '/src/Game/Page/xy007_quest.php';
    return ob_get_clean();
};
$here = getcwd();
chdir(dirname(__DIR__) . '/src/Game');
check($npcPage(10005, 30309) === '' && $crabState(1002) === false, '强壮的渔夫不发布村长的螃蟹任务');
$npcPage(10005, 1390);
check($crabState(1002) === 'active', '村长发布螃蟹泛滥');
$quest->jiShaNei(10005, [336]);
check($quest->jiaoSha(10005) === '' && $npcPage(10005, 30309) === '' && $crabState(1002) === 'active'
    && $stats(10005)['exp'] === 0,
    '打完潮水螃蟹先记进度，只能回村长处交任务');
$turnIn = $npcPage(10005, 1390);
check($crabState(1002) === 'done' && $crabState(1003) === false
    && str_contains($turnIn, '完成任务【螃蟹泛滥】') && str_contains($turnIn, '>继续</a>')
    && str_contains($turnIn, '经验+500') && $stats(10005)['exp'] === 500
    && !str_contains($turnIn, '大螃蟹'), '村长收任务才发潮水螃蟹奖励，交付页不包含大螃蟹接取内容');
check($quest->jiShaNei(10005, [445]) === '' && $crabState(1003) === false, '打大螃蟹不会跳过接任务页');
$acceptBoss = $npcPage(10005, 1390);
check(str_contains($acceptBoss, '任务已接取，去未知巢穴挑战【大螃蟹】')
    && !str_contains($acceptBoss, '螃蟹泛滥') && $crabState(1003) === 'active'
    && str_contains($quest->jiShaNei(10005, [445]), '大螃蟹'), '下一页接取后才能推进大螃蟹任务');
check($quest->jiaoSha(10005) === '' && $crabState(1003) === 'active' && $stats(10005)['exp'] === 500,
    '击杀大螃蟹只记进度，胜利页不发任务奖励');
$bossTurnIn = $npcPage(10005, 1390);
check(str_contains($bossTurnIn, '经验+500') && $crabState(1003) === 'done'
    && !$quest->jiao(10005, 1003)->shouCi && $stats(10005)['exp'] === 1000, '大螃蟹交任务才发奖且不重复发放');
$db->exec("INSERT INTO quest_def (id,kind,next_id,goal_type,goal_ref,min_level,accept_exp,reward_exp,giver_npc,name,done_text,area) VALUES
    (1005,'主线',1007,'kill','445',1,0,500,1390,'大螃蟹','这下好了，解决了螃蟹祸患。','东海渔村')");
$addPlayer(10015, 9, 0);
$active(10015, 1005);
$bossHint = $npcPage(10015, 1390);
check(str_contains($bossHint, '这下好了，解决了螃蟹祸患。')
    && str_contains($bossHint, '下一步：去找' . QuestDb::npcName(1393) . '。')
    && $db->query("SELECT state FROM player_quest WHERE player_id=10015 AND quest_id=1008")->fetchColumn() === 'active',
    '交完大螃蟹要提示去找船夫，并接到坐船任务');

$addPlayer(10013, 4, 0);
$db->exec("INSERT INTO player_quest (player_id,quest_id,state,progress) VALUES (10013, 9, 'active', 3)");
check($quest->jiaoSha(10013) === '' && $stats(10013) === ['level' => 4, 'exp' => 0]
    && $db->query("SELECT state FROM player_quest WHERE player_id=10013 AND quest_id=9")->fetchColumn() === 'active',
    '教训海贼打够了也不在胜利页自动完成');
check($quest->jiao(10013, 9)->shouCi && $stats(10013)['exp'] === 100
    && $db->query("SELECT state FROM player_quest WHERE player_id=10013 AND quest_id=9")->fetchColumn() === 'done',
    '教训海贼要跟大宝交任务才发奖励');

$addPlayer(10010, 5, 0);
$db->exec("UPDATE quest_def SET goal_ref='90001', reward_exp=0 WHERE id=1002");
$db->exec("UPDATE quest_def SET giver_npc=30309 WHERE id=1003");
$npcPage(10010, 1390);
$quest->jiShaNei(10010, [90001]);
check($quest->jiaoSha(10010) === '', '沿用螃蟹泛滥任务名的配置也在村长处手动交付');
$otherNpc = $npcPage(10010, 1390);
check(str_contains($otherNpc, '下一步：去找强壮的渔夫。') && !str_contains($otherNpc, '>继续</a>')
    && !str_contains($otherNpc, '大螃蟹') && str_contains($npcPage(10010, 30309), '任务已接取，去未知巢穴挑战【大螃蟹】'),
    '如果大螃蟹由另一位NPC发布，村长只提示去哪，仍在另一页接取');
$db->exec("INSERT INTO quest_def (id,kind,next_id,goal_type,goal_qty,giver_npc,name,descr,done_text) VALUES
    (3011,'支线',3012,'kill',1,88001,'同人第一句','第一句','第一句说完'),
    (3012,'支线',NULL,'kill',1,88001,'同人第二句','第二句还是村长说的','')");
$addPlayer(10014, 5, 0);
$db->exec("INSERT INTO player_quest (player_id,quest_id,state,progress) VALUES (10014, 3011, 'active', 1)");
$sameNpc = $npcPage(10014, 88001);
$sameNext = $npcPage(10014, 88001);
check(str_contains($sameNpc, '第一句说完') && str_contains($sameNpc, '>继续</a>') && !str_contains($sameNpc, '第二句还是村长说的')
    && str_contains($sameNext, '第二句还是村长说的') && !str_contains($sameNext, '>继续</a>'),
    '同一个NPC的下一句用继续接着说，说完才返回游戏');
$addPlayer(10006, 10, 0);
$active(10006, 1008);
$db->exec('INSERT INTO player_item (player_id,item_id,qty) VALUES (10006,9402,1)');
$shipPage = $npcPage(10006, 1393);
chdir($here);
check(str_contains($shipPage, '南城客栈（免费）') && Gate::canSail(10006), '不再需要补经验的旧角色交票后仍显示去南城客栈的链接');

$streetIds = StreetQuest::lockedAt(29);
$streetInsert = $db->prepare('INSERT INTO quest_def (id,kind,goal_type,goal_ref,in_menu) VALUES (?,?,?,?,1)');
foreach ($streetIds as $id) {
    $streetInsert->execute([$id, '每日', 'kill', $id === StreetQuest::BOSS_CHALLENGE ? '445:1:【大螃蟹】,31130:1:【千面塔妖】' : '31101']);
}
$addPlayer(10011, 29, 0);
$addPlayer(10012, 30, 0);
$streetState = static function (int $pid): array {
    $st = QuestDb::$db->prepare('SELECT quest_id FROM player_quest WHERE player_id=? ORDER BY quest_id');
    $st->execute([$pid]);
    return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
};
foreach ($streetIds as $id) {
    check(!$quest->jie(10011, $id, true)->ok, "29级不能直接接活动任务 $id");
}
check($quest->jiShaNei(10011, [445, 31101]) === '' && $streetState(10011) === [], '29级打怪不会自动接到三组活动任务');
check($quest->jiShaNei(10012, [445, 31130]) === '' && $streetState(10012) === [], '30级打区域Boss仍不会自动接挑战日常');
check($quest->jie(10012, StreetQuest::BOSS_CHALLENGE, true)->shouCi
    && str_contains($quest->jiShaNei(10012, [445]), '大螃蟹'), '30级手动接了挑战日常后才累计区域Boss进度');
foreach ([2101, 2104, 2206, 2106] as $id) {
    check($quest->jie(10012, $id, true)->shouCi, "30级可接活动任务 $id");
}
$active(10011, 2106);
$quest->jiShaNei(10011, [31101]);
check($streetState(10011) === [2106], '保留低等级旧角色已经接到的任务，不顺带接其它任务');

class MapStore
{
    public static function hasZone($x): bool { return (int)$x === 0; }
    public static function loc($x, $y): ?array
    {
        $village = require dirname(__DIR__) . '/src/Game/World/data/xsc.php';
        return $village[$y] ?? null;
    }
}
$travel = QuestTravel::get(['id' => 1101, 'quick_dtx' => null, 'quick_dty' => null, 'quick_fee' => 0]);
check($travel === ['dtx'=>0,'dty'=>15,'fee'=>100]
    && in_array(30322, array_column(MapStore::loc(0, $travel['dty'])['npcs'], 'id'), true), '小兰快传的落点有小海龟欢欢');
$ship = require dirname(__DIR__) . '/src/Game/World/teleport_data.php';
check($ship[500]['dtx'] === 1 && $ship[500]['dty'] === 96, '船夫传送落点仍是长安南城客栈');

// 状态页用另一条 mysqli 连接；同样只用连接级临时表，模拟重新打开状态页。
$mysql = [];
foreach (explode(';', substr($dsn, strlen('mysql:'))) as $setting) {
    [$key, $value] = explode('=', $setting, 2) + [1 => ''];
    $mysql[$key] = $value;
}
$legacy = new mysqli($mysql['host'] ?? 'localhost', $user, $pass, $mysql['dbname'] ?? '',
    (int)($mysql['port'] ?? 3306), $mysql['unix_socket'] ?? null);
(new ReflectionProperty(Database::class, 'gameMysqli'))->setValue(null, $legacy);
foreach (['all_zt', 'player_char', 'player_quest'] as $table) {
    $legacy->query("CREATE TEMPORARY TABLE $table ({$tables[$table]}) ENGINE=InnoDB");
}
$legacy->query('INSERT INTO all_zt (wjid,dj) VALUES (10007,9),(10008,10),(10009,11)');
$legacy->query('INSERT INTO player_char VALUES (10007,9,9410),(10008,10,0),(10009,11,350)');
$legacy->query("INSERT INTO player_quest (player_id,quest_id,state) VALUES
    (10007,1007,'done'),(10007,1103,'done'),(10008,1007,'done'),(10008,1008,'done'),(10009,1008,'done')");
check(PlayerDb::reconcileLevel(10007) === 9, '交完货物后打开状态页仍是9级');
check(PlayerDb::reconcileLevel(10008) === 10, '交完船票后打开状态页仍是10级');
check(PlayerDb::reconcileLevel(10009) === 11
    && (int)$legacy->query('SELECT exp FROM player_char WHERE player_id=10009')->fetch_column() === 350,
    '状态页同步不会降低旧角色已有等级或经验');
