<?php

declare(strict_types=1);

namespace Hxxy\Config;

/**
 * 全站配置。口令、库名、二区地址只来自环境变量或 .env。
 */
final class AppConfig
{
    private static bool $loaded = false;

    private static string $envPath = '';

    /** @var array<string, string> */
    private static array $fileEnv = [];

    private static ?string $legacyRoot = null;

    /** @var array{host:string,port:int,user:string,pass:string,game_db:string,account_db:string} */
    private static array $db = [
        'host' => '127.0.0.1',
        'port' => 3306,
        'user' => 'root',
        'pass' => '',
        'game_db' => 'hxxy',
        'account_db' => 'xxjyuser',
    ];

    public static function boot(string $projectRoot): void
    {
        if (self::$loaded) {
            return;
        }
        foreach (self::envCandidates($projectRoot) as $envPath) {
            if (is_file($envPath)) {
                self::loadEnv($envPath);
                break;
            }
        }
        self::$db = [
            'host' => self::env('DB_HOST', '127.0.0.1'),
            'port' => (int) self::env('DB_PORT', '3306'),
            'user' => self::env('DB_USER', 'root'),
            'pass' => self::env('DB_PASS', ''),
            'game_db' => self::env('DB_GAME', 'hxxy'),
            'account_db' => self::env('DB_ACCOUNT', 'xxjyuser'),
        ];
        self::$loaded = true;
        date_default_timezone_set('Asia/Shanghai');
    }

    public static function projectRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    /**
     * 旧站根目录，里面有 fqxy、css、images。
     * 电脑上是项目里的 web。
     * 手机上若把网站根指到这一层，入口会把实际目录传进来，路径键仍和旧存档一致。
     */
    public static function setLegacyRoot(string $root): void
    {
        self::$legacyRoot = rtrim(str_replace('\\', '/', $root), '/');
    }

    public static function legacyRoot(): string
    {
        if (self::$legacyRoot !== null && self::$legacyRoot !== '') {
            return self::$legacyRoot;
        }
        return self::projectRoot() . '/web';
    }

    public static function fqxyRoot(): string
    {
        return self::legacyRoot() . '/fqxy';
    }

    /** 玩家页面、地图和对白的 PHP。目录按职责分，不沿用旧站那套文件夹。 */
    public static function playRoot(): string
    {
        return self::projectRoot() . '/src/Game';
    }

    /** @return array{host:string,port:int,user:string,pass:string,game_db:string,account_db:string} */
    public static function db(): array
    {
        return self::$db;
    }

    public static function zone2Url(): string
    {
        $url = self::env('ZONE2_URL', 'http://101.33.244.2/fqxy/xyy.php');
        return rtrim($url, '?');
    }

    public static function gmSecret(): string
    {
        return self::env('GM_SECRET', '');
    }

    public static function booted(): bool
    {
        return self::$loaded;
    }

    public static function envFile(): string
    {
        return self::$envPath;
    }

    /**
     * 没读到 .env 时告诉页面该把文件放哪。
     *
     * @return list<string>
     */
    public static function envCandidates(string $projectRoot): array
    {
        $list = [
            $projectRoot . '/.env',
            $projectRoot . '/web/.env',
        ];
        $script = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');
        if ($script !== '') {
            $dir = dirname($script);
            for ($i = 0; $i < 8; $i++) {
                $list[] = $dir . '/.env';
                $parent = dirname($dir);
                if ($parent === $dir) {
                    break;
                }
                $dir = $parent;
            }
        }
        $out = [];
        foreach ($list as $path) {
            $path = str_replace('\\', '/', $path);
            if (!in_array($path, $out, true)) {
                $out[] = $path;
            }
        }
        return $out;
    }

    public static function env(string $key, string $default = ''): string
    {
        if (array_key_exists($key, self::$fileEnv)) {
            return self::$fileEnv[$key];
        }
        if (isset($_ENV[$key]) && is_string($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        $value = getenv($key);
        if ($value === false || $value === '') {
            return $default;
        }
        return $value;
    }

    private static function loadEnv(string $path): void
    {
        if (!is_file($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $eq = strpos($line, '=');
            if ($eq === false) {
                continue;
            }
            $key = trim(substr($line, 0, $eq));
            $value = trim(substr($line, $eq + 1));
            $already = getenv($key);
            if ($key === '' || ($already !== false && $already !== '')) {
                continue;
            }
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            self::$fileEnv[$key] = $value;
            $_ENV[$key] = $value;
            @putenv($key . '=' . $value);
        }
        self::$envPath = $path;
    }
}
