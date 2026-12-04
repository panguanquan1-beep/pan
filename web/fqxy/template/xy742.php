<?php
// 他人信息页（参考账号2 257）。npc = 玩家ID 或 玩家ID_s(互动占位)
include_once("./wp/player_view.php");
$pp = explode('_', (string)$npcc);
$oid = (int)$pp[0];
$p = pv_info($oid);
if (!$p) { echo "该玩家不存在！<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>"; return; }
if (!xy_player_is_online($oid)) { echo '<font color=black>ID:' . (int)$oid . ' ' . iv_h($p['玩家名字']) . '（离线）</font><br/>' . iv_link('返回游戏', 2, 0, '', '0') . '<br/>'; return; }
$s = $p['_stat'];
$xb = ((int)$p['性别'] == 1) ? '男' : (((int)$p['性别'] == 2) ? '女' : '未知');
$g = function ($k, $d = '') use ($p) { return (isset($p[$k]) && $p[$k] !== '') ? $p[$k] : $d; };
// 可用功能直接接入现有页面，不再跳转到无关的 746 占位页面。
// ID 后面括号改为所属阵营（阐教/截教），未入营不加括号；头衔行仍用门派。
$__ying = \Hxxy\Module\Faction\CampStore::kai()->duYing((int)$oid);
$__idCamp = ($__ying === '阐教' || $__ying === '截教') ? '(' . $__ying . ')' : '';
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
$vip = RuyiDb::getVipLevel($oid);
// 逐行对照参考 257_a2_player1 / 310_zl_player
if (!empty($__partyInviteTip)) {
    echo '<font color=red>' . $__partyInviteTip . '</font><br/>';
}
echo "ID:" . $oid;
if ($__idCamp !== '') echo '<font color="red">' . $__idCamp . '</font>';
echo iv_link('【查看装备】', 743, $oid) . "<br/>";
if (!class_exists('RefImg', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RefImg');
}
// 显示如意VIP图标
$vip_img = '';
if ($vip > 0) {
    if (!class_exists('VipIcon', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('VipIcon');
}
    $vip_img = VipIcon::tag($vip) . ' ';
}
echo $vip_img . "昵称:" . iv_h($p['玩家名字']) . "(" . $xb . ")头衔:" . \Hxxy\Module\Menpai\Gate::touxian((int)$p['门派'], (int)$p['等级'], isset($p['转职'])?(int)$p['转职']:0) . "（" . iv_h($g('官职', '无')) . "）<br/>";
// 他人查看资料时，也显示该玩家符合条件的自动徽章
if (!class_exists('ConditionalBadgeDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('ConditionalBadgeDb');
}

$__cb = ConditionalBadgeDb::render(
    $oid,
    $vip,
    (int)$p['等级']
);

if ($__cb !== '') {
    echo $__cb . "<br/>";
}
class_exists('AchieveDb');
$__at = ''; foreach (AchieveDb::titles($oid) as $__d) $__at .= RefImg::title($__d['img'], $__d['name']);
if ($__at !== '') echo $__at . "<br/>";
$__gjName = ($g('帮派名字') !== '' && (int)$g('帮派id', 0) >= 1) ? $p['帮派名字'] : '';
$__gjLv = 0;
if ($__gjName !== '' && (int)$g('帮派id', 0) >= 1) {
    require_once __DIR__ . '/../../lib/ItemDb.php';
    $__gjSt = ItemDb::conn()->prepare('SELECT bpdj,bpmz FROM all_bp WHERE bpid=? LIMIT 1');
    if ($__gjSt) {
        $__gjId = (int)$p['帮派id'];
        $__gjSt->bind_param('i', $__gjId);
        $__gjSt->execute();
        $__gjRes = $__gjSt->get_result();
        $__gjRow = $__gjRes ? $__gjRes->fetch_assoc() : null;
        $__gjSt->close();
        if ($__gjRow) {
            $__gjLv = (int)$__gjRow['bpdj'];
            if (!empty($__gjRow['bpmz'])) $__gjName = $__gjRow['bpmz'];
        }
    }
}
echo "国家：" . ($__gjName !== '' ? iv_h($__gjName) . ($__gjLv > 0 ? '(' . $__gjLv . '级)' : '') : '无') . "<br/>";
if (!class_exists('TitleDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('TitleDb');
}
$__tl = TitleDb::line($oid); if ($__tl !== '') echo $__tl . "<br/>"; // 参考 257：国家行之后
echo "================<br/>";
if ($g('配偶名字') !== '') echo iv_h($p['配偶名字']) . "的伴侣<br/>";
$__sfIni = new iniFile('ache/' . $oid . '/zt.ini');
$__sf = $__sfIni->getItem('玩家信息', '师傅名字');
$__td = $__sfIni->getItem('玩家信息', '徒弟名字');
if ($__sf !== null && $__sf !== '' && $__sf !== '无') echo "师傅：" . iv_h($__sf) . "<br/>";
if ($__td !== null && $__td !== '' && $__td !== '无') echo "徒弟：" . iv_h($__td) . "<br/>";
$__mpi = RefImg::menpai($p['门派'], $p['性别'], $oid); if ($__mpi !== '') echo $__mpi . '<br/>';
echo "等级:" . (int)$p['等级'] . "级<br/>";
$eq = ItemDb::equipped($oid);
echo "徽章：" . (isset($eq[11]) ? iv_name(array('name' => $eq[11]['name'], 'color' => $eq[11]['color']), false) . (!empty($eq[11]['grade_text']) ? '(' . iv_h($eq[11]['grade_text']) . ')' : '') : '无') . "<br/>";
$v = function ($k) use ($s) { return isset($s[$k]) ? (int)$s[$k] : 0; };
echo "体力:" . $v('血') . "/" . $v('血') . "<br/>";
echo "内力:" . $v('蓝') . "/" . $v('蓝') . "<br/>";
echo "攻击:" . $v('攻击') . "-" . $v('max攻击') . "(+0)<br/>";
echo "防御:" . $v('防御') . "-" . $v('max防御') . "(+0)<br/>";
echo "魔攻:" . $v('魔攻') . "-" . $v('max魔攻') . "(+0)<br/>";
$t = ItemDb::equipTotals($oid);
echo "独立攻击:" . (int)$t['ind_atk'] . "<br/>独立防御:" . (int)$t['ind_def'] . "<br/>";
echo "攻击元素冰+" . $v('冰攻') . "&nbsp;火+" . $v('火攻') . "&nbsp;雷+" . $v('雷攻') . "&nbsp;<br/>";
echo "防御元素冰+" . $v('冰防') . "&nbsp;火+" . $v('火防') . "&nbsp;雷+" . $v('雷防') . "<br/>";
class_exists('AchieveDb');
echo "精炼等级：" . AchieveDb::campRefineSquares($oid) . "<br/>";
// 与旧版玩家资料页保持相同的赠送对象记录，供 537/538 页面使用。
$__postWjid = $wjid;
include("./ini/post_ini.php");
$iniFile->updItem('赠送人ID', array('初始' => $oid));
$iniFile->updItem('赠送人', array('初始' => $p['玩家名字']));
$wjid = $__postWjid;

echo iv_link('发送信息', 97, $oid, '&&from=742') . "|" . iv_link('个人摊位', 745, $oid) . "|" . iv_link('发起PK', 522, $oid, '&&from=742') . "<br/>";
echo iv_link('加为好友', 100, $oid, '&&from=742') . "|" . iv_link('加入黑名单', 104, $oid, '&&from=742') . "<br/>";
echo iv_link('赠银', 537, $oid, '&&from=742') . "|" . iv_link('赠送物品(v3开放)', 812, 0, '&&from=742') . "<br/>";
echo iv_link('刷新', 742, $oid) . "<br/>";
$__fightPages = array(10, 12, 15, 16, 248, 249, 348, 389, 522);
$__oidIniFile = 'ache/' . $oid . '/user.ini';
if (class_exists('DbIniStore', false) ? DbIniStore::isFile($__oidIniFile) : is_file($__oidIniFile)) {
    $__oidUser = new iniFile($__oidIniFile);
    $__oidPage = (int)$__oidUser->getItem('最后页面id', '页面id');
    if (in_array($__oidPage, $__fightPages, true)) echo "正在战斗<br/>";
}
$__cwFollow = array();
if (class_exists('ItemDb', false)) {
    $__cwDb = ItemDb::conn();
    if ($__cwDb) {
        $__cwSt = $__cwDb->prepare('SELECT cwmz FROM xy_player_cw WHERE wjid=? AND cwcz=2');
        if ($__cwSt) {
            $__cwSt->bind_param('i', $oid);
            $__cwSt->execute();
            $__cwRes = $__cwSt->get_result();
            if ($__cwRes) {
                while ($__cwRow = $__cwRes->fetch_assoc()) {
                    if (!empty($__cwRow['cwmz'])) $__cwFollow[] = $__cwRow['cwmz'];
                }
            }
            $__cwSt->close();
        }
    }
}
if (!$__cwFollow) {
    $__cwIniPath = 'ache/' . $oid . '/cw.ini';
    $__cwIniOk = class_exists('DbIniStore', false) ? DbIniStore::isFile($__cwIniPath) : is_file($__cwIniPath);
    if ($__cwIniOk) {
        $__cwIni = new iniFile($__cwIniPath);
        $__cwNames = $__cwIni->getCategory('宠物名字');
        $__cwState = $__cwIni->getCategory('宠物出战状态');
        if (is_array($__cwState) && is_array($__cwNames)) {
            foreach ($__cwState as $__cwK => $__cwV) {
                if ($__cwK === '初始') continue;
                if ((string)$__cwV === '2' && !empty($__cwNames[$__cwK])) $__cwFollow[] = $__cwNames[$__cwK];
            }
        }
    }
}
if ($__cwFollow) {
    $__cwNum = array(1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五', 6 => '六', 7 => '七', 8 => '八', 9 => '九', 10 => '十');
    $__cwN = count($__cwFollow);
    $__cwWord = isset($__cwNum[$__cwN]) ? $__cwNum[$__cwN] : (string)$__cwN;
    $__cwShow = array();
    foreach ($__cwFollow as $__cwNm) $__cwShow[] = '『' . $__cwNm . '』';
    echo $__cwWord . '只*' . implode('、', $__cwShow) . "跟在ta的身后,甚是威风~~<br/>";
}
echo iv_link('邀请Ta组队吧~~！', 98, $oid, '&&from=742') . "<br/>";
echo "追踪玩家（暂未开放）|强制关PK（暂未开放）<br/>";
echo "================<br/>";
echo "Ta已收到" . (int)$g('鲜花', 0) . "朵鲜花，魅力非凡<br/>";
echo "Ta的魅力值" . (int)$g('魅力', 0) . "<br/>";
echo "砸鸡蛋（暂未开放）|送白玫瑰（暂未开放）|送粉玫瑰（暂未开放）|送红玫瑰（暂未开放）|送蓝玫瑰（暂未开放）<br/>";
echo "【娱乐互动】向TA发起21点邀请（暂未开放）<br/>";
if (!class_exists('PlayerBless', false)) {
    if (!class_exists('PlayerBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('PlayerBless');
}
}
echo PlayerBless::renderProfileLines($oid, $p['玩家名字']);
foreach (array('火', '冰', '雷') as $d) echo "ta已经召唤0条{$d}神龙对他进行加持~<br/>";
echo "=====================<br/><br/>";
// 第一个按钮返回进入本页之前的页面（任务/好友/附近/聊天等），第二个仍回场景。
// 从装备/摊位/私聊/PK 等子页再回到 742 时，沿用第一次进入资料页时记下的来源。
$__userIni = new iniFile('ache/' . $wjid . '/user.ini');
$__prevPage = (int)$__userIni->getItem('最后页面id', '页面id');
$__prevNpc = $__userIni->getItem('最后页面id', '上次npcid');
if ($__prevNpc === null || $__prevNpc === '') {
    $__prevNpc = 0;
}
$__skipBack = array(97, 98, 100, 104, 522, 537, 742, 743, 744, 745, 812, 830);
if ($__prevPage > 0 && !in_array($__prevPage, $__skipBack, true)) {
    $__userIni->updItem('查看玩家返回', array('页面id' => $__prevPage, 'npcid' => $__prevNpc));
}
$__backPage = (int)$__userIni->getItem('查看玩家返回', '页面id');
$__backNpc = $__userIni->getItem('查看玩家返回', 'npcid');
if ($__backPage <= 0 || $__backPage == 742) {
    $__backPage = 2;
    $__backNpc = 0;
}
echo iv_link('返回上一页', $__backPage, $__backNpc, '', '0') . "<br/>" . iv_link('返回游戏', 2, 0, '', '0') . "<br/>";
