<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

$want = [
    '〖一亿银两包〗' => '100000000',
    '【一亿银两包】' => '100000000',
    '〖十亿银两包〗' => '1000000000',
    '〖5亿银两包〗' => '500000000',
    '〖十万亿银两包〗' => '10000000000000',
    '〖一百银两包〗' => '100',
    '〖十二万银两包〗' => '120000',
    '银两包说明书' => '',
    '〖魔王宝箱〗' => '',
];
foreach ($want as $name => $amt) {
    $got = ItemUsePatch::amountFromName($name);
    if ($got !== $amt) {
        throw new RuntimeException($name . ' 解析成 ' . $got . '，应为 ' . $amt);
    }
}
if (!ItemUsePatch::isRuyiHair('〖如意毫毛〗') || !ItemUsePatch::isRuyiHair('【如意毫毛】')) {
    throw new RuntimeException('如意毫毛没有认出来');
}
if (ItemUsePatch::isRuyiHair('〖如意毫毛礼盒〗')) {
    throw new RuntimeException('礼盒不该当成如意毫毛');
}

$map = file_get_contents(dirname(__DIR__) . '/src/Game/World/MapRenderer.php');
if (!is_string($map) || !str_contains($map, 'Zhuanzhi39::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc, $playerLv)')) {
    throw new RuntimeException('地图没有挂 39 级转职提示');
}

$name = getenv('DB_CHECK_NAME') ?: throw new RuntimeException('请指定 DB_CHECK_NAME');
$host = getenv('DB_CHECK_HOST') ?: '127.0.0.1';
$user = getenv('DB_CHECK_USER') ?: 'root';
$pass = getenv('DB_CHECK_PASS') ?: '';
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli($host, $user, $pass, $name, 3306);
if ($db->connect_errno) {
    throw new RuntimeException('数据库连不上：' . $db->connect_error);
}
$db->set_charset('utf8mb4');
PatchFlag::resetForTest();
$db->query('DROP TABLE IF EXISTS item_def, map_patch_flag');
$db->query("CREATE TABLE item_def (
    id INT PRIMARY KEY, name VARCHAR(80), category_id INT, description VARCHAR(255),
    usable TINYINT, consume_on_use TINYINT, batch_use TINYINT, stackable TINYINT,
    effect_type VARCHAR(32), effect_x INT, use_effect VARCHAR(255), max_stack BIGINT UNSIGNED
)");
$db->query("CREATE TABLE map_patch_flag (k varchar(64) NOT NULL, applied_at datetime NOT NULL, PRIMARY KEY (k))");
$db->query("INSERT INTO item_def (id,name,category_id,description,usable,consume_on_use,batch_use,stackable,effect_type,effect_x,use_effect,max_stack) VALUES
    (9307,'〖一亿银两包〗',5,'',0,0,0,1,'',0,'',999),
    (10057,'〖十亿银两包〗',5,'使用获得十亿银两。（效果待补充）',1,0,0,1,'',0,'',999999),
    (10089,'〖十万亿银两包〗',8,'',1,0,0,1,'',0,'',0),
    (10100,'〖5亿银两包〗',8,'',1,0,0,1,'',0,'',999999999),
    (10140,'〖如意毫毛〗',1,'',0,0,0,1,'',0,'',999),
    (10141,'〖如意毫毛礼盒〗',3,'内含如意毫毛',0,0,0,1,'',0,'',999),
    (10004,'〖魔王宝箱〗',3,'使用获得〖一亿银两包〗',1,1,0,1,'gift',0,'{\"items\":\"9307:1\"}',999)
");

ItemUsePatch::ensure($db);

function row(mysqli $db, int $id): array
{
    $res = $db->query('SELECT * FROM item_def WHERE id=' . $id);
    $row = $res ? $res->fetch_assoc() : null;
    if (!$row) {
        throw new RuntimeException('缺物品 ' . $id);
    }
    return $row;
}

foreach ([9307 => '100000000', 10057 => '1000000000', 10089 => '10000000000000', 10100 => '500000000'] as $id => $amt) {
    $row = row($db, $id);
    $eff = json_decode((string) $row['use_effect'], true);
    if ((int) $row['batch_use'] !== 1 || (int) $row['usable'] !== 1 || (int) $row['consume_on_use'] !== 1 || $row['effect_type'] !== 'gift') {
        throw new RuntimeException($id . ' 没有打开批量使用');
    }
    if (!is_array($eff) || (string) ($eff['silver'] ?? '') !== $amt) {
        throw new RuntimeException($id . ' 银两不对：' . $row['use_effect']);
    }
}
foreach ([9307 => '999999999', 10057 => '999999999', 10089 => '0', 10100 => '999999999', 10140 => '999', 10004 => '999'] as $id => $cap) {
    if ((string) row($db, $id)['max_stack'] !== $cap) {
        throw new RuntimeException($id . ' 堆叠上限不对：' . (string) row($db, $id)['max_stack']);
    }
}
$hair = row($db, 10140);
if ($hair['effect_type'] !== 'ruyi_privilege' || (int) $hair['effect_x'] !== 28 || (int) $hair['batch_use'] !== 1 || (int) $hair['usable'] !== 1 || (int) $hair['consume_on_use'] !== 1 || (int) $hair['category_id'] !== 5) {
    throw new RuntimeException('如意毫毛没有写成如意特权：' . json_encode($hair, JSON_UNESCAPED_UNICODE));
}
$box = row($db, 10141);
if ($box['effect_type'] !== '' || (int) $box['batch_use'] !== 0) {
    throw new RuntimeException('如意毫毛礼盒被改了');
}
$decoy = row($db, 10004);
if ($decoy['effect_type'] !== 'gift' || (int) $decoy['batch_use'] !== 0 || !str_contains((string) $decoy['use_effect'], 'items')) {
    throw new RuntimeException('宝箱被当成银两包');
}

$db->query("UPDATE item_def SET use_effect='' WHERE id=9307");
ItemUsePatch::ensure($db);
$again = row($db, 9307);
if ((string) $again['use_effect'] !== '') {
    throw new RuntimeException('同一批银两包不该重复改写');
}

$db->query("INSERT INTO item_def (id,name,category_id,description,usable,consume_on_use,batch_use,stackable,effect_type,effect_x,use_effect) VALUES
    (10150,'〖一百银两包〗',5,'',0,0,0,1,'',0,'')");
ItemUsePatch::ensure($db);
$new = row($db, 10150);
$eff = json_decode((string) $new['use_effect'], true);
if ((int) $new['batch_use'] !== 1 || !is_array($eff) || (string) ($eff['silver'] ?? '') !== '100') {
    throw new RuntimeException('后加的银两包没有补上');
}

echo "银两包批量、如意毫毛、39级提示 通过\n";
