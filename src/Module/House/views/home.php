<?php

/**
 * 管家和已摆放家具。只画 $mian。
 *
 * @var array<string,mixed> $mian
 * @var \Hxxy\View\Lian $lian
 */

$zhuan = static fn (string $wen): string => htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
$lan = static function (string $wen, int $ye, int|string $npc = 0) use ($lian, $zhuan): string {
    return "<a href='" . $lian->diZhi($ye, $npc) . "'><font color=blue>" . $zhuan($wen) . '</font></a>';
};
$jiao = static function (bool $daiGuan) use ($lan): void {
    echo '<br>';
    if ($daiGuan) {
        echo $lan('返回管家', 156, 0) . '<br>';
    }
    echo $lan('返回游戏', 2, 0) . '<br>';
    echo '<font color=black>----------------------</font><br>';
};

$yang = (string) ($mian['yang'] ?? '');
if ($yang === 'kong' || $yang === 'cuo' || $yang === 'guan') {
    echo '<font color=black>' . $zhuan((string) ($mian['wen'] ?? '')) . '</font><br>';
    $jiao($yang !== 'kong');
} elseif ($yang === 'guanJia') {
    $tip = is_array($mian['tip'] ?? null) ? $mian['tip'] : [];
    \Hxxy\Module\House\GuanJiaJiaJu::hua((int) $wjid, $lan, $tip, !empty($mian['mai']));
} elseif ($yang === 'tan') {
    echo '<font color=red>管家</font><br>';
    if (!empty($mian['zhuRen'])) {
        echo '<font color=black>主人,有什么我能帮助你的吗？</font><br>';
        echo $lan('房屋改名', 165) . '<br>';
        echo $lan('打造家具', 157) . '<br>';
        echo $lan('查看家具及摆放情况', 160) . '<br>';
        echo $lan('邀请好友', 166) . '<br>';
        echo $lan('踢出玩家', 169) . '<br>';
    } else {
        echo '<font color=black>亲爱的客人！欢迎参观可不要惹主人生气哦</font><br>';
    }
    $jiao(false);
} elseif ($yang === 'duan') {
    echo '<font color=black>' . $zhuan((string) ($mian['wen'] ?? '')) . '</font><br>';
    if (($mian['fu'] ?? '') !== '') {
        echo '<font color=black>' . $zhuan((string) $mian['fu']) . '</font><br>';
    }
    $jiao(true);
} elseif ($yang === 'dian') {
    $biao = is_array($mian['biao'] ?? null) ? $mian['biao'] : ['zhu' => '', 'lie' => []];
    echo '<font color=black>' . $zhuan((string) $biao['zhu']) . '</font><br>';
    foreach ($biao['lie'] as $hang) {
        echo $lan((string) $hang['ming'], 158, (int) $hang['id']);
        echo '<font color=black>' . $zhuan((string) $hang['jia']) . '</font>';
        echo $lan('打造', 159, (int) $hang['id']) . '<br>';
    }
    $jiao(true);
} elseif ($yang === 'kan') {
    if ((string) ($mian['ming'] ?? '') === '') {
        echo '<font color=black>' . $zhuan((string) ($mian['wen'] ?? '')) . '</font><br>';
    } else {
        echo '<font color=red>' . $zhuan((string) $mian['ming']) . '</font><br>';
        echo '<font color=black>' . $zhuan((string) ($mian['wen'] ?? '')) . '</font><br>';
    }
    echo $lan('返回上级', 157) . '<br><br>';
    echo $lan('返回游戏', 2) . '<br>';
    echo '<font color=black>----------------------</font><br>';
} elseif ($yang === 'shan') {
    $shan = is_array($mian['shan'] ?? null) ? $mian['shan'] : ['color' => 'red', 'msg' => ''];
    $se = preg_match('/^[a-z]+$/', (string) ($shan['color'] ?? '')) ? (string) $shan['color'] : 'black';
    echo '<font color=' . $se . '>' . $zhuan((string) ($shan['msg'] ?? '')) . '</font><br>';
    $jiao(true);
} elseif ($yang === 'lie') {
    $shan = $mian['shan'] ?? null;
    if (is_array($shan) && (string) ($shan['msg'] ?? '') !== '') {
        $se = preg_match('/^[a-z]+$/', (string) ($shan['color'] ?? '')) ? (string) $shan['color'] : 'black';
        echo '<font color=' . $se . '>' . $zhuan((string) $shan['msg']) . '</font><br>';
    }
    echo '<font color=black>我的家具：</font><br>';
    $lie = is_array($mian['lie'] ?? null) ? $mian['lie'] : [];
    if ($lie === []) {
        echo '<font color=black>你还未拥有家具</font><br>';
    }
    foreach ($lie as $hang) {
        echo '<font color=black>' . (int) $hang['n'] . '.</font>';
        echo $lan((string) $hang['ming'], 161, (int) $hang['id']);
        if (!empty($hang['bai'])) {
            echo '<font color=black>(已摆放)</font>';
            if (!empty($hang['keShou'])) {
                echo '<font color=black>|</font>' . $lan('取消摆放', 163, (int) $hang['id']);
            }
        } else {
            echo '<font color=black>(未摆放)</font><font color=black>|</font>' . $lan('摆放', 162, (int) $hang['id']);
        }
        if (!empty($hang['keSheng'])) {
            echo '<font color=black>|</font>' . $lan('升级', 164, (int) $hang['id']) . '<br>';
        } else {
            echo '<br>';
        }
    }
    $jiao(true);
} elseif ($yang === 'xiang') {
    if ((string) ($mian['ming'] ?? '') !== '') {
        echo '<font color=red>' . $zhuan((string) $mian['ming']) . '</font><br>';
    }
    foreach ((array) ($mian['hang'] ?? []) as $hang) {
        echo '<font color=black>' . $zhuan((string) $hang) . '</font><br>';
    }
    if ((string) ($mian['ming'] ?? '') !== '') {
        echo $lan('返回上级', 160) . '<br>';
    }
    echo $lan('返回游戏', 2) . '<br>';
    echo '<font color=black>----------------------</font><br>';
} elseif ($yang === 'sheng') {
    foreach ((array) ($mian['tip'] ?? []) as $hang) {
        if ((string) $hang === '') {
            echo '<br>';
            continue;
        }
        echo '<font color=red>' . $zhuan((string) $hang) . '</font><br>';
    }
    if ((string) ($mian['ming'] ?? '') !== '') {
        echo '<font color=red>' . $zhuan((string) $mian['ming']) . '</font><br>';
    }
    if ((string) ($mian['biao'] ?? '') !== '') {
        echo '<font color=black>' . $zhuan((string) $mian['biao']) . '</font><br>';
    }
    foreach ((array) ($mian['hang'] ?? []) as $hang) {
        echo '<font color=black>' . $zhuan((string) $hang) . '</font><br>';
    }
    if ((string) ($mian['an'] ?? '') !== '' && (int) ($mian['que'] ?? 0) > 0) {
        echo $lan((string) $mian['an'], 158, (int) $mian['que']) . '<br>';
    }
    echo $lan('返回上级', 156) . '<br>';
    echo $lan('返回游戏', 2) . '<br>';
    echo '<font color=black>----------------------</font><br>';
} elseif ($yang === 'fang') {
    if ((string) ($mian['ming'] ?? '') !== '') {
        echo '<font color=red>' . $zhuan((string) $mian['ming']) . '</font><br>';
    }
    foreach ((array) ($mian['hang'] ?? []) as $hang) {
        echo '<font color=black>' . $zhuan((string) $hang) . '</font><br>';
    }
    echo $lan('返回游戏', 2) . '<br>';
    echo $lan('返回场景', 2) . '<br>';
}
