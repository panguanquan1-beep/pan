<?php
/**
 * 0446 阐教/截教法宝、坐骑、解封丹：官方属性与文案（一字不差）。
 * 数据以官方物品页截图为准；商店兑换消耗仍以 0443/0444 已写入的 FactionCampShop 为准。
 * 【打神金砖(1级)】【落宝金钱(1级)】文案是「可以在轩辕坟不断进行升级的法宝！」。
 * PHP 5.6。ensure() 在首次访问商店或物品详情时写入/更新 item_def、item_attr，无需手工跑库。
 */
class FactionCampItems
{
    /** 部位：7法宝 8坐骑（docs_new_item_system.md / equip_slot） */
    const SLOT_FABAO = 7;
    const SLOT_MOUNT = 8;

    /**
     * 坐骑「使用可以提升hpXXXX点」写在 extra_desc，属性仍入库 hp 以便穿上加成；
     * 详情页按官方不显示 HP: 行（与落宝金钱/打神金砖的 HP:8083 行区分）。
     */
    public static function hideHpLine($extraDesc)
    {
        return $extraDesc !== '' && $extraDesc !== null && strpos($extraDesc, '使用可以提升hp') !== false;
    }

    /** @return array 全部道具档，键为名称 */
    public static function catalog()
    {
        $out = array();
        foreach (self::defs() as $d) $out[$d['name']] = $d;
        return $out;
    }

    public static function byName($name)
    {
        $all = self::catalog();
        return isset($all[$name]) ? $all[$name] : null;
    }

    /**
     * 按官方物品页拼属性行（含 (+0)），不含宝石孔/等级/重量。
     * HP 行仅在官方有 HP: 时出现。
     */
    public static function attrLines($d, $plain = false)
    {
        $a = isset($d['attrs']) ? $d['attrs'] : array();
        $extra = isset($d['extra_desc']) ? $d['extra_desc'] : '';
        $out = '';
        foreach (array('hp' => 'HP', 'mp' => 'MP') as $k => $l) {
            if (!isset($a[$k])) continue;
            if ($k === 'hp' && self::hideHpLine($extra)) continue;
            $out .= $l . ':' . $a[$k][1] . ($plain ? '' : '(+0)') . "<br/>";
        }
        foreach (array('atk' => '攻击', 'def' => '防御', 'matk' => '魔攻') as $k => $l) {
            if (!isset($a[$k])) continue;
            $out .= $l . ':' . $a[$k][0] . '-' . $a[$k][1] . ($plain ? '' : '(+0)') . "<br/>";
        }
        foreach (array('atk' => '攻击元素', 'def' => '防御元素') as $p => $l) {
            $e = array();
            foreach (array('ice' => '冰', 'fire' => '火', 'thunder' => '雷') as $k => $c) {
                $key = $p . '_' . $k;
                if (isset($a[$key]) && $a[$key][1] != 0) $e[] = $c . '+' . $a[$key][1];
            }
            if ($e) $out .= $l . ':' . implode(' ', $e) . "<br/>";
        }
        return $out;
    }

    /** 官方描述区：绑定前缀由页面 iv_bind_prefix 补，这里只返回 description + extra_desc */
    public static function bodyText($d)
    {
        $s = isset($d['desc']) ? $d['desc'] : '';
        if (!empty($d['extra_desc'])) $s .= "\n" . $d['extra_desc'];
        return $s;
    }

    /**
     * 写入或更新 item_def / item_attr。已有同名道具保留原 id，只改属性与文案。
     * CLI 无 mysqli 时直接返回 false。
     */
    /** 目录与文案的稳定哈希；内容不变则 ensure 整段跳过。 */
    public static function catalogHash()
    {
        return md5(serialize(self::defs()));
    }

    public static function patchKey()
    {
        return 'fci_' . self::catalogHash();
    }

    public static function ensure()
    {
        static $done = false;
        if ($done) return true;
        class_exists('PatchFlag');
        $key = self::patchKey();
        // 进程内已确认过（含测试 prime），不再打开数据库、不再重写 item_def/item_attr。
        if (class_exists('PatchFlag', false) && PatchFlag::known($key)) {
            $done = true;
            return true;
        }
        if (!function_exists('mysqli_report')) return false;
        if (!class_exists('ItemDb', false)) return false;
        $db = ItemDb::conn();
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $key)) {
            $done = true;
            return true;
        }
        foreach (self::defs() as $d) {
            self::upsertOne($db, $d);
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $key);
        $done = true;
        return true;
    }

    private static function upsertOne($db, $d)
    {
        $name = $d['name'];
        $ids = array();
        $st = $db->prepare('SELECT id FROM item_def WHERE name=?');
        if ($st) {
            $st->bind_param('s', $name);
            $st->execute();
            $res = $st->get_result();
            while ($res && ($r = $res->fetch_assoc())) $ids[] = (int)$r['id'];
            $st->close();
        }
        $isEq = ($d['kind'] !== 'consumable');
        $slot = $isEq ? (int)$d['slot_id'] : null;
        $cat = $isEq ? 1 : 3;
        $trade = $isEq ? 3 : 1;
        $stack = $isEq ? 0 : 1;
        $maxStack = $isEq ? 1 : 99999999;
        $holes = $isEq ? (int)$d['holes'] : 0;
        $level = $isEq ? (int)$d['level'] : 1;
        $usable = $isEq ? 0 : 1;
        $desc = $d['desc'];
        $extra = isset($d['extra_desc']) ? $d['extra_desc'] : '';
        $type = $d['type_text'];
        $weight = (int)$d['weight'];
        $bind = 1;
        $bindType = 1;
        if (!$ids) {
            if ($isEq) {
                $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,0,1,1,1,?)';
                $st = $db->prepare($sql);
                if (!$st) return false;
                $st->bind_param('siisssiiiiiiiii', $name, $cat, $slot, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $holes);
            } else {
                $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?,?,NULL,?,?,?,?,?,?,?,?,?,?,?,0,1,1,1,0)';
                $st = $db->prepare($sql);
                if (!$st) return false;
                $st->bind_param('sisssiiiiiiii', $name, $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable);
            }
            if (!$st->execute()) { $st->close(); return false; }
            $ids[] = (int)$st->insert_id;
            $st->close();
        } else {
            foreach ($ids as $id) {
                if ($isEq) {
                    $sql = 'UPDATE item_def SET category_id=?, slot_id=?, type_text=?, description=?, extra_desc=?, bind=?, bind_type=?, trade_type=?, weight=?, level_req=?, stackable=?, max_stack=?, usable=?, can_sell=1, can_drop=1, enabled=1, base_holes=? WHERE id=?';
                    $st = $db->prepare($sql);
                    if (!$st) continue;
                    $st->bind_param('iisssiiiiiiiiii', $cat, $slot, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $holes, $id);
                } else {
                    $sql = 'UPDATE item_def SET category_id=?, slot_id=NULL, type_text=?, description=?, extra_desc=?, bind=?, bind_type=?, trade_type=?, weight=?, level_req=?, stackable=?, max_stack=?, usable=?, can_sell=1, can_drop=1, enabled=1, base_holes=0 WHERE id=?';
                    $st = $db->prepare($sql);
                    if (!$st) continue;
                    $st->bind_param('isssiiiiiiiii', $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable, $id);
                }
                $st->execute();
                $st->close();
            }
        }
        if (!$isEq && !empty($d['effect_type'])) {
            $et = (string)$d['effect_type'];
            $ex = isset($d['effect_x']) ? (int)$d['effect_x'] : 0;
            $st = $db->prepare('UPDATE item_def SET effect_type=?, effect_x=?, consume_on_use=1, usable=1 WHERE id=?');
            if ($st) {
                foreach ($ids as $id) {
                    $st->bind_param('sii', $et, $ex, $id);
                    $st->execute();
                }
                $st->close();
            }
        }
        foreach ($ids as $id) {
            self::replaceAttrs($db, $id, isset($d['attrs']) ? $d['attrs'] : array());
            if (method_exists('ItemDb', 'clearDef')) ItemDb::clearDef($id);
        }
        return true;
    }

    private static function replaceAttrs($db, $id, $attrs)
    {
        $id = (int)$id;
        $st = $db->prepare('DELETE FROM item_attr WHERE item_id=?');
        if ($st) { $st->bind_param('i', $id); $st->execute(); $st->close(); }
        if (!$attrs) return;
        $st = $db->prepare('INSERT INTO item_attr (item_id, attr_key, min_val, max_val) VALUES (?,?,?,?)');
        if (!$st) return;
        foreach ($attrs as $k => $v) {
            $min = (int)$v[0];
            $max = (int)$v[1];
            $st->bind_param('isii', $id, $k, $min, $max);
            $st->execute();
        }
        $st->close();
    }

    private static function e($min, $max = null)
    {
        if ($max === null) $max = $min;
        return array((int)$min, (int)$max);
    }

    private static function elem3($prefix, $n)
    {
        $n = (int)$n;
        return array(
            $prefix . '_ice' => self::e($n),
            $prefix . '_fire' => self::e($n),
            $prefix . '_thunder' => self::e($n),
        );
    }

    private static function fabao($name, $desc, $holes, $level, $attrs)
    {
        return array(
            'name' => $name,
            'kind' => 'fabao',
            'type_text' => '防具-法宝',
            'slot_id' => self::SLOT_FABAO,
            'desc' => $desc,
            'extra_desc' => '',
            'holes' => $holes,
            'level' => $level,
            'weight' => 20,
            'attrs' => $attrs,
        );
    }

    private static function mount($name, $desc, $extra, $holes, $level, $attrs)
    {
        return array(
            'name' => $name,
            'kind' => 'mount',
            'type_text' => '防具-坐骑',
            'slot_id' => self::SLOT_MOUNT,
            'desc' => $desc,
            'extra_desc' => $extra,
            'holes' => $holes,
            'level' => $level,
            'weight' => 2,
            'attrs' => $attrs,
        );
    }

    private static function els($atkN, $defN = 0)
    {
        $a = self::elem3('atk', $atkN);
        if ($defN > 0) $a = array_merge($a, self::elem3('def', $defN));
        return $a;
    }

    public static function defs()
    {
        $list = array();

        // ----- 阐教法宝 -----
        $list[] = self::fabao('【仙灵剑】', '(人宠通用)仙界弟子常用的一把仙灵剑！', 2, 60, array_merge(
            array('atk' => self::e(43, 62), 'matk' => self::e(28, 40)),
            self::els(1, 0)
        ));
        $list[] = self::fabao('【灵道剑】', '(人宠通用)仙界弟子常用的一把仙灵剑！', 3, 60, array_merge(
            array('atk' => self::e(120, 174), 'matk' => self::e(99, 143)),
            self::els(1, 2)
        ));
        $list[] = self::fabao('【碧玉火云阵】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得的！', 3, 80, array_merge(
            array('atk' => self::e(420, 609), 'def' => self::e(105, 152), 'matk' => self::e(365, 529)),
            self::els(8, 2)
        ));
        $list[] = self::fabao('【无极破神丁】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得了的！', 3, 80, array_merge(
            array('atk' => self::e(620, 899), 'def' => self::e(105, 152), 'matk' => self::e(1165, 1689)),
            self::els(15, 15)
        ));
        $list[] = self::fabao('【三宝玉如意】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得的！', 4, 90, array_merge(
            array('atk' => self::e(960, 1392), 'def' => self::e(156, 226), 'matk' => self::e(1458, 2114)),
            self::els(55, 55)
        ));
        $list[] = self::fabao('【落宝金钱(1级)】', '(人宠通用)可以在轩辕坟不断进行升级的法宝！', 6, 95, array_merge(
            array('hp' => self::e(8083), 'atk' => self::e(1260, 1827), 'def' => self::e(332, 481), 'matk' => self::e(1858, 2694)),
            self::els(60, 60)
        ));

        // ----- 截教法宝 -----
        $list[] = self::fabao('【魔爆剑】', '(人宠通用)魔界弟子常用的一把仙灵剑！', 2, 60, array_merge(
            array('atk' => self::e(43, 62), 'matk' => self::e(28, 40)),
            self::els(1, 0)
        ));
        $list[] = self::fabao('【魔魂盾】', '(人宠通用)魔界弟子常用的一把法宝！', 3, 60, array_merge(
            array('atk' => self::e(110, 159), 'matk' => self::e(130, 188)),
            self::els(1, 2)
        ));
        $list[] = self::fabao('【七彩灵鸿幡】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得的！', 3, 80, array_merge(
            array('atk' => self::e(320, 464), 'def' => self::e(105, 152), 'matk' => self::e(465, 674)),
            self::els(5, 6)
        ));
        $list[] = self::fabao('【紫罗星天】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得的！', 3, 80, array_merge(
            array('atk' => self::e(920, 1334), 'def' => self::e(105, 152), 'matk' => self::e(965, 1399)),
            self::els(15, 15)
        ));
        $list[] = self::fabao('【血色月晶轮】', '(人宠通用)如此厉害的法宝不是谁都能驾驭得的！', 4, 90, array_merge(
            array('atk' => self::e(960, 1392), 'def' => self::e(156, 226), 'matk' => self::e(1458, 2114)),
            self::els(55, 55)
        ));
        $list[] = self::fabao('【打神金砖(1级)】', '(人宠通用)可以在轩辕坟不断进行升级的法宝！', 6, 95, array_merge(
            array('hp' => self::e(8083), 'atk' => self::e(1260, 1827), 'def' => self::e(332, 481), 'matk' => self::e(1858, 2694)),
            self::els(60, 60)
        ));

        // ----- 阐教坐骑 -----
        $list[] = self::mount('【白鹤】', '仙界弟子的初级坐骑！', '', 1, 60, array_merge(
            array('atk' => self::e(43, 62), 'matk' => self::e(28, 40)),
            self::els(1, 5)
        ));
        $list[] = self::mount('【仙鹤】', '仙界弟子的初级坐骑！', '使用可以提升hp3000点！', 2, 60, array_merge(
            array('hp' => self::e(3000), 'atk' => self::e(65, 94), 'matk' => self::e(28, 40)),
            self::els(5, 15)
        ));
        $list[] = self::mount('【金毛吼】', '仙界弟子的中级坐骑！', '使用可以提升hp13000点！', 3, 60, array_merge(
            array('hp' => self::e(13000), 'atk' => self::e(165, 239), 'matk' => self::e(128, 185)),
            self::els(15, 35)
        ));
        $list[] = self::mount('【碧水金睛兽】', '仙界弟子的中级坐骑！', "使用可以提升hp53000点！\n可以在双龙桥合成为更高级的坐骑！", 4, 70, array_merge(
            array('hp' => self::e(53000), 'atk' => self::e(357, 517), 'matk' => self::e(356, 516)),
            self::els(25, 50)
        ));

        // ----- 截教坐骑 -----
        $list[] = self::mount('【花斑豹】', '魔界弟子的初级坐骑！', '', 1, 60, array_merge(
            array('atk' => self::e(43, 62), 'matk' => self::e(28, 40)),
            self::els(1, 5)
        ));
        $list[] = self::mount('【金钱豹】', '魔界弟子的初级坐骑！', '使用可以提升hp3000点！', 2, 60, array_merge(
            array('hp' => self::e(3000), 'atk' => self::e(65, 94), 'matk' => self::e(28, 40)),
            self::els(5, 15)
        ));
        $list[] = self::mount('【独角兽】', '魔界弟子的中级坐骑！', '使用可以提升hp13000点！', 3, 60, array_merge(
            array('hp' => self::e(13000), 'atk' => self::e(165, 239), 'matk' => self::e(128, 185)),
            self::els(15, 35)
        ));
        $list[] = self::mount('【墨角玉麒麟】', '魔界弟子的中级坐骑！', "使用可以提升hp53000点！\n\n可以在双龙桥合成为更高级的坐骑！", 4, 70, array_merge(
            array('hp' => self::e(53000), 'atk' => self::e(357, 517), 'matk' => self::e(356, 516)),
            self::els(25, 50)
        ));

        // ----- 两阵共用坐骑 -----
        $list[] = self::mount('【五爪金龙】', '一只五爪金龙！张牙舞爪甚是厉害！', "使用可以提升hp158000点！\n下一阶段在【双龙桥】-【白无常】-【命运试练】处魔化！", 6, 109, array_merge(
            array('hp' => self::e(158000), 'atk' => self::e(783, 1135), 'matk' => self::e(784, 1136)),
            self::els(135, 180)
        ));

        // ----- 消耗品：使用后把等级上限解封到 effect_x -----
        $list[] = array(
            'name' => '【天道飞升丹】',
            'kind' => 'consumable',
            'type_text' => '消耗品',
            'slot_id' => 0,
            'desc' => '使用可以将未转生99级的玩家等级上限解封至109级！',
            'extra_desc' => '',
            'holes' => 0,
            'level' => 1,
            'weight' => 1,
            'effect_type' => 'level_cap',
            'effect_x' => 109,
            'attrs' => array(),
        );
        $list[] = array(
            'name' => '【渡厄丹(119)】',
            'kind' => 'consumable',
            'type_text' => '消耗品',
            'slot_id' => 0,
            'desc' => '转生后等级上限119。使用可以把上限解封到139级！',
            'extra_desc' => '',
            'holes' => 0,
            'level' => 1,
            'weight' => 1,
            'effect_type' => 'level_cap',
            'effect_x' => 139,
            'attrs' => array(),
        );
        return $list;
    }
}
