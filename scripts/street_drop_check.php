<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';
require dirname(__DIR__) . '/src/Game/Battle/group_battle.php';

if (gb_pack_excluded(709, '杀死狐妖女') !== true || gb_pack_excluded(31130, '【千面塔妖】') !== true) {
    throw new RuntimeException('狐妖女单挑或千面塔妖仍会进群战名单');
}
if (gb_pack_excluded(703, '被项长老攻击') !== true || gb_pack_excluded(710, '杀死蛇妖男') !== true) {
    throw new RuntimeException('同格的主线单挑没有排除');
}
if (gb_pack_excluded(107, '花母鸡') || gb_pack_excluded(105, '黑狗')) {
    throw new RuntimeException('街面小怪不该被排除出群战');
}

$name = getenv('DB_CHECK_NAME') ?: throw new RuntimeException('请指定 DB_CHECK_NAME');
$host = getenv('DB_CHECK_HOST') ?: '127.0.0.1';
$user = getenv('DB_CHECK_USER') ?: 'root';
$pass = getenv('DB_CHECK_PASS') ?: '';
$db = new mysqli($host, $user, $pass, $name, 3306);
$db->set_charset('utf8mb4');
(new ReflectionProperty(ItemDb::class, 'db'))->setValue(null, $db);
$db->query('DROP TABLE IF EXISTS monster_drop, item_def, npc_def, monster_def, map_patch_flag');
$db->query('CREATE TABLE monster_drop (
    npc_id INT, item_id INT, qty INT, chance_num INT, chance_den INT, qty_max INT NULL,
    PRIMARY KEY (npc_id, item_id)
)');
$db->query("CREATE TABLE item_def (
    id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), category_id INT, slot_id INT, type_text VARCHAR(32),
    description VARCHAR(255), extra_desc VARCHAR(255), bind TINYINT, bind_type TINYINT, trade_type INT,
    weight INT, level_req INT, stackable TINYINT, max_stack BIGINT, usable TINYINT, consume_on_use TINYINT,
    can_sell TINYINT, can_drop TINYINT, enabled TINYINT, base_holes INT
)");
$db->query('CREATE TABLE npc_def (id INT PRIMARY KEY, legacy_id INT, name VARCHAR(64))');
$db->query('CREATE TABLE monster_def (id INT PRIMARY KEY, name VARCHAR(64))');
$db->query("CREATE TABLE map_patch_flag (k varchar(64) NOT NULL, applied_at datetime NOT NULL, PRIMARY KEY (k))");
$db->query("INSERT INTO npc_def VALUES (1,107,'花母鸡'),(2,105,'黑狗')");
$db->query("INSERT INTO monster_def VALUES (107,'花母鸡'),(105,'黑狗')");
$db->query('INSERT INTO monster_drop (npc_id, item_id, qty, chance_num, chance_den, qty_max) VALUES (107, 10102, 3, 5, 100, 9)');
$db->query("INSERT INTO item_def (id, name, enabled) VALUES (10102,'软皮鸡蛋',1),(10130,'黑狗血',1)");

StreetMaterialDrop::ensure();
$rows = [];
$res = $db->query('SELECT npc_id, item_id, qty, chance_num, chance_den, qty_max FROM monster_drop ORDER BY npc_id');
while ($r = $res->fetch_assoc()) {
    $rows[(int) $r['npc_id']] = $r;
}
foreach ([107 => 10102, 105 => 10130] as $npc => $item) {
    if (!isset($rows[$npc]) || (int) $rows[$npc]['item_id'] !== $item || (int) $rows[$npc]['qty'] !== 1
        || (int) $rows[$npc]['chance_num'] !== 30 || (int) $rows[$npc]['chance_den'] !== 100
        || $rows[$npc]['qty_max'] !== null) {
        throw new RuntimeException($npc . ' 掉落不对: ' . json_encode($rows[$npc] ?? null, JSON_UNESCAPED_UNICODE));
    }
}
StreetMaterialDrop::ensure();
$n = (int) $db->query('SELECT COUNT(*) FROM monster_drop')->fetch_row()[0];
if ($n !== 2) {
    throw new RuntimeException('掉落行被重复写入: ' . $n);
}
echo "通过：花母鸡、黑狗各 30/100 掉 1 个，狐妖女单挑不再带上千面塔妖\n";
