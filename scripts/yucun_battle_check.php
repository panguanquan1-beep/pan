<?php

declare(strict_types=1);

// 只使用连接级临时表。例：DB_CHECK_NAME=pan_flow_check php scripts/yucun_battle_check.php
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Config\AppConfig;
use Hxxy\Http\PageRouter;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use Hxxy\Module\Attribute\AttributeService;

function check(bool $ok, string $text): void
{
    if (!$ok) throw new RuntimeException($text);
    echo "通过：$text\n";
}

$name = getenv('DB_CHECK_NAME');
if (!$name) throw new RuntimeException('请指定 DB_CHECK_NAME');
$host = getenv('DB_CHECK_HOST') ?: 'localhost';
$port = (int)(getenv('DB_CHECK_PORT') ?: 3306);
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
(new ReflectionProperty(ItemDb::class, 'db'))->setValue(null, $db);
PatchFlag::prime('player_kv_v_text');

$monsterFields = array_map(fn($col) => "$col " . (in_array($col, ['name', 'talk'], true) ? 'TEXT' : 'BIGINT'), NpcStore::$MON_COLS);
$itemFields = explode(' ', 'color slot_id weight usable stackable level_req batch_use can_refine can_drop can_sell price trade_type gem_target bind_type max_use grade_text extra_lines set_id punch_holes');
$tables = [
    'monster_def' => 'id INT PRIMARY KEY, ' . implode(', ', $monsterFields),
    'player_kv' => 'player_id INT, k VARCHAR(32), v TEXT, PRIMARY KEY (player_id, k)',
    'player_char' => 'player_id INT PRIMARY KEY, level INT, exp BIGINT',
    'all_zt' => 'wjid INT PRIMARY KEY, dj INT, bbrl INT',
    'player_quest' => 'player_id INT, quest_id INT, state VARCHAR(10), PRIMARY KEY (player_id, quest_id)',
    'game_state_store' => 'path_hash CHAR(64) PRIMARY KEY, path_key TEXT, data_json TEXT, raw_text TEXT, source_md5 CHAR(32), updated_at DATETIME',
    'game_state_text' => 'path_hash CHAR(64) PRIMARY KEY, text_value TEXT',
    'game_state_kv' => 'path_hash CHAR(64), section_name VARCHAR(80), field_name VARCHAR(80), field_value TEXT, seq INT',
    'player_item' => 'id INT PRIMARY KEY, player_id INT, item_id INT, location VARCHAR(10), qty INT, created_at DATETIME',
    'player_item_gem' => 'player_item_id INT',
    'item_def' => 'id INT PRIMARY KEY, name TEXT, category_id INT, effect_type TEXT, ' . implode(', ', array_map(fn($col) => "$col TEXT", $itemFields)),
];
foreach ($tables as $table => $fields) $db->query("CREATE TEMPORARY TABLE $table ($fields) ENGINE=InnoDB");
$pdo->exec('CREATE TEMPORARY TABLE xy_player_jnn (id INT AUTO_INCREMENT PRIMARY KEY, wjid INT, jnid INT, jndj INT, jnjy INT)');
$pdo->exec('CREATE TEMPORARY TABLE xy_player_wp (wjid INT, wpid INT, wpsl INT, wpfl INT)');
$pdo->exec('CREATE TEMPORARY TABLE xy_player_table_map (legacy_prefix VARCHAR(32), shared_table VARCHAR(32), enabled INT)');

$db->query("INSERT INTO monster_def (id,name,lv,hp,maxhp,atk,atk_min,matk,def,mdef,self_heal,ind_def,fire_atk,exp)
    VALUES (337,'海贼',5,150,150,248,200,176,122,122,200,200,200,15),
           (338,'海贼头子',10,800,800,330,200,300,200,200,100,100,100,70)");
$npcc = 337;
require AppConfig::playRoot() . '/Dialogue/NpcCombatLoader.php';
require_once AppConfig::playRoot() . '/Battle/group_battle.php';
check([$nhp, $ngj, $nmg, $nfy, $nmf, $natkmin, $nselfheal, $ninddef, $nhg, $npjy] === [120, 10, 8, 36, 36, 10, 0, 0, 0, 15],
    '普通海贼开战时降低生命、攻防，不更改经验');
$companion = gb_attr_from_row(NpcStore::combat(337), 337);
check($companion['hp'] === 120 && $companion['攻击'] === 10 && NpcStore::combat(338)['atk'] === 330,
    '群战海贼使用相同参数，海贼头子不变');
$base = AttributeService::kai()->diShu(1, 0);
$starter = ['等级' => 1, 'maxHP' => $base['hp'], 'max攻击' => $base['atk'], 'max防御' => $base['def']];
$opts = ['basic_attack' => true, 'forced_hit' => true, 'forced_no_crit' => true];
$hit = combat_calc_damage_v2($starter, $companion, $opts + ['npc_id' => 337]);
$counter = combat_calc_damage_v2($companion, $starter, $opts + ['attacker_kind' => 'monster', 'defender_kind' => 'player']);
check($hit['damage'] >= $companion['hp'] && 3 * $counter['damage'] < $base['hp'],
    '新手无装备的普攻命中可击败海贼，也扛得住三只海贼同轮反击');
$ongoing = new class {
    public array $cats = [
        '怪物编号' => ['1号' => 337, '2号' => 337, '3号' => 338],
        '怪物1号属性' => ['hp' => 25, '攻击' => 75, 'max攻击' => 75, '魔攻' => 65, 'max魔攻' => 65, '冰攻' => 12, '火攻' => 9, '雷攻' => 7],
        '怪物2号属性' => ['hp' => 11, '攻击' => 5, 'max攻击' => 5, '魔攻' => 3, 'max魔攻' => 3],
        '怪物3号属性' => ['hp' => 800, '攻击' => 330, 'max攻击' => 330, '魔攻' => 200, 'max魔攻' => 200],
    ];
    public function getItem($category, $field) { return $this->cats[$category][$field] ?? null; }
    public function getCategory($category) { return $this->cats[$category] ?? []; }
    public function updItem($category, $items) { foreach ($items as $field => $value) $this->cats[$category][$field] = $value; return true; }
};
gb_sync_indie_heal($ongoing);
$first = $ongoing->cats['怪物1号属性'];
$second = $ongoing->cats['怪物2号属性'];
$boss = $ongoing->cats['怪物3号属性'];
check($first['hp'] === 25 && (int)$first['攻击'] === 10 && (int)$first['max攻击'] === 10
    && (int)$first['魔攻'] === 8 && (int)$first['max魔攻'] === 8 && (int)$first['冰攻'] === 0,
    '进行中的海贼下一动改用新攻击，当前血量保持');
check($second['hp'] === 11 && (int)$second['攻击'] === 5 && (int)$second['魔攻'] === 3,
    '已经低于新上限的海贼攻击不会被抬高');
check($boss['hp'] === 800 && $boss['攻击'] === 330 && $boss['魔攻'] === 200,
    '海贼头子的攻击和血量都保持原值');

$wjid = random_int(99000000, 99999999);
$chest = ['id' => 90020, 'name' => '？宝箱'];
$pirate = ['id' => 337, 'name' => '海贼'];
$mapNpcs = [$chest, $pirate, $chest];
check(QuestCargoChest::applyToNpcs($mapNpcs, $wjid, 0, 33) === [$pirate], '没有接任务时隐藏宝箱');
$db->query("INSERT INTO player_quest VALUES ($wjid,1103,'active')");
check(QuestCargoChest::applyToNpcs($mapNpcs, $wjid, 0, 33) === [$chest, $pirate]
    && QuestCargoChest::applyToNpcs($mapNpcs, $wjid, 0, 35) === [$pirate], '接任务后只显示首箱，且不重复显示');
QuestCargoChest::onWin($wjid, 90020, 0, 39);
check(!QuestCargoChest::got($wjid), '不能跳过前面的宝箱');
foreach ([33, 35, 37, 39] as $tile) {
    check(QuestCargoChest::visible($wjid, 0, $tile), "轮到宝箱 $tile");
    QuestCargoChest::onWin($wjid, 90020, 0, $tile);
    QuestCargoChest::onWin($wjid, 90020, 0, $tile);
}
check(QuestCargoChest::nextTile($wjid) === null && count(QuestCargoChest::got($wjid)) === 4, '四个宝箱拿齐后全部隐藏');
PlayerDb::set($wjid, QuestCargoChest::KV, '35,39');
QuestCargoChest::onWin($wjid, 90020, 0, 33);
check(QuestCargoChest::nextTile($wjid) === 37, '旧存档跳过已经开过的宝箱');

chdir(AppConfig::playRoot());
$lockDir = AppConfig::playRoot() . '/ache/' . $wjid;
if (file_exists($lockDir)) throw new RuntimeException('测试角色的锁目录已存在');
register_shutdown_function(static function () use ($lockDir, $wjid): void {
    @unlink("$lockDir/{$wjid}_lock.txt");
    @rmdir($lockDir);
});
$a1 = 'fixture';
$npcIniPath = "ache/$wjid/npc.ini";
PlayerStore::$disabled = true;
DbIniStore::save($npcIniPath, ['怪物编号' => ['1号' => 337], '怪物1号属性' => ['hp' => 25], '怪物2号属性' => ['初始' => 10]]);
DbIniStore::save("ache/$wjid/zt.ini", ['玩家信息' => ['红' => 100, '等级' => 4, '背包容量' => 1000150]]);
DbIniStore::save("ache/$wjid/user.ini", ['地图坐标' => ['x' => 0, 'y' => 39], '最后页面id' => ['页面id' => 2]]);
$db->query("INSERT INTO player_char VALUES ($wjid,4,0)");
$db->query("INSERT INTO all_zt VALUES ($wjid,4,1000150)");
$db->query("INSERT INTO item_def (id,name,category_id,effect_type) VALUES (246,'云南白药',3,'heal')");
$db->query("INSERT INTO player_item (id,player_id,item_id,location,qty) VALUES (1,$wjid,246,'bag',2)");
$pdo->exec("INSERT INTO xy_player_jnn (wjid,jnid,jndj,jnjy) VALUES ($wjid,1,1,0),($wjid,3,1,0)");
PlayerDb::set($wjid, 'jn_default', '1');

function openPage(int $page, int|string $arg): string
{
    global $cmid, $cdid, $clj, $npc, $wjid, $a1, $fp, $zsspd;
    $cmid = 0;
    $cdid = $clj = $npc = [];
    $npcc = $arg;
    $route = PageRouter::resolve($page);
    if ($route['action'] !== 'template') throw new RuntimeException("页面 $page 未注册");
    ob_start();
    try {
        include $route['template'];
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

$menu = openPage(15, 2);
check(str_contains($menu, '捕捉') && str_contains($menu, '云南白药') && end($clj) === 10,
    '战斗快捷选择页能显示已学技能和背包药品，返回当前战斗');
check(str_contains(openPage(15, '1_drug_246'), '已设为：云南白药') && PlayerDb::get($wjid, 'jn_default', '') === '',
    '设置第1格药品时旧默认技能不再覆盖它');
check(str_contains(openPage(15, '2_skill_3'), '已设为：捕捉') && str_contains(openPage(15, '2_drug_247'), '已不可用'),
    '能设置捕捉，不能绑定背包里没有的药品');
check(str_contains(openPage(14, 0), '捕捉') && end($clj) === 10, '设置总览保留已存快捷，仍可回到战斗');
$saved = new iniFile("ache/$wjid/zd.ini");
check((int)$saved->getItem('快捷分类', '快捷1') === 2 && (int)$saved->getItem('快捷分类', '快捷2') === 3
    && (int)(new iniFile($npcIniPath))->getItem('怪物1号属性', 'hp') === 25, '设置各快捷位不会覆盖彼此或重置怪物生命');
check(str_contains(openPage(10, 90020), '暂时没有可打开的宝箱') && end($clj) === 2, '未轮到的宝箱不能通过旧链接开战');

$jnfor = 1;
$yymid = 10;
$jnid = $jnfl = 0;
ob_start();
$jn = 2;
include './Battle/jnxx.php';
ob_end_clean();
check(end($clj) === 15 && end($npc) === 2, '战斗中的玩家快捷空位打开设置页');
ob_start();
$jn = 8;
include './Battle/jnxx.php';
ob_end_clean();
check(end($clj) === 804 && end($npc) === 8 && PageRouter::resolve(804)['action'] === 'template',
    '普通战斗中的宠物快捷位打开宠物药品选择');
check(DbIniStore::flushAll(), '快捷设置及战斗状态成功写入数据库');
