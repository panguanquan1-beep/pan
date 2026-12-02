<?php
/**
 * 按官方对照补上 NPC 购买 / 兑换 / 蟠桃园祝福。
 * PHP 5.6
 */
class NpcBuy
{
    const BLESS_KEY = 'pantao_yuan_bless_until';
    const BLESS_SEC = 1800;
    // 官方入口是蟠桃园(0，5)；场景总表里蟠桃园是 4x4（1,1）-（4,4），没有 (0,5)。
    // 先传到现有西北角 蟠桃园(1,4)。
    const GARDEN_DTX = 32;
    const GARDEN_DTY = 3;
    const GARDEN_MIN_LV = 35;

    /**
     * 这些 NPC 由本类接管普通页，不再走旧 npc_dispatch（避免再画出「攻击」）。
     * key = npc_def.legacy_id
     */
    public static function owns($legacy)
    {
        $map = self::legacyMap();
        return isset($map[(int)$legacy]);
    }

    private static function legacyMap()
    {
        return array(
            30096 => 1128, // 蟠桃仙子
            30137 => 1180, // 姚富贵
            451   => 1468, // 李捕头
            37    => 1161, // 水果贩子
            101   => 1203, // 贾二
            83    => 1050, // 喜福会店小二
            30031 => 1038, // 孔方兄
            30064 => 1090, // 酒贩
            119   => 1108, // 老板娘萧晓
        );
    }

    public static function remainingMinutes($pid)
    {
        if (!class_exists('PlayerDb', false)) {
            require_once __DIR__ . '/PlayerDb.php';
        }
        $until = PlayerDb::get((int)$pid, self::BLESS_KEY, '');
        if ($until === '' || $until === null) return 0;
        $t = strtotime($until);
        if ($t === false) return 0;
        $left = $t - time();
        if ($left <= 0) return 0;
        return (int)ceil($left / 60);
    }

    public static function renderStatusLine($pid)
    {
        $m = self::remainingMinutes($pid);
        if ($m > 0) {
            echo '祝福状态：蟠桃园祝福还剩余' . $m . '分钟<br/>';
        }
    }

    /**
     * @return true|string 传送成功返回 true，否则返回提示（可为空）
     */
    public static function handle($pid, $legacy, $nact)
    {
        $pid = (int)$pid;
        $legacy = (int)$legacy;
        $nact = (string)$nact;
        if (!self::owns($legacy)) return '';
        $npcId = self::legacyMap();
        $npcId = $npcId[$legacy];

        if ($nact === 'nb_garden') {
            return self::enterGarden($pid, $npcId);
        }
        if ($nact === 'nb_bless') {
            return self::claimBless($pid, $npcId);
        }
        if ($nact === 'nb_nishang') {
            return self::buyNishang($pid, $npcId);
        }
        if ($nact === 'nb_stun') {
            return self::drawStunBook($pid, $npcId);
        }
        if ($nact === 'nb_ex_small' || $nact === 'nb_ex_mystery' || $nact === 'nb_ex_mystery_vip' || $nact === 'nb_ex_3k') {
            if ($npcId !== 1128) return '这里不能兑换。';
            if ($nact === 'nb_ex_mystery_vip' && !self::isVip($pid)) {
                return '只有VIP才能使用这个兑换。';
            }
            // 官方截图和对照记录都没有写下兑换数量，不能编造比例，先不扣物品。
            return '这个兑换的数量还没对照到官方，先不能换。';
        }
        return '';
    }

    public static function renderActions($pid, $legacy)
    {
        $legacy = (int)$legacy;
        if (!self::owns($legacy)) return;
        if (!function_exists('iv_link')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        $map = self::legacyMap();
        $npcId = $map[$legacy];
        $lv = 0;
        if (class_exists('NpcFunc', false)) {
            $lv = (int)NpcFunc::playerLevel($pid);
        }

        if ($npcId === 1128) {
            if ($lv >= self::GARDEN_MIN_LV) {
                echo iv_link('蟠桃园（35级）', 7, $legacy, '&&nact=nb_garden') . '<br>';
                echo iv_link('领取蟠桃园祝福', 7, $legacy, '&&nact=nb_bless') . '<br>';
            }
            echo iv_link('【小蟠桃】兑换【蟠桃】', 7, $legacy, '&&nact=nb_ex_small') . '<br>';
            echo iv_link('【神秘蟠桃】兑换【妖气石】', 7, $legacy, '&&nact=nb_ex_mystery') . '<br>';
            echo iv_link('【神秘蟠桃】兑换【妖气石】(VIP)', 7, $legacy, '&&nact=nb_ex_mystery_vip') . '<br>';
            echo iv_link('【蟠桃】兑换【三千年蟠桃】', 7, $legacy, '&&nact=nb_ex_3k') . '<br>';
            return;
        }

        if ($npcId === 1180) {
            echo iv_link('购买碧水霓裳（【金豆】x2）', 7, $legacy, '&&nact=nb_nishang') . '<br>';
            echo '<font color=black>姚富贵：人靠衣装，佛靠金装，买衣服来我这里就对了！</font><br>';
            return;
        }

        if ($npcId === 1468) {
            echo iv_link('抽取『击晕书』（【戾气结晶】x10、【如意石】x10、10亿银两）', 7, $legacy, '&&nact=nb_stun') . '<br>';
            return;
        }
    }

    private static function enterGarden($pid, $npcId)
    {
        if ($npcId !== 1128) return '这里无法进入蟠桃园。';
        $lv = class_exists('NpcFunc', false) ? (int)NpcFunc::playerLevel($pid) : 0;
        if ($lv < self::GARDEN_MIN_LV) return '等级达到35级才能进入蟠桃园！';
        if (self::remainingMinutes($pid) <= 0) return '需要先领取蟠桃园祝福才能进入！';
        if (!class_exists('iniFile', false)) {
            $iniLib = dirname(__DIR__) . '/fqxy/class/iniclass.php';
            if (is_file($iniLib)) include_once $iniLib;
        }
        $ini = new iniFile('ache/' . (int)$pid . '/user.ini');
        $ini->updItem('地图坐标', array('x' => self::GARDEN_DTX, 'y' => self::GARDEN_DTY));
        return true;
    }

    private static function claimBless($pid, $npcId)
    {
        if ($npcId !== 1128) return '这里不能领取祝福。';
        $lv = class_exists('NpcFunc', false) ? (int)NpcFunc::playerLevel($pid) : 0;
        if ($lv < self::GARDEN_MIN_LV) return '等级达到35级才能领取蟠桃园祝福！';
        $left = self::remainingMinutes($pid);
        if ($left > 0) return '你已经有蟠桃园祝福了，还剩余' . $left . '分钟。';
        if (!class_exists('PlayerDb', false)) require_once __DIR__ . '/PlayerDb.php';
        PlayerDb::set((int)$pid, self::BLESS_KEY, date('Y-m-d H:i:s', time() + self::BLESS_SEC));
        return '你已获得蟠桃园区域30分钟祝福，可以进入蟠桃园任一区域！';
    }

    private static function buyNishang($pid, $npcId)
    {
        if ($npcId !== 1180) return '这里不能买这件衣服。';
        self::needItem();
        $beanId = self::idByName('〖金豆〗');
        $itemId = self::idByName('碧水霓裳');
        if ($beanId <= 0 || $itemId <= 0) return '商品还没有准备好。';
        if ((int)ItemDb::qty($pid, $beanId) < 2) return '你的【金豆】不足！';
        if (ItemDb::consume($pid, $beanId, 2, 'shop', 'yaofugui:nishang') === false) {
            return '扣除金豆失败！';
        }
        if (ItemDb::give($pid, $itemId, 1, 'shop', 'yaofugui:nishang') === false) {
            ItemDb::give($pid, $beanId, 2, 'shop', 'yaofugui:nishang_refund');
            return '购买失败！';
        }
        return '得到碧水霓裳x1';
    }

    private static function drawStunBook($pid, $npcId)
    {
        if ($npcId !== 1468) return '这里不能抽取。';
        self::needItem();
        if (!function_exists('iv_silver')) {
            include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        }
        $cryId = self::idByName('【戾气结晶】');
        $ruyiId = self::idByName('【如意石】');
        $bookId = self::idByName('『击晕书』');
        if ($cryId <= 0 || $ruyiId <= 0 || $bookId <= 0) return '抽取所需的物品还没有准备好。';
        $cost = '1000000000';
        if ((int)ItemDb::qty($pid, $cryId) < 10) return '你的【戾气结晶】不足！';
        if ((int)ItemDb::qty($pid, $ruyiId) < 10) return '你的【如意石】不足！';
        if (bccomp((string)iv_silver($pid), $cost) < 0) return '你的银两不足！';
        if (iv_silver_add($pid, '-' . $cost) === false) return '扣银两失败！';
        if (ItemDb::consume($pid, $cryId, 10, 'shop', 'libutou:stun') === false) {
            iv_silver_add($pid, $cost);
            return '扣除【戾气结晶】失败！';
        }
        if (ItemDb::consume($pid, $ruyiId, 10, 'shop', 'libutou:stun') === false) {
            ItemDb::give($pid, $cryId, 10, 'shop', 'libutou:stun_refund');
            iv_silver_add($pid, $cost);
            return '扣除【如意石】失败！';
        }
        if (ItemDb::give($pid, $bookId, 1, 'shop', 'libutou:stun') === false) {
            ItemDb::give($pid, $cryId, 10, 'shop', 'libutou:stun_refund');
            ItemDb::give($pid, $ruyiId, 10, 'shop', 'libutou:stun_refund');
            iv_silver_add($pid, $cost);
            return '抽取失败！';
        }
        return '得到『击晕书』x1';
    }

    private static function isVip($pid)
    {
        if (!class_exists('PlayerDb', false)) require_once __DIR__ . '/PlayerDb.php';
        return (int)PlayerDb::get((int)$pid, 'ruyi_vip_lv', '0') > 0;
    }

    private static function needItem()
    {
        if (!class_exists('ItemDb', false)) require_once __DIR__ . '/ItemDb.php';
    }

    private static function idByName($name)
    {
        self::needItem();
        $m = ItemDb::conn();
        $st = $m->prepare('SELECT id FROM item_def WHERE name=? AND enabled=1 ORDER BY id LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }
}
