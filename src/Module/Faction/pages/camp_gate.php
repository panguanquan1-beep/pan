<?php

/**
 * 接引殿的入营、退营。只在这些动作上接手，商店和传送仍留给后面的副本页。
 * 接手时返回 true，调用方不要再往下走。
 */

$id = isset($__id) ? (string) $__id : '';
$ying = [
    'camp_join_jie' => '截教',
    'camp_join_chan' => '阐教',
    'camp_join_do_jie' => '截教',
    'camp_join_do_chan' => '阐教',
];
$tui = in_array($id, ['camp_leave', 'camp_leave_do', 'camp_leave_skip'], true);
if (!isset($ying[$id]) && !$tui) {
    return false;
}

$pid = (int) ($wjid ?? 0);
$zhuan = static function (string $wen): string {
    return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
};
$lian = function (string $wenZi, string $muBiao) use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1, $zhuan): string {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 772;
    $npc[] = $muBiao;

    return "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid=" . $zhuan((string) $a1) . "'><font color=blue>" . $zhuan($wenZi) . '</font></a>';
};
$hui = function () use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1, $zhuan): string {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;

    return "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid=" . $zhuan((string) $a1) . "'><font color=blue>返回游戏</font></a><br/>";
};

$cang = \Hxxy\Module\Faction\CampStore::kai();
if (isset($ying[$id]) && !str_contains($id, '_do_')) {
    if ($cang->duYing($pid) !== '') {
        echo '您的条件不符合！<br/>' . $hui();

        return true;
    }
    $jie = $ying[$id] === '截教' ? '魔界' : '仙界';
    $xia = $ying[$id] === '截教' ? 'camp_join_do_jie' : 'camp_join_do_chan';
    echo '点击继续你将加入' . $jie . '阵营！<br/>';
    echo $lian('继续', $xia) . '<br/>';
    echo $hui();

    return true;
}

if (isset($ying[$id])) {
    $jie = $cang->ruYing($pid, $ying[$id]);
    if (!$jie->ok) {
        echo $zhuan($jie->wen) . '<br/>' . $hui();

        return true;
    }
    $di = $ying[$id] === '截教' ? 17 : 5;
    if (function_exists('fb_go_scene')) {
        fb_go_scene($pid, 105, $di);

        return true;
    }
    echo $zhuan($jie->wen) . '<br/>' . $hui();

    return true;
}

if ($id === 'camp_leave') {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 772;
    $npc[] = 'camp_leave_do';
    echo '确认退出阵营输入【1】，退出阵营将清空当前贡献值<br/>';
    echo "<form action='xy.php?uid={$pid}&&cmd={$cmid}&&sid=" . $zhuan((string) $a1) . "' method='post'>";
    echo "退出:<input name=\"n\" type=\"text\"/><br/>";
    echo "<input name=\"submit\" type=\"submit\" title=\"提交\" value=\"提交\"/></form><br/>";
    echo $lian('忽略输入并继续', 'camp_leave_skip') . '<br/>';
    echo $hui();

    return true;
}

if ($id === 'camp_leave_do') {
    $zi = isset($_POST['n']) ? trim((string) $_POST['n']) : '';
    if ($zi !== '1') {
        echo '请输入【1】再退出。<br/>' . $lian('返回', 'camp_leave') . '<br/>' . $hui();

        return true;
    }
}
$jie = $cang->tuiYing($pid);
echo $zhuan($jie->wen) . '<br/>' . $hui();

return true;
