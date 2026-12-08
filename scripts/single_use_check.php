<?php

declare(strict_types=1);

/**
 * 点「使用」要和批量使用一样发到账。
 * 十亿银两包加 1000000000 银两；如意毫毛加 28 天如意特权。
 * 不先加载物品页函数，和背包点使用的那一次请求一样。
 */

$root = dirname(__DIR__);
require $root . '/src/autoload.php';

$name = getenv('DB_CHECK_NAME') ?: throw new RuntimeException('请指定 DB_CHECK_NAME');
$host = getenv('DB_CHECK_HOST') ?: '127.0.0.1';
$user = getenv('DB_CHECK_USER') ?: 'yucun';
$pass = getenv('DB_CHECK_PASS') ?: 'yucun';
putenv('DB_HOST=' . $host);
putenv('DB_USER=' . $user);
putenv('DB_PASS=' . $pass);
putenv('DB_GAME=' . $name);
putenv('DB_ACCOUNT=' . $name);
$_ENV['DB_HOST'] = $host;
$_ENV['DB_USER'] = $user;
$_ENV['DB_PASS'] = $pass;
$_ENV['DB_GAME'] = $name;
$_ENV['DB_ACCOUNT'] = $name;

$pdo = new PDO(
    "mysql:host={$host};dbname={$name};charset=utf8mb4",
    $user,
    $pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
);
$pdo->exec('DROP TABLE IF EXISTS player_item, item_def, item_log, all_yl, player_char, player_kv, player_stat_bonus, equip_slot, item_category, map_patch_flag, item_attr, title_def, player_title');
$pdo->exec("CREATE TABLE item_category (id INT UNSIGNED PRIMARY KEY, name VARCHAR(32), sort INT)");
$pdo->exec("INSERT INTO item_category VALUES (6,'书籍',1)");
$pdo->exec("CREATE TABLE equip_slot (id INT UNSIGNED PRIMARY KEY, name VARCHAR(32), sort INT)");
$pdo->exec("CREATE TABLE item_def (
  id INT UNSIGNED PRIMARY KEY, name VARCHAR(64) NOT NULL, color VARCHAR(16) NULL, category_id INT NOT NULL,
  slot_id INT NULL, weight INT NOT NULL DEFAULT 1, usable TINYINT NOT NULL DEFAULT 1, stackable TINYINT NOT NULL DEFAULT 1,
  level_req INT NOT NULL DEFAULT 1, effect_type VARCHAR(32) NOT NULL DEFAULT '', batch_use TINYINT NOT NULL DEFAULT 1,
  can_refine TINYINT NOT NULL DEFAULT 0, can_drop TINYINT NOT NULL DEFAULT 1, can_sell TINYINT NOT NULL DEFAULT 1,
  gem_target VARCHAR(16) NULL, bind_type TINYINT NOT NULL DEFAULT 0, max_use INT NULL, daily_max INT NOT NULL DEFAULT 0,
  grade_text VARCHAR(8) NULL, extra_lines VARCHAR(255) NOT NULL DEFAULT '', set_id INT NULL, punch_holes INT NOT NULL DEFAULT 0,
  use_effect VARCHAR(255) NULL, effect_x INT NULL, effect_y INT NULL, effect_value BIGINT NULL,
  use_message VARCHAR(255) NOT NULL DEFAULT '', description VARCHAR(255) NOT NULL DEFAULT '', extra_desc VARCHAR(255) NOT NULL DEFAULT '',
  image VARCHAR(128) NULL, type_text VARCHAR(32) NULL, sub_type VARCHAR(16) NULL, req_class VARCHAR(64) NULL,
  max_stack BIGINT UNSIGNED NOT NULL DEFAULT 999999, base_holes INT NOT NULL DEFAULT 0, enabled TINYINT NOT NULL DEFAULT 1,
  grade VARCHAR(4) NULL, sell_price DECIMAL(65,0) NOT NULL DEFAULT 0, consume_on_use TINYINT NOT NULL DEFAULT 1
)");
$pdo->exec("CREATE TABLE player_item (
  id BIGINT UNSIGNED PRIMARY KEY, player_id INT NOT NULL, item_id INT NOT NULL,
  location ENUM('bag','warehouse','equip','listing') NOT NULL DEFAULT 'bag', qty BIGINT UNSIGNED NOT NULL DEFAULT 1,
  enhance_lv INT NOT NULL DEFAULT 0, holes INT NOT NULL DEFAULT 0, max_holes INT NOT NULL DEFAULT 0, refine_lv INT NOT NULL DEFAULT 0,
  bound TINYINT NOT NULL DEFAULT 0, item_level INT NOT NULL DEFAULT 0, locked TINYINT NOT NULL DEFAULT 0,
  list_price DECIMAL(40,0) NULL, use_count INT NOT NULL DEFAULT 0, special_json VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
)");
$pdo->exec("CREATE TABLE item_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, player_id INT NOT NULL, item_id INT NOT NULL, player_item_id BIGINT NULL,
  location VARCHAR(16) NOT NULL, delta BIGINT NOT NULL, qty_after BIGINT UNSIGNED NOT NULL,
  reason VARCHAR(64) NOT NULL, operator VARCHAR(64) NOT NULL DEFAULT '', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
)");
$pdo->exec("CREATE TABLE all_yl (wjid INT NOT NULL, bbyl TEXT NOT NULL, ckyl TEXT NOT NULL, UNIQUE KEY uq (wjid))");
$pdo->exec("CREATE TABLE player_char (player_id INT PRIMARY KEY, silver_bag DECIMAL(30,0) NOT NULL DEFAULT 0, silver_wh DECIMAL(30,0) NOT NULL DEFAULT 0)");
$pdo->exec("CREATE TABLE player_kv (player_id INT NOT NULL, k VARCHAR(32) NOT NULL, v TEXT NOT NULL, PRIMARY KEY (player_id, k))");
$pdo->exec("CREATE TABLE player_stat_bonus (player_id INT NOT NULL, attr_key VARCHAR(24) NOT NULL, value BIGINT NOT NULL DEFAULT 0, PRIMARY KEY (player_id, attr_key))");
$pdo->exec("CREATE TABLE map_patch_flag (k VARCHAR(64) PRIMARY KEY, applied_at DATETIME NOT NULL)");
$pdo->exec("CREATE TABLE item_attr (item_id INT, attr_key VARCHAR(24), min_val INT, max_val INT)");
$pdo->exec("INSERT INTO item_def (id,name,category_id,type_text,effect_type,use_effect,effect_x,batch_use,usable,consume_on_use) VALUES
 (10057,'〖十亿银两包〗',6,'其它','gift','{\"silver\":1000000000}',NULL,1,1,1),
 (9315,'〖如意毫毛〗',6,'书籍','ruyi_privilege','',28,1,1,1)");
$pdo->exec("INSERT INTO player_item (id,player_id,item_id,qty) VALUES (11,10000001,10057,3),(12,10000001,9315,2)");
$pdo->exec("INSERT INTO all_yl (wjid,bbyl,ckyl) VALUES (10000001,'19312891131405030','0')");
$pdo->exec("INSERT INTO player_char (player_id,silver_bag) VALUES (10000001,'19312891131405030')");

// 和页面一样：先问是不是装备，再点使用。数据库连接必须是游戏库这一条。
$bag = \Hxxy\Player\BagService::kai();
$zhuang = (new \Hxxy\Module\Equip\EquipmentService($bag))->ruKou(10000001, 11);
if ($zhuang !== null) {
    throw new RuntimeException('银两包被当成装备了：' . $zhuang->html);
}
$yin = $bag->useItem(10000001, 11);
if (!str_contains($yin->html, '银两+1000000000') || str_contains($yin->html, '使用失败')) {
    throw new RuntimeException('十亿银两包单次使用不对：' . $yin->html);
}
$yu = $pdo->query('SELECT bbyl FROM all_yl WHERE wjid=10000001')->fetchColumn();
$jing = $pdo->query('SELECT silver_bag FROM player_char WHERE player_id=10000001')->fetchColumn();
if ((string) $yu !== '19312892131405030' || (string) $jing !== '19312892131405030') {
    throw new RuntimeException('银两没加上：背包 ' . $yu . ' 角色 ' . $jing);
}

$zhuang = (new \Hxxy\Module\Equip\EquipmentService($bag))->ruKou(10000001, 12);
if ($zhuang !== null) {
    throw new RuntimeException('如意毫毛被当成装备了：' . $zhuang->html);
}
$mao = $bag->useItem(10000001, 12);
if (!str_contains($mao->html, '使用成功！获得28天如意特权祝福') || str_contains($mao->html, '使用失败')) {
    throw new RuntimeException('如意毫毛单次使用不对：' . $mao->html);
}
$until = $pdo->query("SELECT v FROM player_kv WHERE player_id=10000001 AND k='ruyi_until'")->fetchColumn();
$left = strtotime((string) $until) - time();
if ($until === false || $left < 27 * 86400 || $left > 29 * 86400) {
    throw new RuntimeException('如意特权时间不对：' . (string) $until);
}
$leftQty = $pdo->query('SELECT qty FROM player_item WHERE id=12')->fetchColumn();
if ((string) $leftQty !== '1') {
    throw new RuntimeException('如意毫毛没有扣掉一个，还剩 ' . (string) $leftQty);
}

echo "单次使用十亿银两包、如意毫毛 通过\n";
