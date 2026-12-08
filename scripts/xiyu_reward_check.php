<?php

declare(strict_types=1);

// 西域商人奖励补丁、今日被提前交掉的训练员每日、8点礼包时间窗。用独立库，不碰正式数据。
require dirname(__DIR__) . '/src/autoload.php';

$name = getenv('DB_CHECK_NAME') ?: throw new RuntimeException('请指定 DB_CHECK_NAME');
$host = getenv('DB_CHECK_HOST') ?: '127.0.0.1';
$user = getenv('DB_CHECK_USER') ?: 'root';
$pass = getenv('DB_CHECK_PASS') ?: '';
$db = new mysqli($host, $user, $pass, $name, 3306);
$db->set_charset('utf8mb4');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
(new ReflectionProperty(ItemDb::class, 'db'))->setValue(null, $db);
class_exists('LibaiCampGuide');
foreach (['quest_yucun_0437', 'quest_yucun_0438', 'quest_shuwei_item', 'quest_shuwei_5', LibaiCampGuide::patchKey()] as $flag) {
    PatchFlag::prime($flag);
}

$db->query('DROP TABLE IF EXISTS quest_def, player_quest, item_def, map_patch_flag, map_npc, npc_def');
$db->query("CREATE TABLE quest_def (
    id INT PRIMARY KEY, kind VARCHAR(10), tag VARCHAR(16), name VARCHAR(64),
    reward_exp INT NOT NULL DEFAULT 0, reward_silver INT NOT NULL DEFAULT 0, reward_items VARCHAR(255),
    giver_npc INT, goal_type VARCHAR(16), goal_ref VARCHAR(255), goal_qty INT
)");
$db->query("CREATE TABLE player_quest (
    player_id INT, quest_id INT, state VARCHAR(10), progress INT DEFAULT 0, done_at DATETIME, accepted_at DATETIME
)");
$db->query("CREATE TABLE item_def (
    id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), category_id INT, slot_id INT, type_text VARCHAR(32),
    description VARCHAR(255), extra_desc VARCHAR(255), bind TINYINT, bind_type TINYINT, trade_type INT,
    weight INT, level_req INT, stackable TINYINT, max_stack BIGINT, usable TINYINT, consume_on_use TINYINT,
    can_sell TINYINT, can_drop TINYINT, enabled TINYINT, base_holes INT
)");
$db->query("CREATE TABLE map_patch_flag (k varchar(64) NOT NULL, applied_at datetime NOT NULL, PRIMARY KEY (k))");
$db->query("CREATE TABLE npc_def (id INT PRIMARY KEY, legacy_id INT, name VARCHAR(64))");
$db->query("CREATE TABLE map_npc (dtx INT, dty INT, seq INT, npc_id INT, pos VARCHAR(32))");

$db->query("INSERT INTO quest_def (id,kind,tag,name,reward_exp,reward_items) VALUES
    (2104,'赏金','西域','西域商人的请求',0,'10131:1'),
    (2105,'赏金','西域','西域商人的请求',0,''),
    (2201,'赏金','','西域商人的请求',500,NULL),
    (2206,'赏金','西域','西域商人的请求',0,'10131:2,237:2')");
$db->query("INSERT INTO player_quest (player_id,quest_id,state,done_at) VALUES
    (10001,2101,'done',NOW()),
    (10001,2102,'done',NOW()),
    (10002,2101,'done','2000-01-01 00:00:00')");
$db->query("INSERT INTO npc_def VALUES (1581,30438,'雾渊道长'),(120,120,'雾渊道长')");
$db->query("INSERT INTO map_npc VALUES (1,49,1,1581,'below_img'),(1,71,1,120,'below_img')");

QuestDb::def(2104);

$pack = (int) $db->query("SELECT id FROM item_def WHERE name='〖幸运财富包〗'")->fetch_row()[0];
if ($pack <= 0) {
    throw new RuntimeException('没有写入幸运财富包');
}
$rows = [];
$res = $db->query('SELECT id,reward_exp,reward_items,tag FROM quest_def ORDER BY id');
while ($r = $res->fetch_assoc()) {
    $rows[(int) $r['id']] = $r;
}
foreach ([2104, 2105, 2201, 2206] as $id) {
    $items = (string) $rows[$id]['reward_items'];
    if ((int) $rows[$id]['reward_exp'] !== ($id === 2201 ? 1000500 : 1000000)) {
        throw new RuntimeException("$id 经验不对: " . $rows[$id]['reward_exp']);
    }
    if (!str_contains(',' . $items . ',', ',' . $pack . ':1') && !str_contains(',' . $items . ',', ',' . $pack . ':')) {
        throw new RuntimeException("$id 没有幸运财富包: $items");
    }
}
if (!str_contains((string) $rows[2104]['reward_items'], '10131:1')) {
    throw new RuntimeException('原有钱包被盖掉了');
}
if ((string) $rows[2201]['tag'] !== '西域') {
    throw new RuntimeException('空标签没有补成西域');
}
if ((string) $rows[2206]['reward_items'] !== '10131:2,237:2,' . $pack . ':1') {
    throw new RuntimeException('2206 原奖励被改坏: ' . $rows[2206]['reward_items']);
}

$st = [];
$res = $db->query('SELECT player_id,quest_id,state FROM player_quest ORDER BY player_id,quest_id');
while ($r = $res->fetch_assoc()) {
    $st[$r['player_id'] . ':' . $r['quest_id']] = $r['state'];
}
if ($st['10001:2101'] !== 'active' || $st['10001:2102'] !== 'active') {
    throw new RuntimeException('今天被提前交掉的训练员任务没有回到进行中');
}
if ($st['10002:2101'] !== 'done') {
    throw new RuntimeException('昨天完成的任务不该被打开');
}

QuestDb::def(2104);
$exp = (int) $db->query('SELECT reward_exp FROM quest_def WHERE id=2104')->fetch_row()[0];
if ($exp !== 1000000) {
    throw new RuntimeException('补丁跑了第二次，经验变成 ' . $exp);
}

MapNpcTrim::ensure();
$left = (int) $db->query('SELECT COUNT(*) FROM map_npc m JOIN npc_def n ON n.id=m.npc_id WHERE m.dtx=1 AND m.dty=49 AND n.name=\'雾渊道长\'')->fetch_row()[0];
$keep = (int) $db->query('SELECT COUNT(*) FROM map_npc WHERE dtx=1 AND dty=71 AND npc_id=120')->fetch_row()[0];
if ($left !== 0 || $keep !== 1) {
    throw new RuntimeException("喜福会二楼雾渊道长 left=$left 清虚观 keep=$keep");
}

$eight = strtotime('2026-12-08 08:00:00');
$late = strtotime('2026-12-08 09:30:00');
$early = strtotime('2026-12-08 07:59:00');
$after = strtotime('2026-12-08 09:31:00');
if (!MorningLogin::inWindow($eight) || !MorningLogin::inWindow($late) || MorningLogin::inWindow($early) || MorningLogin::inWindow($after)) {
    throw new RuntimeException('8点礼包时间窗不对');
}
if (MorningLogin::claim(10001) !== 'window' && MorningLogin::inWindow()) {
    throw new RuntimeException('窗口内不该在这个检查里被时间拦下');
}
if (!MorningLogin::inWindow() && MorningLogin::claim(10001) !== 'window') {
    throw new RuntimeException('窗口外应拒绝领取');
}
if (MorningLogin::claim(1) !== 'fail') {
    throw new RuntimeException('非法号不该领到8点礼包');
}

echo "通过：西域商人加了100万经验和幸运财富包，今日训练员任务回到进行中，喜福会二楼雾渊道长已去掉，8点礼包时间窗正确\n";
