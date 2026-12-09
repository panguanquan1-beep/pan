<?php
/**
 * 回馈礼包精灵加持 / 护法：属性计入永久加成，仅他人资料可见文案。
 * PHP 5.6
 */
class PlayerBless
{
    const PAGE = 830;

    public static function defs()
    {
        return array(
            'cjry' => array(
                'type' => 'spirit',
                'name' => '【超级如意精灵】',
                'count_key' => 'spirit_cjry',
                'click' => false,
                'stack' => true,
                'item_names' => array('【超级如意精灵】'),
                'item_ids' => array(),
                'vip' => array(9, 10),
                'stats' => array(
                    'atk_ice' => 200, 'atk_fire' => 200, 'atk_thunder' => 200,
                    'def_ice' => 200, 'def_fire' => 200, 'def_thunder' => 200,
                ),
                'claim_msg' => '【超级如意精灵】加持已生效',
                'line' => '{name}★★已经获得了【超级如意精灵】得加持★★',
            ),
            'hzjl' => array(
                'type' => 'spirit',
                'name' => '【皇者如意精灵】',
                'count_key' => 'spirit_hzjl',
                'click' => false,
                'stack' => true,
                'item_names' => array('【皇者如意精灵】'),
                'item_ids' => array(10081),
                'vip' => array(13),
                'stats' => array(
                    'atk_ice' => 200, 'atk_fire' => 200, 'atk_thunder' => 200,
                    'def_ice' => 200, 'def_fire' => 200, 'def_thunder' => 200,
                ),
                'claim_msg' => '【皇者如意精灵】加持已生效',
                'line' => '{name}★★已经获得了【超级如意精灵】得加持★★',
            ),
            'dwjl' => array(
                'type' => 'spirit',
                'name' => '【帝王如意精灵】',
                'count_key' => 'spirit_dwjl',
                'click' => false,
                'stack' => true,
                'item_names' => array('【帝王如意精灵】'),
                'item_ids' => array(10082),
                'vip' => array(15),
                'stats' => array(
                    'atk_ice' => 200, 'atk_fire' => 200, 'atk_thunder' => 200,
                    'def_ice' => 200, 'def_fire' => 200, 'def_thunder' => 200,
                ),
                'claim_msg' => '【帝王如意精灵】加持已生效',
                'line' => '{name}★★已经获得了【超级如意精灵】得加持★★',
            ),
            'xuanwu' => array(
                'type' => 'guard',
                'name' => '神之玄武',
                'count_key' => 'guard_xuanwu',
                'click' => true,
                'stack' => false,
                'item_names' => array(),
                'item_ids' => array(),
                'vip' => array(18),
                'stats' => array(),
                'pk_reduce' => 10,
                'claim_msg' => '神之玄武护法已生效',
                'line' => '★神之玄武★正在为{name}护法',
                'detail_title' => '神之玄武正为他护法。',
                'detail_lines' => array('在PK中降低对手10%的物理攻击', '在PK中降低对手10%的魔法攻击'),
                'img' => '/pic/bless/xuanwu.jpg',
            ),
            'baihu' => array(
                'type' => 'guard',
                'name' => '神之白虎',
                'count_key' => 'guard_baihu',
                'click' => true,
                'stack' => false,
                'item_names' => array(),
                'item_ids' => array(),
                'vip' => array(19),
                'stats' => array('crit_dmg' => 25),
                'claim_msg' => '神之白虎护法已生效',
                'line' => '★神之白虎★正在为{name}护法',
                'detail_title' => '神之白虎正为他护法。',
                'detail_lines' => array('在战斗中提升暴击伤害25%'),
                'img' => '/pic/bless/baihu.jpg',
            ),
            'zhuque' => array(
                'type' => 'guard',
                'name' => '神之朱雀',
                'count_key' => 'guard_zhuque',
                'click' => true,
                'stack' => false,
                'item_names' => array(),
                'item_ids' => array(),
                'vip' => array(21),
                'stats' => array(
                    'def_ice' => 288, 'def_fire' => 288, 'def_thunder' => 288,
                    'atk' => 680000, 'matk' => 480000, 'def' => 880000,
                ),
                'cross_hp' => '2.34',
                'claim_msg' => '神之朱雀护法已生效',
                'line' => '★神之朱雀★正在为{name}护法',
                'detail_title' => '使用召唤神之朱雀为你护法。',
                'detail_lines' => array(
                    '永久提升',
                    '防御元素冰+288 火+288 雷+288',
                    '攻击+680000 魔攻+480000 防御+880000',
                    '【朱雀祝福】：在跨服战场时你的额外血量属性临时翻为原本2.34倍！（仅跨服战场生效）',
                ),
                'img' => '/pic/bless/zhuque.jpg',
            ),
            'ahyr' => array(
                'type' => 'guard',
                'name' => '暗黑妖娆女神',
                'count_key' => 'guard_ahyr',
                'click' => true,
                'stack' => false,
                'item_names' => array('暗黑妖娆女神召唤卡'),
                'item_ids' => array(10084),
                'vip' => array(),
                'stats' => array(
                    'def_ice' => 249, 'def_fire' => 249, 'def_thunder' => 249,
                    'dodge_rate' => 5, 'crit_resist' => 5,
                    'atk' => 480000, 'matk' => 380000, 'def' => 660000,
                    'hp' => 12666666,
                ),
                'claim_msg' => '暗黑妖娆女神正在为你护法！',
                'line' => '★暗黑妖娆女神★正在为{name}护法',
                'detail_title' => '使用召唤暗黑妖娆女神为你护法。',
                'detail_lines' => array(
                    '周围暗色围绕，长发飘逸，宛如盛放是黑色玫瑰。',
                    '永久提升',
                    '防御元素冰+249 火+249 雷+249',
                    '【闪避】永久提升5%！！',
                    '【抗暴】永久提升5%！！',
                    '攻击+480000 魔攻+380000 防御+660000',
                    'HP上限+12666666',
                ),
                'img' => '/pic/bless/ahyr2.jpg',
            ),
        );
    }

    /** 他人资料页展示顺序：先护法；精灵只显示一条超级如意精灵加持 */
    public static function displayOrder()
    {
        return array('xuanwu', 'baihu', 'zhuque', 'ahyr');
    }

    public static function spiritKeys()
    {
        return array('cjry', 'hzjl', 'dwjl');
    }

    /** 参考服资料页加持/护法统一用品红色 */
    public static function colorText($s)
    {
        return '<font color="#ff00ff">' . htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8') . '</font>';
    }

    public static function def($key)
    {
        $all = self::defs();
        return isset($all[$key]) ? $all[$key] : null;
    }

    public static function countOf($pid, $key)
    {
        $d = self::def($key);
        if (!$d) {
            return 0;
        }
        if (!class_exists('ItemDb', false)) {
        }
        return ItemDb::bonusValue((int)$pid, $d['count_key']);
    }

    public static function has($pid, $key)
    {
        return self::countOf($pid, $key) > 0;
    }

    /** 给玩家加上一叠加持，并把对应属性写入永久加成（自己看不见文案，但属性会加上） */
    public static function apply($pid, $key, $stacks = 1)
    {
        $pid = (int)$pid;
        $stacks = (int)$stacks;
        $d = self::def($key);
        if (!$d || !self::playerOk($pid) || $stacks <= 0) {
            return '';
        }
        if (!class_exists('ItemDb', false)) {
        }
        $cur = ItemDb::bonusValue($pid, $d['count_key']);
        if (empty($d['stack']) && $cur > 0) {
            return '';
        }
        ItemDb::addBonus($pid, $d['count_key'], $stacks);
        if (!empty($d['stats']) && is_array($d['stats'])) {
            foreach ($d['stats'] as $sk => $sv) {
                $add = (int)$sv * $stacks;
                if ($add != 0 && isset(ItemDb::$ATTRS[$sk])) {
                    ItemDb::addBonus($pid, $sk, $add);
                }
            }
        }
        return isset($d['claim_msg']) ? $d['claim_msg'] : '';
    }

    /** 按已领取的 VIP 档补上缺失的加持（已领过的号补属性，不会重复叠加） */
    public static function syncFromClaims($pid)
    {
        $pid = (int)$pid;
        if (!self::playerOk($pid)) {
            return;
        }
        if (!class_exists('RuyiDb', false)) {
            class_exists('RuyiDb');
        }
        $defs = self::defs();
        foreach ($defs as $key => $d) {
            if (empty($d['vip']) || !is_array($d['vip'])) {
                continue;
            }
            $need = 0;
            for ($i = 0; $i < count($d['vip']); $i++) {
                if (RuyiDb::hasTierClaimed($pid, (int)$d['vip'][$i])) {
                    $need++;
                }
            }
            if ($need <= 0) {
                continue;
            }
            $cur = self::countOf($pid, $key);
            if ($cur < $need) {
                self::apply($pid, $key, $need - $cur);
            }
        }
    }

    /** 领取某一档 VIP 时自动生效的护法（精灵走礼包物品名，不走这里） */
    public static function applyVipGuards($pid, $level)
    {
        $level = (int)$level;
        $out = array();
        $defs = self::defs();
        foreach ($defs as $key => $d) {
            if (empty($d['vip']) || $d['type'] !== 'guard') {
                continue;
            }
            if (!in_array($level, $d['vip'], true)) {
                continue;
            }
            $msg = self::apply($pid, $key, 1);
            if ($msg !== '') {
                $out[] = $msg;
            }
        }
        return $out;
    }

    public static function isAutoPackItem($id, $name)
    {
        $name = trim((string)$name);
        $id = (int)$id;
        $defs = self::defs();
        foreach ($defs as $d) {
            if ($d['type'] !== 'spirit') {
                continue;
            }
            if ($name !== '' && !empty($d['item_names']) && in_array($name, $d['item_names'], true)) {
                return true;
            }
            if ($id > 0 && !empty($d['item_ids']) && in_array($id, $d['item_ids'], true)) {
                return true;
            }
        }
        return false;
    }

    public static function keyForItem($id, $name)
    {
        $name = trim((string)$name);
        $id = (int)$id;
        $defs = self::defs();
        foreach ($defs as $key => $d) {
            if ($name !== '' && !empty($d['item_names']) && in_array($name, $d['item_names'], true)) {
                return $key;
            }
            if ($id > 0 && !empty($d['item_ids']) && in_array($id, $d['item_ids'], true)) {
                return $key;
            }
        }
        return '';
    }

    public static function applyByItem($pid, $id, $name)
    {
        $key = self::keyForItem($id, $name);
        if ($key === '') {
            return '';
        }
        return self::apply($pid, $key, 1);
    }

    /** 使用召唤卡/残留精灵前：已生效的护法卡拒绝使用（不扣物品） */
    public static function usePrecheck($pid, $d)
    {
        $id = is_array($d) && isset($d['id']) ? (int)$d['id'] : 0;
        $name = is_array($d) && isset($d['name']) ? $d['name'] : '';
        $key = self::keyForItem($id, $name);
        if ($key === '') {
            return '该物品无法使用！';
        }
        $def = self::def($key);
        if ($def && $def['type'] === 'guard' && empty($def['stack']) && self::has($pid, $key)) {
            return '你已获得' . $def['name'] . '护法，无需再使用！';
        }
        return '';
    }

    /**
     * 使用物品：护法卡首次使用生效；礼包残留精灵若已随领取生效则只收回物品，不重复加属性。
     * 返回提示文字（不含「失去」行）。
     */
    public static function useItem($pid, $d)
    {
        $id = is_array($d) && isset($d['id']) ? (int)$d['id'] : 0;
        $name = is_array($d) && isset($d['name']) ? $d['name'] : '';
        $key = self::keyForItem($id, $name);
        if ($key === '') {
            return '该物品无法使用！';
        }
        $def = self::def($key);
        if ($def && $def['type'] === 'spirit') {
            self::syncFromClaims($pid);
            if (self::has($pid, $key)) {
                return '该精灵加持已随礼包生效，物品已收回。';
            }
        }
        $msg = self::apply($pid, $key, 1);
        if ($msg === '') {
            if ($def && $def['type'] === 'guard' && self::has($pid, $key)) {
                return '你已获得' . $def['name'] . '护法，无需再使用！';
            }
            return '使用失败！';
        }
        return $msg;
    }

    /** 角色号从 10000 起。旧的「大于 10000000」会把真人全部挡在护法外面。 */
    private static function playerOk($pid)
    {
        $pid = (int)$pid;
        if (class_exists('\\Hxxy\\Player\\IdService', true)) {
            return \Hxxy\Player\IdService::isValidPlayerId($pid);
        }
        return $pid >= 10000;
    }

    /**
     * 召唤卡已经扣掉、护法却没写上时，按使用记录补一次。
     * 只补不能叠加的护法，每个角色只查一遍。
     */
    public static function repairSpent($pid)
    {
        $pid = (int)$pid;
        if (!self::playerOk($pid)) {
            return;
        }
        if (!class_exists('PlayerDb', false)) {
            class_exists('PlayerDb');
        }
        if (class_exists('PlayerDb', false) && PlayerDb::get($pid, 'bless_spent_repair', '') === '1') {
            return;
        }
        if (!class_exists('ItemDb', false)) {
            class_exists('ItemDb');
        }
        $defs = self::defs();
        foreach ($defs as $key => $d) {
            if (!empty($d['stack']) || self::has($pid, $key)) {
                continue;
            }
            $ids = array();
            if (!empty($d['item_ids']) && is_array($d['item_ids'])) {
                foreach ($d['item_ids'] as $id) {
                    $ids[(int)$id] = 1;
                }
            }
            if (!empty($d['item_names']) && is_array($d['item_names'])) {
                foreach ($d['item_names'] as $nm) {
                    $row = ItemDb::one('SELECT id FROM item_def WHERE name=? LIMIT 1', 's', array($nm));
                    if ($row && isset($row['id'])) {
                        $ids[(int)$row['id']] = 1;
                    }
                }
            }
            $spent = false;
            foreach ($ids as $id => $_) {
                if ((int)$id <= 0) {
                    continue;
                }
                $log = ItemDb::one(
                    "SELECT id FROM item_log WHERE player_id=? AND item_id=? AND reason='use:player_bless' LIMIT 1",
                    'ii',
                    array($pid, (int)$id)
                );
                if ($log) {
                    $spent = true;
                    break;
                }
            }
            if ($spent) {
                self::apply($pid, $key, 1);
            }
        }
        if (class_exists('PlayerDb', false)) {
            PlayerDb::set($pid, 'bless_spent_repair', '1');
        }
    }

    public static function isBlessItemDef($d)
    {
        if (!is_array($d)) {
            return false;
        }
        $id = isset($d['id']) ? (int)$d['id'] : 0;
        $name = isset($d['name']) ? $d['name'] : '';
        return self::keyForItem($id, $name) !== '';
    }

    /** 把召唤卡/残留精灵改成可使用，玩家不必手工跑 SQL */
    public static function ensureItemsSqls()
    {
        return array(
            "INSERT INTO `item_def`
  (`id`,`name`,`category_id`,`type_text`,`description`,`bind`,`bind_type`,`trade_type`,
   `weight`,`level_req`,`stackable`,`max_stack`,`usable`,`consume_on_use`,`effect_type`,`effect_x`,
   `can_sell`,`can_drop`,`enabled`)
VALUES
  (10084,'暗黑妖娆女神召唤卡',6,'召唤卡','使用召唤暗黑妖娆女神为你护法。',0,0,1,
   1,1,1,99999999,1,1,'player_bless',0,
   1,1,1)
ON DUPLICATE KEY UPDATE
  `usable`=1,`consume_on_use`=1,`effect_type`='player_bless',`enabled`=1,`description`=VALUES(`description`)",
            "INSERT INTO `item_def`
  (`id`,`name`,`category_id`,`type_text`,`description`,`bind`,`bind_type`,`trade_type`,
   `weight`,`level_req`,`stackable`,`max_stack`,`usable`,`consume_on_use`,`effect_type`,`effect_x`,
   `can_sell`,`can_drop`,`enabled`)
VALUES
  (10081,'【皇者如意精灵】',5,'精灵','领取回馈礼包时自动生效，攻防元素+200，效果可叠加。',1,1,8,
   1,1,1,99999999,1,1,'player_bless',0,
   0,1,1)
ON DUPLICATE KEY UPDATE
  `usable`=1,`consume_on_use`=1,`effect_type`='player_bless',`enabled`=1",
            "INSERT INTO `item_def`
  (`id`,`name`,`category_id`,`type_text`,`description`,`bind`,`bind_type`,`trade_type`,
   `weight`,`level_req`,`stackable`,`max_stack`,`usable`,`consume_on_use`,`effect_type`,`effect_x`,
   `can_sell`,`can_drop`,`enabled`)
VALUES
  (10082,'【帝王如意精灵】',5,'精灵','领取回馈礼包时自动生效，攻防元素+200，效果可叠加。',1,1,8,
   1,1,1,99999999,1,1,'player_bless',0,
   0,1,1)
ON DUPLICATE KEY UPDATE
  `usable`=1,`consume_on_use`=1,`effect_type`='player_bless',`enabled`=1"
        );
    }

    public static function patchKey()
    {
        return 'pbless_' . md5(serialize(self::ensureItemsSqls()));
    }

    public static function ensureItems()
    {
        static $done = false;
        if ($done) return true;
        class_exists('PatchFlag');
        $key = self::patchKey();
        if (class_exists('PatchFlag', false) && PatchFlag::known($key)) {
            $done = true;
            return true;
        }
        if (!class_exists('ItemDb', false)) {
        }
        $db = ItemDb::conn();
        if (!$db) {
            return false;
        }
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $key)) {
            $done = true;
            return true;
        }
        $sqls = self::ensureItemsSqls();
        for ($i = 0; $i < count($sqls); $i++) {
            @$db->query($sqls[$i]);
        }
        if (method_exists('ItemDb', 'clearDef')) {
            ItemDb::clearDef(10084);
            ItemDb::clearDef(10081);
            ItemDb::clearDef(10082);
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $key);
        $done = true;
        return true;
    }

    /** 资料页按参考服用「那个男人 / 那个女人」，不写昵称。 */
    public static function profileWho($pid, $name)
    {
        $sex = 0;
        if (!class_exists('PlayerDb', false)) {
            class_exists('PlayerDb');
        }
        if (class_exists('PlayerDb', false) && method_exists('PlayerDb', 'char')) {
            $c = PlayerDb::char((int)$pid);
            if (is_array($c) && isset($c['sex'])) {
                $sex = (int)$c['sex'];
            }
        }
        if ($sex === 2) {
            return '那个女人';
        }
        if ($sex === 1) {
            return '那个男人';
        }
        return (string)$name;
    }

    /** 他人资料页输出加持/护法行（自己的状态页不要调用） */
    public static function renderProfileLines($pid, $name)
    {
        $pid = (int)$pid;
        self::syncFromClaims($pid);
        $who = self::profileWho($pid, $name);
        $html = '';
        $order = self::displayOrder();
        for ($i = 0; $i < count($order); $i++) {
            $key = $order[$i];
            if (!self::has($pid, $key)) {
                continue;
            }
            $d = self::def($key);
            $line = isset($d['line']) ? str_replace('{name}', $who, $d['line']) : '';
            if ($line === '') {
                continue;
            }
            $colored = self::colorText($line);
            if (!empty($d['click'])) {
                $npc = $pid . '_' . $key;
                $html .= iv_link($colored, self::PAGE, $npc) . "<br/>";
            } else {
                $html .= $colored . "<br/>";
            }
        }
        $hasSpirit = false;
        $sk = self::spiritKeys();
        for ($i = 0; $i < count($sk); $i++) {
            if (self::has($pid, $sk[$i])) {
                $hasSpirit = true;
                break;
            }
        }
        if ($hasSpirit) {
            $html .= self::colorText($name . '★★已经获得了【超级如意精灵】得加持★★') . "<br/>";
        }
        return $html;
    }

    public static function renderDetail($oid, $key)
    {
        $oid = (int)$oid;
        $d = self::def($key);
        if (!$d || empty($d['click']) || !self::has($oid, $key)) {
            echo "没有这项护法。<br/>";
            return false;
        }
        if (!empty($d['img'])) {
            echo '<img src="' . htmlspecialchars($d['img'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') . '" style="max-width:100%;"/><br/>';
        }
        if (!empty($d['detail_title'])) {
            echo htmlspecialchars($d['detail_title'], ENT_QUOTES, 'UTF-8') . "<br/>";
        }
        if (!empty($d['detail_lines']) && is_array($d['detail_lines'])) {
            for ($i = 0; $i < count($d['detail_lines']); $i++) {
                echo htmlspecialchars($d['detail_lines'][$i], ENT_QUOTES, 'UTF-8') . "<br/>";
            }
        }
        return true;
    }

    /** 防守方有神之玄武时，把进攻方物攻/魔攻降为 90%（大数用字符串） */
    public static function scalePkAttack(&$atk, &$matk, $defenderPid)
    {
        if (!self::has((int)$defenderPid, 'xuanwu')) {
            return;
        }
        $atk = self::mul90($atk);
        $matk = self::mul90($matk);
    }

    private static function mul90($v)
    {
        if ($v === null || $v === '') {
            return $v;
        }
        if (function_exists('calc')) {
            $n = calc($v, 90, 'mul');
            return calc($n, 100, 'div');
        }
        if (function_exists('bcmul')) {
            return bcdiv(bcmul((string)$v, '90', 0), '100', 0);
        }
        return (string)floor(((float)$v) * 0.9);
    }
}
