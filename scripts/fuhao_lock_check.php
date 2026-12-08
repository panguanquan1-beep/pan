<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Infrastructure\Legacy\LegacyFileStream;
use Hxxy\Infrastructure\Legacy\LegacySource;

class_exists(LegacySource::class);

$tmp = sys_get_temp_dir() . '/jys-lock-' . getmypid() . '.txt';
@unlink($tmp);
LegacyFileStream::install();
try {
    $n = file_put_contents($tmp, "公告\n", FILE_APPEND | LOCK_EX);
    if ($n !== strlen("公告\n")) {
        throw new RuntimeException('金银山公告没有写进去');
    }
} finally {
    if (in_array('file', stream_get_wrappers(), true)) {
        stream_wrapper_unregister('file');
    }
    stream_wrapper_restore('file');
}
if (file_get_contents($tmp) !== "公告\n") {
    throw new RuntimeException('公告内容不对');
}
@unlink($tmp);

foreach ([
    '〖小富豪〗' => '小富豪',
    '【小富豪】' => '小富豪',
    '〖富豪〗' => '富豪',
    '【大富豪】' => '大富豪',
    '〖至尊大富豪〗' => '至尊大富豪',
    '〖超级大富豪〗' => '超级大富豪',
    '〖十大富豪〗' => '',
] as $name => $core) {
    if (ItemUsePatch::fuhaoCore($name) !== $core) {
        throw new RuntimeException($name . ' 认成了 ' . ItemUsePatch::fuhaoCore($name));
    }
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
$db->query('DROP TABLE IF EXISTS item_def, title_def, player_title, map_patch_flag');
$db->query("CREATE TABLE item_def (
    id INT PRIMARY KEY, name VARCHAR(80), description VARCHAR(255), extra_desc VARCHAR(255),
    usable TINYINT, consume_on_use TINYINT, batch_use TINYINT, max_use INT,
    effect_type VARCHAR(32), effect_value INT, use_effect VARCHAR(255)
)");
$db->query("CREATE TABLE map_patch_flag (k varchar(64) NOT NULL, applied_at datetime NOT NULL, PRIMARY KEY (k))");
$db->query("INSERT INTO item_def (id,name,description,extra_desc,usable,consume_on_use,batch_use,max_use,effect_type,effect_value,use_effect) VALUES
    (9204,'〖小富豪〗','', '', 1, 0, 0, NULL, '', NULL, ''),
    (10094,'【小富豪】','', '', 1, 0, 0, NULL, '', NULL, ''),
    (9203,'〖富豪〗','', '', 1, 0, 0, NULL, '', NULL, ''),
    (10096,'【大富豪】','', '', 1, 0, 0, NULL, '', NULL, ''),
    (9201,'〖至尊大富豪〗','', '', 1, 0, 0, NULL, '', NULL, ''),
    (10090,'〖超级大富豪〗','', '', 1, 0, 0, NULL, '', NULL, ''),
    (701,'〖十大富豪〗','别动', '', 0, 0, 0, NULL, '', NULL, '')
");

ItemUsePatch::ensure($db);

function one(mysqli $db, string $sql): array
{
    $res = $db->query($sql);
    $row = $res ? $res->fetch_assoc() : null;
    if (!$row) {
        throw new RuntimeException('没有查到：' . $sql);
    }
    return $row;
}

$want = [
    9204 => [4, 0, 30000, 300],
    10094 => [4, 0, 30000, 300],
    9203 => [3, 0, 100000, 0],
    10096 => [2, 1, 250000, 0],
    9201 => [1, 1, 500000, 0],
    10090 => [33, 0, 10000000, 0],
];
foreach ($want as $id => [$tid, $batch, $hp, $max]) {
    $row = one($db, 'SELECT * FROM item_def WHERE id=' . $id);
    if ($row['effect_type'] !== 'title' || (int) $row['effect_value'] !== $tid || (int) $row['usable'] !== 1 || (int) $row['consume_on_use'] !== 1 || (int) $row['batch_use'] !== $batch) {
        throw new RuntimeException($id . ' 还是不能当称号用：' . json_encode($row, JSON_UNESCAPED_UNICODE));
    }
    if ((int) $row['max_use'] !== $max) {
        throw new RuntimeException($id . ' 限次不对');
    }
    $title = one($db, 'SELECT * FROM title_def WHERE id=' . $tid);
    if ((int) $title['per_use'] !== $hp || (int) $title['upgradeable'] !== 1 || $title['attr'] !== 'hp') {
        throw new RuntimeException('称号 ' . $tid . ' 生命不对');
    }
}
$ten = one($db, 'SELECT * FROM item_def WHERE id=701');
if ($ten['effect_type'] !== '' || $ten['description'] !== '别动') {
    throw new RuntimeException('十大富豪被改了');
}
$small = one($db, "SELECT use_effect FROM item_def WHERE id=9204");
$eff = json_decode((string) $small['use_effect'], true);
if (!is_array($eff) || (int) ($eff['grp_max'] ?? 0) !== 300) {
    throw new RuntimeException('小富豪没有共用 300 次');
}

echo "金银山锁、富豪称号 通过\n";
