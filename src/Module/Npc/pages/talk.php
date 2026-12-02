<?php

/**
 * NPC 对话。传送、买信和任务先处理，普通对白仍读原来的 NPC 表。
 * 页脚在 views/foot.php。
 */

$gen = \Hxxy\Config\AppConfig::fqxyRoot();
include_once $gen . '/core/helpers.php';
include_once $gen . '/core/page_bootstrap.php';

if (page_lock()) {
    if (isset($_GET['nact']) && $_GET['nact'] === 'tp') {
        include_once $gen . '/wp/item_view.php';
        $chuan = \Hxxy\Module\Npc\NpcDesk::kai()->doTeleport((int) $wjid, (int) $npcc, isset($_GET['tid']) ? (int) $_GET['tid'] : 0);
        if ($chuan === true) {
            page_unlock();
            include $gen . '/template/xy002.php';

            return;
        }
        echo '<font color=black>' . $chuan . '</font><br/>';
    }
    if (isset($_GET['nact']) && $_GET['nact'] === 'buyletter') {
        include_once $gen . '/wp/item_view.php';
        $mai = \Hxxy\Module\Npc\NpcDesk::kai()->buyCunzhangLetter((int) $wjid, (int) $npcc);
        if ($mai !== '') {
            echo '<font color=black>' . $mai . '</font><br/>';
        }
    }
    if (isset($_GET['nact']) && is_string($_GET['nact']) && str_starts_with($_GET['nact'], 'nb_')) {
        include_once $gen . '/wp/item_view.php';
        $mai = \Hxxy\Module\Npc\NpcShop::kai()->handle((int) $wjid, (int) $npcc, $_GET['nact']);
        if ($mai === true) {
            page_unlock();
            include $gen . '/template/xy002.php';

            return;
        }
        if ($mai !== '') {
            echo '<font color=black>' . $mai . '</font><br/>';
        }
    }

    $shui = false;
    if (isset($npcc)) {
        if (\Hxxy\Module\Npc\InnRest::kai()->intercept((int) $npcc)) {
            \Hxxy\Module\Npc\InnRest::kai()->render((int) $wjid);
            $shui = true;
        }
    }

    require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/StreetFeat.php';
    if ($shui) {
        if (!isset($__qHandled)) {
            $__qHandled = false;
        }
    } elseif (isset($npcc) && ((int) $npcc === 30203 || (int) $npcc === 30204)) {
        require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/FubenAlign.php';
        if ((int) $npcc === 30203) {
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
        StreetFeat::renderNpc($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc, isset($tpbl) ? $tpbl : 0);
        $__qHandled = true;
        $npcNoFooter = true;
    } else {
        include $gen . '/template/xy007_quest.php';
    }
    if (!empty($__zz79Go) || !empty($GLOBALS['__ktmGo'])) {
        page_unlock();
        include $gen . '/template/xy002.php';

        return;
    }
    if (\Hxxy\Module\Activity\Closed::shiNpc((int) ($npcc ?? 0))) {
        echo '<font color=red>' . \Hxxy\Module\Activity\Closed::WEN . '</font><br>';
        $__qHandled = true;
    }
    if (!$__qHandled && empty($shui)) {
        if (!class_exists('KaitianmenQuest', false)) {
            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/KaitianmenQuest.php';
        }
        if (KaitianmenQuest::renderPlainXianzi($wjid, $npcc)) {
            $npcNoFooter = true;
        } else {
            $ziYou = \Hxxy\Module\Npc\NpcShop::kai()->owns((int) $npcc);
            $zhong = (\Hxxy\Module\Npc\NpcDesk::kai()->renderIntro((int) $wjid, (int) $npcc) === 'mid');
            if (!$zhong) {
                if (!$ziYou) {
                    include $gen . '/npc/npc_dispatch.php';
                    KaitianmenQuest::renderNpcLinks($wjid, $npcc);
                    $wei = explode(',', pv_pos($wjid) . ',');
                    $chuanFu = ((int) $npcc === 30321 || ((int) $npcc === 7 && in_array((int) $wei[0], [0, 91], true) && in_array((int) $wei[1], [5, 6], true)));
                    if ($chuanFu) {
                        echo '要移动到那个区域？<br/>';
                        if (\Hxxy\Module\Menpai\Gate::canSail((int) $wjid)) {
                            echo iv_link('南城客栈（免费）', 20, 500) . '<br/>';
                        } else {
                            $ti = '需要船票才能出航，请先向村长领取船票。';
                            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/QuestDb.php';
                            require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/ItemDb.php';
                            $ba = QuestDb::state($wjid, 1008);
                            $qi = QuestDb::state($wjid, 1007);
                            $piao = ItemDb::qty($wjid, 9402);
                            if ($ba && isset($ba['state']) && $ba['state'] === 'active') {
                                $ti = '请先把船票交给船夫（点对话或任务页完成「坐船去长安」），再来选目的地。';
                            } elseif ($piao > 0) {
                                $ti = '你已经有船票。请先把船票交给船夫，再来选目的地。';
                            } elseif ($qi && isset($qi['state']) && $qi['state'] === 'active') {
                                $ti = '请先完成「前往长安城」，领取船票后再交给船夫。';
                            }
                            echo $ti . '<br/>';
                        }
                        echo '=====================<br/>';
                    }
                }
                \Hxxy\Module\Npc\NpcDesk::kai()->renderActions((int) $wjid, (int) $npcc);
                \Hxxy\Module\Npc\NpcShop::kai()->renderActions((int) $wjid, (int) $npcc);
                if (!$ziYou) {
                    \Hxxy\Module\Npc\NpcDesk::kai()->renderXiaoerBuy((int) $npcc);
                    require_once \Hxxy\Config\AppConfig::legacyRoot() . '/lib/HunyuanBless.php';
                    HunyuanBless::renderNpcMenu($npcc);
                    $hun = \Hxxy\Config\AppConfig::legacyRoot() . '/lib/XianhunUpgrade.php';
                    if (is_file($hun)) {
                        require_once $hun;
                        if (class_exists('XianhunUpgrade', false)) {
                            XianhunUpgrade::renderNpcMenu($npcc, $wjid, $a1, $cmid, $cdid, $clj, $npc);
                        }
                    }
                }
            }
        }
    }

    include './ini/npc_ini.php';
    $gwid = $iniFile->getItem('怪物编号', '1号');
    if ($gwid != $npcc) {
        $iniFile->updItem('怪物编号', ['1号' => $npcc]);
    }
    if (empty($npcNoFooter) && empty($__qHandled)) {
        include dirname(__DIR__) . '/views/foot.php';
    }
    include 'fhgame.php';
    page_unlock();
}
