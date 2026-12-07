<?php
include_once("./Front/page_bootstrap.php");
// 状态页子页（参考 373 加成 / 397 金丹 / 406 命石 / 379 杀戮开关）。npc = 键[_参数]
include_once("./Item/item_view.php");
include_once("./Item/player_view.php");
class_exists('PlayerDb');
$pp = explode('_', (string)$npcc, 2);
$key = $pp[0]; $arg = isset($pp[1]) ? $pp[1] : '';
$up = iv_link('返回上一级', 11, 0) . "<br/>";
$game = iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
switch ($key) {
case 'jiacheng':
    echo "你当前国家设施的属性加成：<br/>hp+0<br/>攻击+0<br/>防御+0<br/>魔攻+0<br/>----------<br/>" . $up . $game;
    break;
case 'jindan':
    echo "这里可以修炼金丹<br/>";
    foreach (array('血', '攻', '魔', '防') as $t) echo iv_link("【修炼金丹（{$t}）】", 746, '752_jindan') . "<br/>";
    echo "=====================<br/>" . $up . $game;
    break;
case 'shalu': // 杀戮开关
    $tiShi = '';
    if (page_lock()) {
        try {
            $kai = PlayerDb::get($wjid, 'shalu', '0') === '1';
            $yaoKai = $arg === 'on' || ($arg === '' && !$kai);
            if ($yaoKai && iv_player_level($wjid) < 99) {
                $tiShi = '少侠，你现在太弱了，打开PK会遭到抢劫哦，建议99级再来打开吧！';
            } elseif (($yaoKai && !$kai) || (($arg === 'off' || $arg === '') && $kai)) {
                PlayerDb::set($wjid, 'shalu', $yaoKai ? '1' : '0');
            }
        } finally {
            page_unlock();
        }
    }
    if ($tiShi !== '') {
        echo $tiShi . "<br/>----------<br/>" . $up . $game;
    } else {
        \Hxxy\Module\Attribute\StatusPage::xian();
    }
    break;
case 'mingshi':
    $p = pv_info($wjid);
    $lv = (int)$p['等级'];
    $msg = '';
    if ($arg !== '' && page_lock()) {
        if ($arg === 'reset') { PlayerDb::mingshiReset($wjid); $msg = "命石已重置<br/>"; }
        elseif (!PlayerDb::mingshiAdd($wjid, $arg, $lv)) $msg = "命石点数不足！<br/>";
        page_unlock();
    }
    $m = PlayerDb::mingshi($wjid);
    echo $msg . "可以在这里分配你的命石点数<br/>你当前等级:{$lv}级&nbsp;共有命石点数:{$lv}点&nbsp;<br/>";
    echo "剩余" . max(0, $lv - array_sum($m)) . "点" . iv_link('重置命石', 752, 'mingshi_reset') . "<br/>";
    foreach (PlayerDb::$MINGSHI as $k => $d) echo "{$d[0]}:{$m[$k]}点" . iv_link('+1', 752, 'mingshi_' . $k) . "(下一级效果{$d[1]}+{$d[2]})<br/><br/>";
    echo "命石效果:<br/>";
    foreach (PlayerDb::mingshiEffect($wjid) as $n => $v) echo "{$n}+{$v}<br/>";
    echo "==============<br/>" . $up . $game;
    break;
default:
    echo "该功能暂未开放<br/>" . $up . $game;
}
