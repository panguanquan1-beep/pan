<?php

declare(strict_types=1);

namespace Hxxy\Gmht;

/**
 * 后台页面。手机和电脑同一套。
 */
final class Mian
{
    public static function h(mixed $zhi): string
    {
        return htmlspecialchars((string) $zhi, ENT_QUOTES, 'UTF-8');
    }

    public static function kai(string $biaoTi): void
    {
        $bt = self::h($biaoTi);
        echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width,initial-scale=1">';
        echo '<title>' . $bt . '</title><style>';
        echo 'body{margin:0;background:#f3efe6;color:#1c1915;font:16px/1.5 "Noto Sans SC","PingFang SC","Microsoft YaHei",sans-serif}';
        echo 'a{color:#8c3a2f}';
        echo '.wrap{max-width:980px;margin:0 auto;padding:12px 12px 56px}';
        echo 'header{display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;align-items:flex-end;border-bottom:1px solid #e4dccb;padding-bottom:8px}';
        echo 'header b{font-size:20px}';
        echo 'nav{display:flex;flex-wrap:wrap;gap:4px 12px;margin-top:8px}';
        echo 'nav a{text-decoration:none;padding:2px 0}';
        echo '.card{background:#fffdf8;border:1px solid #e4dccb;border-radius:12px;padding:12px 14px;margin-top:12px}';
        echo 'label{display:block;margin:8px 0 4px;font-size:14px;color:#4d453c}';
        echo 'input,select,textarea{width:100%;box-sizing:border-box;font:16px/1.4 inherit;padding:8px 10px;border:1px solid #d5cbbd;border-radius:8px;background:#fff}';
        echo 'textarea{min-height:88px}';
        echo 'button,.btn{display:inline-block;font:15px/1.2 inherit;background:#8c3a2f;color:#fff;border:0;border-radius:8px;padding:8px 12px;margin:8px 8px 0 0;text-decoration:none;cursor:pointer}';
        echo 'button.ghost,.btn.ghost{background:#efe8dc;color:#1c1915}';
        echo 'button.danger{background:#7a1f1f}';
        echo '.ok{color:#0d6b32}.bad{color:#a40000}.muted{color:#675d52;font-size:14px}';
        echo 'table{width:100%;border-collapse:collapse;display:block;overflow-x:auto}';
        echo 'th,td{border-bottom:1px solid #efe6d8;padding:6px 8px;text-align:left;vertical-align:top;font-size:14px}';
        echo 'th{background:#f7f1e6;white-space:nowrap}';
        echo '.grid{display:grid;grid-template-columns:1fr;gap:8px}';
        echo '@media(min-width:720px){.grid.two{grid-template-columns:1fr 1fr}}';
        echo '</style></head><body><div class="wrap">';
    }

    public static function guan(): void
    {
        echo '</div></body></html>';
    }

    public static function dao(string $dang): void
    {
        echo '<header><div><b>GM 后台</b><div class="muted">登录：' . self::h(Men::zh()) . '</div></div>';
        echo '<div><a href="index.php?ye=sz">设置</a> · <a href="index.php?tui=1">退出</a></div></header><nav>';
        foreach (Mu::dao() as $jian => $ming) {
            $yang = $dang === $jian ? ' style="font-weight:700"' : '';
            echo '<a href="index.php?ye=' . self::h($jian) . '"' . $yang . '>' . self::h($ming) . '</a>';
        }
        echo '</nav>';
    }

    public static function xi(): void
    {
        $hao = $_SESSION['gmht_hao'] ?? '';
        $huai = $_SESSION['gmht_huai'] ?? '';
        unset($_SESSION['gmht_hao'], $_SESSION['gmht_huai']);
        if (is_string($hao) && $hao !== '') {
            echo '<p class="ok">' . self::h($hao) . '</p>';
        }
        if (is_string($huai) && $huai !== '') {
            echo '<p class="bad">' . self::h($huai) . '</p>';
        }
    }

    public static function jiHao(string $wen): void
    {
        $_SESSION['gmht_hao'] = $wen;
    }

    public static function jiHuai(string $wen): void
    {
        $_SESSION['gmht_huai'] = $wen;
    }

    public static function tiao(string $ye, string $eWai = ''): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        $url = 'index.php?ye=' . rawurlencode($ye);
        if ($eWai !== '') {
            $url .= '&' . $eWai;
        }
        header('Location: ' . $url);
        exit;
    }

    public static function lp(): string
    {
        return '<input type="hidden" name="lp" value="' . self::h(Men::lp()) . '">';
    }

    /**
     * @param list<array<string, mixed>> $hang
     * @param list<string> $lie
     */
    public static function biao(array $hang, array $lie, callable $ge = null): void
    {
        if ($hang === []) {
            echo '<p class="muted">没有记录。</p>';

            return;
        }
        echo '<table><thead><tr>';
        foreach ($lie as $ming) {
            echo '<th>' . self::h(Mu::zi($ming)) . '</th>';
        }
        if ($ge !== null) {
            echo '<th>操作</th>';
        }
        echo '</tr></thead><tbody>';
        foreach ($hang as $row) {
            echo '<tr>';
            foreach ($lie as $ming) {
                $zhi = $row[$ming] ?? '';
                $wen = (string) $zhi;
                if (function_exists('mb_strlen') && mb_strlen($wen, 'UTF-8') > 80) {
                    $wen = mb_substr($wen, 0, 80, 'UTF-8') . '…';
                } elseif (strlen($wen) > 120) {
                    $wen = substr($wen, 0, 120) . '…';
                }
                echo '<td>' . self::h($wen) . '</td>';
            }
            if ($ge !== null) {
                echo '<td>' . $ge($row) . '</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table>';
    }

    public static function fen(string $ye, int $yeMa, int $zong, int $mei, string $eWai): void
    {
        $yeShu = max(1, (int) ceil($zong / max(1, $mei)));
        if ($yeShu <= 1) {
            return;
        }
        echo '<p class="muted">共 ' . $zong . ' 条，第 ' . $yeMa . '/' . $yeShu . ' 页 ';
        if ($yeMa > 1) {
            echo '<a href="index.php?ye=' . self::h($ye) . '&p=' . ($yeMa - 1) . $eWai . '">上一页</a> ';
        }
        if ($yeMa < $yeShu) {
            echo '<a href="index.php?ye=' . self::h($ye) . '&p=' . ($yeMa + 1) . $eWai . '">下一页</a>';
        }
        echo '</p>';
    }
}
