<?php

/** @var array<string, mixed> $zhuang */
/** @var \Hxxy\View\Lian $lian */
/** @var string $tiShi */
?><?= $zhuang['vipWen'] ?><?= $zhuang['vipTu'] ?>昵称:<?= $zhuang['ming'] ?>(<?= $zhuang['xing'] ?>)<?= $zhuang['guan'] ?><?= $lian->jiu('修改', 329, 0) ?><br/>ID:<?= (int) $zhuang['id'] ?><?= $zhuang['ying'] ?><br/><?php
if ((string) $zhuang['hui'] !== '') {
    echo $zhuang['hui'] . '<br/>';
}
if ((string) $zhuang['tu'] !== '') {
    echo $zhuang['tu'] . '<br/>';
}
if ((string) $zhuang['ban'] !== '') {
    echo '(' . $zhuang['ban'] . '的伴侣)<br/>';
}
echo '头衔:' . $zhuang['tou'] . '<br/>';
if ((string) $zhuang['hao'] !== '') {
    echo $zhuang['hao'] . '<br/>';
}
echo '==================<br/>';
echo '国家：' . $zhuang['guo'] . '(' . $lian->jiu('加成', 752, 'jiacheng') . ')<br/>';
foreach ($zhuang['fang'] as $fang) {
    echo '家居住址：【' . $fang . '】<br/>';
}
echo $lian->jiu('祝福状态', 60) . '<br/>' . $zhuang['tao'];
if ((string) $zhuang['menTu'] !== '') {
    echo $zhuang['menTu'] . '<br/>';
}
echo '等级:' . (int) $zhuang['deng'] . '<br/>';
echo '杀戮:' . (!empty($zhuang['sha'])
    ? '开/' . $lian->jiu('关', 752, 'shalu_off')
    : '关/' . $lian->jiu('开', 752, 'shalu_on')) . '<br/>';
if ($tiShi !== '') {
    echo htmlspecialchars($tiShi, ENT_QUOTES, 'UTF-8') . '<br/>';
}
echo 'HP:' . $zhuang['xue'] . '<br/>';
echo 'MP:' . $zhuang['lan'] . '<br/>';
foreach ($zhuang['kuo'] as $hang) {
    echo $hang . '<br/>';
}
echo '攻击:' . $zhuang['gong'] . '<br/>';
echo '防御:' . $zhuang['fangShu'] . '<br/>';
echo '魔攻:' . $zhuang['mo'] . '<br/>';
if ((string) $zhuang['duGong'] !== '') {
    echo '独立攻击:' . $zhuang['duGong'] . '<br/>';
}
if ((string) $zhuang['duFang'] !== '') {
    echo '独立防御:' . $zhuang['duFang'] . '<br/>';
}
echo '手持:' . $zhuang['shou'] . '<br/>';
echo '<font color="#FF0000">EXP:' . $zhuang['jing'] . '</font>点/<font color="#0000FF">' . $zhuang['xu'] . '点</font><br/>';
echo '攻击元素:冰+' . (int) $zhuang['bing'] . '&nbsp;火+' . (int) $zhuang['huo'] . '&nbsp;雷+' . (int) $zhuang['lei'] . '<br/>';
echo '防御元素:冰+' . (int) $zhuang['bingF'] . '&nbsp;火+' . (int) $zhuang['huoF'] . '&nbsp;雷+' . (int) $zhuang['leiF'] . '<br/>';
echo '说说:' . $zhuang['shuo'] . $lian->jiu('修改', 746, 11) . '<br/>';
echo '收集灵魂:' . (int) $zhuang['ling'] . '<br/>';
echo $lian->jiu('技能', 12) . '&nbsp;|&nbsp;' . $lian->jiu('装备', 709, 0) . '&nbsp;|&nbsp;' . $lian->jiu('物品', 701, 0) . '&nbsp;|&nbsp;' . $lian->jiu('成就', 688) . '<br/>';
echo $lian->jiu('金丹', 752, 'jindan') . '&nbsp;|&nbsp;' . $lian->jiu('好友', 751, 0) . '&nbsp;|&nbsp;' . $lian->jiu('声望', 56) . '&nbsp;|&nbsp;' . $lian->jiu('命石', 752, 'mingshi') . '<br/>';
echo '------------------------------<br/>共同创造精彩游戏<br/>------------------------------<br/>';
echo (isset($huiYou) && is_array($huiYou)
    ? $lian->jiu('返回游戏', (int) $huiYou['page'], $huiYou['npc'], '', '0')
    : $lian->fanHuiJi()) . '<br/>';
