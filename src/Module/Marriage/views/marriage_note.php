<?php

/**
 * 接受、拒绝、离婚的结果。只画句子。
 *
 * @var string $tiShi
 * @var bool $chengGong
 * @var \Hxxy\View\Lian $lian
 * @var string $fu
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, int $ye) use ($lian, $zhuan): string {
    return '<a href="' . $lian->diZhi($ye, 0) . '"><font color=blue>' . $zhuan($wen) . '</font></a>';
};
echo '[招亲大使]<br/>';
if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'green' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}
if (isset($fu) && $fu !== '') {
    echo $zhuan($fu) . '<br/>';
}
echo '----------<br/>';
echo $lan('返回婚姻登记', 212) . '<br/>';
echo $lan('返回游戏', 2) . '<br/>';
