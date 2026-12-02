<?php

/**
 * 国家面板。只画 $wo、$mian 和链接，不查库、不改状态。
 *
 * @var int $pid
 * @var int $dian
 * @var int $yeHao
 * @var string $moShi
 * @var string $a1
 * @var string $tiShi
 * @var bool $chengGong
 * @var array<string,mixed>|null $wo
 * @var array<string,mixed> $mian
 * @var callable $lian
 * @var callable $hui
 * @var callable $zhuan
 */

if ($tiShi !== '') {
    echo '<font color=' . ($chengGong ? 'green' : 'red') . '>' . $zhuan($tiShi) . '</font><br/>';
}

$daShi = function () use ($pid, $wo, $mian, $lian, $hui, $zhuan, $a1, $yeHao, &$cmid, &$cdid, &$clj, &$npc): void {
    echo '国家大使(国家领地开通)<br/>';
    echo '申请建立国家、加入已有国家，或进入本国领地。<br/>';
    if ($wo === null) {
        echo '<b>建立国家</b><br/>';
        echo '建国任务：向国家大使递交 <b>50 个玄铁令</b>，即可建立自己的国家。<br/>';
        echo '你当前持有玄铁令：<b>' . (int) $mian['ling'] . '</b> / 50<br/>';
        if ((int) $mian['ling'] >= 50) {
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
        foreach ($mian['guo'] as $guo) {
            echo '【' . $zhuan((string) $guo['name']) . '】 Lv.' . (int) $guo['level'] . '　国民 ' . (int) $guo['ren'] . ' 人　' . $lian('申请加入', 'join:' . (int) $guo['id']) . '<br/>';
        }
    } else {
        echo '你当前属于【<b>' . $zhuan((string) $wo['name']) . '</b>】，职位：<b>' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe((string) $wo['role'])) . '</b><br/>';
        echo '银两 ' . $zhuan((string) $wo['silver']) . '，宝石 ' . (int) $wo['gem'] . '，水晶 ' . (int) $wo['crystal'] . '，木头 ' . (int) $wo['wood'] . '，石头 ' . (int) $wo['stone'] . '，琉璃 ' . (int) $wo['glaze'] . '，国家声望 ' . (int) $wo['reputation'] . '<br/>';
        echo $lian('进入国家领地', 'enter') . '<br/>';
    }
    echo $hui() . '<br/>';
};

if ($moShi === 'street' || ($moShi !== 'war' && ($dian === 1332 || $dian === 0))) {
    $daShi();

    return;
}

if ($moShi === 'war' || $dian === 32006) {
    $jue = is_array($wo) ? (string) $wo['role'] : '';
    $jun = $jue === 'monarch';
    echo '<b>国家攻城</b><br/>';
    echo '申请在 20:25 前。令牌和申请写在同一笔里，没写成时令牌还在。<br/>';
    foreach ($mian['cheng'] as $cheng) {
        echo '<b>' . $zhuan((string) $cheng['name']) . '</b>（' . $zhuan(\Hxxy\Module\Faction\CountryStore::zhouMing((int) $cheng['weekday'])) . '）　占领：';
        $zhu = (string) ($cheng['owner_name'] ?? '');
        echo $zhuan($zhu !== '' ? $zhu : '尚未被占领') . '<br/>';
        echo $zhuan((string) $cheng['wen']) . '<br/>';
        if ($cheng['tai'] === 'apply' && ($jun || $jue === 'vice') && (int) $cheng['owner_country_id'] !== (int) $wo['id']) {
            echo $lian('申请攻城（5玄铁令）', 'war:attack:' . (int) $cheng['id']);
            if ((int) $cheng['owner_country_id'] > 0) {
                echo '　' . $lian('申请协助守城（5玄铁令）', 'war:defend:' . (int) $cheng['id']);
            }
            echo '<br/>';
        } elseif ($cheng['tai'] === 'battle') {
            echo $lian('进入攻城战场', 'warenter:' . (int) $cheng['id']) . '<br/>';
        }
        echo $lian('结算这座城', 'jiesuan:' . (int) $cheng['id']) . '<br/>';
    }
    echo '<b>本周已提交申请</b><br/>';
    if ($mian['shen'] === []) {
        echo '本周暂无申请。<br/>';
    }
    foreach ($mian['shen'] as $hang) {
        echo '【' . $zhuan((string) $hang['city_name']) . '】' . $zhuan((string) $hang['country_name']) . '　' . ($hang['side'] === 'attack' ? '攻城' : '协助守城') . '<br/>';
    }
    if ($jun) {
        echo $lian('领取本周城战胜利奖励', 'warreward') . '<br/>';
    }
    echo $hui() . '<br/>';

    return;
}

if ($wo === null) {
    echo '你尚未加入国家，请先到玄武大街找国家大使。<br/>';
    echo $hui() . '<br/>';

    return;
}

$jue = (string) $wo['role'];
$jun = $jue === 'monarch';
echo '【<b>' . $zhuan((string) $wo['name']) . '</b>】　职位：' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe($jue)) . '<br/>';
echo '银两 ' . $zhuan((string) $wo['silver']) . '，宝石 ' . (int) $wo['gem'] . '，水晶 ' . (int) $wo['crystal'] . '，木头 ' . (int) $wo['wood'] . '，石头 ' . (int) $wo['stone'] . '，琉璃 ' . (int) $wo['glaze'] . '，声望 ' . (int) $wo['reputation'] . '<br/>';

if ($dian === 32008) {
    echo '<b>国家成员</b>（' . count($mian['ren']) . ' 人）<br/>';
    foreach ($mian['ren'] as $hang) {
        $ming = (string) ($hang['name'] ?? '');
        if ($ming === '') {
            $ming = '玩家' . (int) $hang['player_id'];
        }
        echo $zhuan($ming) . '　Lv.' . (int) ($hang['level'] ?? 0) . '　' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe((string) $hang['role']));
        if ($jun && (int) $hang['player_id'] !== $pid) {
            echo '　' . $lian('任命副君主', 'appoint:vice:' . (int) $hang['player_id']);
            echo '　' . $lian('任命军团长', 'appoint:legion:' . (int) $hang['player_id']);
        }
        echo '<br/>';
    }
} elseif ($dian === 32009) {
    echo '<b>捐献国家资源</b><br/>';
    echo '捐不出去时，背包里的物资保持原样。<br/>';
    foreach ($mian['ju'] as $liao) {
        echo $zhuan((string) $liao['ming']) . '（' . (int) $liao['sheng'] . '声望/个）　持有 <b>' . (int) $liao['you'] . '</b> 个　';
        echo $lian('捐 1 个', 'donate:' . $liao['jian'] . ':1');
        if ((int) $liao['you'] > 0) {
            echo '　' . $lian('全捐', 'donate:' . $liao['jian'] . ':' . (int) $liao['you']);
        }
        echo '<br/>';
    }
    echo '背包银两：<b>' . $zhuan((string) $mian['yin']) . '</b><br/>';
    echo $lian('捐献150亿（1次）', 'donatesilver:1') . '　' . $lian('捐献750亿（5次）', 'donatesilver:5') . '<br/>';
} elseif (is_array($mian['she'])) {
    $she = $mian['she'];
    $ming = ['flag' => '大地战旗', 'statue' => '霸下雕像', 'shield' => '星钻盾'][$she['jian']] ?? (\Hxxy\Module\Faction\CountryStore::CAO[$she['jian']]['ming'] ?? '设施');
    echo '<b>' . $zhuan($ming) . '</b>　当前 ' . (int) $she['ji'] . '<br/>';
    echo '效果：' . $zhuan((string) $she['xiao']) . '<br/>';
    if ($she['man']) {
        echo '已经满了。<br/>';
    } elseif (isset(\Hxxy\Module\Faction\CountryStore::CAO[$she['jian']]) && $she['gai'] !== $she['jian']) {
        echo '操场必须逐级建设。<br/>';
    } else {
        echo '升级消耗：' . $zhuan((string) $she['fei']) . '<br/>';
        if ($jun) {
            echo $lian('升级', 'upgrade:' . $she['jian']) . '<br/>';
        } else {
            echo '只有君主可以升级国家设施。<br/>';
        }
    }
    if ($she['jian'] === 'flag' && (int) $she['ji'] > 0) {
        echo $lian('领取今日战旗祝福', 'claimflag') . '<br/>';
    }
} elseif ($dian === 32011) {
    echo '<b>国家要塞操场</b><br/>';
    echo '按红、橙、黄、绿、蓝逐级建设。升级只扣国家资源，不够时一样不扣。<br/>';
    if ($mian['cao'] === '') {
        echo '操场已全部建成。<br/>';
    } else {
        $cao = \Hxxy\Module\Faction\CountryStore::CAO[$mian['cao']];
        $fei = \Hxxy\Module\Faction\CountryStore::sheFei($mian['cao'], 1);
        echo '下一阶段：' . $zhuan($cao['ming']) . '　' . $zhuan(\Hxxy\Module\Faction\CountryStore::sheXiao($mian['cao'], 0)) . '<br/>';
        echo '建成后：' . $zhuan(\Hxxy\Module\Faction\CountryStore::sheXiao($mian['cao'], 1)) . '<br/>';
        echo '消耗：' . $zhuan($fei === null ? '' : \Hxxy\Module\Faction\CountryStore::feiWen($fei)) . '<br/>';
        if ($jun) {
            echo $lian('升级到' . $cao['ming'], 'upgrade:' . $mian['cao']) . '<br/>';
        } else {
            echo '只有君主可以升级国家设施。<br/>';
        }
    }
} elseif ($dian === 32017 || $dian === 32018 || $dian === 32019) {
    $biao = [32017 => 'monarch', 32018 => 'vice', 32019 => 'legion'][$dian];
    $lan = $biao === 'monarch' ? 'monarch_id' : ($biao === 'vice' ? 'vice_id' : 'legion_id');
    echo '<b>' . $zhuan(\Hxxy\Module\Faction\CountryStore::jueSe($biao)) . '雕像</b><br/>';
    echo (int) $wo[$lan] > 0 ? '已有人坐镇。<br/>' : '虚位以待。<br/>';
    if ((int) $wo[$lan] > 0) {
        echo $lian('膜拜（每日一次）', 'worship:' . $biao) . '<br/>';
    }
} elseif ($dian === 32020 && is_array($mian['yao'])) {
    $yao = $mian['yao'];
    echo '<b>荣耀石</b><br/>';
    echo '银两兑换和发石头在同一笔里。背包放不下时，银两和材料都还在。<br/>';
    echo '今日银两兑换：已兑换 <b>' . (int) $yao['yong'] . '</b> / 上限 <b>' . (int) $yao['shang'] . '</b>（VIP ' . (int) $yao['vip'] . '）。<br/>';
    echo $lian('银两兑换铁耀石 x1', 'yaoshi:buy:silver:1') . '　' . $lian('金豆兑换铁耀石 x1', 'yaoshi:buy:bean:1') . '<br/>';
    foreach (\Hxxy\Module\Faction\CountryStore::YAO_SHENG as $jian => $hang) {
        echo $zhuan($hang[4]) . '　' . $lian('升级 x1', 'yaoshi:up:' . $jian . ':1') . '<br/>';
    }
    foreach (\Hxxy\Module\Faction\CountryStore::YAO_HUI as $jian => $hang) {
        echo $zhuan($hang[2]) . '　' . $lian('回收', 'yaoshi:recycle:' . $jian) . '<br/>';
    }
} elseif ($dian === 32022 && is_array($mian['xiu'])) {
    $xiu = $mian['xiu'];
    echo '<b>国家赐福修炼台</b><br/>';
    echo '已分配 <b>' . (int) $xiu['he'] . '</b> / 500。下一点需要声望 <b>' . (int) $xiu['fei1'] . '</b>，加十点需要 <b>' . (int) $xiu['fei10'] . '</b>。<br/>';
    echo '声望和点数一起改。声望不够时，点数不动。<br/>';
    foreach (['hp' => '血之赐福', 'def' => '防之赐福', 'atk' => '攻之赐福', 'matk' => '魔之赐福'] as $jian => $ming) {
        echo $zhuan($ming) . ' ' . (int) $xiu[$jian] . ' 点';
        if ((int) $xiu['he'] < 500) {
            echo '　' . $lian('+1', 'train:' . $jian . ':1') . '　' . $lian('+10', 'train:' . $jian . ':10');
        }
        echo '<br/>';
    }
    if ((string) $xiu['xinMing'] !== '') {
        echo '当前已选：<b>' . $zhuan((string) $xiu['xinMing']) . '</b><br/>';
        if ((int) $xiu['xinJie'] < (int) $xiu['xinKe'] && (int) $xiu['xinJie'] < 3) {
            echo $lian('升级之心', 'heartup') . '<br/>';
        }
    } elseif ((int) $xiu['he'] >= 100) {
        echo $lian('攻之心', 'heart:atk') . '　' . $lian('魔之心', 'heart:matk') . '　' . $lian('血之心', 'heart:hp') . '　' . $lian('防之心', 'heart:def') . '<br/>';
    } else {
        echo '点满100点后可以选择一种之心。<br/>';
    }
    echo $lian('重置修炼（金龙之息x1）', 'resettrain') . '<br/>';
} elseif ($dian === 32007) {
    echo '<b>攻城/守城任务</b><br/>';
    if (!is_array($mian['renwu'])) {
        echo '击杀5次国家神兽，奖励300金豆。<br/>';
        echo $lian('领取今日任务', 'claimtask') . '<br/>';
    } else {
        $ren = $mian['renwu'];
        echo '进度：<b>' . (int) $ren['progress'] . ' / ' . (int) $ren['target'] . '</b><br/>';
        if ((int) $ren['progress'] >= (int) $ren['target'] && !(int) $ren['claimed']) {
            echo $lian('领取任务奖励（300金豆）', 'claimreward') . '<br/>';
        }
    }
    echo '【黑龙珠】需要300国家声望。 ' . $lian('兑换黑龙珠', 'buydragon') . '<br/>';
} else {
    echo '这个设施没有对应的新操作。<br/>';
}
echo $hui() . '<br/>';
