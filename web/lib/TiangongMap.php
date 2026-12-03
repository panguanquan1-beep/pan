<?php
/**
 * 0448 天宫地图（dtx=23）：按官方 excel 01/02/03 对齐场景名、出口与可见入口。
 * 不编副本内部，不发明转生/封神台/宝石升级公式。不改枉死城。
 * PHP 5.6
 */
class TiangongMap
{
    const DTX = 23;
    const FLAG = 'tiangong_map_0448';

    const DTY_JIEYIN = 0;
    const DTY_CAIHONG = 1;
    const DTY_CHAOHUI = 2;
    const DTY_LINGXIAO = 3;
    const DTY_HOUGONG = 4;
    const DTY_PIXIAN = 5;
    const DTY_YUNLU_W = 6;
    const DTY_ZHENBAO = 7;
    const DTY_FENGSHEN = 8;
    const DTY_XITIAN = 9;
    const DTY_SANQING = 10;
    const DTY_JINGJU = 11;
    const DTY_YUNLOU = 12;
    const DTY_TONGLU = 13;
    const DTY_ZIWEI = 14;
    const DTY_LINGXU1 = 15;
    const DTY_LINGXU2 = 16;
    const DTY_BAOGUANG = 17;
    const DTY_DAOLI = 18;
    const DTY_MAYU = 19;
    const DTY_YUNLU_E = 20;
    const DTY_HUALE = 21;
    const DTY_YUHUA = 22;
    const DTY_YAOCHI = 23;
    const DTY_DOUSHUAI = 24;
    const DTY_BEITIAN = 25;
    const DTY_HUGUO = 26;
    const DTY_BINGYING = 27;
    const DTY_DONGTIAN = 28;
    const DTY_ZHANYAO = 29;
    const DTY_TONGMING = 30;
    const DTY_PISHA = 31;
    const DTY_XINGYUE = 32;
    const DTY_TAIYIN = 33;
    const DTY_TIANWANG = 34;
    const DTY_ZHUQUE = 35;
    const DTY_XINGRI = 36;
    const DTY_TAIYANG = 37;
    const DTY_BAIHU = 38;
    const DTY_NANTIAN = 39;
    const DTY_DADAO = 40;
    const DTY_HUAYAO = 41;
    const DTY_WUMING = 42;
    const DTY_QIANYUN = 43;
    const DTY_HOUHUAYUAN = 44;
    const DTY_LONGDIAN = 45;
    const DTY_CAIFENG = 46;
    const DTY_XUANWU = 47;
    const DTY_QINGLONG = 48;

    public static function isZone($dtx)
    {
        return (int)$dtx === self::DTX;
    }

    public static function ex($name, $dty)
    {
        return array('name' => $name, 'label' => $name, 'dtx' => self::DTX, 'dty' => (int)$dty);
    }

    /** @return array dty => room */
    public static function rooms()
    {
        $rooms = array();
        $add = function ($dty, $name, $exits, $npcs = array(), $include = '', $desc = '') use (&$rooms) {
            if ($desc === '') $desc = $name . '往哪里走呢？';
            $row = array('name' => $name, 'desc' => $desc, 'descr' => $desc, 'exits' => $exits, 'npcs' => $npcs);
            if ($include !== '') $row['include_before'] = $include;
            $rooms[(int)$dty] = $row;
        };
        $npc = function ($id, $name, $cmd = 772) {
            return array('id' => $id, 'name' => $name, 'cmd' => $cmd, 'color' => 'blue', 'pos' => 'below_img');
        };

        $add(0, '接引殿', array(
            'up' => self::ex('彩虹楼', 1),
            'down' => self::ex('南天门', 39),
            'left' => self::ex('毗沙宫', 31),
            'right' => self::ex('朱雀殿', 35),
        ), array(), './rwmap/tg0.php', '一座天宫忽隐忽现于云遮雾绕之中。');

        $add(1, '彩虹楼', array(
            'up' => self::ex('朝会殿', 2),
            'down' => self::ex('接引殿', 0),
        ));
        $add(2, '朝会殿', array(
            'up' => self::ex('凌霄宝殿', 3),
            'down' => self::ex('彩虹楼', 1),
            'left' => self::ex('披香宫', 5),
            'right' => self::ex('华乐宫', 21),
        ));
        $add(3, '凌霄宝殿', array(
            'up' => self::ex('后宫', 4),
            'down' => self::ex('朝会殿', 2),
        ), array(
            $npc('tg_zhuansheng_yudi', "『转生』玉帝"),
            $npc('tg_zhuansheng_taibai', "『转生』太白金星"),
        ));
        $add(4, '后宫', array(
            'up' => self::ex('后花园', 44),
            'down' => self::ex('凌霄宝殿', 3),
            'left' => self::ex('彩凤殿', 46),
            'right' => self::ex('龙殿', 45),
        ));
        $add(44, '后花园', array(
            'up' => self::ex('瞳卢宫', 13),
            'down' => self::ex('后宫', 4),
        ));
        $add(46, '彩凤殿', array(
            'right' => self::ex('后宫', 4),
        ));
        $add(45, '龙殿', array(
            'left' => self::ex('后宫', 4),
        ));

        $add(5, '披香宫', array(
            'up' => self::ex('御花园', 22),
            'down' => self::ex('五明宫', 42),
            'left' => self::ex('云路', 6),
            'right' => self::ex('朝会殿', 2),
        ), array(
            $npc('tg_huntong', '金童（婚饰升级）', 809),
        ));
        $add(22, '御花园', array(
            'up' => self::ex('瑶池', 23),
            'down' => self::ex('披香宫', 5),
        ), array(
            $npc('tg_zhuansheng_baihua', "『转生』百花仙子"),
        ));
        $add(23, '瑶池', array(
            'down' => self::ex('御花园', 22),
        ), array(
            $npc('tg_pantao', '进入【蟠桃园】'),
        ), './rwmap/tg23.php');

        $add(6, '云路', array(
            'up' => self::ex('兜率宫', 24),
            'down' => self::ex('星月宫', 32),
            'left' => self::ex('珍宝阁', 7),
            'right' => self::ex('披香宫', 5),
        ));
        $add(7, '珍宝阁', array(
            'up' => self::ex('封神台', 8),
            'right' => self::ex('云路', 6),
        ));
        $add(8, '封神台', array(
            'up' => self::ex('三清宫', 10),
            'down' => self::ex('珍宝阁', 7),
            'left' => self::ex('西天门', 9),
        ), array(
            $npc('tg_fengshen', "『封神台』（师门装备转换）"),
        ));
        $add(9, '西天门', array(
            'right' => self::ex('封神台', 8),
        ));
        $add(10, '三清宫', array(
            'down' => self::ex('封神台', 8),
            'right' => self::ex('净居宫', 11),
        ));
        $add(11, '净居宫', array(
            'down' => self::ex('兜率宫', 24),
            'left' => self::ex('三清宫', 10),
            'right' => self::ex('云楼宫', 12),
        ));
        $add(12, '云楼宫', array(
            'left' => self::ex('净居宫', 11),
            'right' => self::ex('瞳卢宫', 13),
        ));
        $add(24, '兜率宫', array(
            'up' => self::ex('净居宫', 11),
            'down' => self::ex('云路', 6),
        ), array(
            $npc('tg_ljl', '【老君炉】(副本)'),
        ), 'rwmap/tg24.php');
        $add(32, '星月宫', array(
            'up' => self::ex('云路', 6),
            'down' => self::ex('太阴宫', 33),
        ));
        $add(33, '太阴宫', array(
            'up' => self::ex('星月宫', 32),
            'right' => self::ex('五明宫', 42),
        ));

        $add(42, '五明宫', array(
            'up' => self::ex('披香宫', 5),
            'left' => self::ex('太阴宫', 33),
            'right' => self::ex('通明宫', 30),
        ));
        $add(30, '通明宫', array(
            'up' => self::ex('花药宫', 41),
            'down' => self::ex('毗沙宫', 31),
            'left' => self::ex('五明宫', 42),
            'right' => self::ex('遣云宫', 43),
        ));
        $add(41, '花药宫', array(
            'down' => self::ex('通明宫', 30),
        ));
        $add(43, '遣云宫', array(
            'left' => self::ex('通明宫', 30),
        ));
        $add(31, '毗沙宫', array(
            'up' => self::ex('通明宫', 30),
            'right' => self::ex('接引殿', 0),
        ));

        $add(13, '瞳卢宫', array(
            'up' => self::ex('北天门', 25),
            'down' => self::ex('后花园', 44),
            'left' => self::ex('云楼宫', 12),
            'right' => self::ex('紫微宫', 14),
        ));
        $add(25, '北天门', array(
            'down' => self::ex('瞳卢宫', 13),
        ));
        $add(14, '紫微宫', array(
            'down' => self::ex('护国街', 26),
            'left' => self::ex('瞳卢宫', 13),
            'right' => self::ex('灵虚殿', 15),
        ), array(
            $npc('tg_zhuansheng_shenying', "『转生』神瑛侍卫"),
        ));
        $add(15, '灵虚殿', array(
            'left' => self::ex('紫微宫', 14),
            'right' => self::ex('灵虚殿', 16),
        ));
        $add(16, '灵虚殿', array(
            'down' => self::ex('宝光殿', 17),
            'left' => self::ex('灵虚殿', 15),
        ));
        $add(17, '宝光殿', array(
            'up' => self::ex('灵虚殿', 16),
            'down' => self::ex('忉利殿', 18),
        ), array(
            $npc('tg_gem3', '三级宝石水晶升级'),
        ));
        $add(18, '忉利殿', array(
            'up' => self::ex('宝光殿', 17),
            'down' => self::ex('马御间', 19),
            'right' => self::ex('东天门', 28),
        ));
        $add(19, '马御间', array(
            'up' => self::ex('忉利殿', 18),
            'left' => self::ex('云路', 20),
        ));
        $add(28, '东天门', array(
            'left' => self::ex('忉利殿', 18),
        ));
        $add(20, '云路', array(
            'up' => self::ex('斩妖台', 29),
            'down' => self::ex('星日宫', 36),
            'left' => self::ex('华乐宫', 21),
            'right' => self::ex('马御间', 19),
        ));
        $add(29, '斩妖台', array(
            'down' => self::ex('云路', 20),
        ));
        $add(21, '华乐宫', array(
            'up' => self::ex('天宫兵营', 27),
            'down' => self::ex('玄武殿', 47),
            'left' => self::ex('朝会殿', 2),
            'right' => self::ex('云路', 20),
        ));
        $add(26, '护国街', array(
            'up' => self::ex('紫微宫', 14),
            'down' => self::ex('天宫兵营', 27),
        ));
        $add(27, '天宫兵营', array(
            'up' => self::ex('护国街', 26),
            'down' => self::ex('华乐宫', 21),
        ));
        $add(47, '玄武殿', array(
            'up' => self::ex('华乐宫', 21),
            'down' => self::ex('天王殿', 34),
        ));
        $add(34, '天王殿', array(
            'up' => self::ex('玄武殿', 47),
            'down' => self::ex('朱雀殿', 35),
            'left' => self::ex('白虎殿', 38),
            'right' => self::ex('青龙殿', 48),
        ));
        $add(38, '白虎殿', array(
            'right' => self::ex('天王殿', 34),
        ));
        $add(48, '青龙殿', array(
            'left' => self::ex('天王殿', 34),
        ));
        $add(35, '朱雀殿', array(
            'up' => self::ex('天王殿', 34),
            'left' => self::ex('接引殿', 0),
            'right' => self::ex('太阳殿', 37),
        ));
        $add(36, '星日宫', array(
            'up' => self::ex('云路', 20),
            'down' => self::ex('太阳殿', 37),
        ));
        $add(37, '太阳殿', array(
            'up' => self::ex('星日宫', 36),
            'left' => self::ex('朱雀殿', 35),
        ));

        $add(39, '南天门', array(
            'up' => self::ex('接引殿', 0),
            'down' => self::ex('天宫大道', 40),
        ));
        $add(40, '天宫大道', array(
            'up' => self::ex('南天门', 39),
        ), array(
            $npc('tg_qlwrf', '【囚灵无日峰】（副本）'),
        ));

        ksort($rooms, SORT_NUMERIC);
        return $rooms;
    }

    public static function forbiddenNames()
    {
        return array('枸死城', '兔率宫', '蟾桃园', '神瑾', '介利殿', '壶豆', '旹魁', '静居宫', '凌霄殿', '韧利殿', '御马间', '太阴殿', '朱雀宫', '天兵营', '灵虚宫', '灵宫殿');
    }

    public static function officialNames()
    {
        return array('枉死城', '兜率宫', '蟠桃园', '神瑛侍卫', '忉利殿', '逆鳞', '旱魃鬼面', '净居宫', '凌霄宝殿', '马御间', '太阴宫', '朱雀殿', '天宫兵营', '灵虚殿');
    }

    public static function fixLoc(&$loc, $dtx, $dty, $pid = 0)
    {
        if ((int)$dtx !== self::DTX) return;
        $dty = (int)$dty;
        $rooms = self::rooms();
        if (!isset($rooms[$dty])) return;
        $def = $rooms[$dty];
        if (!is_array($loc)) $loc = array();
        $loc['name'] = $def['name'];
        if (isset($def['desc'])) {
            $loc['desc'] = $def['desc'];
            $loc['descr'] = $def['desc'];
        }
        $loc['exits'] = $def['exits'];
        if ($dty === self::DTY_JIEYIN) {
            return;
        }
        $keep = array();
        if (!empty($loc['npcs']) && is_array($loc['npcs'])) {
            foreach ($loc['npcs'] as $n) {
                $nm = isset($n['name']) ? $n['name'] : '';
                if (self::isOfficialOverlayName($nm, $def['npcs'])) continue;
                $keep[] = $n;
            }
        }
        $loc['npcs'] = array_merge($def['npcs'], $keep);
    }

    private static function isOfficialOverlayName($nm, $official)
    {
        foreach ($official as $o) {
            if (isset($o['name']) && $o['name'] === $nm) return true;
            $on = isset($o['name']) ? $o['name'] : '';
            if ($on !== '' && $nm !== '' && (strpos($nm, $on) !== false || strpos($on, $nm) !== false)) return true;
        }
        $keys = array('封神台', '老君炉', '太上老君', '蟠桃园', '百花仙子', '金童', '玉帝', '太白金星', '神瑛侍卫', '三级宝石', '斩妖台', '囚灵无日峰');
        foreach ($keys as $k) {
            if ($nm !== '' && strpos($nm, $k) !== false) return true;
        }
        return false;
    }

    public static function ensure()
    {
        static $done = false;
        if ($done) return true;
        if (!class_exists('TiangongItems', false)) {
            $fi = dirname(__FILE__) . '/TiangongItems.php';
            if (is_file($fi)) require_once $fi;
        }
        if (!class_exists('ItemDb', false)) {
            $f = dirname(__FILE__) . '/ItemDb.php';
            if (is_file($f)) require_once $f;
        }
        if (!class_exists('ItemDb', false)) return false;
        if (class_exists('TiangongItems', false) && !TiangongItems::dbAvailable()) return false;
        $db = ItemDb::conn();
        if (!$db) return false;

        if (!class_exists('PatchFlag', false)) {
            $pf = dirname(__FILE__) . '/PatchFlag.php';
            if (is_file($pf)) require_once $pf;
        }
        $k = self::FLAG;
        if (class_exists('PatchFlag', false) && (PatchFlag::known($k) || PatchFlag::has($db, $k))) {
            $done = true;
            return true;
        }

        self::ensureHouse($db);
        if (class_exists('TiangongItems', false) || is_file(dirname(__FILE__) . '/TiangongItems.php')) {
            if (!class_exists('TiangongItems', false)) require_once dirname(__FILE__) . '/TiangongItems.php';
            TiangongItems::ensure();
        }

        $ok = self::upsertRooms($db);
        if (!$ok) return false;
        if (class_exists('PatchFlag', false)) PatchFlag::set($db, $k);
        if (class_exists('MapStore', false) && method_exists('MapStore', 'forgetZone')) {
            MapStore::forgetZone(self::DTX);
        }
        $done = true;
        return true;
    }

    private static function upsertRooms($db)
    {
        $rooms = self::rooms();
        $stLocU = $db->prepare('UPDATE map_loc SET name=?, descr=?, include_before=? WHERE dtx=? AND dty=?');
        $stLocI = $db->prepare('INSERT INTO map_loc (dtx,dty,name,descr,monster_inc,include_before) VALUES (?,?,?,?,NULL,?)');
        $stLocQ = $db->prepare('SELECT name FROM map_loc WHERE dtx=? AND dty=?');
        $stDel = $db->prepare('DELETE FROM map_exit WHERE dtx=? AND dty=?');
        $stIns = $db->prepare('INSERT INTO map_exit (dtx,dty,dir,name,label,seq,to_dtx,to_dty) VALUES (?,?,?,?,?,?,?,?)');
        if (!$stLocU || !$stLocI || !$stLocQ || !$stDel || !$stIns) return false;
        $dtx = self::DTX;
        foreach ($rooms as $dty => $row) {
            $dty = (int)$dty;
            $name = $row['name'];
            $desc = isset($row['desc']) ? $row['desc'] : '';
            $inc = isset($row['include_before']) ? $row['include_before'] : null;
            $stLocQ->bind_param('ii', $dtx, $dty);
            if (!$stLocQ->execute()) return false;
            $res = $stLocQ->get_result();
            $have = $res ? $res->fetch_row() : null;
            if ($have) {
                $stLocU->bind_param('ssiii', $name, $desc, $inc, $dtx, $dty);
                if (!$stLocU->execute()) return false;
            } else {
                $stLocI->bind_param('iisss', $dtx, $dty, $name, $desc, $inc);
                if (!$stLocI->execute()) return false;
            }
            $stDel->bind_param('ii', $dtx, $dty);
            if (!$stDel->execute()) return false;
            $seq = 0;
            foreach ($row['exits'] as $dir => $e) {
                $en = isset($e['name']) ? $e['name'] : '';
                $lab = isset($e['label']) ? $e['label'] : $en;
                $tdtx = isset($e['dtx']) ? (int)$e['dtx'] : $dtx;
                $tdty = isset($e['dty']) ? (int)$e['dty'] : 0;
                $stIns->bind_param('iisssiii', $dtx, $dty, $dir, $en, $lab, $seq, $tdtx, $tdty);
                if (!$stIns->execute()) return false;
                $seq++;
            }
        }
        $stLocU->close();
        $stLocI->close();
        $stLocQ->close();
        $stDel->close();
        $stIns->close();
        return true;
    }

    public static function houseCode()
    {
        return 'official_wanshou';
    }

    public static function houseName()
    {
        return '【万寿无疆】';
    }

    public static function noOwnerText()
    {
        return '你没有该房屋的所有权！';
    }

    public static function ensureHouse($db = null)
    {
        if ($db === null) {
            if (!class_exists('TiangongItems', false)) {
                $fi = dirname(__FILE__) . '/TiangongItems.php';
                if (is_file($fi)) require_once $fi;
            }
            if (!class_exists('TiangongItems', false) || !TiangongItems::dbAvailable()) return false;
            if (!class_exists('ItemDb', false)) return false;
            $db = ItemDb::conn();
        }
        if (!$db) return false;
        $code = self::houseCode();
        $st = @$db->prepare('SELECT id FROM xy_house_instance WHERE instance_code=? LIMIT 1');
        if (!$st) return false;
        $st->bind_param('s', $code);
        $st->execute();
        $res = $st->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $st->close();
        if ($row) return (int)$row['id'];

        $defId = 0;
        $q = @$db->query("SELECT id FROM xy_house_def WHERE house_type='official' AND enabled=1 ORDER BY id LIMIT 1");
        if ($q && ($r = $q->fetch_assoc())) $defId = (int)$r['id'];
        if ($defId <= 0) {
            @$db->query("INSERT INTO xy_house_def (code,name,house_type,description,base_price,currency,max_furniture,enabled,sort_order) VALUES ('official_wanshou_def','万寿无疆','official','天宫接引殿官宅',0,'silver',30,1,40)");
            $defId = (int)$db->insert_id;
        }
        if ($defId <= 0) return false;
        $name = self::houseName();
        $dtx = (string)self::DTX;
        $dty = (string)self::DTY_JIEYIN;
        $locName = '接引殿';
        $st = @$db->prepare("INSERT INTO xy_house_instance (house_def_id,instance_code,house_name,world_map_code,location_code,location_name,entry_enabled,access_mode,instance_status) VALUES (?,?,?,?,?,?,1,'private','available')");
        if (!$st) return false;
        $st->bind_param('isssss', $defId, $code, $name, $dtx, $dty, $locName);
        $ok = $st->execute();
        $id = $ok ? (int)$st->insert_id : 0;
        $st->close();
        return $id > 0 ? $id : false;
    }
}
