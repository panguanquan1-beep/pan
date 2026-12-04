<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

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

$wjid = 10000006;
$act  = isset($_GET['act']) ? $_GET['act'] : '';
$lv   = isset($_GET['lv']) ? (int)$_GET['lv'] : 0;

// ================= 处理真实领取动作 =================
if ($act === 'claim' && $lv > 0) {
    $result = RuyiDb::claim($wjid, $lv);
    echo "<h3>{$result}</h3>";
    echo "<a href='test_ruyi.php'>返回如意中心</a>";
    exit;
} 
// ================= 处理详情页 =================
elseif ($act === 'view' && $lv > 0) {
    $def = RuyiDb::getDef($lv);
    echo "<h3>如意回馈 VIP{$lv} 详情</h3>";
    if($def) {
        echo "需积分：{$def['need_points']}<br>";
        echo "奖励内容：{$def['reward_desc']}<br><br>";
        echo "<a href='test_ruyi.php?act=claim&lv={$lv}'>【确认领取奖励】</a><br>";
    } else {
        echo "该档位数据不存在！<br>";
    }
    echo "<a href='test_ruyi.php'>返回如意中心</a>";
    exit;
}

// ================= 主页列表 =================
$myPoints = RuyiDb::getPoints($wjid);
$myVipLv  = RuyiDb::getVipLevel($wjid);

echo "<h3>[成就中心] >>> 如意回馈中心</h3>";
echo "当前拥有 <font color='red'>{$myPoints}</font> 点如意积分~<br>";
echo "您当前是如意 <font color='red'>{$myVipLv}</font> 用户<br>";
echo "请根据自身回馈积分依次领取回馈奖励<br>";
echo "------------------------<br>";

$defs = RuyiDb::getAllDefs();
foreach ($defs as $d) {
    $lvl = $d['level'];
    echo "V{$lvl} 如意{$lvl}级回馈 ";
    echo "<a href='test_ruyi.php?act=view&lv={$lvl}'>【领取】</a> ";
    echo "({$d['need_points']}点回馈积分)<br>";
}