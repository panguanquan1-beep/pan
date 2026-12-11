<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

/**
 * NPC 对话分发
 *
 * 1. 若 data/dialogue.php 中有该 ID → 用数据渲染（编辑器添加的简易 NPC）
 * 2. 否则回退到原 npc.php 巨型分支（老 NPC / 商店 / 任务）
 *
 * xy007.php 可改为：include("Dialogue/npc_dispatch.php");
 * 不改 xy007 时，也可继续 include("Dialogue/npc.php");
 */

if (!isset($npcc)) {
    return;
}
$npcc = (int)$npcc;

if ($npcc === 30070) {
    include __DIR__ . '/../Page/xy730.php';
    return;
}
if ($npcc === 30307) {
    include __DIR__ . '/../Page/xy798.php';
    return;
}

// 新版国家系统：国家大使 1332、国家领地入口 1330、国家设施 NPC 32001-32024
if (!class_exists('CountrySystem', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CountrySystem');
}
if ($npcc === 1330) {
    if (!CountrySystem::hasPortal((int)$wjid)) {
        echo "<font color=red>你还没有国家，无法进入国家领地。</font><br/>";
    } else {
        CountrySystem::teleport((int)$wjid, 97, 0);
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 2;
        $npc[] = 0;
        echo "<font color=green>你通过【国家领地入口】进入了国家广场。</font><br/>";
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>进入国家广场</font></a><br/>";
    }
    return;
}
if ($npcc === 1332 || CountrySystem::isCountryNpc($npcc)) {
    $__csInfo = $npcc === 1332 ? array('国家大使（国家领地开通）', '申请建立国家、加入已有国家，或进入本国领地。') : CountrySystem::npcInfo($npcc);
    echo "<font color=red>" . htmlspecialchars($__csInfo[0], ENT_QUOTES, 'UTF-8') . "</font><br/>";
    if ($__csInfo[1] !== '') echo "<font color=black>" . htmlspecialchars($__csInfo[1], ENT_QUOTES, 'UTF-8') . "</font><br/>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 32000;
    $npc[] = $npcc;
    echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>进入【" . htmlspecialchars($__csInfo[0], ENT_QUOTES, 'UTF-8') . "】</font></a><br/>";
    return;
}

// 招亲大使（长安乐坊 1333）：必须走完整 NPC 菜单，不能被 npc_info 的通用对白页提前 return
if ($npcc === 1333) {
    include __DIR__ . '/npc.php';
    return;
}

// 【相亲相爱一家人】初创者展厅（十字街头 NPC 31156）：恢复合影页面入口
if ($npcc === 31156) {
    include __DIR__ . '/../Quest/xaayjr.php';
    return;
}

// 姻缘考验房【拾得】【寒山】（90035/90036）：每天各限打一次，胜利随机掉 50~100 个【50万夫妻声望】
if (YinyuanBoss::isBoss($npcc)) {
    $__ybName = YinyuanBoss::name($npcc);
    echo "<font color=red>" . $__ybName . "</font><br/>";
    $__ybRow = NpcStore::dialogue($npcc);
    if ($__ybRow !== null && isset($__ybRow['desc']) && $__ybRow['desc'] !== '') {
        foreach (explode("\n", $__ybRow['desc']) as $__ybLine) {
            $__ybLine = trim($__ybLine);
            if ($__ybLine === '') continue;
            echo "<font color=black>" . htmlspecialchars($__ybLine, ENT_QUOTES, 'UTF-8') . "</font><br/>";
        }
    }
    $__ybWhy = YinyuanBoss::blockReason((int)$wjid, $npcc);
    if ($__ybWhy !== '') {
        echo "<font color=red>" . htmlspecialchars($__ybWhy, ENT_QUOTES, 'UTF-8') . "</font><br/>";
    } else {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 10;
        $npc[] = $npcc;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>攻击{$__ybName}</font></a><br/>";
    }
    return;
}

// 财神赐福（关帝庙(危)·武财神，legacy 30067）：财神点数购买/分配/重置
if ($npcc === 30067) {
    if (!class_exists('CaishenBless', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('CaishenBless');
}
    $__csClaim = (isset($_GET['csxf']) && is_string($_GET['csxf'])) ? $_GET['csxf'] : '';
    CaishenBless::render((int)$wjid, $a1, $cmid, $cdid, $clj, $npc, $__csClaim);
    unset($__csClaim);
    $npcNoFooter = true; // 页面自带[返回游戏]/[返回场景]
    return;
}

// 武圣-关羽（奖励兑换，legacy 30068）：用【关羽的印信】/【财神的金印章】兑换物资
if ($npcc === 30068) {
    if (!class_exists('WushengExchange', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('WushengExchange');
}
    $__wseAct = (isset($_GET['wse']) && is_string($_GET['wse'])) ? $_GET['wse'] : '';
    WushengExchange::render((int)$wjid, $a1, $cmid, $cdid, $clj, $npc, $__wseAct);
    unset($__wseAct);
    $npcNoFooter = true;
    return;
}

// 白嫖炼丹炉（legacy 30001 / npc_def 1003）：独立逻辑，点一次给白嫖丹，次数越多给得越多、冷却越长。
if ($npcc === 30001) {
    if (!class_exists('BailpiaoFurnace', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('BailpiaoFurnace');
}
    // 按引擎规则申请一个“一次性命令号”给“点击炼丹”按钮用（复用旧号会被判非法刷新）
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 7;
    $npc[] = 30001;
    $__bplgClaim = (isset($_GET['bplc']) && (string)$_GET['bplc'] === '1');
    BailpiaoFurnace::render((int)$wjid, isset($a1) ? $a1 : '', $cmid, $__bplgClaim);
    unset($__bplgClaim);
    return;
}

// 住宅管家：原文案与入口（地图 NPC 仍用 990001，同时兼容原包 5387）。
if ($npcc === 990001 || $npcc === 5387) {
    $npcNoFooter = true;
    try {
        $house = \Hxxy\Module\House\HouseKeeper::currentHouse((int)$wjid);
        if (!$house) {
            echo "<font color=red>住宅访问状态已失效，请返回住宅入口重新进入。</font><br/>";
        } else {
            \Hxxy\Module\House\HouseKeeper::renderTalk((int)$wjid, $a1, $cmid, $cdid, $clj, $npc, $house);
        }
    } catch (Exception $e) {
        error_log('House butler dialogue error: ' . $e->getMessage());
        echo "<font color=red>管家暂时无法回应，请稍后再试。</font><br/>";
    }
    return;
}

// 开封广场马车夫：送回长安十字街头（1,0）。点击号可能是地图 id 30200，也可能是 npc_def.legacy_id。
if (!function_exists('hxxy_kaifeng_driver')) {
    function hxxy_kaifeng_driver($npcc)
    {
        $npcc = (int)$npcc;
        if ($npcc === 30200) {
            return true;
        }
        if ($npcc <= 0 || !class_exists('ItemDb')) {
            return false;
        }
        $db = ItemDb::conn();
        $st = @$db->prepare("SELECT 1 FROM npc_def n INNER JOIN map_npc m ON m.npc_id=n.id WHERE m.dtx=70 AND m.dty=0 AND (n.legacy_id=? OR n.id=?) AND n.name LIKE '%车夫%' LIMIT 1");
        if (!$st) {
            return false;
        }
        $st->bind_param('ii', $npcc, $npcc);
        $st->execute();
        $res = $st->get_result();
        $ok = $res ? (bool)$res->fetch_row() : false;
        $st->close();
        return $ok;
    }
}
if (hxxy_kaifeng_driver($npcc)) {
    echo "<font color=red>马车夫</font><br>";
    echo "<font color=black>客官，要回长安吗？</font><br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 20;
    $npc[] = 30200;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>十字街头</font></a><br>";
    return;
}

// 金不换：珠宝店，出售结婚戒指、结婚项链。
if ($npcc === 30116) {
    class_exists('HunshiShop');
    HunshiShop::ensure();
    echo "<font color=red>金不换</font><br>";
    echo "<font color=black>一位肥头大耳，红光满面的中年人</font><br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 736;
    $npc[] = '30116';
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>买东西</font></a><br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 736;
    $npc[] = 'mai_30116';
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>卖东西</font></a><br>";
    echo "<font color=black>金不换：不瞒你说！这京城富家子弟个个戴的都是本店的首饰！</font><br>";
    return;
}

// 月下老人：升级婚饰。银婚之后到天宫披香殿金童。
if ($npcc === 30168) {
    class_exists('HunshiShop');
    HunshiShop::ensure();
    echo "<font color=red>【夫妻】月下老人</font><br>";
    echo "<font color=black>一个和蔼可亲的老人家，手中拿着把红线正忙着什么。</font><br>";
    echo "<font color=black>月下老人:完成我这儿的任务可以获得夫妻声望奖励哟~</font><br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 245;
    $npc[] = 'hun_list';
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【升级婚饰】</font></a>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 7;
    $npc[] = 90035;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【爱情大考验】</font></a>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 216;
    $npc[] = 0;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【我要离婚】</font></a>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 7;
    $npc[] = 90036;
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>【爱情再考验】</font></a><br>";
    echo "<font color=black>月下老人：千里姻缘一线牵～愿天下有情人，都成眷属~可以在长安城珠宝店购买基础的婚饰哦~</font><br>";
    $cmid = $cmid + 1;
    $cdid[] = $cmid;
    $clj[] = 245;
    $npc[] = 'hun_go';
    echo "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>珠宝店（免费）</font></a><br>";
    return;
}

// Phase D：NPC 对话信息来自 DB（npc_info）
$npcDialogueRow = NpcStore::dialogue($npcc);

if ($npcDialogueRow !== null) {
    $d = $npcDialogueRow;
    $name = isset($d['name']) ? $d['name'] : ('NPC'.$npcc);
    $desc = isset($d['desc']) ? $d['desc'] : '';
    $canAtk = !isset($d['can_attack']) || $d['can_attack'];

    echo "<font color=red>{$name}</font><br>";
    if ($desc !== '') {
        foreach (explode("\n", $desc) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            echo "<font color=black>{$line}</font><br>";
        }
    }

    // 79 转职菜单：【转职-门派称谓】/【转职-一路向西】，点进去才出对白（与师门书符同类）
    if (isset($wjid) && function_exists('iv_link')) {
        class_exists('Zhuanzhi79');
        class_exists('QuestDb');
        include_once __DIR__ . '/../Item/player_view.php';
        $__zzPos = explode(',', pv_pos($wjid) . ',');
        $__zzNid = QuestDb::npcAt($npcc, (int)$__zzPos[0], (int)$__zzPos[1]);
        if ($__zzNid) Zhuanzhi79::renderNpcMenu($wjid, $npcc, $__zzNid);
        class_exists('Zhuanzhi109');
        Zhuanzhi109::renderNpcMenu($wjid, $npcc, $__zzNid);
    }

    if ($canAtk) {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 10;
        $npc[] = $npcc;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>攻击{$name}</font></a><br>";
    }
    // 可选任务 include
    if (!empty($d['task_include']) && DbIniStore::isFile($d['task_include'])) {
        include $d['task_include'];
    }
    return;
}

// 老页面没有数据库对白时，79 转职菜单也要挂上，否则师傅在也点不出转职。
if (isset($wjid) && function_exists('iv_link')) {
    class_exists('Zhuanzhi79');
    class_exists('QuestDb');
    include_once __DIR__ . '/../Item/player_view.php';
    $__zzPos = explode(',', pv_pos($wjid) . ',');
    $__zzNid = QuestDb::npcAt($npcc, (int)$__zzPos[0], (int)$__zzPos[1]);
    if ($__zzNid && class_exists('Zhuanzhi79', false)) Zhuanzhi79::renderNpcMenu($wjid, $npcc, $__zzNid);
}

// 老逻辑
include __DIR__ . '/npc.php';
?>
