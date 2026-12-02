<?php
include_once("./core/page_bootstrap.php");
// 主页菜单的静态/简易页面（按参考 pages/047~139 排版）。npc = 页面键
include_once("./wp/item_view.php");
include_once(__DIR__ . "/xy750_gongneng.php");
include_once("./wp/player_view.php");
require_once __DIR__ . '/../../lib/QuestDb.php';
require_once __DIR__ . '/../../lib/QuestTravel.php';
$pp = explode('_', (string)$npcc, 2);
$key = $pp[0]; $arg = isset($pp[1]) ? $pp[1] : '';
$na = function ($t) use ($key) { return iv_link($t, 746, '750_' . $key); };
$back = iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
$backScene = $back . iv_link('返回场景', 2, 0) . "<br/>";
$eq = "=====================<br/>";

// 任务说明里的 <br/> 需要当成换行输出，不能再被转义成原文。
$qh = function ($s) use ($wjid) {
    $nm = '';
    $info = pv_info($wjid);
    if ($info && isset($info['玩家名字'])) $nm = $info['玩家名字'];
    return str_replace(array('&lt;br/&gt;', '&lt;br&gt;', '&lt;br /&gt;'), '<br/>', iv_h(QuestDb::sub($s, $nm)));
};


// 功能子页用完整 npc 键（含下划线），避免被 explode("_", 2) 拆开
$__gn = (string)$npcc;
$__gnDone = false;
if ($__gn === 'gongneng') { gn_page_gongneng(); $__gnDone = true; }
elseif ($__gn === 'cunshu') { gn_page_cunshu(); $__gnDone = true; }
elseif ($__gn === 'xianshi') { gn_page_xianshi(); $__gnDone = true; }
elseif ($__gn === 'xs_set') { gn_do_xs_set(); $__gnDone = true; }
elseif ($__gn === 'chat_off') { gn_do_chat(0); $__gnDone = true; }
elseif ($__gn === 'chat_on') { gn_do_chat(1); $__gnDone = true; }
elseif ($__gn === 'gift_off') { gn_do_gift(0); $__gnDone = true; }
elseif ($__gn === 'gift_on') { gn_do_gift(1); $__gnDone = true; }
elseif ($__gn === 'phone') { gn_page_phone(); $__gnDone = true; }
elseif ($__gn === 'phone_set') { gn_do_phone(); $__gnDone = true; }
elseif ($__gn === 'qkl') { gn_page_qkl(); $__gnDone = true; }
elseif ($__gn === 'qkl_set') { gn_do_qkl_set(); $__gnDone = true; }
elseif ($__gn === 'qkl_v') { if (isset($_POST['qklpass']) || (isset($_POST['submit']) && isset($_POST['qklpass']))) gn_do_verify(); else gn_page_verify(); $__gnDone = true; }
elseif ($__gn === 'logout') { gn_do_logout(); $__gnDone = true; }
elseif ($__gn === 'heiming') { gn_page_heiming(); $__gnDone = true; }
elseif (strpos($__gn, 'xs_on_') === 0) { gn_do_xs_flag(substr($__gn, 6), 1); $__gnDone = true; }
elseif (strpos($__gn, 'xs_off_') === 0) { gn_do_xs_flag(substr($__gn, 7), 0); $__gnDone = true; }
elseif (strpos($__gn, 'hm_del_') === 0) { gn_do_hm_del((int)substr($__gn, 7)); $__gnDone = true; }
if ($__gnDone) {
    // already rendered
} else
switch ($key) {
case 'weijie': // 047 未接：可接任务（点开即接，参考 142）
    $lv = (int)pv_info($wjid)['等级'];
    QuestDb::ensureCurrentMainline($wjid, $lv);
    $kind = isset(QuestDb::$KINDS[(int)$arg - 1]) && $arg !== '' ? QuestDb::$KINDS[(int)$arg - 1] : '';
    echo "当前的可接任务有：<br/>" . $eq;
    $list = QuestDb::available($wjid, $lv, $kind);
    foreach ($list as $k => $q) {
        $qk = isset($q['kind']) ? $q['kind'] : '';
        if ($qk === '主线' || $qk === '关键') continue; // 主线未接始终显示
        if ($q['tag'] !== '' && !(int)$q['in_menu']) unset($list[$k]); // 参考服：渔村支线只在 NPC 处出现
    }
    $__qline = function ($q) {
        return ((int)$q['in_menu'] && $q['tag'] !== '' && $q['kind'] !== '主线' && $q['kind'] !== '关键')
            ? iv_link('（' . iv_h($q['tag']) . '）' . iv_h($q['name']), 750, 'mq_' . $q['id']) . "<br/>"
            : ((int)$q['giver_npc'] > 0
                ? iv_h(QuestDb::title($q)) . "(前往" . iv_h(QuestDb::npcName($q['giver_npc'])) . "处接取)<br/>"
                : iv_link(iv_h(QuestDb::title($q)), 750, 'qd_' . $q['id']) . "<br/>");
    };
    foreach ($list as $q) echo $__qline($q);
    if (!$list) echo "暂无可接任务<br/>";
    echo $eq;
    $tabs = array(); foreach (QuestDb::$KINDS as $i => $k) $tabs[] = $kind === $k ? $k : iv_link($k, 750, 'weijie_' . ($i + 1));
    echo implode('|', $tabs) . "<br/>" . $eq;
    echo iv_link('【查看已接任务】', 750, 'renwu') . "<br/>" . $eq . $backScene;
    break;
case 'mq': // 参考服 未接任务菜单：起始NPC/所在地点/{继续}
    $q = QuestDb::def($arg);
    if (!$q || !(int)$q['in_menu']) { echo "没有这个任务<br/>"; } else {
        echo "任务起始NPC:" . iv_h(QuestDb::npcName($q['giver_npc'])) . "<br/>所在地点:" . iv_h($q['menu_loc']) . "<br/>" . iv_link('继续', 750, 'mg_' . $q['id']) . "<br/>";
    }
    echo $back;
    break;
case 'mg':
    $q = QuestDb::def($arg);
    if ($q && (int)$q['in_menu'] && $q['menu_goto'] !== '') {
        $g = explode(',', $q['menu_goto']);
        $uf = new iniFile('ache/' . $wjid . '/user.ini'); $uf->updItem('地图坐标', array('x' => (int)$g[0], 'y' => (int)$g[1]));
        include("./template/xy002.php"); include("./ini/jsini.php"); return; // 勿 exit，否则超链接值无法落库
    }
    echo "没有这个任务<br/>" . $back;
    break;
case 'qd': // 142 任务对话（点开即接）
    $q = QuestDb::def($arg);
    if ($q && (int)$q['giver_npc'] > 0) $q = null; // NPC 任务只能在 NPC 处接
    if ($q && page_lock()) {
        $__jie = \Hxxy\Module\Quest\QuestService::kai()->jie((int) $wjid, (int) $q['id'], false);
        if ($__jie->ma === 'zhen') echo "你还没有加入阵营！" . iv_link('加入阵营', 760, 0) . "<br/>";
        elseif ($__jie->ma === 'man' || $__jie->ma === 'mang') echo $__jie->html;
        page_unlock();
    }
    if (!$q) { echo "没有这个任务<br/>"; } else {
        echo "【" . iv_h($q['name']) . "】<br/>" . $qh($q['descr']) . "<br/>";
        $s = QuestDb::state($wjid, $q['id']);
        if ($s && $s['state'] === 'active') echo "（已接受，可在" . iv_link('任务', 750, 'rw_' . $q['id']) . "中查看进度）<br/>";
    }
    echo iv_link('返回上一级', 750, 'weijie') . "<br/>" . $back;
    break;
case 'renwu': // 191 我的任务：主线已接放在最前，点进去看当前进度和详情
    $lv = (int)pv_info($wjid)['等级'];
    QuestDb::ensureCurrentMainline($wjid, $lv);
    $mainOn = QuestDb::activeByKind($wjid, '主线');
    $mainOff = QuestDb::availableMainline($wjid, $lv);
    echo "[我的任务]<br/>";
    echo "【已接主线】<br/>";
    // mainline-level-gate：下一环只差等级（如 患难之交 需 35 级）时，官方仍把它列在已接主线里，详情是上一环的「下一步需要N级进行」
    $mainGate = $mainOn ? array() : QuestDb::gatedMainline($wjid, $lv);
    if ($mainOn) {
        foreach ($mainOn as $i => $q) echo iv_link(($i + 1) . '.' . iv_h(QuestDb::progressLabel($q)), 750, 'rw_' . $q['id']) . "<br/>";
    } elseif ($mainGate) {
        foreach ($mainGate as $i => $q) {
            $__gp = QuestDb::gatePrev($wjid, $q);
            $__gl = QuestDb::title($q);
            $__go = $__gp ? QuestDb::objective($__gp) : '';
            if ($__go !== '') $__gl .= ' 【' . $__go . '】';
            echo iv_link(($i + 1) . '.' . iv_h($__gl), 750, 'rg_' . $q['id']) . "<br/>";
        }
    } else {
        echo "暂无已接主线<br/>";
    }
    echo "【未接主线】<br/>";
    if ($mainOff) {
        foreach ($mainOff as $q) {
            echo ((int)$q['giver_npc'] > 0
                ? iv_h(QuestDb::title($q)) . "(前往" . iv_h(QuestDb::npcName($q['giver_npc'])) . "处接取)<br/>"
                : iv_link(iv_h(QuestDb::title($q)), 750, 'qd_' . $q['id']) . "<br/>");
        }
    } else {
        echo "暂无未接主线<br/>";
    }
    echo "----------<br/>";
    $all = QuestDb::active($wjid);
    $other = array();
    foreach ($all as $q) {
        $k = isset($q['kind']) ? $q['kind'] : '';
        if ($k !== '主线' && $k !== '关键') $other[] = $q;
    }
    $pg = max(0, (int)$arg); $per = 20;
    if ($other) {
        echo "【其他已接】<br/>";
        foreach (array_slice($other, $pg * $per, $per) as $i => $q) echo iv_link(($pg * $per + $i + 1) . '.' . iv_h(QuestDb::title($q)), 750, 'rw_' . $q['id']) . "<br/>";
        $nav = array();
        if ($pg > 0) $nav[] = iv_link('上.页', 750, 'renwu_' . ($pg - 1));
        if (count($other) > ($pg + 1) * $per) $nav[] = iv_link('下.页', 750, 'renwu_' . ($pg + 1));
        if ($nav) echo implode(' ', $nav) . "<br/>";
    }
    echo "----------<br/>" . $back;
    break;
case 'rg': // mainline-level-gate：等级未到的主线下一环详情（只读，不接任务）
    $lv = (int)pv_info($wjid)['等级'];
    $q = null;
    foreach (QuestDb::gatedMainline($wjid, $lv) as $__g) if ((int)$__g['id'] === (int)$arg) $q = $__g;
    echo "[我的任务]<br/>";
    if (!$q) { echo "没有这个任务<br/>"; } else {
        $__gp = QuestDb::gatePrev($wjid, $q);
        echo iv_h(QuestDb::title($q)) . "<br/>" . ($q['area'] !== '' ? iv_h($q['area']) . "<br/>" : '');
        if ($__gp) echo $qh($__gp['descr']) . "<br/>";
        echo "<font color=red>系统：[主线]" . iv_h(QuestDb::gateHint($q)) . "</font><br/>";
    }
    echo iv_link('返回任务列表', 750, 'renwu') . "<br/>----------<br/>" . $back;
    break;
case 'rw': // 192 任务详情
case 'wc': // 完成任务领奖
    $q = QuestDb::def($arg);
    echo "[我的任务]<br/>";
    if ($key === 'wc' && $q && (int)$q['giver_npc'] > 0) $q = null; // NPC 任务在 NPC 处交
    if ($key === 'wc' && $q && page_lock()) {
        $r = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $q['id']); page_unlock();
        echo $r->yeMian((string) $q['name']);
        echo iv_link('返回任务列表', 750, 'renwu') . "<br/>----------<br/>" . $back;
        break;
    }
    $s = $q ? QuestDb::state($wjid, $q['id']) : null;
    if (!$q || !$s || $s['state'] !== 'active') { echo "没有这个任务<br/>"; } else {
        $n = QuestDb::progress($wjid, $q);
        if ($q['kind'] === '转职') { // 转职详情走对应阶段机
            require_once __DIR__ . '/../../lib/Zhuanzhi79.php';
            if ((int)$q['id'] === (int)Zhuanzhi79::QID) {
                echo iv_h(QuestDb::title($q)) . "<br/>" . Zhuanzhi79::detail($wjid);
            } else {
                require_once __DIR__ . '/../../lib/Zhuanzhi39.php';
                echo iv_h(QuestDb::title($q)) . "<br/>" . Zhuanzhi39::detail($wjid);
            }
        } else {
        echo iv_h(QuestDb::title($q)) . "<br/>" . ($q['area'] !== '' ? iv_h($q['area']) . "<br/>" : '') . $qh($q['descr']) . "<br/>";
        require_once __DIR__ . '/../../lib/FeatQuest.php';
        if (FeatQuest::isMulti($q)) echo iv_h(FeatQuest::progressText($wjid, $q)) . "<br/>";
        elseif (!in_array($q['goal_type'], array('none', 'skill'))) echo iv_h(QuestDb::goalName($q)) . "x" . (int)$q['goal_qty'] . ",已完成x" . $n . ";<br/>";
        if ($q['tag'] !== '') {} elseif ((int)$q['giver_npc'] > 0) echo ($n >= (int)$q['goal_qty'] ? "任务已完成，" : "") . "前往" . iv_h(QuestDb::npcName(QuestDb::turnInNpc($q))) . "处交任务<br/>";
        elseif ($n >= (int)$q['goal_qty']) echo iv_link('完成任务', 750, 'wc_' . $q['id']) . "<br/>";
        // 任务详情页也提供同一付费前往入口，方便不在发布NPC场景时使用。
        if ($n < (int)$q['goal_qty'] && ($__qt = QuestTravel::get($q)) !== null) {
            echo iv_link('快速进行任务(' . $__qt['fee'] . '两)', 313, 'q_' . (int)$q['id']) . "<br/>";
        }
        }
    }
    echo iv_link('返回任务列表', 750, 'renwu') . "<br/>----------<br/>" . $back;
    break;
case 'nq': // NPC 处接任务
case 'nj': // NPC 处交任务
    $ap = explode('_', $arg); $q = QuestDb::def($ap[0]); $nid = isset($ap[1]) ? (int)$ap[1] : 0;
    $pos = explode(',', pv_pos($wjid) . ',');
    $here = $q && $nid && QuestDb::npcHere($nid, (int)$pos[0], (int)$pos[1]);
    echo "<font color=red>" . iv_h(QuestDb::npcName($nid)) . "</font><br/>";
    if (!$here) { echo "这里没有这个任务<br/>"; }
    elseif ($key === 'nq') {
        if ((int)$q['giver_npc'] === $nid && page_lock()) {
            $__jie = \Hxxy\Module\Quest\QuestService::kai()->jie((int) $wjid, (int) $q['id'], false);
            if ($__jie->ma === 'man' || $__jie->ma === 'mang' || $__jie->ma === 'zhen') echo $__jie->html;
            page_unlock();
        }
        $s = QuestDb::state($wjid, $q['id']);
        echo "【" . iv_h($q['name']) . "】<br/>" . $qh($q['descr']) . "<br/>";
        echo ($s && $s['state'] === 'active') ? "（已接受，可在" . iv_link('任务', 750, 'rw_' . $q['id']) . "中查看进度）<br/>" : "你现在还不能接这个任务<br/>";
    } else {
        $r = false;
        if (QuestDb::turnInNpc($q) === $nid && page_lock()) { $r = \Hxxy\Module\Quest\QuestService::kai()->jiao((int) $wjid, (int) $q['id']); page_unlock(); }
        echo $r === false ? "任务尚未完成！<br/>" : $r->yeMian((string) $q['name']);
        if ($r !== false && $q['next_id'] && ($nq = QuestDb::def($q['next_id'])) && (int)$nq['giver_npc'] === $nid) echo iv_link(iv_h(QuestDb::title($nq)) . '(可接)', 750, 'nq_' . $nq['id'] . '_' . $nid) . "<br/>";
    }
    echo "----------<br/>" . $backScene;
    break;
case 'gongneng': // 065 功能（对照参考服，去掉阵营|成就）
    gn_page_gongneng();
    break;
case 'cunshu':
    gn_page_cunshu();
    break;
case 'xianshi':
    gn_page_xianshi();
    break;
case 'phone':
    gn_page_phone();
    break;
case 'qkl':
    gn_page_qkl();
    break;
case 'logout':
    gn_do_logout();
    break;
case 'heiming':
    gn_page_heiming();
    break;

case 'xiulian': // 067 修炼
    echo "这里可以进行角色修炼<br/>";
    foreach (array('修炼金丹', '修炼道行', '修炼如意精灵', '修炼金刚之力', '修炼佛印之力', '修炼玄武之力', '修炼心法-重伤') as $t) echo $na("【{$t}】") . "<br/>";
    echo "【修炼超级金丹】(160级以上开放)<br/>" . $eq . $backScene;
    break;
case 'yule': // 073 娱乐
    echo "★★★西游娱乐大厅★★★<br/>===============<br/>☆大富翁转盘☆<br/>";
    foreach (array('一', '二', '三') as $n) echo "第{$n}个号码&gt;&gt;&gt;A&lt;&lt;&lt;<br/>";
    echo $na('☆大富翁说明☆') . "<br/>---------------<br/>很遗憾你这次没有中奖<br/>------------------<br/>" . $na('输入下注金额') . "<br/>(今日转动次数:0/300)<br/>==============<br/>";
    echo "〖金豆〗猜真假<br/>你可以金豆选择放在你的左/右手，如果别人猜中了〖金豆〗归他，反之别人会将输给你同样多数量的〖金豆〗！<br/>";
    echo $na('放〖金豆〗到左手') . "|" . $na('放〖金豆〗到右手') . "<br/>============<br/>" . $na('打地鼠（消耗【游乐券】x1）') . "<br/>============<br/>" . $backScene;
    break;
case 'gonglve': // 075 攻略
    echo "在这里可以学习一些游戏攻略，方便更好的在西游行走！<br/>";
    echo $na('【等级升级篇】再梦西游快速升级攻略！') . "<br/>" . iv_link('【武器装备篇】再梦西游武器装备宝典！', 406, 0) . "<br/>";
    echo $na('【法宝坐骑篇】再梦西游法宝坐骑指南！') . "<br/>" . $na('【婚饰徽章篇】再梦西游婚饰徽章指引！') . "<br/>" . $na('【门派转职篇】再梦西游门派转职详解！') . "<br/>";
    echo "==========================<br/>" . $backScene;
    break;
case 'tianfu': // 077 天赋
    echo "西游天赋，可以大幅提升你！<br/>你当前有共0天赋点" . $na('修炼') . "已分配0天赋点" . $na('重置') . "<br/>";
    echo "武功|" . $na('法术') . "|" . $na('奇门') . "<br/>";
    foreach (array('神龙护体', '兵器精通', '金甲战神', '法师克星', '拼命三郎', '嗜血', '坚韧') as $t) echo "{$t}（未学习）<br/>";
    echo "=========<br/>" . $backScene;
    break;
case 'baobao': // 139 宝宝
    echo "[宝宝]<br/>这里可以查看你的宝宝。<br/>你当前还没有宝宝。<br/>============<br/>" . $backScene;
    break;
case 'seen': // 134 你看到
    $me = pv_pos($wjid);
    echo "你周围的玩家有：<br/>";
    $n = 0;
    require_once __DIR__ . '/../../lib/RuyiDb.php';
    foreach (pv_all_ids() as $id) {
        if ($id == $wjid || !xy_player_is_online($id) || pv_pos($id) !== $me) continue;
        $p = pv_info($id); if (!$p) continue;
        $vip = (int)RuyiDb::getVipLevel($id);
        $img = '';
        if ($vip > 0) {
            $img = '<img src="' . RuyiDb::vipImg($vip) . '" alt="VIP' . $vip . '" style="width:18px;height:18px;vertical-align:middle;"/>';
        }
        echo $img . iv_link((++$n) . '.' . iv_h($p['玩家名字']), 742, $id) . "<br/>";
    }
    if (!$n) echo "暂无其他玩家<br/>";
    echo $back;
    break;
case 'map': // 127 查看地图
    $pos = explode(',', pv_pos($wjid));
    require_once __DIR__ . '/../../lib/MapStore.php';
    $loc = MapStore::loc((int)$pos[0], (int)$pos[1]);
    if (!$loc) $loc = array('name' => '未知地点');
    require_once __DIR__ . '/../../lib/RefImg.php';
    $mm = RefImg::minimap(preg_replace('/\(危\)/u', '', strip_tags($loc['name']))); // 参考 971：小地图独占首行
    if ($mm !== '') echo $mm . "<br/>";
    echo iv_h($loc['name']) . "<br/>当前位置:(" . (int)$pos[0] . "，" . (int)$pos[1] . ")<br/>";
    $near = array();
    if (!empty($loc['exits'])) foreach ($loc['exits'] as $e) if (!empty($e['name'])) $near[] = iv_h($e['name']) . "（" . (int)$pos[0] . "," . (isset($e['dty']) ? (int)$e['dty'] : 0) . "）";
    echo "区域坐标:" . ($near ? implode('、', $near) : '无') . "<br/>==============<br/>" . $backScene;
    break;
default:
    echo "该功能暂未开放<br/>" . $back;
}
