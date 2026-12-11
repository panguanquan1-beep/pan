<?php

/**
 * 女儿国驸马。确认之后才扣金豆。
 *
 * @var string $tiShi
 * @var bool $chengGong
 * @var bool $que
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, int $ye, string $ewai = '') use ($lian, $zhuan): string {
    return '<a href="' . $lian->diZhi($ye, 0, $ewai) . '"><font color=blue>' . $zhuan($wen) . '</font></a>';
};
echo '招亲大使<br/>';
echo '40级以上未婚男性玩家可以在此与NPC结婚，结婚〖金豆〗×5！<br/>';
if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'black' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}
if (!$que) {
    echo $lan('与NPC结婚（〖金豆〗×5）', 217, '&&confirm=1') . '<br/>';
}
echo $lan('返回游戏', 2) . '<br/>';
