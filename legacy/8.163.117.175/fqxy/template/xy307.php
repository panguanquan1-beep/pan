<?php
/**
 * 西游福利中心：活跃计划 / 每日签到 / 如意特权 / 宣传有礼
 * 文案按 2026-11-12 参考号实录。领取与传送走 cmd 763。
 * PHP 5.6。
 */
// 囚灵无日峰迷雾层/入口/五区：官方「本区域禁用该功能！」+ 返回游戏
require_once __DIR__ . '/../../lib/FubenAlign.php';
if (FubenAlign::qlInZone($wjid)) {
    echo "本区域禁用该功能！<br/>";
    FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 0);
    return;
}
require_once __DIR__ . '/../../lib/FuliActive.php';
require_once __DIR__ . '/../../lib/StreetFeat.php';

$__fuliSkipLock = !empty($__fuli_from_dashi) || (isset($zsspd) && (int)$zsspd === 1);
if (!$__fuliSkipLock) {
    $ininalock = $wjid . "_lock" . ".txt";
    include("./ini/zsini.php");
}
if ($__fuliSkipLock || $zsspd == 1) {

    if (!isset($act_type) || $act_type === '') {
        $act_type = isset($_GET['act']) ? $_GET['act'] : 'active';
    }
    if (!in_array($act_type, array('active', 'sign', 'privilege', 'promo'), true)) $act_type = 'active';

    // KAITIANMEN_FULI_LOCK
    require_once __DIR__ . '/../../lib/QuestDb.php';
    $__fuliLv = QuestDb::level($wjid);
    if ($__fuliLv < 25) {
        echo "25级以上才能开启本功能！<br/>";
        if (function_exists('iv_link')) {
            echo iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
        } else {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
        }
        if (empty($__fuliSkipLock)) {
            include("./ini/jsini.php");
        }
    } else {

    echo "<font color=#FF00FF>西游福利中心</font><br>";

    $tabs = array(
        'active' => '活跃计划',
        'sign' => '每日签到',
        'privilege' => '如意特权',
        'promo' => '宣传有礼',
    );
    $i = 0;
    $last = count($tabs) - 1;
    foreach ($tabs as $k => $lab) {
        if ($i > 0) echo "<font color=black>|</font>";
        if ($act_type === $k) {
            echo "<font color=#00FF00>{$lab}</font>";
        } else {
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = 307;
            $npc[] = 0;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&act={$k}&&sid=$a1'><font color=blue>{$lab}</font></a>";
        }
        $i++;
        if ($i === count($tabs)) echo "<br>";
    }
    echo "<br>";

    if ($act_type === 'active') {
        $wjmz = FuliActive::playerName($wjid);
        $hyd = FuliActive::points($wjid);
        echo "<font color=red>{$wjmz}这里可以进行各种活跃度兑换！</font><br>";
        echo "你今天的活跃度为<font color=black>【{$hyd}】</font><br><br>";

        $rows = array(
            array('【每日】完成一次活跃度+5', '快速传送:新手训练员', 'fuli_go_trainer', true),
            array('【赏金】完成一次活跃度+5', '快速传送:西域商人', 'fuli_go_merchant', true),
            array('【副本】完成一次活跃度+15', '快速传送:如意传送门', 'fuli_go_ruyimen', true),
            array('【夫妻】完成一次活跃度+10', '快速传送:月下老人', 'fuli_go_yuexia', true),
            array('【洞天】完成一次活跃度+10', '快速传送:多宝道人', 'fuli_go_duobao', true),
            array('【阵营】完成一次活跃度+10', '阵营入口:接引仙子', '', false),
            array('【抓鬼】完成一次活跃度+15', '快速传送:李白', 'fuli_go_libai', true),
            array('【超级神兽】击杀一次活跃度+10', '快速传送:上古深渊', 'fuli_go_shenyuan', true),
        );
        foreach ($rows as $r) {
            echo "<font color=black>" . $r[0] . "</font>";
            if ($r[3]) {
                $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = $r[2];
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>" . $r[1] . "</font></a><br>";
            } else {
                echo $r[1] . "<br>";
            }
        }

        echo "<font color=black>活跃度每日奖励领取！</font><br>";
        $claimed = FuliActive::claimedTiers($wjid);
        foreach (FuliActive::$TIERS as $ti) {
            echo "<font color=red>{$ti}点活跃度奖励</font>";
            if ($ti === 20) echo "&nbsp;";
            if (in_array($ti, $claimed, true)) {
                echo "<font color=black>已领取</font><br>";
            } else {
                $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'fuli_claim_' . $ti;
                echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=red>领取</font></a><br>";
            }
        }

        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'fuli_ex_shard';
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【活跃达人(碎片)】兑换【活跃达人】</font></a><br>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'fuli_ex_super';
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【活跃达人】x10兑换【超级活跃达人】</font></a><br>";

    } elseif ($act_type === 'sign') {
        include("./ini/qd_ini.php");
        $qdxx1 = ($iniFile->getCategory('签到信息'));
        $sign_count = isset($qdxx1['签到次数']) ? $qdxx1['签到次数'] : 0;
        echo "<font color=green>（您目前已签到" . $sign_count . "天）</font><br><br>";
        $__signHyd = FuliActive::points($wjid);

        include("./ini/hd_ini.php");
        $hdtime = ($iniFile->getItem('活动时间', '30'));
        if ($hdtime == "") {
            include("./yxpz/hd_pz.php");
            include("./ini/hd_ini.php");
            $hdtime = ($iniFile->getItem('活动时间', '30'));
        }
        $nowtime = date('Y-m-d H:i:s');
        $hdtime1 = substr($hdtime, 0, 10);
        $nowtime1 = substr($nowtime, 0, 10);

        if ($__signHyd >= 35) {
        echo "<font color=black>今日签到情况：</font>";
        if ($hdtime1 != $nowtime1) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 302; $npc[] = 30;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=red>【点击此处进行每日签到】</font></a><br><br>";
        } else {
            echo "<font color=red>已签到</font><br><br>";
        }

        echo "<font color=black>累计签到奖励领取：</font><br>";
        $signs = array(1 => '2次', 2 => '5次', 3 => '10次', 4 => '15次', 5 => '25次');
        foreach ($signs as $id => $lab) {
            echo "<font color=black>•</font><font color=#00FFFF>{$lab}签到奖励--</font>";
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 411; $npc[] = $id;
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=red>【领取】</font></a><br>";
        }
        echo "<br>";
        }
        echo "<font color=red>每天签到条件如下：</font><br>";
        echo "<font color=black>1.当前角色活跃值达到35点及以上玩家方可看见签到栏</font><br>";
        echo "<font color=black>2.每天签到共有二十四天不同的奖励</font><br>";
        echo "<font color=black>3.连续签到二十八天更可得到神秘奖励</font><br>";
        echo "<font color=black>4.签到次数每月清零，不带入下个月的计算内</font><br>";
        echo "<font color=black>====================</font><br><br>";

    } elseif ($act_type === 'privilege') {
        $__ruyiOn = FuliActive::hasRuyi($wjid);
        echo "当前如意特权如下:<br>";
        if ($__ruyiOn) {
            echo "<font color=black>祝福剩余：" . FuliActive::ruyiLeftText($wjid) . "</font><br>";
        }
        echo "<font color=red>★★★杀怪4倍经验</font><br>";
        echo "<font color=red>★★★额外提升上限负重10000点</font><br>";
        echo "<font color=red>★★★如意传送门副本快捷传送无限制</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_portal';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【使用】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★每日免费领取vip练级区祝福(飞速升级)</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_bless';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【使用】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★每日有礼每日上线即可领取【vip仙丹(血)】x3（使用永久提升hp上限）</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_hp';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【领取】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★每日有礼每日上线即可领取【vip仙丹(防)】x3(使用永久提升防御)</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_def';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【领取】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★每天可以获得10000点仓库上限永久提升</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_warehouse';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【领取】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★使用〖如意毫毛〗兑换〖山河入场券〗x3</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_maomao';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【兑换】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>★★★可以购买vip专属冲级大礼包（〖金豆〗x10）</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_pack';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【兑换】</font></a>";
        }
        echo "<br>";
        echo "<font color=red>【精致vip仙丹(防)】批量兑换（【vip仙丹(防)】x3）</font>";
        if ($__ruyiOn) {
            $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 763; $npc[] = 'ruyi_use_piliang';
            echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>批量兑换</font></a>";
        }
        echo "<br>";
        echo "<font color=#FF00FF>★更多VIP特权正在陆续推出中★</font><br>";
        if ($__ruyiOn) {
            echo "<font color=black>使用〖如意毫毛〗可延长28天如意特权祝福。</font><br>";
        } else {
            echo "<font color=black>使用〖如意毫毛〗可获得28天如意特权祝福。祝福期内才能领取每日奖励、使用 vip 练级区，并享受杀怪4倍经验和额外负重。</font><br>";
        }

    } elseif ($act_type === 'promo') {
        echo "凡是在幻想西游贴吧+其他文字游戏（例如仙侣情愿，纵横四海，冒泡社区，QQ家园等）贴吧，论坛等宣传幻想西游各一次(必须包涵游戏地址http://3gyx.cn 官方群377202648 备用群180967229 和你的分区ID)！即可获得价值58元的西游宣传礼包！<br>";
        echo "【西游宣传大礼包】！使用获得【金豆】x40，【宣传赠礼】x3，【一亿银两包】x8，【一万法宝经验卷轴】x8，【九千年蟠桃】x8，【一万夫妻声望卷轴】x18，【灵石】x88，【万能果】x188！<br>";
        echo "认QQ，每天都可进行！领取方式看下面！<br>";
        echo "也可以发游戏内截图打上水印！<br><br>";
        echo "在抖音/哔哩哔哩等大众视频进行视频宣传，根据质量，每条最多发5个宣传礼包！<br><br>";
        echo "参考文案：<br>";
        echo "----分割线以上纳入则宣传无效--------<br>";
    }

    echo "=======================<br><br>";
    echo "<font color=green>更多福利特权正在努力筹备中，敬请期待！一切精彩尽在幻想西游</font><br>";
    echo "http://3gyx.cn<br>";
    echo "=======================<br>";

    if (!empty($__fuli_from_dashi)) {
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 7; $npc[] = 1331;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回上一级</font></a><br>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
    } else {
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回游戏</font></a><br>";
        $cmid = $cmid + 1; $cdid[] = $cmid; $clj[] = 2; $npc[] = 0;
        echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>返回场景</font></a><br>";
    }

    if (!$__fuliSkipLock) {
        include("./ini/jsini.php");
    }
    } // KAITIANMEN_FULI_LOCK_END
}
?>
