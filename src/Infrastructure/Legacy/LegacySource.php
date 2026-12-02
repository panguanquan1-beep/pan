<?php

declare(strict_types=1);

namespace Hxxy\Infrastructure\Legacy;

use Hxxy\Config\AppConfig;

/**
 * 旧页面在 PHP 8 里有两类语法过不去，这里只改写法，不改判断。
 * 1. $row[ip]、 $row[血] 这种没加引号的键，运行时会直接中断。全大写的常量名不动。
 * 2. 读取 legacy 目录里的 .php 时，在编译前换成加引号的写法，模板文件本身不改。
 */
final class LegacySource
{
    /** @var array<string, string> */
    private static array $cache = [];

    public static function install(): void
    {
        LegacyFileStream::install();
    }

    public static function rewriteFile(string $path): string
    {
        $mtime = @filemtime($path);
        $size = @filesize($path);
        $key = $path . '|' . $mtime . '|' . $size;
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $code = file_get_contents($path);
        if ($code === false) {
            return '';
        }
        $rewritten = self::quoteBareKeys($code);
        self::$cache[$key] = $rewritten;
        return $rewritten;
    }

    public static function shouldRewrite(string $path, string $mode): bool
    {
        if (!str_contains($mode, 'r') || preg_match('/[wac+]/', $mode) === 1) {
            return false;
        }
        if (!str_ends_with($path, '.php')) {
            return false;
        }
        $root = AppConfig::legacyRoot();
        return $root !== '' && str_starts_with($path, $root . '/');
    }

    public static function quoteBareKeys(string $code): string
    {
        $tokens = token_get_all($code);
        $out = '';
        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];
            if (!is_array($token) || $token[0] !== T_VARIABLE) {
                $out .= is_array($token) ? $token[1] : $token;
                continue;
            }
            $bracket = self::nextSolid($tokens, $i + 1);
            if ($bracket >= $count || $tokens[$bracket] !== '[') {
                $out .= $token[1];
                continue;
            }
            $nameAt = self::nextSolid($tokens, $bracket + 1);
            if (
                $nameAt >= $count
                || !is_array($tokens[$nameAt])
                || $tokens[$nameAt][0] !== T_STRING
            ) {
                $out .= $token[1];
                continue;
            }
            $end = self::nextSolid($tokens, $nameAt + 1);
            if ($end >= $count || $tokens[$end] !== ']') {
                $out .= $token[1];
                continue;
            }
            $name = $tokens[$nameAt][1];
            if (preg_match('/^[A-Z][A-Z0-9_]*$/', $name) === 1 || in_array($name, ['true', 'false', 'null'], true)) {
                $out .= $token[1];
                continue;
            }
            $out .= $token[1] . "['" . str_replace(['\\', "'"], ['\\\\', "\\'"], $name) . "']";
            $i = $end;
        }
        return $out;
    }

    /**
     * @param list<array{0:int,1:string,2:int}|string> $tokens
     */
    private static function nextSolid(array $tokens, int $index): int
    {
        $count = count($tokens);
        while ($index < $count && is_array($tokens[$index]) && $tokens[$index][0] === T_WHITESPACE) {
            $index++;
        }
        return $index;
    }
}
