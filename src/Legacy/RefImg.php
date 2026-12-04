<?php
/**
 * 参考站图片（fqxy/img/ref/，已按真实格式改扩展名，KSWEB/Apache 直接按扩展名给正确 Content-Type）。
 * 参考 HTML 写法：<img src="g1570_xxx.img" alt="..."/>，这里输出同样的 alt 和位置，只把 src 换成本地文件。
 * 场景横幅 / NPC 头像 / 小地图 的名字映射见 lib/ref_img_map.php（由 reference/pages 提取），供地图重建使用。
 */
class RefImg
{
    const DIR = 'img/ref/';   // 相对 fqxy/ 下的页面（xy.php 等）
    private static $map = null;
    private static $files = null;

    private static function m()
    {
        if (self::$map === null) self::$map = include(dirname(__DIR__, 2) . '/web/lib/ref_img_map.php');
        return self::$map;
    }
    /** 参考文件名主干(如 g1570_vip10 / wh / th) -> 本地真实文件名；没有返回 '' */
    public static function file($base)
    {
        if (self::$files === null) {
            self::$files = array();
            foreach ((array)@glob(dirname(__DIR__, 2) . '/web/fqxy/img/ref/*.*') as $f) {
                $b = basename($f); $i = strrpos($b, '.');
                if (substr($b, $i) !== '.json') self::$files[substr($b, 0, $i)] = $b;
            }
        }
        return isset(self::$files[$base]) ? self::$files[$base] : '';
    }
    public static function tag($base, $alt)
    {
        $f = self::file($base);
        return $f === '' ? '' : '<img src="' . self::DIR . $f . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '"/>';
    }
    /** VIP 徽章（参考：vip1..22，alt=vipN） */
    public static function vip($lv)
    {
        $lv = (int)$lv; $lv = min(22, $lv);
        if ($lv <= 0) return '';
        $alt = $lv === 3 ? 'vip' : 'vip' . $lv; // 参考里 vip3 的 alt 就是 "vip"
        // 高清动图重制版(APNG 54x54)：有 g1570_vipN_hd 时优先用，按原图 18px 显示，排版不变
        $hd = self::file('g1570_vip' . $lv . '_hd');
        if ($hd !== '') return '<img src="' . self::DIR . $hd . '" alt="' . $alt . '" style="width:18px;height:18px;"/>';
        return self::tag('g1570_vip' . $lv, $alt);
    }
    /** 是否已装备任何名称含「五爪金龙」的坐骑（或误分到其他部位的同名装备） */
    public static function hasJinlongMount($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) {
            return false;
        }
        if (!class_exists('ItemDb', false)) {
            require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';
        }
        $eq = ItemDb::equipped($pid);
        if (!is_array($eq)) {
            return false;
        }
        foreach ($eq as $r) {
            if (!empty($r['name']) && strpos($r['name'], '五爪金龙') !== false) {
                return true;
            }
        }
        return false;
    }
    private static $themeCache = array();
    /**
     * 坐骑主题：按已装备物品名称判定角色图主题（每次请求按 pid 缓存，卸下后下次渲染自动还原）。
     * 返回 ''(无) / shenglin / qinglong / baihu / zhuque / xuanwu / jinlong。
     * 优先级：名称含「圣麟」→ shenglin；
     *         否则名称含「神兽」「天之四灵」或「镇东/镇北/镇西/镇南」且含 青龙/白虎/朱雀/玄武 → 对应神兽；
     *         否则名称含「五爪金龙」（含魔化等变体）→ jinlong。
     * 多件命中时按上述优先级取最高者（同级神兽按装备顺序取第一件）。
     */
    public static function mountTheme($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) {
            return '';
        }
        if (isset(self::$themeCache[$pid])) {
            return self::$themeCache[$pid];
        }
        $theme = '';
        if (!class_exists('ItemDb', false)) {
            require_once dirname(__DIR__, 2) . '/web/lib/ItemDb.php';
        }
        $eq = ItemDb::equipped($pid);
        if (is_array($eq)) {
            $beasts = array('青龙' => 'qinglong', '白虎' => 'baihu', '朱雀' => 'zhuque', '玄武' => 'xuanwu');
            $sl = false; $beast = ''; $jl = false;
            foreach ($eq as $r) {
                $n = isset($r['name']) ? (string)$r['name'] : '';
                if ($n === '') {
                    continue;
                }
                if (strpos($n, '圣麟') !== false) {
                    $sl = true;
                    continue;
                }
                if ($beast === '' && (strpos($n, '神兽') !== false || strpos($n, '天之四灵') !== false
                    || preg_match('/镇[东北西南]/u', $n))) {
                    foreach ($beasts as $cn => $en) {
                        if (strpos($n, $cn) !== false) {
                            $beast = $en;
                            break;
                        }
                    }
                }
                if (strpos($n, '五爪金龙') !== false) {
                    $jl = true;
                }
            }
            $theme = $sl ? 'shenglin' : ($beast !== '' ? $beast : ($jl ? 'jinlong' : ''));
        }
        return self::$themeCache[$pid] = $theme;
    }
    /** 门派角色图：平时用无龙图；已装备任何五爪金龙坐骑时改用带金龙背景的图。将军府已分男女。 */
    public static function menpai($mp, $sex, $pid = 0)
    {
        $nv = ((int)$sex === 2);
        $theme = self::mountTheme($pid);
        switch ((int)$mp) {
            case 1:
                $base = $nv ? 'menpai_jjf_nv' : 'menpai_jjf_nan';
                $alt = '将军府弟子';
                break;
            case 2:
                $base = $nv ? 'menpai_lg_nv' : 'menpai_lg_nan';
                $alt = $nv ? '龙宫弟子女' : '龙宫弟子';
                break;
            case 4:
                $base = $nv ? 'menpai_fcs_nv' : 'menpai_fcs_nan';
                $alt = $nv ? '方寸山弟子女' : '方寸山弟子';
                break;
            default:
                return '';
        }
        $f = '';
        if ($theme !== '') {
            $f = self::file($base . '_' . $theme);   // menpai_{school}_{sex}_{theme}
        }
        if ($f === '') {
            if (self::hasJinlongMount($pid)) {
                $base .= '_long';
            }
            $f = self::file($base);
        }
        if ($f === '') {
            return '';
        }
        return '<img src="' . self::DIR . $f . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '" style="max-width:180px;height:auto;"/>';
    }
    /** 成就称号图（参考：有图的直接 <img alt=拼音/>，无图的用 [名字]） */
    public static function title($img, $name)
    {
        // 高清重制版：有 {base}_hd 时用它，并按原图显示高度缩放，避免撑大页面
        static $hdH = array('haoqichongtian' => 28, 'youqianrenxing' => 53);
        $hd = self::file('g1570_' . $img . '_hd');
        if ($hd !== '') {
            $h = isset($hdH[$img]) ? $hdH[$img] : 36;
            return '<img src="' . self::DIR . $hd . '" alt="' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . '" style="height:' . $h . 'px;width:auto;vertical-align:middle;"/>';
        }
        $t = self::tag('g1570_' . $img, $img);
        return $t !== '' ? $t : '[' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ']';
    }
    /** 任务标记：th(！可接) / wh(？可交) */
    public static function th() { return self::tag('th', '！'); }
    public static function wh() { return self::tag('wh', '？'); }

    /** 场景横幅：场景名(去掉(危)/坐标) -> <img/>；无则 '' */
    public static function scene($name)
    {
        $m = self::m(); $n = preg_replace('/\(危\)|[(（]\d+[，,]\d+[)）]/u', '', trim($name));
        return isset($m['scene'][$n]) ? '<img src="' . self::DIR . $m['scene'][$n][0] . '" alt="' . $m['scene'][$n][1] . '"/>' : '';
    }
    /** NPC 头像：NPC 显示名 -> <img/>（放在 <a> 里名字前，参考写法） */
    public static function npc($name)
    {
        $m = self::m(); $n = trim($name);
        return isset($m['npc'][$n]) ? '<img src="' . self::DIR . $m['npc'][$n][0] . '" alt="' . $m['npc'][$n][1] . '"/>' : '';
    }
    /** 小地图（参考 showSceneImg.do，按场景名） */
    public static function minimap($name)
    {
        $m = self::m(); $n = trim($name);
        return isset($m['minimap'][$n]) ? '<img src="' . self::DIR . $m['minimap'][$n][0] . '" alt="' . $n . '"/>' : '';
    }
}
