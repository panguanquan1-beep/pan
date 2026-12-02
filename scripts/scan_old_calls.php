<?php

declare(strict_types=1);

/**
 * 列出还在调用旧类的位置。
 * 用法：php scripts/scan_old_calls.php
 *
 * 这个脚本只扫描，不改文件，也不删 lib/。
 * BagService 目前对得上的只有发放、扣除、背包银两、经验。
 * 其余方法没有新服务可换。faDaoJu 失败时返回 wu 或 man，直接拿去替换 ItemDb::give 会把失败当成成功。
 */

$root = dirname(__DIR__);
$classes = [
    'ItemDb', 'CurrencyDb', 'PlayerDb', 'PetSystem', 'FubenAlign', 'QuestDb', 'EmsyAbyss',
    'Zhuanzhi39', 'Zhuanzhi79', 'PkBattle', 'StreetFeat', 'WucaiTrial', 'IceTower', 'FuliActive',
    'ChatStore', 'HunyuanBless', 'XianhunUpgrade', 'AchieveDb', 'KaitianmenQuest',
];
$pattern = '/\b(' . implode('|', $classes) . ')::([A-Za-z_][A-Za-z0-9_]*)/';
$calls = [];
$files = [];

$walk = static function (string $dir) use (&$walk, $pattern, &$calls, &$files, $classes): void {
    foreach (scandir($dir) ?: [] as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $path = $dir . '/' . $name;
        if (is_dir($path)) {
            if (str_ends_with($path, '/src/Legacy')) {
                continue;
            }
            $walk($path);
            continue;
        }
        if (!str_ends_with($name, '.php')) {
            continue;
        }
        $text = file_get_contents($path);
        if (!is_string($text) || !preg_match_all($pattern, $text, $found, PREG_SET_ORDER)) {
            continue;
        }
        $rel = substr($path, strlen(dirname(__DIR__)) + 1);
        $base = basename($path, '.php');
        foreach ($found as $one) {
            if ($base === $one[1] && str_contains($rel, '/lib/')) {
                continue;
            }
            $key = $one[1] . '::' . $one[2];
            $calls[$key] = ($calls[$key] ?? 0) + 1;
            $files[$one[1]][$rel] = true;
        }
    }
};

$walk($root);
ksort($calls);
arsort($calls);

echo "旧类方法调用（不含 src/Legacy 本体，不含各类自己的文件）\n";
echo '不同方法 ' . count($calls) . ' 个，调用 ' . array_sum($calls) . " 处\n\n";
foreach ($classes as $class) {
    $n = isset($files[$class]) ? count($files[$class]) : 0;
    echo $class . '  文件 ' . $n . "\n";
}
echo "\n调用最多的方法\n";
$i = 0;
foreach ($calls as $name => $n) {
    echo str_pad((string) $n, 5, ' ', STR_PAD_LEFT) . '  ' . $name . "\n";
    if (++$i >= 40) {
        break;
    }
}

$lib = $root . '/legacy/8.163.117.175/lib';
$left = 0;
foreach (scandir($lib) ?: [] as $name) {
    if (str_ends_with($name, '.php')) {
        $left++;
    }
}
echo "\nlib/ 里还有 {$left} 个 PHP。\n";
echo "BagService 能接的是 faDaoJu、kouWuPin、faYinLiang、faJingYanXian。\n";
echo "ItemDb::give 失败返回 false；faDaoJu 失败返回 wu 或 man。这两个字符串在 if 里为真，不能整词替换。\n";
echo "上面这些方法还有人调用时，不能删对应的旧类，也不能清空 lib/。\n";
