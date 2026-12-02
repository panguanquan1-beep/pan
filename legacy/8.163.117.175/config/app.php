<?php
/**
 * 旧库代码仍会 include 本文件。口令只从环境变量读取，这里不写死。
 * 由新骨架在启动时把项目根目录的 .env 载入 getenv。
 */
$hxxyEnv = static function (string $key, string $default = ''): string {
    $value = getenv($key);
    return $value === false ? $default : $value;
};

return array(
    'db' => array(
        'host' => $hxxyEnv('DB_HOST', '127.0.0.1'),
        'user' => $hxxyEnv('DB_USER', 'root'),
        'pass' => $hxxyEnv('DB_PASS', ''),
        'port' => (int) $hxxyEnv('DB_PORT', '3306'),
        'game_db' => $hxxyEnv('DB_GAME', 'hxxy'),
        'user_db' => $hxxyEnv('DB_ACCOUNT', 'xxjyuser'),
        'charset' => 'utf8mb4',
    ),
    'gm_secret' => $hxxyEnv('GM_SECRET', ''),
);
