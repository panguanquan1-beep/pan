<?php

declare(strict_types=1);

namespace Hxxy\Module\House;

/**
 * 大管家家具。参考号截图：链接是下一档的名字，买完这一档链接换成再下一档，满级后链接消失。
 * 房间里显示已经买下的那一档名字。属性按每一档的增量累加，和管家页底部的总数一致。
 * 木雕门神和虎骨门神之间、九天揽月灯之后各有一档，截图只有成功短页，没有名单。
 */
final class GuanJiaJiaJu
{
    public static function echoTalk($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc)
    {
        self::hua((int) $wjid, static function ($wen, $ye, $hao) use ($wjid, $sid, &$cmid, &$cdid, &$clj, &$npc) {
            return HouseKeeper::link($wen, (int) $ye, $hao, $cmid, $cdid, $clj, $npc, $wjid, $sid, 'blue');
        }, array(), false);
    }

    /** @param list<string> $tip @param callable(string,int,int):string $lian */
    public static function hua(int $playerId, callable $lian, array $tip, bool $maiCheng): void
    {
        foreach ($tip as $hang) {
            $hang = (string) $hang;
            if ($hang === '') {
                echo '<br>';
                continue;
            }
            echo '<font color=black>' . self::zhuan($hang) . '</font><br>';
        }
        echo '<font color=black>大管家：后续家具即将开放…</font><br>';
        echo '<font color=black>大管家：主人，在我这里可以购买升级各种家具，涵盖房屋各区域，从普通陈设到仙品摆件应有尽有，助力装扮府邸、彰显身份，还能解锁专属府邸加成哦。</font><br>';
        $deng = self::dengJi($playerId);
        $anFang = array();
        foreach (self::cao() as $cao) {
            $anFang[$cao['room']][] = $cao;
        }
        foreach (self::fangJian() as $ma => $biao) {
            echo '<font color=black>' . self::zhuan($biao) . '|</font>';
            foreach ($anFang[$ma] ?? array() as $cao) {
                $ji = (int) ($deng[(int) $cao['id']] ?? 0);
                if ($ji >= count($cao['tiers'])) {
                    continue;
                }
                $ming = (string) $cao['tiers'][$ji]['name'];
                echo $lian($ming, 158, 88000 + (int) $cao['id']);
                echo '<font color=black>|</font>';
            }
            echo '<br>';
        }
        $quan = HouseKeeper::ownedRow($playerId, FurnitureBook::scepterOrigId());
        if (is_array($quan)) {
            $qJi = (int) ($quan['furniture_level'] ?? 1);
            $qDing = FurnitureBook::scepterSafetyLevelCap();
            $qMing = FurnitureBook::scepterDisplayName($qJi);
            echo '<font color=black>神兵|</font>';
            echo '<font color=black>' . self::zhuan($qMing) . '</font>';
            echo '<font color=black>|</font>' . $lian('查看', 161, FurnitureBook::scepterOrigId());
            if ($qJi < $qDing) {
                echo '<font color=black>|</font>' . $lian('升级', 164, FurnitureBook::scepterOrigId());
            }
            echo '<br>';
        }
        echo '<font color=black>----------------------</font><br>';
        echo '<font color=black>目前住宅已经为你提升属性如下:</font><br>';
        $zong = self::heJi($deng);
        self::jia($zong, self::quanZhangYuan($playerId));
        echo '<font color=black>生命上限:' . $zong['hp'] . ' 内力上限:' . $zong['mp'] . '</font><br>';
        echo '<font color=black>物理攻击:' . $zong['atk'] . ' 魔法攻击:' . $zong['matk'] . '</font><br>';
        echo '<font color=black>防御上限:' . $zong['def'] . '</font><br>';
        echo '<font color=black>攻击元素:冰+' . $zong['atk_ice'] . ' 火+' . $zong['atk_fire'] . ' 雷+' . $zong['atk_thunder'] . '</font><br>';
        echo '<font color=black>防御元素:冰+' . $zong['def_ice'] . ' 火+' . $zong['def_fire'] . ' 雷+' . $zong['def_thunder'] . '</font><br>';
        echo '<font color=black>独立防御:' . $zong['ind_def'] . '</font><br>';
        echo '<font color=black>独立攻击:' . $zong['ind_atk'] . '</font><br>';
        echo '<font color=black>----------------------</font><br>';
        if ($maiCheng) {
            echo $lian('返回游戏', 2, 0) . '<br>';
            echo $lian('返回场景', 2, 0) . '<br>';
        } else {
            echo $lian('返回上一级', 2, 0) . '<br>';
            echo $lian('返回游戏', 2, 0) . '<br>';
        }
    }

    /** @return array{ok:bool,tip:list<string>} */
    public static function mai(int $playerId, int $caoId): array
    {
        $shi = array('ok' => false, 'tip' => array('未获取到住宅信息请联系gm进行解决'));
        $fang = HouseKeeper::requireOwnerHouse($playerId);
        if (!is_array($fang)) {
            return $shi;
        }
        $cao = self::zhao($caoId);
        if ($cao === null) {
            $shi['tip'] = array('未获取到家具信息请联系gm进行解决');
            return $shi;
        }
        $db = HouseKeeper::ku();
        $db->begin_transaction();
        $deng = self::suoDeng($db, $playerId);
        $ji = (int) ($deng[$caoId] ?? 0);
        if ($ji >= count($cao['tiers'])) {
            $db->rollback();
            $shi['tip'] = array('这件家具已经满级');
            return $shi;
        }
        $dang = $cao['tiers'][$ji];
        $yin = self::shu((string) $dang['silver']);
        $cai = $dang['items'];
        if ((int) $dang['beans'] > 0) {
            $cai[] = array('name' => '〖金豆〗', 'qty' => (int) $dang['beans']);
        }
        $que = array('对不起！' . ($ji > 0 ? '升级' : '购买') . $dang['name'] . '需要：' . implode('，', self::xuYaoHang($dang)));
        if (self::bi($yin, '0') > 0 && !self::kouYin($db, $playerId, $yin)) {
            $db->rollback();
            $shi['tip'] = $que;
            return $shi;
        }
        if ($cai !== array()) {
            $fei = array();
            foreach ($cai as $yi) {
                $fei[] = array('name' => $yi['name'], 'qty' => (int) $yi['qty'], 'item_id' => self::wuPinId($db, (string) $yi['name']));
            }
            foreach ($fei as $yi) {
                if ((int) $yi['item_id'] <= 0) {
                    $db->rollback();
                    $shi['tip'] = $que;
                    return $shi;
                }
            }
            if (!HouseKeeper::deductCosts($playerId, $fei, 'guanjia_jiaju', false)) {
                $db->rollback();
                $shi['tip'] = $que;
                return $shi;
            }
        }
        $deng[$caoId] = $ji + 1;
        if (!self::xieDeng($db, $playerId, $deng)) {
            $db->rollback();
            $shi['tip'] = array('购买失败');
            return $shi;
        }
        $db->commit();
        HouseKeeper::clearZtt($playerId);
        $tip = $dang['banner'];
        if (self::bi($yin, '0') > 0) {
            $tip[] = '银两-' . $yin;
        }
        foreach ($cai as $yi) {
            $tip[] = '失去' . $yi['name'] . 'x' . (int) $yi['qty'];
        }
        return array('ok' => true, 'tip' => $tip);
    }

    /** @return array{yang:string,ming:string,biao:string,hang:list<string>,an:string,que:int,tip:list<string>} */
    public static function yuLan(int $playerId, int $caoId): array
    {
        $kong = array(
            'yang' => 'sheng', 'ming' => '', 'biao' => '', 'hang' => array('未获取到家具信息请联系gm进行解决'),
            'an' => '', 'que' => 0, 'tip' => array(),
        );
        $cao = self::zhao($caoId);
        if ($cao === null) {
            return $kong;
        }
        $deng = self::dengJi($playerId);
        $ji = (int) ($deng[$caoId] ?? 0);
        if ($ji >= count($cao['tiers'])) {
            $kong['hang'] = array('这件家具已经满级');
            return $kong;
        }
        $dang = $cao['tiers'][$ji];

        return array(
            'yang' => 'sheng',
            'ming' => (string) $dang['name'],
            'biao' => $ji > 0 ? '升级需要：' : '购买需要：',
            'hang' => self::xuYaoHang($dang),
            'an' => $ji > 0 ? '升级' : '购买',
            'que' => 89000 + $caoId,
            'tip' => array(),
        );
    }

    /** @param array<string,mixed> $dang @return list<string> */
    private static function xuYaoHang(array $dang): array
    {
        $hang = array();
        $yin = self::shu((string) $dang['silver']);
        if (self::bi($yin, '0') > 0) {
            $hang[] = '银两x' . $yin;
        }
        foreach ($dang['items'] as $yi) {
            $hang[] = (string) $yi['name'] . 'x' . (int) $yi['qty'];
        }
        if ((int) $dang['beans'] > 0) {
            $hang[] = '〖金豆〗x' . (int) $dang['beans'];
        }
        if ($hang === array()) {
            $hang[] = '无';
        }
        return $hang;
    }

    /** @return list<array{code:string,name:string}> */
    public static function roomPieces(int $ownerId, string $room): array
    {
        $deng = self::dengJi($ownerId);
        $lie = array();
        foreach (self::cao() as $cao) {
            if ($cao['room'] !== $room) {
                continue;
            }
            $ji = (int) ($deng[(int) $cao['id']] ?? 0);
            if ($ji <= 0) {
                continue;
            }
            $dang = $cao['tiers'][$ji - 1];
            if (!empty($dang['hide'])) {
                continue;
            }
            $ming = (string) ($dang['scene'] !== '' ? $dang['scene'] : $dang['name']);
            $lie[] = array('code' => 'gj_' . (int) $cao['id'], 'name' => $ming, 'xu' => (int) $cao['id']);
        }
        $shun = array(2, 1, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15);
        usort($lie, static function ($a, $b) use ($shun) {
            $ia = array_search((int) $a['xu'], $shun, true);
            $ib = array_search((int) $b['xu'], $shun, true);
            $ia = $ia === false ? 99 : $ia;
            $ib = $ib === false ? 99 : $ib;
            return $ia <=> $ib;
        });
        return $lie;
    }

    /** @return array{ming:string,hang:list<string>} */
    public static function xiangQing(int $viewerId, string $code): array
    {
        $kong = array('ming' => '', 'hang' => array('未获取到家具信息请联系gm进行解决'));
        $fang = HouseKeeper::currentHouse($viewerId);
        $zhu = is_array($fang) && isset($fang['owner_player_id']) ? (int) $fang['owner_player_id'] : $viewerId;
        $id = (int) substr($code, 3);
        $cao = self::zhao($id);
        if ($cao === null) {
            return $kong;
        }
        $deng = self::dengJi($zhu);
        $ji = (int) ($deng[$id] ?? 0);
        if ($ji <= 0) {
            return $kong;
        }
        $dang = $cao['tiers'][$ji - 1];
        $ming = (string) ($dang['scene'] !== '' ? $dang['scene'] : $dang['name']);
        $he = self::kong();
        for ($i = 0; $i < $ji; $i++) {
            self::jia($he, $cao['tiers'][$i]['gain']);
        }
        return array('ming' => $ming, 'hang' => self::shuXingHang($he));
    }

    public static function dian(int $viewerId, string $code): string
    {
        $fang = HouseKeeper::currentHouse($viewerId);
        $zhu = is_array($fang) && isset($fang['owner_player_id']) ? (int) $fang['owner_player_id'] : $viewerId;
        $id = (int) substr($code, 3);
        $cao = self::zhao($id);
        if ($cao === null) {
            return '未获取到家具信息请联系gm进行解决';
        }
        $deng = self::dengJi($zhu);
        $ji = (int) ($deng[$id] ?? 0);
        if ($ji <= 0) {
            return '未获取到家具信息请联系gm进行解决';
        }
        $ye = self::xiangQing($viewerId, $code);
        if ($ye['hang'] === array()) {
            return $ye['ming'];
        }
        return $ye['ming'] . "\n" . implode("\n", $ye['hang']);
    }

    /** @param array<string,int> $he @return list<string> */
    private static function shuXingHang(array $he): array
    {
        $hang = array();
        if ($he['hp'] > 0) {
            $hang[] = '你已经领取了本属性祝福，生命上限提升' . $he['hp'] . '点！';
        }
        if ($he['mp'] > 0) {
            $hang[] = '内力上限+' . $he['mp'];
        }
        if ($he['atk'] > 0) {
            $hang[] = '该家具物理攻击+' . $he['atk'];
        }
        if ($he['matk'] > 0) {
            $hang[] = '你已经获得了本属性祝福，魔法攻击提升' . $he['matk'] . '点！';
        }
        if ($he['def'] > 0) {
            $hang[] = '该家具 防御+' . $he['def'];
        }
        if ($he['atk_ice'] > 0 || $he['atk_fire'] > 0 || $he['atk_thunder'] > 0) {
            $hang[] = '攻击元素:冰+' . $he['atk_ice'] . ' 火+' . $he['atk_fire'] . ' 雷+' . $he['atk_thunder'];
            $hang[] = '防御元素:冰+' . $he['def_ice'] . ' 火+' . $he['def_fire'] . ' 雷+' . $he['def_thunder'];
        }
        if ($he['ind_def'] > 0) {
            $hang[] = '独立防御+' . $he['ind_def'];
        }
        return $hang;
    }

    /** @return array<string,int> */
    private static function quanZhangYuan(int $playerId): array
    {
        $kong = array(
            'atk_ice' => 0, 'atk_fire' => 0, 'atk_thunder' => 0,
            'def_ice' => 0, 'def_fire' => 0, 'def_thunder' => 0,
        );
        if ($playerId <= 0 || !class_exists('HouseFurniture')) {
            return $kong;
        }
        $hang = \HouseFurniture::playerScepterRow($playerId);
        if (!is_array($hang) || empty($hang['is_placed'])) {
            return $kong;
        }
        $ji = (int) $hang['furniture_level'];
        if ($ji < 1) {
            return $kong;
        }
        return FurnitureBook::scepterAttrs($ji);
    }

    /** @param array<string,int|float> $bonus */
    public static function heRu(int $playerId, array &$bonus): void
    {
        $he = self::heJi(self::dengJi($playerId));
        foreach ($he as $jian => $zhi) {
            if (!isset($bonus[$jian])) {
                $bonus[$jian] = 0;
            }
            $bonus[$jian] += $zhi;
        }
    }

    /** @param array<int,int> $deng @return array<string,int> */
    public static function heJi(array $deng): array
    {
        $he = self::kong();
        foreach (self::cao() as $cao) {
            $ji = (int) ($deng[(int) $cao['id']] ?? 0);
            $ding = count($cao['tiers']);
            if ($ji > $ding) {
                $ji = $ding;
            }
            for ($i = 0; $i < $ji; $i++) {
                self::jia($he, $cao['tiers'][$i]['gain']);
            }
        }
        return $he;
    }

    /** @return array<string,string> */
    private static function fangJian(): array
    {
        return array(
            'hall' => '大厅',
            'master' => '主人房',
            'training' => '演武厅',
            'butler' => '管家房',
            'fishing' => '钓鱼阁',
            'alchemy' => '炼丹室',
            'study' => '书房',
            'bath' => '浴室',
        );
    }

    /** @return list<array{id:int,room:string,tiers:list<array<string,mixed>>}> */
    private static function cao(): array
    {
        static $lie = null;
        if ($lie !== null) {
            return $lie;
        }
        $san = self::sanSe();
        $cai = self::sanCai();
        $lie = array(
            self::caoYi(1, 'hall', array(
                self::dang('八卦宝石镜', array('购买成功!'), array('matk' => 340), '150000000'),
                self::dang('太极宝石镜', array('购买成功!'), array('matk' => 920), '500000000', $san),
                self::dang('无极宝石镜', array('购买成功!'), array('matk' => 1628), '1500000000', $cai),
                self::dang('天晶宝石镜', array('升级成功'), array('matk' => 8800), '5000000000', array(array('name' => '〖魔攻强化精魄〗', 'qty' => 100))),
                self::dang('混沌宝石镜', array('升级成功', '魔攻+11000'), array('matk' => 11000), '0', array(), 150),
                self::dang('琉璃宝石镜', array('升级成功，魔攻+22000'), array('matk' => 22000), '0', array(), 350),
                self::dang('楚音宝石镜', array('升级成功', '魔法攻击+44000'), array('matk' => 44000), '0', array(), 800),
            )),
            self::caoYi(2, 'hall', array(
                self::dang('豹纹宝石屏风', array('购买成功!'), array('atk' => 986), '150000000'),
                self::dang('虎纹宝石屏风', array('购买成功!'), array('atk' => 1149), '500000000', $san),
                self::dang('龙纹宝石屏风', array('购买成功!'), array('atk' => 2794), '1500000000', $cai),
                self::dang('凤麟宝石屏风', array('升级成功'), array('atk' => 14400), '5000000000', array(array('name' => '〖物攻强化精魄〗', 'qty' => 100))),
                self::dang('麒麟宝石屏风', array('升级成功', '物理攻击+19000'), array('atk' => 19000), '0', array(), 150),
                self::dang('玄武宝石屏风', array('升级成功', '物理攻击+38000'), array('atk' => 38000), '0', array(), 350),
                self::dang('祥云宝石屏风', array('升级成功', '物理攻击+76000'), array('atk' => 76000), '0', array(), 800),
            )),
            self::caoYi(3, 'hall', array(
                self::dang('上联：寒尽桃花嫩', array('购买成功!'), array('hp' => 8888), '150000000'),
                self::dang('上联：春满人间百花吐艳', array('购买成功!'), array('hp' => 10000), '500000000', $san),
                self::dang('上联：忽闻春风吹绿千枝柳', array('购买成功!'), array('hp' => 20000), '1500000000', $cai),
                self::dang('上联：天地和顺家添财', array('升级成功'), array('hp' => 30000), '5000000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 20), array('name' => '〖凝结的气息〗', 'qty' => 666))),
                self::dang('上联：门迎四海千重福', array('升级成功'), array('hp' => 50000), '25000000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 100), array('name' => '〖凝结的气息〗', 'qty' => 2666))),
                self::dang('上联：瑞雪纷纷落福地', array('升级成功', '血量上限+100000'), array('hp' => 100000), '0', array(), 150),
                self::dang('上联：红梅傲雪庆丰年', array('升级成功', '血量上限+200000'), array('hp' => 200000), '0', array(), 350),
                self::dang('上联：金蛇献瑞迎新春', array('升级成功', '血量上限+400000'), array('hp' => 400000), '0', array(), 800),
            )),
            self::caoYi(4, 'hall', array(
                self::dang('下联：春归柳叶新', array('购买成功!'), array('hp' => 8888), '150000000'),
                self::dang('下联：福临小院四季常安', array('购买成功!'), array('hp' => 10000), '500000000', $san),
                self::dang('下联：且听时雨催红万树花', array('购买成功!'), array('hp' => 20000), '1500000000', $cai),
                self::dang('下联：平安如意人多福', array('升级成功'), array('hp' => 30000), '500000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 20), array('name' => '〖凝结的气息〗', 'qty' => 666))),
                self::dang('下联：户纳乾坤万里财', array('升级成功'), array('hp' => 50000), '2500000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 100), array('name' => '〖凝结的气息〗', 'qty' => 2666))),
                self::dang('下联：喜庆气氛齐盈盈', array('升级成功', '血量上限+100000'), array('hp' => 100000), '0', array(), 150),
                self::dang('下联：绿柳迎春舞东风', array('升级成功', '血量上限+200000'), array('hp' => 200000), '0', array(), 350),
                self::dang('下联：瑞气盈门接福来', array('升级成功', '血量上限+400000'), array('hp' => 400000), '0', array(), 800),
            )),
            self::caoYi(5, 'hall', array(
                self::dang('横批：万象更新', array('购买成功!'), array('hp' => 8888), '150000000'),
                self::dang('横批：欢度春节', array('购买成功!'), array('hp' => 10000), '500000000', $san),
                self::dang('横批：春回大地', array('购买成功!'), array('hp' => 20000), '1500000000', $cai),
                self::dang('横批：四季平安', array('升级成功!'), array('hp' => 30000), '5000000000', array(array('name' => '〖凝结的气息〗', 'qty' => 666), array('name' => '〖生命强化精魄〗', 'qty' => 20))),
                self::dang('横批：财福万千', array('升级成功!'), array('hp' => 50000), '25000000000', array(array('name' => '〖凝结的气息〗', 'qty' => 2666), array('name' => '〖生命强化精魄〗', 'qty' => 100))),
                self::dang('横批：春意盎然', array('升级成功', '血量上限+100000'), array('hp' => 100000), '0', array(), 150),
                self::dang('横批：新春快乐', array('升级成功', '血量上限+200000'), array('hp' => 200000), '0', array(), 350),
                self::dang('横批：蛇年大吉', array('升级成功', '血量上限+400000'), array('hp' => 400000), '0', array(), 800),
            )),
            self::caoYi(6, 'hall', array(
                self::dang('符纸门神', array('购买成功!', 'HP上限+8888'), array('hp' => 8888), '150000000'),
                self::dang('木雕门神', array('升级成功!', 'HP上限+10000'), array('hp' => 10000), '5000000000', array(array('name' => '〖凝结的气息〗', 'qty' => 666), array('name' => '【如意石】', 'qty' => 15), array('name' => '〖生命强化精魄〗', 'qty' => 15))),
                // 这一档的成功页只有 HP上限+50000 和金豆x50，名单被两张短页跳过。
                self::dang('石雕门神', array('升级成功!', 'HP上限+50000'), array('hp' => 50000), '0', array(), 50),
                self::dang('虎骨门神', array('升级成功!', 'HP上限+100000'), array('hp' => 100000), '0', array(), 150),
                self::dang('龙角门神', array('升级成功!', 'HP上限+200000'), array('hp' => 200000), '0', array(), 350),
                self::dang('铜框门神', array('升级成功!', 'HP上限+350000'), array('hp' => 350000), '0', array(), 750),
                self::dang('铁叶门神', array('升级成功!', 'HP上限+700000'), array('hp' => 700000), '0', array(), 1700),
                self::dang('琉璃门神', array('升级成功!', 'HP上限+1400000'), array('hp' => 1400000), '0', array(), 3500),
            )),
            self::caoYi(7, 'hall', array(
                self::dang('松竹迎客图', array('购买成功!'), array('def' => 3640), '150000000'),
                self::dang('福禄迎客图', array('购买成功!'), array('def' => 4204), '500000000', $san),
                self::dang('八仙迎客图', array('购买成功!'), array('def' => 9500), '1500000000', $cai),
                self::dang('三圣迎客图', array('升级成功'), array('def' => 51422), '5000000000', array(array('name' => '〖防御强化精魄〗', 'qty' => 70))),
                self::dang('仙鹿迎客图', array('升级成功，防御+60000'), array('def' => 60000), '0', array(), 350),
                self::dang('罗汉迎客图', array('升级成功，防御+120000'), array('def' => 120000), '0', array(), 800),
                // 买下后大厅仍写罗汉迎客图。
                self::dang('嫦娥迎客图', array('升级成功，防御+240000'), array('def' => 240000), '0', array(), 1700, '罗汉迎客图'),
            )),
            self::caoYi(8, 'master', array(
                self::dang('馨香珊瑚床', array('购买成功!'), array('hp' => 99999), '6000000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 100))),
                self::dang('紫檀雕花床', array('升级成功'), array('hp' => 80000), '26000000000', array(array('name' => '〖生命强化精魄〗', 'qty' => 200))),
                self::dang('金丝楠木床', array('升级成功', 'HP+120000'), array('hp' => 120000), '0', array(), 150),
                self::dang('乌金流云床', array('升级成功', 'HP+240000'), array('hp' => 240000), '0', array(), 350),
                self::dang('玉髓凝香床', array('升级成功', 'HP+480000'), array('hp' => 480000), '0', array(), 750),
            )),
            self::caoYi(9, 'master', array(
                self::dang('玉钩云纹灯', array('购买成功!'), self::yuan(3), '2400000000', array(array('name' => '【如意石】', 'qty' => 15), array('name' => '【宝物碎片】', 'qty' => 60))),
                self::dang('幻彩五色灯', array('升级成功'), self::yuan(9), '8000000000', array(array('name' => '【如意石】', 'qty' => 60))),
                self::dang('七星琉璃灯', array('升级成功'), self::yuan(18), '35000000000', array(array('name' => '【琉璃】', 'qty' => 90), array('name' => '【如意石】', 'qty' => 120))),
                self::dang('九天揽月灯', array('升级成功', '攻击元素', '冰+36 火+36 雷+36', '防御元素', '冰+36 火+36 雷+36'), self::yuan(36), '0', array(), 400),
                // 最后一档的成功页只有元素+72和金豆x1000，没有名字。
                self::dang('日月同辉灯', array('升级成功', '攻击元素', '冰+72 火+72 雷+72', '防御元素', '冰+72 火+72 雷+72'), self::yuan(72), '0', array(), 1000),
            )),
            self::caoYi(10, 'training', array(
                self::dang('青铜兵器架', array('购买成功!'), array('atk' => 2100, 'matk' => 1000), '800000000', array(array('name' => '〖物攻强化精魄〗', 'qty' => 8), array('name' => '【如意石】', 'qty' => 10), array('name' => '〖魔攻强化精魄〗', 'qty' => 8))),
                self::dang('精钢兵器架', array('升级成功'), array('atk' => 2100, 'matk' => 1000), '1600000000', array(array('name' => '【如意石】', 'qty' => 20), array('name' => '〖物攻强化精魄〗', 'qty' => 40), array('name' => '〖魔攻强化精魄〗', 'qty' => 40))),
                self::dang('乌金兵器架', array('升级成功'), array('atk' => 5000, 'matk' => 2000), '14000000000', array(array('name' => '【如意石】', 'qty' => 50), array('name' => '〖魔攻强化精魄〗', 'qty' => 100), array('name' => '〖物攻强化精魄〗', 'qty' => 100))),
                self::dang('八卦兵器架', array('升级成功'), array('atk' => 7000, 'matk' => 4000), '28000000000', array(array('name' => '【如意石】', 'qty' => 100), array('name' => '〖魔攻强化精魄〗', 'qty' => 200), array('name' => '〖物攻强化精魄〗', 'qty' => 200))),
                self::dang('太极武器架', array('升级成功'), array('atk' => 9000, 'matk' => 8000), '56000000000', array(array('name' => '【如意石】', 'qty' => 200), array('name' => '〖魔攻强化精魄〗', 'qty' => 400), array('name' => '〖物攻强化精魄〗', 'qty' => 400))),
                self::dang('鎏金盘龙武器架', array('升级成功'), array('atk' => 19000, 'matk' => 18000), '106000000000', array(array('name' => '【如意石】', 'qty' => 400), array('name' => '〖魔攻强化精魄〗', 'qty' => 800), array('name' => '〖物攻强化精魄〗', 'qty' => 800))),
                self::dang('纯金双龙武器架', array('升级成功'), array('atk' => 79000, 'matk' => 78000), '506000000000', array(array('name' => '【如意石】', 'qty' => 1000), array('name' => '〖魔攻强化精魄〗', 'qty' => 2000), array('name' => '〖物攻强化精魄〗', 'qty' => 2000))),
            )),
            self::caoYi(11, 'butler', array(
                self::dang('水晶珠', array('购买成功!'), array(), '150000000'),
            )),
            self::caoYi(12, 'fishing', array(
                self::dang('钓鱼台', array('你已经成功购买钓鱼台'), array(), '0', array(), 10),
            )),
            self::caoYi(13, 'fishing', array(
                self::dang('普通鱼护', array('购买成功!'), array('mp' => 1500), '0', array(), 5),
                self::dang('精致鱼护', array('购买成功!'), array('mp' => 2500), '0', array(), 10),
                self::dang('强化鱼护', array('购买成功!'), array('mp' => 3500), '0', array(), 25),
                self::dang('高级鱼护', array('购买成功!'), array('mp' => 3500), '0', array(), 45),
            )),
            self::caoYi(14, 'alchemy', array(
                self::dang('简易炼丹炉', array('购买成功!'), array(), '0', array(), 10),
                self::dang('普通炼丹炉', array('购买成功!'), array(), '0', array(), 20),
                self::dang('精致炼丹炉', array('购买成功!'), array(), '0', array(), 350),
                self::dang('强化炼丹炉', array('购买成功!'), array(), '0', array(), 50),
                self::dang('高级炼丹炉', array('购买成功!'), array(), '0', array(), 100),
                self::dang('超级强化炉', array('购买成功!'), array(), '0', array(), 200),
            )),
            self::caoYi(15, 'study', array(
                self::dang('扩建（〖金豆〗x500）', array('书房扩建成功!'), array(), '0', array(), 500, '', true),
                self::dang('红木书桌', array('购买成功!'), array('ind_def' => 10000), '5000000000', array(), 2),
                self::dang('紫檀木书桌', array('购买成功!'), array('ind_def' => 30000), '25000000000', array(), 12),
                self::dang('金丝楠木书桌', array('购买成功!'), array('ind_def' => 90000), '125000000000', array(), 72),
                self::dang('黄金书桌', array('购买成功!'), array('ind_def' => 270000), '625000000000', array(), 432),
                self::dang('宝石书桌', array('购买成功!'), array('ind_def' => 810000), '3125000000000', array(), 2592),
            )),
        );
        return $lie;
    }

    /** @param list<array<string,mixed>> $tiers @return array{id:int,room:string,tiers:list<array<string,mixed>>} */
    private static function caoYi(int $id, string $room, array $tiers): array
    {
        return array('id' => $id, 'room' => $room, 'tiers' => $tiers);
    }

    /**
     * @param list<string> $banner
     * @param array<string,int> $gain
     * @param list<array{name:string,qty:int}> $items
     * @return array<string,mixed>
     */
    private static function dang(string $name, array $banner, array $gain, string $silver, array $items = array(), int $beans = 0, string $scene = '', bool $hide = false): array
    {
        return array(
            'name' => $name,
            'banner' => $banner,
            'gain' => $gain,
            'silver' => $silver,
            'items' => $items,
            'beans' => $beans,
            'scene' => $scene,
            'hide' => $hide,
        );
    }

    /** @return list<array{name:string,qty:int}> */
    private static function sanSe(): array
    {
        $lie = array();
        foreach (array('红宝石三', '蓝宝石三', '黄水晶三', '蓝水晶三', '红水晶三', '黄宝石三') as $ming) {
            $lie[] = array('name' => $ming, 'qty' => 30);
        }
        return $lie;
    }

    /** @return list<array{name:string,qty:int}> */
    private static function sanCai(): array
    {
        return array(
            array('name' => '【宝物碎片】', 'qty' => 45),
            array('name' => '【魔化石】', 'qty' => 5),
            array('name' => '〖灵石〗', 'qty' => 300),
        );
    }

    /** @return array<string,int> */
    private static function yuan(int $n): array
    {
        return array(
            'atk_ice' => $n, 'atk_fire' => $n, 'atk_thunder' => $n,
            'def_ice' => $n, 'def_fire' => $n, 'def_thunder' => $n,
        );
    }

    /** @return array<string,int> */
    private static function kong(): array
    {
        return array(
            'hp' => 0, 'mp' => 0, 'atk' => 0, 'matk' => 0, 'def' => 0,
            'atk_ice' => 0, 'atk_fire' => 0, 'atk_thunder' => 0,
            'def_ice' => 0, 'def_fire' => 0, 'def_thunder' => 0,
            'ind_atk' => 0, 'ind_def' => 0,
        );
    }

    /** @param array<string,int> $he @param array<string,int> $gain */
    private static function jia(array &$he, array $gain): void
    {
        foreach ($gain as $jian => $zhi) {
            if (!isset($he[$jian])) {
                $he[$jian] = 0;
            }
            $he[$jian] += (int) $zhi;
        }
    }

    /** @return array{id:int,room:string,tiers:list<array<string,mixed>>}|null */
    private static function zhao(int $id): ?array
    {
        foreach (self::cao() as $cao) {
            if ((int) $cao['id'] === $id) {
                return $cao;
            }
        }
        return null;
    }

    /** @return array<int,int> */
    private static function dengJi(int $playerId): array
    {
        if ($playerId <= 0 || !class_exists('PlayerDb', false) && !class_exists('PlayerDb')) {
            return array();
        }
        $wen = \PlayerDb::get($playerId, 'guanjia_jj', '');
        $jie = json_decode((string) $wen, true);
        if (!is_array($jie)) {
            return array();
        }
        $deng = array();
        foreach ($jie as $k => $v) {
            $deng[(int) $k] = (int) $v;
        }
        return $deng;
    }

    /** @return array<int,int> */
    private static function suoDeng(\mysqli $db, int $playerId): array
    {
        $k = 'guanjia_jj';
        $st = $db->prepare('SELECT v FROM player_kv WHERE player_id=? AND k=? FOR UPDATE');
        if (!$st) {
            return array();
        }
        $st->bind_param('is', $playerId, $k);
        if (!$st->execute()) {
            $st->close();
            return array();
        }
        $res = $st->get_result();
        $hang = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$hang) {
            return array();
        }
        $jie = json_decode((string) $hang['v'], true);
        if (!is_array($jie)) {
            return array();
        }
        $deng = array();
        foreach ($jie as $a => $b) {
            $deng[(int) $a] = (int) $b;
        }
        return $deng;
    }

    /** @param array<int,int> $deng */
    private static function xieDeng(\mysqli $db, int $playerId, array $deng): bool
    {
        $k = 'guanjia_jj';
        $v = json_encode($deng);
        if (!is_string($v)) {
            return false;
        }
        $st = $db->prepare('INSERT INTO player_kv (player_id,k,v) VALUES (?,?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
        if (!$st) {
            return false;
        }
        $st->bind_param('iss', $playerId, $k, $v);
        $ok = $st->execute();
        $st->close();
        return $ok;
    }

    private static function wuPinId(\mysqli $db, string $name): int
    {
        $st = $db->prepare('SELECT id FROM item_def WHERE name=? LIMIT 1');
        if ($st) {
            $st->bind_param('s', $name);
            if ($st->execute()) {
                $res = $st->get_result();
                $hang = $res ? $res->fetch_assoc() : null;
                $st->close();
                if ($hang) {
                    return (int) $hang['id'];
                }
            } else {
                $st->close();
            }
        }
        if ($name === '〖金豆〗') {
            return FurnitureBook::goldBeanItemId();
        }
        return 0;
    }

    private static function kouYin(\mysqli $db, int $playerId, string $hua): bool
    {
        $st = $db->prepare('SELECT bbyl FROM all_yl WHERE wjid=? LIMIT 1 FOR UPDATE');
        if (!$st) {
            return false;
        }
        $st->bind_param('i', $playerId);
        if (!$st->execute()) {
            $st->close();
            return false;
        }
        $res = $st->get_result();
        $hang = $res ? $res->fetch_assoc() : null;
        $st->close();
        if (!$hang) {
            return false;
        }
        $yu = self::shu((string) $hang['bbyl']);
        if (self::bi($yu, $hua) < 0) {
            return false;
        }
        $xin = self::jian($yu, $hua);
        $gai = $db->prepare('UPDATE all_yl SET bbyl=? WHERE wjid=?');
        if (!$gai) {
            return false;
        }
        $gai->bind_param('si', $xin, $playerId);
        $ok = $gai->execute();
        $gai->close();
        if (!$ok) {
            return false;
        }
        $dai = $db->prepare('UPDATE player_char SET silver_bag=? WHERE player_id=?');
        if (!$dai) {
            return false;
        }
        $dai->bind_param('si', $xin, $playerId);
        $ok = $dai->execute();
        $dai->close();
        return $ok;
    }

    private static function shu(string $s): string
    {
        $s = preg_replace('/[^0-9]/', '', $s);
        if (!is_string($s)) {
            return '0';
        }
        $s = ltrim($s, '0');
        return $s === '' ? '0' : $s;
    }

    private static function bi(string $a, string $b): int
    {
        $a = self::shu($a);
        $b = self::shu($b);
        if (strlen($a) !== strlen($b)) {
            return strlen($a) < strlen($b) ? -1 : 1;
        }
        if ($a === $b) {
            return 0;
        }
        return $a < $b ? -1 : 1;
    }

    private static function jian(string $a, string $b): string
    {
        $a = self::shu($a);
        $b = self::shu($b);
        $aa = strrev($a);
        $bb = strrev($b);
        $chu = '';
        $jie = 0;
        $n = strlen($aa);
        for ($i = 0; $i < $n; $i++) {
            $da = (int) $aa[$i] - $jie;
            $db = $i < strlen($bb) ? (int) $bb[$i] : 0;
            if ($da < $db) {
                $da += 10;
                $jie = 1;
            } else {
                $jie = 0;
            }
            $chu .= (string) ($da - $db);
        }
        return self::shu(strrev($chu));
    }

    private static function zhuan(string $wen): string
    {
        return htmlspecialchars($wen, ENT_QUOTES, 'UTF-8');
    }
}
