<?php
/**
 * 如意传送门已结算副本对齐（批次 1）。
 * 文案只采用官方「原文」；未跑通的内场/奖励不编造。
 * PHP 5.6：不用 ??、类型声明、调用末尾逗号。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/ItemDb.php';

class FubenAlign
{
    const CD_SEC = 1800;

    private static function loadIce()
    {
        if (!class_exists('IceTower', false)) {
            $f = dirname(__FILE__) . '/IceTower.php';
            if (is_file($f)) require_once $f;
        }
        return class_exists('IceTower', false);
    }

    /** 老君炉炉口。不可用 97,0：该格已是国家广场（CountrySystem 也传送到此）。 */
    const LJK_DTX = 106;
    const LJK_DTY = 0;
    const LJL_F1_DTX = 34;
    const LJL_F2_DTX = 98;
    const LJL_PANCHI_ID = 90157;
    const LJL_HUONIAO_ID = 90185;
    /** 普通一层走进开战约四成（2026-11-23 探索日志） */
    const LJL_ORD_ATK_CHANCE_F1 = 40;
    /** 普通二层走进经常开战，但 2026-11-24 不是每一步都打 */
    const LJL_ORD_ATK_CHANCE_F2 = 80;

    /** 囚灵无日峰：迷雾层 dtx=99，入口 dty=2；五个 Boss 区 dtx 100-104 */
    const QL_DTX = 99;
    const QL_GATE = 2;

    /** 狮驼洞内场 / 狮驼岭外图。不用已有 dtx=83（旧山门图）。 */
    const SLD_DTX = 107;
    const SLD_LING_DTX = 108;
    const SLD_XUNLUO_ID = 90186;
    const SLD_XIANG_ID = 90187;

    /** 连环洞内场 / 隐雾山外图。 */
    const LHDONG_DTX = 109;
    const YINWU_DTX = 110;
    const LHDONG_XUNLUO_ID = 90194;
    const LHDONG_HARD_TOULING_ID = 90199;

    /** 通天河外图。离开水府落到 (4，5)。不用车迟国旧格 27,20。 */
    const TTSF_DTX = 81;
    const TTSF_RIVER_DTX = 111;

    /** 演武斗法图内场 22 间。外图花园单独 dtx。不用 97,0（国家广场）也不用 0,0（渔村广场）。 */
    const YWDT_DTX = 112;
    const YWDT_GARDEN_DTX = 113;
    const YWDT_GARDEN_DTY = 0;
    const YWDT_YANG_ID = 90207;
    const YWDT_LU_ID = 90208;
    const YWDT_HU_ID = 90209;
    const YWDT_LEAVE_DTX = 27;
    const YWDT_LEAVE_DTY = 0;

    /** 四圣试真心：入口用已有 416,5【苑亭大宅】；内场四间新 dtx=114。正院用 416,10 虚拟格。 */
    const SSSX_DTX = 114;
    const SSSX_HUB_DTX = 416;
    const SSSX_HUB_DTY = 5;
    const SSSX_COURT_DTY = 10;
    const SSSX_YEDU_DTX = 25;
    const SSSX_YEDU_DTY = 13;
    const SSSX_GUANYIN_ID = 90210;
    const SSSX_PUXIAN_ID = 90211;
    const SSSX_WENSHU_ID = 90212;
    const SSSX_LISHAN_ID = 90213;

    /** 金兜洞普通：外口 54,1=(3,4)；内场 53。困难只见入口，不编内图。 */
    const JDD_MOUNTAIN_DTX = 54;
    const JDD_GATE_DTY = 1;
    const JDD_DTX = 53;
    const JDD_NIUJING_ID = 90214;
    const JDD_DUANWEI_ID = 90215;
    const JDD_XUNLUO_ID = 90216;
    const MISHAN_DTX = 115;
    const MIANSHAN_DTX = 116;
    const HUKOU_DTX = 117;
    const BAOTOU_DTX = 118;
    const XYG_DTX = 119;
    const XRG_DTX = 120;
    const XYD_DTX = 121;
    const QLS_DTX = 122;
    const JMG_DTX = 123;
    const BZS_DTX = 124;
    const SLX_DTX = 125;
    const MYS_DTX = 126;
    const LSHJ_DTX = 127;
    const LS_DTX = 128;
    const LY_DTX = 129;
    const QFD_DTX = 130;
    const SLX_TUJING_ID = 90268;
    const SLX_KUANG_ID = 90269;
    const LY_GUARD_ID = 90286;
    const LY_BATIAN_ID = 90293;
    const QFD_SHILIAN_ID = 90294;
    const QFD_WANGFO_ID = 90307;
    const CBD_DTX = 131;
    const RSH_DTX = 132;
    const PLZZ_DTX = 133;
    const SSSJ_DTX = 134;
    const GSW_DTX = 135;
    const YLGC_DTX = 136;
    const SMGD_DTX = 137;
    const BWSL_DTX = 138;
    const ANKU_DTX = 139;
    const ZDZY_DTX = 140;
    const EMGC_DTX = 141;
    const EMSY_DTX = 142; // 噩梦深渊（官方 2026-11-24）
    const TTT_OFFICIAL_DTX = 143; // 官方通天塔内场（洞穴深处起至葫芦洞）
    const ANKU_WEI_ID = 90328;
    const ZDZY_SHEZU_ID = 90329;
    const ZDZY_XIANGLIU_ID = 90330;
    const EMGC_WOLF_ID = 90331;
    const EMGC_BOAR_ID = 90332;
    const EMGC_BOAR_KING_ID = 90333;
    const EMGC_WOLF_KING_ID = 90334;
    const EMGC_LANTERN_ID = 90335;
    const EMGC_CANDLE_ID = 90336;
    const EMGC_LANTERN_B_ID = 90337;
    const EMGC_CANDLE_B_ID = 90338;
    const EMGC_SNAKE_ID = 90339;
    const EMGC_DIAO_ID = 90340;
    const EMGC_ZIZHU_ID = 90341;
    const EMGC_HUWANG_ID = 90342;
    const EMGC_XUELANG_ID = 90343;
    const EMGC_CANGLANG_ID = 90344;
    const EMGC_CANGLANG_KING_ID = 90345;
    const EMGC_HU_ID = 90346;
    const EMGC_HU_KING_ID = 90347;
    // 2026-11-24 14:00 窗口补记：135 / 155 / 175 / 195 与 99 的【千年冰雪妖姬】
    const EMGC_LU_ID = 90348;
    const EMGC_XIONG_KING_ID = 90349;
    const EMGC_SHANYAO_ID = 90350;
    const EMGC_LINGYANG_ID = 90351;
    const EMGC_LINGYANG_KING_ID = 90352;
    const EMGC_HUYAO_ID = 90353;
    const EMGC_HUYAO_KING_ID = 90354;
    const EMGC_BINGXUE_ID = 90355;
    const CBD_TONGZI_ID = 90313;
    const CBD_LANG_ID = 90314;
    const CBD_DULING_ID = 90315;
    const CBD_DULING_H_ID = 90316;
    const RSH_YOULIAN_ID = 90317;
    const PLZZ_ZHUOQI_ID = 90318;
    const PLZZ_LONG_ID = 90319;
    const SMGD_LINGYAO_ID = 90320;
    const SMGD_SHOUJIANG_ID = 90321;
    const SMGD_ZUOSHOU_ID = 90322;
    const YLGC_HUANWU_ID = 90323;
    const YLGC_HEIYI_ID = 90324;
    const YLGC_SHAOBING_ID = 90325;
    const YLGC_KUANGGONG_ID = 90326;
    const YLGC_JISHI_ID = 90327;
    const BFG_DTX = 43;
    const BFG_LEAVE_DTY = 31;
    const JPF_SW = 22;
    const TZG_SW = 23;
    const XYG_PATROL_ID = 90242;
    const XYD_PATROL_ID = 90252;
    const JMG_PATROL_ID = 90261;
    const FXQ_SW = 20;
    const YHQ_SW = 21;
    const MISHAN_PATROL_ID = 90222;
    const HUKOU_PATROL_ID = 90223;

    public static function itemIdByName($name)
    {
        return self::loadIce() ? IceTower::itemIdByName($name) : 0;
    }

    public static function giveNamed($pid, $name, $qty, $reason, $op)
    {
        return self::loadIce() ? IceTower::giveNamed($pid, $name, $qty, $reason, $op) : false;
    }

    public static function consumeNamed($pid, $name, $qty, $reason, $op)
    {
        $id = self::itemIdByName($name);
        if ($id <= 0) return false;
        if (!class_exists('BigQty', false)) require_once __DIR__ . '/BigQty.php';
        return ItemDb::consume($pid, $id, BigQty::norm($qty), $reason, $op) !== false;
    }

    public static function qtyNamed($pid, $name)
    {
        $id = self::itemIdByName($name);
        if ($id <= 0) return 0;
        if (!class_exists('BigQty', false)) require_once __DIR__ . '/BigQty.php';
        return BigQty::compat(ItemDb::qty($pid, $id));
    }

    public static function instances()
    {
        static $o = null;
        if ($o !== null) return $o;
        $o = array();
        foreach (self::catalog() as $row) {
            $o[$row['id']] = $row;
        }
        return $o;
    }

    public static function inst($id)
    {
        $all = self::instances();
        return isset($all[$id]) ? $all[$id] : null;
    }

    public static function instAt($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $found = array();
        foreach (self::instances() as $id => $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            $hubs = isset($row['hubs']) ? $row['hubs'] : array((int)$row['hub']);
            if (in_array($dty, $hubs, true)) $found[] = $row;
        }
        return $found;
    }

    public static function today()
    {
        return date('Y-m-d');
    }

    public static function pkey($id, $suffix)
    {
        return 'fb_' . $id . '_' . $suffix;
    }

    public static function sync($pid, $id)
    {
        $pid = (int)$pid;
        $row = self::inst($id);
        if ($pid <= 0 || !$row) return;
        if (PlayerDb::get($pid, self::pkey($id, 'day'), '') !== self::today()) {
            PlayerDb::set($pid, self::pkey($id, 'day'), self::today());
            PlayerDb::set($pid, self::pkey($id, 'active'), '0');
            PlayerDb::set($pid, self::pkey($id, 'killed'), '');
            PlayerDb::set($pid, self::pkey($id, 'claimed'), '');
            PlayerDb::set($pid, self::pkey($id, 'cd_room'), '-1');
            PlayerDb::set($pid, self::pkey($id, 'cd_start'), '0');
            $rooms = isset($row['mobs']) ? $row['mobs'] : array();
            foreach ($rooms as $dty => $tmp) {
                PlayerDb::set($pid, self::pkey($id, 'r' . (int)$dty), '0');
            }
            if ($id === 'psd_h') {
                PlayerDb::set($pid, 'fb_psd_h_stage', '0');
                PlayerDb::set($pid, 'fb_psd_h_mid', '');
                PlayerDb::set($pid, 'fb_psd_h_mid2', '');
                PlayerDb::set($pid, 'fb_psd_h_story', '');
            }
            if ($id === 'ywdt') {
                PlayerDb::set($pid, self::pkey($id, 'chests'), '');
            }
            if ($id === 'bjd_h') {
                PlayerDb::set($pid, 'fb_bjd_honghai_at', '0');
            }
            if ($id === 'xyg') {
                PlayerDb::set($pid, 'fb_xyg_herb', '0');
            }
            if ($id === 'xyd' || $id === 'xyd_h') {
                PlayerDb::set($pid, 'fb_xyd_herb', '0');
            }
            if ($id === 'ly' || $id === 'ly_h') {
                PlayerDb::set($pid, 'fb_ly_bell', '0');
            }
            if ($id === 'qfd' || $id === 'qfd_h') {
                PlayerDb::set($pid, 'fb_qfd_jing_at', '0');
            }
            if ($id === 'cbd' || $id === 'cbd_h') {
                PlayerDb::set($pid, self::pkey($id, 'kills'), '0');
                PlayerDb::set($pid, self::pkey($id, 'tile'), '0');
            }
            if ($id === 'ylgc') {
                PlayerDb::set($pid, 'fb_ylgc_kuang', '0');
                PlayerDb::set($pid, 'fb_ylgc_heiyi', '0');
                PlayerDb::set($pid, 'fb_gsw_pick', '0');
            }
            if ($id === 'smgd') {
                PlayerDb::set($pid, 'fb_smgd_first', '0');
            }
            if ($id === 'plzz') {
                PlayerDb::set($pid, 'fb_plzz_accept', '0');
            }
        }
    }

    public static function active($pid, $id)
    {
        self::sync($pid, $id);
        return (int)PlayerDb::get($pid, self::pkey($id, 'active'), '0') === 1;
    }

    public static function claimed($pid, $id)
    {
        self::sync($pid, $id);
        return PlayerDb::get($pid, self::pkey($id, 'claimed'), '') === self::today();
    }

    private static function killedRaw($pid, $id)
    {
        self::sync($pid, $id);
        $s = (string)PlayerDb::get($pid, self::pkey($id, 'killed'), '');
        return $s === '' ? array() : explode('|', trim($s, '|'));
    }

    public static function hasKilled($pid, $id, $key)
    {
        return in_array((string)$key, self::killedRaw($pid, $id), true);
    }

    private static function markKilled($pid, $id, $key)
    {
        if (self::hasKilled($pid, $id, $key)) return;
        $s = (string)PlayerDb::get($pid, self::pkey($id, 'killed'), '');
        PlayerDb::set($pid, self::pkey($id, 'killed'), trim($s, '|') === '' ? $key . '|' : trim($s, '|') . '|' . $key . '|');
    }

    public static function bossDone($pid, $id, $mid)
    {
        return self::hasKilled($pid, $id, 'b' . (int)$mid);
    }

    public static function killStore($id)
    {
        $row = self::inst($id);
        if ($row && !empty($row['share_kill'])) return $row['share_kill'];
        return $id;
    }

    public static function bossesOf($id)
    {
        $out = array();
        $row = self::inst($id);
        if ($row && !empty($row['bosses'])) {
            foreach ($row['bosses'] as $mid => $def) $out[$mid] = $def;
        }
        foreach (self::instances() as $oid => $orow) {
            if (!empty($orow['share_kill']) && $orow['share_kill'] === $id && !empty($orow['bosses'])) {
                foreach ($orow['bosses'] as $mid => $def) $out[$mid] = $def;
            }
        }
        return $out;
    }

    public static function allBossDone($pid, $id)
    {
        $row = self::inst($id);
        if ($row && !empty($row['kill_need'])) {
            return (int)PlayerDb::get((int)$pid, self::pkey($id, 'kills'), '0') >= (int)$row['kill_need'];
        }
        $bosses = self::bossesOf($id);
        if (!$bosses) return false;
        $store = self::killStore($id);
        foreach ($bosses as $mid => $def) {
            if (!self::bossDone($pid, $store, $mid)) return false;
        }
        return true;
    }

    public static function readyToClaim($pid, $id)
    {
        $row = self::inst($id);
        if ($row && !empty($row['no_claim'])) return false;
        return self::active($pid, $id) && self::allBossDone($pid, $id) && !self::claimed($pid, $id);
    }

    public static function activateReadyOnly($pid, $id)
    {
        if (self::readyToClaim($pid, $id)) {
            return array('claimed', self::claim($pid, $id));
        }
        return false;
    }

    public static function forceActivate($pid, $id)
    {
        $pid = (int)$pid;
        self::sync($pid, $id);
        PlayerDb::set($pid, self::pkey($id, 'active'), '1');
        return true;
    }

    public static function bossVisible($pid, $id, $mid)
    {
        $pid = (int)$pid;
        $id = (string)$id;
        $mid = (int)$mid;
        if ($mid === self::ZDZY_XIANGLIU_ID) {
            return true;
        }
        if ($id === 'zyt' && $mid === 90146) {
            // 本轮首次落地、走完迷宫、打完素衣和双头后再回(4，0)都未见；打完两只密牢 Boss 后才出现
            if (!self::bossDone($pid, 'zyt', 90144) || !self::bossDone($pid, 'zyt', 90145)) {
                return false;
            }
        }
        if ($mid === 90177) {
            if (self::psdHardStage($pid) < 4 || !self::psdStorySeen($pid)) return false;
        }
        if ($mid === 90170) {
            // 官方本轮打完困难牛魔王后未见【归来的红孩儿】，不出现
            return false;
        }
        if ($mid === self::LY_BATIAN_ID && self::lyBellCount($pid) < 3) {
            return false;
        }
        if ($mid === self::QFD_WANGFO_ID && !self::qfdWangfoVisible($pid)) {
            return false;
        }
        if ($mid === self::YLGC_JISHI_ID && (int)PlayerDb::get($pid, 'fb_ylgc_kuang', '0') < 3) {
            return false;
        }
        if ($mid === self::PLZZ_LONG_ID && (int)PlayerDb::get($pid, 'fb_plzz_accept', '0') <= 0) {
            return false;
        }
        $row = self::inst($id);
        if ($row && !empty($row['kill_need'])) {
            if (!self::active($pid, $id) || self::claimed($pid, $id)) return false;
            if (self::bossDone($pid, $id, $mid)) return false;
            return (int)PlayerDb::get($pid, self::pkey($id, 'kills'), '0') < (int)$row['kill_need'];
        }
        // 米山修正：只开普通只出普通，只开困难只出困难；两边都开才同场。
        if ($id === 'plzz' || $id === 'smgd' || $id === 'ylgc') {
            if ($mid === self::SMGD_SHOUJIANG_ID || $mid === self::SMGD_ZUOSHOU_ID || $mid === self::YLGC_JISHI_ID || $mid === self::PLZZ_LONG_ID) {
                return !self::bossDone($pid, $id, $mid);
            }
        }
        return self::active($pid, $id) && !self::bossDone($pid, $id, $mid);
    }

    /**
     * @return string|array 字符串状态，或 array('claimed', lines) / array('error', msg)
     */
    public static function activate($pid, $id)
    {
        $pid = (int)$pid;
        $row = self::inst($id);
        if (!$row) return 'error';
        self::sync($pid, $id);
        if (self::readyToClaim($pid, $id)) {
            return array('claimed', self::claim($pid, $id));
        }
        // 金兜洞：结算后再点激活可扣英雄牌开第二轮（官方同一日两次结算）
        if (self::claimed($pid, $id) && !empty($row['re_activate_item'])) {
            $nm = $row['re_activate_item'][0];
            $qty = (int)$row['re_activate_item'][1];
            if (self::qtyNamed($pid, $nm) < $qty) {
                $msg = isset($row['need_item_fail']) ? $row['need_item_fail'] : ('你没有' . $nm . 'x' . $qty . '！');
                return array('error', $msg);
            }
            if (!self::consumeNamed($pid, $nm, $qty, 'fuben', 'fb:' . $id . ':re')) {
                $msg = isset($row['need_item_fail']) ? $row['need_item_fail'] : ('你没有' . $nm . 'x' . $qty . '！');
                return array('error', $msg);
            }
            PlayerDb::set($pid, self::pkey($id, 'active'), '1');
            PlayerDb::set($pid, self::pkey($id, 'killed'), '');
            PlayerDb::set($pid, self::pkey($id, 'claimed'), '');
            $costLines = isset($row['ok_cost_lines']) ? $row['ok_cost_lines'] : array('失去' . $nm . 'x' . $qty);
            $ok = isset($row['re_ok_text']) ? $row['re_ok_text'] : $row['ok_text'];
            return array('ok_cost', $ok, $costLines);
        }
        if (self::claimed($pid, $id) && !empty($row['reclick_ok_after_claim'])) {
            return 'reclick';
        }
        if (self::claimed($pid, $id)) return 'done';
        if (self::active($pid, $id)) return 'already';

        // 激活费用（官方有记录的才扣）
        if (!empty($row['need_item'])) {
            $nm = $row['need_item'][0];
            $qty = (int)$row['need_item'][1];
            if (self::qtyNamed($pid, $nm) < $qty) {
                $msg = isset($row['need_item_fail']) ? $row['need_item_fail'] : ('你没有' . $nm . 'x' . $qty . '！');
                return array('error', $msg);
            }
        }
        if (!empty($row['need_silver'])) {
            $need = (int)$row['need_silver'];
            require_once __DIR__ . '/CurrencyDb.php';
            // 不够则不激活
            if (!CurrencyDb::adjust($pid, (string)(-$need), 'bag')) {
                $msg = isset($row['need_silver_fail']) ? $row['need_silver_fail'] : '银两不足！';
                return array('error', $msg);
            }
        }
        if (!empty($row['need_item'])) {
            $nm = $row['need_item'][0];
            $qty = (int)$row['need_item'][1];
            if (!self::consumeNamed($pid, $nm, $qty, 'fuben', 'fb:' . $id)) {
                // 银两若已扣，尽量不走到这里；材料不足在前面已拦
                $msg = isset($row['need_item_fail']) ? $row['need_item_fail'] : ('你没有' . $nm . 'x' . $qty . '！');
                return array('error', $msg);
            }
        }
        PlayerDb::set($pid, self::pkey($id, 'active'), '1');
        if (!empty($row['ok_cost_lines'])) {
            return array('ok_cost', $row['ok_text'], $row['ok_cost_lines']);
        }
        return 'ok';
    }


    public static function forceGrant($pid, $id)
    {
        $pid = (int)$pid;
        $row = self::inst($id);
        if (!$row || self::claimed($pid, $id)) return array();
        self::sync($pid, $id);
        require_once __DIR__ . '/FuliActive.php';
        if (!empty($row['reward_active'])) {
            FuliActive::addPoints($pid, (int)$row['reward_active']);
        }
        if (!empty($row['reward_exp'])) {
            PlayerDb::addExp($pid, (int)$row['reward_exp']);
        }
        if (!empty($row['reward_silver'])) {
            PlayerDb::addSilver($pid, (int)$row['reward_silver']);
        }
        if (!empty($row['reward_items'])) {
            foreach ($row['reward_items'] as $it) {
                self::giveNamed($pid, $it[0], (int)$it[1], 'fuben', 'fb:' . $id);
            }
        }
        if (!empty($row['reward_prestige'])) {
            require_once __DIR__ . '/HunyuanBless.php';
            $pr = $row['reward_prestige'];
            HunyuanBless::prestigeAdd($pid, (int)$pr[0], (int)$pr[1], $pr[2]);
        }
        PlayerDb::set($pid, self::pkey($id, 'claimed'), self::today());
        if (!self::active($pid, $id)) {
            PlayerDb::set($pid, self::pkey($id, 'active'), '1');
        }
        return isset($row['claim_lines']) ? $row['claim_lines'] : array();
    }

    public static function claim($pid, $id)
    {
        $pid = (int)$pid;
        $row = self::inst($id);
        if (!$row || !self::readyToClaim($pid, $id)) return array();

        require_once __DIR__ . '/FuliActive.php';
        if (!empty($row['reward_active'])) {
            FuliActive::addPoints($pid, (int)$row['reward_active']);
        }
        if (!empty($row['reward_exp'])) {
            PlayerDb::addExp($pid, (int)$row['reward_exp']);
        }
        if (!empty($row['reward_silver'])) {
            PlayerDb::addSilver($pid, (int)$row['reward_silver']);
        }
        if (!empty($row['reward_items'])) {
            foreach ($row['reward_items'] as $it) {
                self::giveNamed($pid, $it[0], (int)$it[1], 'fuben', 'fb:' . $id);
            }
        }
        if (!empty($row['reward_prestige'])) {
            require_once __DIR__ . '/HunyuanBless.php';
            $pr = $row['reward_prestige'];
            HunyuanBless::prestigeAdd($pid, (int)$pr[0], (int)$pr[1], $pr[2]);
        }
        PlayerDb::set($pid, self::pkey($id, 'claimed'), self::today());
        if ($id === 'xyg') {
            self::sync($pid, 'xyg2');
            PlayerDb::set($pid, self::pkey('xyg2', 'active'), '1');
            PlayerDb::set($pid, self::pkey('xyg2', 'killed'), '');
            PlayerDb::set($pid, self::pkey('xyg2', 'claimed'), '');
        }
        return isset($row['claim_lines']) ? $row['claim_lines'] : array();
    }

    public static function onKill($pid, $monsterId, $dtx, $dty)
    {
        $pid = (int)$pid;
        $monsterId = (int)$monsterId;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $out = array('task' => array(), 'drops' => array());
        if (!class_exists('EmsyAbyss', false)) {
            $__emsy = dirname(__FILE__) . '/EmsyAbyss.php';
            if (is_file($__emsy)) require_once $__emsy;
        }
        if (class_exists('EmsyAbyss', false) && EmsyAbyss::midFloor($monsterId)) {
            $em = EmsyAbyss::onKill($pid, $monsterId, $dtx, $dty);
            if (!empty($em['drops'])) $out['drops'] = array_merge($out['drops'], $em['drops']);
            if (!empty($em['task'])) $out['task'] = array_merge($out['task'], $em['task']);
        }
        if (!class_exists('TttOfficial', false)) {
            $__ttt = dirname(__FILE__) . '/TttOfficial.php';
            if (is_file($__ttt)) require_once $__ttt;
        }
        if (class_exists('TttOfficial', false) && (TttOfficial::isMid($monsterId) || TttOfficial::isZone($dtx))) {
            $tt = TttOfficial::onKill($pid, $monsterId, $dtx, $dty);
            if (!empty($tt['drops'])) $out['drops'] = array_merge($out['drops'], $tt['drops']);
            if (!empty($tt['task'])) $out['task'] = array_merge($out['task'], $tt['task']);
        }
        if ($monsterId === 90157) {
            self::markPanchiDeadOnTile($pid, $dty);
        }
        if ($monsterId === self::SLD_XIANG_ID) {
            self::sldApplyLingWarp($pid);
        }
        if ($monsterId === 90141) {
            self::zytOnYouhunKill($pid);
        }
        if ($monsterId === 90205) {
            self::gateEnterOnKill($pid, 'bglm');
        }
        if ($monsterId === 90206) {
            self::gateEnterOnKill($pid, 'byd');
        }
        if ($monsterId === self::JDD_XUNLUO_ID) {
            self::gateEnterOnKill($pid, 'jdd', 1);
        }
        if ($monsterId === self::SLX_TUJING_ID) {
            self::gateEnterOnKill($pid, 'slx_mys', 2);
            if (self::giveNamed($pid, '野兔骨', 2, 'fuben', 'npc:' . $monsterId)) {
                $out['drops'][] = '得到野兔骨x2';
            }
        }
        if ($monsterId === self::CBD_DULING_ID || $monsterId === self::CBD_DULING_H_ID) {
            $fid = ($monsterId === self::CBD_DULING_H_ID) ? 'cbd_h' : 'cbd';
            self::sync($pid, $fid);
            if (self::active($pid, $fid) && !self::claimed($pid, $fid)) {
                $n = (int)PlayerDb::get($pid, self::pkey($fid, 'kills'), '0') + 1;
                if ($n > 5) $n = 5;
                PlayerDb::set($pid, self::pkey($fid, 'kills'), (string)$n);
                PlayerDb::set($pid, self::pkey($fid, 'tile'), '0');
                $stones = ($fid === 'cbd_h') ? array(5, 4, 2, 3, 3) : array(1, 3, 3, 3, 2);
                $qty = (int)$stones[$n - 1];
                if (self::giveNamed($pid, '〖大渡灵宝箱〗', 1, 'fuben', 'npc:' . $monsterId)) {
                    $out['drops'][] = '得到〖大渡灵宝箱〗x1';
                }
                if (self::giveNamed($pid, '〖因果石〗', $qty, 'fuben', 'npc:' . $monsterId)) {
                    $out['drops'][] = '得到〖因果石〗x' . $qty;
                }
                $tn = ($fid === 'cbd_h') ? '*【渡灵】(困难)' : '*【渡灵】';
                $out['task'][] = '任务:' . $tn . '(' . $n . '/5)';
            }
            return $out;
        }
        if ($monsterId === self::YLGC_HUANWU_ID) {
            self::gateEnterOnKill($pid, 'gsw', 1);
        }
        if ($monsterId === self::PLZZ_LONG_ID || $monsterId === self::SMGD_ZUOSHOU_ID) {
            return $out;
        }
        if ($monsterId === self::ZDZY_XIANGLIU_ID || $monsterId === self::ZDZY_SHEZU_ID) {
            return $out;
        }
        if ($monsterId === self::ANKU_WEI_ID) {
            if (PlayerDb::get($pid, 'fb_anku_wei_exp', '') !== '1') {
                PlayerDb::set($pid, 'fb_anku_wei_exp', '1');
                PlayerDb::addExp($pid, 267200);
                $out['drops'][] = '经验+267200';
            }
            return $out;
        }
        if ($dtx === self::EMGC_DTX) {
            return self::emgcOnKill($pid, $monsterId, $dty);
        }
        if ($monsterId === self::YLGC_KUANGGONG_ID) {
            $n = (int)PlayerDb::get($pid, 'fb_ylgc_kuang', '0');
            if ($n < 3) PlayerDb::set($pid, 'fb_ylgc_kuang', (string)($n + 1));
            return $out;
        }
        if ($monsterId === self::YLGC_HEIYI_ID) {
            $n = (int)PlayerDb::get($pid, 'fb_ylgc_heiyi', '0');
            if ($n < 2) {
                $n++;
                PlayerDb::set($pid, 'fb_ylgc_heiyi', (string)$n);
                $qty = ($n === 1) ? 14 : 7;
                if (self::giveNamed($pid, '古树精气（碎片）', $qty, 'fuben', 'npc:' . $monsterId)) {
                    $out['drops'][] = '得到古树精气（碎片）x' . $qty;
                }
                $out['task'][] = '任务:浊气黑衣贼(' . $n . '/4)';
            }
            return $out;
        }
        if ($monsterId === 90180 && self::active($pid, 'psd_h') && self::psdHardStage($pid) === 1) {
            $n = (int)PlayerDb::get($pid, self::pkey('psd_h', 'r1'), '0') + 1;
            PlayerDb::set($pid, self::pkey('psd_h', 'r1'), (string)$n);
        }
        if ($monsterId === 90181 && self::active($pid, 'psd_h') && self::psdHardStage($pid) === 1) {
            $n = (int)PlayerDb::get($pid, self::pkey('psd_h', 'r2'), '0') + 1;
            PlayerDb::set($pid, self::pkey('psd_h', 'r2'), (string)$n);
        }
        foreach (self::instances() as $id => $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            self::sync($pid, $id);
            $bdef = null;
            if (isset($row['bosses'][$monsterId])) $bdef = $row['bosses'][$monsterId];
            elseif (isset($row['optional_bosses'][$monsterId])) $bdef = $row['optional_bosses'][$monsterId];
            if ($bdef) {
                $store = self::killStore($id);
                self::sync($pid, $store);
                if (self::bossDone($pid, $store, $monsterId)) continue;
                self::markKilled($pid, $store, 'b' . $monsterId);
                self::markKilled($pid, $store, 'r' . $dty);
                $bn = $bdef[1];
                if (empty($row['no_task_bosses'][$monsterId])) {
                    $out['task'][] = '任务：' . $bn . '(1/1)';
                }
                $drops = array();
                if (!empty($row['boss_drops'][$monsterId])) $drops = $row['boss_drops'][$monsterId];
                if (!empty($row['boss_drops_roll'][$monsterId])) {
                    $drops = array_merge($drops, self::rollDrops($row['boss_drops_roll'][$monsterId]));
                }
                foreach ($drops as $it) {
                    if (self::giveNamed($pid, $it[0], (int)$it[1], 'fuben', 'npc:' . $monsterId)) {
                        $out['drops'][] = '得到' . $it[0] . 'x' . (int)$it[1];
                    }
                }
                if ($monsterId === 90140) {
                    $ok = false;
                    if (!class_exists('HunyuanBless', false) && is_file(__DIR__ . '/HunyuanBless.php')) {
                        require_once __DIR__ . '/HunyuanBless.php';
                    }
                    if (class_exists('HunyuanBless') && method_exists('HunyuanBless', 'prestigeAdd')) {
                        HunyuanBless::prestigeAdd($pid, 14, 200000, '车迟国声望');
                        $ok = true;
                    } elseif (class_exists('XianhunUpgrade') && method_exists('XianhunUpgrade', 'prestigeAdd')) {
                        XianhunUpgrade::prestigeAdd($pid, 14, 200000, '车迟国声望');
                        $ok = true;
                    }
                    if ($ok) $out['drops'][] = '车迟国声望+200000';
                }
                continue;
            }
            if (empty($row['mobs'][$dty])) continue;
            if (self::hasKilled($pid, $id, 'r' . $dty)) continue;
            $need = (int)$row['mobs'][$dty][1];
            $mid = (int)$row['mobs'][$dty][0];
            if ($mid !== $monsterId) continue;
            $count = (int)PlayerDb::get($pid, self::pkey($id, 'r' . $dty), '0') + 1;
            PlayerDb::set($pid, self::pkey($id, 'r' . $dty), (string)$count);
            if ($count >= $need) self::markKilled($pid, $id, 'r' . $dty);
        }
        return $out;
    }

    public static function attachBosses($npcs, $dtx, $dty, $pid)
    {
        if (!is_array($npcs)) $npcs = array();
        foreach (self::instances() as $id => $row) {
            if ($id === 'ttt') continue; // 2026-11-24 清空原版通天塔怪物玩法
            if ((int)$row['dtx'] !== (int)$dtx) continue;
            $allB = array();
            if (!empty($row['bosses'])) $allB = $row['bosses'];
            if (!empty($row['optional_bosses'])) {
                foreach ($row['optional_bosses'] as $omid => $odef) $allB[$omid] = $odef;
            }
            if (!$allB) continue;
            $store = self::killStore($id);
            // 米山修正：只开普通只出普通，只开困难只出困难；两边都开才同场。
            // 不再在困难进行中把普通 Boss 藏掉（枉死城/通天水府/狮驼洞/连环洞/老君炉/芭蕉/小雷音/盘丝同样）。
            // 盘丝困难第二阶段未到或已进石室时，不要提前/滞后出三只困难蛛妖
            if ($id === 'psd_h2' && self::psdHardStage($pid) < 3) continue;
            foreach ($allB as $mid => $def) {
                $needDty = (int)$def[0];
                if (!empty($row['roaming'])) {
                    $needDty = self::cbdDulingDty($pid, $id);
                }
                if ($needDty !== (int)$dty) continue;
                if (!self::bossVisible($pid, $store, $mid)) continue;
                $npc = array(
                    'id' => (int)$mid,
                    'name' => (!empty($def[3]) ? $def[3] : $def[1]),
                    'cmd' => 10,
                    'color' => 'red',
                    'pos' => 'below_img',
                );
                if (empty($row['no_gth'])) {
                    $npc['promo_icon'] = 'g1570_gth'; // 官方 Boss 名前：<img src="g1570_gth.img" alt="感叹号"/>
                }
                if ((int)$mid === self::ZDZY_XIANGLIU_ID) {
                    $npc['id'] = 'zdzy_xiangliu';
                    $npc['cmd'] = 772;
                }
                $npcs[] = $npc;
            }
        }
        return $npcs;
    }

    public static function attachMobs($npcs, $dtx, $dty, $pid)
    {
        if (!is_array($npcs)) $npcs = array();
        $seen = array();
        $stage = ($pid && self::active($pid, 'psd_h')) ? self::psdHardStage($pid) : 0;
        foreach (self::instances() as $id => $row) {
            if ($id === 'ttt') continue; // 2026-11-24 清空原版通天塔怪物玩法
            if ((int)$row['dtx'] !== (int)$dtx) continue;
            if (empty($row['mobs'][$dty])) continue;
            $store = self::killStore($id);
            if ($pid && !self::active($pid, $store)) continue;
            if ($pid && $stage >= 1 && empty($row['mobs_stage'])) continue;
            if ($pid && !empty($row['mobs_stage']) && $stage !== (int)$row['mobs_stage']) continue;
            $def = $row['mobs'][$dty];
            $mid = (int)$def[0];
            if (isset($seen[$mid])) continue;
            $seen[$mid] = 1;
            $need = isset($def[1]) ? (int)$def[1] : 1;
            if ($need < 1) $need = 1;
            if ($need > 4) $need = 4;
            $name = isset($def[2]) ? $def[2] : '小怪';
            for ($i = 0; $i < $need; $i++) {
                $npc = array(
                    'id' => $mid,
                    'name' => $name,
                    'cmd' => 10,
                    'color' => 'blue',
                    'pos' => 'below_img',
                );
                if ($mid === self::LHDONG_XUNLUO_ID && ($id === 'lhdong' || $id === 'lhdong_h')) {
                    $npc['id'] = 'lhdong_xunluo';
                    $npc['cmd'] = 772;
                }
                $npcs[] = $npc;
            }
        }
        return $npcs;
    }


    /** 斩妖台石壁/离开、老君炉白色蟠螭在渲染层加链接；这里只挂可攻击的共享蟠螭 */
    public static function attachExtraNpcs($npcs, $dtx, $dty, $pid)
    {
        if (!is_array($npcs)) $npcs = array();
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if ($dtx === 34 && self::panchiAliveOnTile($pid, $dty)) {
            $npcs[] = array(
                'id' => 'ljl_panchi',
                'name' => '白色蟠螭',
                'cmd' => 772,
                'color' => 'blue',
                'pos' => 'below_img',
            );
        }

        if ($dtx === self::SLD_LING_DTX && $dty === self::gridWide(3, 4)) {
            $npcs[] = array(
                'id' => self::SLD_XIANG_ID,
                'name' => '白象怪',
                'cmd' => 10,
                'color' => 'blue',
                'pos' => 'below_img',
            );
        }
        // 盘丝困难第一阶段：长廊「蜍、蜍、蜍」、过道「班、班、班」，点开一波三只
        if ($dtx === 82 && self::active($pid, 'psd_h') && self::psdHardStage($pid) === 1) {
            if ($dty === 1 && (int)PlayerDb::get($pid, self::pkey('psd_h', 'r1'), '0') < 3) {
                $npcs[] = array(
                    'id' => 'psd_chu',
                    'name' => '蜍、蜍、蜍',
                    'cmd' => 772,
                    'color' => 'red',
                    'pos' => 'below_img',
                );
            }
            if ($dty === 3 && (int)PlayerDb::get($pid, self::pkey('psd_h', 'r2'), '0') < 3) {
                $npcs[] = array(
                    'id' => 'psd_ban',
                    'name' => '班、班、班',
                    'cmd' => 772,
                    'color' => 'red',
                    'pos' => 'below_img',
                );
            }
        }
        if ($dtx === self::EMGC_DTX) {
            $xy = self::gridWideXY($dty);
            foreach (self::emgcPiles($pid, $xy[0], $xy[1]) as $p) {
                $npcs[] = array(
                    'id' => ($p[2] === 772) ? ('emgc_atk_' . $p[0]) : (int)$p[0],
                    'name' => $p[1],
                    'cmd' => (int)$p[2],
                    'color' => (strpos($p[1], '【') !== false) ? 'red' : 'blue',
                    'pos' => 'below_img',
                );
            }
        }
        if (!class_exists('EmsyAbyss', false)) {
            $__emsy = dirname(__FILE__) . '/EmsyAbyss.php';
            if (is_file($__emsy)) require_once $__emsy;
        }
        if (class_exists('EmsyAbyss', false) && (EmsyAbyss::isZone($dtx) || ((int)$dtx === EmsyAbyss::SLQ_DTX && (int)$dty === 0))) {
            $npcs = EmsyAbyss::attachNpcs($npcs, $dtx, $dty, $pid);
        }
        return $npcs;
    }

    public static function honghaiVisible($pid)
    {
        $pid = (int)$pid;
        if (!self::active($pid, 'bjd_h')) return false;
        if (self::bossDone($pid, 'bjd_h', 90170)) return false;
        $at = (int)PlayerDb::get($pid, 'fb_bjd_honghai_at', '0');
        if ($at <= 0) return false;
        return time() >= $at;
    }

    public static function peekMobs($dtx, $dty, $pid)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if ($dtx === 78 || $dtx === self::EMSY_DTX || $dtx === self::TTT_OFFICIAL_DTX) return null;
        if ($dtx === self::ZDZY_DTX && ($dty === 2 || $dty === 3)) {
            return array('id' => self::ZDZY_SHEZU_ID, 'name' => '浊鳞蛇卒', 'need' => 1);
        }
        if ($dtx === self::ANKU_DTX || $dtx === self::EMGC_DTX) {
            return null;
        }
        if ($dtx === self::CBD_DTX && in_array($dty, self::cbdBoatCells(), true)) {
            return array('id' => self::CBD_TONGZI_ID, 'name' => '引渡童子', 'need' => 2);
        }
        if ($dtx === self::GSW_DTX) {
            return array('id' => self::YLGC_HEIYI_ID, 'name' => '浊气黑衣贼', 'need' => 1);
        }
        // 斩妖台内场走动遇两只幽魂；两间密牢落地不立刻开战
        if ($dtx === 33 && $dty !== 90 && $dty !== 91) {
            return array('id' => 90141, 'name' => '幽魂', 'need' => 2);
        }
        // 枉死城内图（不含枉死门）走动遇三只怨魂
        if ($dtx === 47 && $dty !== 0) {
            return array('id' => 90203, 'name' => '怨魂', 'need' => 3);
        }
        // 白骨陵墓内图遇三只腐尸鬼；大墓室不打
        if ($dtx === 46 && $dty !== 0) {
            return array('id' => 90205, 'name' => '腐尸鬼', 'need' => 3);
        }
        // 波月洞内图遇三只巡逻小妖；绣房本轮走进不打
        if ($dtx === 50 && $dty !== 21) {
            return array('id' => 90206, 'name' => '巡逻小妖', 'need' => 3);
        }
        // 莲花洞、压龙洞本轮走路不遇小怪
        if ($dtx === 52 || $dtx === 51) {
            return null;
        }
        // 演武斗法图本轮走动、三大场景进出、打完 Boss 返回都没有巡逻小怪
        if ($dtx === self::YWDT_DTX || $dtx === self::YWDT_GARDEN_DTX) {
            return null;
        }
        // 四圣试真心挑战内图四间本轮没有小怪
        if ($dtx === self::SSSX_DTX) {
            return null;
        }
        // 金兜洞内图走动常遇巡逻犀精；本轮常见双只[金刚]，先按一只（进门必遇另走进入逻辑）
        if ($dtx === self::JDD_DTX) {
            return array('id' => self::JDD_XUNLUO_ID, 'name' => '巡逻犀精', 'need' => 1);
        }
        // 芭蕉洞内图走动遇芭蕉精；大门、翠云山不打。官方常见 1–3 只，先按 1 只
        if ($dtx === 80 && $dty >= 1 && $dty <= 14) {
            return array('id' => 90217, 'name' => '芭蕉精', 'need' => 1);
        }
        // 小雷音寺内图走动遇邪僧；寺门不打
        if ($dtx === 56 && $dty >= 1 && $dty <= 5) {
            return array('id' => 90218, 'name' => '邪僧', 'need' => 1);
        }
        // 盘丝洞内图走动遇蜜、蚂；洞门不打。偶遇数量按本轮见到的：蜜两只、蚂一只
        if ($dtx === 82 && $dty >= 1 && $dty <= 6) {
            if ($dty % 2 === 0) {
                return array('id' => 90178, 'name' => '蜜', 'need' => 2);
            }
            return array('id' => 90179, 'name' => '蚂', 'need' => 1);
        }
        if (($dtx === self::MISHAN_DTX || $dtx === self::MIANSHAN_DTX) && $dty !== 0) {
            return array('id' => self::MISHAN_PATROL_ID, 'name' => '米山面山巡逻天兵', 'need' => 1);
        }
        if ($dtx === self::HUKOU_DTX && $dty !== 0) {
            return array('id' => self::HUKOU_PATROL_ID, 'name' => '暴走巡逻妖', 'need' => 1);
        }
        // 雪玉宫内图走动遇暗影守卫；宫门不打。官方见过 1–3 只，先按 1 只
        if ($dtx === self::XYG_DTX && $dty !== 0) {
            return array('id' => self::XYG_PATROL_ID, 'name' => '暗影守卫', 'need' => 1);
        }
        // 雪人洞穴本轮走动没有过路小怪
        if ($dtx === self::XRG_DTX) {
            return null;
        }
        // 玄英洞从前往大厅起遇犀牛精；石门、石屋、山崖不打。官方见过三只
        if ($dtx === self::XYD_DTX && $dty >= 3) {
            return array('id' => self::XYD_PATROL_ID, 'name' => '犀牛精', 'need' => 3);
        }
        // 鸡鸣关从关口一侧走动遇疯狂大公鸡；门口、隘口、山门不打。官方见过三只
        if ($dtx === self::JMG_DTX && $dty >= 1 && $dty <= 11) {
            return array('id' => self::JMG_PATROL_ID, 'name' => '疯狂大公鸡', 'need' => 3);
        }
        $stage = ($pid && self::active($pid, 'psd_h')) ? self::psdHardStage($pid) : 0;
        foreach (self::instances() as $id => $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            if (empty($row['mobs'][$dty])) continue;
            $store = self::killStore($id);
            // 官方变异竹林/水帘：未激活也会在有小怪的格子开战，激活只管 Boss 和领奖
            if ($stage >= 1 && empty($row['mobs_stage'])) continue;
            if (!empty($row['mobs_stage'])) {
                if ($stage !== (int)$row['mobs_stage']) continue;
            }
            $def = $row['mobs'][$dty];
            $mid = (int)$def[0];
            $name = isset($def[2]) ? $def[2] : '小怪';
            if (!empty($row['countdown'][$dty])) $name = $row['countdown'][$dty];
            return array('id' => $mid, 'name' => $name, 'need' => isset($def[1]) ? (int)$def[1] : 1);
        }
        if (($dtx === self::LJL_F1_DTX || $dtx === self::LJL_F2_DTX) && $pid) {
            if (self::ljlHardRunning($pid) && !self::ljlOrdinaryRunning($pid)) {
                return null;
            }
            if (self::ljlOrdinaryRunning($pid)) {
                if ($dtx === self::LJL_F1_DTX) {
                    return array('id' => self::LJL_PANCHI_ID, 'name' => '白色蟠螭', 'need' => 1);
                }
                if ($dtx === self::LJL_F2_DTX) {
                    return array('id' => self::LJL_HUONIAO_ID, 'name' => '白色火鸟', 'need' => 1);
                }
            }
        }
        return null;
    }

    public static function hasMobsCatalog($dtx)
    {
        $dtx = (int)$dtx;
        if ($dtx === 33 || $dtx === 47 || $dtx === 46 || $dtx === 50 || $dtx === 52 || $dtx === 51 || $dtx === 53 || $dtx === 80 || $dtx === 56 || $dtx === 82 || $dtx === self::MISHAN_DTX || $dtx === self::MIANSHAN_DTX || $dtx === self::HUKOU_DTX || $dtx === self::XYG_DTX || $dtx === self::XYD_DTX || $dtx === self::JMG_DTX || $dtx === self::ANKU_DTX || $dtx === self::EMGC_DTX) return true;
        foreach (self::instances() as $row) {
            if ((int)$row['dtx'] === $dtx && !empty($row['mobs'])) return true;
        }
        return false;
    }

    public static function psdHardStage($pid)
    {
        self::sync((int)$pid, 'psd_h');
        $st = (int)PlayerDb::get((int)$pid, 'fb_psd_h_stage', '0');
        return $st;
    }

    public static function setPsdHardStage($pid, $st)
    {
        PlayerDb::set((int)$pid, 'fb_psd_h_stage', (string)(int)$st);
    }

    public static function psdStage1Done($pid)
    {
        $pid = (int)$pid;
        self::sync($pid, 'psd_h');
        // 蜍 x3 在长廊 dty=1，班 x3 在过道 dty=2
        $n1 = (int)PlayerDb::get($pid, self::pkey('psd_h', 'r1'), '0');
        $n2 = (int)PlayerDb::get($pid, self::pkey('psd_h', 'r2'), '0');
        return $n1 >= 3 && $n2 >= 3;
    }

    public static function psdMidClaimed($pid)
    {
        return PlayerDb::get((int)$pid, 'fb_psd_h_mid', '') === self::today();
    }

    public static function markPsdMid($pid)
    {
        PlayerDb::set((int)$pid, 'fb_psd_h_mid', self::today());
    }

    public static function psdMid2Claimed($pid)
    {
        return PlayerDb::get((int)$pid, 'fb_psd_h_mid2', '') === self::today();
    }

    public static function markPsdMid2($pid)
    {
        PlayerDb::set((int)$pid, 'fb_psd_h_mid2', self::today());
    }

    public static function psdStorySeen($pid)
    {
        return PlayerDb::get((int)$pid, 'fb_psd_h_story', '') === self::today();
    }

    public static function markPsdStory($pid)
    {
        PlayerDb::set((int)$pid, 'fb_psd_h_story', self::today());
    }

    public static function psdHardSpidersDone($pid)
    {
        $pid = (int)$pid;
        foreach (array(90219, 90220, 90221) as $mid) {
            if (!self::bossDone($pid, 'psd_h', $mid)) return false;
        }
        return true;
    }

    /** 困难芭蕉 Boss 开战扣芭蕉骨 x15。不够时官方未测，仍开战、不编造不足页。 */
    public static function maybeCostBajiaoGu($pid, $mid)
    {
        $pid = (int)$pid;
        $mid = (int)$mid;
        if (!in_array($mid, array(90161, 90163, 90165, 90167, 90169), true)) return '';
        if (!self::active($pid, 'bjd_h') || self::claimed($pid, 'bjd_h')) return '';
        if (self::qtyNamed($pid, '芭蕉骨') < 15) return '';
        if (!self::consumeNamed($pid, '芭蕉骨', 15, 'fuben', 'fb:bjd_h:bone:' . $mid)) return '';
        return '失去芭蕉骨x15';
    }

    public static function panchiAlive($pid)
    {
        // 兼容旧键：不再用「当天打死一只则整层消失」
        return true;
    }

    public static function panchiAliveOnTile($pid, $dty)
    {
        return PlayerDb::get((int)$pid, 'fb_ljl_panchi_' . (int)$dty, '') !== self::today();
    }

    public static function markPanchiDead($pid)
    {
        // 旧接口不再清掉整层
    }

    public static function markPanchiDeadOnTile($pid, $dty)
    {
        PlayerDb::set((int)$pid, 'fb_ljl_panchi_' . (int)$dty, self::today());
    }

    public static function ljlFloor2Open($pid)
    {
        $pid = (int)$pid;
        self::sync($pid, 'ljl');
        self::sync($pid, 'ljl_h');
        return self::active($pid, 'ljl') || self::active($pid, 'ljl_h');
    }

    public static function ljlHardRunning($pid)
    {
        $pid = (int)$pid;
        self::sync($pid, 'ljl_h');
        return self::active($pid, 'ljl_h') && !self::claimed($pid, 'ljl_h');
    }

    public static function ljlOrdinaryRunning($pid)
    {
        $pid = (int)$pid;
        self::sync($pid, 'ljl');
        return self::active($pid, 'ljl') && !self::claimed($pid, 'ljl');
    }

    public static function ljlAtkChance($dtx)
    {
        $dtx = (int)$dtx;
        if ($dtx === self::LJL_F1_DTX) return self::LJL_ORD_ATK_CHANCE_F1;
        if ($dtx === self::LJL_F2_DTX) return self::LJL_ORD_ATK_CHANCE_F2;
        return 100;
    }

    /**
     * 炉口「重置困难副本（〖金豆〗x1）」：只重置今日困难激活/击杀/领奖。
     * 官方对照未点过此链接，成功/失败原文未见。扣费句套用活站已有「失去〖金豆〗x1」，
     * 不足句套用本副本「你没有【英雄牌】x2！」的句式。
     */
    public static function resetLjlHard($pid)
    {
        $pid = (int)$pid;
        self::sync($pid, 'ljl_h');
        if (self::qtyNamed($pid, '〖金豆〗') < 1) {
            return array('error', '你没有〖金豆〗x1！');
        }
        if (!self::consumeNamed($pid, '〖金豆〗', 1, 'fuben', 'fb:ljl_h:reset')) {
            return array('error', '你没有〖金豆〗x1！');
        }
        PlayerDb::set($pid, self::pkey('ljl_h', 'active'), '0');
        PlayerDb::set($pid, self::pkey('ljl_h', 'killed'), '');
        PlayerDb::set($pid, self::pkey('ljl_h', 'claimed'), '');
        return array('ok', array('失去〖金豆〗x1'));
    }

    public static function gridDty($x, $y)
    {
        return (int)$y * 10 + (int)$x;
    }

    public static function flavor($dtx, $dty)
    {
        foreach (self::instances() as $row) {
            if ((int)$row['dtx'] === (int)$dtx && !empty($row['flavor'][$dty])) {
                return $row['flavor'][$dty];
            }
        }
        if ((int)$dtx === 49 && self::loadIce() && isset(IceTower::$FLAVOR[(int)$dty])) {
            return IceTower::$FLAVOR[(int)$dty];
        }
        if ((int)$dtx === 33) {
            return '【斩妖台】，往哪走呢？';
        }
        if ((int)$dtx === 34) {
            return '老君炉一层，往哪走呢？';
        }
        if ((int)$dtx === 98) {
            return '老君炉二层,你想往哪走？';
        }
        if ((int)$dtx === self::LJK_DTX && (int)$dty === self::LJK_DTY) {
            return '满眼的烈焰闪电，蟠螭和火乌欢叫着。';
        }
        if ((int)$dtx >= self::QL_DTX && (int)$dtx <= 104) {
            return implode('<br/>', self::qlDescLines((int)$dtx, (int)$dty));
        }
        if ((int)$dtx === 105 && (int)$dty === 0) {
            return '这里便是截教阐教势力交汇的地方，两条五爪金龙盘旋在桥的上空，据说真正的大侠会有幸在这里召唤一只五爪金龙~';
        }
        return '';
    }

    public static function countdownHtml($dtx, $dty, $pid)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        $aa = __DIR__ . '/FubenAutoAtk.php';
        if (is_file($aa)) {
            require_once $aa;
            if (class_exists('FubenAutoAtk', false)) {
                $auto = FubenAutoAtk::countdownHtml($dtx, $dty, $pid);
                if ($auto !== '') {
                    return $auto;
                }
            }
        }
        // 本格没有会主动开战的普通小怪时，不再走旧的冰晶塔/目录倒计时，
        // 避免 BOSS 房间误跳进隐藏的守护者或 BOSS 战斗。
        return '';
    }

    public static function link($label, $clj, $npcv, $wjid, $a1, &$cmid, &$cdid, &$cljArr, &$npc, $color)
    {
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $cljArr[] = $clj;
        $npc[] = $npcv;
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'><font color={$color}>{$label}</font></a>";
    }

    /** 不带颜色的 cmd 链接（返回游戏/返回场景/继续） */
    public static function plainLink($text, $clj, $npcv, $wjid, $a1, &$cmid, &$cdid, &$cljArr, &$npc, $accesskey)
    {
        if ($accesskey === null) $accesskey = '';
        $cmid = $cmid + 1;
        $cdid[] = $cmid;
        $cljArr[] = $clj;
        $npc[] = $npcv;
        $ak = ($accesskey !== '') ? (" accesskey='" . $accesskey . "'") : '';
        return "<a href='xy.php?uid={$wjid}&&cmd={$cmid}&&sid={$a1}'{$ak}>{$text}</a>";
    }

    /** 返回游戏、返回场景：必须登记 cmd，不能把页面号 2 直接写进 URL */
    public static function echoBack($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $withScene)
    {
        echo self::plainLink('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '0') . "<br/>";
        if ($withScene) {
            echo self::plainLink('返回场景', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
    }

    /**
     * 副本入口「激活」标记。官方（冰晶塔 raw/bjt）：
     *  未接、已打完待领、已完成后都是 <img src="th.gif" alt="！"/>；
     *  已激活但还没打完/还没交是 <img src="wh.gif" alt="？"/>。
     * 标记在链接外面、紧挨在「激活…」前面。
     */
    public static function fubenMarkKind($pid, $id)
    {
        $pid = (int)$pid;
        $id = (string)$id;
        if ($id === 'bjt') {
            if (self::loadIce() && IceTower::active($pid) && !IceTower::allBossDone($pid)) return 2;
            return 1;
        }
        if (!self::inst($id)) return 0;
        if ($id === 'psd_h2') {
            if (self::claimed($pid, 'psd_h')) return 1;
            if (self::psdHardStage($pid) === 3 && !self::psdHardSpidersDone($pid)) return 2;
            return 1;
        }
        if ($row = self::inst($id)) {
            if (!empty($row['mark_bang_when_ready'])) {
                if (self::readyToClaim($pid, $id)) return 1;
                return 2;
            }
            if (!empty($row['mark_query_when_claimed'])) {
                if (self::readyToClaim($pid, $id)) return 1;
                if (self::claimed($pid, $id)) return 2;
                if (self::active($pid, $id)) return 2;
                return 1;
            }
        }
        if (self::claimed($pid, $id)) return 1;
        if (self::readyToClaim($pid, $id)) return 1;
        if (self::active($pid, $id)) return 2;
        return 1;
    }

    public static function fubenMarkByKind($kind)
    {
        $kind = (int)$kind;
        if ($kind !== 1 && $kind !== 2) return '';
        $img = '';
        $rf = __DIR__ . '/RefImg.php';
        if (is_file($rf)) {
            require_once $rf;
            if (class_exists('RefImg', false)) {
                $img = ($kind === 2) ? RefImg::wh() : RefImg::th();
            }
        }
        if ($img !== '') return $img;
        return '<font color=black>' . ($kind === 2 ? '？' : '！') . '</font>';
    }

    public static function fubenMarkHtml($pid, $id)
    {
        return self::fubenMarkByKind(self::fubenMarkKind($pid, $id));
    }

    /** 入口枢纽功能行（国家挑战 / 激活 / 传送门 / 特殊） */
    public static function renderHubLinks($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === 49 && self::loadIce() && $dty === IceTower::HUB_DTY) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'bjt');
            echo self::link('激活【冰晶塔】副本（每日）', 768, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('【如意传送门】', 770, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'red') . "<br/>";
            echo self::link('方丈的灵魂（兑换)', 771, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 49 && self::loadIce() && $dty === 12) { // 舍利殿（15 格版）
            echo self::link('【返回副本入口】', 774, 'bjt', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 45 && $dty === 0) {
            // 官方池塘边：进入【变异竹林】（无左回），落到入口(45,1)并立刻开战
            echo self::link('进入【变异竹林】', 772, 'byzzl_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 45 && $dty === 1) {
            echo self::link('【南海紫竹林】', 772, 'byzzl_house', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 官方内场第一格「进入花果山」→ 去仙石涧(困难点)/去照海亭(普通点)
        if ($dtx === 24 && $dty === 26) {
            echo self::link('进入花果山', 772, 'sldt_huaguo', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 官方困难口仙石涧(24,24)：「【齐天大圣府】」在国家挑战之前
        if ($dtx === 24 && $dty === 24) {
            echo self::link('【齐天大圣府】', 772, 'sldt_house', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        $hubs = self::instAt($dtx, $dty);
        if ($hubs) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
        }
        foreach ($hubs as $row) {
            $lab = $row['activate_label'];
            if ($lab !== '' && $lab !== null) {
                echo self::fubenMarkHtml($wjid, $row['id']);
            }
            echo self::link($lab, 772, $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            if (!empty($row['hub_extra'])) {
                foreach ($row['hub_extra'] as $ex) {
                    echo self::link($ex[0], $ex[1], $ex[2], $wjid, $a1, $cmid, $cdid, $clj, $npc, $ex[3]) . "<br/>";
                }
            }
        }
        // 舍利殿以外的「返回副本入口」
        // 官方水帘：王厅返回不论普通/困难、激活前后都直接落到照海亭；困难领奖在仙石涧困难口。
        $returnSldt = null;
        foreach (self::instances() as $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            if (empty($row['return_at'])) continue;
            if (!in_array($dty, $row['return_at'], true)) continue;
            if ($row['id'] === 'sldt' || $row['id'] === 'sldt_h') {
                $returnSldt = $returnSldt ? $returnSldt : $row;
                if ($row['id'] === 'sldt') $returnSldt = $row;
                continue;
            }
            $rlab = !empty($row['return_label']) ? $row['return_label'] : '【返回副本入口】';
            echo self::link($rlab, 774, $row['id'], $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($returnSldt) {
            echo self::link('【返回副本入口】', 774, 'sldt', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 官方照海亭(22)、困难仙石涧(24)都有「进入【水帘洞天】」，在激活/传送门之后，落到第一格(24,26)并立刻开战
        if ($dtx === 24 && ($dty === 22 || $dty === 24)) {
            echo self::link('进入【水帘洞天】', 772, 'sldt_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 0448：官方兜率宫挂【老君炉】(副本)与太上老君（传送），对话页仍走既有 ljl_laojun。
        if ($dtx === 23 && $dty === 24) {
            // 场景 NPC 由 TiangongMap::fixLoc 输出，这里不再重复挂旧链接。
            echo self::link('银角童子', 7, 277, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 老君炉炉口 106,0（不是国家广场 97,0）
        if ($dtx === self::LJK_DTX && $dty === self::LJK_DTY) {
            echo self::link('进入【老君炉】', 772, 'ljl_explore', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'ljl_h');
            echo self::link('【每日】老君炉（困难副本）', 772, 'ljl_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('重置困难副本（〖金豆〗x1）', 772, 'ljl_h_reset', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '发现新区域<br/>';
        }
        // 望乡台：官方格子上是日游鬼、短命鬼；10万两在日游鬼对话页
        if ($dtx === 22 && $dty === 18) {
            echo self::link('日游鬼（副本传送+宠物武器升级）', 772, 'wsc_riyougui', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('短命鬼（杂货店）', 772, 'wsc_duanming', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        if ($dtx === 81 && $dty === 6) {
            echo self::link('离开【通天水府副本】', 774, 'ttsf', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            $ups = array(
                'ttsf_up_yj115' => '升级【元帅戟（115级）】',
                'ttsf_up_lw115' => '升级【龙王叉（115级）】',
                'ttsf_up_tz115' => '升级【天尊棍（115级）】',
                'ttsf_up_yj120' => '升级【元帅戟（120级）】',
                'ttsf_up_lw120' => '升级【龙王叉（120级）】',
                'ttsf_up_tz120' => '升级【天尊棍（120级）】',
            );
            foreach ($ups as $uk => $ulab) {
                echo self::link($ulab, 772, $uk, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
        if ($dtx === 81 && $dty === 9) {
            echo self::link('虾婆', 772, 'ttsf_xiapo', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::TTSF_RIVER_DTX && $dty === self::gridWide(4, 5)) {
            // 官方见到鲷鱼精、冰鳞鱼，本轮未查看/开战，只显示不编属性
            echo '<font color=blue>鲷鱼精</font><br/>';
            echo '<font color=blue>冰鳞鱼</font><br/>';
            echo '发现新区域<br/>';
            echo self::link('进入通天水府', 772, 'ttsf_from_river', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // 斩妖台场外：进入、牙将激活
        if ($dtx === 23 && $dty === 29) {
            echo self::link('【斩妖台】（副本）', 772, 'zyt_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('斩妖台牙将(副本)', 772, 'zyt_yajiang', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('雷公', 772, 'zyt_leigong', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('电母', 772, 'zyt_dianmu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 斩妖台内场 (4,0)：离开副本（免费，无确认）；其它格页脚仅文字
        if ($dtx === 33 && $dty === 4) {
            echo self::link('离开副本', 774, 'zyt', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 石壁只在 (0,8)/(8,8)；密牢 90/91 里也有石壁，回到滑动页
        if ($dtx === 33 && ($dty === 80 || $dty === 88 || $dty === 90 || $dty === 91)) {
            $stoneFrom = $dty;
            if ($dty === 90) $stoneFrom = 80;
            if ($dty === 91) $stoneFrom = 88;
            echo self::link('石壁', 772, 'zyt_stone:' . $stoneFrom, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 白骨陵墓大墓室：进入链接；左【白骨洞】只显示。领奖后仍有「发现新区域」
        if ($dtx === 46 && $dty === 0) {
            echo '发现新区域<br/>';
            echo self::link('进入【白骨陵墓】', 772, 'bglm_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '<font color=blue>左:【白骨洞】</font><br/>';
        }
        // 波月洞金塔
        if ($dtx === 25 && $dty === 26) {
            echo '发现新区域<br/>';
            echo self::link('进入【波月洞】', 772, 'byd_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 50 && $dty === 0) {
            echo self::link('看门小妖', 772, 'byd_kanmen', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 50 && $dty === 16) {
            echo self::link('守门小妖', 772, 'byd_shoumen', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 52 && $dty === 0) {
            echo '<font color=blue>左:【桃林】</font><br/>';
        }
        if ($dtx === 51 && $dty === 0) {
            echo '<font color=blue>左:【压龙山】</font><br/>';
        }
        // 莲花洞：无单独进入链接；石梯有【返回乌鸡国】
        if ($dtx === 52 && $dty === 2) {
            echo self::link('【返回乌鸡国】', 772, 'lhd_wuji', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 51 && $dty === 2) {
            echo self::link('脾气古怪的医师', 772, 'yld_yishi', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 51 && $dty === 38) {
            echo self::link('侍女', 772, 'yld_shinyu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        self::ywdtRenderHub($dtx, $dty, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        self::sssxRenderHub($dtx, $dty, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        self::jddRenderHub($dtx, $dty, $wjid, $a1, $cmid, $cdid, $clj, $npc);
        // 通天塔：2026-11-24 清空原版怪物玩法。保留【离开通天塔】出口，不再因打完三只出「进入下一层」。
        if ($dtx === 78) {
            echo self::link('【离开通天塔】', 774, 'ttt_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'red') . "<br/>";
        }

        // 97,0 是国家广场，禁止在此输出老君炉入口。一层 (0,0) 返回炉口。
        // 一层 (0,0) 返回炉口
        if ($dtx === 34 && $dty === 0) {
            echo self::link('返回老君炉炉口', 774, 'ljl_kou_back', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 一层 (0,4) dty=40 进入二层：普通或困难已激活才出现
        if ($dtx === 34 && $dty === 40 && self::ljlFloor2Open($wjid)) {
            echo self::link('【进入二层】', 772, 'ljl_f2', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 二层 (0,0) 返回一层
        if ($dtx === 98 && $dty === 0) {
            echo self::link('【返回一层】', 772, 'ljl_f1', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 囚灵无日峰（官方：入口只有【未名仙】（副本激活））；五区每格【返回囚灵无日峰】；风沙岔道每格有「发现新区域」）-----
        if ($dtx === self::QL_DTX && self::qlIsGate($dty)) {
            echo self::plainLink('【未名仙】（副本激活））', 772, 'ql_xian', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }
        if ($dtx === 105 && $dty === 0) {
            echo self::link('地府(2万两)', 772, 'ql_difu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('【囚灵无日峰】（免费）', 772, 'ql_from_bridge', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx >= 100 && $dtx <= 104) {
            if ($dtx === 101) echo '发现新区域<br/>';
            echo self::plainLink('【返回囚灵无日峰】', 774, 'ql_back', $wjid, $a1, $cmid, $cdid, $clj, $npc, '') . "<br/>";
        }

        // ----- 狮驼洞口（官方无【离开副本】）-----
        if ($dtx === self::SLD_DTX && $dty === 0) {
            echo self::fubenMarkHtml($wjid, 'sld');
            echo self::link('激活【狮驼洞】(普通)', 772, 'sld', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'sld_h');
            echo self::link('激活【狮驼洞】（困难）', 772, 'sld_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo '发现新区域<br/>';
            echo self::link('进入【狮驼岭】', 772, 'sld_ling', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 连环洞口（官方无【离开副本】）；洞厅返回有确认页 -----
        if ($dtx === self::LHDONG_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'lhdong');
            echo self::link('【每日】激活【连环洞(普通)】副本', 772, 'lhdong', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'lhdong_h');
            echo self::link('【每日】激活【连环洞(困难)】副本', 772, 'lhdong_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::LHDONG_DTX && $dty === 6) {
            echo self::link('返回副本入口', 774, 'lhdong', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::YINWU_DTX && $dty === self::gridWide(3, 4)) {
            // 官方见到这些链接但未点，不编造点击后的战斗/拾取/进入
            echo '<font color=blue>青色凤鸟</font><br/>';
            echo '<font color=blue>红色凤鸟</font><br/>';
            echo '<font color=blue>【青色凤鸟】</font><br/>';
            echo '<font color=blue>【红色凤鸟】</font><br/>';
            echo '<font color=black>盐肤木根(2)</font><br/>';
            echo '<font color=black>山苍子根(2)</font><br/>';
            echo '发现新区域<br/>';
            echo '<font color=blue>进入【天法国】</font><br/>';
        }
        if ($dtx === self::SLD_LING_DTX && $dty === self::gridWide(3, 4)) {
            echo '<font color=black>山苍子根(2)</font><br/>';
        }

        // ----- 芭蕉洞大门 -----
        if ($dtx === 80 && $dty === 0) {
            echo self::fubenMarkHtml($wjid, 'bjd');
            echo self::link('激活【芭蕉洞】副本(普通)', 772, 'bjd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'bjd_h');
            echo self::link('激活【芭蕉洞】副本(困难)', 772, 'bjd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
        }
        if ($dtx === 80 && $dty === 8) {
            echo '<font color=blue>买东西</font><br/>';
            echo '<font color=blue>柴火（活动）(10)</font><br/>';
        }
        if ($dtx === 55 && $dty === 0) {
            echo '<font color=blue>翠云山山神</font><br/>';
            echo '<font color=black>盐肤木根(2)</font><br/>';
            echo '发现新区域<br/>';
            echo '<font color=blue>进入【火焰山顶】</font><br/>';
        }

        // ----- 小雷音寺门 -----
        if ($dtx === 56 && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'xlys');
            echo self::link('【副本】小雷音寺副本激活(普通)', 772, 'xlys', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'xlys_h');
            echo self::link('【副本】小雷音寺副本激活(困难)', 772, 'xlys_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('【离开副本】', 774, 'xlys_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 56 && $dty === 5) {
            echo self::link('【返回副本入口】', 774, 'xlys', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 30 && $dty === 33) {
            echo '<font color=blue>守门僧（传送）</font><br/>';
        }

        // ----- 盘丝洞门 -----
        if ($dtx === 82 && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'psd');
            echo self::link('【副本】盘丝洞副本激活(普通)', 772, 'psd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            if (self::claimed($wjid, 'psd_h')) {
                echo self::fubenMarkHtml($wjid, 'psd_h');
                echo self::link('【副本】盘丝洞副本激活(困难)', 772, 'psd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            } elseif (self::psdHardStage($wjid) >= 4) {
                // 第二阶段领完后终奖在石室，洞门暂时没有困难链接
            } elseif (self::psdMidClaimed($wjid)) {
                echo self::fubenMarkHtml($wjid, 'psd_h2');
                echo self::link('【副本】盘丝洞副本困难(第二阶段)', 772, 'psd_h2', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            } else {
                echo self::fubenMarkHtml($wjid, 'psd_h');
                echo self::link('【副本】盘丝洞副本激活(困难)', 772, 'psd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            echo self::link('【离开副本】', 774, 'psd_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 82 && $dty === 6 && self::psdHardStage($wjid) >= 4 && !self::claimed($wjid, 'psd_h')) {
            $kind = (self::psdStorySeen($wjid) && !self::bossDone($wjid, 'psd_h', 90177)) ? 2 : 1;
            echo ($kind === 2) ? '<font color=black>？</font>' : '<font color=black>！</font>';
            echo self::link('查看情况', 772, 'psd_look', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === 30 && $dty === 16) {
            echo '<font color=blue>黄花道长(盘丝洞副本传送)</font><br/>';
        }

        // ----- 米山 -----
        if ($dtx === self::MISHAN_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'mishan');
            echo self::link('【每日】激活米山副本', 772, 'mishan', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'mishan_h');
            echo self::link('【每日】激活米山副本(困难)', 772, 'mishan_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::MISHAN_DTX && $dty === 8) {
            echo '<font color=blue>返回副本入口</font><br/>';
        }
        if ($dtx === 62 && $dty === 2) {
            echo '发现新区域<br/>';
            echo '<font color=blue>进入【米山】</font><br/>';
        }

        // ----- 面山 -----
        if ($dtx === self::MIANSHAN_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'mianshan');
            echo self::link('【每日】激活面山副本', 772, 'mianshan', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'mianshan_h');
            echo self::link('【每日】激活面山副本(困难)', 772, 'mianshan_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::MIANSHAN_DTX && $dty === 8) {
            echo '<font color=blue>返回副本入口</font><br/>';
        }
        if ($dtx === 62 && $dty === 14) {
            echo '发现新区域<br/>';
            echo '<font color=blue>进入【面山】</font><br/>';
            echo '<font color=blue>左:西门外</font><br/>';
        }

        // ----- 虎口洞 -----
        if ($dtx === self::HUKOU_DTX && $dty === 0) {
            echo self::fubenMarkHtml($wjid, 'hukou');
            echo self::link('【副本】虎口洞副本激活', 772, 'hukou', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'hukou_h');
            echo self::link('【副本】虎口洞副本激活(困难)', 772, 'hukou_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
        }
        if ($dtx === self::HUKOU_DTX && $dty === 6) {
            echo '<font color=blue>返回副本入口</font><br/>';
        }
        if ($dtx === self::BAOTOU_DTX && $dty === self::gridWide(3, 4)) {
            echo '<font color=blue>上</font><br/>';
            echo '<font color=blue>左</font><br/>';
            echo '<font color=blue>右</font><br/>';
            echo '<font color=blue>下</font><br/>';
        }

        // ----- 雪玉宫 -----
        if ($dtx === self::XYG_DTX && $dty === 0) {
            $mk = 0;
            if (self::readyToClaim($wjid, 'xyg') || self::readyToClaim($wjid, 'xyg2')) $mk = 1;
            elseif (self::active($wjid, 'xyg2') && !self::claimed($wjid, 'xyg2')) $mk = 2;
            echo self::fubenMarkByKind($mk);
            echo self::link('看门人的灵魂（激活副本）', 772, 'xyg_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::XYG_DTX && $dty === 5) {
            echo self::link('山白芷根(2)', 772, 'xyg_herb', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::BFG_DTX && $dty === self::BFG_LEAVE_DTY) {
            echo '<font color=blue>雪豹</font><br/>';
            echo '<font color=blue>雪豹</font><br/>';
            echo '<font color=blue>雪莲精</font><br/>';
            echo '<font color=blue>雪莲精</font><br/>';
            echo '<font color=blue>雪狼怪</font><br/>';
            echo '<font color=blue>雪狼怪</font><br/>';
            echo '<font color=blue>雪人</font><br/>';
            echo '<font color=blue>雪人</font><br/>';
            echo '<font color=blue>雪妖</font><br/>';
            echo '<font color=blue>雪妖</font><br/>';
        }

        // ----- 雪人洞穴 -----
        if ($dtx === self::XRG_DTX && $dty === 0) {
            echo self::link('雪人猎手（激活副本）', 772, 'xrg_hunter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 玄英洞 -----
        if ($dtx === self::XYD_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'xyd');
            echo self::link('【副本】玄英洞副本激活（普通）', 772, 'xyd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'xyd_h');
            echo self::link('【副本】玄英洞副本激活（困难）', 772, 'xyd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::XYD_DTX && $dty === 2) {
            echo '发现新区域<br/>';
            echo self::link('进入青龙山', 772, 'xyd_qinglong', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::XYD_DTX && $dty === 10) {
            echo self::link('返回副本入口', 772, 'xyd_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::QLS_DTX) {
            echo '发现新区域<br/>';
            if ($dty === self::gridWide(3, 4) || $dty === self::gridWide(3, 5)) {
                echo self::link('地稔根(2)', 772, 'xyd_herb', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            if ($dty === self::gridWide(5, 5)) {
                echo self::link('进入山崖', 772, 'xyd_cliff', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            // 未走过的方向只显示
            $walk = array();
            if ($dty === self::gridWide(3, 4)) $walk[] = 'up';
            if ($dty === self::gridWide(3, 5)) { $walk[] = 'down'; $walk[] = 'right'; }
            if ($dty === self::gridWide(4, 5)) { $walk[] = 'left'; $walk[] = 'right'; }
            if ($dty === self::gridWide(5, 5)) $walk[] = 'left';
            foreach (array('up' => '上', 'left' => '左', 'right' => '右', 'down' => '下') as $dir => $lab) {
                if (!in_array($dir, $walk, true)) {
                    echo '<font color=blue>' . $lab . '</font><br/>';
                }
            }
        }

        // ----- 鸡鸣关 -----
        if ($dtx === self::JMG_DTX && $dty === 0) {
            echo '发现新区域<br/>';
            echo self::link('进入百足山', 772, 'jmg_baizu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'jmg');
            echo self::link('【副本】鸡鸣关副本激活（普通）', 772, 'jmg', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'jmg_h');
            echo self::link('【副本】鸡鸣关副本激活（困难）', 772, 'jmg_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
        }
        if ($dtx === self::JMG_DTX && $dty === 7) {
            echo self::link('返回副本入口', 772, 'jmg_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::JMG_DTX && $dty === 13) {
            echo '<font color=blue>上:布金禅寺</font><br/>';
        }
        if ($dtx === self::JMG_DTX && $dty === 12) {
            echo '<font color=blue>左:官道</font><br/>';
        }
        if ($dtx === self::BZS_DTX && $dty === self::gridWide(0, 6)) {
            echo '发现新区域<br/>';
            echo '<font color=blue>进入鸡鸣关</font><br/>';
            echo '<font color=blue>【多足蚣】</font><br/>';
            echo '<font color=blue>【多足蚣】</font><br/>';
            echo '<font color=blue>多足蚣</font><br/>';
            echo '<font color=blue>上</font><br/>';
            echo '<font color=blue>右</font><br/>';
            echo '<font color=blue>下</font><br/>';
        }

        // ----- 三连穴 -----
        if ($dtx === self::SLX_DTX && $dty === 0) {
            echo self::link('上:毛颖山', 772, 'slx_mys', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'slx');
            echo self::link('【副本】三连穴副本激活（普通）', 772, 'slx', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'slx_h');
            echo self::link('【副本】三连穴副本激活（困难）', 772, 'slx_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::SLX_DTX && ($dty === 10 || $dty === 14 || $dty === 16)) {
            echo self::link('飞来石', 772, 'slx_stone', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::MYS_DTX) {
            echo '<font color=blue>左</font><br/>';
            echo '<font color=blue>下</font><br/>';
        }

        // ----- 灵山幻境（门口无国家挑战）-----
        if ($dtx === self::LSHJ_DTX && $dty === 0) {
            echo self::fubenMarkHtml($wjid, 'lshj');
            echo self::link('【副本】灵山幻境激活（普通）', 772, 'lshj', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'lshj_h');
            echo self::link('【副本】灵山幻境激活（困难）', 772, 'lshj_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::LS_DTX) {
            echo '<font color=blue>左</font><br/>';
            echo '<font color=blue>下</font><br/>';
        }

        // ----- 龙渊 -----
        if ($dtx === self::LY_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'ly');
            echo self::link('【副本】龙渊激活（普通）', 772, 'ly', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'ly_h');
            echo self::link('【副本】龙渊激活（困难）', 772, 'ly_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::LY_DTX && $dty === 1) {
            echo '<font color=blue>上:化龙池</font><br/>';
            echo '<font color=blue>下:青松林</font><br/>';
        }
        if ($dtx === self::LY_DTX && $dty === 2) {
            $left = 3 - self::lyBellCount($wjid);
            for ($i = 0; $i < $left; $i++) {
                echo self::fubenMarkByKind(1);
                echo self::link('敲响龙钟', 772, 'ly_bell', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }

        // ----- 千佛殿 -----
        if ($dtx === self::QFD_DTX && $dty === 0) {
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'qfd');
            echo self::link('【副本】千佛殿副本激活', 772, 'qfd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'qfd_h');
            echo self::link('【副本】千佛殿副本激活（困难）', 772, 'qfd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::QFD_DTX && $dty === 1) {
            echo self::link('如来佛祖', 772, 'qfd_rulai', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::QFD_DTX && $dty === 2) {
            echo '<font color=blue>【大雷音寺奖励兑换】</font><br/>';
            echo '<font color=blue>★圣莲修炼★</font><br/>';
            echo '<font color=blue>优婆夷</font><br/>';
            echo '<font color=blue>比丘尼</font><br/>';
            echo '<font color=blue>优婆塞</font><br/>';
            echo '<font color=blue>比丘' . "\xC2\xA0" . '僧</font><br/>';
            echo '<font color=blue>下:雷音寺山门</font><br/>';
            echo '<font color=blue>左:比丘仓</font><br/>';
            echo '<font color=blue>右:优婆舍</font><br/>';
        }
        if ($dtx === self::QFD_DTX && $dty === 3) {
            echo self::link('阿难陀', 772, 'qfd_anantuo', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('摩诃迦叶', 772, 'qfd_mohe', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::QFD_DTX && $dty === 4) {
            echo self::link('燃灯古佛', 772, 'qfd_randeng', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('白雄尊者', 772, 'qfd_baixiong', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::QFD_DTX && $dty === 13) {
            if ((int)PlayerDb::get($wjid, 'fb_qfd_jing_at', '0') <= 0) {
                echo self::link('存放经书', 772, 'qfd_jing', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
        if ($dtx === self::QFD_DTX && $dty === 14) {
            echo self::link('返回副本入口', 772, 'qfd_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 慈悲渡 -----
        if ($dtx === self::CBD_DTX && $dty === 0) {
            echo self::fubenMarkHtml($wjid, 'cbd');
            echo self::link('【副本】慈悲渡激活（普通）', 772, 'cbd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'cbd_h');
            echo self::link('【副本】慈悲渡激活（困难）', 772, 'cbd_h', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('渡船（传送）', 772, 'cbd_boat', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::CBD_DTX && $dty === 1) {
            echo '<font color=blue>【因果之雨】（抗暴修炼）</font><br/>';
            echo '<font color=blue>卖水果的老奶奶</font><br/>';
            echo '<font color=blue>上:因果石</font><br/>';
            echo '<font color=blue>左:金身罗汉殿</font><br/>';
        }
        if ($dtx === self::CBD_DTX && $dty >= 100) {
            echo self::link('渡船（传送）', 772, 'cbd_gate', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::CBD_DTX && $dty === 5) {
            echo self::link('进入【弱水河】', 772, 'cbd_ruoshui', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::RSH_DTX && $dty === self::gridWide(6, 0)) {
            echo '发现新区域<br/>';
            echo '<font color=blue>进入【因果岛】</font><br/>';
            echo '<font color=blue>冥界使者·幽镰</font><br/>';
            echo '<font color=blue>冥界使者·幽镰</font><br/>';
        }

        // ----- 盘龙镇柱·衔烛之渊 -----
        if ($dtx === self::PLZZ_DTX && $dty === 0) {
            echo self::link('【副本】太乙救苦天尊', 772, 'plzz_taiyi', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::lingzhiHtml($wjid, 'plzz_0', $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($dtx === self::PLZZ_DTX && ($dty === 4 || $dty === 6 || $dty === 8 || $dty === 9)) {
            echo self::lingzhiHtml($wjid, 'plzz_' . $dty, $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($dtx === self::PLZZ_DTX && $dty === 9) {
            echo self::link('返回副本入口', 772, 'plzz_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 湿山秘境（盘龙/永灵共用）-----
        if ($dtx === self::SSSJ_DTX && $dty === 0) {
            echo self::link('上:古树迷雾幻境', 772, 'gsw_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('上古树神（副本/奖励兑换升级）', 772, 'ylgc_tree', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '<font color=blue>左:断裂的青铜巨门</font><br/>';
            echo '<font color=blue>右:金碧辉煌的金池</font><br/>';
        }

        // ----- 古树迷雾幻境 -----
        if ($dtx === self::GSW_DTX && $dty === self::gridWide(1, 1)) {
            echo self::fubenMarkByKind(1);
            echo self::link('浇灌琅玕神树?', 772, 'gsw_water', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::GSW_DTX && $dty === self::gridWide(0, 7)) {
            echo '发现新区域<br/>';
            echo self::link('进入秘密加工厂', 772, 'ylgc_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '<font color=blue>右</font><br/>';
        }
        if ($dtx === self::GSW_DTX && $dty === self::gridWide(0, 0)) {
            echo '发现新区域<br/>';
            echo self::link('进入【不周山遗址】（湿山秘境）', 772, 'ylgc_back', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }

        // ----- 永灵工厂 -----
        if ($dtx === self::YLGC_DTX && $dty === 1) {
            echo self::link('永灵族哨兵', 772, 'ylgc_sentry', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('永灵族哨兵', 772, 'ylgc_sentry', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::lingzhiHtml($wjid, 'ylgc_1', $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($dtx === self::YLGC_DTX && $dty === 3) {
            echo self::link('永灵族哨兵', 772, 'ylgc_sentry', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::YLGC_DTX && $dty === 5) {
            echo self::link('永灵族矿工', 772, 'ylgc_miner', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('永灵族矿工', 772, 'ylgc_miner', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dtx === self::YLGC_DTX && ($dty === 4 || $dty === 6)) {
            echo self::lingzhiHtml($wjid, 'ylgc_' . $dty, $a1, $cmid, $cdid, $clj, $npc);
        }

        // ----- 神秘的上古墓地 -----
        if ($dtx === self::SMGD_DTX && $dty === 0) {
            echo self::link('【副本】天帝的看守', 772, 'smgd_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::lingzhiHtml($wjid, 'smgd_0', $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($dtx === self::SMGD_DTX && $dty === 6) {
            if (self::bossDone($wjid, 'smgd', self::SMGD_SHOUJIANG_ID)) {
                echo self::link('打开大门（乾坤钥匙）', 772, 'smgd_door', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
        if ($dtx === self::SMGD_DTX && $dty === 7) {
            echo self::link('返回副本入口', 772, 'smgd_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::lingzhiHtml($wjid, 'smgd_7', $a1, $cmid, $cdid, $clj, $npc);
        }
        if ($dtx === self::BWSL_DTX) {
            echo '<font color=blue>被浊气侵蚀的猎人</font><br/>';
            echo '<font color=blue>被浊气侵蚀的猎人</font><br/>';
            echo '<font color=blue>上:上古猎人营地</font><br/>';
            echo '<font color=blue>左:【白雾森林】(3,1)</font><br/>';
            echo '<font color=blue>右:浓郁邪气的鬼门</font><br/>';
        }
        self::renderAnkuZdzyEmgcHub($dtx, $dty, $wjid, $a1, $cmid, $cdid, $clj, $npc);

    }





    public static function renderPortalList($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo "<font color=black>尊贵的VIP用户，您想去哪儿呢？</font><br/>";
        foreach (self::portalList() as $p) {
            $color = !empty($p['deny']) ? 'blue' : 'blue';
            $arg = !empty($p['deny']) ? ('fb_deny_' . $p['key']) : ('fb_go_' . $p['key']);
            echo self::link($p['label'], 763, $arg, $wjid, $a1, $cmid, $cdid, $clj, $npc, $color) . "<br/>";
        }
    }

    public static function portalGo($wjid, $key, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $wjid = (int)$wjid;
        foreach (self::portalList() as $p) {
            if ($p['key'] !== $key) continue;
            if (isset($p['deny'])) {
                if ($p['deny'] !== '') {
                    $lines = explode("\n", $p['deny']);
                    foreach ($lines as $ln) echo "<font color=black>" . $ln . "</font><br/>";
                }
                echo self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                return;
            }
            if (empty($p['dtx'])) {
                echo "<font color=black>这个目的地还没有地图，暂时不能传送。</font><br/>";
                echo self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                return;
            }
            $ini = new iniFile('ache/' . $wjid . '/user.ini');
            $ini->updItem('地图坐标', array('x' => (int)$p['dtx'], 'y' => (int)$p['dty']));
            return 'scene';
        }
        echo "<font color=black>没有这个目的地！</font><br/>";
        echo self::link('返回游戏', 2, 0, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    }

    public static function nationText()
    {
        return '此副本已获得国家挑战的加成！只要加入国家进行挑战即可共享小怪刷新CD提高通关效率！如果没有加入国家，那么小怪将会不断刷新攻击你！可以点击游戏界面-国家-国家列表选择国家加入！';
    }

    public static function returnEntrance($pid, $id)
    {
        if ($id === 'bjt') {
            return self::loadIce() ? array(IceTower::DTX, IceTower::HUB_DTY, true) : array(49, 0, true);
        }
        if ($id === 'ljl_kou_back') {
            return array(self::LJK_DTX, self::LJK_DTY, 0);
        }
        if ($id === 'ql_back' || $id === 'qlwrf') {
            return array(99, 2, 0);
        }
        if ($id === 'ttt_leave') {
            return array(70, 1, 0);
        }
        if ($id === 'xlys_leave') {
            return array(30, 33, 0);
        }
        if ($id === 'psd_leave') {
            return array(30, 16, 0);
        }
        if ($id === 'bjd_leave') {
            return array(55, 0, 0);
        }
        $row = self::inst($id);
        if (!$row) return null;
        $confirm = !empty($row['return_confirm']);
        if (!empty($row['return_dest']) && is_array($row['return_dest'])) {
            return array((int)$row['return_dest'][0], (int)$row['return_dest'][1], $confirm);
        }
        $hub = isset($row['hub']) ? (int)$row['hub'] : 0;
        return array((int)$row['dtx'], $hub, $confirm);
    }

    /**
     * 返回入口落地是否抑制立刻开战。
     * 官方冰晶塔 00113 回塔阶不立刻打；变异竹林从虎穴返回入口会立刻打彩蝶护卫。
     */
    public static function returnMarkSeen($id)
    {
        return (string)$id === 'bjt' || (string)$id === 'zyt' || (string)$id === 'wsc' || (string)$id === 'wsc_h'
            || (string)$id === 'bglm' || (string)$id === 'byd' || (string)$id === 'byd_in';
    }

    /** 首次进入老君炉：未通关领奖落一层(7，9)；通关领奖后再进落(0，0)。 */
    public static function ljlEnterDty($pid)
    {
        return self::claimed((int)$pid, 'ljl') ? 0 : self::gridDty(7, 9);
    }

    public static function hasVirtualZone($dtx)
    {
        $dtx = (int)$dtx;
        return $dtx === self::LJK_DTX || ($dtx >= self::QL_DTX && $dtx <= 104)
            || ($dtx >= self::SLD_DTX && $dtx <= self::TTSF_RIVER_DTX)
            || $dtx === self::YWDT_DTX || $dtx === self::YWDT_GARDEN_DTX
            || $dtx === self::SSSX_DTX
            || ($dtx >= self::MISHAN_DTX && $dtx <= self::EMGC_DTX)
            || $dtx === self::EMSY_DTX
            || $dtx === self::TTT_OFFICIAL_DTX;
    }

    /** 一层缺失格：官方 y=6–9（x=0–5）与进门 (6，9)/(7，9)。出口不带地名。 */
    public static function ljlFloor1ExtraExits($dty)
    {
        $dty = (int)$dty;
        $x = $dty % 10;
        $y = (int)(($dty - $x) / 10);
        $dirs = array();
        if ($dty === 97) {
            $dirs = array('left', 'down');
        } elseif ($x === 6 && $y === 9) {
            $dirs = array('left', 'down');
        } elseif ($y >= 6 && $y <= 9 && $x >= 0 && $x <= 5) {
            if ($x > 0) $dirs[] = 'left';
            if ($x < 5) $dirs[] = 'right';
            $dirs[] = 'down';
        } else {
            return null;
        }
        $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
        $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
        $exits = array();
        foreach ($dirs as $dir) {
            $nx = $x + $delta[$dir][0];
            $ny = $y + $delta[$dir][1];
            $exits[$dir] = array(
                'name' => $lab[$dir],
                'label' => $lab[$dir],
                'dtx' => 34,
                'dty' => self::gridDty($nx, $ny),
            );
        }
        return $exits;
    }

    /** 官方水帘洞天路线纠正。心印石屋用虚拟格 24,45。老君炉炉口用 106,0。 */
    public static function fixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $dtxN = (int)$dtx;
        $dtyN = (int)$dty;
        // 只在当前格可能用到时才装入噩梦深渊 / 阵营 / 天宫 / 通天塔，避免走路、刷景每次都解析这些大文件。
        // 常量值与 EmsyAbyss::DTX、FactionCamp::{DTX,ALIAS_* ,TG_*}、TiangongMap::DTX、TttOfficial::{DTX,OUTER_*} 保持一致。
        if ($dtxN === 142) {
            if (!class_exists('EmsyAbyss', false)) {
                $__emsy = dirname(__FILE__) . '/EmsyAbyss.php';
                if (is_file($__emsy)) require_once $__emsy;
            }
            if (class_exists('EmsyAbyss', false) && EmsyAbyss::isZone($dtx)) {
                EmsyAbyss::fixLoc($loc, $dtx, $dty, $pid);
                return;
            }
        }
        if ($dtxN === 105 || $dtxN === 419 || $dtxN === 420 || $dtxN === 421) {
            if (!class_exists('FactionCamp', false)) {
                $__fc = dirname(__FILE__) . '/FactionCamp.php';
                if (is_file($__fc)) require_once $__fc;
            }
            if (class_exists('FactionCamp', false) && FactionCamp::isCampDtx($dtx)) {
                FactionCamp::fixLoc($loc, $dtx, $dty, $pid);
                return;
            }
        }
        if ($dtxN === 23) {
            if (!class_exists('TiangongMap', false)) {
                $__tg = dirname(__FILE__) . '/TiangongMap.php';
                if (is_file($__tg)) require_once $__tg;
            }
            if (class_exists('TiangongMap', false) && TiangongMap::isZone($dtx)) {
                TiangongMap::fixLoc($loc, $dtx, $dty, $pid);
            }
            if (!class_exists('FactionCamp', false)) {
                $__fc = dirname(__FILE__) . '/FactionCamp.php';
                if (is_file($__fc)) require_once $__fc;
            }
            if (class_exists('FactionCamp', false) && FactionCamp::isJieyindian($dtx, $dty)) {
                FactionCamp::fixJieyindian($loc, $pid);
            }
        }
        if ($dtxN === 143 || ($dtxN === 70 && $dtyN === 1)) {
            if (!class_exists('TttOfficial', false)) {
                $__ttt = dirname(__FILE__) . '/TttOfficial.php';
                if (is_file($__ttt)) require_once $__ttt;
            }
            if (class_exists('TttOfficial', false) && TttOfficial::handles($dtx, $dty)) {
                TttOfficial::fixLoc($loc, $dtx, $dty, $pid);
                if (TttOfficial::isZone($dtx)) return;
                // 开封外口 70,1 只补「进入通天塔」，不 return
            }
        }
        $dtx = $dtxN;
        $dty = $dtyN;
        if ($dtx >= self::SLD_DTX && $dtx <= self::TTSF_RIVER_DTX) {
            $built = self::sldLhdongBuildLoc($dtx, $dty);
            if ($built !== null) {
                $loc = $built;
                return;
            }
        }
        if ($dtx === self::TTSF_DTX) {
            self::ttsfFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 33) {
            self::zytFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 47) {
            self::wscFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 46) {
            self::bglmFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 50) {
            self::bydFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 52) {
            self::lhdFixLoc($loc, $dty);
            return;
        }
        if ($dtx === 51) {
            self::yldFixLoc($loc, $dty);
            return;
        }
        if ($dtx === self::YWDT_DTX || $dtx === self::YWDT_GARDEN_DTX) {
            self::ywdtFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::SSSX_DTX || ($dtx === self::SSSX_HUB_DTX && ($dty === self::SSSX_HUB_DTY || $dty === self::SSSX_COURT_DTY)) || ($dtx === self::SSSX_YEDU_DTX && $dty === self::SSSX_YEDU_DTY)) {
            self::sssxFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::JDD_DTX || ($dtx === self::JDD_MOUNTAIN_DTX && $dty === self::JDD_GATE_DTY)) {
            self::jddFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === 80 || $dtx === 55 || $dtx === 56 || $dtx === 82 || ($dtx === 30 && ($dty === 33 || $dty === 16))) {
            self::bjdXlysPsdFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::MISHAN_DTX || $dtx === self::MIANSHAN_DTX || $dtx === self::HUKOU_DTX || $dtx === self::BAOTOU_DTX
            || ($dtx === 62 && ($dty === 2 || $dty === 14))) {
            self::mishanMianshanHukouFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::XYG_DTX || $dtx === self::XRG_DTX || $dtx === self::XYD_DTX || $dtx === self::QLS_DTX
            || $dtx === self::JMG_DTX || $dtx === self::BZS_DTX
            || ($dtx === self::BFG_DTX && $dty === self::BFG_LEAVE_DTY)) {
            self::xygXrgXydJmgFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::SLX_DTX || $dtx === self::MYS_DTX || $dtx === self::LSHJ_DTX || $dtx === self::LS_DTX
            || $dtx === self::LY_DTX || $dtx === self::QFD_DTX) {
            self::slxLshjLyQfdFixLoc($loc, $dtx, $dty);
            return;
        }
        if ($dtx === self::CBD_DTX || $dtx === self::RSH_DTX || $dtx === self::PLZZ_DTX || $dtx === self::SSSJ_DTX
            || $dtx === self::GSW_DTX || $dtx === self::YLGC_DTX || $dtx === self::SMGD_DTX || $dtx === self::BWSL_DTX) {
            self::cbdPlzzSmgdYlgcFixLoc($loc, $dtx, $dty, $pid);
            return;
        }
        if ($dtx === self::ANKU_DTX || $dtx === self::ZDZY_DTX || $dtx === self::EMGC_DTX) {
            self::ankuZdzyEmgcFixLoc($loc, $dtx, $dty, $pid);
            return;
        }
        if ($dtx === 70 && $dty === 2) {
            self::sldhFixLoc($loc);
        }
        if ($dtx === 25 && $dty === 26) {
            if (!is_array($loc)) $loc = array();
            $loc['name'] = '金塔';
            $loc['descr'] = '一座金碧辉煌的宝塔，不过塔门紧闭！';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'down' => array('name' => '【黑松林】', 'label' => '下:【黑松林】', 'dtx' => 25, 'dty' => 25),
            );
            return;
        }
        if ($dtx === 23 && $dty === 29) {
            if (!is_array($loc)) $loc = array();
            $loc['name'] = '斩妖台(危)';
            $loc['descr'] = '违了天道的三界之众就在斩妖台接受惩罚。';
            $loc['desc'] = $loc['descr'];
            if (isset($loc['exits']['down'])) {
                $loc['exits']['down']['name'] = '云路';
                $loc['exits']['down']['label'] = '下:云路';
            }
            return;
        }
        if ($dtx === 22 && $dty === 18) {
            if (!is_array($loc)) $loc = array();
            $loc['name'] = '望乡台(危)';
            $loc['descr'] = '建造奇特的高台。';
            $loc['desc'] = $loc['descr'];
            if (isset($loc['exits']['right'])) {
                $loc['exits']['right']['name'] = '鬼门关';
                $loc['exits']['right']['label'] = '右:鬼门关';
            }
            return;
        }
        // 囚灵无日峰：迷雾层 99 与五个 Boss 区 100-104 整格由代码生成（出口随 Boss 进度变）
        if ($dtx >= self::QL_DTX && $dtx <= 104) {
            $pid = (int)$pid;
            if ($pid <= 0 && isset($GLOBALS['wjid'])) $pid = (int)$GLOBALS['wjid'];
            $loc = self::qlBuildLoc($dtx, $dty, $pid);
            return;
        }

        if ($dtx === self::LJK_DTX && $dty === self::LJK_DTY) {
            if (!is_array($loc)) $loc = array();
            $loc['name'] = '老君炉炉口';
            $loc['descr'] = '满眼的烈焰闪电，蟠螭和火乌欢叫着。';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'up' => array('name' => '兜率宫', 'label' => '上:兜率宫', 'dtx' => 23, 'dty' => 24),
            );
            return;
        }

        if ($dtx === 23 && $dty === 24) {
            if (!is_array($loc)) $loc = array();
            if (!empty($loc['include_before']) && strpos(str_replace('\\', '/', $loc['include_before']), 'tg24.php') !== false) {
                unset($loc['include_before']);
            }
            $kept = array();
            if (!empty($loc['npcs']) && is_array($loc['npcs'])) {
                foreach ($loc['npcs'] as $n) {
                    $nm = isset($n['name']) ? $n['name'] : '';
                    if (strpos($nm, '太上老君') !== false) continue;
                    if (strpos($nm, '银角童子') !== false) continue;
                    $kept[] = $n;
                }
            }
            $loc['npcs'] = $kept;
            return;
        }

        if ($dtx === 34 || $dtx === 98) {
            if (is_array($loc)) {
                unset($loc['gw']);
            }
        }

        if ($dtx === 34) {
            $extra = self::ljlFloor1ExtraExits($dty);
            if ($extra !== null) {
                if (!is_array($loc)) $loc = array();
                $x = $dty % 10;
                $y = (int)(($dty - $x) / 10);
                $loc['name'] = '老君炉一层(' . $x . '，' . $y . ')';
                $loc['descr'] = '老君炉一层，往哪走呢？';
                $loc['desc'] = $loc['descr'];
                $loc['exits'] = $extra;
                unset($loc['gw']);
            } elseif (is_array($loc)) {
                $x = $dty % 10;
                $y = (int)(($dty - $x) / 10);
                // 官方：y=5 没有向上出口，从(0，0)走不到 y=6–9
                if ($y === 5 && $x >= 0 && $x <= 5 && isset($loc['exits']['up'])) {
                    unset($loc['exits']['up']);
                }
            }
            return;
        }

        if ($dtx === 98) {
            return;
        }

        if ($dtx !== 24) return;
        if (!is_array($loc)) $loc = array();
        if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();

        // 照海亭/仙石涧 MapStore 补的「进入」会显示在页面上方，且曾被
        // IceTower::fixLoc 误判 scene_enter 送到冰晶塔。真正入口由页面下方链接负责。
        if ($dty === 22 || $dty === 24 || $dty === 18) {
            foreach ($loc['exits'] as $k => $e) {
                if (!is_array($e)) continue;
                $nm = isset($e['name']) ? $e['name'] : '';
                $lb = isset($e['label']) ? $e['label'] : '';
                if (strpos($nm, '进入【水帘洞天】') !== false
                    || strpos($lb, '进入【水帘洞天】') !== false
                    || strpos($nm, '【进入副本】') !== false
                    || strpos($lb, '【进入副本】') !== false
                ) {
                    unset($loc['exits'][$k]);
                }
            }
        }

        if ($dty === 20) {
            $loc['name'] = '紫盖峰顶';
            $loc['exits']['left'] = array('name' => '朝阳洞', 'label' => '左:朝阳洞', 'dtx' => 24, 'dty' => 23);
        }
        if ($dty === 19 && isset($loc['exits']['left'])) {
            $leftName = isset($loc['exits']['left']['name']) ? $loc['exits']['left']['name'] : '';
            if ($leftName === '朝阳洞') unset($loc['exits']['left']);
        }
        if ($dty === 21) {
            $loc['name'] = '马元帅洞';
        }
        if ($dty === 23) {
            $loc['exits']['right'] = array('name' => '紫盖峰顶', 'label' => '右:紫盖峰顶', 'dtx' => 24, 'dty' => 20);
        }
        // 王厅右是上心印石屋的【山洞】(32)，上是下王厅的「山洞」(33)，不能并到同一格
        if ($dty === 34) {
            $loc['exits']['up'] = array('name' => '山洞', 'label' => '上:山洞', 'dtx' => 24, 'dty' => 33);
            $loc['exits']['down'] = array('name' => '【演武厅】', 'label' => '下:【演武厅】', 'dtx' => 24, 'dty' => 27);
            $loc['exits']['right'] = array('name' => '【山洞】', 'label' => '右:【山洞】', 'dtx' => 24, 'dty' => 32);
        }
        if ($dty === 32) {
            $loc['exits']['up'] = array('name' => '【心印石屋】', 'label' => '上:【心印石屋】', 'dtx' => 24, 'dty' => 45);
            $loc['exits']['left'] = array('name' => '山洞', 'label' => '左:山洞', 'dtx' => 24, 'dty' => 33);
            $loc['exits']['right'] = array('name' => '【山洞】', 'label' => '右:【山洞】', 'dtx' => 24, 'dty' => 31);
        }
        if ($dty === 45) {
            $loc['name'] = '【心印石屋】';
            $loc['descr'] = '一座石屋，里面有石座石床！';
            $loc['exits'] = array(
                'down' => array('name' => '【山洞】', 'label' => '下:【山洞】', 'dtx' => 24, 'dty' => 32),
            );
        }
    }

    // ================================================================
    // 囚灵无日峰
    // ================================================================

    /** 五条路线（官方逐步实测，和用户路线图①~⑤一致）。U上 D下 L左 R右；最后一步进 Boss 区。 */
    public static function qlRoutes()
    {
        return array(
            1 => array('path' => 'UUUURDRU',    'dtx' => 101, 'land' => 54, 'mid' => 90159), // ① 风沙岔道 落(4，5)
            2 => array('path' => 'UURUULLLDDR', 'dtx' => 102, 'land' => 11, 'mid' => 90182), // ② 枯木野林 落(1，1)
            3 => array('path' => 'URRU',        'dtx' => 100, 'land' => 55, 'mid' => 90158), // ③ 血池之涧 落(5，5)
            4 => array('path' => 'RR',          'dtx' => 103, 'land' => 0,  'mid' => 90183), // ④ 亡灵骨地 落(0，0)
            5 => array('path' => 'UUUULLDDDD',  'dtx' => 104, 'land' => 55, 'mid' => 90184), // ⑤ 嚎泣幽洞 落(5，5)
        );
    }

    /**
     * 迷雾格：路径 => array(dty, 出口)。出口值：'M' 迷雾山道，'G' 囚灵无日峰（回入口），数字=Boss 区 dtx（只是出口名）。
     * 出口组合全部按官方落点页照抄；同名格各自独立。
     */
    public static function qlNodes()
    {
        static $n = null;
        if ($n !== null) return $n;
        $n = array(
            // 入口 上 之后（①②③⑤共用的第一格）
            'U'          => array(201, array('up' => 'M', 'down' => 'G', 'left' => 'M', 'right' => 'M')),
            // ① 上上上上右下右上
            'UU'         => array(202, array('up' => 'M', 'down' => 'M', 'right' => 'M')),
            'UUU'        => array(203, array('up' => 'M', 'down' => 'M', 'left' => 'M')),
            'UUUU'       => array(204, array('down' => 'M', 'left' => 'M', 'right' => 'M')),
            'UUUUR'      => array(205, array('down' => 'M', 'left' => 'M')),
            'UUUURD'     => array(206, array('up' => 'M', 'down' => 'M', 'right' => 'M')),
            'UUUURDR'    => array(207, array('up' => 101, 'left' => 'M')),
            // ② 上上右上上左左左下下右
            'UUR'        => array(211, array('up' => 'M', 'down' => 'M', 'left' => 'M')),
            'UURU'       => array(212, array('up' => 'M', 'down' => 'M', 'right' => 'M')),
            'UURUU'      => array(213, array('down' => 'M', 'left' => 'M')),
            'UURUUL'     => array(214, array('down' => 'M', 'left' => 'M', 'right' => 'M')),
            'UURUULL'    => array(215, array('down' => 'M', 'left' => 'M', 'right' => 'M')),
            'UURUULLL'   => array(216, array('down' => 'M', 'right' => 'M')),
            'UURUULLLD'  => array(217, array('up' => 'M', 'down' => 'M', 'right' => 'M')),
            'UURUULLLDD' => array(218, array('up' => 'M', 'down' => 'M', 'right' => 102)),
            // ③ 上右右上
            'UR'         => array(221, array('up' => 'M', 'down' => 'M', 'left' => 'M', 'right' => 'M')),
            'URR'        => array(222, array('up' => 100, 'left' => 'M')),
            // ④ 右右
            'R'          => array(231, array('up' => 'M', 'left' => 'G', 'right' => 103)),
            // ⑤ 上上上上左左下下下下
            'UUUUL'      => array(241, array('down' => 'M', 'left' => 'M', 'right' => 'M')),
            'UUUULL'     => array(242, array('down' => 'M', 'right' => 'M')),
            'UUUULLD'    => array(243, array('up' => 'M', 'down' => 'M', 'right' => 'M')),
            'UUUULLDD'   => array(244, array('up' => 'M', 'down' => 'M', 'right' => 102)),
            'UUUULLDDD'  => array(245, array('up' => 'M', 'down' => 104, 'right' => 'M')),
        );
        return $n;
    }

    /** 迷雾格 dty => 路径；入口和库里旧格不在表里 */
    public static function qlPathOf($dty)
    {
        $dty = (int)$dty;
        foreach (self::qlNodes() as $p => $def) {
            if ((int)$def[0] === $dty) return $p;
        }
        return null;
    }

    /** 入口（库里 align-4/6 留下的旧迷雾格 1、3、10-43 也一律当入口，避免有人站在旧格卡住） */
    public static function qlIsGate($dty)
    {
        return self::qlPathOf($dty) === null;
    }

    public static function qlZoneNames()
    {
        return array(100 => '血池之涧', 101 => '风沙岔道', 102 => '枯木野林', 103 => '亡灵骨地', 104 => '嚎泣幽洞');
    }

    /** 当前该打第几只（1-5）；五只都打完返回 0 */
    public static function qlTarget($pid)
    {
        $pid = (int)$pid;
        foreach (self::qlRoutes() as $k => $r) {
            if ($pid <= 0 || !self::bossDone($pid, 'qlwrf', $r['mid'])) return $k;
        }
        return 0;
    }

    /**
     * 从迷雾路径 $path（入口为 ''）往 $dir 走一步的落点 array(dtx, dty)。
     * 只有当前该打的那条路线是真路；离开路线（含往回走、走别的 Boss 的路线、点不是当前目标的区名出口）一律迷路回入口。
     * 官方实测吻合：打①前入口「右」回入口；打完①后入口「右」仍回入口、上上上回入口；打完③后入口「右」是④的真路。
     */
    public static function qlStep($path, $dir, $pid)
    {
        $nodes = self::qlNodes();
        $map = array('up' => 'U', 'down' => 'D', 'left' => 'L', 'right' => 'R');
        if (!isset($map[$dir])) return array(self::QL_DTX, self::QL_GATE);
        $gate = array(self::QL_DTX, self::QL_GATE);
        if ($path !== '') {
            $kind = isset($nodes[$path][1][$dir]) ? $nodes[$path][1][$dir] : null;
            if ($kind === 'G') return $gate;
        }
        $t = self::qlTarget($pid);
        if ($t <= 0) return $gate;
        $routes = self::qlRoutes();
        $route = $routes[$t];
        $q = $path . $map[$dir];
        if ($q === $route['path']) return array((int)$route['dtx'], (int)$route['land']);
        if (strlen($q) < strlen($route['path']) && strpos($route['path'], $q) === 0 && isset($nodes[$q])) {
            return array(self::QL_DTX, (int)$nodes[$q][0]);
        }
        return $gate;
    }

    /** 说明行：区风味 + 未名仙提示 + QQ 群（官方每格都有） */
    public static function qlDescLines($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $lines = array();
        if ($dtx === self::QL_DTX) {
            $lines[] = self::qlIsGate($dty) ? '怨灵异兽积聚之地，千万年无日' : '暗无天日，迷雾漫漫的一条山道';
        } elseif ($dtx === 101) {
            $lines[] = '此处无尽风沙呼啸不止，看不着方向。';
            $lines[] = '【黄沙领主】将在不定坐标出没';
        } elseif ($dtx === 102) {
            $lines[] = '踏入此处，仿佛进入了枯木的迷宫。';
            $lines[] = '【黑神鸟】会随时随地出现';
            $lines[] = '出口也因周边一样的景象难以辨别';
        } elseif ($dtx === 100) {
            $lines[] = '血色般的溪流把地域划分了几处';
            $lines[] = '【血牙】或许在哪个区域出没';
        } elseif ($dtx === 103) {
            $lines[] = '死灵归聚之地，地上各样的骨堆，阴森恐怖。';
            $lines[] = '【蛮骨沙魂】或许就在那片骨地出没';
        } elseif ($dtx === 104) {
            $lines[] = '无穷哀嚎，鬼魅般的啜泣，让人一阵悚然。';
            $lines[] = '【黑麒将军】就在此洞内闪现，能跟上到他的身影吗';
        }
        $lines[] = '【未名仙】:本地区为一个复杂的迷宫副本，请谨慎前往，否则你有可能无法出来！';
        $lines[] = '欢迎加入官方QQ群：377202648！';
        return $lines;
    }

    /** 生成囚灵整格（迷雾层/入口/五区），出口按 $pid 的 Boss 进度定 */
    public static function qlBuildLoc($dtx, $dty, $pid)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
        $zones = self::qlZoneNames();
        $loc = array('exits' => array());
        if ($dtx === self::QL_DTX) {
            $path = self::qlPathOf($dty);
            if ($path === null) {
                $loc['name'] = '【囚灵无日峰】';
                $kinds = array('up' => 'M', 'left' => 'M', 'right' => 'M');
                $path = '';
            } else {
                $loc['name'] = '【迷雾山道】';
                $nodes = self::qlNodes();
                $kinds = $nodes[$path][1];
            }
            foreach (array('up', 'down', 'left', 'right') as $dir) {
                if (!isset($kinds[$dir])) continue;
                $k = $kinds[$dir];
                if ($k === 'M') $nm = '【迷雾山道】';
                elseif ($k === 'G') $nm = '【囚灵无日峰】';
                else $nm = '【' . $zones[(int)$k] . '】';
                $to = self::qlStep($path, $dir, $pid);
                $loc['exits'][$dir] = array('name' => $nm, 'label' => $lab[$dir] . ':' . $nm, 'dtx' => (int)$to[0], 'dty' => (int)$to[1]);
            }
        } else {
            $x = $dty % 10;
            $y = (int)(($dty - $x) / 10);
            if ($dty < 0 || $x > 5 || $y > 5) {
                // 坏坐标：落回该区进区格
                foreach (self::qlRoutes() as $r) {
                    if ((int)$r['dtx'] === $dtx) { $dty = (int)$r['land']; break; }
                }
                $x = $dty % 10;
                $y = (int)(($dty - $x) / 10);
            }
            $loc['name'] = '【' . $zones[$dtx] . '】(' . $x . '，' . $y . ')';
            $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
            foreach (array('up', 'down', 'left', 'right') as $dir) {
                $nx = $x + $delta[$dir][0];
                $ny = $y + $delta[$dir][1];
                if ($nx < 0 || $nx > 5 || $ny < 0 || $ny > 5) continue;
                $loc['exits'][$dir] = array('name' => $lab[$dir], 'label' => $lab[$dir], 'dtx' => $dtx, 'dty' => $ny * 10 + $nx);
            }
            $npcs = array();
            foreach (self::instances() as $id => $row) {
                if ((int)$row['dtx'] !== $dtx || empty($row['bosses'])) continue;
                foreach ($row['bosses'] as $mid => $def) {
                    if ((int)$def[0] !== $dty) continue;
                    if ($pid <= 0 || !self::bossVisible($pid, 'qlwrf', $mid)) continue;
                    $npcs[] = array('id' => (int)$mid, 'name' => $def[1], 'cmd' => 10, 'color' => '', 'pos' => 'below_img', 'promo_icon' => '');
                }
            }
            if ($npcs) $loc['npcs'] = $npcs;
        }
        $loc['descr'] = implode('<br/>', self::qlDescLines($dtx, $dty));
        $loc['desc'] = $loc['descr'];
        return $loc;
    }

    /** 迷雾层/入口/五区禁用福利与快速回城（官方「本区域禁用该功能！」「此区域不支持回城」） */
    public static function qlInZone($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || !class_exists('iniFile')) return false;
        $ini = new iniFile('ache/' . $pid . '/user.ini');
        $x = (int)$ini->getItem('地图坐标', 'x');
        return $x >= self::QL_DTX && $x <= 104;
    }

    /** 掉落表（本项目设计：物品只用官方本轮见过的，概率与数量区间是我们定的） */
    public static function qlDropPools()
    {
        return array(
            // 黄沙领主/黑神鸟/血牙/蛮骨沙魂：四只同为 2300 级，官方四场掉落的并集
            'ql_common' => array(
                array('〖蓝玫瑰〗', 75, 100, 1, 3),
                array('〖白玫瑰〗', 50, 100, 1, 2),
                array('〖蕴神丹〗', 75, 100, 1, 3),
                array('【1万法宝经验卷轴】', 40, 100, 3, 5),
                array('【暴戾符文】', 100, 100, 1, 2),
            ),
            // 黑麒将军
            'ql_heiqi' => array(
                array('〖蕴神丹〗', 75, 100, 1, 3),
                array('〖5万法宝经验卷轴〗', 60, 100, 3, 5),
                array('【暴戾符文】', 100, 100, 1, 2),
                array('【黑麒将军战利品】', 100, 100, 1, 1),
                array('〖10万法宝经验卷轴〗', 60, 100, 3, 5),
                array('【仙灵丹】', 60, 100, 3, 5),
            ),
        );
    }

    /** @param string|array $pool 池名或 array(array(名, 中, 分母, 最少, 最多)...)；返回 array(array(名, 数量)...) */
    public static function rollDrops($pool)
    {
        if (!is_array($pool)) {
            $all = self::qlDropPools();
            $pool = isset($all[$pool]) ? $all[$pool] : array();
        }
        $out = array();
        foreach ($pool as $d) {
            $num = (int)$d[1];
            $den = max(1, (int)$d[2]);
            if (mt_rand(1, $den) > $num) continue;
            $lo = max(1, (int)$d[3]);
            $hi = max($lo, (int)$d[4]);
            $out[] = array($d[0], mt_rand($lo, $hi));
        }
        return $out;
    }

    /**
     * 传送门 24 条 + vip 回馈基地。
     * deny 有值则只展示官方拒绝原文，不进入房间。
     * 内场尚未对齐的本，只要外口格子已在库里，仍可传送到外口。
     */
    public static function portalList()
    {
        return array(
            array('key' => 'bjt', 'label' => '【冰晶塔】(副本)', 'dtx' => 49, 'dty' => 0),
            array('key' => 'byzzl', 'label' => '【变异竹林】(副本)', 'dtx' => 45, 'dty' => 1),
            array('key' => 'sldt', 'label' => '【水帘洞天(普通)】(副本)', 'dtx' => 24, 'dty' => 22),
            array('key' => 'sldt_h', 'label' => '【水帘洞天(困难)】(副本)', 'dtx' => 24, 'dty' => 24),
            array('key' => 'ljl', 'label' => '【老君炉】(副本)', 'dtx' => 23, 'dty' => 24),
            array('key' => 'zyt', 'label' => '【斩妖台】(副本)', 'dtx' => 23, 'dty' => 29),
            array('key' => 'wsc', 'label' => '【枉死城】(副本)', 'dtx' => 22, 'dty' => 18),
            array('key' => 'bglm', 'label' => '【白骨陵墓】(副本)', 'dtx' => 46, 'dty' => 0),
            array('key' => 'byd', 'label' => '【波月洞】(副本)', 'dtx' => 25, 'dty' => 26),
            array('key' => 'lhd', 'label' => '【莲花洞】(副本)', 'dtx' => 52, 'dty' => 0),
            array('key' => 'yld', 'label' => '【压龙洞】(副本)', 'dtx' => 51, 'dty' => 0),
            array('key' => 'ttsf', 'label' => '【通天水府】(副本)', 'dtx' => 81, 'dty' => 0),
            array('key' => 'ywdt', 'label' => '【演武斗法图】(副本)', 'dtx' => 113, 'dty' => 0),
            array('key' => 'qlwrf', 'label' => '【囚灵无日峰】(副本)', 'dtx' => 99, 'dty' => 2),
            array('key' => 'sssx', 'label' => '【四圣试真心】(副本)', 'dtx' => 416, 'dty' => 5),
            array('key' => 'jdd', 'label' => '【金兜洞】(副本)', 'dtx' => 54, 'dty' => 1),
            array('key' => 'bjd', 'label' => '【芭蕉洞】(副本)', 'dtx' => 80, 'dty' => 0),
            array('key' => 'xlys', 'label' => '【小雷音寺】(副本)', 'dtx' => 56, 'dty' => 0),
            array('key' => 'psd', 'label' => '【盘丝洞】(副本)', 'dtx' => 82, 'dty' => 0),
            array('key' => 'sld', 'label' => '【狮驼洞】(副本)', 'dtx' => 107, 'dty' => 0),
            array('key' => 'lhdong', 'label' => '【连环洞】(副本)', 'dtx' => 109, 'dty' => 0),
            array('key' => 'mishan', 'label' => '【米山】（副本）', 'dtx' => 115, 'dty' => 0),
            array('key' => 'mianshan', 'label' => '【面山】（副本）', 'dtx' => 116, 'dty' => 0),
            array('key' => 'hukou', 'label' => '【虎口洞】（副本）', 'dtx' => 117, 'dty' => 0),
            array('key' => 'xyg', 'label' => '【雪玉宫】（副本）', 'dtx' => 119, 'dty' => 0),
            array('key' => 'xrg', 'label' => '【雪人洞穴】(副本)', 'dtx' => 120, 'dty' => 0),
            array('key' => 'xyd', 'label' => '【玄英洞】（副本）', 'dtx' => 121, 'dty' => 0),
            array('key' => 'jmg', 'label' => '【鸡鸣关】（副本）', 'dtx' => 123, 'dty' => 0),
            array('key' => 'slx', 'label' => '【三连穴】（副本）', 'dtx' => 125, 'dty' => 0),
            array('key' => 'lshj', 'label' => '【灵山幻境】（副本）', 'dtx' => 127, 'dty' => 0),
            array('key' => 'ly', 'label' => '【龙渊】（副本）', 'dtx' => 129, 'dty' => 0),
            array('key' => 'qfd', 'label' => '【千佛殿】（副本）', 'dtx' => 130, 'dty' => 0),
            array('key' => 'cbd', 'label' => '【慈悲渡】（副本）', 'dtx' => 131, 'dty' => 0),
            array('key' => 'plzz', 'label' => '【盘龙镇柱·衔烛之渊】（副本）', 'dtx' => 133, 'dty' => 0),
            array('key' => 'smgd', 'label' => '【神秘的上古墓地】（副本）', 'dtx' => 137, 'dty' => 0),
            array('key' => 'ylgc', 'label' => '【永灵族的秘密加工厂】（副本）', 'dtx' => 134, 'dty' => 0),
            array('key' => 'anku', 'label' => '【暗库】（副本）', 'dtx' => 139, 'dty' => 0),
            array('key' => 'zdzy', 'label' => '【濯毒镇渊】（副本）', 'dtx' => 140, 'dty' => 0),
            // vip 回馈：全部进不去，按官方拒绝原文展示
            array('key' => 'vip22', 'label' => 'vip22回馈基地', 'deny' => ''),
            array('key' => 'vip22r', 'label' => 'vip22回馈基地(强化精魄)', 'deny' => ''),
            array('key' => 'vip21', 'label' => 'vip21回馈基地', 'deny' => ''),
            array('key' => 'vip21r', 'label' => 'vip21回馈基地(强化精魄)', 'deny' => ''),
            array('key' => 'vip20', 'label' => 'vip20回馈基地', 'deny' => '你的条件不符合。'),
            array('key' => 'vip20r', 'label' => 'vip20回馈基地(强化精魄)', 'deny' => '你的条件不符合！'),
            array('key' => 'vip19', 'label' => 'vip19回馈基地', 'deny' => '你的条件不符合。'),
            array('key' => 'vip19r', 'label' => 'vip19回馈基地(强化精魄)', 'deny' => '你的条件不符合！'),
            array('key' => 'vip18', 'label' => 'vip18回馈基地', 'deny' => 'vip18才能进入！'),
            array('key' => 'vip18r', 'label' => 'vip18回馈基地(强化精魄)', 'deny' => "vip18\n才能进入！"),
            array('key' => 'vip17', 'label' => 'vip17回馈基地', 'deny' => 'VIP17以上才能进入！'),
            array('key' => 'vip17r', 'label' => 'vip17回馈基地(强化精魄)', 'deny' => 'VIP17以上才能进入！'),
            array('key' => 'vip16', 'label' => 'vip16回馈基地', 'deny' => 'vip16以上才能进入！'),
            array('key' => 'vip16r', 'label' => 'vip16回馈基地(强化精魄)', 'deny' => 'VIP16以上才能进入！'),
            array('key' => 'vip15', 'label' => 'vip15回馈基地', 'deny' => '你无法进入！'),
            array('key' => 'vip15r', 'label' => 'vip15回馈基地(强化精魄)', 'deny' => '你不是回馈vip15！'),
            array('key' => 'vip14', 'label' => 'vip14回馈基地', 'deny' => '你无法进入！'),
            array('key' => 'vip14r', 'label' => 'vip14回馈基地(强化精魄)', 'deny' => '你不是VIP14！'),
            array('key' => 'vip13', 'label' => 'vip13回馈基地', 'deny' => '你没有资格！'),
            array('key' => 'vip13r', 'label' => 'vip13回馈基地(强化精魄)', 'deny' => '你不是VIP13用户！'),
            array('key' => 'vip12', 'label' => 'vip12回馈基地', 'deny' => '你不是VIP12用户！'),
            array('key' => 'vip12r', 'label' => 'vip12回馈基地(强化精魄)', 'deny' => '你不是VIP12用户！'),
            array('key' => 'vip11', 'label' => 'vip11回馈基地', 'deny' => 'VIP11用户才能进入！'),
            array('key' => 'vip11r', 'label' => 'vip11回馈基地(强化精魄)', 'deny' => '只要VIP11用户才能进！'),
        );
    }

    public static function tttNextLabel($dty)
    {
        $dty = (int)$dty;
        $map = array(
            1 => '通天塔二层',
            3 => '通天塔三层',
            5 => '通天塔四层',
            7 => '通天塔五层',
            9 => '通天塔六层',
            11 => '通天塔七层',
            13 => '通天塔八层',
            15 => '通天塔九层',
            17 => '通天塔十层',
            19 => '通天塔十一层',
            21 => '通天塔十二层',
            23 => '通天塔十三层',
            25 => '通天塔十四层',
            27 => '通天塔十五层',
            29 => '通天塔十六层',
            31 => '通天塔十七层',
            33 => '通天塔十八层',
            35 => '通天塔十九层',
            37 => '通天塔二十层',
            39 => '通天塔二十一层',
            41 => '通天塔二十二层',
            43 => '通天塔二十三层',
            45 => '通天塔二十四层',
            47 => '通天塔二十五层',
            49 => '通天塔二十六层',
            51 => '通天塔二十七层',
            53 => '通天塔二十八层',
            55 => '通天塔二十九层',
            57 => '通天塔三十层',
            59 => '通天塔仙一层',
            61 => '通天塔仙二层',
            63 => '通天塔仙三层',
            65 => '通天塔仙四层',
            67 => '通天塔仙五层',
            69 => '通天塔仙六层',
            71 => '通天塔仙七层',
            73 => '通天塔仙八层',
            75 => '通天塔仙九层',
            77 => '通天塔仙十层',
            79 => '通天塔天尊一层',
            81 => '通天塔天尊二层',
            83 => '通天塔天尊三层',
            85 => '通天塔天尊四层',
            87 => '通天塔天尊五层',
            89 => '通天塔天尊六层',
            91 => '通天塔天尊七层',
            93 => '通天塔天尊八层',
            95 => '通天塔天尊九层',
            97 => '通天塔天尊十层',
            99 => '通天塔混沌天尊一层'
        );
        return isset($map[$dty]) ? $map[$dty] : '';
    }

    public static function tttFloorCleared($pid, $dty)
    {
        $dty = (int)$dty;
        $lab = self::tttNextLabel($dty);
        if ($lab === '') return false;
        $row = self::inst('ttt');
        if (!$row || empty($row['bosses'])) return false;
        $need = array();
        foreach ($row['bosses'] as $mid => $def) {
            $bd = (int)$def[0];
            if ($bd === $dty || $bd === $dty - 1) $need[] = (int)$mid;
        }
        if (count($need) < 1) return false;
        foreach ($need as $mid) {
            if (!self::bossDone($pid, 'ttt', $mid)) return false;
        }
        return true;
    }

    public static function sldHardRunning($pid)
    {
        return self::active((int)$pid, 'sld_h') && !self::claimed((int)$pid, 'sld_h');
    }

    public static function lhdongHardRunning($pid)
    {
        return self::active((int)$pid, 'lhdong_h') && !self::claimed((int)$pid, 'lhdong_h');
    }

    /** 外图坐标编码：dty=y*100+x，避免 x>=10 与下一行撞车。 */
    public static function gridWide($x, $y)
    {
        return ((int)$y) * 100 + ((int)$x);
    }

    public static function gridWideXY($dty)
    {
        $dty = (int)$dty;
        $x = $dty % 100;
        $y = (int)(($dty - $x) / 100);
        return array($x, $y);
    }

    /**
     * 狮驼洞 / 连环洞内场与已记下的外图格。
     * 内图无诗词说明。外图未走过的格子只给坐标和返回，不编造 NPC。
     */
    public static function sldLhdongBuildLoc($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === self::SLD_DTX) {
            $rooms = self::sldRooms();
            if (!isset($rooms[$dty])) return null;
            $r = $rooms[$dty];
            return array(
                'name' => $r[0],
                'descr' => '',
                'desc' => '',
                'exits' => $r[1],
            );
        }
        if ($dtx === self::LHDONG_DTX) {
            $rooms = self::lhdongRooms();
            if (!isset($rooms[$dty])) return null;
            $r = $rooms[$dty];
            return array(
                'name' => $r[0],
                'descr' => '',
                'desc' => '',
                'exits' => $r[1],
            );
        }
        if ($dtx === self::SLD_LING_DTX || $dtx === self::YINWU_DTX || $dtx === self::TTSF_RIVER_DTX) {
            list($x, $y) = self::gridWideXY($dty);
            $isLing = ($dtx === self::SLD_LING_DTX);
            $isRiver = ($dtx === self::TTSF_RIVER_DTX);
            $base = $isLing ? '狮驼岭' : ($isRiver ? '【通天河】' : '【隐雾山】');
            $name = $base . '(' . $x . '，' . $y . ')(危)';
            $descr = '向右移动(x,0)坐标+1，向上移动(0,y)坐标+1，当前位置:(' . $x . '，' . $y . ')';
            $hasUp = !($isLing && $x === 3 && $y === 4);
            $dirs = array();
            if ($hasUp) $dirs['up'] = array(0, 1, '上', '上');
            $dirs['down'] = array(0, -1, '下', '下');
            $dirs['left'] = array(-1, 0, '左', '左');
            $dirs['right'] = array(1, 0, '右', '右');
            $exits = array();
            foreach ($dirs as $dir => $d) {
                $nx = $x + $d[0];
                $ny = $y + $d[1];
                $exits[$dir] = array(
                    'name' => $d[2],
                    'label' => $d[3],
                    'dtx' => $dtx,
                    'dty' => self::gridWide($nx, $ny),
                );
            }
            return array(
                'name' => $name,
                'descr' => $descr,
                'desc' => $descr,
                'exits' => $exits,
            );
        }
        return null;
    }

    public static function sldRooms()
    {
        $D = self::SLD_DTX;
        $e = function ($dir, $name, $dty) use ($D) {
            $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
            return array('name' => $name, 'label' => $lab[$dir] . ':' . $name, 'dtx' => $D, 'dty' => $dty);
        };
        return array(
            0 => array('洞口(危)', array('right' => $e('right', '通道', 1))),
            1 => array('通道(危)', array('down' => $e('down', '警戒大厅', 2), 'left' => $e('left', '洞口', 0))),
            2 => array('警戒大厅(危)', array(
                'up' => $e('up', '通道', 1),
                'down' => $e('down', '聚义大厅', 7),
                'left' => $e('left', '通道', 3),
                'right' => $e('right', '饮酒厅', 6),
            )),
            3 => array('通道(危)', array(
                'up' => $e('up', '装备库', 4),
                'down' => $e('down', '武器库', 5),
                'right' => $e('right', '警戒大厅', 2),
            )),
            4 => array('装备库(危)', array('down' => $e('down', '通道', 3))),
            5 => array('武器库(危)', array('up' => $e('up', '通道', 3))),
            6 => array('饮酒厅(危)', array('left' => $e('left', '警戒大厅', 2))),
            7 => array('聚义大厅(危)', array(
                'up' => $e('up', '警戒大厅', 2),
                'down' => $e('down', '后院', 9),
                'left' => $e('left', '点将台', 10),
                'right' => $e('right', '卧室', 8),
            )),
            8 => array('卧室(危)', array('left' => $e('left', '聚义大厅', 7))),
            9 => array('后院(危)', array('up' => $e('up', '聚义大厅', 7))),
            10 => array('点将台(危)', array('right' => $e('right', '聚义大厅', 7))),
        );
    }

    public static function lhdongRooms()
    {
        $D = self::LHDONG_DTX;
        $Y = self::YINWU_DTX;
        $e = function ($dir, $name, $dty) use ($D) {
            $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
            return array('name' => $name, 'label' => $lab[$dir] . ':' . $name, 'dtx' => $D, 'dty' => $dty);
        };
        return array(
            0 => array('洞口(危)', array(
                'down' => array('name' => '【隐雾山】', 'label' => '下:【隐雾山】', 'dtx' => $Y, 'dty' => self::gridWide(3, 4)),
                'right' => $e('right', '外洞', 1),
            )),
            1 => array('外洞(危)', array('left' => $e('left', '洞口', 0), 'right' => $e('right', '外洞', 2))),
            2 => array('外洞(危)', array('left' => $e('left', '外洞', 1), 'right' => $e('right', '外洞', 3))),
            3 => array('外洞(危)', array('up' => $e('up', '内洞', 4), 'left' => $e('left', '外洞', 2))),
            4 => array('内洞(危)', array('down' => $e('down', '外洞', 3), 'left' => $e('left', '内洞', 5))),
            5 => array('内洞(危)', array('up' => $e('up', '洞厅', 6), 'right' => $e('right', '内洞', 4))),
            6 => array('洞厅(危)', array('down' => $e('down', '内洞', 5))),
        );
    }

    public static function sldEnterLing($pid)
    {
        $pid = (int)$pid;
        PlayerDb::set($pid, 'fb_sld_ling_pending', '1');
        return self::SLD_XIANG_ID;
    }

    public static function sldApplyLingWarp($pid)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_sld_ling_pending', '') !== '1') {
            return false;
        }
        PlayerDb::set($pid, 'fb_sld_ling_pending', '0');
        $x = self::SLD_LING_DTX;
        $y = self::gridWide(3, 4);
        self::writePlayerXY($pid, $x, $y);
        return true;
    }

    public static function ttsfHardRunning($pid)
    {
        return self::active((int)$pid, 'ttsf_h') && !self::claimed((int)$pid, 'ttsf_h');
    }

    public static function ttsfFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '【水府大门】(危)',
            1 => '水晶宫(危)',
            2 => '走廊(危)',
            3 => '练功房(危)',
            4 => '密道(危)',
            5 => '密道(危)',
            6 => '密室(危)',
            7 => '密道(危)',
            8 => '水晶花园(危)',
            9 => '饮酒厅(危)',
            10 => '大厅(危)',
            11 => '后院(危)',
            12 => '走廊(危)',
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) {
            $loc['name'] = $names[$dty];
        }
        if ($dty === 0) {
            $loc['descr'] = '一扇巨大的铁门立在那里';
            $loc['desc'] = $loc['descr'];
        } else {
            // 官方查看地图有「N秒后守卫将会发起战斗！」；本引擎 CD 为 0，与枉死城「0秒后怨魂」一致
            $loc['descr'] = '0秒后守卫将会发起战斗！';
            $loc['desc'] = $loc['descr'];
        }
        $graph = self::ttsfExits();
        if (isset($graph[$dty])) {
            $loc['exits'] = $graph[$dty];
        }
    }

    public static function ttsfExits()
    {
        $D = self::TTSF_DTX;
        $e = function ($dir, $name, $dty) use ($D) {
            $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
            return array('name' => $name, 'label' => $lab[$dir] . ':' . $name, 'dtx' => $D, 'dty' => $dty);
        };
        return array(
            0 => array('down' => $e('down', '水晶宫', 1)),
            1 => array('up' => $e('up', '【水府大门】', 0), 'down' => $e('down', '走廊', 2)),
            2 => array('up' => $e('up', '水晶宫', 1), 'right' => $e('right', '练功房', 3)),
            3 => array('up' => $e('up', '密道', 4), 'down' => $e('down', '大厅', 10), 'left' => $e('left', '走廊', 2)),
            4 => array('down' => $e('down', '练功房', 3), 'right' => $e('right', '密道', 5)),
            5 => array('down' => $e('down', '密室', 6), 'left' => $e('left', '密道', 4), 'right' => $e('right', '密道', 7)),
            6 => array('up' => $e('up', '密道', 5)),
            7 => array('left' => $e('left', '密道', 5), 'down' => $e('down', '水晶花园', 8)),
            8 => array('up' => $e('up', '密道', 7), 'down' => $e('down', '饮酒厅', 9), 'right' => $e('right', '后院', 11)),
            9 => array('up' => $e('up', '水晶花园', 8), 'left' => $e('left', '走廊', 12)),
            10 => array('up' => $e('up', '练功房', 3), 'right' => $e('right', '走廊', 12)),
            11 => array('left' => $e('left', '水晶花园', 8)),
            12 => array('left' => $e('left', '大厅', 10), 'right' => $e('right', '饮酒厅', 9)),
        );
    }

    public static function wscHardRunning($pid)
    {
        return self::active((int)$pid, 'wsc_h') && !self::claimed((int)$pid, 'wsc_h');
    }


    /** 战斗结算页常会把 $iniFile 换成其它 ini，传送必须直接写玩家 user.ini */
    public static function writePlayerXY($pid, $x, $y)
    {
        $pid = (int)$pid;
        $x = (int)$x;
        $y = (int)$y;
        if (class_exists('iniFile', false)) {
            $ini = new iniFile('ache/' . $pid . '/user.ini');
            $ini->updItem('地图坐标', array('x' => $x, 'y' => $y));
            $GLOBALS['iniFile'] = $ini;
        } elseif (isset($GLOBALS['iniFile']) && is_object($GLOBALS['iniFile'])) {
            $GLOBALS['iniFile']->updItem('地图坐标', array('x' => $x, 'y' => $y));
        }
        $GLOBALS['dtx'] = $x;
        $GLOBALS['dty'] = $y;
    }

    public static function zytStartEnter($pid)
    {
        $pid = (int)$pid;
        PlayerDb::set($pid, 'fb_zyt_enter_left', '2');
        PlayerDb::set($pid, 'fb_zyt_enter_wkill', '0');
        PlayerDb::set($pid, 'fb_zyt_enter_busy', '1');
        PlayerDb::set($pid, 'fb_zyt_enter_pending', '0');
    }

    /** 进入斩妖台还剩几波幽魂（在入口 23,29 续打第二波） */
    public static function zytPendingEnterWave($pid)
    {
        $pid = (int)$pid;
        $left = (int)PlayerDb::get($pid, 'fb_zyt_enter_left', '0');
        $busy = (int)PlayerDb::get($pid, 'fb_zyt_enter_busy', '0');
        return $left > 0 && $busy !== 1;
    }

    public static function zytBeginEnterWave($pid)
    {
        PlayerDb::set((int)$pid, 'fb_zyt_enter_busy', '1');
        PlayerDb::set((int)$pid, 'fb_zyt_enter_wkill', '0');
    }

    public static function zytOnYouhunKill($pid)
    {
        $pid = (int)$pid;
        $left = (int)PlayerDb::get($pid, 'fb_zyt_enter_left', '0');
        if ($left <= 0) {
            return;
        }
        $wk = (int)PlayerDb::get($pid, 'fb_zyt_enter_wkill', '0') + 1;
        if ($wk < 2) {
            PlayerDb::set($pid, 'fb_zyt_enter_wkill', (string)$wk);
            return;
        }
        PlayerDb::set($pid, 'fb_zyt_enter_wkill', '0');
        $left = $left - 1;
        PlayerDb::set($pid, 'fb_zyt_enter_left', (string)$left);
        PlayerDb::set($pid, 'fb_zyt_enter_busy', '0');
        if ($left <= 0) {
            PlayerDb::set($pid, 'fb_zyt_enter_pending', '1');
            self::zytApplyEnterWarp($pid);
        }
    }

    public static function zytApplyEnterWarp($pid)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_zyt_enter_pending', '') !== '1') {
            return false;
        }
        PlayerDb::set($pid, 'fb_zyt_enter_pending', '0');
        $x = 33;
        $y = 4;
        self::writePlayerXY($pid, $x, $y);
        $aa = __DIR__ . '/FubenAutoAtk.php';
        if (is_file($aa)) {
            require_once $aa;
            if (class_exists('FubenAutoAtk', false)) {
                FubenAutoAtk::markSeen($pid, $x, $y);
            }
        }
        return true;
    }

    public static function zytFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        if ($dty === 90 || $dty === 91) {
            $loc['name'] = '密牢(危)';
            $loc['descr'] = '这里是关押重要受刑人的密牢~';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array();
            return;
        }
        $x = $dty % 10;
        $y = (int)(($dty - $x) / 10);
        if ($x >= 0 && $x <= 8 && $y >= 0 && $y <= 8) {
            $loc['name'] = '【斩妖台】(' . $x . '，' . $y . ')(危)';
        }
        $loc['exits'] = self::zytGridExits($dty);
    }

    public static function zytGridExits($dty)
    {
        $dty = (int)$dty;
        if ($dty === 90 || $dty === 91) {
            return array();
        }
        $x = $dty % 10;
        $y = (int)(($dty - $x) / 10);
        if ($x < 0 || $x > 8 || $y < 0 || $y > 8) {
            return array();
        }
        $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
        $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
        $exits = array();
        foreach ($delta as $dir => $d) {
            if ($dty === 4 && $dir === 'down') {
                continue;
            }
            $nx = $x + $d[0];
            $ny = $y + $d[1];
            if ($nx < 0 || $nx > 8 || $ny < 0 || $ny > 8) {
                continue;
            }
            $exits[$dir] = array(
                'name' => $lab[$dir],
                'label' => $lab[$dir],
                'dtx' => 33,
                'dty' => self::gridDty($nx, $ny),
            );
        }
        return $exits;
    }

    public static function wscFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '【枉死门】(危)',
            1 => '【枉死道】(危)',
            2 => '【枉死道】(危)',
            3 => '【祭天坛】(危)',
            4 => '【提查司】(危)',
            5 => '【轻生狱】(危)',
            6 => '【背阴山】(危)',
            7 => '【背阴山】(危)',
            8 => '【背阴山】(危)',
            9 => '【怨崖】(危)',
            10 => '【冤魂谷】(危)',
            11 => '【报冤台】(危)',
            12 => '【观刑台】(危)',
        );
        $descr = array(
            0 => '大门紧闭，这是枉死城的唯一入口',
            1 => '通往枉死城中心的道路，路上飘荡着许多鬼魂',
            2 => '通往枉死城中心的道路，路上飘荡着许多鬼魂',
            3 => '许多魂魄聚集在这里，等待审判',
            4 => '枉死城的中枢，这里有许多地府官员，负责审判枉死的鬼魂',
            5 => '关押因自杀而死的魂魄的地方',
            6 => '山上插着一把把利刃，让人望而生畏',
            7 => '山上插着一把把利刃，让人望而生畏',
            8 => '山上插着一把把利刃，让人望而生畏',
            10 => '一个怨气很重的山谷，关着被冤杀的鬼魂',
            11 => '这是冤魂诉说自己冤情的地方',
            12 => '这里放了很多刑具，阴气森森',
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) {
            $loc['name'] = $names[$dty];
        }
        if (isset($descr[$dty])) {
            $loc['descr'] = $descr[$dty];
        } else {
            $loc['descr'] = '';
        }
        if ($dty !== 0) {
            $loc['descr'] = ($loc['descr'] === '' ? '' : ($loc['descr'] . "\n")) . '0秒后怨魂将会发起战斗！';
        }
        $loc['desc'] = $loc['descr'];
        $graph = self::wscExits();
        if (isset($graph[$dty])) {
            $loc['exits'] = $graph[$dty];
        }
    }

    public static function wscExits()
    {
        $D = 47;
        $e = function ($dir, $name, $dtx, $dty) {
            $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
            return array('name' => $name, 'label' => $lab[$dir] . ':' . $name, 'dtx' => $dtx, 'dty' => $dty);
        };
        return array(
            0 => array(
                'left' => $e('left', '【枉死道】', $D, 1),
                'right' => $e('right', '望乡台', 22, 18),
            ),
            1 => array(
                'left' => $e('left', '【枉死道】', $D, 2),
                'right' => $e('right', '【枉死门】', $D, 0),
            ),
            2 => array(
                'down' => $e('down', '【冤魂谷】', $D, 10),
                'left' => $e('left', '【祭天坛】', $D, 3),
                'right' => $e('right', '【枉死道】', $D, 1),
            ),
            3 => array(
                'up' => $e('up', '【背阴山】', $D, 6),
                'left' => $e('left', '【提查司】', $D, 4),
                'right' => $e('right', '【枉死道】', $D, 2),
            ),
            4 => array(
                'left' => $e('left', '【轻生狱】', $D, 5),
                'right' => $e('right', '【祭天坛】', $D, 3),
            ),
            5 => array(
                'right' => $e('right', '【提查司】', $D, 4),
            ),
            6 => array(
                'up' => $e('up', '【背阴山】', $D, 7),
                'down' => $e('down', '【祭天坛】', $D, 3),
            ),
            7 => array(
                'down' => $e('down', '【背阴山】', $D, 6),
                'left' => $e('left', '【背阴山】', $D, 8),
            ),
            8 => array(
                'down' => $e('down', '【怨崖】', $D, 9),
                'right' => $e('right', '【背阴山】', $D, 7),
            ),
            9 => array(
                'up' => $e('up', '【背阴山】', $D, 8),
                'down' => $e('down', '【提查司】', $D, 4),
            ),
            10 => array(
                'up' => $e('up', '【枉死道】', $D, 2),
                'left' => $e('left', '【报冤台】', $D, 11),
            ),
            11 => array(
                'left' => $e('left', '【观刑台】', $D, 12),
                'right' => $e('right', '【冤魂谷】', $D, 10),
            ),
            12 => array(
                'up' => $e('up', '【提查司】', $D, 4),
                'right' => $e('right', '【报冤台】', $D, 11),
            ),
        );
    }

    /** 白骨陵墓 / 波月洞：进入先打两波小怪再落地 */
    public static function gateEnterStart($pid, $key, $waves, $destX, $destY)
    {
        $pid = (int)$pid;
        PlayerDb::set($pid, 'fb_' . $key . '_enter_left', (string)(int)$waves);
        PlayerDb::set($pid, 'fb_' . $key . '_enter_wkill', '0');
        PlayerDb::set($pid, 'fb_' . $key . '_enter_busy', '1');
        PlayerDb::set($pid, 'fb_' . $key . '_enter_pending', '0');
        PlayerDb::set($pid, 'fb_' . $key . '_enter_dx', (string)(int)$destX);
        PlayerDb::set($pid, 'fb_' . $key . '_enter_dy', (string)(int)$destY);
    }

    public static function gateEnterPending($pid, $key)
    {
        $pid = (int)$pid;
        $left = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_left', '0');
        $busy = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_busy', '0');
        return $left > 0 && $busy !== 1;
    }

    public static function gateEnterBeginWave($pid, $key)
    {
        PlayerDb::set((int)$pid, 'fb_' . $key . '_enter_busy', '1');
        PlayerDb::set((int)$pid, 'fb_' . $key . '_enter_wkill', '0');
    }

    public static function gateEnterOnKill($pid, $key, $perWave = 3)
    {
        $pid = (int)$pid;
        $left = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_left', '0');
        if ($left <= 0) {
            return;
        }
        $wk = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_wkill', '0') + 1;
        if ($wk < (int)$perWave) {
            PlayerDb::set($pid, 'fb_' . $key . '_enter_wkill', (string)$wk);
            return;
        }
        PlayerDb::set($pid, 'fb_' . $key . '_enter_wkill', '0');
        $left = $left - 1;
        PlayerDb::set($pid, 'fb_' . $key . '_enter_left', (string)$left);
        PlayerDb::set($pid, 'fb_' . $key . '_enter_busy', '0');
        if ($left <= 0) {
            PlayerDb::set($pid, 'fb_' . $key . '_enter_pending', '1');
            self::gateEnterApply($pid, $key);
        }
    }

    public static function gateEnterApply($pid, $key)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_' . $key . '_enter_pending', '') !== '1') {
            return false;
        }
        PlayerDb::set($pid, 'fb_' . $key . '_enter_pending', '0');
        $x = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_dx', '0');
        $y = (int)PlayerDb::get($pid, 'fb_' . $key . '_enter_dy', '0');
        self::writePlayerXY($pid, $x, $y);
        $aa = __DIR__ . '/FubenAutoAtk.php';
        if (is_file($aa)) {
            require_once $aa;
            if (class_exists('FubenAutoAtk', false)) {
                FubenAutoAtk::markSeen($pid, $x, $y);
            }
        }
        return true;
    }

    private static function namedExits($dtx, $pairs)
    {
        $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
        $out = array();
        foreach ($pairs as $dir => $p) {
            $out[$dir] = array(
                'name' => $p[0],
                'label' => $lab[$dir] . ':' . $p[0],
                'dtx' => isset($p[2]) ? (int)$p[2] : (int)$dtx,
                'dty' => (int)$p[1],
            );
        }
        return $out;
    }

    public static function bglmFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '大墓室(危)',
            1 => '墓室(危)', 2 => '墓室(危)', 3 => '墓室(危)',
            4 => '走廊(危)', 5 => '大门(危)',
            6 => '骨道(危)', 10 => '骨道(危)', 11 => '骨道(危)',
            7 => '停尸间(危)', 9 => '停尸间(危)',
            8 => '尸山(危)', 12 => '剥皮厅(危)', 23 => '祭天坛(危)',
            32 => '炼尸炉(危)', 29 => '化尸池(危)',
            19 => '白骨门(危)', 28 => '白骨棺(危)',
        );
        $descr = array(
            0 => '布满灰尘的大墓室，黑乎乎的墓道通往深处！',
            1 => '一个年代久远的墓室！',
            2 => '墓室周围布满了蜘蛛网！',
            3 => '墓室里放满了横七竖八的棺材！',
            4 => '一条漆黑的走廊，通往墓室深处！',
            5 => '这里是白骨陵墓的大门！',
            6 => '陵墓内的骨头通道，地上全是不知名的骨头！',
            7 => '一个放满了尸体的墓室！',
            9 => '一个放满了尸体的墓室！',
            8 => '各种尸体被停放在这里，堆成小山！',
            10 => '一阵阵血腥味从骨道前面传来！',
            11 => '再往里走就是分解房了，一阵恶臭扑面而来！',
            12 => '白骨陵墓内的剥皮厅，地上血水横流！',
            23 => '白骨大祭祀祭天的地方！',
            32 => '这是一个恐怖的地方！',
            29 => '一个血红的水池！',
            19 => '无数白骨堆积而成的大门！',
            28 => '一副用白骨做成的棺木静静的躺在中间，甚是吓人！角落还有一个巨大得雕像一动不动!',
        );
        $graph = array(
            0 => array(),
            1 => array('down' => array('墓室', 2), 'left' => array('大墓室', 0)),
            2 => array('up' => array('墓室', 1), 'right' => array('墓室', 3)),
            3 => array('down' => array('走廊', 4), 'left' => array('墓室', 2)),
            4 => array('up' => array('墓室', 3), 'right' => array('大门', 5)),
            5 => array('left' => array('走廊', 4), 'right' => array('骨道', 6)),
            6 => array('up' => array('停尸间', 7), 'down' => array('停尸间', 9), 'left' => array('大门', 5), 'right' => array('骨道', 10)),
            7 => array('up' => array('尸山', 8), 'down' => array('骨道', 6)),
            9 => array('up' => array('骨道', 6)),
            8 => array('down' => array('停尸间', 7)),
            10 => array('up' => array('骨道', 11), 'left' => array('骨道', 6), 'right' => array('炼尸炉', 32)),
            11 => array('up' => array('剥皮厅', 12), 'down' => array('骨道', 10)),
            12 => array('up' => array('祭天坛', 23), 'down' => array('骨道', 11)),
            23 => array('down' => array('剥皮厅', 12)),
            32 => array('down' => array('化尸池', 29), 'left' => array('骨道', 10), 'right' => array('白骨门', 19)),
            29 => array('up' => array('炼尸炉', 32)),
            19 => array('left' => array('炼尸炉', 32), 'right' => array('白骨棺', 28)),
            28 => array('left' => array('白骨门', 19)),
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) $loc['name'] = $names[$dty];
        if (isset($descr[$dty])) {
            $loc['descr'] = $descr[$dty];
        } else {
            $loc['descr'] = isset($loc['descr']) ? $loc['descr'] : '';
        }
        if ($dty !== 0 && isset($names[$dty])) {
            $loc['descr'] = ($loc['descr'] === '' ? '' : ($loc['descr'] . "\n")) . '0秒后腐尸鬼将会发起战斗！';
        }
        $loc['desc'] = $loc['descr'];
        if (isset($graph[$dty])) {
            $loc['exits'] = self::namedExits(46, $graph[$dty]);
        } elseif (!isset($names[$dty])) {
            $loc['exits'] = self::namedExits(46, array('left' => array('大墓室', 0)));
        }
    }

    public static function bydFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '洞门(危)', 1 => '前洞(危)',
            23 => '甬道(危)', 30 => '巡洞厅(危)',
            31 => '甬道(危)', 25 => '甬道(危)', 24 => '甬道(危)',
            32 => '餐厅(危)', 33 => '餐厅(危)', 34 => '餐厅(危)',
            36 => '厨房(危)', 37 => '烤肉房(危)',
            2 => '甬道(危)', 3 => '中洞(危)', 4 => '甬道(危)', 5 => '铁门(危)', 6 => '甬道(危)',
            7 => '广场(危)', 10 => '清点房(危)', 9 => '仓库(危)',
            12 => '走廊(危)', 13 => '走廊(危)', 19 => '走廊(危)', 17 => '走廊(危)',
            14 => '前厅(危)', 15 => '甬道(危)',
            16 => '后洞大厅(危)', 18 => '演武厅(危)', 21 => '绣房(危)',
        );
        $descr = array(
            0 => '一个洞府的大门',
            1 => '洞府的前洞',
            30 => '这是巡逻妖怪的场所',
            32 => '妖怪吃饭的地方',
            33 => '妖怪们吃饭的地方',
            34 => '妖怪吃饭的地方',
            36 => '为妖怪准备饭菜的地方，却看不见一片菜叶',
            37 => '为妖怪准备烤肉的地方，火炉中所烤的好像是人肉',
            5 => '一道大铁门',
            7 => '妖洞内的广场',
            10 => '一看就知道是妖怪清点项目的地方',
            9 => '这里是妖怪们存放物品的地方',
            14 => '一个厅室',
            16 => '好不气派的大厅',
            18 => '一座宽敞的演武厅，厅的两旁放着兵器架！',
            21 => '绣房你要往哪儿走？',
        );
        $noCd = array(21 => 1, 33 => 1);
        $graph = array(
            0 => array('up' => array('金塔', 26, 25), 'right' => array('前洞', 1)),
            1 => array('up' => array('甬道', 23), 'down' => array('甬道', 31), 'left' => array('洞门', 0), 'right' => array('甬道', 2)),
            23 => array('down' => array('前洞', 1), 'right' => array('巡洞厅', 30)),
            30 => array('left' => array('甬道', 23)),
            31 => array('up' => array('前洞', 1), 'down' => array('餐厅', 32), 'left' => array('甬道', 25), 'right' => array('甬道', 24)),
            25 => array('right' => array('甬道', 31)),
            24 => array('left' => array('甬道', 31)),
            32 => array('up' => array('甬道', 31), 'left' => array('餐厅', 33), 'right' => array('餐厅', 34)),
            33 => array('right' => array('餐厅', 32)),
            34 => array('left' => array('餐厅', 32), 'right' => array('厨房', 36)),
            36 => array('left' => array('餐厅', 34), 'right' => array('烤肉房', 37)),
            37 => array('left' => array('厨房', 36)),
            2 => array('left' => array('前洞', 1), 'right' => array('中洞', 3)),
            3 => array('up' => array('走廊', 12), 'down' => array('走廊', 19), 'left' => array('甬道', 2), 'right' => array('甬道', 4)),
            4 => array('down' => array('铁门', 5), 'left' => array('中洞', 3)),
            5 => array('up' => array('甬道', 4), 'right' => array('甬道', 6)),
            6 => array('left' => array('铁门', 5), 'right' => array('广场', 7)),
            7 => array('up' => array('清点房', 10), 'down' => array('仓库', 9), 'left' => array('甬道', 6)),
            10 => array('down' => array('广场', 7)),
            9 => array('up' => array('广场', 7)),
            12 => array('up' => array('走廊', 13), 'down' => array('中洞', 3)),
            13 => array('down' => array('走廊', 12), 'right' => array('前厅', 14)),
            19 => array('up' => array('中洞', 3), 'down' => array('走廊', 17)),
            17 => array('up' => array('走廊', 19)),
            14 => array('left' => array('走廊', 13), 'right' => array('甬道', 15)),
            15 => array('left' => array('前厅', 14), 'right' => array('后洞大厅', 16)),
            16 => array('up' => array('演武厅', 18), 'left' => array('甬道', 15), 'right' => array('绣房', 21)),
            18 => array('down' => array('后洞大厅', 16)),
            21 => array('left' => array('后洞大厅', 16)),
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) $loc['name'] = $names[$dty];
        if (isset($descr[$dty])) $loc['descr'] = $descr[$dty];
        elseif (isset($names[$dty])) $loc['descr'] = '';
        if (isset($names[$dty]) && $dty !== 0 && empty($noCd[$dty])) {
            $loc['descr'] = ($loc['descr'] === '' ? '' : ($loc['descr'] . "\n")) . '0秒后巡逻小妖将会发起战斗！';
        }
        $loc['desc'] = isset($loc['descr']) ? $loc['descr'] : '';
        if (isset($graph[$dty])) {
            $loc['exits'] = self::namedExits(50, $graph[$dty]);
        } elseif (!isset($names[$dty])) {
            $loc['exits'] = self::namedExits(50, array('up' => array('洞门', 0)));
        }
    }

    public static function lhdFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '山门(危)', 1 => '石梯(危)', 2 => '石梯(危)',
            3 => '洞前大厅(危)', 4 => '走廊(危)', 5 => '警戒大厅(危)',
            27 => '兵营(危)', 32 => '牢房(危)', 26 => '传令台(危)',
            6 => '走廊(危)', 9 => '训练大厅(危)', 10 => '走廊(危)',
            11 => '中洞大厅(危)', 15 => '走廊(危)', 17 => '聚义大厅(危)',
            22 => '后洞(危)', 18 => '后洞(危)',
        );
        $graph = array(
            0 => array('down' => array('石梯', 1)),
            1 => array('up' => array('山门', 0), 'right' => array('石梯', 2)),
            2 => array('down' => array('洞前大厅', 3), 'left' => array('石梯', 1)),
            3 => array('up' => array('石梯', 2), 'right' => array('走廊', 4)),
            4 => array('left' => array('洞前大厅', 3), 'right' => array('警戒大厅', 5)),
            5 => array('up' => array('兵营', 27), 'down' => array('传令台', 26), 'left' => array('走廊', 4), 'right' => array('走廊', 6)),
            27 => array('down' => array('警戒大厅', 5), 'left' => array('牢房', 32)),
            32 => array('right' => array('兵营', 27)),
            26 => array('up' => array('警戒大厅', 5)),
            6 => array('down' => array('走廊', 10), 'left' => array('警戒大厅', 5), 'right' => array('训练大厅', 9)),
            9 => array('left' => array('走廊', 6)),
            10 => array('up' => array('走廊', 6), 'down' => array('中洞大厅', 11)),
            11 => array('up' => array('走廊', 10), 'right' => array('走廊', 15)),
            15 => array('left' => array('中洞大厅', 11), 'right' => array('聚义大厅', 17)),
            17 => array('up' => array('后洞', 22), 'down' => array('后洞', 18), 'left' => array('走廊', 15)),
            22 => array('down' => array('聚义大厅', 17)),
            18 => array('up' => array('聚义大厅', 17)),
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) {
            $loc['name'] = $names[$dty];
            $loc['descr'] = '';
            $loc['desc'] = '';
        }
        if (isset($graph[$dty])) {
            $loc['exits'] = self::namedExits(52, $graph[$dty]);
        } elseif (!isset($names[$dty])) {
            $loc['exits'] = self::namedExits(52, array('up' => array('山门', 0)));
        }
    }

    public static function yldFixLoc(&$loc, $dty)
    {
        $dty = (int)$dty;
        $names = array(
            0 => '山门', 1 => '山洞', 2 => '山洞', 3 => '前牌坊', 4 => '前花园',
            29 => '走廊', 30 => '会客厅', 31 => '雅室', 33 => '碧荷轩',
            34 => '水榭', 35 => '水榭', 36 => '水榭', 38 => '瀑布', 39 => '石亭',
            5 => '回廊', 7 => '校场', 8 => '点将台', 6 => '小校场', 9 => '小校场',
            11 => '冷香亭', 10 => '大池塘', 13 => '中牌坊',
            14 => '百花亭', 25 => '百花园', 15 => '石桥',
            16 => '回廊', 17 => '回廊', 18 => '湖心亭', 19 => '后牌坊',
            20 => '后院', 23 => '花圃', 21 => '月牙门', 22 => '天香居',
        );
        $descr = array(
            0 => '压龙洞内的山门，警卫却不是森严',
            1 => '黑幽幽的山洞',
            2 => '黑幽幽的山洞',
            3 => '一个牌坊广场立于此',
            4 => '种植了很多花花草草',
            5 => '一条回廊过道',
            7 => '一个校场，尽是妖怪的呐喊之声',
            8 => '点将台上一头狐将军正在训练妖怪',
        );
        $graph = array(
            0 => array('right' => array('山洞', 1)),
            1 => array('down' => array('山洞', 2), 'left' => array('山门', 0)),
            2 => array('up' => array('山洞', 1), 'right' => array('前牌坊', 3)),
            3 => array('left' => array('山洞', 2), 'right' => array('前花园', 4)),
            4 => array('up' => array('走廊', 29), 'down' => array('回廊', 5), 'left' => array('前牌坊', 3)),
            29 => array('up' => array('会客厅', 30), 'down' => array('前花园', 4)),
            30 => array('up' => array('雅室', 31), 'down' => array('走廊', 29), 'right' => array('碧荷轩', 33)),
            31 => array('down' => array('会客厅', 30)),
            33 => array('up' => array('水榭', 34), 'left' => array('会客厅', 30)),
            34 => array('down' => array('碧荷轩', 33), 'right' => array('水榭', 35)),
            35 => array('left' => array('水榭', 34), 'right' => array('水榭', 36)),
            36 => array('up' => array('瀑布', 38), 'left' => array('水榭', 35)),
            38 => array('down' => array('水榭', 36), 'right' => array('石亭', 39)),
            39 => array('left' => array('瀑布', 38)),
            5 => array('up' => array('前牌坊', 3), 'down' => array('校场', 7), 'right' => array('冷香亭', 11)),
            7 => array('up' => array('回廊', 5), 'down' => array('点将台', 8), 'left' => array('小校场', 6), 'right' => array('小校场', 9)),
            8 => array('up' => array('校场', 7)),
            6 => array('right' => array('校场', 7)),
            9 => array('left' => array('校场', 7)),
            11 => array('up' => array('大池塘', 10), 'left' => array('回廊', 5), 'right' => array('中牌坊', 13)),
            10 => array('down' => array('冷香亭', 11)),
            13 => array('left' => array('冷香亭', 11), 'right' => array('百花亭', 14)),
            14 => array('down' => array('百花园', 25), 'left' => array('中牌坊', 13), 'right' => array('石桥', 15)),
            25 => array('up' => array('百花亭', 14)),
            15 => array('left' => array('百花亭', 14), 'right' => array('回廊', 16)),
            16 => array('up' => array('回廊', 17), 'left' => array('石桥', 15)),
            17 => array('down' => array('回廊', 16), 'left' => array('湖心亭', 18), 'right' => array('后牌坊', 19)),
            18 => array('right' => array('回廊', 17)),
            19 => array('left' => array('回廊', 17), 'right' => array('后院', 20)),
            20 => array('up' => array('花圃', 23), 'left' => array('后牌坊', 19), 'right' => array('月牙门', 21)),
            23 => array('down' => array('后院', 20)),
            21 => array('left' => array('后院', 20), 'right' => array('天香居', 22)),
            22 => array('left' => array('月牙门', 21)),
        );
        if (!is_array($loc)) $loc = array();
        if (isset($names[$dty])) {
            $loc['name'] = $names[$dty];
            $loc['descr'] = isset($descr[$dty]) ? $descr[$dty] : '';
            $loc['desc'] = $loc['descr'];
        }
        if (isset($graph[$dty])) {
            $loc['exits'] = self::namedExits(51, $graph[$dty]);
        } elseif (!isset($names[$dty])) {
            $loc['exits'] = self::namedExits(51, array('left' => array('山门', 0)));
        }
    }

    public static function catalog()
    {
        static $o = null;
        if ($o !== null) return $o;
        $f = dirname(__FILE__) . '/FubenAlignCatalog.php';
        $o = is_file($f) ? include $f : array();
        if (!is_array($o)) $o = array();
        return $o;
    }

    public static function ywdtBlessed($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        return PlayerDb::get($pid, 'fb_ywdt_bless_day', '') === self::today();
    }

    /** 使用〖演武斗法图〗：官方「你已经获得进入【斗法演武图】的祝福加持，效果保留一天」后失去物品。 */
    public static function grantYwdtBless($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) return false;
        PlayerDb::set($pid, 'fb_ywdt_bless_day', self::today());
        return true;
    }

    /** 祝福状态页原文。 */
    public static function ywdtBlessLine($pid)
    {
        if (!self::ywdtBlessed((int)$pid)) return '';
        return '目前仍在【演武斗法图】祝福，效果维持一天';
    }

    public static function ywdtRooms()
    {
        $E = function ($dty, $name) {
            return array((int)$dty, $name);
        };
        return array(
            0  => array('【演武斗法图】(危)', '注意：进入【剪刀断头台】、【透甲戮杀地】、【离魂蚀骨水】三大场景获得的不良状态，将会在战斗结束后自动恢复', array(
                'up' => $E(1, '阶梯'), 'left' => $E(4, '步道'), 'right' => $E(11, '小道'),
            )),
            1  => array('阶梯', '往上的阶梯', array(
                'up' => $E(2, '祈雨楼台'), 'down' => $E(0, '【演武斗法图】'),
            )),
            2  => array('祈雨楼台', '祁雨的楼台', array(
                'up' => $E(3, '【剪刀断头台】'), 'down' => $E(1, '阶梯'), 'left' => $E(18, '山野路'),
            )),
            3  => array('【剪刀断头台】(危)', '', array(
                'down' => $E(2, '祈雨楼台'),
            )),
            4  => array('步道', '安静异常的步道', array(
                'up' => $E(5, '饮酒居'), 'left' => $E(6, '青石路'), 'right' => $E(0, '【演武斗法图】'),
            )),
            5  => array('饮酒居', '居室内尽是酒坛', array(
                'down' => $E(4, '步道'),
            )),
            6  => array('青石路', '一条铺满青石的道路', array(
                'down' => $E(7, '【离魂蚀骨水】'), 'left' => $E(8, '雨榭楼台'), 'right' => $E(4, '步道'),
            )),
            7  => array('【离魂蚀骨水】(危)', '', array(
                'up' => $E(6, '青石路'),
            )),
            8  => array('雨榭楼台', '楼台之处看雨落，估计就是名字的由来', array(
                'left' => $E(9, '山林道'), 'right' => $E(6, '青石路'),
            )),
            9  => array('山林道', '郁郁葱葱的山林，气息充满了元素的欢腾', array(
                'left' => $E(10, '【离魂地穴】'), 'right' => $E(8, '雨榭楼台'),
            )),
            10 => array('【离魂地穴】', '羊力国师在此修成了【元素之身】的境界，玩家击败【元素之身】即可免受【五羊开泰】的负面影响', array(
                'right' => $E(9, '山林道'),
            )),
            11 => array('小道', '一条小道通向远处', array(
                'left' => $E(0, '【演武斗法图】'), 'right' => $E(12, '高空禅台'),
            )),
            12 => array('高空禅台(危)', '高耸的一座禅台', array(
                'up' => $E(13, '修行场'), 'left' => $E(11, '小道'), 'right' => $E(14, '荆棘路'),
            )),
            13 => array('修行场', '修行的道场', array(
                'down' => $E(12, '高空禅台'),
            )),
            14 => array('荆棘路', '路上布满荆棘', array(
                'down' => $E(16, '枯木道'), 'left' => $E(12, '高空禅台'), 'right' => $E(15, '【透甲戮杀地】'),
            )),
            15 => array('【透甲戮杀地】(危)', '', array(
                'left' => $E(14, '荆棘路'),
            )),
            16 => array('枯木道', '浓郁的气息到处充斥着无法防御的攻击', array(
                'up' => $E(14, '荆棘路'), 'right' => $E(17, '【恶灵深谷】'),
            )),
            17 => array('【恶灵深谷】', '鹿力国师在此参透了【束缚之躯】的境界，玩家击败【束缚之躯】即可免受【指鹿为马】的负面影响', array(
                'left' => $E(16, '枯木道'),
            )),
            18 => array('山野路', '通往山野的道路', array(
                'left' => $E(19, '荒野道'), 'right' => $E(2, '祈雨楼台'),
            )),
            19 => array('荒野道', '荒芜人烟的野外，远处传来金属的抨击响声', array(
                'down' => $E(20, '练武场'), 'right' => $E(18, '山野路'),
            )),
            20 => array('练武场', '练武场地', array(
                'up' => $E(19, '荒野道'), 'right' => $E(21, '【无限剑阵】'),
            )),
            // 从练武场右进后，再往上不是回练武场，而是直接落到荒野道
            21 => array('【无限剑阵】', '虎力国师在此练就了【金刚之体】的境界，玩家击败【金刚之体】即可免受【黑虎掏心】的负面影响', array(
                'up' => $E(19, '荒野道'),
            )),
        );
    }

    public static function ywdtFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        if ($dtx === self::YWDT_GARDEN_DTX) {
            $loc['name'] = '花园(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array();
            return;
        }
        $rooms = self::ywdtRooms();
        if (!isset($rooms[$dty])) {
            $dty = 0;
        }
        $row = $rooms[$dty];
        $loc['name'] = $row[0];
        $loc['descr'] = $row[1];
        $loc['desc'] = $row[1];
        $exits = array();
        foreach ($row[2] as $dir => $to) {
            $exits[$dir] = array(
                'name' => $to[1],
                'label' => $to[1],
                'dtx' => self::YWDT_DTX,
                'dty' => (int)$to[0],
            );
        }
        $loc['exits'] = $exits;
    }

    public static function ywdtChestTaken($pid, $who)
    {
        $raw = (string)PlayerDb::get((int)$pid, self::pkey('ywdt', 'chests'), '');
        $parts = $raw === '' ? array() : explode('|', $raw);
        return in_array((string)$who, $parts, true);
    }

    public static function ywdtMarkChest($pid, $who)
    {
        $pid = (int)$pid;
        $who = (string)$who;
        if (self::ywdtChestTaken($pid, $who)) return;
        $raw = (string)PlayerDb::get($pid, self::pkey('ywdt', 'chests'), '');
        $parts = $raw === '' ? array() : explode('|', $raw);
        $parts[] = $who;
        PlayerDb::set($pid, self::pkey('ywdt', 'chests'), implode('|', $parts));
    }

    public static function ywdtPozhenOpen($pid)
    {
        $pid = (int)$pid;
        return self::active($pid, 'ywdt') && !self::claimed($pid, 'ywdt');
    }

    public static function ywdtRenderHub($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $wjid = (int)$wjid;
        if ($dtx === self::YWDT_GARDEN_DTX && $dty === self::YWDT_GARDEN_DTY) {
            echo self::link('【卷集画圣】', 772, 'ywdt_huasheng', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('静虚道长（每日）', 772, 'ywdt_jingxu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo '<font color=blue>右:三清观</font><br/>';
            return;
        }
        if ($dtx !== self::YWDT_DTX) return;
        if ($dty === 0) {
            echo self::link('车迟国斗法（副本激活、传送）', 772, 'ywdt_chechi', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dty === 5) {
            echo self::link('羊力国师', 772, 'ywdt_yang_info', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dty === 13) {
            echo self::link('鹿力国师', 772, 'ywdt_lu_info', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dty === 2) {
            echo self::link('虎力国师', 772, 'ywdt_hu_info', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dty === 9) {
            echo self::link('地稔根(2)', 772, 'ywdt_diren', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($dty === 18) {
            echo self::link('山白芷根(2)', 772, 'ywdt_bai', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if (self::ywdtPozhenOpen($wjid)) {
            if ($dty === 10) {
                echo self::link('击败【元素之身】', 772, 'ywdt_pozhen_yang', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            if ($dty === 21) {
                echo self::link('击败【金刚之体】', 772, 'ywdt_pozhen_hu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            if ($dty === 17) {
                echo self::link('击败【虚无之躯】', 772, 'ywdt_pozhen_lu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
        $chests = array(
            7  => array(self::YWDT_YANG_ID, 'yang', '【羊力国师】的珍宝'),
            15 => array(self::YWDT_LU_ID, 'lu', '【鹿力国师】的异宝'),
            21 => array(),
            3  => array(self::YWDT_HU_ID, 'hu', '【虎力国师】的瑰宝'),
        );
        if (isset($chests[$dty]) && $chests[$dty]) {
            $def = $chests[$dty];
            if (self::bossDone($wjid, 'ywdt', $def[0]) && !self::ywdtChestTaken($wjid, $def[1])) {
                echo self::link($def[2], 772, 'ywdt_chest_' . $def[1], $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
        }
}

    public static function sssxFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        if ($dtx === self::SSSX_HUB_DTX && $dty === self::SSSX_HUB_DTY) {
            $loc['name'] = '【苑亭大宅】';
            $loc['descr'] = '深山野林耸立的大宅，别具一番豪气';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'up' => array('name' => '【正院】', 'label' => '【正院】', 'dtx' => self::SSSX_HUB_DTX, 'dty' => self::SSSX_COURT_DTY),
                'right' => array('name' => '野渡', 'label' => '野渡', 'dtx' => self::SSSX_YEDU_DTX, 'dty' => self::SSSX_YEDU_DTY),
            );
            return;
        }
        if ($dtx === self::SSSX_HUB_DTX && $dty === self::SSSX_COURT_DTY) {
            $loc['name'] = '【正院】';
            $loc['descr'] = '【正院】你要往哪儿走？';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'down' => array('name' => '【苑亭大宅】', 'label' => '【苑亭大宅】', 'dtx' => self::SSSX_HUB_DTX, 'dty' => self::SSSX_HUB_DTY),
            );
            return;
        }
        if ($dtx === self::SSSX_YEDU_DTX && $dty === self::SSSX_YEDU_DTY) {
            $loc['name'] = '野渡(危)';
            $loc['descr'] = '野渡你要往哪儿走？';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array(
                'down' => array('name' => '北城门', 'label' => '北城门', 'dtx' => 25, 'dty' => 12),
                'left' => array('name' => '【苑亭大宅】', 'label' => '【苑亭大宅】', 'dtx' => self::SSSX_HUB_DTX, 'dty' => self::SSSX_HUB_DTY),
                'right' => array('name' => '野路', 'label' => '野路', 'dtx' => 25, 'dty' => 14),
            );
            return;
        }
        $rooms = array(
            0 => array('【琴】', '【琴】你要往哪儿走？', array('up' => array(1, '【画】'))),
            1 => array('【画】', '【画】你要往哪儿走？', array('up' => array(2, '【书】'), 'down' => array(0, '【琴】'))),
            2 => array('【书】', '【书】你要往哪儿走？', array('up' => array(3, '【棋】'), 'down' => array(1, '【画】'))),
            3 => array('【棋】', '【棋】你要往哪儿走？', array('down' => array(2, '【书】'))),
        );
        if ($dtx !== self::SSSX_DTX) return;
        if (!isset($rooms[$dty])) $dty = 0;
        $row = $rooms[$dty];
        $loc['name'] = $row[0];
        $loc['descr'] = $row[1];
        $loc['desc'] = $row[1];
        $exits = array();
        foreach ($row[2] as $dir => $to) {
            $exits[$dir] = array(
                'name' => $to[1],
                'label' => $to[1],
                'dtx' => self::SSSX_DTX,
                'dty' => (int)$to[0],
            );
        }
        $loc['exits'] = $exits;
    }

    public static function sssxBangHtml()
    {
        $rf = __DIR__ . '/RefImg.php';
        if (is_file($rf)) {
            require_once $rf;
            if (class_exists('RefImg', false)) {
                $img = RefImg::th();
                if ($img !== '') return $img;
            }
        }
        return '<font color=black>！</font>';
    }

    public static function sssxRenderHub($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $wjid = (int)$wjid;
        if ($dtx === self::SSSX_HUB_DTX && $dty === self::SSSX_HUB_DTY) {
            echo self::link('彷徨的老妇人（副本激活）', 772, 'sssx_furen', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            return;
        }
        if ($dtx === self::SSSX_HUB_DTX && $dty === self::SSSX_COURT_DTY) {
            echo '<font color=blue>上:【正厅】</font><br/>';
            echo '<font color=blue>右:【过道】</font><br/>';
            return;
        }
        if ($dtx !== self::SSSX_DTX) return;
        if ($dty === 3 && self::allBossDone($wjid, 'sssx')) {
            echo self::link('【返回副本门前】', 772, 'sssx_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
    }

    public static function jddFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        if ($dtx === self::JDD_MOUNTAIN_DTX && $dty === self::JDD_GATE_DTY) {
            $loc['name'] = '【金兜山】(3，4)(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $e = function ($dir, $label, $to) {
                return array('name' => $label, 'label' => $label, 'dtx' => self::JDD_MOUNTAIN_DTX, 'dty' => (int)$to);
            };
            $loc['exits'] = array(
                'left' => $e('left', '左', 2),
                'right' => $e('right', '右', 0),
                'down' => $e('down', '下', 6),
            );
            return;
        }
        $rooms = array(
            0  => array('碎石阵(危)', '', array('down' => array(2, '大厅'), 'right' => array(7, '走廊'))),
            7  => array('走廊(危)', '走廊你要往哪儿走？', array('left' => array(0, '碎石阵'), 'right' => array(8, '岗哨'))),
            8  => array('岗哨(危)', '', array('down' => array(10, '走廊'), 'left' => array(7, '走廊'), 'right' => array(9, '藏宝厅'))),
            9  => array('藏宝厅(危)', '', array(
                'down' => array(array(self::JDD_MOUNTAIN_DTX, self::JDD_GATE_DTY), '【金兜山】'),
                'left' => array(8, '岗哨'),
            )),
            10 => array('走廊', '', array('up' => array(8, '岗哨'), 'down' => array(11, '武器厅'))),
            11 => array('武器厅', '武器厅你要往哪儿走？', array('up' => array(10, '走廊'))),
            2  => array('大厅', '', array('up' => array(0, '碎石阵'), 'down' => array(5, '后厅'), 'left' => array(3, '饮酒厅'))),
            5  => array('后厅', '', array('up' => array(2, '大厅'), 'down' => array(6, '修行场'))),
            6  => array('修行场', '', array('up' => array(5, '后厅'))),
            3  => array('饮酒厅', '', array('down' => array(4, '卧房'), 'right' => array(2, '大厅'))),
            4  => array('卧房(危)', '', array('up' => array(3, '饮酒厅'))),
        );
        if ($dtx !== self::JDD_DTX) return;
        if (!isset($rooms[$dty])) {
            $loc['name'] = isset($loc['name']) ? $loc['name'] : '碎石阵(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array(
                'up' => array('name' => '碎石阵', 'label' => '碎石阵', 'dtx' => self::JDD_DTX, 'dty' => 0),
            );
            return;
        }
        $row = $rooms[$dty];
        $loc['name'] = $row[0];
        $loc['descr'] = $row[1];
        $loc['desc'] = $row[1];
        $exits = array();
        foreach ($row[2] as $dir => $to) {
            $dest = $to[0];
            if (is_array($dest)) {
                $exits[$dir] = array('name' => $to[1], 'label' => $to[1], 'dtx' => (int)$dest[0], 'dty' => (int)$dest[1]);
            } else {
                $exits[$dir] = array('name' => $to[1], 'label' => $to[1], 'dtx' => self::JDD_DTX, 'dty' => (int)$dest);
            }
        }
        $loc['exits'] = $exits;
    }

    public static function jddRenderHub($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $wjid = (int)$wjid;
        if ($dtx === self::JDD_MOUNTAIN_DTX && $dty === self::JDD_GATE_DTY) {
            echo self::link('进入【金兜洞】', 772, 'jdd_enter', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::fubenMarkHtml($wjid, 'jdd');
            echo self::link('激活【金兜洞】(普通)副本', 772, 'jdd', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('独角牛精', 10, self::JDD_NIUJING_ID, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('短尾牛精', 772, 'jdd_duanwei', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('被打的山神（每日）', 772, 'jdd_shanshen', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            echo self::link('[国家挑战副本]', 773, 'nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, '#8B0000') . "<br/>";
            echo '<font color=black>地稔根(2)</font><br/>';
            echo '<font color=black>盐肤木根(2)</font><br/>';
            echo '<font color=blue>上</font><br/>';
            return;
        }
        if ($dtx === self::JDD_DTX && $dty === 0) {
            echo '<font color=blue>女刺客(困难副本激活)</font><br/>';
        }
    }

    public static function bjdXlysPsdFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };

        if ($dtx === 80) {
            $rooms = array(
                0  => array('大门(危)', array('up' => array(80, 1, '门廊'), 'down' => array(55, 0, '翠云山'))),
                1  => array('门廊(危)', array('up' => array(80, 3, '大厅'), 'down' => array(80, 0, '大门'), 'right' => array(80, 2, '马暨'))),
                2  => array('马暨(危)', array('left' => array(80, 1, '门廊'))),
                3  => array('大厅(危)', array('up' => array(80, 9, '练武场'), 'down' => array(80, 1, '门廊'), 'left' => array(80, 5, '长廊'), 'right' => array(80, 4, '议事厅'))),
                4  => array('议事厅(危)', array('left' => array(80, 3, '大厅'))),
                5  => array('长廊(危)', array('up' => array(80, 6, '储藏室'), 'left' => array(80, 7, '厨房'), 'right' => array(80, 3, '大厅'))),
                6  => array('储藏室(危)', array('down' => array(80, 5, '长廊'))),
                7  => array('厨房(危)', array('up' => array(80, 8, '柴房'), 'right' => array(80, 5, '长廊'))),
                8  => array('柴房(危)', array('down' => array(80, 7, '厨房'))),
                9  => array('练武场(危)', array('up' => array(80, 11, '花园'), 'down' => array(80, 3, '大厅'), 'right' => array(80, 10, '练武场'))),
                10 => array('练武场(危)', array('left' => array(80, 9, '练武场'))),
                11 => array('花园(危)', array('up' => array(80, 12, '花亭子'), 'down' => array(80, 9, '练武场'), 'left' => array(80, 13, '闺房'), 'right' => array(80, 14, '书房'))),
                12 => array('花亭子(危)', array('down' => array(80, 11, '花园'))),
                13 => array('闺房(危)', array('right' => array(80, 11, '花园'))),
                14 => array('书房(危)', array('left' => array(80, 11, '花园'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = isset($loc['name']) ? $loc['name'] : '大门(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(80, 0, '大门'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = '';
            $loc['desc'] = '';
            $exits = array();
            foreach ($row[1] as $dir => $to) {
                $exits[$dir] = $e($to[0], $to[1], $to[2]);
            }
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === 55) {
            if ($dty === 0) {
                $loc['name'] = '翠云山(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array();
                return;
            }
            $loc['name'] = isset($loc['name']) ? $loc['name'] : '翠云山(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array('up' => $e(80, 0, '大门'));
            return;
        }

        if ($dtx === 56) {
            $rooms = array(
                0 => array('寺门(危)', '谷虚繁地籁，境寂散天香。青松带雨遮高阁，翠竹留云护讲堂。', array('down' => array(56, 1, '大雄宝殿'))),
                1 => array('大雄宝殿(危)', '霞光缥缈龙宫显，彩色飘飖沙界长。朱栏玉户，画栋雕梁。', array('up' => array(56, 0, '寺门'), 'right' => array(56, 2, '东侧殿'))),
                2 => array('东侧殿(危)', '谈经香满座，语箓月当窗。鸟啼丹树内，鹤饮石泉旁。', array('down' => array(56, 3, '走廊'), 'left' => array(56, 1, '大雄宝殿'))),
                3 => array('走廊(危)', '四围花发琪园秀，三面门开舍卫光。', array('up' => array(56, 2, '东侧殿'), 'left' => array(56, 4, '内殿'))),
                4 => array('内殿(危)', '窗开风细，帘卷烟茫。有僧情散淡，无俗意和昌。', array('up' => array(56, 5, '藏经阁'), 'right' => array(56, 3, '走廊'))),
                5 => array('藏经阁(危)', '红尘不到真仙境，静土招提好道场。', array('down' => array(56, 4, '内殿'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = isset($loc['name']) ? $loc['name'] : '寺门(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(56, 0, '寺门'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = $row[1];
            $loc['desc'] = $row[1];
            $exits = array();
            foreach ($row[2] as $dir => $to) {
                $exits[$dir] = $e($to[0], $to[1], $to[2]);
            }
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === 82) {
            $rooms = array(
                0 => array('洞门(危)', array('left' => array(82, 1, '长廊'))),
                1 => array('长廊(危)', array('down' => array(82, 2, '闺房'), 'left' => array(82, 3, '过道'), 'right' => array(82, 0, '洞门'))),
                2 => array('闺房(危)', array('up' => array(82, 1, '长廊'))),
                3 => array('过道(危)', array('up' => array(82, 4, '卧室'), 'down' => array(82, 5, '后院'), 'left' => array(82, 6, '石室'), 'right' => array(82, 1, '长廊'))),
                4 => array('卧室(危)', array('down' => array(82, 3, '过道'))),
                5 => array('后院(危)', array('up' => array(82, 3, '过道'))),
                6 => array('石室(危)', array('right' => array(82, 3, '过道'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = isset($loc['name']) ? $loc['name'] : '洞门(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(82, 0, '洞门'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = '';
            $loc['desc'] = '';
            $exits = array();
            foreach ($row[1] as $dir => $to) {
                $exits[$dir] = $e($to[0], $to[1], $to[2]);
            }
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === 30 && $dty === 33) {
            $loc['name'] = '小雷音寺';
            $loc['descr'] = '珍楼宝座，上刹名方。';
            $loc['desc'] = $loc['descr'];
            // 官方未点「上:西山」，但这是广场原图通往西山的回路，不能改成只显示
            return;
        }
        if ($dtx === 30 && $dty === 16) {
            $loc['name'] = '黄花观(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            // 官方未点茶室、石桥；出口方向保持广场原图，以免卡死
            return;
        }
    }

    public static function mishanMianshanHukouFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };

        if ($dtx === self::MISHAN_DTX) {
            $rooms = array(
                0 => array('米山(危)', '无数大米堆积而成的一座大山~', array('up' => array(115, 1, '过道'), 'down' => array(62, 2, '北门'))),
                1 => array('过道(危)', '一条到处都是米的过道', array('down' => array(115, 0, '米山'), 'left' => array(115, 2, '米之山坡'))),
                2 => array('米之山坡(危)', '一条到处都是米的山坡', array('up' => array(115, 3, '过道'), 'right' => array(115, 1, '过道'))),
                3 => array('过道(危)', '一条到处都是米的过道', array('up' => array(115, 4, '米之低谷'), 'down' => array(115, 2, '米之山坡'))),
                4 => array('米之低谷(危)', '一条到处都是米的过道', array('down' => array(115, 3, '过道'), 'right' => array(115, 5, '过道'))),
                5 => array('过道', '一条到处都是米的过道', array('left' => array(115, 4, '米之低谷'), 'right' => array(115, 6, '米之平原'))),
                6 => array('米之平原(危)', '一条到处都是米的平原', array('down' => array(115, 7, '过道'), 'left' => array(115, 5, '过道'))),
                7 => array('过道(危)', '一条到处都是米的过道', array('up' => array(115, 6, '米之平原'), 'left' => array(115, 8, '米山之心'))),
                8 => array('米山之心(危)', '一条到处都是米的米山之心', array('right' => array(115, 7, '过道'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = '米山(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(115, 0, '米山'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = $row[1];
            $loc['desc'] = $row[1];
            $exits = array();
            foreach ($row[2] as $dir => $to) $exits[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === self::MIANSHAN_DTX) {
            $rooms = array(
                0 => array('面山(危)', '前面就是一座巨大面山~', array('up' => array(116, 1, '过道'), 'down' => array(62, 14, '西门'))),
                1 => array('过道(危)', '一条到处都是面的过道', array('down' => array(116, 0, '面山'), 'right' => array(116, 2, '面之山坡'))),
                2 => array('面之山坡(危)', '一条到处都是面的山坡', array('up' => array(116, 3, '过道'), 'left' => array(116, 1, '过道'))),
                3 => array('过道(危)', '一条到处都是面的过道', array('up' => array(116, 4, '面之低谷'), 'down' => array(116, 2, '面之山坡'))),
                4 => array('面之低谷(危)', '一条到处都是面的低谷', array('down' => array(116, 3, '过道'), 'left' => array(116, 5, '过道'))),
                5 => array('过道(危)', '一条到处都是面的过道', array('left' => array(116, 6, '面之平原'), 'right' => array(116, 4, '面之低谷'))),
                6 => array('面之平原(危)', '一条到处都是面的平原，一眼望去都白茫茫的一片', array('down' => array(116, 7, '过道'), 'right' => array(116, 5, '过道'))),
                7 => array('过道(危)', '一条到处都是面的过道', array('up' => array(116, 6, '面之平原'), 'right' => array(116, 8, '面山之心'))),
                8 => array('面山之心(危)', '这里就是这座巨大面山的中心', array('left' => array(116, 7, '过道'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = '面山(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(116, 0, '面山'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = $row[1];
            $loc['desc'] = $row[1];
            $exits = array();
            foreach ($row[2] as $dir => $to) $exits[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === self::HUKOU_DTX) {
            $rooms = array(
                0 => array('洞口(危)', '周围山绕翠，一脉气连城。峭壁扳青蔓，高崖挂紫荆。鸟声深树匝，花影洞门迎。不亚桃源洞，堪宜避世情。', array('up' => array(117, 1, '甬道'), 'down' => array(self::BAOTOU_DTX, self::gridWide(3, 4), '豹头山'))),
                1 => array('甬道(危)', '', array('up' => array(117, 2, '前室'), 'down' => array(117, 0, '洞口'))),
                2 => array('前室(危)', '', array('up' => array(117, 3, '甬道'), 'down' => array(117, 1, '甬道'), 'right' => array(117, 4, '巡逻厅'))),
                3 => array('甬道(危)', '', array('up' => array(117, 6, '大后室'), 'down' => array(117, 2, '前室'), 'left' => array(117, 5, '兵器房'))),
                4 => array('巡逻厅(危)', '巡逻厅你要往哪儿走？', array('left' => array(117, 2, '前室'))),
                5 => array('兵器房(危)', '兵器房你要往哪儿走？', array('right' => array(117, 3, '甬道'))),
                6 => array('大后室(危)', '大后室你要往哪儿走？', array('down' => array(117, 3, '甬道'))),
            );
            if (!isset($rooms[$dty])) {
                $loc['name'] = '洞口(危)';
                $loc['descr'] = '';
                $loc['desc'] = '';
                $loc['exits'] = array('up' => $e(117, 0, '洞口'));
                return;
            }
            $row = $rooms[$dty];
            $loc['name'] = $row[0];
            $loc['descr'] = $row[1];
            $loc['desc'] = $row[1];
            $exits = array();
            foreach ($row[2] as $dir => $to) $exits[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $exits;
            return;
        }

        if ($dtx === self::BAOTOU_DTX) {
            $loc['name'] = '豹头山(3，4)(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array();
            return;
        }

        if ($dtx === 62 && $dty === 2) {
            $loc['name'] = '北门';
            $loc['descr'] = '北门你要往哪儿走？';
            $loc['desc'] = $loc['descr'];
            if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();
            if (!isset($loc['exits']['down'])) {
                $loc['exits']['down'] = $e(62, 1, '北街');
            }
            return;
        }
        if ($dtx === 62 && $dty === 14) {
            $loc['name'] = '西门';
            $loc['descr'] = '西门你要往哪儿走？';
            $loc['desc'] = $loc['descr'];
            if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();
            if (!isset($loc['exits']['right'])) {
                $loc['exits']['right'] = $e(62, 13, '西街');
            }
            return;
        }
    }

    public static function xygXrgXydJmgFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };
        $apply = function ($name, $descr, $exits) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = $descr;
            $loc['desc'] = $descr;
            $out = array();
            foreach ($exits as $dir => $to) $out[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $out;
        };
        $fb = function ($name, $toDtx, $toDty, $toName) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array('up' => $e($toDtx, $toDty, $toName));
        };

        if ($dtx === self::XYG_DTX) {
            $rooms = array(
                0 => array('宫门(危)', '常年被冰雪封印的宫殿雪玉宫，传闻其受到强大的诅咒宫主及其护卫隐忍于此，妄图借助神秘力量再起。', array('up' => array(119, 1, '大道'), 'down' => array(43, 31, '冰风谷'))),
                1 => array('大道(危)', '到处都是积雪。', array('up' => array(119, 4, '中殿'), 'down' => array(119, 0, '宫门'), 'left' => array(119, 3, '西侧殿'), 'right' => array(119, 2, '东侧殿'))),
                2 => array('东侧殿(危)', '殿内站这一个强壮的童子。', array('left' => array(119, 1, '大道'))),
                3 => array('西侧殿(危)', '殿内站着一个瘦小的童子。', array('right' => array(119, 1, '大道'))),
                4 => array('中殿(危)', '黑黢黢的殿内，都看不清人影。', array('up' => array(119, 5, '大雪山'), 'down' => array(119, 1, '大道'))),
                5 => array('大雪山(危)', '一座巨大的雪山，山顶有一座冰雪建成的宫殿。', array('up' => array(119, 6, '雪玉宫'), 'down' => array(119, 4, '中殿'), 'left' => array(119, 7, '护法神殿'), 'right' => array(119, 8, '护法神殿'))),
                6 => array('雪玉宫(危)', '常年被冰雪封印的宫殿雪玉宫，传闻其受到强大的诅咒宫主及其护卫隐忍于此，妄图借助神秘力量再起。', array('down' => array(119, 5, '大雪山'))),
                7 => array('护法神殿(危)', '护法神殿你要往哪儿走？', array('left' => array(119, 5, '大雪山'))),
                8 => array('护法神殿(危)', '护法神殿你要往哪儿走？', array('right' => array(119, 5, '大雪山'))),
            );
            if (!isset($rooms[$dty])) { $fb('宫门(危)', 119, 0, '宫门'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::XRG_DTX) {
            $rooms = array(
                0 => array('雪人洞穴(危)', '寒冷的洞穴。', array('up' => array(43, 31, '冰风谷'), 'down' => array(120, 1, '通道'))),
                1 => array('通道(危)', '通道你要往哪儿走？', array('up' => array(120, 0, '雪人洞穴'), 'down' => array(120, 2, '冰之洞厅'))),
                2 => array('冰之洞厅(危)', '', array('up' => array(120, 1, '通道'), 'down' => array(120, 5, '甬道'), 'left' => array(120, 4, '西洞穴'), 'right' => array(120, 3, '东洞穴'))),
                3 => array('东洞穴(危)', '东洞穴你要往哪儿走？', array('left' => array(120, 2, '冰之洞厅'))),
                4 => array('西洞穴(危)', '西洞穴你要往哪儿走？', array('right' => array(120, 2, '冰之洞厅'))),
                5 => array('甬道(危)', '甬道你要往哪儿走？', array('up' => array(120, 2, '冰之洞厅'), 'down' => array(120, 6, '洞穴深处'))),
                6 => array('洞穴深处(危)', '这里就是雪人洞穴的深处。', array('up' => array(120, 5, '甬道'), 'down' => array(120, 7, '洞穴深渊'))),
                7 => array('洞穴深渊(危)', '巨大的洞穴。中间站立着一个巨大的雪人。', array('up' => array(120, 6, '洞穴深处'))),
            );
            if (!isset($rooms[$dty])) { $fb('雪人洞穴(危)', 120, 0, '雪人洞穴'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::XYD_DTX) {
            $rooms = array(
                0 => array('石门(危)', '两扇石门，半开半掩。门旁立有石碣，上有六字，却是青龙山玄英洞。', array('left' => array(121, 1, '石屋'), 'right' => array(121, 3, '前洞大厅'))),
                1 => array('石屋(危)', '石屋你要往哪儿走？', array('up' => array(121, 2, '山崖'), 'right' => array(121, 0, '石门'))),
                2 => array('山崖(危)', '山崖你要往哪儿走？', array('down' => array(121, 1, '石屋'))),
                3 => array('前洞大厅(危)', '', array('up' => array(121, 4, '装备室'), 'down' => array(121, 5, '粮草室'), 'left' => array(121, 0, '石门'), 'right' => array(121, 6, '内门'))),
                4 => array('装备室(危)', '', array('down' => array(121, 3, '前洞大厅'))),
                5 => array('粮草室(危)', '', array('up' => array(121, 3, '前洞大厅'))),
                6 => array('内门(危)', '', array('left' => array(121, 3, '前洞大厅'), 'right' => array(121, 7, '聚义大厅'))),
                7 => array('聚义大厅(危)', '', array('up' => array(121, 8, '寒室'), 'down' => array(121, 9, '暑室'), 'left' => array(121, 6, '内门'), 'right' => array(121, 10, '尘室'))),
                8 => array('寒室(危)', '', array('down' => array(121, 7, '聚义大厅'))),
                9 => array('暑室(危)', '', array('up' => array(121, 7, '聚义大厅'))),
                10 => array('尘室(危)', '', array('left' => array(121, 7, '聚义大厅'))),
            );
            if (!isset($rooms[$dty])) { $fb('石门(危)', 121, 0, '石门'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::QLS_DTX) {
            $cells = array(
                self::gridWide(3, 4) => array('青龙山(3，4)(危)', '金平府（0，2） 山崖（5，5） 竹节山（5，0）', array('up' => array(self::QLS_DTX, self::gridWide(3, 5), '青龙山'))),
                self::gridWide(3, 5) => array('青龙山(3，5)(危)', '金平府（0，2） 山崖（5，5） 竹节山（5，0）', array('down' => array(self::QLS_DTX, self::gridWide(3, 4), '青龙山'), 'right' => array(self::QLS_DTX, self::gridWide(4, 5), '青龙山'))),
                self::gridWide(4, 5) => array('青龙山(4，5)(危)', '金平府（0，2） 山崖（5，5） 竹节山（5，0）', array('left' => array(self::QLS_DTX, self::gridWide(3, 5), '青龙山'), 'right' => array(self::QLS_DTX, self::gridWide(5, 5), '青龙山'))),
                self::gridWide(5, 5) => array('青龙山(5，5)(危)', '金平府（0，2） 山崖（5，5） 竹节山（5，0）', array('left' => array(self::QLS_DTX, self::gridWide(4, 5), '青龙山'))),
            );
            if (!isset($cells[$dty])) { $fb('青龙山(3，4)(危)', self::QLS_DTX, self::gridWide(3, 4), '青龙山'); return; }
            $r = $cells[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::JMG_DTX) {
            $rooms = array(
                0 => array('鸡鸣关', '鸡鸣关你要往哪儿走？', array('up' => array(123, 13, '山门'), 'down' => array(123, 1, '关口'), 'left' => array(123, 12, '隘口'))),
                1 => array('关口(危)', '', array('up' => array(123, 0, '鸡鸣关'), 'left' => array(123, 11, '西关道'), 'right' => array(123, 2, '东关道'))),
                2 => array('东关道(危)', '', array('down' => array(123, 3, '通道'), 'left' => array(123, 1, '关口'))),
                3 => array('通道(危)', '', array('up' => array(123, 2, '东关道'), 'down' => array(123, 5, '通道'), 'right' => array(123, 4, '高台'))),
                4 => array('高台(危)', '', array('left' => array(123, 3, '通道'))),
                5 => array('通道(危)', '', array('up' => array(123, 3, '通道'), 'left' => array(123, 6, '关凹'))),
                6 => array('关凹(危)', '', array('down' => array(123, 7, '点将台'), 'left' => array(123, 8, '通道'), 'right' => array(123, 5, '通道'))),
                7 => array('点将台(危)', '', array('up' => array(123, 6, '关凹'))),
                8 => array('通道(危)', '', array('up' => array(123, 9, '通道'), 'right' => array(123, 6, '关凹'))),
                9 => array('通道(危)', '', array('up' => array(123, 11, '西关道'), 'down' => array(123, 8, '通道'), 'left' => array(123, 10, '高台'))),
                10 => array('高台(危)', '', array('right' => array(123, 9, '通道'))),
                11 => array('西关道(危)', '', array('down' => array(123, 9, '通道'), 'right' => array(123, 1, '关口'))),
                12 => array('隘口(危)', '隘口你要往哪儿走？', array('right' => array(123, 0, '鸡鸣关'))),
                13 => array('山门(危)', '门下两廊有许多骡马车担的行商', array('down' => array(123, 0, '鸡鸣关'))),
            );
            if (!isset($rooms[$dty])) { $fb('鸡鸣关', 123, 0, '鸡鸣关'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::BZS_DTX) {
            $loc['name'] = '百足山(0，6)(危)';
            $loc['descr'] = '几个蜈蚣精，常在路下伤人。' . "\n" . '金平府（7，1） 鸡鸣关（0，6）';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array();
            return;
        }

        if ($dtx === self::BFG_DTX && $dty === self::BFG_LEAVE_DTY) {
            $loc['name'] = '冰风谷(3，4)(危)';
            if (!isset($loc['exits']) || !is_array($loc['exits'])) $loc['exits'] = array();
            // 保留活站已有四向出口，不改其它冰风谷格子，避免动到冰晶塔
            return;
        }
    }

    public static function lyBellCount($pid)
    {
        return (int)PlayerDb::get((int)$pid, 'fb_ly_bell', '0');
    }

    public static function lyRingBell($pid)
    {
        $n = self::lyBellCount($pid);
        if ($n >= 3) return false;
        PlayerDb::set((int)$pid, 'fb_ly_bell', (string)($n + 1));
        return true;
    }

    public static function qfdJingAt($pid)
    {
        return (int)PlayerDb::get((int)$pid, 'fb_qfd_jing_at', '0');
    }

    public static function qfdWangfoVisible($pid)
    {
        $pid = (int)$pid;
        if (self::bossDone($pid, 'qfd_h', self::QFD_WANGFO_ID)) return false;
        $at = self::qfdJingAt($pid);
        if ($at <= 0) return false;
        $now = time();
        return ($now >= $at + 60) && ($now < $at + 120);
    }

    public static function slxLshjLyQfdFixLoc(&$loc, $dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };
        $apply = function ($name, $descr, $exits) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = $descr;
            $loc['desc'] = $descr;
            $out = array();
            foreach ($exits as $dir => $to) $out[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $out;
        };
        $fb = function ($name, $toDtx, $toDty, $toName) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array('up' => $e($toDtx, $toDty, $toName));
        };

        if ($dtx === self::SLX_DTX) {
            $rooms = array(
                0 => array('三连穴(危)', '三连穴你要往哪儿走？', array('right' => array(125, 1, '前殿'))),
                1 => array('前殿(危)', '', array('up' => array(125, 2, '甬道'), 'down' => array(125, 6, '甬道'), 'left' => array(125, 0, '三连穴'), 'right' => array(125, 7, '正殿'))),
                2 => array('甬道(危)', '', array('up' => array(125, 3, '北厅'), 'down' => array(125, 1, '前殿'))),
                3 => array('北厅(危)', '', array('up' => array(125, 4, '甬道'), 'down' => array(125, 2, '甬道'), 'right' => array(125, 13, '洞穴'))),
                4 => array('甬道(危)', '', array('up' => array(125, 5, '南厅'), 'down' => array(125, 3, '北厅'))),
                5 => array('南厅(危)', '', array('up' => array(125, 6, '甬道'), 'down' => array(125, 4, '甬道'), 'right' => array(125, 15, '洞穴'))),
                6 => array('甬道(危)', '', array('up' => array(125, 1, '前殿'), 'down' => array(125, 5, '南厅'))),
                7 => array('正殿(危)', '', array('up' => array(125, 8, '警戒厅'), 'down' => array(125, 9, '寝宫'), 'left' => array(125, 1, '前殿'), 'right' => array(125, 11, '内室'))),
                8 => array('警戒厅(危)', '', array('down' => array(125, 7, '正殿'))),
                9 => array('寝宫(危)', '', array('up' => array(125, 7, '正殿'), 'right' => array(125, 10, '宝库'))),
                10 => array('宝库(危)', '', array('left' => array(125, 9, '寝宫'))),
                11 => array('内室(危)', '', array('up' => array(125, 12, '石牢'), 'left' => array(125, 7, '正殿'))),
                12 => array('石牢(危)', '', array('down' => array(125, 11, '内室'))),
                13 => array('洞穴(危)', '', array('left' => array(125, 3, '北厅'), 'right' => array(125, 14, '洞穴深处'))),
                14 => array('洞穴深处(危)', '', array('left' => array(125, 13, '洞穴'))),
                15 => array('洞穴(危)', '', array('left' => array(125, 5, '南厅'), 'right' => array(125, 16, '洞穴深处'))),
                16 => array('洞穴深处(危)', '', array('left' => array(125, 15, '洞穴'))),
            );
            if (!isset($rooms[$dty])) { $fb('三连穴(危)', 125, 0, '三连穴'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::MYS_DTX) {
            $loc['name'] = '毛颖山(8，10)(危)';
            $loc['descr'] = '天竺国（3，7） 三连穴（6，1）';
            $loc['desc'] = $loc['descr'];
            $loc['exits'] = array();
            return;
        }

        if ($dtx === self::LSHJ_DTX) {
            $rooms = array(
                0 => array('灵山幻境(危)', '充满了虚幻。一不小心就可能走入邪路。', array('up' => array(127, 1, '邪佛殿'), 'down' => array(128, self::gridWide(8, 10), '灵山'), 'left' => array(127, 5, '西侧殿'), 'right' => array(127, 6, '东侧殿'))),
                1 => array('邪佛殿(危)', '', array('up' => array(127, 2, '至高殿'), 'down' => array(127, 0, '灵山幻境'), 'left' => array(127, 3, '【冰晶殿】'), 'right' => array(127, 4, '【玄武殿】'))),
                2 => array('至高殿(危)', '', array('down' => array(127, 1, '邪佛殿'))),
                3 => array('【冰晶殿】', '', array('right' => array(127, 1, '邪佛殿'))),
                4 => array('【玄武殿】(危)', '', array('left' => array(127, 1, '邪佛殿'))),
                5 => array('西侧殿', '', array('right' => array(127, 0, '灵山幻境'))),
                6 => array('东侧殿(危)', '', array('left' => array(127, 0, '灵山幻境'))),
            );
            if (!isset($rooms[$dty])) { $fb('灵山幻境(危)', 127, 0, '灵山幻境'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::LS_DTX) {
            $loc['name'] = '灵山(8，10)(危)';
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array();
            return;
        }

        if ($dtx === self::LY_DTX) {
            $rooms = array(
                0 => array('龙渊(危)', '龙渊你要往哪儿走？', array('left' => array(129, 1, '后崖'), 'right' => array(129, 2, '神龙大厅'))),
                1 => array('后崖(危)', '后崖你要往哪儿走？', array('right' => array(129, 0, '龙渊'))),
                2 => array('神龙大厅(危)', '', array('up' => array(129, 3, '冰灵窟'), 'down' => array(129, 4, '火灵窟'), 'left' => array(129, 0, '龙渊'), 'right' => array(129, 5, '甬道'))),
                3 => array('冰灵窟', '冰灵窟你要往哪儿走？', array('down' => array(129, 2, '神龙大厅'))),
                4 => array('火灵窟(危)', '火灵窟你要往哪儿走？', array('up' => array(129, 2, '神龙大厅'))),
                5 => array('甬道(危)', '', array('left' => array(129, 2, '神龙大厅'), 'right' => array(129, 6, '密厅'))),
                6 => array('密厅(危)', '', array('up' => array(129, 7, '雷灵窟'), 'down' => array(129, 8, '宝灵窟'), 'left' => array(129, 5, '甬道'))),
                7 => array('雷灵窟(危)', '雷灵窟你要往哪儿走？', array('down' => array(129, 6, '密厅'))),
                8 => array('宝灵窟(危)', '宝灵窟你要往哪儿走？', array('up' => array(129, 6, '密厅'))),
            );
            if (!isset($rooms[$dty])) { $fb('龙渊(危)', 129, 0, '龙渊'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::QFD_DTX) {
            $rooms = array(
                0 => array('千佛殿(危)', '千佛殿你要往哪儿走？', array('left' => array(130, 1, '大雄宝殿'), 'right' => array(130, 5, '佛道'))),
                1 => array('大雄宝殿(危)', '如来佛祖端坐正中。八菩萨、四金刚、五百阿罗、三千揭谛、十一大曜、十八伽蓝，两行排列。', array('down' => array(130, 2, '圣莲广场'), 'left' => array(130, 3, '珍楼宝阁'), 'right' => array(130, 0, '千佛殿'))),
                2 => array('圣莲广场(危)', '圣莲广场你要往哪儿走？', array('up' => array(130, 1, '大雄宝殿'))),
                3 => array('珍楼宝阁(危)', '珍楼宝阁你要往哪儿走？', array('up' => array(130, 4, '燃灯宝阁'), 'right' => array(130, 1, '大雄宝殿'))),
                4 => array('燃灯宝阁(危)', '燃灯宝阁你要往哪儿走？', array('down' => array(130, 3, '珍楼宝阁'))),
                5 => array('佛道(危)', '', array('up' => array(130, 6, '北诵经堂'), 'down' => array(130, 7, '南诵经堂'), 'left' => array(130, 0, '千佛殿'), 'right' => array(130, 8, '千僧堂'))),
                6 => array('北诵经堂(危)', '北诵经堂你要往哪儿走？', array('down' => array(130, 5, '佛道'))),
                7 => array('南诵经堂(危)', '南诵经堂你要往哪儿走？', array('up' => array(130, 5, '佛道'))),
                8 => array('千僧堂(危)', '', array('left' => array(130, 5, '佛道'), 'right' => array(130, 9, '辩经堂'))),
                9 => array('辩经堂(危)', '', array('up' => array(130, 10, '北佛堂'), 'down' => array(130, 11, '南佛堂'), 'left' => array(130, 8, '千僧堂'), 'right' => array(130, 12, '大辩经堂'))),
                10 => array('北佛堂(危)', '北佛堂你要往哪儿走？', array('down' => array(130, 9, '辩经堂'))),
                11 => array('南佛堂(危)', '南佛堂你要往哪儿走？', array('up' => array(130, 9, '辩经堂'))),
                12 => array('大辩经堂', '大辩经堂你要往哪儿走？', array('down' => array(130, 13, '藏经阁'), 'left' => array(130, 9, '辩经堂'), 'right' => array(130, 14, '力王殿'))),
                13 => array('藏经阁(危)', '藏经阁你要往哪儿走？', array('up' => array(130, 12, '大辩经堂'))),
                14 => array('力王殿', '力王殿你要往哪儿走？', array('left' => array(130, 12, '大辩经堂'))),
            );
            if (!isset($rooms[$dty])) { $fb('千佛殿(危)', 130, 0, '千佛殿'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }
    }


    public static function cbdBoatCells()
    {
        $out = array();
        foreach (array(
            array(1, 3), array(2, 2), array(2, 3), array(2, 4), array(2, 5),
            array(3, 1), array(3, 2), array(3, 3), array(3, 4), array(3, 5),
            array(4, 2), array(4, 3), array(4, 4), array(4, 5), array(5, 3),
        ) as $xy) {
            $out[] = self::gridWide($xy[0], $xy[1]);
        }
        return $out;
    }

    public static function cbdDulingDty($pid, $id)
    {
        $pid = (int)$pid;
        $key = self::pkey($id, 'tile');
        $v = (int)PlayerDb::get($pid, $key, '0');
        $cells = self::cbdBoatCells();
        if (!in_array($v, $cells, true)) {
            $v = $cells[array_rand($cells)];
            PlayerDb::set($pid, $key, (string)$v);
        }
        return $v;
    }

    public static function lingzhiSync($pid)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_lingzhi_day', '') !== self::today()) {
            PlayerDb::set($pid, 'fb_lingzhi_day', self::today());
            PlayerDb::set($pid, 'fb_lingzhi_n', '0');
            PlayerDb::set($pid, 'fb_lingzhi_rooms', '');
        }
    }

    public static function lingzhiHtml($pid, $room, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $pid = (int)$pid;
        self::lingzhiSync($pid);
        $n = (int)PlayerDb::get($pid, 'fb_lingzhi_n', '0');
        $rooms = PlayerDb::get($pid, 'fb_lingzhi_rooms', '');
        $have = ($rooms === '') ? array() : explode('|', $rooms);
        if ($n >= 10 || in_array($room, $have, true)) return '';
        $out = self::link('【紫色灵芝】', 772, 'lingzhi_' . $room, $pid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        return $out;
    }

    public static function lingzhiPick($pid, $room)
    {
        $pid = (int)$pid;
        self::lingzhiSync($pid);
        $n = (int)PlayerDb::get($pid, 'fb_lingzhi_n', '0');
        $rooms = PlayerDb::get($pid, 'fb_lingzhi_rooms', '');
        $have = ($rooms === '') ? array() : explode('|', $rooms);
        if ($n >= 10 || in_array($room, $have, true)) return 0;
        $n++;
        $have[] = $room;
        PlayerDb::set($pid, 'fb_lingzhi_n', (string)$n);
        PlayerDb::set($pid, 'fb_lingzhi_rooms', implode('|', $have));
        if (self::giveNamed($pid, '【紫色灵芝】', 1, 'fuben', 'lingzhi')) {
            return $n;
        }
        return 0;
    }

    public static function cbdPlzzSmgdYlgcFixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };
        $apply = function ($name, $descr, $exits) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = $descr;
            $loc['desc'] = $descr;
            $out = array();
            foreach ($exits as $dir => $to) $out[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $out;
        };
        $fb = function ($name, $toDtx, $toDty, $toName) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = '';
            $loc['desc'] = '';
            $loc['exits'] = array('up' => $e($toDtx, $toDty, $toName));
        };

        if ($dtx === self::CBD_DTX) {
            if ($dty === 0) {
                $apply('慈悲渡(危)', '慈悲渡你要往哪儿走？', array(
                    'left' => array(131, 1, '达善路'),
                    'right' => array(131, 2, '滚浪飞流'),
                ));
                return;
            }
            if ($dty === 1) {
                $apply('达善路', '一条笔直的大道，两侧绿树成荫，微风吹过带来阵阵清香。', array(
                    'right' => array(131, 0, '慈悲渡'),
                ));
                return;
            }
            $浪 = array(
                2 => array('滚浪飞流(危)', '此水这般宽阔，这般汹涌。', array('down' => array(131, 3, '滚浪飞流'), 'left' => array(131, 0, '慈悲渡'))),
                3 => array('滚浪飞流(危)', '', array('up' => array(131, 2, '滚浪飞流'), 'left' => array(131, 4, '滚浪飞流'))),
                4 => array('滚浪飞流(危)', '', array('left' => array(131, 5, '滚浪飞流'), 'right' => array(131, 3, '滚浪飞流'))),
                5 => array('滚浪飞流(危)', '滚浪飞流你要往哪儿走？', array('right' => array(131, 4, '滚浪飞流'))),
            );
            if (isset($浪[$dty])) {
                $r = $浪[$dty]; $apply($r[0], $r[1], $r[2]); return;
            }
            $xy = self::gridWideXY($dty);
            $x = $xy[0]; $y = $xy[1];
            $cells = self::cbdBoatCells();
            if (!in_array($dty, $cells, true)) {
                $fb('【慈悲渡】(3，3)(危)', 131, self::gridWide(3, 3), '【慈悲渡】');
                return;
            }
            $ex = array();
            $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
            $no = array();
            if (($x === 2 || $x === 3 || $x === 4) && $y === 5) $no[] = 'up';
            if ($x === 5 && $y === 3) $no[] = 'right';
            foreach ($delta as $dir => $d) {
                if (in_array($dir, $no, true)) continue;
                $nd = self::gridWide($x + $d[0], $y + $d[1]);
                if (in_array($nd, $cells, true)) $ex[$dir] = array(131, $nd, '【慈悲渡】');
            }
            $apply('【慈悲渡】(' . $x . '，' . $y . ')(危)', '渡船（' . $x . '，' . $y . '）' . "\n" . '漫天的河水，一不小心就会粉身碎骨~', $ex);
            return;
        }

        if ($dtx === self::RSH_DTX) {
            $cells = array(
                self::gridWide(6, 0) => array(6, 0),
                self::gridWide(6, 1) => array(6, 1),
                self::gridWide(5, 0) => array(5, 0),
                self::gridWide(4, 0) => array(4, 0),
                self::gridWide(3, 0) => array(3, 0),
                self::gridWide(3, 1) => array(3, 1),
                self::gridWide(3, 2) => array(3, 2),
            );
            if (!isset($cells[$dty])) {
                $fb('【弱水河】(6，0)(危)', 132, self::gridWide(6, 0), '【弱水河】');
                return;
            }
            $x = $cells[$dty][0]; $y = $cells[$dty][1];
            $ex = array();
            $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
            foreach ($delta as $dir => $d) {
                $nd = self::gridWide($x + $d[0], $y + $d[1]);
                if (isset($cells[$nd])) $ex[$dir] = array(132, $nd, '【弱水河】');
            }
            $descr = '';
            if ($dty === self::gridWide(6, 0)) {
                $descr = '天河之水，鸿毛不浮，飞鸟难过。。' . "\n" . '不周山遗迹（0，2），【因果岛】（6，0）';
            }
            $apply('【弱水河】(' . $x . '，' . $y . ')(危)', $descr, $ex);
            return;
        }

        if ($dtx === self::PLZZ_DTX) {
            $same = '断裂的巨型脊椎化石交错成径，髓腔内漂浮幽绿磷火。';
            $rooms = array(
                0 => array('盘龙镇柱·衔烛之渊(危)', '不周山倒塌后，盘古脊柱所化的盘龙镇柱沉入地渊，衔烛之龙以残存神力维系时空平衡，却被混沌之气侵蚀', array('up' => array(134, 0, '湿山秘境'), 'left' => array(133, 1, '龙椎骨道'), 'right' => array(133, 4, '龙椎骨道'))),
                1 => array('龙椎骨道(危)', $same, array('down' => array(133, 2, '龙椎骨道'), 'right' => array(133, 0, '盘龙镇柱·衔烛之渊'))),
                2 => array('龙椎骨道(危)', $same, array('up' => array(133, 1, '龙椎骨道'), 'down' => array(133, 3, '龙椎骨道'))),
                3 => array('龙椎骨道', $same, array('up' => array(133, 2, '龙椎骨道'), 'right' => array(133, 7, '蚀髓血池'))),
                4 => array('龙椎骨道(危)', $same, array('down' => array(133, 5, '龙椎骨道'), 'left' => array(133, 0, '盘龙镇柱·衔烛之渊'))),
                5 => array('龙椎骨道', $same, array('up' => array(133, 4, '龙椎骨道'), 'down' => array(133, 6, '龙椎骨道'))),
                6 => array('龙椎骨道(危)', $same, array('up' => array(133, 5, '龙椎骨道'), 'left' => array(133, 7, '蚀髓血池'))),
                7 => array('蚀髓血池(危)', '脊椎裂隙渗出的神血淤积成潭，潭底沉浮龙鳞残片', array('down' => array(133, 8, '磷火浮桥'), 'left' => array(133, 3, '龙椎骨道'), 'right' => array(133, 6, '龙椎骨道'))),
                8 => array('磷火浮桥(危)', '满是火焰的桥。', array('up' => array(133, 7, '蚀髓血池'), 'down' => array(133, 9, '衔烛龙庭'))),
                9 => array('衔烛龙庭(危)', '丈龙骸盘绕祭坛，龙首衔烛火将熄未熄，绿光笼罩全域', array('up' => array(133, 8, '磷火浮桥'))),
            );
            if (!isset($rooms[$dty])) { $fb('盘龙镇柱·衔烛之渊(危)', 133, 0, '盘龙镇柱·衔烛之渊'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::SSSJ_DTX) {
            $apply('湿山秘境(危)', '藤蔓迷宫', array(
                'down' => array(133, 0, '盘龙镇柱·衔烛之渊'),
            ));
            return;
        }

        if ($dtx === self::GSW_DTX) {
            $cells = array(
                self::gridWide(3, 2) => array(3, 2),
                self::gridWide(2, 2) => array(2, 2),
                self::gridWide(2, 1) => array(2, 1),
                self::gridWide(1, 1) => array(1, 1),
                self::gridWide(0, 0) => array(0, 0),
                self::gridWide(0, 1) => array(0, 1),
                self::gridWide(0, 2) => array(0, 2),
                self::gridWide(0, 3) => array(0, 3),
                self::gridWide(0, 4) => array(0, 4),
                self::gridWide(0, 5) => array(0, 5),
                self::gridWide(0, 6) => array(0, 6),
                self::gridWide(0, 7) => array(0, 7),
            );
            if (!isset($cells[$dty])) {
                $fb('古树迷雾幻境(3，2)(危)', 135, self::gridWide(3, 2), '古树迷雾幻境');
                return;
            }
            $x = $cells[$dty][0]; $y = $cells[$dty][1];
            $ex = array();
            $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
            foreach ($delta as $dir => $d) {
                if ($dty === self::gridWide(0, 7) && $dir === 'right') continue;
                $nd = self::gridWide($x + $d[0], $y + $d[1]);
                if (isset($cells[$nd])) $ex[$dir] = array(135, $nd, '古树迷雾幻境');
            }
            $n = 0;
            if ($pid > 0) {
                if (PlayerDb::get($pid, 'fb_gsw_pick_day', '') === self::today()) {
                    $n = (int)PlayerDb::get($pid, 'fb_gsw_pick', '0');
                }
            }
            $descr = "这里可真不好走啊。\n到处都是旋风迷雾~\n今天采摘果实次数：" . $n . "/3\n湿山秘境(0,0)，秘密加工厂（0，7）";
            $apply('古树迷雾幻境(' . $x . '，' . $y . ')(危)', $descr, $ex);
            return;
        }

        if ($dtx === self::YLGC_DTX) {
            $rooms = array(
                0 => array('秘密加工厂(危)', '秘密加工厂', array('up' => array(136, 1, '大厅'), 'down' => array(135, self::gridWide(0, 7), '古树迷雾幻境'))),
                1 => array('大厅(危)', '大厅你要往哪儿走？', array('up' => array(136, 2, '甬道'), 'down' => array(136, 0, '秘密加工厂'))),
                2 => array('甬道(危)', '甬道你要往哪儿走？', array('up' => array(136, 4, '加工基地'), 'down' => array(136, 1, '大厅'), 'right' => array(136, 3, '小矿洞'))),
                3 => array('小矿洞(危)', '小矿洞你要往哪儿走？', array('left' => array(136, 2, '甬道'))),
                4 => array('加工基地(危)', '加工基地你要往哪儿走？', array('up' => array(136, 6, '核心仓库'), 'down' => array(136, 2, '甬道'), 'left' => array(136, 5, '大矿洞'))),
                5 => array('大矿洞(危)', '大矿洞你要往哪儿走？', array('right' => array(136, 4, '加工基地'))),
                6 => array('核心仓库(危)', '核心仓库你要往哪儿走？', array('down' => array(136, 4, '加工基地'))),
            );
            if (!isset($rooms[$dty])) { $fb('秘密加工厂(危)', 136, 0, '秘密加工厂'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::SMGD_DTX) {
            $rooms = array(
                0 => array('神秘的上古墓地(危)', '全是浓郁的浊气，不知道里面埋葬的是谁。', array('up' => array(138, 0, '【白雾森林】(4,1)'), 'down' => array(137, 1, '墓道'))),
                1 => array('墓道(危)', '', array('up' => array(137, 0, '神秘的上古墓地'), 'left' => array(137, 2, '墓道'), 'right' => array(137, 4, '墓道'))),
                2 => array('墓道', '', array('down' => array(137, 3, '墓道'), 'right' => array(137, 1, '墓道'))),
                3 => array('墓道', '', array('up' => array(137, 2, '墓道'), 'right' => array(137, 6, '券门'))),
                4 => array('墓道(危)', '', array('down' => array(137, 5, '墓道'), 'left' => array(137, 1, '墓道'))),
                5 => array('墓道(危)', '', array('up' => array(137, 4, '墓道'), 'left' => array(137, 6, '券门'))),
                6 => array('券门(危)', '', array('left' => array(137, 3, '墓道'), 'right' => array(137, 5, '墓道'))),
                7 => array('刑天墓室(危)', '', array('up' => array(137, 6, '券门'))),
            );
            if (!isset($rooms[$dty])) { $fb('神秘的上古墓地(危)', 137, 0, '神秘的上古墓地'); return; }
            $r = $rooms[$dty]; $apply($r[0], $r[1], $r[2]); return;
        }

        if ($dtx === self::BWSL_DTX) {
            $apply('【白雾森林】(4,1)(危)', '充满白雾的森林，白雾中充满各种复杂气息。', array(
                'down' => array(137, 0, '神秘的上古墓地'),
            ));
            return;
        }
    }


    public static $testEmgcNow = 0;
    public static $testEmgcForceMid = 0;
    /** 测试用：不为 null 时恶魔广场 135+ 遇怪掷骰固定取此值（1–100，波数取 min(值, 上限)） */
    public static $testEmgcRoll = null;

    public static function ankuZdzyEmgcNow()
    {
        if (self::$testEmgcNow > 0) return (int)self::$testEmgcNow;
        return time();
    }

    /** 官方每日四段，每段到分 36；00:36:09 仍开战，故分 < 37。 */
    public static function emgcWindowOpen($ts = 0)
    {
        $t = $ts ? (int)$ts : self::ankuZdzyEmgcNow();
        $h = (int)date('G', $t);
        $i = (int)date('i', $t);
        if (!in_array($h, array(0, 10, 14, 20), true)) return false;
        return $i < 37;
    }

    public static function emgcLv($pid)
    {
        return (int)PlayerDb::get((int)$pid, 'fb_emgc_lv', '0');
    }

    public static function emgcWalkable($x, $y)
    {
        $x = (int)$x;
        $y = (int)$y;
        if ($x < 0 || $x > 5 || $y < 0 || $y > 7) return false;
        if ($y === 6 && $x !== 5) return false;
        return true;
    }

    public static function emgcTitle($lv)
    {
        $lv = (int)$lv;
        if ($lv >= 75) return 'VIP恶魔广场（' . $lv . '）';
        return '恶魔广场（' . $lv . '）';
    }

    public static function emgcEnterDty($pid)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_emgc_been', '') === '1') {
            $x = (int)PlayerDb::get($pid, 'fb_emgc_x', '0');
            $y = (int)PlayerDb::get($pid, 'fb_emgc_y', '7');
            if (self::emgcWalkable($x, $y)) return self::gridWide($x, $y);
        }
        return self::gridWide(0, 7);
    }

    public static function emgcRemember($pid, $dty)
    {
        $xy = self::gridWideXY((int)$dty);
        PlayerDb::set((int)$pid, 'fb_emgc_x', (string)$xy[0]);
        PlayerDb::set((int)$pid, 'fb_emgc_y', (string)$xy[1]);
        PlayerDb::set((int)$pid, 'fb_emgc_been', '1');
    }

    public static function sldhFixLoc(&$loc)
    {
        if (!is_array($loc)) $loc = array();
        if (!empty($loc['exits']['down'])) {
            $n = isset($loc['exits']['down']['name']) ? $loc['exits']['down']['name'] : '';
            if (strpos($n, '恶魔广场') !== false) {
                unset($loc['exits']['down']);
            }
        }
        $loc['name'] = '水陆大会(危)';
        $loc['descr'] = '这里是举行水陆大会的地方，四周旗号密布～';
        $loc['desc'] = $loc['descr'];
    }

    public static function ankuZdzyEmgcFixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!is_array($loc)) $loc = array();
        $e = function ($dtx0, $dty0, $name) {
            return array('name' => $name, 'label' => $name, 'dtx' => (int)$dtx0, 'dty' => (int)$dty0);
        };
        $apply = function ($name, $descr, $exits) use (&$loc, $e) {
            $loc['name'] = $name;
            $loc['descr'] = $descr;
            $loc['desc'] = $descr;
            $out = array();
            foreach ($exits as $dir => $to) $out[$dir] = $e($to[0], $to[1], $to[2]);
            $loc['exits'] = $out;
        };

        if ($dtx === self::ANKU_DTX) {
            if ($dty === 0) {
                $apply('涧口广场', '落仙潭入口处的山涧广场，两侧是陡峭的山壁，藤蔓缠绕，蛛网密布。潭水从上方倾泻而下形成瀑布，水雾弥漫，空气中带着潮湿的腥气。地面散落着破碎的天兵铠甲和断裂的兵器，是当年被打落的仙兵遗骸。', array(
                    'up' => array(self::ANKU_DTX, 1, '幽冥狭谷'),
                    'down' => array(self::ANKU_DTX, 2, '乱石滩'),
                    'left' => array(self::ANKU_DTX, 3, '荆棘之路'),
                    'right' => array(self::ANKU_DTX, 4, '荆棘山岭'),
                ));
                return;
            }
            if ($dty === 1) {
                $apply('幽冥狭谷(危)', '', array(
                    'down' => array(self::ANKU_DTX, 0, '涧口广场'),
                ));
                return;
            }
            if ($dty === 2) {
                $apply('乱石滩(危)', '浅滩区域，布满了被水流冲磨光滑的巨石，潭水清澈见底，能看到水底的贝壳与碎玉。水流中不时有黑影闪过，是潭中的水妖巡弋。岸边散落着沉船的木板与珊瑚，带着深海的气息。', array(
                    'up' => array(self::ANKU_DTX, 0, '涧口广场'),
                ));
                return;
            }
            if ($dty === 3) {
                $apply('荆棘之路(危)', '荆棘之路你要往哪儿走？', array(
                    'right' => array(self::ANKU_DTX, 0, '涧口广场'),
                ));
                return;
            }
            if ($dty === 4) {
                $apply('荆棘山岭(危)', '荆棘山岭你要往哪儿走？', array(
                    'left' => array(self::ANKU_DTX, 0, '涧口广场'),
                ));
                return;
            }
            $apply('涧口广场', '落仙潭入口处的山涧广场，两侧是陡峭的山壁，藤蔓缠绕，蛛网密布。潭水从上方倾泻而下形成瀑布，水雾弥漫，空气中带着潮湿的腥气。地面散落着破碎的天兵铠甲和断裂的兵器，是当年被打落的仙兵遗骸。', array());
            $loc['exits']['down'] = $e(self::ANKU_DTX, 0, '涧口广场');
            return;
        }

        if ($dtx === self::ZDZY_DTX) {
            $rooms = array(
                0 => array('【白雾森林】(2,1)(危)', '充满白雾的森林，白雾中充满各种复杂气息。', array(
                    'down' => array(self::ZDZY_DTX, 1, '腐毒隘口'),
                )),
                1 => array('腐毒隘口(危)', '', array(
                    'up' => array(self::ZDZY_DTX, 0, '【白雾森林】(2,1)'),
                    'down' => array(self::ZDZY_DTX, 2, '三歧毒岔'),
                )),
                2 => array('三歧毒岔(危)', '', array(
                    'up' => array(self::ZDZY_DTX, 1, '腐毒隘口'),
                    'left' => array(self::ZDZY_DTX, 3, '毒渊前沼'),
                )),
                3 => array('毒渊前沼(危)', '毒渊前沼你要往哪儿走？', array(
                    'down' => array(self::ZDZY_DTX, 4, '幻毒蛇殿'),
                    'right' => array(self::ZDZY_DTX, 2, '三歧毒岔'),
                )),
                4 => array('幻毒蛇殿(危)', '幻毒蛇殿你要往哪儿走？', array(
                    'up' => array(self::ZDZY_DTX, 3, '毒渊前沼'),
                    'right' => array(self::ZDZY_DTX, 5, '九首祭坛广场'),
                )),
                5 => array('九首祭坛广场(危)', '九首祭坛广场你要往哪儿走？', array(
                    'left' => array(self::ZDZY_DTX, 4, '幻毒蛇殿'),
                )),
            );
            if (!isset($rooms[$dty])) {
                $r = $rooms[0];
                $apply($r[0], $r[1], $r[2]);
                return;
            }
            $r = $rooms[$dty];
            $apply($r[0], $r[1], $r[2]);
            return;
        }

        if ($dtx === self::EMGC_DTX) {
            $xy = self::gridWideXY($dty);
            $x = $xy[0];
            $y = $xy[1];
            if (!self::emgcWalkable($x, $y)) {
                $apply(self::emgcTitle(self::emgcLv($pid)) . '(0，7)', '恶魔广场，往哪走呢？', array(
                    'right' => array(self::EMGC_DTX, self::gridWide(1, 7), '右'),
                ));
                return;
            }
            if ($pid) self::emgcRemember($pid, $dty);
            $lv = self::emgcLv($pid);
            if ($lv <= 0) $lv = 40;
            $title = self::emgcTitle($lv);
            $descr = ($lv >= 75) ? ($title . '你要往哪儿走？') : '恶魔广场，往哪走呢？';
            $delta = array('up' => array(0, 1), 'down' => array(0, -1), 'left' => array(-1, 0), 'right' => array(1, 0));
            $lab = array('up' => '上', 'down' => '下', 'left' => '左', 'right' => '右');
            $ex = array();
            $show = array();
            if ($y === 7) $show = array('down', 'left', 'right');
            elseif ($y === 6) $show = array('left', 'down');
            elseif ($y === 5) $show = array('down', 'left', 'right');
            elseif ($y === 0) $show = array('up', 'left', 'right');
            else $show = array('up', 'down', 'left', 'right');
            if ($x === 0) $show = array_values(array_diff($show, array('left')));
            if ($x === 5 && $y !== 6) $show = array_values(array_diff($show, array('right')));
            if ($y === 6) $show = array_values(array_diff($show, array('right', 'up')));
            foreach ($show as $dir) {
                $nx = $x + $delta[$dir][0];
                $ny = $y + $delta[$dir][1];
                if (!self::emgcWalkable($nx, $ny)) continue;
                $ex[$dir] = array(self::EMGC_DTX, self::gridWide($nx, $ny), $lab[$dir]);
            }
            $apply($title . '(' . $x . '，' . $y . ')', $descr, $ex);
            $loc['_emgc_display'] = array();
            if ($y === 6 && $x === 5) $loc['_emgc_display'][] = '左';
            if ($y === 7 && $x !== 5) $loc['_emgc_display'][] = '下';
            return;
        }
    }

    public static function renderAnkuZdzyEmgcHub($dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $wjid = (int)$wjid;
        $nbsp = "\xC2\xA0";
        // 0439：70,2 水陆大会的【神龙祭台】/恶魔广场指南/恶魔管理员已在 map_npc 中，
        // 这里再输出会整列重复。点击走 xy007（30203/30204）接到同一套官方对话。
        if ($dtx === 70 && $dty === 2) {
            return;
        }
        if ($dtx === self::ANKU_DTX) {
            if ($dty === 0) {
                echo self::link('【副本】巡逻者·蓝泽', 772, 'anku_lanze', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                echo self::lingzhiHtml($wjid, 'anku_0', $a1, $cmid, $cdid, $clj, $npc);
                echo '<font color=blue>浊气黑衣贼</font><br/>';
            }
            if ($dty === 1) {
                echo self::link('[国家挑战副本]', 772, 'anku_nation', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                echo self::link('上:云间栈道', 772, 'anku_guard', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                echo '<font color=blue>左:悬空石栈</font><br/>';
                echo '<font color=blue>右:寒潭石阶</font><br/>';
            }
            if ($dty === 2) {
                echo '<font color=blue>寒水龙女·敖泠</font><br/>';
                echo self::lingzhiHtml($wjid, 'anku_2', $a1, $cmid, $cdid, $clj, $npc);
                echo '<font color=blue>下:寒水湾</font><br/>';
                echo '<font color=blue>左:沉船残骸</font><br/>';
                echo '<font color=blue>右:贝壳水洞</font><br/>';
            }
            if ($dty === 3) {
                echo '<font color=blue>上:四象封墟阵</font><br/>';
                echo '<font color=blue>下:玄冥洞穴</font><br/>';
                echo '<font color=blue>左:天柱残骸</font><br/>';
            }
        }
        if ($dtx === self::ZDZY_DTX) {
            if ($dty === 0) {
                echo self::link('【副本】灵汐濯毒' . $nbsp . '-青泱', 772, 'zdzy_qingyang', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                echo self::lingzhiHtml($wjid, 'zdzy_0', $a1, $cmid, $cdid, $clj, $npc);
                echo '<font color=blue>浊气黑衣贼</font><br/>';
                echo '<font color=blue>上:【白雾森林】(2,2)</font><br/>';
                echo '<font color=blue>左:【白雾森林】(1,1)</font><br/>';
                echo '<font color=blue>右:【白雾森林】(3,1)</font><br/>';
            }
            if ($dty === 1) {
                echo '<font color=blue>浊气黑衣贼</font><br/>';
            }
            if ($dty === 2) {
                echo '<font color=blue>下:血沼回廊</font><br/>';
                echo '<font color=blue>右:枯骨长阶</font><br/>';
            }
            if ($dty === 5) {
                echo self::link('返回副本入口', 772, 'zdzy_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
                echo '<font color=blue>上:血祭蛇台</font><br/>';
                echo '<font color=blue>右:骨甲蛇殿</font><br/>';
            }
        }
        if ($dtx === self::EMGC_DTX) {
            $lv = self::emgcLv($wjid);
            $xy = self::gridWideXY($dty);
            $x = $xy[0];
            $y = $xy[1];
            $open = self::emgcWindowOpen();
            if ($open && $lv === 99 && $x === 4 && $y === 4) {
                echo self::link('盐肤木根(2)', 772, 'emgc_yanfu', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            if (($lv === 40 || $lv === 55) && $x === 0 && $y === 5) {
                echo self::link('【离开恶魔广场】', 772, 'emgc_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            if ($lv === 75 && $x === 4 && $y === 4) {
                echo self::link('【返回城镇】', 772, 'emgc_leave', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            }
            // 155【万年山精】只见过站桩名，没查看没打：只显示，不可点，不编属性掉落
            if ($open && $lv === 155 && $x === 2 && $y === 5) {
                echo '<font color=red>【万年山精】</font><br/>';
            }
            if (!empty($locDisp = true)) {
                $dummy = array();
                self::ankuZdzyEmgcFixLoc($dummy, $dtx, $dty, 0);
                if (!empty($dummy['_emgc_display'])) {
                    foreach ($dummy['_emgc_display'] as $lab) {
                        echo '<font color=blue>' . $lab . '</font><br/>';
                    }
                }
            }
        }
    }

    public static function emgcPiles($pid, $x, $y)
    {
        $pid = (int)$pid;
        $lv = self::emgcLv($pid);
        if ($lv <= 0 || !self::emgcWindowOpen()) return array();
        if (!self::emgcWalkable($x, $y)) return array();
        $gone = function ($mid) use ($pid, $x, $y) {
            return FubenAlign::emgcGone($pid, $mid, $x, $y);
        };
        $out = array();
        if ($lv === 40) {
            $out = array(
                array(self::EMGC_WOLF_ID, '千年野狼精', 10),
                array(self::EMGC_WOLF_ID, '千年野狼精', 10),
                array(self::EMGC_BOAR_ID, '千年山猪妖', 10),
                array(self::EMGC_BOAR_ID, '千年山猪妖', 10),
            );
        } elseif ($lv === 55) {
            $out = array(
                array(self::EMGC_LANTERN_ID, '千年灯笼怪', 10),
                array(self::EMGC_CANDLE_ID, '千年蜡烛妖', 10),
            );
            if (!$gone(self::EMGC_LANTERN_B_ID)) $out[] = array(self::EMGC_LANTERN_B_ID, '【千年灯笼怪】', 10);
            if (!$gone(self::EMGC_CANDLE_B_ID)) $out[] = array(self::EMGC_CANDLE_B_ID, '【千年蜡烛妖】', 10);
        } elseif ($lv === 75 || $lv === 99) {
            $out = array(
                array(self::EMGC_SNAKE_ID, '千年青蛇妖', 10),
                array(self::EMGC_DIAO_ID, '千年闪电貂', 10),
            );
            if (!$gone(self::EMGC_ZIZHU_ID)) $out[] = array(self::EMGC_ZIZHU_ID, '【千年紫竹妖王】', 10);
            if (!$gone(self::EMGC_HUWANG_ID)) $out[] = array(self::EMGC_HUWANG_ID, '【千年鬼面虎王】', 10);
        } elseif ($lv === 115) {
            $out = array(
                array(self::EMGC_CANGLANG_ID, '万年苍狼怪', 772),
                array(self::EMGC_CANGLANG_KING_ID, '【万年苍狼王】', 772),
                array(self::EMGC_HU_ID, '万年花斑虎怪', 772),
                array(self::EMGC_HU_KING_ID, '【万年花斑虎王】', 772),
            );
        } elseif ($lv === 135) {
            // 只放本轮走过且见到站桩的格子；x=5 列本轮没走，空着
            $c = $x . ',' . $y;
            $lu = array('0,0', '0,2', '0,3', '0,4', '0,5', '1,2', '1,3', '1,4', '1,5', '2,3', '2,4', '2,5', '3,4', '3,5', '4,4', '4,5');
            if (in_array($c, $lu, true)) $out[] = array(self::EMGC_LU_ID, '万年长鹿精', 772);
            if (in_array($c, array('0,5', '2,4', '3,5'), true) && !self::emgcGone($pid, self::EMGC_XIONG_KING_ID, $x, $y)) {
                $out[] = array(self::EMGC_XIONG_KING_ID, '【万年疯熊精】', 772);
            }
        } elseif ($lv === 155) {
            // 【万年山精】本轮没查看、没打：不进站桩（只在 (2，5) 显示名字，见 renderAnkuZdzyEmgcHub）
            $c = $x . ',' . $y;
            $sy = array('0,5', '1,5', '2,3', '2,4', '2,5', '3,5', '4,4', '4,5', '5,5');
            if (in_array($c, $sy, true)) $out[] = array(self::EMGC_SHANYAO_ID, '万年山妖', 772);
        } elseif ($lv === 175) {
            // 本轮只在 (2，4) 见到站桩：3 个小怪 + 4 个【】同名王
            if ($x === 2 && $y === 4) {
                for ($i = 0; $i < 3; $i++) $out[] = array(self::EMGC_LINGYANG_ID, '十万年羚羊怪', 772);
                if (!self::emgcGone($pid, self::EMGC_LINGYANG_KING_ID, $x, $y)) {
                    for ($i = 0; $i < 4; $i++) $out[] = array(self::EMGC_LINGYANG_KING_ID, '【十万年羚羊怪】', 772);
                }
            }
        }
        // 195 本轮整档没有站桩
        return $out;
    }

    /** 本格当前站桩里是否有这只（点名确认页/开战前校验，防止拿链接越档打怪）。 */
    public static function emgcPileHere($pid, $dtx, $dty, $mid)
    {
        if ((int)$dtx !== self::EMGC_DTX) return false;
        $xy = self::gridWideXY((int)$dty);
        foreach (self::emgcPiles($pid, $xy[0], $xy[1]) as $p) {
            if ((int)$p[0] === (int)$mid) return true;
        }
        return false;
    }

    /** 当前出现时段的标记，如 20261124-14；不在时段内为空。 */
    public static function emgcWindowTag()
    {
        if (!self::emgcWindowOpen()) return '';
        return date('Ymd-G', self::ankuZdzyEmgcNow());
    }

    /** 带【】的王本时段在该格已打掉（下一个时段再出现）。 */
    public static function emgcGone($pid, $mid, $x, $y)
    {
        $v = PlayerDb::get((int)$pid, 'fb_emgc_gone_' . (int)$mid . '_' . (int)$x . '_' . (int)$y, '');
        if ($v === '') return false;
        $tag = self::emgcWindowTag();
        return $tag !== '' && $v === $tag;
    }

    /**
     * 135 / 155 / 175 / 195 遇怪表（按 2026-11-24 14:00 窗口实测取整）：
     * enter 进门第一页是否开战（175 进门落 (2，5) 没开战）；move 走格/刷新开战率；
     * chain 胜利后点返回游戏再开一场的比率；boss 连战里出王的比率（155 王未见，0）；
     * max 小怪同场最多只数；bneed 王同场只数（175 见过两只同场）。
     */
    public static function emgcEncounterTable()
    {
        return array(
            135 => array('enter' => 1, 'move' => 100, 'chain' => 15, 'boss' => 50, 'mob' => self::EMGC_LU_ID, 'max' => 3, 'king' => self::EMGC_XIONG_KING_ID, 'bneed' => 1),
            155 => array('enter' => 1, 'move' => 70, 'chain' => 5, 'boss' => 0, 'mob' => self::EMGC_SHANYAO_ID, 'max' => 3, 'king' => 0, 'bneed' => 0),
            175 => array('enter' => 0, 'move' => 80, 'chain' => 20, 'boss' => 34, 'mob' => self::EMGC_LINGYANG_ID, 'max' => 3, 'king' => self::EMGC_LINGYANG_KING_ID, 'bneed' => 2),
            195 => array('enter' => 1, 'move' => 90, 'chain' => 5, 'boss' => 50, 'mob' => self::EMGC_HUYAO_ID, 'max' => 2, 'king' => self::EMGC_HUYAO_KING_ID, 'bneed' => 1),
        );
    }

    public static function emgcRoll($max)
    {
        $max = max(1, (int)$max);
        if (self::$testEmgcRoll !== null) return max(1, min($max, (int)self::$testEmgcRoll));
        return mt_rand(1, $max);
    }

    /** 135 以上：进门 / 走格 / 刷新 / 胜利后返回游戏 的主动开战。 */
    public static function emgcHighFight($pid, $lv, $dty)
    {
        $pid = (int)$pid;
        $lv = (int)$lv;
        $tb = self::emgcEncounterTable();
        if (!isset($tb[$lv])) return null;
        $t = $tb[$lv];
        $xy = self::gridWideXY((int)$dty);
        $entered = PlayerDb::get($pid, 'fb_emgc_entered', '') === '1';
        $chain = PlayerDb::get($pid, 'fb_emgc_chain', '') === '1';
        if ($entered) PlayerDb::set($pid, 'fb_emgc_entered', '0');
        if ($chain) PlayerDb::set($pid, 'fb_emgc_chain', '0');
        if (!self::emgcWalkable($xy[0], $xy[1])) return null;
        if ($lv === 135 && $xy[0] === 5) return null;
        $mob = array('id' => (int)$t['mob'], 'need' => self::emgcRoll($t['max']));
        if ($entered) {
            return $t['enter'] ? $mob : null;
        }
        $trig = class_exists('FubenAutoAtk', false) && FubenAutoAtk::isTriggerRequest($pid, self::EMGC_DTX, (int)$dty);
        if ($trig) {
            return (self::emgcRoll(100) <= (int)$t['move']) ? $mob : null;
        }
        if ($chain) {
            if (self::emgcRoll(100) > (int)$t['chain']) return null;
            if ($t['king'] && self::emgcRoll(100) <= (int)$t['boss']) {
                return array('id' => (int)$t['king'], 'need' => (int)$t['bneed']);
            }
            return $mob;
        }
        return null;
    }

    public static function emgcMaybeFight($pid, $dty)
    {
        $pid = (int)$pid;
        if (!self::emgcWindowOpen()) return null;
        $lv = self::emgcLv($pid);
        if ($lv <= 0) return null;
        if (self::$testEmgcForceMid) {
            $mid = (int)self::$testEmgcForceMid;
            $need = ($lv === 40 && ($mid === self::EMGC_BOAR_KING_ID || $mid === self::EMGC_WOLF_KING_ID)) ? 3 : 1;
            if ($mid === self::EMGC_XUELANG_ID) $need = 2;
            if ($mid === self::EMGC_BINGXUE_ID) {
                // 99 连战实测：HP:2618245,266161,266161（妖姬 + 两只雪狼）
                $GLOBALS['gb_force_mids'] = array(self::EMGC_XUELANG_ID, self::EMGC_XUELANG_ID);
                $need = 3;
            }
            return array('id' => $mid, 'need' => $need);
        }
        if ($lv >= 135) return self::emgcHighFight($pid, $lv, $dty);
        return null;
    }

    public static function emgcOnKill($pid, $monsterId, $dty = 0)
    {
        $pid = (int)$pid;
        $monsterId = (int)$monsterId;
        $out = array('task' => array(), 'drops' => array());
        self::emgcSyncDay($pid);
        $xy = self::gridWideXY((int)$dty);
        $x = $xy[0];
        $y = $xy[1];
        $one = array(
            self::EMGC_LANTERN_B_ID => '【千年灯笼怪】',
            self::EMGC_CANDLE_B_ID => '【千年蜡烛妖】',
            self::EMGC_ZIZHU_ID => '【千年紫竹妖王】',
            self::EMGC_HUWANG_ID => '【千年鬼面虎王】',
            self::EMGC_BOAR_KING_ID => '【千年山猪王】',
        );
        $fifteen = array(
            self::EMGC_LANTERN_ID => '千年灯笼怪',
            self::EMGC_CANDLE_ID => '千年蜡烛妖',
            self::EMGC_SNAKE_ID => '千年青蛇妖',
            self::EMGC_DIAO_ID => '千年闪电貂',
        );
        if (isset($one[$monsterId])) {
            $key = 'fb_emgc_one_' . $monsterId;
            $done = PlayerDb::get($pid, $key, '') === '1';
            if (!$done) {
                PlayerDb::set($pid, $key, '1');
                $out['task'][] = '任务:' . $one[$monsterId] . '(1/1)';
            }
            PlayerDb::set($pid, 'fb_emgc_gone_' . $monsterId . '_' . $x . '_' . $y, self::emgcWindowTag());
        } elseif (isset($fifteen[$monsterId])) {
            $key = 'fb_emgc_n_' . $monsterId;
            $n = (int)PlayerDb::get($pid, $key, '0') + 1;
            if ($n > 15) $n = 15;
            PlayerDb::set($pid, $key, (string)$n);
            $out['task'][] = '任务:' . $fifteen[$monsterId] . '(' . $n . '/15)';
        }
        $lvNow = self::emgcLv($pid);
        if (in_array($monsterId, array(self::EMGC_XIONG_KING_ID, self::EMGC_LINGYANG_KING_ID, self::EMGC_HUYAO_KING_ID), true)) {
            PlayerDb::set($pid, 'fb_emgc_gone_' . $monsterId . '_' . $x . '_' . $y, self::emgcWindowTag());
        }
        if ($lvNow >= 135) PlayerDb::set($pid, 'fb_emgc_chain', '1');
        foreach (self::emgcRollDrops($monsterId, $lvNow) as $d) {
            if (self::giveNamed($pid, $d[0], $d[1], 'fuben', 'npc:' . $monsterId)) {
                $out['drops'][] = '得到' . $d[0] . 'x' . $d[1];
            }
        }
        $silver = self::emgcSilver($monsterId);
        if ($silver > 0) {
            PlayerDb::addSilver($pid, $silver);
            $out['drops'][] = '银两' . $silver . '两';
        }
        return $out;
    }

    public static function emgcSyncDay($pid)
    {
        $pid = (int)$pid;
        if (PlayerDb::get($pid, 'fb_emgc_day', '') !== self::today()) {
            PlayerDb::set($pid, 'fb_emgc_day', self::today());
            foreach (array(self::EMGC_LANTERN_B_ID, self::EMGC_CANDLE_B_ID, self::EMGC_ZIZHU_ID, self::EMGC_HUWANG_ID, self::EMGC_BOAR_KING_ID, self::EMGC_LANTERN_ID, self::EMGC_CANDLE_ID, self::EMGC_SNAKE_ID, self::EMGC_DIAO_ID) as $mid) {
                PlayerDb::set($pid, 'fb_emgc_one_' . $mid, '0');
                PlayerDb::set($pid, 'fb_emgc_n_' . $mid, '0');
            }
        }
    }

    public static function emgcSilver($mid)
    {
        $mid = (int)$mid;
        if ($mid === self::EMGC_CANGLANG_ID) return 20210;
        if ($mid === self::EMGC_HU_ID) return 23400;
        if ($mid === self::EMGC_HU_KING_ID) return 51778;
        // 135–195：每只按本轮单只场次见到的银两区间；175 王两只同场 100841，按每只一半
        $rg = array(
            self::EMGC_LU_ID => array(47282, 55346),
            self::EMGC_XIONG_KING_ID => array(47483, 51101),
            self::EMGC_SHANYAO_ID => array(50144, 54308),
            self::EMGC_LINGYANG_ID => array(47050, 55287),
            self::EMGC_LINGYANG_KING_ID => array(50420, 50421),
            self::EMGC_HUYAO_ID => array(47311, 56797),
            self::EMGC_HUYAO_KING_ID => array(52877, 52877),
        );
        if (isset($rg[$mid])) return mt_rand($rg[$mid][0], $rg[$mid][1]);
        return 0;
    }

    /** 已见掉落作可能池，不是必掉。 */
    public static function emgcRollDrops($mid, $lv = 0)
    {
        $mid = (int)$mid;
        $lv = (int)$lv;
        $pool = array();
        $fu = array(
            self::EMGC_WOLF_ID => array(array('云南白药', 1, 3, 1, 2), array('【千年恶魔符文】', 1, 3, 1, 2), array('〖妖魔内丹〗', 1, 5, 1, 1)),
            self::EMGC_BOAR_ID => array(array('【千年恶魔符文】', 1, 3, 1, 4), array('云南白药', 1, 3, 1, 2), array('凝雪手镯', 1, 8, 1, 1)),
            self::EMGC_BOAR_KING_ID => array(array('【千年魔王符文】', 2, 3, 1, 1), array('【千年恶魔符文】', 1, 2, 1, 4), array('〖妖魔内丹〗', 1, 3, 1, 2), array('云南白药', 1, 3, 1, 2), array('回城卷', 1, 6, 1, 1), array('猪肉', 1, 6, 1, 1)),
            self::EMGC_WOLF_KING_ID => array(array('【千年魔王符文】', 1, 2, 1, 2), array('【千年恶魔符文】', 1, 2, 1, 3), array('〖妖魔内丹〗', 1, 3, 1, 2), array('云南白药', 1, 3, 1, 2)),
            self::EMGC_LANTERN_ID => array(array('【千年恶魔符文】', 1, 3, 1, 2)),
            self::EMGC_CANDLE_ID => array(array('【千年恶魔符文】', 1, 4, 1, 1), array('云南白药', 1, 4, 1, 1)),
            self::EMGC_LANTERN_B_ID => array(array('【千年恶魔符文】', 1, 2, 1, 1), array('【千年魔王符文】', 1, 2, 1, 1)),
            self::EMGC_CANDLE_B_ID => array(),
            self::EMGC_SNAKE_ID => array(),
            self::EMGC_DIAO_ID => array(array('云南白药', 1, 3, 1, 2), array('【千年恶魔符文】', 1, 3, 1, 1), array('【千年魔王符文】', 1, 3, 1, 2), array('〖妖魔内丹〗', 1, 3, 1, 2)),
            self::EMGC_ZIZHU_ID => array(array('【千年恶魔符文】', 1, 2, 1, 1)),
            self::EMGC_HUWANG_ID => array(array('【千年恶魔符文】', 1, 2, 1, 1), array('【千年魔王符文】', 1, 2, 1, 1), array('〖妖魔内丹〗', 1, 3, 1, 1)),
            self::EMGC_XUELANG_ID => array(array('云南白药', 1, 3, 1, 2), array('【千年恶魔符文】', 1, 3, 1, 2), array('【千年魔王符文】', 1, 3, 2, 2), array('〖妖魔内丹〗', 1, 3, 2, 4), array('回城卷', 1, 5, 1, 1)),
            self::EMGC_CANGLANG_ID => array(array('【千年恶魔符文】', 1, 2, 4, 4), array('【千年魔王符文】', 1, 2, 2, 2), array('【万年恶魔符文】', 1, 3, 1, 1)),
            self::EMGC_CANGLANG_KING_ID => array(array('【万年魔王符文】', 1, 2, 4, 4), array('【万年恶魔符文】', 1, 2, 6, 6), array('猕猴桃干', 1, 3, 1, 1), array('【蓝色印记】', 1, 3, 5, 5)),
            self::EMGC_HU_ID => array(),
            self::EMGC_HU_KING_ID => array(array('猕猴桃干', 1, 3, 1, 1), array('【万年魔王符文】', 1, 2, 2, 2), array('【万年恶魔符文】', 1, 2, 4, 4)),
            // 2026-11-24 14:00 窗口：按单只场次与出现频率取整，是可能池，不是必掉
            self::EMGC_LU_ID => array(array('【万年魔王符文】', 4, 5, 1, 4), array('【万年恶魔符文】', 4, 5, 1, 4), array('猕猴桃干', 1, 5, 1, 2), array('苹果', 1, 10, 1, 1), array('〖二品宠物精华〗', 1, 15, 1, 1), array('【蓝色符文】', 1, 45, 1, 1)),
            self::EMGC_XIONG_KING_ID => array(array('【万年魔王符文】', 1, 1, 1, 4), array('【万年恶魔符文】', 1, 1, 1, 2), array('【白色符文】', 1, 1, 12, 19), array('【红色符文】', 1, 1, 10, 13), array('【蓝色符文】', 1, 1, 10, 19), array('猕猴桃干', 2, 3, 1, 1)),
            self::EMGC_SHANYAO_ID => array(array('【万年恶魔符文】', 1, 1, 1, 4), array('【万年魔王符文】', 2, 3, 1, 4), array('猕猴桃干', 1, 5, 1, 2), array('苹果', 1, 10, 1, 2), array('〖三品宠物精华〗', 1, 25, 1, 1)),
            self::EMGC_LINGYANG_ID => array(array('【万年魔王符文】', 1, 1, 2, 4), array('【十万年魔王符文】', 1, 6, 1, 1)),
            self::EMGC_LINGYANG_KING_ID => array(array('【万年魔王符文】', 1, 1, 1, 2), array('【十万年魔王符文】', 1, 1, 3, 4), array('〖寻妖令〗', 1, 1, 5, 6), array('【红色精魄】', 1, 1, 4, 4), array('【白色精魄】', 1, 1, 4, 4)),
            self::EMGC_HUYAO_ID => array(array('【万年魔王符文】', 7, 8, 1, 9), array('【十万年魔王符文】', 3, 4, 1, 4), array('【恶魔精华】', 1, 12, 1, 1)),
            self::EMGC_HUYAO_KING_ID => array(array('【万年魔王符文】', 1, 1, 28, 28), array('【十万年魔王符文】', 1, 1, 38, 38)),
            // 99 连战妖姬场多出的物品（纯雪狼场没见过）
            self::EMGC_BINGXUE_ID => array(array('〖三品宠物精华〗', 1, 20, 1, 1), array('猕猴桃干', 1, 10, 1, 1), array('苹果', 1, 10, 1, 1), array('【恶魔精华】', 1, 20, 1, 1)),
        );
        if (isset($fu[$mid])) $pool = $fu[$mid];
        // 99 档本轮多见到的（75 不加）
        if ($lv === 99) {
            if ($mid === self::EMGC_ZIZHU_ID) $pool[] = array('【千年魔王符文】', 1, 2, 2, 2);
            if ($mid === self::EMGC_HUWANG_ID) {
                $pool[] = array('【千年魔王符文】', 1, 2, 2, 2);
                $pool[] = array('〖二品宠物精华〗', 1, 3, 1, 1);
            }
            if ($mid === self::EMGC_XUELANG_ID) $pool[] = array('〖二品宠物精华〗', 1, 26, 1, 1);
        }
        return self::rollDrops($pool);
    }

    public static function emgcVipLevels()
    {
        return array(99, 115, 135, 155, 175, 195);
    }

    public static function emgcChannelLevels()
    {
        return array(40, 55, 75, 99, 115, 135, 155, 175, 195);
    }

    /**
     * 进场检查：不按开放时间拦截（随时可进；非开放时段场内无怪由 emgcPiles 负责）。
     * VIP 通道必须已有如意毫毛祝福（沿用 FuliActive::hasRuyi / player_kv ruyi_until）。
     * 测试可传入 $hasRuyi，避免走数据库。
     * @return array  array($ok, $msg)
     */
    public static function emgcEnterCheck($pid, $lv, $hasRuyi = null)
    {
        $lv = (int)$lv;
        if (!in_array($lv, self::emgcChannelLevels(), true)) {
            return array(false, '没有这个通道。');
        }
        if (in_array($lv, self::emgcVipLevels(), true)) {
            if ($hasRuyi === null) {
                $fp = dirname(__FILE__) . '/FuliActive.php';
                if (is_file($fp)) {
                    require_once $fp;
                }
                $hasRuyi = class_exists('FuliActive', false) ? FuliActive::hasRuyi((int)$pid) : false;
            }
            if (!$hasRuyi) {
                return array(false, '进入VIP通道需要如意毫毛祝福！请先使用〖如意毫毛〗获得祝福后再来。');
            }
        }
        return array(true, '');
    }

    /**
     * 管理员兑换目录。
     * 声望互兑、精华：比例写在管理员选项原文里。
     * 符文→恶魔广场声望：官方对照页与源码均未记录每个符文的声望数量，gain=0，只展示不发放。
     */
    public static function emgcExchangeCatalog()
    {
        return array(
            'qn_em' => array(
                'kind' => 'rune',
                'label' => '【千年恶魔符文】 （批量兑换恶魔声望)',
                'item' => '【千年恶魔符文】',
                'gain' => 0,
            ),
            'qn_mw' => array(
                'kind' => 'rune',
                'label' => '【千年魔王符文】 （批量兑换恶魔声望)',
                'item' => '【千年魔王符文】',
                'gain' => 0,
            ),
            'wn_em' => array(
                'kind' => 'rune',
                'label' => '【万年恶魔符文】 （批量兑换恶魔声望)',
                'item' => '【万年恶魔符文】',
                'gain' => 0,
            ),
            'wn_mw' => array(
                'kind' => 'rune',
                'label' => '【万年魔王符文】 （批量兑换恶魔声望)',
                'item' => '【万年魔王符文】',
                'gain' => 0,
            ),
            'sw_mw' => array(
                'kind' => 'rune',
                'label' => '【十万年魔王符文】 （批量兑换恶魔声望)',
                'item' => '【十万年魔王符文】',
                'gain' => 0,
            ),
            'jjf' => array(
                'kind' => 'sw2sw',
                'label' => '1w恶魔广场声望兑换3000将军府声望【批量】',
                'from_swid' => 7,
                'from_name' => '恶魔广场声望',
                'cost' => 10000,
                'to_swid' => 2,
                'to_name' => '将军府声望',
                'gain' => 3000,
            ),
            'fcs' => array(
                'kind' => 'sw2sw',
                'label' => '1w恶魔广场声望兑换3000方寸山声望【批量】',
                'from_swid' => 7,
                'from_name' => '恶魔广场声望',
                'cost' => 10000,
                'to_swid' => 4,
                'to_name' => '方寸山声望',
                'gain' => 3000,
            ),
            'lg' => array(
                'kind' => 'sw2sw',
                'label' => '1w恶魔广场声望兑换3000龙  宫声望【批量】',
                'from_swid' => 7,
                'from_name' => '恶魔广场声望',
                'cost' => 10000,
                'to_swid' => 3,
                'to_name' => '龙宫声望',
                'gain' => 3000,
            ),
            'jh' => array(
                'kind' => 'sw2item',
                'label' => '恶魔声望批量兑换【恶魔精华】（5w一个）',
                'from_swid' => 7,
                'from_name' => '恶魔广场声望',
                'cost' => 50000,
                'item' => '【恶魔精华】',
                'gain' => 1,
            ),
        );
    }

    public static function emgcDoExchange($pid, $key, $times)
    {
        $pid = (int)$pid;
        $key = (string)$key;
        $times = (int)$times;
        $cat = self::emgcExchangeCatalog();
        if (!isset($cat[$key])) {
            return array('ok' => false, 'msg' => '没有这个兑换项！');
        }
        if ($times <= 0) {
            return array('ok' => false, 'msg' => '兑换数量不对！');
        }
        $it = $cat[$key];
        $xp = dirname(__FILE__) . '/XianhunUpgrade.php';
        if (is_file($xp)) {
            require_once $xp;
        }
        if ($it['kind'] === 'rune') {
            if ((int)$it['gain'] <= 0) {
                return array('ok' => false, 'msg' => '官方对照页与源码都未记录该符文兑换恶魔广场声望的数量，暂不能发放，以免发明奖励。');
            }
            return array('ok' => false, 'msg' => '该兑换尚未开放。');
        }
        if ($it['kind'] === 'sw2sw' || $it['kind'] === 'sw2item') {
            $have = XianhunUpgrade::prestigeGet($pid, (int)$it['from_swid']);
            $need = (int)$it['cost'] * $times;
            $gain = (int)$it['gain'] * $times;
            if ($have < $need) {
                return array('ok' => false, 'msg' => '恶魔广场声望不足！还需要' . ($need - $have) . '点。');
            }
            if (!XianhunUpgrade::prestigeAdd($pid, (int)$it['from_swid'], -$need, $it['from_name'])) {
                return array('ok' => false, 'msg' => '扣除恶魔广场声望失败！');
            }
            if ($it['kind'] === 'sw2sw') {
                if (!XianhunUpgrade::prestigeAdd($pid, (int)$it['to_swid'], $gain, $it['to_name'])) {
                    XianhunUpgrade::prestigeAdd($pid, (int)$it['from_swid'], $need, $it['from_name']);
                    return array('ok' => false, 'msg' => '增加目标声望失败，已退还恶魔广场声望。');
                }
                self::emgcWritePrestigeIni($pid, $it['from_name'], XianhunUpgrade::prestigeGet($pid, (int)$it['from_swid']));
                self::emgcWritePrestigeIni($pid, $it['to_name'], XianhunUpgrade::prestigeGet($pid, (int)$it['to_swid']));
                return array('ok' => true, 'msg' => '兑换成功！消耗' . $it['from_name'] . 'x' . $need . '，获得' . $it['to_name'] . 'x' . $gain . '。');
            }
            if (!self::giveNamed($pid, $it['item'], $gain, 'fuben', 'emgc_ex_' . $key)) {
                XianhunUpgrade::prestigeAdd($pid, (int)$it['from_swid'], $need, $it['from_name']);
                return array('ok' => false, 'msg' => '发放物品失败，已退还恶魔广场声望。');
            }
            self::emgcWritePrestigeIni($pid, $it['from_name'], XianhunUpgrade::prestigeGet($pid, (int)$it['from_swid']));
            return array('ok' => true, 'msg' => '兑换成功！消耗' . $it['from_name'] . 'x' . $need . '，获得' . $it['item'] . 'x' . $gain . '。');
        }
        return array('ok' => false, 'msg' => '没有这个兑换项！');
    }

    public static function emgcExchangeHtml($wjid, $key, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        $cat = self::emgcExchangeCatalog();
        if (!isset($cat[$key])) {
            echo '<font color=black>没有这个兑换项！</font><br/>';
            echo self::link('返回管理员', 772, 'emgc_admin', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            return;
        }
        $it = $cat[$key];
        echo '<font color=black>' . $it['label'] . '</font><br/>';
        $xp = dirname(__FILE__) . '/XianhunUpgrade.php';
        if (is_file($xp)) {
            require_once $xp;
        }
        if ($it['kind'] === 'rune') {
            $have = 0;
            $id = class_exists('XianhunUpgrade', false) ? XianhunUpgrade::findItemId($it['item']) : 0;
            if ($id > 0 && class_exists('ItemDb', false)) {
                $have = (int)ItemDb::qty((int)$wjid, $id, 'bag');
            }
            echo '<font color=black>你当前拥有：' . (int)$have . ' 个</font><br/>';
            if ((int)$it['gain'] <= 0) {
                echo '<font color=red>官方对照页与源码都未记录该符文兑换恶魔广场声望的数量，暂不能发放，以免发明奖励。</font><br/>';
            }
            echo self::link('返回管理员', 772, 'emgc_admin', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
            return;
        }
        $have = class_exists('XianhunUpgrade', false) ? XianhunUpgrade::prestigeGet((int)$wjid, (int)$it['from_swid']) : 0;
        echo '<font color=black>你当前' . $it['from_name'] . '：' . (int)$have . '</font><br/>';
        $cost = (int)$it['cost'];
        $gain = (int)$it['gain'];
        $max = $cost > 0 ? (int)floor($have / $cost) : 0;
        if ($it['kind'] === 'sw2sw') {
            $gainLab = $it['to_name'];
        } else {
            $gainLab = $it['item'];
        }
        $opts = array(1, 5, 10, 50);
        foreach ($opts as $n) {
            if ($max < $n) {
                continue;
            }
            $lab = '兑换' . $n . '次（消耗' . ($cost * $n) . $it['from_name'] . '，获得' . ($gain * $n) . $gainLab . '）';
            echo self::link($lab, 772, 'emgc_do_' . $key . '_' . $n, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($max > 0 && !in_array($max, $opts, true)) {
            $lab = '全部兑换（' . $max . '次，消耗' . ($cost * $max) . $it['from_name'] . '，获得' . ($gain * $max) . $gainLab . '）';
            echo self::link($lab, 772, 'emgc_do_' . $key . '_' . $max, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        if ($max <= 0) {
            echo '<font color=black>当前数量不足一次兑换（每次需要' . $cost . $it['from_name'] . '）。</font><br/>';
        }
        echo self::link('返回管理员', 772, 'emgc_admin', $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
    }

    private static function emgcWritePrestigeIni($pid, $name, $value)
    {
        if ($name === '' || $name === null) {
            return;
        }
        if (!class_exists('DbIniStore', false)) {
            $p = dirname(__FILE__) . '/DbIniStore.php';
            if (is_file($p)) {
                require_once $p;
            }
        }
        $file = 'ache/' . (int)$pid . '/sw.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::isFile($file)) {
            return;
        }
        if (!class_exists('iniFile', false)) {
            $p = dirname(__DIR__) . '/fqxy/class/iniclass.php';
            if (is_file($p)) {
                require_once $p;
            }
        }
        if (!class_exists('iniFile', false)) {
            return;
        }
        $f = new iniFile($file);
        $f->updItem('声望值', array($name => (int)$value));
    }

    public static function emgcAdminHtml($wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        echo '<font color=black>没有三两三，哪敢上梁山！恶魔广场，是强者的地方！</font><br/>';
        echo '<font color=black>恶魔管理员:恶魔广场掉落的恶魔符文可以在我这儿兑换成恶魔广场声望！</font><br/>';
        $chs = array(
            40 => '恶魔广场40级通道',
            55 => '恶魔广场55级通道',
            75 => '恶魔广场75级通道',
            99 => '（vip）恶魔广场99级通道',
            115 => '（vip）恶魔广场115级通道',
            135 => '（vip）恶魔广场135级通道',
            155 => '（vip）恶魔广场155级通道',
            175 => '（vip）恶魔广场175级通道',
            195 => '（vip）恶魔广场195级通道',
        );
        foreach ($chs as $lv => $lab) {
            echo self::link($lab, 772, 'emgc_enter_' . $lv, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
        // 0440：仙魂套装升级只保留水陆大会场景入口，管理员页不再提供该选项
        $cat = self::emgcExchangeCatalog();
        foreach ($cat as $key => $it) {
            echo self::link($it['label'], 772, 'emgc_ex_' . $key, $wjid, $a1, $cmid, $cdid, $clj, $npc, 'blue') . "<br/>";
        }
    }

}
