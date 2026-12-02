<?php

/**
 * 把已经永久关闭的活动模板移进 template/_archive/。
 * 可以重复执行：已经在归档目录里的会跳过。
 */
$root = dirname(__DIR__);
require $root . '/src/Module/Activity/Closed.php';

$src = $root . '/legacy/8.163.117.175/fqxy/template';
$dst = $src . '/_archive';
if (!is_dir($dst) && !mkdir($dst, 0755, true) && !is_dir($dst)) {
    fwrite(STDERR, "建不起归档目录\n");
    exit(1);
}

$n = 0;
foreach (\Hxxy\Module\Activity\Closed::YE as $ye) {
    $name = 'xy' . $ye . '.php';
    $from = $src . '/' . $name;
    $to = $dst . '/' . $name;
    if (is_file($from)) {
        if (!rename($from, $to)) {
            fwrite(STDERR, "移不动 {$name}\n");
            exit(1);
        }
        echo "归档 {$name}\n";
        $n++;
        continue;
    }
    if (is_file($to)) {
        continue;
    }
    fwrite(STDERR, "找不到 {$name}\n");
    exit(1);
}

echo "完成，新归档 {$n} 份\n";
