<?php
/**
 * 0448/0449 按全名查找材料，三种括号互不回退。
 * 商店与升装消耗用〖灵石〗/〖金豆〗/〖灵石包〗；不改名、不合并已有『』/【】定义。
 * PHP 5.6
 */
class TiangongItems
{
    public static function names()
    {
        return array(
            "『灵石』",
            "『金豆』",
            "『灵石包』",
            "『仙魂印记』",
            "【寻妖令】",
            "【副本通行证】",
            "【站岗灵符】（碎片）",
            "【站岗灵符】",
            "【逆鳞】",
            "【烈焰火羽】",
            "【灵晶】",
            "红宝石三",
            "蓝宝石三",
            "黄宝石三",
            "黄水晶二",
            "蓝水晶二",
            "红水晶二",
            "黄水晶三",
            "蓝水晶三",
            "红水晶三",
            "【勇闯兜率宫】",
            "【大胜兜率宫】（勇者）",
            "【怒斩冰火神兽】",
            "『天宫秘宝-负重』",
            "『天宫令牌』",
            "【青色记忆卷轴】",
            "【永恒之心】",
        );
    }

    public static function dbAvailable()
    {
        static $cached = null;
        if ($cached !== null) return $cached;
        if (class_exists('ItemDb', false) && method_exists('ItemDb', 'hasConn') && ItemDb::hasConn()) {
            return $cached = true;
        }
        $f = dirname(__FILE__) . '/../config/app.php';
        if (!is_file($f)) return $cached = false;
        if (!extension_loaded('mysqli') || !class_exists('mysqli')) return $cached = false;
        $c = include $f;
        if (empty($c['db']) || !is_array($c['db'])) return $cached = false;
        $d = $c['db'];
        if (function_exists('mysqli_report')) @mysqli_report(MYSQLI_REPORT_OFF);
        $port = isset($d['port']) ? (int)$d['port'] : 3306;
        $m = @new mysqli($d['host'], $d['user'], $d['pass'], $d['game_db'], $port);
        if (!$m || $m->connect_errno) return $cached = false;
        $m->close();
        return $cached = true;
    }

    public static function patchKey()
    {
        return 'tiangong_items_' . md5(implode("\0", self::names()));
    }

    public static function ensure()
    {
        static $done = false;
        if ($done) return true;
        if (!class_exists('PatchFlag', false)) {
            $pf = dirname(__FILE__) . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $flag = self::patchKey();
        if (class_exists('PatchFlag', false) && PatchFlag::known($flag)) {
            $done = true;
            return true;
        }
        if (!self::dbAvailable()) return false;
        if (!class_exists('ItemDb', false)) {
            $f = dirname(__FILE__) . '/ItemDb.php';
            if (is_file($f)) require_once $f;
        }
        if (!class_exists('ItemDb', false)) return false;
        $db = ItemDb::conn();
        if (!$db) return false;
        if (class_exists('PatchFlag', false) && PatchFlag::has($db, $flag)) {
            $done = true;
            return true;
        }
        foreach (self::names() as $name) {
            self::ensureName($db, $name);
        }
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $flag);
        $done = true;
        return true;
    }

    /** 只按全名插入缺失行，不 UPDATE 已有记录，不改旧名。 */
    public static function ensureName($db, $name)
    {
        $name = (string)$name;
        if ($name === '') return 0;
        $id = self::idByExactName($name, $db);
        if ($id > 0) return $id;
        $cat = 3;
        $type = '材料';
        $desc = $name;
        $extra = '';
        $bind = 0;
        $bindType = 0;
        $trade = 1;
        $weight = 1;
        $level = 1;
        $stack = 1;
        $maxStack = 99999999;
        $usable = 0;
        $sql = 'INSERT INTO item_def (name,category_id,slot_id,type_text,description,extra_desc,bind,bind_type,trade_type,weight,level_req,stackable,max_stack,usable,consume_on_use,can_sell,can_drop,enabled,base_holes) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 1, 1, 1, 0)';
        $st = $db->prepare($sql);
        if (!$st) return 0;
        $st->bind_param('sisssiiiiiiii', $name, $cat, $type, $desc, $extra, $bind, $bindType, $trade, $weight, $level, $stack, $maxStack, $usable);
        $ok = $st->execute();
        $id = $ok ? (int)$st->insert_id : 0;
        $st->close();
        return $id;
    }

    public static function idByExactName($name, $db = null)
    {
        $name = (string)$name;
        if ($name === '') return 0;
        if ($db === null) {
            if (!class_exists('ItemDb', false)) {
                $f = dirname(__FILE__) . '/ItemDb.php';
                if (is_file($f)) require_once $f;
            }
            if (!class_exists('ItemDb', false)) return 0;
            $db = @ItemDb::conn();
        }
        if (!$db) return 0;
        $st = @$db->prepare('SELECT id FROM item_def WHERE name=? AND enabled=1 ORDER BY id ASC LIMIT 1');
        if (!$st) return 0;
        $st->bind_param('s', $name);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        return $row ? (int)$row['id'] : 0;
    }

    /** 三种括号视为不同物品；不互相回退。无括号时也不去套括号。 */
    public static function findExact($name)
    {
        return self::idByExactName($name);
    }

    public static function bracketsOf($name)
    {
        $name = (string)$name;
        if (preg_match('/^『.*』$/u', $name)) return 'white';
        if (preg_match('/^【.*】$/u', $name)) return 'black';
        if (preg_match('/^〖.*〗$/u', $name)) return 'flower';
        return 'none';
    }

    public static function isSameMaterial($a, $b)
    {
        return ((string)$a === (string)$b);
    }
}
