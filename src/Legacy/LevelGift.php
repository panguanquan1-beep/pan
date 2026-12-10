<?php
/**
 * 场景顶上升级公告领物（参考服：红字+g1570_gth 感叹号，一次只显示下一档）。
 *
 * 已确认档位：
 *   12  公告：等级达到12级即可领取西游币100万
 *   29  公告：等级达到29级即可领取〖如意毫毛〗
 *   10  公告：等级达到10级即可领取绝版法宝
 *       领取页：继续加油！升级还有更多豪礼哟！ / 得到【海贼头子的飘逸斗篷】x1
 *   20  公告按 30 级同款句式：等级达到20级即可领取【天宫仙丹（血）】x30
 *       领取页与 30 级相同（小仙卿……继续加油！升级好礼送不停！）/ 得到【天宫仙丹(血)】x30
 *   30  等级达到30级即可领取【天宫仙丹（攻）】x30
 *       得到【天宫仙丹(攻)】x30（半角括号），领取页提示已按参考服原文写入。
 *   40  等级达到40级即可领取〖强化兵器宝石箱〗（无 xN，按 x1）
 *       得到〖强化兵器宝石箱〗x1；开箱得到三级兵器强化玉(魔)x1。
 *   50  等级达到50级即可领取【仙魔灵丹（魔）】x15
 *       领取页：小仙卿，开放的新功能体验了吗？…继续加油吧! / 得到【仙魔灵丹(魔)】x15
 *   60  领取 50 后横幅：等级达到60级即可领取【防具宝石箱】x3
 *       领取页：小仙卿，得到的【防具宝石箱】打开获得防具宝石可以镶嵌在有孔的装备中，这样就能够大幅提高你的属性了！ / 得到【防具宝石箱】x3
 *       箱子官方未打开，不编造开箱内容。
 *   65  新手礼包（65级）是背包礼包（非本横幅），见 item 9445。
 *   70  横幅：等级达到70级即可领取【仙魔灵丹（攻）】x15和〖仙魂印记〗
 *       实际发放：得到【仙魔灵丹(攻)】x10、得到〖仙魂印记〗x1（官方页文 x15、实发 x10，照录）。
 *   80  领取 70 后横幅：等级达到80级即可领取【强化防具宝石箱】x2（无领取链接）。80 档未打开，不编造。
 *       人已经到了后面确认过的档，这行就让开，不再挡住 90、99。
 *   90  等级达到90级即可领取【加持的防具宝石箱】
 *       领取页原文 / 得到【加持的防具宝石箱】x1（item 10092）。箱子不编开箱。
 *   99  等级达到99级即可领取〖灵石〗x88、【加持的防具宝石箱】、【天宫仙丹（攻）】x30
 *       得到【天宫仙丹(攻)】x30（半角括号，item 9450）、得到〖灵石〗x88（item 10116）、得到【加持的防具宝石箱】x2。
 *       九十九级系统提示另起一行，领完礼包也不撤。
 *
 * 领取一次后写入 player_kv（lvgift_10 / lvgift_20 / … / lvgift_70 / lvgift_90 / lvgift_99）。
 */
class LevelGift
{
    const PAGE_CLAIM = 797;

    const SPIRIT_LOCK = '系统:你已经达到99级，由于灵气封锁，你无法继续升级了，如果需要继续升级，请在【双龙桥】区域所属【阵营指挥部】兑换【天道飞升丹】突破等级的限制！（PS：天宫接引殿 接引仙子处兑换可传送至【双龙桥】区域）';

    public static function tiers()
    {
        return array(
            10 => array(
                'need' => 10,
                'banner' => '等级达到10级即可领取绝版法宝',
                'items' => array(
                    array('id' => 9452, 'qty' => 1, 'gain' => '【海贼头子的飘逸斗篷】x1'),
                ),
                'tips' => array(
                    '继续加油！升级还有更多豪礼哟！',
                ),
            ),
            12 => array(
                'need' => 12,
                'banner' => '等级达到12级即可领取西游币100万',
                'items' => array(),
                'coins' => 1000000,
                'tips' => array(),
            ),
            20 => array(
                'need' => 20,
                'banner' => '等级达到20级即可领取【天宫仙丹（血）】x30',
                'items' => array(
                    array('id' => 9453, 'qty' => 30, 'gain' => '【天宫仙丹(血)】x30'),
                ),
                'tips' => array(
                    '小仙卿，你刚刚得到的【仙丹】使用后就会永久提升你的属性上限咯！快点打开背包使用吧！（提升HP上限类的丹药需要在重新登录游戏或者升级才能够生效）',
                    '继续加油！升级好礼送不停！',
                ),
            ),
            29 => array(
                'need' => 29,
                'banner' => '等级达到29级即可领取〖如意毫毛〗',
                'items' => array(
                    array('name' => '〖如意毫毛〗', 'qty' => 1, 'gain' => '〖如意毫毛〗x1'),
                ),
                'tips' => array(),
            ),
            30 => array(
                'need' => 30,
                'banner' => '等级达到30级即可领取【天宫仙丹（攻）】x30',
                'items' => array(
                    array('id' => 9450, 'qty' => 30, 'gain' => '【天宫仙丹(攻)】x30'),
                ),
                'tips' => array(
                    '小仙卿，你刚刚得到的【仙丹】使用后就会永久提升你的属性上限咯！快点打开背包使用吧！（提升HP上限类的丹药需要在重新登录游戏或者升级才能够生效）',
                    '继续加油！升级好礼送不停！',
                ),
            ),
            40 => array(
                'need' => 40,
                'banner' => '等级达到40级即可领取〖强化兵器宝石箱〗',
                'items' => array(
                    array('id' => 9451, 'qty' => 1, 'gain' => '〖强化兵器宝石箱〗x1'),
                ),
                'tips' => array(),
            ),
            50 => array(
                'need' => 50,
                'banner' => '等级达到50级即可领取【仙魔灵丹（魔）】x15',
                'items' => array(
                    array('id' => 10300, 'qty' => 15, 'gain' => '【仙魔灵丹(魔)】x15'),
                ),
                'tips' => array(
                    '小仙卿，开放的新功能体验了吗？在做主线任务需要一定等级时，就去尝试下新功能吧！（副本，每日，赏金等等，更多内容查看【未接】任务）继续加油吧!',
                ),
            ),
            60 => array(
                'need' => 60,
                'banner' => '等级达到60级即可领取【防具宝石箱】x3',
                'items' => array(
                    array('id' => 10653, 'qty' => 3, 'gain' => '【防具宝石箱】x3'),
                ),
                'tips' => array(
                    '小仙卿，得到的【防具宝石箱】打开获得防具宝石可以镶嵌在有孔的装备中，这样就能够大幅提高你的属性了！',
                ),
            ),
            70 => array(
                'need' => 70,
                'banner' => '等级达到70级即可领取【仙魔灵丹（攻）】x15和〖仙魂印记〗',
                'items' => array(
                    array('id' => 10552, 'qty' => 10, 'gain' => '【仙魔灵丹(攻)】x10'),
                    array('id' => 10122, 'qty' => 1, 'gain' => '〖仙魂印记〗x1'),
                ),
                'tips' => array(),
            ),
            80 => array(
                'need' => 80,
                'banner' => '等级达到80级即可领取【强化防具宝石箱】x2',
                'items' => array(),
                'tips' => array(),
                'no_claim' => true,
            ),
            90 => array(
                'need' => 90,
                'banner' => '等级达到90级即可领取【加持的防具宝石箱】',
                'items' => array(
                    array('id' => 10092, 'qty' => 1, 'gain' => '【加持的防具宝石箱】x1'),
                ),
                'tips' => array(
                    '这【加持的防具宝石箱】可是传说中的宝物，使用获得的全都是高级的防具宝石哟！更有几率得到传说中的源系列宝石，附加的属性更是无比强大!',
                ),
            ),
            99 => array(
                'need' => 99,
                'banner' => '等级达到99级即可领取〖灵石〗x88、【加持的防具宝石箱】、【天宫仙丹（攻）】x30',
                'items' => array(
                    array('id' => 9450, 'qty' => 30, 'gain' => '【天宫仙丹(攻)】x30'),
                    array('id' => 10116, 'qty' => 88, 'gain' => '〖灵石〗x88'),
                    array('id' => 10092, 'qty' => 2, 'gain' => '【加持的防具宝石箱】x2'),
                ),
                'tips' => array(
                    '小仙卿，你现在应该已经感受到了，想要继续突破，只有进入【阵营】参加【仙魔大战】了！',
                    '你可以去【天宫】-【接引殿】，选择阵营参与战斗，获得法宝坐骑等等更多挑战！',
                    '对了【仙魔大战征集令】可以在你背包中的【新手礼包】获得！',
                    '小仙卿，开始全新的西游之旅吧！',
                    '持神兵利器，降五爪金龙，携爱行走西游路！',
                    '幻想西游！',
                    'http://3gyx.cn',
                    'http://3gqq.net.cn',
                ),
            ),
        );
    }

    public static function kvKey($lv)
    {
        return 'lvgift_' . (int)$lv;
    }

    public static function claimed($pid, $lv)
    {
        class_exists('PlayerDb');
        return PlayerDb::get((int)$pid, self::kvKey($lv), '') === '1';
    }

    /**
     * 下一档已有确认公告、且尚未领取的档位；没有则 null。
     * 80 这种不能领的档会挡住后面。人已经到了后面某一档的等级，这道墙就让开。
     */
    public static function nextTier($pid, $playerLv = 0)
    {
        $tiers = self::tiers();
        $order = array_keys($tiers);
        $count = count($order);
        $playerLv = (int)$playerLv;
        for ($i = 0; $i < $count; $i++) {
            $lv = $order[$i];
            $t = $tiers[$lv];
            if ($t['banner'] === '') {
                continue;
            }
            if (self::claimed($pid, $lv)) {
                continue;
            }
            if (!empty($t['no_claim']) && self::laterTierReached($tiers, $order, $i, $playerLv)) {
                continue;
            }
            $t['lv'] = (int)$lv;
            return $t;
        }
        return null;
    }

    private static function laterTierReached($tiers, $order, $index, $playerLv)
    {
        $count = count($order);
        for ($j = $index + 1; $j < $count; $j++) {
            $later = $tiers[$order[$j]];
            if ($later['banner'] === '' || !empty($later['no_claim'])) {
                continue;
            }
            if ($playerLv >= (int)$later['need']) {
                return true;
            }
        }
        return false;
    }

    /**
     * 画在场景最顶部（地名 / 系统主线提示之前）。
     * 不到等级只显示红字；到了且未领再追加「领取」链接。
     */
    public static function renderBanner($pid, $a1, &$cmid, &$cdid, &$clj, &$npc, $playerLv)
    {
        $t = self::nextTier($pid, $playerLv);
        if ($t !== null) {
            class_exists('RefImg');
            $img = RefImg::tag('g1570_gth', '感叹号');
            echo '<font color="red">' . $img . htmlspecialchars($t['banner'], ENT_QUOTES, 'UTF-8') . '</font><br/>';
            $canClaim = (int)$playerLv >= (int)$t['need'];
            $hasPay = !empty($t['items']) || !empty($t['coins']);
            if (!empty($t['no_claim']) || !$hasPay) {
                $canClaim = false;
            }
            if ($canClaim) {
                $cmid++;
                $cdid[] = $cmid;
                $clj[] = self::PAGE_CLAIM;
                $npc[] = (int)$t['lv'];
                echo "<a href='xy.php?uid=$pid&&cmd=$cmid&&sid=$a1'>领取</a><br/>";
            }
        }
        self::renderSpiritLock($pid, $playerLv);
        // 127：官方 1155 之后系统提示，直到患难之交（1156）完成
        self::renderMainlineHint((int)$pid);
    }

    /** 九十九级灵气封锁。超过 99 级，或已经吃过天道飞升丹（上限已解开），就不再提示。 */
    public static function renderSpiritLock($pid, $playerLv)
    {
        $playerLv = (int)$playerLv;
        if ($playerLv < 99 || $playerLv > 99) {
            return;
        }
        class_exists('PlayerDb');
        if (class_exists('PlayerDb', false) && PlayerDb::levelCap((int)$pid) > 99) {
            return;
        }
        echo '<font color="red">' . htmlspecialchars(self::SPIRIT_LOCK, ENT_QUOTES, 'UTF-8') . '</font><br/>';
    }

    /** 系统：[主线]等级达到35级后在白虎大街跟被打书生说话！ */
    public static function renderMainlineHint($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !class_exists('ItemDb')) {
            return;
        }
        $db = ItemDb::conn();
        if (!$db) {
            return;
        }
        $st = $db->prepare("SELECT state FROM player_quest WHERE player_id=? AND quest_id=1156 LIMIT 1");
        if (!$st) {
            return;
        }
        $st->bind_param('i', $pid);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        $show = false;
        if ($row) {
            $show = ($row['state'] !== 'done');
        } else {
            $st = $db->prepare("SELECT state FROM player_quest WHERE player_id=? AND quest_id=1155 LIMIT 1");
            if ($st) {
                $st->bind_param('i', $pid);
                $st->execute();
                $res = $st->get_result();
                $row = $res ? $res->fetch_assoc() : null;
                $st->close();
                if ($row && $row['state'] === 'done') {
                    $show = true;
                }
            }
        }
        if ($show) {
            echo '系统：[主线]等级达到35级后在白虎大街跟被打书生说话！<br/>';
        }
    }

    /**
     * 领取一档。成功返回 tips/gains；等级不够、已领过、档位未知则不发奖、不编造文案。
     * 物品和领取标记在同一把背包锁、同一笔事务里提交或一起撤回。
     */
    public static function claim($pid, $lv)
    {
        class_exists('PlayerDb');
        $pid = (int)$pid;
        $lv = (int)$lv;
        $out = array('ok' => false, 'tips' => array(), 'gains' => array());
        $tiers = self::tiers();
        $coinsAsk = isset($tiers[$lv]['coins']) ? (int)$tiers[$lv]['coins'] : 0;
        if (!isset($tiers[$lv]) || !empty($tiers[$lv]['no_claim']) || (empty($tiers[$lv]['items']) && $coinsAsk <= 0)) {
            return $out;
        }
        $t = $tiers[$lv];

        $zt = new iniFile('ache/' . $pid . '/zt.ini');
        $playerLv = (int)$zt->getItem('玩家信息', '等级');
        if ($playerLv < (int)$t['need']) {
            return $out;
        }
        if (self::claimed($pid, $lv)) {
            return $out;
        }

        $bag = \Hxxy\Player\BagService::kai();
        if (!$bag->suoWan($pid)) {
            return $out;
        }
        try {
            $bag->kaiShiWu();
            $db = $bag->lianJie();
            $key = self::kvKey($lv);
            $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
                ->execute(array($pid, $key, '0'));
            $cha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1 FOR UPDATE');
            $cha->execute(array($pid, $key));
            if ((string)$cha->fetchColumn() === '1') {
                $bag->tiJiaoWu();
                return $out;
            }
            $gains = array();
            foreach ($t['items'] as $it) {
                $id = isset($it['id']) ? (int)$it['id'] : 0;
                if ($id <= 0 && !empty($it['name'])) {
                    $zhao = $db->prepare('SELECT id FROM item_def WHERE name = ? ORDER BY id LIMIT 1');
                    $zhao->execute(array($it['name']));
                    $id = (int)$zhao->fetchColumn();
                }
                $qty = (int)$it['qty'];
                if ($id <= 0 || $qty <= 0 || $bag->faDaoJu($pid, $id, (string)$qty, 'lvgift:' . $lv) !== 'ok') {
                    $bag->cheHuiWu();
                    return $out;
                }
                $gains[] = '得到' . $it['gain'];
            }
            $coins = isset($t['coins']) ? (int)$t['coins'] : 0;
            if ($coins > 0) {
                $ck = 'xiyou_coin';
                $db->prepare('INSERT INTO player_kv (player_id, k, v) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE v = v')
                    ->execute(array($pid, $ck, '0'));
                $ccha = $db->prepare('SELECT v FROM player_kv WHERE player_id = ? AND k = ? LIMIT 1 FOR UPDATE');
                $ccha->execute(array($pid, $ck));
                $cur = $ccha->fetchColumn();
                $cur = ($cur === false || $cur === null || $cur === '') ? '0' : (string)$cur;
                $new = function_exists('bcadd') ? bcadd($cur, (string)$coins, 0) : (string)((int)$cur + $coins);
                $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ?')
                    ->execute(array($new, $pid, $ck));
                $gains[] = '得到西游币x' . $coins;
            }
            if (!$gains) {
                $bag->cheHuiWu();
                return $out;
            }
            $gai = $db->prepare('UPDATE player_kv SET v = ? WHERE player_id = ? AND k = ? AND v <> ?');
            $gai->execute(array('1', $pid, $key, '1'));
            if ($gai->rowCount() !== 1) {
                $bag->cheHuiWu();
                return $out;
            }
            $bag->tiJiaoWu();
            $out['ok'] = true;
            $out['tips'] = $t['tips'];
            $out['gains'] = $gains;
            return $out;
        } catch (\Throwable $e) {
            $bag->cheHuiWu();
            return $out;
        } finally {
            $bag->jieWan($pid);
        }
    }
}
