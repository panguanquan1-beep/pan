<?php
/**
 * 副本内场普通小怪主动开战。
 *
 * 所有副本统一规则（2026-11-23）：小怪 100% 主动开战。
 * 走进有小怪的格子（移动/传送过来）或点「刷新」时进入 PvE 战斗页。
 * 打完回到同一格不立刻再打；再走一步（含重走刚走过的路）会再遇怪。
 * 小怪不因当天已击杀而消失。BOSS 仍需手动点，不会被当成小怪开战。
 * 不改 cmd 协议，不改战斗核心。
 *
 * 倒计时是伪静态；CD_SEC=0 表示无开战等待，打死后也不加刷新冷却。
 * BOSS、非副本地图、主城、VIP 练级区不走这里。PHP 5.6。
 */
require_once __DIR__ . '/PlayerDb.php';
require_once __DIR__ . '/IceTower.php';

class FubenAutoAtk
{
    /** 与 VIP 练级区 ruyi_vip_refresh 相同：1–100 中不超过此值则主动开战 */
    const ATK_CHANCE = 100;

    /**
     * 开战倒计时秒数。0 = 进格/刷新后立刻可开战（当前「小怪没有冷却」）。
     * 改成大于 0 时，倒计时仍是伪静态，随玩家刷新页面更新。
     */
    const CD_SEC = 0;

    /** 场景「刷新」链接的 npc 标记，仍走页面 2，用来和「返回游戏」区分 */
    const REFRESH_NPC = 'fb_aa_refresh';

    /** 测试用：不为 null 时当作 mt_rand(1,100) 的结果，测完应复位 */
    public static $testRoll = null;

    /** 测试用：为 true 时不真正 include xy010，只记标记 */
    public static $testNoXy010 = false;

    /** 本请求已判定要主动开战，由 xy002 取出战斗页后结束场景渲染 */
    private static $fightStarted = false;
    private static $fightHtml = '';

    /** 本请求是进格/刷新触发但未开战（未掷中或倒计时未到），可显示倒计时文案 */
    private static $showCountdown = false;

    /**
     * 整张地图都是副本内场的 dtx。
     * 不含：54 金兜山（洞外山野）、75/96 VIP 区、主城、水帘所在的傲来国其它格子。
     */
    private static $DTX_ALL = array(
        33, // 斩妖台
        34, // 老君炉一层
        45, // 变异竹林
        46, // 白骨陵墓
        47, // 枉死城
        48, // 瑶池
        49, // 冰晶塔
        50, // 波月洞内场
        51, // 压龙洞
        52, // 莲花洞
        53, // 金兜洞内场
        55, // 翠云山 / 芭蕉洞（当前库里的副本图）
        57, // 盘丝洞
        81, // 通天水府（当前无普通小怪）
        98, // 老君炉二层
        56, // 小雷音寺内场
        80, // 芭蕉洞内场
        82, // 盘丝洞内场
        99, // 囚灵无日峰迷宫
        100, // 血池之涧
        101, // 风沙岔道
        102, // 枯木野林
        103, // 亡灵骨地
        104, // 嚎泣幽洞
        105, // 双龙桥（离开枢纽）
        107, // 狮驼洞内场
        109, // 连环洞内场
    );

    /** 水帘洞天内场（傲来 dtx=24 的洞内格，不含照海亭/仙石涧入口） */
    private static $SLDT_DTY = array(
        // 只含洞内格；马帅洞(21)、朝阳洞(23)是傲来野外，不开战
        26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 44, 45,
    );

    /**
     * 各内场目前 gw 脚本刷出的普通小怪（不含区域 boss.php 的 $bosid）。
     * 冰晶塔由 IceTower::$ROOM_MOBS 单独处理。
     */
    private static $GW_MOBS = array(
        33 => array(array(384, '游荡妖魂')),
        34 => array(array(386, '蟠璃'), array(387, '蟠龙')),
        45 => array(array(419, '紫竹战士')),
        46 => array(array(398, '腐尸怪'), array(399, '僵尸怪')),
        47 => array(array(421, '孤魂'), array(422, '厉鬼')),
        48 => array(array(423, '鲤鱼精')),
        50 => array(array(395, '野山妖')),
        51 => array(array(407, '狐狸精'), array(411, '野獾精')),
        52 => array(array(401, '豹妖'), array(402, '猫妖')),
        53 => array(array(431, '独角牛精'), array(432, '短尾牛精')),
        55 => array(array(436, '芭蕉怪')),
        57 => array(array(438, '人面蛛妖')),
    );

    public static function isInterior($dtx, $dty)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if ($dtx === 24) {
            return in_array($dty, self::$SLDT_DTY, true);
        }
        // 洞口不自动开战；内图走动才遇巡逻妖将/巡逻豹妖
        if ($dtx === 107 || $dtx === 109) {
            return $dty !== 0;
        }
        // 通天水府大门不自动开战；内图走动才遇守卫
        if ($dtx === 81) {
            return $dty !== 0;
        }
        // 斩妖台两间密牢落地不立刻开战
        if ($dtx === 33) {
            return $dty !== 90 && $dty !== 91;
        }
        // 枉死门不自动开战；内图走动才遇怨魂
        if ($dtx === 47) {
            return $dty !== 0;
        }
        // 白骨陵墓大墓室不自动开战
        if ($dtx === 46) {
            return $dty !== 0;
        }
        // 波月洞绣房本轮走进不打；金塔在 25,26 不是内场
        if ($dtx === 50) {
            return $dty !== 21;
        }
        // 莲花洞、压龙洞本轮走路不遇小怪
        if ($dtx === 52 || $dtx === 51) {
            return false;
        }
        // 芭蕉/小雷音/盘丝：大门、寺门、洞门不自动开战
        if ($dtx === 80 || $dtx === 56 || $dtx === 82) {
            return $dty !== 0;
        }
        // 翠云山官方落地格没有走动开战
        if ($dtx === 55) {
            return false;
        }
        if ($dtx === 115 || $dtx === 116 || $dtx === 117) {
            return $dty !== 0;
        }
        if ($dtx === 118) {
            return false;
        }
        if ($dtx === 119) {
            return $dty !== 0;
        }
        if ($dtx === 120 || $dtx === 122 || $dtx === 124) {
            return false;
        }
        if ($dtx === 121) {
            return $dty >= 3;
        }
        if ($dtx === 123) {
            return $dty >= 1 && $dty <= 11;
        }
        // 三连穴：门口不开战，前殿一侧内图遇狂兔精；毛颖山外图不开战
        if ($dtx === 125) {
            return $dty !== 0;
        }
        if ($dtx === 126 || $dtx === 127 || $dtx === 128) {
            return false;
        }
        // 龙渊：门口和后崖不开战，神龙大厅一侧遇龙神护卫
        if ($dtx === 129) {
            return $dty >= 2;
        }
        // 千佛殿：仅官方点名的佛道、千僧堂、辩经堂遇试炼佛陀
        if ($dtx === 130) {
            return $dty === 5 || $dty === 8 || $dty === 9;
        }
        // 慈悲渡：渡船遇引渡童子，滚浪飞流遇滔天巨浪；门口和达善路不开
        if ($dtx === 131) {
            return $dty >= 2;
        }
        if ($dtx === 132) {
            return false;
        }
        // 盘龙：左右龙椎骨道、磷火浮桥遇燃烧的浊气；门口、血池、龙庭不开
        if ($dtx === 133) {
            return ($dty >= 1 && $dty <= 6) || $dty === 8;
        }
        if ($dtx === 134 || $dtx === 138) {
            return false;
        }
        // 古树迷雾：路上可见浊气黑衣贼；进门浓雾由 772 处理
        if ($dtx === 135) {
            return true;
        }
        // 永灵厂：门口/甬道/仓库可遇黑衣贼或哨兵；大厅矿工是对话站桩
        if ($dtx === 136) {
            return $dty === 0 || $dty === 2 || $dty === 6;
        }
        // 上古墓地：墓道遇嗜血灵妖；门口、券门、墓室不开
        if ($dtx === 137) {
            return $dty >= 1 && $dty <= 5;
        }
        if ($dtx === 139) {
            return false;
        }
        if ($dtx === 140) {
            return $dty === 2 || $dty === 3;
        }
        if ($dtx === 141) {
            return false;
        }
        return in_array($dtx, self::$DTX_ALL, true);
    }

    /**
     * 当前格子是否有会主动开战的普通小怪。
     * @return array|null array('id'=>int,'name'=>string) 或 null
     */
    public static function peekMinion($dtx, $dty, $pid)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!self::isInterior($dtx, $dty)) {
            return null;
        }
        if ($dtx === IceTower::DTX) {
            return self::peekIceTower($dty, $pid);
        }
        $align = self::peekAlign($dtx, $dty, $pid);
        if ($align !== null) {
            return $align;
        }
        // 该 dtx 已按官方逐格登记小怪时，没有登记的格子不开战（例如池塘边、兵器房、水府大门）
        if (self::hasAlignMobs($dtx)) {
            return null;
        }
        if (!isset(self::$GW_MOBS[$dtx])) {
            return null;
        }
        $list = self::$GW_MOBS[$dtx];
        if (!$list) {
            return null;
        }
        $pick = $list[0];
        return array('id' => (int)$pick[0], 'name' => $pick[1]);
    }

    private static function peekAlign($dtx, $dty, $pid = 0)
    {
        $fa = __DIR__ . '/FubenAlign.php';
        if (!is_file($fa)) {
            return null;
        }
        require_once $fa;
        if (!class_exists('FubenAlign', false)) {
            return null;
        }
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        if (method_exists('FubenAlign', 'peekMobs')) {
            $hit = FubenAlign::peekMobs($dtx, $dty, $pid);
            if ($hit) return $hit;
            // peekMobs 已接管该图时不再回落到第一份目录
            if (FubenAlign::hasMobsCatalog($dtx)) return null;
        }
        foreach (FubenAlign::instances() as $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            if (empty($row['mobs'][$dty])) continue;
            $def = $row['mobs'][$dty];
            $mid = (int)$def[0];
            $name = isset($def[2]) ? $def[2] : '小怪';
            if (!empty($row['countdown'][$dty])) {
                $name = $row['countdown'][$dty];
            }
            return array('id' => $mid, 'name' => $name);
        }
        return null;
    }

    /** 该图是否已有官方逐格小怪表（有则不再回退到整图旧 gw 小怪） */
    private static function hasAlignMobs($dtx)
    {
        $fa = __DIR__ . '/FubenAlign.php';
        if (!is_file($fa) || !class_exists('FubenAlign', false)) {
            if (is_file($fa)) {
                require_once $fa;
            }
            if (!class_exists('FubenAlign', false)) {
                return false;
            }
        }
        $dtx = (int)$dtx;
        foreach (FubenAlign::instances() as $row) {
            if ((int)$row['dtx'] !== $dtx) continue;
            if (!empty($row['use_align_mobs'])) return true;
            if (!empty($row['mobs'])) return true;
        }
        return false;
    }

    private static function isIceBossRoom($dty)
    {
        foreach (IceTower::$BOSSES as $def) {
            if ((int)$def[0] === (int)$dty) {
                return true;
            }
        }
        return false;
    }

    private static function peekIceTower($dty, $pid)
    {
        $dty = (int)$dty;
        $pid = (int)$pid;
        if (!IceTower::active($pid)) {
            return null;
        }
        // 西阁/东阁既有小怪也有 BOSS：小怪仍主动开战，BOSS 本身不走这里。
        // 当天已击杀也不清小怪，重走仍会遇怪。
        if (isset(IceTower::$ROOM_MOBS[$dty])) {
            $def = IceTower::$ROOM_MOBS[$dty];
            $mid = (int)$def[0];
            $names = array(
                90040 => '石佛怪',
                90047 => '石佛怪',
                90041 => '光明守护者',
                90048 => '光明守护者',
                90042 => '黑暗守护者',
            );
            $name = isset($names[$mid]) ? $names[$mid] : '石佛怪';
            return array('id' => $mid, 'name' => $name);
        }
        if (self::isIceBossRoom($dty)) {
            return null;
        }
        // 塔阶等无 ROOM_MOBS 的枢纽：官方也会对石佛怪倒计时开战
        if (isset(IceTower::$COUNTDOWN[$dty]) && IceTower::$COUNTDOWN[$dty] === '石佛怪') {
            return array('id' => 90047, 'name' => '石佛怪');
        }
        return null;
    }

    private static function remain($pid, $dtx, $dty)
    {
        $pid = (int)$pid;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $roomX = (int)PlayerDb::get($pid, 'fb_aa_x', '-1');
        $roomY = (int)PlayerDb::get($pid, 'fb_aa_y', '-1');
        $start = (int)PlayerDb::get($pid, 'fb_aa_start', '0');
        if ($roomX !== $dtx || $roomY !== $dty || $start <= 0) {
            $start = time();
            PlayerDb::set($pid, 'fb_aa_x', (string)$dtx);
            PlayerDb::set($pid, 'fb_aa_y', (string)$dty);
            PlayerDb::set($pid, 'fb_aa_start', (string)$start);
        }
        $remain = self::CD_SEC - (time() - $start);
        if ($remain < 0) {
            $remain = 0;
        }
        return $remain;
    }

    private static function roll()
    {
        if (self::$testRoll !== null) {
            return (int)self::$testRoll;
        }
        return mt_rand(1, 100);
    }

    /** 玩家主动点了场景上的「刷新」（npc 标记，clj 仍是 2） */
    public static function isRefreshClick()
    {
        $npcc = isset($GLOBALS['npcc']) ? $GLOBALS['npcc'] : '';
        return (string)$npcc === self::REFRESH_NPC;
    }

    /** 本请求是走出口/进入某处（xy003–006 或 move_handler） */
    public static function isMoveClick()
    {
        $cmdd = isset($GLOBALS['cmdd']) ? (int)$GLOBALS['cmdd'] : 0;
        if ($cmdd === 3 || $cmdd === 4 || $cmdd === 5 || $cmdd === 6) {
            return true;
        }
        if (!empty($GLOBALS['moveDirection'])) {
            return true;
        }
        return false;
    }

    /** 从别的格子来到本格（传送门、进副本等也会改坐标） */
    public static function justArrived($pid, $dtx, $dty)
    {
        $sx = PlayerDb::get($pid, 'fb_aa_seen_x', '');
        $sy = PlayerDb::get($pid, 'fb_aa_seen_y', '');
        if ($sx === '' || $sx === null) {
            return true;
        }
        return ((int)$sx !== (int)$dtx) || ((int)$sy !== (int)$dty);
    }

    public static function markSeen($pid, $dtx, $dty)
    {
        PlayerDb::set($pid, 'fb_aa_seen_x', (string)(int)$dtx);
        PlayerDb::set($pid, 'fb_aa_seen_y', (string)(int)$dty);
    }

    /**
     * 只有走进本格或点刷新才允许掷骰开战。
     * 战斗返回、其它页面返回、普通重载：seen 已是本格且不是刷新/移动。
     */
    public static function isTriggerRequest($pid, $dtx, $dty)
    {
        if (self::isRefreshClick()) {
            return true;
        }
        if (self::isMoveClick()) {
            return true;
        }
        if (self::justArrived($pid, $dtx, $dty)) {
            return true;
        }
        return false;
    }

    /**
     * 场景渲染入口：若本请求应主动开战，在服务端载入 xy010 并返回 true（调用方不再画场景）。
     * 无论是否开战，都会记下当前格子，避免打完返回被当成「刚走进来」。
     */
    public static function maybeStartFight($dtx, $dty, $pid)
    {
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        self::$showCountdown = false;
        self::$fightStarted = false;
        self::$fightHtml = '';
        // 进入斩妖台的第二波幽魂在入口 23,29 续打（入口不是内场）
        if (class_exists('FubenAlign', false) || is_file(__DIR__ . '/FubenAlign.php')) {
            require_once __DIR__ . '/FubenAlign.php';
            if (method_exists('FubenAlign', 'emgcMaybeFight') && $dtx === 141) {
                $hit = FubenAlign::emgcMaybeFight($pid, $dty);
                self::markSeen($pid, $dtx, $dty);
                if ($hit) {
                    if (!empty($hit['need']) && (int)$hit['need'] > 1) {
                        $GLOBALS['gb_force_count'] = (int)$hit['need'];
                    }
                    return self::startFight((int)$hit['id'], $pid);
                }
                return false;
            }
            if (method_exists('FubenAlign', 'zytPendingEnterWave') && FubenAlign::zytPendingEnterWave($pid)) {
                FubenAlign::zytBeginEnterWave($pid);
                $GLOBALS['gb_force_count'] = 2;
                return self::startFight(90141, $pid);
            }
            if (method_exists('FubenAlign', 'gateEnterPending') && FubenAlign::gateEnterPending($pid, 'bglm')) {
                FubenAlign::gateEnterBeginWave($pid, 'bglm');
                $GLOBALS['gb_force_count'] = 3;
                return self::startFight(90205, $pid);
            }
            if (method_exists('FubenAlign', 'gateEnterPending') && FubenAlign::gateEnterPending($pid, 'byd')) {
                FubenAlign::gateEnterBeginWave($pid, 'byd');
                $GLOBALS['gb_force_count'] = 3;
                return self::startFight(90206, $pid);
            }
        }
        $mob = self::peekMinion($dtx, $dty, $pid);
        $trigger = ($mob !== null) && self::isTriggerRequest($pid, $dtx, $dty);
        self::markSeen($pid, $dtx, $dty);
        if (!$trigger) {
            return false;
        }
        $remain = self::remain($pid, $dtx, $dty);
        if ($remain > 0) {
            self::$showCountdown = true;
            return false;
        }
        // 老君炉：困难走进不开战；普通一层约四成、二层经常但非必遇。不改全局 ATK_CHANCE（冰晶塔等仍 100%）。
        $chance = self::ATK_CHANCE;
        if (class_exists('FubenAlign', false) || is_file(__DIR__ . '/FubenAlign.php')) {
            require_once __DIR__ . '/FubenAlign.php';
            if (method_exists('FubenAlign', 'ljlHardRunning') && FubenAlign::ljlHardRunning($pid)
                && (!method_exists('FubenAlign', 'ljlOrdinaryRunning') || !FubenAlign::ljlOrdinaryRunning($pid))
                && ($dtx === 34 || $dtx === 98)) {
                return false;
            }
            if (method_exists('FubenAlign', 'ljlAtkChance') && ($dtx === 34 || $dtx === 98)) {
                $chance = (int)FubenAlign::ljlAtkChance($dtx);
            }
        }
        if (self::roll() > $chance) {
            self::$showCountdown = true;
            return false;
        }
        if (!empty($mob['need']) && (int)$mob['need'] > 1) {
            $GLOBALS['gb_force_count'] = (int)$mob['need'];
        }
        return self::startFight((int)$mob['id'], $pid);
    }

    public static function startFight($mid, $wjid)
    {
        $mid = (int)$mid;
        $wjid = (int)$wjid;
        $GLOBALS['npcc'] = $mid;
        $GLOBALS['wjid'] = $wjid;
        if (self::$testNoXy010) {
            self::$fightHtml = '<!--FB_AA_FIGHT:' . $mid . '-->';
            self::$fightStarted = true;
            return true;
        }
        $npcc = $mid;
        $a1 = isset($GLOBALS['a1']) ? $GLOBALS['a1'] : '';
        $cmid = isset($GLOBALS['cmid']) ? $GLOBALS['cmid'] : 0;
        $cdid = isset($GLOBALS['cdid']) ? $GLOBALS['cdid'] : array('');
        $clj = isset($GLOBALS['clj']) ? $GLOBALS['clj'] : array('');
        $npc = isset($GLOBALS['npc']) ? $GLOBALS['npc'] : array('');
        $zsspd = isset($GLOBALS['zsspd']) ? $GLOBALS['zsspd'] : 0;
        $fp = isset($GLOBALS['fp']) ? $GLOBALS['fp'] : null;

        // 先交还场景页持有的锁，再载入会自行加锁的 xy010（同 xy763 开战）。
        // 没有持锁时不要 include jsini，否则会打出「服务器开小差了」。
        if ($zsspd == 1 && is_resource($fp) && is_file('./ini/jsini.php')) {
            include './ini/jsini.php';
            $GLOBALS['zsspd'] = $zsspd;
            $GLOBALS['fp'] = $fp;
        }
        if (is_file('./ini/user_ini.php')) {
            include './ini/user_ini.php';
            if (isset($iniFile) && is_object($iniFile)) {
                $iniFile->updItem('最后页面id', array('页面id' => 7));
            }
        }
        ob_start();
        include './template/xy010.php';
        self::$fightHtml = ob_get_clean();
        self::$fightStarted = true;
        $GLOBALS['cmid'] = $cmid;
        $GLOBALS['cdid'] = $cdid;
        $GLOBALS['clj'] = $clj;
        $GLOBALS['npc'] = $npc;
        $GLOBALS['npcc'] = $npcc;
        $GLOBALS['zsspd'] = isset($zsspd) ? $zsspd : 0;
        $GLOBALS['fp'] = isset($fp) ? $fp : null;
        return true;
    }

    /** xy002 在 mapid 之后调用：若已开战则输出战斗页并返回 true，不再画场景和底栏。 */
    public static function takeFightHtml()
    {
        if (!self::$fightStarted) {
            return false;
        }
        echo self::$fightHtml;
        self::$fightStarted = false;
        self::$fightHtml = '';
        return true;
    }

    public static function fightStarted()
    {
        return self::$fightStarted;
    }

    public static function fightHtml()
    {
        return self::$fightHtml;
    }

    /**
     * 处理 gw 输出。开战已改为服务端进入 xy010，不再依赖 JS / 隐藏锚点。
     */
    public static function emitMonsters($html, $dtx, $dty, $pid, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc)
    {
        return $html === null ? '' : $html;
    }

    /**
     * 仅在「进格/刷新」触发但未开战时显示倒计时（无 JS，避免无脚本的 WAP 被跳转卡住）。
     */
    public static function countdownHtml($dtx, $dty, $pid)
    {
        if (!self::$showCountdown) {
            return '';
        }
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $pid = (int)$pid;
        $mob = self::peekMinion($dtx, $dty, $pid);
        if ($mob === null) {
            return '';
        }
        $remain = self::remain($pid, $dtx, $dty);
        $name = $mob['name'];
        if ($dtx === IceTower::DTX) {
            return '-' . $remain . '秒后' . $name . '将会发起战斗！<br/>';
        }
        return $remain . '秒后' . $name . '将会发起战斗！<br/>';
    }
}
