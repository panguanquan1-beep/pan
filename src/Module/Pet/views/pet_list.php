<?php

/** @var array<string, mixed> $chongYe */
if (!isset($chongYe) || !is_array($chongYe)) {
    echo "<font color=black>宠物列表暂时打不开。</font><br/>";
    return;
}

$lian = static function ($hang): string {
    if (!is_array($hang)) {
        return '';
    }

    return cmd_a((string) ($hang['wen'] ?? ''), $hang['ye'] ?? 0, $hang['npc'] ?? 0);
};

$hei = static function (string $wen): void {
    echo "<font color=black>" . $wen . "</font><br/>";
};

$tiShi = trim((string) ($chongYe['tiShi'] ?? ''));
if ($tiShi !== '') {
    $hei(htmlspecialchars($tiShi, ENT_QUOTES, 'UTF-8'));
}

$dang = $chongYe['dang'] ?? null;
if (is_array($dang)) {
    $hei((string) ($dang['qian'] ?? '') . (int) ($dang['deng'] ?? 1) . '级' . (string) ($dang['ming'] ?? ''));
    if ((string) ($dang['zhiYe'] ?? '') !== '') {
        $hei('职业:' . (string) $dang['zhiYe']);
    } elseif (is_array($dang['zhiYeLian'] ?? null)) {
        echo $lian($dang['zhiYeLian']) . "<br/>";
    }
    $hei('生命:' . (string) ($dang['xue'] ?? ''));
    $hei('攻击:' . (string) ($dang['gong'] ?? ''));
    $hei('魔攻:' . (string) ($dang['mo'] ?? ''));
    $hei('防御:' . (string) ($dang['fang'] ?? ''));
    foreach (($dang['kuo'] ?? []) as $hang) {
        $hei(htmlspecialchars((string) $hang, ENT_QUOTES, 'UTF-8'));
    }
    if ((string) ($dang['yuanGong'] ?? '') !== '') {
        $hei((string) $dang['yuanGong']);
    }
    if ((string) ($dang['yuanFang'] ?? '') !== '') {
        $hei((string) $dang['yuanFang']);
    }
    $hei('经验:' . (string) ($dang['jingYan'] ?? ''));
    foreach (($dang['lian'] ?? []) as $hang) {
        echo $lian($hang) . "<br/>";
    }
    if ((string) ($dang['zhuangBei'] ?? '') !== '') {
        $hei((string) $dang['zhuangBei']);
    }
    $hei('========');
    $ju = $dang['gongJu'] ?? [];
    if (is_array($ju)) {
        $duan = [];
        foreach ($ju as $hang) {
            $duan[] = $lian($hang);
        }
        echo implode("<font color=black>|</font>", $duan) . "<br/>";
    }
    foreach (($dang['xiu'] ?? []) as $hang) {
        $hei(htmlspecialchars((string) $hang, ENT_QUOTES, 'UTF-8'));
    }
    $hei('这里便是水陆大会的【神龙祭台】');
    $hei('召唤各种神龙将会为你的宠物提供强大的属性！');
    foreach (($dang['ji'] ?? []) as $hang) {
        if (!is_array($hang)) {
            continue;
        }
        echo "<font color=black>" . (string) ($hang['ming'] ?? '') . "</font>";
        echo $lian($hang['fang'] ?? null);
        echo $lian($hang['gong'] ?? null);
        $hei((string) ($hang['wei'] ?? ''));
    }
    $hei('========');
}

$lie = is_array($chongYe['lie'] ?? null) ? $chongYe['lie'] : [];
$hei('你有宠物：' . (string) ($lie['shu'] ?? '0/8'));
foreach (($lie['hang'] ?? []) as $hang) {
    if (!is_array($hang)) {
        continue;
    }
    echo "<font color=black>" . (int) ($hang['xu'] ?? 0) . ".</font>";
    echo $lian(['wen' => $hang['ming'] ?? '', 'ye' => $hang['ye'] ?? 362, 'npc' => $hang['npc'] ?? 0]);
    echo "<font color=black>(" . (int) ($hang['deng'] ?? 1) . ") </font>";
    echo $lian($hang['anniu'] ?? null);
    echo "<br/>";
}
echo $lian($lie['gua'] ?? null) . "<br/>";
echo $lian($chongYe['hui'] ?? null) . "<br/>";
