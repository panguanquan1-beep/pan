<?php

/**
 * 副本结果。只画仓库交来的句子。
 *
 * @var bool $cheng
 * @var list<string> $hang
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$se = $cheng ? 'black' : 'red';
foreach ($hang as $line) {
    if ($line === '') {
        continue;
    }
    echo '<font color=' . $se . '>' . $zhuan($line) . '</font><br/>';
}
