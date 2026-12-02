<?php

/** @var \Hxxy\Module\Sign\SignJieguo $jie */
/** @var \Hxxy\View\Lian $lian */
/** @var string $huiEwai */
foreach ($jie->hang as $hang) {
    $se = (string) ($hang['se'] ?? 'red');
    echo '<font color=' . htmlspecialchars($se, ENT_QUOTES, 'UTF-8') . '>'
        . htmlspecialchars((string) ($hang['wen'] ?? ''), ENT_QUOTES, 'UTF-8')
        . '</font><br/>';
}
echo $lian->jiu('<font color=blue>返回福利中心</font>', 307, 0, $huiEwai ?? '') . '<br/>';
echo $lian->jiu('<font color=blue>返回游戏</font>', 2, 0) . '<br/>';
