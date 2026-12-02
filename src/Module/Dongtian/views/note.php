<?php

/**
 * 洞天福地的一句结果。
 *
 * @var string $wen
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $zi): string => htmlspecialchars($zi, ENT_QUOTES, 'UTF-8');
echo $zhuan($wen) . '<br/>';
echo "<a href='" . $lian->diZhi(7, 31008) . "'><font color=blue>返回上一级</font></a><br/>";
echo "<a href='" . $lian->diZhi(2, 0) . "'><font color=blue>返回游戏</font></a><br/>";
