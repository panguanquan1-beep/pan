<?php
require_once __DIR__ . '/../../lib/PlayerSqlCompat.php';

/**
 * 状态页：逐行按参考 203_a2_status/205_st 复刻；缺数据显示默认值，未开放功能链接到 746
 */
include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (page_lock()) {

    // 调用玩家信息及计算属性
    include("./ini/zt_ini.php");
    include("./wj/ztt.php");
    include("./ini/zt_ini.php");
    $wjxx = $iniFile->getCategory('玩家信息');
    include("wj/zfzt.php"); // 祝福加成数据

    // 门派转换 (保留计算，以防其他逻辑用到，但不再显示在ID后面)
    $menp = "无门派";
    if ($wjxx['门派'] == 1) $menp = "将军府";
    elseif ($wjxx['门派'] == 2) $menp = "龙宫";
    elseif ($wjxx['门派'] == 3) $menp = "月宫";
    elseif ($wjxx['门派'] == 4) $menp = "方寸山";
    elseif ($wjxx['门派'] == 5) $menp = "普陀山";

// ================= 界面输出 =================

include_once("./wp/item_view.php");
include_once("./wp/player_view.php");

$na = function ($t) {
    return iv_link($t, 746, 11);
};

$g = function ($a, $k, $d = '0') {
    return (isset($a[$k]) && $a[$k] !== '') ? $a[$k] : $d;
};

// ================= 如意VIP等级 =================

require_once(__DIR__ . "/../../lib/RuyiDb.php");

$vip = RuyiDb::getVipLevel($wjid);

$xb = ($wjxx['性别'] == 1)
    ? "男"
    : (($wjxx['性别'] == 2) ? "女" : "未知");

// 图片输出类
require_once(__DIR__ . "/../../lib/RefImg.php");

// ================= 官职 =================

$guanzhi = $g($wjxx, '官职', '');

$guanzhi_str = '';

if ($guanzhi !== '' && $guanzhi !== '无') {
    $guanzhi_str = "（" . iv_h($guanzhi) . "）";
}

// ================= VIP显示与昵称 =================
$vip_img = '';
$vip_text = '';
if ($vip > 0) {
    require_once(__DIR__ . "/../../lib/VipIcon.php");
    // 在 style 里面加上 margin-top: -5px; (负数值越大，图标越往上)；高清动图按 18px 显示
    $vip_img = '<img src="' . VipIcon::src($vip) . '" alt="VIP' . $vip . '" style="width:18px;height:18px;vertical-align:middle; margin-top: -5px;"/> ';
    
    // 顺便把下方间距调小一点，让图标和文字贴得更近
    $vip_text = '<div style="color: red; margin-top: 10px; margin-bottom: 0px;">vip用户</div>';
}
// 先输出顶部的红色文字
echo $vip_text; 

// 再输出图标和昵称
echo $vip_img
    . "昵称:"
    . iv_h($wjxx['玩家名字'])
    . "(" . $xb . ")"
    . $guanzhi_str
    . iv_link('修改', 329, 0)
    . "<br/>";
    // 显示玩家ID；已入营紧跟(阐教)/(截教)，无空格；未入营不加括号
$__idCamp = '';
if (!class_exists('FactionCamp', false)) {
    $__fc = __DIR__ . '/../../lib/FactionCamp.php';
    if (is_file($__fc)) require_once $__fc;
}
if (class_exists('FactionCamp', false)) {
    $__idCamp = FactionCamp::idCampSuffix(FactionCamp::campOf((int)$wjid));
}
echo "ID:" . (int)$wjid . $__idCamp . "<br/>";

// ================= 成就系统 =================

// 加载成就系统
require_once(__DIR__ . "/../../lib/AchieveDb.php");

    // 第一行：无需领取，达到条件自动显示的徽章
    require_once(__DIR__ . "/../../lib/ConditionalBadgeDb.php");

    $__cb = ConditionalBadgeDb::render(
        $wjid,
        $vip,
        (int)$g($wjxx, '等级', 0)
    );

    if ($__cb !== '') {
        echo $__cb . "<br/>";
    }

    // 第二行：需要领取的成就称号图片
    $__at = '';

    foreach (AchieveDb::titles($wjid) as $__d) {
        $__at .= RefImg::title($__d['img'], $__d['name']);
    }

    if ($__at !== '') {
        echo $__at . "<br/>";
    }
// ================= 后面的原有代码继续 =================

    // 关系行：(伴侣)师傅徒弟（复刻仅有配偶数据）
    if ($g($wjxx, '配偶名字', '') !== '') echo "(" . iv_h($wjxx['配偶名字']) . "的伴侣)<br/>";
    require_once(__DIR__ . "/../../lib/MenpaiGate.php");
    echo "头衔:" . MenpaiGate::touxian($wjxx['门派'], $wjxx['等级'], isset($wjxx['转职'])?$wjxx['转职']:0) . "<br/>";
    // 称号行（富豪系列在前）
    include("./ini/tx_ini.php");
    $titleNames = $iniFile->getCategory('头衔名字');
    $titleLevelMap = array();
    include("./sql/mysql.php");
    $levelResult = PlayerSqlCompat::query("SELECT txid,level FROM `txlevel" . intval($wjid) . "`", $conn);
    if ($levelResult) while ($levelRow = mysql_fetch_array($levelResult)) $titleLevelMap[intval($levelRow['txid'])] = intval($levelRow['level']);
    $fuhhaoIds = array(153, 1046, 152, 151);
    $tl = '';
    if (is_array($titleNames)) {
        foreach ($fuhhaoIds as $fid) {
            if (empty($titleNames[$fid]) || $titleNames[$fid] == "123") continue;
            $lv = isset($titleLevelMap[$fid]) ? $titleLevelMap[$fid] : 1;
            $tn = iv_h($titleNames[$fid]);
            $tl .= '[<font color="red">' . ($fid == 1046 ? "☆{$lv}级☆{$tn}☆" : "{$lv}级{$tn}") . '</font>]';
        }
        foreach ($titleNames as $tid => $tn) {
            if ((int)$tid <= 0 || empty($tn) || $tn == "123" || in_array((int)$tid, $fuhhaoIds)) continue;
            $tl .= "[" . iv_h($tn) . "]";
        }
    }
    require_once(__DIR__ . "/../../lib/TitleDb.php");
    $tl = TitleDb::line($wjid) . $tl; // 合并称号物品和原有头衔

    // 强制把“超级大富豪”对应的完整称号块移动到最前面。
    // 这样即使它来自 TitleDb 数据库称号，而不是 tx.ini，也能保证显示顺序。
    if (preg_match('/\[[^\]]*超级大富豪[^\]]*\]/u', $tl, $superTitleMatch)) {
        $superTitleBlock = $superTitleMatch[0];
        $superTitlePos = strpos($tl, $superTitleBlock);
        if ($superTitlePos !== false && $superTitlePos > 0) {
            $tl = $superTitleBlock
                . substr($tl, 0, $superTitlePos)
                . substr($tl, $superTitlePos + strlen($superTitleBlock));
        }
    }

    if ($tl !== '') echo $tl . "<br/>";
    echo "==================<br/>";
    echo "国家：" . ($g($wjxx, '帮派id') >= 1 ? iv_h($wjxx['帮派名字']) : '无') . "(" . iv_link('加成', 752, 'jiacheng') . ")<br/>";
    
    // 家居地址
    // 自己的房子
    $my_house = $g($wjxx, '住宅名字', '');
    if ($my_house !== '') {
        echo "家居住址：【" . iv_h($my_house) . "】<br/>";
    }
    // 配偶的房子
    $spouse_house = $g($wjxx, '配偶住宅名字', '');
    if ($spouse_house !== '') {
        echo "家居住址：【" . iv_h($spouse_house) . "】<br/>";
    }

    echo iv_link('祝福状态', 60) . "<br/>";
    require_once __DIR__ . '/../../lib/NpcBuy.php';
    NpcBuy::renderStatusLine($wjid);
    $__mpi = RefImg::menpai($wjxx['门派'], $wjxx['性别'], $wjid); if ($__mpi !== '') echo $__mpi . '<br/>';
    echo "等级:" . (int)$wjxx['等级'] . "<br/>";
    require_once __DIR__ . '/../../lib/PlayerDb.php';
    echo PlayerDb::get($wjid, 'shalu', '1') === '1' ? "杀戮:开/" . iv_link('关', 752, 'shalu') . "<br/>" : "杀戮:关/" . iv_link('开', 752, 'shalu') . "<br/>";
    echo "HP:" . $g($wjxx, '红') . "/" . $g($wjxx1, '血') . "<br/>";
    echo "MP:" . $g($wjxx, '蓝') . "/" . $g($wjxx1, '蓝') . "<br/>";
    
    $tot = ItemDb::equipTotals($wjid);
    if (!empty($GLOBALS['__ztt_item_ext'])) {
        // ztt.php 已把这些物品/装备扩展属性计入 $wjxx1，这里不再重复相加
        foreach (array('crit_rate', 'crit_dmg', 'dodge_rate', 'hit_rate', 'crit_resist', 'lifesteal', 'ind_atk', 'ind_def') as $__xk) $tot[$__xk] = 0;
    }
    
    // 融合引擎自带计算和物品属性计算（解决底层漏算的问题）
$vampire_total = (int)$g($wjxx1, '吸血') + (int)$tot['lifesteal'];
$crit_rate_total = (int)$g($wjxx1, '暴击') + (int)$tot['crit_rate'];
$dodge_total = (int)$g($wjxx1, '闪避') + (int)$tot['dodge_rate'];
$crit_resist_total = (int)$g($wjxx1, '抗暴') + (int)$tot['crit_resist'];
$hit_rate_total = (int)$g($wjxx1, '命中') + (int)$tot['hit_rate'];
$crit_dmg_total = (int)$g($wjxx1, '暴击伤害') + (int)$tot['crit_dmg'];

if ($vampire_total > 0) echo "吸血:+" . $vampire_total . "%<br/>";
if ($crit_rate_total > 0) echo "暴击率:+" . $crit_rate_total . "%<br/>";
if ($crit_dmg_total > 0) echo "暴击伤害:+" . $crit_dmg_total . "%<br/>";
if ($dodge_total > 0) echo "闪避率:+" . $dodge_total . "%<br/>";
if ($crit_resist_total > 0) echo "抗暴率:+" . $crit_resist_total . "%<br/>";
if ($hit_rate_total > 0) echo "命中率:+" . $hit_rate_total . "%<br/>";
    
    $__enh = ItemDb::enhanceTotals($wjid);
    echo "攻击:" . $g($wjxx1, '攻击') . "-" . $g($wjxx1, 'max攻击') . "(+" . (int)$__enh['atk'] . ")<br/>";
    echo "防御:" . $g($wjxx1, '防御') . "-" . $g($wjxx1, 'max防御') . "(+" . (int)$__enh['def'] . ")<br/>";
    echo "魔攻:" . $g($wjxx1, '魔攻') . "-" . $g($wjxx1, 'max魔攻') . "(+" . (int)$__enh['matk'] . ")<br/>";
    
    // 独立攻击、独立防御，大于0才显示
    if ((int)$g($wjxx1, '独立攻击') + (int)$tot['ind_atk'] > 0) echo "独立攻击:" . ((int)$g($wjxx1, '独立攻击') + (int)$tot['ind_atk']) . "<br/>";
    if ((int)$g($wjxx1, '独立防御') + (int)$tot['ind_def'] > 0) echo "独立防御:" . ((int)$g($wjxx1, '独立防御') + (int)$tot['ind_def']) . "<br/>";
    
    $ivEq = ItemDb::equipped($wjid);
    if (isset($ivEq[1])) {
        $w = $ivEq[1];
        echo "手持:" . ((int)$w['enhance_lv'] > 0 ? '+<font color="red">' . (int)$w['enhance_lv'] . '</font>' : '') . iv_name(array('name' => $w['name'], 'color' => $w['color']), false) . "<br/>";
    } else echo "手持:无<br/>";
    $lvl = (int)$wjxx['等级'];
    $need = ($lvl + 1) * ($lvl + 1) * ($lvl + 1) * ($lvl + 2) + 200;
    echo '<font color="#FF0000">EXP:' . fmt_silver($g($wjxx, '经验'), false) . '</font>点/<font color="#0000FF">' . fmt_silver($need, false) . '点</font><br/>';
    echo "攻击元素:冰+" . (int)$g($wjxx1, '冰攻') . "&nbsp;火+" . (int)$g($wjxx1, '火攻') . "&nbsp;雷+" . (int)$g($wjxx1, '雷攻') . "<br/>";
    echo "防御元素:冰+" . (int)$g($wjxx1, '冰防') . "&nbsp;火+" . (int)$g($wjxx1, '火防') . "&nbsp;雷+" . (int)$g($wjxx1, '雷防') . "<br/>";
    echo "说说:" . iv_h($g($wjxx, '说说', '无')) . $na('修改') . "<br/>";
    echo "收集灵魂:" . (int)$g($wjxx, '灵魂') . "<br/>";
    echo iv_link('技能', 12) . "&nbsp;|&nbsp;" . iv_link('装备', 709, 0) . "&nbsp;|&nbsp;" . iv_link('物品', 701, 0) . "&nbsp;|&nbsp;" . iv_link('成就', 688) . "<br/>";
    echo iv_link('金丹', 752, 'jindan') . "&nbsp;|&nbsp;" . iv_link('好友', 751, 0) . "&nbsp;|&nbsp;" . iv_link('声望', 56) . "&nbsp;|&nbsp;" . iv_link('命石', 752, 'mingshi') . "<br/>";
    echo "------------------------------<br/>共同创造精彩游戏<br/>------------------------------<br/>";
    include_once("./wj/battle_return.php");
    echo br_iv_link('0') . "<br/>";

    page_unlock();
}
?>