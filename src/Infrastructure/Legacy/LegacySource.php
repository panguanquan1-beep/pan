<?php

declare(strict_types=1);

namespace Hxxy\Infrastructure\Legacy;

use Hxxy\Config\AppConfig;

/**
 * 旧页面在 PHP 8 里有两类写法会中断，这里只改写法，不改判断。
 * 1. $row[ip]、 $row[血] 这种没加引号的键。全大写的常量名不动。
 * 2. a5 这种没定义的常量。PHP 5 会把它当成字符串 "a5" 继续跑，PHP 8 会直接停。
 * 读取旧页面和搬进 src 的旧类时，在编译前换成加引号的写法，文件本身不改。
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
        $path = str_replace('\\', '/', $path);
        foreach (self::rewriteRoots() as $root) {
            if ($root !== '' && str_starts_with($path, $root . '/')) {
                return true;
            }
        }
        return false;
    }

    /** @return list<string> */
    private static function rewriteRoots(): array
    {
        $project = AppConfig::projectRoot();
        return [
            AppConfig::legacyRoot(),
            $project . '/src/Game',
            $project . '/src/Legacy',
        ];
    }

    public static function quoteBareKeys(string $code): string
    {
        $tokens = token_get_all($code);
        $out = '';
        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];
            if (is_array($token) && $token[0] === T_VARIABLE) {
                $end = self::bareKeyEnd($tokens, $i, $count);
                if ($end !== null) {
                    $nameAt = self::nextSolid($tokens, self::nextSolid($tokens, $i + 1) + 1);
                    $name = $tokens[$nameAt][1];
                    $piece = $token[1] . "['" . self::escape($name) . "']";
                    $prev = self::prevSolid($tokens, $i - 1);
                    $inSimpleString = $prev >= 0 && (
                        $tokens[$prev] === '"'
                        || (is_array($tokens[$prev]) && $tokens[$prev][0] === T_ENCAPSED_AND_WHITESPACE)
                    );
                    $out .= $inSimpleString ? '{' . $piece . '}' : $piece;
                    $i = $end;
                    continue;
                }
            }
            if (is_array($token) && $token[0] === T_STRING && self::shouldQuoteBareConstant($tokens, $i, $count)) {
                $out .= "'" . self::escape($token[1]) . "'";
                continue;
            }
            $out .= is_array($token) ? $token[1] : $token;
        }
        return $out;
    }

    /**
     * @param list<array{0:int,1:string,2:int}|string> $tokens
     */
    private static function bareKeyEnd(array $tokens, int $index, int $count): ?int
    {
        $bracket = self::nextSolid($tokens, $index + 1);
        if ($bracket >= $count || $tokens[$bracket] !== '[') {
            return null;
        }
        $nameAt = self::nextSolid($tokens, $bracket + 1);
        if ($nameAt >= $count || !is_array($tokens[$nameAt]) || $tokens[$nameAt][0] !== T_STRING) {
            return null;
        }
        $name = $tokens[$nameAt][1];
        if (preg_match('/^[A-Z][A-Z0-9_]*$/', $name) === 1 || in_array(strtolower($name), ['true', 'false', 'null'], true)) {
            return null;
        }
        $end = self::nextSolid($tokens, $nameAt + 1);
        if ($end >= $count || $tokens[$end] !== ']') {
            return null;
        }
        return $end;
    }

    /**
     * @param list<array{0:int,1:string,2:int}|string> $tokens
     */
    private static function shouldQuoteBareConstant(array $tokens, int $index, int $count): bool
    {
        $name = $tokens[$index][1];
        if (in_array(strtolower($name), ['true', 'false', 'null', 'self', 'parent', 'static'], true)) {
            return false;
        }
        if (preg_match('/^[A-Z][A-Z0-9_]*$/', $name) === 1) {
            return false;
        }
        $next = self::nextSolid($tokens, $index + 1);
        if ($next < $count) {
            $ahead = $tokens[$next];
            if ($ahead === '(' || (is_array($ahead) && in_array($ahead[0], [T_DOUBLE_COLON, T_NS_SEPARATOR], true))) {
                return false;
            }
            if (is_array($ahead) && $ahead[0] === T_VARIABLE) {
                return false;
            }
            if (($ahead === '|' || $ahead === '&') && self::looksLikeTypeUnion($tokens, $index, $count)) {
                return false;
            }
        }
        $prev = self::prevSolid($tokens, $index - 1);
        if ($prev < 0) {
            return false;
        }
        $before = $tokens[$prev];
        if (($before === '|' || $before === '&') && self::looksLikeTypeUnion($tokens, $index, $count)) {
            return false;
        }
        if ($before === ':' && self::prevSolid($tokens, $prev - 1) >= 0 && $tokens[self::prevSolid($tokens, $prev - 1)] === ')') {
            return false;
        }
        return self::isValueContext($before);
    }

    /**
     * @param list<array{0:int,1:string,2:int}|string> $tokens
     */
    private static function looksLikeTypeUnion(array $tokens, int $index, int $count): bool
    {
        $depth = 0;
        for ($j = $index + 1; $j < $count; $j++) {
            $token = $tokens[$j];
            if (is_array($token) && $token[0] === T_WHITESPACE) {
                continue;
            }
            if ($token === '(') {
                $depth++;
                continue;
            }
            if ($token === ')') {
                if ($depth === 0) {
                    return false;
                }
                $depth--;
                continue;
            }
            if ($depth === 0 && ($token === ',' || $token === ';' || $token === '{' || $token === '=')) {
                return false;
            }
            if ($depth === 0 && is_array($token) && $token[0] === T_VARIABLE) {
                return true;
            }
        }
        return false;
    }

    private static function isValueContext(array|string $token): bool
    {
        if (is_string($token)) {
            return in_array($token, ['(', ',', '[', '=', '.', '+', '-', '*', '/', '%', '<', '>', '!', '~', '?', ':', '&', '|', '^', '{', '@'], true);
        }
        return in_array($token[0], [
            T_DOUBLE_ARROW, T_ECHO, T_PRINT, T_RETURN, T_CASE, T_THROW,
            T_BOOLEAN_AND, T_BOOLEAN_OR, T_LOGICAL_AND, T_LOGICAL_OR, T_LOGICAL_XOR,
            T_COALESCE, T_SPACESHIP, T_CONCAT_EQUAL, T_PLUS_EQUAL, T_MINUS_EQUAL,
            T_MUL_EQUAL, T_DIV_EQUAL, T_MOD_EQUAL, T_AND_EQUAL, T_OR_EQUAL, T_XOR_EQUAL,
            T_SL, T_SR, T_IS_EQUAL, T_IS_NOT_EQUAL, T_IS_IDENTICAL, T_IS_NOT_IDENTICAL,
            T_IS_SMALLER_OR_EQUAL, T_IS_GREATER_OR_EQUAL,
            T_OPEN_TAG, T_OPEN_TAG_WITH_ECHO,
        ], true);
    }

    private static function escape(string $name): string
    {
        return str_replace(['\\', "'"], ['\\\\', "\\'"], $name);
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

    /**
     * @param list<array{0:int,1:string,2:int}|string> $tokens
     */
    private static function prevSolid(array $tokens, int $index): int
    {
        while ($index >= 0 && is_array($tokens[$index]) && $tokens[$index][0] === T_WHITESPACE) {
            $index--;
        }
        return $index;
    }
}
