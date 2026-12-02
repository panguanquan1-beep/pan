<?php

/**
 * 国家入口。只把参数交给 CountryStore，画面在 views/country_panel.php。
 * $moShi：hall 国家页，street 玄武大街大使，war 攻城页。
 */

$pid = (int) ($wjid ?? 0);
$moShi = isset($moShi) ? (string) $moShi : 'hall';
$yeHao = $moShi === 'street' ? 7 : ($moShi === 'war' ? 187 : 32000);
$dian = $moShi === 'street' ? 1332 : (int) ($npcc ?? 0);
$cang = \Hxxy\Module\Faction\CountryStore::kai();
$zhuan = static function (string $wen): string {
    return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
};
$lian = function (string $wenZi, string $dongZuo = '') use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1, $yeHao, $dian, $zhuan): string {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = $yeHao;
    $npc[] = $dian;
    $url = 'xy.php?uid=' . $pid . '&cmd=' . $cmid . '&sid=' . rawurlencode((string) $a1);
    if ($dongZuo !== '') {
        $url .= '&nact=' . rawurlencode($dongZuo);
    }

    return '<a href="' . $zhuan($url) . '"><font color=blue>' . $zhuan($wenZi) . '</font></a>';
};
$hui = function (string $wenZi = '返回游戏') use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1, $zhuan): string {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;

    return '<a href="xy.php?uid=' . $pid . '&cmd=' . $cmid . '&sid=' . rawurlencode((string) $a1) . '"><font color=blue>' . $zhuan($wenZi) . '</font></a>';
};

$dong = isset($_GET['nact']) ? trim((string) $_GET['nact']) : '';
$tiShi = '';
$chengGong = true;
$jie = null;
if ($dong === 'found') {
    $jie = $cang->jianGuo($pid, isset($_GET['cname']) ? (string) $_GET['cname'] : '');
} elseif (str_starts_with($dong, 'join:')) {
    $jie = $cang->jiaRu($pid, (int) substr($dong, 5));
} elseif (str_starts_with($dong, 'donate:')) {
    $duan = explode(':', $dong);
    $jie = $cang->juanWu($pid, (string) ($duan[1] ?? ''), (int) ($duan[2] ?? 0));
} elseif (str_starts_with($dong, 'donatesilver:')) {
    $jie = $cang->juanYin($pid, (int) substr($dong, 13));
} elseif (str_starts_with($dong, 'appoint:')) {
    $duan = explode(':', $dong);
    $jie = $cang->renMing($pid, (string) ($duan[1] ?? ''), (int) ($duan[2] ?? 0));
} elseif ($dong === 'warreward') {
    $jie = $cang->lingJiang($pid);
} elseif (str_starts_with($dong, 'jiesuan:')) {
    $jie = $cang->jieSuan($pid, (int) substr($dong, 8));
} elseif (str_starts_with($dong, 'upgrade:')) {
    $jie = $cang->shengJi($pid, substr($dong, 8));
} elseif ($dong === 'claimflag') {
    $jie = $cang->lingQi($pid);
} elseif (str_starts_with($dong, 'worship:')) {
    $jie = $cang->moBai($pid, substr($dong, 8));
} elseif (str_starts_with($dong, 'train:')) {
    $duan = explode(':', $dong);
    $jie = $cang->xiuLian($pid, (string) ($duan[1] ?? ''), (int) ($duan[2] ?? 1));
} elseif ($dong === 'resettrain') {
    $jie = $cang->chongZhi($pid);
} elseif (str_starts_with($dong, 'heart:')) {
    $jie = $cang->xuanXin($pid, substr($dong, 6));
} elseif ($dong === 'heartup') {
    $jie = $cang->shengXin($pid);
} elseif (str_starts_with($dong, 'yaoshi:')) {
    $jie = $cang->yaoShi($pid, $dong);
} elseif (str_starts_with($dong, 'war:')) {
    $duan = explode(':', $dong);
    $jie = $cang->shenQing($pid, (int) ($duan[2] ?? 0), (string) ($duan[1] ?? 'attack'));
} elseif (str_starts_with($dong, 'warenter:')) {
    $jie = $cang->keJin($pid, (int) substr($dong, 9));
    if ($jie->ok && class_exists('iniFile', false)) {
        $ini = new iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', ['x' => 74, 'y' => 26]);
    } elseif ($jie->ok) {
        $jie = new \Hxxy\Module\Faction\CangJieguo(false, 'mang', '现在进不去战场。');
    }
} elseif ($dong === 'claimtask') {
    $jie = $cang->lingRen($pid);
} elseif ($dong === 'claimreward') {
    $jie = $cang->lingRenJiang($pid);
} elseif ($dong === 'buydragon') {
    $jie = $cang->maiLong($pid);
} elseif ($dong === 'enter') {
    $woKan = $cang->kan($pid);
    if ($woKan === null) {
        $tiShi = '你还没有国家。';
        $chengGong = false;
    } elseif (!class_exists('iniFile', false)) {
        $tiShi = '现在进不去国家广场。';
        $chengGong = false;
    } else {
        $ini = new iniFile('ache/' . $pid . '/user.ini');
        $ini->updItem('地图坐标', ['x' => 97, 'y' => 0]);
        $tiShi = '已进入国家广场。';
    }
} elseif ($dong !== '') {
    $tiShi = '这个操作还没接到新仓库，没有扣物品，也没有改国家。';
    $chengGong = false;
}
if ($jie !== null) {
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
}

$wo = $cang->kan($pid);
$mian = [
    'ling' => $cang->shuWu($pid, \Hxxy\Module\Faction\CountryStore::XUAN_TIE),
    'guo' => ($wo === null && ($dian === 1332 || $dian === 0 || $moShi === 'street')) ? $cang->lieBiao() : [],
    'ren' => [],
    'ju' => [],
    'yin' => '0',
    'cheng' => [],
    'shen' => [],
    'xiu' => null,
    'yao' => null,
    'renwu' => null,
    'she' => null,
    'cao' => null,
];
if ($wo !== null && $dian === 32008) {
    $mian['ren'] = $cang->chengYuanMen((int) $wo['id']);
}
if ($wo !== null && $dian === 32009) {
    foreach (\Hxxy\Module\Faction\CountryStore::CAI as $jian => $liao) {
        $mian['ju'][] = ['jian' => $jian, 'ming' => $liao['ming'], 'sheng' => $liao['sheng'], 'you' => $cang->shuWu($pid, $liao['id'])];
    }
    $mian['yin'] = $cang->yinLiang($pid);
}
if ($moShi === 'war' || $dian === 32006) {
    foreach ($cang->chengChi() as $cheng) {
        $tai = \Hxxy\Module\Faction\CountryStore::zhanTai((int) $cheng['weekday']);
        $cheng['tai'] = $tai;
        $cheng['wen'] = \Hxxy\Module\Faction\CountryStore::zhanWen($cheng);
        $mian['cheng'][] = $cheng;
    }
    $mian['shen'] = $cang->shenQingLie();
}
if ($wo !== null && $dian === 32022) {
    $mian['xiu'] = $cang->duXiu($pid);
}
if ($wo !== null && $dian === 32020) {
    $mian['yao'] = $cang->duYao($pid);
}
if ($wo !== null && $dian === 32007) {
    $mian['renwu'] = $cang->duRen($pid);
}
$sheJian = [32001 => 'flag', 32002 => 'statue', 32003 => 'shield', 32012 => 'fort_red', 32013 => 'fort_orange', 32014 => 'fort_yellow', 32015 => 'fort_green', 32016 => 'fort_blue'];
if ($wo !== null && isset($sheJian[$dian])) {
    $jian = $sheJian[$dian];
    $ji = isset(\Hxxy\Module\Faction\CountryStore::SHE[$jian]) ? (int) $wo[$jian . '_lv'] : (int) $wo[$jian];
    $xia = isset(\Hxxy\Module\Faction\CountryStore::SHE[$jian]) ? $ji + 1 : 1;
    $fei = \Hxxy\Module\Faction\CountryStore::sheFei($jian, $xia);
    $mian['she'] = [
        'jian' => $jian,
        'ji' => $ji,
        'xiao' => \Hxxy\Module\Faction\CountryStore::sheXiao($jian, $ji),
        'fei' => $fei === null ? '' : \Hxxy\Module\Faction\CountryStore::feiWen($fei),
        'man' => isset(\Hxxy\Module\Faction\CountryStore::SHE[$jian]) ? $ji >= 5 : $ji > 0,
        'gai' => \Hxxy\Module\Faction\CountryStore::caoXia($wo),
    ];
}
if ($wo !== null && $dian === 32011) {
    $mian['cao'] = \Hxxy\Module\Faction\CountryStore::caoXia($wo);
}

include dirname(__DIR__) . '/views/country_panel.php';
