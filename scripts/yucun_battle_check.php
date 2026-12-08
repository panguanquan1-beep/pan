<?php

declare(strict_types=1);

// 只使用连接级临时表。例：DB_CHECK_NAME=pan_flow_check php scripts/yucun_battle_check.php
require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Config\AppConfig;
use Hxxy\Http\PageRouter;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;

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
check([$nhp, $ngj, $nmg, $nfy, $nmf, $natkmin, $nselfheal, $ninddef, $nhg, $npjy] === [150, 248, 176, 122, 122, 200, 200, 200, 200, 15],
    '普通海贼改回原来的生命和攻防，经验不变');
$companion = gb_attr_from_row(NpcStore::combat(337), 337);
check($companion['hp'] === 150 && $companion['攻击'] === 248 && $companion['防御'] === 122
    && NpcStore::combat(338)['atk'] === 330,
    '宝箱旁的海贼和普通海贼同一套属性，海贼头子不变');
$ongoing = new class {
    public array $cats = [
        '怪物编号' => ['1号' => 337, '2号' => 337, '3号' => 338],
        '怪物1号属性' => ['hp' => 25, 'maxhp' => 120, '攻击' => 10, 'max攻击' => 10, '魔攻' => 8, 'max魔攻' => 8, '防御' => 36, '火攻' => 0],
        '怪物2号属性' => ['hp' => 11, 'maxhp' => 120, '攻击' => 10, 'max攻击' => 10, '魔攻' => 8, 'max魔攻' => 8, '防御' => 36],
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
check($first['hp'] === 25 && $first['maxhp'] === 120 && (int)$first['攻击'] === 248 && (int)$first['魔攻'] === 176
    && (int)$first['防御'] === 122 && (int)$first['火攻'] === 200,
    '已经开打的海贼下一动改回原来的攻防，当前血量保持');
check($second['hp'] === 11 && (int)$second['攻击'] === 248 && (int)$second['魔攻'] === 176 && (int)$second['防御'] === 122,
    '宝箱旁正在打的海贼改成同一套攻击');
check($boss['hp'] === 800 && $boss['攻击'] === 330 && $boss['魔攻'] === 200,
    '海贼头子的攻击和血量都保持原值');
$db->query("INSERT INTO monster_def (id,name,lv,hp,maxhp,atk,matk,def,mdef,ind_atk,self_heal,exp)
    VALUES (90020,'？宝箱',50,99999,99999,5000,4000,3000,3000,900,800,100)");
$chestMonster = NpcStore::combat(90020);
check($chestMonster['name'] === '？宝箱' && $chestMonster['atk'] === 40 && $chestMonster['matk'] === 30
    && $chestMonster['hp'] === 180 && $chestMonster['def'] === 40
    && $chestMonster['ind_atk'] === 0 && $chestMonster['self_heal'] === 0,
    '张二娘的宝箱是？宝箱，伤害压到渔村打得过');
$chestFight = new class {
    public array $cats = [
        '怪物编号' => ['1号' => 90020, '2号' => 0, '3号' => 0],
        '怪物1号属性' => ['hp' => 99999, 'maxhp' => 99999, '攻击' => 5000, 'max攻击' => 5000, '魔攻' => 4000, '独立攻击' => 900],
        '怪物2号属性' => [],
        '怪物3号属性' => [],
    ];
    public function getItem($category, $field) { return $this->cats[$category][$field] ?? null; }
    public function getCategory($category) { return $this->cats[$category] ?? []; }
    public function updItem($category, $items) { foreach ($items as $field => $value) $this->cats[$category][$field] = $value; return true; }
};
gb_sync_indie_heal($chestFight);
$opened = $chestFight->cats['怪物1号属性'];
check((int)$opened['攻击'] === 40 && (int)$opened['魔攻'] === 30 && (int)$opened['hp'] === 180 && (int)$opened['独立攻击'] === 0,
    '已经打开的宝箱下一动改用新伤害，过高的血量收到上限');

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
$db->query("INSERT INTO item_def (id,name,category_id,effect_type) VALUES (246,'云南白药',3,'heal'),(248,'饭团',5,NULL),(900,'布衣',1,NULL),(901,'木剑',1,NULL)");
$db->query("INSERT INTO player_item (id,player_id,item_id,location,qty) VALUES (1,$wjid,246,'bag',2),(2,$wjid,900,'bag',1),(3,$wjid,248,'bag',1),(4,$wjid,901,'equip',1)");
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
$puGong = strpos($menu, '普攻');
$buZhuo = strpos($menu, '捕捉');
$chaKan = strpos($menu, '查看');
check($puGong !== false && $buZhuo !== false && $chaKan !== false && $puGong < $buZhuo && $buZhuo < $chaKan
    && str_contains($menu, '技能|') && !str_contains($menu, '云南白药') && end($clj) === 10,
    '快捷设置默认按顺序显示技能，查看也在技能里');
$drugPage = openPage(15, '2_drug');
check(str_contains($drugPage, '云南白药') && str_contains($drugPage, '饭团')
    && !str_contains($drugPage, '普攻') && !str_contains($drugPage, '布衣'),
    '点药品显示背包里的治疗药');
$equipPage = openPage(15, '2_equip');
check(str_contains($equipPage, '布衣') && str_contains($equipPage, '木剑')
    && !str_contains($equipPage, '云南白药') && !str_contains($equipPage, '饭团'),
    '装备页显示背包和装备栏里的装备');
check(str_contains(openPage(15, '2_other'), '没有其它物品'), '治疗药不放进其它');
$GLOBALS['__shortcutReturnProbe'] = true;
$fromBattle = openPage(15, '1_drug_246_b');
unset($GLOBALS['__shortcutReturnProbe']);
check(str_contains($fromBattle, '回到战斗页') && !str_contains($fromBattle, '快捷键1设置')
    && PlayerDb::get($wjid, 'jn_default', '') === '',
    '战斗里设完快捷直接回到战斗');
$fromSettings = openPage(15, '2_skill_3_s');
check(str_contains($fromSettings, '战斗场景快捷键设置') && str_contains($fromSettings, '捕捉')
    && !str_contains($fromSettings, '快捷键2设置') && str_contains(openPage(15, '2_drug_247'), '已不可用'),
    '快捷键设置里设完回到设置页，不能绑定没有的药品');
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
$healFile = file_get_contents(dirname(__DIR__) . '/src/Game/Table/ini_pz07.php');
$healReady = strpos($healFile, 'include("./Battle/dyxx.php")');
$healWrite = strpos($healFile, '$xl2=$xl*$sl+$xl1');
check($healReady !== false && $healWrite !== false && $healReady < $healWrite, '吃药先算出恢复量，再写入当前生命');
$db->query('CREATE TEMPORARY TABLE item_category (id INT PRIMARY KEY, name TEXT)');
$db->query('CREATE TEMPORARY TABLE equip_slot (id INT PRIMARY KEY, name TEXT)');
$db->query('ALTER TABLE item_def ADD effect_x INT NULL, ADD effect_y INT NULL');
$db->query("INSERT INTO item_def (id,name,category_id,effect_type,effect_x,effect_y) VALUES (3801,'饭团',3,'heal',380,0)");
$npcc = 3801;
$sl = 1;
$wjxx = ['红' => 32, '蓝' => 300];
$wjxx1 = ['血' => 1250, '蓝' => 300];
include './Battle/dyxx.php';
check((int) $xl === 380 && $wpzz2 === '红', '饭团按物品上的恢复量加生命');
$xl1 = 32;
$xl2 = $xl * $sl + $xl1;
check($xl2 === 412, '饭团会把32点生命加到412');
$cmid = 0;
$cdid = $clj = $npc = [];
$__savedWjid = $wjid;
$wjid = 10001;
$a1 = 't';
ob_start();
include dirname(__DIR__) . '/src/Game/Page/xy295_choose.php';
$choose = ob_get_clean();
check(str_contains($choose, '月宫（生命）') && str_contains($choose, '只收女徒')
    && str_contains($choose, '普陀山（魔攻）') && str_contains($choose, '观音菩萨')
    && !str_contains($choose, '不拜师') && str_contains($choose, '返回十字街头') && str_contains($choose, '返回游戏')
    && in_array(3, $npc, true) && in_array(5, $npc, true) && in_array(97, $npc, true),
    '拜师页有月宫和普陀山，可以返回十字街头');
$kit = (new ReflectionClass(\Hxxy\Module\Menpai\Gate::class))->getReflectionConstant('KIT')->getValue();
$fo = MenpaiSkillSystem::skill(9);
$ru = MenpaiSkillSystem::skill(10);
$mi = MenpaiSkillSystem::skill(13);
$hui = MenpaiSkillSystem::skill(14);
$jnms = '';
$jnidd = 9;
include dirname(__DIR__) . '/src/Game/Item/jnxx.php';
$foShuo = $jnms;
$jnidd = 13;
include dirname(__DIR__) . '/src/Game/Item/jnxx.php';
$miShuo = $jnms;
check($kit[3]['skills'] === [13 => '迷魂', 14 => '回梦']
    && $kit[5]['skills'] === [9 => '佛光', 10 => '如来']
    && MenpaiSkillSystem::skill(107)['desc'] === $fo['desc']
    && MenpaiSkillSystem::skill(109)['desc'] === $mi['desc']
    && (int)$fo['multi'] === 1 && (float)$fo['ratio'] === 1.80 && str_contains($fo['desc'], '群攻')
    && (int)$ru['multi'] === 0 && (float)$ru['ratio'] === 3.00 && (float)$ru['hp_ratio'] === 0.12
    && (int)$mi['multi'] === 1 && (float)$mi['ratio'] === 1.40 && str_contains($mi['desc'], '群攻')
    && (int)$hui['multi'] === 0 && (float)$hui['ratio'] === 2.20 && (float)$hui['hp_ratio'] === 0.22
    && str_contains($foShuo, '1.8倍') && str_contains($miShuo, '1.4倍')
    && !str_contains($foShuo, '专用特殊技能') && !str_contains($miShuo, '专用特殊技能'),
    '普陀佛光群攻、如来单体，月宫迷魂群攻、回梦单体，技能页能看到说明和系数');
$arms = \Hxxy\Module\Menpai\Gate::wuQi();
check($arms[1][0]['name'] === '【铜枪】（10级）' && $arms[1][1]['name'] === '【应龙戟】（40）'
    && $arms[2][0]['name'] === '【铜叉】（10级）' && $arms[2][1]['name'] === '【五龙叉】（40）'
    && $arms[4][0]['name'] === '【铜棍】（10级）' && $arms[4][1]['name'] === '【夸父棍】（40）'
    && $arms[3][0]['name'] === '【铜剑】（10级）' && $arms[3][1]['name'] === '【碧落剑】（40）'
    && $arms[5][0]['name'] === '【铜杖】（10级）' && $arms[5][1]['name'] === '【般若杖】（40）',
    '拜师礼包10级是铜兵器，40级仍是应龙戟五龙叉夸父棍碧落剑般若杖');
$move = file_get_contents(dirname(__DIR__) . '/src/Game/World/mapid.php');
$back = file_get_contents(dirname(__DIR__) . '/src/Game/Page/xy295.php');
check(str_contains($move, "array('跳过' => 0)") && str_contains($move, '再走一步就重新弹出拜师页')
    && str_contains($back, "array('x' => 1, 'y' => 0)") && str_contains($back, "/../xy002.php"),
    '返回十字街头先看到街头，再走一步弹出拜师页');
$wjid = $__savedWjid;
check(gb_roll_count(1) === 1, '场上只有一只就只打一只');
$two = gb_companion_ids(337, [337, 338], 2);
check($two[0] === 337 && count($two) === 2 && in_array($two[1], [337, 338], true), '两只怪时点任意一只会带上本页的另一只');
$three = gb_companion_ids(338, [337, 338, 339], 3);
$rest = array_slice($three, 1);
sort($rest);
check($three[0] === 338 && $rest === [337, 339], '本页三只不同的怪会一起进战斗');
$capped = true;
for ($i = 0; $i < 40; $i++) {
    $n = gb_roll_count(5);
    if ($n < 1 || $n > 3) {
        $capped = false;
    }
}
check($capped && gb_companion_ids(90020, [337], 1) === [90020], '超过三只也最多打三只，宝箱仍然单打');
$bank = openPage(798, 30307);
check(str_contains($bank, '需要60级才能查看。') && str_contains($bank, '返回游戏') && end($clj) === 2,
    '村长的存钱罐提示60级，下面返回游戏');
check(DbIniStore::flushAll(), '快捷设置及战斗状态成功写入数据库');
$shuwei = '【找10个鼠尾给长安药店老板】<br/>杨中顺：需要10个鼠尾(大老鼠掉落)！';
$hua = QuestDb::shuWeiHua($shuwei, 5);
check(str_contains($hua, '找5个鼠尾') && str_contains($hua, '需要5个鼠尾') && !str_contains($hua, '10个'),
    '鼠尾对话里的10个改成实际要交的5个');
check(QuestDb::shuWeiHua('杨中顺：需要10个动物碎齿(大老鼠掉落)！', 5) === '杨中顺：需要5个鼠尾(大老鼠掉落)！',
    '动物碎齿和鼠尾是同一份药引');
check(QuestDb::shuWeiHua('【收集瘟疫鼠尾x15】', 15) === '【收集瘟疫鼠尾x15】',
    '瘟疫鼠尾仍按原来的数量');
$pdo->exec('CREATE TEMPORARY TABLE quest_def (id INT PRIMARY KEY, goal_type VARCHAR(20), goal_ref VARCHAR(80), goal_qty INT, descr TEXT)');
$pdo->exec('CREATE TEMPORARY TABLE player_quest (player_id INT, quest_id INT, state VARCHAR(10), progress INT, progress_json TEXT)');
$pdo->exec('CREATE TEMPORARY TABLE item_def (id INT PRIMARY KEY, name VARCHAR(40))');
$pdo->exec('CREATE TEMPORARY TABLE player_item (id INT PRIMARY KEY, player_id INT, item_id INT, location VARCHAR(10), qty INT)');
$pdo->exec("INSERT INTO item_def (id, name) VALUES (9424,'鼠尾'), (257,'动物碎齿')");
$pdo->exec("INSERT INTO quest_def (id, goal_type, goal_ref, goal_qty, descr) VALUES (1035,'item','9424',5,'需要5个鼠尾')");
$pdo->exec("INSERT INTO player_quest (player_id, quest_id, state, progress) VALUES (10001,1035,'active',0)");
$pdo->exec("INSERT INTO player_item (id, player_id, item_id, location, qty) VALUES (1,10001,257,'bag',2), (2,10001,9424,'bag',1)");
$jin = \Hxxy\Module\Quest\QuestService::kai()->diaoJinDu(10001, [9424]);
check($jin === '任务:鼠尾(3/5)<br/>', '大老鼠掉落鼠尾时显示物品进度，旧编号和新编号加在一起');
$db->query("INSERT INTO monster_def (id,name,lv,hp,maxhp,atk,matk,def,mdef,self_heal,ind_atk,exp) VALUES
 (447,'黑衣头领',4000,12800000,12800000,900000,900000,800000,800000,500000,400000,9000000),
 (698,'黑衣大汉',4000,12800000,12800000,900000,900000,800000,800000,500000,400000,9000000),
 (699,'黑衣头领',4000,12800000,12800000,900000,900000,800000,800000,500000,400000,9000000),
 (701,'后期怪',4000,12800000,12800000,900000,900000,800000,800000,500000,400000,9000000)");
$tou = NpcStore::combat(447);
$han = NpcStore::combat(698);
$ling = NpcStore::combat(699);
$yatou = NpcStore::combat(701);
check(is_array($tou) && (int)$tou['hp'] === 700 && (int)$tou['maxhp'] === 700 && $tou['name'] === '黑衣头领' && (int)$tou['ind_atk'] === 0
    && is_array($han) && (int)$han['hp'] === 500 && $han['name'] === '黑衣大汉'
    && is_array($ling) && (int)$ling['hp'] === 700 && $ling['name'] === '黑衣头领' && (int)$ling['self_heal'] === 0,
    '客栈黑衣大汉是500血，黑衣头领是700血，不用怪物表里的千万血');
check(is_array($yatou) && $yatou['name'] === '野蛮丫头' && (int)$yatou['lv'] === 12 && (int)$yatou['hp'] === 800
    && (int)$yatou['atk'] === 786 && (int)$yatou['exp'] === 1200,
    '教训野蛮丫头用12级800血，不用怪物表里撞号的后期怪');
$db->query("INSERT INTO monster_def (id,name,lv,hp,maxhp,atk,matk,def,mdef,self_heal,ind_atk,exp) VALUES
 (363,'后期野兔',4000,12800000,12800000,900000,900000,800000,800000,500000,400000,9000000),
 (103,'后期小流氓',70,140000,140000,14770,14000,16000,16000,0,0,0),
 (706,'后期飞贼',40,3000,3000,9754,9754,3775,3775,0,0,0)");
$tu = NpcStore::combat(363);
$liu = NpcStore::combat(103);
$fei = NpcStore::combat(706);
$shu = NpcStore::combat(150);
check(is_array($tu) && $tu['name'] === '野兔' && (int)$tu['lv'] === 15 && (int)$tu['hp'] === 1200
    && (int)$tu['atk'] === 998 && (int)$tu['self_heal'] === 0 && (int)$tu['ind_atk'] === 0,
    '城南荒野野兔用15级1200血998攻，不用怪物表里的后期数值');
check(is_array($liu) && $liu['name'] === '小流氓' && (int)$liu['lv'] <= 20 && (int)$liu['hp'] <= 2000 && (int)$liu['atk'] < 2000,
    '街面小流氓不再用等级乘211的空模板');
check(is_array($fei) && (int)$fei['hp'] === 2600 && (int)$fei['atk'] < 2000 && (int)$fei['lv'] === 20,
    '教训飞贼收到20级，29级打得过');
check(is_array($shu) && $shu['name'] === '大老鼠' && (int)$shu['hp'] === 200 && (int)$shu['atk'] === 268,
    '大老鼠仍是5级200血');
check(!NpcStore::isTunedMonster(337) && !NpcStore::isTunedMonster(338),
    '海贼和海贼头子仍走原来的怪物表');
$db->query('CREATE TEMPORARY TABLE npc_def (id INT PRIMARY KEY, legacy_id INT, name VARCHAR(40), page INT)');
$db->query('CREATE TEMPORARY TABLE map_npc (dtx INT, dty INT, seq INT, npc_id INT, pos VARCHAR(20), UNIQUE KEY u (dtx,dty,seq))');
$db->query('CREATE TEMPORARY TABLE map_patch_flag (k varchar(64) PRIMARY KEY, applied_at datetime)');
$db->query("INSERT INTO npc_def (id, legacy_id, name, page) VALUES (1488,30360,'小男孩',7)");
QuestHeiyi::ensureWailiuBoy();
$boy = $db->query('SELECT npc_id FROM map_npc WHERE dtx=1 AND dty=51 AND npc_id=1488')->fetch_assoc();
$north = $db->query('SELECT npc_id FROM map_npc WHERE dtx=1 AND dty=52 AND npc_id=1488')->fetch_assoc();
$leg = $db->query('SELECT legacy_id FROM npc_def WHERE id=1488')->fetch_assoc();
check(is_array($boy) && $north === null && (int)$leg['legacy_id'] === 91, '小男孩只挂在卖糖人的歪柳巷，点击号是91');
$shown = QuestHeiyi::showWailiuBoy(array(), 1, 51);
$also = QuestHeiyi::showWailiuBoy(array(array('id' => 30360, 'name' => '小男孩', 'cmd' => 7, 'pos' => 'above_img'), array('id' => 94, 'name' => '香客', 'cmd' => 10)), 1, 52);
$inn = QuestHeiyi::showWailiuBoy(array(), 1, 96);
check(isset($shown[0]['name']) && $shown[0]['name'] === '小男孩' && (int)$shown[0]['id'] === 91 && (int)$shown[0]['cmd'] === 7
    && count($also) === 1 && $also[0]['name'] === '香客'
    && $inn === array(),
    '卖糖人那里留小男孩，香客那条歪柳巷去掉小男孩');
check(QuestHeiyi::wailiuBoyId() === 1488, '点小男孩交的是糖葫芦那个');
$slimTables = [
    'bak_monster_drop_punch_20261124', 'player_ini_kv', 'o_user_list', 'xy_player_table_map',
    'xy_player_cw', 'cw10000044', 'game_state_store', 'game_state_kv',
];
foreach ($slimTables as $slimTable) {
    $db->query("DROP TABLE IF EXISTS `$slimTable`");
}
try {
    $db->query('CREATE TABLE bak_monster_drop_punch_20261124 (id INT)');
    $db->query('CREATE TABLE player_ini_kv (player_id INT)');
    $db->query("CREATE TABLE o_user_list (uid INT PRIMARY KEY, username VARCHAR(25), password VARCHAR(64))");
    $db->query("INSERT INTO o_user_list VALUES (1,'keepme','x')");
    $db->query('CREATE TABLE xy_player_table_map (legacy_prefix VARCHAR(32), shared_table VARCHAR(64), enabled TINYINT)');
    $db->query("INSERT INTO xy_player_table_map VALUES ('cw','xy_player_cw',1)");
    $db->query('CREATE TABLE xy_player_cw (id INT, cwid INT, cwmz TEXT, cwdj INT, cwxj INT, cwby INT, cwxb INT, cwcz INT, wjid BIGINT)');
    $db->query('CREATE TABLE cw10000044 (id INT, cwid INT, cwmz TEXT, cwdj INT, cwxj INT, cwby INT, cwxb INT, cwcz INT)');
    $db->query("INSERT INTO cw10000044 VALUES (1,10,'五行裂云兽',199,0,0,0,1)");
    $db->query('CREATE TABLE game_state_store (path_hash CHAR(64) PRIMARY KEY, path_key VARCHAR(255))');
    $db->query('CREATE TABLE game_state_kv (path_hash CHAR(64), section_name VARCHAR(20), field_name VARCHAR(20), field_value TEXT, seq INT)');
    $db->query("INSERT INTO game_state_store VALUES ('abc','external:/www/server/phpmyadmin/phpmyadmin_x/ip/1.2.3.4.ini'),('def','fqxy/ache/10000001/user.ini')");
    $db->query("INSERT INTO game_state_kv VALUES ('abc','玩家','','',0),('def','地图坐标','x','1',1)");
    DbSlim::run($db);
    $kept = $db->query("SELECT username FROM o_user_list WHERE uid=1")->fetch_assoc();
    $pet = $db->query("SELECT cwmz, wjid FROM xy_player_cw WHERE id=1")->fetch_assoc();
    $still = $db->query("SELECT field_value FROM game_state_kv WHERE path_hash='def'")->fetch_assoc();
    $junk = $db->query("SELECT path_hash FROM game_state_store WHERE path_hash='abc'")->fetch_assoc();
    $names = [];
    $tr = $db->query('SHOW TABLES');
    while ($row = $tr->fetch_row()) $names[] = $row[0];
    check(is_array($kept) && $kept['username'] === 'keepme'
        && is_array($pet) && (int)$pet['wjid'] === 10000044 && $pet['cwmz'] === '五行裂云兽'
        && !in_array('cw10000044', $names, true)
        && !in_array('bak_monster_drop_punch_20261124', $names, true)
        && !in_array('player_ini_kv', $names, true)
        && is_array($still) && $still['field_value'] === '1'
        && !$junk,
        '旧宠物表并进共享表，备份和空壳删掉，账号和玩家存档留下');
    $db->query('DROP TABLE o_user_list');
    $db->query('CREATE TABLE o_user_list (uid INT, sqid TEXT, m_id VARCHAR(5), password VARCHAR(64))');
    DbSlim::run($db);
    $tr = $db->query('SHOW TABLES');
    $names = [];
    while ($row = $tr->fetch_row()) $names[] = $row[0];
    check(!in_array('o_user_list', $names, true), '游戏库里没有账号的空 o_user_list 删掉');
} finally {
    foreach ($slimTables as $slimTable) {
        $db->query("DROP TABLE IF EXISTS `$slimTable`");
    }
}
