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

// 商城（按参考服 2026-11-12 实录逐字复刻：reference/pages/shop20261112/184~191）
// npc：0=从主页进入（显示上次查看的分类）  t序号=切换分类  b序号_行=兑换  dp=巅峰商城  dpb_行=巅峰购买  smsr=【神秘商人】
include_once("./core/helpers.php");
include_once("./wp/item_view.php");
include_once("./wp/shop_catalog.php");

$shopArg = (string)$npcc;

// 【神秘商人】：参考服点击后直接把角色带到玄武门（长安 x=1,y=5）
if ($shopArg === 'smsr') {
    $__uf = new iniFile('ache/' . $wjid . '/user.ini');
    $__uf->updItem('地图坐标', array('x' => 1, 'y' => 5));
    $npcc = 0;
    include("./template/xy002.php");
    return; // 勿 exit，否则超链接值无法落库
}

$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");
if ($zsspd == 1) {
    $tabs = shop_tabs();
    $names = array_keys($tabs);
    $msg = '';
    $uIni = new iniFile('ache/' . $wjid . '/user.ini');

    if ($shopArg === 'dp' || strpos($shopArg, 'dpb_') === 0) {
        // ===== 巅峰商城（参考 192） =====
        if (strpos($shopArg, 'dpb_') === 0) {
            $peak = shop_peak_items();
            $pi = (int)substr($shopArg, 4);
            if (isset($peak[$pi])) {
                include_once("./wp/player_view.php");
                $boards = pv_boards();
                $bk = $peak[$pi][3];
                $rows = array();
                foreach (pv_all_ids() as $__id) {
                    $__p = pv_info($__id);
                    if ($__p) $rows[] = array((int)$__id, (string)pv_metric($__p, $boards[$bk][1]));
                }
                usort($rows, function ($a, $b) { $c = bccomp($b[1], $a[1]); return $c ? $c : $a[0] - $b[0]; });
                $top = false;
                foreach (array_slice($rows, 0, 3) as $__r) if ($__r[0] === (int)$wjid) $top = true;
                $iid = shop_item_id($peak[$pi][1]);
                if (!$top) {
                    $msg = "只有处于对应排行榜前三的玩家才能购买！<br/>";
                } elseif ($iid <= 0) {
                    $msg = "该物品暂未开放兑换！<br/>";
                } elseif (!shop_take($wjid, SHOP_BEAN_ID, $peak[$pi][2], 'shop_peak')) {
                    $msg = "您的〖金豆〗不足！<br/>";
                } else {
                    \Hxxy\Player\BagService::kai()->legacyGive($wjid, $iid, 1, 'shop_peak');
                    $msg = "兑换成功！<br/>失去〖金豆〗x" . $peak[$pi][2] . "<br/>得到" . iv_h(shop_item_name($iid, $peak[$pi][1])) . "x1<br/>";
                }
            }
        }
        echo $msg;
        echo "欢迎来到巅峰商城！<br/>";
        echo "这里可以购买西游巅峰道具！<br/>";
        echo "只有处于对应排行榜前三的玩家才能购买！<br/>";
        foreach (shop_peak_items() as $i => $it) {
            echo $it[0] . "：" . $it[1] . iv_link('购买', 53, 'dpb_' . $i) . "（〖金豆〗x" . $it[2] . "）<br/>";
        }
        echo "===============<br/>";
        echo iv_link('〖金豆〗商城', 53, 0) . "|" . iv_link('【万能果】商城', 422, 0) . "<br/>";
        echo "===============<br/>";
        echo iv_link('返回游戏', 2, 0) . "<br/>";
        echo iv_link('返回场景', 2, 0) . "<br/>";
    } else {
        // ===== 金豆商城 =====
        $cur = -1;
        $buyRow = -1;
        if (preg_match('/^t(\d+)$/', $shopArg, $mm)) {
            $cur = (int)$mm[1];
        } elseif (preg_match('/^b(\d+)_(\d+)$/', $shopArg, $mm)) {
            $cur = (int)$mm[1];
            $buyRow = (int)$mm[2];
        } else {
            // 从主页进入：参考服显示上次查看的分类
            $last = $uIni->getItem('商城', '分类');
            $cur = ($last === null || $last === false || $last === '') ? 0 : (int)$last;
        }
        if ($cur < 0 || $cur >= count($names) || $tabs[$names[$cur]] === null) $cur = 0;
        if ((string)$uIni->getItem('商城', '分类') !== (string)$cur) $uIni->updItem('商城', array('分类' => $cur));
        $list = $tabs[$names[$cur]];

        if ($buyRow >= 0 && isset($list[$buyRow])) {
            $it = $list[$buyRow];
            $iid = shop_item_id($it[2]);
            if ($iid <= 0) {
                $msg = "该物品暂未开放兑换！<br/>";
            } elseif (!shop_take($wjid, SHOP_BEAN_ID, $it[4], 'shop_bean')) {
                $msg = "您的〖金豆〗不足！<br/>";
            } elseif (\Hxxy\Player\BagService::kai()->legacyGive($wjid, $iid, $it[3], 'shop_bean') === false) {
                \Hxxy\Player\BagService::kai()->legacyGive($wjid, SHOP_BEAN_ID, $it[4], 'shop_bean_refund');
                $msg = "兑换失败，请稍后再试！<br/>";
            } else {
                // 参考 248：兑换成功！/失去〖金豆〗xN/得到〖物品〗x1，下面接着显示当前分类
                $msg = "兑换成功！<br/>失去〖金豆〗x" . $it[4] . "<br/>得到" . iv_h(shop_item_name($iid, $it[2])) . "x" . $it[3] . "<br/>";
            }
        }

        $jd = (int)ItemDb::qty($wjid, SHOP_BEAN_ID);
        echo $msg;
        echo "尊贵的用户，您想要点什么呢？<br/>";
        echo "您当前拥有〖金豆〗x{$jd}！获取请点击→" . iv_link('【神秘商人】', 53, 'smsr') . "<br/>";
        echo "拥有回馈积分可以在" . iv_link('<font color="red">如意回馈中心</font>', 689, 0) . "领取海量额外奖励！<br/>";
        // 分类：当前分类为纯文字；热门新品始终红字；万能果商城 #ff00ff
        $tabHtml = array();
        foreach ($names as $i => $n) {
            $label = ($n === '热门新品') ? '<font color="red">' . $n . '</font>' : $n;
            if ($tabs[$n] === null) $tabHtml[] = iv_link($label, 53, 'dp');
            elseif ($i === $cur) $tabHtml[] = $label;
            else $tabHtml[] = iv_link($label, 53, 't' . $i);
        }
        $tabHtml[] = iv_link('<font color="#ff00ff">万能果商城</font>', 422, 0);
        echo implode('|', array_slice($tabHtml, 0, 5)) . "<br/>";
        echo implode('|', array_slice($tabHtml, 5)) . "<br/>";
        foreach ($list as $i => $it) {
            echo $it[0] . iv_link('兑换', 53, 'b' . $cur . '_' . $i) . $it[1] . "<br/>";
        }
        echo "============<br/>";
        echo iv_link('返回游戏', 2, 0) . "<br/>";
        echo iv_link('返回场景', 2, 0) . "<br/>";
    }
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
include("./ini/jsini.php");
