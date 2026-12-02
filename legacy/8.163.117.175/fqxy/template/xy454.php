<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    $__dbini_root = __DIR__;
    while ($__dbini_root && !is_file($__dbini_root . '/config/app.php')) {
        $__dbini_parent = dirname($__dbini_root);
        if ($__dbini_parent === $__dbini_root) { $__dbini_root = false; break; }
        $__dbini_root = $__dbini_parent;
    }
    if ($__dbini_root && is_file($__dbini_root . '/lib/DbIniStore.php')) require_once $__dbini_root . '/lib/DbIniStore.php';
    unset($__dbini_root, $__dbini_parent);
}

// 金银山（〖活动〗金银山山神 → 进入金银山寻宝）
// $npcc：0主界面 1钻石单次 2钻石十连 3钻石产出表 4黄金单次 5黄金十连 6单次继续
// 7至尊金顶单次 9至尊金顶产出表（至尊金顶十连已取消）
// 兑换动作从 10 起，不与 0-9 冲突

require_once __DIR__ . '/../../lib/ItemDb.php';

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");

if ($zsspd == 1) {

    $jysA = isset($npcc) ? (int)$npcc : 0;

    $jysLink = function ($text, $page, $arg) use ($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc) {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $arg;
        return "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>$text</a>";
    };

    // 金银山独立记录
    $jysFile = "ache/" . $wjid . "/jys.ini";
    if (!DbIniStore::fileExists($jysFile)) {
        DbIniStore::filePutContents($jysFile, "[金银山]\r\n幸运值 = 0\r\n钻石次数 = 0\r\n黄金次数 = 0\r\n至尊次数 = 0\r\n日期 = 0\r\n待显示 = \r\n");
    }

    $jysIni = new iniFile($jysFile);
    $jys = $jysIni->getCategory('金银山');

    foreach (array(
        '幸运值' => 0,
        '钻石次数' => 0,
        '黄金次数' => 0,
        '至尊次数' => 0,
        '日期' => 0,
        '待显示' => ''
    ) as $k => $v) {
        if (!isset($jys[$k])) {
            $jys[$k] = $v;
        }
    }

    if ($jys['日期'] != date('Ymd')) {
        $jys['日期'] = date('Ymd');
        $jys['钻石次数'] = 0;
        $jys['黄金次数'] = 0;
        $jys['至尊次数'] = 0;
    }

    $jysSave = function () use (&$jys, $jysIni) {
        $jysIni->updItem('金银山', $jys);
    };

    // 金豆统一使用新物品系统，item_def.id = 9322
    $jysGoldBeanId = 9322;
    $jysBeans = ItemDb::qty($wjid, $jysGoldBeanId);

    // 支持金豆分散在多条背包记录中时合并扣除
    $jysConsumeBeans = function ($pid, $number) use ($jysGoldBeanId) {
        $number = (int)$number;
        if ($number <= 0) {
            return false;
        }

        $rows = ItemDb::bagList($pid, 0, 'bag', false);
        $available = 0;

        foreach ($rows as $row) {
            if ((int)$row['item_id'] === (int)$jysGoldBeanId
                && (int)$row['locked'] === 0) {
                $available += (int)$row['qty'];
            }
        }

        if ($available < $number) {
            return false;
        }

        $remaining = $number;
        foreach ($rows as $row) {
            if ((int)$row['item_id'] !== (int)$jysGoldBeanId
                || (int)$row['locked'] !== 0) {
                continue;
            }

            $rowQty = (int)$row['qty'];
            if ($rowQty <= 0) {
                continue;
            }

            $take = min($rowQty, $remaining);
            $consumeResult = ItemDb::consumeRow(
                $pid,
                (int)$row['id'],
                $take,
                '金银山抽奖',
                'jys_goldbean'
            );

            if ($consumeResult === false) {
                return false;
            }

            $remaining -= $take;
            if ($remaining <= 0) {
                return true;
            }
        }

        return false;
    };

    // 未上锁背包数量（不含穿戴、仓库、挂牌）
    $jysBagQty = function ($pid, $itemId) {
        $itemId = (int)$itemId;
        $available = 0;
        $rows = ItemDb::bagList($pid, 0, 'bag', false);
        foreach ($rows as $row) {
            if ((int)$row['item_id'] === $itemId && (int)$row['locked'] === 0) {
                $available += (int)$row['qty'];
            }
        }
        return $available;
    };

    $jysItemName = function ($itemId) {
        $d = ItemDb::def((int)$itemId);
        if ($d && isset($d['name']) && $d['name'] !== '') {
            return $d['name'];
        }
        return '物品' . (int)$itemId;
    };

    // 从多条未上锁背包记录合并扣物；中途失败会退还本次已扣部分
    $jysConsumeItem = function ($pid, $itemId, $number) {
        $number = (int)$number;
        $itemId = (int)$itemId;
        if ($number <= 0 || $itemId <= 0) {
            return false;
        }

        $rows = ItemDb::bagList($pid, 0, 'bag', false);
        $available = 0;
        foreach ($rows as $row) {
            if ((int)$row['item_id'] === $itemId && (int)$row['locked'] === 0) {
                $available += (int)$row['qty'];
            }
        }
        if ($available < $number) {
            return false;
        }

        $remaining = $number;
        $taken = 0;
        foreach ($rows as $row) {
            if ((int)$row['item_id'] !== $itemId || (int)$row['locked'] !== 0) {
                continue;
            }
            $rowQty = (int)$row['qty'];
            if ($rowQty <= 0) {
                continue;
            }
            $take = min($rowQty, $remaining);
            $consumeResult = ItemDb::consumeRow(
                $pid,
                (int)$row['id'],
                $take,
                '金银山兑换',
                'jys_exchange'
            );
            if ($consumeResult === false) {
                if ($taken > 0) {
                    \Hxxy\Player\BagService::kai()->legacyGive($pid, $itemId, $taken, '金银山兑换', 'jys_exchange');
                }
                return false;
            }
            $taken += $take;
            $remaining -= $take;
            if ($remaining <= 0) {
                return true;
            }
        }

        if ($taken > 0) {
            \Hxxy\Player\BagService::kai()->legacyGive($pid, $itemId, $taken, '金银山兑换', 'jys_exchange');
        }
        return false;
    };

    $jysRefundItems = function ($pid, $list) {
        foreach ($list as $it) {
            $rid = (int)$it[0];
            $rqty = (int)$it[1];
            if ($rid > 0 && $rqty > 0) {
                $ok = \Hxxy\Player\BagService::kai()->legacyGive($pid, $rid, $rqty, '金银山兑换', 'jys_exchange');
                if ($ok === false) {
                    error_log('金银山兑换退还失败：wjid=' . (int)$pid . ', item_id=' . $rid . ', qty=' . $rqty);
                }
            }
        }
    };

    // 按奖池权重抽取一件奖品
    $jysDraw = function ($pool) {
        $rows = array();
        $sum = 0;

        $allowedPools = array('dia' => 'dia', 'gold' => 'gold', 'supreme' => 'supreme');
        if (!isset($allowedPools[$pool])) {
            return false;
        }
        $poolName = $allowedPools[$pool];
        $res = ItemDb::conn()->query(
            "SELECT p.item_id,p.qty,p.weight,d.name " .
            "FROM jys_prize p " .
            "JOIN item_def d ON d.id=p.item_id " .
            "WHERE p.pool='" . $poolName . "' AND d.enabled=1 " .
            "ORDER BY p.seq"
        );

        if (!$res) {
            return false;
        }

        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
            $sum += (int)$r['weight'];
        }

        if (empty($rows) || $sum <= 0) {
            return false;
        }

        $x = mt_rand(1, $sum);
        foreach ($rows as $r) {
            $x -= (int)$r['weight'];
            if ($x <= 0) {
                return $r;
            }
        }

        return end($rows);
    };

    // 兑换目录。type: once=点一次兑1份；batch=进子页；old_element=旧版元素之王（库中不存在）
    $jysEx = array(
        10 => array('type' => 'once', 'group' => 1, 'luck' => 10000, 'cost' => array(), 'reward' => array(9314, 1), 'menu' => '10000幸运值兑换〖灵气固元心法〗'),
        11 => array('type' => 'once', 'group' => 1, 'luck' => 5000, 'cost' => array(), 'reward' => array(11502, 1), 'menu' => '5000幸运值兑换【仙尊金丹】（财气）'),
        12 => array('type' => 'once', 'group' => 1, 'luck' => 100, 'cost' => array(), 'reward' => array(9304, 1), 'menu' => '100幸运值兑换〖三味真火〗'),
        13 => array('type' => 'once', 'group' => 1, 'luck' => 100, 'cost' => array(), 'reward' => array(9305, 1), 'menu' => '100幸运值兑换〖上古诛仙遗迹〗'),
        14 => array('type' => 'once', 'group' => 1, 'luck' => 100, 'cost' => array(), 'reward' => array(9571, 1), 'menu' => '100幸运值兑换〖元素之王〗(传说)'),
        15 => array('type' => 'once', 'group' => 1, 'luck' => 5, 'cost' => array(), 'reward' => array(11267, 1), 'menu' => '5幸运值兑换〖灵丹碎片〗'),
        16 => array('type' => 'once', 'group' => 1, 'luck' => 8, 'cost' => array(), 'reward' => array(9302, 1), 'menu' => '8幸运值兑换〖金龙宝箱〗'),
        17 => array('type' => 'once', 'group' => 1, 'luck' => 3, 'cost' => array(), 'reward' => array(9303, 1), 'menu' => '3幸运值兑换〖幸运宝石〗'),
        18 => array('type' => 'once', 'group' => 1, 'luck' => 100, 'cost' => array(array(9313, 1)), 'reward' => array(9314, 1), 'menu' => '〖帝王权杖〗兑换〖灵气固元心法〗（100幸运值）'),
        19 => array('type' => 'once', 'group' => 1, 'luck' => 100, 'cost' => array(array(9314, 1)), 'reward' => array(9313, 1), 'menu' => '〖灵气固元心法〗兑换〖帝王权杖〗（100幸运值）'),
        20 => array('type' => 'old_element', 'group' => 1, 'menu' => '【元素之王】(传说)(旧)兑换【元素之王】(传说)'),
        21 => array('type' => 'once', 'group' => 2, 'luck' => 7, 'cost' => array(), 'reward' => array(535419, 1), 'menu' => '[限时特惠]7点幸运值兑换〖城镇资源礼包〗', 'btn' => '兑换'),
        22 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9552, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气兵器宝石（攻）】', 'btn' => '兑换'),
        23 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9562, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气兵器宝石（魔）】', 'btn' => '兑换'),
        24 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9557, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气兵器宝石（防）】', 'btn' => '兑换'),
        25 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9523, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气防具宝石（攻）】', 'btn' => '兑换'),
        26 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9533, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气防具宝石（魔）】', 'btn' => '兑换'),
        27 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9322, 50)), 'reward' => array(9528, 1), 'menu' => '〖金豆〗x50+1点幸运值兑换【财气防具宝石（防）】', 'btn' => '兑换'),
        28 => array('type' => 'once', 'group' => 2, 'luck' => 3, 'cost' => array(array(9322, 70)), 'reward' => array(10034, 1), 'menu' => '〖金豆〗x70+3点幸运值兑换【天元金丹】', 'btn' => '兑换'),
        29 => array('type' => 'batch', 'group' => 2, 'luck' => 3, 'cost' => array(array(10034, 3)), 'reward' => array(11499, 1), 'menu' => '【天元金丹】x3+3点幸运值兑换【天元圣丹】', 'btn' => '批量兑换', 'one' => 40, 'all' => 41),
        30 => array('type' => 'batch', 'group' => 2, 'luck' => 7, 'cost' => array(array(11499, 3)), 'reward' => array(11500, 1), 'menu' => '【天元圣丹】x3+7点幸运值兑换【天元神丹】', 'btn' => '批量兑换', 'one' => 42, 'all' => 43),
        31 => array('type' => 'batch', 'group' => 2, 'luck' => 12, 'cost' => array(array(11500, 3)), 'reward' => array(11501, 1), 'menu' => '【天元神丹】x3+12点幸运值兑换【天元仙丹】', 'btn' => '批量兑换', 'one' => 44, 'all' => 45),
        32 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9552, 1)), 'reward' => array(10050, 1), 'menu' => '【财气兵器宝石（攻）】+1点幸运值兑换【财气兵器宝石召唤箱】', 'btn' => '兑换'),
        33 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9562, 1)), 'reward' => array(10050, 1), 'menu' => '【财气兵器宝石（魔）】+1点幸运值兑换【财气兵器宝石召唤箱】', 'btn' => '兑换'),
        34 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9557, 1)), 'reward' => array(10050, 1), 'menu' => '【财气兵器宝石（防）】+1点幸运值兑换【财气兵器宝石召唤箱】', 'btn' => '兑换'),
        35 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9523, 1)), 'reward' => array(10051, 1), 'menu' => '【财气防具宝石（攻）】+1点幸运值兑换【财气防具宝石召唤箱】', 'btn' => '兑换'),
        36 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9533, 1)), 'reward' => array(10051, 1), 'menu' => '【财气防具宝石（魔）】+1点幸运值兑换【财气防具宝石召唤箱】', 'btn' => '兑换'),
        37 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(9528, 1)), 'reward' => array(10051, 1), 'menu' => '【财气防具宝石（防）】+1点幸运值兑换【财气防具宝石召唤箱】', 'btn' => '兑换'),
        38 => array('type' => 'once', 'group' => 2, 'luck' => 1, 'cost' => array(array(11504, 1)), 'reward' => array(10051, 1), 'menu' => '【财气防具宝石（血）】+1点幸运值兑换【财气防具宝石召唤箱】', 'btn' => '兑换'),
        39 => array('type' => 'once', 'group' => 2, 'luck' => 50, 'cost' => array(array(11505, 1)), 'reward' => array(11506, 1), 'menu' => '【混沌战神宠物蛋】+50点幸运值兑换〖混沌战神宠物蛋〗', 'btn' => '兑换')
    );

    $jysMaxTimes = function ($cfg) use ($wjid, &$jys, $jysBagQty) {
        $luckCost = isset($cfg['luck']) ? (int)$cfg['luck'] : 0;
        $luckHave = (int)$jys['幸运值'];
        if ($luckCost > 0) {
            $max = (int)($luckHave / $luckCost);
        } else {
            $max = 999999;
        }
        if (!empty($cfg['cost'])) {
            foreach ($cfg['cost'] as $it) {
                $need = (int)$it[1];
                if ($need <= 0) {
                    continue;
                }
                $have = $jysBagQty($wjid, $it[0]);
                $t = (int)($have / $need);
                if ($t < $max) {
                    $max = $t;
                }
            }
        }
        if ($max < 0) {
            $max = 0;
        }
        return $max;
    };

    $jysDoExchange = function ($cfg, $times) use ($wjid, &$jys, $jysSave, $jysBagQty, $jysConsumeItem, $jysRefundItems, $jysItemName) {
        $times = (int)$times;
        if ($times <= 0) {
            $jysSave();
            return '材料或幸运值不足，无法兑换。';
        }

        $luckCost = isset($cfg['luck']) ? (int)$cfg['luck'] : 0;
        $totalLuck = $luckCost * $times;
        $luckHave = (int)$jys['幸运值'];
        $costs = isset($cfg['cost']) ? $cfg['cost'] : array();
        $reward = $cfg['reward'];
        $rewardId = (int)$reward[0];
        $rewardQty = (int)$reward[1] * $times;

        $lackItem = false;
        $lackLuck = ($totalLuck > 0 && $luckHave < $totalLuck);
        $needList = array();
        foreach ($costs as $it) {
            $cid = (int)$it[0];
            $cqty = (int)$it[1] * $times;
            if ($cid > 0 && $cqty > 0) {
                $needList[] = array($cid, $cqty);
                if ($jysBagQty($wjid, $cid) < $cqty) {
                    $lackItem = true;
                }
            }
        }

        if ($lackItem || $lackLuck) {
            $jysSave();
            if ($lackItem && $lackLuck) {
                return '材料和幸运值不足，无法兑换。';
            }
            if ($lackLuck) {
                return '幸运值不足，无法兑换。';
            }
            return '材料不足，无法兑换。';
        }

        $consumed = array();
        foreach ($needList as $it) {
            $ok = $jysConsumeItem($wjid, $it[0], $it[1]);
            if ($ok !== true) {
                $jysRefundItems($wjid, $consumed);
                $jysSave();
                return '材料不足，无法兑换。';
            }
            $consumed[] = $it;
        }

        $oldLuck = $luckHave;
        if ($totalLuck > 0) {
            $jys['幸运值'] = $luckHave - $totalLuck;
        }

        $giveResult = \Hxxy\Player\BagService::kai()->legacyGive($wjid, $rewardId, $rewardQty, '金银山兑换', 'jys_exchange');
        if ($giveResult === false) {
            $jys['幸运值'] = $oldLuck;
            $jysRefundItems($wjid, $consumed);
            $jysSave();
            error_log('金银山兑换发放失败：wjid=' . (int)$wjid . ', item_id=' . $rewardId . ', qty=' . $rewardQty);
            return '物品发放失败，已退还材料和幸运值。';
        }

        $jysSave();

        $lost = array();
        foreach ($needList as $it) {
            $lost[] = $jysItemName($it[0]) . 'x' . (int)$it[1];
        }
        if ($totalLuck > 0) {
            $lost[] = '幸运值x' . $totalLuck;
        }
        $got = $jysItemName($rewardId) . 'x' . $rewardQty;
        if (empty($lost)) {
            return '兑换成功！得到' . $got;
        }
        return '兑换成功！失去' . implode('、', $lost) . '，得到' . $got;
    };

    $jysShowBatch = function ($cfg, $msg) use ($wjid, &$jys, $jysLink, $jysBagQty, $jysItemName, $jysMaxTimes) {
        if ($msg !== '') {
            echo $msg . "<br/>";
        }
        echo $cfg['menu'] . "<br/><br/>";
        if (!empty($cfg['cost'])) {
            foreach ($cfg['cost'] as $it) {
                echo "当前" . $jysItemName($it[0]) . "：" . $jysBagQty($wjid, $it[0]) . "<br/>";
            }
        }
        echo "当前幸运值：" . (int)$jys['幸运值'] . "<br/>";
        echo "可兑换次数：" . $jysMaxTimes($cfg) . "<br/><br/>";
        echo $jysLink('兑换1次', 454, (int)$cfg['one']) . "<br/>";
        echo $jysLink('全部兑换', 454, (int)$cfg['all']) . "<br/>";
        echo $jysLink('返回金银山', 454, 0) . "<br/>";
    };

    // 金银山主菜单
    $jysMenu = function () use (&$jys, $jysLink, $jysEx) {
        $o = "充满浓郁灵气的金银山！<br/>在山下都感觉到了满满的灵气！<br/>金银山山神:你要选择哪个冒险区域？<br/>你当前拥有" . (int)$jys['幸运值'] . "点幸运值！<br/><br/>";
        $o .= $jysLink('至尊金顶(单次)', 454, 7) . "|" . $jysLink('产出表', 454, 9) . "<br/>";
        $o .= $jysLink('钻石顶(单次)', 454, 1) . "|" . $jysLink('十连', 454, 2) . "|" . $jysLink('产出表', 454, 3) . "<br/>";
        $o .= $jysLink('黄金顶(单次)', 454, 4) . "|" . $jysLink('十连', 454, 5) . "||<br/>==============<br/>";
        $o .= "至尊金顶(单次花费〖金豆〗x10000，每日限" . (int)$jys['至尊次数'] . "/100次)<br/>";
        $o .= "钻石顶(单次花费〖金豆〗x200，十连花费〖金豆〗x2000，每日限" . (int)$jys['钻石次数'] . "/5500次)<br/>";
        $o .= "黄金顶(单次花费〖金豆〗x25，十连花费〖金豆〗x200，每日限" . (int)$jys['黄金次数'] . "/5500次)<br/>";
        $o .= "黄金顶(银两)(单次花费1800亿，十连花费14000亿，每日限" . (int)$jys['黄金次数'] . "/5500次)<br/>";
        $o .= "黄金顶爬山次数共享，有低概率获得更多/更少奖励。<br/>==============<br/>";

        foreach ($jysEx as $arg => $ex) {
            if (!isset($ex['group']) || (int)$ex['group'] !== 1) {
                continue;
            }
            $o .= $jysLink($ex['menu'], 454, (int)$arg) . "<br/>";
        }

        foreach ($jysEx as $arg => $ex) {
            if (!isset($ex['group']) || (int)$ex['group'] !== 2) {
                continue;
            }
            $btn = isset($ex['btn']) ? $ex['btn'] : '兑换';
            $o .= $ex['menu'] . $jysLink($btn, 454, (int)$arg) . "<br/>";
        }

        $o .= "ps:可以在神秘商人处查看到宝石和金丹属性<br/>==============<br/>";
        $o .= $jysLink('返回上一级', 7, 921) . "<br/>" . $jysLink('返回游戏', 2, 0) . "<br/>";
        return $o;
    };

    // 1钻石单次 2钻石十连 4黄金单次 5黄金十连 7至尊金顶单次
    // 每项：奖池、次数、金豆消耗、幸运值、次数键、每日上限
    $cfg = array(
        1 => array('dia', 1, 200, 8, '钻石次数', 5500),
        2 => array('dia', 10, 2000, 80, '钻石次数', 5500),
        4 => array('gold', 1, 25, 1, '黄金次数', 5500),
        5 => array('gold', 10, 200, 10, '黄金次数', 5500),
        7 => array('supreme', 1, 10000, 400, '至尊次数', 100)
    );

    $jysBatchMap = array(
        40 => array(29, 1),
        41 => array(29, 'all'),
        42 => array(30, 1),
        43 => array(30, 'all'),
        44 => array(31, 1),
        45 => array(31, 'all')
    );

    $jysTableCfg = array(
        3 => array('dia', '200〖金豆〗爬一次，每次获得8点幸运值'),
        9 => array('supreme', '10000〖金豆〗爬一次，每次获得400点幸运值')
    );

    if (isset($jysTableCfg[$jysA])) {

        $tablePool = $jysTableCfg[$jysA][0];
        echo $jysTableCfg[$jysA][1] . "<br/>";
        $res = ItemDb::conn()->query(
            "SELECT p.qty,p.weight,d.name " .
            "FROM jys_prize p " .
            "JOIN item_def d ON d.id=p.item_id " .
            "WHERE p.pool='" . $tablePool . "' AND d.enabled=1 " .
            "ORDER BY p.seq"
        );

        if ($res) {
            while ($r = $res->fetch_assoc()) {
                echo rtrim(rtrim(sprintf('%.2f', $r['weight'] / 100), '0'), '.') . "%概率&nbsp;" . $r['name'] . ((int)$r['qty'] > 1 ? "x" . (int)$r['qty'] : "") . "<br/>";
            }
        }

        echo $jysLink('返回游戏', 2, 0) . "<br/>" . $jysLink('返回场景', 454, 0) . "<br/>";

    } elseif (isset($cfg[$jysA])) {

        list($pool, $times, $cost, $luck, $cntKey, $cntMax) = $cfg[$jysA];

        // 每次抽奖前重新读取金豆数量
        $jysBeans = ItemDb::qty($wjid, $jysGoldBeanId);

        if ($jysBeans < $cost) {

            echo "你的〖金豆〗不足！<br/>" . $jysMenu();

        } elseif ((int)$jys[$cntKey] + $times > $cntMax) {

            echo "今日次数已用完！<br/>" . $jysMenu();

        } else {

            // 先生成全部奖品，奖池没有可用奖品时不扣金豆
            $drawList = array();
            $drawReady = true;

            for ($i = 0; $i < $times; $i++) {
                $p = $jysDraw($pool);
                if ($p === false) {
                    $drawReady = false;
                    break;
                }

                $itemDef = ItemDb::def((int)$p['item_id']);
                if (!$itemDef || (int)$itemDef['enabled'] !== 1) {
                    $drawReady = false;
                    break;
                }

                $drawList[] = $p;
            }

            if (!$drawReady || count($drawList) != $times) {

                echo "奖池暂时不可用，金豆没有扣除。<br/>" . $jysMenu();

            } else {

                // 从新物品系统扣除金豆（支持多条背包记录）
                $consumeResult = $jysConsumeBeans($wjid, $cost);

                if ($consumeResult === false) {

                    echo "你的〖金豆〗不足！<br/>" . $jysMenu();

                } else {

                    // 读取当前角色昵称，公告不添加“玩家”二字
                    include("./ini/zt_ini.php");
                    $wjmz = trim((string)$iniFile->getItem('玩家信息', '玩家名字'));
                    if ($wjmz === '') {
                        $wjmz = '编号' . (int)$wjid;
                    }

                    $got = array();

                    // 单抽一条公告；十连抽每件奖品分别发送一条公告
                    foreach ($drawList as $p) {

                        $itemId = (int)$p['item_id'];
                        $itemQty = (int)$p['qty'];
                        $itemName = (string)$p['name'];

                        // 只有成功发放的物品才发送全服公告
                        $giveResult = \Hxxy\Player\BagService::kai()->legacyGive(
                            $wjid,
                            $itemId,
                            $itemQty,
                            '金银山抽奖',
                            'jys_' . $pool
                        );

                        if ($giveResult === false) {
                            $got[] = "物品发放失败：" . $itemName;
                            error_log('金银山奖品发放失败：wjid=' . (int)$wjid . ', item_id=' . $itemId . ', qty=' . $itemQty);
                            continue;
                        }

                        // 普通奖品黑色；帝王权杖、灵气固元心法红色
                        $msgcolor = 'black';
                        $sl_text = ($itemQty > 1) ? 'x' . $itemQty : '';

                        if (strpos($itemName, '帝王权杖') !== false
                            || strpos($itemName, '灵气固元心法') !== false) {
                            $msgcolor = 'red';
                            $xtxx = $wjmz . '运气吊炸天，居然在金银山活动中获得了' . $itemName . $sl_text;
                        } else {
                            $xtxx = $wjmz . '在金银山活动中获得了' . $itemName . $sl_text;
                        }

                        // 现有世界系统公告接口：写入消息队列和历史记录
                        include('./msg/msgg02.php');

                        $got[] = "得到" . $itemName . "x" . $itemQty;
                    }

                    $jys['幸运值'] = (int)$jys['幸运值'] + $luck;
                    $jys[$cntKey] = (int)$jys[$cntKey] + $times;

                    if ($jysA == 1 || $jysA == 7) {
                        $jys['待显示'] = isset($got[0]) ? $got[0] : '';
                        $jysSave();
                        echo "一道白光闪过~~~<br/>失去〖金豆〗x$cost<br/>" . $jysLink('继续', 454, 6) . "<br/>";

                    } elseif ($jysA == 4) {
                        $jysSave();
                        echo "失去〖金豆〗x$cost<br/>金银山寻宝<br/>你感觉浑身充满了力量，一拳就要把天打破似得-<br/>";
                        echo (isset($got[0]) ? $got[0] : '') . "<br/>";
                        echo $jysLink('继续', 454, 0) . "<br/>";

                    } else {
                        $jysSave();
                        echo "失去〖金豆〗x$cost<br/>" . implode("<br/>", $got) . "<br/>";
                        if ($pool === 'dia' || $pool === 'supreme') {
                            echo "一道白光闪过~~~<br/>";
                        }
                        echo $jysMenu();
                    }
                }
            }
        }

    } elseif (isset($jysEx[$jysA]) && $jysEx[$jysA]['type'] === 'old_element') {

        $jysSave();
        echo "没有可兑换的旧版元素之王<br/>" . $jysMenu();

    } elseif (isset($jysEx[$jysA]) && $jysEx[$jysA]['type'] === 'batch') {

        $jysSave();
        $jysShowBatch($jysEx[$jysA], '');

    } elseif (isset($jysBatchMap[$jysA])) {

        $baseId = (int)$jysBatchMap[$jysA][0];
        $how = $jysBatchMap[$jysA][1];
        $baseCfg = $jysEx[$baseId];
        if ($how === 'all') {
            $times = $jysMaxTimes($baseCfg);
        } else {
            $times = 1;
        }
        $msg = $jysDoExchange($baseCfg, $times);
        $jysShowBatch($baseCfg, $msg);

    } elseif (isset($jysEx[$jysA]) && $jysEx[$jysA]['type'] === 'once') {

        $msg = $jysDoExchange($jysEx[$jysA], 1);
        echo $msg . "<br/>" . $jysMenu();

    } else {

        if ($jysA == 6 && $jys['待显示'] !== '') {
            echo htmlspecialchars($jys['待显示'], ENT_QUOTES, 'UTF-8') . "<br/>";
            $jys['待显示'] = '';
        }

        $jysSave();
        echo $jysMenu();
    }
}

include("./ini/jsini.php");
?>
