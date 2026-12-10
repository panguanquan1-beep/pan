<?php
/**
 * 0443 仙魔阵营地图 / 接引殿加入退出 / 阵营商店
 * 0444 入营后「继续」落到自己的指挥营地；对方营地不显示且不能用【阵营奖励兑换】；
 *      状态页 ID 后紧跟 (阐教)/(截教)。
 * 场景与商店文案以官方截图为准；双龙桥布局以官方 excel 为准。
 * 截教指挥部 NPC：截教.移山大圣·【狮狔】（04-jiejiao-camp.jpg 原图，不是「狮驶」「狮驼」）。
 * 噩梦深渊仍走既有 EmsyAbyss，入口为双龙桥(dtx=105,dty=0)「天下太平.黑无常(深渊传送)」。
 * PHP 5.6
 */
class_exists('AchieveDb');
class_exists('PlayerDb');

class FactionCamp
{
    const DTX = 105;
    const TG_DTX = 23;
    const TG_DTY = 0;
    const DTY_BRIDGE = 0;
    const DTY_CMS_11 = 1;
    const DTY_CMS_12 = 2;
    const DTY_CMS_13 = 3;
    const DTY_C_11 = 4;
    const DTY_C_HQ = 5;
    const DTY_C_13 = 6;
    const DTY_C_21 = 7;
    const DTY_C_22 = 8;
    const DTY_C_23 = 9;
    const DTY_JDS_11 = 10;
    const DTY_JDS_12 = 11;
    const DTY_JDS_13 = 12;
    const DTY_J_11 = 13;
    const DTY_J_12 = 14;
    const DTY_J_13 = 15;
    const DTY_J_21 = 16;
    const DTY_J_HQ = 17;
    const DTY_J_23 = 18;
    const ALIAS_SLQ = 419;
    const ALIAS_CJYD = 420;
    const ALIAS_JJYD = 421;
    const SILVER_TP_CHANGAN = 40000;
    const SILVER_TP_AREA = 20000;
    const SILVER_SHOP_CHANGAN = 200000;
    const NPC_SHINI = '截教.移山大圣·【狮狔】';

    public static function isCampDtx($dtx)
    {
        $dtx = (int)$dtx;
        return $dtx === self::DTX || $dtx === self::ALIAS_SLQ || $dtx === self::ALIAS_CJYD || $dtx === self::ALIAS_JJYD;
    }

    public static function isJieyindian($dtx, $dty)
    {
        return (int)$dtx === self::TG_DTX && (int)$dty === self::TG_DTY;
    }

    private static function loadEmsy()
    {
        class_exists('EmsyAbyss');
        return class_exists('EmsyAbyss', false);
    }

    /** excel 仙鸣山/魔笛山 = 实测出口 阐鸣山/截笛山（同一格）。阵地/指挥用截图 阐教/截教。 */
    public static function rooms()
    {
        $ex = function ($name, $dty, $dtx = self::DTX) {
            return array('name' => $name, 'label' => $name, 'dtx' => $dtx, 'dty' => $dty);
        };
        $rooms = array();
        $add = function ($dty, $name, $desc, $exits, $npcs = array(), $wei = true) use (&$rooms) {
            $n = $name;
            if ($wei && strpos($n, '(危)') === false) $n .= '(危)';
            $rooms[$dty] = array('name' => $n, 'descr' => $desc, 'desc' => $desc, 'exits' => $exits, 'npcs' => $npcs);
        };

        $add(self::DTY_CMS_11, '阐鸣山(1,1)', '', array(
            'up' => $ex('阐鸣山(1,2)', self::DTY_CMS_12),
            'left' => $ex('阐教先锋阵地(2,1)', self::DTY_C_21),
        ));
        $add(self::DTY_CMS_12, '阐鸣山(1,2)', '', array(
            'up' => $ex('阐鸣山(1,3)', self::DTY_CMS_13),
            'down' => $ex('阐鸣山(1,1)', self::DTY_CMS_11),
            'left' => $ex('阐教先锋阵地(2,2)', self::DTY_C_22),
            'right' => $ex('【双龙桥】', self::DTY_BRIDGE),
        ));
        $add(self::DTY_CMS_13, '阐鸣山(1,3)', '', array(
            'down' => $ex('阐鸣山(1,2)', self::DTY_CMS_12),
            'left' => $ex('阐教先锋阵地(2,3)', self::DTY_C_23),
        ));

        $add(self::DTY_C_11, '阐教先锋阵地(1,1)', '', array(
            'up' => $ex('阐教先锋指挥营地', self::DTY_C_HQ),
            'right' => $ex('阐教先锋阵地(2,1)', self::DTY_C_21),
        ));
        $add(self::DTY_C_HQ, '阐教先锋指挥营地', "到处都是阐教的巡逻兵！\n【噩梦深渊】产出【魔化石】。", array(
            'up' => $ex('阐教先锋阵地(1,3)', self::DTY_C_13),
            'down' => $ex('阐教先锋阵地(1,1)', self::DTY_C_11),
            'right' => $ex('阐教先锋阵地(2,2)', self::DTY_C_22),
        ), self::chanHqNpcs());
        $add(self::DTY_C_13, '阐教先锋阵地(1,3)', '', array(
            'down' => $ex('阐教先锋指挥营地', self::DTY_C_HQ),
            'right' => $ex('阐教先锋阵地(2,3)', self::DTY_C_23),
        ));
        $add(self::DTY_C_21, '阐教先锋阵地(2,1)', '', array(
            'up' => $ex('阐教先锋阵地(2,2)', self::DTY_C_22),
            'left' => $ex('阐教先锋阵地(1,1)', self::DTY_C_11),
            'right' => $ex('阐鸣山(1,1)', self::DTY_CMS_11),
        ));
        $add(self::DTY_C_22, '阐教先锋阵地(2,2)', '', array(
            'up' => $ex('阐教先锋阵地(2,3)', self::DTY_C_23),
            'down' => $ex('阐教先锋阵地(2,1)', self::DTY_C_21),
            'left' => $ex('阐教先锋指挥营地', self::DTY_C_HQ),
            'right' => $ex('阐鸣山(1,2)', self::DTY_CMS_12),
        ));
        $add(self::DTY_C_23, '阐教先锋阵地(2,3)', '', array(
            'down' => $ex('阐教先锋阵地(2,2)', self::DTY_C_22),
            'left' => $ex('阐教先锋阵地(1,3)', self::DTY_C_13),
            'right' => $ex('阐鸣山(1,3)', self::DTY_CMS_13),
        ));

        $add(self::DTY_JDS_11, '截笛山(1,1)', '', array(
            'up' => $ex('截笛山(1,2)', self::DTY_JDS_12),
            'right' => $ex('截教先锋阵地(1,1)', self::DTY_J_11),
        ));
        $add(self::DTY_JDS_12, '截笛山(1,2)', '', array(
            'up' => $ex('截笛山(1,3)', self::DTY_JDS_13),
            'down' => $ex('截笛山(1,1)', self::DTY_JDS_11),
            'left' => $ex('【双龙桥】', self::DTY_BRIDGE),
            'right' => $ex('截教先锋阵地(1,2)', self::DTY_J_12),
        ));
        $add(self::DTY_JDS_13, '截笛山(1,3)', '', array(
            'down' => $ex('截笛山(1,2)', self::DTY_JDS_12),
            'right' => $ex('截教先锋阵地(1,3)', self::DTY_J_13),
        ));

        $add(self::DTY_J_11, '截教先锋阵地(1,1)', '', array(
            'up' => $ex('截教先锋阵地(1,2)', self::DTY_J_12),
            'left' => $ex('截笛山(1,1)', self::DTY_JDS_11),
            'right' => $ex('截教先锋阵地(2,1)', self::DTY_J_21),
        ));
        $add(self::DTY_J_12, '截教先锋阵地(1,2)', '', array(
            'up' => $ex('截教先锋阵地(1,3)', self::DTY_J_13),
            'down' => $ex('截教先锋阵地(1,1)', self::DTY_J_11),
            'left' => $ex('截笛山(1,2)', self::DTY_JDS_12),
            'right' => $ex('截教先锋指挥部', self::DTY_J_HQ),
        ));
        $add(self::DTY_J_13, '截教先锋阵地(1,3)', '', array(
            'down' => $ex('截教先锋阵地(1,2)', self::DTY_J_12),
            'left' => $ex('截笛山(1,3)', self::DTY_JDS_13),
            'right' => $ex('截教先锋阵地(2,3)', self::DTY_J_23),
        ));
        $add(self::DTY_J_21, '截教先锋阵地(2,1)', '', array(
            'up' => $ex('截教先锋指挥部', self::DTY_J_HQ),
            'left' => $ex('截教先锋阵地(1,1)', self::DTY_J_11),
        ));
        $add(self::DTY_J_HQ, '截教先锋指挥部', "到处都是截教的巡逻兵！\n【噩梦深渊】产出【魔化石】。", array(
            'up' => $ex('截教先锋阵地(2,3)', self::DTY_J_23),
            'down' => $ex('截教先锋阵地(2,1)', self::DTY_J_21),
            'left' => $ex('截教先锋阵地(1,2)', self::DTY_J_12),
        ), self::jieHqNpcs());
        $add(self::DTY_J_23, '截教先锋阵地(2,3)', '', array(
            'down' => $ex('截教先锋指挥部', self::DTY_J_HQ),
            'left' => $ex('截教先锋阵地(1,3)', self::DTY_J_13),
        ));
        return $rooms;
    }

    public static function jieHqNpcs()
    {
        return array(
            array('id' => 'camp_wh', 'name' => '存取物品', 'cmd' => 726, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_sell', 'name' => '卖东西', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_shop_jie', 'name' => '【阵营奖励兑换】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_shini', 'name' => self::NPC_SHINI, 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_chou', 'name' => '截教.【仇满天】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_dilian', 'name' => '截教.【地炼】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_jxun', 'name' => '截教.精锐截教巡逻兵', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
        );
    }

    public static function chanHqNpcs()
    {
        return array(
            array('id' => 'camp_wh', 'name' => '存取物品', 'cmd' => 726, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_sell', 'name' => '卖东西', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_shop_chan', 'name' => '【阵营奖励兑换】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_dingye', 'name' => '阐教.落雪剑客-丁叶', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_guang', 'name' => '阐教.十二金仙-广成子', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_xue', 'name' => '阐教.薛恶虎', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
            array('id' => 'camp_npc_cxun', 'name' => '阐教.精锐阐教巡逻道徒', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img'),
        );
    }

    public static function resolveXY($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === self::ALIAS_SLQ) return array(self::DTX, self::DTY_BRIDGE);
        if ($dtx === self::ALIAS_CJYD) return array(self::DTX, self::DTY_C_HQ);
        if ($dtx === self::ALIAS_JJYD) return array(self::DTX, self::DTY_J_HQ);
        return array($dtx, $dty);
    }

    public static function fixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $xy = self::resolveXY($dtx, $dty);
        $dtx = $xy[0];
        $dty = $xy[1];
        $pid = (int)$pid;
        if ($dtx !== self::DTX) return;
        if ($dty === self::DTY_BRIDGE) {
            if (self::loadEmsy()) {
                EmsyAbyss::fixLoc($loc, self::DTX, 0, $pid);
            }
            if (!is_array($loc)) $loc = array();
            $loc['exits'] = array(
                'left' => array('name' => '阐鸣山(1,2)', 'label' => '阐鸣山(1,2)', 'dtx' => self::DTX, 'dty' => self::DTY_CMS_12),
                'right' => array('name' => '截笛山(1,2)', 'label' => '截笛山(1,2)', 'dtx' => self::DTX, 'dty' => self::DTY_JDS_12),
            );
            unset($loc['_emsy_exit_labels']);
            return;
        }
        $rooms = self::rooms();
        if (!isset($rooms[$dty])) return;
        $r = $rooms[$dty];
        if (!is_array($loc)) $loc = array();
        $loc['name'] = $r['name'];
        $loc['descr'] = $r['descr'];
        $loc['desc'] = isset($r['desc']) ? str_replace("\n", '<br/>', $r['desc']) : '';
        $loc['exits'] = $r['exits'];
        $loc['npcs'] = isset($r['npcs']) ? $r['npcs'] : array();
        $hqCamp = '';
        if ($dty === self::DTY_C_HQ) $hqCamp = '阐教';
        if ($dty === self::DTY_J_HQ) $hqCamp = '截教';
        if ($hqCamp !== '') {
            $loc['npcs'] = self::filterHqShop($loc['npcs'], $hqCamp, self::campOf($pid));
        }
        $lq = 0;
        if (self::loadEmsy()) $lq = (int)EmsyAbyss::lingqi($pid);
        $loc['prefix'] = '你当前拥有【' . $lq . '】点灵气！' . '<br/>';
    }

    /** 接引殿官宅【万寿无疆】已由地图在标题下画出时，不再注入 NPC，避免重复。无库或官宅未写入时回退注入一条。 */
    public static function officialWanshouHousePresent()
    {
        class_exists('TiangongItems');
        if (!class_exists('TiangongItems', false) || !TiangongItems::dbAvailable()) return false;
        class_exists('HouseDb');
        if (!class_exists('HouseDb', false)) return false;
        if (!HouseDb::schemaReady()) return false;
        $houses = HouseDb::officialHousesAt('23', '0');
        if (!$houses || !is_array($houses)) return false;
        foreach ($houses as $h) {
            $nm = isset($h['house_name']) ? (string)$h['house_name'] : '';
            if (strpos($nm, '万寿无疆') !== false) return true;
        }
        return false;
    }

    public static function fixJieyindian(&$loc, $pid = 0, $camp = null)
    {
        if (!is_array($loc)) $loc = array();
        $loc['name'] = '接引殿';
        $loc['descr'] = '一座天宫忽隐忽现于云遮雾绕之中。';
        $loc['desc'] = '一座天宫忽隐忽现于云遮雾绕之中。';
        if (isset($loc['exits']['right'])) {
            $loc['exits']['right']['name'] = '朱雀殿';
            $loc['exits']['right']['label'] = '朱雀殿';
        }
        if ($camp === null) $camp = self::campOf($pid);
        $keep = array();
        if (!empty($loc['npcs']) && is_array($loc['npcs'])) {
            foreach ($loc['npcs'] as $n) {
                $nm = isset($n['name']) ? $n['name'] : '';
                $idNum = isset($n['id']) ? (int)$n['id'] : 0;
                // 109 转生挂在接引殿的接引仙子、天宫兑换，不能跟常驻同名入口一起清掉。
                if ($idNum >= 91910 && $idNum <= 91982) {
                    $keep[] = $n;
                    continue;
                }
                if (strpos($nm, '接引仙子') !== false) continue;
                if (strpos($nm, '天宫奖励兑换升级') !== false) continue;
                if (strpos($nm, '燕凌') !== false || strpos($nm, '雷耀') !== false) continue;
                if (strpos($nm, '阵营指南') !== false || strpos($nm, '万寿无疆') !== false) continue;
                if (strpos($nm, '仙魔大战前沿阵地入口') !== false) continue;
                $keep[] = $n;
            }
        }
        $head = array();
        // 官宅已在标题下由 MapRenderer 画出【万寿无疆】时不再注入 NPC；仅当官宅未写入时回退一条。
        if (!self::officialWanshouHousePresent()) {
            $head[] = array('id' => 'camp_wanshou', 'name' => '【万寿无疆】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        }
        $head[] = array('id' => 's_tg', 'name' => '【天宫奖励兑换升级】', 'cmd' => 809, 'color' => 'blue', 'pos' => 'below_img');
        if ($camp === '') {
            $head[] = array('id' => 'camp_join_jie', 'name' => '魔界使者-燕凌（阵营）', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
            $head[] = array('id' => 'camp_join_chan', 'name' => '仙界使者-雷耀（阵营）', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        }
        $head[] = array('id' => 'camp_guide', 'name' => '【阵营指南】', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        $head[] = array('id' => 'camp_xianzi', 'name' => '接引仙子（退出阵营/区域传送）', 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        $tail = array();
        foreach ($keep as $n) {
            $nm = isset($n['name']) ? $n['name'] : '';
            if (strpos($nm, '怪物猎人') !== false) $head[] = $n;
            else $tail[] = $n;
        }
        $hasHunter = false;
        foreach ($head as $n) {
            if (isset($n['name']) && strpos($n['name'], '怪物猎人') !== false) $hasHunter = true;
        }
        if (!$hasHunter) {
            $head[] = array('id' => 'camp_hunter', 'name' => "『活动』怪物猎人", 'cmd' => 772, 'color' => 'blue', 'pos' => 'below_img');
        }
        $loc['npcs'] = array_merge($head, $tail);
    }

    public static function skipXianhunTgLink($dtx, $dty)
    {
        return self::isJieyindian($dtx, $dty);
    }

    public static function campOf($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return '';
        return class_exists('AchieveDb', false) ? (string)AchieveDb::camp($pid) : '';
    }

    public static function isChan($camp)
    {
        return $camp === '阐教';
    }

    public static function isJie($camp)
    {
        return $camp === '截教';
    }

    /** 指挥营地坐标：阐教=阐教先锋指挥营地，截教=截教先锋指挥部。 */
    public static function hqOfCamp($camp)
    {
        if ($camp === '阐教') return array(self::DTX, self::DTY_C_HQ);
        if ($camp === '截教') return array(self::DTX, self::DTY_J_HQ);
        return null;
    }

    /**
     * 进天宫落点：已入营则到自己的指挥营地，否则接引殿 23,0。
     * @return array(dtx,dty)
     */
    public static function tiangongLanding($pid)
    {
        $hq = self::hqOfCamp(self::campOf($pid));
        return $hq ? $hq : array(self::TG_DTX, self::TG_DTY);
    }

    public static function isVirtualCell($dtx, $dty)
    {
        $xy = self::resolveXY($dtx, $dty);
        if ($xy[0] !== self::DTX) return false;
        if ((int)$xy[1] === self::DTY_BRIDGE) return true;
        $rooms = self::rooms();
        return isset($rooms[(int)$xy[1]]);
    }

    /** 只在自己的指挥营地保留【阵营奖励兑换】。 */
    public static function canUseCampShop($viewerCamp, $shopCamp)
    {
        return ($viewerCamp === '阐教' || $viewerCamp === '截教') && $viewerCamp === $shopCamp;
    }

    /**
     * 商店入口与兑换：必须是本阵营商店，且不能站在对方指挥营地。
     * shopCamp 空则按 viewer 本营商店判断。
     */
    public static function shopAllowedAt($viewerCamp, $shopCamp, $dtx, $dty)
    {
        if ($shopCamp === '' || $shopCamp === null) $shopCamp = $viewerCamp;
        if (!self::canUseCampShop($viewerCamp, $shopCamp)) return false;
        $xy = self::resolveXY($dtx, $dty);
        if ($xy[0] === self::DTX && (int)$xy[1] === self::DTY_C_HQ) return $viewerCamp === '阐教';
        if ($xy[0] === self::DTX && (int)$xy[1] === self::DTY_J_HQ) return $viewerCamp === '截教';
        return true;
    }

    public static function currentXY($pid)
    {
        if (isset($GLOBALS['dtx']) && $GLOBALS['dtx'] !== '' && $GLOBALS['dtx'] !== null) {
            return array((int)$GLOBALS['dtx'], isset($GLOBALS['dty']) ? (int)$GLOBALS['dty'] : 0);
        }
        return null;
    }

    public static function canExchangeNow($pid, $shopCamp = '')
    {
        $camp = self::campOf($pid);
        $xy = self::currentXY($pid);
        if ($xy === null) return self::canUseCampShop($camp, $shopCamp === '' ? $camp : $shopCamp);
        return self::shopAllowedAt($camp, $shopCamp, $xy[0], $xy[1]);
    }

    /** 状态页 ID 后缀。官方字面：ID:8694423(阐教)，无空格；未入营不加括号。 */
    public static function idCampSuffix($camp)
    {
        if ($camp === '阐教' || $camp === '截教') return '(' . $camp . ')';
        return '';
    }

    public static function formatStatusId($wjid, $camp)
    {
        return 'ID:' . (int)$wjid . self::idCampSuffix($camp);
    }

    public static function filterHqShop($npcs, $hqCamp, $viewerCamp)
    {
        if (!is_array($npcs)) return array();
        if (self::canUseCampShop($viewerCamp, $hqCamp)) return $npcs;
        $out = array();
        foreach ($npcs as $n) {
            $nm = isset($n['name']) ? $n['name'] : '';
            $id = isset($n['id']) ? (string)$n['id'] : '';
            if (strpos($nm, '阵营奖励兑换') !== false) continue;
            if (strpos($id, 'camp_shop_') === 0) continue;
            $out[] = $n;
        }
        return $out;
    }

    public static function writeMapXY($pid, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        $GLOBALS['dtx'] = $dtx;
        $GLOBALS['dty'] = $dty;
        $GLOBALS['ydtx'] = $dtx;
        $GLOBALS['ydty'] = $dty;
        if (function_exists('fb_warp')) {
            fb_warp($pid, $dtx, $dty);
        } else {
            $paths = array(
                dirname(__DIR__, 2) . '/web' . '/fqxy/ache/' . $pid . '/user.ini',
                'ache/' . $pid . '/user.ini',
            );
            foreach ($paths as $fp) {
                if (!is_dir(dirname($fp))) continue;
                if (!class_exists('iniFile', false)) {
                    $iniClass = dirname(__DIR__, 2) . '/src/Game/Runtime/iniclass.php';
                    if (is_file($iniClass)) require_once $iniClass;
                }
                if (!class_exists('iniFile', false)) break;
                $ini = new iniFile($fp);
                $ini->updItem('地图坐标', array('x' => $dtx, 'y' => $dty));
                $GLOBALS['iniFile'] = $ini;
                break;
            }
        }
        return isset($GLOBALS['dtx']) && (int)$GLOBALS['dtx'] === $dtx && (int)$GLOBALS['dty'] === $dty;
    }

    /**
     * 写入坐标并渲染目标场景。失败返回 false，不渲染接引殿。
     * @return string|false
     */
    public static function goToCampScene($pid, $dtx, $dty, $wjid)
    {
        if (!self::writeMapXY($pid, $dtx, $dty)) return false;
        if (!function_exists('fb_go_scene')) return false;
        ob_start();
        fb_go_scene($wjid, (int)$dtx, (int)$dty);
        return ob_get_clean();
    }

    public static function leaveCamp($pid)
    {
        $pid = (int)$pid;
        $c = self::campOf($pid);
        if ($c === '') return '';
        PlayerDb::set($pid, 'camp', '');
        PlayerDb::set($pid, 'camp_gx', '0');
        return $c;
    }

    public static function leaveSuccessText($camp)
    {
        $side = self::isJie($camp) ? '魔' : '仙';
        return '你已经退出呢了' . $side . '阵营，阵营贡献值清空，祝你好运！';
    }

    public static function link($text, $id, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $page = 772)
    {
        if (class_exists('FubenAlign', false) && method_exists('FubenAlign', 'plainLink')) {
            return FubenAlign::plainLink($text, $page, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc, '');
        }
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = $page;
        $npc[] = $id;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'>{$text}</a>";
    }

    public static function backGame($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        return self::link('返回游戏', 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 2) . '<br/>';
    }

    public static function notEnoughSilver()
    {
        return '请带上足够银两';
    }

    public static function conditionFail()
    {
        return '您的条件不符合！';
    }

    /** @return string|null */
    public static function handle772($id, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $id = (string)$id;
        $pid = (int)$pid;
        if (strpos($id, 'camp_') !== 0 && $id !== 's_tg') return null;
        class_exists('FactionCampShop');
        if ($id === 'camp_join_jie') return self::renderJoinConfirm($pid, '截教', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_join_chan') return self::renderJoinConfirm($pid, '阐教', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_join_do_jie') return self::handleJoin($pid, '截教', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_join_do_chan') return self::handleJoin($pid, '阐教', $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_xianzi') return self::renderXianzi($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_zz109_jie') {
            class_exists('Zhuanzhi109');
            if (!class_exists('Zhuanzhi109', false)) return self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            $html = Zhuanzhi109::handleNpc($pid, Zhuanzhi109::N_JIEXIN, Zhuanzhi109::N_JIEXIN);
            return $html === null ? self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc) : $html;
        }
        if ($id === 'camp_leave') return self::renderLeaveForm($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_leave_do') return self::handleLeave($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc, false);
        if ($id === 'camp_leave_skip') return self::handleLeave($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc, true);
        if (strpos($id, 'camp_tp_') === 0) return self::handleTeleport($pid, substr($id, 8), $wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($id === 'camp_shop_jie' || $id === 'camp_shop_chan') {
            $shopCamp = ($id === 'camp_shop_chan') ? '阐教' : '截教';
            if (!self::canExchangeNow($pid, $shopCamp)) {
                return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            return FactionCampShop::render($pid, $shopCamp, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (strpos($id, 'camp_ex_') === 0) {
            if (!self::canExchangeNow($pid, '')) {
                return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
            return FactionCampShop::handle($pid, $id, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_sell') {
            // 走既有卖东西页 771，不新造商店
            if (function_exists('fb_go_page')) {
            }
            $cmid = $cmid + 1;
            // fall through to a simple include? just tell xy to open 771
            $GLOBALS['cmdd'] = 771;
            $GLOBALS['npcc'] = 0;
            if (is_file(dirname(__DIR__, 2) . '/src/Game/Page/xy771.php')) {
                ob_start();
                $__wjid = $wjid;
                include dirname(__DIR__, 2) . '/src/Game/Page/xy771.php';
                return ob_get_clean();
            }
            return '卖东西<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_guide') {
            if (!class_exists('TiangongReward', false)) class_exists('TiangongReward');
            return TiangongReward::renderGuide($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_wanshou') {
            return self::renderWanshou($pid, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_hunter') {
            if (!class_exists('TiangongReward', false)) class_exists('TiangongReward');
            return TiangongReward::renderHunter($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_hunter_atk') {
            if (!class_exists('TiangongReward', false)) class_exists('TiangongReward');
            return TiangongReward::renderHunterAtk($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($id === 'camp_front') {
            if (function_exists('fb_go_scene')) {
                ob_start();
                fb_go_scene($wjid, self::DTX, self::DTY_BRIDGE);
                return ob_get_clean();
            }
            if (self::loadEmsy()) EmsyAbyss::warp($pid, self::DTX, self::DTY_BRIDGE);
            return self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (strpos($id, 'camp_npc_') === 0) {
            return self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return null;
    }

    public static function renderJoinConfirm($pid, $camp, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cur = self::campOf($pid);
        if ($cur !== '') {
            return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $side = ($camp === '截教') ? '魔界' : '仙界';
        $do = ($camp === '截教') ? 'camp_join_do_jie' : 'camp_join_do_chan';
        $h = '点击继续你将加入' . $side . '阵营！<br/>';
        $h .= self::link('继续', $do, $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function handleJoin($pid, $camp, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cur = self::campOf($pid);
        if ($cur !== '') {
            return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $land = self::hqOfCamp($camp);
        if (!$land) {
            return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!class_exists('AchieveDb', false) || !AchieveDb::joinCamp($pid, $camp)) {
            return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        $html = self::goToCampScene($pid, $land[0], $land[1], $wjid);
        if ($html === false) {
            return '传送失败，未能到达指挥营地。<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        return $html;
    }

    public static function renderXianzi($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $h = "接引殿<br/>";
        $h .= "接引仙女：来了天宫就要守规矩，不然巨灵神会对你不客气的！<br/>";
        class_exists('Zhuanzhi109');
        if (class_exists('Zhuanzhi109', false) && Zhuanzhi109::stage($pid) === 18) {
            $h .= self::link('【转生】和接引仙子说话', 'camp_zz109_jie', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        }
        $h .= self::link('【退出阵营】', 'camp_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= "接引仙女:站在接引殿的仙女，接引过往的神佛~<br/>";
        $h .= "要移动到那个区域？<br/>";
        $tps = self::teleports();
        foreach ($tps as $row) {
            $h .= self::link($row['label'], 'camp_tp_' . $row['key'], $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        }
        $h .= "=====================<br/>";
        $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function teleports()
    {
        return array(
            array('key' => 'cac', 'label' => '长安城(4万两)', 'silver' => self::SILVER_TP_CHANGAN, 'dtx' => 1, 'dty' => 0, 'camp' => ''),
            array('key' => 'df', 'label' => '地府(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => 22, 'dty' => 2, 'camp' => ''),
            array('key' => 'slq', 'label' => '【双龙桥(阵营)】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => self::DTX, 'dty' => self::DTY_BRIDGE, 'camp' => ''),
            array('key' => 'cjyd', 'label' => '【阐教先锋指挥营地(阵营)】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => self::DTX, 'dty' => self::DTY_C_HQ, 'camp' => '阐教'),
            array('key' => 'jjyd', 'label' => '【截教先锋指挥营地(阵营)】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => self::DTX, 'dty' => self::DTY_J_HQ, 'camp' => '截教'),
            array('key' => 'dlg', 'label' => '【兜率宫】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => 23, 'dty' => 24, 'camp' => ''),
            array('key' => 'zyt', 'label' => '【斩妖台】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => 23, 'dty' => 29, 'camp' => ''),
            array('key' => 'yc', 'label' => '【瑶池】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => 23, 'dty' => 23, 'camp' => ''),
            array('key' => 'zwg', 'label' => '【紫微宫】(2万两)', 'silver' => self::SILVER_TP_AREA, 'dtx' => 23, 'dty' => 14, 'camp' => ''),
        );
    }

    public static function handleTeleport($pid, $key, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $row = null;
        foreach (self::teleports() as $t) {
            if ($t['key'] === $key) { $row = $t; break; }
        }
        if (!$row) return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        if ($row['camp'] !== '') {
            $c = self::campOf($pid);
            if ($c !== $row['camp']) {
                return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
        }
        if (!self::loadEmsy() || !EmsyAbyss::takeSilver($pid, (int)$row['silver'])) {
            $h = self::notEnoughSilver() . '<br/>';
            $h .= self::link('返回上一级', 'camp_xianzi', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
            $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return $h;
        }
        if (function_exists('fb_go_scene')) {
            ob_start();
            fb_go_scene($wjid, (int)$row['dtx'], (int)$row['dty']);
            return ob_get_clean();
        }
        if (self::loadEmsy()) EmsyAbyss::warp($pid, (int)$row['dtx'], (int)$row['dty']);
        return self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
    }

    public static function renderLeaveForm($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $clj[] = 772;
        $npc[] = 'camp_leave_do';
        $fid = $cmid;
        $h = "确认退出阵营输入【1】，退出阵营将清空当前贡献值<br/>";
        $h .= "<form action='xy.php?uid={$wjid}&&cmd={$fid}&&sid={$a1}' method='post'>";
        $h .= "退出:<input name=\"n\" type=\"text\"/><br/>";
        $h .= "<input name=\"submit\" type=\"submit\" title=\"提交\" value=\"提交\"/></form><br/>";
        $h .= self::link('忽略输入并继续', 'camp_leave_skip', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function handleLeave($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $skip)
    {
        $cur = self::campOf($pid);
        if ($cur === '') {
            return self::conditionFail() . '<br/>' . self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        }
        if (!$skip) {
            $n = isset($_POST['n']) ? trim((string)$_POST['n']) : '';
            if ($n !== '1') {
                return self::renderLeaveForm($wjid, $a1, $cmid, $cdid, $clj, $npc);
            }
        }
        $left = self::leaveCamp($pid);
        $h = self::leaveSuccessText($left) . '<br/>';
        $h .= self::link('返回上一级', 'camp_xianzi', $wjid, $a1, $cmid, $cdid, $clj, $npc) . '<br/>';
        $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

    public static function renderWanshou($pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        class_exists('TiangongMap');
        $msg = class_exists('TiangongMap', false) ? TiangongMap::noOwnerText() : '你没有该房屋的所有权！';
        $house = null;
        $dbOk = class_exists('TiangongItems', false) && TiangongItems::dbAvailable();
        if (!$dbOk && is_file(dirname(__FILE__) . '/TiangongItems.php')) {
            if (!class_exists('TiangongItems', false)) class_exists('TiangongItems');
            $dbOk = class_exists('TiangongItems', false) && TiangongItems::dbAvailable();
        }
        if ($dbOk && class_exists('TiangongMap', false)) {
            TiangongMap::ensureHouse();
            class_exists('StreetFeat');
            if (class_exists('StreetFeat', false) && method_exists('StreetFeat', 'findJu')) {
                $house = StreetFeat::findJu((int)$pid, TiangongMap::houseCode());
            }
        }
        if ($house) {
            $h = self::link('进入住宅', 'house_enter_' . (int)$house['instance_id'], $wjid, $a1, $cmid, $cdid, $clj, $npc, 2) . '<br/>';
            $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
            return $h;
        }
        $h = $msg . '<br/>';
        $h .= self::backGame($wjid, $a1, $cmid, $cdid, $clj, $npc);
        return $h;
    }

}
