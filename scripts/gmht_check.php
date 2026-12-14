<?php

declare(strict_types=1);

/**
 * 不连数据库。核对后台页面、口令和旧 GM 页已经不在。
 * 用法：php scripts/gmht_check.php
 */

require dirname(__DIR__) . '/src/autoload.php';

use Hxxy\Gmht\Ku;
use Hxxy\Gmht\Men;
use Hxxy\Gmht\Mu;

$cuo = [];
$yao = ['sy', 'wj', 'rw', 'wp', 'dl', 'gw', 'npc', 'dt', 'jn', 'sd', 'tz', 'yj', 'fw', 'fb', 'gj', 'rz', 'sz', 'qt'];
foreach ($yao as $ye) {
    if (!isset(Mu::dao()[$ye])) {
        $cuo[] = '缺页面 ' . $ye;
    }
}
foreach (['rw', 'wp', 'gw', 'npc', 'dt', 'sd', 'tz', 'fw', 'fb', 'gj'] as $ye) {
    if (!isset(Mu::pei()[$ye])) {
        $cuo[] = '缺配置 ' . $ye;
    }
}
if (!Ku::mingHeFa('monster_drop') || Ku::mingHeFa('monster_drop;drop') || Ku::mingHeFa('a b')) {
    $cuo[] = '表名检查不对';
}
$jiu = md5('ceshi' . 'ALL_PS');
if (!Men::dui('ceshi', $jiu) || Men::dui('bu', $jiu)) {
    $cuo[] = '旧口令对不上';
}
$xin = Men::mi('ceshi');
if (!Men::dui('ceshi', $xin) || Men::dui('bu', $xin)) {
    $cuo[] = '新口令对不上';
}
$gaiShan = [
    'public/gm.php',
    'public/admin/index.php',
    'public/admin/login.php',
    'public/admin/gm64.php',
    'src/Game/gm.php',
    'src/Game/Gm/page_home.php',
    'src/Game/Gm/page_player.php',
    'src/Game/Gm/page_desk.php',
    'src/Game/Gm/page_notice.php',
    'src/Legacy/gm_auth.php',
    'src/Legacy/GmOffice.php',
    'src/Legacy/GmDesk.php',
];
foreach ($gaiShan as $lu) {
    if (is_file(dirname(__DIR__) . '/' . $lu)) {
        $cuo[] = '旧页面还在 ' . $lu;
    }
}
$xinWen = [
    'public/gmht/index.php',
    'src/Gmht/Tai.php',
    'src/Gmht/Wanjia.php',
    'src/Gmht/Biao.php',
    'sql_schema/085_gmht.sql',
    'GM后台说明.md',
];
foreach ($xinWen as $lu) {
    if (!is_file(dirname(__DIR__) . '/' . $lu)) {
        $cuo[] = '新文件不在 ' . $lu;
    }
}
if ($cuo !== []) {
    fwrite(STDERR, implode("\n", $cuo) . "\n");
    exit(1);
}
echo "GM 后台自测通过\n";
