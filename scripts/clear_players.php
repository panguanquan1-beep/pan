<?php

declare(strict_types=1);

/**
 * 清空全部账号和角色。
 * 地图、怪物、物品、任务、房屋户型这些配置不动。
 * 用法：php scripts/clear_players.php yes
 * 不加 yes 只列出将要清的表，不删除。
 */

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Config\AppConfig;
use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;

/**
 * @param list<string> $columns
 */
function qing_action(string $table, array $columns): string
{
    if (preg_match('/^[a-z]+[0-9]{5,}$/', $table) === 1) {
        return 'drop';
    }
    if (str_ends_with($table, '_def') || str_ends_with($table, '_catalog')) {
        return 'keep';
    }
    $keep = [
        'xy_player_table_map',
        'xy_house_type_room',
        'xy_house_room_link',
        'xy_furniture_attr',
        'country_war_city',
        'patch_flag',
    ];
    if (in_array($table, $keep, true) || str_starts_with($table, 'map_')) {
        return 'keep';
    }
    $wipe = [
        'all_zt',
        'all_yl',
        'o_user_list',
        'country_nation',
        'country_war_apply',
        'country_war_score',
        'country_war_reward',
        'country_war_state',
        'xy_house_instance',
        'xy_house_guest',
        'xy_house_furniture',
        'game_state_store',
        'game_state_kv',
        'game_state_text',
    ];
    if (in_array($table, $wipe, true)) {
        return 'truncate';
    }
    if (str_starts_with($table, 'xy_player_') || str_starts_with($table, 'player_')) {
        return 'truncate';
    }
    foreach ($columns as $col) {
        if ($col === 'wjid' || $col === 'player_id') {
            return 'truncate';
        }
    }

    return 'keep';
}

/** @return list<array{table:string,action:string,rows:int}> */
function qing_plan(PDO $db): array
{
    $cols = [];
    $st = $db->query(
        'SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()'
    );
    foreach ($st as $row) {
        $cols[(string) $row['TABLE_NAME']][] = (string) $row['COLUMN_NAME'];
    }
    $plan = [];
    foreach ($cols as $table => $fields) {
        $action = qing_action($table, $fields);
        if ($action === 'keep') {
            continue;
        }
        $n = (int) $db->query('SELECT COUNT(*) FROM `' . str_replace('`', '', $table) . '`')->fetchColumn();
        $plan[] = ['table' => $table, 'action' => $action, 'rows' => $n];
    }
    usort($plan, static fn (array $a, array $b): int => strcmp($a['table'], $b['table']));

    return $plan;
}

function qing_run(PDO $db, array $plan): void
{
    $db->exec('SET FOREIGN_KEY_CHECKS=0');
    foreach ($plan as $item) {
        $table = '`' . str_replace('`', '', $item['table']) . '`';
        if ($item['action'] === 'drop') {
            $db->exec('DROP TABLE ' . $table);
            echo '删表 ' . $item['table'] . '（' . $item['rows'] . " 行）\n";
            continue;
        }
        $db->exec('TRUNCATE TABLE ' . $table);
        echo '清空 ' . $item['table'] . '（' . $item['rows'] . " 行）\n";
    }
    $city = $db->query(
        "SELECT COLUMN_NAME FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'country_war_city' AND COLUMN_NAME = 'owner_country_id'"
    )->fetch();
    if (is_array($city)) {
        $db->exec('UPDATE country_war_city SET owner_country_id = 0');
        echo "城战城池还在，占领国已清掉\n";
    }
    $db->exec('SET FOREIGN_KEY_CHECKS=1');
}

function qing_ache(string $dir): int
{
    if (!is_dir($dir)) {
        return 0;
    }
    $n = 0;
    foreach (scandir($dir) ?: [] as $name) {
        if ($name === '.' || $name === '..' || !ctype_digit($name)) {
            continue;
        }
        $path = $dir . '/' . $name;
        if (!is_dir($path)) {
            continue;
        }
        qing_rm($path);
        $n++;
    }

    return $n;
}

function qing_rm(string $path): void
{
    if (is_link($path) || is_file($path)) {
        unlink($path);
        return;
    }
    foreach (scandir($path) ?: [] as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        qing_rm($path . '/' . $name);
    }
    rmdir($path);
}

if (in_array('--self-test', $argv ?? [], true)) {
    $ok = qing_action('player_item', ['id', 'player_id']) === 'truncate'
        && qing_action('item_def', ['id', 'name']) === 'keep'
        && qing_action('map_loc', ['id']) === 'keep'
        && qing_action('cw10000044', ['id']) === 'drop'
        && qing_action('xy_player_jnn', ['wjid']) === 'truncate'
        && qing_action('xy_house_room_def', ['room_code']) === 'keep'
        && qing_action('quest_def', ['id']) === 'keep'
        && qing_action('country_nation', ['id', 'name']) === 'truncate'
        && qing_action('country_war_city', ['id', 'owner_country_id']) === 'keep';
    if (!$ok) {
        fwrite(STDERR, "分类自测没通过\n");
        exit(1);
    }
    echo "分类自测通过\n";
    exit(0);
}

$do = in_array('yes', $argv ?? [], true);
AppConfig::boot(AppConfig::projectRoot());

$game = Database::pdo(ConnectionKind::Game);
$account = Database::pdo(ConnectionKind::Account);
$gamePlan = qing_plan($game);
$accountPlan = $account === $game ? [] : qing_plan($account);

echo $do ? "开始清除账号和角色。\n" : "下面这些会被清掉。确认后执行：php scripts/clear_players.php yes\n";
foreach (['游戏库' => $gamePlan, '账号库' => $accountPlan] as $title => $plan) {
    echo $title . "：\n";
    if ($plan === []) {
        echo "  （没有玩家表）\n";
        continue;
    }
    foreach ($plan as $item) {
        $verb = $item['action'] === 'drop' ? '删表' : '清空';
        echo '  ' . $verb . ' ' . $item['table'] . '  ' . $item['rows'] . " 行\n";
    }
}

if (!$do) {
    exit(0);
}

qing_run($game, $gamePlan);
if ($accountPlan !== []) {
    qing_run($account, $accountPlan);
}
$dirs = [AppConfig::fqxyRoot() . '/ache', AppConfig::playRoot() . '/ache'];
$seen = [];
foreach ($dirs as $dir) {
    $real = realpath($dir);
    $key = $real !== false ? $real : $dir;
    if (isset($seen[$key])) {
        continue;
    }
    $seen[$key] = true;
    $n = qing_ache($dir);
    if ($n > 0) {
        echo '删掉角色目录 ' . $dir . ' 下 ' . $n . " 个\n";
    }
}
echo "账号和角色已清空。地图和物品配置还在。请重新注册。\n";
