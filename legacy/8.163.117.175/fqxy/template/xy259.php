<?php
require_once __DIR__ . '/../../lib/CurrencyDb.php';

/**
 * 钱庄取款页
 * 银两上限：9999兆9999亿9999万9999两
 */
include_once("./core/helpers.php");
include_once("./core/page_bootstrap.php");

if (!function_exists('yl_cmp')) {
    function yl_cmp($a, $b) {
        $a = ltrim((string)$a, '0'); if ($a === '') $a = '0';
        $b = ltrim((string)$b, '0'); if ($b === '') $b = '0';
        if (strlen($a) > strlen($b)) return 1;
        if (strlen($a) < strlen($b)) return -1;
        return strcmp($a, $b);
    }
    function yl_add($a, $b) {
        $a = ltrim((string)$a, '0'); if ($a === '') $a = '0';
        $b = ltrim((string)$b, '0'); if ($b === '') $b = '0';
        $carry = 0; $res = '';
        $i = strlen($a) - 1; $j = strlen($b) - 1;
        while ($i >= 0 || $j >= 0 || $carry) {
            $da = $i >= 0 ? (int)$a[$i] : 0;
            $db = $j >= 0 ? (int)$b[$j] : 0;
            $s = $da + $db + $carry;
            $res = ($s % 10) . $res;
            $carry = (int)($s / 10);
            $i--; $j--;
        }
        $res = ltrim($res, '0');
        return $res === '' ? '0' : $res;
    }
    function yl_sub($a, $b) {
        $a = ltrim((string)$a, '0'); if ($a === '') $a = '0';
        $b = ltrim((string)$b, '0'); if ($b === '') $b = '0';
        $a = strrev($a); $b = strrev($b);
        $res = ''; $borrow = 0;
        for ($i = 0; $i < strlen($a); $i++) {
            $da = (int)$a[$i];
            $db = $i < strlen($b) ? (int)$b[$i] : 0;
            $d = $da - $db - $borrow;
            if ($d < 0) { $d += 10; $borrow = 1; } else { $borrow = 0; }
            $res .= $d;
        }
        $res = ltrim(strrev($res), '0');
        return $res === '' ? '0' : $res;
    }
}

if (page_lock()) {
    $maxYl = '9999999999999999';

    if (!empty($_POST['submit'])) {
        $slRaw = isset($_POST['sl']) ? $_POST['sl'] : '';
        $sl = preg_replace('/\D/', '', $slRaw);
        if ($sl !== '' && preg_match('/^\d+$/', $sl) && yl_cmp($sl, '1') >= 0) {
            if (yl_cmp($sl, $maxYl) <= 0) {
                $balances = \Hxxy\Player\BagService::kai()->legacyBalances($wjid);
                $fromBalance = $balances['warehouse'];
                $toBalance = $balances['bag'];
                if (yl_cmp($fromBalance, $sl) >= 0) {
                    $target = yl_add($toBalance, $sl);
                    if (yl_cmp($target, $maxYl) <= 0) {
                        $done = \Hxxy\Player\BagService::kai()->legacyTransfer($wjid, 'warehouse', 'bag', $sl, $maxYl);
                        if ($done !== false) {
                            echo "<font color=red>恭喜你取出了银两：</font>";
                            $yl = $sl;
                            $clor = "red";
                            include("./wp/sxf.php");
                            echo "<br>";
                        } else {
                            echo "<font color=red>银两转账失败，请刷新后重试。</font><br>";
                        }
                    } else {
                        echo "<font color=red>对不起!你本次取款达到了背包银两上限!请重新输入</font><br>";
                    }
                } else {
                    echo "<font color=red>对不起!你仓库没有那么多银两哦!</font><br>";
                }
            } else {
                echo "<font color=red>最大不能超过9999兆9999亿9999万9999两</font><br>";
            }
        } else {
            echo "<font color=red>输入有误请重新输入</font><br>";
        }
    }

    echo "<font color=black>钱庄存款：</font></a>";
    include("wp/ckwarehouse.php");
    echo "<font color=black>------</font>"."<br>";
    echo "<font color=black>身上银子：</font></a>";
    include("wp/warehouse.php");
    echo "<font color=black>请输入取出的银两：</font></a>";
?>
<form action="" method="post">
<input type="tel" name="sl" placeholder="请输入取出的银两" id='search' onkeyup="this.value=this.value.replace(/\D/g,'')" onafterpaste="this.value=this.value.replace(/\D/g,'')"><br>
<input type="submit" name="submit" value="取款" id="search1"><br>
</form>
<?php
    echo "<br><br>";
    echo cmd_a("放弃取款", 257) . "<br>";
    echo "<font color=black>------</font>"."<br>";
    echo cmd_a("返回游戏", 2) . "<br>";
    include("fhgame.php");

    page_unlock();
}
?>
