<?php
/**
 * 109 级转生【转生】-轮回转世。
 * 按参考服 2026-12-10 的实录接进本服：材料不够时用地府、天宫、傲来的金豆兑换补齐。
 * 阶段存在 player_kv.zz109。0 未开始，99 已在凌霄宝殿转生为散仙。
 * PHP 5.6。
 */
class Zhuanzhi109
{
    const N_ZGL = 21;
    const N_LUN = 91910;
    const N_DIZANG = 91911;
    const N_YAN = 91912;
    const N_BASHE = 91913;
    const N_NIAO = 91914;
    const N_SONG = 91915;
    const N_TIEGUAN = 91916;
    const N_JIEXIN = 91918;
    const N_YUDI = 91919;
    const N_TAIBAI = 91920;
    const N_SHEN = 91921;
    const N_HUA = 91922;
    const N_AQI = 91923;
    const N_SHAN = 91924;
    const N_YU = 91925;
    const N_CHEN = 91926;
    const N_KING = 91927;
    const N_LAO = 91928;
    const N_GUAN = 91929;
    const N_AO = 91930;
    const N_ELDER = 91931;
    const N_SHOP_DF = 91980;
    const N_SHOP_TG = 91981;
    const N_SHOP_AL = 91982;
    const N_TONGUE = 91960;
    const N_MIRROR = 91961;
    const N_CHIP = 91962;
    const N_DEW1 = 91963;
    const N_DEW2 = 91964;
    const N_DEW3 = 91965;
    const N_DEW4 = 91966;
    const N_YAO = 91967;
    const N_SWORD = 91970;
    const N_LEI = 91971;
    const N_SHUI = 91972;
    const N_HUOPEARL = 91973;
    const N_STONE = 91974;
    const N_WENLINK = 91975;

    const M_SHE = 91940;
    const M_ZHENG = 91941;
    const M_FAN = 91942;
    const M_JIAN = 91943;
    const M_NIAO = 91950;
    const M_FOX = 91951;
    const M_CLONE = 91952;
    const M_TREE = 91953;
    const M_BRANCH = 91954;
    const M_CHI = 91955;
    const M_LU = 91956;
    const M_GUI = 91957;
    const M_WEN = 91958;

    public static function stage($pid) { return (int)PlayerDb::get($pid, 'zz109', '0'); }
    public static function setStage($pid, $s) { PlayerDb::set($pid, 'zz109', (string)(int)$s); }
    public static function kv($pid, $k, $d = '0') { return PlayerDb::get($pid, $k, $d); }
    public static function setKv($pid, $k, $v) { PlayerDb::set($pid, $k, (string)$v); }

    private static function lv($pid)
    {
        if (!function_exists('pv_info')) {
            $p = dirname(__DIR__) . '/Game/Item/player_view.php';
            if (is_file($p)) require_once $p;
        }
        $i = function_exists('pv_info') ? pv_info($pid) : array();
        return isset($i['等级']) ? (int)$i['等级'] : 0;
    }

    private static function who($pid)
    {
        if (!function_exists('pv_info')) {
            $p = dirname(__DIR__) . '/Game/Item/player_view.php';
            if (is_file($p)) require_once $p;
        }
        $i = function_exists('pv_info') ? pv_info($pid) : array();
        return isset($i['玩家名字']) ? $i['玩家名字'] : '你';
    }

    private static function mpName($pid)
    {
        if (!function_exists('pv_info')) return '本门';
        $i = pv_info($pid);
        $mp = isset($i['门派']) ? (int)$i['门派'] : 0;
        if (class_exists('Hxxy\\Module\\Menpai\\Gate')) {
            $n = \Hxxy\Module\Menpai\Gate::ming($mp);
            if ($n !== '') return $n;
        }
        return '本门';
    }

    private static function link($text, $page, $arg = 0, $extra = '')
    {
        if (!function_exists('iv_link')) {
            $p = dirname(__DIR__) . '/Game/Item/item_view.php';
            if (is_file($p)) require_once $p;
        }
        return function_exists('iv_link') ? iv_link($text, $page, $arg, $extra) : $text;
    }

    private static function foot()
    {
        return self::link('返回游戏', 2, 0, '') . '<br/>';
    }

    private static function go($label, $dtx, $dty, $fee)
    {
        return self::link($label, 313, 'zz109_' . (int)$dtx . '_' . (int)$dty . '_' . (int)$fee) . '<br/>';
    }

    public static function known($id)
    {
        $id = (int)$id;
        return ($id >= 91910 && $id <= 91982) || $id === self::N_ZGL;
    }

    public static function handleTalk($pid, $legacy, $nid)
    {
        $id = (int)$legacy;
        if ($id !== self::N_ZGL && !self::known($id)) return null;
        return self::speak($pid, $id);
    }

    public static function handleNpc($pid, $legacy, $nid)
    {
        $id = (int)$legacy;
        if ($id === self::N_ZGL || !self::known($id)) return null;
        return self::speak($pid, $id);
    }

    public static function renderNpcMenu($pid, $legacy, $npcDefId)
    {
        if ((int)$legacy !== self::N_ZGL && (int)$npcDefId !== 1005) return;
        if (self::stage($pid) >= 99) return;
        if (self::lv($pid) < 109 && self::stage($pid) === 0) return;
        echo self::link('【转生】-轮回转世', 7, (int)$legacy, '&&zz109=1') . '<br/>';
    }

    public static function renderBanner($pid)
    {
        $s = self::stage($pid);
        $lv = self::lv($pid);
        if ($s === 0 && $lv >= 109) {
            echo '【重要】您已经达到109级，不转生无法继续升级！请到长安十字街头找张果老进行转生。<br/>';
            return;
        }
        if ($s > 0 && $s < 99) {
            echo '【转生】' . self::taskLine($s) . '<br/>';
        }
    }

    public static function taskLine($s)
    {
        $s = (int)$s;
        $map = array(
            1 => '【到地府轮回司和轮转王说话】',
            2 => '【收集30个恶果3个善果】',
            3 => '【收集【勾魂】x3【引魄】x3】',
            4 => '【回阎罗宝殿和阎罗王对话】',
            5 => '【去拔舌地狱和拔舌司狱官对话，收集断舌头x3】',
            6 => '【鸟嘴大元帅府打败鸟嘴大元帅，取勾玉碎片】',
            7 => '【收集〖火眼〗x2〖金睛〗x2交给剪刀地狱宋帝王】',
            8 => '【将镜子放置在剪刀地狱等九尾狐】',
            9 => '【打败九尾狐】',
            10 => '【打败九尾狐分身9次】',
            11 => '【望乡台杀掉九尾狐】',
            12 => '【铁树地狱和铁树司狱官对话】',
            13 => '【打败铁树之灵】',
            14 => '【打败铁树树枝】',
            15 => '【再打败铁树之灵，取勾玉碎片】',
            16 => '【铁树地狱获取勾玉碎片】',
            17 => '【回阎罗宝殿和阎罗王对话】',
            18 => '【天宫接引殿和接引仙子说话】',
            19 => '【去凌霄宝殿和玉帝对话】',
            20 => '【去凌霄宝殿和太白金星对话】',
            21 => '【紫微宫和神瑛侍卫对话】',
            22 => '【去御花园和百花仙子对话，收集甘露x4、瑶池仙露x1】',
            23 => '【寻找【烈焰火羽】x8【逆鳞】x8【灵晶】x8】',
            24 => '【到傲来国找阿七婆，收集【琉璃】x1】',
            25 => '【去花果山后山和山神对话，杀死赤蝴、鹿蜀、旋龟】',
            26 => '【使用宝剑放置雷、水、火三颗灵珠】',
            27 => '【到仙石涧拿玉魂碎片】',
            28 => '【到宝象国北街找渔夫】',
            29 => '【太极殿和大臣说话】',
            30 => '【和宝象国国王说话】',
            31 => '【天宫兜率宫和太上老君说话】',
            32 => '【普陀山潮音洞和观音菩萨说话】',
            33 => '【龙宫正殿和敖广说话】',
            34 => '【宝象国华盖殿和宝象国王说话】',
            35 => '【到漯池和佝偻的老人说话】',
            36 => '【进入九天伏魔阵杀掉瘟魔】',
            37 => '【和宝象国国王说话，领取玉魂碎片】',
            38 => '【和凌霄宝殿的玉皇大帝对话】',
        );
        return isset($map[$s]) ? $map[$s] : '【转生】轮回转世';
    }

    /** 允许的传送落点。费用写在链接里，这里再对一遍，避免被改去别的地方。 */
    public static function travel($pid, $arg)
    {
        $arg = (string)$arg;
        if ($arg === 'zz109_lv') return array(0, 0, -1);
        if (!preg_match('/^zz109_(\d+)_(\d+)_(\d+)$/', $arg, $m)) return null;
        $dtx = (int)$m[1];
        $dty = (int)$m[2];
        $fee = (int)$m[3];
        $ok = array(
            '22_6' => 0, '22_5' => 0, '22_4' => 0, '22_2' => 0, '22_18' => 0,
            '422_0' => 0, '423_0' => 0, '424_0' => 0, '425_0' => 0, '426_0' => 0,
            '23_0' => 20000, '23_3' => 0, '23_14' => 0, '23_22' => 0, '23_24' => 20000,
            '24_0' => 0, '24_1' => 0, '24_7' => 0,
            '25_10' => 0, '25_8' => 0, '25_6' => 0, '25_31' => 0, '25_0' => 100000,
            '13_3' => 0, '2_5' => 0, '1_0' => 0,
        );
        $key = $dtx . '_' . $dty;
        if (!isset($ok[$key])) return null;
        if ($fee !== (int)$ok[$key] && $fee !== 0) return null;
        if ((int)$ok[$key] > 0 && $fee !== (int)$ok[$key]) return null;
        return array($dtx, $dty, $fee);
    }

    public static function hidden($pid, $legacy, $dtx, $dty)
    {
        $id = (int)$legacy;
        // 十字街头的张果老是常驻传送，转生只在他的对话里加菜单，不能把他从地图上藏掉。
        if ($id === self::N_ZGL) return false;
        if (!self::known($id) && !self::isMonster($id)) return false;
        $s = self::stage($pid);
        if ($s >= 99 || $s <= 0) return true;
        if ($id === self::N_SHOP_DF) return !($s >= 2 && $s <= 16);
        if ($id === self::N_SHOP_TG) return !($s >= 18 && $s <= 23);
        if ($id === self::N_SHOP_AL) return $s !== 24;
        if ($id === self::M_SHE) return $s !== 2;
        if ($id === self::M_ZHENG || $id === self::M_FAN) return $s !== 7;
        if ($id === self::M_JIAN) return !($s >= 13 && $s <= 15);
        if ($id === self::M_CLONE) return $s !== 10;
        if ($id === self::M_FOX) return $s !== 11;
        if ($id === self::M_TREE) return !($s === 13 || $s === 15);
        if ($id === self::M_BRANCH) return $s !== 14;
        if ($id === self::M_CHI || $id === self::M_LU || $id === self::M_GUI) return $s !== 25;
        if ($id === self::N_WENLINK || $id === self::M_WEN) return !($s === 36 && (int)self::kv($pid, 'zz109_open', '0') === 1);
        $show = array(
            self::N_LUN => array(1),
            self::N_DIZANG => array(2, 3),
            self::N_YAN => array(4, 17),
            self::N_BASHE => array(5),
            self::N_TONGUE => array(5),
            self::N_NIAO => array(6),
            self::N_SONG => array(7, 12),
            self::N_MIRROR => array(8, 9, 10),
            self::N_JIEXIN => array(18),
            self::N_YUDI => array(19, 38),
            self::N_TAIBAI => array(20),
            self::N_SHEN => array(21, 23),
            self::N_HUA => array(22),
            self::N_DEW1 => array(22),
            self::N_DEW2 => array(22),
            self::N_DEW3 => array(22),
            self::N_DEW4 => array(22),
            self::N_YAO => array(22),
            self::N_AQI => array(24),
            self::N_SHAN => array(25, 26),
            self::N_SWORD => array(26),
            self::N_LEI => array(26),
            self::N_SHUI => array(26),
            self::N_HUOPEARL => array(26),
            self::N_STONE => array(27),
            self::N_YU => array(28),
            self::N_CHEN => array(29),
            self::N_KING => array(30, 34, 37),
            self::N_LAO => array(31),
            self::N_GUAN => array(32),
            self::N_AO => array(33),
            self::N_ELDER => array(35, 36),
            self::N_TIEGUAN => array(12, 13),
            self::N_CHIP => array(16),
        );
        if (!isset($show[$id])) return true;
        return !in_array($s, $show[$id], true);
    }

    private static function isMonster($id)
    {
        return in_array((int)$id, array(self::M_SHE, self::M_ZHENG, self::M_FAN, self::M_JIAN, self::M_NIAO, self::M_FOX, self::M_CLONE, self::M_TREE, self::M_BRANCH, self::M_CHI, self::M_LU, self::M_GUI, self::M_WEN), true);
    }

    public static function attachSceneNpcs($npcs, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $add = array();
        $put = function ($id, $name, $cmd) use (&$add, &$npcs) {
            if (strpos($name, '转生') !== false) {
                $plain = str_replace(array('〖转生〗', '【转生】', '『转生』'), '', $name);
                $also = array($plain);
                if ($plain === '玉帝') $also[] = '玉皇大帝';
                if ($plain === '地藏王菩萨') $also[] = '地藏王';
                foreach ($npcs as $i => $n) {
                    $nm = isset($n['name']) ? (string)$n['name'] : '';
                    $nm = str_replace(array('〖转生〗', '【转生】', '『转生』'), '', $nm);
                    if ($nm === '') continue;
                    foreach ($also as $a) {
                        if ($a !== '' && ($nm === $a || strpos($nm, $a) !== false)) {
                            unset($npcs[$i]);
                            break;
                        }
                    }
                }
                $npcs = array_values($npcs);
            }
            $add[] = array('id' => $id, 'name' => $name, 'cmd' => $cmd, 'color' => 'blue', 'pos' => 'below_img');
        };
        if ($dtx === 22 && $dty === 6) $put(self::N_LUN, '〖转生〗轮转王', 7);
        if ($dtx === 22 && $dty === 5) $put(self::N_DIZANG, '〖转生〗地藏王菩萨', 7);
        if ($dtx === 22 && $dty === 4) $put(self::N_YAN, '〖转生〗阎罗王', 7);
        if ($dtx === 22 && $dty === 2) {
            $put(self::N_SHOP_DF, '〖转生〗地府兑换', 7);
        }
        if ($dtx === 22 && $dty === 18) $put(self::M_FOX, '九尾狐', 10);
        if ($dtx === 422 && $dty === 0) {
            $put(self::N_BASHE, '〖转生〗拔舌司狱官', 7);
            $put(self::N_TONGUE, '[感叹号]断舌头', 7);
            $put(self::M_SHE, '长舌鬼', 10);
        }
        if ($dtx === 426 && $dty === 0) $put(self::N_NIAO, '〖转生〗鸟嘴大元帅', 7);
        if ($dtx === 423 && $dty === 0) {
            $put(self::N_SONG, '〖转生〗宋帝王', 7);
            $put(self::N_MIRROR, '[感叹号]放置镜子', 7);
            $put(self::M_JIAN, '【飞舞的剪刀】', 10);
            $put(self::M_CLONE, '九尾狐分身', 10);
        }
        if ($dtx === 425 && $dty === 0) {
            $put(self::M_ZHENG, '【蒸笼鬼】', 10);
            $put(self::M_FAN, '【扇气鬼】', 10);
        }
        if ($dtx === 424 && $dty === 0) {
            $put(self::N_TIEGUAN, '〖转生〗铁树司狱官', 7);
            $put(self::N_CHIP, '[感叹号]获取勾玉碎片', 7);
            $put(self::M_TREE, '铁树之灵', 10);
            $put(self::M_BRANCH, '铁树树枝', 10);
        }
        if ($dtx === 23 && $dty === 0) {
            $put(self::N_JIEXIN, '〖转生〗接引仙子', 7);
            $put(self::N_SHOP_TG, '〖转生〗天宫兑换', 7);
        }
        if ($dtx === 23 && $dty === 3) {
            $put(self::N_YUDI, '〖转生〗玉帝', 7);
            $put(self::N_TAIBAI, '〖转生〗太白金星', 7);
        }
        if ($dtx === 23 && $dty === 14) $put(self::N_SHEN, '〖转生〗神瑛侍卫', 7);
        if ($dtx === 23 && $dty === 22) {
            $put(self::N_HUA, '〖转生〗百花仙子', 7);
            $put(self::N_DEW1, '[感叹号]长安仙泉甘露', 7);
            $put(self::N_DEW2, '[感叹号]仙石涧甘露', 7);
            $put(self::N_DEW3, '[感叹号]池塘边甘露', 7);
            $put(self::N_DEW4, '[感叹号]南海之滨甘露', 7);
            $put(self::N_YAO, '[感叹号]瑶池仙露', 7);
        }
        if ($dtx === 23 && $dty === 24) $put(self::N_LAO, '〖转生〗太上老君', 7);
        if ($dtx === 24 && $dty === 0) $put(self::N_SHOP_AL, '【傲来国装备奖励升级兑换】', 7);
        if ($dtx === 24 && $dty === 7) $put(self::N_AQI, '【转生】阿七婆', 7);
        if ($dtx === 24 && $dty === 1) {
            $put(self::N_SHAN, '【转生】山神', 7);
            $put(self::N_SWORD, '[感叹号]使用宝剑', 7);
            $put(self::M_CHI, '[感叹号]杀掉赤蝴', 10);
            $put(self::M_LU, '[感叹号]杀掉鹿蜀', 10);
            $put(self::M_GUI, '[感叹号]杀掉旋龟', 10);
            $put(self::N_LEI, '[感叹号]使用雷灵珠', 7);
            $put(self::N_SHUI, '[感叹号]使用水灵珠', 7);
            $put(self::N_HUOPEARL, '[感叹号]使用火灵珠', 7);
            $put(self::N_STONE, '[感叹号]拿起碎片', 7);
        }
        if ($dtx === 25 && $dty === 10) $put(self::N_YU, '〖转生〗渔夫', 7);
        if ($dtx === 25 && $dty === 8) $put(self::N_CHEN, '【转生】大臣', 7);
        if ($dtx === 25 && $dty === 6) $put(self::N_KING, '【转生】宝象国国王', 7);
        if ($dtx === 13 && $dty === 3) $put(self::N_GUAN, '【转生】观音菩萨', 7);
        if ($dtx === 2 && $dty === 5) $put(self::N_AO, '【转生】东海龙王敖广', 7);
        if ($dtx === 25 && $dty === 31) {
            $put(self::N_ELDER, '〖转生〗佝偻的老人', 7);
            $put(self::M_WEN, '[感叹号]杀掉瘟魔', 10);
        }
        if (!$add) return $npcs;
        $have = array();
        foreach ($npcs as $n) if (isset($n['id'])) $have[(int)$n['id']] = true;
        $prefix = array();
        foreach ($add as $n) if (empty($have[(int)$n['id']])) $prefix[] = $n;
        return $prefix ? array_merge($prefix, $npcs) : $npcs;
    }

    public static function monster($id)
    {
        $id = (int)$id;
        $row = array(
            self::M_SHE => array('长舌鬼', 181, 527037, 61303, 60343, 10343, 10307, 6198, 12090),
            self::M_ZHENG => array('【蒸笼鬼】', 253, 1221273, 1822, 481, 10480, 10430, 15322, 18000),
            self::M_FAN => array('【扇气鬼】', 253, 1461273, 1822, 481, 7147, 7096, 19651, 18000),
            self::M_JIAN => array('【飞舞的剪刀】', 253, 901273, 1822, 481, 19369, 19318, 9772, 16000),
            self::M_NIAO => array('鸟嘴大元帅', 109, 11906892, 518314, 514011, 58107, 57944, 144736, 54241),
            self::M_FOX => array('九尾狐', 278, 1844244, 2001, 528, 528, 472, 24850, 18570),
            self::M_CLONE => array('九尾狐分身', 278, 1844244, 2001, 528, 528, 472, 24850, 12000),
            self::M_TREE => array('铁树之灵', 278, 5066554, 2002, 528, 2028, 1972, 85282, 38677),
            self::M_BRANCH => array('铁树树枝', 253, 3458698, 1822, 481, 480, 430, 56733, 20000),
            self::M_CHI => array('赤蝴', 500, 9297319, 3600, 950, 950, 850, 143194, 33400),
            self::M_LU => array('鹿蜀', 500, 12604759, 3600, 950, 950, 850, 205147, 33400),
            self::M_GUI => array('旋龟', 500, 12523985, 3600, 950, 950, 850, 203634, 33400),
            self::M_WEN => array('瘟魔', 680, 21569106, 4896, 1292, 1292, 1156, 347012, 45424),
        );
        if (!isset($row[$id])) return null;
        $r = $row[$id];
        return array(
            'name' => $r[0], 'lv' => $r[1], 'hp' => $r[2], 'maxhp' => $r[2],
            'mp' => 10000, 'maxmp' => 10000,
            'atk' => $r[3], 'atk_min' => $r[4], 'matk' => (int)($r[3] / 2), 'matk_min' => (int)($r[4] / 2),
            'def' => $r[5], 'def_min' => $r[6], 'mdef' => $r[5],
            'ice_atk' => 0, 'fire_atk' => 0, 'thunder_atk' => 0,
            'ice_def' => 0, 'fire_def' => 0, 'thunder_def' => 0,
            'self_heal' => $r[7], 'exp' => $r[8], 'talk' => '',
            'ind_atk' => 0, 'ind_def' => 0,
        );
    }

    public static function onKill($pid, $monsterId, $dtx)
    {
        $id = (int)$monsterId;
        if (!self::isMonster($id)) return array();
        $s = self::stage($pid);
        $out = array();
        self::ensureItems();
        if ($id === self::M_SHE && $s === 2) {
            if (mt_rand(1, 100) <= 80) $out[] = self::give($pid, '恶果', mt_rand(1, 3));
            if (mt_rand(1, 100) <= 30) $out[] = self::give($pid, '善果', 1);
        } elseif ($id === self::M_ZHENG && $s === 7) {
            if (mt_rand(1, 100) <= 80) $out[] = self::give($pid, '〖火眼〗', 1);
        } elseif ($id === self::M_FAN && $s === 7) {
            if (mt_rand(1, 100) <= 40) $out[] = self::give($pid, '〖金睛〗', 1);
        } elseif ($id === self::M_JIAN && $s >= 13 && $s <= 15 && (int)self::kv($pid, 'zz109_cut', '0') === 0) {
            self::setKv($pid, 'zz109_cut', '1');
            $out[] = self::give($pid, '【地狱剪刀】', 1);
        } elseif ($id === self::M_NIAO && $s === 6 && (int)self::kv($pid, 'zz109_niao', '0') === 0) {
            self::setKv($pid, 'zz109_niao', '1');
            $out[] = '任务:鸟嘴大元帅(1/1)';
            PlayerDb::addSilver($pid, 84139);
            $out[] = '银两+84139';
        } elseif ($id === self::M_FOX && $s === 9) {
            self::setStage($pid, 10);
            $out[] = '任务:九尾狐(1/1)';
            PlayerDb::addSilver($pid, 61732);
            $out[] = '银两+61732';
        } elseif ($id === self::M_CLONE && $s === 10) {
            $n = min(9, (int)self::kv($pid, 'zz109_foxc', '0') + 1);
            self::setKv($pid, 'zz109_foxc', (string)$n);
            $out[] = '任务:九尾狐分身(' . $n . '/9)';
            if ($n >= 9) self::setStage($pid, 11);
        } elseif ($id === self::M_FOX && $s === 11) {
            self::setStage($pid, 12);
            $out[] = '任务:九尾狐(1/1)';
            PlayerDb::addSilver($pid, 500000);
            $out[] = '银两+500000';
            $out[] = self::give($pid, '勾玉碎片', 1);
        } elseif ($id === self::M_TREE && $s === 13) {
            self::setStage($pid, 14);
            $out[] = '任务:铁树之灵(1/1)';
        } elseif ($id === self::M_BRANCH && $s === 14) {
            self::setStage($pid, 15);
            $out[] = '任务:铁树树枝(3/3)';
        } elseif ($id === self::M_TREE && $s === 15) {
            self::setStage($pid, 16);
            $out[] = '任务:铁树之灵(1/1)';
        } elseif ($id === self::M_CHI && $s === 25) {
            self::setKv($pid, 'zz109_chi', '1');
            $out[] = '任务:赤蝴(1/1)';
        } elseif ($id === self::M_LU && $s === 25) {
            self::setKv($pid, 'zz109_lu', '1');
            $out[] = '任务:鹿蜀(1/1)';
        } elseif ($id === self::M_GUI && $s === 25) {
            self::setKv($pid, 'zz109_gui', '1');
            $out[] = '任务:旋龟(1/1)';
        } elseif ($id === self::M_WEN && $s === 36) {
            self::setStage($pid, 37);
            $out[] = '任务:瘟魔(1/1)';
            PlayerDb::addSilver($pid, 0);
        }
        if ($s === 25 && (int)self::kv($pid, 'zz109_chi', '0') && (int)self::kv($pid, 'zz109_lu', '0') && (int)self::kv($pid, 'zz109_gui', '0') && self::stage($pid) === 25) {
            self::setStage($pid, 26);
        }
        $clean = array();
        foreach ($out as $line) $clean[] = str_replace('<br/>', '', $line);
        return $clean;
    }

    /** 背包里点使用。任务材料说明去处，不扣掉；善果恶果没有单独的包，苹果会回血。 */
    public static function onUse($pid, $name, $itemId)
    {
        $name = (string)$name;
        $hint = array(
            '恶果' => '恶果要交给地府翠云宫的地藏王菩萨。转生任务里收集30个。',
            '善果' => '善果要交给地府翠云宫的地藏王菩萨。转生任务里收集3个。',
            '【勾魂】' => '【勾魂】交给地藏王菩萨。鬼门关的地府兑换可以用〖金豆〗买。',
            '【引魄】' => '【引魄】交给地藏王菩萨。鬼门关的地府兑换可以用〖金豆〗买。',
            '〖火眼〗' => '〖火眼〗交给剪刀地狱的宋帝王。蒸笼鬼也会掉，地府兑换可以用〖金豆〗买。',
            '〖金睛〗' => '〖金睛〗交给剪刀地狱的宋帝王。对话里写成金精，交的是金睛。地府兑换可以用〖金豆〗买。',
            '镜子' => '把镜子放到剪刀地狱，用来引九尾狐出来。',
            '断舌头' => '断舌头交给拔舌地狱的司狱官，要3个。',
            '勾玉碎片' => '三颗勾玉碎片拿去阎罗宝殿，阎罗王用来炼地魄珠。',
            '地魄珠' => '地魄珠是地府这一关的凭据，带在身上即可。',
            '甘露' => '甘露交给御花园的百花仙子，要4份，再加1份瑶池仙露。',
            '瑶池仙露' => '瑶池仙露和四方甘露一起交给百花仙子。',
            '【烈焰火羽】' => '交给紫微宫的神瑛侍卫。接引殿的天宫兑换可以用〖金豆〗买。',
            '【逆鳞】' => '交给紫微宫的神瑛侍卫。接引殿的天宫兑换可以用〖金豆〗买。',
            '【灵晶】' => '交给紫微宫的神瑛侍卫。接引殿的天宫兑换可以用〖金豆〗买。',
            '【琉璃】' => '交给傲来国的阿七婆。北城门的傲来兑换可以用〖金豆〗买。',
            '【地狱剪刀】' => '铁树地狱如果打不动铁树之灵，可以靠这把剪刀。剪刀地狱的飞舞的剪刀会掉。',
            '玉魂碎片' => '玉魂碎片是转生的天魂材料，收齐后交给凌霄宝殿的玉帝。',
            '大苹果(绑)' => '',
        );
        if (!isset($hint[$name])) return null;
        if ($name === '大苹果(绑)') {
            if (ItemDb::consume($pid, (int)$itemId, 1, 'use', 'zz109') === false) return '你没有大苹果(绑)。<br/>';
            $db = ItemDb::conn();
            if ($db) @$db->query('UPDATE player_char SET hp = LEAST(hp_max, hp + 88888) WHERE player_id=' . (int)$pid);
            return '失去大苹果(绑)x1<br/>恢复了88888点生命。<br/>';
        }
        return $hint[$name] . '<br/>';
    }

    public static function deathTax($pid)
    {
        if ((int)PlayerDb::get($pid, 'zhuanzhi', '0') < 3) return '';
        $lv = self::lv($pid);
        if ($lv < 1) return '';
        $n = (int)round($lv * $lv * $lv * 2.5);
        if ($n < 1) return '';
        if (!class_exists('EmsyAbyss', false)) class_exists('EmsyAbyss');
        if (!class_exists('EmsyAbyss', false) || !EmsyAbyss::takeSilver($pid, $n)) {
            return '仙人之体受损。这次银两不够支付等级x等级x等级x2.5的损失。<br/>';
        }
        return '仙人之体受损，银两-' . $n . '<br/>';
    }

    private static function ensureItems()
    {
        static $done = false;
        if ($done) return;
        $done = true;
        if (!class_exists('TiangongItems', false)) class_exists('TiangongItems');
        $db = ItemDb::conn();
        if (!$db || !class_exists('TiangongItems', false)) return;
        $names = array('恶果','善果','【勾魂】','【引魄】','〖火眼〗','〖金睛〗','镜子','断舌头','勾玉碎片','地魄珠','甘露','瑶池仙露','【烈焰火羽】','【逆鳞】','【灵晶】','【琉璃】','【地狱剪刀】','玉魂碎片','大苹果(绑)');
        foreach ($names as $name) {
            TiangongItems::ensureName($db, $name);
            $usable = 1;
            $consume = ($name === '大苹果(绑)') ? 1 : 0;
            $st = $db->prepare('UPDATE item_def SET usable=?, consume_on_use=?, description=? WHERE name=?');
            if ($st) {
                $desc = $name;
                $st->bind_param('iiss', $usable, $consume, $desc, $name);
                $st->execute();
                $st->close();
            }
        }
    }

    private static function item($name)
    {
        self::ensureItems();
        if (!class_exists('TiangongItems', false)) return 0;
        return (int)TiangongItems::findExact($name);
    }

    private static function have($pid, $name)
    {
        $id = self::item($name);
        return $id > 0 ? (int)ItemDb::qty($pid, $id) : 0;
    }

    private static function give($pid, $name, $n)
    {
        $id = self::item($name);
        if ($id <= 0) return '没有物品' . $name . '<br/>';
        \Hxxy\Player\BagService::kai()->legacyGive($pid, $id, (int)$n, 'quest', 'zz109');
        return '得到' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . 'x' . (int)$n . '<br/>';
    }

    private static function lose($pid, $name, $n)
    {
        $id = self::item($name);
        if ($id <= 0) return '';
        ItemDb::consume($pid, $id, (int)$n, 'quest', 'zz109');
        return '失去' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . 'x' . (int)$n . '<br/>';
    }

    private static function beanId()
    {
        foreach (array('〖金豆〗', '【金豆】', '金豆', '『金豆』') as $n) {
            $id = class_exists('TiangongItems', false) ? (int)TiangongItems::findExact($n) : 0;
            if ($id > 0) return $id;
        }
        return 0;
    }

    private static function buy($pid, $giveName, $giveN, $cost)
    {
        $bid = self::beanId();
        if ($bid <= 0) return '服务器上还没有〖金豆〗，暂时不能兑换。<br/>' . self::foot();
        if ((int)ItemDb::qty($pid, $bid) < (int)$cost) {
            return '〖金豆〗不足，需要x' . (int)$cost . '。<br/>' . self::foot();
        }
        if (ItemDb::consume($pid, $bid, (int)$cost, 'quest', 'zz109') === false) {
            return '〖金豆〗扣除失败。<br/>' . self::foot();
        }
        $html = '失去〖金豆〗x' . (int)$cost . '<br/>';
        $html .= self::give($pid, $giveName, $giveN);
        return $html . self::foot();
    }

    private static function shop($pid, $id)
    {
        $buy = isset($_GET['zz109b']) ? (string)$_GET['zz109b'] : '';
        $goods = array();
        if ($id === self::N_SHOP_DF) {
            $goods = array(
                'gouhun' => array('【勾魂】', 1, 1, '兑换【勾魂】(〖金豆〗x1)'),
                'yinpo' => array('【引魄】', 1, 1, '兑换【引魄】(〖金豆〗x1)'),
                'huoyan' => array('〖火眼〗', 1, 1, '兑换〖火眼〗(〖金豆〗x1)'),
                'jinjing' => array('〖金睛〗', 1, 1, '兑换〖金睛〗(〖金豆〗x1)'),
                'she' => array('断舌头', 1, 1, '兑换断舌头(〖金豆〗x1)'),
                'jian' => array('【地狱剪刀】', 1, 1, '兑换【地狱剪刀】(〖金豆〗x1)'),
                'pack' => array('善果', 3, 2, '善果恶果包(〖金豆〗x2)'),
            );
        } elseif ($id === self::N_SHOP_TG) {
            $goods = array(
                'nilin' => array('【逆鳞】', 1, 1, '兑换【逆鳞】(〖金豆〗x1)'),
                'ling' => array('【灵晶】', 1, 1, '兑换【灵晶】(〖金豆〗x1)'),
                'yu' => array('【烈焰火羽】', 1, 1, '兑换【烈焰火羽】(〖金豆〗x1)'),
                'ganlu' => array('甘露', 1, 1, '兑换甘露(〖金豆〗x1)'),
                'yao' => array('瑶池仙露', 1, 1, '兑换瑶池仙露(〖金豆〗x1)'),
            );
        } elseif ($id === self::N_SHOP_AL) {
            $goods = array(
                'liuli' => array('【琉璃】', 1, 2, '兑换【琉璃】(〖金豆〗x2)'),
            );
        }
        if ($buy !== '' && isset($goods[$buy])) {
            $g = $goods[$buy];
            $html = self::buy($pid, $g[0], $g[1], $g[2]);
            if ($buy === 'pack') $html = str_replace('得到善果x3', '得到善果x3<br/>' . self::give($pid, '恶果', 30), $html);
            return $html;
        }
        $html = '缺的材料可以在这里用〖金豆〗买。<br/>';
        foreach ($goods as $k => $g) {
            $html .= self::link($g[3], 7, $id, '&&zz109b=' . $k) . '<br/>';
        }
        return $html . self::foot();
    }

    private static function need($pid, $list)
    {
        $lack = array();
        foreach ($list as $name => $n) {
            $have = self::have($pid, $name);
            if ($have < (int)$n) $lack[] = $name . 'x' . ((int)$n - $have);
        }
        return $lack;
    }

    private static function takeAll($pid, $list)
    {
        $html = '';
        foreach ($list as $name => $n) $html .= self::lose($pid, $name, $n);
        return $html;
    }

    private static function speak($pid, $id)
    {
        self::ensureItems();
        $id = (int)$id;
        $s = self::stage($pid);
        if ($id === self::N_SHOP_DF || $id === self::N_SHOP_TG || $id === self::N_SHOP_AL) return self::shop($pid, $id);
        if ($id === self::N_ZGL) return self::talkZhang($pid, $s);
        if ($id === self::N_LUN) return self::talkLun($pid, $s);
        if ($id === self::N_DIZANG) return self::talkDizang($pid, $s);
        if ($id === self::N_YAN && $s <= 4) return self::talkYanStart($pid, $s);
        if ($id === self::N_YAN) return self::talkYanBead($pid, $s);
        if ($id === self::N_BASHE || $id === self::N_TONGUE) return self::talkBashe($pid, $s, $id);
        if ($id === self::N_NIAO) return self::talkNiao($pid, $s);
        if ($id === self::N_SONG) return self::talkSong($pid, $s);
        if ($id === self::N_MIRROR) return self::talkMirror($pid, $s);
        if ($id === self::N_TIEGUAN || $id === self::N_CHIP) return self::talkTie($pid, $s, $id);
        if ($id === self::N_JIEXIN) return self::talkJie($pid, $s);
        if ($id === self::N_YUDI && $s < 38) return self::talkYudiEarly($pid, $s);
        if ($id === self::N_YUDI) return self::talkYudiEnd($pid, $s);
        if ($id === self::N_TAIBAI) return self::talkTaibai($pid, $s);
        if ($id === self::N_SHEN) return self::talkShen($pid, $s);
        if ($id === self::N_HUA || ($id >= self::N_DEW1 && $id <= self::N_YAO)) return self::talkHua($pid, $s, $id);
        if ($id === self::N_AQI) return self::talkAqi($pid, $s);
        if ($id === self::N_SHAN || $id === self::N_SWORD || $id === self::N_LEI || $id === self::N_SHUI || $id === self::N_HUOPEARL || $id === self::N_STONE) return self::talkMountain($pid, $s, $id);
        if ($id === self::N_YU) return self::talkYu($pid, $s);
        if ($id === self::N_CHEN) return self::talkChen($pid, $s);
        if ($id === self::N_KING) return self::talkKing($pid, $s);
        if ($id === self::N_LAO) return self::talkLao($pid, $s);
        if ($id === self::N_GUAN) return self::talkGuan($pid, $s);
        if ($id === self::N_AO) return self::talkAo($pid, $s);
        if ($id === self::N_ELDER || $id === self::N_WENLINK) return self::talkElder($pid, $s, $id);
        return '现在还不用找我。<br/>' . self::foot();
    }

    private static function talkZhang($pid, $s)
    {
        if ($s >= 99) return '张果老：小仙卿已经转生了。<br/>' . self::foot();
        if ($s > 0) return '张果老：' . self::taskLine($s) . '<br/>' . self::foot();
        if (self::lv($pid) < 109) return '张果老：你还没到109级。<br/>' . self::foot();
        $p = (int)self::kv($pid, 'zz109_zp', '0');
        if ($p === 0) {
            self::setKv($pid, 'zz109_zp', '1');
            PlayerDb::addSilver($pid, 3500000);
            return '张果老：小仙卿，老夫看你头生紫烟，有必要进行转职了。(不转职无法继续升级)<br/>银两+3500000<br/>'
                . self::link('继续', 7, self::N_ZGL, '&&zz109=1') . '<br/>' . self::foot();
        }
        self::setStage($pid, 1);
        self::setKv($pid, 'zz109_zp', '0');
        return '我已经准备好了！到地府轮回司找轮转王吧！<br/>' . self::go('前往轮回司', 22, 6, 0) . self::foot();
    }

    private static function talkLun($pid, $s)
    {
        if ($s < 1) return '轮转王：你阳寿未尽。<br/>' . self::foot();
        if ($s > 1) return '轮转王：鬼门已经为你开过了。去翠云宫找地藏王。<br/>' . self::go('前往翠云宫', 22, 5, 0) . self::foot();
        if (isset($_GET['zz109b']) && $_GET['zz109b'] === 'pay') {
            if (!class_exists('EmsyAbyss', false)) class_exists('EmsyAbyss');
            if (!class_exists('EmsyAbyss', false) || !EmsyAbyss::takeSilver($pid, 500000)) {
                return '银两不足，给转轮王50万银两还差一些。<br/>' . self::foot();
            }
            self::setStage($pid, 2);
            return '银两-500000<br/>轮转王：脱胎换骨，鬼门大开。去翠云宫找地藏王，备好善果x3、恶果x30。<br/>'
                . self::go('前往翠云宫', 22, 5, 0) . self::foot();
        }
        return '轮转王：想轮回，先给转轮王50万银两。<br/>'
            . self::link('给转轮王50万银两', 7, self::N_LUN, '&&zz109b=pay') . '<br/>' . self::foot();
    }

    private static function talkDizang($pid, $s)
    {
        if ($s < 2) return '地藏王菩萨：地狱不空，誓不成佛。<br/>' . self::foot();
        if ($s === 2) {
            $lack = self::need($pid, array('恶果' => 30, '善果' => 3));
            if ($lack) {
                return '地藏王菩萨：收集30个恶果、3个善果再来。还缺' . implode('、', $lack) . '。拔舌地狱的长舌鬼会掉，鬼门关也能用金豆买善果恶果包。<br/>'
                    . self::go('前往拔舌地狱', 422, 0, 0) . self::go('前往鬼门关兑换', 22, 2, 0) . self::foot();
            }
            self::setStage($pid, 3);
            return '地藏王菩萨：善恶都齐了。<br/>' . self::takeAll($pid, array('恶果' => 30, '善果' => 3))
                . '下一件是【勾魂】x3、【引魄】x3。鬼门关的地府兑换可以用金豆买。<br/>'
                . self::link('继续', 7, self::N_DIZANG) . '<br/>' . self::foot();
        }
        if ($s === 3) {
            $lack = self::need($pid, array('【勾魂】' => 3, '【引魄】' => 3));
            if ($lack) {
                return '地藏王菩萨：还缺' . implode('、', $lack) . '。鬼门关〖转生〗地府兑换，一样〖金豆〗x1。<br/>'
                    . self::go('前往鬼门关兑换', 22, 2, 0) . self::foot();
            }
            self::setStage($pid, 4);
            return '地藏王菩萨：我可以做的也就只有这些了。现在你可以去阎罗宝殿找阎罗王开始转世的炼历了！<br/>'
                . self::takeAll($pid, array('【勾魂】' => 3, '【引魄】' => 3))
                . self::go('前往阎罗殿', 22, 4, 0) . self::foot();
        }
        return '地藏王菩萨：去找阎罗王吧。<br/>' . self::foot();
    }

    private static function talkYanStart($pid, $s)
    {
        if ($s < 4) return '阎罗王：时候还没到。<br/>' . self::foot();
        if ($s > 4) return '阎罗王：勾玉碎片还没齐。先去拔舌地狱。<br/>' . self::go('前往拔舌地狱', 422, 0, 0) . self::foot();
        self::setStage($pid, 5);
        return '阎罗王：先炼地魄珠。勾玉碎片有三颗，先去拔舌地狱看看！（鬼门关推磨鬼也能送你过去）<br/>'
            . self::go('前往拔舌地狱', 422, 0, 0) . self::foot();
    }

    private static function talkBashe($pid, $s, $id)
    {
        if ($id === self::N_TONGUE) {
            if ($s !== 5) return '这里现在没有断舌头。<br/>' . self::foot();
            return self::give($pid, '断舌头', 1) . '拔舌地狱里捡到一截断舌头。<br/>' . self::foot();
        }
        if ($s < 5) return '拔舌司狱官：这里不是你该来的时候。<br/>' . self::foot();
        if ($s > 5) return '拔舌司狱官：舌头的事已经了了。去鸟嘴大元帅府。<br/>' . self::go('前往鸟嘴大元帅府', 426, 0, 0) . self::foot();
        $lack = self::need($pid, array('断舌头' => 3));
        if ($lack) {
            return '拔舌司狱官：地狱里有断舌头，捡3个来。也可以在我这里用金豆买。还缺' . implode('、', $lack) . '。<br/>'
                . self::link('兑换断舌头(〖金豆〗x1)', 7, self::N_SHOP_DF, '&&zz109b=she') . '<br/>' . self::foot();
        }
        self::setStage($pid, 6);
        return '拔舌司狱官：够了。<br/>' . self::lose($pid, '断舌头', 3)
            . '推磨鬼处可以传入鸟嘴元帅府，找鸟嘴大元帅。打之前先备药。<br/>'
            . self::go('前往鸟嘴大元帅府', 426, 0, 0) . self::foot();
    }

    private static function talkNiao($pid, $s)
    {
        if ($s < 6) return '鸟嘴大元帅：还没轮到你。<br/>' . self::foot();
        if ($s > 6) return '鸟嘴大元帅：碎片已经给你了。去剪刀地狱找宋帝王。<br/>' . self::go('前往剪刀地狱', 423, 0, 0) . self::foot();
        if ((int)self::kv($pid, 'zz109_niao', '0') === 0) {
            $html = '鸟嘴大元帅：想要勾玉碎片，先打赢我。<br/>';
            if ((int)self::kv($pid, 'zz109_apple', '0') === 0) {
                self::setKv($pid, 'zz109_apple', '1');
                $html .= self::give($pid, '大苹果(绑)', 10);
            }
            $html .= self::link('打败鸟嘴大元帅', 10, self::M_NIAO) . '<br/>' . self::foot();
            return $html;
        }
        self::setStage($pid, 7);
        return '鸟嘴大元帅：这勾玉碎片你就拿去！还差两个才能炼地魄珠。去剪刀地狱找宋帝王。<br/>'
            . self::give($pid, '勾玉碎片', 1) . self::go('前往剪刀地狱', 423, 0, 0) . self::foot();
    }

    private static function talkSong($pid, $s)
    {
        if ($s < 7) return '宋帝王：狐狸的事还早。<br/>' . self::foot();
        if ($s === 7) {
            $lack = self::need($pid, array('〖火眼〗' => 2, '〖金睛〗' => 2));
            if ($lack) {
                return '宋帝王：勾玉碎片被九尾狐骗走了。要〖火眼〗x2、〖金睛〗x2。对话里写的金精，交上来的是金睛。蒸笼地狱的蒸笼鬼、扇气鬼会掉，鬼门关也能用金豆买。还缺'
                    . implode('、', $lack) . '。<br/>' . self::go('前往蒸笼地狱', 425, 0, 0) . self::go('前往鬼门关兑换', 22, 2, 0) . self::foot();
            }
            self::setStage($pid, 8);
            return '宋帝王：让我来变个戏法给你看看！有了这镜子，就不怕它不出来。九尾狐爱美，镜子能把它引出来。<br/>'
                . self::takeAll($pid, array('〖火眼〗' => 2, '〖金睛〗' => 2)) . self::give($pid, '镜子', 1)
                . '把镜子放到这间剪刀地狱里。<br/>' . self::foot();
        }
        if ($s >= 8 && $s < 12) return '宋帝王：镜子的事还没完。九尾狐不出来，碎片就还在它身上。<br/>' . self::foot();
        if ($s === 12) {
            self::setStage($pid, 13);
            return '宋帝王：你把它打败了？那勾玉碎片就送给你啦！我还要去铁树地狱找下一颗。<br/>'
                . self::go('前往铁树地狱', 424, 0, 0) . self::foot();
        }
        return '宋帝王：铁树地狱那边还有一颗。<br/>' . self::foot();
    }

    private static function talkMirror($pid, $s)
    {
        if ($s === 9) return '九尾狐就在镜子旁边。<br/>' . self::link('打败九尾狐', 10, self::M_FOX) . '<br/>' . self::foot();
        if ($s === 10) {
            $n = (int)self::kv($pid, 'zz109_foxc', '0');
            return '九尾狐：九条命我就让你打九次！已完成' . $n . '/9。<br/>' . self::link('打败九尾狐分身', 10, self::M_CLONE) . '<br/>' . self::foot();
        }
        if ($s !== 8) return '这里现在不用放镜子。<br/>' . self::foot();
        if (self::have($pid, '镜子') < 1) return '你身上没有镜子。<br/>' . self::foot();
        self::setStage($pid, 9);
        return '你找了个地方将镜子放置起来，并躲在附近等待九尾狐的出现！<br/>' . self::lose($pid, '镜子', 1)
            . self::link('打败九尾狐', 10, self::M_FOX) . '<br/>' . self::foot();
    }

    private static function talkTie($pid, $s, $id)
    {
        if ($id === self::N_CHIP) {
            if ($s !== 16) return '铁树底下现在取不出碎片。<br/>' . self::foot();
            self::setStage($pid, 17);
            return '你获得了勾玉碎片！赶紧回去找阎罗王。<br/>' . self::give($pid, '勾玉碎片', 1)
                . self::go('前往阎罗殿', 22, 4, 0) . self::foot();
        }
        if ($s < 13) return '铁树司狱官：我最恨那些挑唆人家感情的事了。你来早了。<br/>' . self::foot();
        if ($s === 13) {
            return '铁树司狱官：碎片镇在铁树之下。先打败铁树之灵。打不动的话，剪刀地狱的飞舞的剪刀会掉【地狱剪刀】。<br/>'
                . self::link('打败铁树之灵', 10, self::M_TREE) . '<br/>' . self::foot();
        }
        if ($s === 14) {
            return '怎么又出来这么多小树枝。<br/>' . self::link('打败铁树树枝', 10, self::M_BRANCH) . '<br/>' . self::foot();
        }
        if ($s === 15) {
            return '哈哈，你个破老树，看我的【地狱剪刀】！剪刀地狱的飞舞的剪刀会掉。再打一次铁树之灵。<br/>'
                . self::link('打败铁树之灵', 10, self::M_TREE) . '<br/>' . self::foot();
        }
        if ($s === 16) return '铁树移开了。地上可以取勾玉碎片。<br/>' . self::foot();
        return '铁树司狱官：碎片已经不在我这儿。<br/>' . self::foot();
    }

    private static function talkYanBead($pid, $s)
    {
        if ($s < 17) return self::talkYanStart($pid, $s);
        if ($s > 17) return '阎罗王：地魄珠已经给你了。去天宫接引殿找接引仙子。<br/>' . self::go('前往接引殿', 23, 0, 20000) . self::foot();
        if (self::have($pid, '勾玉碎片') < 3) {
            return '阎罗王：三颗勾玉碎片还没齐。你现在有x' . self::have($pid, '勾玉碎片') . '。<br/>' . self::foot();
        }
        self::setStage($pid, 18);
        return '阎罗王：脱胎换骨哪里这么简单？炼好这地魄珠，只是第一步。你再去天宫看看。<br/>'
            . self::takeAll($pid, array('勾玉碎片' => 3)) . self::give($pid, '地魄珠', 1)
            . self::go('前往接引殿（2万两）', 23, 0, 20000) . self::foot();
    }

    private static function talkJie($pid, $s)
    {
        if ($s < 18) return '接引仙子：来了天宫就要守规矩。<br/>' . self::foot();
        if ($s > 18) return '接引仙子：玉帝在凌霄宝殿。<br/>' . self::go('前往凌霄宝殿', 23, 3, 0) . self::foot();
        self::setStage($pid, 19);
        return '接引仙子：你还在这里晃荡？玉帝找你好久了，快去凌霄宝殿。<br/>'
            . self::go('前往凌霄宝殿', 23, 3, 0) . self::foot();
    }

    private static function talkYudiEarly($pid, $s)
    {
        if ($s < 19) return '玉帝：三界之帝，知我者谓我心忧。<br/>' . self::foot();
        if ($s > 20) return '玉帝：材料的事问太白金星。<br/>' . self::foot();
        if ($s === 19) {
            self::setStage($pid, 20);
            return '玉帝：阎王来信，说你过了地府的考验。若想位列仙班，要一心向善。炼天魂珠还差材料，具体情况问太白金星。<br/>'
                . self::foot();
        }
        return '玉帝：去问太白金星。<br/>' . self::foot();
    }

    private static function talkTaibai($pid, $s)
    {
        if ($s < 20) return '太白金星：还没轮到老夫。<br/>' . self::foot();
        if ($s > 20) return '太白金星：神瑛侍卫在紫微宫。<br/>' . self::go('前往紫微宫', 23, 14, 0) . self::foot();
        self::setStage($pid, 21);
        return '太白金星：玉魂碎片一颗在宝象国，一颗在长安，一颗在傲来国。长安那颗，神瑛侍卫去找过，他就住在紫微宫。<br/>'
            . self::go('前往紫微宫', 23, 14, 0) . self::foot();
    }

    private static function talkShen($pid, $s)
    {
        if ($s < 21) return '神瑛侍卫：绛珠草的事还不急。<br/>' . self::foot();
        if ($s === 21) {
            self::setStage($pid, 22);
            return '神瑛侍卫：绛珠草枯萎了。你去御花园找百花仙子，用四方甘露和瑶池仙露浇灌，它才能脱去凡骨。<br/>'
                . self::go('前往御花园', 23, 22, 0) . self::foot();
        }
        if ($s === 22) return '神瑛侍卫：甘露还没备好。百花仙子在御花园。<br/>' . self::go('前往御花园', 23, 22, 0) . self::foot();
        if ($s === 23) {
            $lack = self::need($pid, array('【烈焰火羽】' => 8, '【逆鳞】' => 8, '【灵晶】' => 8));
            if ($lack) {
                return '神瑛侍卫：这颗碎片磨损了，要【烈焰火羽】x8、【逆鳞】x8、【灵晶】x8。接引殿的天宫兑换可以各用〖金豆〗x1买。还缺'
                    . implode('、', $lack) . '。<br/>' . self::go('前往接引殿兑换', 23, 0, 0) . self::foot();
            }
            self::setStage($pid, 24);
            return '神瑛侍卫：真是多谢小仙卿了！这玉魂碎片你拿去，好生保管。你去傲来国的海岸看看吧。<br/>'
                . self::takeAll($pid, array('【烈焰火羽】' => 8, '【逆鳞】' => 8, '【灵晶】' => 8))
                . self::give($pid, '玉魂碎片', 1)
                . self::go('前往傲来海岸', 24, 7, 0) . self::foot();
        }
        return '神瑛侍卫：碎片已经给你了。<br/>' . self::foot();
    }

    private static function talkHua($pid, $s, $id)
    {
        if ($id >= self::N_DEW1 && $id <= self::N_DEW4) {
            if ($s !== 22) return '这里的甘露还没凝出来。<br/>' . self::foot();
            $k = 'zz109_dew' . $id;
            if ((int)self::kv($pid, $k, '0') === 1) return '这份甘露已经取过了。<br/>' . self::foot();
            self::setKv($pid, $k, '1');
            return self::give($pid, '甘露', 1) . self::foot();
        }
        if ($id === self::N_YAO) {
            if ($s !== 22) return '瑶池仙露还不能取。<br/>' . self::foot();
            if ((int)self::kv($pid, 'zz109_yao', '0') === 1) return '瑶池仙露已经取过了。<br/>' . self::foot();
            self::setKv($pid, 'zz109_yao', '1');
            return self::give($pid, '瑶池仙露', 1) . self::foot();
        }
        if ($s < 22) return '百花仙子：仙花要养很多年。<br/>' . self::foot();
        if ($s > 22) return '百花仙子：拿去给神瑛侍卫吧。<br/>' . self::go('前往紫微宫', 23, 14, 0) . self::foot();
        $lack = self::need($pid, array('甘露' => 4, '瑶池仙露' => 1));
        if ($lack) {
            return '百花仙子：四方甘露在长安仙泉、仙石涧、池塘边、南海之滨，瑶池仙露在瑶池。这间御花园里都能取到，接引殿也能用金豆买。还缺'
                . implode('、', $lack) . '。<br/>' . self::foot();
        }
        self::setStage($pid, 23);
        return '百花仙子：有了这四方甘露加上瑶池仙露，还有我采的晨露。<br/>'
            . self::lose($pid, '甘露', 4) . self::give($pid, '瑶池仙露', 1)
            . '快带给神瑛侍卫。<br/>' . self::go('前往紫微宫', 23, 14, 0) . self::foot();
    }

    private static function talkAqi($pid, $s)
    {
        if ($s < 24) return '阿七婆：玉魂碎片？没听说过。<br/>' . self::foot();
        if ($s > 24) return '阿七婆：机关的事去花果山后山问山神。<br/>' . self::go('前往花果山后山', 24, 1, 0) . self::foot();
        if (isset($_GET['zz109b']) && $_GET['zz109b'] === 'skip') {
            if (!class_exists('EmsyAbyss', false)) class_exists('EmsyAbyss');
            if (!class_exists('EmsyAbyss', false) || !EmsyAbyss::takeSilver($pid, 100000)) return '银两不足，快速进行要10万两。<br/>' . self::foot();
            self::setStage($pid, 25);
            return '银两-100000<br/>阿七婆：既是有缘人，后山的山神知道那机关。<br/>' . self::go('前往花果山后山', 24, 1, 0) . self::foot();
        }
        $lack = self::need($pid, array('【琉璃】' => 1));
        if ($lack) {
            return '阿七婆：神仙和白帝少昊同归于尽，魂魄化成了仙石。仙石有机关，先找1个【琉璃】。北城门的傲来兑换，〖金豆〗x2。也可以花10万两让我直接指你去后山。<br/>'
                . self::go('前往北城门兑换', 24, 0, 0)
                . self::link('快速进行任务(10万两)', 7, self::N_AQI, '&&zz109b=skip') . '<br/>' . self::foot();
        }
        self::setStage($pid, 25);
        return '阿七婆：这我就不知道了。你可以去花果山后山问问山神！<br/>' . self::lose($pid, '【琉璃】', 1)
            . self::go('前往花果山后山', 24, 1, 0) . self::foot();
    }

    private static function talkMountain($pid, $s, $id)
    {
        if ($id === self::N_SWORD && $s === 26 && (int)self::kv($pid, 'zz109_lei', '0') === 0) {
            self::setKv($pid, 'zz109_lei', '1');
            return '你看见紫盖峰顶有一根中间有凹槽的石柱，把雷灵珠放了进去。白光照向仙石。再放水灵珠、火灵珠。<br/>' . self::foot();
        }
        if ($id === self::N_LEI && $s === 26) return self::talkMountain($pid, $s, self::N_SWORD);
        if ($id === self::N_SHUI && $s === 26 && (int)self::kv($pid, 'zz109_lei', '0') === 1 && (int)self::kv($pid, 'zz109_shui', '0') === 0) {
            self::setKv($pid, 'zz109_shui', '1');
            return '照海亭的檐顶有一个凹槽，水灵珠放进去，发出一道蓝光。<br/>' . self::foot();
        }
        if ($id === self::N_HUOPEARL && $s === 26 && (int)self::kv($pid, 'zz109_shui', '0') === 1 && (int)self::kv($pid, 'zz109_huo', '0') === 0) {
            self::setKv($pid, 'zz109_huo', '1');
            self::setStage($pid, 27);
            return '路边的石块中间有个洞，火灵珠放进去，发出一道红光。远处像是有东西炸开了。回仙石拿玉魂碎片。<br/>' . self::foot();
        }
        if ($id === self::N_STONE && $s === 27) {
            self::setStage($pid, 28);
            return '仙石裂成两块，中间的幽蓝光辉就是玉魂碎片。取出来的时候，三道光往宝象国飞去。去宝象国北街找渔夫。<br/>'
                . self::give($pid, '玉魂碎片', 1) . self::go('前往宝象国北街', 25, 10, 0) . self::foot();
        }
        if ($s < 25) return '山神：后山平静得很。<br/>' . self::foot();
        if ($s === 25) {
            $a = (int)self::kv($pid, 'zz109_chi', '0');
            $b = (int)self::kv($pid, 'zz109_lu', '0');
            $c = (int)self::kv($pid, 'zz109_gui', '0');
            if ($a && $b && $c) {
                self::setStage($pid, 26);
                return '山神：这把剑是太白金星给的。你若是有缘人，它会带你去放灵珠。后山这里就能用。<br/>' . self::foot();
            }
            return '山神：水、火、雷三颗灵珠化成了三只异兽。桃林的赤蝴、后山的鹿蜀、仙石涧的旋龟，都在这座后山。杀掉它们才拿得到灵珠。<br/>'
                . '赤蝴' . $a . '/1，鹿蜀' . $b . '/1，旋龟' . $c . '/1。<br/>' . self::foot();
        }
        if ($s === 26) return '山神：剑就在后山。先放雷灵珠，再放水灵珠，最后放火灵珠。<br/>' . self::foot();
        return '山神：仙石那边可以取碎片了。<br/>' . self::foot();
    }

    private static function talkYu($pid, $s)
    {
        if ($s < 28) return '渔夫：宝象国只有我这一家打鱼。<br/>' . self::foot();
        if ($s > 28) return '渔夫：大臣在太极殿。<br/>' . self::go('前往太极殿', 25, 8, 0) . self::foot();
        self::setStage($pid, 29);
        return '渔夫：瘟魔的传说是真的，它还镇在地下。宫里的大臣有史书，你去问他。<br/>'
            . self::go('前往太极殿', 25, 8, 0) . self::foot();
    }

    private static function talkChen($pid, $s)
    {
        if ($s < 29) return '大臣：小臣当差。<br/>' . self::foot();
        if ($s > 29) return '大臣：这事要国王做主。国王在华盖殿。<br/>' . self::go('前往华盖殿', 25, 6, 0) . self::foot();
        self::setStage($pid, 30);
        return '大臣：史书上写，神仙没有杀死瘟魔，只是燃烧自己的生命把它镇压在地下。那块玉，小臣做不了主，你去问国王吧。<br/>'
            . self::go('前往华盖殿', 25, 6, 0) . self::foot();
    }

    private static function talkKing($pid, $s)
    {
        if ($s < 30) return '宝象国国王：朕的公主被妖怪掠去。<br/>' . self::foot();
        if ($s === 30) {
            self::setStage($pid, 31);
            return '宝象国国王：那玉石镇压着地底的瘟魔。通道一开就有绿烟，中者皆死。你不先解决这个问题，我死也不会让你进去。去天宫兜率宫找太上老君。<br/>'
                . self::go('前往兜率宫（2万两）', 23, 24, 20000) . self::foot();
        }
        if ($s > 30 && $s < 34) return '宝象国国王：绿烟的事还没解决。<br/>' . self::foot();
        if ($s === 34) {
            self::setStage($pid, 35);
            return '宝象国王：镇压瘟魔的地方在很深的地下。那位神仙怕它再跑出来，在入口设了关卡。你去北边的漯池找一个老人，他会告诉你怎么进去。<br/>'
                . self::go('前往漯池', 25, 31, 0) . self::foot();
        }
        if ($s === 37) {
            self::setStage($pid, 38);
            return '宝象国王：小仙卿果然厉害，又帮我们除去一大祸害！这个就是你要的玉魂碎片！<br/>'
                . self::who($pid) . '：有了它我终于可以成仙咯~<br/>' . self::give($pid, '玉魂碎片', 1)
                . self::go('前往凌霄宝殿', 23, 3, 0) . self::foot();
        }
        if ($s >= 38) return '宝象国国王：玉帝在凌霄宝殿等你。<br/>' . self::go('前往凌霄宝殿', 23, 3, 0) . self::foot();
        return '宝象国国王：先把瘟魔的事办了。<br/>' . self::foot();
    }

    private static function talkLao($pid, $s)
    {
        if ($s < 31) return '太上老君：嫦娥总是缠着我要仙丹。<br/>' . self::foot();
        if ($s > 31) return '太上老君：去普陀山潮音洞找观音菩萨。<br/>' . self::go('前往潮音洞', 13, 3, 0) . self::foot();
        self::setStage($pid, 32);
        return '【普陀山和观音菩萨说话】太上老君：驱除瘟疫倒是简单，观音菩萨的玉瓶甘露最是合适，你直接找她要一点，然后找那龙王下一场甘露雨就没什么好担心的了！<br/>'
            . self::go('前往潮音洞', 13, 3, 0) . self::foot();
    }

    private static function talkGuan($pid, $s)
    {
        if ($s < 32) return '观音菩萨：苦海无边，回头是岸。<br/>' . self::foot();
        if ($s > 32) return '观音菩萨：拿去给敖广吧。他在龙宫正殿。<br/>' . self::go('前往龙宫正殿', 2, 5, 0) . self::foot();
        self::setStage($pid, 33);
        return '观音菩萨：你这家伙，每次到我这来都没好事，这次又来贪图我的净瓶之水！这次就这么多了，快快拿去给敖广吧！<br/>'
            . self::go('前往龙宫正殿', 2, 5, 0) . self::foot();
    }

    private static function talkAo($pid, $s)
    {
        if ($s < 33) return '敖广：龙族人丁单薄得很。<br/>' . self::foot();
        if ($s > 33) return '敖广：雨会下的。你回宝象国华盖殿找国王。<br/>' . self::go('前往华盖殿', 25, 6, 0) . self::foot();
        self::setStage($pid, 34);
        return '龙王敖广：小仙卿放心，这等小事一定帮你办得妥妥帖帖的。你就安心去宝象国找国王拿玉魂碎片吧！<br/>'
            . self::go('前往华盖殿', 25, 6, 0) . self::foot();
    }

    private static function talkElder($pid, $s, $id)
    {
        if ($s < 35) return '佝偻的老人：我在这里看守这个秘密已经很多年了。<br/>' . self::foot();
        if ($s === 35) {
            if (!class_exists('EmsyAbyss', false)) class_exists('EmsyAbyss');
            if (!class_exists('EmsyAbyss', false) || !EmsyAbyss::takeSilver($pid, 100000)) {
                return '进入【九天伏魔阵】要10万两，银两不够。<br/>' . self::foot();
            }
            self::setStage($pid, 36);
            self::setKv($pid, 'zz109_open', '1');
            return '银两-100000<br/>佝偻老人：我一个人在这里守护这个秘密已经很多年了，真希望你能把这个该死的家伙解决掉！<br/>'
                . self::who($pid) . '：老人家你放心，我已经做好准备了。（九天伏魔阵传送开启）<br/>'
                . '阵就开在这漯池，点杀掉瘟魔。<br/>' . self::foot();
        }
        if ($s === 36 && $id === self::N_ELDER) {
            return '佝偻的老人：九天伏魔阵已经开了。杀掉瘟魔再回去见国王。<br/>' . self::foot();
        }
        return '老人：去见国王吧。<br/>' . self::go('前往华盖殿', 25, 6, 0) . self::foot();
    }

    private static function talkYudiEnd($pid, $s)
    {
        if ($s < 38) return self::talkYudiEarly($pid, $s);
        if ($s >= 99) return '玉帝：你已经是散仙了。<br/>' . self::foot();
        if ((int)self::kv($pid, 'zz109_end', '0') === 0) {
            self::setKv($pid, 'zz109_end', '1');
            return '恭喜你成功转职为' . htmlspecialchars(self::mpName($pid), ENT_QUOTES, 'UTF-8') . '散仙！<br/>'
                . self::link('继续', 7, self::N_YUDI) . '<br/>';
        }
        self::finish($pid);
        return '玉帝：恭喜小仙卿（转生后等级将为99级，基础属性大幅提升。经验栏原有经验清空。角色不再自动升级，请在状态页点【升级】进行手动升级）<br/>'
            . '同时请注意保护好自己仙人之体！每次阵亡都会损失你一定量的银两，该损失量为你的等级x你的等级x你的等级x2.5<br/>'
            . '转生后等级上限119级。吃【渡厄丹(119)】可以把上限解封到139级。<br/>'
            . self::foot();
    }

    private static function finish($pid)
    {
        if (self::stage($pid) >= 99) return;
        self::setStage($pid, 99);
        PlayerDb::set($pid, 'zhuanzhi', '3');
        if (class_exists('iniFile', false) && class_exists('DbIniStore', false)) {
            $wen = 'ache/' . (int)$pid . '/zt.ini';
            if (DbIniStore::fileExists($wen)) {
                $ini = new iniFile($wen);
                $ini->updItem('玩家信息', array('转职' => 3));
            }
        }
        $bag = 0;
        $st = ItemDb::conn()->prepare('SELECT bbrl FROM all_zt WHERE wjid=? LIMIT 1');
        if ($st) {
            $pidI = (int)$pid;
            $st->bind_param('i', $pidI);
            $st->execute();
            $res = $st->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $st->close();
            if ($row) $bag = (int)$row['bbrl'];
        }
        PlayerDb::writeLevelStores($pid, 99, '0', $bag);
        $db = ItemDb::conn();
        if ($db) {
            $pidI = (int)$pid;
            $pairs = array('hp' => 128000, 'def' => 13000);
            foreach ($pairs as $k => $v) {
                $st = $db->prepare('INSERT INTO player_stat_bonus (player_id, attr_key, value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = value + VALUES(value)');
                if (!$st) continue;
                $st->bind_param('isi', $pidI, $k, $v);
                $st->execute();
                $st->close();
            }
        }
    }
}
