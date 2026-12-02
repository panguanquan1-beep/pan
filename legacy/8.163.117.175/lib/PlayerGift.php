<?php
/**
 * 查看玩家：赠送物品（v3开放）。先进详情再按输入数量赠送，拾取绑定/上锁/挂牌中的不可送。
 * PHP 5.6。
 */
require_once __DIR__ . '/ItemDb.php';
require_once __DIR__ . '/GongnengSet.php';
require_once __DIR__ . '/PlayerDb.php';

class PlayerGift
{
    public static function target($giver)
    {
        $ini = new iniFile('ache/' . (int)$giver . '/post.ini');
        $oid = (int)$ini->getItem('赠送人ID', '初始');
        $name = $ini->getItem('赠送人', '初始');
        return array($oid, $name !== null ? (string)$name : '');
    }

    public static function canGiveRow($row)
    {
        if (!$row || (int)$row['qty'] <= 0) {
            return false;
        }
        if (isset($row['location']) && $row['location'] === 'listing') {
            return false;
        }
        if (!empty($row['locked'])) {
            return false;
        }
        if (!empty($row['bound'])) {
            return false;
        }
        if (((int)$row['bind_type'] & 1) === 1) {
            return false;
        }
        // 装备涉及孔/强化，按件复制会丢属性，暂不开放赠送
        if ((int)$row['category_id'] === 1) {
            return false;
        }
        return true;
    }

    public static function listGiftable($pid, $kw)
    {
        $out = array();
        $list = ItemDb::bagList($pid, 0, 'bag', false);
        foreach ($list as $r) {
            if (!self::canGiveRow($r)) {
                continue;
            }
            if ($kw !== '' && strpos($r['name'], $kw) === false) {
                continue;
            }
            $out[] = $r;
        }
        return $out;
    }

    public static function receiverLabel($oid, $fallbackName)
    {
        include_once dirname(__DIR__) . '/fqxy/wp/player_view.php';
        $p = function_exists('pv_info') ? pv_info($oid) : null;
        $name = $fallbackName;
        $title = '';
        $vip = 0;
        if ($p) {
            if (!empty($p['玩家名字'])) {
                $name = $p['玩家名字'];
            }
            if (!empty($p['头衔'])) {
                $title = $p['头衔'];
            }
            if (isset($p['vip等级'])) {
                $vip = (int)$p['vip等级'];
            }
        }
        if ($vip <= 0 && class_exists('RuyiDb', false) === false) {
            $f = __DIR__ . '/RuyiDb.php';
            if (is_file($f)) {
                require_once $f;
            }
        }
        if ($vip <= 0 && class_exists('RuyiDb', false)) {
            $vip = (int)RuyiDb::getVipLevel($oid);
        }
        $lab = '';
        if ($title !== '') {
            $lab .= '『' . $title . '』';
        }
        $lab .= $name . '(' . $vip . '·' . (int)$oid . ')';
        return $lab;
    }

    public static function giveOne($giver, $rowId, $oid)
    {
        return self::giveQty($giver, $rowId, $oid, 1);
    }

    public static function giveQty($giver, $rowId, $oid, $qty)
    {
        $giver = (int)$giver;
        $rowId = (int)$rowId;
        $oid = (int)$oid;
        $qty = (int)$qty;
        if ($giver <= 10000000 || $oid <= 10000000 || $giver === $oid) {
            return '对方ID有误~~请重新赠送';
        }
        if ($qty <= 0) {
            return '请输入正确的数量';
        }
        if (GongnengSet::rejectsGift($oid)) {
            return '对方谢绝了你的赠送';
        }
        $row = ItemDb::row($giver, $rowId);
        if (!$row || $row['location'] !== 'bag') {
            return '要赠送的物品不存在';
        }
        if (!self::canGiveRow($row)) {
            return '该物品无法赠送';
        }
        if ((int)$row['qty'] < $qty) {
            return '数量不足';
        }
        include_once dirname(__DIR__) . '/fqxy/wp/item_view.php';
        list($bagCap) = iv_bag_cap($oid);
        $need = (int)$row['weight'] * $qty;
        if (ItemDb::weight($oid, 'bag') + $need > $bagCap) {
            return '对方负重不足，无法赠送';
        }
        $itemId = (int)$row['item_id'];
        $name = $row['name'];
        $def = ItemDb::def($itemId);
        if ($def && (int)$def['stackable'] && (int)$def['max_stack'] > 0) {
            $have = ItemDb::qty($oid, $itemId);
            if ($have + $qty > (int)$def['max_stack']) {
                return '对方无法接收这么多';
            }
        }
        // consumeRow 在扣光整堆时返回 0，用 ! 会误判失败，物品已被扣且不会发给对方。
        if (ItemDb::consumeRow($giver, $rowId, $qty, 'gift', 'send') === false) {
            return '赠送失败，请稍后再试';
        }
        if (\Hxxy\Player\BagService::kai()->legacyGive($oid, $itemId, $qty, 'gift', 'recv') === false) {
            \Hxxy\Player\BagService::kai()->legacyGive($giver, $itemId, $qty, 'gift', 'rollback');
            return '赠送失败，请稍后再试';
        }
        self::notify($giver, $oid, $name, $qty);
        return array('ok' => 1, 'name' => $name, 'qty' => $qty, 'oid' => $oid);
    }

    public static function notify($giver, $oid, $name, $qty)
    {
        $giver = (int)$giver;
        $uIni = new iniFile('ache/' . $giver . '/zt.ini');
        $fromName = $uIni->getItem('玩家信息', '玩家名字');
        $fromVip = $uIni->getItem('玩家信息', 'vip等级');
        $wjtake = '赠送了' . $name . 'x' . (int)$qty . '给你';
        $path = 'ache/' . (int)$oid;
        $file = $path . '/msg.ini';
        if (!class_exists('iniFile', false)) {
            return;
        }
        $iniFile = new iniFile($file);
        $hltpx1 = $iniFile->getCategory('玩家排序');
        if (!is_array($hltpx1)) {
            return;
        }
        $hkeyltpx1 = array();
        foreach (array_keys($hltpx1) as $key) {
            $hkeyltpx1[] = $hltpx1[$key];
        }
        $arr3 = $hkeyltpx1;
        foreach ($arr3 as $k => $v) {
            if ($v === '排序') {
                unset($arr3[$k]);
            }
        }
        $ltmax1 = $arr3 ? max($arr3) : 0;
        if ($ltmax1 === '排序' || $ltmax1 === null || $ltmax1 === '') {
            $ltmax1 = 0;
        }
        $ltmax1 = (int)$ltmax1 + 1;
        $zbidd2 = $giver . '_' . $ltmax1;
        $iniFile->addItem('玩家排序', array($zbidd2 => $ltmax1));
        $iniFile->addItem('玩家id', array($ltmax1 => $giver));
        $iniFile->addItem('玩家vip', array($ltmax1 => $fromVip));
        $iniFile->addItem('玩家名字', array($ltmax1 => $fromName));
        $iniFile->addItem('玩家发言', array($ltmax1 => $wjtake));
    }
}
