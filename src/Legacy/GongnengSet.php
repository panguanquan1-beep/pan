<?php
/**
 * 功能菜单：显示设置、页面聊天、拒收赠送、手机号、西游乾坤锁。
 * PHP 5.6 兼容。密码只存哈希，绝不输出明文。
 */
require_once __DIR__ . '/wan.php';
require_once __DIR__ . '/PlayerDb.php';

class GongnengSet
{
    public static function load($pid)
    {
        $pid = (int)$pid;
        $out = array(
            '图片显示' => 1,
            '公共信息' => 1,
            '国家信息' => 1,
            '私聊信息' => 1,
            '场景公告' => 1,
            '战斗公告' => 1,
            '页面聊天' => 1,
            '保留发送' => 1,
            '信息条数' => 3,
            '列表行数' => 0,
        );
        if ($pid <= 0) return $out;
        $wjid = $pid;
        include_once hxxy_wan() . '/fqxy/ini/xtsz_ini.php';
        $file = 'ache/' . $pid . '/xtsz.ini';
        if (!class_exists('iniFile', false)) return $out;
        $iniFile = new iniFile($file);
        $cat = $iniFile->getCategory('显示设置');
        if (!is_array($cat)) $cat = array();
        foreach ($out as $k => $def) {
            if (isset($cat[$k]) && $cat[$k] !== '' && $cat[$k] !== null) {
                $out[$k] = (int)$cat[$k];
            }
        }
        return $out;
    }

    public static function setFlag($pid, $key, $val)
    {
        $pid = (int)$pid;
        if ($pid <= 0 || $key === '') return;
        $wjid = $pid;
        include_once hxxy_wan() . '/fqxy/ini/xtsz_ini.php';
        $file = 'ache/' . $pid . '/xtsz.ini';
        $iniFile = new iniFile($file);
        $iniFile->updItem('显示设置', array($key => (string)$val));
    }

    public static function isOn($st, $key)
    {
        return !isset($st[$key]) || (int)$st[$key] !== 2;
    }

    public static function msgCount($pid)
    {
        $st = self::load($pid);
        $n = (int)$st['信息条数'];
        if ($n < 1) $n = 3;
        if ($n > 20) $n = 20;
        return $n;
    }

    public static function listSize($pid)
    {
        $st = self::load($pid);
        $n = (int)$st['列表行数'];
        if ($n >= 1 && $n <= 40) return $n;
        return 0;
    }

    public static function imagesOn($pid)
    {
        $st = self::load($pid);
        return (int)$st['图片显示'] === 1;
    }

    public static function rejectsGift($pid)
    {
        $v = PlayerDb::get((int)$pid, 'gn_gift', '1');
        return (string)$v === '0';
    }

    public static function setGift($pid, $accept)
    {
        PlayerDb::set((int)$pid, 'gn_gift', $accept ? '1' : '0');
    }

    public static function phone($pid)
    {
        return (string)PlayerDb::get((int)$pid, 'gn_phone', '');
    }

    public static function setPhone($pid, $raw)
    {
        $s = preg_replace('/\D+/', '', (string)$raw);
        if (strlen($s) > 11) $s = substr($s, 0, 11);
        PlayerDb::set((int)$pid, 'gn_phone', $s);
    }

    public static function lastMsg($pid)
    {
        return (string)PlayerDb::get((int)$pid, 'gn_last_msg', '');
    }

    public static function setLastMsg($pid, $text)
    {
        $t = (string)$text;
        if (strlen($t) > 400) $t = substr($t, 0, 400);
        PlayerDb::set((int)$pid, 'gn_last_msg', $t);
    }

    public static function keepLast($pid)
    {
        $st = self::load($pid);
        return (int)$st['保留发送'] !== 0;
    }

    public static function hasQkl($pid)
    {
        $h = (string)PlayerDb::get((int)$pid, 'gn_qkl', '');
        return $h !== '';
    }

    public static function setQkl($pid, $plain)
    {
        $salt = self::salt();
        $hash = hash('sha256', $salt . '|' . (string)$plain);
        PlayerDb::set((int)$pid, 'gn_qkl', $salt . '$' . $hash);
        PlayerDb::set((int)$pid, 'gn_qkl_sid', '');
    }

    public static function checkQkl($pid, $plain)
    {
        $stored = (string)PlayerDb::get((int)$pid, 'gn_qkl', '');
        $p = explode('$', $stored, 2);
        if (count($p) !== 2 || $p[0] === '' || $p[1] === '') return false;
        $calc = hash('sha256', $p[0] . '|' . (string)$plain);
        if (function_exists('hash_equals')) return hash_equals($p[1], $calc);
        return $p[1] === $calc;
    }

    public static function markVerified($pid, $sid)
    {
        PlayerDb::set((int)$pid, 'gn_qkl_sid', (string)$sid);
    }

    public static function needVerify($pid, $sid)
    {
        if (!self::hasQkl($pid)) return false;
        $ok = (string)PlayerDb::get((int)$pid, 'gn_qkl_sid', '');
        return $ok === '' || $ok !== (string)$sid;
    }

    public static function clearVerified($pid)
    {
        PlayerDb::set((int)$pid, 'gn_qkl_sid', '');
    }

    public static function zone($pid)
    {
        $file = 'ache/' . (int)$pid . '/user.ini';
        if (class_exists('DbIniStore') && DbIniStore::isFile($file) && class_exists('iniFile')) {
            $ini = new iniFile($file);
            $qy = $ini->getItem('验证信息', '区');
            if ($qy === '' || $qy === null) $qy = $ini->getItem('验证信息', 'qy');
            if ($qy !== '' && $qy !== null && (int)$qy > 0) return (int)$qy;
        }
        return 1;
    }

    private static function salt()
    {
        if (function_exists('openssl_random_pseudo_bytes')) {
            $b = openssl_random_pseudo_bytes(8);
            if ($b !== false && $b !== '') return bin2hex($b);
        }
        return substr(md5(uniqid((string)mt_rand(), true)), 0, 16);
    }
}
