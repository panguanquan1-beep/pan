<?php

/**
 * 删掉已经收进 src 的两个旧类。可以重复执行。
 */
$root = dirname(__DIR__) . '/legacy/8.163.117.175/lib';
foreach (['Dongtian.php', 'FeatQuest.php'] as $name) {
    $path = $root . '/' . $name;
    if (!is_file($path)) {
        echo "已经不在 {$name}\n";
        continue;
    }
    if (!unlink($path)) {
        fwrite(STDERR, "删不掉 {$name}\n");
        exit(1);
    }
    echo "删除 {$name}\n";
}
echo "完成\n";
