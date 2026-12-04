<?php
/**
 * 玄武门【每日开宝箱额外礼】（文案按参考服原页）
 */
$ininalock = $wjid . "_lock" . ".txt";
include("./ini/zsini.php");

if ($zsspd == 1) {
    if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
    if (!class_exists('Xuanwumen', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('Xuanwumen');
}

    $act = isset($npcc) ? (int)$npcc : 0;
    $tiers = array(50, 100, 200, 500, 1000, 2000, 5000, 10000);
    if (in_array($act, $tiers, true)) {
        $res = RuyiDb::claimBoxReward($wjid, $act);
        if (is_string($res)) {
            echo "<font color='red'>" . $res . "</font><br/><br/>";
        }
    }

    $myQuota = RuyiDb::getDailyQuota($wjid);

    echo "打开神秘商人的宝箱才会显示数值<br/>";
    echo "<font color='red'>请务必在开宝箱当天领取<br/>";
    echo "请务必在开宝箱当天领取<br/>";
    echo "请务必在开宝箱当天领取</font><br/>";
    echo "重要的事情说三遍！<br/>";
    echo "你今天已经累计开了" . (int)$myQuota . "的宝箱<br/>";

    $lines = array(
        50    => array('单日累计开50的宝箱再赠送', '1.〖金豆〗*100、【天元金丹】*2、〖一亿银两包〗*88', '（限时加赠〖幸运福袋〗x1）'),
        100   => array('单日开100宝箱赠送', '〖金豆〗*200，〖加持的防具宝石箱〗*2，【天元金丹】*5', '（限时加赠〖幸运福袋〗x3 ）'),
        200   => array('单日开200宝箱再赠送', '〖金豆〗*450，【天元金丹】*12', '（限时加赠〖幸运福袋〗x10 ）'),
        500   => array('单日开500宝箱再赠送', '〖金豆〗*1300，【天元金丹】*35', '（限时加赠〖幸运福袋〗x45 ）'),
        1000  => array('单日开1000的宝箱再赠送', '〖金豆〗*2500，【天元金丹】*80', '（限时加赠〖幸运福袋〗x150）'),
        2000  => array('单日累计开2000宝箱再赠送', '〖金豆〗*5000，【天元金丹】*180', '（限时加赠〖财神专属兑换券(徽章)〗 〖幸运福袋〗x500）'),
        5000  => array('单日累计开5000宝箱再赠送', '〖金豆〗*18000，【冠军武器宝石召唤箱】*2，【天元金丹】*500', '（限时加赠〖财神专属兑换券(徽章)〗x3〖幸运福袋〗x1800）'),
        10000 => array('单日累计开10000宝箱再赠送', '〖金豆〗*50000，【冠军武器宝石召唤箱】*5，【冠军防具宝石召唤箱】*10', '（限时加赠〖财神专属兑换券(徽章)〗x9〖幸运福袋〗x6000）'),
    );

    foreach ($lines as $need => $row) {
        echo $row[0] . "<br/>";
        echo $row[1];
        echo Xuanwumen::link("<font color='#ff00ff'>【领取】</font>", 788, $need);
        echo $row[2] . "<br/>";
    }

    echo "<font color='red'>请务必在开宝箱当天领取<br/>";
    echo "请务必在开宝箱当天领取<br/>";
    echo "请务必在开宝箱当天领取</font><br/>";
    echo "重要的事情说三遍！<br/>";
    echo "==================<br/><br/>";
    echo Xuanwumen::link('返回游戏', 2, 0) . "<br/>";
    echo Xuanwumen::link('返回场景', 2, 0) . "<br/>";

    include("./ini/jsini.php");
} else {
    echo "数据正在处理，请刷新重试...<br/>";
}
