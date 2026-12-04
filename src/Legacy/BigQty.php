<?php
/**
 * 非负（或带符号的 delta）整数字符串运算。
 * 用于〖灵石〗数量、灵气点数等可能超过 32 位 PHP_INT_MAX（约 21 亿）的值。
 * 优先 bcmath；没有扩展时用纯 PHP 逐位运算，不用 float，避免科学计数法。
 * PHP 5.6
 */
class BigQty
{
    /** unsigned BIGINT 上限，19~20 位 */
    const UINT64_MAX = '18446744073709551615';
    const INT64_MAX = '9223372036854775807';

    /** 测试用：强制走纯 PHP 路径，确认无 bcmath 时也对。 */
    public static $forcePure = false;

    private static function useBc()
    {
        if (self::$forcePure) return false;
        return function_exists('bcadd') && function_exists('bcsub') && function_exists('bcmul')
            && function_exists('bcdiv') && function_exists('bccomp');
    }

    /**
     * 规范成整数字符串（可带负号，无前导零，不用科学计数）。
     * 非法或空视为 0。
     */
    public static function norm($v)
    {
        if ($v === null || $v === false) return '0';
        if (is_int($v)) return (string)$v;
        $s = trim((string)$v);
        if ($s === '' || $s === '-' || $s === '+') return '0';
        $sign = '';
        if ($s[0] === '-' || $s[0] === '+') {
            $sign = ($s[0] === '-') ? '-' : '';
            $s = substr($s, 1);
        }
        if (strpos($s, '.') !== false) $s = substr($s, 0, strpos($s, '.'));
        if ($s === '' || !preg_match('/^[0-9]+$/', $s)) return '0';
        $s = ltrim($s, '0');
        if ($s === '') return '0';
        if ($sign === '-') return '-' . $s;
        return $s;
    }

    /** 展示用：规范整数字符串，绝不走科学计数。 */
    public static function show($v)
    {
        return self::norm($v);
    }

    public static function isZero($v)
    {
        return self::norm($v) === '0';
    }

    public static function isPos($v)
    {
        $s = self::norm($v);
        return $s !== '0' && $s[0] !== '-';
    }

    public static function fitsPhpInt($v)
    {
        $s = self::norm($v);
        if (self::cmp($s, (string)PHP_INT_MAX) > 0) return false;
        if (defined('PHP_INT_MIN')) {
            if (self::cmp($s, (string)PHP_INT_MIN) < 0) return false;
        } else {
            $min = self::add('-' . (string)PHP_INT_MAX, '-1');
            if (self::cmp($s, $min) < 0) return false;
        }
        return true;
    }

    /**
     * 能放进当前 PHP int 则回 int，否则回数字字符串。
     * 方便小数量路径保持 === 0 这类既有比较。
     */
    public static function compat($v)
    {
        $s = self::norm($v);
        if (self::fitsPhpInt($s)) return (int)$s;
        return $s;
    }

    public static function cmp($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        $sa = ($a[0] === '-') ? -1 : 1;
        $sb = ($b[0] === '-') ? -1 : 1;
        if ($a === '0') $sa = 0;
        if ($b === '0') $sb = 0;
        if ($sa !== $sb) return $sa < $sb ? -1 : 1;
        if ($sa === 0) return 0;
        $da = $sa < 0 ? substr($a, 1) : $a;
        $db = $sb < 0 ? substr($b, 1) : $b;
        $c = self::ucmp($da, $db);
        return $sa < 0 ? -$c : $c;
    }

    private static function ucmp($a, $b)
    {
        $la = strlen($a);
        $lb = strlen($b);
        if ($la < $lb) return -1;
        if ($la > $lb) return 1;
        if ($a === $b) return 0;
        return $a < $b ? -1 : 1;
    }

    public static function eq($a, $b) { return self::cmp($a, $b) === 0; }
    public static function gt($a, $b) { return self::cmp($a, $b) > 0; }
    public static function gte($a, $b) { return self::cmp($a, $b) >= 0; }
    public static function lt($a, $b) { return self::cmp($a, $b) < 0; }
    public static function lte($a, $b) { return self::cmp($a, $b) <= 0; }

    public static function min($a, $b)
    {
        return self::cmp($a, $b) <= 0 ? self::norm($a) : self::norm($b);
    }

    public static function max($a, $b)
    {
        return self::cmp($a, $b) >= 0 ? self::norm($a) : self::norm($b);
    }

    public static function add($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        if (self::useBc()) return self::norm(bcadd($a, $b, 0));
        return self::addPure($a, $b);
    }

    public static function sub($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        if (self::useBc()) return self::norm(bcsub($a, $b, 0));
        return self::addPure($a, self::neg($b));
    }

    /** a>=b 时返回 a-b，否则 false（用于扣减余额）。 */
    public static function subOrFalse($a, $b)
    {
        if (self::cmp($a, $b) < 0) return false;
        return self::sub($a, $b);
    }

    public static function mul($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        if ($a === '0' || $b === '0') return '0';
        if (self::useBc()) return self::norm(bcmul($a, $b, 0));
        $sign = 1;
        if ($a[0] === '-') { $sign = -$sign; $a = substr($a, 1); }
        if ($b[0] === '-') { $sign = -$sign; $b = substr($b, 1); }
        $prod = self::umul($a, $b);
        return $sign < 0 ? '-' . $prod : $prod;
    }

    /** 向下取整除法。除数为 0 时返回 '0'。 */
    public static function divFloor($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        if ($b === '0') return '0';
        if (self::useBc()) return self::norm(bcdiv($a, $b, 0));
        $sign = 1;
        if ($a[0] === '-') { $sign = -$sign; $a = substr($a, 1); }
        if ($b[0] === '-') { $sign = -$sign; $b = substr($b, 1); }
        if (self::ucmp($a, $b) < 0) return '0';
        $q = self::udiv($a, $b);
        if ($q === '0') return '0';
        return $sign < 0 ? '-' . $q : $q;
    }

    /** 非负取余。b<=0 时返回 '0'。 */
    public static function mod($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        if ($b === '0' || $b[0] === '-') return '0';
        if ($a[0] === '-') $a = substr($a, 1);
        if (self::useBc() && function_exists('bcmod')) return self::norm(bcmod($a, $b));
        $q = self::divFloor($a, $b);
        return self::sub($a, self::mul($q, $b));
    }

    private static function neg($s)
    {
        $s = self::norm($s);
        if ($s === '0') return '0';
        if ($s[0] === '-') return substr($s, 1);
        return '-' . $s;
    }

    private static function addPure($a, $b)
    {
        $a = self::norm($a);
        $b = self::norm($b);
        $sa = ($a[0] === '-') ? -1 : 1;
        $sb = ($b[0] === '-') ? -1 : 1;
        if ($a === '0') $sa = 0;
        if ($b === '0') $sb = 0;
        $da = $sa < 0 ? substr($a, 1) : $a;
        $db = $sb < 0 ? substr($b, 1) : $b;
        if ($sa === 0) return self::norm(($sb < 0 ? '-' : '') . $db);
        if ($sb === 0) return self::norm(($sa < 0 ? '-' : '') . $da);
        if ($sa === $sb) {
            $sum = self::uadd($da, $db);
            return $sa < 0 ? '-' . $sum : $sum;
        }
        $c = self::ucmp($da, $db);
        if ($c === 0) return '0';
        if ($c > 0) {
            $d = self::usub($da, $db);
            return $sa < 0 ? '-' . $d : $d;
        }
        $d = self::usub($db, $da);
        return $sb < 0 ? '-' . $d : $d;
    }

    private static function uadd($a, $b)
    {
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $carry = 0;
        $out = '';
        while ($i >= 0 || $j >= 0 || $carry) {
            $x = $i >= 0 ? (int)$a[$i--] : 0;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            $n = $x + $y + $carry;
            $out = (string)($n % 10) . $out;
            $carry = (int)($n / 10);
        }
        return ltrim($out, '0') === '' ? '0' : ltrim($out, '0');
    }

    private static function usub($a, $b)
    {
        // assume a >= b >= 0 digit strings
        $i = strlen($a) - 1;
        $j = strlen($b) - 1;
        $borrow = 0;
        $out = '';
        while ($i >= 0) {
            $x = (int)$a[$i--] - $borrow;
            $y = $j >= 0 ? (int)$b[$j--] : 0;
            if ($x < $y) { $x += 10; $borrow = 1; } else $borrow = 0;
            $out = (string)($x - $y) . $out;
        }
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }

    private static function umul($a, $b)
    {
        if ($a === '0' || $b === '0') return '0';
        if ($a === '1') return $b;
        if ($b === '1') return $a;
        $na = strlen($a);
        $nb = strlen($b);
        $res = array_fill(0, $na + $nb, 0);
        for ($i = $na - 1; $i >= 0; $i--) {
            $ai = (int)$a[$i];
            for ($j = $nb - 1; $j >= 0; $j--) {
                $k = $i + $j + 1;
                $t = $res[$k] + $ai * ((int)$b[$j]);
                $res[$k] = $t % 10;
                $res[$k - 1] += (int)($t / 10);
            }
        }
        $out = '';
        foreach ($res as $d) $out .= (string)$d;
        $out = ltrim($out, '0');
        return $out === '' ? '0' : $out;
    }

    private static function udiv($a, $b)
    {
        if ($b === '0') return '0';
        if ($b === '1') return $a;
        if (self::ucmp($a, $b) < 0) return '0';
        $q = '';
        $cur = '';
        $len = strlen($a);
        for ($i = 0; $i < $len; $i++) {
            $cur .= $a[$i];
            $cur = ltrim($cur, '0');
            if ($cur === '') $cur = '0';
            $d = 0;
            while (self::ucmp($cur, $b) >= 0) {
                $cur = self::usub($cur, $b);
                $d++;
                if ($d > 9) break;
            }
            $q .= (string)$d;
        }
        $q = ltrim($q, '0');
        return $q === '' ? '0' : $q;
    }
}
