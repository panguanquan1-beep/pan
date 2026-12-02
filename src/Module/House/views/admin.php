<?php

/**
 * 房屋管理员。只画 $mian 里的商品和名下住宅。
 *
 * @var array<string,mixed> $mian
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$jiaWen = static function (array $hang): string {
    $shu = (int) ($hang['base_price'] ?? $hang['sale_price'] ?? 0);
    $bi = (($hang['currency'] ?? $hang['sale_currency'] ?? '') === 'silver') ? '银两' : '金豆';

    return $shu . $bi;
};
$biao = static function (string $dong, string $lei, int $shi) use ($lian, $zhuan): void {
    $di = $zhuan($lian->diZhi(174, 0));
    echo "<form method='post' action='" . $di . "'>";
    echo "<input type='hidden' name='house_action' value='" . $zhuan($dong) . "'>";
    if ($lei !== '') {
        echo "<input type='hidden' name='house_type' value='" . $zhuan($lei) . "'>";
    }
    if ($shi > 0) {
        echo "<input type='hidden' name='instance_id' value='" . $shi . "'>";
    }
    $an = $dong === 'buy_official' ? '购买此官宅' : ($lei === 'mansion' ? '购买豪宅' : '购买民宅');
    echo "<input type='submit' value='" . $an . "' onclick=\"return confirm('确认购买？');\"></form>";
};

echo '<font color=red>房屋管理员</font><br>欢迎来到住宅管理处，民宅、豪宅和官宅都可以在这里购买。<br>-------------------------<br>';
if ((string) ($mian['wen'] ?? '') !== '') {
    echo '<font color=red>' . $zhuan((string) $mian['wen']) . '</font><br>-------------------------<br>';
}
$you = is_array($mian['you'] ?? null) ? $mian['you'] : null;
if ($you !== null) {
    $leiMing = $you['house_type'] === 'residence' ? '民宅' : ($you['house_type'] === 'mansion' ? '豪宅' : '官宅');
    $ming = $zhuan((string) $you['house_name']);
    echo $you['house_type'] === 'official'
        ? '你当前拥有：<font color=red>' . $ming . '</font>（' . $leiMing . '）<br>'
        : '你当前拥有：<font color=red>【' . $ming . '】</font>（' . $leiMing . '）<br>';
    if ((string) $you['location_name'] !== '') {
        echo '所在地：' . $zhuan((string) $you['location_name']) . '<br>';
    }
    echo '每名玩家只能拥有一套住宅。<br>';
    $di = $zhuan($lian->diZhi(174, 0));
    echo "<form method='post' action='" . $di . "'>将住宅转让给（填写接收方角色名或玩家 ID）：<br>";
    echo "<input type='text' name='target_player' maxlength='32' required><br>";
    echo "<input type='hidden' name='house_action' value='transfer'>";
    echo "<input type='submit' value='确认转让' onclick=\"return confirm('确认将住宅及已摆放家具转让给该玩家？');\"></form>";
    echo '<br><font color=gray>转让不会清空房屋、已摆放家具和房屋仓库；未摆放的背包家具不会转移。</font><br>';
    echo "<a href='" . $lian->diZhi(155, 0) . "'><font color=blue>进入我的住宅</font></a><br>";
} else {
    echo '你目前没有住宅。请选择购买：<br><br>';
    if (is_array($mian['min'] ?? null)) {
        echo '【民宅】（' . $jiaWen($mian['min']) . '）<br>';
        $biao('buy_standard', 'residence', 0);
        echo '<br>';
    } else {
        echo '<font color=red>民宅商品尚未初始化。</font><br>';
    }
    if (is_array($mian['hao'] ?? null)) {
        echo '【豪宅】（' . $jiaWen($mian['hao']) . '）<br>';
        $biao('buy_standard', 'mansion', 0);
        echo '<br>';
    } else {
        echo '<font color=red>豪宅商品尚未初始化。</font><br>';
    }
    echo '-------------------------<br><font color=red>可购买官宅</font><br>';
    $guan = is_array($mian['guan'] ?? null) ? $mian['guan'] : [];
    if ($guan === []) {
        echo '目前没有开放出售的官宅。<br>';
    }
    foreach ($guan as $hang) {
        if (!is_array($hang)) {
            continue;
        }
        echo $zhuan((string) $hang['house_name']) . '（' . $zhuan((string) $hang['location_name']) . '）<br>';
        echo '价格：' . $jiaWen($hang);
        $biao('buy_official', '', (int) $hang['id']);
        echo '<br>';
    }
}
echo '-------------------------<br>';
echo "<a href='" . $lian->diZhi(2, 0) . "'><font color=blue>返回游戏</font></a><br>";
