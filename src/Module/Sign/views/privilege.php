<?php

/** @var array<string, mixed> $ruYi */
/** @var \Hxxy\View\Lian $lian */
?>当前如意特权如下:<br><?php
if (!empty($ruYi['kai']) && (string) $ruYi['sheng'] !== '') {
    echo '<font color=black>祝福剩余：' . htmlspecialchars((string) $ruYi['sheng'], ENT_QUOTES, 'UTF-8') . '</font><br>';
}
$hang = [
    ['★★★杀怪4倍经验', ''],
    ['★★★额外提升上限负重10000点', ''],
    ['★★★如意传送门副本快捷传送无限制', 'ruyi_use_portal', '【使用】'],
    ['★★★每日免费领取vip练级区祝福(飞速升级)', 'ruyi_use_bless', '【使用】'],
    ['★★★每日有礼每日上线即可领取【vip仙丹(血)】x3（使用永久提升hp上限）', 'ruyi_use_hp', '【领取】'],
    ['★★★每日有礼每日上线即可领取【vip仙丹(防)】x3(使用永久提升防御)', 'ruyi_use_def', '【领取】'],
    ['★★★每天可以获得10000点仓库上限永久提升', 'ruyi_use_warehouse', '【领取】'],
    ['★★★使用〖如意毫毛〗兑换〖山河入场券〗x3', 'ruyi_use_maomao', '【兑换】'],
    ['★★★可以购买vip专属冲级大礼包（〖金豆〗x10）', 'ruyi_use_pack', '【兑换】'],
    ['【精致vip仙丹(防)】批量兑换（【vip仙丹(防)】x3）', 'ruyi_use_piliang', '批量兑换'],
];
foreach ($hang as $ge) {
    echo '<font color=red>' . $ge[0] . '</font>';
    if (!empty($ruYi['kai']) && isset($ge[1]) && $ge[1] !== '') {
        echo $lian->jiu('<font color=blue>' . $ge[2] . '</font>', 763, $ge[1]);
    }
    echo '<br>';
}
echo '<font color=#FF00FF>★更多VIP特权正在陆续推出中★</font><br>';
if (!empty($ruYi['kai'])) {
    echo '<font color=black>使用〖如意毫毛〗可延长28天如意特权祝福。</font><br>';
} else {
    echo '<font color=black>使用〖如意毫毛〗可获得28天如意特权祝福。祝福期内才能领取每日奖励、使用 vip 练级区，并享受杀怪4倍经验和额外负重。</font><br>';
}
