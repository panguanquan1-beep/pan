<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}

/**
 * 物品/装备页面公共函数（参考《西游踏凌霄》排版）
 * 页面ID：701背包 702详情 703使用/穿上 704丢弃 705丢弃全部 706批量使用 707批量执行 708上锁
 *        709我的装备 710卸下 711空部位选择 712挂出销售 713装备精炼 714挂牌列表 715打孔 716卸宝石 717镶嵌选择 718镶嵌执行
 */
if (!class_exists('FactionCampItems', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('FactionCampItems');
}
if (class_exists('FactionCampItems', false)) FactionCampItems::ensure();
class_exists('EmsyAbyss');
if (class_exists('EmsyAbyss', false) && method_exists('EmsyAbyss', 'ensureLingshiPacks')) {
    EmsyAbyss::ensureLingshiPacks();
}
include_once(__DIR__ . "/../Front/helpers.php");

if (!function_exists('iv_link')) {
    /** 生成游戏内链接；$extra 为附加 GET 参数（如 '&&pg=2'） */
    function iv_link($text, $page = null, $npcId = 0, $extra = '', $accesskey = '')
    {
        global $wjid, $a1;
        // 旧背包末尾写了 iv_link('Y币赞助<br/>')，没有页号。PHP 8 会中断，后面的使用链接就存不进去。
        if ($page === null || $page === '') {
            return (string) $text;
        }
        $id = cmd_link($page, $npcId);
        $ak = $accesskey !== '' ? " accesskey='$accesskey'" : '';
        return "<a href='xy.php?uid={$wjid}&&cmd={$id}&&sid={$a1}{$extra}'{$ak}>{$text}</a>";
    }

    /**
     * 从 $i 起一个合法 UTF-8 字符占几个字节。不合法返回 0。
     * 不用 preg_match 的 u 模式：有的手机 PCRE 没编 UTF-8，//u 不返回 1，
     * 合法的「通天水府」会被当成 GBK 拆成「愰氬ぉ」。
     */
    function iv_utf8_seq($s, $i)
    {
        $len = strlen($s);
        if ($i >= $len) return 0;
        $b = ord($s[$i]);
        if ($b < 0x80) return 1;
        if ($b < 0xC2 || $b > 0xF4) return 0;
        $need = $b < 0xE0 ? 2 : ($b < 0xF0 ? 3 : 4);
        if ($i + $need > $len) return 0;
        $cp = $b & ((1 << (7 - $need)) - 1);
        for ($j = 1; $j < $need; $j++) {
            $c = ord($s[$i + $j]);
            if (($c & 0xC0) !== 0x80) return 0;
            $cp = ($cp << 6) | ($c & 0x3F);
        }
        if ($need === 3 && $cp < 0x800) return 0;
        if ($need === 4 && $cp < 0x10000) return 0;
        if ($cp > 0x10FFFF || ($cp >= 0xD800 && $cp <= 0xDFFF)) return 0;
        return $need;
    }

    function iv_utf8($s)
    {
        $len = strlen($s);
        for ($i = 0; $i < $len; ) {
            $n = iv_utf8_seq($s, $i);
            if ($n < 1) return false;
            $i += $n;
        }
        return true;
    }

    /**
     * 旧任务名有的还是 GBK。整串交给 htmlspecialchars 会得到空字符串，列表就只剩序号。
     * 已经是 UTF-8 的原样返回。夹在中间的 GBK 按两个字节转回来。
     */
    function iv_repair($s)
    {
        $s = (string)$s;
        if ($s === '' || !function_exists('iconv') || iv_utf8($s)) return $s;
        $out = '';
        $len = strlen($s);
        $i = 0;
        while ($i < $len) {
            $b = ord($s[$i]);
            if ($b < 0x80) { $out .= $s[$i]; $i++; continue; }
            // 汉字的 UTF-8 是三字节。两字节刚好也是 GBK，整串已经不是合法 UTF-8 时按 GBK 转。
            $n = iv_utf8_seq($s, $i);
            if ($n >= 3) {
                $out .= substr($s, $i, $n);
                $i += $n;
                continue;
            }
            if ($i + 1 < $len && $b >= 0x81 && $b <= 0xFE) {
                $t = ord($s[$i + 1]);
                if ($t >= 0x40 && $t !== 0x7F && $t <= 0xFE) {
                    $c = @iconv('GBK', 'UTF-8//IGNORE', substr($s, $i, 2));
                    if (is_string($c) && $c !== '' && iv_utf8($c)) {
                        $out .= $c;
                        $i += 2;
                        continue;
                    }
                }
            }
            if ($n >= 1) {
                $out .= substr($s, $i, $n);
                $i += $n;
                continue;
            }
            $i++;
        }
        return $out === '' ? $s : $out;
    }

    function iv_h($s) { return htmlspecialchars(iv_repair($s), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    function iv_qty($v) {
        class_exists('BigQty');
        return class_exists('BigQty', false) ? BigQty::show($v) : preg_replace('/[^0-9\-]/', '', (string)$v);
    }

    /** 把 use_effect 里的 pick/random 解析成物品 id 列表（支持 JSON 数组或逗号分隔） */
    function iv_effect_ids($raw)
    {
        $out = array();
        if (is_array($raw)) {
            foreach ($raw as $v) {
                $id = (int)$v;
                if ($id > 0) $out[] = $id;
            }
            return $out;
        }
        foreach (explode(',', (string)$raw) as $v) {
            $id = (int)$v;
            if ($id > 0) $out[] = $id;
        }
        return $out;
    }


    /**
     * 保留背包来源位置：当前页 pg + 原物品分类 bagcat。
     * 详情、使用、丢弃等动作完成后返回背包时，继续停留在原来的页码和分类。
     */
    function iv_context_extra($category = null)
    {
        $extra = '';
        if (isset($_GET['pg'])) {
            $pg = max(1, (int)$_GET['pg']);
            if ($pg > 1) $extra .= '&&pg=' . $pg;
        }
        if ($category === null && isset($_GET['bagcat'])) {
            $category = (int)$_GET['bagcat'];
        }
        if ($category !== null && (int)$category > 0) {
            $extra .= '&&bagcat=' . (int)$category;
        }
        return $extra;
    }

    /** 名称：+强化 + 颜色名称 + (镶嵌数) */
    function iv_name($row, $withGems = true)
    {
        $n = iv_h($row['name']);
        if (!empty($row['color'])) $n = "<font color=\"" . iv_h($row['color']) . "\">$n</font>";
        if (!empty($row['enhance_lv'])) $n = '+' . (int)$row['enhance_lv'] . $n;
        if ($withGems && !empty($row['gem_count'])) $n .= '(' . (int)$row['gem_count'] . ')';
        return $n;
    }

    /** 装备页标签：名称(颜色在 font 内) (法宝等级级)/(传说|史诗) (宝石数)。$enh=false 自己的装备页不显示 +N */
    function iv_equip_label($row, $enh = false, $gems = true)
    {
        $n = iv_name(array('name' => $row['name'], 'color' => $row['color']), false);
        if ((int)$row['slot_id'] === 7 && (int)$row['item_level'] > 0) $n .= '(' . (int)$row['item_level'] . '级)';
        if (!empty($row['grade_text'])) $n .= '(' . iv_h($row['grade_text']) . ')';
        if ($gems && !empty($row['gem_count'])) $n .= '(' . (int)$row['gem_count'] . ')';
        return $n;
    }

    /** 详情页套装说明：(二件套 HP上限+X)…；两件套写成 (套装属性:…) */
    function iv_set_desc($setId)
    {
        if (!$setId) return '';
        $d = ItemDb::setDef($setId); if (!$d) return '';
        $cn = array(2 => '二', 3 => '三', 4 => '四', 5 => '五', 6 => '六', 8 => '八');
        $out = '';
        foreach ($d['bonus'] as $need => $bs) {
            $l = array(); foreach ($bs as $b) $l[] = iv_h($b['label']);
            $out .= ((int)$d['pieces'] === 2) ? '(套装属性:' . implode('&nbsp;', $l) . ")<br/>" : '(' . (isset($cn[$need]) ? $cn[$need] : $need) . '件套&nbsp;' . implode('&nbsp;', $l) . ")<br/>";
        }
        return $out;
    }

    /** 银两大数 → 694亿8966万6552两 */
    function iv_money($v) { return fmt_silver($v); }

    /** 属性行（参考格式）。传入实例行时：宝石属性加进数值，(+N)=强化/精炼加成 */
    function iv_attr_lines($itemId, $row = null, $plain = false)
    {
        if ($row && (int)$row['category_id'] === 1) $a = ItemDb::rowAttrs($row);
        else { $a = array(); foreach (ItemDb::attrs($itemId) as $k => $v) $a[$k] = array($v[0], $v[1], 0); }
        $out = '';
        $__hideHp = false;
        if (!class_exists('FactionCampItems', false)) {
            (static function () {
                $d = __DIR__;
                for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
                    $p = dirname($d);
                    if ($p === $d) break;
                    $d = $p;
                }
                if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
            })();
            class_exists('FactionCampItems');
        }
        if (class_exists('FactionCampItems', false) && class_exists('ItemDb', false)) {
            $__d0 = ItemDb::def((int)$itemId);
            if ($__d0 && FactionCampItems::hideHpLine(isset($__d0['extra_desc']) ? $__d0['extra_desc'] : '')) $__hideHp = true;
        }
        foreach (array('hp' => 'HP', 'mp' => 'MP') as $k => $l) {
            if (!isset($a[$k])) continue;
            if ($k === 'hp' && $__hideHp) continue;
            $out .= "$l:" . $a[$k][1] . ($plain ? '' : "(+" . $a[$k][2] . ")") . "<br/>";
        }
        foreach (array('atk' => '攻击', 'def' => '防御', 'matk' => '魔攻') as $k => $l) if (isset($a[$k])) $out .= "$l:" . $a[$k][0] . '-' . $a[$k][1] . ($plain ? '' : "(+" . $a[$k][2] . ")") . "<br/>";
        foreach (array('ind_atk' => '独立攻击', 'ind_def' => '独立防御') as $k => $l) if (isset($a[$k])) $out .= "$l:" . $a[$k][1] . "<br/>";
        foreach (array('crit_dmg' => '爆伤增幅', 'crit_rate' => '暴击几率', 'dodge_rate' => '闪避几率', 'hit_rate' => '命中几率', 'crit_resist' => '抗暴击率', 'lifesteal' => '吸血') as $k => $l)
            if (isset($a[$k])) $out .= "$l:+" . $a[$k][1] . "%<br/>";
        foreach (array('atk' => '攻击元素', 'def' => '防御元素') as $p => $l) {
            $e = array();
            foreach (array('ice' => '冰', 'fire' => '火', 'thunder' => '雷') as $k => $c)
                if (isset($a[$p . '_' . $k]) && $a[$p . '_' . $k][1] != 0) $e[] = $c . '+' . $a[$p . '_' . $k][1];
            if ($e) $out .= "$l:" . implode('&nbsp;', $e) . (count($e) == 1 ? '&nbsp;' : '') . "<br/>";
        }
        return $out;
    }

    /** 分类标签：在某分类时，[全部]放第一位并去掉当前分类，每行3个 */
    function iv_tabs($page, $cat)
    {
        $cats = ItemDb::categories();
        $order = array(1, 2, 3, 6, 4, 5);
        $items = array();
        // bagcat=0 用来区分「点全部标签」和「从场景重新进入背包」。
        if ($cat) $items[] = iv_link('全部', $page, 0, '&&bagcat=0');
        foreach ($order as $c) if ($c !== (int)$cat) $items[] = iv_link(iv_h($cats[$c]), $page, $c);
        $out = '';
        foreach (array_chunk($items, 3) as $row) $out .= implode(' | ', $row) . "<br/>";
        return $out;
    }

    /** 银两（背包银两，大数字符串） */
    function iv_silver($pid)
    {
        return \Hxxy\Player\BagService::kai()->legacyBalance((int)$pid, 'bag');
    }

    /** 银两增减直接写 all_yl；余额不足或数据库操作失败返回 false。 */
    function iv_silver_add($pid, $delta)
    {
        return \Hxxy\Player\BagService::kai()->legacyAdjust((int)$pid, (string)$delta, 'bag');
    }

    function iv_player_name($pid)
    {
        $p = 'ache/' . (int)$pid . '/zt.ini';
        if (!DbIniStore::isFile($p)) return '玩家' . (int)$pid;
        $f = new iniFile($p);
        $n = $f->getItem('玩家信息', '玩家名字');
        return $n !== '' && $n !== null ? $n : '玩家' . (int)$pid;
    }

    /** 背包负重上限 */
    function iv_bag_cap($pid)
    {
        $f = new iniFile('ache/' . (int)$pid . '/zt.ini');
        $bag = (int)$f->getItem('玩家信息', '背包容量');
        $wh = (int)$f->getItem('玩家信息', '仓库容量');
        class_exists('FuliActive');
        class_exists('PlayerDb');
        $bag += FuliActive::extraBagWeight($pid);
        $wh += (int)PlayerDb::get($pid, 'ruyi_wh_bonus', '0');
        return array($bag, $wh);
    }

    /** 通用分页：返回 [起, 止, 导航HTML] */
    function iv_pager($total, $page, $npcId, $per = null)
    {
        if ($per === null) $per = iv_page_size();
        $pages = max(1, (int)ceil($total / $per));
        $pg = isset($_GET['pg']) ? max(1, min($pages, (int)$_GET['pg'])) : 1;
        $nav = array();
        // 分页顺序固定为：首页、上一页、下一页、末页。
        if ($pages > 1) {
            $nav[] = iv_link('首页', $page, $npcId, '&&pg=1');
            if ($pg > 1) $nav[] = iv_link('上.页', $page, $npcId, '&&pg=' . ($pg - 1));
            if ($pg < $pages) $nav[] = iv_link('下.页', $page, $npcId, '&&pg=' . ($pg + 1));
            $nav[] = iv_link('末页', $page, $npcId, '&&pg=' . $pages);
        }
        return array(($pg - 1) * $per, min($pg * $per, $total), $nav ? implode(' ', $nav) . "<br/>" : '');
    }

    /** 每页条数（参考：账号1=20，账号2=25）。全局默认 IV_PAGE_SIZE，玩家可在 zt.ini [玩家信息] 每页条数 覆盖 */
    function iv_page_size()
    {
        global $wjid;
        if (!defined('IV_PAGE_SIZE')) define('IV_PAGE_SIZE', 20);
        if ($wjid) {
            // 如意回馈「每页物品属性数量」特权（1-100，如意5以上可设置）优先
            if (!class_exists('RuyiDb', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('RuyiDb');
}
            $ry = RuyiDb::getPageSize((int)$wjid);
            if ($ry >= 1 && $ry <= 100) return $ry;
            $gn = GongnengSet::listSize((int)$wjid);
            if ($gn >= 1 && $gn <= 40) return $gn;
        }
        $n = 0;
        $f = 'ache/' . $wjid . '/zt.ini';
        if ($wjid && DbIniStore::isFile($f)) { $ini = new iniFile($f); $v = $ini->getItem('玩家信息', array('每页条数')); $n = (int)$v['每页条数']; }
        return ($n >= 5 && $n <= 100) ? $n : IV_PAGE_SIZE;
    }

    function iv_bind_prefix($d)
    {
        $b = (int)$d['bind_type']; $s = '';
        if ($b & 1) $s .= '（拾取绑定）';
        if ($b & 2) $s .= '（装备绑定）';
        if (!empty($d['grade'])) $s .= '(' . iv_h($d['grade']) . '级)';
        return $s;
    }

    /** 清除状态缓存，让 Battle/ztt.php 重新计算属性 */
    function iv_refresh_stats($wjid)
    {
        $f = 'ache/' . $wjid . '/ztt.ini';
        if (DbIniStore::isFile($f)) @DbIniStore::unlinkPath($f);
    }

    function iv_player_level($wjid)
    {
        static $cache = array();
        $pid = (int)$wjid;
        if (!array_key_exists($pid, $cache)) {
            $f = new iniFile('ache/' . $pid . '/zt.ini');
            $cache[$pid] = (int)$f->getItem('玩家信息', '等级');
        }
        return (int)$cache[$pid];
    }

    /**
     * 读取背包页码/分类记忆（yl.ini 背包页面）。文件不存在时先走 yl_ini 创建，避免写出残缺缓存。
     * 返回 array(页码, 分类)，缺省为 (1, 0)。
     */
    function iv_bag_memory_load()
    {
        global $wjid, $iniFile;
        $file = 'ache/' . (int)$wjid . '/yl.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::fileExists($file)) {
            $prev = isset($iniFile) ? $iniFile : null;
            $yl = dirname(__FILE__) . '/../State/yl_ini.php';
            if (is_file($yl)) {
                include $yl;
            }
            if ($prev !== null) {
                $iniFile = $prev;
            }
        }
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !DbIniStore::fileExists($file)) {
            return array(1, 0);
        }
        $f = new iniFile($file);
        $pg = (int)$f->getItem('背包页面', '页码');
        $cat = (int)$f->getItem('背包页面', '分类');
        if ($pg < 1) {
            $pg = 1;
        }
        if ($cat < 0) {
            $cat = 0;
        }
        return array($pg, $cat);
    }

    /** 写入当前背包页码和分类；不改动已有的 背包页面.页面id。 */
    function iv_bag_memory_save($pg, $cat)
    {
        global $wjid, $iniFile;
        $file = 'ache/' . (int)$wjid . '/yl.ini';
        if (!class_exists('DbIniStore', false) || !DbIniStore::fileExists($file)) {
            $prev = isset($iniFile) ? $iniFile : null;
            $yl = dirname(__FILE__) . '/../State/yl_ini.php';
            if (is_file($yl)) {
                include $yl;
            }
            if ($prev !== null) {
                $iniFile = $prev;
            }
        }
        if (!class_exists('iniFile', false) || !class_exists('DbIniStore', false) || !DbIniStore::fileExists($file)) {
            return;
        }
        $f = new iniFile($file);
        $pg = (int)$pg;
        $cat = (int)$cat;
        if ($pg < 1) {
            $pg = 1;
        }
        if ($cat < 0) {
            $cat = 0;
        }
        $f->updItem('背包页面', array('页码' => $pg, '分类' => $cat));
    }

    function iv_footer_detail()
    {
        echo "----------<br/>";
        echo iv_link('返回列表', 701, 0, iv_context_extra()) . "<br/>";
        echo iv_link('我的装备', 709, 0) . "<br/>";
        include_once dirname(__FILE__) . '/../Battle/battle_return.php';
        echo br_iv_link('0') . "<br/>";
    }
}
