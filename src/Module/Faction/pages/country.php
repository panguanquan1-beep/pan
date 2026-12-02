<?php

/**
 * 国家入口。只把参数交给 CountryStore，自己不改表。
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
if ($dong === 'found') {
    $jie = $cang->jianGuo($pid, isset($_GET['cname']) ? (string) $_GET['cname'] : '');
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif (str_starts_with($dong, 'join:')) {
    $jie = $cang->jiaRu($pid, (int) substr($dong, 5));
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif (str_starts_with($dong, 'donate:')) {
    $duan = explode(':', $dong);
    $jie = $cang->juanWu($pid, (string) ($duan[1] ?? ''), (int) ($duan[2] ?? 0));
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif (str_starts_with($dong, 'donatesilver:')) {
    $jie = $cang->juanYin($pid, (int) substr($dong, 13));
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif (str_starts_with($dong, 'appoint:')) {
    $duan = explode(':', $dong);
    $jie = $cang->renMing($pid, (string) ($duan[1] ?? ''), (int) ($duan[2] ?? 0));
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif ($dong === 'warreward') {
    $jie = $cang->lingJiang($pid);
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif (str_starts_with($dong, 'jiesuan:')) {
    $jie = $cang->jieSuan($pid, (int) substr($dong, 8));
    $tiShi = $jie->wen;
    $chengGong = $jie->ok;
} elseif ($dong === 'enter') {
    $wo = $cang->kan($pid);
    if ($wo === null) {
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

$wo = $cang->kan($pid);
if ($tiShi !== '') {
    $se = $chengGong ? 'green' : 'red';
    echo '<font color=' . $se . '>' . $zhuan($tiShi) . '</font><br/>';
}

$daShi = static function () use ($cang, $pid, $wo, $lian, $hui, $zhuan, $a1, &$cmid, &$cdid, &$clj, &$npc, $yeHao): void {
    echo '国家大使(国家领地开通)<br/>';
    echo '申请建立国家、加入已有国家，或进入本国领地。<br/>';
    if ($wo === null) {
        $ling = $cang->shuWu($pid, \Hxxy\Module\Faction\CountryStore::XUAN_TIE);
        echo '<b>建立国家</b><br/>';
        echo '建国任务：向国家大使递交 <b>50 个玄铁令</b>，即可建立自己的国家。<br/>';
        echo '你当前持有玄铁令：<b>' . $ling . '</b> / 50<br/>';
        if ($ling >= 50) {
            $cmid++;
            $cdid[] = $cmid;
            $clj[] = $yeHao;
            $npc[] = 1332;
            echo "<form method='get' action='xy.php' style='margin:6px 0;'>";
            echo "<input type='hidden' name='uid' value='" . $pid . "'/>";
            echo "<input type='hidden' name='cmd' value='" . (int) $cmid . "'/>";
            echo "<input type='hidden' name='sid' value='" . $zhuan((string) $a1) . "'/>";
            echo "<input type='hidden' name='nact' value='found'/>";
            echo "国名：<input type='text' name='cname' maxlength='12' placeholder='可留空，默认角色名+国' style='width:180px;'/> ";
            echo "<input type='submit' value='递交50个玄铁令，建立国家'/>";
            echo '</form>';
            echo '国名已被占用时，建国失败，玄铁令不会扣除。<br/>';
        } else {
            echo '<font color=#a40000>玄铁令不足，先去兵马俑坑击杀【兵马大元帅】收集。</font><br/>';
        }
        foreach ($cang->lieBiao() as $guo) {
            echo '【' . $zhuan((string) $guo['name']) . '】 Lv.' . (int) $guo['level'] . '　国民 ' . (int) $guo['ren'] . ' 人　' . $lian('申请加入', 'join:' . (int) $guo['id']) . '<br/>';
        }
    } else {
        echo '你当前属于【<b>' . $zhuan((string) $wo['name']) . '</b>】，职位：<b>' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe((string) $wo['role'])) . '</b><br/>';
        echo '银两 ' . $zhuan((string) $wo['silver']) . '，宝石 ' . (int) $wo['gem'] . '，水晶 ' . (int) $wo['crystal'] . '，木头 ' . (int) $wo['wood'] . '，石头 ' . (int) $wo['stone'] . '，琉璃 ' . (int) $wo['glaze'] . '，国家声望 ' . (int) $wo['reputation'] . '<br/>';
        echo $lian('进入国家领地', 'enter') . '<br/>';
    }
    echo $hui() . '<br/>';
};

if ($moShi === 'street') {
    $daShi();

    return;
}

if ($moShi === 'war' || $dian === 32006) {
    echo '<b>国家攻城</b><br/>';
    echo '申请攻城还没接到新仓库，这里不能扣玄铁令。<br/>';
    foreach ($cang->chengChi() as $cheng) {
        $zhu = (string) ($cheng['owner_name'] ?? '');
        echo $zhuan((string) $cheng['name']) . '　占领：' . $zhuan($zhu !== '' ? $zhu : '尚未被占领');
        echo '　' . $lian('结算这座城', 'jiesuan:' . (int) $cheng['id']) . '<br/>';
    }
    if ($wo !== null && (string) $wo['role'] === 'monarch') {
        echo $lian('领取本周城战胜利奖励', 'warreward') . '<br/>';
    }
    echo $hui() . '<br/>';

    return;
}

if ($dian === 1332 || $dian === 0) {
    $daShi();

    return;
}

if ($wo === null) {
    echo '你尚未加入国家，请先到玄武大街找国家大使。<br/>';
    echo $hui() . '<br/>';

    return;
}

echo '【<b>' . $zhuan((string) $wo['name']) . '</b>】　职位：' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe((string) $wo['role'])) . '<br/>';
echo '银两 ' . $zhuan((string) $wo['silver']) . '，宝石 ' . (int) $wo['gem'] . '，水晶 ' . (int) $wo['crystal'] . '，木头 ' . (int) $wo['wood'] . '，石头 ' . (int) $wo['stone'] . '，琉璃 ' . (int) $wo['glaze'] . '，声望 ' . (int) $wo['reputation'] . '<br/>';

if ($dian === 32008) {
    $ren = $cang->chengYuanMen((int) $wo['id']);
    echo '<b>国家成员</b>（' . count($ren) . ' 人）<br/>';
    foreach ($ren as $hang) {
        $ming = (string) ($hang['name'] ?? '');
        if ($ming === '') {
            $ming = '玩家' . (int) $hang['player_id'];
        }
        echo $zhuan($ming) . '　Lv.' . (int) ($hang['level'] ?? 0) . '　' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe((string) $hang['role']));
        if ((string) $wo['role'] === 'monarch' && (int) $hang['player_id'] !== $pid) {
            echo '　' . $lian('任命副君主', 'appoint:vice:' . (int) $hang['player_id']);
            echo '　' . $lian('任命军团长', 'appoint:legion:' . (int) $hang['player_id']);
        }
        echo '<br/>';
    }
} elseif ($dian === 32009) {
    echo '<b>捐献国家资源</b><br/>';
    echo '捐不出去时，背包里的物资保持原样。<br/>';
    foreach (\Hxxy\Module\Faction\CountryStore::CAI as $jian => $liao) {
        $you = $cang->shuWu($pid, $liao['id']);
        echo $zhuan($liao['ming']) . '（' . $liao['sheng'] . '声望/个）　持有 <b>' . $you . '</b> 个　';
        echo $lian('捐 1 个', 'donate:' . $jian . ':1');
        if ($you > 0) {
            echo '　' . $lian('全捐', 'donate:' . $jian . ':' . $you);
        }
        echo '<br/>';
    }
    echo '背包银两：<b>' . $zhuan($cang->yinLiang($pid)) . '</b><br/>';
    echo $lian('捐献150亿（1次）', 'donatesilver:1') . '　' . $lian('捐献750亿（5次）', 'donatesilver:5') . '<br/>';
} else {
    echo '设施升级、修炼、耀石兑换还没接到新仓库。这一页没有扣东西，也没有改国家。<br/>';
}
echo $hui() . '<br/>';
