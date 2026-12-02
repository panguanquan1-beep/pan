<?php

/**
 * 删掉已经收进 src 的客栈、NPC、进游戏补档、门派、管家和家具表。可以重复执行。
 */
$root = dirname(__DIR__) . '/legacy/8.163.117.175/lib';
foreach ([
    'InnSleep.php',
    'NpcFunc.php',
    'NpcBuy.php',
    'PlayerInit.php',
    'MenpaiGate.php',
    'HouseButler.php',
    'HouseFurnitureCatalog.php',
] as $name) {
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
