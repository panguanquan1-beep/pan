<?php

/**
 * 婚姻登记。只画 $mian，不查库。
 *
 * @var string $tiShi
 * @var bool $chengGong
 * @var array{wo:?array<string,mixed>,lai:list<array<string,mixed>>,qu:list<array<string,mixed>>} $mian
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, int $ye, int $npc = 0) use ($lian, $zhuan): string {
    return '<a href="' . $lian->diZhi($ye, $npc) . '"><font color=blue>' . $zhuan($wen) . '</font></a>';
};
$ming = static function (array $hang, string $lanMing, string $idLan) use ($zhuan): string {
    $zi = (string) ($hang[$lanMing] ?? '');

    return $zhuan($zi !== '' ? $zi : '玩家' . (int) ($hang[$idLan] ?? 0));
};

if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'green' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}
echo '[招亲大使 - 婚姻登记]<br/>';
echo '----------<br/>';
$wo = $mian['wo'];
$pei = is_array($wo) ? (int) $wo['spouse_id'] : 0;
if ($pei > 0) {
    $peiMing = is_array($wo) ? (string) $wo['spouse_name'] : '';
    echo '你目前的婚姻状态：<font color=green>已婚</font><br/>';
    echo '伴侣：' . $zhuan($peiMing !== '' ? $peiMing : '未知') . '<br/>';
    echo '婚戒、婚链装备格已开放，可在“我的装备”中佩戴。<br/>';
    echo $lan('我的装备', 709) . '<br/>';
    echo $lan('我要离婚', 216) . '<br/>';
} else {
    echo '你目前是单身，只能向异性玩家求婚；双方都必须是单身状态。<br/>';
    echo "<form action='" . $lian->diZhi(212, 0) . "' method='POST'>";
    echo '求婚宣言：<input type="text" name="jdqg" maxlength="120" placeholder="请输入你的求婚宣言" /><br/>';
    echo '对方玩家ID：<input type="tel" name="sl" maxlength="8" placeholder="例如 10000044" onkeyup="this.value=this.value.replace(/\\D/g,\'\')" /><br/>';
    echo '<input type="submit" name="submit" value="发送求婚" /><br/>';
    echo '</form>';
}
if ($mian['lai'] !== []) {
    echo '----------<br/><font color=black>收到的求婚：</font><br/>';
    foreach ($mian['lai'] as $hang) {
        echo $ming($hang, 'from_name', 'from_id') . '：' . $zhuan((string) ($hang['message'] ?? '')) . '<br/>';
        echo $lan('接受', 214, (int) $hang['id']) . ' | ' . $lan('拒绝', 215, (int) $hang['id']) . '<br/>';
    }
}
if ($mian['qu'] !== []) {
    echo '----------<br/><font color=black>我发出的求婚（等待回应）：</font><br/>';
    foreach ($mian['qu'] as $hang) {
        echo $ming($hang, 'to_name', 'to_id') . '：' . $zhuan((string) ($hang['message'] ?? '')) . '<br/>';
    }
}
echo '----------<br/>' . $lan('返回游戏', 2) . '<br/>';
