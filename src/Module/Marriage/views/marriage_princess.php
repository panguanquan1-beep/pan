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
echo '[长安乐坊 - 招亲大使]<br/>';
echo '女儿国公主正在招选驸马。花费9金豆即可申请成为女儿国驸马，并激活已婚状态。<br/>';
echo '----------<br/>';
if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'green' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}
if (!$que) {
    echo $lan('确认花费9金豆申请成为女儿国驸马', 217, '&&confirm=1') . '<br/>';
    echo '已有配偶时不会扣除金豆。背包和驸马身份写在同一笔里，没写成时金豆还在。<br/>';
}
echo '----------<br/>';
echo $lan('我的装备', 709) . '<br/>';
echo $lan('我要离婚', 216) . '<br/>';
echo $lan('返回游戏', 2) . '<br/>';
