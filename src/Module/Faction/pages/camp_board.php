<?php

/** 状态里的阵营页。加入、退出提示和精炼都只问 CampStore。 */

$pid = (int) ($wjid ?? 0);
$bian = isset($npcc) ? (string) $npcc : '';
$cang = \Hxxy\Module\Faction\CampStore::kai();
$zhuan = static function (string $wen): string {
    return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
};
$lian = function (string $wenZi, string $muBiao) use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1, $zhuan): string {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 760;
    $npc[] = $muBiao;

    return "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid=" . $zhuan((string) $a1) . "'><font color=blue>" . $zhuan($wenZi) . '</font></a>';
};

echo '[阵营]<br/>';
if (str_starts_with($bian, 'join_')) {
    $ming = ((int) substr($bian, 5) % 2) === 0 ? '阐教' : '截教';
    $jie = $cang->ruYing($pid, $ming);
    echo $zhuan($jie->ok ? '你加入了【' . $ming . '】！' : $jie->wen) . '<br/>';
} elseif (str_starts_with($bian, 'ref_')) {
    $jie = $cang->jingLian($pid, (int) substr($bian, 4));
    echo $zhuan($jie->ok ? '精炼成功！' : $jie->wen) . '<br/>';
}

$ying = $cang->duYing($pid);
if ($ying === '') {
    echo '你还没有加入阵营，请选择：<br/>';
    echo $lian('加入阐教', 'join_0') . '<br/>';
    echo $lian('加入截教', 'join_1') . '<br/>';
    echo '（可在天宫接引殿接引仙子处退出阵营）<br/>';
} else {
    echo '所属阵营：<font color="red">' . $zhuan($ying) . '</font><br/>';
    echo '阵营贡献值：' . $zhuan($cang->duGong($pid)) . '<br/>';
    $dang = $cang->duLian($pid);
    $mingCheng = [1 => ['HP', 500], 2 => ['攻击', 200], 3 => ['防御', 250], 4 => ['魔攻', 150]];
    $se = ['白', '绿', '蓝', '紫', '粉'];
    echo '阵营精炼：';
    foreach ($dang as $ge => $ji) {
        echo '[' . $se[$ji] . ']';
    }
    echo '<br/>';
    foreach ($dang as $ge => $ji) {
        $fei = \Hxxy\Module\Faction\CampStore::jingFei($ji);
        echo $ge . '.' . $se[$ji] . '（' . $mingCheng[$ge][0] . '+' . ($ji * $mingCheng[$ge][1]) . '）';
        echo $fei > 0 ? $lian('精炼', 'ref_' . $ge) . '(贡献' . $fei . ')' : '已满';
        echo '<br/>';
    }
}
echo '============<br/>';
$cmid++;
$cdid[] = $cmid;
$clj[] = 2;
$npc[] = 0;
echo "<a href='xy.php?uid={$pid}&&cmd={$cmid}&&sid=" . $zhuan((string) $a1) . "'><font color=blue>返回游戏</font></a><br/>";
