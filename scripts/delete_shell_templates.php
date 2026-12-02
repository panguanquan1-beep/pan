<?php

/**
 * 删掉已经没有业务的旧模板壳。
 * 默认只列出文件。加上 --yes 才真正删除。
 *
 * 页号路由器仍按 template/xy页号.php 打开页面。
 * 删完之后，这些页号会打不开，直到 PageRouter 改成直接打开 src 里的新页。
 *
 * 用法：
 *   php scripts/delete_shell_templates.php
 *   php scripts/delete_shell_templates.php --yes
 */

$gen = dirname(__DIR__) . '/legacy/8.163.117.175/fqxy/template/';
$ke = [
    'xy011.php', 'xy012.php', 'xy187.php', 'xy307.php', 'xy411.php',
    'xy701.php', 'xy702.php', 'xy709.php',
    'xy713.php', 'xy715.php', 'xy716.php', 'xy717.php', 'xy718.php', 'xy719.php',
    'xy723.php', 'xy724.php', 'xy760.php', 'xy763.php', 'xy796.php',
    'xy212.php', 'xy214.php', 'xy215.php', 'xy216.php', 'xy217.php', 'xy32000.php',
];
$zhen = in_array('--yes', $argv, true);
foreach ($ke as $ming) {
    $lu = $gen . $ming;
    if (!is_file($lu)) {
        echo "没有 " . $ming . "\n";
        continue;
    }
    if (!$zhen) {
        echo "将删除 " . $ming . "\n";
        continue;
    }
    if (unlink($lu)) {
        echo "已删除 " . $ming . "\n";
    } else {
        echo "删不掉 " . $ming . "\n";
    }
}
if (!$zhen) {
    echo "这是清单。确认路由器已经改道之后，再执行 php scripts/delete_shell_templates.php --yes\n";
}
