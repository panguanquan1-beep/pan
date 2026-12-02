<?php

/**
 * 删掉已经没有业务的旧模板壳。
 * 默认只列出文件。加上 --yes 才真正删除。
 *
 * 这些页号已经由 PageRouter 直接打开 src。
 * 先覆盖新代码，再执行 --yes。脚本不会改路由器。
 *
 * 用法：
 *   php scripts/delete_shell_templates.php
 *   php scripts/delete_shell_templates.php --yes
 */

$genGen = dirname(__DIR__) . '/legacy/8.163.117.175/';
$gen = $genGen . 'fqxy/template/';
$ke = [
    'xy011.php', 'xy012.php', 'xy187.php', 'xy307.php', 'xy411.php',
    'xy701.php', 'xy702.php', 'xy709.php',
    'xy713.php', 'xy715.php', 'xy716.php', 'xy717.php', 'xy718.php', 'xy719.php',
    'xy723.php', 'xy724.php', 'xy760.php', 'xy763.php', 'xy796.php',
    'xy212.php', 'xy214.php', 'xy215.php', 'xy216.php', 'xy217.php', 'xy32000.php',
    'xy615.php',
    'xy007.php',
    'xy156.php', 'xy157.php', 'xy158.php', 'xy159.php', 'xy160.php',
    'xy161.php', 'xy162.php', 'xy163.php', 'xy164.php', 'xy165.php', 'xy166.php',
    'xy169.php', 'xy174.php', 'xy765.php',
];
$si = [
    'lib/Marriage.php',
    'fqxy/wj/fb5jbs-1.php',
    'fqxy/wj/fb5jbs-3.php',
    'fqxy/wj/fbjy.php',
    'fqxy/wj/pk.php',
    'fqxy/wj/shxxx02.php',
    'fqxy/wj/tzmz.php',
    'fqxy/wj/wjjy.php',
    'fqxy/wj/wjxljy.php',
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
foreach ($si as $ming) {
    $lu = $genGen . $ming;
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
    echo "这是清单。先解压覆盖包，再执行 php scripts/delete_shell_templates.php --yes\n";
}
