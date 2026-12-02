<?php
/**
 * 攻城功能入口（底部【攻城】链接）
 * 直接展示五国占领状态、攻城/协助守城申请、战场入口和君主奖励。
 */
require_once __DIR__ . '/../../lib/CountrySystem.php';

if (!function_exists('cs_h')) {
    function cs_h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

$act = isset($_GET['nact']) ? trim((string)$_GET['nact']) : '';
$msg = '';
$ok = true;
if ($act !== '') {
    $res = CountrySystem::handleAction($wjid, $act);
    if (is_array($res)) {
        $ok = (bool)$res[0];
        $msg = $res[1];
    }
}

$me = CountrySystem::myCountry($wjid);

$mk = function ($text, $action = '') use (&$cmid, &$cdid, &$clj, &$npc, $wjid, $a1) {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 187;
    $npc[] = 0;
    $url = "xy.php?uid={$wjid}&cmd={$cmid}&sid={$a1}";
    if ($action !== '') $url .= "&nact=" . urlencode($action);
    return "<a href=\"" . cs_h($url) . "\"><font color=blue>" . cs_h($text) . "</font></a>";
};

$back = function ($text = '返回游戏') use (&$cmid, &$cdid, &$clj, &$npc, $wjid, $a1) {
    $cmid++;
    $cdid[] = $cmid;
    $clj[] = 2;
    $npc[] = 0;
    return "<a href=\"xy.php?uid={$wjid}&cmd={$cmid}&sid={$a1}\"><font color=blue>" . cs_h($text) . "</font></a>";
};

echo "<div style=\"line-height:24px;padding:6px 2px;\">";
echo "<div style=\"font-size:18px;font-weight:bold;color:#7a3b00;\">国家攻城</div>";
echo "<div style=\"color:#555;\">每周二至周六晚上开放；申请截止 20:25，战场开放 20:25-21:00。</div>";
echo "<div style=\"margin-top:4px;color:#666;font-size:12px;\">状态说明：<span style=\"color:#2d6b18;\">今日可申请</span>（20:25前）｜<span style=\"color:#c04a00;\">攻城进行中</span>（20:25-21:00）｜今日已结束（21:00后）｜今日不是攻城日（非周二至周六）</div>";

if ($msg !== '') {
    echo "<div style=\"margin:8px 0;padding:6px 8px;border:1px solid " . ($ok ? '#7bbf5a' : '#d98a8a') . ";background:" . ($ok ? '#f1fbeb' : '#fff2f2') . ";color:" . ($ok ? '#2d6b18' : '#a40000') . ";\">" . cs_h($msg) . "</div>";
}

if (!$me) {
    echo "<div style=\"margin-top:10px;color:#a40000;\">你尚未加入国家，无法参与攻城。请先到玄武大街【国家大使】建立或加入国家。</div>";
    echo "<div style=\"margin-top:8px;\">" . $back() . "</div>";
    echo "</div>";
    include("fhgame.php");
    return;
}

echo "<div style=\"margin-top:6px;\"><b>【" . cs_h($me['name']) . "】</b>　君主：一颗小子弹　你的职位：" . ($me['role'] === 'monarch' ? '君主' : ($me['role'] === 'vice' ? '副君主' : '国民')) . "</div>";
echo "<div style=\"color:#888;\">国家资源：银两 " . CountrySystem::fmtSilver($me['silver']) . "，宝石 " . (int)$me['gem'] . "，水晶 " . (int)$me['crystal'] . "，木头 " . (int)$me['wood'] . "，石头 " . (int)$me['stone'] . "，琉璃 " . (int)$me['glaze'] . "，国家声望 " . (int)$me['reputation'] . "</div>";

$cities = CountrySystem::warCities();
$apps = CountrySystem::warApplies();
$myApplied = array();
if ($me) {
    foreach ($apps as $a) {
        if ((int)$a['country_id'] === (int)$me['id']) {
            $myApplied[(int)$a['city_id']] = $a['side'];
        }
    }
}

echo "<div style=\"margin-top:12px;\"><b>五国城池占领情况</b></div>";
if (!$cities) {
    echo "<div style=\"color:#888;\">暂无城池数据。</div>";
}
foreach ($cities as $city) {
    $owner = $city['owner_name'] ? $city['owner_name'] : '尚未被占领';
    $st = CountrySystem::warStatus($city);
    $bg = $st === 'battle' ? '#fff6e8' : ($st === 'apply' ? '#f3fbef' : '#fafafa');
    echo "<div style=\"margin:8px 0;padding:8px;border-bottom:1px dashed #ddd;background:" . $bg . ";\">";
    echo "<b>" . cs_h($city['name']) . "</b>（" . CountrySystem::weekdayName((int)$city['weekday']) . "）　占领国：" . cs_h($owner);
    echo "<br/><span style=\"color:" . ($st === 'battle' ? '#c04a00' : ($st === 'apply' ? '#2d6b18' : '#888')) . ";\">" . cs_h(CountrySystem::warStatusText($city)) . "</span>";
    if ($st === 'battle') {
        foreach (CountrySystem::warSummary($city) as $__wline) {
            echo "<br/><span style=\"color:#555;font-size:12px;\">" . cs_h($__wline) . "</span>";
        }
    }

    if ($st === 'apply') {
        if ($me['role'] === 'monarch' || $me['role'] === 'vice') {
            if (isset($myApplied[(int)$city['id']])) {
                echo "<div style=\"margin-top:6px;color:#2d6b18;\">本周已提交申请（" . ($myApplied[(int)$city['id']] === 'attack' ? '攻城' : '协助守城') . "），等待 20:25 开战。</div>";
            } elseif ((int)$city['owner_country_id'] !== (int)$me['id']) {
                echo "<div style=\"margin-top:6px;\">" . $mk('申请攻城（5玄铁令）', 'war:attack:' . (int)$city['id']);
                if ((int)$city['owner_country_id'] > 0) {
                    echo "　" . $mk('申请协助守城（5玄铁令）', 'war:defend:' . (int)$city['id']);
                }
                echo "</div>";
            } else {
                echo "<div style=\"margin-top:6px;color:#2d6b18;\">本国为守城方，无需申请。</div>";
            }
        } else {
            echo "<div style=\"margin-top:6px;color:#888;\">只有君主或副君主可以提交攻城/守城申请。</div>";
        }
    } elseif ($st === 'battle') {
        if (CountrySystem::warCanEnter($wjid, $city)) {
            echo "<div style=\"margin-top:6px;\">" . $mk('进入攻城战场', 'warenter:' . (int)$city['id']) . "</div>";
        } elseif ((int)$city['owner_country_id'] === (int)$me['id']) {
            echo "<div style=\"margin-top:6px;color:#2d6b18;\">本国守城方，全体国民可进入战场。</div>";
        } else {
            echo "<div style=\"margin-top:6px;color:#888;\">本国未提交本周该城申请，无法进入战场。</div>";
        }
    }
    echo "</div>";
}

echo "<div style=\"margin-top:12px;\"><b>本周已提交申请</b></div>";
if (!$apps) {
    echo "<div style=\"color:#888;\">本周暂无申请。</div>";
}
foreach ($apps as $a) {
    echo "<div>【" . cs_h($a['city_name']) . "】" . cs_h($a['country_name']) . "　" . ($a['side'] === 'attack' ? '攻城' : '协助守城') . "</div>";
}

echo "<div style=\"margin-top:12px;\"><b>攻城/守城任务</b></div>";
$t = CountrySystem::taskInfo($wjid);
if (!$t) {
    echo "<div>今日尚未领取：击杀5次国家神兽，奖励300金豆。</div>";
    if (CountrySystem::myCountry($wjid)) echo "<div style=\"margin-top:4px;\">" . $mk('领取攻城/守城任务', 'claimtask') . "</div>";
} else {
    echo "<div>今日任务进度：" . (int)$t['progress'] . "/" . (int)$t['target'] . "　" . ((int)$t['claimed'] ? '奖励已领取' : '奖励未领取') . "</div>";
    if (!$t['claimed'] && (int)$t['progress'] >= (int)$t['target']) {
        echo "<div style=\"margin-top:4px;\">" . $mk('领取任务奖励（300金豆）', 'claimreward') . "</div>";
    }
}

if (CountrySystem::warRewardAvailable($wjid)) {
    echo "<div style=\"margin-top:10px;\">" . $mk('领取本周城战胜利奖励', 'warreward') . "</div>";
}

echo "<div style=\"margin-top:12px;color:#888;\">申请时间：攻城当日 20:25 前；战场开放：20:25-21:00；每次申请消耗玄铁令5个。</div>";
echo "<div style=\"color:#888;\">攻城顺序：先破【中门】，再破【大门】；两门皆破后才能击杀密室【守城神兽】。神兽掉落【国家权杖】，拾取者所属国暂为守方，持杖期间每秒城战积分+10，击杀敌对玩家每名+10。21:00 以积分最高国定城镇归属，胜利国君主可领取：城镇资源礼包x20、财气防具宝石召唤箱x20、金豆x2000。</div>";

if ($act === 'warenter' && $ok) {
    echo "<div style=\"margin-top:12px;\">" . $back('继续进入攻城战场') . "</div>";
} else {
    echo "<div style=\"margin-top:12px;\">" . $back() . "</div>";
}
echo "</div>";

include("fhgame.php");
?>
