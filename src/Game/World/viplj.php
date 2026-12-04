<?php
/**
 * vip练级专区(危)。独立实例，不走世界地图表。
 * PHP 5.6。
 */
if (!class_exists('VipLjZone', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipLjZone');
}
if (!class_exists('EveningLogin', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('EveningLogin');
}
if (!class_exists('HundunEggNotice', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('HundunEggNotice');
}
if (!class_exists('VipPackCorrect', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipPackCorrect');
}
if (!class_exists('LevelGift', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('LevelGift');
}
class_exists('Zhuanzhi79');
include_once __DIR__ . '/../Item/item_view.php';

$__vipLv = 0;
class_exists('QuestDb');
if (class_exists('QuestDb', false)) {
    $__vipLv = (int)QuestDb::level($wjid);
}
EveningLogin::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc);
VipPackCorrect::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc);
HundunEggNotice::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc);
LevelGift::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc, $__vipLv);
Zhuanzhi79::renderBanner($wjid);

$__vipBless = VipLjZone::blessActive($wjid);

$cmid = $cmid + 1;
$cdid[] = $cmid;
$clj[] = 763;
$npc[] = 'ruyi_vip_refresh';
$rf = $cmid;
$cmid++;
$cdid[] = $cmid;
$clj[] = 750;
$npc[] = 'weijie';
$wj = $cmid;
$cmid++;
$cdid[] = $cmid;
$clj[] = 750;
$npc[] = 'renwu';
$rw = $cmid;
echo "vip练级专区(危)<a href='xy.php?uid=$wjid&&cmd=$wj&&sid=$a1'>未接</a>|<a href='xy.php?uid=$wjid&&cmd=$rw&&sid=$a1'>任务</a>|<a href='xy.php?uid=$wjid&&cmd=$rf&&sid=$a1' accesskey='5'>刷新</a><br/>";

$cmid = $cmid + 1;
$cdid[] = $cmid;
$clj[] = 763;
$npc[] = 'ruyi_use_leave';
echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【返回城镇】</font></a><br/>";

if ($__vipBless) {
    // 点名进确认页，不直接 clj=10 开战（官方实录）
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 763;
    $npc[] = 'ruyi_atk_confirm';
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=red>黄金小妖</font></a><br/>";
} else {
    // 祝福到期仍留在本图，不提示停刷；空一行对齐官方：【返回城镇】空行再「请选择出口」
    echo "<br/>";
}

echo "<!--SEEN-->请选择出口&nbsp;<br/>";

$cmid++;
$cdid[] = $cmid;
$clj[] = 750;
$npc[] = 'map';
$mp = $cmid;
$cmid++;
$cdid[] = $cmid;
$clj[] = 37;
$npc[] = 1;
echo "---更多操作---<br/><a href='xy.php?uid=$wjid&&cmd=$mp&&sid=$a1'>查看地图(0)</a>&nbsp;|&nbsp;<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'>快速回城</a><br/>";
echo "<font color=black>vip练级专区你要往哪儿走？</font><br/>";
