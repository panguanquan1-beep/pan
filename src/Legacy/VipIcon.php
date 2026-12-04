<?php
/**
 * 如意 VIP 图标统一出口：有高清动图 fqxy/pic/vip/vipN_hd.png(APNG 54x54) 时优先使用，
 * 统一按 18px 显示，排版与旧图一致；没有高清图时回退旧 gif/png。
 */
class VipIcon
{
    public static function src($lv)
    {
        $i = (int)$lv;
        if ($i < 1) return '';
        if ($i > 22) $i = 22;
        $dir = dirname(__DIR__, 2) . '/web' . '/fqxy/pic/vip/';
        if (is_file($dir . 'vip' . $i . '_hd.png')) return '/fqxy/pic/vip/vip' . $i . '_hd.png';
        return '/fqxy/pic/vip/vip' . $i . '.' . ($i <= 14 ? 'gif' : 'png');
    }
    const STYLE = 'width:18px;height:18px;vertical-align:middle;';
    public static function tag($lv, $alt = '')
    {
        $s = self::src($lv);
        if ($s === '') return '';
        if ($alt === '') $alt = 'VIP' . (int)$lv;
        return '<img src="' . $s . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '" style="' . self::STYLE . '"/>';
    }
}
