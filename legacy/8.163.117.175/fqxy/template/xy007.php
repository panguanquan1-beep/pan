<?php
/**
 * NPC 对话页
 * 优先走 data/dialogue.php（编辑器添加的），否则回退 npc.php
 */
include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (page_lock()) {

    // 传送必须先处理：成功时直接释放本页锁并渲染目的地地图，
    // 不能先输出如意传送门清单再追加地图。
    if (isset($_GET['nact']) && $_GET['nact']==='tp') {
        require_once __DIR__ . '/../../lib/NpcFunc.php';
        include_once __DIR__ . '/../wp/item_view.php';
        $__tpMsg = NpcFunc::doTeleport($wjid, $npcc, isset($_GET['tid'])?(int)$_GET['tid']:0);
        if ($__tpMsg === true) {
            page_unlock();
            include __DIR__ . '/xy002.php';
            return;
        }
        echo "<font color=black>".$__tpMsg."</font><br/>";
    }
    if (isset($_GET['nact']) && $_GET['nact']==='buyletter') {
        require_once __DIR__ . '/../../lib/NpcFunc.php';
        include_once __DIR__ . '/../wp/item_view.php';
        $__buyMsg = NpcFunc::buyCunzhangLetter($wjid, $npcc);
        if ($__buyMsg !== '') {
            echo "<font color=black>".$__buyMsg."</font><br/>";
        }
    }

    if (isset($_GET['nact']) && is_string($_GET['nact']) && strpos($_GET['nact'], 'nb_') === 0) {
        require_once __DIR__ . '/../../lib/NpcBuy.php';
        include_once __DIR__ . '/../wp/item_view.php';
        $__nbMsg = NpcBuy::handle($wjid, $npcc, $_GET['nact']);
        if ($__nbMsg === true) {
            page_unlock();
            include __DIR__ . '/xy002.php';
            return;
        }
        if ($__nbMsg !== '') {
            echo "<font color=black>".$__nbMsg."</font><br/>";
        }
    }

    $__innSleep = false;
    if (isset($npcc)) {
        require_once __DIR__ . '/../../lib/InnSleep.php';
        if (InnSleep::intercept($npcc)) {
            InnSleep::render($wjid);
            $__innSleep = true;
        }
    }

    require_once __DIR__ . '/../../lib/StreetFeat.php';
    if ($__innSleep) {
        if (!isset($__qHandled)) $__qHandled = false;
    } elseif (isset($npcc) && ((int)$npcc === 30203 || (int)$npcc === 30204)) {
        // 0439：地图 NPC 与曾在场景再画一遍的 772 链接是同一批人，统一走到官方对话
        require_once dirname(__FILE__) . '/../../lib/FubenAlign.php';
        if ((int)$npcc === 30203) {
            echo '<font color=black>恶魔广场出现时间如下：</font><br/>';
            echo '<font color=black>每日时间：上午10:00～10:36，下午14:00～14:36，晚上20:00～20:36，凌时00:00～00:36</font><br/>';
            echo '<font color=black>此为恶魔广场出现时间。</font><br/>';
            echo '<font color=black>在此感谢广大玩家的支持！</font><br/>';
        } else {
            FubenAlign::emgcAdminHtml($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        FubenAlign::echoBack($wjid, $a1, $cmid, $cdid, $clj, $npc, 1);
        $__qHandled = true;
        $npcNoFooter = true;
    } elseif (isset($npcc) && StreetFeat::intercept($npcc)) {
        StreetFeat::renderNpc($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc, isset($tpbl)?$tpbl:0);
        $__qHandled = true;
        $npcNoFooter = true;
    } else {
    include(__DIR__ . "/xy007_quest.php"); // 接任务、对话、交任务走 QuestService
    }
    if (!empty($__zz79Go) || !empty($GLOBALS['__ktmGo'])) {
        page_unlock();
        include __DIR__ . '/xy002.php';
        return;
    }
    if (!$__qHandled && empty($__innSleep)) {
    require_once __DIR__ . '/../../lib/NpcFunc.php';
    require_once __DIR__ . '/../../lib/NpcBuy.php';
    if (!class_exists('KaitianmenQuest', false)) {
        require_once dirname(__FILE__) . '/../../lib/KaitianmenQuest.php';
    }
    if (KaitianmenQuest::renderPlainXianzi($wjid, $npcc)) {
        $npcNoFooter = true;
        $__nbOwns = false;
        $__npcFuncMid = true; // 跳过 intro / 旧对话 / 默认传送列表，本页已按官方结构输出
    } else {
    $__nbOwns = NpcBuy::owns($npcc);
    $__npcFuncMid = (NpcFunc::renderIntro($wjid, $npcc) === 'mid');
    if (!$__npcFuncMid) {
    if (!$__nbOwns) {
    include("npc/npc_dispatch.php");
    if (!class_exists('KaitianmenQuest', false)) {
        require_once dirname(__FILE__) . '/../../lib/KaitianmenQuest.php';
    }
    KaitianmenQuest::renderNpcLinks($wjid, $npcc); // KAITIANMEN_NPC_LINKS

    $__sailPos = explode(',', pv_pos($wjid) . ',');
    $__isBoatman = ((int)$npcc === 30321 || ((int)$npcc === 7 && in_array((int)$__sailPos[0], array(0, 91), true) && in_array((int)$__sailPos[1], array(5, 6), true)));
    if ($__isBoatman) { // 兼容旧地图船夫编号；交过船票(任务1008完成)才有目的地
        require_once __DIR__ . '/../../lib/MenpaiGate.php';
        echo "要移动到那个区域？<br/>";
        if (MenpaiGate::canSail($wjid)) {
            echo iv_link('南城客栈（免费）', 20, 500) . "<br/>"; // KAITIANMEN_BOAT
        } else {
            // unbroken-3：有船票或主线已到坐船这一环时，不能只给空列表
            $__sailHint = '需要船票才能出航，请先向村长领取船票。';
            if (class_exists('QuestDb', false) || (is_file(__DIR__ . '/../../lib/QuestDb.php') && require_once __DIR__ . '/../../lib/QuestDb.php')) {
                $__s8 = QuestDb::state($wjid, 1008);
                $__s7 = QuestDb::state($wjid, 1007);
                $__hasT = 0;
                if (class_exists('ItemDb', false) || (is_file(__DIR__ . '/../../lib/ItemDb.php') && require_once __DIR__ . '/../../lib/ItemDb.php')) {
                    $__hasT = ItemDb::qty($wjid, 9402);
                }
                if ($__s8 && isset($__s8['state']) && $__s8['state'] === 'active') {
                    $__sailHint = '请先把船票交给船夫（点对话或任务页完成「坐船去长安」），再来选目的地。';
                } elseif ($__hasT > 0) {
                    $__sailHint = '你已经有船票。请先把船票交给船夫，再来选目的地。';
                } elseif ($__s7 && isset($__s7['state']) && $__s7['state'] === 'active') {
                    $__sailHint = '请先完成「前往长安城」，领取船票后再交给船夫。';
                }
            }
            echo $__sailHint . "<br/>";
        }
        echo "=====================<br/>";
    }
    }
    NpcFunc::renderActions($wjid, $npcc);
    NpcBuy::renderActions($wjid, $npcc);
    if (!$__nbOwns) {
    NpcFunc::renderXiaoerBuy($npcc);
    require_once dirname(__DIR__) . "/../lib/HunyuanBless.php";
    HunyuanBless::renderNpcMenu($npcc);
    $__xh = dirname(__FILE__) . '/../../lib/XianhunUpgrade.php';
    if (is_file($__xh)) {
        require_once $__xh;
        if (class_exists('XianhunUpgrade', false)) {
            XianhunUpgrade::renderNpcMenu($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
    }
    }
    }
    }
    }

    include("./ini/npc_ini.php");
    $gwid = $iniFile->getItem('怪物编号', '1号');
    if ($gwid != $npcc) {
        $iniFile->updItem('怪物编号', array('1号' => $npcc));
    }

    if (empty($npcNoFooter) && !$__qHandled) { // 金银山等已自带[返回游戏]
    echo "<br>";
    echo cmd_a("返回游戏", 2) . "<br>";
    }
    include("fhgame.php");

    page_unlock();
}
?>
