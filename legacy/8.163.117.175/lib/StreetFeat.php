<?php
/**
 * 长安四街 / 相记银庄功能 NPC 页，以及 cmd 763 分发。
 * 文案以 feat20261112 实录为准。PHP 5.6。
 */
require_once __DIR__ . '/FuliActive.php';
require_once __DIR__ . '/TianlaoLock.php';
require_once __DIR__ . '/FeatQuest.php';
require_once __DIR__ . '/QuestDb.php';
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/Dongtian.php';
require_once __DIR__ . '/Lunhui.php';
require_once __DIR__ . '/WucaiTrial.php';
require_once __DIR__ . '/HouseDb.php';
require_once __DIR__ . '/CurrencyDb.php';

class StreetFeat
{
    /* legacy_id => 处理函数名 */
    public static function handlers()
    {
        return array(
            1328 => 'juXuanwu',
            1335 => 'juBaihu',
            31001 => 'juQinglong',
            31005 => 'juZhuque',
            1329 => 'ruyiMen',
            1331 => 'ruyiDashi',
            1332 => 'guojiaDashi',
            1336 => 'levelGift',
            1337 => 'qianliJing',
            1338 => 'shanheTu',
            1340 => 'sancai',
            31002 => 'inviteShop',
            31003 => 'lunhuiShi',
            31004 => 'xinshou',
            31006 => 'fbCailiao',
            31007 => 'qhJingpo',
            31008 => 'duobao',
            31009 => 'xiyu',
            31010 => 'baobao',
            31011 => 'yinding',
            77 => 'tiesuanpan',
        );
    }

    public static function intercept($npcc)
    {
        $m = self::handlers();
        return isset($m[(int)$npcc]);
    }

    public static function a($text, $page, $npc, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npca, $color = 'blue')
    {
        $cmid++;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npca[] = $npc;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color={$color}>{$text}</font></a>";
    }

    public static function renderNpc($npcc, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $npcc = (int)$npcc;
        $map = self::handlers();
        if (!isset($map[$npcc])) return false;
        $fn = $map[$npcc];
        self::$fn($wjid, $a1, $cmid, $cdid, $clj, $npc, $tpbl);
        return true;
    }

    public static function noOwner($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo "你没有该房屋的所有权！<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function juEnter($pid, $code, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $house = self::findJu($pid, $code);
        if (!$house) {
            self::noOwner($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        echo self::a('进入住宅', 2, 'house_enter_' . (int)$house['instance_id'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function findJu($pid, $code)
    {
        $pid = (int)$pid;
        $st = ItemDb::conn()->prepare("SELECT hi.id AS instance_id, hi.house_name, ph.player_id
            FROM xy_house_instance hi
            LEFT JOIN xy_player_house ph ON ph.house_instance_id=hi.id AND ph.ownership_status='active'
            WHERE hi.instance_code=? LIMIT 1");
        if (!$st) return null;
        $st->bind_param('s', $code);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$row || (int)$row['player_id'] !== $pid) return null;
        return $row;
    }

    public static function juQinglong($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    { self::juEnter($wjid, 'official_qinglong', $wjid, $a1, $cmid, $cdid, $clj, $npc); }
    public static function juXuanwu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    { self::juEnter($wjid, 'official_xuanwu', $wjid, $a1, $cmid, $cdid, $clj, $npc); }
    public static function juZhuque($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    { self::juEnter($wjid, 'official_zhuque', $wjid, $a1, $cmid, $cdid, $clj, $npc); }
    public static function juBaihu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    { self::juEnter($wjid, 'official_baihu', $wjid, $a1, $cmid, $cdid, $clj, $npc); }

    public static function ruyiMen($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        if (!FuliActive::hasRuyi($wjid)) {
            echo "只有尊贵的VIP玩家才能使用！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        echo "<font color=red>【如意传送门】</font><br/>";
        echo "<font color=black>尊贵的VIP用户，您想去哪儿呢？</font><br/>";
        self::renderRuyiList($wjid, $a1, $cmid, $cdid, $clj, $npc);
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function renderRuyiList($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        // 官方传送门清单按 2026-11-18 跑图原文渲染；福利【使用】时角色不在传送门 NPC 格子上，
        // 不能再走 NpcFunc::renderActions(1329)（会因位置对不上而列出空表）。
        require_once __DIR__ . '/FubenAlign.php';
        FubenAlign::renderPortalList($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function ruyiDashi($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "为如意玩家提供更好服务！<br/>";
        echo self::a('如意特权一览', 763, 'ruyi_yilan', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('兑换〖如意毫毛〗（〖金豆〗x10）', 763, 'ruyi_maomao', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('回收【神秘人参果】', 763, 'ruyi_recycle_rsg', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo "如意特权大使：目前如意特权已经转移到【福利】—【如意特权】栏<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function guojiaDashi($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        require_once __DIR__ . '/CountrySystem.php';
        $pid = (int)$wjid;
        $act = isset($_GET['nact']) ? trim((string)$_GET['nact']) : '';
        if ($act !== '') {
            $__res = CountrySystem::handleAction($pid, $act);
            if (is_array($__res)) {
                echo ($__res[0] ? "<font color=green>" : "<font color=red>") . htmlspecialchars($__res[1], ENT_QUOTES, 'UTF-8') . "</font><br/>";
            }
        }

        echo "国家大使(国家领地开通)<br/>";
        echo "申请建立国家、加入已有国家，或进入本国领地。<br/>";

        $__mk = function ($text, $action = '') use (&$cmid, &$cdid, &$clj, &$npc, $pid, $a1) {
            $cmid++;
            $cdid[] = $cmid;
            $clj[] = 7;
            $npc[] = 1332;
            $url = "xy.php?uid={$pid}&&cmd={$cmid}&&sid={$a1}";
            if ($action !== '') $url .= "&nact=" . urlencode($action);
            return "<a href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "'><font color=blue>" . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . "</font></a>";
        };

        $me = CountrySystem::myCountry($pid);

        if ($act === 'enter' && $me) {
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }

        if (!$me) {
            $tokens = ItemDb::qty($pid, CountrySystem::TOKEN_ID, 'bag');
            echo "<b>建立国家</b><br/>";
            echo "建国任务：向国家大使递交 <b>50 个玄铁令</b>，即可建立自己的国家。<br/>";
            echo "玄铁令来源：兵马俑坑(4,4)【兵马大元帅】10%概率掉落。<br/>";
            echo "你当前持有玄铁令：<b>" . (int)$tokens . "</b> / 50<br/>";
            if ($tokens >= 50) {
                $cmid++;
                $cdid[] = $cmid;
                $clj[] = 7;
                $npc[] = 1332;
                echo "<form method='get' action='xy.php' style='margin:6px 0;'>";
                echo "<input type='hidden' name='uid' value='" . $pid . "'/>";
                echo "<input type='hidden' name='cmd' value='" . (int)$cmid . "'/>";
                echo "<input type='hidden' name='sid' value='" . htmlspecialchars($a1, ENT_QUOTES, 'UTF-8') . "'/>";
                echo "<input type='hidden' name='nact' value='found'/>";
                echo "国名：<input type='text' name='cname' maxlength='12' placeholder='可留空，默认角色名+国' style='width:180px;'/> ";
                echo "<input type='submit' value='递交50个玄铁令，建立国家'/>";
                echo "</form>";
            } else {
                echo "<font color=#a40000>玄铁令不足，先去兵马俑坑击杀【兵马大元帅】收集。</font><br/>";
            }

            $list = CountrySystem::countries();
            if ($list) {
                echo "<b>加入已有国家</b><br/>";
                foreach ($list as $c) {
                    echo "【" . htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') . "】 Lv." . (int)$c['level'] . "　国民 " . CountrySystem::memberCount((int)$c['id']) . " 人　" . $__mk('申请加入', 'join:' . (int)$c['id']) . "<br/>";
                }
            }
        } else {
            echo "你当前属于【<b>" . htmlspecialchars($me['name'], ENT_QUOTES, 'UTF-8') . "</b>】，职位：<b>" . CountrySystem::roleName($me['role']) . "</b><br/>";
            echo CountrySystem::countryResourceLine($me) . "<br/>";
            echo $__mk('进入国家领地', 'enter') . "<br/>";
        }

        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function levelGift($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "【升级送豪礼】<br/>";
        require_once __DIR__ . '/LevelGift.php';
        $lv = Lunhui::level($wjid);
        LevelGift::renderBanner($wjid, $a1, $cmid, $cdid, $clj, $npc, $lv);
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function qianliJing($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "【千里镜】<br/>";
        echo "千里镜可查看远方的景象。更详细的用法将随后续活动开放。<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function shanheTu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "〖活动〗【山河社稷图】<br/>";
        echo "活动入口已开放。本次参考号未录到内部奖励，请使用已有的山河相关道具与入口。<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function fbCailiao($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "【副本材料兑换处】<br/>";
        echo "这里可以兑换副本材料。具体兑换清单本次未录到，请使用商城-副本材料或已有兑换页。<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function qhJingpo($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "【强化精魄奖励兑换】<br/>";
        echo "这里可以使用【强化精魄】兑换奖励。具体清单本次未录到，入口已开放。<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function baobao($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "宝宝专员<br/>";
        echo "宠物相关事宜可在这里办理。已有宠物系统可照常使用。<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function lunhuiShi($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        if (!Lunhui::canEnter($wjid)) {
            echo Lunhui::denyText() . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        echo "轮回三世笑看今生！<br/>";
        echo "在长安城的青龙街，有个【轮回石】；活动期间每天可免费进入挑战一次。<br/>";
        echo self::a('进入轮回幻境第一层', 763, 'lunhui_enter_1', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('进入轮回幻境第二层', 763, 'lunhui_enter_2', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('进入轮回幻境第三层', 763, 'lunhui_enter_3', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function xinshou($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $name = FuliActive::playerName($wjid);
        echo "青龙大街<br/>";
        echo "让我把你训练的更加强大吧！<br/>";
        echo "还不知道恶魔广场怎么去？开封广场-水陆大会！<br/>";
        echo self::a('【玩家邀请活动】', 763, 'invite_act', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('【每日】挑战城南荒野', 763, 'qaccept_2101', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('【每日】城南荒野征服者', 763, 'qaccept_2102', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('【每日】区域boss挑战狂人', 763, 'qaccept_2103', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        self::renderTurnins($wjid, array(2101, 2102, 2103), $a1, $cmid, $cdid, $clj, $npc);
        $cmid++; $cdid[] = $cmid; $clj[] = 10; $npc[] = 31004;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>攻击新手训练员（邀请玩家活动、每日）</font></a><br/>";
        echo "新手训练员: 除了我这儿还可以在大小雁塔、东营房、师门等地领取每日任务哟！<br/>";
        echo "=====================<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function renderTurnins($wjid, $ids, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        foreach ($ids as $qid) {
            $q = QuestDb::def($qid);
            $s = QuestDb::state($wjid, $qid);
            if (!$q || !$s || $s['state'] !== 'active') continue;
            $ready = FeatQuest::isMulti($q) ? FeatQuest::allDone($wjid, $q) : (QuestDb::progress($wjid, $q) >= QuestDb::needQty($q));
            if ($ready) {
                echo self::a('交任务：' . QuestDb::title($q), 763, 'qturn_' . $qid, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            }
        }
    }

    public static function xiyuQuestIds()
    {
        return array(2104, 2105, 2201, 2202, 2203, 2204, 2205, 2206);
    }

    public static function xiyu($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "朱雀大街<br/>";
        $bountyIds = self::xiyuQuestIds();
        foreach ($bountyIds as $qid) {
            echo self::a('【赏金】西域商人的请求', 763, 'qaccept_' . $qid, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        $cmid++; $cdid[] = $cmid; $clj[] = 10; $npc[] = 31009;
        echo "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color=blue>攻击西域商人（赏金）</font></a><br/>";
        echo "西域客商：西域虽不比中土富饶，奇珍异宝却是数不胜数！<br/>";
        echo "=====================<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function duobao($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        echo "朱雀大街<br/>";
        echo "一位神秘的道人，好像很有法力的样子<br/>";
        for ($i = 1; $i <= 6; $i++) {
            echo self::a(Dongtian::blessLinkText($i), 763, 'dtfd_bless_' . $i, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo self::a('【每日】洞天福地冒险', 763, 'qaccept_2106', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('【每日】再探洞天福地', 763, 'qaccept_2107', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('购买【小兽爪】（宠物）', 763, 'dtfd_buyclaw', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('升级【小兽爪】（宠物）', 763, 'dtfd_upclaw', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo "多宝道人:洞天福地不是说去就去的！<br/>";
        echo "要移动到那个区域？<br/>";
        for ($i = 1; $i <= 6; $i++) {
            echo self::a(Dongtian::floorLinkText($i), 763, 'dtfd_go_' . $i, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo "=====================<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function sancai($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $rec = WucaiTrial::record($wjid);
        $tm  = WucaiTrial::todayMax($wjid);
        $cur = WucaiTrial::cur($wjid);
        echo "散财童子：武财神的试炼场，共 500 层，每日 00:00 刷新。<br/>";
        echo "最高纪录层：" . $rec . "层<br/>";
        echo "今日已通关：" . $tm . "层<br/>";
        echo "今日可战层：" . $cur . "层<br/>";
        echo "散财童子：必须从第1层打起，击杀当层才会出现【进入下一层】，且无法返回上一层。<br/>";
        if ($tm < 1) {
            echo self::a('进入第1层试炼', 763, 'wcs_enter_1', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        } else {
            echo self::a('继续挑战第' . $cur . '层', 763, 'wcs_enter_' . $cur, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        if ($rec >= 1) {
            echo self::a('快捷进入第' . $rec . '层（前面层银两照规则结算）', 763, 'wcs_quick', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo "=====================<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function tiesuanpan($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $opened = (int)PlayerDb::get($wjid, 'qianzhuang_opened', '0');
        $ck = CurrencyDb::balance($wjid, 'warehouse');
        echo "相记银庄<br/>";
        echo "一位精明的老头，人称铁算盘<br/>";
        echo "你现在在钱庄的存款为：" . $ck . "两<br/>";
        echo self::a('卖东西', 7, 149, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        if ($opened) {
            echo self::a('存取银两', 257, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        } else {
            echo self::a('钱庄开户', 763, 'bank_kaihu', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo "铁算盘：本钱庄是百年老店，以诚待人童叟无欺！<br/>";
        echo "=====================<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function yinding($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $id = FuliActive::itemIdByName('〖银锭〗');
        if ($id <= 0 || ItemDb::qty($wjid, $id) < 1) {
            echo "你的〖银锭〗不足！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        echo "〖银锭〗回收(7亿银两)<br/>";
        echo self::a('确认回收1锭（获得7亿银两）', 763, 'yinding_do', $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function inviteShop($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl = 0)
    {
        $pts = (int)PlayerDb::get($wjid, 'renmai', '0');
        echo "这里可以使用邀请玩家获得的【人脉值】兑换道具：<br/>";
        echo "当前人脉值：{$pts}<br/>";
        $list = self::inviteGoods();
        $i = 0;
        foreach ($list as $g) {
            $i++;
            echo $g['label'] . "----------------------( " . $g['cost'] . " 人脉值)---";
            echo self::a('兑换', 763, 'invite_ex_' . $i, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        }
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function inviteGoods()
    {
        return array(
            array('label' => '【保命丹】', 'name' => '【保命丹】', 'qty' => 1, 'cost' => 30),
            array('label' => '〖灵石〗x15', 'name' => '〖灵石〗', 'qty' => 15, 'cost' => 30),
            array('label' => '〖2000仓库扩容卷〗', 'name' => '〖2000仓库扩容卷〗', 'qty' => 1, 'cost' => 50),
            array('label' => '【易容丹】', 'name' => '【易容丹】', 'qty' => 1, 'cost' => 80),
            array('label' => '〖75师门武器兑换券〗', 'name' => '〖75师门武器兑换券〗', 'qty' => 1, 'cost' => 150),
            array('label' => '〖三级水晶礼包〗', 'name' => '〖三级水晶礼包〗', 'qty' => 1, 'cost' => 300),
            array('label' => '〖三级宝石礼包〗', 'name' => '〖三级宝石礼包〗', 'qty' => 1, 'cost' => 300),
            array('label' => '〖仙魂印记〗', 'name' => '〖仙魂印记〗', 'qty' => 1, 'cost' => 500),
            array('label' => '【永恒之心】', 'name' => '【永恒之心】', 'qty' => 1, 'cost' => 750),
            array('label' => '〖99师门武器兑换卷〗', 'name' => '〖99师门武器兑换卷〗', 'qty' => 1, 'cost' => 750),
        );
    }

    /* ---------------- cmd 763 ---------------- */
    /** 切场景：先交还本请求持有的玩家锁，返回 'scene'，由 xy763 再载入会自行加锁的 xy002。
     *  （同一进程对同一锁文件二次 flock 会失败；不要在这里 include xy002，否则 xy763 会再载入一次，页面叠在一起。） */
    public static function goScene($wjid, $a1, $cmid, $cdid, $clj, $npc)
    {
        global $fp, $zsspd;
        if (is_resource($fp)) {
            @flock($fp, LOCK_UN);
            @fclose($fp);
        }
        $fp = null;
        $zsspd = 1; // 外层 xy763 的 jsini 走“已释放过”的静默分支
        return 'scene';
    }

    public static function dispatch($arg, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $arg = (string)$arg;
        if ($arg === 'ruyi_yilan') {
            $act_type = 'privilege';
            $__fuli_from_dashi = 1;
            include __DIR__ . '/../fqxy/template/xy307.php';
            return 'included';
        }
        if (strpos($arg, 'qaccept_') === 0) {
            self::doAccept($wjid, (int)substr($arg, 8), $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($arg, 'qturn_') === 0) {
            self::doTurn($wjid, (int)substr($arg, 6), $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($arg, 'dtfd_bless_') === 0) {
            $f = (int)substr($arg, 11);
            $r = Dongtian::bless($wjid, $f);
            if ($r === 'ok') echo "你已经领取了20分钟洞天福地祝福！<br/>";
            else echo "领取失败！<br/>";
            echo self::a('返回上一级', 7, 31008, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'dtfd_go_') === 0) {
            $f = (int)substr($arg, 8);
            $er = Dongtian::enter($wjid, $f);
            if ($er === 'ok' || $er === true) {
                return self::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if ($er === 'need_silver') echo "银两不足！<br/>";
            else echo "请先领取对应层的洞天福地祝福再进入！<br/>";
            echo self::a('返回上一级', 7, 31008, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'dtfd_buyclaw') {
            $r = Dongtian::buyClaw($wjid);
            if ($r === 'need') echo "购买需要1亿银两和【宝物碎片】x100<br/>";
            else echo "你购买了【小兽爪】！<br/>";
            echo self::a('返回上一级', 7, 31008, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'dtfd_upclaw') {
            $r = Dongtian::upClaw($wjid);
            if ($r === 'need') echo "购买需要30亿银两和【宝物碎片】x500<br/>";
            else echo "【小兽爪】升级成功！<br/>";
            echo self::a('返回上一级', 7, 31008, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'lunhui_enter_') === 0) {
            $f = (int)substr($arg, 13);
            if (Lunhui::enter($wjid, $f)) {
                return self::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            echo Lunhui::denyText() . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'wcs_enter_') === 0) {
            $r = WucaiTrial::enter($wjid, (int)substr($arg, 10));
            if ($r === 'ok') {
                return self::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if ($r === 'used') echo "今日已经挑战过了，明日再来！<br/>";
            elseif ($r === 'too_high') echo "请先击杀当前层，才能进入下一层！<br/>";
            else echo "无法进入！<br/>";
            echo self::a('返回上一级', 7, 1340, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'wcs_next') {
            $r = WucaiTrial::gotoNext($wjid);
            if ($r === 'ok') return self::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            echo "请先击杀当前层的武财神！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'wcs_quick') {
            $r = WucaiTrial::quickEnter($wjid);
            if ($r === 'used') {
                echo "今日已经快捷进入过了，明日再来！<br/>";
                echo self::a('返回上一级', 7, 1340, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return;
            }
            if ($r === 'none') {
                echo "还没有纪录层可快捷进入！<br/>";
                echo self::a('返回上一级', 7, 1340, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return;
            }
            if (is_array($r)) {
                echo "<font color=red>【武财神快捷结算】</font><br/>";
                echo "已快捷结算第 " . (int)$r['from'] . " ~ " . (int)$r['to'] . " 层。<br/>";
                echo "银两+" . $r['silver'] . "<br/>";
                if (!empty($r['lines'])) foreach ($r['lines'] as $__line) echo $__line . "<br/>";
                echo "=====================<br/>";
                echo "即将进入第 " . (int)$r['floor'] . " 层。<br/>";
                echo self::a('进入第' . (int)$r['floor'] . '层', 763, 'wcs_enter_' . (int)$r['floor'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return;
            }
            echo "无法进入！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'bank_kaihu') {
            $vid = FuliActive::itemIdByName('〖开户凭证〗');
            if ($vid <= 0 || ItemDb::qty($wjid, $vid) < 1) {
                echo "你需要开户凭证！<br/>";
            } else {
                ItemDb::consume($wjid, $vid, 1, 'bank', 'kaihu');
                PlayerDb::set($wjid, 'qianzhuang_opened', '1');
                echo "开户成功！<br/>";
            }
            echo self::a('返回上一级', 7, 77, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'yinding_do') {
            $id = FuliActive::itemIdByName('〖银锭〗');
            if ($id <= 0 || ItemDb::qty($wjid, $id) < 1) {
                echo "你的〖银锭〗不足！<br/>";
            } else {
                ItemDb::consume($wjid, $id, 1, 'bank', 'yinding');
                CurrencyDb::adjust($wjid, '700000000', 'bag');
                echo "失去〖银锭〗x1<br/>银两+700000000<br/>";
            }
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'invite_act') {
            echo "需要8-16日后注册游戏的玩家或者等级不足50级！<br/>";
            echo self::a('返回上一级', 7, 31004, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'invite_ex_') === 0) {
            $i = (int)substr($arg, 10);
            $list = self::inviteGoods();
            if (!isset($list[$i - 1])) { echo "无法兑换！<br/>"; }
            else {
                $g = $list[$i - 1];
                $pts = (int)PlayerDb::get($wjid, 'renmai', '0');
                $iid = FuliActive::itemIdByName($g['name']);
                if ($pts < $g['cost']) echo "你的【人脉值】不足！<br/>";
                elseif ($iid <= 0) echo "兑换道具尚未入库！<br/>";
                else {
                    PlayerDb::set($wjid, 'renmai', (string)($pts - $g['cost']));
                    ItemDb::give($wjid, $iid, $g['qty'], 'invite', 'ex');
                    echo "失去【人脉值】x" . $g['cost'] . "<br/>得到" . $g['name'] . "x" . $g['qty'] . "<br/>";
                }
            }
            echo self::a('返回上一级', 7, 31002, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'ruyi_maomao') {
            $bean = 9322;
            $mao = FuliActive::itemIdByName('〖如意毫毛〗');
            if (ItemDb::qty($wjid, $bean) < 10 || $mao <= 0) {
                echo "你的〖金豆〗不足！<br/>";
            } else {
                ItemDb::consume($wjid, $bean, 10, 'ruyi', 'maomao');
                ItemDb::give($wjid, $mao, 1, 'ruyi', 'maomao');
                echo "失去〖金豆〗x10<br/>得到〖如意毫毛〗x1<br/>";
            }
            echo self::a('返回上一级', 7, 1331, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'ruyi_recycle_rsg') {
            $id = FuliActive::itemIdByName('【神秘人参果】');
            if ($id <= 0 || ItemDb::qty($wjid, $id) < 1) echo "你的【神秘人参果】不足！<br/>";
            else {
                ItemDb::consume($wjid, $id, 1, 'ruyi', 'rsg');
                FuliActive::grantRuyi($wjid, 28);
                echo "失去【神秘人参果】x1<br/>获得如意特权！<br/>";
            }
            echo self::a('返回上一级', 7, 1331, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'fuli_go_') === 0) {
            $key = substr($arg, 8);
            if (TianlaoLock::inJail($wjid)) {
                echo TianlaoLock::denyMsg();
                echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return;
            }
            if (FuliActive::go($wjid, $key)) {
                return self::goScene($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            echo "无法传送！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if (strpos($arg, 'fuli_claim_') === 0) {
            if (!class_exists('Hxxy\\Module\\Sign\\SignInService', false)) {
                $zi = dirname(__DIR__, 3) . '/src/autoload.php';
                if (is_file($zi)) {
                    require_once $zi;
                }
            }
            $jie = \Hxxy\Module\Sign\SignInService::kai()->lingHuo((int)$wjid, (int)substr($arg, 11));
            foreach ($jie->hang as $hang) {
                echo '<font color=' . htmlspecialchars((string)$hang['se'], ENT_QUOTES, 'UTF-8') . '>'
                    . htmlspecialchars((string)$hang['wen'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            }
            echo self::a('返回福利中心', 307, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'fuli_ex_shard' || $arg === 'fuli_ex_super') {
            $r = FuliActive::exchangeTitle($wjid, $arg === 'fuli_ex_shard' ? 'shard' : 'super');
            if (is_array($r)) { foreach ($r as $line) echo $line . "<br/>"; }
            else echo $r . "<br/>";
            echo self::a('返回福利中心', 307, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        if ($arg === 'ruyi_vip_refresh' || $arg === 'ruyi_use_zone' || $arg === 'ruyi_use_enter' || $arg === 'ruyi_use_leave'
            || $arg === 'ruyi_atk_confirm' || $arg === 'ruyi_atk_fight') {
            require_once __DIR__ . '/VipLjZone.php';
            return VipLjZone::dispatch($arg, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (strpos($arg, 'ruyi_use_') === 0) {
            return self::ruyiUse($wjid, substr($arg, 9), $a1, $cmid, $cdid, $clj, $npc);
            return;
        }
        if (strpos($arg, 'fb_go_') === 0 || strpos($arg, 'fb_deny_') === 0) {
            require_once __DIR__ . '/FubenAlign.php';
            $key = (strpos($arg, 'fb_go_') === 0) ? substr($arg, 6) : substr($arg, 8);
            return FubenAlign::portalGo($wjid, $key, $a1, $cmid, $cdid, $clj, $npc);
        }
        echo "功能无法使用！<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function ruyiUse($pid, $act, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = $pid;
        if (!FuliActive::hasRuyi($pid) && $act !== 'piliang' && $act !== 'pack') {
            echo "你的条件不足！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        $day = date('Y-m-d');
        if ($act === 'portal') {
            if (FuliActive::hasRuyi($pid)) {
                echo "<font color=black>【如意传送门】</font><br/>";
                self::renderRuyiList($wjid, $a1, $cmid, $cdid, $clj, $npc);
            } else echo "只有尊贵的VIP玩家才能使用！<br/>";
        } elseif ($act === 'bless') {
            require_once __DIR__ . '/VipLjZone.php';
            if (VipLjZone::blessActive($pid)) {
                return VipLjZone::dispatch('ruyi_use_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            if (VipLjZone::claimedToday($pid)) {
                echo "今天已经领取一次了！<br/>";
            } else {
                VipLjZone::grantBless($pid);
                VipLjZone::echoBlessGot($wjid, $a1, $cmid, $cdid, $clj, $npc);
                return;
            }
        } elseif ($act === 'hp') {
            $k = 'ruyi_dan_hp_day';
            $id = FuliActive::itemIdByName('【vip仙丹(血)】');
            if (PlayerDb::get($pid, $k, '') === $day) echo "今日已经领取过了！<br/>";
            elseif ($id <= 0) echo "道具尚未入库！<br/>";
            else {
                PlayerDb::set($pid, $k, $day);
                ItemDb::give($pid, $id, 3, 'ruyi', 'dan_hp');
                echo "得到【vip仙丹(血)】x3<br/>";
            }
        } elseif ($act === 'def') {
            $k = 'ruyi_dan_def_day';
            $id = FuliActive::itemIdByName('【vip仙丹(防)】');
            if (PlayerDb::get($pid, $k, '') === $day) echo "今日已经领取过了！<br/>";
            elseif ($id <= 0) echo "道具尚未入库！<br/>";
            else {
                PlayerDb::set($pid, $k, $day);
                ItemDb::give($pid, $id, 3, 'ruyi', 'dan_def');
                echo "得到【vip仙丹(防)】x3<br/>";
            }
        } elseif ($act === 'warehouse') {
            $k = 'ruyi_wh_day';
            if (PlayerDb::get($pid, $k, '') === $day) echo "今日已经领取过了！<br/>";
            else {
                PlayerDb::set($pid, $k, $day);
                $n = (int)PlayerDb::get($pid, 'ruyi_wh_bonus', '0') + 10000;
                PlayerDb::set($pid, 'ruyi_wh_bonus', (string)$n);
                echo "仓库上限永久提升10000点！<br/>";
            }
        } elseif ($act === 'maomao') {
            $mao = FuliActive::itemIdByName('〖如意毫毛〗');
            $juan = FuliActive::itemIdByName('〖山河入场券〗');
            if ($mao <= 0 || ItemDb::qty($pid, $mao) < 1 || $juan <= 0) echo "你的〖如意毫毛〗不足！<br/>";
            else {
                ItemDb::consume($pid, $mao, 1, 'ruyi', 'shjuan');
                ItemDb::give($pid, $juan, 3, 'ruyi', 'shjuan');
                echo "失去〖如意毫毛〗x1<br/>得到〖山河入场券〗x3<br/>";
            }
        } elseif ($act === 'pack') {
            if (!FuliActive::hasRuyi($pid)) { echo "你的条件不足！<br/>"; }
            elseif (ItemDb::qty($pid, 9322) < 10) echo "你的〖金豆〗不足！<br/>";
            else {
                ItemDb::consume($pid, 9322, 10, 'ruyi', 'pack');
                $exp = 50000;
                $up = PlayerDb::addExp($pid, $exp);
                echo "失去〖金豆〗x10<br/>经验+" . $exp . "<br/>";
                if ($up) echo "恭喜你！升级了（目前等级：" . $up . "级）<br/>";
                $peach = 9408;
                if (ItemDb::def($peach)) {
                    ItemDb::give($pid, $peach, 10, 'ruyi', 'pack');
                    echo "得到【小蟠桃】x10<br/>";
                }
            }
        } elseif ($act === 'piliang') {
            $from = FuliActive::itemIdByName('【vip仙丹(防)】');
            $to = FuliActive::itemIdByName('【精致vip仙丹(防)】');
            if (!FuliActive::hasRuyi($pid) || $from <= 0 || $to <= 0 || ItemDb::qty($pid, $from) < 3) {
                echo "你的条件不足！<br/>";
            } else {
                ItemDb::consume($pid, $from, 3, 'ruyi', 'piliang');
                ItemDb::give($pid, $to, 1, 'ruyi', 'piliang');
                echo "失去【vip仙丹(防)】x3<br/>得到【精致vip仙丹(防)】x1<br/>";
            }
        } else {
            echo "你的条件不足！<br/>";
        }
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function doAccept($pid, $qid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = $pid;
        $q = QuestDb::def($qid);
        if (!$q) {
            echo "没有这个任务！<br/>";
            echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
            return;
        }
        $s = QuestDb::state($pid, $qid);
        $already = $s && $s['state'] === 'active';
        $out = array();
        if ($already && in_array($qid, self::xiyuQuestIds(), true)) {
            $ready = FeatQuest::isMulti($q) ? FeatQuest::allDone($pid, $q) : (QuestDb::progress($pid, $q) >= QuestDb::needQty($q));
            if ($ready) {
                $r = QuestDb::complete($pid, $qid);
                if ($r !== false) {
                    if (!empty($q['done_text'])) echo $q['done_text'] . "<br/>";
                    foreach ($r as $line) echo $line . "<br/>";
                    $backNpc = (int)$q['giver_npc'] > 0 ? self::legacyOf((int)$q['giver_npc']) : 0;
                    if ($backNpc) echo self::a('返回上一级', 7, $backNpc, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                    echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                    return;
                }
            }
        }
        if (!$already) {
            $r = QuestDb::acceptRef($pid, $q);
            if ($r === false) {
                echo "你现在还不能接这个任务<br/>";
                echo self::a('返回上一级', 7, (int)$q['giver_legacy'], $wjid, $a1, $cmid, $cdid, $clj, $npc);
                /* giver_legacy may not exist */
                echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
                return;
            }
            $out = $r;
        }
        $name = FuliActive::playerName($pid);
        echo QuestDb::sub($q['descr'], $name) . "<br/>";
        if ($qid === 2101 && !$already) {
            /* 接取页实录有 经验+3500，写在 accept_exp */
        }
        foreach ($out as $line) echo $line . "<br/>";
        $backNpc = (int)$q['giver_npc'] > 0 ? self::legacyOf((int)$q['giver_npc']) : 0;
        if ($backNpc) echo self::a('返回上一级', 7, $backNpc, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function doTurn($pid, $qid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = $pid;
        $q = QuestDb::def($qid);
        $r = $q ? QuestDb::complete($pid, $qid) : false;
        if ($r === false) echo "任务尚未完成！<br/>";
        else {
            if ($q && !empty($q['done_text'])) echo $q['done_text'] . "<br/>";
            else echo "完成任务" . QuestDb::title($q) . "<br/>";
            foreach ($r as $line) echo $line . "<br/>";
        }
        $backNpc = $q ? self::legacyOf((int)$q['giver_npc']) : 0;
        if ($backNpc) echo self::a('返回上一级', 7, $backNpc, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
        echo self::a('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc) . "<br/>";
    }

    public static function legacyOf($npcDefId)
    {
        $st = ItemDb::conn()->prepare('SELECT legacy_id FROM npc_def WHERE id=? LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('i', $npcDefId);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['legacy_id'] : 0;
    }
}
